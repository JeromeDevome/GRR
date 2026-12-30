<?php
/**
 * install_mysql.php
 * Interface d'installation de GRR pour un environnement mysql
 * Ce script fait partie de l'application GRR
 * Dernière modification : $Date: 2026-11-15 16:30$
 * @author    Laurent Delineau & JeromeB & Yan Naessens
 * @copyright Since 2003 Team DEVOME - JeromeB
 * @link      http://www.gnu.org/licenses/licenses.html
 *
 * This file is part of GRR.
 *
 * GRR is free software; you can redistribute it and/or modify
 * it under the terms of the GNU General Public License as published by
 * the Free Software Foundation; either version 2 of the License, or
 * (at your option) any later version.
 *
 * Toute l'installation est affichée par une seule page, templates/installation.twig,
 * l'étape en cours étant donnée par $d['etape'] :
 *   'droits' (connect.inc.php non modifiable), 0 (langue et prérequis), 1 à 4, 5 (terminé / erreur / déjà installé).
 *
 * La langue de l'assistant est choisie à l'étape 0 (?langue=xx-xx, mémorisée dans un cookie), sinon déduite du navigateur.
 * Ses textes sont dans translations/installation.xx-xx.yaml (repli sur fr-fr). À l'étape 3, elle est proposée comme
 * langue de GRR (réglage default_language et langue du compte ADMINISTRATEUR), avec le choix du fuseau horaire (fuseau_horaire).
 */

require_once("../include/config.inc.php");
require_once("../include/misc.inc.php");
require_once("../include/securite.class.php");
require_once("../include/functions.inc.php");

require '../vendor/autoload.php';

// ------------------------------------------------------------------------------------------
// Langue de l'assistant
// ------------------------------------------------------------------------------------------
// Nom de chaque langue dans cette langue, pour le choix à l'étape 0
$noms_langues = array(
	'da-dk' => 'Dansk',
	'de-de' => 'Deutsch',
	'el-gr' => 'Ελληνικά',
	'en-gb' => 'English',
	'es-es' => 'Español',
	'fi-fi' => 'Suomi',
	'fr-be' => 'Français (Belgique)',
	'fr-ca' => 'Français (Canada)',
	'fr-ch' => 'Français (Suisse)',
	'fr-fr' => 'Français',
	'fr-lu' => 'Français (Luxembourg)',
	'it-it' => 'Italiano',
	'nl-nl' => 'Nederlands',
	'pl-pl' => 'Polski',
	'pt-pt' => 'Português',
	'sv-se' => 'Svenska',
);
$langues = array();
foreach ($gm_liste_language as $code)
	$langues[$code] = $noms_langues[$code] ?? $code;

/** Langue proposée d'après l'en-tête Accept-Language du navigateur, ou fr-fr. */
function langue_navigateur(array $langues): string
{
	$demandes = array();
	foreach (explode(',', (string) ($_SERVER['HTTP_ACCEPT_LANGUAGE'] ?? '')) as $i => $element)
	{
		$parties = explode(';', trim($element));
		$tag = strtolower(str_replace('_', '-', trim($parties[0])));
		if ($tag === '' || $tag === '*')
			continue;
		$q = 1.0;
		if (isset($parties[1]) && preg_match('/q=([0-9.]+)/', $parties[1], $m))
			$q = (float) $m[1];
		$demandes[] = array($tag, $q, $i);
	}
	usort($demandes, fn($a, $b) => $b[1] <=> $a[1] ?: $a[2] <=> $b[2]);
	foreach ($demandes as [$tag])
	{
		if (isset($langues[$tag]))
			return $tag;
		// Langue sans pays (ou pays non proposé) : variante principale xx-xx, sinon la première de même préfixe
		$prefixe = substr($tag, 0, 2);
		if (isset($langues[$prefixe.'-'.$prefixe]))
			return $prefixe.'-'.$prefixe;
		foreach (array_keys($langues) as $code)
			if (substr($code, 0, 2) === $prefixe)
				return $code;
	}
	return 'fr-fr';
}

