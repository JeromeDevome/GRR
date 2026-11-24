<?php

namespace Devome\Grr\Api;

use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Contracts\Translation\TranslatorInterface;

/**
 * Démarre le code legacy de GRR pour l'API et authentifie l'appelant par jeton « Bearer ».
 *
 * L'API est sans état : aucune session PHP n'est ouverte. Pour que les contrôles de droits legacy
 * (SecuAccess, verif_*, getUserName()…) s'appliquent à l'identique, $_SESSION est simplement rempli
 * en mémoire pour la durée de la requête.
 */
final class GrrApiContext
{
    /** Réglages d'affichage globaux (misc.inc.php), utilisés par les domaines « valeurs par défaut ». */
    private const PLANNING_DEFAULTS = [
        'resolution' => 1800,
        'morningstarts' => 8,
        'eveningends' => 19,
        'eveningends_minutes' => 0,
        'weekstarts' => 1,
        'twentyfourhour_format' => 1,
        'enable_periods' => 'n',
        'periods_name' => [],
    ];

    private bool $booted = false;
    private ?ApiUser $user = null;
    /** @var array<string, mixed> */
    private array $planningDefaults = self::PLANNING_DEFAULTS;

    public function __construct(
        private readonly TranslatorInterface $translator,
        private readonly ApiTokenManager $tokens,
        #[Autowire('%kernel.debug%')]
        private readonly bool $debug = false,
    ) {
    }

    public function boot(): void
    {
        if (!$this->booted) {
            $this->bootLegacy();
        }

        // Vérifié à chaque appel (le service peut servir plusieurs requêtes dans un même processus)
        if (verif_version()) {
            throw new ApiException(503, 'maintenance', 'La base de données de GRR doit être mise à jour.');
        }
        if ((string) \Settings::get('api_actif') !== '1') {
            throw new ApiException(503, 'api_disabled', 'L\'API REST est désactivée sur ce serveur GRR.');
        }
    }

    private function bootLegacy(): void
    {
        // Variables lues par les fonctions legacy via « global » : elles doivent exister au niveau global
        global $enable_periods, $resolution, $morningstarts, $eveningends, $eveningends_minutes, $weekstarts;
        global $twentyfourhour_format, $periods_name, $display_day, $nb_display_day, $vocab, $locale, $dformat;

        $GLOBALS['grr_symfony'] = true;
        $GLOBALS['grr_debug'] = $this->debug;
        $GLOBALS['grr_symfony_translator'] = $this->translator;
        if (!isset($_SESSION) || !is_array($_SESSION)) {
            $_SESSION = [];
        }

        $projectDir = dirname(__DIR__, 4);
        $workingDirectory = getcwd();
        $bufferLevel = ob_get_level();
        ob_start();
        try {
            (static function (string $file): void {
                require $file;
            })($projectDir.'/include/grr_api_bootstrap.inc.php');
        } finally {
            while (ob_get_level() > $bufferLevel) {
                ob_end_clean();
            }
            if ($workingDirectory !== false) {
                chdir($workingDirectory);
            }
        }

        $this->booted = true;
        foreach (array_keys(self::PLANNING_DEFAULTS) as $name) {
            if (isset($GLOBALS[$name])) {
                $this->planningDefaults[$name] = $GLOBALS[$name];
            }
        }
    }

    /**
     * Authentifie la requête (en-tête « Authorization: Bearer grr_… »).
     */
    public function authenticate(Request $request): ApiUser
    {
        $this->boot();

        $token = self::extractBearer($request);
        if ($token === null) {
            throw ApiException::unauthorized();
        }

        $row = $this->tokens->find($token);
        if ($row === null) {
            throw ApiException::unauthorized('invalid_token', 'Jeton absent, invalide, expiré ou révoqué.');
        }

        $user = $this->loadUser($row['login'], $row['id'], $row['date_expiration']);
        $this->assertLoginAllowed($user, $request);
        $this->tokens->touch($row['id'], $row['date_utilisation']);

        return $this->user = $user;
    }

