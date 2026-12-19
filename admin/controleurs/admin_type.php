<?php
/**
 * admin_type.php
 * Interface de gestion des types de réservations
 * Ce script fait partie de l'application GRR
 * Dernière modification : $Date: 2026-08-26 21:10$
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
$grr_script_name = "admin_type.php";

// Accès à la page
SecuAccess::CheckAccess(6, $back);

// les variables attendues : type et valeur par défaut
$form_vars = array(
	'p_action'             => array('int', 0),       // 1 : tri par lettre, 2 : tri par nom, 3 : Supression d'un type, 4 : fusion de deux types
	'p_jsconfirmed'        => array('int', 0),       // 1 : confirmation suppression
	'p_type_del'           => array('int', 0),       // id du type à supprimer
	'p_type1'              => array('int', 0),       // id du type 1 pour fusion (supprimé)
	'p_type2'              => array('int', 0),       // id du type 2 pour fusion (conservé)
	'p_enregistrement'     => array('int', 0),       // 1 : enregistrement effectué, 2 : erreur, 3 : avertissement
	'p_enregistrement_msg' => array('string', '')    // message d'enregistrement
);
// récupération des valeurs des variables passées en paramètres
foreach($form_vars as $var => $params)
	$$var = SecuChaine::GetFormVarSecure($var, $params[0], $params[1]);


$trad['TitrePage']			= $trad['admin_type'];
$d['enregistrement']		= $p_enregistrement;
$d['enregistrement_msg']	= $p_enregistrement_msg;


/** Actions **/
	/* Action tri des types */
	if ($p_action == 1 || $p_action == 2) 
	{
		if ($p_action == 1)
			$order = "type_letter";
		elseif ($p_action == 2) 
			$order = "type_name";

		$res = grr_sql_query("SELECT id, type_name, order_display FROM ".TABLE_PREFIX."_type_area ORDER BY $order");
		if ($res)
		{
			for ($i = 0; ($row = grr_sql_row($res, $i)); $i++)
			{
				$sql = "UPDATE ".TABLE_PREFIX."_type_area SET order_display = ? WHERE id=?";
				grr_sql_command($sql, "ii", [(int)$i, (int)$row[0]]);

			}
			$d['enregistrement'] = 1;
			$d['enregistrement_msg'] = get_vocab('admin_msg_types_tries');
		}
	}
	/* Action suppression d'un type */
	elseif ($p_action == 3 && $p_jsconfirmed == 1)
	{
		// Faire le test si il existe une réservation en cours avec ce type de réservation
		$type_id = grr_sql_query1("SELECT type_letter FROM ".TABLE_PREFIX."_type_area WHERE id = ?", "i", [(int)$p_type_del]);
		$test1 = grr_sql_query1("SELECT count(id) FROM ".TABLE_PREFIX."_entry WHERE type= ?", "s", [(string)$type_id]);
		$test2 = grr_sql_query1("SELECT count(id) FROM ".TABLE_PREFIX."_repeat WHERE type= ?", "s", [(string)$type_id]);
		// GRR a besoin d'au moins un type de réservation : le dernier ne peut pas être supprimé
		$nbTypes = (int)grr_sql_query1("SELECT count(id) FROM ".TABLE_PREFIX."_type_area");
		if ($nbTypes <= 1)
		{
			$d['enregistrement'] = 3;
			$d['enregistrement_msg'] = get_vocab('admin_msg_type_suppr_dernier');
		}
		// Type des réservations créées à partir des demandes (réglages des réservations) : non supprimable
		elseif ($p_type_del == (int)Settings::get('demande_resa_type'))
		{
			$d['enregistrement'] = 3;
			$d['enregistrement_msg'] = get_vocab('admin_msg_type_suppr_demande');
		}
		elseif (($test1 != 0) || ($test2 != 0))
		{
			$d['enregistrement'] = 3;
			$d['enregistrement_msg'] = get_vocab('admin_msg_type_suppr_impossible');
		}
		else
		{
			$sql = "DELETE FROM ".TABLE_PREFIX."_type_area WHERE id=?";
			if (grr_sql_command($sql, "i", [(int)$p_type_del]) < 0)
				fatal_error(1, "<p>" . grr_sql_error());
			$sql = "DELETE FROM ".TABLE_PREFIX."_j_type_area WHERE id_type=?";
			if (grr_sql_command($sql, "i", [(int)$p_type_del]) < 0)
				fatal_error(1, "<p>" . grr_sql_error());

			$d['enregistrement'] = 1;
			$d['enregistrement_msg'] = get_vocab('admin_msg_suppr_ok');
		}
	}
	/* Action fusionner */
	elseif ($p_action == 4)
	{
		// le type 1 est supprimé par la fusion : refusé s'il s'agit du type des demandes de réservation
		if ($p_type1 > 0 && $p_type1 == (int)Settings::get('demande_resa_type'))
		{
			$d['enregistrement'] = 3;
			$d['enregistrement_msg'] = get_vocab('admin_msg_type_suppr_demande');
		}
		elseif ($p_type1 > 0 && $p_type2 > 0 && ($p_type1 != $p_type2))
		{
			$type_letter_1 = grr_sql_query1("SELECT type_letter FROM ".TABLE_PREFIX."_type_area WHERE id = ?", "i", [(int)$p_type1]);
			$type_letter_2 = grr_sql_query1("SELECT type_letter FROM ".TABLE_PREFIX."_type_area WHERE id = ?", "i", [(int)$p_type2]);
			if ($type_letter_1 != -1 && $type_letter_1 != '' && $type_letter_2 != -1 && $type_letter_2 != '')
			{
				// On met à jour les réservations
				$sql = "UPDATE ".TABLE_PREFIX."_entry SET type = ? WHERE type = ?";
				if (grr_sql_command($sql, "ss", [(string)$type_letter_2, (string)$type_letter_1]) < 0)
					fatal_error(1, "<p>" . grr_sql_error());
				$sql = "UPDATE ".TABLE_PREFIX."_repeat SET type = ? WHERE type = ?";
				if (grr_sql_command($sql, "ss", [(string)$type_letter_2, (string)$type_letter_1]) < 0)
					fatal_error(1, "<p>" . grr_sql_error());
				// On supprime le type 1 (ses réservations passent au type 2)
				$sql = "DELETE FROM ".TABLE_PREFIX."_type_area WHERE id=?";
				if (grr_sql_command($sql, "i", [(int)$p_type1]) < 0)
					fatal_error(1, "<p>" . grr_sql_error());
				$sql = "DELETE FROM ".TABLE_PREFIX."_j_type_area WHERE id_type=?";
				if (grr_sql_command($sql, "i", [(int)$p_type1]) < 0)
					fatal_error(1, "<p>" . grr_sql_error());

				$d['enregistrement'] = 1;
				$d['enregistrement_msg'] = get_vocab('admin_msg_types_fusionnes');
			}
			else
			{
				$d['enregistrement'] = 3;
				$d['enregistrement_msg'] = get_vocab('admin_msg_types_fusion_erreur');
			}
		}
		else
		{
			$d['enregistrement'] = 3;
			$d['enregistrement_msg'] = get_vocab('admin_msg_types_fusion_identiques');
		}

	}

