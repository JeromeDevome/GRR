<?php
/**
 * admin_edit_ressource.php
 * Script de création/modification des ressources de l'application GRR
 * Dernière modification : $Date: 2026-12-12 21:30$
 * @author    Laurent Delineau & JeromeB & Marc-Henri PAMISEU & Yan Naessens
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

include('../include/import.class.php');
include('../include/fichier.class.php');

use Devome\Grr\Service\ResourcePicture;

$grr_script_name = "admin_edit_ressource.php";

// les variables attendues et leur type
$form_vars = array(
	'p_action' => array('int', 3), // 1 : création, 2 : duplication, 3 : modification
	'p_submit' => array('int', 0), // 1 : enregistrement
	'p_room' => array('int', 0), // ressource modifiée ou dupliquée
	'p_id_area' => array('int', 0), // domaine de la ressource
	'p_retour' => array('', ''), // page de retour (contrôlée par lien_retour_local)
	// Renseignements divers
	'p_room_name' => array('', ''), // échappé à l'affichage
	'p_description' => array('', ''),
	'p_area_order' => array('int', 0),
	'p_who_can_see' => array('int', 0),
	'p_indisponible' => array('int', 0), // 1 : ressource indisponible (statut_room = 0)
	'p_confidentiel_resa' => array('int', 0),
	'p_acces_restreint' => array('int', 0), // 1 : accès restreint (who_can_book = 0)
	'p_show_fic_room' => array('int', 0),
	'p_show_comment' => array('int', 0),
	'p_comment_room' => array('', ''), // HTML de l'éditeur
	// Couleur de la ressource dans les plannings (prioritaire sur celle du type si activée)
	'p_couleur_active' => array('int', 0),
	'p_couleur_fond' => array('color', '#2ECC71'),
	'p_couleur_texte' => array('color', '#000000'),
	'p_couleur_icone' => array('color', '#000000'),
	// Configuration
	'p_type_affichage_reser' => array('int', 0),
	'p_capacity' => array('int', 0),
	'p_max_booking' => array('int', -1),
	'p_delais_max_resa_room' => array('int', -1),
	'p_delais_min_resa_room' => array('int', 0),
	'p_delais_option_reservation' => array('int', 0),
	'p_moderate' => array('int', 0),
	'p_allow_action_in_past' => array('int', 0),
	'p_dont_allow_modify' => array('int', 0),
	'p_qui_peut_reserver_pour' => array('int', 5),
	'p_active_ressource_empruntee' => array('int', 0),
	'p_active_cle' => array('int', 0),
	'p_active_participant' => array('int', 0),
	'p_inscription_participant' => array('int', 0),
	'p_nb_participant_defaut' => array('int', 0),
);
// récupération des valeurs des variables passées en paramètres
foreach($form_vars as $var => $params)
{
    $$var = SecuChaine::GetFormVarSecure($var, $params[0], $params[1]);
    if ($params[0] == 'int')
        $$var = (int)$$var; // SecuChaine::Numeric renvoie une chaîne : comparaisons strictes ci-dessous
}

if (!in_array($p_action, array(1, 2, 3), true))
	$p_action = 3;
if ($p_action == 1)
	$p_room = 0;
elseif ($p_room <= 0)
	$p_action = 1;

/**
 * Lien de retour : uniquement une adresse de ce serveur (évite la redirection vers un site extérieur)
 */
function lien_retour_local($url)
{
	$url = html_entity_decode((string)$url);
	$parties = parse_url($url);
	if ($url == '' || $parties === false || isset($parties['scheme']) && !in_array(strtolower($parties['scheme']), array('http', 'https'), true))
		return '';
	if (isset($parties['host']) && isset($_SERVER['HTTP_HOST']) && strcasecmp($parties['host'].(isset($parties['port']) ? ':'.$parties['port'] : ''), $_SERVER['HTTP_HOST']) != 0)
		return '';
	if (!isset($parties['path']) || strpos($parties['path'], '//') === 0)
		return '';
	return $parties['path'].(isset($parties['query']) ? '?'.$parties['query'] : '');
}

// Domaine : celui de la ressource existante, sinon celui demandé pour la création
$user_id = getUserName();
if ($p_room > 0)
{
	$areaRessource = grr_sql_query1("SELECT area_id FROM ".TABLE_PREFIX."_room WHERE id = ?", "i", [(int)$p_room]);
	if ($areaRessource == -1)
	{
		showAccessDenied($back);
		exit();
	}
	$areaRessource = (int)$areaRessource;
}
else
	$areaRessource = $p_id_area;

