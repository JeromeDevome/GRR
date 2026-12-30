<?php
/**
 * config.inc.php
 * Fichier de configuration de GRR
 * Dernière modification : $Date: 2026-01-18 10:45$
 * @author    JeromeB & Laurent Delineau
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
 
### A LIRE ###
//! Il est préférable de pas modifier ce fichier, car celui-ci sera écrasé lors des mises à jours
//! Nous conseillons de creer un fichier dans le dossier peronnalisation en l'appelant "configperso.inc.php"
# Dans ce dernier ajouter les variables souhaitées avec les valeurs souhaitées, vos valeurs écraseront celles de ce fichier
##############

/*
Problème de sessions qui expirent prématurément :
Chez certains prestataires qui utilisent des serveurs en clustering, il arrive que les sessions expirent aléatoirement.
Une solution consiste à enregistrer les sessions PHP dans un autre répertoire que le répertoire par défaut.
Pour cela, il suffit de décommenter la ligne suivante (en supprimant le premier caractère #)
et en indiquant à la place de "le_chemin_de_stockage_de_la_session", l'emplacement du nouveau dossier de stockage des sessions.
*/
# ini_set ('session.save_path' , 'le_chemin_de_stockage_de_la_session');


/*
$gc_nb_year_calendar permet de fixer la plage de choix de l'année dans le choix des dates de début et fin des réservations
La plage s'étend de année_en_cours - $gc_nb_year_calendar à année_en_cours + $gc_nb_year_calendar
Par exemple, si on fixe $gc_nb_year_calendar = 5 et que l'on est en 2005, la plage de choix de l'année s'étendra de 2000 à 2010
*/
$gc_nb_year_calendar = 10;

# Avance en nombre d'heure du serveur sur les postes clients
# Le paramètre $correct_diff_time_local_serveur permet de corriger une différence d'heure entre le serveur et les postes clients
# Exemple : si Grr est installé sur un serveur configuré GMT+1 alors qu'il est utilisé dans un pays dont le fuseau horaire est GMT-5
# Le serveur a donc six heures d'avance sur les postes clients
# On indique alors : $correct_diff_time_local_serveur=6;
#$correct_diff_time_local_serveur= 2;

/* Paramétrage du fuseau horaire (imposer à GRR un fuseau horaire différent de celui du serveur)
 TZ (Time Zone) est une variable permettant de préciser dans quel fuseau horaire, GRR travaille.
 L'ajustement de cette variable TZ permet au programme GRR de travailler dans la zone de votre choix.
 la valeur à donner à TZ diffère d'un système à un autre (Windows, Linux, ...)
 Par exemple, sur un système Linux, si on désire retarder de 7 heures l'heure système de GRR, on aura :
 putenv("TZ=posix/Etc/GMT-7")
 Remarque : putenv() est la fonction php  qui permet de fixer la valeur d'une variable d'environnement.
 Cette valeur n'existe que durant la vie du script courant, et l'environnement initial sera restauré lorsque le script sera terminé.
 En résumé, pour activer cette fonctionnalité, décommentez la ligne suivante (en supprimant le premier caractère #,
 et remplacez -7 par +n ou -n où "n" est le nombre d'heures d'avance ou de retard de GRR sur l'heure système du serveur.
*/
// putenv("TZ=posix/Etc/GMT+0");
// putenv("TZ=America/Toronto");
/* pour compatibilité php >= 5.1.0 et php 7, on n'utilisera pas la fonction ptuenv et la constante TZ, mais la fonction 
date_default_timezone_set("votre_time_zone"); en remplaçant "votre_time_zone" par votre time zone, dont la liste est disponible ici :
http://php.net/manual/fr/timezones.php
*/
# Fuseau horaire par défaut : il peut aussi être choisi dans l'administration (Paramétrage général),
# ce choix est alors prioritaire sur celui-ci
date_default_timezone_set('Europe/Paris');


# Changement d'heure été<->hiver
# $gc_correct_heure_ete_hiver = 1 => GRR prend en compte les changements d'heure
# $gc_correct_heure_ete_hiver = 0 => GRR ne prend en compte les changements d'heure
# Par défaut ($gc_correct_heure_ete_hiver non définie) GRR prend en compte les changements d'heure.
$gc_correct_heure_ete_hiver = 1;

# Affichage d'un domaine par defaut en fonction de l'adresse IP de la machine cliente (voir documentation)
# Mettre 0 ou 1 pour désactiver ou activer la fonction dans la page de gestion des domaines
$gc_OptionIp = 1;

