<?php
/**
 * admin_config_sso.php
 * Interface permettant l'activation de la prise en compte d'un environnement SSO
 * Ce script fait partie de l'application GRR
 * Dernière modification : $Date: 2026-12-12 20:00$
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

$grr_script_name = "admin_config_sso.php";

if ((isset($gc_sso_restrictions)) && ($gc_sso_restrictions == true))
{
	showAccessDenied($back);
	exit();
}
SecuAccess::CheckAccess(6, $back);

// les variables attendues et leur type
$form_vars = array(
	'p_valid' => array('int', 0), // 1 : enregistrement
	'p_sso_statut' => array('alphanumeric', 'no_sso'), // environnement SSO et statut par défaut des utilisateurs importés
	// Serveur CAS
	'p_cas_serveur' => array('string', ''),
	'p_cas_port' => array('port', ''),
	'p_cas_racine' => array('string', ''),
	'p_cas_proxy_server' => array('string', ''),
	'p_cas_proxy_port' => array('port', ''),
	'p_cas_version' => array('alphanumeric', 'CAS_VERSION_2_0'),
	'p_sso_redirection_accueil_grr' => array('int', 0), // CAS uniquement
	'p_sso_active_correspondance_profil_statut' => array('int', 0), // CAS uniquement
	// Attributs CAS
	'p_cas_nom' => array('string', ''),
	'p_cas_prenom' => array('string', ''),
	'p_cas_language' => array('string', ''),
	'p_cas_code_fonction' => array('string', ''),
	'p_cas_libelle_fonction' => array('string', ''),
	'p_cas_mail' => array('string', ''),
	// Autres paramètres (affichés si un SSO est actif)
	'p_autres_parametres' => array('int', 0), // 1 : le bloc « autres paramètres » était affiché
	'p_cacher_lien_deconnecter' => array('int', 0),
	'p_sso_IsNotAllowedModify' => array('int', 0),
	'p_Url_portail_sso' => array('', ''), // URL : non échappée (les & doivent être conservés)
	// SSO HTTP
	'p_http_champ_nom' => array('string', ''),
	'p_http_champ_prenom' => array('string', ''),
	'p_http_champ_email' => array('string', ''),
	'p_http_sso_domain' => array('string', ''),
	'p_http_sso_statut_domain' => array('alphanumeric', ''),
);
// récupération des valeurs des variables passées en paramètres
foreach($form_vars as $var => $params)
    $$var = SecuChaine::GetFormVarSecure($var, $params[0], $params[1]);


$trad['TitrePage']     = get_vocab('admin_menu_connexion_externe');
$trad['SousTitrePage'] = get_vocab('admin_titre_config_sso');

// Valeurs proposées par le formulaire
$statutsSso = array('cas_visiteur', 'cas_utilisateur', 'lemon_visiteur', 'lemon_utilisateur', 'lasso_visiteur', 'lasso_utilisateur', 'http_visiteur', 'http_utilisateur');
$versionsCas = array('CAS_VERSION_1_0', 'CAS_VERSION_2_0', 'CAS_VERSION_3_0', 'SAML_VERSION_1_1');

/** Enregistrement **/
if ($p_valid == 1)
{
	VerifyModeDemo();
	$settings_results = array();

	// Environnement SSO
	if (in_array($p_sso_statut, $statutsSso, true))
		$settings_results[] = Settings::set2("sso_statut", $p_sso_statut);
	else
	{
		$p_sso_statut = '';
		Settings::delette("sso_statut");
		$settings_results[] = array(1, '');
	}
	$ssoCas = in_array($p_sso_statut, array('cas_visiteur', 'cas_utilisateur'), true);

	// Serveur CAS
	if (!in_array($p_cas_version, $versionsCas, true))
		$p_cas_version = 'CAS_VERSION_2_0';

	$settings_results[] = Settings::set2("cas_serveur", $p_cas_serveur);
	$settings_results[] = Settings::set2("cas_port", ($p_cas_port === '') ? '' : SecuChaine::ValideNetworkPort($p_cas_port));
	$settings_results[] = Settings::set2("cas_racine", $p_cas_racine);
	$settings_results[] = Settings::set2("cas_proxy_server", $p_cas_proxy_server);
	$settings_results[] = Settings::set2("cas_proxy_port", ($p_cas_proxy_port === '') ? '' : SecuChaine::ValideNetworkPort($p_cas_proxy_port));
	$settings_results[] = Settings::set2("cas_version", $p_cas_version);
	$settings_results[] = Settings::set2("sso_redirection_accueil_grr", ($ssoCas && $p_sso_redirection_accueil_grr == 1) ? 1 : 0);
	$settings_results[] = Settings::set2("sso_ac_corr_profil_statut", ($ssoCas && $p_sso_active_correspondance_profil_statut == 1) ? 1 : 0);

	// Attributs CAS
	$settings_results[] = Settings::set2("cas_nom", $p_cas_nom);
	$settings_results[] = Settings::set2("cas_prenom", $p_cas_prenom);
	$settings_results[] = Settings::set2("cas_language", $p_cas_language);
	$settings_results[] = Settings::set2("cas_code_fonction", $p_cas_code_fonction);
	$settings_results[] = Settings::set2("cas_libelle_fonction", $p_cas_libelle_fonction);
	$settings_results[] = Settings::set2("cas_mail", $p_cas_mail);

	// Autres paramètres : uniquement s'ils étaient affichés, pour ne pas les remettre à zéro
	if ($p_autres_parametres == 1)
	{
		$settings_results[] = Settings::set2("cacher_lien_deconnecter", ($p_cacher_lien_deconnecter == 1) ? 1 : 0);
		$settings_results[] = Settings::set2("sso_IsNotAllowedModify", ($p_sso_IsNotAllowedModify == 1) ? 'y' : 'n'); // lu « y » par SecuAccess
		$settings_results[] = Settings::set2("Url_portail_sso", trim((string)$p_Url_portail_sso));
	}

	// SSO HTTP
	$settings_results[] = Settings::set2("http_champ_nom", $p_http_champ_nom);
	$settings_results[] = Settings::set2("http_champ_prenom", $p_http_champ_prenom);
	$settings_results[] = Settings::set2("http_champ_email", $p_http_champ_email);
	$settings_results[] = Settings::set2("http_sso_domain", $p_http_sso_domain);
	if ($p_http_sso_domain == '')
		$p_http_sso_statut_domain = '';
	elseif (!in_array($p_http_sso_statut_domain, array('visiteur', 'utilisateur'), true))
		$p_http_sso_statut_domain = 'visiteur';
	$settings_results[] = Settings::set2("http_sso_statut_domain", $p_http_sso_statut_domain);

	$d['settings_results'] = $settings_results;
}

$AllSettings = Settings::getAll();

echo $twig->render('admin_config_sso.twig', array('liensMenu' => $menuAdminT, 'liensMenuN2' => $menuAdminTN2, 'd' => $d, 'trad' => $trad, 'settings' => $AllSettings));
?>