$cookie_langue = 'grr_installation_langue';
if (isset($_GET['langue']) && isset($langues[(string) $_GET['langue']]))
{
	$langue = (string) $_GET['langue'];
	setcookie($cookie_langue, $langue, array('expires' => time() + 86400, 'httponly' => true, 'samesite' => 'Lax'));
}
elseif (isset($_COOKIE[$cookie_langue]) && isset($langues[(string) $_COOKIE[$cookie_langue]]))
	$langue = (string) $_COOKIE[$cookie_langue];
else
	$langue = langue_navigateur($langues);

$translator = new \Symfony\Component\Translation\Translator($langue);
$translator->setFallbackLocales(array('fr-fr'));
$translator->addLoader('yaml', new \Symfony\Component\Translation\Loader\YamlFileLoader());
foreach (glob(__DIR__.'/../translations/installation.*.yaml') ?: array() as $fichier_traduction)
{
	if (preg_match('/installation\.([a-z]{2}-[a-z]{2})\.yaml$/', $fichier_traduction, $m))
		$translator->addResource('yaml', $fichier_traduction, $m[1]);
}

$twig = new \Twig\Environment(new \Twig\Loader\FilesystemLoader(__DIR__ . '/templates'));
$twig->addExtension(new \Symfony\Bridge\Twig\Extension\TranslationExtension($translator));

// L'assistant ne doit pas pouvoir être affiché dans un cadre d'un autre site (clickjacking)
header('X-Frame-Options: DENY');
header("Content-Security-Policy: frame-ancestors 'none'");

$nom_fic	= "../personnalisation/connect.inc.php";
// Étape demandée : null (arrivée sur l'assistant) ou 0 à 5
$etape		= (isset($_GET["etape"]) && ctype_digit((string) $_GET["etape"])) ? (int) $_GET["etape"] : NULL;
$adresse_db = isset($_POST["adresse_db"]) ? (string) $_POST["adresse_db"] : NULL;
$port_db	= isset($_POST["port_db"]) ? SecuChaine::ValideNetworkPort($_POST["port_db"]) : NULL;
$login_db	= isset($_POST["login_db"]) ? (string) $_POST["login_db"] : NULL;
$pass_db	= isset($_POST["pass_db"]) ? (string) $_POST["pass_db"] : NULL;
$choix_db	= isset($_POST["choix_db"]) ? (string) $_POST["choix_db"] : NULL;
$table_new	= isset($_POST["table_new"]) ? (string) $_POST["table_new"] : NULL;
$table_prefix = isset($_POST["table_prefix"]) ? (string) $_POST["table_prefix"] : NULL;

$d = array(
	'dbsys'			=> $gc_dbsys,
	'nom_fic'		=> $nom_fic,
	'adresse_db'	=> $adresse_db ?? (getenv('GRR_DB_HOST') ?: NULL),
	'port_db'		=> $port_db,
	'login_db'		=> $login_db ?? (getenv('GRR_DB_USER') ?: NULL),
	'pass_db'		=> $pass_db,
	// Variables d'environnement facultatives (Docker) : valeurs proposées à la première saisie
	'choix_db'		=> $choix_db ?? (getenv('GRR_DB_NAME') ?: NULL),
	'table_new'		=> $table_new,
	'table_prefix'	=> $table_prefix,
	'version_grr'	=> $gm_version_grr,
	'langue'		=> $langue,
	'langues'		=> $langues,
);

if ( stristr($gm_version_grr, 'a') || stristr($gm_version_grr, 'b') || stristr($gm_version_grr, 'RC') || stristr($gm_versionReposite, 'github') || stristr($gm_versionReposite, 'alpha')|| stristr($gm_versionReposite, 'beta') || stristr($gm_versionReposite, 'RC') ){
	$d['alerteVersion'] = 1;
}

