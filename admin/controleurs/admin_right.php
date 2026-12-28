<?php
/**
 * admin_right.php
 * Interface de gestion des droits de gestion des utilisateurs
 * Dernière modification : $Date: 2026-10-04 16:30$
 * @author    JeromeB & Laurent Delineau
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

$grr_script_name = "admin_right.php";

// Accès à la page
SecuAccess::CheckAccess(4, $back);

// les variables attendues et leur type
$form_vars = array(
    'p_action' => array('int', 0), // 1 : mise a jour utilisateurs, 2 : mise à jour groupes
    'p_id_area' => array('int', -1),
    'p_id_room' => array('int', -1),
	'p_utilisateurs' => array('array', array()), // tableau des utilisateurs sélectionnés
	'p_groupes' => array('array', array()), // tableau des groupes sélectionnés
);
// récupération des valeurs des variables passées en paramètres
foreach($form_vars as $var => $params)
    $$var = SecuChaine::GetFormVarSecure($var, $params[0], $params[1]);
// Identifiants de groupes : entiers strictement positifs uniquement (le type array ne filtre pas les éléments)
$p_groupes = array_values(array_filter(array_map('intval', (array)$p_groupes), function($g) { return $g > 0; }));


// Contrôle droits supplémantaires pour l'accès à la page
$tab_rooms_noaccess = SecuAccess::UserResource(getUserName(), 'all');


// Ressources concernées : la ressource choisie, ou toutes celles du domaine visibles par l'utilisateur
$roomIds = array();
if ($p_id_area != -1)
{
	if ($p_id_room != -1) // Sur une ressource
	{
		// La ressource doit exister, être visible et administrable par l'utilisateur
		$test = grr_sql_query1("SELECT id FROM ".TABLE_PREFIX."_room WHERE id=?", "i", [(int)$p_id_room]);
		if ($test == -1 || in_array($p_id_room, $tab_rooms_noaccess) || SecuAccess::UserLevel(getUserName(), $p_id_room) < 4)
		{
			showAccessDenied($back);
			exit();
		}
		$roomIds[] = (int)$p_id_room;
	}
	else // Sur toutes les ressources du domaine
	{
		// Le domaine doit exister et être administrable par l'utilisateur
		$test = grr_sql_query1("SELECT id FROM ".TABLE_PREFIX."_area WHERE id=?", "i", [(int)$p_id_area]);
		if ($test == -1 || SecuAccess::UserLevel(getUserName(), $p_id_area, 'area') < 4)
		{
			showAccessDenied($back);
			exit();
		}
		$res = grr_sql_query("SELECT id FROM ".TABLE_PREFIX."_room WHERE area_id=?", "i", [(int)$p_id_area]);
		if ($res)
			for ($i = 0; ($row = grr_sql_row($res, $i)); $i++)
				if (!in_array($row[0], $tab_rooms_noaccess))
					$roomIds[] = (int)$row[0];
	}
}
[$roomIdList, $typesRoom] = grr_sql_in($roomIds);


/** Actions **/
	// Seuls sont retirés les utilisateurs ou groupes qui étaient affichés comme sélectionnés, c'est à dire ayant
	// le droit sur toutes les ressources concernées : un droit limité à quelques ressources du domaine est conservé.
	if($p_action == 1 && !empty($roomIds)) // Mise à jour des utilisateurs (droits individuels, idgroupes = 0)
	{
		$selectedUsers = array_values(array_filter(array_unique(array_map(array('SecuChaine', 'CleanLogin'), $p_utilisateurs))));

		$managedUsers = array();
		$sql = "SELECT login FROM ".TABLE_PREFIX."_j_user_room WHERE idgroupes = 0 AND id_room IN ($roomIdList) GROUP BY login HAVING COUNT(*) = ?";
		$res = grr_sql_query($sql, $typesRoom."i", array_merge($roomIds, [count($roomIds)]));
		if ($res)
			for ($i = 0; ($row = grr_sql_row($res, $i)); $i++)
				$managedUsers[] = SecuChaine::CleanLogin($row[0]);

		$usersToRemove = array_values(array_diff($managedUsers, $selectedUsers));
		if (!empty($usersToRemove))
		{
			[$loginList, $typesLogin] = grr_sql_in($usersToRemove, 's');
			$sql = "DELETE FROM ".TABLE_PREFIX."_j_user_room WHERE idgroupes = 0 AND id_room IN ($roomIdList) AND login IN ($loginList)";
			if (grr_sql_command($sql, $typesRoom.$typesLogin, array_merge($roomIds, $usersToRemove)) < 0)
				fatal_error(1, "<p>" . grr_sql_error());
		}

		foreach ($roomIds as $roomId)
			foreach ($selectedUsers as $selectedUser)
			{
				// IGNORE : l'utilisateur peut déjà avoir le droit sur certaines ressources
				$sql = "INSERT IGNORE INTO ".TABLE_PREFIX."_j_user_room (login, id_room, idgroupes) VALUES (?, ?, 0)";
				if (grr_sql_command($sql, "si", [(string)$selectedUser, (int)$roomId]) < 0)
					fatal_error(1, "<p>" . grr_sql_error());
			}

		$d['enregistrement'] = 1;
		$d['msgToast'] = get_vocab("message_records");
	}
	elseif($p_action == 2 && !empty($roomIds)) // Mise à jour des groupes
	{
		$selectedGroups = array_values(array_unique($p_groupes));

		$managedGroups = array();
		$sql = "SELECT idgroupes FROM ".TABLE_PREFIX."_j_groupadmin_room WHERE id_room IN ($roomIdList) GROUP BY idgroupes HAVING COUNT(*) = ?";
		$res = grr_sql_query($sql, $typesRoom."i", array_merge($roomIds, [count($roomIds)]));
		if ($res)
			for ($i = 0; ($row = grr_sql_row($res, $i)); $i++)
				$managedGroups[] = (int)$row[0];

		$groupsToRemove = array_values(array_diff($managedGroups, $selectedGroups));
		if (!empty($groupsToRemove))
		{
			[$groupList, $typesGroup] = grr_sql_in($groupsToRemove);
			$sql = "DELETE FROM ".TABLE_PREFIX."_j_groupadmin_room WHERE id_room IN ($roomIdList) AND idgroupes IN ($groupList)";
			if (grr_sql_command($sql, $typesRoom.$typesGroup, array_merge($roomIds, $groupsToRemove)) < 0)
				fatal_error(1, "<p>" . grr_sql_error());
		}

		foreach ($roomIds as $roomId)
			foreach ($selectedGroups as $selectGroup)
			{
				$sql = "INSERT IGNORE INTO ".TABLE_PREFIX."_j_groupadmin_room (idgroupes, id_room) VALUES (?, ?)";
				if (grr_sql_command($sql, "ii", [(int)$selectGroup, (int)$roomId]) < 0)
					fatal_error(1, "<p>" . grr_sql_error());
			}

		// Répercute les droits sur les membres des groupes ajoutés, conservés ou retirés
		foreach (array_merge($selectedGroups, $groupsToRemove) as $groupe)
			synchro_groupe($groupe, 1);

		$d['enregistrement'] = 1;
		$d['msgToast'] = get_vocab("message_records");
	}


