<?php
/**
 * admin_delete_entry.php
 * Interface permettant à l'administrateur de supprimer des réservations avant une date, après une date ou entre deux dates
 * Ce script fait partie de l'application GRR
 * Dernière modification : $Date: 2026-12-12 22:30$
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
// Administrateur de domaine au minimum ; la suppression est ensuite limitée aux domaines administrés
SecuAccess::CheckAccess(4, $back);

$grr_script_name = "admin_delete_entry.php";

// les variables attendues : array(type, valeur par défaut)
$form_vars = array(
	'p_action'     => array('int', 0),          // 1 : aperçu, 2 : suppression confirmée
	'p_mode'       => array('alphanumeric', ''), // avant, apres ou entre
	'p_date_debut' => array('string', ''),      // jj/mm/aaaa : réservations commençant à partir de ce jour (modes apres et entre)
	'p_date_fin'   => array('string', ''),      // jj/mm/aaaa : réservations terminées au plus tard ce jour (modes avant et entre)
	'p_domaines'   => array('array', array())   // identifiants des domaines cochés
);
// récupération des valeurs des variables passées en paramètres
foreach($form_vars as $var => $params)
	$$var = SecuChaine::GetFormVarSecure($var, $params[0], $params[1]);
$p_action = (int) $p_action;
if (!in_array($p_mode, array('avant', 'apres', 'entre'), true))
	$p_mode = 'avant';

// Lit une date jj/mm/aaaa, false si elle est invalide
function lireDateSuppression($texte)
{
	$date = DateTime::createFromFormat('!d/m/Y', $texte);
	return ($date !== false && $date->format('d/m/Y') === $texte) ? $date : false;
}

// Domaines administrés par l'utilisateur
$domaines = array();
$res = grr_sql_query("SELECT id, area_name FROM ".TABLE_PREFIX."_area ORDER BY order_display, area_name");
if ($res)
	foreach ($res as $row)
		if (SecuAccess::UserLevel(getUserName(), (int) $row['id'], 'area') >= 4)
			$domaines[(int) $row['id']] = array('id' => (int) $row['id'], 'nom' => $row['area_name'], 'nb' => 0, 'coche' => false);

// Domaines cochés, limités aux domaines administrés
$selection = array();
foreach ((array) $p_domaines as $id)
	if (isset($domaines[(int) $id]))
		$selection[] = (int) $id;
$selection = array_values(array_unique($selection));

$debut = lireDateSuppression($p_date_debut);
$fin   = lireDateSuppression($p_date_fin);

$d['etape'] = 0;      // 0 : formulaire, 1 : confirmation
$d['erreur'] = '';
$d['nbTotal'] = 0;
$d['nbSupprimees'] = -1;
$d['periode'] = '';

if ($p_action > 0 && $_SERVER['REQUEST_METHOD'] === 'POST')
{
	// Condition sur les réservations selon le mode ; les dates choisies sont incluses
	$condition = array();
	$types = '';
	$params = array();
	if ($p_mode != 'avant' && $debut === false)
		$d['erreur'] = get_vocab('admin_delete_entry_date_invalide');
	elseif ($p_mode != 'apres' && $fin === false)
		$d['erreur'] = get_vocab('admin_delete_entry_date_invalide');
	elseif ($p_mode == 'entre' && $fin < $debut)
		$d['erreur'] = get_vocab('admin_delete_entry_plage_invalide');
	elseif (count($selection) == 0)
		$d['erreur'] = get_vocab('admin_delete_entry_aucun_domaine');
	else
	{
		if ($p_mode != 'avant')
		{
			$condition[] = "e.start_time >= ?";
			$types .= 'i';
			$params[] = $debut->getTimestamp();
		}
		if ($p_mode != 'apres')
		{
			$condition[] = "e.end_time < ?";
			$types .= 'i';
			$params[] = (clone $fin)->modify('+1 day')->getTimestamp();
		}
		if ($p_mode == 'avant')
			$d['periode'] = get_vocab('admin_delete_entry_fin')." ".$p_date_fin;
		elseif ($p_mode == 'apres')
			$d['periode'] = get_vocab('admin_delete_entry_debut')." ".$p_date_debut;
		else
			$d['periode'] = str_replace(array('%debut%', '%fin%'), array($p_date_debut, $p_date_fin), get_vocab('admin_delete_entry_periode_entre'));

		$types .= str_repeat('i', count($selection));
		$params = array_merge($params, $selection);
		$where = " WHERE ".implode(" AND ", $condition)." AND r.area_id IN (".implode(',', array_fill(0, count($selection), '?')).")";
		$jointure = " FROM ".TABLE_PREFIX."_entry e JOIN ".TABLE_PREFIX."_room r ON r.id = e.room_id".$where;

		if ($p_action == 2)
		{
			VerifyModeDemo();

			// Séries concernées, à supprimer ensuite si elles n'ont plus de réservation
			$series = array();
			$res = grr_sql_query("SELECT DISTINCT e.repeat_id".$jointure." AND e.repeat_id > 0", $types, $params);
			if ($res)
				foreach ($res as $row)
					$series[] = (int) $row['repeat_id'];

			// Données liées aux réservations, puis les réservations
			grr_sql_command("DELETE p FROM ".TABLE_PREFIX."_participants p JOIN ".TABLE_PREFIX."_entry e ON e.id = p.idresa JOIN ".TABLE_PREFIX."_room r ON r.id = e.room_id".$where, $types, $params);
			grr_sql_command("DELETE m FROM ".TABLE_PREFIX."_entry_moderate m JOIN ".TABLE_PREFIX."_entry e ON e.id = m.id JOIN ".TABLE_PREFIX."_room r ON r.id = e.room_id".$where, $types, $params);
			$nb = grr_sql_command("DELETE e".$jointure, $types, $params);

			foreach (array_chunk($series, 500) as $lot)
				grr_sql_command("DELETE rp FROM ".TABLE_PREFIX."_repeat rp WHERE rp.id IN (".implode(',', array_fill(0, count($lot), '?')).") AND NOT EXISTS (SELECT 1 FROM ".TABLE_PREFIX."_entry e WHERE e.repeat_id = rp.id)", str_repeat('i', count($lot)), $lot);

			if ($nb < 0)
				$d['erreur'] = get_vocab('admin_delete_entry_erreur');
			else
				$d['nbSupprimees'] = (int) $nb;
			$selection = array();
		}
		else
		{
			// Aperçu : nombre de réservations par domaine
			$res = grr_sql_query("SELECT r.area_id, COUNT(*) AS nb".$jointure." GROUP BY r.area_id", $types, $params);
			if ($res)
				foreach ($res as $row)
					$domaines[(int) $row['area_id']]['nb'] = (int) $row['nb'];
			foreach ($selection as $id)
				$d['nbTotal'] += $domaines[$id]['nb'];
			$d['etape'] = 1;
		}
	}
}

foreach ($selection as $id)
	$domaines[$id]['coche'] = true;

$d['mode'] = $p_mode;
$d['dateDebut'] = ($debut !== false) ? $p_date_debut : date('d/m/Y');
$d['dateFin'] = ($fin !== false) ? $p_date_fin : date('d/m/Y');
$d['domaines'] = array_values($domaines);
$d['selection'] = $selection;

$trad['TitrePage'] = get_vocab('admin_delete_entry');

echo $twig->render($page.'.twig', array('liensMenu' => $menuAdminT, 'liensMenuN2' => $menuAdminTN2, 'd' => $d, 'trad' => $trad, 'settings' => $AllSettings));
?>
