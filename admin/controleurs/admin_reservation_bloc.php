<?php
/**
 * admin_reservation_bloc.php
 * interface permettant la réservation ou la suppression en bloc de créneaux sur un calendrier
 * Ce script fait partie de l'application GRR
 * Dernière modification : $Date: 2026-12-12 23:00$
 * @author    JeromeB & Laurent Delineau & Marc-Henri PAMISEUX & Yan Naessens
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

$grr_script_name = "admin_reservation_bloc.php";

// Administrateur de domaine au minimum ; seuls les domaines administrés sont proposés
SecuAccess::CheckAccess(4, $back);

require_once "./modeles/admin_calend_jour_cycle.php";

// les variables attendues : array(type, valeur par défaut)
$form_vars = array(
	'p_etape'         => array('int', 1),           // 1 : action et domaines, 2 : ressources, 3 : calendrier, 4 : enregistrement
	'p_type_resa'     => array('alphanumeric', ''), // resa ou suppression
	'p_domaines'      => array('array', array()),   // identifiants des domaines choisis
	'p_ressources'    => array('array', array()),   // identifiants des ressources choisies
	'p_beneficiaire'  => array('string', ''),             // login du bénéficiaire (vérifié plus bas)
	'p_nom'           => array('string', ''),             // brève description
	'p_description'   => array('string', ''),             // description complète
	'p_type'          => array('alphanumeric', ''), // lettre du type de réservation
	'p_heure_debut'   => array('string', ''),             // hh:mm (domaines à créneaux horaires)
	'p_heure_fin'     => array('string', ''),
	'p_periode_debut' => array('int', -1),          // numéro de créneau (domaines à créneaux pré-définis)
	'p_periode_fin'   => array('int', -1),
	'p_jours'         => array('array', array())    // timestamps des journées cochées
);
// récupération des valeurs des variables passées en paramètres
foreach($form_vars as $var => $params)
	$$var = SecuChaine::GetFormVarSecure($var, $params[0], $params[1]);
$p_etape = min(4, max(1, (int) $p_etape));
$p_periode_debut = (int) $p_periode_debut;
$p_periode_fin = (int) $p_periode_fin;
if (!in_array($p_type_resa, array('resa', 'suppression'), true))
	$p_type_resa = 'resa';
foreach (array('p_beneficiaire', 'p_nom', 'p_description', 'p_type', 'p_heure_debut', 'p_heure_fin') as $var)
	$$var = is_string($$var) ? trim($$var) : '';

// Ne garde que les entiers d'une liste qui figurent parmi les clés autorisées
function filtrerIdentifiants($valeurs, $autorises)
{
	$liste = array();
	foreach ((array) $valeurs as $v)
		if (isset($autorises[(int) $v]))
			$liste[(int) $v] = (int) $v;
	return array_values($liste);
}

// Lit une heure hh:mm, false si elle est invalide
function lireHeureBloc($texte)
{
	if (!preg_match('/^([01]?[0-9]|2[0-3]):([0-5][0-9])$/', (string) $texte, $m))
		return false;
	return array((int) $m[1], (int) $m[2]);
}

$erreur = '';
$etape = 1;

// Étape 1 : domaines administrés par l'utilisateur
$domaines = array();
$res = grr_sql_query("SELECT id, area_name, enable_periods FROM ".TABLE_PREFIX."_area ORDER BY order_display, area_name");
if ($res)
	foreach ($res as $row)
		if (SecuAccess::UserLevel(getUserName(), (int) $row['id'], 'area') >= 4)
			$domaines[(int) $row['id']] = array('id' => (int) $row['id'], 'nom' => $row['area_name'], 'periodes' => ($row['enable_periods'] == 'y'));
$selDomaines = filtrerIdentifiants($p_domaines, $domaines);

// Étape 2 : ressources visibles des domaines choisis, bénéficiaires et types
$ressources = array();
$beneficiaires = array();
$types = array();
if ($p_etape >= 2)
{
	if (count($selDomaines) == 0)
		$erreur = get_vocab('admin_reservation_bloc_aucun_domaine');
	else
	{
		$etape = 2;
		$invisibles = SecuAccess::UserResource(getUserName(), 'all');
		$marques = implode(',', array_fill(0, count($selDomaines), '?'));
		$res = grr_sql_query("SELECT r.id, r.room_name, r.area_id FROM ".TABLE_PREFIX."_room r JOIN ".TABLE_PREFIX."_area a ON a.id = r.area_id WHERE r.area_id IN (".$marques.") ORDER BY a.order_display, a.area_name, r.order_display, r.room_name", str_repeat('i', count($selDomaines)), $selDomaines);
		if ($res)
			foreach ($res as $row)
				if (!in_array($row['id'], $invisibles))
					$ressources[(int) $row['id']] = array('id' => (int) $row['id'], 'nom' => $row['room_name'], 'domaine' => (int) $row['area_id']);

		if ($p_type_resa == 'resa')
		{
			$res = grr_sql_query("SELECT login, nom, prenom FROM ".TABLE_PREFIX."_utilisateurs WHERE etat != 'inactif' AND statut != 'visiteur' ORDER BY nom, prenom");
			if ($res)
				foreach ($res as $row)
					$beneficiaires[$row['login']] = array('id' => $row['login'], 'nom' => $row['nom'], 'prenom' => $row['prenom']);
			// Types autorisés dans tous les domaines choisis
			$res = grr_sql_query("SELECT t.type_name, t.type_letter FROM ".TABLE_PREFIX."_type_area t WHERE NOT EXISTS (SELECT 1 FROM ".TABLE_PREFIX."_j_type_area j WHERE j.id_type = t.id AND j.id_area IN (".$marques.")) ORDER BY t.order_display", str_repeat('i', count($selDomaines)), $selDomaines);
			if ($res)
				foreach ($res as $row)
					$types[$row['type_letter']] = array('id' => $row['type_letter'], 'nom' => $row['type_name']);
			if (!isset($beneficiaires[$p_beneficiaire]))
				$p_beneficiaire = getUserName();
		}
	}
}
$selRessources = filtrerIdentifiants($p_ressources, $ressources);

// Étape 3 : contrôle des informations de la réservation, type d'horaire et calendrier
$modeHoraire = 'n'; // n : heures, y : créneaux pré-définis, journee : domaines de types différents
$periodes = array();
if ($erreur == '' && $p_etape >= 3)
{
	if (count($selRessources) == 0)
		$erreur = get_vocab('choose_a_room');
	elseif ($p_type_resa == 'resa' && $p_nom == '')
		$erreur = get_vocab('you_have_not_entered').get_vocab('brief_description');
	elseif ($p_type_resa == 'resa' && mb_strlen($p_nom) > 80)
		$erreur = get_vocab('admin_reservation_bloc_nom_trop_long');
	elseif ($p_type_resa == 'resa' && !isset($types[$p_type]))
		$erreur = get_vocab('choose_a_type');
	else
	{
		$etape = 3;
		$avecPeriodes = array();
		foreach ($selRessources as $id)
			$avecPeriodes[$domaines[$ressources[$id]['domaine']]['periodes'] ? 'y' : 'n'] = $ressources[$id]['domaine'];
		if (count($avecPeriodes) > 1)
			$modeHoraire = 'journee';
		else
		{
			$modeHoraire = key($avecPeriodes);
			// Domaine de référence pour les horaires proposés
			get_planning_area_values(current($avecPeriodes));
			if ($modeHoraire == 'y')
				foreach ($periods_name as $num => $nom)
					$periodes[(int) $num] = array('num' => (int) $num, 'nom' => $nom);
			elseif ($p_heure_debut === '')
				$p_heure_debut = sprintf('%02d:00', $morningstarts);
		}
	}
}

// Étape 4 : réservation ou suppression
$debutResa = (int) Settings::get("begin_bookings");
$finResa   = (int) Settings::get("end_bookings");
$d['nbCreees'] = 0;
$d['nbNonCreees'] = 0;
$d['nbSupprimees'] = 0;
if ($erreur == '' && $p_etape == 4 && $_SERVER['REQUEST_METHOD'] === 'POST')
{
	// Journées cochées, dans la plage de réservation
	$journees = array();
	foreach ((array) $p_jours as $ts)
	{
		$ts = (int) $ts;
		if ($ts >= mktime(0, 0, 0, date('n', $debutResa), 1, date('Y', $debutResa)) && $ts <= $finResa && date('H:i:s', $ts) === '00:00:00')
			$journees[$ts] = $ts;
	}
	ksort($journees);

	$heureDebut = lireHeureBloc($p_heure_debut);
	$heureFin = lireHeureBloc($p_heure_fin);
	if (count($journees) == 0)
		$erreur = get_vocab('admin_reservation_bloc_aucun_jour');
	elseif ($modeHoraire == 'n' && ($heureDebut === false || $heureFin === false || $heureFin <= $heureDebut))
		$erreur = get_vocab('admin_reservation_bloc_horaire_invalide');
	elseif ($modeHoraire == 'y' && (!isset($periodes[$p_periode_debut]) || !isset($periodes[$p_periode_fin]) || $p_periode_fin < $p_periode_debut))
		$erreur = get_vocab('admin_reservation_bloc_horaire_invalide');
	else
	{
		VerifyModeDemo();
		foreach ($selRessources as $idRessource)
		{
			get_planning_area_values($ressources[$idRessource]['domaine']);
			foreach ($journees as $ts)
			{
				$jour = (int) date('j', $ts);
				$mois = (int) date('n', $ts);
				$annee = (int) date('Y', $ts);
				if ($modeHoraire == 'n')
				{
					$debut = mktime($heureDebut[0], $heureDebut[1], 0, $mois, $jour, $annee);
					$fin   = mktime($heureFin[0], $heureFin[1], 0, $mois, $jour, $annee);
				}
				elseif ($modeHoraire == 'y')
				{
					// Les créneaux pré-définis sont stockés comme des minutes après midi
					$debut = mktime(12, $p_periode_debut, 0, $mois, $jour, $annee);
					$fin   = mktime(12, $p_periode_fin + 1, 0, $mois, $jour, $annee);
				}
				else
				{
					$debut = mktime($morningstarts, 0, 0, $mois, $jour, $annee);
					$fin   = mktime($eveningends, $eveningends_minutes, 0, $mois, $jour, $annee);
				}

				// Réservations en conflit : supprimées (les bénéficiaires sont prévenus si les mails automatiques sont actifs)
				$conflits = (int) grr_sql_query1("SELECT COUNT(*) FROM ".TABLE_PREFIX."_entry WHERE start_time < ? AND end_time > ? AND room_id = ? AND supprimer = 0", "iii", [$fin, $debut, $idRessource]);
				if ($conflits > 0)
				{
					grrDelEntryInConflict($idRessource, $debut, $fin, 0, 0, 1);
					$d['nbSupprimees'] += $conflits;
				}

				if ($p_type_resa == 'resa')
				{
					// Par sécurité, on vérifie qu'il ne reste aucun conflit
					if (!mrbsCheckFree($idRessource, $debut, $fin, 0, 0))
					{
						mrbsCreateSingleEntry(0, $debut, $fin, 0, 0, $idRessource, getUserName(), $p_beneficiaire, "", $p_nom, $p_type, $p_description, -1, array(), 0, 0, '-', 0, 0, 0);
						$d['nbCreees']++;
					}
					else
						$d['nbNonCreees']++;
				}
			}
		}
		$etape = 4;
	}
}
elseif ($erreur == '' && $p_etape == 4)
	$etape = 3;

// Une erreur ramène à l'étape où elle doit être corrigée
$d['etape'] = $etape;
$d['erreur'] = $erreur;
$d['typeResa'] = $p_type_resa;
$d['domaines'] = array_values($domaines);
$d['selDomaines'] = $selDomaines;
$d['ressources'] = array_values($ressources);
$d['selRessources'] = $selRessources;
$d['beneficiaires'] = array_values($beneficiaires);
$d['beneficiaire'] = $p_beneficiaire;
$d['nom'] = $p_nom;
$d['description'] = $p_description;
$d['types'] = array_values($types);
$d['type'] = $p_type;
$d['modeHoraire'] = $modeHoraire;
$d['periodes'] = array_values($periodes);
$d['periodeDebut'] = $p_periode_debut;
$d['periodeFin'] = $p_periode_fin;
$d['heureDebut'] = (string) $p_heure_debut;
$d['heureFin'] = (string) $p_heure_fin;
if ($etape == 3)
{
	$semaine = isset($weekstarts) ? (int) $weekstarts : 0;
	$d['joursSemaine'] = JoursCycles::joursSemaine($semaine);
	$d['mois'] = JoursCycles::mois($debutResa, $finResa, $semaine);
	$d['jours'] = array();
	foreach ((array) $p_jours as $ts)
		$d['jours'][(int) $ts] = 1;
}

$trad['TitrePage'] = get_vocab('admin_reservation_bloc');

echo $twig->render($page.'.twig', array('liensMenu' => $menuAdminT, 'liensMenuN2' => $menuAdminTN2, 'd' => $d, 'trad' => $trad, 'settings' => $AllSettings));
?>
