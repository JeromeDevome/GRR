<?php
/**
 * admin_admin_site.php
 * Interface de gestion des administrateurs de sites de l'application GRR
 * Ce script fait partie de l'application GRR
 * Dernière modification : $Date: 2026-09-28 20:20$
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

$grr_script_name = "admin_admin_site.php";

// Accès à la page
SecuAccess::CheckAccess(6, $back);

if (Settings::get("module_multisite") != 1)
{
	showAccessDenied($back);
	exit();
}

// les variables attendues et leur type
$form_vars = array(
    'p_action' => array('int', 0), // 1 : mise a jour utilisateurs, 2 : mise à jour groupes
    'p_id_site' => array('int', -1),
	'p_utilisateurs' => array('array', array()), // tableau des utilisateurs sélectionnés
	'p_groupes' => array('array', array()), // tableau des groupes sélectionnés
);
// récupération des valeurs des variables passées en paramètres
foreach($form_vars as $var => $params)
    $$var = SecuChaine::GetFormVarSecure($var, $params[0], $params[1]);
// Identifiants de groupes : entiers strictement positifs uniquement (le type array ne filtre pas les éléments)
$p_groupes = array_values(array_filter(array_map('intval', (array)$p_groupes), function($g) { return $g > 0; }));


/** Actions **/
	if($p_action == 1 && $p_id_site != -1) // Mise à jour des utilisateurs
	{
		// On efface les droits individuels sur le site avant de les remettre (ceux issus d'un groupe sont conservés)
		$sql = "DELETE FROM ".TABLE_PREFIX."_j_useradmin_site WHERE id_site = ? AND idgroupes = 0";
		if (grr_sql_command($sql, "i", [(int)$p_id_site]) < 0)
			fatal_error(1, "<p>" . grr_sql_error());
		else
		{
			$selectedUsers = array_unique(array_map(array('SecuChaine', 'CleanLogin'), $p_utilisateurs));

			foreach ($selectedUsers as $selectedUser)
			{
				$sql = "SELECT * FROM ".TABLE_PREFIX."_j_useradmin_site WHERE (login = ? and id_site = ? and idgroupes = 0)";
				$res = grr_sql_query($sql, "si", [(string)$selectedUser, (int)$p_id_site]);
				$test = grr_sql_count($res);
				if ($test == 0)
				{
					if ($selectedUser != '')
					{
						$sql = "INSERT INTO ".TABLE_PREFIX."_j_useradmin_site SET login= ?, id_site = ?";
						if (grr_sql_command($sql, "si", [(string)$selectedUser, (int)$p_id_site]) < 0)
							fatal_error(1, "<p>" . grr_sql_error());
						else
						{
							$d['enregistrement'] = 1;
							$d['msgToast'] = get_vocab("add_multi_user_succeed");
						}
					}
				}
			}
		}

	}
	elseif($p_action == 2 && $p_id_site != -1) // Mise à jour des groupes
	{
		// Groupes à resynchroniser : ceux qui administraient le site et ceux qui viennent d'être sélectionnés
		$groupesASynchroniser = $p_groupes;
		$res = grr_sql_query("SELECT idgroupes FROM ".TABLE_PREFIX."_j_groupadmin_site WHERE id_site = ?", "i", [(int)$p_id_site]);
		if ($res)
			for ($i = 0; ($row = grr_sql_row($res, $i)); $i++)
				$groupesASynchroniser[] = (int)$row[0];

		$sql = "DELETE FROM ".TABLE_PREFIX."_j_groupadmin_site WHERE id_site = ?";
		if (grr_sql_command($sql, "i", [(int)$p_id_site]) < 0)
			fatal_error(1, "<p>" . grr_sql_error());

		foreach (array_unique($p_groupes) as $selectGroup)
		{
			$sql = "INSERT INTO ".TABLE_PREFIX."_j_groupadmin_site SET idgroupes = ?, id_site = ?";
			if (grr_sql_command($sql, "ii", [(int)$selectGroup, (int)$p_id_site]) < 0)
				fatal_error(1, "<p>" . grr_sql_error());
		}

		// Répercute les droits sur les membres des groupes ajoutés, conservés ou retirés
		foreach (array_unique($groupesASynchroniser) as $groupe)
			synchro_groupe($groupe, 1);

		$d['enregistrement'] = 1;
		$d['msgToast'] = get_vocab("message_records");
	}