# Nom de la session PHP.
# Le nom de session fait référence à l'identifiant de session dans les cookies.
# Il ne doit contenir que des caractères alpha-numériques; si possible, il doit être court et descriptif.
# Normalement, vous n'avez pas à modifier ce paramètre.
# Mais si un navigateur est amené à se connecter au cours de la même session, à deux sites GRR différents,
# ces deux sites GRR doivent avoir des noms de session différents.
# Dans ce cas, il vous faudra changer la valeur GRR ci-dessous par une autre valeur.
$gc_SessionName = "GRR";

# Nombre maximum (+1) de réservations autorisés lors d'une réservation avec périodicité
$gc_max_rep_entrys = 365 + 1;

# Positionner la valeur $gc_unicode_encoding à 1 pour utiliser l'UTF-8 dans toutes les pages et dans la base
# Dans le cas contraire, les textes stockés dans la base dépendent des différents encodage selon la langue selectionnée par l'utilisateur
$gc_unicode_encoding = 1;

# Après installation de GRR, si vous avez le message "Fatal error: Call to undefined function: mysql_real_escape_string() ...",
# votre version de PHP est inférieure à 4.3.0.
# En effet, la fonction mysql_real_escape_string() est disponible à partir de la version 4.3.0 de php.
# Vous devriez mettre à jour votre version de php.
# Sinon, positionnez la variable suivante à "0"; (valeur par défaut = 1)
$gc_use_function_mysql_real_escape_string = 1;

# Apres installation de GRR, si vous avez le message "Fatal error: Call to undefined function: html_entity_decode() ...",
# votre version de PHP est inferieure a 4.3.0.
# En effet, la fonction html_entity_decode() est disponible a partir de la version 4.3.0 de php.
# Vous devriez mettre a jour votre version de php.
# Sinon, positionnez la variable suivante a "0"; (valeur par defaut = 1)
$gc_use_function_html_entity_decode = 1;

#Requiert Connexion pour mettre à jour la BDD || 0: non ; 1: oui - Defaut 1
$gc_connexionAdminMAJ = 1;

#L'admin peut restaurer une base depuis l'administration || 0: non ; 1: oui - Defaut 1
$gc_restaureBBD = 1;

# Définition de l'adresse mail expéditeur, prioritaire sur configuration || Defaut vide
$gc_MailExpediteur = "";

#Mode debug || 0: non ; 1: oui - Defaut 0
$gc_debug_flag = 0;

# Gestion de l'affichage des erreurs PHP dans l'interface d'administration || 0: non ; 1: oui - Defaut 0
$gc_DebugPHPadm = 0;

# Gestion de l'affichage des erreurs PHP dans l'interface utilisateur || 0: non ; 1: oui - Defaut 0
$gc_DebugPHPresa = 0;

# Mode développement de Symfony (barre de débogage, détail des erreurs), jamais sur un site public || 0: non ; 1: oui - Defaut 0
# A définir dans personnalisation/configperso.inc.php, sur une ligne simple : $gc_symfonyDebug = 1;
$gc_symfonyDebug = 0;

# Sécurité coockies "None", "Lax" ou "Strict" - Defaut "Strict"
# Peut être nécessaire de mettre "None" si GRR est utilisé dans un contexte de cross-site (ex: GRR intégré dans une iframe sur un autre site), ou Connexion SSO
$gc_SameSite = "Strict";

# Protection des formulaires contre les requêtes inter-sites (jeton CSRF) || 0: désactivée ; 1: journalisation seule ; 2: blocage - Defaut 1
# Sont contrôlés : les requêtes POST, et les écritures en base déclenchées par un lien (GET) dans l'administration et les pages d'action des réservations
# En mode 1, une requête sans jeton valide est traitée normalement et signalée dans le journal d'erreurs PHP (« GRR CSRF : »)
# En mode 2, elle est refusée (erreur 403). Passer en mode 2 une fois le journal sans signalement
$gc_csrf_mode = 2;

#Envois donnée stat sur le GRR sur le serveur grr.devome.com || 0: non ; 1: oui - Defaut 1
# Les données envoyés sont la version de GRR, la langue par défaut, aucune donnée personnel n'est envoyé (pas d'ip, pas de mail...), elles sont anomymes et ne peuvent faire le lien avec votre GRR
# Vous avez le choix de le désactiver mais le laissez actif cela nous permet de savoir comment nous pouvont maintenir les versions
$gc_EnvoisStatGRR = 1;
#Envois donnée stat du serveur sur le serveur grr.devome.com || 0: non ; 1: oui - Defaut 1
# Les données envoyés sont la version php, la version sql, l'os, aucune donnée personnel n'est envoyé (pas d'ip, pas de mail...), elles sont anomymes et ne peuvent faire le lien avec votre GRR
# Vous avez le choix de le désactiver mais le laissez actif cela nous permet de savoir comment maintenir les versions de GRR
# Si gEnvoisStatGRR = 0 alors dans les cas aucune donnée n'est envoyée
$gc_EnvoisServeur = 1;

