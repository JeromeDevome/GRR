<?php
/**
 * admin_config_ldap.php
 * Interface permettant la configuration de l'accès à un annuaire LDAP
 * Ce script fait partie de l'application GRR
 * Dernière modification : $Date: 2026-12-12 21:30$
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

$grr_script_name = "admin_config_ldap.php";

if ((isset($gc_ldap_restrictions)) && ($gc_ldap_restrictions == true))
{
	showAccessDenied($back);
	exit();
}
SecuAccess::CheckAccess(6, $back);

$fichierConfig = "../personnalisation/config_ldap.inc.php";

// Fonction de validation des filtres LDAP
function validateLdapFilter($filter) {
	if (empty($filter))
		return '';
	// Vérifie les parenthèses ; le filtre est stocké brut, l'échappement se fait dans ldap_search()
	if (substr_count($filter, '(') !== substr_count($filter, ')'))
		return '';
	return $filter;
}

// Fonction de validation d'une adresse LDAP (ldap:// ou ldaps://)
function validateLdapAddress($address) {
	if (empty($address))
		return '';
	if (preg_match('/^ldaps?:\/\/[a-zA-Z0-9\.\-:]+$/', $address))
		return $address;
	return '';
}

// Fonction de validation d'un DN LDAP (composants clé=valeur séparés par des virgules)
// Les DN ne sont pas échappés : ldap_escape() avec LDAP_ESCAPE_DN rendrait le DN invalide.
function validateLdapDn($dn) {
	if (empty($dn))
		return '';
	if (preg_match('/^([a-zA-Z0-9]+=[^,]*)(,[a-zA-Z0-9]+=[^,]*)*$/', trim($dn)))
		return trim($dn);
	return '';
}

// Nom d'attribut LDAP ; plusieurs attributs peuvent être séparés par | pour la recherche
function nettoyerAttributLdap($attribut, $plusieurs = false) {
	return preg_replace($plusieurs ? '/[^a-zA-Z0-9_\-|]/' : '/[^a-zA-Z0-9_\-]/', '', trim((string) $attribut));
}

// Lecture du fichier de configuration actuel
function lireConfigLdap($fichier) {
	$config = array('adresse' => '', 'port' => '', 'login' => '', 'pwd' => '', 'base' => '', 'filter' => '', 'tls' => false,
		'group_member_attr' => '', 'group_base' => '', 'group_filter' => '', 'group_user_field' => '');
	if (!@file_exists($fichier))
		return null;
	include($fichier);
	$correspondance = array('adresse' => 'ldap_adresse', 'port' => 'ldap_port', 'login' => 'ldap_login', 'pwd' => 'ldap_pwd', 'base' => 'ldap_base', 'filter' => 'ldap_filter', 'tls' => 'use_tls',
		'group_member_attr' => 'ldap_group_member_attr', 'group_base' => 'ldap_group_base', 'group_filter' => 'ldap_group_filter', 'group_user_field' => 'ldap_group_user_field');
	foreach ($correspondance as $cle => $variable)
		if (isset($$variable))
			$config[$cle] = $$variable;
	$config['tls'] = (bool) $config['tls'];
	// Mot de passe éventuellement chiffré (SecuCrypto) : en clair en mémoire, vide s'il est illisible
	$pwd = SecuCrypto::Dechiffre($config['pwd']);
	$config['pwdIllisible'] = ($pwd === false);
	$config['pwd'] = ($pwd === false) ? '' : $pwd;
	return $config;
}

// Message d'erreur de grr_connect_ldap() (mode « error_x »)
function messageConnexionLdap($code) {
	$messages = array('error_1' => 'LDAPV3impossible', 'error_2' => 'admin_config_ldap_erreur_tls', 'error_3' => 'admin_config_ldap_erreur_identification', 'error_4' => 'admin_config_ldap_erreur_connexion');
	return get_vocab(isset($messages[$code]) ? $messages[$code] : 'admin_config_ldap_erreur_connexion');
}

// Message d'erreur de grr_ldap_search_user() ; null si la recherche a abouti
function messageRechercheLdap($resultat, $filtre) {
	if ($resultat === 'error_2')
		return get_vocab($filtre == '' ? 'admin_config_ldap_chemin_vide' : 'admin_config_ldap_chemin_filtre_vide');
	// error_3 (plusieurs entrées) est accepté
	if ($resultat === 'error_1' || $resultat === false || $resultat === '')
		return get_vocab($filtre == '' ? 'admin_config_ldap_chemin_invalide' : 'admin_config_ldap_chemin_filtre_invalide');
	return null;
}

// les variables attendues : array(type, valeur par défaut)
// null : paramètre absent, le réglage n'est pas modifié
$form_vars = array(
	'p_etape'                       => array('int', 0),  // 0 : réglages, 1 : connexion, 2 : chemin, 3 : enregistrement du fichier
	'p_action'                      => array('int', 0),  // étape 0 : 1 statut, 2 statut et réglages
	'p_retour'                      => array('int', 0),  // étape 1 : 1 = reprendre les valeurs saisies
	'p_ldap_statut'                 => array('alphanumeric', null), // visiteur, utilisateur ou no_ldap
	'p_ConvertLdapUtf8toIso'        => array('int', 0),
	'p_ActiveModeDiagnostic'        => array('int', 0),
	'p_ldap_champ_recherche'        => array('string', null),
	'p_ldap_champ_nom'              => array('string', null),
	'p_ldap_champ_prenom'           => array('string', null),
	'p_ldap_champ_email'            => array('string', null),
	'p_se3_liste_groupes_autorises' => array('string', null),
	'p_adresse'                     => array('string', ''),
	'p_port'                        => array('port', ''),
	'p_login_ldap'                  => array('string', ''),
	'p_pwd_ldap_suppr'              => array('int', 0),        // 1 : supprimer le mot de passe enregistré
	'p_use_tls'                     => array('int', 0),
	'p_base_ldap'                   => array('string', ''),    // chemin choisi ; vide = chemin saisi
	'p_base_ldap_autre'             => array('string', ''),
	'p_ldap_filter'                 => array('string', '')
);
foreach ($form_vars as $var => $params)
	$$var = SecuChaine::GetFormVarSecure($var, $params[0], $params[1]);
// Mot de passe lu brut (non encodé par CleanInput : il est renvoyé tel quel à l'annuaire), jamais renvoyé dans la page
$p_pwd_ldap = (isset($_POST['p_pwd_ldap']) && is_string($_POST['p_pwd_ldap'])) ? $_POST['p_pwd_ldap'] : '';
foreach (array('p_etape', 'p_action', 'p_retour', 'p_ConvertLdapUtf8toIso', 'p_ActiveModeDiagnostic', 'p_use_tls') as $var)
	$$var = (int) $$var;
if ($_SERVER['REQUEST_METHOD'] !== 'POST')
	$p_etape = 0;

$trad['TitrePage']     = get_vocab('admin_menu_connexion_externe');
$trad['SousTitrePage'] = get_vocab('admin_titre_config_ldap');
$d['etape'] = $p_etape;
$d['ldapDisponible'] = function_exists('ldap_connect');
Settings::chiffrerSecrets();	// mot de passe encore en clair dans config_ldap.inc.php : chiffré si la clé est valide
$configActuelle = lireConfigLdap($fichierConfig);

// Étape 0 : enregistrement des réglages
if ($p_etape == 0 && $p_action > 0 && $_SERVER['REQUEST_METHOD'] === 'POST')
{
	VerifyModeDemo();
	$settings_results = array();

	if ($p_ldap_statut === 'no_ldap')
		Settings::delette('ldap_statut');
	elseif (in_array($p_ldap_statut, array('visiteur', 'utilisateur'), true))
		$settings_results[] = Settings::set2('ldap_statut', $p_ldap_statut);

	if ($p_action == 2)
	{
		$settings_results[] = Settings::set2('ConvertLdapUtf8toIso', $p_ConvertLdapUtf8toIso ? 1 : 0);
		$settings_results[] = Settings::set2('ActiveModeDiagnostic', $p_ActiveModeDiagnostic ? 1 : 0);
		// attribut vide : valeur par défaut
		$attributs = array(
			'ldap_champ_recherche' => array($p_ldap_champ_recherche, 'uid', true),
			'ldap_champ_nom'       => array($p_ldap_champ_nom, 'sn', false),
			'ldap_champ_prenom'    => array($p_ldap_champ_prenom, 'givenname', false),
			'ldap_champ_email'     => array($p_ldap_champ_email, 'mail', false)
		);
		foreach ($attributs as $nom => $attribut)
		{
			if ($attribut[0] === null)
				continue;
			$valeur = nettoyerAttributLdap($attribut[0], $attribut[2]);
			$settings_results[] = Settings::set2($nom, $valeur !== '' ? $valeur : $attribut[1]);
		}
		if ($p_se3_liste_groupes_autorises !== null)
			$settings_results[] = Settings::set2('se3_liste_groupes_autorises', trim($p_se3_liste_groupes_autorises));
	}
	$d['settings_results'] = $settings_results;
}

$AllSettings = Settings::getAll();

if ($p_etape == 3)
{
	// Étape 3 : écriture du fichier de configuration
	$connexion = isset($_SESSION['grr_ldap_assistant']['connexion']) ? $_SESSION['grr_ldap_assistant']['connexion'] : null;
	$d['erreurs'] = array();
	$d['avertissements'] = array();

	if ($connexion === null)
		$d['erreurs'][] = get_vocab('admin_config_ldap_session_expiree');
	else
	{
		$base = validateLdapDn($p_base_ldap);
		if ($base === '')
			$base = validateLdapDn($p_base_ldap_autre);
		$filtre = validateLdapFilter(trim((string) $p_ldap_filter));

		// Vérification du chemin : un avertissement n'empêche pas l'enregistrement
		$ds = grr_connect_ldap($connexion['adresse'], $connexion['port'], $connexion['login'], $connexion['pwd'], $connexion['tls'], 'y');
		if (is_string($ds) || !$ds)
			$d['avertissements'][] = messageConnexionLdap($ds);
		elseif (($message = messageRechercheLdap(grr_ldap_search_user($ds, $base, "objectClass", "*", $filtre, "y"), $filtre)) !== null)
			$d['avertissements'][] = $message;

		// Les paramètres de groupes (SE3) ne sont pas saisis ici : on conserve ceux du fichier actuel
		$groupes = ($configActuelle !== null) ? $configActuelle : array('group_member_attr' => '', 'group_base' => '', 'group_filter' => '', 'group_user_field' => '');

		$conn = "<"."?php\n";
		$conn .= "# Fichier de configuration LDAP généré automatiquement\n";
		$conn .= "# l'adresse de l'annuaire LDAP. Si c'est le même que celui qui heberge les scripts, mettre \"ldap://localhost\"\n";
		$conn .= "\$ldap_adresse = ".var_export($connexion['adresse'], true).";\n";
		$conn .= "# le port utilisé\n";
		$conn .= "\$ldap_port = ".var_export($connexion['port'], true).";\n";
		$conn .= "# l'identifiant et le mot de passe dans le cas d'un accès non anonyme\n";
		$conn .= "\$ldap_login = ".var_export($connexion['login'], true).";\n";
		$conn .= "# mot de passe chiffré avec la clé \$gx_cleSecrete de connect.inc.php (en clair si elle n'est pas définie)\n";
		$conn .= "\$ldap_pwd = ".var_export(SecuCrypto::Chiffre($connexion['pwd']), true).";\n";
		$conn .= "# le chemin d'accès dans l'annuaire\n";
		$conn .= "\$ldap_base = ".var_export($base, true).";\n";
		$conn .= "# filtre LDAP supplémentaire (facultatif)\n";
		$conn .= "\$ldap_filter = ".var_export($filtre, true).";\n";
		$conn .= "# utiliser TLS\n";
		$conn .= "\$use_tls = ".($connexion['tls'] ? 'TRUE' : 'FALSE').";\n";
		$conn .= "# Attention : si vous configurez manuellement ce fichier (sans passer par la configuration en ligne)\n";
		$conn .= "# vous devez tout de même activer LDAP en choisissant le \"statut par défaut des utilisateurs importés\"\n";
		$conn .= "# sur la page : configuration -> Configuration LDAP.\n";
		$conn .= "\n#SE3 variables\n";
		$conn .= "\$ldap_group_member_attr = ".var_export((string) $groupes['group_member_attr'], true).";\n";
		$conn .= "\$ldap_group_base = ".var_export((string) $groupes['group_base'], true).";\n";
		$conn .= "\$ldap_group_filter = ".var_export((string) $groupes['group_filter'], true).";\n";
		$conn .= "\$ldap_group_user_field = ".var_export((string) $groupes['group_user_field'], true).";\n";
		$conn .= "?".">";

		VerifyModeDemo();
		if (@file_exists($fichierConfig) && !@unlink($fichierConfig))
			$d['erreurs'][] = str_replace('%s', $fichierConfig, get_vocab('admin_config_ldap_fichier_suppression'));
		elseif (($fic = @fopen($fichierConfig, "wb")) === false)
			$d['erreurs'][] = str_replace('%s', $fichierConfig, get_vocab('admin_config_ldap_fichier_creation'));
		else
		{
			$ecrit = @fwrite($fic, $conn);
			if (!@fclose($fic) || $ecrit === false)
				$d['erreurs'][] = str_replace('%s', $fichierConfig, get_vocab('admin_config_ldap_fichier_ecriture'));
		}
		if (empty($d['erreurs']))
		{
			$d['fichierEnregistre'] = $fichierConfig;
			unset($_SESSION['grr_ldap_assistant']);
		}
	}
	echo $twig->render('admin_config_ldap3.twig', array('liensMenu' => $menuAdminT, 'liensMenuN2' => $menuAdminTN2, 'd' => $d, 'trad' => $trad, 'settings' => $AllSettings));
}
elseif ($p_etape == 2)
{
	// Étape 2 : test de la connexion et choix du chemin
	$adresse = validateLdapAddress(trim((string) $p_adresse));
	$login = trim((string) $p_login_ldap);
	$pwd = (string) $p_pwd_ldap;
	// mot de passe laissé vide : on garde celui déjà saisi dans l'assistant, ou celui du fichier, si l'identifiant n'a pas changé
	$precedent = isset($_SESSION['grr_ldap_assistant']['connexion']) ? $_SESSION['grr_ldap_assistant']['connexion'] : null;
	if ($pwd === '' && $p_pwd_ldap_suppr == 1)
		$pwd = '';	// suppression demandée : connexion sans mot de passe
	elseif ($pwd === '' && $login !== '' && $precedent !== null && $login === $precedent['login'] && $precedent['pwd'] !== '')
		$pwd = $precedent['pwd'];
	elseif ($pwd === '' && $login !== '' && $configActuelle !== null && $login === (string) $configActuelle['login'])
		$pwd = (string) $configActuelle['pwd'];

	$connexion = array('adresse' => $adresse, 'port' => ($p_port === null) ? '' : (string) $p_port, 'login' => $login, 'pwd' => $pwd, 'tls' => ($p_use_tls == 1));
	$_SESSION['grr_ldap_assistant'] = array('connexion' => $connexion);
	$d['connexion'] = array('adresse' => $connexion['adresse'], 'port' => $connexion['port'], 'login' => $connexion['login'], 'tls' => $connexion['tls']);

	if ($adresse === '')
		$d['erreurConnexion'] = get_vocab('admin_config_ldap_adresse_invalide');
	else
	{
		$ds = grr_connect_ldap($adresse, $connexion['port'], $login, $pwd, $connexion['tls'], 'y');
		if (is_string($ds) || !$ds)
			$d['erreurConnexion'] = messageConnexionLdap($ds);
		else
		{
			// Chemins proposés par l'annuaire (namingContexts)
			$d['chemins'] = array();
			$result = @ldap_read($ds, "", "objectclass=*", array("namingContexts"));
			$info = $result ? @ldap_get_entries($ds, $result) : false;
			if (is_array($info))
				for ($i = 0; $i < $info["count"]; $i++)
					$d['chemins'][] = $info[$i]["dn"];
			if (isset($info[0]['namingcontexts']['count']))
				for ($i = 0; $i < $info[0]['namingcontexts']['count']; $i++)
					if (!in_array($info[0]['namingcontexts'][$i], $d['chemins'], true))
						$d['chemins'][] = $info[0]['namingcontexts'][$i];
			$d['chemins'] = array_values(array_filter($d['chemins'], function ($chemin) { return $chemin !== ''; }));
			$d['cheminActuel'] = ($configActuelle !== null) ? $configActuelle['base'] : '';
			$d['filtreActuel'] = ($configActuelle !== null) ? $configActuelle['filter'] : '';
		}
	}
	echo $twig->render('admin_config_ldap2.twig', array('liensMenu' => $menuAdminT, 'liensMenuN2' => $menuAdminTN2, 'd' => $d, 'trad' => $trad, 'settings' => $AllSettings));
}
elseif ($p_etape == 1)
{
	// Étape 1 : informations de connexion, reprises de la saisie précédente ou du fichier actuel
	if ($p_retour == 1 && isset($_SESSION['grr_ldap_assistant']['connexion']))
		$source = $_SESSION['grr_ldap_assistant']['connexion'];
	elseif ($configActuelle !== null)
		$source = $configActuelle;
	else
		$source = array();

	$d['connexion'] = array(
		'adresse'    => (isset($source['adresse']) && $source['adresse'] != '') ? $source['adresse'] : 'ldap://localhost',
		'port'       => (isset($source['port']) && $source['port'] != '') ? $source['port'] : 389,
		'login'      => isset($source['login']) ? $source['login'] : '',
		'tls'        => !empty($source['tls']),
		// le mot de passe n'est jamais renvoyé : on indique seulement qu'il existe
		'pwdExistant' => ((isset($source['pwd']) && $source['pwd'] !== '') || ($configActuelle !== null && $configActuelle['pwd'] !== ''))
	);
	echo $twig->render('admin_config_ldap1.twig', array('liensMenu' => $menuAdminT, 'liensMenuN2' => $menuAdminTN2, 'd' => $d, 'trad' => $trad, 'settings' => $AllSettings));
}
else
{
	// Étape 0 : réglages, état de la configuration et test de connexion
	unset($_SESSION['grr_ldap_assistant']);

	if ($d['ldapDisponible'] && $configActuelle !== null)
	{
		$d['config'] = array(
			'adresse' => $configActuelle['adresse'],
			'port'    => $configActuelle['port'],
			'base'    => $configActuelle['base'],
			'filter'  => $configActuelle['filter'],
			'login'   => $configActuelle['login'],
			'pwdMasque' => ($configActuelle['pwd'] !== '') ? '********' : '',	// longueur non révélée
			'tls'     => $configActuelle['tls']
		);
		$d['tests'] = array();
		if ($configActuelle['adresse'] != '' && $configActuelle['port'] != '')
		{
			$ds = grr_connect_ldap($configActuelle['adresse'], $configActuelle['port'], $configActuelle['login'], $configActuelle['pwd'], $configActuelle['tls'], 'y');
			if (is_string($ds) || !$ds)
				$d['tests'][] = array('ok' => false, 'titre' => get_vocab('admin_config_ldap_test_connexion'), 'message' => messageConnexionLdap($ds));
			else
			{
				$d['tests'][] = array('ok' => true, 'titre' => get_vocab('admin_config_ldap_test_connexion'), 'message' => '');
				$message = messageRechercheLdap(grr_ldap_search_user($ds, $configActuelle['base'], "objectClass", "*", $configActuelle['filter'], "y"), $configActuelle['filter']);
				$d['tests'][] = array('ok' => ($message === null), 'titre' => get_vocab('admin_config_ldap_test_chemin'), 'message' => (string) $message);
				$d['config']['cheminEchec'] = ($message !== null);
			}
		}
	}
	echo $twig->render('admin_config_ldap0.twig', array('liensMenu' => $menuAdminT, 'liensMenuN2' => $menuAdminTN2, 'd' => $d, 'trad' => $trad, 'settings' => $AllSettings));
}
?>
