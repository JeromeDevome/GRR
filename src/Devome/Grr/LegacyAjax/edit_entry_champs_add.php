<?php
/**
 * edit_entry_champs_add.php
 * Page "Ajax" utilisée pour générer les champs additionnels dans la page de réservation & l'import de document
 * Ce script fait partie de l'application GRR
 * Dernière modification : $Date: 2026-01-18 10:45$
 * @author    Laurent Delineau & JeromeB
 * @author    Eric Lemeur pour les champs additionnels de type checkbox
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
/* Ce script a besoin de trois arguments passés par la méthode GET :
$id : l'identifiant de la réservation (0 si nouvelle réservation)
$areas : l'identifiant du domaine
$room : l'identifiant de la ressource
*/
// Initialisation
if (isset($_GET["id"]))
{
	$id = $_GET["id"];
	settype($id,"integer");
}
else
{
	http_response_code(400);
	echo 'Le paramètre id est requis.';
	return;
}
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
if ((SecuAccess::UserLevel(getUserName(), -1) < 2) && (SecuAccess::VisitorBookingResource(getUserName(), $room) == 0))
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
// Champs additionneles : on récupère les données de la réservation si il y en a
if ($id != 0)
	$overload_data = mrbsEntryGetOverloadDesc($id);

header("Content-Type: text/html;charset=".$charset_html);
header('Expires: Mon, 26 Jul 1997 05:00:00 GMT');
// Boucle sur les areas
$overload_fields = mrbsOverloadGetFieldslist($areas);
foreach ($overload_fields as $fieldname=>$fieldtype)
{
	if ($overload_fields[$fieldname]["obligatoire"] == "y")
	{
		$flag_obli = ' <span class="text-danger">*</span>';
		$required = "required";
	}
	else
	{
		$flag_obli = "";
		$required = "";
	}
	// Une ligne de la grille libellé | champ du formulaire de réservation
	$idChamp = "addon_".$overload_fields[$fieldname]["id"];
	$libelle = removeMailUnicode($fieldname).$flag_obli;
	if (isset($overload_data[$fieldname]["valeur"]))
		$data = $overload_data[$fieldname]["valeur"];
	else
		$data = "";
	$type = $overload_fields[$fieldname]["type"];
	echo "<div class=\"ligne-champ".($type == "textarea" ? " ligne-champ-haut" : "")."\" id=\"id_".$areas."_".$overload_fields[$fieldname]["id"]."\">\n";
	if ($type == "checkbox")
		echo "<span class=\"libelle\">".$libelle."</span>\n";
	else
		echo "<label for=\"".$idChamp."\" class=\"libelle\">".$libelle."</label>\n";
	if ($type == "textarea")
		echo "<div><textarea class=\"form-control\" rows=\"3\" id=\"".$idChamp."\" name=\"".$idChamp."\">".htmlspecialchars($data,ENT_QUOTES | ENT_SUBSTITUTE)."</textarea></div>\n";
	else if ($type == "text")
		echo "<div><input class=\"form-control\" type=\"text\" id=\"".$idChamp."\" name=\"".$idChamp."\" value=\"".htmlspecialchars($data,ENT_QUOTES | ENT_SUBSTITUTE)."\" ".$required." /></div>\n";
	else if ($type == "numeric")
		echo "<div><input class=\"form-control d-inline-block\" style=\"width:150px;\" type=\"number\" id=\"".$idChamp."\" name=\"".$idChamp."\" value=\"".htmlspecialchars($data,ENT_SUBSTITUTE)."\" ".$required." /></div>\n";
	// Champs additionnels multivalués
	else if ($type == "checkbox")
	{
		echo "<div>\n";
		$valeurs = explode("|", $data);
		foreach ($overload_fields[$fieldname]["list"] as $i => $value)
		{
			echo "<div class=\"form-check form-check-inline\">";
			echo "<input class=\"form-check-input\" type=\"checkbox\" name=\"".$idChamp."[]\" id=\"".$idChamp."_".$i."\" value=\"".trim($value,"&")."\"";
			if (in_array(trim($value,"&"), $valeurs) or (empty($valeurs)=="" and $value[0]=="&"))
				echo " checked=\"checked\"";
			echo "><label class=\"form-check-label\" for=\"".$idChamp."_".$i."\">".(trim($value,"&"))."</label></div>\n";
		}
		echo "</div>\n";
	}
	else
	{
		echo "<div><select class=\"form-select w-auto\" id=\"".$idChamp."\" name=\"".$idChamp."\" size=\"1\">\n";
		if ($overload_fields[$fieldname]["obligatoire"] == 'y')
			echo '<option value="">'.$translator->trans('choose').'</option>';
		foreach ($overload_fields[$fieldname]["list"] as $value)
		{
			echo "<option ";
			if (htmlspecialchars($data) == trim($value,"&") || ($data == "" && $value[0]=="&"))
				echo " selected=\"selected\"";
			echo ">".trim($value,"&")."</option>\n";
		}
		echo "</select></div>\n";
	}
	echo "</div>\n";
}

/** Import de documents **/

$d["gcDossierDoc"] = $gc_DossierDoc;

$droit_acces = SecuAccess::UserLevel(getUserName(), $room);
$res = grr_sql_query("SELECT access_file, user_right, upload_file FROM ".TABLE_PREFIX."_area WHERE id =?", "i", [(int)$areas]);
$attached_files = array();
if(!$res)
  fatal_error(0,grr_sql_error());
else{
  $level = grr_sql_row($res,0);
  $access_file = $level[0];
  $user_right = $level[1];
  $upload_file = $level[2];
}

if ($droit_acces >= $user_right && $access_file==1){
    if ($droit_acces >= $upload_file) { // droit de téléverser

		echo '<div class="ligne-champ upload">
			<label for="selectedfile" class="libelle">'.$translator->trans('fichier_joint').'</label>
			<div>
				<input type="file" id="hiddenfile" style="display:none" name="myFiles[]" onChange="getvalue();"/>
				<div class="input-group w-auto">
					<input type="text" class="form-control" id="selectedfile" name="selectedfile" placeholder="'.$translator->trans('fichier_joint_nom').'" />
					<button type="button" class="btn btn-default" onclick="getfile();"><i class="fa-solid fa-paperclip"></i> '.$translator->trans('fichier_joint_parcourir').'</button>
				</div>
				<small class="form-text text-muted d-block">'.$translator->trans('fichier_joint_aide').'</small>
				<output id="infos"> </output>
			</div>
		</div>';

    }
}

?>
