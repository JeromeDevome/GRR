<?php

namespace Devome\Grr\Api;

/**
 * Jetons d'accès à l'API (table _api_token).
 *
 * Seule l'empreinte SHA-256 du jeton est stockée : un vol de la base ne permet pas de se connecter.
 * Le jeton est aussi lié à l'empreinte du mot de passe enregistré au moment de sa création :
 * un changement de mot de passe révoque de fait tous les jetons de l'utilisateur.
 *
 * Nécessite que GrrApiContext::boot() ait été appelé (connexion à la base, TABLE_PREFIX).
 */
final class ApiTokenManager
{
    public const PREFIX = 'grr_';
    public const DEFAULT_TTL_DAYS = 30;
    public const MAX_TTL_DAYS = 365;

    /** Échecs de connexion tolérés par adresse IP sur la fenêtre ci-dessous. */
    public const MAX_FAILURES = 10;
    public const FAILURE_WINDOW = 900;

    /** Inutile de réécrire la date de dernière utilisation à chaque requête. */
    private const TOUCH_INTERVAL = 300;

    /**
     * @return array{token: string, id: int, expires_at: int}
     */
    public function issue(string $login, string $deviceName, string $ip): array
    {
        $this->purgeExpired();

        $token = self::PREFIX.bin2hex(random_bytes(32));
        $now = time();
        $expiresAt = $now + $this->ttlDays() * 86400;

        $result = grr_sql_command(
            'INSERT INTO '.TABLE_PREFIX.'_api_token (login, token_hash, empreinte, nom, date_creation, date_utilisation, date_expiration, ip) VALUES (?, ?, ?, ?, ?, ?, ?, ?)',
            'ssssiiis',
            [$login, self::hash($token), $this->passwordFingerprint($login), mb_substr($deviceName, 0, 100), $now, $now, $expiresAt, mb_substr($ip, 0, 45)]
        );
        if ($result < 1) {
            throw new \RuntimeException('Impossible d\'enregistrer le jeton d\'API.');
        }

        return ['token' => $token, 'id' => (int) grr_sql_insert_id(), 'expires_at' => $expiresAt];
    }

    /**
     * Retrouve un jeton valide (non expiré, mot de passe inchangé).
     *
     * @return array{id: int, login: string, date_expiration: int, date_utilisation: int}|null
     */
    public function find(string $token): ?array
    {
        if (!self::looksLikeToken($token)) {
            return null;
        }

        $res = grr_sql_query(
            'SELECT id, login, empreinte, date_expiration, date_utilisation FROM '.TABLE_PREFIX.'_api_token WHERE token_hash = ? AND date_expiration > ?',
            'si',
            [self::hash($token), time()]
        );
        if (!$res || !($row = $res->fetch_assoc())) {
            return null;
        }

        if (!hash_equals((string) $row['empreinte'], $this->passwordFingerprint((string) $row['login']))) {
            $this->revoke((int) $row['id']);

            return null;
        }

        return [
            'id' => (int) $row['id'],
            'login' => (string) $row['login'],
            'date_expiration' => (int) $row['date_expiration'],
            'date_utilisation' => (int) $row['date_utilisation'],
        ];
    }

    public function touch(int $id, int $lastUse): void
    {
        $now = time();
        if ($now - $lastUse < self::TOUCH_INTERVAL) {
            return;
        }
        grr_sql_command('UPDATE '.TABLE_PREFIX.'_api_token SET date_utilisation = ? WHERE id = ?', 'ii', [$now, $id]);
    }

    public function revoke(int $id): void
    {
        grr_sql_command('DELETE FROM '.TABLE_PREFIX.'_api_token WHERE id = ?', 'i', [$id]);
    }

    public function revokeAllForUser(string $login): int
    {
        return max(0, (int) grr_sql_command('DELETE FROM '.TABLE_PREFIX.'_api_token WHERE login = ?', 's', [$login]));
    }

    public function isThrottled(string $ip): bool
    {
        $count = grr_sql_query1(
            'SELECT COUNT(*) FROM '.TABLE_PREFIX.'_api_echec WHERE ip = ? AND date > ?',
            'si',
            [mb_substr($ip, 0, 45), time() - self::FAILURE_WINDOW]
        );

        return (int) $count >= self::MAX_FAILURES;
    }

    public function recordFailure(string $ip): void
    {
        grr_sql_command('INSERT INTO '.TABLE_PREFIX.'_api_echec (ip, date) VALUES (?, ?)', 'si', [mb_substr($ip, 0, 45), time()]);
    }

    public function clearFailures(string $ip): void
    {
        grr_sql_command('DELETE FROM '.TABLE_PREFIX.'_api_echec WHERE ip = ?', 's', [mb_substr($ip, 0, 45)]);
    }

    public function ttlDays(): int
    {
        $days = (int) \Settings::get('api_token_duree');
        if ($days < 1) {
            return self::DEFAULT_TTL_DAYS;
        }

        return min($days, self::MAX_TTL_DAYS);
    }

    public static function hash(string $token): string
    {
        return hash('sha256', $token);
    }

    public static function looksLikeToken(string $token): bool
    {
        return (bool) preg_match('/^'.self::PREFIX.'[0-9a-f]{64}$/', $token);
    }

    private function passwordFingerprint(string $login): string
    {
        $res = grr_sql_query('SELECT password FROM '.TABLE_PREFIX.'_utilisateurs WHERE login = ?', 's', [$login]);
        $password = ($res && ($row = $res->fetch_row())) ? (string) $row[0] : '';

        return hash('sha256', 'grr-api|'.$login.'|'.$password);
    }

    private function purgeExpired(): void
    {
        $now = time();
        grr_sql_command('DELETE FROM '.TABLE_PREFIX.'_api_token WHERE date_expiration < ?', 'i', [$now]);
        grr_sql_command('DELETE FROM '.TABLE_PREFIX.'_api_echec WHERE date < ?', 'i', [$now - self::FAILURE_WINDOW]);
    }
}
