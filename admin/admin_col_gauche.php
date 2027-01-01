<?php
/**
 * admin_col_gauche.php
 * colonne de gauche des écrans d'administration des sites, des domaines et des ressources de l'application GRR
 * Dernière modification : $Date: 2018-07-22 13:30$
 * @author    JeromeB & Laurent Delineau & Marc-Henri PAMISEUX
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


function afficheLienNiveau1($lien, $image, $niveau = 1)
{
	global $page, $menuAdminT, $libellesMenu;

	if($page == $lien){
		$classActive = " active";
	} else{
		$classActive = "";
	}

	$menuAdminT[] = array('niveau' => 1, 'nom' => get_vocab(isset($libellesMenu[$lien]) ? $libellesMenu[$lien] : $lien), 'lien' => '?p='.$lien, 'classLi' => $classActive, 'image' => $image);
}

function afficheLienNiveau2($nomSection,$image,$liste,$iN2)
{
	global $menuAdminT, $menuAdminTN2, $page, $pagesRattachees, $libellesMenu, $compteursMenu;

	$classLi = "";
	$classA = "";
	$compteurSection = 0; // somme des compteurs des pages, affichée sur la section quand elle est repliée

	if (count(array_diff($liste, array('-'))) > 0)
	{
		// '-' = séparateur, ignoré en début, en fin ou s'il suit un autre séparateur
		$liste = array_values($liste);
		foreach ($liste as $i => $key){
			if ($key === '-') {
				if ($i > 0 && $liste[$i - 1] !== '-' && isset($liste[$i + 1]) && $liste[$i + 1] !== '-')
					$menuAdminTN2[] = array('niveau' => 2, 'niveau1' => $iN2, 'separateur' => true);
				continue;
			}
			$classALien = "";
			if($page == $key || (isset($pagesRattachees[$key]) && in_array($page, $pagesRattachees[$key], true))){
				$classLi = " menu-open";
				$classA = " active";
				$classALien = " active";
			}
			$compteur = (int) ($compteursMenu[$key] ?? 0);
			$compteurSection += $compteur;
			$menuAdminTN2[] = array('niveau' => 2, 'niveau1' => $iN2, 'nom' => get_vocab(isset($libellesMenu[$key]) ? $libellesMenu[$key] : $key), 'lien' => '?p='.$key, 'classLi' => $classALien, 'compteur' => $compteur);
		}
		unset($liste);

		$menuAdminT[] = array('niveau' => 2, 'niveau1' => $iN2, 'nom' => get_vocab($nomSection), 'lien' => '', 'classLi' => $classLi, 'classA' => $classA, 'image' => $image, 'compteur' => $compteurSection);
	}
}

// Ajoute à $liste les pages déclarées par un module ($menuAdminComplNiv2... de config.inc.php / configperso.inc.php)
function ajoutePagesModules(&$liste, $pagesModules)
{
	global $niveauArea;

	if (!is_array($pagesModules))
		return;
	foreach ($pagesModules as list($droit, $lien, $icone)) {
		if ($niveauArea >= $droit)
			$liste[] = $lien;
	}
}

//Construction du menu
$niveauArea = SecuAccess::UserLevel(getUserName(), -1, 'area');
$gestionUser = ($niveauArea >= 6) || (SecuAccess::UserLevel(getUserName(), -1, 'user') == 1);
$multisite = (Settings::get("module_multisite") == 1);

// Pages qui ouvrent le même lien du menu que la page indiquée
$pagesRattachees = array(
	'admin_room'               => array('admin_edit_domaine', 'admin_edit_ressource', 'admin_room_del', 'admin_type_area'),
	'admin_type'               => array('admin_type_modify'),
	'admin_calend_jour_cycle1' => array('admin_calend_jour_cycle2', 'admin_calend_jour_cycle3'),
	'admin_page_reservation'   => array('admin_change_date_bookings'),
	'admin_user'               => array('admin_user_modify'),
	'admin_groupe'             => array('admin_groupe_edit'),
	'admin_log_resa_liste'     => array('admin_log_resa'),
	'admin_module'             => array('admin_module_config'),
	'admin_nettoyage_bdd'      => array('admin_open_mysql', 'admin_purge_accounts')
);
// Libellés courts dans le menu, quand le titre du groupe rend le nom complet redondant (le titre de la page garde le nom complet)
$libellesMenu = array(
	'admin_calend_ignore'      => 'admin_menu_calend_ignore',
	'admin_calend_feries'      => 'admin_menu_calend_feries',
	'admin_calend_vacances'    => 'admin_menu_calend_vacances',
	'admin_calend_jour_cycle1' => 'admin_menu_calend_jour_cycle1',
	'admin_reservation_bloc'   => 'admin_menu_resa_bloc',
	'admin_delete_entry'       => 'admin_menu_resa_suppr',
	'admin_right'              => 'admin_menu_right',
	'admin_book_room'          => 'admin_menu_book_room',
	'admin_page_generale'      => 'admin_menu_page_generale',
	'admin_page_compte'        => 'admin_menu_page_compte',
	'admin_page_reservation'   => 'admin_menu_page_reservation',
	'admin_page_stat'          => 'admin_menu_page_stat',
	'admin_page_connexion'     => 'admin_menu_page_connexion'
);
// Dans un groupe, les pages de réglages viennent en tête, séparées des autres pages par '-'

$iN2 = 0;
$menuAdminT = array();
$menuAdminTN2 = array();

if ($niveauArea >= 4)
	afficheLienNiveau1('admin_accueil', 'fa fa-tachometer-alt', 1);
if ($niveauArea >= 6)
	afficheLienNiveau1('admin_page_generale', 'fa fa-sliders-h', 1);

// Structure
$liste = array();
if (($niveauArea >= 6) && $multisite)
	$liste[] = 'admin_site';
if ($niveauArea >= 4)
	$liste[] = 'admin_room';
if ($niveauArea >= 6)
	$liste[] = 'admin_type';
if ($niveauArea >= 4)
	$liste[] = 'admin_overload';
ajoutePagesModules($liste, $gc_menuAdminComplNiv2Structure);
afficheLienNiveau2("admin_menu_structure", "fa fa-sitemap", $liste, $iN2++);

// Calendriers
$liste = array();
if ($niveauArea >= 6)
	$liste[] = 'admin_calend_ignore';
if ($niveauArea >= 6)
	$liste[] = 'admin_calend_feries';
if ($niveauArea >= 6)
	$liste[] = 'admin_calend_vacances';
if (($niveauArea >= 6) && (Settings::get("jours_cycles_actif") == 1))
	$liste[] = 'admin_calend_jour_cycle1';
ajoutePagesModules($liste, $gc_menuAdminComplNiv2Calendriers);
afficheLienNiveau2("admin_menu_calendriers", "fa fa-calendar-alt", $liste, $iN2++);

// Utilisateurs
$liste = array();
if ($niveauArea >= 6)
	$liste[] = 'admin_page_compte';
$liste[] = '-';
if ($gestionUser)
	$liste[] = 'admin_user';
if ($gestionUser && (Settings::get('fct_crea_cpt') == 1))
{
	$liste[] = 'admin_user_demandes';
	// Demandes de création de compte en attente (etat 0) : compteur dans le menu
	$GLOBALS['compteursMenu']['admin_user_demandes'] = (int) grr_sql_query1("SELECT COUNT(*) FROM ".TABLE_PREFIX."_utilisateurs_demandes WHERE etat = 0");
}
if ($gestionUser)
	$liste[] = 'admin_groupe';
ajoutePagesModules($liste, $gc_menuAdminComplNiv2User);
afficheLienNiveau2("admin_menu_user", "fa fa-users", $liste, $iN2++);

// Droits d'accès
$liste = array();
if (($niveauArea >= 6) && $multisite)
	$liste[] = 'admin_admin_site';
if (($niveauArea >= 6) && $multisite)
	$liste[] = 'admin_access_site';
if ($niveauArea >= 6)
	$liste[] = 'admin_right_admin';
if ($niveauArea >= 4)
	$liste[] = 'admin_access_area';
if ($niveauArea >= 4)
	$liste[] = 'admin_right';
if ($niveauArea >= 4)
	$liste[] = 'admin_book_room';
ajoutePagesModules($liste, $gc_menuAdminComplNiv2Droits);
afficheLienNiveau2("admin_menu_droits", "fa fa-user-lock", $liste, $iN2++);

// Réservations
$liste = array();
if ($niveauArea >= 4)
	$liste[] = 'admin_page_reservation';
if ($niveauArea >= 6)
	$liste[] = 'admin_page_stat';
$liste[] = '-';
if ($niveauArea >= 4)
	$liste[] = 'admin_reservation_bloc';
if ($niveauArea >= 4)
	$liste[] = 'admin_delete_entry';
if ($niveauArea >= 4)
	$liste[] = 'admin_import';
if ($niveauArea >= 6)
{
	$liste[] = '-';
	$liste[] = 'admin_log_resa_liste';
}
ajoutePagesModules($liste, $gc_menuAdminComplNiv2Resa);
afficheLienNiveau2("admin_menu_resa", "fa fa-calendar-check", $liste, $iN2++);

// Notifications / Emails
$liste = array();
if ($niveauArea >= 6)
	$liste[] = 'admin_mail_serveur';
if ($niveauArea >= 4)
	$liste[] = 'admin_email_manager';
if ($niveauArea >= 6)
	$liste[] = 'admin_mails';
if ($niveauArea >= 6)
{
	$liste[] = '-';
	$liste[] = 'admin_view_emails';
}
ajoutePagesModules($liste, $gc_menuAdminComplNiv2Mail);
afficheLienNiveau2("admin_menu_mail", "fa fa-envelope", $liste, $iN2++);

// Apparence
$liste = array();
if ($niveauArea >= 6)
	$liste[] = 'admin_couleurs';
if ($niveauArea >= 6)
	$liste[] = 'admin_page';
if ($niveauArea >= 6)
	$liste[] = 'admin_cgu';
ajoutePagesModules($liste, $gc_menuAdminComplNiv2Apparence);
afficheLienNiveau2("admin_menu_apparence", "fa fa-palette", $liste, $iN2++);

// Authentification
$liste = array();
if ($niveauArea >= 6)
	$liste[] = 'admin_page_connexion';
$liste[] = '-';
if ( ($niveauArea >= 6) && ((!isset($gc_sso_restrictions)) || ($gc_ldap_restrictions == false)) )
	$liste[] = 'admin_config_ldap';
if ( ($niveauArea >= 6) && ((!isset($gc_sso_restrictions)) || ($gc_sso_restrictions == false)) )
	$liste[] = 'admin_config_sso';
if ( ($niveauArea >= 6) && ((!isset($gc_sso_restrictions)) || ($gc_imap_restrictions == false)) )
	$liste[] = 'admin_config_imap';
ajoutePagesModules($liste, $gc_menuAdminComplNiv2Connexions);
if ( (Settings::get("sso_ac_corr_profil_statut") == 1) && ($niveauArea >= 5) )
	$liste[] = 'admin_corresp_statut';
if ($gestionUser)
{
	$liste[] = '-';
	$liste[] = 'admin_view_connexions';
}
afficheLienNiveau2("admin_menu_connexion_externe", "fa fa-key", $liste, $iN2++);

// Système
$liste = array();
if ($niveauArea >= 6)
	$liste[] = 'admin_module';
if ($niveauArea >= 6)
	$liste[] = 'admin_application_interne';
if ($niveauArea >= 6)
	$liste[] = 'admin_infos';
if ($niveauArea >= 6)
	$liste[] = 'admin_nettoyage_bdd';
ajoutePagesModules($liste, $gc_menuAdminComplNiv2Divers);
ajoutePagesModules($liste, $gc_menuAdminComplNiv2Parametrage); // ancien groupe Paramétrage
afficheLienNiveau2("admin_menu_systeme", "fa fa-server", $liste, $iN2++);

// Autre lien niveau 1
foreach ($gc_menuAdminComplNiv1 as list($droit, $lien, $icone)) {
	if ($niveauArea >= $droit)
		afficheLienNiveau1($lien, $icone, 1);
}

// Index de la recherche de la barre de navigation : les pages du menu et les paramètres de leurs templates
function texteRechercheAdmin($texte)
{
	return trim(preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags((string) $texte), ENT_QUOTES | ENT_HTML5, 'UTF-8')));
}

function indexRechercheAdmin($menuAdminT, $menuAdminTN2)
{
	global $vocab;

	// Pages accessibles, avec leur section du menu
	$sections = array();
	foreach ($menuAdminT as $lien)
		if ($lien['niveau'] == 2)
			$sections[$lien['niveau1']] = $lien['nom'];
	$pages = array();
	foreach ($menuAdminT as $lien)
		if ($lien['niveau'] == 1)
			$pages[substr($lien['lien'], 3)] = array($lien['nom'], '');
	foreach ($menuAdminTN2 as $lien)
		if (empty($lien['separateur']))
			$pages[substr($lien['lien'], 3)] = array($lien['nom'], $sections[$lien['niveau1']] ?? '');

	// l : libellé, s : page (ou section, pour une page), m : section du menu, affichée mais non cherchée, u : lien
	$index = array();
	$dossier = __DIR__.'/templates/';
	foreach ($pages as $page => list($nomPage, $section)) {
		$index[] = array('l' => texteRechercheAdmin($nomPage), 's' => texteRechercheAdmin($section), 'u' => '?p='.$page);
		if (preg_match('/^[a-z0-9_]+$/D', $page) !== 1)
			continue;
		// Le template de la page, et ses variantes numérotées (admin_config_ldap0.twig, admin_config_ldap1.twig…)
		$vus = array();
		foreach (glob($dossier.$page.'*.twig') ?: array() as $fichier) {
			if (preg_match('/^'.$page.'[0-9]?\.twig$/D', basename($fichier)) !== 1)
				continue;
			$source = (string) file_get_contents($fichier);
			$trouves = array();
			// Champs des macros de champs.twig : form.input('p_xxx', trad.cle…
			if (preg_match_all("/form\.\w+\(\s*'([^']+)'\s*,\s*trad\.(\w+)/", $source, $m, PREG_SET_ORDER))
				$trouves = array_merge($trouves, $m);
			// Libellés écrits directement : <label … for="p_xxx">{{ trad.cle }}
			if (preg_match_all('/<label[^>]*\bfor="([^"{}]+)"[^>]*>\s*\{\{\s*trad\.(\w+)/', $source, $m, PREG_SET_ORDER))
				$trouves = array_merge($trouves, $m);
			foreach ($trouves as list(, $champ, $cle)) {
				if (isset($vus[$champ]) || !isset($vocab[$cle]))
					continue;
				$libelle = texteRechercheAdmin($vocab[$cle]);
				if ($libelle === '')
					continue;
				$vus[$champ] = true;
				$index[] = array('l' => $libelle, 's' => texteRechercheAdmin($nomPage), 'm' => texteRechercheAdmin($section), 'u' => '?p='.$page.'#'.$champ);
			}
		}
	}
	return $index;
}

$twig->addGlobal('rechercheAdmin', indexRechercheAdmin($menuAdminT, $menuAdminTN2));

// Point d'accroche "hookMenuAdmin" pour les modules : entrées ajoutées à la fin du menu.
// Le module place dans $CtnHook['hookMenuAdmin'] une liste de array('nom' => texte, 'lien' => url, 'image' => classes de l'icône).
// Après l'index de recherche, limité aux pages de admin.php.
try {
	$resulHook = Hook::Appel('hookMenuAdmin');
	if (is_array($resulHook['hookMenuAdmin'] ?? null))
		foreach ($resulHook['hookMenuAdmin'] as $entree)
			$menuAdminT[] = array('niveau' => 1, 'nom' => (string) $entree['nom'], 'lien' => (string) $entree['lien'], 'classLi' => '', 'image' => (string) ($entree['image'] ?? 'fa fa-puzzle-piece'));
} catch (Throwable $e) {
	error_log('GRR hookMenuAdmin : '.$e->getMessage()); // un module ne doit jamais bloquer l'administration
}

?>
