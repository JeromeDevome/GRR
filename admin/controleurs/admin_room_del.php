<?php
/**
 * admin_room_del
 * Interface de confirmation de suppression d'un domaine ou d'une ressource
 * Ce script fait partie de l'application GRR
 * Dernière modification : $Date: 2017-12-16 14:00$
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

$grr_script_name = "admin_room_del.php";

include('../include/fichier.class.php');

// les variables attendues : type et valeur par défaut
$form_vars = array(
	'p_type'    => array('alphanumeric', ''),
	'p_confirm' => array('int', 0),
	'p_room'    => array('int', 0),
	'p_id_area' => array('int', 0),
	'p_id_site' => array('int', -1)
);
// récupération des valeurs des variables passées en paramètres
foreach($form_vars as $var => $params)
	$$var = SecuChaine::GetFormVarSecure($var, $params[0], $params[1]);
$back = isset($_SERVER['HTTP_REFERER']) ? htmlspecialchars($_SERVER['HTTP_REFERER']) : '';

/* Suppression Ressource */
if ($p_type == "room")
{
	if ((SecuAccess::UserLevel(getUserName(),$p_room) < 4) || (!SecuAccess::UserResource(getUserName(), $p_room)))
	{
		showAccessDenied($back);
		exit();
	}
	if ($p_confirm == 1)
	{
		//They have confirmed it already, so go blast!
		//First take out all appointments for this room
		grr_sql_command("DELETE FROM ".TABLE_PREFIX."_entry WHERE room_id=?", "i", [(int)$p_room]);
		grr_sql_command("DELETE FROM ".TABLE_PREFIX."_entry_moderate WHERE room_id=?", "i", [(int)$p_room]);
		grr_sql_command("DELETE FROM ".TABLE_PREFIX."_j_mailuser_room  WHERE id_room=?", "i", [(int)$p_room]);
		grr_sql_command("DELETE FROM ".TABLE_PREFIX."_j_groupadmin_room WHERE id_room=?", "i", [(int)$p_room]);
		grr_sql_command("DELETE FROM ".TABLE_PREFIX."_j_user_room WHERE id_room=?", "i", [(int)$p_room]);
		grr_sql_command("DELETE FROM ".TABLE_PREFIX."_j_userbook_room WHERE id_room=?", "i", [(int)$p_room]);
		//Now take out the room itself
		grr_sql_command("DELETE FROM ".TABLE_PREFIX."_room WHERE id=?", "i", [(int)$p_room]);

		// Supprimer les images de la ressources
		$cledDossier = hash('ripemd128', $p_room.Settings::get("tokenprivee"));
		$dossier = '../personnalisation/'.$gc_DossierImg.'/ressources/'.$p_room.'-'.$cledDossier.'/';
		Fichier::SupprimeDossier($p_room.'-'.$cledDossier,1);

		//Go back to the admin page
		Header("Location: ?p=admin_room&p_id_area=$p_id_area&p_id_site=$p_id_site");
	}
	else
	{
		//We tell them how bad what theyre about to do is
		//Find out how many appointments would be deleted
		$sql = "SELECT name, start_time, end_time FROM ".TABLE_PREFIX."_entry WHERE room_id=?";
		$res = grr_sql_query($sql, "i", [(int)$p_room]);
		if (!$res)
			echo grr_sql_error();
		else if (grr_sql_count($res) > 0)
		{
			$d['messageConfirmation'] = get_vocab("deletefollowing") . ":<ul>";
			for ($i = 0; ($row = grr_sql_row($res, $i)); $i++)
				$d['messageConfirmation'] .= "<li>$row[0] (".time_date_string($row[1],$dformat) . " -> ".time_date_string($row[2],$dformat) . ")</li>";
			$d['messageConfirmation'] .= "</ul>";
		}
		$d['titreConfirmation'] = get_vocab("sure");
		$d['action1Confirmation'] = "<a href=\"?p=admin_room&amp;p_id_area=$p_id_area&amp;p_id_site=$p_id_site\" class=\"btn btn-outline pull-left\">".get_vocab("NO")."</a>";
		$d['action2Confirmation'] = "<a href=\"?p=admin_room_del&amp;p_type=room&amp;p_room=$p_room&amp;p_confirm=1&amp;csrf_jeton=".SecuCsrf::Jeton()."&amp;p_id_area=$p_id_area&amp;p_id_site=$p_id_site\" class=\"btn btn-danger pull-right\">".get_vocab("YES")."</a>";
	}
}


