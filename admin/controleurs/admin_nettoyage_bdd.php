<?php
/**
 * admin_nettoyage_bdd.php
 * Interface permettant à l'administrateur de nettoyer la base de données
 * Ce script fait partie de l'application GRR.
 * Dernière modification : $Date: 2026-12-12 19:00$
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

$grr_script_name = "admin_nettoyage_bdd.php";

SecuAccess::CheckAccess(6, $back);

include_once("modeles/suppression.class.php");

// les variables attendues et leur type
$form_vars = array(
	'p_numform' => array('int', 0), // 1 : suppression avant une date, 2 : suppression complète par élément
	'p_numaction' => array('int', 0), // 1 : valider toutes les réservations en attente de modération
	'p_date' => array('string', ''), // date limite (jj/mm/aaaa) du formulaire 1
	// éléments cochés (1)
	'p_logconnexion' => array('int', 0), // formulaires 1 et 2
	'p_logmail' => array('int', 0), // formulaires 1 et 2
	'p_logresa' => array('int', 0), // formulaires 1 et 2
	'p_resa' => array('int', 0), // formulaires 1 et 2
	'p_vacances' => array('int', 0),
	'p_feries' => array('int', 0),
	'p_horsreservation' => array('int', 0),
	'p_resasup' => array('int', 0),
	'p_uservisiteur' => array('int', 0),
	'p_userusager' => array('int', 0),
	'p_usergroupe' => array('int', 0),
	'p_usergroupeid' => array('int', 0), // groupe dont les membres sont supprimés
);
// récupération des valeurs des variables passées en paramètres
foreach($form_vars as $var => $params)
    $$var = SecuChaine::GetFormVarSecure($var, $params[0], $params[1]);

$msg = '';

/**
 * Supprime les comptes listés par la requête, sauf les administrateurs et l'utilisateur connecté
 */
function supprimer_comptes($sql, $types = NULL, $params = NULL)
{
	$res = grr_sql_query($sql, $types, $params);
	if (!$res)
		return;
	$logins = array();
	while ($row = mysqli_fetch_row($res))
		$logins[] = $row[0];
	mysqli_free_result($res);

	foreach ($logins as $login)
	{
		if (strcasecmp($login, getUserName()) === 0)
			continue;
		if (grr_sql_query1("SELECT statut FROM ".TABLE_PREFIX."_utilisateurs WHERE login=?", "s", [(string)$login]) == 'administrateur')
			continue;
		Adm_Suppression::Utilisateur($login);
	}
}

