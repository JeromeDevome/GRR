<?php
/**
 * my_account.php
 * Interface permettant à l'utilisateur de gérer son compte dans l'application GRR
 * Ce script fait partie de l'application GRR
 * Dernière modification : $Date: 2026-12-20 16:46$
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
$grr_script_name = 'my_account.php';

include_once('include/connect.inc.php');
include_once('include/config.inc.php');
include_once('include/misc.inc.php');
require_once('include/'.$dbsys.'.inc.php');
include_once('include/mrbs_sql.inc.php');
include_once('include/functions.inc.php');
require_once('include/session.inc.php');
include_once('include/settings.class.php');

if (!Settings::load())
  die('Erreur chargement settings');
// permission donnée pour modifier nom et prénom ; peut-être faut-il limiter ce droit aux utilisateurs sans nom ou prénom, ce qui se produit avec le SSO
$desactive_VerifNomPrenomUser='y';
if (!grr_resumeSession())
{
  header('Location: logout.php?auto=1&url='.$grr_script_name);
  die();
};
$user_id = getUserName();
/*if (authGetUserLevel(getUserName(), -1) < 2)
{
  echo '<script>
        window.history.back();
    </script> ';
  die();
};*/
include_once('include/language.inc.php');
$msg=getFormVar('message');

if (Settings::get("module_multisite") == "Oui"){
  $use_site = 'y';
  $sites = array();
  $sql = "SELECT id,sitecode,sitename FROM ".TABLE_PREFIX."_site ORDER BY id ASC";
  $res = grr_sql_query($sql);
  if(!$res){
    $erreur = grr_sql_error();
    fatal_error(0, get_vocab('message_records_error').$erreur);
  }
  else
    foreach($res as $row){
        $sites[] = $row;
    }
  grr_sql_free($res);
}
else
  $use_site = 'n';