#Rechercher des MAJ sur le serveur grr.devome.com || 0: non ; 1: oui - Defaut 1
$gc_Recherche_MAJ = 1;

# Identifiant du flux de news || Defaut Hkq45qzeuy74cw54sdf7
$gc_FluxNewsDevome = "Hkq45qzeuy74cw54sdf7";

#Activer la possibilité d'utiliser l'option forcer MAJ (le code $gc_codeMaj ou le mot de passe de la base est demandé) || 0: non ; 1: oui - Defaut 1
$gc_forcer_MAJ = 1;

# Code demandé par installation/maj.php avant de mettre à jour la base. Vide : le mot de passe de la base (connect.inc.php) est demandé
# À définir dans personnalisation/configperso.inc.php, jamais ici (ce fichier est remplacé à chaque mise à jour)
$gc_codeMaj = "";

#Possibilité d'upload de module || 0: non ; 1: oui - Defaut 1
$gc_upload_Module = 1;

#Module Actif
$gc_modulesActifs = array();

# Nb de jour maximum que l'on garde les logs de connexions, 0 = aucune limite
$gc_nbMaxJoursLogConnexion = 365;

# Nb de jour maximum que l'on garde les logs des mails envoyés, 0 = aucune limite
# L'administration (Serveur mail) permet de choisir une durée plus courte, jamais plus longue
$gc_nbMaxJoursLogEmail = 365;

# Algorithme de cryptage des comptes utilisateur, ne pas changer après installation sauf si reset des mots de passes. Défaut : ripemd320
$gc_algoPwd = 'ripemd320';

# Alerte dans l'administration si backup > 30jours, nous déconseillons de le désactiver sauf si les sauvegardes sont effectués via un autre moyen
# 0: alerte inactive ; 1: alerte active - Defaut 1
$gc_WarningBackup = 1;

# Alerte dans l'administration si le dossier d'installation est accessible, nous déconseillons de le désactiver sauf si vous avez mis en place une protection d'accès à ce dossier
# 0: alerte inactive ; 1: alerte active - Defaut 1
$gc_WarningDossierInstall = 1;

# Alerte dans l'administration si la version de test est utilisée, nous déconseillons de le désactiver sauf si vous êtes un utilisateur avancé et que vous comprenez les risques liés à l'utilisation d'une version de test en production
# 0: alerte inactive ; 1: alerte active - Defaut 1
$gc_WarningVersionTest = 1;

# Alerte dans l'administration si la connexion n'est pas sécurisée, nous déconseillons de le désactiver sauf si vous êtes un utilisateur avancé et que vous comprenez les risques liés à l'utilisation d'une connexion non sécurisée
# 0: alerte inactive ; 1: alerte active - Defaut 1
$gc_WarningSSL = 1;

##############################
# ANTI-FLOOD - ENVOIS DE MAIL #
##############################

#init nb mail
$gc_NbMail = 0;
#nb de mail max par chargement de page || -1 aucune limite, 0 blocage d'envois de mail, > 0 Nb max de mails - Defaut 30
$gc_MaxMail = 30;

################################
# Fonctions non documentées    #
################################

# Ci-dessous des fonctions non officielles (non documentées) de GRR
# En attendant qu'elles soient implémentées dans GRR avec une interface en ligne

# Vous pouvez indiquer ci-dessous les identifiant de plusieurs ressources qui seront réservables, même par un simple visiteur
# Par exemple la ligne suivante autorise les simples visiteurs à réserver les ressoures 8, 4 et 5 :
# $gc_id_room_autorise = array("8", "4", "5");
$gc_id_room_autorise = array();

# Possibilité de désactiver le bandeau supérieur dans le cas de simples visiteurs
# Pour se connecter il est alors nécessaire de se rendre directement à l'adresse du type http://mon-site.fr/grr/login
# Mettre ci-dessous $gc_desactive_bandeau_sup = 1;  pour désactiver le bandeau supérieur pour les simples visiteurs.
# Mettre ci-dessous $gc_desactive_bandeau_sup = 0;  pour ne pas désactiver le bandeau supérieur pour les simples visiteurs.
$gc_desactive_bandeau_sup = 0;


###################################
# Cas d'une authentification SSO  #
###################################

/*
$gc_sso_super_admin : false|true
Mettre la valeur du paramètre $gc_sso_super_admin à "true" pour rendre possible l'accès à la page login.php même si l'administrateur a coché dans l'interface en ligne le choix "Empêcher l'accès à la page de login".
*/
$gc_sso_super_admin = false;

