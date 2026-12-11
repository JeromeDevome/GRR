<?php
/**
 * admin_config2.php
 * Interface permettant à l'administrateur la configuration de certains paramètres généraux (accès et droits)
 * Ce script fait partie de l'application GRR
 * Dernière modification : $Date: 2026-12-10 17:48$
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
$grr_script_name = "admin_config2.php";

include "../include/admin.inc.php";

$back = (isset($_SERVER['HTTP_REFERER']))? htmlspecialchars_decode($_SERVER['HTTP_REFERER'], ENT_QUOTES) : "./admin_accueil.php" ;
$_SESSION['chemin_retour'] = "admin_accueil.php";
$day   = date("d");
$month = date("m");
$year  = date("Y");
check_access(6, $back);
$erreur = "";
// Nombre maximum de réservations (tous domaines confondus)
if (isset($_GET['UserAllRoomsMaxBooking']))
{
    settype($_GET['UserAllRoomsMaxBooking'],"integer");
    if ($_GET['UserAllRoomsMaxBooking']=='')
        $_GET['UserAllRoomsMaxBooking'] = -1;
    if ($_GET['UserAllRoomsMaxBooking']<-1)
        $_GET['UserAllRoomsMaxBooking'] = -1;
    if (!Settings::set("UserAllRoomsMaxBooking", $_GET['UserAllRoomsMaxBooking']))
        $erreur.= get_vocab('save_err')." UserAllRoomsMaxBooking !<br />";
}
// Type d'accès
if (isset($_GET['authentification_obli']))
{
    if (!Settings::set("authentification_obli", $_GET['authentification_obli']))
        $erreur.= get_vocab('save_err')." authentification_obli !<br />";
}
// Visualisation de la fiche de description d'une ressource.
if (isset($_GET['visu_fiche_description']))
{
    if (!Settings::set("visu_fiche_description", $_GET['visu_fiche_description']))
        $erreur.= get_vocab('save_err')." visu_fiche_description !<br />";
}
// Accès fiche de réservation d'une ressource.
if (isset($_GET['acces_fiche_reservation']))
{
    if (!Settings::set("acces_fiche_reservation", $_GET['acces_fiche_reservation']))
        $erreur.= get_vocab('save_err')." acces_fiche_reservation !<br />";
}
// Accès à la page d'édition d'une ressource
if (isset($_GET['acces_config']))
{
  if(!Settings::set("acces_config", $_GET['acces_config']))
    $erreur.=get_vocab("save_err")." acces_config !<br />";
}
// Accès à l'outil de recherche/rapport/stat
if (isset($_GET['allow_search_level']))
{
    if (!Settings::set("allow_search_level", $_GET['allow_search_level']))
        $erreur.= get_vocab('save_err')." allow_search_level !<br />";
}
// allow_user_delete_after_begin
if (isset($_GET['allow_user_delete_after_begin']))
{
    if (!Settings::set("allow_user_delete_after_begin", $_GET['allow_user_delete_after_begin']))
        $erreur.= get_vocab('save_err')." allow_user_delete_after_begin !<br />";
}
// allow_gestionnaire_modify_del
if (isset($_GET['allow_gestionnaire_modify_del']))
{
    if (!Settings::set("allow_gestionnaire_modify_del", $_GET['allow_gestionnaire_modify_del']))
        $erreur.= get_vocab('save_err')." allow_gestionnaire_modify_del !<br />";
}
$msg = "";
if (isset($_GET['ok']))
{
  if($erreur != "")
    $msg = $erreur;
  else
    $msg = get_vocab("message_records");
}
# print the page header
start_page_w_header("", "", "", $type="with_session",1);
affiche_pop_up($msg,"admin");
echo '<div class="row">';
// Affichage de la colonne de gauche
include "admin_col_gauche2.php";
echo "<div class='col-md-9 col-sm-8 col-xs-12'>";
echo "<h2>".get_vocab('admin_config2')."</h2>";
echo "<form action=\"./admin_config2.php\" method=\"get\" >\n";
// Type d'accès
# authentification_obli = 1 : il est obligatoire de se connecter pour accéder au site.
# authentification_obli = 0 : Il n'est pas nécessaire de se connecter pour voir les réservations mais la connexion est
# obligatoire si l'utilisateur veut réserver ou modifier une réservation
echo "<h3>".get_vocab("authentification_obli_msg")."</h3>\n";
echo "<div>";
echo "<input type='radio' class='form-check-input' name='authentification_obli' value='0' ";
if (Settings::get("authentification_obli") == '0')
    echo "checked";
echo " />&nbsp";
echo get_vocab("authentification_obli0")."\n";
echo "<br/>";
echo "<input type='radio' class='form-check-input' name='authentification_obli' value='1' ";
if (Settings::get("authentification_obli") == '1')
    echo "checked";
echo " />&nbsp";
echo get_vocab("authentification_obli1");
echo "</div>";
###########################################################
# Visualisation de la fiche de description d'une ressource.
###########################################################
# visu_fiche_description  = 0 : N'importe qui allant sur le site peut afficher la fiche de description d'une ressource, meme s'il n'est pas connecté
# visu_fiche_description  = 1 : Il faut obligatoirement se connecter pour voir la fiche de description d'une ressource, même en simple visiteur.
# visu_fiche_description  = 2 : Il faut obligatoirement se connecter et avoir le statut "utilisateur" pour voir la fiche de description d'une ressource
# visu_fiche_description  = 3 : Il faut obligatoirement se connecter et être au moins gestionnaire d'une ressource pour voir la fiche de description d'une ressource
# visu_fiche_description  = 4 : Il faut obligatoirement se connecter et être au moins administrateur du domaine pour voir la fiche de description d'une ressource du domaine.
# visu_fiche_description  = 5 : Il faut obligatoirement se connecter et être administrateur de site pour voir la fiche de description d'une ressource.
# visu_fiche_description  = 6 : Il faut obligatoirement se connecter et être administrateur général pour voir la fiche de description d'une ressource.
echo "<hr /><h3>".get_vocab("visu_fiche_description_msg")."</h3>\n";
echo "<div>\n";
echo "<input type='radio' class='form-check-input' name='visu_fiche_description' value='0' ";
if (Settings::get("visu_fiche_description") == '0')
    echo "checked";
echo " />&nbsp";
echo get_vocab("visu_fiche_description0")."<br/>";
echo "<input type='radio' class='form-check-input' name='visu_fiche_description' value='1' ";
if (Settings::get("visu_fiche_description") == '1')
    echo "checked";
echo " />&nbsp";
echo get_vocab("visu_fiche_description1")."<br/>";
echo "<input type='radio' class='form-check-input' name='visu_fiche_description' value='2' ";
if (Settings::get("visu_fiche_description") == '2')
    echo "checked";
echo " />&nbsp";
echo get_vocab("visu_fiche_description2")."<br/>";
echo "<input type='radio' class='form-check-input' name='visu_fiche_description' value='3' ";
if (Settings::get("visu_fiche_description") == '3')
    echo "checked";
echo " />&nbsp";
echo get_vocab("visu_fiche_description3")."<br/>";
echo "<input type='radio' class='form-check-input' name='visu_fiche_description' value='4' ";
if (Settings::get("visu_fiche_description") == '4')
    echo "checked";
echo " />&nbsp";
echo get_vocab("visu_fiche_description4")."<br/>";
if (Settings::get("module_multisite") == "Oui") {
  echo "<input type='radio' class='form-check-input' name='visu_fiche_description' value='5' ";
  if (Settings::get("visu_fiche_description") == '5')
    echo "checked";
  echo " />&nbsp";
  echo get_vocab("visu_fiche_description5")."<br/>";
}
echo "<input type='radio' class='form-check-input' name='visu_fiche_description' value='6' ";
if (Settings::get("visu_fiche_description") == '6')
    echo "checked";
echo " />&nbsp";
echo get_vocab("visu_fiche_description6");
echo "</div>\n";
###########################################################
# Visualisation de la fiche de réservation d'une ressource détaillée.
###########################################################
# acces_fiche_reservation  = 0 : N'importe qui allant sur le site, meme s'il n'est pas connecté
# acces_fiche_reservation  = 1 : Il faut obligatoirement se connecter, même en simple visiteur.
# acces_fiche_reservation  = 2 : Il faut obligatoirement se connecter et avoir le statut "utilisateur"
# acces_fiche_reservation  = 3 : Il faut obligatoirement se connecter et être au moins gestionnaire d'une ressource
# acces_fiche_reservation  = 4 : Il faut obligatoirement se connecter et être au moins administrateur du domaine
# acces_fiche_reservation  = 5 : Il faut obligatoirement se connecter et être administrateur de site
# acces_fiche_reservation  = 6 : Il faut obligatoirement se connecter et être administrateur général
echo "<hr /><h3>".get_vocab("acces_fiche_reservation_msg")."</h3>\n";
echo "<div>\n";
echo "<input type='radio' class='form-check-input' name='acces_fiche_reservation' value='0' ";
if (Settings::get("acces_fiche_reservation") == '0')
    echo "checked";
echo " />&nbsp";
echo get_vocab("visu_fiche_description0")."<br/>";
echo "<input type='radio' class='form-check-input' name='acces_fiche_reservation' value='1' ";
if (Settings::get("acces_fiche_reservation") == '1')
    echo "checked";
echo " />&nbsp";
echo get_vocab("visu_fiche_description1")."<br/>";
echo "<input type='radio' class='form-check-input' name='acces_fiche_reservation' value='2' ";
if (Settings::get("acces_fiche_reservation") == '2')
    echo "checked";
echo " />&nbsp";
echo get_vocab("visu_fiche_description2")."<br/>";
echo "<input type='radio' class='form-check-input' name='acces_fiche_reservation' value='3' ";
if (Settings::get("acces_fiche_reservation") == '3')
    echo "checked";
echo " />&nbsp";
echo get_vocab("visu_fiche_description3")."<br/>";
echo "<input type='radio' class='form-check-input' name='acces_fiche_reservation' value='4' ";
if (Settings::get("acces_fiche_reservation") == '4')
    echo "checked";
echo " />&nbsp";
echo get_vocab("visu_fiche_description4")."<br/>";
if (Settings::get("module_multisite") == "Oui") {
  echo "<input type='radio' class='form-check-input' name='acces_fiche_reservation' value='5' ";
  if (Settings::get("acces_fiche_reservation") == '5')
    echo "checked";
  echo " />&nbsp";
  echo get_vocab("visu_fiche_description5")."<br/>";
}
echo "<input type='radio' class='form-check-input' name='acces_fiche_reservation' value='6' ";
if (Settings::get("acces_fiche_reservation") == '6')
    echo "checked";
echo " />&nbsp";
echo get_vocab("visu_fiche_description6");
echo "</div>\n";
###########################################################
# Accès à la page de configuration d'une ressource.
###########################################################
# acces_config = 3 : Il faut obligatoirement se connecter et être au moins gestionnaire d'une ressource
# acces_config = 4 : Il faut obligatoirement se connecter et être au moins administrateur du domaine
# acces_config = 5 : Il faut obligatoirement se connecter et être administrateur de site
# acces_config = 6 : Il faut obligatoirement se connecter et être administrateur général
echo "<hr /><h3>".get_vocab("acces_config_msg")."</h3>\n";
echo "<div>\n";
echo "<input type='radio' class='form-check-input' name='acces_config' value='3' ";
if (Settings::get("acces_config") == '3')
    echo "checked";
echo " />&nbsp";
echo get_vocab("visu_fiche_description3")."<br/>";
echo "<input type='radio' class='form-check-input' name='acces_config' value='4' ";
if (Settings::get("acces_config") == '4')
    echo "checked";
echo " />&nbsp";
echo get_vocab("visu_fiche_description4")."<br/>";
if (Settings::get("module_multisite") == "Oui") {
  echo "<input type='radio' class='form-check-input' name='acces_config' value='5' ";
  if (Settings::get("acces_config") == '5')
    echo "checked";
  echo " />&nbsp";
  echo get_vocab("visu_fiche_description5")."<br/>";
}
echo "<input type='radio' class='form-check-input' name='acces_config' value='6' ";
if (Settings::get("acces_config") == '6')
    echo "checked";
echo " />&nbsp";
echo get_vocab("visu_fiche_description6");
echo "</div>\n";
// Définir le niveau d'accès à l'outil de recherche/rapport/stat #
# allow_search_level  = 0 : N'importe qui allant sur le site peut accéder à l'outil de recherche, même s'il n'est pas connecté
# allow_search_level  = 1 (valeur par défaut) : Il faut obligatoirement se connecter pour accéder à l'outil de recherche
# allow_search_level  = 2 : Il faut obligatoirement se connecter et avoir le statut "utilisateur" pour accéder à l'outil de recherche
# allow_search_level  = 5 : Il faut obligatoirement se connecter et être administrateur général pour accéder à l'outil de recherche.
echo "<hr /><h3>".get_vocab("allow_search_level_msg")."</h3>\n";
echo "<div>\n";
echo "<input type='radio' class='form-check-input' name='allow_search_level' value='0' ";
if (Settings::get("allow_search_level") == '0')
    echo "checked";
echo " />&nbsp";
echo get_vocab("allow_search_level0")."<br/>";
echo "<input type='radio' class='form-check-input' name='allow_search_level' value='1' ";
if (Settings::get("allow_search_level") == '1')
    echo "checked";
echo " />&nbsp";
echo get_vocab("allow_search_level1")."<br/>";
echo "<input type='radio' class='form-check-input' name='allow_search_level' value='2' ";
if (Settings::get("allow_search_level") == '2')
    echo "checked";
echo " />&nbsp";
echo get_vocab("allow_search_level2")."<br/>";
echo "<input type='radio' class='form-check-input' name='allow_search_level' value='6' ";
if (Settings::get("allow_search_level") == '6')
    echo "checked";
echo " />&nbsp";
echo get_vocab("allow_search_level5")."<br/>";
echo "</div>\n";
//Réservations décalées dans le temps
//Suppression/Modification de réservations
# allow_user_delete_after_begin = 0 : un utilisateur ne peut pas supprimer ou modifier une réservation en cours ni créer une réservation sur un créneau "entamé".
# allow_user_delete_after_begin = 1 : un utilisateur peut supprimer, modifier ou créer dans certaines conditions une réservation en cours (et dont il est bénéficiaire) et créer une réservation sur un créneau "entamé".
# allow_user_delete_after_begin = 2 : un utilisateur peut modifier dans certaines conditions une réservation en cours (et dont il est bénéficiaire) et créer une réservation sur un créneau "entamé" (mais pas supprimer ni créer) .
echo "<hr /><h3>".get_vocab("allow_user_delete_after_beginning_msg")."</h3>\n";
echo "<div>\n";
echo "<input type='radio' class='form-check-input' name='allow_user_delete_after_begin' value='0' ";
if (Settings::get("allow_user_delete_after_begin") == '0')
    echo "checked";
echo " />&nbsp";
echo get_vocab("allow_user_delete_after_beginning0")."<br/>";
echo "<input type='radio' class='form-check-input' name='allow_user_delete_after_begin' value='1' ";
if (Settings::get("allow_user_delete_after_begin") == '1')
    echo "checked";
echo " />&nbsp";
echo get_vocab("allow_user_delete_after_beginning1")."<br/>";
echo "<input type='radio' class='form-check-input' name='allow_user_delete_after_begin' value='2' ";
if (Settings::get("allow_user_delete_after_begin") == '2')
    echo "checked";
echo " />&nbsp";
echo get_vocab("allow_user_delete_after_beginning2")."<br/>";
echo "</div>\n";
//Modifications par un tiers
# allow_gestionnaire_modify_delete=0 : un gestionnaire d'une ressource ne peut pas supprimer ou modifier les réservation effectuées sur la ressource, sauf celles dont il est l'auteur.
# allow_gestionnaire_modify_delete=1 : un gestionnaire d'une ressource peut supprimer ou modifier n'importe quelle réservation effectuées sur la ressource
echo "<hr />\n";
echo "<div>\n";
echo "<input type='radio' class='form-check-input' name='allow_gestionnaire_modify_del' value='0' ";
if (Settings::get("allow_gestionnaire_modify_del") == '0')
    echo "checked";
echo " />&nbsp";
echo get_vocab("allow_gestionnaire_modify_del0")."<br/>";
echo "<input type='radio' class='form-check-input' name='allow_gestionnaire_modify_del' value='1' ";
if (Settings::get("allow_gestionnaire_modify_del") == '1')
    echo "checked";
echo " />&nbsp";
echo get_vocab("allow_gestionnaire_modify_del1");
echo "</div>\n";
// Nombre max de réservations (toutes ressources)
echo "<hr />\n";
echo "<div>\n";
echo get_vocab("max_booking")." ";
echo " - ".get_vocab("all_rooms")."&nbsp";
echo "<input type=\"number\" name=\"UserAllRoomsMaxBooking\" value=\"".Settings::get("UserAllRoomsMaxBooking")."\" min='-1' size=\"5\"/>\n";
echo "</div>\n";
echo "<p><input type=\"hidden\" name=\"page_config\" value=\"2\" />\n";
echo "<br /><br/><br/></p>";
echo "<div id=\"fixe\" style=\"text-align:center;\"><input class=\"btn btn-primary\" type=\"submit\" name=\"ok\" value=\"".get_vocab("save")."\" style=\"font-variant: small-caps;\"/></div>\n";
echo "</form>\n";
// fin de l'affichage de la colonne de droite et de la page
echo "</div>".PHP_EOL;
echo "</div>".PHP_EOL;
end_page();
?>