$menus = array('moi','param','pwd','conn','resa');
$pills = array();
foreach ($menus as $menu){
    $pills[$menu] = '<li class="nav-item"><a class="nav-link" data-bs-toggle="pill" href="#menu_'.$menu.'">'.get_vocab($menu).'</a></li>';
}
$divs = array();
foreach ($menus as $menu){
    $divs[$menu] = '<div id="menu_'.$menu.'" class="container tab-pane fade">';
}
// valeurs par défaut pour le reset
$reset_site = Settings::get('default_site');
$reset_area = Settings::get('default_area');
$reset_room = Settings::get('default_room');
// paramètres récupérés
// print_r($_POST);
$valid = isset($_POST['valid']) ? $_POST['valid'] : NULL;
// activation des pills et tabs
if (in_array($valid,$menus))
{   $pills[$valid] = '<li class="nav-item"><a class="nav-link active" data-bs-toggle="pill" href="#menu_'.$valid.'">'.get_vocab($valid).'</a></li>';
    $divs[$valid] = '<div id="menu_'.$valid.'" class="tab-pane active">';
}
else{ // par défaut on affiche la page des coordonnées
    $pills['moi'] = '<li class="nav-item"><a class="nav-link active" data-bs-toggle="pill" href="#menu_'.'moi'.'">'.get_vocab('moi').'</a></li>';
    $divs['moi'] = '<div id="menu_moi" class="container tab-pane active">';
}
// portée de la recherche des réservations
$span = (isset($_POST['span'])&&(($_POST['span']==0)||($_POST['span']==1)))? $_POST['span'] : 1; // par défaut résas à venir
// traitement des modifications apportées
if ($valid == 'moi')
{
  $sql = "SELECT nom,prenom,email FROM ".TABLE_PREFIX."_utilisateurs WHERE login=?";
  $res = grr_sql_query($sql,"s",[$user_id]);
  if ($res)
  {
    $row = grr_sql_row($res, 0);
    $user_nom = $row[0];
    $user_prenom = $row[1];
    $user_email = $row[2];
    $reg_email = isset($_POST['reg_email']) ? clean_input($_POST['reg_email']) : $user_email;
    $reg_nom = isset($_POST['reg_nom']) ? clean_input($_POST['reg_nom']) : $user_nom;
    $reg_prenom = isset($_POST['reg_prenom']) ? clean_input($_POST['reg_prenom']) : $user_prenom;
    $champ_manquant = (trim($reg_nom) == '')||(trim($reg_prenom) == '');
    // MAJ éventuelles
    if(IsAllowedToModifyProfil()){
      if(($user_nom != $reg_nom)&&(trim($reg_nom) != '')){
        $sql = "UPDATE ".TABLE_PREFIX."_utilisateurs SET nom=? WHERE login=?";
        if(grr_sql_command($sql,"ss",[protect_data_sql($reg_nom),$user_id]) <0)
          $erreur = grr_sql_error();
        $_SESSION['nom'] = htmlspecialchars($reg_nom);
      }
      if(($user_prenom != $reg_prenom)&&(trim($reg_prenom) != '')){
        $sql = "UPDATE ".TABLE_PREFIX."_utilisateurs SET prenom=? WHERE login=?";
        if(grr_sql_command($sql,"ss",[protect_data_sql($reg_prenom),$user_id]) <0)
          $erreur = grr_sql_error();
        $_SESSION['prenom'] = htmlspecialchars($reg_prenom);
      }
    }
    if(IsAllowedToModifyEmail()){
      if($user_email != $reg_email){
        $sql = "UPDATE ".TABLE_PREFIX."_utilisateurs SET email=? WHERE login=?";
        if(grr_sql_command($sql,"ss",[protect_data_sql($reg_email),$user_id]) <0)
          $erreur = grr_sql_error();
      }
    }
    if(isset($erreur)&&(trim($erreur)!=''))
      fatal_error(0, get_vocab('message_records_error').$erreur);
    else 
      $msg .= "\\n".get_vocab('message_records');
    if (IsAllowedToModifyProfil() && ($champ_manquant))
      $msg .= "\\n".str_replace("\'","'",get_vocab('required'));
  }
  else
    $msg .= get_vocab('Erreur_lecture');
}
if (($valid == 'param')||($valid == 'reset'))
{
  $default_site = isset($_POST['id_site']) ? intval($_POST['id_site']) : NULL;
  $default_area = isset($_POST['id_area']) ? intval($_POST['id_area']) : NULL;
  $default_room = isset($_POST['id_room']) ? intval($_POST['id_room']) : NULL;
  $default_style = isset($_POST['default_css']) ? clean_input($_POST['default_css']) : NULL;
  $default_list_type = isset($_POST['area_item_format']) ? clean_input($_POST['area_item_format']) : NULL;
  $default_language = isset($_POST['default_language']) ? clean_input($_POST['default_language']) : NULL;
  $sql = "UPDATE ".TABLE_PREFIX."_utilisateurs
  SET default_site = '".protect_data_sql($default_site)."',
  default_area = '".protect_data_sql($default_area)."',
  default_room = '".protect_data_sql($default_room)."',
  default_style = '". protect_data_sql($default_style)."',
  default_list_type = '".protect_data_sql($default_list_type)."',
  default_language = '".protect_data_sql($default_language)."'
  WHERE login='".$user_id."'";
  if (grr_sql_command($sql) < 0)
    fatal_error(0, get_vocab('message_records_error').grr_sql_error());
  else
  {
    if (($default_site != '') && ($default_site !='0'))
      $_SESSION['default_site'] = $default_site;
    else
      $_SESSION['default_site'] = Settings::get('default_site');
    if (($default_area != '') && ($default_area !='0'))
      $_SESSION['default_area'] = $default_area;
    else
      $_SESSION['default_area'] = Settings::get('default_area');
    if (($default_room != '') && ($default_room !='0'))
      $_SESSION['default_room'] = $default_room;
    else
      $_SESSION['default_room'] = Settings::get('default_room');
    if ($default_style != '')
      $_SESSION['default_style'] = $default_style;
    else
      $_SESSION['default_style'] = Settings::get('default_css');
    if ($default_list_type != '')
      $_SESSION['default_list_type'] = $default_list_type;
    else
      $_SESSION['default_list_type'] = Settings::get('area_list_format');
    if ($default_language != '')
      $_SESSION['default_language'] = $default_language;
    else
      $_SESSION['default_language'] = Settings::get('default_language');
  }
}
if (($valid == 'pwd')&& IsAllowedToModifyMdp())
{
  $reg_password_a = isset($_POST['reg_password_a']) ? $_POST['reg_password_a'] : NULL;
  $reg_password1 = isset($_POST['reg_password1']) ? $_POST['reg_password1'] : NULL;
  $reg_password2 = isset($_POST['reg_password2']) ? $_POST['reg_password2'] : NULL;
  if (($reg_password_a != '') && ($reg_password1 != ''))
  {
    $test_md5 = $_SESSION['password'] == md5($reg_password_a);
    $test_hash = password_verify($reg_password_a, $_SESSION['password']);
    if ($test_md5 || $test_hash)
    {
      if ($reg_password1 != $reg_password2)
        $msg = get_vocab('wrong_pwd2');
      else
      {
        VerifyModeDemo();
        $reg_password1 = password_hash($reg_password1, PASSWORD_DEFAULT);
        $sql = "UPDATE ".TABLE_PREFIX."_utilisateurs SET password='".protect_data_sql($reg_password1)."' WHERE login='".$user_id."'";
        if (grr_sql_command($sql) < 0)
          fatal_error(0, get_vocab('update_pwd_failed') . grr_sql_error());
        else
        {
          $msg = get_vocab('update_pwd_succeed');
          $_SESSION['password'] = $reg_password1;
        }
      }
    }
    else
        $msg = get_vocab('wrong_old_pwd');
  }
  else 
      $msg = get_vocab('wrong_old_pwd');
}