    /**
     * Ouvre la « session » legacy en mémoire pour un utilisateur dont l'identité vient d'être vérifiée.
     */
    public function loadUser(string $login, int $tokenId = 0, int $tokenExpiration = 0): ApiUser
    {
        $res = grr_sql_query(
            'SELECT login, nom, prenom, email, statut, etat, default_language FROM '.TABLE_PREFIX.'_utilisateurs WHERE login = ?',
            's',
            [$login]
        );
        $row = $res ? $res->fetch_assoc() : null;
        if (!$row || $row['etat'] !== 'actif') {
            throw ApiException::unauthorized('account_disabled', 'Ce compte est inexistant ou désactivé.');
        }

        $langue = $row['default_language'] !== '' ? (string) $row['default_language'] : (string) \Settings::get('default_language');
        $_SESSION = [
            'login' => $row['login'],
            'nom' => $row['nom'],
            'prenom' => $row['prenom'],
            'statut' => $row['statut'],
            'default_language' => $langue,
            'source_login' => 'api',
        ];

        return $this->user = new ApiUser(
            (string) $row['login'],
            (string) $row['nom'],
            (string) $row['prenom'],
            (string) $row['email'],
            (string) $row['statut'],
            $langue,
            $tokenId,
            $tokenExpiration,
        );
    }

    /**
     * Mêmes restrictions que la connexion web : connexions désactivées, plage horaire, adresses IP autorisées.
     */
    public function assertLoginAllowed(ApiUser $user, Request $request): void
    {
        if ($user->statut === 'administrateur') {
            return;
        }

        if ((string) \Settings::get('disable_login') === '1') {
            throw ApiException::forbidden('login_disabled', 'Les connexions sont temporairement désactivées.');
        }

        $ipAllowed = (string) \Settings::get('ip_autorise');
        if ($ipAllowed !== '' && !compare_ip_adr((string) $request->getClientIp(), $ipAllowed)) {
            throw ApiException::forbidden('ip_not_allowed', 'Connexion interdite depuis cette adresse IP.');
        }

        $from = (string) \Settings::get('horaireconnexionde');
        $to = (string) \Settings::get('horaireconnexiona');
        if ($from !== '' && $to !== '') {
            $now = date('H:i');
            if ($now < (new \DateTime($from))->format('H:i') || $now > (new \DateTime($to))->format('H:i')) {
                throw ApiException::forbidden('outside_login_hours', 'Connexion interdite à cette heure.');
            }
        }
    }

    /**
     * Charge les réglages de planning d'un domaine dans les variables globales legacy ($enable_periods,
     * $morningstarts…). get_planning_area_values() ne réinitialise pas ces variables pour les domaines qui
     * utilisent les valeurs par défaut : sans remise à zéro, un domaine hériterait de celles du précédent.
     */
    public function loadAreaPlanning(int $areaId): void
    {
        foreach ($this->planningDefaults as $name => $value) {
            $GLOBALS[$name] = $value;
        }
        get_planning_area_values($areaId);
    }

    /**
     * Exécute du code legacy depuis la racine de GRR (chemins relatifs « ./include/… » des mails, fichiers…).
     * Toute sortie parasite (echo legacy) est écartée pour ne pas corrompre le JSON.
     *
     * @template T
     * @param callable(): T $callback
     * @return T
     */
    public function inProjectDir(callable $callback): mixed
    {
        $workingDirectory = getcwd();
        $bufferLevel = ob_get_level();
        chdir(dirname(__DIR__, 4));
        ob_start();
        try {
            return $callback();
        } finally {
            while (ob_get_level() > $bufferLevel) {
                ob_end_clean();
            }
            if ($workingDirectory !== false) {
                chdir($workingDirectory);
            }
        }
    }

    public function user(): ApiUser
    {
        if ($this->user === null) {
            throw ApiException::unauthorized();
        }

        return $this->user;
    }

    public function tokens(): ApiTokenManager
    {
        return $this->tokens;
    }

    public static function extractBearer(Request $request): ?string
    {
        $header = (string) $request->headers->get('Authorization', '');
        if (preg_match('/^Bearer\s+(\S+)$/i', trim($header), $matches)) {
            return $matches[1];
        }

        // Repli pour les hébergements qui ne transmettent pas l'en-tête Authorization à PHP
        $fallback = (string) $request->headers->get('X-GRR-Token', '');

        return $fallback !== '' ? $fallback : null;
    }
}