/** Affiche la page unique de l'assistant à l'étape $d['etape'], puis termine le script. */
function afficher_installation(\Twig\Environment $twig, array $d): never
{
	if ($d['etape'] === 3)
	{
		// Fuseaux horaires regroupés par région (Europe/Paris → Europe), comme dans le paramétrage général
		$d['fuseauxHoraires'] = array();
		foreach (timezone_identifiers_list() as $fuseau)
			$d['fuseauxHoraires'][strstr($fuseau, '/', true) ?: $fuseau][] = $fuseau;
		$d['fuseauConfig'] = date_default_timezone_get();
	}
	echo $twig->render('installation.twig', array('d' => $d));
	exit;
}

/** Connexion au serveur SQL (sans base sélectionnée), ou null si elle échoue. */
function connexion_serveur(?string $adresse, ?string $login, ?string $motDePasse, $port): ?mysqli
{
	try {
		$db = @mysqli_connect((string) $adresse, (string) $login, (string) $motDePasse, "", (int) $port);
	} catch (mysqli_sql_exception $e) {
		$db = false;
	}
	return $db ?: null;
}

/** Sélectionne une base ; false si elle n'existe pas ou n'est pas accessible. */
function selection_base(mysqli $db, string $base): bool
{
	try {
		return $base !== '' && mysqli_select_db($db, $base);
	} catch (mysqli_sql_exception $e) {
		return false;
	}
}

/**
 * Noms des bases visibles par l'utilisateur SQL (vide si SHOW DATABASES est interdit).
 * @return list<string>
 */
function liste_bases(mysqli $db): array
{
	$bases = array();
	try {
		$result = mysqli_query($db, "SHOW DATABASES");
		while ($result && ($row = mysqli_fetch_row($result)))
			$bases[] = $row[0];
	} catch (mysqli_sql_exception $e) {
	}
	return $bases;
}

/** Le nom de base et le préfixe sont insérés tels quels dans les requêtes : lettres, chiffres et « _ » seulement. */
function nom_sql_valide(?string $nom): bool
{
	return is_string($nom) && preg_match('/^[A-Za-z0-9_]+$/D', $nom) === 1;
}

/**
 * Vérifie par une ouverture réelle que connect.inc.php peut être écrit (is_writable() n'est pas fiable chez tous les hébergeurs).
 * Le contenu existant n'est pas modifié ; un fichier créé pour le test est supprimé.
 * @return string clé de traduction de l'erreur (installation.xx-xx.yaml), vide si l'écriture est possible
 */
function erreur_droits(string $fichier): string
{
	$existe = file_exists($fichier);
	$fd = @fopen($fichier, 'ab');
	if ($fd === false)
		return $existe ? 'droits_ecriture' : 'droits_creation';
	fclose($fd);
	if (!$existe)
		@unlink($fichier);
	return '';
}

/** Crée puis supprime un fichier d'essai dans le dossier : vrai si le serveur web peut y écrire. */
function dossier_inscriptible(string $dossier): bool
{
	$essai = $dossier.'/.grr_essai_'.bin2hex(random_bytes(6));
	$fd = @fopen($essai, 'xb');
	if ($fd === false)
		return false;
	fclose($fd);
	return @unlink($essai);
}

/**
 * Contrôle un dossier (chemin relatif à la racine de GRR, créé s'il manque) et ses sous-dossiers, sur deux niveaux.
 * @return list<string> dossiers dans lesquels le serveur web ne peut pas écrire
 */
function dossiers_refuses(string $dossier): array
{
	$racine = dirname(__DIR__).'/';
	if (!is_dir($racine.$dossier))
		@mkdir($racine.$dossier, 0775, true);
	$refuses = array();
	$liste = array_merge(array($racine.$dossier), glob($racine.$dossier.'/*', GLOB_ONLYDIR) ?: array(), glob($racine.$dossier.'/*/*', GLOB_ONLYDIR) ?: array());
	foreach ($liste as $chemin)
		if (!dossier_inscriptible($chemin))
			$refuses[] = substr($chemin, strlen($racine));
	return $refuses;
}