// Accès : gestionnaire de la ressource (modification, duplication) ou du domaine (création), selon le niveau configuré
$acces_config_ress_level = (Settings::get('acces_config')) ? Settings::get('acces_config') : 3;
$levelUser = ($p_room > 0) ? SecuAccess::UserLevel($user_id, $p_room) : SecuAccess::UserLevel($user_id, $areaRessource, 'area');
if ($areaRessource <= 0 || $levelUser < $acces_config_ress_level)
{
	showAccessDenied($back);
	exit();
}

$droitsDomaine = SecuAccess::UserLevel($user_id, $areaRessource, 'area');
$droitsRessource = ($p_room > 0) ? SecuAccess::UserLevel($user_id, $p_room) : $droitsDomaine;
$gestionnaireDomaine = ($droitsDomaine >= 4 && $droitsRessource >= 4);
$enablePeriods = grr_sql_query1("SELECT enable_periods FROM ".TABLE_PREFIX."_area WHERE id = ?", "i", [(int)$areaRessource]);

// Domaines vers lesquels la ressource peut être déplacée (créneaux basés sur le temps uniquement)
$domaines = array();
if ($gestionnaireDomaine && $enablePeriods == 'n')
{
	if (SecuAccess::UserLevel($user_id, -1, 'area') >= 6)
		$res = grr_sql_query("SELECT id, area_name FROM ".TABLE_PREFIX."_area WHERE enable_periods = 'n' ORDER BY area_name ASC");
	elseif ($droitsDomaine == 5)
		$res = grr_sql_query("SELECT DISTINCT a.id, a.area_name FROM ".TABLE_PREFIX."_area a, ".TABLE_PREFIX."_j_site_area j, ".TABLE_PREFIX."_j_useradmin_site u
			WHERE a.id = j.id_area AND u.id_site = j.id_site AND u.login = ? AND a.enable_periods = 'n' ORDER BY a.area_name ASC", "s", [$user_id]);
	else
		$res = grr_sql_query("SELECT DISTINCT a.id, a.area_name FROM ".TABLE_PREFIX."_area a, ".TABLE_PREFIX."_j_useradmin_area u
			WHERE a.id = u.id_area AND u.login = ? AND a.enable_periods = 'n' ORDER BY a.area_name ASC", "s", [$user_id]);
	if ($res)
	{
		while ($row1 = mysqli_fetch_row($res))
			$domaines[(int)$row1[0]] = array('id' => (int)$row1[0], 'nom' => $row1[1]);
		mysqli_free_result($res);
	}
}

// Page de retour : celle d'où l'on vient, à défaut la liste des ressources
$lienRetour = lien_retour_local($p_retour);
if ($lienRetour == '' && isset($_SERVER['HTTP_REFERER']) && strpos($_SERVER['HTTP_REFERER'], 'p=admin_edit_ressource') === false)
	$lienRetour = lien_retour_local($_SERVER['HTTP_REFERER']);
if ($lienRetour == '')
	$lienRetour = '?p=admin_room';

$msg = '';

/** Enregistrement **/
if ($p_submit == 1)
{
	VerifyModeDemo();

	// Valeurs existantes conservées pour les champs réservés aux gestionnaires du domaine
	$actuel = array('room_name' => '', 'max_booking' => -1);
	if ($p_room > 0)
	{
		$res = grr_sql_query("SELECT room_name, max_booking FROM ".TABLE_PREFIX."_room WHERE id = ?", "i", [$p_room]);
		if ($res && ($rowActuel = mysqli_fetch_assoc($res)))
			$actuel = $rowActuel;
	}
	if (!$gestionnaireDomaine)
	{
		$p_room_name = $actuel['room_name'];
		$p_max_booking = (int)$actuel['max_booking'];
	}
	// Changement de domaine : uniquement vers un domaine proposé
	if (!isset($domaines[$p_id_area]))
		$p_id_area = $areaRessource;

	$valeurs = array(
		'room_name' => trim((string)$p_room_name),
		'area_id' => $p_id_area,
		'description' => trim((string)$p_description),
		'comment_room' => corriger_caracteres((string)$p_comment_room),
		'show_comment' => ($p_show_comment == 1) ? 'y' : 'n',
		'show_fic_room' => ($p_show_fic_room == 1) ? 'y' : 'n',
		'active_ressource_empruntee' => ($p_active_ressource_empruntee == 1) ? 'y' : 'n',
		'active_cle' => ($p_active_cle == 1) ? 'y' : 'n',
		'active_participant' => in_array($p_active_participant, array(0, 2, 3, 4, 5, 6), true) ? $p_active_participant : 0,
		'inscription_participant' => ($p_inscription_participant >= 0 && $p_inscription_participant <= 6) ? $p_inscription_participant : 0,
		'nb_participant_defaut' => max(0, $p_nb_participant_defaut),
		'capacity' => max(0, $p_capacity),
		'delais_max_resa_room' => max(-1, $p_delais_max_resa_room),
		'delais_min_resa_room' => max(0, $p_delais_min_resa_room),
		'delais_option_reservation' => max(0, $p_delais_option_reservation),
		'allow_action_in_past' => ($p_allow_action_in_past == 1) ? 'y' : 'n',
		'dont_allow_modify' => ($p_dont_allow_modify == 1) ? 'y' : 'n',
		'qui_peut_reserver_pour' => ($p_qui_peut_reserver_pour >= 2 && $p_qui_peut_reserver_pour <= 6) ? $p_qui_peut_reserver_pour : 5,
		'who_can_see' => ($p_who_can_see >= 0 && $p_who_can_see <= 6) ? $p_who_can_see : 0,
		'who_can_book' => ($p_acces_restreint == 1) ? 0 : 1,
		'order_display' => $p_area_order,
		'type_affichage_reser' => ($p_type_affichage_reser == 1) ? 1 : 0,
		'max_booking' => max(-1, $p_max_booking),
		'moderate' => ($p_moderate == 1) ? 1 : 0,
		'statut_room' => ($p_indisponible == 1) ? '0' : '1',
		'confidentiel_resa' => ($p_confidentiel_resa == 1) ? 1 : 0,
		'couleur_active' => ($p_couleur_active == 1) ? 1 : 0,
		'couleur_fond' => (string)$p_couleur_fond,
		'couleur_texte' => (string)$p_couleur_texte,
		'couleur_icone' => (string)$p_couleur_icone,
	);
	$colonnes = implode(' = ?, ', array_keys($valeurs)).' = ?';
	$types = '';
	foreach ($valeurs as $valeur)
		$types .= is_int($valeur) ? 'i' : 's';

	if ($p_action == 3)
	{
		if (grr_sql_command("UPDATE ".TABLE_PREFIX."_room SET ".$colonnes." WHERE id = ?", $types.'i', array_merge(array_values($valeurs), array($p_room))) < 0)
			fatal_error(0, get_vocab('update_room_failed').grr_sql_error());
		// fonctionnalités désactivées : toutes les clés / ressources sont considérées comme restituées
		if ($valeurs['active_cle'] == 'n')
			grr_sql_command("UPDATE ".TABLE_PREFIX."_entry SET clef = 0 WHERE room_id = ?", "i", [$p_room]);
		if ($valeurs['active_ressource_empruntee'] == 'n')
			grr_sql_command("UPDATE ".TABLE_PREFIX."_entry SET statut_entry = '-' WHERE room_id = ?", "i", [$p_room]);
	}
	else
	{
		// création ou duplication
		if (grr_sql_command("INSERT INTO ".TABLE_PREFIX."_room SET picture_room = '', ".$colonnes, $types, array_values($valeurs)) < 0)
			fatal_error(1, grr_sql_error());
		$p_room = (int)mysqli_insert_id($GLOBALS['db_c']);
		$p_action = 3; // on passe en mode modification une fois ajoutée ou dupliquée
	}

	// Nom vide : remplacé maintenant que l'on a l'id
	if ($valeurs['room_name'] == '')
		grr_sql_command("UPDATE ".TABLE_PREFIX."_room SET room_name = ? WHERE id = ?", "si", [get_vocab("room")." ".$p_room, $p_room]);

	// Photos : toutes dans le dossier de la ressource, picture_room désigne la photo principale
	$dossier = '../personnalisation/'.$gc_DossierImg.'/'.ResourcePicture::folder($p_room);
	$principale = (string)grr_sql_query1("SELECT picture_room FROM ".TABLE_PREFIX."_room WHERE id = ?", "i", [(int)$p_room]);
	if ($principale == '-1')
		$principale = '';
	$photos = ResourcePicture::filenames($dossier, $principale);

	// photos cochées pour suppression (uniquement des fichiers réellement présents dans le dossier)
	$demandees = (isset($_POST['p_sup_photos']) && is_array($_POST['p_sup_photos'])) ? array_filter($_POST['p_sup_photos'], 'is_string') : array();
	$aSupprimer = array_intersect($photos, $demandees);
	if (!empty($aSupprimer))
	{
		if (Fichier::TestDroitsDossier($dossier) != 1)
			$msg .= get_vocab('admin_edit_ressource_img_droits').' ';
		else
		{
			foreach ($aSupprimer as $fichier)
				@unlink($dossier.$fichier);
			$photos = array_values(array_diff($photos, $aSupprimer));
		}
	}

	// nouvelles photos
	list($nouvelles, $resultImport) = Import::Images($dossier, $p_room);
	$photos = array_merge($photos, $nouvelles);
	if ($resultImport != '')
		$msg .= str_replace('\\n', ' ', stripslashes($resultImport));

	// photo principale : celle choisie, sinon la principale actuelle si elle existe encore, sinon la première
	$choix = (isset($_POST['p_photo_principale']) && is_string($_POST['p_photo_principale'])) ? $_POST['p_photo_principale'] : '';
	if (in_array($choix, $photos, true))
		$nouvellePrincipale = $choix;
	elseif (in_array($principale, $photos, true))
		$nouvellePrincipale = $principale;
	else
		$nouvellePrincipale = isset($photos[0]) ? $photos[0] : '';
	if ($nouvellePrincipale !== $principale)
	{
		if (grr_sql_command("UPDATE ".TABLE_PREFIX."_room SET picture_room = ? WHERE id = ?", "si", [$nouvellePrincipale, $p_room]) < 0)
			fatal_error(0, get_vocab('update_room_failed').grr_sql_error());
	}

	$d['enregistrement'] = ($msg == '') ? 1 : trim($msg);
}

/** Affichage **/
if ($p_room > 0)
{
	$res = grr_sql_query("SELECT * FROM ".TABLE_PREFIX."_room WHERE id = ?", "i", [$p_room]);
	$row = $res ? mysqli_fetch_assoc($res) : null;
	if (!$row)
		fatal_error(0, get_vocab('error_room').$p_room.get_vocab('not_found'));
	$areaRessource = (int)$row['area_id'];

	$dossier = '../personnalisation/'.$gc_DossierImg.'/'.ResourcePicture::folder($p_room);
	$d['photos'] = array(); // la photo principale en premier
	foreach (ResourcePicture::filenames($dossier, (string)$row['picture_room']) as $fichier)
		$d['photos'][] = array('fichier' => $fichier, 'url' => $dossier.rawurlencode($fichier));
}
else
{
	// Nouvelle ressource : valeurs par défaut
	$row = array('id' => '', 'room_name' => '', 'description' => '', 'picture_room' => '', 'comment_room' => '', 'show_comment' => 'n',
		'capacity' => '', 'delais_max_resa_room' => -1, 'delais_min_resa_room' => 0, 'delais_option_reservation' => 0,
		'allow_action_in_past' => 'n', 'dont_allow_modify' => 'n', 'qui_peut_reserver_pour' => 6, 'who_can_see' => 0, 'who_can_book' => 1,
		'order_display' => 0, 'type_affichage_reser' => 0, 'max_booking' => -1, 'statut_room' => '1', 'moderate' => 0, 'show_fic_room' => 'n',
		'active_ressource_empruntee' => 'n', 'active_cle' => 'n', 'active_participant' => 0, 'inscription_participant' => 1,
		'nb_participant_defaut' => 0, 'confidentiel_resa' => 0, 'couleur_active' => 0, 'couleur_fond' => '#2ECC71', 'couleur_texte' => '#000000', 'couleur_icone' => '#000000');
}

$titresAction = array(1 => 'addroom', 2 => 'duplique_ressource', 3 => 'editroom');
$trad['TitrePage'] = $trad['admin_room'];
$trad['SousTitrePage'] = grr_sql_query1("SELECT area_name FROM ".TABLE_PREFIX."_area WHERE id = ?", "i", [(int)$areaRessource]).' - '.get_vocab($titresAction[$p_action]);

$d['action'] = $p_action;
$d['idRessource'] = $p_room;
$d['idDomaine'] = $areaRessource;
$d['lienRetour'] = $lienRetour;
$d['gestionnaireDomaine'] = $gestionnaireDomaine;
$d['deplacementDomaine'] = ($gestionnaireDomaine && $enablePeriods == 'n');

// Hook pour module externe : les modules lisent l'id de la ressource dans $_GET['room'] (compatibilité, y compris après enregistrement)
if ($p_room > 0 && $p_action == 3)
	$_GET['room'] = $p_room;
else
	unset($_GET['room']);
$resulHook = Hook::Appel("hookEditRoom1");
$d['hookEditRoom1'] = $resulHook['hookEditRoom1'];

echo $twig->render('admin_edit_ressource.twig', array('liensMenu' => $menuAdminT, 'liensMenuN2' => $menuAdminTN2, 'd' => $d, 'trad' => $trad, 'settings' => $AllSettings, 'ressource' => $row, 'domaines' => array_values($domaines)));
?>
