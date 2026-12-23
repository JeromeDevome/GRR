<?php

namespace Devome\Grr\Controller;

use Devome\Grr\Service\DoubleAuth;
use Devome\Grr\Service\GrrApplicationContext;
use Symfony\Component\HttpFoundation\Cookie;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;
use Symfony\Contracts\Translation\TranslatorInterface;
use Twig\Environment;

/**
 * Saisie du code de double authentification, entre la vérification du mot de passe (LoginController)
 * et l'ouverture de la session. La session PHP ne contient ici que la demande en cours, jamais l'identifiant connecté.
 */
final class DoubleAuthController
{
    public const CLE_SESSION = 'grr_double_auth';

    public function __construct(
        private readonly Environment $twig,
        private readonly GrrApplicationContext $applicationContext,
        private readonly TranslatorInterface $translator,
    ) {
    }

    public function index(Request $request): Response
    {
        $bootstrap = $this->applicationContext->boot();
        $context = $bootstrap['context'];
        global $d, $vocab;
        $d = $context['d'] ?? [];
        $vocab = $context['vocab'] ?? [];

        $enCours = $_SESSION[self::CLE_SESSION] ?? null;
        if (!is_array($enCours) || getUserName() !== '') {
            unset($_SESSION[self::CLE_SESSION]);

            return new RedirectResponse('./login', Response::HTTP_FOUND, $bootstrap['headers']);
        }

        $cle = (string) $enCours['cle'];
        $erreur = '';
        $info = '';
        if ($request->isMethod('POST')) {
            if ($this->champ($request, 'action') === 'renvoyer') {
                $erreur = DoubleAuth::renvoyer($cle);
                $info = $erreur === '' ? 'double_auth_renvoye' : '';
            } else {
                $resultat = DoubleAuth::verifier($cle, $this->champ($request, 'code'));
                $erreur = $resultat['erreur'];
                if ($erreur === '') {
                    return $this->ouvrirSession($request, $bootstrap, $resultat['login'], (string) $enCours['url']);
                }
            }
        }

        $demande = DoubleAuth::demande($cle);
        $utilisateur = $demande === null ? null : DoubleAuth::utilisateur($demande['login']);
        if ($utilisateur === null) {
            unset($_SESSION[self::CLE_SESSION]);
            $erreur = $erreur ?: 'double_auth_expire';
        }
        $parMail = $demande !== null && $demande['methode'] === DoubleAuth::METHODE_MAIL;

        return new Response(
            $this->twig->render('doubleauth.twig', [
                'd' => $d,
                'settings' => $context['AllSettings'] ?? [],
                'erreur' => $erreur === '' ? '' : $this->translator->trans($erreur, ['%duree%' => grr_connexion_duree_blocage()]),
                'info' => $info === '' ? '' : $this->translator->trans($info),
                'saisie' => $utilisateur !== null,
                'parMail' => $parMail,
                'email' => $parMail && $utilisateur !== null ? DoubleAuth::masquerEmail($utilisateur['email']) : '',
                'consigne' => $utilisateur !== null && !$parMail ? (DoubleAuth::methodes($utilisateur)[$demande['methode']]['consigne'] ?? '') : '',
                'longueur' => DoubleAuth::LONGUEUR_CODE,
                'duree' => DoubleAuth::VALIDITE_MINUTES,
                'joursConfiance' => DoubleAuth::joursConfiance(),
            ]),
            $bootstrap['status'],
            $bootstrap['headers'] + ['Cache-Control' => 'no-store'],
        );
    }

    private function ouvrirSession(Request $request, array $bootstrap, string $login, string $url): Response
    {
        $context = $bootstrap['context'];
        $resultat = (string) grr_session_double_auth($login);
        session_write_close();
        if ($resultat !== '1' && $resultat !== '12') {
            return new RedirectResponse('./login', Response::HTTP_FOUND, $this->entetes($bootstrap['headers']));
        }

        if ($resultat === '12') {
            $cible = './account?pc=changemdp';
        } else {
            nettoieLogConnexion($context['gc_nbMaxJoursLogConnexion'] ?? 365);
            nettoieLogEmail($context['gc_nbMaxJoursLogEmail'] ?? 365);
            $cible = $url !== '' && is_safe_redirect($url) ? $url : './'.htmlspecialchars_decode(page_accueil());
        }

        $reponse = new RedirectResponse($cible, Response::HTTP_FOUND, $this->entetes($bootstrap['headers']));
        $jeton = $this->champ($request, 'confiance') === '1' ? DoubleAuth::ajouterAppareil($login) : '';
        if ($jeton !== '') {
            // Limité au dossier de GRR : plusieurs installations peuvent partager le même domaine
            $chemin = (string) parse_url($request->getRequestUri(), PHP_URL_PATH);
            $dossier = substr($chemin, 0, (int) strrpos($chemin, '/') + 1);
            $memeSite = strtolower((string) grr_sessionSameSite());
            $reponse->headers->setCookie(Cookie::create(
                DoubleAuth::COOKIE_APPAREIL,
                $jeton,
                time() + DoubleAuth::joursConfiance() * 86400,
                $dossier !== '' ? $dossier : '/',
                null,
                (bool) grr_sessionCookieSecure(),
                true,
                false,
                in_array($memeSite, ['lax', 'strict', 'none'], true) ? $memeSite : 'lax',
            ));
        }

        return $reponse;
    }

    private function champ(Request $request, string $nom): string
    {
        try {
            return $request->request->getString($nom);
        } catch (\InvalidArgumentException $exception) {
            throw new BadRequestHttpException(sprintf('The "%s" parameter must be a string.', $nom), $exception);
        }
    }

    /** Ajoute les en-têtes émis par PHP depuis le démarrage (nouveau cookie de session). */
    private function entetes(array $headers): array
    {
        foreach (headers_list() as $ligne) {
            $separateur = strpos($ligne, ':');
            if ($separateur !== false) {
                $headers[trim(substr($ligne, 0, $separateur))][] = trim(substr($ligne, $separateur + 1));
            }
        }
        header_remove();

        return $headers;
    }
}