/** Écrit connect.inc.php en entier ; en cas d'échec (disque plein...), remet l'état précédent et retourne false. */
function ecrire_connexion(string $fichier, string $contenu): bool
{
	$ancien = file_exists($fichier) ? @file_get_contents($fichier) : false;
	if (@file_put_contents($fichier, $contenu, LOCK_EX) === strlen($contenu))
		return true;
	if ($ancien !== false)
		@file_put_contents($fichier, $ancien, LOCK_EX);
	elseif (file_exists($fichier))
		@unlink($fichier);
	return false;
}

/**
 * GRR est-il déjà configuré ? Oui dès que connect.inc.php a un contenu, même si la base est injoignable : sinon, une panne
 * de MySQL suffirait à rouvrir l'assistant à n'importe quel visiteur, qui pourrait relier GRR à sa propre base.
 * Un fichier vide, ou identique au modèle connect.inc.php.ori (renommé à la main), n'est pas une configuration.
 */
function configuration_presente(string $fichier): bool
{
	if (!file_exists($fichier))
		return false;
	$contenu = @file_get_contents($fichier);
	if ($contenu === false)
		return true;	// illisible : dans le doute, l'assistant reste fermé
	$normaliser = fn(string $texte): string => trim(str_replace("\r\n", "\n", $texte));
	$contenu = $normaliser($contenu);
	$modele = is_file($fichier.'.ori') ? $normaliser((string) @file_get_contents($fichier.'.ori')) : '';
	return $contenu !== '' && $contenu !== $modele;
}

// ------------------------------------------------------------------------------------------
// GRR déjà configuré (connect.inc.php renseigné) : état de l'installation, l'assistant n'est plus accessible.
// Pour réinstaller, il faut d'abord supprimer connect.inc.php sur le serveur.
// ------------------------------------------------------------------------------------------
if (configuration_presente($nom_fic))
{
	// Ancien connect.inc.php sans préfixe : celui du formulaire, inséré tel quel dans les requêtes ci-dessous
	$table_prefix_from_user = nom_sql_valide($table_prefix) ? $table_prefix : NULL;
	$table_prefix = NULL;
	include $nom_fic;	// définit $dbHost, $dbDb, $dbUser, $dbPass, $table_prefix, $dbPort
	if (empty($table_prefix) && $table_prefix_from_user !== NULL)
		$table_prefix = $table_prefix_from_user;

	$db = isset($dbHost, $dbUser, $dbPass, $dbDb) ? connexion_serveur($dbHost, $dbUser, $dbPass, $dbPort ?? 3306) : null;
	if ($db && selection_base($db, (string) $dbDb))
	{
		$tableManquantes = "";
		foreach ($gm_liste_tables as $table)
		{
			try {
				$test = mysqli_query($db, "SELECT count(*) FROM ".$table_prefix.$table);
			} catch (mysqli_sql_exception $e) {
				$test = false;
			}
			if (!$test)
				$tableManquantes .= " ". $table_prefix.$table;
		}
		try {
			$call_test = mysqli_query($db, "SELECT * FROM ".$table_prefix."_setting WHERE NAME='sessionMaxLength'");
			$reglagesPresents = $call_test && mysqli_num_rows($call_test) > 0;
		} catch (mysqli_sql_exception $e) {
			$reglagesPresents = false;
		}

		$d['table_prefix'] = $table_prefix;
		if ($tableManquantes != "")
		{
			$d['erreurE5'] = 1;
			$d['tableManquantes'] = $tableManquantes;
		}
		elseif (!$reglagesPresents)
			$d['erreurE5'] = 2;
		elseif ($etape !== 5)
			$d['erreurE5'] = 3;	// installation complète : l'assistant n'est plus accessible

		$d['etape'] = 5;
		afficher_installation($twig, $d);
	}
	// Base injoignable (panne, identifiants modifiés...) : l'assistant ne réécrit jamais une configuration existante
	$d['erreurE5'] = 4;
	$d['etape'] = 5;
	afficher_installation($twig, $d);
}

