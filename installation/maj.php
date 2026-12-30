<?php
/**
 * installation/maj.php
 * interface permettant la mise à jour de la base de données
 * Ce script fait partie de l'application GRR
 * Dernière modification : $Date: 2026-01-18 10:45$
 * @author    JeromeB & Laurent Delineau & Yan Naessens
 * @author    Arnaud Fornerot pour l'intégation au portail Envole http://ent-envole.com/
 * @copyright Since 2003 Team DEVOME - JeromeB
 * @link      http://www.gnu.org/licenses/licenses.html
 *
 * This file is part of GRR.
 *
 * GRR is free software; you can redistribute it and/or modify
 * it under the terms of the GNU General Public License as published by
 * the Free Software Foundation; either version 2 of the License, or
 * (at your option) any later version.
 */

header('X-XSS-Protection: 1; mode=block');
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');
header("Content-Security-Policy: frame-ancestors 'none'");

$grr_script_name = "maj.php";
$niveauDossier = 2;

// GRR pas encore installé : la page d'accueil oriente vers l'assistant
if (!is_file("../personnalisation/connect.inc.php"))
{
	header('Location: ../index.php');
	exit;
}
require_once("../personnalisation/connect.inc.php");
require_once("../include/config.inc.php");
require_once("../include/misc.inc.php");
require_once("../include/securite.class.php");
require_once("../include/functions.inc.php");
require_once("../include/$gc_dbsys.inc.php");
require_once("../include/settings.class.php");
include("../include/language.inc.php");
include("./fonctions/maj.php");

//Chargement des valeurs de la table settings
// (en cas d'échec, la version serait inconnue et toutes les mises à jour seraient rejouées depuis la première)
if (!Settings::load())
	die("Erreur chargement settings");

$majscript	= false;
$force		= false;

/*
 * Aucune connexion à GRR n'est demandée (elle est impossible tant que la base n'est pas à jour), mais un code que seule une
 * personne ayant accès aux fichiers du serveur connaît : maj_code_attendu(). Ce code, saisi à chaque fois, protège aussi du CSRF.
 *  - mise à jour en attente (base plus ancienne que les fichiers) : la version de départ vient de la base. Si aucun code
 *    n'existe, elle n'est acceptée que depuis la machine elle-même ;
 *  - mise à jour forcée (?forcemaj=<version> : rejouer d'anciennes mises à jour, dont certaines recréent des tables) : option
 *    $gc_forcer_MAJ active et code obligatoire, même depuis la machine elle-même. Possible aussi si une mise à jour est en
 *    attente, pour repartir d'une version plus ancienne.
 */

/** Code demandé pour toute mise à jour : $gc_codeMaj s'il est défini, sinon le mot de passe de la base ; peut être vide. */
function maj_code_attendu(): string
{
	$code = (string) ($GLOBALS['gc_codeMaj'] ?? '');
	return $code !== '' ? $code : (string) ($GLOBALS['dbPass'] ?? '');
}

/** Requête venant de la machine elle-même, sans passer par un proxy : seule acceptée quand aucun code n'existe. */
function maj_requete_locale(): bool
{
	foreach (array('HTTP_X_FORWARDED_FOR', 'HTTP_X_REAL_IP', 'HTTP_FORWARDED', 'HTTP_X_FORWARDED_HOST', 'HTTP_X_FORWARDED_PROTO', 'HTTP_VIA') as $entete)
		if (!empty($_SERVER[$entete]))
			return false;
	return in_array($_SERVER['REMOTE_ADDR'] ?? '', array('127.0.0.1', '::1'), true);
}

/**
 * Vérifie le code saisi. Un seul essai à la fois par adresse IP (verrou MySQL), et 2 secondes d'attente après une erreur :
 * envoyer plusieurs essais en parallèle ne permet pas d'aller plus vite.
 */
function maj_code_valide(string $saisi): bool
{
	$attendu = maj_code_attendu();
	if ($attendu === '')
		return maj_requete_locale();
	$verrou = 'grr_maj_'.md5((string) ($_SERVER['REMOTE_ADDR'] ?? ''));
	if (grr_sql_query1("SELECT GET_LOCK(?, 5)", "s", [$verrou]) != 1)
		return false;
	$valide = hash_equals($attendu, $saisi);
	if (!$valide)
	{
		error_log('GRR : code de mise à jour refusé, adresse='.($_SERVER['REMOTE_ADDR'] ?? '-'));
		sleep(2);
	}
	grr_sql_query1("SELECT RELEASE_LOCK(?)", "s", [$verrou]);
	return $valide;
}

