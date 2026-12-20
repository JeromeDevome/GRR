<?php
/**
 * admin_config_sso.php
 * Interface permettant l'activation de la prise en compte d'un environnement SSO
 * Ce script fait partie de l'application GRR
 * Dernière modification : $Date: 2026-12-19 14:23$
 * @author    Laurent Delineau & JeromeB & Yan Naessens
 * @copyright Copyright 2003-2026 Team DEVOME - JeromeB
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

include "../include/admin.inc.php";

$back = (isset($_SERVER['HTTP_REFERER']))? htmlspecialchars_decode($_SERVER['HTTP_REFERER'], ENT_QUOTES) : "./admin_accueil.php" ;
if ((isset($sso_restrictions)) && ($sso_restrictions==true))
{
	showAccessDenied($back);
	exit();
}
if (authGetUserLevel(getUserName(), -1) < 6)
{
	showAccessDenied($back);
	exit();
}
$erreur = "";
$msg="";
if (isset($_POST['valid'])) // enregistrement des données entrées
{
	VerifyModeDemo();
	
	if (!Settings::set("cas_serveur", $_POST['cas_serveur']))
		$erreur.= get_vocab('save_err')." cas_serveur !<br />";
	if (!Settings::set("cas_port", $_POST['cas_port']))
		$erreur.= get_vocab('save_err')." cas_port !<br />";
	if (!Settings::set("cas_racine", $_POST['cas_racine']))
		$erreur.= get_vocab('save_err')." cas_racine !<br />";
    if (!Settings::set("cas_proxy_server", $_POST['cas_proxy_server']))
		$erreur.= get_vocab('save_err')." cas_proxy_server !<br />";
    if (!Settings::set("cas_proxy_port", $_POST['cas_proxy_port']))
		$erreur.= get_vocab('save_err')." cas_proxy_port !<br />";
    if (!Settings::set("cas_version", $_POST['cas_version']))
		$erreur.= get_vocab('save_err')." cas_version !<br />";
	
	if (!isset($_POST['cacher_lien_deconnecter']))
		$cacher_lien_deconnecter = "n";
	else
		$cacher_lien_deconnecter = "y";
	if (!Settings::set("cacher_lien_deconnecter", $cacher_lien_deconnecter))
		$erreur.= get_vocab('save_err')." cacher_lien_deconnecter !<br />";
	if (isset($_POST['Url_portail_sso']))
	{
		if (!Settings::set("Url_portail_sso", $_POST['Url_portail_sso']))
			$erreur.= get_vocab('save_err')." Url_portail_sso ! <br />";
	}
	if ($_POST['sso_statut'] == "no_sso")
	{
		$req = grr_sql_command("delete from ".TABLE_PREFIX."_setting where NAME = 'sso_statut'");
    if($req >= 0)
      $grrSettings['sso_statut'] = '';
    else
      $erreur.= get_vocab('save_err')."sso_statut ! <br />";
	}
	else
	{
		if (!Settings::set("sso_statut", $_POST['sso_statut']))
			$erreur.= get_vocab('save_err')." sso_statut !<br />";
		$grrSettings['sso_statut'] = $_POST['sso_statut'];
	}
	if (!Settings::set("lcs_statut_prof", $_POST['lcs_statut_prof']))
		$erreur.= get_vocab('save_err')." lcs_statut_prof !<br />";
	$grrSettings['lcs_statut_prof'] = $_POST['lcs_statut_prof'];
	if (!Settings::set("lcs_statut_eleve", $_POST['lcs_statut_eleve']))
		$erreur.= get_vocab('save_err')." lcs_statut_eleve !<br />";
	$grrSettings['lcs_statut_eleve'] = $_POST['lcs_statut_eleve'];
	if (!Settings::set("lcs_liste_groupes_autorises", $_POST['lcs_liste_groupes_autorises']))
		$erreur.= get_vocab('save_err')." lcs_liste_groupes_autorises !<br />";
	$grrSettings['lcs_liste_groupes_autorises'] = $_POST['lcs_liste_groupes_autorises'];
	if (!Settings::set("http_champ_email", $_POST['http_champ_email']))
		$erreur.= get_vocab('save_err')." http_champ_email !<br />";
	$grrSettings['http_champ_email'] = $_POST['http_champ_email'];
	if (!Settings::set("http_champ_nom", $_POST['http_champ_nom']))
		$erreur.= get_vocab('save_err')." http_champ_nom !<br />";
	$grrSettings['http_champ_nom'] = $_POST['http_champ_nom'];
	if (!Settings::set("http_champ_prenom", $_POST['http_champ_prenom']))
		$erreur.= get_vocab('save_err')." http_champ_prenom !<br />";
	$grrSettings['http_champ_prenom'] = $_POST['http_champ_prenom'];
	if ($_POST['http_sso_domain'] == "")
		$_POST['http_sso_statut_domain'] = "";
	else 
	{
		if ((!isset($_POST['http_sso_statut_domain'])) || ($_POST['http_sso_statut_domain'] == ""))
			$_POST['http_sso_statut_domain'] = "visiteur";
	}
	if (!Settings::set("http_sso_domain", $_POST['http_sso_domain']))
		$erreur.= get_vocab('save_err')." http_sso_domain !<br />";
	$grrSettings['http_sso_domain'] = $_POST['http_sso_domain'];
	if (isset($_POST['http_sso_domain']))
	{
		if (!Settings::set("http_sso_statut_domain", $_POST['http_sso_statut_domain']))
			$erreur.= get_vocab('save_err')." http_sso_statut_domain !<br />";
		$grrSettings['http_sso_statut_domain'] = $_POST['http_sso_statut_domain'];
	}
	if (isset($_POST['Url_cacher_page_login']))
	{
		if (!Settings::set("Url_cacher_page_login", $_POST['Url_cacher_page_login']))
			$erreur.= get_vocab('save_err')." Url_cacher_page_login ! <br />";
	}
	if (!isset($_POST['sso_IsNotAllowedModify']))
		$sso_IsNotAllowedModify = "n";
	else
		$sso_IsNotAllowedModify = "y";
	if (!Settings::set("sso_IsNotAllowedModify", $sso_IsNotAllowedModify))
		$erreur.= get_vocab('save_err')." sso_IsNotAllowedModify !<br />";
	if (($_POST['sso_statut'] != "cas_visiteur") && ($_POST['sso_statut'] != "cas_utilisateur"))
		$sso_active_correspondance_profil_statut = "n";
	else
	{
		if (!isset($_POST['sso_active_correspondance_profil_statut']))
			$sso_active_correspondance_profil_statut = "n";
		else
			$sso_active_correspondance_profil_statut = "y";
	}	
	if (!Settings::set("sso_ac_corr_profil_statut", $sso_active_correspondance_profil_statut))
		$erreur.= get_vocab('save_err')." sso_active_correspondance_profil_statut !<br />";
	if (($_POST['sso_statut'] != "cas_visiteur") && ($_POST['sso_statut'] != "cas_utilisateur"))
		$sso_redirection_accueil_grr = "n";
	else
	{
		if (!isset($_POST['sso_redirection_accueil_grr']))
			$sso_redirection_accueil_grr = "n";
		else
			$sso_redirection_accueil_grr = "y";
	}
	if (!Settings::set("sso_redirection_accueil_grr", $sso_redirection_accueil_grr))
		$erreur.= get_vocab('save_err')." sso_redirection_accueil_grr !<br />";
    if (($_POST['sso_statut'] != "cas_visiteur") && ($_POST['sso_statut'] != "cas_utilisateur"))
		$cas_logout = "";
	else
	{
		if (!isset($_POST['cas_logout']))
			$cas_logout = "";
		else
            $cas_logout = clean_input($_POST['cas_logout']);
	}
	if (!Settings::set("cas_logout", $cas_logout))
		$erreur.= get_vocab('save_err')." cas_logout !<br />";
  
  if($erreur == "")
    $msg = get_vocab('message_records');
  else
    $msg = $erreur;
}
// récupération des données enregistrées
$CAS = array('CAS_VERSION_1_0','CAS_VERSION_2_0','CAS_VERSION_3_0','SAML_VERSION_1_1'); // protocoles admissibles
$cas_version = Settings::get('cas_version');

# print the page header
start_page_w_header("", "", "", $type="with_session",1);
affiche_pop_up($msg,'admin');
echo "<div class='row'>";
// Affichage de la colonne de gauche
include "admin_col_gauche2.php";
// colonne de droite
echo "<div class='col-md-9 col-sm-8 col-xs-12'>";
echo "<h2>".get_vocab("admin_config_sso")."</h2>\n";
echo "<form action=\"admin_config_sso.php\" method=\"post\">\n";
echo "<div>\n<input type=\"radio\" class='form-check-input' name=\"sso_statut\" value=\"no_sso\" ";
if (Settings::get("sso_statut") == '')
	echo " checked ";
echo "/>".get_vocab("Ne_pas_activer_Service_sso")."<br />\n";

$CASserveurSSO = Settings::get("cas_serveur");
$CASserveurSSOPort = Settings::get("cas_port");
$CASserveurSSORacine = Settings::get("cas_racine");

echo "<br />".get_vocab("cas_serveur")." : <input type=\"text\" name=\"cas_serveur\" size=\"40\" value =\"$CASserveurSSO\"/>\n";
echo "<br />".get_vocab("cas_port")." : <input type=\"text\" name=\"cas_port\" size=\"40\" value =\"$CASserveurSSOPort\"/>\n";
echo "<br />".get_vocab("cas_racine")." : <input type=\"text\" name=\"cas_racine\" size=\"40\" value =\"$CASserveurSSORacine\"/>\n";

echo "<br>".get_vocab("cas_proxy_explain");

$CASproxyServer = Settings::get("cas_proxy_server");
$CASproxyPort = Settings::get("cas_proxy_port");

echo "<br />".get_vocab("cas_proxy_server")." : <input type=\"text\" name=\"cas_proxy_server\" size=\"40\" value =\"$CASproxyServer\"/>\n";
echo "<br />".get_vocab("cas_proxy_port")." : <input type=\"text\" name=\"cas_proxy_port\" size=\"40\" value =\"$CASproxyPort\"/>\n";

if (Settings::get("sso_statut") != '')
{
	echo "<h2>".get_vocab("autres_parametres_sso")."</h2>\n";
	echo "<input type=\"checkbox\" class='form-check-input' name=\"cacher_lien_deconnecter\" value=\"y\" ";
	if (Settings::get("cacher_lien_deconnecter") == "y")
		echo " checked";
	echo " />";
	echo get_vocab("sso_actif_cacher_lien_deconnecter");
	// Ajout Check Box empecher les utilisateurs externes de modifier leurs nom prenom et email
	echo "<br /><br /><input type=\"checkbox\" class='form-check-input' name=\"sso_IsNotAllowedModify\" value=\"y\" ";
	if (Settings::get("sso_IsNotAllowedModify") == "y")
		echo " checked";
	echo " />";
	echo get_vocab("sso_IsNotAllowedModify")."\n";
	// URL pour empecher l'acces a la page login.php
	echo "<br /><br />".get_vocab("cacher_page_login")."\n";
	$value_url = Settings::get("Url_cacher_page_login");
	echo "<br /><input type=\"text\" name=\"Url_cacher_page_login\" size=\"40\" value =\"$value_url\"/>\n";
	/*
	 Url "Portail
	*/
	 echo "<br /><br />".get_vocab("Url_portail_sso_explain")."\n";
	 $value_url = Settings::get("Url_portail_sso");
	 echo "<br /><input type=\"text\" name=\"Url_portail_sso\" size=\"40\" value =\"$value_url\"/>\n";
}
echo "</div><hr />\n";
// Configuration cas
echo "<h2>".get_vocab("config_cas_title")."</h2>\n";
echo "<div>\n<input type=\"hidden\" name=\"valid\" value=\"1\" /></div>\n";
echo "<p>".get_vocab("CAS_SSO_explain")."</p>\n";
echo '<div class="form-group row col-xs-12">'.PHP_EOL;
echo '<label class="col col-sm-6 col-xs-12" for="cas_version">'.get_vocab('cas_version').'</label>'.PHP_EOL;
echo '<div class="col col-sm-6 col-xs12">'.PHP_EOL;
echo '<select class="form-control" name="cas_version" id="cas_version">';
foreach($CAS as $cas){
    echo '<option value="'.$cas.'" ';
    if($cas == $cas_version)
        echo "selected";
    echo '>'.$cas.'</option>';
}
echo '</select>'.PHP_EOL;
echo '</div>
</div>';
echo "<h3>".get_vocab("Statut_par_defaut_utilisateurs_importes")."</h3>\n";
echo "<div>".get_vocab("choix_statut_CAS_SSO")."<br />\n";
echo "<input type=\"radio\" class='form-check-input' name=\"sso_statut\" value=\"cas_visiteur\" ";
if (Settings::get("sso_statut") == 'cas_visiteur')
	echo " checked ";