// ------------------------------------------------------------------------------------------
// Étape 4 : création des tables et écriture de connect.inc.php
// ------------------------------------------------------------------------------------------
if ($etape === 4)
{
	$mdp1 = isset($_POST["mdp1"]) ? (string) $_POST["mdp1"] : '';
	$mdp2 = isset($_POST["mdp2"]) ? (string) $_POST["mdp2"] : '';
	$company = isset($_POST["company"]) ? (string) $_POST["company"] : 'Nom du GRR';
	$grr_url = isset($_POST["grr_url"]) ? (string) $_POST["grr_url"] : 'https://mygrr.net/';
	$webmaster_email = isset($_POST["webmaster_email"]) ? (string) $_POST["webmaster_email"] : 'webmaster_grr@test.fr';
	$support_email = isset($_POST["technical_support_email"]) ? (string) $_POST["technical_support_email"] : 'support_grr@test.fr';
	$email = isset($_POST["email"]) ? (string) $_POST["email"] : 'testgrr@test.fr';
	// Langue et fuseau horaire de GRR : valeurs inconnues remplacées par la langue de l'installation / le fuseau de config.inc.php (vide)
	$langue_grr = isset($_POST["langue_grr"]) && isset($langues[(string) $_POST["langue_grr"]]) ? (string) $_POST["langue_grr"] : $langue;
	$fuseau_horaire = isset($_POST["fuseau_horaire"]) && in_array((string) $_POST["fuseau_horaire"], timezone_identifiers_list(), true) ? (string) $_POST["fuseau_horaire"] : '';
	// Réaffichées si l'étape 3 doit être corrigée
	$d['saisie'] = array('company' => $company, 'grr_url' => $grr_url, 'webmaster_email' => $webmaster_email, 'technical_support_email' => $support_email, 'email' => $email, 'langue_grr' => $langue_grr, 'fuseau_horaire' => $fuseau_horaire);

	if (!(strlen($mdp1) > 7 && $mdp1 == $mdp2 && $mdp1 != $email && $mdp1 != $webmaster_email && $mdp1 != $support_email))
	{
		$d['etape'] = 3;
		$d['erreurMDP'] = 1;
		afficher_installation($twig, $d);
	}

	// Avant de créer (et donc de remplacer) les tables : connect.inc.php doit pouvoir être écrit
	$erreur = erreur_droits($nom_fic);
	if ($erreur != '')
	{
		$d['etape'] = 3;
		$d['erreurDroits'] = $erreur;
		afficher_installation($twig, $d);
	}

	$db = connexion_serveur($adresse_db, $login_db, $pass_db, $port_db);
	if (!$db || !nom_sql_valide($table_prefix) || !selection_base($db, (string) $choix_db))
	{
		$d['etape'] = 2;
		$d['erreurSelectBase'] = 1;
		$d['bases'] = $db ? liste_bases($db) : array();
		afficher_installation($twig, $d);
	}

	mysqli_set_charset($db, 'utf8mb4');
	$remplacements = array(
		"DROP TABLE IF EXISTS grr"	=> "DROP TABLE IF EXISTS ".$table_prefix,
		"CREATE TABLE grr"			=> "CREATE TABLE ".$table_prefix,
		"INSERT INTO grr"			=> "INSERT INTO ".$table_prefix,
		"VariableInstal01"			=> mysqli_real_escape_string($db, $company),
		"VariableInstal02"			=> mysqli_real_escape_string($db, $grr_url),
		"VariableInstal03"			=> mysqli_real_escape_string($db, $webmaster_email),
		"VariableInstal04"			=> mysqli_real_escape_string($db, $support_email),
		"VariableInstal05"			=> mysqli_real_escape_string($db, password_hash($mdp1, PASSWORD_DEFAULT)),
		"VariableInstal06"			=> mysqli_real_escape_string($db, $email),
		"VariableInstal07"			=> mysqli_real_escape_string($db, $gm_version_grr),
		"VariableInstal08"			=> mysqli_real_escape_string($db, $langue_grr),	// langue du compte ADMINISTRATEUR
	);

	// Structure et données initiales : tables.my.sql, une requête pouvant tenir sur plusieurs lignes
	// (terminée par « ; » en fin de ligne), lignes de commentaire « -- » ignorées
	$erreursSql = array();
	$fd = fopen(__DIR__."/tables.my.sql", "r");
	$query = '';
	while ($fd && ($ligne = fgets($fd)) !== false)
	{
		$ligne = trim($ligne);
		if ($ligne == '' || str_starts_with($ligne, '--'))
			continue;
		$query .= ($query == '' ? '' : "\n").$ligne;
		if (substr($ligne, -1) != ';')
			continue;
		$query = strtr($query, $remplacements);
		try {
			$reg = mysqli_query($db, $query);
		} catch (mysqli_sql_exception $e) {
			$reg = false;
		}
		if (!$reg)
			$erreursSql[] = mb_strimwidth($query, 0, 300, '…').' — '.mysqli_error($db);
		$query = '';
	}
	if (trim($query) != '') // dernière requête sans « ; » final
		$erreursSql[] = array('cle' => 'sql_incomplete', 'params' => array('%requete%' => mb_strimwidth($query, 0, 300, '…')));
	if ($fd)
		fclose($fd);
	else
		$erreursSql[] = array('cle' => 'sql_illisible', 'params' => array());

	// Réglages par défaut absents du script SQL
	if (!$erreursSql)
	{
		try {
			$existe = mysqli_prepare($db, "SELECT COUNT(*) FROM ".$table_prefix."_setting WHERE NAME = ?");
			$ajout = mysqli_prepare($db, "INSERT INTO ".$table_prefix."_setting (NAME, VALUE) VALUES (?, ?)");
			$gm_liste_settings['default_language'] = $langue_grr;	// choix de l'étape 3
			$gm_liste_settings['langues_dispo'] = $langue_grr;		// seule langue disponible ; d'autres s'activent dans la configuration générale
			$gm_liste_settings['fuseau_horaire'] = $fuseau_horaire;
			foreach ($gm_liste_settings as $param_name => $param_value)
			{
				$param_name = (string) $param_name;
				$param_value = (string) $param_value;
				mysqli_stmt_bind_param($existe, 's', $param_name);
				mysqli_stmt_execute($existe);
				mysqli_stmt_bind_result($existe, $nombre);
				mysqli_stmt_fetch($existe);
				mysqli_stmt_free_result($existe);
				if ($nombre == 0)
				{
					mysqli_stmt_bind_param($ajout, 'ss', $param_name, $param_value);
					mysqli_stmt_execute($ajout);
				}
			}
		} catch (mysqli_sql_exception $e) {
			$erreursSql[] = array('cle' => 'sql_reglages', 'params' => array('%erreur%' => $e->getMessage()));
		}
	}

	// Modèles de mails par défaut (include/mails_defaut.inc.php, aussi utilisé pour la réinitialisation depuis l'administration)
	if (!$erreursSql)
	{
		try {
			$liste_mails_defaut = array();
			include __DIR__."/../include/mails_defaut.inc.php";
			$ajoutMail = mysqli_prepare($db, "INSERT INTO ".$table_prefix."_page (nom, titre, valeur, systeme, statutmini, lien, nouveauonglet, ordre, emplacement) VALUES (?, ?, ?, 1, '', '', 0, 0, 0)");
			foreach ($liste_mails_defaut as $mail_nom => $mail)
			{
				$mail_nom = (string) $mail_nom;
				$mail_titre = (string) $mail['titre'];
				$mail_valeur = (string) $mail['valeur'];
				mysqli_stmt_bind_param($ajoutMail, 'sss', $mail_nom, $mail_titre, $mail_valeur);
				mysqli_stmt_execute($ajoutMail);
			}
		} catch (mysqli_sql_exception $e) {
			$erreursSql[] = array('cle' => 'sql_mails', 'params' => array('%erreur%' => $e->getMessage()));
		}
	}

	// Fichier de connexion
	if (!$erreursSql)
	{
		$conn = "<"."?php\n";
		$conn .= "# Les quatre lignes suivantes sont à modifier selon votre configuration\n";
		$conn .= "# ligne suivante : le nom du serveur qui herberge votre base sql.\n";
		$conn .= "# Si c'est le même que celui qui heberge les scripts, mettre \"localhost\"\n";
		$conn .= '$dbHost=' . var_export($adresse_db, true) . ";\n";
		$conn .= "# ligne suivante : le nom de votre base sql\n";
		$conn .= '$dbDb=' . var_export($choix_db, true) . ";\n";
		$conn .= "# ligne suivante : le nom de l'utilisateur sql qui a les droits sur la base\n";
		$conn .= '$dbUser=' . var_export($login_db, true) . ";\n";
		$conn .= "# ligne suivante : le mot de passe de l'utilisateur sql ci-dessus\n";
		$conn .= '$dbPass=' . var_export($pass_db, true) . ";\n";
		$conn .= "# ligne suivante : préfixe du nom des tables de données\n";
		$conn .= '$table_prefix=' . var_export($table_prefix, true) . ";\n";
		$conn .= "# ligne suivante : Port MySQL laissé par défaut\n";
		$conn .= '$dbPort=' . var_export($port_db, true) . ";\n";
		$conn .= "# ligne suivante : secret Symfony (APP_SECRET), propre à cette installation\n";
		$conn .= '$appSecret=' . var_export(bin2hex(random_bytes(32)), true) . ";\n";
		$conn .= "# ligne suivante : clé de chiffrement des mots de passe de configuration (SMTP...), à ne pas modifier\n";
		$conn .= '$gx_cleSecrete=' . var_export(bin2hex(random_bytes(32)), true) . ";\n";
		$conn .= "?".">";
		if (ecrire_connexion($nom_fic, $conn))
			$d['etape'] = 4;
		else
		{
			$d['etape'] = 3;
			$d['erreurDroits'] = file_exists($nom_fic) ? 'droits_ecriture' : 'droits_creation';
		}
		afficher_installation($twig, $d);
	}

	$d['etape'] = 2;
	$d['erreurCreationBase'] = 1;
	$d['erreursSql'] = array_slice($erreursSql, 0, 10);
	$d['bases'] = liste_bases($db);
	afficher_installation($twig, $d);
}

