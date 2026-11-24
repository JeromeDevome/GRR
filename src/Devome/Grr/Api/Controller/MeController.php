<?php

namespace Devome\Grr\Api\Controller;

use Devome\Grr\Api\ApiInput;
use Devome\Grr\Api\ApiUser;
use Devome\Grr\Api\EntryService;
use Devome\Grr\Api\GrrApiContext;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

final class MeController
{
    public function __construct(
        private readonly GrrApiContext $context,
        private readonly EntryService $entries,
    ) {
    }

    #[Route('/status', name: 'grr_api_status', methods: ['GET'])]
    public function status(): JsonResponse
    {
        // boot() renvoie 503 si l'API est désactivée ou si la base doit être mise à jour
        $this->context->boot();

        return new JsonResponse(['data' => [
            'api_version' => 1,
            'server_time' => ApiInput::formatDate(time()),
            'timezone' => date_default_timezone_get(),
            'multisite' => (string) \Settings::get('module_multisite') === '1',
        ]]);
    }

    #[Route('/me', name: 'grr_api_me', methods: ['GET'])]
    public function me(Request $request): JsonResponse
    {
        $user = $this->context->authenticate($request);
        $data = self::serializeUser($user);
        $data['token_expires_at'] = ApiInput::formatDate($user->tokenExpiration);

        return new JsonResponse(['data' => $data]);
    }

    /** Réservations dont l'utilisateur est bénéficiaire ou auteur (par défaut : maintenant + 90 jours). */
    #[Route('/me/entries', name: 'grr_api_me_entries', methods: ['GET'])]
    public function entries(Request $request): JsonResponse
    {
        $user = $this->context->authenticate($request);
        [$from, $to] = ApiInput::period($request, time(), 90);
        $result = $this->entries->list($user->login, $from, $to, ['mine' => true], true);

        return new JsonResponse([
            'data' => $result['data'],
            'meta' => ['from' => ApiInput::formatDate($from), 'to' => ApiInput::formatDate($to), 'count' => count($result['data']), 'truncated' => $result['truncated']],
        ]);
    }

    /** @return array<string, mixed> */
    public static function serializeUser(ApiUser $user): array
    {
        return [
            'login' => $user->login,
            'first_name' => $user->prenom,
            'last_name' => $user->nom,
            'email' => $user->email,
            'status' => $user->statut,
            'language' => $user->langue,
        ];
    }
}
