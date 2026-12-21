<?php
/**
 * admin_infos.php
 * interface permettant la mise à jour de la base de données
 * Ce script fait partie de l'application GRR
 * Dernière modification : $Date: 2026-09-27 18:20$
 * @author    JeromeB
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

$grr_script_name = "admin_infos.php";

include('../include/fichier.class.php');


// Accès à la page
SecuAccess::CheckAccess(6, $back);

/* GRR */
$trad['TitrePage'] = $trad["admin_infos"];
$d['num_version'] = $gm_version_grr." - ".$gm_versionReposite;
$d['num_versionbdd'] = Settings::get("version");
$d['prefixe'] = TABLE_PREFIX;

if (verif_version())
	$d['maj_bdd'] = "<a href=\"../installation/maj.php\" target=\"blank\"><span class=\"label label-danger\">".get_vocab("maj_bdd_not_update")." ".get_vocab("admin_msg_maj_bdd_lien")."</span></a>";
else
	$d['maj_bdd'] = "<span class=\"label label-success\">".get_vocab("admin_msg_maj_bdd_aucune")."</span>";

/* Serveur */
$d['system'] = php_uname();

// PHP
$d['versionPHP'] = phpversion();

if (version_compare(phpversion(), $gm_php_mini, '<')) {
   $d['couleurVersionPHP'] = "bg-red";
} elseif (version_compare(phpversion(), $gm_php_max_valide, '<=')) {
   $d['couleurVersionPHP'] = "bg-green";
} elseif ($gm_php_maxi == "" && version_compare(phpversion(), $gm_php_max_valide, '>')) {
   $d['couleurVersionPHP'] = "bg-orange";
} elseif ($gm_php_maxi != "" && version_compare(phpversion(), $gm_php_maxi, '<=')) {
   $d['couleurVersionPHP'] = "bg-orange";
} elseif ($gm_php_maxi != "" && version_compare(phpversion(), $gm_php_maxi, '>')) {
   $d['couleurVersionPHP'] = "bg-red";
}

$d['gInfosServeur'] = $gc_InfosServeur;
$d['gInfosDossier'] = $gc_InfosDossier;

$d['phpfileinfo'] = extension_loaded("fileinfo");
$d['phpmbstring'] = extension_loaded("mbstring");
$d['phpmysqli'] = extension_loaded("mysqli");
$d['phpmysqlnd'] = extension_loaded("mysqlnd");
$d['phpxml'] = extension_loaded("xml");
$d['phpdom'] = extension_loaded("dom");
$d['phpintl'] = extension_loaded("intl");
$d['phpgd'] = extension_loaded("gd");

ob_start();
phpinfo();
$phpinfo = ob_get_clean();
ob_end_clean();
$phpinfo = preg_replace( '%^.*<body>(.*)</body>.*$%ms','$1',$phpinfo);

// BDD
$d['database'] = $gc_dbsys;
$d['versionBDD'] = grr_sql_version();

if (version_compare(grr_sql_version(), $gm_mysql_mini, '<')) {
   $d['couleurVersionMySQL'] = "bg-red";
} elseif (version_compare(grr_sql_version(), $gm_mysql_max_valide, '<=')) {
   $d['couleurVersionMySQL'] = "bg-green";
} elseif ($gm_mysql_maxi == "" && version_compare(grr_sql_version(), $gm_mysql_max_valide, '>')) {
   $d['couleurVersionMySQL'] = "bg-orange";
} elseif ($gm_mysql_maxi != "" && version_compare(grr_sql_version(), $gm_mysql_maxi, '<=')) {
   $d['couleurVersionMySQL'] = "bg-orange";
} elseif ($gm_mysql_maxi != "" && version_compare(grr_sql_version(), $gm_mysql_maxi, '>')) {
   $d['couleurVersionMySQL'] = "bg-red";
}


// Dossier
$d['dossierImgRessourcesEcriture'] = Fichier::TestDroitsDossier("../personnalisation/".$gc_DossierImg."/ressources/");
$d['dossierImgLogosEcriture'] =  Fichier::TestDroitsDossier("../personnalisation/".$gc_DossierImg."/logos/");
$d['dossierExportEcriture'] =  Fichier::TestDroitsDossier("../export/");
$d['dossierTempEcriture'] =  Fichier::TestDroitsDossier("../temp/");
$d['dossierModulesEcriture'] =  Fichier::TestDroitsDossier("../personnalisation/modules/");

if(file_exists('../installation/'))
	$d['dossierInstallation'] = 1;


// Temps
$d['time'] = time();
$d['date'] = date('d-m-Y');
$d['heure'] = date("H:i");
$d['timezone'] = date_default_timezone_get();

$res_now = grr_sql_query("SELECT now() as current_start");
$row_now = grr_sql_row_keyed($res_now, 0);
$d['dateServeurSQL'] = $row_now['current_start'];

// Recherche mise à jour sur serveur GRR
list($d['maj_SiteGRR'], $d['maj_SiteGRR_Num'], $d['maj_SiteGRR_Version']) = AdminFonctions::RechercheMajGRR();


// Fichier configuration
$d['infosConfigVar'] = '';
$d['infosConfigDef'] = '';

foreach ($gm_config_variables as $config){
	if(is_bool($config) && $config == true){
		$config = "true";
	} elseif(is_bool($config) && $config == false){
		$config = "false";
	}
	$d['infosConfigVar'] .= "<li class=\"list-group-item\"><div class=\"row\"><p class=\"col col-sm-6\">".$config."</p> <b>".$$config."&nbsp;</b></div></li>"; // $$ Normal
}
unset($config);

	echo $twig->render('admin_infos.twig', array('liensMenu' => $menuAdminT, 'liensMenuN2' => $menuAdminTN2, 'd' => $d, 'trad' => $trad, 'settings' => $AllSettings, 'infosPHP' => $phpinfo));
?>