// ------------------------------------------------------------------------------------------
// Étape 3 : sélection ou création de la base, puis formulaire « Votre GRR »
// ------------------------------------------------------------------------------------------
if ($etape === 3)
{
	$db = connexion_serveur($adresse_db, $login_db, $pass_db, $port_db);
	$sel_db = ($choix_db == "new_grr") ? (string) $table_new : (string) $choix_db;
	$nomsValides = nom_sql_valide($table_prefix) && ($choix_db != "new_grr" || nom_sql_valide($sel_db));

	if ($db && $nomsValides && $choix_db == "new_grr")
	{
		try {
			mysqli_query($db, "CREATE DATABASE `".$sel_db."`");
		} catch (mysqli_sql_exception $e) {
			// base déjà existante ou droits insuffisants : la sélection ci-dessous tranche
		}
	}

	if ($db && $nomsValides && selection_base($db, $sel_db))
	{
		$d['etape'] = 3;
		$d['SelectBase'] = 1;
		$d['choix_db'] = $sel_db;
		$d['adresseServeur'] = explode('installation/', "https://".$_SERVER['SERVER_NAME'].$_SERVER["REQUEST_URI"])[0];
		afficher_installation($twig, $d);
	}

	$d['etape'] = 2;
	$d[$nomsValides ? 'erreurSelectBase' : 'erreurNom'] = 1;
	$d['bases'] = $db ? liste_bases($db) : array();
	afficher_installation($twig, $d);
}