/*
 $gc_sso_restrictions : false|true
 Mettre la valeur du paramètre $gc_sso_restrictions à "true" permet de cacher dans l'interface de GRR l'affichage de la rubrique "Configuration SSO"
*/
 $gc_sso_restrictions = false;

/*
 $gc_ldap_restrictions : false|true
 Mettre la valeur du paramètre $gc_ldap_restrictions à "true" permet de cacher dans l'interface de GRR l'affichage de la rubrique "Configuration LDAP"
*/
 $gc_ldap_restrictions = false;

/*
 $gc_imap_restrictions : false|true
 Mettre la valeur du paramètre $gc_imap_restrictions à "true" permet de cacher dans l'interface de GRR l'affichage de la rubrique "Configuration IMAP"
*/
 $gc_imap_restrictions = false;

/*
 $gc_fonction_mail_restrictions : false|true
 Mettre la valeur du paramètre $gc_fonction_mail_restrictions à "true" rend impossible la selection de la fonction "mail" du serveur pour l'envois de mail
*/
 $gc_fonction_mail_restrictions = false;

// Le paramètre $gc_Url_CAS_setFixedServiceURL est le paramètre utilisé dans la méthode phpCAS::setFixedServiceURL(), dans le fichier cas.inc.php
// Si ce paramètre est non vide, il sera utilisé par le service CAS
// Set the fixed URL that will be set as the CAS service parameter. When this method is not called, a phpCAS script uses its own URL.
 $gc_Url_CAS_setFixedServiceURL = '';

 // Liste des mots de passe faciles à éviter pour les comptes utilisateurs, en plus de ceux définis dans le fichier "most_used_passwords.txt"
 $gc_MdpFacile = array("", "devome", "grr", "mygrr", "grradmin", "grradmin123", "grr123", "admin", "admin123", "administrateur", "administrateur123", "administrator", "administrator123");

// Secours : true désactive la double authentification, quel que soit le réglage de l'administration
// (à placer dans personnalisation/configperso.inc.php si plus aucun administrateur ne reçoit son code)
 $gc_double_auth_desactive = false;

###################
# Database settings
###################

# Quel système de base de données : "pgsql"=PostgreSQL, "mysql"=MySQL
# Actuellement, GRR ne supporte que mysql.
$gc_dbsys = "mysql";
# Uncomment this to NOT use PHP persistent (pooled) database connections:
$gc_db_nopersist = 1;

################################
# Backup information
#################################
#true=sauvegarde la structure des tables
$gc_structure = true;
#true=sauvegarde les donnees des tables
$gc_donnees = true;
#clause INSERT avec nom des champs
$gc_insertComplet = false;

# Make sure notice errors are not reported
#error_reporting (E_ALL ^ E_NOTICE);

# Création d'un dossier personnalisation pour mettre tout fichiers importé modifié par les utilisateurs de GRR
$gc_DossierCss = "css";
$gc_DossierImg = "images";
$gc_DossierXml = "xml";
# Fichiers joints aux réservations : le nom doit se terminer par « docresa », sinon le .htaccess n'en bloque pas l'accès direct
$gc_DossierDoc = "docresa";
$gc_DossierLangue = "langue";

# Infos dans la partie admin
$gc_InfosServeur = true;
$gc_InfosDossier = true;

################################
# Taille maxi upload fichier import
#################################

$gc_TailleMaxDocResa = 5242880; // en octets (5 Mo)

################################
# Liens personnalisé admin
#################################

# Permet d'ajouter des liens dans le menu admin
# Niveau des droits, lien, icone
/*
Exemple :
$gc_menuAdminComplNiv1 = [
    [4, "admin_type", "fa fa-tags"],
	[6, "admin_overload", "fa fa-cogs"],
];
*/

$gc_menuAdminComplNiv1 = [];
$gc_menuAdminComplNiv2Parametrage = []; // affiché dans le groupe Système (ancien groupe Paramétrage)
$gc_menuAdminComplNiv2Structure = [];
$gc_menuAdminComplNiv2Calendriers = [];
$gc_menuAdminComplNiv2User = [];
$gc_menuAdminComplNiv2Droits = [];
$gc_menuAdminComplNiv2Resa = [];
$gc_menuAdminComplNiv2Mail = [];
$gc_menuAdminComplNiv2Apparence = [];
$gc_menuAdminComplNiv2Connexions = []; // groupe Authentification
$gc_menuAdminComplNiv2Divers = []; // groupe Système


if(file_exists('../personnalisation/configperso.inc.php'))
	include('../personnalisation/configperso.inc.php');
elseif(file_exists('personnalisation/configperso.inc.php'))
	include('personnalisation/configperso.inc.php');
?>