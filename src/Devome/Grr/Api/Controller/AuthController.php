<?php

namespace Devome\Grr\Api\Controller;

use Devome\Grr\Api\ApiException;
use Devome\Grr\Api\ApiInput;
use Devome\Grr\Api\ApiTokenManager;
use Devome\Grr\Api\GrrApiContext;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

/**
 * Obtention et révocation des jetons d'accès.
 *
 * L'identifiant et le mot de passe sont vérifiés par grr_opensession(), comme sur la page de connexion :
 * comptes locaux, LDAP et IMAP sont donc pris en charge (pas les SSO à redirection : CAS, SAML, Lemon).
 */
final class AuthController
{
    /** Codes retournés par grr_opensession() qui ne sont pas des erreurs d'identifiants. */
    private const LOGIN_REFUSALS = [
        '11' => ['ip_not_allowed', 'Connexion interdite depuis cette adresse IP.'],
        '12' => ['password_change_required', 'Vous devez changer votre mot de passe depuis l\'interface web avant d\'utiliser l\'API.'],
        '13' => ['outside_login_hours', 'Connexion interdite à cette heure.'],
        '14' => ['login_disabled', 'Les connexions sont temporairement désactivées.'],
        '15' => ['account_locked', 'Identifiant bloqué temporairement depuis cette adresse après trop d\'échecs de connexion : réessayez plus tard.'],
    ];

    public function __construct(
        private readonly GrrApiContext $context,
    ) {
    }

    #[Route('/auth/token', name: 'grr_api_auth_token', methods: ['POST'])]
    public function token(Request $request): JsonResponse
    {
        $this->context->boot();
        $tokens = $this->context->tokens();
        $ip = (string) $request->getClientIp();

        if ($tokens->isThrottled($ip)) {
            throw new ApiException(429, 'too_many_attempts', 'Trop d\'échecs de connexion : réessayez dans quelques minutes.', [], ['Retry-After' => (string) ApiTokenManager::FAILURE_WINDOW]);
        }

        $body = ApiInput::body($request);
        $login = is_string($body['login'] ?? null) ? trim($body['login']) : '';
        $password = is_string($body['password'] ?? null) ? $body['password'] : '';
        $deviceName = is_string($body['device_name'] ?? null) ? trim($body['device_name']) : '';
        if ($login === '' || $password === '') {
            throw ApiException::unprocessable('validation_failed', 'Identifiant et mot de passe requis.', [
                'fields' => array_filter(['login' => $login === '' ? 'Requis.' : null, 'password' => $password === '' ? 'Requis.' : null]),
            ]);
        }

        [$result, $canonicalLogin] = $this->checkCredentials($login, $password, $request);

        if (isset(self::LOGIN_REFUSALS[$result])) {
            [$code, $message] = self::LOGIN_REFUSALS[$result];
            throw ApiException::forbidden($code, $message);
        }
        if ($result !== '1' || $canonicalLogin === '') {
            $tokens->recordFailure($ip);
            throw ApiException::unauthorized('invalid_credentials', 'Identifiant ou mot de passe incorrect.');
        }

        $tokens->clearFailures($ip);
        $user = $this->context->loadUser($canonicalLogin);
        $issued = $tokens->issue($user->login, $deviceName !== '' ? $deviceName : (string) $request->headers->get('User-Agent', 'API'), $ip);

        return new JsonResponse(['data' => [
            'token' => $issued['token'],
            'token_type' => 'Bearer',
            'expires_at' => ApiInput::formatDate($issued['expires_at']),
            'user' => MeController::serializeUser($user),
        ]], Response::HTTP_CREATED);
    }

    #[Route('/auth/token', name: 'grr_api_auth_revoke', methods: ['DELETE'])]
    public function revoke(Request $request): Response
    {
        $user = $this->context->authenticate($request);
        $this->context->tokens()->revoke($user->tokenId);

        return new Response(null, Response::HTTP_NO_CONTENT);
    }

    #[Route('/auth/tokens', name: 'grr_api_auth_revoke_all', methods: ['DELETE'])]
    public function revokeAll(Request $request): JsonResponse
    {
        $user = $this->context->authenticate($request);

        return new JsonResponse(['data' => ['revoked' => $this->context->tokens()->revokeAllForUser($user->login)]]);
    }

    /**
     * @return array{0: string, 1: string} code de grr_opensession() et identifiant tel qu'enregistré dans GRR
     */
    private function checkCredentials(string $login, string $password, Request $request): array
    {
        if (!isset($_SERVER['HTTP_USER_AGENT'])) {
            $_SERVER['HTTP_USER_AGENT'] = (string) $request->headers->get('User-Agent', 'GRR API');
        }

        try {
            return $this->context->inProjectDir(static function () use ($login, $password): array {
                $result = (string) grr_opensession($login, $password);

                return [$result, (string) ($_SESSION['login'] ?? '')];
            });
        } finally {
            // grr_opensession() ouvre une session PHP et journalise la connexion : on ne garde que le journal,
            // clos immédiatement et marqué comme provenant de l'API.
            if (session_status() === PHP_SESSION_ACTIVE) {
                $sessionId = session_id();
                session_destroy();
                grr_sql_command(
                    'UPDATE '.TABLE_PREFIX."_log SET END = NOW(), REFERER = 'API REST' WHERE SESSION_ID = ?",
                    's',
                    [$sessionId]
                );
            }
            if (!headers_sent()) {
                header_remove('Set-Cookie');
            }
            $_SESSION = [];
        }
    }
}
