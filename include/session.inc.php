<?php
/**
 * session.inc.php
 * Bibliothèque de fonctions gérant les sessions
 * Ce script fait partie de l'application GRR
 * Dernière modification : $Date: 2026-05-11 15:00$
 * @author    JeromeB & Laurent Delineau & Marc-Henri PAMISEUX & Yan Naessens & Daniel Antelme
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

use Devome\Grr\Service\DoubleAuth;

require_once("settings.class.php");
$settings = new Settings();
/**
 * Lit, en requête préparée, les données d'un utilisateur nécessaires à l'ouverture de session.
 *
 * @param string $login       Identifiant (valeur liée, jamais concaténée)
 * @param string $conditions  Conditions SQL supplémentaires : uniquement des constantes écrites dans ce fichier,
 *                            jamais une donnée venant de l'utilisateur
 * @return mysqli_result|false|0
 */
function grr_session_lire_utilisateur($login, $conditions = "source = 'ext' AND etat != 'inactif'")
{
	$sql = "SELECT upper(login) login, password, prenom, nom, statut, now() start, default_area, default_room, default_style, default_list_type, default_language, source, etat, default_site, changepwd
	FROM ".TABLE_PREFIX."_utilisateurs
	WHERE login = ? AND ".$conditions;
	return grr_sql_query($sql, "s", [(string)$login]);
}
/**
 * Insère un utilisateur authentifié par une source externe (SSO, LDAP, IMAP), en requête préparée.
 * default_style et default_language ne sont écrits que s'ils sont renseignés.
 *
 * @return int nombre de lignes insérées, -1 en cas d'erreur (comme grr_sql_command)
 */
function grr_session_inserer_utilisateur_ext($login, $nom, $prenom, $email, $statut, $default_style = '', $default_language = '')
{
	$sql = "INSERT INTO ".TABLE_PREFIX."_utilisateurs SET nom = ?, prenom = ?, login = ?, password = '', statut = ?, email = ?, etat = 'actif'";
	$types = "sssss";
	$params = [(string)$nom, (string)$prenom, (string)$login, (string)$statut, (string)$email];
	if ((string)$default_style !== '')
	{
		$sql .= ", default_style = ?";
		$types .= "s";
		$params[] = (string)$default_style;
	}
	if ((string)$default_language !== '')
	{
		$sql .= ", default_language = ?";
		$types .= "s";
		$params[] = (string)$default_language;
	}
	$sql .= ", source = 'ext'";
	return grr_sql_command($sql, $types, $params);
}
/**
 * Open a new session
 *
 * Check the provided login and password
 * Register data from the database to the session cookie
 * Log the session
 *
 * Returns 1 if login succeeded, >= 1 otherwise
 *
 * @param string _login
 * @param string _password
 * @return string
 */