$majEnAttente	= verif_version();
$version_depart = Settings::get("version");
$version_forcee = $_POST["forcemaj"] ?? $_GET["forcemaj"] ?? null;
if ($version_forcee !== null)
{
	if ($gc_forcer_MAJ != 1)
	{
		http_response_code(403);
		die("Mise à jour forcée désactivée (option \$gc_forcer_MAJ).");
	}
	$version_depart = is_string($version_forcee) ? preg_replace('/[^0-9.]/', '', $version_forcee) : '';
	if (empty($version_depart))
		die("Version invalide");
	$force = true;
}

// Exécution : uniquement en POST, si une mise à jour est en attente ou forcée, et avec le bon code
$executer	= $majscript || (isset($_POST['maj']) && ($majEnAttente || $force));
$codeAbsent	= ($majEnAttente || $force) && maj_code_attendu() === '' && ($force || !maj_requete_locale());
$codeRefuse	= false;
if ($executer && !$majscript)
{
	$code_saisi = $_POST['code_maj'] ?? '';
	if ($codeAbsent || !maj_code_valide(is_string($code_saisi) ? $code_saisi : ''))
	{
		$executer = false;
		$codeRefuse = !$codeAbsent;
		http_response_code(403);
	}
}

if ($version_depart == "")
	$version_depart = "1.3";

// Formulaire avant MaJ
if(!$majscript)
{
	echo '<!doctype html>';
	echo '<html>';
	echo '<head>';
	echo '<meta http-equiv="content-type" content="text/html; charset=';
	echo $charset_html;
    echo '">';
	echo '<link rel="stylesheet" href="../css/themes/default/css/style.css?v='.$gm_version_grr.'" type="text/css">';
	echo '<link rel="shortcut icon" href="favicon.ico">';
	echo '<title>GRR</title>';
	echo '</head>';
	echo '<body>';

	// Mise à jour de la base de données
	echo "<h3>".get_vocab("maj_bdd")."</h3>";

	// Vérification du numéro de version
	if ($executer)
	{
		// Résultat affiché plus bas
	}
	elseif ($codeAbsent)
	{
		echo "<p><span style=\"color:red;\"><b>".get_vocab("maj_bdd_not_update")."</b></span></p>";
		echo "<p>".get_vocab("maj_code_absent")."</p>";
	}
	elseif ($majEnAttente || $force)
	{
		echo "<form action=\"maj.php\" method=\"post\">";
		echo "<p><span style=\"color:red;\"><b>".get_vocab("maj_bdd_not_update");
		echo " ".get_vocab("maj_version_bdd").htmlspecialchars($version_depart, ENT_QUOTES, 'UTF-8');
		echo "</b></span><br />";
		echo get_vocab("maj_do_update")."<b>".$gm_version_bdd."</b></p>";
		if ($codeRefuse)
			echo "<p><span style=\"color:red;\"><b>".get_vocab("maj_code_refus")."</b></span></p>";
		if (maj_code_attendu() !== '')
		{
			echo "<p><label for=\"code_maj\">".get_vocab("maj_code")."</label> ";
			echo "<input type=\"password\" id=\"code_maj\" name=\"code_maj\" autocomplete=\"off\" required /><br />";
			echo "<small>".get_vocab("maj_code_aide")."</small></p>";
		}
		echo "<input type=\"submit\" value=\"".get_vocab("maj_submit_update")."\" />";
		echo "<input type=\"hidden\" name=\"maj\" value=\"yes\" />";
		// Version de départ forcée, transmise à l'exécution
		if ($force)
			echo "<input type=\"hidden\" name=\"forcemaj\" value=\"".htmlspecialchars($version_depart, ENT_QUOTES, 'UTF-8')."\" />";
		echo "</form>";
	}
	else
	{
		echo "<p>".get_vocab("maj_no_update_to_do")."</p>";
		if ($gc_forcer_MAJ == 1)
			echo "<p>Forcer MaJ (ATTENTION) <a href=\"maj.php?forcemaj=".htmlspecialchars($version_depart, ENT_QUOTES, 'UTF-8')."\">Cliquez ici</a></p>";
		echo "<p style=\"text-align:center;\"><a href=\"../\">".get_vocab("welcome")."</a></p>";
	}
}


