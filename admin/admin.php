<?php
/**
 * admin.php
 * Interface permettant à l'administrateur la configuration de certains paramètres généraux
 * Ce script fait partie de l'application GRR.
 * Dernière modification : $Date: 2026-12-13 11:00$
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

$administration = true;
$niveauDossier = 2;

include "../include/config.inc.php";

ini_set('display_errors', $gc_DebugPHPadm);
error_reporting(E_ALL);

require '../vendor/autoload.php';
require '../include/twiggrr.class.php';
// GRR
require "../include/securite.class.php";
require "../include/functions.inc.php";

// les variables attendues : array(type, valeur par défaut)
$form_vars = array(
	'p'       => array('alphanumeric', 'admin_accueil'), // page d'administration demandée
	'p_room'  => array('int', -1),                       // ressource dont on ouvre la configuration
	'p_day'   => array('int', null),                     // date de retour vers le planning
	'p_month' => array('int', null),
	'p_year'  => array('int', null)
);
// récupération des valeurs des variables passées en paramètres
foreach($form_vars as $var => $params)
	$$var = SecuChaine::GetFormVarSecure($var, $params[0], $params[1]);

$page = $p;

include "../include/admin.inc.php";
include "../include/hook.class.php";
include "./modeles/AdminFonctions.php";

$grr_script_name = 'admin.php';

$back = '';
if (isset($_SERVER['HTTP_REFERER']))
	$back = htmlspecialchars($_SERVER['HTTP_REFERER']);

$acces_config_ress_level = (Settings::get('acces_config'))? Settings::get('acces_config') : 3;
if (	( (SecuAccess::UserLevel(getUserName(), -1, 'area') < 4) &&
		  (SecuAccess::UserLevel(getUserName(), -1, 'user') !=  1) &&
		  ( $page <> 'admin_edit_ressource' ) )
		|| ( (SecuAccess::UserLevel(getUserName(), $p_room) < $acces_config_ress_level) && ($p_room != -1) )
	)
{
	showAccessDenied($back);
	exit();
}
// Un gestionnaire d'utilisateurs sans autre droit d'administration n'accède qu'aux pages de gestion des utilisateurs et des groupes
// (défense en profondeur : chaque contrôleur vérifie aussi son propre niveau)
$pagesGestionnaireUtilisateurs = array('admin_accueil', 'admin_user', 'admin_user_modify', 'admin_user_demandes', 'admin_groupe', 'admin_groupe_edit', 'admin_import_users_csv', 'admin_import_users_elycee', 'admin_purge_accounts');
if (	(SecuAccess::UserLevel(getUserName(), -1, 'area') < 4) &&
		(SecuAccess::UserLevel(getUserName(), -1, 'user') == 1) &&
		( $page <> 'admin_edit_ressource' ) &&
		!in_array($page, $pagesGestionnaireUtilisateurs, true)
	)
{
	showAccessDenied($back);
	exit();
}

// Date absente ou invalide : on en fabrique une dans la période de réservation
if (is_int($p_day) && is_int($p_month) && is_int($p_year) && checkdate($p_month, $p_day, $p_year))
{
	$day   = $p_day;
	$month = $p_month;
	$year  = $p_year;
}
else
{
	$date_now = time();
	if ($date_now < Settings::get("begin_bookings"))
		$date_ = Settings::get("begin_bookings");
	else if ($date_now > Settings::get("end_bookings"))
		$date_ = Settings::get("end_bookings");
	else
		$date_ = $date_now;
	$day   = date("d",$date_);
	$month = date("m",$date_);
	$year  = date("Y",$date_);
}

// On fabrique une date valide pour la réservation si ce n'est pas le cas
$date_ = mktime(0, 0, 0, $month, $day, $year);
if ($date_ < Settings::get("begin_bookings"))
	$date_ = Settings::get("begin_bookings");
else if ($date_ > Settings::get("end_bookings"))
	$date_ = Settings::get("end_bookings");
$day   = date("d",$date_);
$month = date("m",$date_);
$year  = date("Y",$date_);




$d = array();
$d['langueUser'] 	= $locale;
$d['version']		= $gm_version_grr;
$d['versionCache']	= hash('sha256', $gm_version_grr.Settings::get("tokenpublic"));
$d['nomAffichage']	= htmlspecialchars($_SESSION['prenom']).' '.htmlspecialchars($_SESSION['nom']);;
$d['lienRetour']	= "../".page_accueil('yes')."day=".$day."&year=".$year."&month=".$month;
$d['lienCompte']	= "../app.php?p=account&pc=moncompte&day=".$day."&year=".$year."&month=".$month;
$d['nomUtilisateur'] = getUserName();
// Déconnexion (mêmes règles que le bandeau du planning)
$d['lienDeconnexion']		= '';
$d['libelleDeconnexion']	= get_vocab('disconnect');
if (!((Settings::get("cacher_lien_deconnecter") == 1) && (isset($_SESSION['est_authentifie_sso']))))
	$d['lienDeconnexion'] = "../deconnexion?auto=0".((Settings::get("authentification_obli") == 1) ? "" : "&redirect_page_accueil=yes");
if ((Settings::get("Url_portail_sso") != '') && (isset($_SESSION['est_authentifie_sso'])))
{
	$d['lienDeconnexion']		= Settings::get("Url_portail_sso");
	$d['libelleDeconnexion']	= get_vocab("Portail_accueil");
}

$AllSettings		= Settings::getAll();
$settings_results	= array();
$trad				= $vocab;

// Template Twig
$loader = new \Twig\Loader\FilesystemLoader(__DIR__ . '/templates');
$twig = new \Twig\Environment($loader,['charset']);
$twig->addExtension(new TwigGRR());

// Menu administrateur
include "admin_col_gauche.php";

// Sécurité
$listeFichiers = array();
$dossierLister = new DirectoryIterator("controleurs/");
foreach ($dossierLister as $fileinfo) {
	if($fileinfo->isFile() && $fileinfo->getExtension() == "php") {
		$listeFichiers[] = $fileinfo->getFilename();
	}
}

// Protection CSRF : formulaires et appels AJAX en POST (pages d'administration des modules comprises)
if (!SecuCsrf::Controler('admin/'.$page))
	SecuCsrf::RefuserEtTerminer();
SecuCsrf::ActiverGarde('admin/'.$page);

if(in_array($page.".php",$listeFichiers))
	include('controleurs/'.$page.'.php');
else
	include('controleurs/index.php');


?>