/* Point d'accroche "hookAuthentification" pour les modules : appelé quand l'identifiant saisi n'existe pas dans la base locale,
 * avant LDAP et IMAP. Le module lit l'identifiant et le mot de passe saisis dans la variable globale
 * $hookAuthentification = array('login', 'password') et, s'il les accepte, place dans $CtnHook['hookAuthentification']
 * le login du compte GRR à ouvrir. Renvoie ce login, ou '' si aucun module ne l'accepte.
*/
function grr_authentification_module($login, $motDePasse)
{
	global $hookAuthentification;

	if ((string) $login === '' || (string) $motDePasse === '')
		return '';
	if (!class_exists('Hook'))
	{
		if (!is_file(__DIR__.'/hook.class.php'))
			return '';
		include_once __DIR__.'/hook.class.php';
	}
	$hookAuthentification = array('login' => (string) $login, 'password' => (string) $motDePasse);
	$compte = '';
	try {
		$resultat = Hook::Appel('hookAuthentification');
		if (is_string($resultat['hookAuthentification'] ?? null))
			$compte = trim($resultat['hookAuthentification']);
	} catch (Throwable $e) {
		error_log("GRR hookAuthentification : ".$e->getMessage()); // un module en erreur n'ouvre aucune session
		$compte = '';
	}
	$hookAuthentification = NULL; // le mot de passe ne reste pas en mémoire globale
	return $compte;
}
/* Blocage temporaire après plusieurs échecs de connexion, par couple adresse IP + identifiant (table _connexion_echec)
 * Un identifiant n'est bloqué que depuis l'adresse d'où viennent les échecs : un tiers ne peut pas bloquer l'utilisateur légitime.
 * Réglages dans Administration > Page de connexion : connexion_echecs_max (0 = pas de blocage) et connexion_duree_blocage (minutes).
*/
function grr_connexion_echecs_max()
{
	$valeur = Settings::get('connexion_echecs_max');
	return ($valeur === null || $valeur === '') ? 5 : max(0, (int) $valeur);
}
function grr_connexion_duree_blocage()
{
	$valeur = Settings::get('connexion_duree_blocage');
	return ($valeur === null || $valeur === '') ? 15 : max(1, (int) $valeur);
}
// Couple [adresse IP, identifiant normalisé] de la tentative en cours
function grr_connexion_couple($login)
{
	$ip = isset($_SERVER['REMOTE_ADDR']) ? substr((string) $_SERVER['REMOTE_ADDR'], 0, 45) : '';
	return [$ip, substr(strtoupper(trim((string) $login)), 0, 190)];
}
// true si ce couple adresse + identifiant est bloqué en ce moment
function grr_connexion_bloquee($login)
{
	if (grr_connexion_echecs_max() == 0)
		return false;
	[$ip, $login] = grr_connexion_couple($login);
	$bloque = grr_sql_query1("SELECT date_blocage FROM ".TABLE_PREFIX."_connexion_echec WHERE ip = ? AND login = ?", "ss", [$ip, $login]);
	return (int) $bloque > time();
}
// Échec d'identification : un échec de plus pour ce couple ; au seuil, il est bloqué et le compteur repart de zéro.
// Le compteur repart aussi de zéro quand le dernier échec date de plus de la durée de blocage.
function grr_connexion_echec($login)
{
	$max = grr_connexion_echecs_max();
	if ($max == 0)
		return;
	[$ip, $login] = grr_connexion_couple($login);
	$maintenant = time();
	$fenetre = grr_connexion_duree_blocage() * 60;
	grr_sql_command("DELETE FROM ".TABLE_PREFIX."_connexion_echec WHERE date_dernier < ? AND date_blocage < ?", "ii", [$maintenant - $fenetre, $maintenant]);
	grr_sql_command("INSERT INTO ".TABLE_PREFIX."_connexion_echec (ip, login, nb, date_dernier, date_blocage) VALUES (?, ?, 1, ?, 0)
		ON DUPLICATE KEY UPDATE nb = LEAST(nb + 1, 1000), date_dernier = VALUES(date_dernier)", "ssi", [$ip, $login, $maintenant]);
	$nb = (int) grr_sql_query1("SELECT nb FROM ".TABLE_PREFIX."_connexion_echec WHERE ip = ? AND login = ?", "ss", [$ip, $login]);
	if ($nb >= $max)
	{
		grr_sql_command("UPDATE ".TABLE_PREFIX."_connexion_echec SET nb = 0, date_blocage = ? WHERE ip = ? AND login = ?", "iss", [$maintenant + $fenetre, $ip, $login]);
		error_log(sprintf('GRR : identifiant « %s » bloqué %d minutes depuis l\'adresse %s après %d échecs de connexion', $login, grr_connexion_duree_blocage(), $ip, $nb));
	}
}
// Connexion réussie : on oublie les échecs de ce couple
function grr_connexion_reussie($login)
{
	[$ip, $login] = grr_connexion_couple($login);
	grr_sql_command("DELETE FROM ".TABLE_PREFIX."_connexion_echec WHERE ip = ? AND login = ?", "ss", [$ip, $login]);
}
// Mot de passe changé (par un administrateur ou par réinitialisation) : levée des blocages de cet identifiant, toutes adresses
function grr_connexion_debloquer($login)
{
	grr_sql_command("DELETE FROM ".TABLE_PREFIX."_connexion_echec WHERE login = ?", "s", [substr(strtoupper(trim((string) $login)), 0, 190)]);
}

/* Ouverture de session : vérifie d'abord le blocage par adresse IP + identifiant (connexion par identifiant et mot de passe
 * uniquement, pas en SSO), puis compte les échecs d'identification (2 : base locale, 4 : LDAP, 10 : IMAP).
 * Code renvoyé en plus de ceux de grr_opensession_verifier() : 15 = bloqué après trop d'échecs.
 * 16 : mot de passe correct, code de double authentification attendu pour le compte $GLOBALS['grr_double_auth_login'] ;
 * les échecs déjà comptés ne sont alors pas oubliés, ils le seront une fois le code vérifié.
*/
function grr_opensession($_login, $_password, $_user_ext_authentifie = '', $tab_login = array(), $tab_groups = array())
{
	if ($_user_ext_authentifie != '')
		return grr_opensession_verifier($_login, $_password, $_user_ext_authentifie, $tab_login, $tab_groups);
	if (grr_connexion_bloquee($_login))
		return "15";
	$resultat = (string) grr_opensession_verifier($_login, $_password, $_user_ext_authentifie, $tab_login, $tab_groups);
	if (in_array($resultat, ["2", "4", "10"], true))
		grr_connexion_echec($_login);
	elseif ($resultat === "1" || $resultat === "12")	// 12 : mot de passe correct, mais à changer
		grr_connexion_reussie($_login);
	return $resultat;
}

function grr_opensession_verifier($_login, $_password, $_user_ext_authentifie = '', $tab_login = array(), $tab_groups = array())
{
	global $gc_SessionName, $gc_SameSite;
	// Initialisation de $auth_ldap
	$auth_ldap = 'no';
	// Initialisation de $auth_imap
	$auth_imap = 'no';
	// Initialisation de $est_authentifie_sso
	$est_authentifie_sso = FALSE;
	if ($_user_ext_authentifie != '')
	{
		$est_authentifie_sso = TRUE;
		// Statut par défaut
		$_statut = "";
		$sso = Settings::get("sso_statut");
		if ($sso == "cas_visiteur")
			$_statut = "visiteur";
		// cette ligne n'est pas vraiment utile quand le statut est recalculé plus bas par effectuer_correspondance_profil_statut
		else if ($sso == "cas_utilisateur")
			$_statut = "utilisateur";
		// cette ligne n'est pas vraiment utile quand le statut est recalculé plus bas par effectuer_correspondance_profil_statut
		else if ($sso == "lemon_visiteur")
			$_statut = "visiteur";
		else if ($sso == "lemon_utilisateur")
			$_statut = "utilisateur";
		else if ($sso == "http_visiteur")
			$_statut = "visiteur";
		else if ($sso == "http_utilisateur")
			$_statut = "utilisateur";
		else if ($sso == "lasso_visiteur")
			$_statut = "visiteur";
		else if ($sso == "lasso_utilisateur")
			$_statut = "utilisateur";
		if ($_user_ext_authentifie != 'lasso')
			$res_user = grr_session_lire_utilisateur($_login, "password = '' AND etat != 'inactif'");
		else
			$res_user = grr_session_lire_utilisateur($_login, "etat != 'inactif'");
		$num_row = grr_sql_count($res_user);
		if ($num_row == 1)
		{
			// L'utilisateur est présent dans la base locale
			if ($_user_ext_authentifie == "cas")
			{
				if ((Settings::get("ldap_statut") != '') && (@function_exists("ldap_connect")) && (@file_exists("./personnalisation/config_ldap.inc.php"))) {
					$auth_ldap = 'yes';
				}
				$nom_user = $tab_login["user_nom"];
				$email_user = $tab_login["user_email"];
				$prenom_user = $tab_login["user_prenom"];
				if ($nom_user != '')
				{
					//  On détecte si Nom, Prénom ou Email ont changé,
					// Si c'est le cas, on met à jour les champs
					$req = grr_sql_query("SELECT nom, prenom, email FROM ".TABLE_PREFIX."_utilisateurs WHERE login = ?", "s", [(string)$_login]);
                    if (!$req)
                        fatal_error(0, "erreur de lecture dans la base de données".grr_sql_error());
					$res = mysqli_fetch_array($req);
					$nom_en_base = $res[0];
					$prenom_en_base = $res[1];
					$email_en_base = $res[2];
					if ((strcmp($nom_en_base, $nom_user) != 0) || (strcmp($prenom_en_base, $prenom_user) != 0) || (strcmp($email_en_base, $email_user) != 0))
					{
						// Si l'un des champs est différent, on met à jour les champs
						$sql = "UPDATE ".TABLE_PREFIX."_utilisateurs SET nom = ?, prenom = ?, email = ? WHERE login = ?";
						if (grr_sql_command($sql, "ssss", [(string)$nom_user, (string)$prenom_user, (string)$email_user, (string)$_login]) < 0)
							fatal_error(0, get_vocab("msg_login_created_error") . grr_sql_error());
						//Comme les données de la base on été changés, on doit remettre à jour la variable $row,
						//Pour que les données mises en sessions soient les bonnes
						//on récupère les données de l'utilisateur
						$res_user = grr_session_lire_utilisateur($_login);
						$num_row = grr_sql_count($res_user);
						if ($num_row != 1)
							return "2";
					}
				}
			}
		// on récupère les données de l'utilisateur dans $row
			$row = grr_sql_row_keyed($res_user,0);
		}
		else
		{
        // L'utilisateur n'est pas présent dans la base locale ou est inactif
        //  ou possède un mot de passe (utilisateur local GRR)
        // On teste si un utilisateur porte déjà le même login
            $test = grr_sql_query1("SELECT login FROM ".TABLE_PREFIX."_utilisateurs WHERE login = ?", "s", [(string)$_login]);
            if ($test != '-1')
                return "3";
            else
            {
            //Aucun utilisateur dans la base locale ne porte le même login. On peut continuer la procédure d'importation
                //1er cas : SSO lasso.
                if ($sso == "lasso_visiteur" or $sso == "lasso_utilisateur")
                {
                    if (!empty($tab_login))
                    {
                        $nom_user = $tab_login["nom"];
                        $email_user = $tab_login["email"];
                        $prenom_user = $tab_login["fullname"];
                    }
                
                }
				//2ème cas : LDAP avec SSO CAS ou avec SSO Lemonldap ou avec authentification Apache
				//on tente de récupérer des infos dans l'annuaire avant d'importer le profil dans GRR
				else if ((Settings::get("ldap_statut") != '') && (@function_exists("ldap_connect")) && (@file_exists("./personnalisation/config_ldap.inc.php")) && ($_user_ext_authentifie == 'cas' || $_user_ext_authentifie == 'apache'))
                {
                // On initialise au cas où on ne réussit pas à récupérer les infos dans l'annuaire.
                    $l_nom = $_login;
                    $l_email = '';
                    $l_prenom = '';
                    include "./personnalisation/config_ldap.inc.php";
                // Connexion à l'annuaire
                    $ds = grr_connect_ldap($ldap_adresse,$ldap_port,$ldap_login,$ldap_pwd,$use_tls);
                    $user_dn = grr_ldap_search_user($ds, $ldap_base,Settings::get("ldap_champ_recherche"), $_login, $ldap_filter, "no");
                // Test with login and password of the user
                    if (!$ds)
                        $ds = grr_connect_ldap($ldap_adresse,$ldap_port,$_login,$_password,$use_tls);
                    if ($ds)
                        $result = @ldap_read($ds, $user_dn, "objectClass=*", array(Settings::get("ldap_champ_nom"),Settings::get("ldap_champ_prenom"),Settings::get("ldap_champ_email")));
                    if ($result)
                    {
                    // Recuperer les donnees de l'utilisateur
                        $info = @ldap_get_entries($ds, $result);
                        if (is_array($info))
                        {
                            for ($i = 0; $i < $info["count"]; $i++)
                            {
                                $val = $info[$i];
                                if (is_array($val))
                                {
                                    if (isset($val[Settings::get("ldap_champ_nom")][0]))
                                        $l_nom = ucfirst($val[Settings::get("ldap_champ_nom")][0]);
                                    else
										$l_nom = "Nom à préciser";
                                    if (isset($val[Settings::get("ldap_champ_prenom")][0]))
                                        $l_prenom = ucfirst($val[Settings::get("ldap_champ_prenom")][0]);
                                    else
										$l_prenom = "Prénom à préciser";
                                    if (isset($val[Settings::get("ldap_champ_email")][0]))
                                        $l_email = $val[Settings::get("ldap_champ_email")][0];
                                    else
                                        $l_email='';
                                }
                            }
                        }
                   		// Convertir depuis UTF-8 (jeu de caracteres par defaut)
                        /*if ((function_exists("utf8_decode")) && (Settings::get("ConvertLdapUtf8toIso") == "y"))
                        {
                            $l_email = utf8_decode($l_email);
                            $l_nom = utf8_decode($l_nom);
                            $l_prenom = utf8_decode($l_prenom);
                        }*/
                        // conversion inutile, la base étant en utf8mb4
                    }
                    $nom_user = $l_nom;
                    $email_user = $l_email;
                    $prenom_user = $l_prenom;
                }
				//3ème cas : SSO CAS.
                else if ($_user_ext_authentifie == "cas" && !empty($tab_login))
                {
                    // Cas d'une authentification CAS
                    $nom_user = $tab_login["user_nom"];
                    $email_user = $tab_login["user_email"];
                    $prenom_user = $tab_login["user_prenom"];
                    $code_fonction_user = $tab_login["user_code_fonction"];
                    $libelle_fonction_user = $tab_login["user_libelle_fonction"];
                    $language_user = $tab_login["user_language"];
                    $default_style_user = $tab_login["user_default_style"];
                    if (Settings::get("sso_ac_corr_profil_statut")== 1)
                        $_statut = effectuer_correspondance_profil_statut($code_fonction_user, $libelle_fonction_user);
				}
                //CAS ou :
                //LDAP n'est pas configuré,
                //il peut s'agit d'une authentification "SSO CAS",  "SSO Lemonldap" mais ce n'est alors pas normal
                //ou bien il s'agit d'une authentification "HTTP"
                else
                {
                //definition du nom
                    $nom_user = "";
                    if (Settings::get("http_champ_nom") != "")
                    {
                        $_nom_user = Settings::get("http_champ_nom");
                        if (isset($_SERVER["$_nom_user"]))
                            $nom_user = $_SERVER["$_nom_user"];
                    }
                    if ($nom_user =="")
                        $nom_user = $_login;
                //definition email :
                    $email_user = "";
                    if (Settings::get("http_champ_email"))
                    {
                        $_email_user = Settings::get("http_champ_email");
                        if (isset($_SERVER["$_email_user"]))
                            $email_user = $_SERVER["$_email_user"];
                    //on verifie le statut si domain statut est actif :
                        if ($email_user != "")
                        {
                            if ((Settings::get("http_sso_domain")) && (Settings::get("http_sso_domain") != ""))
                            {
                            //explode du mail :
                                $domaine = explode("@",$email_user);
                                if (isset($domaine[1]))
                                {
                                    if ($domaine[1] == Settings::get("http_sso_domain"))
                                    {
                                        if (Settings::get("http_sso_statut_domain") != "")
                                            $_statut = Settings::get("http_sso_statut_domain");
                                    }
                                }
                            }
                        }
                    }
                //definition du prenom :
                    $prenom_user = "";
                    if (Settings::get("http_champ_prenom"))
                    {
                        $_prenom_user = Settings::get("http_champ_prenom");
                        if (isset($_SERVER["$_prenom_user"]))
                            $prenom_user = $_SERVER["$_prenom_user"];
                    }
                }
            // On insère le nouvel utilisateur
                $default_style_user = isset($default_style_user) ? $default_style_user : '';
                $language_user = isset($language_user) ? $language_user : '';
                if (grr_session_inserer_utilisateur_ext($_login, $nom_user, $prenom_user, $email_user, $_statut, $default_style_user, $language_user) < 0)
                    {
						fatal_error(0, get_vocab("msg_login_created_error") . grr_sql_error());
             	   return "2";
           		 }
				// on récupère les données de l'utilisateur
				$res_user = grr_session_lire_utilisateur($_login);
				$num_row = grr_sql_count($res_user);
				if ($num_row == 1)
					$row = grr_sql_row_keyed($res_user,0);
				else
					return "2";
            }
        }
    }
    // On traite le cas NON SSO
    // -> LDAP sans SSO
    // -> Imap
    else
    {
		// utilisateur déjà enregistré ?
        $sql = "SELECT UPPER(login) login FROM ".TABLE_PREFIX."_utilisateurs WHERE login = ? AND source = 'local'";

        $res_user = grr_sql_query($sql, "s", [strtoupper((string)$_login)]);
        $num_row = grr_sql_count($res_user);
		grr_sql_free($res_user);

        // L'utilisateur n'est pas présent dans la base locale ou il existe un doublon
        if ($num_row != 1)
        {
            // Un module (hookAuthentification) peut accepter l'identifiant et désigner le compte GRR à ouvrir
            $compte_module = grr_authentification_module($_login, $_password);
            if ($compte_module !== '')
            {
                $res_user = grr_sql_query("SELECT * FROM ".TABLE_PREFIX."_utilisateurs WHERE login = ? AND etat != 'inactif'", "s", [strtoupper($compte_module)]);
                $row = $res_user ? grr_sql_row_keyed($res_user, 0) : null;
                if (!$row)
                    return "2";
                $row['login'] = strtoupper($row['login']);
            }
            elseif ((Settings::get("ldap_statut") != '') && (@function_exists("ldap_connect")) && (@file_exists("./personnalisation/config_ldap.inc.php")))
            {
                //$login_search = ereg_replace("[^-@._[:space:][:alnum:]]", "", $_login);
                $login_search = preg_replace("/[^\-@._[:space:]a-zA-Z0-9]/", "", $_login);
                if ($login_search != $_login)
                    return "6";
                $user_dn = grr_verif_ldap($_login, $_password);
                if ($user_dn=="error_1")
                    return "7";
                else if ($user_dn == "error_2")
                    return "8";
                else if ($user_dn == "error_3")
                    return "9";
                else if ($user_dn)
                    $auth_ldap = 'yes';
                else
                    return "4";
            }
            elseif (Settings::get("imap_statut") != '' and (@function_exists("imap_open")) and Settings::get("imap_adresse") != '' and Settings::get("imap_port") != '')
            {
                $login_search = preg_replace("/[^\-@._[:space:]a-zA-Z0-9]/", "", $_login);
                if ($login_search != $_login)
                    return "6";
                $user_imap = grr_verif_imap($_login, $_password);
                if ($user_imap)
                {
                    $auth_imap = 'yes';
                    imap_close($user_imap);
                }
                else
                    return "10";
            } else
                return "2";
        }
		// l'utilisateur est présent dans la base locale
        else
        {
            $sql = "SELECT * FROM ".TABLE_PREFIX."_utilisateurs WHERE login = ?";
            $res_user = grr_sql_query($sql, "s", [strtoupper((string)$_login)]);
            $row = grr_sql_row_keyed($res_user, 0);
            // S'il s'agit d'un utilisateur inactif, on s'arrête là
            if ($row['etat'] == 'inactif')
                return "5";
            else // on vérifie enfin le mot de passe et on le met éventuellement à jour
            {
                $est_auth = checkPassword($_password,$row['password'],$row['login']);
                if(!$est_auth)
                    return "2";
				else // Mot de passe OK alors on regade si critère sécurité OK sinon on demande à l'utilisateur de changer le mot de passe
				{

					if(Settings::get("pass_change_conditions") == 1)
					{
						$pwdDifficult = check_password_difficult($_password);
						if($pwdDifficult == false){
							$row['changepwd'] = 1;
							$sql = "UPDATE ".TABLE_PREFIX."_utilisateurs SET changepwd = 1 WHERE login = ?";
							if (grr_sql_command($sql, "s", [(string)$row['login']]) < 0)
								fatal_error(0, get_vocab('update_pwd_failed') . grr_sql_error());
						}
					}
				}
            }
        }
    }
	// Fin du cas NON SSO
    // Cette partie ne concerne que les utilisateurs pour lesquels l'authentification ldap ci-dessus a réussi
    // On tente d'interroger la base ldap pour obtenir des infos sur l'utilisateur
    if ($auth_ldap == 'yes')
    {
        // Cas particulier des serveur SE3
        // se3_liste_groupes_autorises est vide -> pas de restriction
        if (trim(Settings::get("se3_liste_groupes_autorises")) == "")
        {
            $temoin_grp_ok = "oui";
        }
        else
        {
            // se3_liste_groupes_autorises n'est pas vide -> on teste si le $_login appartient à un des groupes
            $temoin_grp_ok = "non";

            //S'assurer que le fichier est inclus (il existe dans tous les cas où $auth_ldap==yes)
            if(!isset($ldap_group_user_field)) {
                include "./personnalisation/config_ldap.inc.php";
            }

            //Aller chercher l'info pour faire la comparaison
            $member_search = $_login;
            if($ldap_group_user_field != 'uid') {
                $ds = grr_connect_ldap($ldap_adresse,$ldap_port,$ldap_login,$ldap_pwd,$use_tls);
                $user_dn = grr_ldap_search_user($ds, $ldap_base,Settings::get("ldap_champ_recherche"), $_login, $ldap_filter, "no");
                // Test with login and password of the user
                if (!$ds)
                    $ds = grr_connect_ldap($ldap_adresse,$ldap_port,$_login,$_password,$use_tls);
                if ($ds)
                    $result = @ldap_read($ds, $user_dn, "objectClass=*", array(Settings::get("ldap_champ_nom"),Settings::get("ldap_champ_prenom"),Settings::get("ldap_champ_email")));
                if ($result) {
                    // Recuperer les donnees de l'utilisateur
                    $info = @ldap_get_entries($ds, $result);
                    if(is_array($info) && isset($info[0][$ldap_group_user_field])) {
                        $member_search = $info[0][$ldap_group_user_field];
                    }
                }
            }
            $tab_grp_autorise = explode(";", Settings::get("se3_liste_groupes_autorises"));
            $total =  count($tab_grp_autorise);
            for ($i = 0; $i < $total; $i++)
            {
                if (se3_grp_members($tab_grp_autorise[$i],$member_search) == "oui")
                {
                    $temoin_grp_ok = "oui";
                }
            }
        }
        if ($temoin_grp_ok != "oui")
            return "5";
        // Fin cas particulier des serveur SE3
        // on regarde si un utilisateur ldap ayant le même login existe déjà
        $res_user = grr_session_lire_utilisateur($_login);
        $num_row = grr_sql_count($res_user);
		//Lors de la connexion d'un utilisateur externe existant, ces variables ne sont pas définies
        // proposition de P. Boissonneault
        if(!isset($user_dn)) {
            if(!isset($ldap_base)) {
                include "./personnalisation/config_ldap.inc.php";
            }
            $ds = grr_connect_ldap($ldap_adresse,$ldap_port,$ldap_login,$ldap_pwd,$use_tls);
            $user_dn = grr_ldap_search_user($ds, $ldap_base,Settings::get("ldap_champ_recherche"), $_login, $ldap_filter, "no");
        }
        if ($num_row == 1)
        {
            // un utilisateur ldap ayant le même login existe déjà
            // Lire les infos sur l'utilisateur depuis LDAP
            $user_info = grr_getinfo_ldap($user_dn,$_login,$_password);
            // Update GRR database
            /*$user_info[0] = utf8_encode($user_info[0]);
            $user_info[1] = utf8_encode($user_info[1]);
            $user_info[2] = utf8_encode($user_info[2]);*/
            // devrait être inutile puisque LDAP répond au format UTF-8
            $sql2 = "UPDATE ".TABLE_PREFIX."_utilisateurs SET nom = ?, prenom = ?, email = ? WHERE login = ?";
            if (grr_sql_command($sql2, "ssss", [(string)$user_info[0], (string)$user_info[1], (string)$user_info[2], (string)$_login]) < 0)
                fatal_error(0, get_vocab("msg_login_created_error") . grr_sql_error());
            // on récupère les données de l'utilisateur dans $row
            $res_user = grr_session_lire_utilisateur($_login);
            $row = grr_sql_row_keyed($res_user,0);
        }
        else
        {
            // pas d'utilisateur ldap ayant le même login dans la base GRR
            // Lire les infos sur l'utilisateur depuis LDAP
            $user_info = grr_getinfo_ldap($user_dn,$_login,$_password);
            // On teste si un utilisateur porte déjà le même login
            $test = grr_sql_query1("SELECT login FROM ".TABLE_PREFIX."_utilisateurs WHERE login = ?", "s", [(string)$_login]);
            if ($test != '-1')
                return "3";
            else
            {
                /*$user_info[0] = utf8_encode($user_info[0]);
                $user_info[1] = utf8_encode($user_info[1]);
                $user_info[2] = utf8_encode($user_info[2]);*/
                // devrait être inutile puisque LDAP répond au format UTF-8
                // On insère le nouvel utilisateur
                if (grr_session_inserer_utilisateur_ext($_login, $user_info[0], $user_info[1], $user_info[2], Settings::get("ldap_statut")) < 0)
                    fatal_error(0, get_vocab("msg_login_created_error") . grr_sql_error());
                $res_user = grr_session_lire_utilisateur($_login);
                $num_row = grr_sql_count($res_user);
                if ($num_row == 1)
                {
                // on récupère les données de l'utilisateur dans $row
                    $row = grr_sql_row_keyed($res_user,0);
                }
                else
                    return "2";
            }
        }
    }
    if ($auth_imap == 'yes')
    {
		// A ce moment là $_login peut être sous form d'email
		$l_email = $_login;
		$identifiant = explode("@", $_login);
		$_login = $identifiant[0];

        // on regarde si un utilisateur imap ayant le meme login existe deja
        $res_user = grr_session_lire_utilisateur($_login);
        $num_row = grr_sql_count($res_user);
        if ($num_row == 1)
        {
            // un utilisateur imap ayant le meme login existe deja
            // on recupere les donnees de l'utilisateur dans $row
            $row = grr_sql_row_keyed($res_user,0);
        }
        else
        {
            // pas d'utilisateur imap ayant le même login dans la base GRR
			$conn_imap = grr_connect_imap(Settings::get("imap_adresse"),Settings::get("imap_port"),$_login,$_password,Settings::get("imap_type"),Settings::get("imap_ssl"),Settings::get("imap_cert"),Settings::get("imap_tls"),"normal");

			if ($conn_imap)
            {
                // Test with login and password of the user
                $l_nom = "";
                $l_prenom = "";
                imap_close($conn_imap);
            }

            // On teste si un utilisateur porte déjà le même login
            $test = grr_sql_query1("SELECT login FROM ".TABLE_PREFIX."_utilisateurs WHERE login = ?", "s", [(string)$_login]);
            if ($test != '-1')
                return "3";
            else
            {
                // On insère le nouvel utilisateur
                if (grr_session_inserer_utilisateur_ext($_login, isset($l_nom) ? $l_nom : '', isset($l_prenom) ? $l_prenom : '', $l_email, Settings::get("imap_statut")) < 0)
                    fatal_error(0, get_vocab("msg_login_created_error") . grr_sql_error());
                $res_user = grr_session_lire_utilisateur($_login);
                $num_row = grr_sql_count($res_user);
                if ($num_row == 1)
                {
                    // on récupère les données de l'utilisateur dans $row
                    $row = grr_sql_row_keyed($res_user,0);
                }
                else
                    return "2";
            }
        }
    }
    // On teste si la connexion est active ou non
    if ((Settings::get("disable_login")==1) and ($row['statut'] != "administrateur"))
        return "14";

    // On teste si l'ip est autorisé
    if ((Settings::get("ip_autorise") != '') and ($row['statut'] != "administrateur")){
        $resultIP = compare_ip_adr($_SERVER["REMOTE_ADDR"], Settings::get("ip_autorise"));
        if ($resultIP == false){
            return "11";
        }
    }

	// Si on à des heures de connexions autorisés
	if ((Settings::get("horaireconnexionde")!='') and (Settings::get("horaireconnexiona")!='') and  ($row[4] != "administrateur")){
		
		$dateActu	= new DateTime('NOW');
		$dateDe		= new DateTime(Settings::get("horaireconnexionde"));
		$dateA		= new DateTime(Settings::get("horaireconnexiona"));

		$heureActu = $dateActu->format('H:i');
		$heureDe = $dateDe->format('H:i');
		$heureA = $dateA->format('H:i');

		if($heureActu < $heureDe || $heureActu > $heureA){
			return "13";
		}
	}
	
	// Double authentification (jamais en SSO) : la session n'est ouverte qu'après vérification du code, par grr_session_double_auth()
	if (!$est_authentifie_sso && DoubleAuth::requise((string)$row['login']))
	{
		$GLOBALS['grr_double_auth_login'] = (string)$row['login'];
		return "16";
	}

	return grr_session_ouvrir($row, $_login, $est_authentifie_sso);
}

/* Ouvre la session d'un utilisateur dont le code de double authentification vient d'être vérifié ; renvoie "1" ou "12" */
function grr_session_double_auth($login)
{
	$res = grr_session_lire_utilisateur($login, "etat != 'inactif'");
	$row = $res ? grr_sql_row_keyed($res, 0) : null;
	if (!$row)
		return "2";
	grr_connexion_reussie($login);
	return grr_session_ouvrir($row, $row['login'], false);
}

/* Etablit la session : l'identité a déjà été vérifiée par l'appelant */
function grr_session_ouvrir($row, $_login, $est_authentifie_sso)
{
	global $gc_SessionName, $gc_SameSite;
	//
	// A ce stade, on dispose dans tous les cas d'un tableau $row contenant les informations nécessaires à l'établissement d'une session
	//
	// Session starts now
	session_write_close();		// dde: ajout pou clôturer la session cas ?
    session_name($gc_SessionName);
	// Configurer les paramètres de sécurité du cookie avant session_start()
	grr_configSessionCookie();
    @session_start();
	// Is this user already connected ?
    $sql = "SELECT SESSION_ID FROM ".TABLE_PREFIX."_log WHERE SESSION_ID = ? AND LOGIN = ? AND now() BETWEEN START AND END";
    $res = grr_sql_query($sql, "ss", [session_id(), (string)$_login]);
    $num_row = grr_sql_count($res);

	if (($num_row > 0) and isset($_SESSION['start']))
	{
		$sql = "UPDATE ".TABLE_PREFIX."_log SET END = now() + INTERVAL ? MINUTE WHERE SESSION_ID = ? AND START = ?";
		if (grr_sql_command($sql, "iss", [intval(Settings::get("sessionMaxLength")), session_id(), (string)$_SESSION['start']]) < 0)
			fatal_error(0, 'erreur mysql' . grr_sql_error());
		if($row['changepwd'] == 1)
			return "12";
		else
			return "1";
	}
	else
	{
		session_unset();
	}

	$_SESSION = array();
	$_SESSION['login'] = $row['login'];
	$_SESSION['password'] = $row['password'];
	$_SESSION['prenom'] = $row['prenom'];
	$_SESSION['nom'] = $row['nom'];
    $_SESSION['statut'] = $row['statut'];
	$res_now = grr_sql_query("SELECT now() as current_start");
	$row_now = grr_sql_row_keyed($res_now, 0);
	$_SESSION['start'] = $row_now['current_start'];
	$_SESSION['maxLength'] = Settings::get("sessionMaxLength");
	
	// Régénérer l'ID de session pour prévenir les attaques par Session Fixation
	session_regenerate_id(true);
	
    if ($row['default_area'] > 0)
        $_SESSION['default_area'] = $row['default_area'];
    else
        $_SESSION['default_area'] = Settings::get("default_area");
    //if ($row['default_room'] > 0) en lien avec le calcul de la page d'accueil YN le 11/04/2018
    if ($row['default_room'] != 0)
        $_SESSION['default_room'] = $row['default_room'];
    else
        $_SESSION['default_room'] = Settings::get("default_room");
    if ($row['default_style'] !='')
        $_SESSION['default_style'] = $row['default_style'];
    else
        $_SESSION['default_style'] = Settings::get("default_css");
    if ($row['default_list_type'] !='')
        $_SESSION['default_list_type'] = $row['default_list_type'];
    else
        $_SESSION['default_list_type'] = Settings::get("area_list_format");
    if ($row['default_language'] !='')
        $_SESSION['default_language'] = $row['default_language'];
    else
        $_SESSION['default_language'] = Settings::get("default_language");
    if ($row['default_site'] > 0)
        $_SESSION['default_site'] = $row['default_site'];
    else
        $_SESSION['default_site'] = Settings::get("default_site");
    $_SESSION['source_login'] = $row['source'];
    if ($est_authentifie_sso) /// Variable de session qui permet de savoir qu'un utilisateur est authentifié à un SSO
        $_SESSION['est_authentifie_sso'] = "y";
    $_SESSION['changepwd'] = $row['changepwd'];

	if (isset($_SERVER["HTTP_REFERER"]))
		$httpreferer = substr($_SERVER["HTTP_REFERER"],0,254);
	else
		$httpreferer = '';
	$ua = isset($_SERVER['HTTP_USER_AGENT']) ? (string) $_SERVER['HTTP_USER_AGENT'] : '';
	$ua = explode(' ', $ua);
	$count = count($ua);
	for ($i = 0; $i < $count; $i++)
	{
		if (strncmp($ua[$i], '(Windows', 8) == 0)
		{
			$os = "Windows ";
			$i += 2;
			switch ($ua[$i])
			{
				case '6.1;':
					$os .= "7";
					break;
				case '6.2;':
					$os .= "8";
					break;
				case '6.3;':
					$os .= "8.1";
					break;
				default:
					$os .= "";
					break;
			}
		}
		if (strncmp($ua[$i], 'Trident', 7) == 0)
		{
			$brow = "Internet Explorer ";
			$i += 1;
			$b = explode(':', $ua[$i]);
			$brow .= trim($b[1], ")");
		}
		if (strncmp($ua[$i], 'Firefox', 7) == 0)
		{
			$b = explode('/', $ua[$i]);
			$brow = $b[0].' '.$b[1];
		}
		if (strncmp($ua[$i], 'Chrome', 6) == 0)
		{
			$b = explode('/', $ua[$i]);
			$brow = $b[0].' '.$b[1];
		}
	}

	if (isset($os) && isset($brow))
		$useragent = $os.' '.$brow;
	else
		$useragent = substr($_SERVER['HTTP_USER_AGENT'],0,254);

	// CleanInput reste appliqué aux textes venant du navigateur : il protège leur affichage dans le journal (HTML), pas la requête
	$sql = "INSERT INTO ".TABLE_PREFIX."_log (LOGIN, START, SESSION_ID, REMOTE_ADDR, USER_AGENT, REFERER, AUTOCLOSE, END)
		VALUES (?, ?, ?, ?, ?, ?, '1', CAST(? AS DATETIME) + INTERVAL ? MINUTE)";
	grr_sql_command($sql, "sssssssi", [
		(string)$_SESSION['login'],
		(string)$_SESSION['start'],
		session_id(),
		SecuChaine::CleanInput($_SERVER['REMOTE_ADDR']),
		SecuChaine::CleanInput($useragent),
		SecuChaine::CleanInput($httpreferer),
		(string)$_SESSION['start'],
		intval(Settings::get("sessionMaxLength"))
	]);

	// L'utilisateur doit changer son mot de passe
	if($row['changepwd'] == 1)
		return "12";


	/* Fonctionnalité SE3
	Utilisation du LDAP pour inscrire automatiquement les utilisateurs dans les groupes administration, accès et gestion
	Ce code est associé à une nouvelle table :
	CREATE TABLE ".TABLE_PREFIX."_j_groupe_se3 (groupe varchar(40) NOT NULL default '',id_area_room int(11) NOT NULL default '0', statut varchar(20) NOT NULL default '',  PRIMARY KEY  (`groupe`,`id_area_room`));
	Par ailleurs, pour que cette fonctionnalité soit complète et dans l'esprit de GRR, il faudra développer une "petite" interface dans GRR pour gérer les entrées dans cette table.
	*/
	if(Settings::get("se3_liste_groupes_autorises") != "" ) {
		// Début de la fonctionnalité SE3
		$grp = @grr_sql_query("SELECT groupe, id_area_room, statut FROM ".TABLE_PREFIX."_j_groupe_se3");
		if ($grp)
		{
			// si la table ".TABLE_PREFIX."_j_groupe_se3 est implantée et non vide
			//A modifier recalcul a chaque boucle
			while ($resgrp = @mysqli_fetch_array($grp))
			{
				// balaye tous les groupes présents dans la table ".TABLE_PREFIX."_j_groupadmin_area
				$statut_se3 = $resgrp['statut'];
				$area_se3 = (int)$resgrp['id_area_room'];
				// Nom de table et de colonne choisis uniquement dans cette liste fixe (ils ne peuvent pas être des paramètres liés)
				$table_user_se3 = null;
				$filtre_se3 = '';
				if ($statut_se3 == 'administrateur')
				{
					$table_user_se3 = "".TABLE_PREFIX."_j_useradmin_area"; $type_res = 'id_area';
					$filtre_se3 = ' AND idgroupes = 0'; // Conserve les droits issus d'un groupe GRR
				}
				if ($statut_se3 == 'acces_restreint')
				{
					$table_user_se3 = "".TABLE_PREFIX."_j_user_area"; $type_res = 'id_area';
				}
				if ($statut_se3 == 'gestionnaire')
				{
					$table_user_se3 = "".TABLE_PREFIX."_j_user_room"; $type_res = 'id_room';
					$filtre_se3 = ' AND idgroupes = 0'; // Conserve les droits issus d'un groupe GRR
				}
				if ($table_user_se3 === null)
					continue;
				if (se3_grp_members($resgrp['groupe'],$_login)=="oui")
					@grr_sql_command("INSERT INTO `".$table_user_se3."` (login, `".$type_res."`) VALUES (?, ?)", "si", [(string)$_login, $area_se3]);
				else
					@grr_sql_command("DELETE FROM `".$table_user_se3."` WHERE `login` = ? AND `".$type_res."` = ?".$filtre_se3, "si", [(string)$_login, $area_se3]);
			}
		}
		// Note : Il reste à gérer finement l'interface graphique et à déduire l'incompatibilité éventuelle entre le domaine par défaut et les domaines autorisés pour chaque utilisateur
		// Fin de la fonctionnalité SE3
	}
	return "1";
}

//
function ControleSession()
{
	if (!grr_resumeSession())
	{
		if ((Settings::get("authentification_obli") == 1) || ((Settings::get("authentification_obli") == 0) && (isset($_SESSION['login']))))
		{
			grr_redirection("./deconnexion?auto=1&url=$url");
		}
	}
}

/**
 * Resume a session
 *
 * Check that all the expected data is present
 * Check login / password against database
 * Update the timeout in the ".TABLE_PREFIX."_log table
 *
 * Returns true if session resumes, false otherwise
 *
 *
 * @return boolean
 */
function grr_resumeSession()
{
	global $gc_SessionName, $gc_SameSite;
	// Resuming session
	@session_name($gc_SessionName); // palliatif aux changements introduits dans php 7.2
	// Configurer les paramètres de sécurité du cookie : durée d'expiration, secure, httponly et SameSite pour CSRF
	grr_configSessionCookie();
	@session_start();

		// La session est-elle expirée
	if (isset($_SESSION['login']))
	{
		$test_session = grr_sql_query1("SELECT count(LOGIN) FROM ".TABLE_PREFIX."_log WHERE END > now() AND LOGIN = ?", "s", [(string)$_SESSION['login']]);
		if ($test_session == 0)
		{
			// Session expirée : on garde le jeton CSRF, le formulaire encore affiché reste valide (retour vers la connexion)
			$jetonCsrf = isset($_SESSION['grr_csrf_jeton']) ? $_SESSION['grr_csrf_jeton'] : null;	// SecuCsrf::CLE_SESSION
			$_SESSION = array();
			if ($jetonCsrf !== null)
				$_SESSION['grr_csrf_jeton'] = $jetonCsrf;
		}
	}
	if ((!isset($_SESSION)) or (!isset($_SESSION['login'])))
		return (false);
	if ((Settings::get("disable_login")==1) and ($_SESSION['statut'] != "administrateur"))
		return (false);
	
	// Si on à des heures de connexions autorisés
	if ((Settings::get("horaireconnexionde")!='') and (Settings::get("horaireconnexiona")!='') and  ($_SESSION['statut'] != "administrateur")){
		
		$dateActu	= new DateTime('NOW');
		$dateDe		= new DateTime(Settings::get("horaireconnexionde"));
		$dateA		= new DateTime(Settings::get("horaireconnexiona"));

		$heureActu = $dateActu->format('H:i');
		$heureDe = $dateDe->format('H:i');
		$heureA = $dateA->format('H:i');

		if($heureActu < $heureDe || $heureActu > $heureA){
			return (false);
		}
	}
	
	
		// To be removed
		// Validating session data
	$sql = "SELECT password = ? PASSWORD, login = ? login, statut = ? STATUT
	FROM ".TABLE_PREFIX."_utilisateurs WHERE login = ?";
	$res = grr_sql_query($sql, "ssss", [
		(string)(isset($_SESSION['password']) ? $_SESSION['password'] : ''),
		(string)$_SESSION['login'],
		(string)(isset($_SESSION['statut']) ? $_SESSION['statut'] : ''),
		(string)$_SESSION['login']
	]);
	$row = $res ? grr_sql_row_keyed($res, 0) : 0;
	if (!$row || $row[0] != "1" || $row[1] != "1" || $row[2] != "1")
		return (false);
		// Checking for a timeout
	$start = isset($_SESSION['start']) ? (string)$_SESSION['start'] : '';
	$sql2 = "SELECT now() > END TIMEOUT FROM ".TABLE_PREFIX."_log WHERE SESSION_ID = ? AND START = ?";
	if (grr_sql_query1($sql2, "ss", [session_id(), $start]))
	{
		return (false);
	}
	else
	{
		$sql = "UPDATE ".TABLE_PREFIX."_log SET END = now() + INTERVAL ? MINUTE WHERE SESSION_ID = ? AND START = ?";
		if (SecuCsrf::SansGarde(fn() => grr_sql_command($sql, "iss", [intval($_SESSION['maxLength']), session_id(), $start])) < 0)
			fatal_error(0, 'erreur mysql' . grr_sql_error());
		// Prolonge le cookie : sans cela il expire à heure fixe après la connexion, quelle que soit l'activité
		grr_refreshSessionCookie();
		return (true);
	}
}

/**
 * Durée d'inactivité autorisée, en secondes (paramètre sessionMaxLength exprimé en minutes)
 */
function grr_sessionMaxLifetime()
{
	$minutes = intval(Settings::get("sessionMaxLength"));
	if ($minutes < 1)
		$minutes = 30;
	return $minutes * 60;
}

/* Valeur SameSite du cookie de session : $gc_SameSite, sauf si l'administrateur autorise d'autres sites à afficher GRR
 * dans un cadre (Administration > Page de connexion) : il faut alors "None", sinon la session est perdue dans le cadre.
 * "None" n'est accepté par les navigateurs qu'en HTTPS.
*/
function grr_sessionSameSite()
{
	global $gc_SameSite;
	if (class_exists('SecuCadre') && SecuCadre::AutresSitesAutorises() && grr_sessionCookieSecure())
		return 'None';
	return $gc_SameSite;
}

function grr_sessionCookieSecure()
{
	return (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') || (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https');
}

/**
 * À appeler avant session_start() : paramètres du cookie et durée de conservation des données de session côté serveur
 */
function grr_configSessionCookie()
{
	global $gc_SameSite;
	$lifetime = grr_sessionMaxLifetime();
	// Le ramasse-miettes PHP (24 min par défaut) ne doit pas supprimer une session encore valide
	if (!headers_sent() && session_status() !== PHP_SESSION_ACTIVE && intval(ini_get('session.gc_maxlifetime')) < $lifetime)
		@ini_set('session.gc_maxlifetime', (string)$lifetime);
	@session_set_cookie_params([
		'lifetime' => $lifetime,
		'secure' => grr_sessionCookieSecure(),	// Transmettre via HTTPS si disponible
		'httponly' => true,						// Inaccessible à JavaScript (protection XSS)
		'samesite' => grr_sessionSameSite()	// Protection CSRF : envoyer le cookie uniquement pour les requêtes du même site
	]);
}

/**
 * Renvoie le cookie de session avec une nouvelle échéance (délai d'inactivité glissant)
 */
function grr_refreshSessionCookie()
{
	global $gc_SameSite;
	if (headers_sent() || session_status() !== PHP_SESSION_ACTIVE)
		return;
	$params = session_get_cookie_params();
	@setcookie(session_name(), session_id(), [
		'expires' => time() + grr_sessionMaxLifetime(),
		'path' => $params['path'],
		'domain' => $params['domain'],
		'secure' => grr_sessionCookieSecure(),
		'httponly' => true,
		'samesite' => grr_sessionSameSite()
	]);
}
/**
 * Close a session
 *
 * Set the closing time in the logs
 * Destroy all session data
 * @_auto               string                  Session auto-close flag
 * @return              nothing
 */
function grr_closeSession(&$_auto)
{
	global $gc_SessionName;
	settype($_auto,"integer");
	session_name($gc_SessionName);
	@session_start();
	
	// Régénérer l'ID de session et détruire l'ancien cookie pour prévenir la réutilisation
	$oldSessionId = session_id();
	session_regenerate_id(true);
	
	// Sometimes 'start' may not exist, because the session was previously closed by another window
	// It's not necessary to ".TABLE_PREFIX."_log this, then
	if (isset($_SESSION['start']))
	{
		$sql = "UPDATE ".TABLE_PREFIX."_log SET AUTOCLOSE = ?, END = now() WHERE SESSION_ID = ? AND START = ?";
		// AUTOCLOSE est un enum('0','1') : la valeur doit être liée en chaîne (un entier serait lu comme un rang dans l'enum)
		grr_sql_command($sql, "sss", [(string)$_auto, (string)$oldSessionId, (string)$_SESSION['start']]);
	}
	// Détruit toutes les variables de session
	$_SESSION = array();
	// Détruit le cookie sur le navigateur
	$CookieInfo = session_get_cookie_params();
	@setcookie(session_name(), '', 1, $CookieInfo['path'], true, true);
	// On détruit la session
	session_destroy();
}
function grr_verif_ldap($_login, $_password)
{
	global $ldap_filter;
	if ($_password == '')
		return false;
	include "./personnalisation/config_ldap.inc.php";
	$ds = grr_connect_ldap($ldap_adresse,$ldap_port,$ldap_login,$ldap_pwd,$use_tls);
		// Test with login and password of the user
	if (!$ds)
	{
		$ds = grr_connect_ldap($ldap_adresse,$ldap_port,$_login,$_password,$use_tls);
	}
	if ($ds)
	{
				// Attributs testés pour egalite avec le login
		$atts = explode("|",Settings::get("ldap_champ_recherche"));
				//$atts = array('uid', 'login', 'userid', 'cn', 'sn', 'samaccountname', 'userprincipalname');
			//$login_search = ereg_replace("[^-@._[:space:][:alnum:]]", "", $_login);
		$login_search = preg_replace("/[^\-@._[:space:]a-zA-Z0-9]/", "", $_login);
				// Tenter une recherche pour essayer de retrouver le DN
		reset($atts);
		foreach ($atts as $att)
		{
			$dn = grr_ldap_search_user($ds, $ldap_base, $att, $login_search, $ldap_filter);
			if (($dn=="error_1") or ($dn=="error_2") or ($dn=="error_3"))
				return $dn;
			else if ($dn)
			{
				// on a le dn
				if (@ldap_bind($ds, $dn, $_password))
				{
					@ldap_unbind($ds);
					return $dn;
				}
			}
		}
				// Si echec, essayer de deviner le DN, dans le cas où il n'y a pas de filtre supplémentaires
		reset($atts);
		if (!isset($ldap_filter) or ($ldap_filter=""))
		{
			foreach ($atts as $att)
			{
				$dn = $att."=".$login_search.",".$ldap_base;
				if (@ldap_bind($ds, $dn, $_password))
				{
					@ldap_unbind($ds);
					return $dn;
				}
			}
		}
		return false;
	}
	else
		return false;
}
function grr_connect_ldap($l_adresse,$l_port,$l_login,$l_pwd, $use_tls, $msg_error = "no")
{
	// Mot de passe de config_ldap.inc.php éventuellement chiffré (SecuCrypto) ; illisible : échec d'identification
	$l_pwd = SecuCrypto::Dechiffre($l_pwd);
	if ($l_pwd === false)
		return ($msg_error != "no") ? "error_3" : false;
/* Daniel Antelme
Obsolete function signature and it doesn't allow to use LDAPS
//      $ds = @ldap_connect($l_adresse, $l_port);
*/
      $l_uri_port = $l_port != "" ? $l_adresse.":".$l_port : $l_adresse;
      $ds = @ldap_connect($l_uri_port);
      

	if ($ds)
	{
			 // On dit qu'on utilise LDAP V3, sinon la V2 par défaut est utilisé et le bind ne passe pas.
		if (!(ldap_set_option($ds, LDAP_OPT_PROTOCOL_VERSION, 3)))
		{
			if ($msg_error != "no") return "error_1";
				return "error_1";
		}
			 // Option LDAP_OPT_REFERRALS à désactiver dans le cas d'active directory
		@ldap_set_option($ds, LDAP_OPT_REFERRALS, 0);
		if ($use_tls)
		{
			if (!@ldap_start_tls($ds))
			{
				if ($msg_error != "no")
					return "error_2";
				return false;
			}
		}
			 // Accès non anonyme
		if ($l_login != '')
		{
					// On tente un bind
			$b = @ldap_bind($ds, $l_login, $l_pwd);
		}
		else
		{
					// Accès anonyme
			$b = @ldap_bind($ds);
		}
		if ($b)
		{
			return $ds;
		}
		else
		{
			if ($msg_error != "no")
				return "error_3";
			return false;
		}
	}
	else
	{
		if ($msg_error != "no")
			return "error_4";
		return false;
	}
}
/*
Effectue une recherche dans l'annuaire
$ds : identifiant de serveur ldap
$basedn : chemin de recherche
$login_attr : attribut de recherche
$login : valeur prise par l'attribut
$filtre_sup : filtre supplémentaire de recherche
$diagnostic : 0 ou 1
$diagnostic=1 :
-> mode utilisé dans les tests de connexion à l'annuaire (admin_config_ldap.php) et quand le mode diagnostic est activé.
-> On renvoie différents codes d'erreur pour aider à l'analyse des résultats
$diagnostic=0 :
-> mode "normal" utilisé lors des connexions à l'annuaire pour se connecter à GRR.
*/
function grr_ldap_search_user($ds, $basedn, $login_attr, $login, $filtre_sup = "", $diagnostic = 0)
{
	$diagnostic = Settings::get("ActiveModeDiagnostic");
	
	// Échapper le login pour éviter les injections
	if($login == "*")
		$login_escaped = "*";
	else
		$login_escaped = ldap_escape($login, "", LDAP_ESCAPE_FILTER);

	// Construction du filtre
	$filter = "(".$login_attr."=".$login_escaped.")";
	if (!empty ($filtre_sup))
	{
		// Le filtre supplémentaire est déjà validé et stocké brut (non échappé)
		$filter = "(& ".$filter.$filtre_sup.")";
	}
	$res = @ldap_search($ds, $basedn, $filter, array ("dn", $login_attr),0,0);
	if ($res)
	{
		$info = @ldap_get_entries($ds, $res);
		if ((!is_array($info)) or ($info['count'] == 0))
		{
			// Mode diagnostic
			if ($diagnostic == 1)
				return "error_2";
			else
				return false;
		}
		else if ($info['count'] > 1)
		{
			// Si plusieurs entrées, on accepte uniquement en mode diagnostic
			if ($diagnostic== 1)
				return "error_3";
			else
				return false;
		}
		else
			return $info[0]['dn'];
	}
	else
	{
		// Mode diagnostic
		if ($diagnostic == 1)
			return "error_1";
		else
			// Mode normal
			return false;
	}
}
/**
 * @return resource|boolean
 */
function grr_verif_imap($_login, $_password)
{
	if ($_password == '')
		return false;
	//include "config_imap.inc.php";
	$imap_connection = grr_connect_imap(Settings::get("imap_adresse"),Settings::get("imap_port"),$_login,$_password,Settings::get("imap_type"),Settings::get("imap_ssl"),Settings::get("imap_cert"),Settings::get("imap_tls"),"normal");
	if ($imap_connection)
		return $imap_connection;
	else
		return false;
}
/**
 * @return resource|boolean
 */
function grr_connect_imap($i_adresse,$i_port,$i_login,$i_pwd,$use_type,$use_ssl,$use_cert,$use_tls,$mode = "normal")
{
	$string1="";
	if (isset($i_adresse) && !empty($i_adresse))
		$string1.="{".$i_adresse;
	else
		return "";//$out;
	if (isset($i_port) && !empty($i_port))
		$string1 .= ":".$i_port;
	if (isset($use_type))
		$string1 .= $use_type;
	if (isset($use_ssl))
		$string1 .= $use_ssl;
	if (isset($use_cert))
		$string1 .= $use_cert;
	if (isset($use_tls))
		$string1 .= $use_tls;
	$string1 .= "}";
	 // $connect_imap=imap_open($i_string,$i_login,$i_pwd,OP_HALFOPEN);
	//$string1 = "{pop.free.fr:110/pop3}";
	if ($use_type == "/imap")
	{
		$connect_imap = @imap_open($string1,$i_login,$i_pwd,OP_HALFOPEN);
		$string = $string1.",".$i_login.",".$i_pwd.",OP_HALFOPEN";
	}
	else
	{
		$connect_imap = @imap_open($string1,$i_login,$i_pwd);
		$string = $string1.",".$i_login.",".$i_pwd;
	}
	if ($connect_imap)
	{
		if ($mode == "diag")
		{
			echo "<h2><span style=\"color:green;\">La connexion a réussi !</span></h2>";
			@imap_close($connect_imap);
			return $connect_imap;
		}
		else
			return $connect_imap;
	}
	if ($mode == "diag")
	{
		echo "<h2><span style=\"color:red;\">La connexion a échoué !</span></h2>";
		echo "<span style=\"color:red;\">La chaîne de connexion testée était : $string</span>";
		$errors = imap_errors();
		if (is_array($errors))
		{
			$num = 0;
			foreach ($errors as $key)
			{
				$num++;
				echo "<br /><span style=\"color:red;\">Erreur $num : ".$key. " </span>";
			}
		}
		$alert = imap_alerts();
		if (is_array($alert))
		{
			$num = 0;
			foreach ($alert as $key)
			{
				$num++;
				echo "<br /><span style=\"color:red;\">Alerte $num : ".$key. " </span>";
			}
		}
	}
	return false;
}
function grr_getinfo_ldap($_dn, $_login, $_password)
{
    // Lire les infos sur l'utilisateur depuis LDAP
    include "./personnalisation/config_ldap.inc.php";
    // Connexion à l'annuaire
    $ds = grr_connect_ldap($ldap_adresse,$ldap_port,$ldap_login,$ldap_pwd,$use_tls);
    // Test with login and password of the user
    if (!$ds)
    {
        $ds = grr_connect_ldap($ldap_adresse,$ldap_port,$_login,$_password,$use_tls);
    }
    if ($ds)
    {
        $result = @ldap_read($ds, $_dn, "objectClass=*", array(Settings::get("ldap_champ_nom"),Settings::get("ldap_champ_prenom"),Settings::get("ldap_champ_email")));
    }
    if (!$result)
        return "2";
    // Recuperer les donnees de l'utilisateur
    $info = @ldap_get_entries($ds, $result);
    if (!is_array($info))
        return "2";
    for ($i = 0; $i < $info["count"]; $i++)
    {
        $val = $info[$i];
        if (is_array($val))
        {
            $l_nom =    (isset($val[strtolower(Settings::get("ldap_champ_nom"))][0]))   ? ucfirst($val[strtolower(Settings::get("ldap_champ_nom"))][0]) : "Nom à préciser";
            $l_prenom = (isset($val[strtolower(Settings::get("ldap_champ_prenom"))][0]))? ucfirst($val[strtolower(Settings::get("ldap_champ_prenom"))][0]) : "Prénom à préciser";
            $l_email =  (isset($val[strtolower(Settings::get("ldap_champ_email"))][0])) ? $val[strtolower(Settings::get("ldap_champ_email"))][0] : '';
        }
    }
    // Convertir depuis UTF-8 (jeu de caracteres par defaut)
    /*if ((function_exists("utf8_decode")) and (Settings::get("ConvertLdapUtf8toIso") == "y"))
    {
            $l_email = utf8_decode($l_email);
            $l_nom = utf8_decode($l_nom);
            $l_prenom = utf8_decode($l_prenom);
    }*/
    // conversion inutile, la base étant en utf8mb4
    // Return infos
    return array($l_nom, $l_prenom, $l_email);
}
// On fabrique l'url
$url = rawurlencode(str_replace('&amp;','&',get_request_uri()));
?>