echo "/>".get_vocab("statut_visitor")."<br />\n";
echo "<input type=\"radio\" class='form-check-input' name=\"sso_statut\" value=\"cas_utilisateur\" ";
if (Settings::get("sso_statut") == 'cas_utilisateur')
	echo " checked ";
echo "/>".get_vocab("statut_user")."<br />\n";
// Forcer authentification ou rediriger vers la page d'accueil de GRR
echo "<br />".get_vocab("sso_redirection_accueil_grr_text1");
echo "<br /><input type=\"checkbox\" class='form-check-input' name=\"sso_redirection_accueil_grr\" value=\"y\" ";
if (Settings::get("sso_redirection_accueil_grr") == "y")
	echo " checked";
echo " />";
echo get_vocab("sso_redirection_accueil_grr_text2");
// Activation du SSO en logout : la déconnexion de GRR déconnecte du portail CAS (Single-Sign-Out)
echo "<br /><br />".get_vocab("cas_logout")."<br />".PHP_EOL;
echo get_vocab('cas_logout2');
$cas_logout = Settings::get("cas_logout");
echo "<input type=\"text\" name=\"cas_logout\" size=\"40\" value =\"$cas_logout\"/>\n";
// Afficher l'interface de mise en correspondance ldap <--> statut dans GRR.
echo "<br /><br />".get_vocab("sso_active_correspondance_profil_statut_text");
echo "<br /><input type=\"checkbox\" class='form-check-input' name=\"sso_active_correspondance_profil_statut\" value=\"y\" ";
if (Settings::get("sso_ac_corr_profil_statut") == "y")
	echo " checked";