// ------------------------------------------------------------------------------------------
// Étape 2 : connexion au serveur SQL, puis choix de la base
// ------------------------------------------------------------------------------------------
if ($etape === 2)
{
	$db = connexion_serveur($adresse_db, $login_db, $pass_db, $port_db);
	if (!$db && $adresse_db == "localhost")
	{
		// Certains hébergeurs attendent une adresse vide plutôt que « localhost »
		$db = connexion_serveur("", $login_db, $pass_db, $port_db);
		if ($db)
			$d['adresse_db'] = "";
	}

	if ($db)
	{
		$d['etape'] = 2;
		$d['connexionReussi'] = 1;
		$d['bases'] = liste_bases($db);
		afficher_installation($twig, $d);
	}

	$d['etape'] = 1;
	$d['connexionEchoue'] = 1;
	afficher_installation($twig, $d);
}

// ------------------------------------------------------------------------------------------
// Étape 1 : formulaire de connexion au serveur SQL
// ------------------------------------------------------------------------------------------
if ($etape === 1)
{
	$d['etape'] = 1;
	afficher_installation($twig, $d);
}

// ------------------------------------------------------------------------------------------
// Arrivée sur l'assistant : connect.inc.php doit pouvoir être écrit
// ------------------------------------------------------------------------------------------
if ($etape === NULL)
{
	$fichierExiste = @file_exists($nom_fic);
	$erreur = erreur_droits($nom_fic);
	if ($erreur != '')
	{
		$d['etape'] = 'droits';
		$d['erreurDroits'] = $erreur;
		$d['fichierExiste'] = $fichierExiste;
		$d['fichierOriExiste'] = @file_exists($nom_fic.".ori");
		afficher_installation($twig, $d);
	}
}

