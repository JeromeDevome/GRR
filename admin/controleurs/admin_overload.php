<?php
/**
 * admin_overload.php
 * Interface de création/modification des champs additionnels.
 * Dernière modification : $Date: 2026-12-12 19:45$
 * @author    JeromeB & Laurent Delineau & Marc-Henri PAMISEUX
 * @author    Eric Lemeur pour les champs addiionnels de type checkbox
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

$grr_script_name = "admin_overload.php";

SecuAccess::CheckAccess(4, $back);

// les variables attendues et leur type
$form_vars = array(
	'p_action' => array('alphanumeric', ''), // add : ajout, change : modification, delete : suppression
	'p_id_overload' => array('int', 0), // champ modifié / supprimé
	'p_id_area' => array('int', 0), // domaine du champ ajouté
	'p_fieldname' => array('', ''), // nom du champ (échappé à l'affichage)
	'p_fieldtype' => array('alphanumeric', 'text'),
	'p_fieldlist' => array('', ''), // choix d'une liste : « choix1|&choix2|choix3 » (le & doit être conservé)
	'p_obligatoire' => array('int', 0),
	'p_affichage' => array('int', 0),
	'p_overload_mail' => array('int', 0),
	'p_confidentiel' => array('int', 0),
	'p_mail_spec' => array('', ''), // adresse(s) prévenue(s) quand le champ est renseigné
);
// récupération des valeurs des variables passées en paramètres
foreach($form_vars as $var => $params)
    $$var = SecuChaine::GetFormVarSecure($var, $params[0], $params[1]);

$typesChamp = array('text', 'numeric', 'checkbox', 'textarea', 'list');

$trad['TitrePage'] = get_vocab('admin_overload');

// Domaines gérés par l'utilisateur
$userdomain = array();
$res = grr_sql_query("SELECT id, area_name FROM ".TABLE_PREFIX."_area ORDER BY order_display");
if (!$res)
	fatal_error(0, grr_sql_error());
while ($row = mysqli_fetch_row($res))
	if (SecuAccess::UserLevel(getUserName(), $row[0], 'area') >= 4)
		$userdomain[(int)$row[0]] = $row[1];
mysqli_free_result($res);

$msg = '';

if (in_array($p_action, array('add', 'change', 'delete'), true))
{
	VerifyModeDemo();

	// Modification / suppression : le domaine est celui du champ existant
	if ($p_action != 'add')
	{
		$p_id_area = 0;
		$res = grr_sql_query("SELECT id_area FROM ".TABLE_PREFIX."_overload WHERE id = ?", "i", [$p_id_overload]);
		if ($res && ($row = mysqli_fetch_row($res)))
			$p_id_area = (int)$row[0];
	}

	if (!isset($userdomain[$p_id_area]))
		$msg = get_vocab('admin_overload_introuvable');
	elseif ($p_action == 'delete')
	{
		grrDelOverloadFromEntries($p_id_overload);
		if (grr_sql_command("DELETE FROM ".TABLE_PREFIX."_overload WHERE id = ?", "i", [$p_id_overload]) < 0)
			fatal_error(0, grr_sql_error());
	}
	else
	{
		$p_fieldname = mb_substr(trim((string)$p_fieldname), 0, 55);
		$p_fieldlist = trim((string)$p_fieldlist);
		$p_mail_spec = trim((string)$p_mail_spec);
		if (!in_array($p_fieldtype, $typesChamp, true))
			$p_fieldtype = 'text';
		// liste de choix : uniquement pour les types liste et case à cocher
		if (!in_array($p_fieldtype, array('list', 'checkbox'), true))
			$p_fieldlist = '';
		$obligatoire = ($p_obligatoire == 1) ? 'y' : 'n';
		$confidentiel = ($p_confidentiel == 1) ? 'y' : 'n';
		// un champ confidentiel n'est affiché ni dans les vues, ni dans les mails
		$affichage = ($p_affichage == 1 && $confidentiel == 'n') ? 'y' : 'n';
		$overload_mail = ($p_overload_mail == 1 && $confidentiel == 'n') ? 'y' : 'n';

		// le nom est unique dans un domaine (clé primaire id_area, fieldname)
		$res = grr_sql_query("SELECT id FROM ".TABLE_PREFIX."_overload WHERE id_area = ? AND fieldname = ? AND id <> ?", "isi", [$p_id_area, $p_fieldname, $p_id_overload]);

		if ($p_fieldname == '')
			$msg = get_vocab('admin_overload_nom_obligatoire');
		elseif ($res && mysqli_fetch_row($res))
			$msg = get_vocab('admin_overload_nom_existe');
		elseif ($p_action == 'add')
		{
			$sql = "INSERT INTO ".TABLE_PREFIX."_overload (id_area, fieldname, fieldtype, obligatoire, confidentiel, fieldlist, affichage, overload_mail, mail_spec) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
			if (grr_sql_command($sql, "issssssss", [$p_id_area, $p_fieldname, $p_fieldtype, $obligatoire, $confidentiel, $p_fieldlist, $affichage, $overload_mail, $p_mail_spec]) < 0)
				fatal_error(0, grr_sql_error());
		}
		else
		{
			$sql = "UPDATE ".TABLE_PREFIX."_overload SET fieldname = ?, fieldtype = ?, obligatoire = ?, confidentiel = ?, affichage = ?, overload_mail = ?, fieldlist = ?, mail_spec = ? WHERE id = ?";
			if (grr_sql_command($sql, "ssssssssi", [$p_fieldname, $p_fieldtype, $obligatoire, $confidentiel, $affichage, $overload_mail, $p_fieldlist, $p_mail_spec, $p_id_overload]) < 0)
				fatal_error(0, grr_sql_error());
		}
	}

	$d['enregistrement'] = ($msg == '') ? 1 : $msg;
}

// Domaines gérés, chacun avec ses champs additionnels
$domaines = array();
foreach ($userdomain as $id => $nom)
{
	$champs = array();
	$res = grr_sql_query("SELECT id, fieldname, fieldtype, obligatoire, fieldlist, affichage, overload_mail, confidentiel, mail_spec FROM ".TABLE_PREFIX."_overload WHERE id_area = ? ORDER BY fieldname", "i", [$id]);
	if (!$res)
		fatal_error(0, grr_sql_error());
	while ($row = mysqli_fetch_row($res))
		$champs[] = array('id' => $row[0], 'nom' => $row[1], 'type' => $row[2], 'obligatoire' => $row[3], 'affichagevue' => $row[5], 'affichagemail' => $row[6], 'confidentiel' => $row[7], 'liste' => $row[4], 'mail_spec' => $row[8]);
	mysqli_free_result($res);
	$domaines[] = array('id' => $id, 'nom' => $nom, 'champs' => $champs);
}

echo $twig->render('admin_overload.twig', array('liensMenu' => $menuAdminT, 'liensMenuN2' => $menuAdminTN2, 'd' => $d, 'trad' => $trad, 'settings' => $AllSettings, 'domaines' => $domaines, 'typesChamp' => $typesChamp, 'idDomaine' => $p_id_area));
?>