// données utilisateur
$user=array();
$sql = "SELECT * FROM ".TABLE_PREFIX."_utilisateurs WHERE login='".$user_id."'";
$res = grr_sql_query($sql);
if ($res)
{
  $user = grr_sql_row_keyed($res, 0); // utilisateurs.login est unique
  grr_sql_free($res);
}
// paramètres par défaut
$default_site = (isset($user['default_site']) && ($user['default_site'] != '0') && ($user['default_site'] != ''))? $user['default_site'] : Settings::get('default_site');
$default_area = (isset($user['default_area']) && ($user['default_area'] != '0') && ($user['default_area'] != ''))? $user['default_area'] : Settings::get('default_area');
$default_room = (isset($user['default_room']) && ($user['default_room'] != '0') && ($user['default_room'] != ''))? $user['default_room'] : Settings::get('default_room');
$default_css = (isset($user['default_style']) && ($user['default_style'] != ''))? $user['default_style'] : Settings::get('default_css');
$default_list_type = (isset($user['default_list_type']) && ($user['default_list_type'] != ''))? $user['default_list_type'] : Settings::get('area_list_format');
$default_language = (isset($user['default_language']) && ($user['default_language'] != ''))? $user['default_language'] : Settings::get('default_language');
// préparation des onglets
$tabs = array();
// onglet Mes coordonnées (menu 'moi')
$tabs['moi'] = "";
  $mod_profil = IsAllowedToModifyProfil();
  $mod_email = IsAllowedToModifyEmail();
  $tabs['moi'] = '<div class="container">';
  $tabs['moi'] .= '<form class="form-horizontal" id="form_moi" action="my_account.php" method="post">';
  $tabs['moi'] .= '<div class="form-group">';
  $tabs['moi'] .= '<label class="control-label col-md-2 col-sm-3 col-xs-4" for="login">'.get_vocab('login').get_vocab('deux_points').'</label>';
  $tabs['moi'] .= '<div class="col col-md-4 col-sm-6 col-xs-8">';
  $tabs['moi'] .= '<input class="form-control" id="login" type="text" name="login" value="'.$user['login'].'" size="30" disabled/>';
  $tabs['moi'] .= '</div></div>';
  $tabs['moi'] .= '<div class="form-group">';
  $tabs['moi'] .= '<label class="control-label col-md-2 col-sm-3 col-xs-4" for="nom">'.get_vocab('last_name').get_vocab('deux_points').'*</label>';
  $tabs['moi'] .= '<div class="col col-md-4 col-sm-6 col-xs-8">';
  $tabs['moi'] .= '<input class="form-control" id="nom" type="text" name="reg_nom" value="';
  if ($user['nom'])
    $tabs['moi'] .= htmlspecialchars($user['nom']);
  $tabs['moi'] .= '"';
  if (!$mod_profil) 
    $tabs['moi'] .= ' disabled';
  $tabs['moi'] .= ' size="30" /></div>';
  $tabs['moi'] .= '</div>';
  $tabs['moi'] .= '<div class="form-group">';
  $tabs['moi'] .= '<label class="control-label col-md-2 col-sm-3 col-xs-4" for="prenom">'.get_vocab('first_name').get_vocab('deux_points').'*</label>';
  $tabs['moi'] .= '<div class="col col-md-4 col-sm-6 col-xs-8">';
  $tabs['moi'] .= '<input class="form-control" id="prenom" type="text" name="reg_prenom" value="';
  if ($user['prenom'])
    $tabs['moi'] .= htmlspecialchars($user['prenom']);
  $tabs['moi'] .= '"';
  if (!$mod_profil) 
    $tabs['moi'] .= ' disabled';
  $tabs['moi'] .= ' size="30" /></div>';
  $tabs['moi'] .= '</div>';
  $tabs['moi'] .= '<div class="form-group">';
  $tabs['moi'] .= '<label class="control-label col-md-2 col-sm-3 col-xs-4" for="email">'.get_vocab('mail_user').get_vocab('deux_points').'</label>';
  $tabs['moi'] .= '<div class="col col-md-4 col-sm-6 col-xs-8">';
  $tabs['moi'] .= '<input class="form-control" id="email" type="text" name="reg_email" value="';
  if ($user['email'])
    $tabs['moi'] .= htmlspecialchars($user['email']);
  $tabs['moi'] .= '"';
  if (!$mod_email) 
    $tabs['moi'] .= ' disabled';
  $tabs['moi'] .= ' autocomplete="off" size="30" /></div>';
  $tabs['moi'] .= '</div>';
  if ($user['statut'] == "utilisateur")
    $text_user_statut = get_vocab("statut_user");
  else if ($user['statut'] == "visiteur")
    $text_user_statut = get_vocab("statut_visitor");
  else if ($user['statut'] == "gestionnaire_utilisateur")
    $text_user_statut = get_vocab("statut_user_administrator");
  else if ($user['statut'] == "administrateur")
    $text_user_statut = get_vocab("statut_administrator");
  else
    $text_user_statut = $user['statut'];
  $tabs['moi'] .= '<div class="form-group">';
  $tabs['moi'] .= '<label class="control-label col-md-2 col-sm-3 col-xs-4" for="statut">'.get_vocab('statut').get_vocab('deux_points').'</label>';
  $tabs['moi'] .= '<div class="col col-md-4 col-sm-6 col-xs-8">';
  $tabs['moi'] .= '<input class="form-control" id="statut" type="text" name="reg_statut" value="'.$text_user_statut.'"';
  $tabs['moi'] .= ' disabled size="30" /></div>';
  $tabs['moi'] .= '</div>';
  $tabs['moi'] .= '<div id="fixe">
            <input type="hidden" name="valid" value="moi" />
            <input class="btn btn-primary" type="submit" value="'.get_vocab('save').'" />
            </div>';
  if ($mod_profil)
  {
    $tabs['moi'] .= '<p class="avertissement"><em>('.str_replace("\'","'",get_vocab('required')).')</em></p>';
    if ((trim($user['nom']) == "") || (trim($user['prenom']) == ''))
      $tabs['moi'] .= "\n".'      <h2 class="avertissement">'.get_vocab('nom_prenom_valides').'</h2>';
  }
  $tabs['moi'] .= "</form>";
  $tabs['moi'] .= "</div>";