// Form 1 : suppression avant une date
if ($p_numform == 1)
{
	VerifyModeDemo();
	if (!SecuChaine::ValideDate($p_date, "d/m/Y"))
		$msg = get_vocab('admin_nettoyage_date_invalide');
	else
	{
		$dateObj = DateTime::createFromFormat('!d/m/Y', $p_date);
		$dateMax = $dateObj->format('Y-m-d');
		$tsMax = $dateObj->getTimestamp();

		if ($p_logconnexion == 1)
			grr_sql_command("DELETE FROM ".TABLE_PREFIX."_log WHERE START < ?", "s", [$dateMax]);

		if ($p_logmail == 1)
			grr_sql_command("DELETE FROM ".TABLE_PREFIX."_log_mail WHERE date < ?", "i", [$tsMax]);

		if ($p_logresa == 1)
			grr_sql_command("DELETE FROM ".TABLE_PREFIX."_log_resa WHERE date < ?", "i", [$tsMax]);

		if ($p_resa == 1)
		{
			grr_sql_command("DELETE FROM ".TABLE_PREFIX."_entry WHERE end_time < ?", "i", [$tsMax]);
			grr_sql_command("DELETE FROM ".TABLE_PREFIX."_repeat WHERE end_date < ?", "i", [$tsMax]);
			grr_sql_command("DELETE FROM ".TABLE_PREFIX."_entry_moderate WHERE end_time < ?", "i", [$tsMax]);
			grr_sql_command("DELETE FROM ".TABLE_PREFIX."_log_resa WHERE date < ?", "i", [$tsMax]);
		}
	}
	$d['enregistrement'] = ($msg == '') ? 1 : $msg;
}
// Form 2 : suppression complète par élément
elseif ($p_numform == 2)
{
	VerifyModeDemo();

	$tablesVidees = array(
		'p_logconnexion' => array('_log'),
		'p_logmail' => array('_log_mail'),
		'p_logresa' => array('_log_resa'),
		'p_vacances' => array('_calendrier_vacances'),
		'p_feries' => array('_calendrier_feries'),
		'p_horsreservation' => array('_calendar'),
		'p_resa' => array('_entry', '_repeat', '_entry_moderate', '_log_resa'),
	);
	foreach ($tablesVidees as $var => $tables)
		if ($$var == 1)
			foreach ($tables as $table)
				grr_sql_command("TRUNCATE TABLE ".TABLE_PREFIX.$table);

	if ($p_resasup == 1)
	{
		$res = grr_sql_query("SELECT id, repeat_id FROM ".TABLE_PREFIX."_entry WHERE supprimer = 1");
		if ($res)
		{
			$resas = mysqli_fetch_all($res, MYSQLI_NUM);
			mysqli_free_result($res);
			foreach ($resas as $row)
			{
				$id = (int)$row[0];
				grr_sql_command("DELETE FROM ".TABLE_PREFIX."_entry WHERE id = ?", "i", [(int)$id]);
				grr_sql_command("DELETE FROM ".TABLE_PREFIX."_entry_moderate WHERE id = ?", "i", [(int)$id]);
				grr_sql_command("DELETE FROM ".TABLE_PREFIX."_log_resa WHERE idresa = ?", "i", [(int)$id]);
				if ($row[1] != 0)
					grr_sql_command("DELETE FROM ".TABLE_PREFIX."_repeat WHERE id = ?", "i", [(int)$row[1]]);
			}
		}
	}

	if ($p_uservisiteur == 1)
		supprimer_comptes("SELECT login FROM ".TABLE_PREFIX."_utilisateurs WHERE statut = 'visiteur'");

	if ($p_userusager == 1)
		supprimer_comptes("SELECT login FROM ".TABLE_PREFIX."_utilisateurs WHERE statut = 'utilisateur'");

	if ($p_usergroupe == 1 && $p_usergroupeid > 0)
		supprimer_comptes("SELECT login FROM ".TABLE_PREFIX."_utilisateurs_groupes WHERE idgroupes = ?", "i", [$p_usergroupeid]);

	$d['enregistrement'] = 1;
}

// Action : valider toutes les réservations en attente de modération
if ($p_numaction == 1)
{
	VerifyModeDemo();
	grr_sql_command("UPDATE ".TABLE_PREFIX."_entry SET moderate = 2 WHERE moderate = 1");
	$d['enregistrement'] = 1;
}

// Nombre d'enregistrements par table
$listeTables = array();
foreach ($gm_liste_tables as $table)
	$listeTables[] = array($table_prefix.$table, grr_sql_query1("SELECT count(*) AS Nb FROM ".$table_prefix.$table));

// Liste des groupes
$listeGroupes = array();
$res = grr_sql_query("SELECT idgroupes, nom FROM ".TABLE_PREFIX."_groupes ORDER BY nom");
if ($res)
{
	while ($row = mysqli_fetch_row($res))
		$listeGroupes[] = array('idgroupe' => $row[0], 'nom' => $row[1]);
	mysqli_free_result($res);
}

$d['dbSys'] = $gc_dbsys;
$d['restaureBBD'] = $gc_restaureBBD;

echo $twig->render($page.'.twig', array('liensMenu' => $menuAdminT, 'liensMenuN2' => $menuAdminTN2, 'd' => $d, 'trad' => $trad, 'settings' => $AllSettings, 'listeTables' => $listeTables, 'listeGroupes' => $listeGroupes));

?>