/* Suppression Domaine*/
if ($p_type == "area")
{
	// Seul l'admin peut supprimer un domaine
	if (SecuAccess::UserLevel(getUserName(), $p_id_area, 'area') < 5)
	{
		showAccessDenied($back);
		exit();
	}
	//We are only going to let them delete an area if there are
	//no rooms. its easier
	$n = grr_sql_query1("SELECT count(*) FROM ".TABLE_PREFIX."_room WHERE area_id=?", "i", [(int)$p_id_area]);
	if ($n == 0)
	{
		// Suppression des champ additionnels
		$sqlstring = "SELECT id FROM ".TABLE_PREFIX."_overload WHERE id_area=?";
		$result = grr_sql_query($sqlstring, "i", [(int)$p_id_area]);
		for ($i = 0; ($field_row = grr_sql_row($result, $i)); $i++)
		{
			$id_overload = $field_row[0];
			// Suppression des données dans les réservations déjà effectuées
			grrDelOverloadFromEntries($id_overload);
			$sql = "DELETE FROM ".TABLE_PREFIX."_overload WHERE id=?;";
			grr_sql_command($sql, "i", [(int)$id_overload]);
		}
		//OK, nothing there, lets blast it away
		grr_sql_command("DELETE FROM ".TABLE_PREFIX."_area WHERE id=?", "i", [(int)$p_id_area]);
		grr_sql_command("update ".TABLE_PREFIX."_utilisateurs set default_area = '-1', default_room = '-1' WHERE default_area=?", "i", [(int)$p_id_area]);
		grr_sql_command("DELETE FROM ".TABLE_PREFIX."_area_periodes WHERE id_area=?", "i", [(int)$p_id_area]);
		grr_sql_command("DELETE FROM ".TABLE_PREFIX."_j_groupadmin_area WHERE id_area=?", "i", [(int)$p_id_area]);
		grr_sql_command("DELETE FROM ".TABLE_PREFIX."_j_useradmin_area WHERE id_area=?", "i", [(int)$p_id_area]);
		grr_sql_command("DELETE FROM ".TABLE_PREFIX."_j_type_area WHERE id_area=?", "i", [(int)$p_id_area]);
		grr_sql_command("DELETE FROM ".TABLE_PREFIX."_j_user_area WHERE id_area=?", "i", [(int)$p_id_area]);
		grr_sql_command("DELETE FROM ".TABLE_PREFIX."_j_site_area WHERE id_area=?", "i", [(int)$p_id_area]);
		grr_sql_command("DELETE FROM ".TABLE_PREFIX."_j_group_area WHERE id_area=?", "i", [(int)$p_id_area]);
		$test = grr_sql_query1("select VALUE from ".TABLE_PREFIX."_setting WHERE NAME='default_area'");
		if ($test == $p_id_area)
		{
			grr_sql_command("DELETE FROM ".TABLE_PREFIX."_setting WHERE NAME='default_area'");
			grr_sql_command("DELETE FROM ".TABLE_PREFIX."_setting WHERE NAME='default_room'");
			// Settings
			require_once("../include/settings.class.php");
			//Chargement des valeurs de la table settingS
			if (!Settings::load())
				die(get_vocab('admin_msg_erreur_chargement_settings'));
		}
		//Redirect back to the admin page
		header("Location: ?p=admin_room&p_id_site=$p_id_site");
	}
	else
	{
		$d['titreConfirmation'] = get_vocab('delarea');
		$d['action1Confirmation'] = "<a href=\"?p=admin_room&amp;p_id_area=$p_id_area&amp;p_id_site=$p_id_site\" class=\"btn btn-outline pull-left\">".get_vocab('back')."</a>";
	}
}
	$var = array(); // Variables libre
	echo $twig->render('confirmation.twig', array('liensMenu' => $menuAdminT, 'liensMenuN2' => $menuAdminTN2, 'd' => $d, 'trad' => $trad, 'settings' => $AllSettings, 'var' => $var));
?>