// onglet Mes paramètres (menu 'param')
$tabs['param'] = 'param';
$tabs['param'] = '<h3>'.get_vocab('default_parameter_values_title').'</h3>';
$tabs['param'] .= '<div class="container">';
$tabs['param'] .= '<form class="form-horizontal" id="form_param" action="my_account.php" method="post">';
$tabs['param'] .= "\n".'<h4>'.get_vocab('explain_area_list_format').'</h4>';
$tabs['param'] .= '<div class="radio">
        <label><input type="radio" class="form-check-input" name="area_item_format" value="list" ';
if ($default_list_type == 'list')
  $tabs['param'] .= 'checked ';
$tabs['param'] .= ' />'.get_vocab('liste_area_list_format').'</label>
      </div>';
$tabs['param'] .= '<div class="radio">
        <label><input type="radio" class="form-check-input" name="area_item_format" value="select" ';
if ($default_list_type == 'select')
  $tabs['param'] .= 'checked  ';
$tabs['param'] .= ' />'.get_vocab('select_area_list_format').'</label>
        </div>';
$tabs['param'] .= '<div class="radio">
        <label><input type="radio" class="form-check-input" name="area_item_format" value="item" ';
if ($default_list_type == 'item')
  $tabs['param'] .= 'checked  ';
$tabs['param'] .= ' />'.get_vocab('item_area_list_format').'</label>
        </div> ';
