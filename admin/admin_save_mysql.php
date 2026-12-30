<?php
/**
 * admin_save_mysql.php
 * Script de sauvegarde de la base de données mysql
 * Ce script fait partie de l'application GRR
 * Dernière modification : $Date: 2026-02-28 12:20$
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
 */

$grr_script_name = "admin_save_mysql.php";

require_once "../include/securite.class.php";

// les variables attendues : type et valeur par défaut
$form_vars = array(
	'p_mdp'          => array('', ''),             // mot de passe de sauvegarde automatique (brut, non nettoyé)
	'p_flag_connect' => array('alphanumeric', '')  // sauvegarde lancée depuis l'administration
);
// récupération des valeurs des variables passées en paramètres
foreach($form_vars as $var => $params)
	$$var = SecuChaine::GetFormVarSecure($var, $params[0], $params[1]);

// Ligne de commande : php admin_save_mysql.php motdepasse
if ($p_mdp === '' && isset($argv[1]))
	$p_mdp = $argv[1];

if ($p_mdp === '' && $p_flag_connect === '')
{
	echo "Il manque des arguments pour executer ce script. Reportez-vous a la documentation.";
	die();
}

if ($p_mdp !== '')
{
	include "../personnalisation/connect.inc.php";
	include "../include/config.inc.php";
	include "../include/misc.inc.php";
	include "../include/functions.inc.php";
	include "../include/$gc_dbsys.inc.php";
	include("../include/settings.class.php");
	if (!Settings::load())
		die("Erreur chargement settings");

	// Mot de passe haché (password_verify), ou encore en clair (anciennes versions) ; un mot de passe vide n'est jamais accepté
	if (Settings::verifierHache("motdepasse_backup", $p_mdp))
	{
		// Mot de passe encore en clair : haché dès la première sauvegarde réussie
		if (!Settings::estHache(Settings::get("motdepasse_backup")))
			Settings::setHache2("motdepasse_backup", $p_mdp);
	}
	else
	{
		if (!isset($argv[1]))
			echo begin_page("backup", $page = "no_session")."<p>";
		echo "Le mot de passe fourni est invalide.";
		if (!isset($argv[1]))
		{
			echo "</p>";
			include "../include/trailer.inc.php";
		}
		die();
	}
}
else
{
  $niveauDossier = 2;
	include "../include/admin.inc.php";
	$back = '';
	if (isset($_SERVER['HTTP_REFERER']))
		$back = htmlspecialchars($_SERVER['HTTP_REFERER']);
	if (SecuAccess::UserLevel(getUserName(),-1) < 6)
	{
		showAccessDenied($back);
		exit();
	}
}

function php_version()
{
	preg_match('`([0-9]{1,2}).([0-9]{1,2})`', phpversion(), $match);
	if (isset($match) && !empty($match[1]))
	{
		if (!isset($match[2]))
			$match[2] = 0;
	}
	if (!isset($match[3]))
		$match[3] = 0;
	return $match[1] . "." . $match[2] . "." . $match[3];
}

function mysql_version()
{
	$result = mysqli_query($GLOBALS['db_c'], 'SELECT VERSION() AS version');
	if ($result != FALSE && mysqli_num_rows($result) > 0)
	{
		$row = mysqli_fetch_array($result);
		$match = explode('.', $row['version']);
	}
	else
	{
		$result = mysqli_query($GLOBALS['db_c'], 'SHOW VARIABLES LIKE \'version\'');
		if ($result != FALSE && mysqli_num_rows($result) > 0)
		{
			$row = mysqli_fetch_row($result);
			$match = explode('.', $row[1]);
		}
	}
	if (!isset($match) || !isset($match[0]))
		$match[0] = 3;
	if (!isset($match[1]))
		$match[1] = 21;
	if (!isset($match[2]))
		$match[2] = 0;
	return $match[0] . "." . $match[1] . "." . $match[2];
}

VerifyModeDemo();

$nomsql = $dbDb."_le_".date("Y_m_d_\a_H\hi").".sql";
$now = date('D, d M Y H:i:s') . ' GMT';

