<?php
/**
 * admin_accueil
 * Tableau de bord de l'administration, personnalisable par utilisateur (widgets, ordre, largeur)
 * Ce script fait partie de l'application GRR
 * Dernière modification : $Date: 2026-12-19 18:00$
 * @author    JeromeB & Yan Naessens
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

$grr_script_name = "admin_accueil.php";

include_once "./modeles/AdminTableauBord.php";

$trad = $vocab;

$tdb = new AdminTableauBord(getUserName());

// Enregistrement de la disposition (AJAX, POST) : tdb_enregistrer, tdb_reinitialiser, tdb_defaut
$p_action = isset($_POST['p_action']) ? (string) $_POST['p_action'] : '';
if ($p_action != '')
{
	header('Content-Type: application/json; charset=utf-8');
	// En-tête ajouté par le script de la page : une requête d'un autre site ne peut pas l'envoyer sans autorisation CORS
	if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST' || ($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') !== 'XMLHttpRequest')
	{
		http_response_code(400);
		echo json_encode(array('ok' => false));
		exit();
	}
	$dispo = isset($_POST['p_dispo']) ? AdminTableauBord::nettoyer((string) $_POST['p_dispo']) : null;
	$ok = false;
	if ($p_action == 'tdb_enregistrer' && $dispo !== null)
		$ok = $tdb->enregistrer($dispo);
	elseif ($p_action == 'tdb_reinitialiser')
		$ok = $tdb->enregistrer(null);
	elseif ($p_action == 'tdb_defaut' && $dispo !== null)
		$ok = $tdb->enregistrerDefaut($dispo);
	echo json_encode(array('ok' => (bool) $ok, 'message' => get_vocab($ok ? 'tdb_enregistre' : 'message_records_error')));
	exit();
}

$trad['TitrePage'] = $trad['admin_accueil'];
$trad['SousTitrePage'] = 'Administration';

$d['level'] = SecuAccess::UserLevel(getUserName(), -1, 'area');
list($d['widgets'], $d['widgetsMasques']) = $tdb->widgets();
$d['largeurs'] = AdminTableauBord::LARGEURS;
$d['dispositionStandard'] = json_encode(AdminTableauBord::dispositionStandard());

echo $twig->render('admin_accueil.twig', array('liensMenu' => $menuAdminT, 'liensMenuN2' => $menuAdminTN2, 'd' => $d, 'trad' => $trad, 'settings' => $AllSettings));
?>