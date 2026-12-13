<?php
/**
 * admin_purge_accounts.php
 * interface de purge des comptes et réservations
 * Dernière modification : $Date: 2026-12-12 19:30$
 * @author    JeromeB & Laurent Delineau & Christian Daviau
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

$grr_script_name = "admin_purge_accounts.php";

include('./modeles/admin_purge_accounts.php');

// Accès : une source externe (LDAP, SSO, IMAP) doit être active ; administrateur général ou gestionnaire des utilisateurs
$sourceExterne = (Settings::get("ldap_statut") != "") || (Settings::get("sso_statut") != "") || (Settings::get("imap_statut") != "");
if (!$sourceExterne || ((SecuAccess::UserLevel(getUserName(), -1) < 6) && (SecuAccess::UserLevel(getUserName(), -1, 'user') != 1)))
{
	showAccessDenied($back);
	exit();
}

// les variables attendues et leur type
$form_vars = array(
	'p_action' => array('int', 0), // 1 : nettoyage des tables de liaison, 2 : purge sauf comptes avec privilèges, 3 : purge des comptes, 4 : purge des comptes et des réservations
);
// récupération des valeurs des variables passées en paramètres
foreach($form_vars as $var => $params)
    $$var = SecuChaine::GetFormVarSecure($var, $params[0], $params[1]);

$trad['TitrePage'] = get_vocab('admin_purge_accounts');
$d['resultat'] = array();

if ($p_action >= 1 && $p_action <= 4)
{
	VerifyModeDemo();
	if ($p_action == 1)
		$d['resultat'] = PurgeComptes::NettoyerTablesJointure();
	elseif ($p_action == 2)
		$d['resultat'] = PurgeComptes::supprimerReservationsUtilisateursEXT(false, false);
	elseif ($p_action == 3)
		$d['resultat'] = PurgeComptes::supprimerReservationsUtilisateursEXT(false, true);
	else
		$d['resultat'] = PurgeComptes::supprimerReservationsUtilisateursEXT(true, true);
}

echo $twig->render('admin_purge_accounts.twig', array('liensMenu' => $menuAdminT, 'liensMenuN2' => $menuAdminTN2, 'd' => $d, 'trad' => $trad, 'settings' => $AllSettings));
?>
