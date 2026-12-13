<?php
/**
 * grr_api_bootstrap.inc.php
 * Initialisation minimale de GRR pour l'API REST (/api/v1).
 *
 * Contrairement à grr_application_bootstrap.inc.php, ce fichier :
 *  - ne démarre ni ne reprend de session PHP (l'API est sans état, authentifiée par jeton) ;
 *  - ne construit pas l'en-tête des pages et ne lance pas verif_auto_grr.php.
 *
 * Il est inclus depuis Devome\Grr\Api\GrrApiContext::boot(), donc dans la portée d'une méthode :
 * toutes les variables définies ici sont publiées dans $GLOBALS à la fin, car les fonctions legacy
 * les lisent via « global ».
 *
 * This file is part of the application GRR and is distributed under the
 * GNU General Public License, version 2 or (at your option) any later version.
 */

$projectDir = dirname(__DIR__);
if (!chdir($projectDir)) {
    throw new \RuntimeException(sprintf('Unable to change directory to "%s".', $projectDir));
}

$niveauDossier = 1;
$GLOBALS['niveauDossier'] = $niveauDossier;

include $projectDir.'/include/config.inc.php';
foreach (get_defined_vars() as $grrApiName => $grrApiValue) {
    $GLOBALS[$grrApiName] = $grrApiValue;
}
unset($grrApiName, $grrApiValue);

// Une API ne doit jamais mélanger des messages PHP à son JSON
ini_set('display_errors', '0');
error_reporting(E_ALL);

require_once $projectDir.'/vendor/autoload.php';
require_once $projectDir.'/include/twiggrr.class.php';
require_once $projectDir.'/include/securite.class.php';
require_once $projectDir.'/include/functions.inc.php';

// Aucune page legacy n'est demandée : verif_page() et consorts retombent sur leurs valeurs par défaut
$page = 'api';

include $projectDir.'/personnalisation/connect.inc.php';
include $projectDir.'/include/misc.inc.php';
include $projectDir.'/include/'.$gc_dbsys.'.inc.php';
include $projectDir.'/include/mincals.inc.php';
include $projectDir.'/include/mrbs_sql.inc.php';

require_once $projectDir.'/include/settings.class.php';
if (!Settings::load()) {
    throw new \RuntimeException('GRR : chargement des réglages impossible (table _setting).');
}

require_once $projectDir.'/include/session.inc.php';
include $projectDir.'/include/language.inc.php';
include $projectDir.'/include/hook.class.php';

// Publication des variables (version, $gc_id_room_autorise, $dformat, $vocab, $locale…) pour les fonctions legacy.
// Les identifiants de connexion à la base ne sont pas publiés.
foreach (get_defined_vars() as $grrApiName => $grrApiValue) {
    if (!in_array($grrApiName, ['dbHost', 'dbUser', 'dbPass', 'dbDb', 'dbPort', 'appSecret', 'projectDir', 'this'], true)) {
        $GLOBALS[$grrApiName] = $grrApiValue;
    }
}
unset($grrApiName, $grrApiValue);

return null;
