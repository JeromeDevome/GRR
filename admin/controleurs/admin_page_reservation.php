<?php
/**
 * admin_page_reservation.php
 * Interface permettant à l'administrateur la configuration de certains paramètres généraux
 * Ce script fait partie de l'application GRR.
 * Dernière modification : $Date: 2026-05-30 17:30$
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

$grr_script_name = 'admin_page_reservation.php';

// Accès à la page
SecuAccess::CheckAccess(6, $back);

require_once("../include/pages.class.php");

if (!Pages::load()) {
	die(get_vocab('admin_msg_erreur_chargement_pages'));
}

// Zones de vacances scolaires (France) disponibles
/*$zonesVacances = array();
$vacances = simplexml_load_file('../include/vacances.xml');
if ($vacances !== false) {
	foreach ($vacances->academies->children() as $academie) {
		$zone = (string) $academie['zone'];
		if ($zone !== '' && !in_array($zone, $zonesVacances, true))
			$zonesVacances[] = $zone;
	}
	sort($zonesVacances);
}*/

// Réglages enregistrés par la page : paramètre => array(nom du réglage, type, valeurs admises)
// Les valeurs admises sont une liste, ou array('min' => x) pour un nombre. Une valeur non admise garde le réglage actuel.
$oui_non = array(0, 1);
$affichage = array(0, 1, 2); // ne pas afficher / afficher / infobulle
$niveaux = array(0, 1, 2, 3, 4, 5, 6);
// Types de réservation : type des réservations créées à la validation des demandes (formulaire contactresa)
$typesReservation = array();
$res = grr_sql_query("SELECT id, type_letter, type_name FROM ".TABLE_PREFIX."_type_area ORDER BY order_display, type_letter");
if ($res)
	while ($ligne = mysqli_fetch_row($res))
		$typesReservation[] = array('id' => (int) $ligne[0], 'lettre' => $ligne[1], 'nom' => $ligne[2]);
$reglages = array(
	// 0 : type par défaut du domaine de la ressource
	'p_demande_resa_type'             => array('demande_resa_type', 'int', array_merge(array(0), array_column($typesReservation, 'id'))),
	// Accès & droits
	'p_visu_fiche_description'        => array('visu_fiche_description', 'int', $niveaux),
	'p_acces_fiche_reservation'       => array('acces_fiche_reservation', 'int', $niveaux),
	'p_acces_config'                  => array('acces_config', 'int', array(3, 4, 5, 6)),
	'p_allow_user_delete_after_begin' => array('allow_user_delete_after_begin', 'int', array(0, 1, 2)),
	'p_allow_gestionnaire_modify_del' => array('allow_gestionnaire_modify_del', 'int', $oui_non),
	'p_UserAllRoomsMaxBooking'        => array('UserAllRoomsMaxBooking', 'int', array('min' => -1)),
	// Fonctionnalités
	'p_select_date_directe'           => array('select_date_directe', 'int', $oui_non),
	'p_periodicite'                   => array('periodicite', 'int', $oui_non),
	'p_periodicite_hors_feries'       => array('periodicite_hors_feries', 'int', $oui_non),
	'p_periodicite_hors_vacances'     => array('periodicite_hors_vacances', 'int', $oui_non),
	'p_show_courrier'                 => array('show_courrier', 'int', $oui_non),
	'p_fct_echange_resa'              => array('fct_echange_resa', 'int', $oui_non),
	'p_fct_drag_drop'                 => array('fct_drag_drop', 'int', $oui_non),
	'p_jours_cycles_actif'            => array('jours_cycles_actif', 'int', $oui_non),
	'p_mail_etat_destinataire'        => array('mail_etat_destinataire', 'int', array(0, 1, 2)),
	'p_mail_destinataire'             => array('mail_destinataire', 'string', null),
	'p_mail_user_destinataire'        => array('mail_user_destinataire', 'int', $oui_non),
	'p_mail_contact_resa_captcha'     => array('mail_contact_resa_captcha', 'int', $oui_non),
	// Apparence
	'p_area_list_format'              => array('area_list_format', 'alphanumeric', array('list', 'select', 'item')),
	'p_id_site'                       => array('default_site', 'int', array('min' => -1)),
	'p_id_area'                       => array('default_area', 'int', array('min' => -1)),
	'p_id_room'                       => array('default_room', 'int', array('min' => -1)),
	'p_menu_gauche'                   => array('menu_gauche', 'int', array(0, 1, 2)),
	'p_display_level_email'           => array('display_level_email', 'int', $niveaux),
	'p_pview_new_windows'             => array('pview_new_windows', 'int', $oui_non),
	'p_display_level_view_entry'      => array('display_level_view_entry', 'int', $oui_non),
	'p_javascript_info_disabled'      => array('javascript_info_disabled', 'int', $oui_non),
	'p_legend'                        => array('legend', 'int', $oui_non),
	'p_legend_icones'                 => array('legend_icones', 'int', $oui_non),
	'p_imprimante'                    => array('imprimante', 'int', $oui_non),
	'p_pdf'                           => array('pdf', 'int', $oui_non),
	'p_show_feries'                   => array('show_feries', 'int', $oui_non),
	'p_show_holidays'                 => array('show_holidays', 'int', $oui_non),
	'p_nb_calendar'                   => array('nb_calendar', 'int', $niveaux),
	'p_max_resa_affiche'              => array('max_resa_affiche', 'int', array('min' => 1)),
	'p_longueur_liste_ressources_max' => array('longueur_liste_ressources_max', 'int', array('min' => 1)),
	'p_form_layout_centered'          => array('form_layout_centered', 'int', $oui_non),
	// Performance
	'p_calcul_plus_semaine_all'       => array('calcul_plus_semaine_all', 'int', $oui_non),
	'p_calcul_plus_mois'              => array('calcul_plus_mois', 'int', $oui_non),
	'p_calcul_plus_mois2_all'         => array('calcul_plus_mois2_all', 'int', $oui_non)
);

