<?php

namespace Devome\Grr\Service;

use Email;
use Hook;
use Pages;
use Settings;

/**
 * Double authentification : second facteur demandé après l'identifiant et le mot de passe
 * (comptes locaux, LDAP et IMAP ; jamais en SSO, où le fournisseur d'identité gère sa propre politique).
 *
 * Méthode intégrée : code à usage unique envoyé par mail. Les modules peuvent en ajouter d'autres avec trois points
 * d'accroche ; ils échangent avec GRR par la variable globale $hookDoubleAuth :
 *  - hookDoubleAuthMethodes : array('login', 'methodes') ; le module ajoute
 *      $hookDoubleAuth['methodes']['<code>'] = array('libelle' => texte, 'consigne' => texte affiché à la saisie du code,
 *      'configuree' => true si ce compte a terminé l'activation) ; <code> : lettres minuscules, chiffres et _ (50 maximum) ;
 *  - hookDoubleAuthVerifier : array('login', 'methode', 'code', 'valide') ; si « methode » est la sienne et que le code est
 *      bon, le module met $hookDoubleAuth['valide'] à true (à lui de refuser un code déjà utilisé) ;
 *  - hookDoubleAuthReinitialiser : array('login') ; le module efface ses données pour ce compte.
 * Un quatrième, hookDoubleAuthCompte, ajoute du HTML ($CtnHook) à la page « Double authentification » du compte.
 *
 * Secours si plus personne ne peut se connecter : $gc_double_auth_desactive = true; dans personnalisation/configperso.inc.php.
 */
final class DoubleAuth
{
    /** Réglage double_auth */
    public const MODE_DESACTIVE = 0;
    public const MODE_FACULTATIF = 1;
    public const MODE_ADMINISTRATEURS = 2;
    public const MODE_TOUS = 3;

    public const METHODE_MAIL = 'mail';
    public const MODELE_MAIL = 'mails_doubleauth';

    public const LONGUEUR_CODE = 6;
    public const VALIDITE_MINUTES = 15;
    /** Essais autorisés pour une même demande */
    public const ESSAIS_MAX = 5;
    /** Limites par compte et par heure, toutes adresses confondues */
    public const ESSAIS_MAX_HEURE = 20;
    public const ENVOIS_MAX_HEURE = 10;
    /** Délai entre deux envois, en secondes */
    public const DELAI_RENVOI = 60;

    public const COOKIE_APPAREIL = 'grr_appareil';
    public const CONFIANCE_DEFAUT = 30;
    public const CONFIANCE_MAX = 365;

    public static function mode(): int
    {
        if (!empty($GLOBALS['gc_double_auth_desactive'])) {
            return self::MODE_DESACTIVE;
        }
        $mode = (int) Settings::get('double_auth');

        return $mode >= self::MODE_DESACTIVE && $mode <= self::MODE_TOUS ? $mode : self::MODE_DESACTIVE;
    }

    /** Durée de confiance d'un appareil, en jours (0 : fonction désactivée) */
    public static function joursConfiance(): int
    {
        $jours = Settings::get('double_auth_confiance');

        return $jours === null || $jours === '' ? self::CONFIANCE_DEFAUT : max(0, min(self::CONFIANCE_MAX, (int) $jours));
    }

    public static function mailDisponible(): bool
    {
        return !in_array((string) Settings::get('grr_mail_method'), ['', 'bloque'], true);
    }

    public static function obligatoire(string $statut, ?int $mode = null): bool
    {
        $mode ??= self::mode();

        return $mode === self::MODE_TOUS
            || ($mode === self::MODE_ADMINISTRATEURS && in_array($statut, ['administrateur', 'gestionnaire_utilisateur'], true));
    }

    /** @return array{login: string, nom: string, prenom: string, email: string, password: string, statut: string, double_auth: string}|null */
    public static function utilisateur(string $login): ?array
    {
        $res = grr_sql_query('SELECT login, nom, prenom, email, password, statut, double_auth FROM '.TABLE_PREFIX."_utilisateurs WHERE login = ? AND etat != 'inactif'", 's', [$login]);
        if (!$res) {
            throw new \RuntimeException('Double authentification : lecture du compte impossible.');
        }
        $row = grr_sql_count($res) === 1 ? grr_sql_row($res, 0) : null;
        grr_sql_free($res);

        return $row ? array_combine(['login', 'nom', 'prenom', 'email', 'password', 'statut', 'double_auth'], array_map('strval', array_values($row))) : null;
    }