echo " />";
echo get_vocab("sso_active_correspondance_profil_statut");
echo "</div>";
echo "<hr />\n";
// Configuration lemonldap
echo "<h2>".get_vocab("config_lemon_title")."</h2>\n";
echo "<div><input type=\"hidden\" name=\"valid\" value=\"1\" /></div>\n";
echo "<p>".get_vocab("lemon_SSO_explain")."</p>\n";
echo "<h3>".get_vocab("Statut_par_defaut_utilisateurs_importes")."</h3>\n";
echo "<div>".get_vocab("choix_statut_lemon_SSO")."<br />\n";
echo "<input type=\"radio\" class='form-check-input' name=\"sso_statut\" value=\"lemon_visiteur\" ";
if (Settings::get("sso_statut") == 'lemon_visiteur')
	echo " checked ";
echo "/>".get_vocab("statut_visitor")."<br />\n";
echo "<input type=\"radio\" class='form-check-input' name=\"sso_statut\" value=\"lemon_utilisateur\" ";
if (Settings::get("sso_statut") == 'lemon_utilisateur')
	echo " checked ";
echo "/>".get_vocab("statut_user")."<br /></div>\n";
echo "<hr />\n";
// Configuration lcs
echo "<h2>".get_vocab("config_lcs_title")."</h2>\n";
echo "<div><input type=\"hidden\" name=\"valid\" value=\"1\" /></div>\n";
echo "<p>".get_vocab("lcs_SSO_explain")."</p>\n";
echo "<h3>".get_vocab("Statut_par_defaut_utilisateurs_importes")."</h3>\n";
echo "<div>".get_vocab("choix_statut_lcs_SSO")."<br />\n";
echo "<input type=\"radio\" class='form-check-input' name=\"sso_statut\" value=\"lcs\" ";
if (Settings::get("sso_statut") == 'lcs')
	echo " checked ";
