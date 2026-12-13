<?php
/**
 * admin_calend_jour_cycle3.php
 * Interface de visualisation et de modification du calendrier des jours cycles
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

$grr_script_name = "admin_calend_jour_cycle3.php";

SecuAccess::CheckAccess(6, $back);

require_once "./modeles/admin_calend_jour_cycle.php";

// les variables attendues : array(type, valeur par défaut)
$form_vars = array(
	'p_date'      => array('int', 0),   // journée sélectionnée (timestamp à 0 h)
	'p_action'    => array('int', 0),   // 1 : enregistrement de la journée sélectionnée
	'p_selection' => array('int', -1),  // 0 : pas de jour cycle, 1 : numéro de jour cycle, 2 : titre
	'p_jour'      => array('int', 0),   // numéro de jour cycle (1 à nombre_jours_Jours_Cycles)
	'p_titre'     => array('', '')      // titre de la journée, contrôlé ci-dessous
);
foreach ($form_vars as $var => $params)
	$$var = SecuChaine::GetFormVarSecure($var, $params[0], $params[1]);
foreach (array('p_date', 'p_action', 'p_selection', 'p_jour') as $var)
	$$var = (int) $$var;
$p_titre = trim((string) $p_titre);

$debut  = (int) Settings::get("begin_bookings");
$fin    = (int) Settings::get("end_bookings");
$nombre = max(1, (int) Settings::get("nombre_jours_Jours_Cycles"));

$trad['TitrePage'] = get_vocab('admin_calend_jour_cycle_titre');

// une journée valide : minuit, dans la plage de réservation
$dateValide = ($p_date > 0 && date('H:i:s', $p_date) === '00:00:00' && $p_date >= mktime(0, 0, 0, date('n', $debut), 1, date('Y', $debut)) && $p_date <= $fin);

if ($p_action == 1 && $_SERVER['REQUEST_METHOD'] === 'POST')
{
	VerifyModeDemo();
	$valeur = null;
	if (!$dateValide || !in_array($p_selection, array(0, 1, 2), true))
		$d['enregistrement'] = get_vocab('invalid_parameters');
	elseif ($p_selection == 1 && ($p_jour < 1 || $p_jour > $nombre))
		$d['enregistrement'] = get_vocab('invalid_parameters');
	// titre : commence par une lettre, 20 caractères au plus (taille de la colonne)
	elseif ($p_selection == 2 && !preg_match('/^\p{L}[\p{L}\p{N} _.\-]{0,19}$/u', $p_titre))
		$d['enregistrement'] = get_vocab('admin_calend_jour_cycle_titre_invalide');
	else
	{
		$ok = (grr_sql_command("DELETE FROM ".TABLE_PREFIX."_calendrier_jours_cycle WHERE DAY = ?", "i", [$p_date]) >= 0);
		if ($ok && $p_selection > 0)
			$ok = (grr_sql_command("INSERT INTO ".TABLE_PREFIX."_calendrier_jours_cycle (DAY, Jours) VALUES (?, ?)", "is", [$p_date, $p_selection == 1 ? (string) $p_jour : $p_titre]) >= 0);
		$d['enregistrement'] = $ok ? 1 : get_vocab('message_records_error');
	}
}

$d['jours'] = JoursCycles::charger();

// Journée sélectionnée
if ($dateValide)
{
	$valeur = isset($d['jours'][$p_date]) ? (string) $d['jours'][$p_date] : null;
	$d['selection'] = array(
		'date'    => $p_date,
		'libelle' => affiche_date($p_date),
		'valeur'  => $valeur,
		'type'    => ($valeur === null) ? 0 : (ctype_digit($valeur) && (int) $valeur > 0 ? 1 : 2)
	);
}

$d['joursSemaine']  = JoursCycles::joursSemaine(isset($weekstarts) ? (int) $weekstarts : 0);
$d['mois']          = JoursCycles::mois($debut, $fin, isset($weekstarts) ? (int) $weekstarts : 0);
$d['initialeCycle'] = mb_strtoupper(mb_substr(get_vocab("rep_type_6"), 0, 1));

$AllSettings = Settings::getAll();

echo $twig->render('admin_calend_jour_cycle3.twig', array('liensMenu' => $menuAdminT, 'liensMenuN2' => $menuAdminTN2, 'd' => $d, 'trad' => $trad, 'settings' => $AllSettings));
?>