/* Liste des sites */
if ($use_site == 'y')
{
  $tabs['param'] .= '<h4>'.get_vocab('explain_default_area_and_room_and_site').'</h4>';
  $tabs['param'] .= '<div class="row">
          <label class="control-label col-sm-3 col-xs-4" for="id_site">'.get_vocab('default_site').get_vocab('deux_points').'</label>
          <div class="col col-sm-4 col-xs-8">
            <select class="form-control" id="id_site" name="id_site" for="id_site" onchange="modifier_liste_domaines();modifier_liste_ressources(2)">
          <option value="-1">'.get_vocab('choose_a_site').'</option>'."\n";
  foreach($sites as $row)
  {
    $tabs['param'] .= '<option value="'.$row['id'].'"';
    if ($default_site == $row['id'])
      $tabs['param'] .= ' selected  ';
    $tabs['param'] .= '>'.htmlspecialchars($row['sitename']);
    $tabs['param'] .= '</option>'."\n";
  }
  $tabs['param'] .= '</select>
      </div>
    </div>';
}
else
{
  $tabs['param'] .= '<h4>'.get_vocab('explain_default_area_and_room').'</h4>';
  $tabs['param'] .= '<input type="hidden" id="id_site" name="id_site" value="-1" />';
}
/* Liste des domaines */
$tabs['param'] .= '<div id="div_liste_domaines">';
$tabs['param'] .= '</div>';
/* Liste des ressources */
$tabs['param'] .= '<div id="div_liste_ressources">';
$tabs['param'] .= '</div>';
/* Choix de la feuille de style par défaut */
$tabs['param'] .= '<h4>'.get_vocab('explain_css').'</h4>';
$tabs['param'] .= '<div class="row">
              <label class="control-label col-sm-3 col-xs-4" for="css">'.get_vocab('choose_css').'</label>
      <div class="col col-sm-4 col-xs-8">
        <select class="form-control" name="default_css" id="css">'."\n";
          $i = 0;
          while ($i < count($liste_themes))
          {
            $tabs['param'] .= '<option value="'.$liste_themes[$i].'"';
            if ($default_css == $liste_themes[$i])
              $tabs['param'] .= ' selected ';
            $tabs['param'] .= ' >'.encode_message_utf8($liste_name_themes[$i]).'</option>'."\n";
            $i++;
          }
          $tabs['param'] .= '</select>
      </div>
    </div>'."\n";
/* Choix de la langue */
$tabs['param'] .= '<h4>'.get_vocab('choose_language').'</h4>';
$tabs['param'] .= '<div class="row">
          <label class="control-label col-md-3 col-sm-3 col-xs-4" for="lang">'.get_vocab('choose_css').'</label>
          <div class="col col-md-4 col-sm-6 col-xs-8">
                  <select class="form-control" name="default_language" id="lang">'."\n";
                      $i = 0;
                      while ($i < count($liste_language))
                      {
                          $tabs['param'] .= '<option value="'.$liste_language[$i].'"';
                          if ($default_language == $liste_language[$i])
                              $tabs['param'] .= ' selected ';
                          $tabs['param'] .= ' >'.encode_message_utf8($liste_name_language[$i]).'</option>'."\n";
                          $i++;
                      }
                      $tabs['param'] .= '</select>
          </div>
       </div>';
$tabs['param'] .= '<div id="fixe">
          <div>
              <input type="hidden" name="valid" value="param" />
              <br />
              <input class="btn btn-primary" type="submit" value="'.get_vocab('save').'" />
          </div>
      </form>
      <!-- Formulaire de Reset des données -->
      <form id="reset" action="my_account.php" method="post">
          <div>
              <input type="hidden" name="valid" value="reset" />
              <input type="hidden" name="id_site" value="'.$reset_site.'" />
              <input type="hidden" name="id_area" value="'.$reset_area.'" />
              <input type="hidden" name="id_room" value="'.$reset_room.'" />
              <input type="hidden" name="default_css" value="" />
              <input type="hidden" name="area_item_format" value="" />
              <input type="hidden" name="default_language" value="" />
              <input class="btn btn-primary" type="submit" value="'.get_vocab('reset').'" />
          </div>
      </form>
      </div>
    </div>';