echo "/>".get_vocab("active_lcs")."<br /></div>\n";
echo "<table>\n";
echo "<tr><td>".get_vocab("statut_eleve").get_vocab("deux_points")."</td>\n";
echo "<td><select name=\"lcs_statut_eleve\" size=\"1\">\n";
echo "<option value=\"aucun\"";
if (Settings::get("lcs_statut_eleve") == 'aucun')
	echo " selected  ";
echo ">(ne pas importer)</option>\n";
echo "<option value=\"utilisateur\"";
if (Settings::get("lcs_statut_eleve") == 'utilisateur')
	echo " selected  ";
echo ">usager</option>\n";
echo "<option value=\"visiteur\"";
if (Settings::get("lcs_statut_eleve") == 'visiteur')
	echo " selected  ";
echo ">visiteur</option>\n";
echo "</select></td></tr>\n";
echo "<tr><td>".get_vocab("statut_non_eleve").get_vocab("deux_points")."</td>\n";
echo "<td><select name=\"lcs_statut_prof\" size=\"1\">\n";
echo "<option value=\"aucun\"";
if (Settings::get("lcs_statut_prof") == 'aucun')
	echo " selected  ";
echo ">(ne pas importer)</option>\n";
echo "<option value=\"utilisateur\"";
if (Settings::get("lcs_statut_prof") == 'utilisateur')
	echo " selected  ";
