<?php
/**
 * admin_corresp_statut.php
 * interface de gestion de la correspondance entre profil LDAP et statut GRR
 * Dernière modification : $Date: 2017-12-16 14:00$
 * @author    Laurent Delineau & JeromeB & Christian Daviau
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

$grr_script_name = "admin_corresp_statut.php";

if (Settings::get("sso_ac_corr_profil_statut") != 1) // Si la correspondance profil/statut n'est pas activée, on interdit l'accès à la page
{
	showAccessDenied($back);
	exit();
}
SecuAccess::CheckAccess(5, $back);

// Statuts GRR autorisés (liste blanche) ; seul un administrateur général peut attribuer le statut administrateur
$administrateurGeneral = (SecuAccess::UserLevel(getUserName(), -1) >= 6);
$statutsAutorises = array('visiteur', 'utilisateur', 'gestionnaire_utilisateur');
if ($administrateurGeneral)
	$statutsAutorises[] = 'administrateur';

// les variables attendues : array(type, valeur par défaut)
$form_vars = array(
	'p_action'           => array('int', 0),         // 1 : ajout, 2 : modification du statut, 3 : suppression
	'p_id'               => array('int', 0),         // identifiant de la correspondance (2 et 3)
	'p_code_fonction'    => array('', ''),       // brut : requêtes préparées, échappé à l'affichage
	'p_libelle_fonction' => array('', ''),
	'p_statut_grr'       => array('alphanumeric', '')
);
foreach ($form_vars as $var => $params)
	$$var = SecuChaine::GetFormVarSecure($var, $params[0], $params[1]);


$trad['TitrePage']     = get_vocab('admin_menu_connexion_externe');
$trad['SousTitrePage'] = get_vocab('admin_titre_corresp_statut');

if ($p_action > 0 && $_SERVER['REQUEST_METHOD'] === 'POST')
{
	VerifyModeDemo();

	// Statut actuel de la correspondance modifiée ou supprimée
	$statutActuel = null;
	if ($p_id > 0)
	{
		$res = grr_sql_query("SELECT statut_grr FROM ".TABLE_PREFIX."_correspondance_statut WHERE id = ?", "i", [$p_id]);
		if ($res && ($ligne = mysqli_fetch_row($res)))
			$statutActuel = $ligne[0];
	}

	if ($p_action == 1)
	{
		$code = mb_strtoupper(trim((string) $p_code_fonction));
		$libelle = trim((string) $p_libelle_fonction);
		if ($code === '' || $libelle === '' || !in_array($p_statut_grr, $statutsAutorises, true))
			$d['enregistrement'] = get_vocab("champs_non_remplis");
		elseif (mb_strlen($code) > 30 || mb_strlen($libelle) > 200)
			$d['enregistrement'] = get_vocab("admin_corresp_statut_trop_long");
		elseif (grr_sql_query1("SELECT COUNT(*) FROM ".TABLE_PREFIX."_correspondance_statut WHERE code_fonction = ?", "s", [$code]) > 0)
			$d['enregistrement'] = get_vocab("admin_corresp_statut_existe");
		elseif (grr_sql_command("INSERT INTO ".TABLE_PREFIX."_correspondance_statut (code_fonction, libelle_fonction, statut_grr) VALUES (?, ?, ?)", "sss", [$code, mb_strtoupper(mb_substr($libelle, 0, 1)).mb_substr($libelle, 1), $p_statut_grr]) < 0)
			$d['enregistrement'] = get_vocab("message_records_error");
		else
			$d['enregistrement'] = 1;
	}
	// une correspondance vers administrateur ne peut être modifiée ou supprimée que par un administrateur général
	elseif ($statutActuel === null || ($statutActuel == 'administrateur' && !$administrateurGeneral))
		$d['enregistrement'] = get_vocab("message_records_error");
	elseif ($p_action == 2)
	{
		if (!in_array($p_statut_grr, $statutsAutorises, true))
			$d['enregistrement'] = get_vocab("champs_non_remplis");
		elseif (grr_sql_command("UPDATE ".TABLE_PREFIX."_correspondance_statut SET statut_grr = ? WHERE id = ?", "si", [$p_statut_grr, $p_id]) < 0)
			$d['enregistrement'] = get_vocab("message_records_error");
		else
			$d['enregistrement'] = 1;
	}
	elseif ($p_action == 3)
	{
		if (grr_sql_command("DELETE FROM ".TABLE_PREFIX."_correspondance_statut WHERE id = ?", "i", [$p_id]) < 0)
			$d['enregistrement'] = get_vocab("message_records_error");
		else
			$d['enregistrement'] = 1;
	}
}

// Liste des correspondances
$correspondances = array();
$res = grr_sql_query("SELECT id, code_fonction, libelle_fonction, statut_grr FROM ".TABLE_PREFIX."_correspondance_statut ORDER BY code_fonction");
if ($res)
	while ($ligne = mysqli_fetch_assoc($res))
	{
		$ligne['modifiable'] = ($ligne['statut_grr'] != 'administrateur' || $administrateurGeneral);
		$correspondances[] = $ligne;
	}

$d['correspondances'] = $correspondances;
$d['statutsAutorises'] = $statutsAutorises;

echo $twig->render('admin_corresp_statut.twig', array('liensMenu' => $menuAdminT, 'liensMenuN2' => $menuAdminTN2, 'd' => $d, 'trad' => $trad, 'settings' => $AllSettings));
?>