// onglet Mot de passe (menu 'pwd')
$tabs['pwd'] = '';
if (!IsAllowedToModifyMdp()){
  $tabs['pwd'] .= '<p class="">'.get_vocab('user_change_pwd_interdit').'</p>';
}
else {
  $tabs['pwd'] .= '<div class="container">';
  $tabs['pwd'] .= '<script type="text/javascript" src="./js/pwd_strength.js"></script>';
  $tabs['pwd'] .= '  <p>'.get_vocab('pwd_msg_warning').'</p>
          <form class="form-horizontal" id="form_pwd" action="my_account.php" method="post">
            <div class="form-group">
              <label class="control-label col-md-4 col-sm-6 col-xs-8" for="opwd">'.get_vocab('old_pwd').get_vocab('deux_points').'</label>
              <div class="col col-md-3 col-sm-4 col-xs-6">
              <input class="form-control" id="opwd" type="password" name="reg_password_a" size="20" required autocomplete="off" /></div>
            </div>
            <div class="form-group">
              <label class="control-label col-md-4 col-sm-6 col-xs-8" for="pwd1">'.get_vocab('new_pwd1').get_vocab('deux_points').'</label>
              <div class="col col-md-3 col-sm-4 col-xs-6">
              <input id="pwd1" class="form-control" type="password" name="reg_password1" size="20" 
              onkeyup="runPassword(this.value, \'pwd1\');" required autocomplete="off" /></div>
            </div>
            <div class="form-group">
              <div class="col col-md-4 col-sm-6 col-xs-8"><p class="text-right">'.get_vocab('pwd_strength').get_vocab('deux_points').'</p></div>
              <div class="col col-md-3 col-sm-4 col-xs-6">
                <div id="pwd1_text" style="font-size: 11px;"></div>
                <div id="pwd1_bar" style="font-size: 1px; height: 3px; width: 0px; border: 1px solid white;"></div>
              </div>
            </div>
            <div class="form-group">
              <label class="control-label col-md-4 col-sm-6 col-xs-8" for="pwd2">'.get_vocab('new_pwd2').get_vocab('deux_points').'</label>
              <div class="col col-md-3 col-sm-4 col-xs-6">
              <input class="form-control" id="pwd2" type="password" name="reg_password2" size="20" required autocomplete="off" /></div>
            </div>';
  $tabs['pwd'] .= '<div id="fixe">
            <input type="hidden" name="valid" value="pwd" />
            <input class="btn btn-primary" type="submit" value="'.get_vocab('save').'" />
          </div>';
  $tabs['pwd'] .= "  </form>
       </div>";
}

// onglet Mes connexions (menu 'conn')
$tabs['conn'] = 'conn';
// on commence par récupérer les données de connexion
$sql = "SELECT START, SESSION_ID, REMOTE_ADDR, USER_AGENT, REFERER, AUTOCLOSE, END FROM ".TABLE_PREFIX."_log WHERE LOGIN =? ORDER by START desc";
$res = grr_sql_query($sql,"s",[protect_data_sql($user_id)]);
if (!$res){
  $tabs['conn'] = grr_sql_error();
}
else {
  // affichage des résultats
  $tabs['conn'] = '<p>'.get_vocab("see_connexions_explain").'</p>';
  $tabs['conn'] .= '<table class="table table-bordered">
          <thead>
            <tr>
              <th class="col">
                '.get_vocab("begining_of_session").'
              </th>
              <th class="col">
                '.get_vocab("end_of_session").'
              </th>   
              <th class="col">
                '.get_vocab("ip_adress").'
              </th>
              <th class="col">
                '.get_vocab("navigator").'
              </th>
              <th class="col">
                '.get_vocab("referer").'
              </th>
            </tr>
          </thead>
          ';
  $tabs['conn'] .= "<tbody>";
  $now = time();
  foreach($res as $row)
  {
    $annee = substr($row['END'],0,4);
    $mois =  substr($row['END'],5,2);
    $jour =  substr($row['END'],8,2);
    $heures = substr($row['END'],11,2);
    $minutes = substr($row['END'],14,2);
    $secondes = substr($row['END'],17,2);
    $end_time = mktime($heures, $minutes, $secondes, $mois, $jour, $annee);
    $temp1 = '';
    $temp2 = '';
    if ($end_time > $now)
    {
      $temp1 = "<span style=\"color:green;\">";
      $temp2 = "</span>";
    }
    else if ($row['AUTOCLOSE'])
    {
      $temp1 = "<span style=\"color:red\">";
      $temp2 = "</span>";
    }
    $tabs['conn'] .= "<tr>\n";
    $tabs['conn'] .= "<td class=\"col\">".$temp1.$row['START'].$temp2."</td>";
    $tabs['conn'] .= "<td class=\"col\">".$temp1.$row['END'].$temp2."</td>\n";
    $tabs['conn'] .= "<td class=\"col\">".$temp1.$row['REMOTE_ADDR'].$temp2."</td>\n";
    $tabs['conn'] .= "<td class=\"col\">".$temp1.$row['USER_AGENT'].$temp2."</td>\n";
    $tabs['conn'] .= "<td class=\"col\">".$temp1.$row['REFERER'].$temp2."</td>\n";
    $tabs['conn'] .= "</tr>\n";
  }
  $tabs['conn'] .= "</tbody></table>";
}