/** Affichage de la page **/
	$trad['TitrePage'] = $trad['admin_right'];
	$d['idDomaine'] = $p_id_area;
	$d['idRessource'] = $p_id_room;

	$utilisateursAdmin = array ();
	$utilisateursAjoutable = array ();
	$groupesAdmin = array ();
	$groupesAjoutable = array ();
	$domaines = array ();
	$ressources = array ();

	// Liste des domaines administrables par l'utilisateur connecté
	$sql = "SELECT id, area_name FROM ".TABLE_PREFIX."_area ORDER BY order_display";
	$res = grr_sql_query($sql);
	if ($res)
	{
		for ($i = 0; ($row = grr_sql_row($res, $i)); $i++)
		{
			// On affiche uniquement les domaines administrés par l'utilisateur
			if (SecuAccess::UserLevel(getUserName(),$row[0],'area') >= 4)
				$domaines[] = array('id' => $row[0], 'nom' => $row[1]);
		}
	}

	// Liste des ressouces du domaine sélectionné
	$sql = "SELECT id, room_name, description FROM ".TABLE_PREFIX."_room WHERE area_id=? ";
	$params_ress = [(int)$p_id_area];
	foreach ($tab_rooms_noaccess as $key)
	{
		$sql .= " AND id != ? ";
		$params_ress[] = (int)$key;
	}
	$sql .= " ORDER BY order_display,room_name";
	$res = grr_sql_query($sql, str_repeat("i", count($params_ress)), $params_ress);
	if ($res)
	{
		for ($i = 0; ($row = grr_sql_row($res, $i)); $i++)
		{
			if ($row[2])
				$temp = " (".htmlspecialchars($row[2]).")";
			else
				$temp = "";
			$ressources[] = array('id' => $row[0], 'nom' => $row[1], 'description' => $row[2]);
		}
	}

	if($p_id_area != -1)
	{
		if (!empty($roomIds))
		{
			// Utilisateurs gestionnaires de toutes les ressources concernées, individuellement (idgroupes = 0) ou par un groupe
			$sql = "SELECT u.login, u.nom, u.prenom, j.idgroupes, g.nom FROM ".TABLE_PREFIX."_utilisateurs u INNER JOIN ".TABLE_PREFIX."_j_user_room j ON u.login = j.login LEFT JOIN ".TABLE_PREFIX."_groupes g ON j.idgroupes = g.idgroupes WHERE j.id_room IN ($roomIdList) GROUP BY u.login, u.nom, u.prenom, j.idgroupes, g.nom HAVING COUNT(*) = ? ORDER BY u.nom, u.prenom";
			$res = grr_sql_query($sql, $typesRoom."i", array_merge($roomIds, [count($roomIds)]));
			if ($res)
				for ($i = 0; ($row2 = grr_sql_row($res, $i)); $i++)
					$utilisateursAdmin[] = array('login' => $row2[0], 'nom' => $row2[1], 'prenom' => $row2[2], 'groupeid' => $row2[3], 'groupenom' => $row2[4]);

			// Groupes gestionnaires de toutes les ressources concernées
			$sql = "SELECT g.idgroupes, g.nom FROM ".TABLE_PREFIX."_groupes g INNER JOIN ".TABLE_PREFIX."_j_groupadmin_room j ON g.idgroupes = j.idgroupes WHERE j.id_room IN ($roomIdList) GROUP BY g.idgroupes, g.nom HAVING COUNT(*) = ? ORDER BY g.nom";
			$res = grr_sql_query($sql, $typesRoom."i", array_merge($roomIds, [count($roomIds)]));
			if ($res)
				for ($i = 0; ($row2 = grr_sql_row($res, $i)); $i++)
					$groupesAdmin[] = array('idgroupe' => $row2[0], 'nom' => $row2[1]);
		}

		// Groupes pouvant être ajoutés
		$res = grr_sql_query("SELECT idgroupes, nom FROM ".TABLE_PREFIX."_groupes WHERE archive = 0 ORDER BY nom");
		if ($res)
			for ($i = 0; ($row3 = grr_sql_row($res, $i)); $i++)
				if (!in_array($row3[0], array_column($groupesAdmin, 'idgroupe')))
					$groupesAjoutable[] = array('idgroupe' => $row3[0], 'nom' => $row3[1]);

		// Utilisateurs pouvant être ajouté
		$sql = "SELECT login, nom, prenom FROM ".TABLE_PREFIX."_utilisateurs WHERE  (etat!='inactif' and (statut='utilisateur' or statut='gestionnaire_utilisateur')) order by nom, prenom";
		$res = grr_sql_query($sql);
		if ($res)
		{
			for ($i = 0; ($row3 = grr_sql_row($res, $i)); $i++)
			{
				if (SecuAccess::UserArea($row3[0],$p_id_area) == 1)
				{
					$ExisteDeja = false;
					foreach($utilisateursAdmin as $index => $user) {
						if($user['login'] == $row3[0])
							$ExisteDeja = true;
					}

					if($ExisteDeja == false)
						$utilisateursAjoutable[] = array('login' => $row3[0], 'nom' => $row3[1], 'prenom' => $row3[2]);
				}
			}
		}
	}



	echo $twig->render('admin_right.twig', array('liensMenu' => $menuAdminT, 'liensMenuN2' => $menuAdminTN2, 'd' => $d, 'trad' => $trad, 'settings' => $AllSettings, 'domaines' => $domaines, 'ressources' => $ressources, 'utilisateursadmin' => $utilisateursAdmin, 'utilisateursajoutable' => $utilisateursAjoutable, 'groupesadmin' => $groupesAdmin, 'groupesajoutable' => $groupesAjoutable));
?>