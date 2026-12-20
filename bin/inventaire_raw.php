<?php
/**
 * bin/inventaire_raw.php
 * Inventaire des sorties Twig non échappées (filtre |raw), classées par famille de risque.
 * Ce script fait partie de l'application GRR.
 * @author    JeromeB
 * @copyright Since 2003 Team DEVOME - JeromeB
 * @link      http://www.gnu.org/licenses/licenses.html
 *
 * Usage, depuis la racine du dépôt :
 *   php bin/inventaire_raw.php                          tableau Markdown sur la sortie standard
 *   php bin/inventaire_raw.php > docs/inventaire-raw.md met à jour l'inventaire de la documentation
 *   php bin/inventaire_raw.php --resume                 nombre de sorties par famille seulement
 *
 * Règles de classement : voir docs/securite-affichage-twig.md
 */

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

$racine = dirname(__DIR__);
$dossiers = ['admin/templates', 'templates', 'installation/templates'];

/* Familles, de la plus urgente à la moins urgente.
 * Chaque règle : [famille, contexte ('js', 'html', 'attr' ou '*'), expression régulière appliquée à l'expression Twig sans espaces]
 * La première règle qui correspond l'emporte.
*/
$familles = [
    'JS'    => 'JavaScript sans json_encode : à corriger (|json_encode|raw ou |e(\'js\'))',
    'EXT'   => 'HTML venant d\'un serveur extérieur : à nettoyer (|html_sur)',
    'TEXTE' => 'Texte saisi par un utilisateur, encodé à la saisie : sûr seulement si TOUS les chemins d\'écriture encodent',
    'RICHE' => 'HTML saisi volontairement (éditeur, administrateur) encore en |raw : à passer en |html_sur',
    'MODULE'=> 'HTML produit par un module installé : le module est du code, il est de confiance comme lui',
    'MSG'   => 'Message construit par le code : vérifier que les valeurs insérées sont échappées',
    'CODE'  => 'HTML, CSS ou URL construit par le code : vérifier le PHP qui le construit',
    'TRAD'  => 'Traduction (fichiers translations/) : sûr',
    'JSON'  => 'JavaScript avec json_encode : sûr',
];
$regles = [
    ['JSON',  'js',   '/\|json_encode\|raw$/'],
    ['JSON',  '*',    '/^options\.config\|default\(\'\{\}\'\)\|raw$/'],   // configuration JSON construite par le code
    ['CODE',  'js',   '/^d\.complementJSchangeRooms\|raw$/'],            // code JavaScript construit en PHP, valeurs passées par json_encode
    ['JS',    'js',   '/.*/'],
    ['EXT',   '*',    '/^data\|raw$/'],                                      // tdb/actualites : flux grr.devome.com
    ['TRAD',  '*',    '/^(trad\.|\'[a-z0-9_]+\'\|trans|attribute\(trad)/i'],
    ['TEXTE', '*',    '/^(cellule\.descr|resa[12]?\.description|resa\.descriptionc|resa\.texte|resa\.bulle|log\.infos|resa\.(beneficiaire|createur|domaine|ressource|listeParticipants)|utilisateur\.[0-9]+|groupe\.[0-9]+|ressource\.ress\.[0-9]+|d\.nomAffichage|d\.nomCrenaux|jour\.nom|d\.TitrePage)\|/'],
    ['RICHE', '*',    '/^(settings\.(company|message_accueil|title_home_page|message_home_page)|ressource\.comment_room|d\.commentaireRessource|visuMail\.message|d\.CtnPage)\|raw/'],
    ['MODULE','*',    '/^(module\.(auteur|copyright)|d\.hook[A-Za-z0-9]+|d\.moduleContenu)\|/'],
    ['MSG',   '*',    '/^(message|d\.(messageErreur|err_msg|msgErreur|msgOk|messageConfirmation|action[12]Confirmation|htmlConflit|msgToast|infosConfigVar|maj_SiteGRR|maj_bdd)|msgSyst\.|infosPHP)/'],
    ['CODE',  '*',    '/.*/'],
];

function contexte_sortie(string $ligne, int $debut, bool $dansScript): string
{
    if ($dansScript)
        return 'js';
    $avant = substr($ligne, 0, $debut);
    return preg_match('/=\s*["\'][^"\']*$/', $avant) ? 'attr' : 'html';
}

$sorties = [];
foreach ($dossiers as $dossier) {
    $chemin = $racine.'/'.$dossier;
    if (!is_dir($chemin))
        continue;
    $it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($chemin, FilesystemIterator::SKIP_DOTS));
    $fichiers = [];
    foreach ($it as $f)
        if ($f->isFile() && substr($f->getFilename(), -5) === '.twig')
            $fichiers[] = $f->getPathname();
    sort($fichiers);
    foreach ($fichiers as $fichier) {
        $relatif = str_replace('\\', '/', substr($fichier, strlen($racine) + 1));
        $dansScript = false;
        foreach (preg_split('/\r?\n/', file_get_contents($fichier)) as $n => $ligne) {
            if (preg_match('/<script/i', $ligne))
                $dansScript = true;
            if (preg_match_all('/\{\{\s*(.*?)\s*\}\}/', $ligne, $m, PREG_OFFSET_CAPTURE)) {
                foreach ($m[1] as $i => $capture) {
                    $expression = preg_replace('/\s+/', '', $capture[0]);
                    if (strpos($expression, '|raw') === false)
                        continue;
                    $ctx = contexte_sortie($ligne, $m[0][$i][1], $dansScript);
                    $famille = 'CODE';
                    foreach ($regles as list($fam, $c, $motif))
                        if (($c === '*' || $c === $ctx) && preg_match($motif, $expression)) { $famille = $fam; break; }
                    $sorties[] = ['fichier' => $relatif, 'ligne' => $n + 1, 'contexte' => $ctx, 'expression' => trim($capture[0]), 'famille' => $famille];
                }
            }
            if (preg_match('/<\/script/i', $ligne))
                $dansScript = false;
        }
    }
}

$parFamille = array_fill_keys(array_keys($familles), []);
foreach ($sorties as $s)
    $parFamille[$s['famille']][] = $s;

if (in_array('--resume', $argv, true)) {
    foreach ($parFamille as $fam => $liste)
        printf("%-6s %4d  %s\n", $fam, count($liste), $familles[$fam]);
    printf("%-6s %4d\n", 'TOTAL', count($sorties));
    exit;
}

echo "# Inventaire des sorties Twig non échappées (|raw)\n\n";
echo "Fichier généré par `php bin/inventaire_raw.php > docs/inventaire-raw.md` : ne pas le modifier à la main.\n";
echo "Règles et marche à suivre : [securite-affichage-twig.md](securite-affichage-twig.md).\n\n";
echo "Total : **".count($sorties)."** sorties.\n\n";
echo "| Famille | Nombre | Signification |\n|---|---|---|\n";
foreach ($parFamille as $fam => $liste)
    echo "| `$fam` | ".count($liste)." | ".str_replace('|', '\\|', $familles[$fam])." |\n";
foreach ($parFamille as $fam => $liste) {
    if (!$liste)
        continue;
    echo "\n## `$fam` : ".$familles[$fam]."\n\n";
    echo "| Fichier | Ligne | Contexte | Expression |\n|---|---|---|---|\n";
    foreach ($liste as $s)
        echo '| '.$s['fichier'].' | '.$s['ligne'].' | '.$s['contexte'].' | `'.str_replace(['|', '`'], ['\\|', "'"], $s['expression'])."` |\n";
}
