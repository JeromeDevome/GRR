<?php
/**
 * admin_type_modify.php
 * interface de création/modification des types de réservations
 * Ce script fait partie de l'application GRR
 * Dernière modification : $Date: 2026-08-26 21:10$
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

$grr_script_name = "admin_type_modify.php";

// Accès à la page
SecuAccess::CheckAccess(6, $back);

// les variables attendues : type et valeur par défaut
$form_vars = array(
	'p_id_type'              => array('int', 0),
	'p_type_name'            => array('string', 'A définir'),
	'p_order_display'        => array('int', 0),
	'p_type_letter'          => array('string', 'A'),
	'p_couleurhexa'          => array('color', '#2ECC71'),
	'p_couleurtexte'         => array('color', '#000000'),
	'p_couleuricone'         => array('color', '#000000'),
	'p_disponible'           => array('int', 0),
	'p_change_type'          => array('int', 0),   // 1 : enregistrer
	'p_change_type_and_back' => array('int', 0)    // 1 : enregistrer et revenir à la liste
);
// récupération des valeurs des variables passées en paramètres
foreach($form_vars as $var => $params)
	$$var = SecuChaine::GetFormVarSecure($var, $params[0], $params[1]);

// Lettre : 1 ou 2 lettres majuscules (A..ZZ), A si rien ne reste après nettoyage
$p_type_letter = substr(preg_replace('/[^A-Z]/', '', strtoupper((string)$p_type_letter)), 0, 2);
if ($p_type_letter == '')
	$p_type_letter = 'A';
// Disponibilité : valeurs proposées par le formulaire uniquement (2 par défaut)
if (!in_array($p_disponible, array(2, 3, 5), true))
	$p_disponible = 2;


// Initialisation
$trad['TitrePage']		= $trad['admin_type'];
$trad['SousTitrePage']	= $trad['add'];
$ok = true;


/** Actions **/
	if ($p_change_type == 1 || $p_change_type_and_back == 1)
	{

		if ($p_id_type > 0) // Modif
		{
			$test = grr_sql_query1("SELECT count(id) FROM ".TABLE_PREFIX."_type_area WHERE type_letter=? AND id!=?", "si", [(string)$p_type_letter, (int)$p_id_type]);
			if ($test > 0)
			{
				$d['enregistrement'] = 3;
				$d['enregistrement_msg'] = get_vocab('admin_msg_type_lettre_existe');
				$ok = false;
			}
			else
			{
				$sql = "UPDATE ".TABLE_PREFIX."_type_area SET
				type_name = ?, order_display = ?, type_letter = ?, couleur = '1', couleurhexa = ?, couleurtexte = ?, couleuricone = ?, disponible = ?";
				$params_type = [(string)$p_type_name, is_numeric($p_order_display) ? intval($p_order_display) : 0, (string)$p_type_letter,
					(string)$p_couleurhexa, (string)$p_couleurtexte, (string)$p_couleuricone, (string)$p_disponible];
				$sql = $sql . " WHERE id = ?";
				if (grr_sql_command($sql, "sisssssi", array_merge($params_type, [(int)$p_id_type])) < 0)
				{
					fatal_error(0, get_vocab('update_type_failed') . grr_sql_error());
					$ok = false;
				}
				else
				{
					$d['enregistrement'] = 1;
					$d['enregistrement_msg'] = get_vocab("message_records");
				}
			}
		}
		else // Ajout
		{
			$test = grr_sql_query1("SELECT count(id) FROM ".TABLE_PREFIX."_type_area WHERE type_letter=?", "s", [(string)$p_type_letter]);
			if ($test > 0){
				$d['enregistrement'] = 3;
				$d['enregistrement_msg'] = get_vocab('admin_msg_type_lettre_existe');
				$ok = false;
			}
			else
			{
				$sql = "INSERT INTO ".TABLE_PREFIX."_type_area SET
				type_name = ?, order_display = ?, type_letter = ?, couleur = '1', couleurhexa = ?, couleurtexte = ?, couleuricone = ?, disponible = ?";
				$params_type = [(string)$p_type_name, is_numeric($p_order_display) ? intval($p_order_display) : 0, (string)$p_type_letter,
					(string)$p_couleurhexa, (string)$p_couleurtexte, (string)$p_couleuricone, (string)$p_disponible];
				if (grr_sql_command($sql, "sisssss", $params_type) < 0)
				{
					fatal_error(1, "<p>" . grr_sql_error());
					$ok = false;
				}
				else
				{
					$d['enregistrement'] = 1;
					$d['enregistrement_msg'] = get_vocab("message_records");
				}
			}

		}
	}
	// Si pas de problème, retour à la page d'accueil après enregistrement
	if ($p_change_type_and_back == 1 && $ok === true)
	{
		Header("Location: ?p=admin_type&p_enregistrement=".$d['enregistrement']."&p_enregistrement_msg=".urlencode($d['enregistrement_msg']));
		exit();
	}

/** Affichage de la page **/
	// Données du type de réservation à modifier
	if ($p_id_type > 0)
	{
		$res = grr_sql_query("SELECT * FROM ".TABLE_PREFIX."_type_area WHERE id=?", "i", [(int)$p_id_type]);
		if (!$res)
			fatal_error(0, get_vocab('message_records_error'));
		$typeResa = grr_sql_row_keyed($res, 0);
		grr_sql_free($res);
		$change_type = 'modif';
		$trad['SousTitrePage'] = get_vocab("change");
	}
	else // Création d'un nouveau type de réservation
	{
		$typeResa["id"] = '0';
		$typeResa["order_display"] = 0;
		$typeResa["disponible"] = 2;
	}

	// On charge les lettres
	$letter = "A";
	for ($i = 1; $i <= 702; $i++)
	{
		$lettres[$i] = array('lettre' => $letter);
		$letter++;
	}

	echo $twig->render($page.'.twig', array('liensMenu' => $menuAdminT, 'liensMenuN2' => $menuAdminTN2, 'd' => $d, 'trad' => $trad, 'settings' => $AllSettings, 'type' => $typeResa, 'lettres' => $lettres));
?>