echo ">usager</option>\n";
echo "<option value=\"visiteur\"";
if (Settings::get("lcs_statut_prof") == 'visiteur')
echo " selected  ";
echo ">visiteur</option>\n";
echo "</select></td></tr>\n";
echo "</table>";
echo "<div>".get_vocab("lcs_SSO_explain_2");
echo "<br /><br />";
echo get_vocab("lcs_SSO_explain_3");
echo "<br /><input type=\"text\" name=\"lcs_liste_groupes_autorises\" value=\"".htmlentities( Settings::get("lcs_liste_groupes_autorises"))."\" size=\"50\" /></div>\n";
echo "<hr />\n";
// Configuration Lasso
echo "<h2>".get_vocab("config_lasso_title")."</h2>\n";
echo "<div><input type=\"hidden\" name=\"valid\" value=\"1\" /></div>\n";
echo "<p>".get_vocab("lasso_SSO_explain")."</p>\n";
echo "<h3>".get_vocab("Statut_par_defaut_utilisateurs_importes")."</h3>\n";
echo "<div>".get_vocab("choix_statut_lasso_SSO")."<br />\n";
echo "<input type=\"radio\" class='form-check-input' name=\"sso_statut\" value=\"lasso_visiteur\" ";
if (Settings::get("sso_statut") == 'lasso_visiteur')
	echo " checked ";
echo "/>".get_vocab("statut_visitor")."<br />\n";
echo "<input type=\"radio\" class='form-check-input' name=\"sso_statut\" value=\"lasso_utilisateur\" ";
if (Settings::get("sso_statut") == 'lasso_utilisateur')
	echo " checked ";
echo "/>".get_vocab("statut_user")."<br /></div>\n";
echo "<hr />\n";
// Configuration apache
echo "<h2>".get_vocab("config_http_title")."</h2>\n";
echo "<div><input type=\"hidden\" name=\"valid\" value=\"1\" /></div>\n";
echo "<p>".get_vocab("http_SSO_explain")."</p>\n";
echo "<h3>".get_vocab("Statut_par_defaut_utilisateurs_importes")."</h3>\n";
echo "<div>".get_vocab("choix_statut_http_SSO")."<br />\n";
echo "<input type=\"radio\" class='form-check-input' name=\"sso_statut\" value=\"http_visiteur\" ";
if (Settings::get("sso_statut") == 'http_visiteur')
	echo " checked ";
echo "/>".get_vocab("statut_visitor")."<br />\n";
echo "<input type=\"radio\" class='form-check-input' name=\"sso_statut\" value=\"http_utilisateur\" ";
if (Settings::get("sso_statut") == 'http_utilisateur')
	echo " checked ";
echo "/>".get_vocab("statut_user")."<br /></div>\n";
//ajout des champs de recherche perso :
echo "<div><br />".get_vocab("explain_champs_recherche")."<br />\n";
echo get_vocab("name").get_vocab("deux_points")."<input type=\"text\" name=\"http_champ_nom\"";
if (Settings::get("http_champ_nom"))
	echo "value=\"".Settings::get("http_champ_nom")."\"";
echo "/><br />";
echo get_vocab("first_name").get_vocab("deux_points")."<input type=\"text\" name=\"http_champ_prenom\"";
if (Settings::get("http_champ_prenom"))
	echo "value=\"".Settings::get("http_champ_prenom")."\" ";
echo "/><br />";
echo get_vocab("mail_user").get_vocab("deux_points")."<input type=\"text\" name=\"http_champ_email\"";
if (Settings::get("http_champ_email"))
	echo "value=\"".Settings::get("http_champ_email")."\" ";
echo "/></div>";
// Configuration apache par nom de domaine
echo "<h3>".get_vocab("Statut_pour_domaine_particulier")."</h3>\n";
echo "<div>".get_vocab("http_explain_statut_domaine")."<br />\n";
echo get_vocab("http_domaine_particulier").get_vocab("deux_points")."<input type=\"text\" name=\"http_sso_domain\"";
if (Settings::get("http_sso_domain"))
	echo "value=\"".Settings::get("http_sso_domain")."\" ";
echo "/>";
echo "<br />".get_vocab("statut").get_vocab("deux_points")."<br />";
echo "<input type=\"radio\" class='form-check-input' name=\"http_sso_statut_domain\" value=\"visiteur\" ";
if (Settings::get("http_sso_statut_domain") == 'visiteur')
	echo " checked ";
echo "/>".get_vocab("statut_visitor")."<br />\n";
echo "<input type=\"radio\" class='form-check-input' name=\"http_sso_statut_domain\" value=\"utilisateur\" ";
if (Settings::get("http_sso_statut_domain") == 'utilisateur')
	echo " checked ";
echo "/>".get_vocab("statut_user")."<br /></div>\n";
echo "<hr />\n";
echo "<div class='center'><input type=\"submit\" name=\"Valider\" value=\"".get_vocab("save")."\" />\n</div>\n";
echo "</form>\n";
// fin de l'affichage de la colonne de droite
echo "</div>\n";
echo "</div>";
// et de la page
end_page();
?>