/** Affichage de la page **/
	$trad['TitrePage'] = $trad['admin_admin_site'];
	$d['idSite'] = $p_id_site;

	$utilisateursAdmin = array ();
	$utilisateursAjoutable = array ();
	$groupesAdmin = array ();
	$groupesAjoutable = array ();
	$sites = array ();

	// Liste des sites
	$sql = "SELECT id, sitename FROM ".TABLE_PREFIX."_site ORDER BY sitename";
	$res = grr_sql_query($sql);
	if ($res)
	{
		for ($i = 0; ($row = grr_sql_row($res, $i)); $i++)
		{
			$sites[] = array('id' => $row[0], 'nom' => $row[1]);
		}
	}

	if ($p_id_site != -1)
	{
		// Liste des utilisateurs admin du site
		$sql = "SELECT u.login, u.nom, u.prenom, j.idgroupes, g.nom FROM ".TABLE_PREFIX."_utilisateurs u INNER JOIN ".TABLE_PREFIX."_j_useradmin_site j ON u.login = j.login LEFT JOIN ".TABLE_PREFIX."_groupes g ON j.idgroupes = g.idgroupes WHERE j.id_site = ? AND (u.statut='utilisateur' OR u.statut='gestionnaire_utilisateur') ORDER BY u.nom, u.prenom";
		$res = grr_sql_query($sql, "i", [(int)$p_id_site]);
		if ($res)
			for ($i = 0; ($row2 = grr_sql_row($res, $i)); $i++)
				$utilisateursAdmin[] = array('login' => $row2[0], 'nom' => $row2[1], 'prenom' => $row2[2], 'groupeid' => $row2[3], 'groupenom' => $row2[4]);

		// Liste des utilisateurs pouvant être ajouté
		$sql = "SELECT login, nom, prenom FROM ".TABLE_PREFIX."_utilisateurs WHERE  (etat!='inactif' AND (statut='utilisateur' OR statut='gestionnaire_utilisateur')) AND login NOT IN (SELECT login FROM ".TABLE_PREFIX."_j_useradmin_site WHERE id_site = ?) ORDER BY nom, prenom";
		$res = grr_sql_query($sql, "i", [(int)$p_id_site]);
		if ($res)
			for ($i = 0; ($row3 = grr_sql_row($res, $i)); $i++)
				$utilisateursAjoutable[] = array('login' => $row3[0], 'nom' => $row3[1], 'prenom' => $row3[2]);

		// Groupes administrateurs du site
		$sql = "SELECT g.idgroupes, g.nom FROM ".TABLE_PREFIX."_groupes g INNER JOIN ".TABLE_PREFIX."_j_groupadmin_site j ON g.idgroupes = j.idgroupes WHERE j.id_site = ? ORDER BY g.nom";
		$res = grr_sql_query($sql, "i", [(int)$p_id_site]);
		if ($res)
			for ($i = 0; ($row2 = grr_sql_row($res, $i)); $i++)
				$groupesAdmin[] = array('idgroupe' => $row2[0], 'nom' => $row2[1]);

		// Groupes pouvant être ajoutés
		$sql = "SELECT idgroupes, nom FROM ".TABLE_PREFIX."_groupes WHERE archive = 0 AND idgroupes NOT IN (SELECT idgroupes FROM ".TABLE_PREFIX."_j_groupadmin_site WHERE id_site = ?) ORDER BY nom";
		$res = grr_sql_query($sql, "i", [(int)$p_id_site]);
		if ($res)
			for ($i = 0; ($row3 = grr_sql_row($res, $i)); $i++)
				$groupesAjoutable[] = array('idgroupe' => $row3[0], 'nom' => $row3[1]);
	}

	echo $twig->render('admin_admin_site.twig', array('liensMenu' => $menuAdminT, 'liensMenuN2' => $menuAdminTN2, 'd' => $d, 'trad' => $trad, 'settings' => $AllSettings, 'sites' => $sites, 'utilisateursadmin' => $utilisateursAdmin, 'utilisateursajoutable' => $utilisateursAjoutable, 'groupesadmin' => $groupesAdmin, 'groupesajoutable' => $groupesAjoutable));
?>