    /** Le second facteur doit-il être demandé pour cette connexion ? */
    public static function requise(string $login): bool
    {
        $mode = self::mode();
        if ($mode === self::MODE_DESACTIVE) {
            return false;
        }
        $utilisateur = self::utilisateur($login);
        if ($utilisateur === null) {
            return true; // cas anormal : on n'ouvre pas la session
        }

        return ($utilisateur['double_auth'] !== '' || self::obligatoire($utilisateur['statut'], $mode))
            && !self::appareilDeConfiance($utilisateur);
    }

    /* ---------- Méthodes ---------- */

    /**
     * Méthodes utilisables par ce compte.
     *
     * @return array<string, array{libelle: string, consigne: string, configuree: bool}>
     */
    public static function methodes(array $utilisateur): array
    {
        $methodes = [];
        if (self::mailDisponible() && $utilisateur['email'] !== '') {
            $methodes[self::METHODE_MAIL] = ['libelle' => get_vocab('double_auth_methode_mail'), 'consigne' => '', 'configuree' => true];
        }
        $reponse = self::appelModules('hookDoubleAuthMethodes', ['login' => $utilisateur['login'], 'methodes' => []]);
        foreach (is_array($reponse['methodes'] ?? null) ? $reponse['methodes'] : [] as $code => $methode) {
            if ($code === self::METHODE_MAIL || !is_array($methode) || preg_match('/^[a-z0-9_]{1,50}$/', (string) $code) !== 1) {
                continue;
            }
            $methodes[(string) $code] = [
                'libelle' => (string) ($methode['libelle'] ?? $code),
                'consigne' => (string) ($methode['consigne'] ?? ''),
                'configuree' => ($methode['configuree'] ?? false) === true,
            ];
        }

        return $methodes;
    }

    /** Méthode à utiliser : celle du compte, sinon le mail, sinon une méthode de module activée ; null si aucune. */
    public static function methodeActive(array $utilisateur, ?array $methodes = null): ?string
    {
        $methodes = array_filter($methodes ?? self::methodes($utilisateur), static fn (array $m): bool => $m['configuree']);
        if (isset($methodes[$utilisateur['double_auth']])) {
            return $utilisateur['double_auth'];
        }

        return isset($methodes[self::METHODE_MAIL]) ? self::METHODE_MAIL : (array_key_first($methodes) === null ? null : (string) array_key_first($methodes));
    }

    /** Méthode choisie par le compte ('' : aucune). Un module l'appelle à la fin de son activation. */
    public static function definirMethode(string $login, string $methode): bool
    {
        if ($methode === '') {
            self::oublierAppareils($login);
        }

        return grr_sql_command('UPDATE '.TABLE_PREFIX.'_utilisateurs SET double_auth = ? WHERE login = ?', 'ss', [$methode, $login]) >= 0;
    }

    /** Remise à zéro par un administrateur (téléphone perdu…) : méthode, appareils de confiance, données des modules. */
    public static function reinitialiser(string $login): bool
    {
        $ok = self::definirMethode($login, '');
        grr_sql_command('DELETE FROM '.TABLE_PREFIX.'_double_auth_code WHERE login = ?', 's', [$login]);
        self::appelModules('hookDoubleAuthReinitialiser', ['login' => $login]);

        return $ok;
    }

    /* ---------- Demandes de code ---------- */

    /**
     * Crée une demande et envoie le code si la méthode est le mail.
     *
     * @return array{erreur: string, cle: string, methode: string} erreur : '' ou clé de traduction
     */
    public static function demarrer(string $login, ?string $methode = null): array
    {
        $echec = static fn (string $erreur): array => ['erreur' => $erreur, 'cle' => '', 'methode' => ''];
        $utilisateur = self::utilisateur($login);
        $methode ??= $utilisateur === null ? null : self::methodeActive($utilisateur);
        if ($utilisateur === null || $methode === null) {
            return $echec('double_auth_impossible');
        }

        $maintenant = time();
        // Les demandes sont gardées une heure pour appliquer les limites par compte
        grr_sql_command('DELETE FROM '.TABLE_PREFIX.'_double_auth_code WHERE date_creation < ?', 'i', [$maintenant - 3600]);
        if (self::totalHeure($utilisateur['login'], 'essais') >= self::ESSAIS_MAX_HEURE) {
            return $echec('double_auth_trop_demandes');
        }

        $cle = bin2hex(random_bytes(32));
        $id = hash('sha256', $cle);
        $cree = grr_sql_command(
            'INSERT INTO '.TABLE_PREFIX.'_double_auth_code (id, login, methode, code_hash, date_creation, date_expiration, date_envoi, essais, envois) VALUES (?, ?, ?, ?, ?, ?, 0, 0, 0)',
            'ssssii',
            [$id, $utilisateur['login'], $methode, '', $maintenant, $maintenant + self::VALIDITE_MINUTES * 60]
        );
        if ($cree !== 1) {
            throw new \RuntimeException('Double authentification : enregistrement de la demande impossible.');
        }
        if ($methode === self::METHODE_MAIL) {
            $erreur = self::envoyerCode($id, $utilisateur);
            if ($erreur !== '') {
                return $echec($erreur);
            }
        }

        return ['erreur' => '', 'cle' => $cle, 'methode' => $methode];
    }