// ------------------------------------------------------------------------------------------
// Prérequis (étape 0, et toute étape inconnue)
// ------------------------------------------------------------------------------------------
$d['etape'] = 0;

$d['phpserveur'] = phpversion();
$d['phpmini'] = $gm_php_mini;
$d['phpmaxi'] = $gm_php_maxi;
$d['phpmaxitest'] = $gm_php_max_valide;

if (version_compare(phpversion(), $gm_php_mini, '<')) { // Version inférieur
	$d['checkPHP'] = "bg-red";
	$d['commentairePHP'] = 'php_inferieur';	// clés de traduction (installation.xx-xx.yaml)
} elseif (version_compare(phpversion(), $gm_php_max_valide, '<=')) { // Testé et validé c'est vert !
	$d['checkPHP'] = "bg-green";
} elseif ($gm_php_maxi == "" && version_compare(phpversion(), $gm_php_max_valide, '>')) { // On dépasse la limite mais c'est pas testé
	$d['checkPHP'] = "bg-orange";
	$d['commentairePHP'] = 'php_non_validee';
} elseif ($gm_php_maxi != "" && version_compare(phpversion(), $gm_php_maxi, '<=')) {
	$d['checkPHP'] = "bg-orange";
	$d['commentairePHP'] = 'php_non_validee';
} elseif ($gm_php_maxi != "" && version_compare(phpversion(), $gm_php_maxi, '>')) {
	$d['checkPHP'] = "bg-red";
	$d['commentairePHP'] = 'php_incompatible';
}

$d['mysqlmini'] = $gm_mysql_mini;
$d['mysqlmaxi'] = $gm_mysql_maxi;
$d['mysqltest'] = $gm_mysql_max_valide;

$d['extensions'] = array();
foreach (array('fileinfo', 'mbstring', 'mysqli', 'mysqlnd', 'xml', 'dom', 'gd', 'intl') as $extension)
	$d['extensions'][$extension] = extension_loaded($extension);

// Dossiers dans lesquels GRR écrit : configuration, images, documents, modules / cache de Symfony et des traductions /
// fichiers temporaires / exports
$d['dossiers'] = array();
$d['installationBloquee'] = false;
foreach (array('personnalisation', 'var/cache', 'temp', 'export') as $dossier)
{
	$d['dossiers'][$dossier] = dossiers_refuses($dossier);
	// Sans ces dossiers, GRR ne peut pas démarrer ; les autres refus sont seulement signalés
	if (array_intersect(array('personnalisation', 'var/cache', 'var/cache/prod'), $d['dossiers'][$dossier]))
		$d['installationBloquee'] = true;
}

afficher_installation($twig, $d);