/** Affichage de la page **/
	// Test de cohérence des types de réservation
	$res = grr_sql_query("SELECT DISTINCT type FROM ".TABLE_PREFIX."_entry ORDER BY type");
	if ($res)
	{
		$listeManquant = "";
		for ($i = 0; ($row = grr_sql_row($res, $i)); $i++)
		{
			$test = grr_sql_query1("SELECT type_letter FROM ".TABLE_PREFIX."_type_area where type_letter=?", "s", [(string)$row[0]]);
			if ($test == -1)
				$listeManquant .= $row[0]." ";
		}
	}

	// Chargement des types de réservation
	$sql = "SELECT id, type_name, order_display, couleurhexa, couleurtexte, type_letter, disponible FROM ".TABLE_PREFIX."_type_area ORDER BY order_display,type_letter";
	$typesResa = grr_sql_query($sql);
	$d['nbTypes'] = $typesResa ? mysqli_num_rows($typesResa) : 0; // le dernier type ne peut pas être supprimé
	$d['typeDemandeResa'] = (int)Settings::get('demande_resa_type'); // ni le type des demandes de réservation

	echo $twig->render($page.'.twig', array('liensMenu' => $menuAdminT, 'liensMenuN2' => $menuAdminTN2, 'd' => $d, 'trad' => $trad, 'settings' => $AllSettings, 'types' => $typesResa, 'listeManquant' => $listeManquant));

?>