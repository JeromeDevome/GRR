<?php
/**
 * edit_entry_types.php
 * Page "Ajax" utilisée pour générer les types
 * Ce script fait partie de l'application GRR
 * Dernière modification : $Date: 2026-06-18 09:08$
 * @author    Laurent Delineau & JeromeB & Yan Naessens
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

// Initialisation
if (!empty($_GET["type"]))
	$type = $_GET["type"];
else
	$type = "";
// paramètres $areas et $rooms requis
if (isset($_GET['areas']))
{
	$areas = $_GET['areas'];
	settype($areas,"integer");
}
else
{
	http_response_code(400);
	echo 'Le paramètre areas est requis.';
	return;
}
if (isset($_GET['room']))
{
	$room = $_GET['room'];
	if ($room != "")
		settype($room,"integer");
}
else
{
	http_response_code(400);
	echo 'Le paramètre room est requis.';
	return;
}

if ((SecuAccess::UserLevel(getUserName(),-1) < 2) && (SecuAccess::VisitorBookingResource(getUserName(),$room) == 0))
{
	http_response_code(403);
	showAccessDenied("");
	return;
}

if (SecuAccess::UserArea(getUserName(), $areas) == 0)
{
	http_response_code(403);
	showAccessDenied("");
	return;
}
header("Content-Type: text/html;charset=utf-8");
header('Expires: Mon, 26 Jul 1997 05:00:00 GMT');
// Type de réservation
$qui_peut_reserver_pour = grr_sql_query1("SELECT qui_peut_reserver_pour FROM ".TABLE_PREFIX."_room WHERE id=?", "i", [(int)$room]);
$aff_default = ((SecuAccess::UserLevel(getUserName(),-1,"room") >= $qui_peut_reserver_pour) || (SecuAccess::UserLevel(getUserName(),$areas,"area") >= $qui_peut_reserver_pour));
$aff_type = max(SecuAccess::UserLevel(getUserName(),-1,"room"),SecuAccess::UserLevel(getUserName(),$areas,"area"));
// Avant d'afficher la liste déroulante des types, on stocke dans $display_type et on teste le nombre de types à afficher
// Si ne nombre est égal à 1, on ne laisse pas le choix
$nb_type = 0;
$type_nom_unique = "??";
$type_id_unique = "??";
// Libellé + bloc de champs : s'insère dans la grille libellé | champ du formulaire de réservation (#div_types)
$display_type = '<label for="type" class="libelle">'.$translator->trans("type").' <span class="text-danger">*</span></label>'.PHP_EOL;
$display_type .= '<div class="d-flex flex-wrap align-items-center gap-2">'.PHP_EOL;
$display_type .= '<select id="type" class="form-select w-auto" name="type" size="1" onclick="setdefault(\'type_default\',\'\')">'.PHP_EOL;
$display_type .= '<option value="0">'.$translator->trans("choose").PHP_EOL;
$sql = "SELECT DISTINCT t.type_name, t.type_letter, t.id, t.order_display FROM ".TABLE_PREFIX."_type_area t
LEFT JOIN ".TABLE_PREFIX."_j_type_area j on j.id_type=t.id
WHERE (j.id_area  IS NULL or j.id_area != ?) AND (t.disponible<=?)
ORDER BY t.order_display";
$res = grr_sql_query($sql, "is", [(int)$areas, (string)$aff_type]);

if (!$res)
	fatal_error(0, grr_sql_error());

if (grr_sql_count($res) != 0)
{
	if ($res)
	{
		$row = grr_sql_row($res, 0);
		// La requête sql précédente laisse passer les cas où un type est non valide
		// dans le domaine concerné ET au moins dans un autre domaine, d'où le test suivant
		$test = grr_sql_query1("SELECT id_type FROM ".TABLE_PREFIX."_j_type_area WHERE id_type = ? AND id_area=?", "ii", [(int)$row[1], (int)$areas]);
	}
	for ($i = 0; ($row = grr_sql_row($res, $i)); $i++)
	{
		$test = grr_sql_query1("SELECT id_type FROM ".TABLE_PREFIX."_j_type_area WHERE id_type = ? AND id_area=?", "ii", [(int)$row[2], (int)$areas]);
		if ($test == -1)
		{
			$nb_type ++;
			$type_nom_unique = $row[0];
			$type_id_unique = $row[1];
			$display_type .= '<option value="'.$row[1].'" ';
			
			// Modification d'une réservation
			if ($type != "")
			{
				if ($type == $row[1])
					$display_type .=  ' selected="selected"';
			}
			else
			{
				// Nouvelle réservation
				$id_type_par_defaut = grr_sql_query1("SELECT id_type_par_defaut FROM ".TABLE_PREFIX."_area WHERE id = ?", "i", [(int)$areas]);
				//Récupère le cookie par defaut
				if ($aff_default && isset($_COOKIE['type_default'])){
					$cookie = $_COOKIE['type_default'];
				} else{
					$cookie = "";
				}
				if ((!$cookie && ($id_type_par_defaut == $row[2])) || ($cookie && $cookie == $row[0]))
					$display_type .=  ' selected="selected"';
			}
			$display_type .=  ' >'.$row[0].'</option>'.PHP_EOL;
		}
	}
}
$display_type .=  '</select>'.PHP_EOL;
if ($aff_default)
	$display_type .= '<input type="button" class="btn btn-primary btn-sm" value="'.$translator->trans("definir_par_defaut").'" onclick="setdefault(\'type_default\',document.getElementById(\'main\').type.options[document.getElementById(\'main\').type.options.selectedIndex].text)" />'.PHP_EOL;
$display_type .= '</div>'.PHP_EOL;
if ($nb_type > 1)
	echo $display_type;
else
	echo '<span class="libelle">'.$translator->trans("type").'</span>'.PHP_EOL.'<div>'.htmlentities($type_nom_unique).'<input name="type" type="hidden" value="'.$type_id_unique.'" /></div>'.PHP_EOL;
?>
