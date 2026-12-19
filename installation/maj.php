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

$grr_script_name = "maj.php";
$niveauDossier = 2;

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
$settings = new Settings();
if (!$settings)
	die("Erreur chargement settings");


$valid		= isset($_POST["valid"]) ? $_POST["valid"] : 'no';
$majscript	= false;
$force		= false;

// Définition depuis quelle version on met à jour
if (isset($_POST["version_depart"])) // Etape 2
{
	// même filtrage que ?forcemaj= : la valeur est ensuite écrite en base (previousversion)
	$version_depart = preg_replace('/[^0-9.]/', '', (string) $_POST["version_depart"]);
}
elseif (isset($_GET["forcemaj"]) && $gc_forcer_MAJ == 1) // On force la MaJ en passant le numéro de la version de départ en paramètre  
{
	$version_depart = preg_replace('/[^0-9.]/', '', $_GET["forcemaj"]);
    if (empty($version_depart)) {
        die("Version invalide");
    }
	$force			= true;
}
else // On prend la dernière version installée
{
	$version_depart = Settings::get("version");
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
    echo '>';
	echo '<link rel="stylesheet" href="../themes/default/css/style.css?v='.$gm_version_grr.'" type="text/css">';
	echo '<link rel="shortcut icon" href="favicon.ico">';
	echo '<title>GRR</title>';
	echo '</head>';
	echo '<body>';

	// Mise à jour de la base de données
	echo "<h3>".get_vocab("maj_bdd")."</h3>";

	// Vérification du numéro de version
	if (verif_version() || $force == true)
	{
		echo "<form action=\"maj.php\" method=\"post\">";
		echo "<p><span style=\"color:red;\"><b>".get_vocab("maj_bdd_not_update");
		echo " ".get_vocab("maj_version_bdd").htmlspecialchars($version_depart, ENT_QUOTES, 'UTF-8');
		echo "</b></span><br />";
		echo get_vocab("maj_do_update")."<b>".$gm_version_bdd."</b></p>";
		echo "<input type=\"submit\" value=\"".get_vocab("maj_submit_update")."\" />";
		echo "<input type=\"hidden\" name=\"maj\" value=\"yes\" />";
		// Version de départ (forcée par ?forcemaj=) transmise à l'étape 2, sinon la MaJ repartirait de la version enregistrée en base
		echo "<input type=\"hidden\" name=\"version_depart\" value=\"".htmlspecialchars($version_depart, ENT_QUOTES, 'UTF-8')."\" />";
		echo "<input type=\"hidden\" name=\"valid\" value=\"".htmlspecialchars($valid, ENT_QUOTES, 'UTF-8')."\" />";
		echo "</form>";
	}
	else
	{
		echo "<p>".get_vocab("maj_no_update_to_do")."</p>";
		echo "<p>Forcer MaJ (ATTENTION) <a href=\"maj.php?forcemaj=".htmlspecialchars($version_depart, ENT_QUOTES, 'UTF-8')."\">Cliquez ici</a></p>";
		echo "<p style=\"text-align:center;\"><a href=\"../\">".get_vocab("welcome")."</a></p>";
	}
}


// On effectue la MaJ
if (isset($_POST['maj']) || isset($_GET['maj']) || $majscript)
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
		$sql_check = "SELECT COUNT(*) FROM ".TABLE_PREFIX."_setting WHERE name = '".SecuChaine::ProtectDataSql($param_name)."'";
		$count = grr_sql_query1($sql_check);
		
		if ($count == 0) {
			// Le paramètre n'existe pas, on l'ajoute
			$sql_insert = "INSERT INTO ".TABLE_PREFIX."_setting (name, value) VALUES (
				'".SecuChaine::ProtectDataSql($param_name)."',
				'".SecuChaine::ProtectDataSql($param_value)."'
			)";
			$res_insert = grr_sql_command($sql_insert);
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


	$sql = "UPDATE ".TABLE_PREFIX."_page set valeur = '" . SecuChaine::ProtectDataSql($texte_popup) . "' where nom = 'popup'";
	$res = grr_sql_query($sql);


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
			$test = grr_sql_query1("SELECT type_letter FROM ".TABLE_PREFIX."_type_area WHERE type_letter='".$row[0]."'");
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