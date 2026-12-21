<?php

namespace Devome\Grr\Service;

use Settings;

/**
 * Désinscription des notifications par mail, sans connexion.
 *
 * Le lien placé dans les mails (variable %liendesinscription%) contient l'adresse du destinataire, signée (HMAC)
 * avec une clé propre à la base : aucun stockage par mail n'est nécessaire. La clé est en base, et non APP_SECRET,
 * car les mails partent aussi de l'administration et des tâches cron, où APP_SECRET peut être différent ou absent.
 *
 * La désinscription active « Désactiver l'envoi de mail à cet utilisateur » (desactive_mail) sur les comptes ayant cette adresse.
 * Appelé aussi par include/mail.class.php, hors Symfony : méthodes statiques, sans injection.
 */
final class MailUnsubscribe
{
    public const VARIABLE = '%liendesinscription%';
    private const KEY_SETTING = 'mail_desinscription_cle';

    /**
     * Seuls les mails qui tiennent compte de desactive_mail proposent le lien : notifications de réservation et rappel
     * hebdomadaire. Les autres (mot de passe oublié, création de compte, contact…) sont envoyés dans tous les cas.
     */
    public static function appliesTo(string $template): bool
    {
        return preg_match('/^mails_(?:resa_|hebdo)/', $template) === 1;
    }

    /** URL de désinscription, '' si l'adresse ne correspond à aucun compte ou si l'URL de GRR n'est pas renseignée. */
    public static function url(string $email): string
    {
        if ($email === '' || trim((string) Settings::get('grr_url')) === '' || !self::accountExists($email)) {
            return '';
        }
        $key = self::key(true);

        return $key === '' ? '' : traite_grr_url('desinscription', 'y').'?token='.self::createToken($email, $key);
    }

    /** Adresse portée par le jeton s'il est valide et correspond toujours à un compte, sinon null. */
    public static function emailFromToken(string $token): ?string
    {
        $email = self::readToken($token, self::key(false));

        return $email !== null && self::accountExists($email) ? $email : null;
    }

    public static function unsubscribe(string $email): void
    {
        if (grr_sql_command('UPDATE '.TABLE_PREFIX.'_utilisateurs SET desactive_mail=1 WHERE email=?', 's', [$email]) < 0) {
            throw new \RuntimeException('Unable to unsubscribe from the emails: '.grr_sql_error());
        }
    }

    /**
     * Vrai si l'adresse a un compte et que l'envoi de mail est désactivé sur tous ses comptes. Contrôle fait à l'envoi :
     * certaines adresses (champs additionnels, bénéficiaire extérieur) ne viennent pas de la table des utilisateurs.
     */
    public static function isUnsubscribed(string $email): bool
    {
        return self::accountExists($email)
            && (int) grr_sql_query1('SELECT COUNT(*) FROM '.TABLE_PREFIX.'_utilisateurs WHERE email=? AND desactive_mail=0', 's', [$email]) === 0;
    }

    public static function createToken(string $email, string $key): string
    {
        return rtrim(strtr(base64_encode($email), '+/', '-_'), '=').'.'.self::signature($email, $key);
    }

    public static function readToken(string $token, string $key): ?string
    {
        $parts = explode('.', $token);
        if ($key === '' || count($parts) !== 2) {
            return null;
        }
        $email = base64_decode(strtr($parts[0], '-_', '+/'), true);
        if (!is_string($email) || $email === '' || !hash_equals(self::signature($email, $key), $parts[1])) {
            return null;
        }

        return $email;
    }

    private static function signature(string $email, string $key): string
    {
        return hash_hmac('sha256', 'grr-mail-unsubscribe|'.$email, $key);
    }

    private static function accountExists(string $email): bool
    {
        return (int) grr_sql_query1('SELECT COUNT(*) FROM '.TABLE_PREFIX.'_utilisateurs WHERE email=?', 's', [$email]) > 0;
    }

    /** Clé de signature, créée au premier envoi. */
    private static function key(bool $create): string
    {
        $key = (string) Settings::get(self::KEY_SETTING);
        if ($key === '' && $create) {
            // IGNORE puis relecture : deux envois simultanés doivent utiliser la même clé
            grr_sql_command('INSERT IGNORE INTO '.TABLE_PREFIX.'_setting SET NAME=?, VALUE=?', 'ss', [self::KEY_SETTING, bin2hex(random_bytes(32))]);
            $stored = (string) grr_sql_query1('SELECT VALUE FROM '.TABLE_PREFIX.'_setting WHERE NAME=?', 's', [self::KEY_SETTING]);
            $key = strlen($stored) === 64 ? $stored : '';
            Settings::$grrSettings[self::KEY_SETTING] = $key;
        }

        return $key;
    }
}