// Affichage des informations des réservations dans les plannings, par statut
$infosPlanning = array('beneficiaire', 'creator', 'horaires', 'short_description', 'full_description', 'type', 'participants');
$statutsPlanning = array('nc', 'vi', 'us', 'gr', 'ad');
foreach ($infosPlanning as $info)
	foreach ($statutsPlanning as $statut)
		// les horaires restent toujours visibles pour les utilisateurs connectés
		$reglages['p_display_'.$info.'_'.$statut] = array('display_'.$info.'_'.$statut, 'int', ($info == 'horaires' && in_array($statut, array('us', 'gr', 'ad'))) ? array(1, 2) : $affichage);

// les autres variables attendues : array(type, valeur par défaut)
$form_vars = array(
	'p_submit'           => array('int', 0),
	'p_sync'             => array('int', 0),  // 3 : type d'affichage, 4 : site, domaine et ressource par défaut
	'p_plageresa'        => array('string', ''),
	'p_textecontactresa' => array('', null)  // HTML de l'éditeur
);
foreach ($form_vars as $var => $params)
	$$var = SecuChaine::GetFormVarSecure($var, $params[0], $params[1]);
$p_submit = (int) $p_submit;
$p_sync = (int) $p_sync;

$settings_results = array();

if ($p_submit == 1 && $_SERVER['REQUEST_METHOD'] === 'POST')
{
	// Réglages : une valeur absente ou non admise garde la valeur actuelle
	foreach ($reglages as $param => $reglage)
	{
		list($nom, $type, $admis) = $reglage;
		$valeur = SecuChaine::GetFormVarSecure($param, $type, null);
		if ($valeur === null)
			continue;
		if ($type == 'int')
		{
			// nombre laissé vide : valeur minimale (-1 = pas de restriction), sinon on garde l'actuel
			if ($valeur === '' && !isset($admis['min']))
				continue;
			$valeur = ($valeur === '') ? $admis['min'] : (int) $valeur;
		}
		if (is_array($admis))
		{
			if (isset($admis['min']))
			{
				if ($valeur < $admis['min'])
					$valeur = $admis['min'];
			}
			elseif (!in_array($valeur, $admis, true))
				continue;
		}
		$settings_results[] = Settings::set2($nom, $valeur);
	}

	// Texte affiché avant le formulaire de contact
	if ($p_textecontactresa !== null && !Pages::set("contactresa", "contactresa", $p_textecontactresa))
		$settings_results[] = array(4, get_vocab('message_records_error').' contactresa');

	// Dates de début et de fin des réservations, enregistrées en dernier :
	// si des réservations doivent être supprimées, une confirmation est demandée
	$dates = explode(' - ', $p_plageresa);
	$debut = (count($dates) == 2) ? DateTime::createFromFormat('!d/m/Y', trim($dates[0])) : false;
	$fin   = (count($dates) == 2) ? DateTime::createFromFormat('!d/m/Y', trim($dates[1])) : false;
	if ($debut !== false && $fin !== false)
	{
		$begin_bookings = $debut->getTimestamp();
		$end_bookings   = max($fin->getTimestamp(), $begin_bookings);

		$aSupprimer = 0;
		$res = grr_sql_query("SELECT COUNT(*) FROM ".TABLE_PREFIX."_entry WHERE end_time < ? OR start_time > ?", "ii", [$begin_bookings, $end_bookings]);
		if ($res && ($ligne = mysqli_fetch_row($res)))
			$aSupprimer += (int) $ligne[0];
		$res = grr_sql_query("SELECT COUNT(*) FROM ".TABLE_PREFIX."_repeat WHERE end_date < ? OR start_time > ?", "ii", [$begin_bookings, $end_bookings]);
		if ($res && ($ligne = mysqli_fetch_row($res)))
			$aSupprimer += (int) $ligne[0];

		if ($aSupprimer > 0)
		{
			header("Location: ?p=admin_change_date_bookings&p_begin_bookings=".$begin_bookings."&p_end_bookings=".$end_bookings);
			exit();
		}
		$settings_results[] = Settings::set2("begin_bookings", $begin_bookings);
		$settings_results[] = Settings::set2("end_bookings", $end_bookings);
	}
	elseif ($p_plageresa !== '')
		$settings_results[] = array(4, get_vocab('message_records_error').' '.get_vocab('title_begin_end_bookings'));

	$d['settings_results'] = $settings_results;
}

