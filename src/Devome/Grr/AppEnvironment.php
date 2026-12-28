<?php

namespace Devome\Grr;

/**
 * Choisit l'environnement de Symfony (APP_ENV, APP_DEBUG) : « prod » sans débogage par défaut.
 *
 * Une variable APP_ENV définie par le serveur reste prioritaire ; sinon « $gc_symfonyDebug = 1; » dans
 * personnalisation/configperso.inc.php active l'environnement « dev » et le débogage.
 */
final class AppEnvironment
{
    public static function load(string $projectDir): void
    {
        foreach ([$_SERVER['APP_ENV'] ?? null, $_ENV['APP_ENV'] ?? null, getenv('APP_ENV')] as $value) {
            if (is_string($value) && $value !== '') {
                return;
            }
        }

        $debug = self::debugRequested($projectDir.'/personnalisation/configperso.inc.php');
        $_SERVER['APP_ENV'] = $debug ? 'dev' : 'prod';
        $_SERVER['APP_DEBUG'] = $debug ? '1' : '0';
    }

    /**
     * Le fichier est lu sans être exécuté : il l'est ensuite par include/config.inc.php, et il peut
     * déclarer des fonctions ou utiliser des variables absentes en ligne de commande.
     */
    private static function debugRequested(string $file): bool
    {
        if (!is_file($file)) {
            return false;
        }

        // Sans les commentaires ; la dernière affectation l'emporte
        $source = php_strip_whitespace($file);

        return preg_match_all('/\$gc_symfonyDebug\s*=\s*(\w+)\s*;/', $source, $matches) > 0
            && in_array(strtolower((string) end($matches[1])), ['1', 'true'], true);
    }
}
