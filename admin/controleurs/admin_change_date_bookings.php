<?php
/**
 * admin_change_date_bookings.php
 * interface de confirmation des changements de date de début et de fin de réservation
 * Ce script fait partie de l'application GRR
 * Dernière modification : $Date: 2026-12-12 20:35$
 * @author    Laurent Delineau & JeromeB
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

$grr_script_name = "admin_change_date_bookings.php";

SecuAccess::CheckAccess(6, $back);

// les variables attendues : array(type, valeur par défaut)
$form_vars = array(
	'p_valider'        => array('int', 0), // 1 : confirmation des nouvelles dates
	'p_begin_bookings' => array('int', 0), // timestamp du début de la plage de réservation
	'p_end_bookings'   => array('int', 0)  // timestamp de la fin de la plage de réservation
);
// récupération des valeurs des variables passées en paramètres
foreach($form_vars as $var => $params)
	$$var = (int) SecuChaine::GetFormVarSecure($var, $params[0], $params[1]);

// Sans plage valide, rien à confirmer : une date de fin à 0 supprimerait toutes les réservations
if ($p_begin_bookings <= 0 || $p_end_bookings <= 0 || $p_end_bookings < $p_begin_bookings)
{
	header("Location: ?p=admin_page_reservation");
	exit();
}

if ($p_valider == 1 && $_SERVER['REQUEST_METHOD'] === 'POST')
{
	VerifyModeDemo();

	// Suppression de tout ce qui est en dehors de la nouvelle plage
	$tables = array(
		'_entry'               => array('end_time', 'start_time'),
		'_repeat'              => array('end_date', 'start_time'),
		'_entry_moderate'      => array('end_time', 'start_time'),
		'_calendar'            => array('DAY', 'DAY'),
		'_calendrier_feries'   => array('DAY', 'DAY'),
		'_calendrier_vacances' => array('DAY', 'DAY')
	);

	$debut = Settings::set2("begin_bookings", $p_begin_bookings);
	if ($debut[0] == 1) // enregistrement réussi
		foreach ($tables as $table => $colonnes)
			grr_sql_command("DELETE FROM ".TABLE_PREFIX.$table." WHERE ".$colonnes[0]." < ?", "i", [$p_begin_bookings]);

	$fin = Settings::set2("end_bookings", $p_end_bookings);
	if ($fin[0] == 1)
		foreach ($tables as $table => $colonnes)
			grr_sql_command("DELETE FROM ".TABLE_PREFIX.$table." WHERE ".$colonnes[1]." > ?", "i", [$p_end_bookings]);

	header("Location: ?p=admin_page_reservation");
	exit();
}

// Nombre de réservations qui seront supprimées, pour information
$nbReservations = 0;
$res = grr_sql_query("SELECT COUNT(*) FROM ".TABLE_PREFIX."_entry WHERE end_time < ? OR start_time > ?", "ii", [$p_begin_bookings, $p_end_bookings]);
if ($res && ($ligne = mysqli_fetch_row($res)))
	$nbReservations = (int) $ligne[0];

$d['beginBookings']    = $p_begin_bookings;
$d['endBookings']      = $p_end_bookings;
$d['plageSelectionnee'] = date("d/m/Y", $p_begin_bookings)." - ".date("d/m/Y", $p_end_bookings);
$d['nbReservations']   = $nbReservations;

echo $twig->render($page.'.twig', array('liensMenu' => $menuAdminT, 'liensMenuN2' => $menuAdminTN2, 'd' => $d, 'trad' => $trad, 'settings' => $AllSettings));
?>
