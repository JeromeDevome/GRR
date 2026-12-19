<?php
/**
 * admin_config_imap.php
 * Interface permettant l'activation de la configuration de l'authentification pop/imap  
 * Ce script fait partie de l'application GRR
 * Dernière modification : $Date: 2026-12-12 21:00$
 * @author    Laurent Delineau & JeromeB & Gilles Martin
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

$grr_script_name = "admin_config_imap.php";

if ((isset($gc_imap_restrictions)) && ($gc_imap_restrictions == true))
{
	showAccessDenied($back);
	exit();
}
SecuAccess::CheckAccess(6, $back);

// les variables attendues : array(type, valeur par défaut)
// null : paramètre absent, le réglage n'est pas modifié
$form_vars = array(
	'p_action'        => array('int', 0),          // 1 : enregistrement, 2 : test de connexion
	'p_imap_statut'   => array('alphanumeric', 'no_imap'), // visiteur, utilisateur ou no_imap
	'p_imap_domaine'  => array('string', null),
	'p_imap_adresse'  => array('string', null),   // filtré ci-dessous
	'p_imap_port'     => array('port', 993),      // 1 à 65535, sinon null
	'p_imap_type'     => array('string', null),   // valeurs contrôlées ci-dessous
	'p_imap_ssl'      => array('string', null),
	'p_imap_cert'     => array('string', null),
	'p_imap_tls'      => array('string', null),
	'p_imap_login'    => array('string', '')
);
foreach ($form_vars as $var => $params)
	$$var = SecuChaine::GetFormVarSecure($var, $params[0], $params[1]);
$p_action = (int) $p_action;

$trad['TitrePage']     = get_vocab('admin_menu_connexion_externe');
$trad['SousTitrePage'] = get_vocab('admin_titre_config_imap');
$p_imap_login = trim((string) $p_imap_login);
// Mot de passe de test lu brut (non encodé par CleanInput : il est envoyé tel quel au serveur IMAP), jamais enregistré ni réaffiché
$p_imap_password = (isset($_POST['p_imap_password']) && is_string($_POST['p_imap_password'])) ? $_POST['p_imap_password'] : '';

// Valeurs admises des listes
$valeurs_admises = array(
	'imap_statut' => array('visiteur', 'utilisateur', 'no_imap'),
	'imap_type'   => array('/imap', '/pop3'),
	'imap_ssl'    => array('', '/ssl'),
	'imap_cert'   => array('', '/novalidate-cert', '/validate-cert'),
	'imap_tls'    => array('', '/tls', '/notls')
);

$d['imapDisponible'] = function_exists('imap_open');

if ($p_action == 1 && $_SERVER['REQUEST_METHOD'] === 'POST')
{
	VerifyModeDemo();

	// nom d'hôte ou adresse IP : pas de caractère qui modifierait la chaîne de connexion {adresse:port/options}
	if ($p_imap_adresse !== null)
		$p_imap_adresse = preg_replace('/[^A-Za-z0-9.\-\[\]:]/', '', $p_imap_adresse);

	$settings_results = array();

	$valeurs = array(
		'imap_statut'  => $p_imap_statut,
		'imap_domaine' => $p_imap_domaine,
		'imap_adresse' => $p_imap_adresse,
		'imap_port'    => $p_imap_port,
		'imap_type'    => $p_imap_type,
		'imap_ssl'     => $p_imap_ssl,
		'imap_cert'    => $p_imap_cert,
		'imap_tls'     => $p_imap_tls
	);
	foreach ($valeurs as $nom => $valeur)
	{
		// paramètre absent ou valeur non admise : le réglage actuel est conservé
		if ($valeur === null)
			continue;
		if (isset($valeurs_admises[$nom]) && !in_array((string) $valeur, $valeurs_admises[$nom], true))
			continue;
		$settings_results[] = Settings::set2($nom, $valeur);
	}
	$d['settings_results'] = $settings_results;
}

$AllSettings = Settings::getAll();

// Le test n'est possible que si l'authentification est configurée
$d['testPossible'] = $d['imapDisponible'] && Settings::get("imap_statut") != '' && Settings::get("imap_adresse") != '' && Settings::get("imap_port") != '';

if ($p_action == 2 && $_SERVER['REQUEST_METHOD'] === 'POST' && $d['testPossible'])
{
	$connexion = grr_connect_imap(Settings::get("imap_adresse"), Settings::get("imap_port"), $p_imap_login, $p_imap_password, Settings::get("imap_type"), Settings::get("imap_ssl"), Settings::get("imap_cert"), Settings::get("imap_tls"));

	$d['test'] = array(
		'reussi'  => (bool) $connexion,
		// chaîne de connexion sans l'identifiant ni le mot de passe
		'chaine'  => '{'.Settings::get("imap_adresse").':'.Settings::get("imap_port").Settings::get("imap_type").Settings::get("imap_ssl").Settings::get("imap_cert").Settings::get("imap_tls").'}',
		'erreurs' => array(),
		'alertes' => array()
	);
	if ($connexion)
		@imap_close($connexion);
	else
	{
		$erreurs = imap_errors();
		$alertes = imap_alerts();
		$d['test']['erreurs'] = is_array($erreurs) ? $erreurs : array();
		$d['test']['alertes'] = is_array($alertes) ? $alertes : array();
	}
	$d['loginTest'] = $p_imap_login;
}

echo $twig->render('admin_config_imap.twig', array('liensMenu' => $menuAdminT, 'liensMenuN2' => $menuAdminTN2, 'd' => $d, 'trad' => $trad, 'settings' => $AllSettings));
?>