    /** @return array{id: string, login: string, methode: string, code_hash: string, date_expiration: int, date_envoi: int}|null */
    public static function demande(string $cle): ?array
    {
        if (preg_match('/^[a-f0-9]{64}$/', $cle) !== 1) {
            return null;
        }
        $res = grr_sql_query(
            'SELECT id, login, methode, code_hash, date_expiration, date_envoi FROM '.TABLE_PREFIX.'_double_auth_code WHERE id = ? AND date_expiration > ? AND essais < ?',
            'sii',
            [hash('sha256', $cle), time(), self::ESSAIS_MAX]
        );
        $row = $res && grr_sql_count($res) === 1 ? grr_sql_row($res, 0) : null;
        if (!$row) {
            return null;
        }

        return [
            'id' => (string) $row[0], 'login' => (string) $row[1], 'methode' => (string) $row[2],
            'code_hash' => (string) $row[3], 'date_expiration' => (int) $row[4], 'date_envoi' => (int) $row[5],
        ];
    }

    /** Nouveau code pour une demande en cours (l'ancien n'est plus valable) ; renvoie '' ou une clé de traduction. */
    public static function renvoyer(string $cle): string
    {
        $demande = self::demande($cle);
        $utilisateur = $demande === null ? null : self::utilisateur($demande['login']);
        if ($utilisateur === null || $demande['methode'] !== self::METHODE_MAIL) {
            return 'double_auth_expire';
        }
        if ($demande['date_envoi'] > time() - self::DELAI_RENVOI) {
            return 'double_auth_attente';
        }

        return self::envoyerCode($demande['id'], $utilisateur);
    }

    /**
     * Vérifie un code ; une demande validée est supprimée (usage unique).
     *
     * @return array{erreur: string, login: string, methode: string} erreur : '' ou clé de traduction
     */
    public static function verifier(string $cle, string $code): array
    {
        $demande = self::demande($cle);
        if ($demande === null) {
            return ['erreur' => 'double_auth_expire', 'login' => '', 'methode' => ''];
        }
        $retour = static fn (string $erreur): array => ['erreur' => $erreur, 'login' => $demande['login'], 'methode' => $demande['methode']];
        if (grr_connexion_bloquee($demande['login'])) {
            return $retour('compte_bloque_echecs');
        }
        if (self::totalHeure($demande['login'], 'essais') >= self::ESSAIS_MAX_HEURE) {
            return $retour('double_auth_trop_demandes');
        }

        // L'essai est compté avant la vérification : des requêtes simultanées ne dépassent pas la limite
        $compte = grr_sql_command(
            'UPDATE '.TABLE_PREFIX.'_double_auth_code SET essais = essais + 1 WHERE id = ? AND essais < ? AND date_expiration > ?',
            'sii',
            [$demande['id'], self::ESSAIS_MAX, time()]
        );
        if ($compte !== 1) {
            return $retour('double_auth_expire');
        }

        $code = (string) preg_replace('/\s+/', '', $code);
        if ($demande['methode'] === self::METHODE_MAIL) {
            $valide = $demande['code_hash'] !== '' && password_verify($code, $demande['code_hash']);
        } else {
            $reponse = $code === '' ? [] : self::appelModules('hookDoubleAuthVerifier', [
                'login' => $demande['login'], 'methode' => $demande['methode'], 'code' => $code, 'valide' => false,
            ]);
            $valide = ($reponse['valide'] ?? false) === true;
        }
        if (!$valide) {
            grr_connexion_echec($demande['login']);

            return $retour(self::demande($cle) === null ? 'double_auth_expire' : 'double_auth_incorrect');
        }

        // Une seule requête peut consommer la demande
        if (grr_sql_command('DELETE FROM '.TABLE_PREFIX.'_double_auth_code WHERE id = ?', 's', [$demande['id']]) !== 1) {
            return $retour('double_auth_expire');
        }

        return $retour('');
    }