// On effectue la MaJ
if ($executer)
{
	//Re-Chargement des valeurs de la table settings
	if (!Settings::load())
		die("Erreur chargement settings");


	if (strpos($version_depart,".")){

		$result = execute_maj3($version_depart, $gm_version_grr);

		echo "<h2>".encode_message_utf8("Résultat de la mise à jour < GRR 4")."</h2>";
		echo "<h3>".$version_depart." => 3.5.1</h3>";
		echo encode_message_utf8($result);
		$version_depart = 4000;
	}

	echo "<h2>".encode_message_utf8("Résultat de la mise à jour GRR 4 et +")."</h2>";
	echo "<h3>".$version_depart." => ".$gm_version_bdd."</h3>";
	$result2 = execute_maj4($version_depart, $gm_version_bdd);
	echo encode_message_utf8($result2);

	// Contrôle des paramètres settings
	echo "<h3>".encode_message_utf8("Vérification des paramètres settings")."</h3>";
	
	$params_ajoutes = 0;
	$params_existants = 0;
	$resultats_settings = "<ul>";
	
	foreach ($gm_liste_settings as $param_name => $param_value) {
		// Vérifier si le paramètre existe dans la table settings
		$count = grr_sql_query1("SELECT COUNT(*) FROM ".TABLE_PREFIX."_setting WHERE name = ?", "s", [(string)$param_name]);

		if ($count == 0) {
			// Le paramètre n'existe pas, on l'ajoute
			$res_insert = grr_sql_command("INSERT INTO ".TABLE_PREFIX."_setting (name, value) VALUES (?, ?)", "ss", [(string)$param_name, (string)$param_value]);
			if ($res_insert >= 0) {
				$resultats_settings .= "<li>✓ Paramètre <b>".$param_name."</b> ajouté avec la valeur: <i>".$param_value."</i></li>";
				$params_ajoutes++;
			} else {
				$resultats_settings .= "<li>✗ Erreur lors de l'ajout du paramètre <b>".$param_name."</b></li>";
			}
		} else {
			$params_existants++;
		}
	}
	
	$resultats_settings .= "</ul>";
	$resultats_settings .= "<p><b>Résumé:</b></p>";
	$resultats_settings .= "<ul>";
	$resultats_settings .= "<li>Paramètres existants: <b>".$params_existants."</b></li>";
	$resultats_settings .= "<li>Paramètres ajoutés: <b>".$params_ajoutes."</b></li>";
	$resultats_settings .= "</ul>";
	
	echo encode_message_utf8($resultats_settings);

	// Contrôle des modèles de mails : ajout des modèles par défaut absents (include/mails_defaut.inc.php)
	echo "<h3>".encode_message_utf8("Vérification des modèles de mails")."</h3>";
	require_once("../include/pages.class.php");
	$mails_ajoutes = Pages::ajouteMailsManquants();
	$resultats_mails = "<ul><li>Modèles de mails ajoutés: <b>".count($mails_ajoutes)."</b></li>";
	foreach ($mails_ajoutes as $mail_nom)
		$resultats_mails .= "<li>✓ Modèle <b>".$mail_nom."</b> ajouté</li>";
	$resultats_mails .= "</ul>";
	echo encode_message_utf8($resultats_mails);


    // echo "<p style=\"text-align:center;\"><a href=\"../\">".get_vocab("welcome")."</a></p>";

	// On met une pop up à tout les administrateurs pour les prévenir de la MaJ
	$sqlQuery = "UPDATE ".TABLE_PREFIX."_utilisateurs SET popup = '1' WHERE statut= 'administrateur'";
	grr_sql_query($sqlQuery);

	$texte_popup = "Votre GRR a été mis à jour vers la version ".$gm_version_grr.". N'oubliez pas de vérifier les nouvelles options disponibles dans la documentation.";


	$res = grr_sql_command("UPDATE ".TABLE_PREFIX."_page set valeur = ? where nom = 'popup'", "s", [$texte_popup]);


}


// Test de cohérence des types de réservation
if (version_compare($gm_version_grr, '1.9.1', '<'))
{
	$res = grr_sql_query("SELECT DISTINCT type FROM ".TABLE_PREFIX."_entry ORDER BY type");
	if ($res)
	{
		$liste = "";
		for ($i = 0; ($row = grr_sql_row($res, $i)); $i++)
		{
			$test = grr_sql_query1("SELECT type_letter FROM ".TABLE_PREFIX."_type_area WHERE type_letter = ?", "s", [(string)$row[0]]);
			if ($test == -1) $liste .= $row[0]." ";
		}
		if ($liste != "")
		{
			echo encode_message_utf8("<table border=\"1\" cellpadding=\"5\"><tr><td><p><span style=\"color:red;\"><b>ATTENTION : votre table des types de réservation n'est pas à jour :</b></span></p>");
			echo encode_message_utf8("<p>Depuis la version 1.9.2, les types de réservation ne sont plus définis dans le fichier config.inc.php
				mais directement en ligne. Un ou plusieurs types sont actuellement utilisés dans les réservations
				mais ne figurent pas dans la tables des types. Cela risque d'engendrer des messages d'erreur. <b>Il s'agit du ou des types suivants : ".$liste."</b>");
			echo encode_message_utf8("<br /><br />Vous devez donc définir dans <a href= './admin_type.php'>l'interface de gestion des types</a>, le ou les types manquants, en vous aidant éventuellement des informations figurant dans votre ancien fichier config.inc.php.</p></td></tr></table>");
		}
	}
}
?>