<?php
/**
 * admin_email_manager.php
 * Interface de gestion des mails automatiques
 * Ce script fait partie de l'application GRR
 * Dernière modification : $Date: 2026-12-12 18:00$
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

$grr_script_name = "admin_email_manager.php";

SecuAccess::CheckAccess(4, $back);

// les variables attendues et leur type
$form_vars = array(
	'p_id_area' => array('int', 0), // domaine sélectionné
	'p_room' => array('int', 0), // ressource sélectionnée
	'p_action' => array('alphanumeric', ''), // add_admin, del_admin, mailresa, mailhebdo
	'p_reg_admin_login' => array('', ''), // login de l'utilisateur à prévenir (contrôlé en base)
	'p_valeur' => array('int', 0), // nouvelle valeur (0 / 1) de mailresa ou mailhebdo
	'p_ok' => array('int', 0), // 1 : enregistrement de l'option send_always_mail_to_creator
	'p_send_always_mail_to_creator' => array('int', 0), // 1 : case cochée
);
// récupération des valeurs des variables passées en paramètres
foreach($form_vars as $var => $params)
    $$var = SecuChaine::GetFormVarSecure($var, $params[0], $params[1]);

$trad['TitrePage'] = get_vocab('admin_email_manager');
$user = getUserName();
$d['adminGeneral'] = (SecuAccess::UserLevel($user, -1) >= 6);
// tableau des ressources auxquelles l'utilisateur n'a pas accès
$tab_rooms_noaccess = SecuAccess::UserResource($user, 'all');

$msg = '';

// Option globale : réservée à l'administrateur général
if ($p_ok == 1 && $d['adminGeneral'])
{
	VerifyModeDemo();
	if (!Settings::set("send_always_mail_to_creator", ($p_send_always_mail_to_creator == 1) ? '1' : '0'))
		$msg = get_vocab('message_records_error');
	else
		$d['enregistrement'] = 1;
	$AllSettings = Settings::getAll();
}

// Domaines gérés par l'utilisateur
$domaines = array();
$res = grr_sql_query("SELECT id, area_name FROM ".TABLE_PREFIX."_area ORDER BY area_name");
if ($res)
{
	while ($row = mysqli_fetch_row($res))
		if (SecuAccess::UserLevel($user, $row[0], 'area') >= 4)
			$domaines[(int)$row[0]] = array('id' => (int)$row[0], 'nom' => $row[1]);
	mysqli_free_result($res);
}

// La ressource choisie détermine son domaine ; elle doit être accessible et gérée par l'utilisateur
if ($p_room > 0)
{
	$res = grr_sql_query("SELECT area_id FROM ".TABLE_PREFIX."_room WHERE id = ?", "i", [$p_room]);
	$row = $res ? mysqli_fetch_row($res) : null;
	if (!$row || in_array($p_room, $tab_rooms_noaccess) || SecuAccess::UserLevel($user, $p_room) < 4)
		$p_room = 0;
	else
		$p_id_area = (int)$row[0];
}
if (!isset($domaines[$p_id_area]))
{
	$p_id_area = 0;
	$p_room = 0;
}

// Actions sur la liste des utilisateurs à prévenir
if ($p_room > 0 && in_array($p_action, array('add_admin', 'del_admin', 'mailresa', 'mailhebdo'), true) && $p_reg_admin_login != '')
{
	VerifyModeDemo();
	$p_reg_admin_login = (string)$p_reg_admin_login;
	$p_valeur = ($p_valeur == 1) ? 1 : 0;

	if ($p_action == 'add_admin')
	{
		// Uniquement un utilisateur proposé par le formulaire : actif, avec un mail et ayant accès au domaine
		$res = grr_sql_query("SELECT login FROM ".TABLE_PREFIX."_utilisateurs WHERE login = ? AND etat != 'inactif' AND email != ''", "s", [$p_reg_admin_login]);
		if (!$res || !mysqli_fetch_row($res) || SecuAccess::UserArea($p_reg_admin_login, $p_id_area) != 1)
			$msg = get_vocab('admin_email_manager_utilisateur_invalide');
		else
		{
			$res = grr_sql_query("SELECT login FROM ".TABLE_PREFIX."_j_mailuser_room WHERE login = ? AND id_room = ?", "si", [$p_reg_admin_login, $p_room]);
			if ($res && mysqli_fetch_row($res))
				$msg = get_vocab('warning_exist');
			elseif (grr_sql_command("INSERT INTO ".TABLE_PREFIX."_j_mailuser_room (login, id_room) VALUES (?, ?)", "si", [$p_reg_admin_login, $p_room]) < 0)
				fatal_error(1, grr_sql_error());
			else
				$d['msgToast'] = get_vocab('add_user_succeed');
		}
	}
	elseif ($p_action == 'del_admin')
	{
		if (grr_sql_command("DELETE FROM ".TABLE_PREFIX."_j_mailuser_room WHERE login = ? AND id_room = ?", "si", [$p_reg_admin_login, $p_room]) < 0)
			fatal_error(1, grr_sql_error());
		$d['msgToast'] = get_vocab('del_user_succeed');
	}
	else
	{
		$champ = ($p_action == 'mailresa') ? 'mail_resa' : 'mail_hebdo';
		if (grr_sql_command("UPDATE ".TABLE_PREFIX."_j_mailuser_room SET ".$champ." = ? WHERE login = ? AND id_room = ?", "isi", [$p_valeur, $p_reg_admin_login, $p_room]) < 0)
			fatal_error(1, grr_sql_error());
		$d['enregistrement'] = 1;
	}
}

if ($msg != '')
	$d['enregistrement'] = $msg;

// Ressources du domaine visibles et gérées par l'utilisateur
$ressources = array();
if ($p_id_area > 0)
{
	$res = grr_sql_query("SELECT id, room_name, description FROM ".TABLE_PREFIX."_room WHERE area_id = ? ORDER BY room_name", "i", [$p_id_area]);
	if ($res)
	{
		while ($row = mysqli_fetch_row($res))
			if (!in_array($row[0], $tab_rooms_noaccess) && SecuAccess::UserLevel($user, $row[0]) >= 4)
				$ressources[] = array('id' => (int)$row[0], 'nom' => $row[1], 'description' => $row[2]);
		mysqli_free_result($res);
	}
}

// Utilisateurs prévenus pour la ressource, et utilisateurs pouvant être ajoutés
$utilisateursNotifier = array();
$utilisateurs = array();
if ($p_room > 0)
{
	$res = grr_sql_query("SELECT u.login, u.nom, u.prenom, j.mail_resa, j.mail_hebdo FROM ".TABLE_PREFIX."_utilisateurs u, ".TABLE_PREFIX."_j_mailuser_room j WHERE j.id_room = ? AND u.login = j.login ORDER BY u.nom, u.prenom", "i", [$p_room]);
	if ($res)
	{
		while ($row = mysqli_fetch_row($res))
			$utilisateursNotifier[$row[0]] = array('login' => $row[0], 'nom' => $row[1], 'prenom' => $row[2], 'mailresa' => (int)$row[3], 'mailhebdo' => (int)$row[4]);
		mysqli_free_result($res);
	}

	$res = grr_sql_query("SELECT DISTINCT login, nom, prenom FROM ".TABLE_PREFIX."_utilisateurs WHERE etat != 'inactif' AND email != '' ORDER BY nom, prenom");
	if ($res)
	{
		while ($row = mysqli_fetch_row($res))
			if (!isset($utilisateursNotifier[$row[0]]) && SecuAccess::UserArea($row[0], $p_id_area) == 1)
				$utilisateurs[] = array('login' => $row[0], 'nom' => $row[1], 'prenom' => $row[2]);
		mysqli_free_result($res);
	}
}

$d['idDomaine'] = $p_id_area;
$d['idRessource'] = $p_room;


echo $twig->render('admin_email_manager.twig', array('liensMenu' => $menuAdminT,'liensMenuN2' => $menuAdminTN2,'d' => $d,'trad' => $trad,'settings' => $AllSettings,'domaines' => $domaines,'ressources' => $ressources,'utilisateurs' => $utilisateurs,'utilisateursnotifier' => array_values($utilisateursNotifier),));

?>