// onglet Mes réservations (menu 'resa')
$tabs['resa'] = 'resa';
/* reportone met en forme une ligne du tableau des réservations à partir des données SQL et du paramètre $dformat
*/
function reportone(&$row, $dformat)
{
  global $enable_periods;
  $html = "";
  $html .= "<tr>";
    //Affichage de l'heure et de la durée de réservation
  if ($enable_periods == 'y')
    list($start_date, $start_time ,$duration, $dur_units) =  describe_period_span($row['start_time'], $row['end_time']);
  else
    list($start_date, $start_time ,$duration, $dur_units) = describe_span($row['start_time'], $row['end_time'], $dformat);
    // Date début réservation
  $html .= "<td>".$start_date . "</td>";
    // Heure début réservation
  $html .= "<td>".$start_time . "</td>";
    // Durée réservation
  $html .= "<td>".$duration ." ". $dur_units ."</td>";
    //Affiche "area"
  $area_nom = htmlspecialchars($row['area_name']);
  $html .= "<td>".$area_nom."</td>";
    //Affiche "room"
  $room_nom = htmlspecialchars($row['room_name']);
  if ($row['room_description'] != "")
    $titre_room_descript = "title=\"".htmlspecialchars($row['room_description'])."\"";
  else
    $titre_room_descript = "";
  $html .= "<td ".$titre_room_descript." >".$room_nom."</td>";
    // Breve description (title), avec un lien
  $breve_description = affichage_lien_resa_planning($row['name'],$row['id']);
  $breve_description = "<a href=\"view_entry.php?id=".$row['id']."&amp;mode=page\">". $breve_description . "</a>";
  $html .= "<td>".$breve_description."</td>\n";
    //Description complète
  if ($row['description'] != "")
    $description = nl2br(htmlspecialchars($row['description']));
  else
    $description = " ";
  $html .= "<td>". $description . "</td>\n";
    //Type de réservation
  $et = grr_sql_query1("SELECT type_name FROM ".TABLE_PREFIX."_type_area WHERE type_letter=?","s",[$row['type']]);
  if ($et == -1)
    $et = "?".$row['type']."?";
  $html .= "<td>".$et."</td>\n";
    //Affichage de la date de la dernière mise à jour
  $html .= "<td>". date_time_string($row['timestamp'],$dformat) . "</td>\n";
  $html .= "</tr>\n";
  return $html;
}
/* paramètres : $login = login de l'utilisateur, $span = 0 : toutes | 1 : à venir
*/
function mes_resas($login,$span,$dformat){
  $html = "";
  $sql = "SELECT distinct e.id, e.start_time, e.end_time, e.name, e.description, "
  . "e.type, e.beneficiaire, "
  .  grr_sql_syntax_timestamp_to_unix("e.timestamp")." as timestamp,"
  . " a.area_name, r.room_name, r.description as room_description, a.id as area_id, e.overload_desc, r.order_display, t.type_name"
  . ", e.beneficiaire_ext"
  . " FROM ".TABLE_PREFIX."_entry e, ".TABLE_PREFIX."_area a, ".TABLE_PREFIX."_room r, ".TABLE_PREFIX."_type_area t"
  . " WHERE e.room_id = r.id AND r.area_id = a.id"
  . " AND e.beneficiaire = ? ";
  if ($span)
    $sql .= "AND e.start_time >= ".time() ;
  $sql .= " AND  t.type_letter = e.type ";
  $sql .= "ORDER BY e.start_time ASC ";

  $res = grr_sql_query($sql,"s",[$login]);
  if (!$res)
    fatal_error(0, grr_sql_error());
  else{
    $nmatch = grr_sql_count($res);
    if($nmatch == 0)
      $html .= "<p><b>" . get_vocab("nothing_found") . "</b></p>\n";
    else
    {
      $html .= "<p><b>" . $nmatch . " "
      . ($nmatch == 1 ? get_vocab("entry_found") : get_vocab("entries_found"))
      .  "</b></p>\n";
      $html .= "<table class='table table-bordered table-condensed'>";
      $html .= '<thead><tr><th>Date de début</th><th>Heure</th><th>Durée :</th><th>Domaine</th><th>Ressource</th><th>Brève description</th><th>Description complète </th><th>Type</th><th>Dernière mise à jour</th></tr></thead>';
      $html .= '<tbody>';
      foreach($res as $row){
        $html .= reportone($row, $dformat);
      }
      $html .= '</tbody></table>';
    }
    grr_sql_free($res);
  }
  return $html;
}