header('Content-Type: text/x-csv');
header('Expires: ' . $now);
if (isset($_SERVER['HTTP_USER_AGENT']))
{
	if (preg_match('`MSIE`', $_SERVER['HTTP_USER_AGENT']))
	{
		header('Content-Disposition: inline; filename="' . $nomsql . '"');
		header('Cache-Control: must-revalidate, post-check=0, pre-check=0');
		header('Pragma: public');
	}
	else
	{
		header('Content-Disposition: attachment; filename="' . $nomsql . '"');
		header('Pragma: no-cache');
	}
}
$fd = '';
$fd .= "#**************** BASE DE DONNEES ".$dbDb." ****************"."\n".date("\#\ \L\\e\ \:\ d\ m\ Y\ \a\ H\h\ i")."\n";
if (isset($_SERVER['SERVER_NAME']))
	$fd .= "# Serveur : ".$_SERVER['SERVER_NAME']."\n";
$fd .= "# Version PHP : " . php_version()."\n";
$fd .= "# Version mySQL : " . mysql_version()."\n";
$fd .= "# Version GRR : " . affiche_version()."\n";
if (isset($_SERVER['REMOTE_ADDR']))
	$fd .= "# IP Client : ".$_SERVER['REMOTE_ADDR']."\n";
$fd .= "# Fichier SQL compatible PHPMyadmin\n#\n";
$fd .= "# ******* debut du fichier ********\n";
// Tables de GRR, puis celles des modules : préfixe suivi de _y_ (modules DEVOME) ou de _x_ (modules tiers)
$tablesSauvegarde = array();
foreach ($gm_liste_tables as $table)
	$tablesSauvegarde[] = $table_prefix.$table;
$resTables = mysqli_query($GLOBALS['db_c'], "SHOW FULL TABLES WHERE Table_type = 'BASE TABLE'");
while ($resTables && ($rowTable = mysqli_fetch_row($resTables)))
{
	if (preg_match('/^'.preg_quote($table_prefix, '/').'_[xy]_\w+$/iD', $rowTable[0]))
		$tablesSauvegarde[] = $rowTable[0];
}
foreach ($tablesSauvegarde as $temp)
{
	if ($gc_structure)
	{
		$fd .= "#\n# Structure de la table $temp\n#\n";
		$fd .= "DROP TABLE IF EXISTS `$temp`;\n";
		// requete de creation de la table
		$query = "SHOW CREATE TABLE $temp";
		$resCreate = mysqli_query($GLOBALS['db_c'], $query);
		$row = mysqli_fetch_array($resCreate);
		$schema = $row[1].";";
		$fd.="$schema\n";
	}
	//On ne sauvegarde pas les données des tables de logs
	if ($gc_donnees && $temp!="".TABLE_PREFIX."_log" && $temp!="".TABLE_PREFIX."_log_mail")
	{
		// les données de la table
		$fd.="#\n# Données de $temp\n#\n";
		$query = "SELECT * FROM $temp";
		$resData = mysqli_query($GLOBALS['db_c'], $query);
		//peut survenir avec la corruption d'une table, on prévient
		if (!$resData)
			$fd.="Problème avec les données de $temp, corruption possible !\n";
		else
		{
			if (mysqli_num_rows($resData) > 0)
			{
				$sFieldnames = "";
				$num_fields = mysqli_field_count($GLOBALS['db_c']);
				if ($gc_insertComplet)
				{
					for ($k = 0; $k < $num_fields; $k++)
					{
						$sFieldnames .= "`".mysqli_fetch_field_direct($resData, $k)->name ."`";
						//on ajoute à la fin une virgule si nécessaire
						if ($k<$num_fields-1)
							$sFieldnames .= ", ";
					}
					$sFieldnames = "($sFieldnames)";
				}
				$sInsert = "INSERT INTO $temp $sFieldnames values ";
				while ($rowdata = mysqli_fetch_row($resData))
				{
					$lesDonnees = "";
					for ($mp = 0; $mp < $num_fields; $mp++)
					{
						if ($rowdata[$mp] === NULL) {
							$lesDonnees .= "NULL";
						} else {
							$lesDonnees .= "'" . mysqli_real_escape_string($GLOBALS['db_c'], $rowdata[$mp]) . "'";
						}
						//on ajoute à la fin une virgule si nécessaire
						if ($mp<$num_fields-1)
							$lesDonnees .= ", ";
					}
					$lesDonnees = "$sInsert($lesDonnees);\n";
					$fd.="$lesDonnees";
				}
			}
		}
	}
}
$fd.="#********* fin du fichier ***********";
echo $fd;

Settings::set("backup_date", time());
?>