    /** Adresse partiellement masquée : je***@exemple.fr */
    public static function masquerEmail(string $email): string
    {
        $position = strrpos($email, '@');
        if ($position === false) {
            return '***';
        }

        return mb_substr(substr($email, 0, $position), 0, $position > 3 ? 2 : 1).'***'.substr($email, $position);
    }

    /* ---------- Appareils de confiance ---------- */

    /** Enregistre l'appareil et renvoie la valeur du cookie, '' si la fonction est désactivée. */
    public static function ajouterAppareil(string $login): string
    {
        $jours = self::joursConfiance();
        $utilisateur = self::utilisateur($login);
        if ($jours === 0 || $utilisateur === null) {
            return '';
        }
        $jeton = bin2hex(random_bytes(32));
        $maintenant = time();
        grr_sql_command('DELETE FROM '.TABLE_PREFIX.'_double_auth_appareil WHERE date_expiration < ?', 'i', [$maintenant]);
        $ajoute = grr_sql_command(
            'INSERT INTO '.TABLE_PREFIX.'_double_auth_appareil (id, login, empreinte, date_creation, date_expiration, ip, navigateur) VALUES (?, ?, ?, ?, ?, ?, ?)',
            'sssiiss',
            [
                hash('sha256', $jeton), $utilisateur['login'], self::empreinte($utilisateur), $maintenant, $maintenant + $jours * 86400,
                substr((string) ($_SERVER['REMOTE_ADDR'] ?? ''), 0, 45),
                mb_substr(mb_scrub((string) ($_SERVER['HTTP_USER_AGENT'] ?? '')), 0, 200),
            ]
        );

        return $ajoute === 1 ? $jeton : '';
    }

    /** @return list<array{date_creation: int, date_expiration: int, ip: string, navigateur: string}> */
    public static function appareils(string $login): array
    {
        $appareils = [];
        $res = grr_sql_query('SELECT date_creation, date_expiration, ip, navigateur FROM '.TABLE_PREFIX.'_double_auth_appareil WHERE login = ? AND date_expiration > ? ORDER BY date_creation DESC', 'si', [$login, time()]);
        for ($i = 0; $res && ($row = grr_sql_row($res, $i)); ++$i) {
            $appareils[] = ['date_creation' => (int) $row[0], 'date_expiration' => (int) $row[1], 'ip' => (string) $row[2], 'navigateur' => (string) $row[3]];
        }

        return $appareils;
    }

    public static function oublierAppareils(string $login): void
    {
        grr_sql_command('DELETE FROM '.TABLE_PREFIX.'_double_auth_appareil WHERE login = ?', 's', [$login]);
    }

    /** Après une suppression de comptes : un identifiant recréé ne doit pas hériter des appareils de confiance. */
    public static function purgerComptesSupprimes(): void
    {
        foreach (['_double_auth_appareil', '_double_auth_code'] as $table) {
            grr_sql_command('DELETE FROM '.TABLE_PREFIX.$table.' WHERE login NOT IN (SELECT login FROM '.TABLE_PREFIX.'_utilisateurs)');
        }
    }

    private static function appareilDeConfiance(array $utilisateur): bool
    {
        $jeton = $_COOKIE[self::COOKIE_APPAREIL] ?? null;
        if (self::joursConfiance() === 0 || !is_string($jeton) || preg_match('/^[a-f0-9]{64}$/', $jeton) !== 1) {
            return false;
        }
        // La durée en vigueur s'applique aussi aux appareils déjà enregistrés
        $empreinte = grr_sql_query1(
            'SELECT empreinte FROM '.TABLE_PREFIX.'_double_auth_appareil WHERE id = ? AND login = ? AND date_expiration > ? AND date_creation > ?',
            'ssii',
            [hash('sha256', $jeton), $utilisateur['login'], time(), time() - self::joursConfiance() * 86400]
        );

        return is_string($empreinte) && hash_equals(self::empreinte($utilisateur), $empreinte);
    }

    /** Change avec le mot de passe local : les appareils de confiance sont alors oubliés. */
    private static function empreinte(array $utilisateur): string
    {
        return hash('sha256', 'grr-appareil|'.$utilisateur['password']);
    }

