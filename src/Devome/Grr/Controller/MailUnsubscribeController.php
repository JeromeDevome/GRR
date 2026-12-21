<?php

namespace Devome\Grr\Controller;

use Devome\Grr\Service\GrrApplicationContext;
use Devome\Grr\Service\MailUnsubscribe;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;
use Twig\Environment;

/**
 * Désinscription des notifications par mail depuis le lien reçu, sans connexion.
 *
 * Le lien (GET) n'affiche qu'une demande de confirmation : les antivirus et les webmails ouvrent
 * les liens automatiquement, ce qui désinscrirait l'utilisateur à son insu.
 */
final class MailUnsubscribeController
{
    public function __construct(
        private readonly Environment $twig,
        private readonly GrrApplicationContext $applicationContext,
    ) {
    }

    public function index(Request $request): Response
    {
        $bootstrap = $this->applicationContext->boot();
        $context = $bootstrap['context'];
        global $d;
        $d = $context['d'] ?? [];

        try {
            $token = ($request->isMethod('POST') ? $request->request : $request->query)->getString('token', '');
        } catch (\InvalidArgumentException $exception) {
            throw new BadRequestHttpException('The "token" field must be a string.', $exception);
        }

        $email = MailUnsubscribe::emailFromToken($token);
        $d['token'] = $token;
        $d['email'] = $email;
        $d['etape'] = $email === null ? 'invalide' : 'confirmation';

        if ($email !== null && $request->isMethod('POST')) {
            VerifyModeDemo();
            MailUnsubscribe::unsubscribe($email);
            $d['etape'] = 'termine';
        }

        // Le jeton ne doit pas fuiter vers d'autres sites via l'en-tête Referer
        $headers = $bootstrap['headers'];
        $headers['Referrer-Policy'] = 'no-referrer';

        return new Response(
            $this->twig->render('desinscription.twig', [
                'd' => $d,
                'settings' => $context['AllSettings'] ?? [],
            ]),
            $bootstrap['status'],
            $headers,
        );
    }
}
