<?php
/**
 * admin_calend_jour_cycle2.php
 * Interface de création ou de régénération du calendrier des jours cycles
 * Ce script fait partie de l'application GRR
 * Dernière modification : $Date: 2026-12-12 18:10$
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

$grr_script_name = "admin_calend_jour_cycle2.php";

SecuAccess::CheckAccess(6, $back);

require_once "./modeles/admin_calend_jour_cycle.php";

// les variables attendues : array(type, valeur par défaut)
$form_vars = array(
	'p_action' => array('int', 0),      // 1 : création ou régénération du calendrier
	'p_jours'  => array('array', array()) // timestamps des journées cochées
);
foreach ($form_vars as $var => $params)
	$$var = SecuChaine::GetFormVarSecure($var, $params[0], $params[1]);
$p_action = (int) $p_action;

$debut = (int) Settings::get("begin_bookings");
$fin   = (int) Settings::get("end_bookings");

$trad['TitrePage'] = get_vocab('admin_calend_jour_cycle_titre');

if ($p_action == 1 && $_SERVER['REQUEST_METHOD'] === 'POST')
{
	VerifyModeDemo();

	// journées cochées, dans la plage de réservation, par ordre chronologique
	$journees = array();
	foreach ((array) $p_jours as $ts)
	{
		$ts = (int) $ts;
		if ($ts >= mktime(0, 0, 0, date('n', $debut), 1, date('Y', $debut)) && $ts <= $fin && date('H:i:s', $ts) === '00:00:00')
			$journees[$ts] = $ts;
	}
	ksort($journees);

	$nombre = max(1, (int) Settings::get("nombre_jours_Jours_Cycles"));
	$cycle  = (int) Settings::get("jour_debut_Jours_Cycles");
	if ($cycle < 1 || $cycle > $nombre)
		$cycle = 1;

	// le calendrier est entièrement recréé ; les numéros se suivent de 1 à $nombre
	$ok = (grr_sql_command("DELETE FROM ".TABLE_PREFIX."_calendrier_jours_cycle") >= 0);
	foreach ($journees as $ts)
	{
		if (!$ok)
			break;
		$ok = (grr_sql_command("INSERT INTO ".TABLE_PREFIX."_calendrier_jours_cycle (DAY, Jours) VALUES (?, ?)", "is", [$ts, (string) $cycle]) >= 0);
		$cycle = ($cycle >= $nombre) ? 1 : $cycle + 1;
	}
	$d['enregistrement'] = $ok ? 1 : get_vocab('message_records_error');
}

$d['joursSemaine'] = JoursCycles::joursSemaine(isset($weekstarts) ? (int) $weekstarts : 0);
$d['mois']         = JoursCycles::mois($debut, $fin, isset($weekstarts) ? (int) $weekstarts : 0);
$d['jours']        = JoursCycles::charger();

$AllSettings = Settings::getAll();

echo $twig->render('admin_calend_jour_cycle2.twig', array('liensMenu' => $menuAdminT, 'liensMenuN2' => $menuAdminTN2, 'd' => $d, 'trad' => $trad, 'settings' => $AllSettings));
?>
