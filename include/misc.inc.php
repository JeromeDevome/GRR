<?php
/**
 * misc.inc.php
 * fichier de variables diverses
 * Dernière modification : $Date: 2026-03-22 11:10$
 * @author    JeromeB & Laurent Delineau & Yan Naessens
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

// On trouve le fichier .gitattributes à la racine du projet alors c'est un projet git, sinon c'est un projet sans git
if (file_exists("../.gitattributes")) {
	$gm_gitHub = "-GitHub";
} else {
	$gm_gitHub = "";
}

################################
# Development information
#################################
$gm_grr_devel_url = "https://grr.devome.com/";

// Numéro de version actuel
# Format X.X.XRCX | exemples : 4.4.0a (alpha) ou 4.4.0b (beta) 4.4.0RC1 (Release Candidate) ou 4.4.0 (version OK)
$gm_version_grr = "5.0.0a";
# Version BDD, deux premirs chiffres = version majeur, les deux suivant la version, évolution de GRR, les 3 derniers une incrémentation à chaque changement
# Ex 0400003 : 3eme modification sur la branche 4.X.X
$gm_version_bdd = "0500000";
// Version repository (GitHub) GitHub-Master / Release-v4.0.0-beta.1 / Release-v4.0.0-RC.1 / Release-v4.0.0
$gm_versionReposite = "Release-v".$gm_version_grr.$gm_gitHub;

################################
# Configuration Requise
#################################
// Version PHP minimum
$gm_php_mini = "8.3.0";
// Version PHP maximum testé et validé par : JeromeB
$gm_php_max_valide = "8.6.1";
// Version PHP maximum qui est sensé fonctionné, si compatible avec toutes les versions à ce jour laisser vide
$gm_php_maxi = "";

// Version MySQL minimum
$gm_mysql_mini = "5.4.0";
// Version MySQL maximum testé et validé par : JeromeB
$gm_mysql_max_valide = "9.6.0";
// Version MySQL maximum qui est sensé fonctionné
$gm_mysql_maxi = "";


# Liste des tables
$gm_liste_tables = array(
	"_api_echec",
	"_api_token",
	"_area",
	"_area_periodes",
	"_calendar",
	"_calendrier_feries",
	"_connexion_echec",
	"_calendrier_jours_cycle",
	"_calendrier_vacances",
	"_correspondance_statut",
	"_demande_resa",
	"_double_auth_appareil",
	"_double_auth_code",
	"_entry",
	"_entry_moderate",
	"_files",
	"_groupes",
	"_j_group_area",
	"_j_group_room",
	"_j_group_site",
	"_j_groupadmin_area",
	"_j_groupadmin_room",
	"_j_groupadmin_site",
	"_j_mailuser_room",
	"_j_site_area",
	"_j_type_area",
	"_j_useradmin_area",
	"_j_useradmin_site",
	"_j_userbook_room",
	"_j_user_area",
	"_j_user_room",
	"_j_user_site",
	"_log",
	"_log_mail",
	"_log_resa",
	"_modulesext",
	"_overload",
	"_page",
	"_participants",
	"_repeat",
	"_room",
	"_setting",
	"_site",
	"_type_area",
	"_utilisateurs",
	"_utilisateurs_demandes",
	"_utilisateurs_groupes",
	);

# Liste des feuilles de style
$gm_liste_themes = array(
	"default",
    "grand_bleu",
	"vert",
	"violet",
	"orange",
	"bleu",
	"rouge",
	"rose",
	"fluo",
	"sombre",
	"perso"
	);

# Liste des noms des styles
$gm_liste_name_themes = array(
    "Defaut",
	"Grand bleu",
	"Verdoyant",
	"Violeta",
	"Orange Talmont",
	"Bleu Talmont",
	"Rouge Feu",
	"Roseline",
	"Jaune Fluo",
	"Dark Mode",
	"Personnalisé via l'admin"
	);

# Liste des langues (ordre alphabétique)
$gm_liste_language = array(
	"da-dk",
	"de-de",
	"el-gr",
	"en-gb",
	"es-es",
	"fi-fi",
	"fr-be",
	"fr-ca",
	"fr-ch",
	"fr-fr",
	"fr-lu",
	"it-it",
	"nl-nl",
	"pl-pl",
	"pt-pt",
	"sv-se"
	);

# Liste des noms des variables de config
$gm_config_variables = array(
	"gc_nb_year_calendar",
	"gc_correct_heure_ete_hiver",
	"gc_max_rep_entrys",
	"gc_unicode_encoding",
	"gc_use_function_mysql_real_escape_string",
	"gc_use_function_html_entity_decode",
	"gc_connexionAdminMAJ",
	"gc_restaureBBD",
	"gc_debug_flag",
	"gc_Recherche_MAJ",
	"gc_WarningBackup",
	"gc_WarningDossierInstall",
	"gc_WarningSSL",
	"gc_WarningVersionTest",
	"gc_upload_Module",
	"gc_nbMaxJoursLogConnexion",
	"gc_nbMaxJoursLogEmail",
	"gc_sso_super_admin",
	"gc_sso_restrictions",
	"gc_ldap_restrictions",
	"gc_imap_restrictions",
	"gc_fonction_mail_restrictions",
	"gc_Url_CAS_setFixedServiceURL",
	"gc_dbsys",
	"gc_structure",
	"gc_donnees",
	"gc_TailleMaxDocResa",
	);

// Liste des paramètres de la table setting, avec leur valeur par défaut
$gm_liste_settings = array(
	"acces_fiche_reservation" => "0",
	"ActiveModeDemo" => "0",
	"ActiveModeDiagnostic" => "0",
	"allow_my_connections" => "1",
	"allow_my_reservations" => "1",
	"allow_gestionnaire_modify_del" => "1",
	"allow_search_level" => "1",
	"allow_user_delete_after_begin" => "0",
	"allow_users_modify_affichage" => "2",
	"allow_users_modify_domaine" => "2",
	"allow_users_modify_email" => "2",
	"allow_users_modify_langue" => "2",
	"allow_users_modify_mdp" => "2",
	"allow_users_modify_telephone" => "2",
	"allow_users_modify_profil" => "2",
	"allow_users_modify_theme" => "2",
	"api_actif" => "0",
	"api_token_duree" => "30",
	"area_list_format" => "item",
	"authentification_obli" => "1",
	"automatic_mail" => "1",
	"backup_date" => "",
	"begin_bookings" => mktime(0, 0, 0, 1, 1, date('Y')),
	"cacher_lien_deconnecter" => "0",
	"calcul_plus_mois" => "1",
	"calcul_plus_mois2_all" => "1",
	"calcul_plus_semaine_all" => "1",
	"cas_port" => "",
	"cas_racine" => "",
	"cas_serveur" => "",
	"cas_version" => "CAS_VERSION_2_0",
	"company" => "Nom de votre organisation",
	"connexion_duree_blocage" => "15",
	"connexion_echecs_max" => "5",
	"ConvertLdapUtf8toIso" => "0",
	"default_css" => "default",
	"default_language" => "fr-fr",
	"default_report_days" => "30",
	"default_room" => "-1",
	"default_site" => "-1",
	"disable_login" => "0",
	"display_beneficiaire_ad" => "1",
	"display_beneficiaire_gr" => "1",
	"display_beneficiaire_nc" => "1",
	"display_beneficiaire_us" => "1",
	"display_beneficiaire_vi" => "1",
	"display_creator_ad" => "1",
	"display_creator_gr" => "1",
	"display_creator_nc" => "2",
	"display_creator_us" => "1",
	"display_creator_vi" => "2",
	"display_full_description_ad" => "1",
	"display_full_description_gr" => "1",
	"display_full_description_nc" => "1",
	"display_full_description_us" => "1",
	"display_full_description_vi" => "1",
	"display_horaires_ad" => "1",
	"display_horaires_gr" => "1",
	"display_horaires_nc" => "1",
	"display_horaires_us" => "1",
	"display_horaires_vi" => "1",
	"display_level_email" => "0",
	"display_level_view_entry" => "0",
	"display_short_description_ad" => "1",
	"display_short_description_gr" => "1",
	"display_short_description_nc" => "1",
	"display_short_description_us" => "1",
	"display_short_description_vi" => "1",
	"display_type_ad" => "1",
	"display_type_gr" => "1",
	"display_type_nc" => "1",
	"display_type_us" => "1",
	"display_type_vi" => "1",
	"double_auth" => "0",
	"double_auth_confiance" => "30",
	"end_bookings" => mktime(23, 59, 59, 12, 31, date('Y') + 3),
	"envoyer_email_avec_formulaire" => "0",
	"fct_crea_cpt" => "0",
	"fct_reinit_mdp" => "0",
	"fct_reinit_mdp_captcha" => "0",
	"fct_reinit_mdp_duree" => "60",
	"fct_drag_drop" => "0",
	"fct_echange_resa" => "0",
	"file" => "1",
	"firstversion" => "",
	"form_layout_centered" => "0",
	"fuseau_horaire" => "",
	"gestion_lien_aide" => "ext",
	"grr_mail_Bcc" => "0",
	"grr_mail_method" => "bloque",
	"grr_mail_Password" => "",
	"grr_mail_smtp" => "",
	"grr_mail_Username" => "",
	"grr_url" => "",
	"holidays_zone" => "A",
	"horaireconnexiona" => "",
	"horaireconnexionde" => "",
	"iframe_sites_autorises" => "",
	"imprimante" => "1",
	"ip_autorise" => "",
	"javascript_info_admin_disabled" => "0",
	"javascript_info_disabled" => "0",
	"jour_debut_Jours_Cycles" => "1",
	"jours_cycles_actif" => "0",
	"langues_dispo" => "de-de;en-gb;es-es;fr-fr;it-it",
	"ldap_champ_email" => "mail",
	"ldap_champ_nom" => "sn",
	"ldap_champ_prenom" => "givenname",
	"ldap_champ_recherche" => "uid",
	"legend" => "1",
	"legend_icones" => "1",
	"demande_resa_type" => "0",
	"admin_tdb_defaut" => "",
	"lien_aide" => "",
	"log_mail" => "0",
	"log_mail_jours" => "0",
	"login_logo" => "1",
	"login_nom" => "1",
	"login_template" => "1",
	"longueur_liste_ressources_max" => "20",
	"mail_contact_resa_captcha" => "0",
	"mail_destinataire" => "test@test.fr",
	"mail_etat_destinataire" => "0",
	"mail_user_destinataire" => "1",
	"mail_user_obligatoire" => "0",
	"mail_user_unique" => "0",
	"maj194_champs_additionnels" => "1",
	"maj195_champ_rep_type_grr_repeat" => "1",
	"maj196_qui_peut_reserver_pour" => "1",
	"menu_gauche" => "1",
	"message_home_page" => "En raison du caractère personnel du contenu, ce site est soumis à des restrictions utilisateurs. Pour accéder aux outils de réservation, identifiez-vous :",
	"module_multisite" => "0",
	"nb_calendar" => "1",
	"nextalertemailhebdo" => "1735686000",
	"nombre_jours_Jours_Cycles" => "1",
	"pass_leng" => "8",
	"pass_nb_ch" => "1",
	"pass_nb_maj" => "1",
	"pass_nb_min" => "1",
	"pass_nb_sp" => "1",
	"periodicite" => "1",
	"periodicite_hors_feries" => "1",
	"periodicite_hors_vacances" => "1",
	"pview_new_windows" => "1",
	"redirection_https" => "0",
	"select_date_directe" => "1",
	"sessionMaxLength" => "60",
	"show_courrier" => "0",
	"show_feries" => "0",
	"show_holidays" => "0",
	"smtp_allow_self_signed" => "false",
	"smtp_port" => "25",
	"smtp_secure" => "",
	"smtp_verify_depth" => "3",
	"smtp_verify_peer_name" => "true",
	"smtp_verify_peer" => "true",
	"sso_ac_corr_profil_statut" => "0",
	"sso_IsNotAllowedModify" => "0",
	"sso_redirection_accueil_grr" => "0",
	"technical_support_email" => "",
	"title_home_page" => "Gestion et Réservation de Ressources",
	"url_disconnect" => "",
	"use_fckeditor" => "1",
	"use_grr_url" => "0",
	"UserAllRoomsMaxBooking" => "-1",
	"verif_reservation_auto" => "0",
	"version" => $gm_version_bdd,
	"visu_fiche_description" => "0",
	"webmaster_email" => "",
	"webmaster_name" => "Webmestre de GRR"
);

# Compatibilité avec les version inférieures à 1.9.6
if ((!isset($table_prefix)) or ($table_prefix==''))
	$table_prefix="grr";
# Définition de TABLE_PREFIX
define("TABLE_PREFIX",$table_prefix);


################################################
# Configuration du planning : valeurs par défaut
# Une interface en ligne permet une configuration domaine par domaine de ces valeurs
################################################
# Resolution - quel bloc peut être réservé, en secondes
# remarque : 1800 secondes = 1/2 heure.
$resolution = 1800;

# Durée maximale de réservation, en minutes
# -1 : désactivation de la limite
$duree_max_resa = -1 ;

# Début et fin d'une journée : valeur entières uniquement de 0 à 23
# morningstarts doit être inférieur à  < eveningends.
$morningstarts = 8;
$eveningends   = 19;

# Minutes à ajouter à l'heure $eveningends pour avoir la fin réelle d'une journée.
# Examples: pour que le dernier bloc réservable de la journée soit 16:30-17:00, mettre :
# eveningends=16 et eveningends_minutes=30.
# Pour avoir une journée de 24 heures avec un pas de 15 minutes mettre :
# morningstarts=0; eveningends=23;
# eveningends_minutes=45; et resolution=900.
$eveningends_minutes = 0;

# Début de la semaine: 0 pour dimanche, 1 pou lundi, etc.
$weekstarts = 1;

# Format d'affichage du temps : valeur 0 pour un affichage « 12 heures » et valeur 1 pour un affichage  « 24 heure ».
$twentyfourhour_format = 1;
?>