// Synchronisation des préférences de tous les utilisateurs avec les valeurs par défaut
if (($p_sync == 3 || $p_sync == 4) && $_SERVER['REQUEST_METHOD'] === 'POST')
{
	if ($p_sync == 3)
		$ok = grr_sql_command("UPDATE ".TABLE_PREFIX."_utilisateurs SET default_list_type = ?", "s", [Settings::get('area_list_format')]) >= 0;
	else
		$ok = grr_sql_command("UPDATE ".TABLE_PREFIX."_utilisateurs SET default_site = ?, default_area = ?, default_room = ?", "iii", [(int) Settings::get('default_site'), (int) Settings::get('default_area'), (int) Settings::get('default_room')]) >= 0;

	$d['enregistrement'] = $ok ? get_vocab('admin_page_reservation_sync_terminee') : get_vocab('message_records_error');
}

/** Affichage de la page **/
if (!Settings::load()) {
	die(get_vocab('admin_msg_erreur_chargement_settings'));
}
$AllSettings = Settings::getAll();

// Début et fin des réservations
$d['begin_bookings'] = date('d/m/Y', (int) Settings::get('begin_bookings'));
$d['end_bookings']   = date('d/m/Y', (int) Settings::get('end_bookings'));

if (!Pages::load()) {
	die(get_vocab('admin_msg_erreur_chargement_pages'));
}
$d['contactresa'] = Pages::get('contactresa');

// Liste des sites
$d['sites'] = array();
if (Settings::get('module_multisite') == 1) {
	$res = grr_sql_query("SELECT id, sitename FROM ".TABLE_PREFIX."_site ORDER BY id ASC");
	if ($res)
		while ($ligne = mysqli_fetch_row($res))
			$d['sites'][] = array('id' => (int) $ligne[0], 'nom' => $ligne[1]);
}

//$d['zonesVacances']   = $zonesVacances;
$d['typesReservation'] = $typesReservation;
$d['infosPlanning']   = $infosPlanning;
$d['statutsPlanning'] = $statutsPlanning;

echo $twig->render($page.'.twig', array('liensMenu' => $menuAdminT, 'liensMenuN2' => $menuAdminTN2, 'd' => $d, 'trad' => $trad, 'settings' => $AllSettings));

?>
