<?php
/**
 * admin_page.php
 * Interface permettant à l'administrateur de gérer les liens personnalisés (menu haut droit et page de connexion)
 * Ce script fait partie de l'application GRR.
 * Dernière modification : $Date: 2026-12-12 17:30$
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

$grr_script_name = "admin_page.php";


SecuAccess::CheckAccess(6, $back);

// les variables attendues et leur type
$form_vars = array(
	'p_action' => array('alphanumeric', ''), // add : ajout, change : modification, delete : suppression
	'p_nom' => array('alphanumeric', ''), // identifiant du lien (modification, suppression)
	'p_emplacement' => array('int', 0), // 1 : menu haut droit, 2 : page de connexion (ajout uniquement)
	'p_titre' => array('string', ''), // texte du lien (échappé à l'affichage)
	'p_statutmini' => array('alphanumeric', ''), // statut minimum pour voir le lien
	'p_lien' => array('string', ''), // URL du lien
	'p_nouveauonglet' => array('int', 0), // 1 : ouverture dans un nouvel onglet
	'p_ordre' => array('int', 0), // ordre d'affichage
);
// récupération des valeurs des variables passées en paramètres
foreach($form_vars as $var => $params)
    $$var = SecuChaine::GetFormVarSecure($var, $params[0], $params[1]);

// Statuts proposés selon l'emplacement (la page de connexion n'est vue que par des non connectés)
$statutsEmplacement = array(
	1 => array('nc', 'visiteur', 'utilisateur', 'gestionnaire_utilisateur', 'administrateur'),
	2 => array('nc'),
);

$trad['TitrePage'] = get_vocab('admin_page');

/**
 * Lien accepté : relatif, ancre, ou schéma http, https, mailto, tel (refuse javascript:, data:...)
 */
function lien_page_valide($lien)
{
	// les navigateurs ignorent espaces et caractères de contrôle dans un schéma ("java\tscript:")
	$lien = preg_replace('/[\x00-\x20]/', '', $lien);
	if (!preg_match('/^([a-z][a-z0-9+.\-]*):/i', $lien, $schema))
		return true;
	return in_array(strtolower($schema[1]), array('http', 'https', 'mailto', 'tel'), true);
}

$msg = '';

if (in_array($p_action, array('add', 'change', 'delete'), true))
{
	VerifyModeDemo();

	// Modification / suppression : le lien doit exister et être un lien personnalisé (jamais une page système : CGU, mails...)
	if ($p_action != 'add')
	{
		$p_emplacement = 0;
		$res = grr_sql_query("SELECT emplacement FROM ".TABLE_PREFIX."_page WHERE nom = ? AND emplacement IN (1, 2)", "s", [$p_nom]);
		if ($res && ($row = mysqli_fetch_row($res)))
			$p_emplacement = (int)$row[0];
	}

	if (!isset($statutsEmplacement[$p_emplacement]))
		$msg = get_vocab('admin_page_lien_introuvable');
	elseif ($p_action == 'delete')
	{
		if (grr_sql_command("DELETE FROM ".TABLE_PREFIX."_page WHERE nom = ? AND emplacement IN (1, 2)", "s", [$p_nom]) < 0)
			fatal_error(0, grr_sql_error());
	}
	else
	{
		$p_titre = trim((string)$p_titre);
		$p_lien = trim((string)$p_lien);
		$p_nouveauonglet = ($p_nouveauonglet == 1) ? 1 : 0;
		if (!in_array($p_statutmini, $statutsEmplacement[$p_emplacement], true))
			$p_statutmini = 'nc';

		if ($p_titre == '' || $p_lien == '')
			$msg = get_vocab('admin_page_champs_obligatoires');
		elseif (!lien_page_valide($p_lien))
			$msg = get_vocab('admin_page_lien_invalide');
		elseif ($p_action == 'add')
		{
			$sql = "INSERT INTO ".TABLE_PREFIX."_page (nom, titre, systeme, valeur, statutmini, lien, nouveauonglet, ordre, emplacement) VALUES (?, ?, 0, '', ?, ?, ?, ?, ?)";
			if (grr_sql_command($sql, "ssssiii", [uniqid(), $p_titre, $p_statutmini, $p_lien, $p_nouveauonglet, $p_ordre, $p_emplacement]) < 0)
				fatal_error(0, grr_sql_error());
		}
		else
		{
			$sql = "UPDATE ".TABLE_PREFIX."_page SET titre = ?, statutmini = ?, lien = ?, nouveauonglet = ?, ordre = ? WHERE nom = ? AND emplacement IN (1, 2)";
			if (grr_sql_command($sql, "sssiis", [$p_titre, $p_statutmini, $p_lien, $p_nouveauonglet, $p_ordre, $p_nom]) < 0)
				fatal_error(0, grr_sql_error());
		}
	}

	$d['enregistrement'] = ($msg == '') ? 1 : $msg;
}

// Liens personnalisés, regroupés par emplacement
$lesPages = array(1 => array(), 2 => array());
$res = grr_sql_query("SELECT nom, titre, statutmini, lien, nouveauonglet, ordre, emplacement FROM ".TABLE_PREFIX."_page WHERE emplacement IN (1, 2) ORDER BY ordre ASC, titre ASC");
if (!$res)
	fatal_error(0, grr_sql_error());

while ($row = mysqli_fetch_assoc($res))
	$lesPages[(int)$row['emplacement']][] = $row;
mysqli_free_result($res);

echo $twig->render($page.'.twig', array('liensMenu' => $menuAdminT, 'liensMenuN2' => $menuAdminTN2, 'd' => $d, 'trad' => $trad, 'settings' => $AllSettings, 'lesPages' => $lesPages, 'statutsEmplacement' => $statutsEmplacement));

?>