    /* ---------- Mails ---------- */

    /** Mail de contrôle, envoyé avant d'activer la fonction ; renvoie true si le serveur l'a accepté. */
    public static function testerEnvoi(string $email): bool
    {
        return self::mailDisponible() && self::envoyer($email, get_vocab('double_auth_titre'), get_vocab('double_auth_admin_test_message'), '');
    }

    private static function envoyerCode(string $id, array $utilisateur): string
    {
        if (!self::mailDisponible() || $utilisateur['email'] === '') {
            return 'double_auth_impossible';
        }
        if (self::totalHeure($utilisateur['login'], 'envois') >= self::ENVOIS_MAX_HEURE) {
            return 'double_auth_trop_demandes';
        }

        $code = str_pad((string) random_int(0, 10 ** self::LONGUEUR_CODE - 1), self::LONGUEUR_CODE, '0', STR_PAD_LEFT);
        $maintenant = time();
        $enregistre = grr_sql_command(
            'UPDATE '.TABLE_PREFIX.'_double_auth_code SET code_hash = ?, date_envoi = ?, date_expiration = ?, envois = envois + 1 WHERE id = ?',
            'siis',
            [password_hash($code, PASSWORD_DEFAULT), $maintenant, $maintenant + self::VALIDITE_MINUTES * 60, $id]
        );
        if ($enregistre !== 1) {
            return 'double_auth_envoi_erreur';
        }

        self::chargerMails();
        $langue = (string) ($GLOBALS['locale'] ?? '') ?: (string) Settings::get('default_language');
        $modele = Pages::getMail(self::MODELE_MAIL, $langue);
        if ($modele === null) {
            return 'double_auth_envoi_erreur';
        }
        $codes = [
            '%code%' => $code,
            '%dureevalidite%' => (string) self::VALIDITE_MINUTES,
            '%identifiant%' => $utilisateur['login'],
            '%nom%' => $utilisateur['nom'],
            '%prenom%' => $utilisateur['prenom'],
            '%nomdusite%' => (string) Settings::get('title_home_page'),
            '%nometablissement%' => (string) Settings::get('company'),
            '%urlgrr%' => traite_grr_url('', 'y'),
            '%webmasteremail%' => (string) Settings::get('webmaster_email'),
        ];

        return self::envoyer($utilisateur['email'], strtr($modele[0], $codes), strtr($modele[1], $codes), self::MODELE_MAIL.'_'.$langue, $code)
            ? '' : 'double_auth_envoi_erreur';
    }

    private static function envoyer(string $email, string $sujet, string $message, string $modele, string $secret = ''): bool
    {
        self::chargerMails();
        try {
            $resultat = Email::Envois($email, $sujet, $message, (string) Settings::get('grr_mail_from'), '', '', '', $modele, null, null, $secret);
        } catch (\Throwable $e) {
            error_log('GRR double authentification : envoi du mail impossible - '.$e->getMessage());

            return false;
        }

        return !empty($resultat['success']);
    }

    private static function chargerMails(): void
    {
        $projectDir = dirname(__DIR__, 4);
        require_once $projectDir.'/include/pages.class.php';
        require_once $projectDir.'/include/mail.class.php';
        if (!is_array(Pages::$grrPages)) {
            Pages::load();
        }
    }

    /* ---------- Outils ---------- */

    /** @param 'essais'|'envois' $colonne */
    private static function totalHeure(string $login, string $colonne): int
    {
        return (int) grr_sql_query1('SELECT COALESCE(SUM('.$colonne.'), 0) FROM '.TABLE_PREFIX.'_double_auth_code WHERE login = ? AND date_creation > ?', 'si', [$login, time() - 3600]);
    }

    /** Appelle un point d'accroche ; un module en erreur est ignoré et ne valide donc jamais un code. */
    private static function appelModules(string $hook, array $donnees): array
    {
        global $hookDoubleAuth;

        if (!class_exists('Hook')) {
            require_once dirname(__DIR__, 4).'/include/hook.class.php';
        }
        $hookDoubleAuth = $donnees;
        try {
            Hook::Appel($hook);
            $reponse = is_array($hookDoubleAuth) ? $hookDoubleAuth : [];
        } catch (\Throwable $e) {
            error_log('GRR '.$hook.' : '.$e->getMessage());
            $reponse = [];
        }
        $hookDoubleAuth = null;

        return $reponse;
    }
}
