<?php
/**
 * admin_groupe.php
 * interface de gestion des utilisateurs de l'application GRR
 * Ce script fait partie de l'application GRR
 * Dernière modification : $Date: 2026-09-26 11:00$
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


$grr_script_name = "admin_groupe.php";

// Accès à la page
if ((SecuAccess::UserLevel(getUserName(), -1) < 6) && (SecuAccess::UserLevel(getUserName(), -1,'user') != 1))
{
	showAccessDenied($back);
	exit();
}


// les variables attendues et leur type
$form_vars = array(
    'p_action' => array('int', 0), // 1 : supression, 2 : synchro
	'p_groupe' => array('int', 0), // Id du groupe à traiter
);
// récupération des valeurs des variables passées en paramètres
foreach($form_vars as $var => $params)
    $$var = SecuChaine::GetFormVarSecure($var, $params[0], $params[1]);



/** Actions **/
	if($p_action == 1) //Suppression
	{
		VerifyModeDemo();

		$sql = "DELETE FROM ".TABLE_PREFIX."_groupes WHERE idgroupes=?";
		if (grr_sql_command($sql, "i", [(int)$p_groupe]) < 0)
		{
			fatal_error(1, "<p>" . grr_sql_error());
		}
		else
		{
			// Les membres perdent l'administration des sites et des domaines et la gestion des ressources obtenues par ce groupe
			grr_sql_command("DELETE FROM ".TABLE_PREFIX."_j_groupadmin_site WHERE idgroupes=?", "i", [(int)$p_groupe]);
			grr_sql_command("DELETE FROM ".TABLE_PREFIX."_j_groupadmin_area WHERE idgroupes=?", "i", [(int)$p_groupe]);
			grr_sql_command("DELETE FROM ".TABLE_PREFIX."_j_groupadmin_room WHERE idgroupes=?", "i", [(int)$p_groupe]);
			if ($p_groupe > 0) // 0 : droits individuels
			{
				grr_sql_command("DELETE FROM ".TABLE_PREFIX."_j_useradmin_site WHERE idgroupes=?", "i", [(int)$p_groupe]);
				grr_sql_command("DELETE FROM ".TABLE_PREFIX."_j_useradmin_area WHERE idgroupes=?", "i", [(int)$p_groupe]);
				grr_sql_command("DELETE FROM ".TABLE_PREFIX."_j_user_room WHERE idgroupes=?", "i", [(int)$p_groupe]);
			}

			$d['enregistrement'] = 1;
			$d['msgToast'] = get_vocab('del_group_succeed');
		}
	}
	elseif($p_action == 2) // Synchronisation
	{
		synchro_groupe($p_groupe, 0);
		$d['enregistrement'] = 1;
		$d['msgToast'] = get_vocab('admin_msg_groupe_synchro');
	}



/** Affichage de la page **/
	$trad['TitrePage']	= $trad['admin_groupe'];
	$groupes = array();
	$i = 0;
	$sql = "SELECT g.idgroupes, g.nom, g.description, g.archive, COUNT(ug.login) AS nbmembres
		FROM ".TABLE_PREFIX."_groupes g
		LEFT JOIN ".TABLE_PREFIX."_utilisateurs_groupes ug ON ug.idgroupes = g.idgroupes
		GROUP BY g.idgroupes, g.nom, g.description, g.archive
		ORDER BY g.nom ASC";
	$res = grr_sql_query($sql);
	if ($res)
	{
		foreach($res as $row)
		{
			$groupes[$i][0] = $row['idgroupes'];
			$groupes[$i][1] = $row['nom'];
			$groupes[$i][2] = $row['description'];
			if ($row['archive'] == 1)
				$groupes[$i][3] = "<span class=\"text-red\">".get_vocab("archiver")."</span>";
			$groupes[$i][4] = (int) $row['nbmembres'];
			$i++;
		}
	}

	echo $twig->render($page.'.twig', array('liensMenu' => $menuAdminT, 'liensMenuN2' => $menuAdminTN2, 'd' => $d, 'trad' => $trad, 'settings' => $AllSettings, 'groupes' => $groupes));
?>