$tabs['resa'] = get_vocab('resa_menu_explain');
$tabs['resa'] .= '<form class="form-inline" action="my_account.php" method="POST">'.PHP_EOL;
$tabs['resa'] .= '<input type="hidden" name="valid" value="resa" />'.PHP_EOL;
$tabs['resa'] .= '<input class="btn btn-light" type="submit" value="'.get_vocab('goto').'" />'.PHP_EOL;
$tabs['resa'] .= '<label class="radio-inline"><input type="radio" class="form-check-input" name="span" value=0';
if ($span == 0)
  $tabs['resa'] .= ' checked';
$tabs['resa'] .= ' />'.get_vocab('resas_toutes').'</label>';
$tabs['resa'] .= '<label class="radio-inline"><input type="radio" class="form-check-input" name="span" value=1';
if ($span == 1)
  $tabs['resa'] .= ' checked';
$tabs['resa'] .= ' />'.get_vocab('resas_a_venir').'</label>';
$tabs['resa'] .= '</form>'.PHP_EOL;
$tabs['resa'] .=  mes_resas($user_id,$span,$dformat);


start_page_w_header();
affiche_pop_up($msg);
// print_r($_POST);
?>
<script type="text/javascript" >
  function modifier_liste_domaines(){
    $.ajax({
      url: "my_account_modif_listes.php",
      type: "get",
      dataType: "html",
      data: {
        id_site: $('#id_site').val(),
        default_area : '<?php echo $default_area; ?>',
        session_login:'<?php echo $user_id; ?>',
        use_site:'<?php echo $use_site; ?>',
        type:'domaine',
      },
      success: function(returnData){
        $("#div_liste_domaines").html(returnData);
      },
      error: function(e){
        alert(e);
      }
    });
  }
  function modifier_liste_ressources(action){
    $.ajax({
      url: "my_account_modif_listes.php",
      type: "get",
      dataType: "html",
      data: {
        id_area:$('#id_area').val(),
        default_area : '<?php echo $default_area; ?>',
        default_room : '<?php echo $default_room; ?>',
        session_login:'<?php echo $user_id; ?>',
        use_site:'<?php echo $use_site; ?>',
        type:'ressource',
        action:+action,
        },
      success: function(returnData){
        $("#div_liste_ressources").html(returnData);
      },
      error: function(e){
        alert(e);
      }
    });
  }
</script>
<?php
echo '<div class="container">';
echo '  <h2>'.get_vocab('my_data').'</h2>';
echo '  <br>';
// Nav pills
echo '  <ul class="nav nav-pills" role="tablist">';
foreach($menus as $menu){
  echo $pills[$menu];
}
echo '  </ul>';
echo "<br/>";
// Tab panes
echo '<div class="tab-content">';
foreach($menus as $menu){
  echo $divs[$menu];
  echo $tabs[$menu];
  echo "</div>";
}
echo "</div>"; // fin des contenus
/* Au chargement de la page, on initialise les select */
echo '<script type="text/javascript">modifier_liste_domaines();</script>'."\n";
echo '<script type="text/javascript">modifier_liste_ressources(1);</script>'."\n";

echo '</div>'; // container
end_page();
?>