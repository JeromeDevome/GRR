-- Structure et données initiales de GRR
-- Le préfixe grr_ est remplacé par celui choisi à l'installation.

-- grr_api_echec
DROP TABLE IF EXISTS grr_api_echec;
CREATE TABLE grr_api_echec (
	`ip` varchar(45) NOT NULL default '',
	`date` int(11) NOT NULL default '0',
	KEY `ip_date` (`ip`, `date`)
);

-- grr_api_token
DROP TABLE IF EXISTS grr_api_token;
CREATE TABLE grr_api_token (
	`id` int(11) NOT NULL AUTO_INCREMENT,
	`login` varchar(190) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL default '',
	`token_hash` char(64) NOT NULL,
	`empreinte` char(64) NOT NULL default '',
	`nom` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL default '',
	`date_creation` int(11) NOT NULL default '0',
	`date_utilisation` int(11) NOT NULL default '0',
	`date_expiration` int(11) NOT NULL default '0',
	`ip` varchar(45) NOT NULL default '',
	PRIMARY KEY (`id`),
	UNIQUE KEY `token_hash` (`token_hash`),
	KEY `login` (`login`)
);

-- grr_area
DROP TABLE IF EXISTS grr_area;
CREATE TABLE grr_area (
	`id` int(11) NOT NULL auto_increment,
	`area_name` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL default '',
	`access` char(1) NOT NULL default '',
	`order_display` smallint(6) NOT NULL default '0',
	`ip_adr` varchar(15) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL default '',
	`morningstarts_area` smallint(6) NOT NULL default '0',
	`eveningends_area` smallint(6) NOT NULL default '0',
	`duree_max_resa_area` INT NOT NULL default '-1',
	`resolution_area` INT NOT NULL default '0',
	`eveningends_minutes_area` smallint(6) NOT NULL default '0',
	`weekstarts_area` smallint(6) NOT NULL default '0',
	`twentyfourhour_format_area` smallint(6) NOT NULL default '0',
	`calendar_default_values` char(1) NOT NULL default 'y',
	`enable_periods` char(1) NOT NULL default 'n',
	`display_days` varchar(7) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL default 'yyyyyyy',
	`id_type_par_defaut` int(11) NOT NULL default '-1',
	`duree_par_defaut_reservation_area` INT NOT NULL DEFAULT '0',
	`max_booking` smallint(6) NOT NULL default '-1',
	`user_right` int(11) DEFAULT NULL,
	`access_file` int(1) DEFAULT NULL,
	`upload_file` int(11) DEFAULT NULL,
	`description_breve` smallint(1) DEFAULT '1',
	`description_complete` smallint(1) DEFAULT '0',
	`duree_max_periodicite` smallint(6) NOT NULL DEFAULT '-1',
	PRIMARY KEY (`id`)
);

-- grr_area_periodes
DROP TABLE IF EXISTS grr_area_periodes;
CREATE TABLE grr_area_periodes (
	`id_area` int(11) NOT NULL default '0',
	`num_periode` smallint(6) NOT NULL default '0',
	`nom_periode` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL default '',
	PRIMARY KEY (`id_area`, `num_periode`)
);

-- grr_calendar
DROP TABLE IF EXISTS grr_calendar;
CREATE TABLE grr_calendar (
	`DAY` int(11) NOT NULL default '0'
);

-- grr_calendrier_feries
DROP TABLE IF EXISTS grr_calendrier_feries;
CREATE TABLE grr_calendrier_feries (
	`DAY` int(11) NOT NULL DEFAULT '0'
);

-- grr_calendrier_jours_cycle
DROP TABLE IF EXISTS grr_calendrier_jours_cycle;
CREATE TABLE grr_calendrier_jours_cycle (
	`DAY` int(11) NOT NULL default '0',
	`Jours` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL default ''
);

-- grr_calendrier_vacances
DROP TABLE IF EXISTS grr_calendrier_vacances;
CREATE TABLE grr_calendrier_vacances (
	`DAY` int(11) NOT NULL DEFAULT '0'
);

-- grr_connexion_echec
DROP TABLE IF EXISTS grr_connexion_echec;
CREATE TABLE grr_connexion_echec (
	`ip` varchar(45) NOT NULL default '',
	`login` varchar(190) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL default '',
	`nb` smallint NOT NULL default '0',
	`date_dernier` int(11) NOT NULL default '0',
	`date_blocage` int(11) NOT NULL default '0',
	PRIMARY KEY (`ip`, `login`),
	KEY `login` (`login`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- grr_correspondance_statut
DROP TABLE IF EXISTS grr_correspondance_statut;
CREATE TABLE grr_correspondance_statut (
	`id` int(11) NOT NULL auto_increment,
	`code_fonction` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
	`libelle_fonction` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
	`statut_grr` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
	PRIMARY KEY (`id`)
);

-- grr_double_auth_appareil
DROP TABLE IF EXISTS grr_double_auth_appareil;
CREATE TABLE grr_double_auth_appareil (
	`id` char(64) NOT NULL,
	`login` varchar(190) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL default '',
	`empreinte` char(64) NOT NULL default '',
	`date_creation` int(11) NOT NULL default '0',
	`date_expiration` int(11) NOT NULL default '0',
	`ip` varchar(45) NOT NULL default '',
	`navigateur` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL default '',
	PRIMARY KEY (`id`),
	KEY `login` (`login`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- grr_double_auth_code
DROP TABLE IF EXISTS grr_double_auth_code;
CREATE TABLE grr_double_auth_code (
	`id` char(64) NOT NULL,
	`login` varchar(190) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL default '',
	`methode` varchar(50) NOT NULL default '',
	`code_hash` varchar(255) NOT NULL default '',
	`date_creation` int(11) NOT NULL default '0',
	`date_expiration` int(11) NOT NULL default '0',
	`date_envoi` int(11) NOT NULL default '0',
	`essais` smallint NOT NULL default '0',
	`envois` smallint NOT NULL default '0',
	PRIMARY KEY (`id`),
	KEY `login` (`login`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- grr_entry
DROP TABLE IF EXISTS grr_entry;
CREATE TABLE grr_entry (
	`id` int(11) NOT NULL auto_increment,
	`start_time` int(11) NOT NULL default '0',
	`end_time` int(11) NOT NULL default '0',
	`entry_type` int(11) NOT NULL default '0',
	`repeat_id` int(11) NOT NULL default '0',
	`room_id` int(11) NOT NULL default '1',
	`timestamp` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
	`create_by` varchar(190) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL default '',
	`beneficiaire_ext` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL default '',
	`beneficiaire` varchar(190) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL default '',
	`name` varchar(80) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL default '',
	`type` char(2) NOT NULL default 'A',
	`description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
	`statut_entry` char(1) NOT NULL default '-',
	`option_reservation` int(11) NOT NULL default '0',
	`overload_desc` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
	`moderate` tinyint(1) default '0',
	`jours` int(2) NOT NULL default '0',
	`clef` int(2) NOT NULL default '0',
	`courrier` int(2) NOT NULL default '0',
	`nbparticipantmax` int(11) NOT NULL default '0',
	`supprimer` tinyint(1) NOT NULL default '0',
	PRIMARY KEY (`id`),
	KEY `idxStartTime` (`start_time`),
	KEY `idxEndTime` (`end_time`),
	KEY `room_id` (`room_id`)
);

-- grr_entry_moderate
DROP TABLE IF EXISTS grr_entry_moderate;
CREATE TABLE grr_entry_moderate (
	`id` int(11) NOT NULL auto_increment,
	`login_moderateur` varchar(40) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL default '',
	`motivation_moderation` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
	`start_time` int(11) NOT NULL default '0',
	`end_time` int(11) NOT NULL default '0',
	`entry_type` int(11) NOT NULL default '0',
	`repeat_id` int(11) NOT NULL default '0',
	`room_id` int(11) NOT NULL default '1',
	`timestamp` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
	`create_by` varchar(190) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL default '',
	`beneficiaire_ext` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL default '',
	`beneficiaire` varchar(190) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL default '',
	`name` varchar(80) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL default '',
	`type` char(2) default NULL,
	`description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
	`statut_entry` char(1) NOT NULL default '-',
	`option_reservation` int(11) NOT NULL default '0',
	`overload_desc` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
	`moderate` tinyint(1) default '0',
	PRIMARY KEY (`id`),
	KEY `idxStartTime` (`start_time`),
	KEY `idxEndTime` (`end_time`)
);

-- grr_files
DROP TABLE IF EXISTS grr_files;
CREATE TABLE grr_files (
	`id` int(11) NOT NULL AUTO_INCREMENT,
	`id_entry` int(11) DEFAULT NULL,
	`file_name` varchar(50) DEFAULT NULL,
	`public_name` varchar(50) DEFAULT NULL,
	PRIMARY KEY (`id`)
);

-- grr_groupes
DROP TABLE IF EXISTS grr_groupes;
CREATE TABLE grr_groupes (
	`idgroupes` int(11) NOT NULL AUTO_INCREMENT,
	`nom` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
	`description` text NOT NULL,
	`archive` tinyint(1) NOT NULL DEFAULT '0',
	PRIMARY KEY (`idgroupes`)
);

-- grr_j_group_area
DROP TABLE IF EXISTS grr_j_group_area;
CREATE TABLE grr_j_group_area (
	`idgroupes` int NOT NULL,
	`id_area` int NOT NULL DEFAULT '0',
	PRIMARY KEY (`idgroupes`, `id_area`)
);

-- grr_j_group_room
DROP TABLE IF EXISTS grr_j_group_room;
CREATE TABLE grr_j_group_room (
	`idgroupes` int NOT NULL,
	`id_room` int NOT NULL DEFAULT '0',
	PRIMARY KEY (`idgroupes`, `id_room`)
);

-- grr_j_group_site
DROP TABLE IF EXISTS grr_j_group_site;
CREATE TABLE grr_j_group_site (
	`idgroupes` int NOT NULL,
	`id_site` int NOT NULL DEFAULT '0',
	PRIMARY KEY (`idgroupes`, `id_site`)
);

-- grr_j_groupadmin_area
DROP TABLE IF EXISTS grr_j_groupadmin_area;
CREATE TABLE grr_j_groupadmin_area (
	`idgroupes` int NOT NULL,
	`id_area` int NOT NULL DEFAULT '0',
	PRIMARY KEY (`idgroupes`, `id_area`)
);

-- grr_j_groupadmin_room
DROP TABLE IF EXISTS grr_j_groupadmin_room;
CREATE TABLE grr_j_groupadmin_room (
	`idgroupes` int NOT NULL,
	`id_room` int NOT NULL DEFAULT '0',
	PRIMARY KEY (`idgroupes`, `id_room`)
);

-- grr_j_groupadmin_site
DROP TABLE IF EXISTS grr_j_groupadmin_site;
CREATE TABLE grr_j_groupadmin_site (
	`idgroupes` int NOT NULL,
	`id_site` int NOT NULL DEFAULT '0',
	PRIMARY KEY (`idgroupes`, `id_site`)
);

-- grr_j_mailuser_room
DROP TABLE IF EXISTS grr_j_mailuser_room;
CREATE TABLE grr_j_mailuser_room (
	`login` varchar(190) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL default '',
	`id_room` int(11) NOT NULL default '0',
	`mail_resa` tinyint(1) NOT NULL DEFAULT '1',
	`mail_hebdo` tinyint(1) NOT NULL DEFAULT '0',
	PRIMARY KEY (`login`, `id_room`)
);

-- grr_j_site_area
DROP TABLE IF EXISTS grr_j_site_area;
CREATE TABLE grr_j_site_area (
	`id_site` int(11) NOT NULL default '0',
	`id_area` int(11) NOT NULL default '0',
	PRIMARY KEY (`id_site`, `id_area`)
);

-- grr_j_type_area
DROP TABLE IF EXISTS grr_j_type_area;
CREATE TABLE grr_j_type_area (
	`id_type` int(11) NOT NULL default '0',
	`id_area` int(11) NOT NULL default '0'
);

-- grr_j_user_area
DROP TABLE IF EXISTS grr_j_user_area;
CREATE TABLE grr_j_user_area (
	`login` varchar(190) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL default '',
	`id_area` int(11) NOT NULL default '0',
	`idgroupes` int(11) NOT NULL default '0',
	PRIMARY KEY (`login`, `id_area`, `idgroupes`)
);

-- grr_j_user_room
DROP TABLE IF EXISTS grr_j_user_room;
CREATE TABLE grr_j_user_room (
	`login` varchar(190) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL default '',
	`id_room` int(11) NOT NULL default '0',
	`idgroupes` int(11) NOT NULL default '0',
	PRIMARY KEY (`login`, `id_room`, `idgroupes`)
);

-- grr_j_user_site
DROP TABLE IF EXISTS grr_j_user_site;
CREATE TABLE grr_j_user_site (
	`login` varchar(190) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL default '',
	`id_site` int(11) NOT NULL default '0',
	`idgroupes` int(11) NOT NULL default '0',
	PRIMARY KEY (`login`, `id_site`, `idgroupes`)
);

-- grr_j_useradmin_area
DROP TABLE IF EXISTS grr_j_useradmin_area;
CREATE TABLE grr_j_useradmin_area (
	`login` varchar(190) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL default '',
	`id_area` int(11) NOT NULL default '0',
	`idgroupes` int(11) NOT NULL default '0',
	PRIMARY KEY (`login`, `id_area`, `idgroupes`)
);

-- grr_j_useradmin_site
DROP TABLE IF EXISTS grr_j_useradmin_site;
CREATE TABLE grr_j_useradmin_site (
	`login` varchar(190) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL default '',
	`id_site` int(11) NOT NULL default '0',
	`idgroupes` int(11) NOT NULL default '0',
	PRIMARY KEY (`login`, `id_site`, `idgroupes`)
);

-- grr_j_userbook_room
DROP TABLE IF EXISTS grr_j_userbook_room;
CREATE TABLE grr_j_userbook_room (
	`login` varchar(190) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL default '',
	`id_room` int(11) NOT NULL default '0',
	`idgroupes` int(11) NOT NULL default '0',
	PRIMARY KEY (`login`, `id_room`, `idgroupes`)
);

-- grr_log
DROP TABLE IF EXISTS grr_log;
CREATE TABLE grr_log (
	`LOGIN` varchar(190) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL default '',
	`START` datetime NOT NULL default '1970-01-01 00:00:00',
	`SESSION_ID` varchar(64) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL default '',
	`REMOTE_ADDR` varchar(40) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL default '',
	`USER_AGENT` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL default '',
	`REFERER` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL default '',
	`AUTOCLOSE` enum('0','1') NOT NULL default '0',
	`END` datetime NOT NULL default '1970-01-01 00:00:00',
	PRIMARY KEY (`SESSION_ID`, `START`)
);

-- grr_log_mail
DROP TABLE IF EXISTS grr_log_mail;
CREATE TABLE grr_log_mail (
	`idlogmail` int(11) NOT NULL AUTO_INCREMENT,
	`date` int(11) NOT NULL,
	`de` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
	`a` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
	`sujet` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
	`message` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
	`template` VARCHAR(50) NULL DEFAULT NULL,
	`idresa` int DEFAULT NULL,
	`type` tinyint DEFAULT NULL,
	`erreur` text COLLATE utf8mb4_unicode_ci NOT NULL,
	PRIMARY KEY (`idlogmail`)
);

-- grr_log_resa
DROP TABLE IF EXISTS grr_log_resa;
CREATE TABLE grr_log_resa (
	`idlogresa` bigint(20) NOT NULL AUTO_INCREMENT,
	`date` int(11) NOT NULL,
	`idresa` int(11) NOT NULL,
	`identifiant` varchar(100) NOT NULL,
	`action` tinyint(3) UNSIGNED NOT NULL,
	`infoscomp` text NOT NULL,
	PRIMARY KEY (`idlogresa`)
);

-- grr_modulesext
DROP TABLE IF EXISTS grr_modulesext;
CREATE TABLE grr_modulesext (
	`nom` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
	`actif` tinyint(1) NOT NULL DEFAULT '0',
	`version` INT(11) NOT NULL,
	PRIMARY KEY (`nom`)
);

-- grr_overload
DROP TABLE IF EXISTS grr_overload;
CREATE TABLE grr_overload (
	`id` int(11) NOT NULL auto_increment,
	`id_area` INT NOT NULL,
	`fieldname` VARCHAR(55) NOT NULL default '',
	`fieldtype` VARCHAR(25) NOT NULL default '',
	`fieldlist` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
	`obligatoire` CHAR( 1 ) DEFAULT 'n' NOT NULL,
	`affichage` CHAR( 1 ) DEFAULT 'n' NOT NULL,
	`confidentiel` CHAR( 1 ) DEFAULT 'n' NOT NULL,
	`overload_mail` CHAR( 1 ) DEFAULT 'n' NOT NULL,
	`mail_spec` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
	PRIMARY KEY (`id_area`, `fieldname`),
	UNIQUE KEY (`id`)
);

-- grr_page
DROP TABLE IF EXISTS grr_page;
CREATE TABLE grr_page (
	`nom` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
	`titre` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '',
	`valeur` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
	`systeme` tinyint(1) NOT NULL DEFAULT '0',
	`statutmini` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
	`lien` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
	`nouveauonglet` tinyint(1) NOT NULL DEFAULT '1',
	`ordre` smallint(6) NOT NULL DEFAULT '0',
	`emplacement` smallint(6) NOT NULL DEFAULT '1',
	PRIMARY KEY (`nom`)
);

-- grr_participants
DROP TABLE IF EXISTS grr_participants;
CREATE TABLE grr_participants (
	`id_participation` int(11) NOT NULL auto_increment,
	`idresa` int(11) NOT NULL,
	`timestamp` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
	`cree_par` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL default '',
	`beneficiaire` varchar(190) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL default '',
	`beneficiaire_ext` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL default '',
	`moderation` tinyint(1) NOT NULL default '0',
	PRIMARY KEY (`id_participation`)
);

-- grr_repeat
DROP TABLE IF EXISTS grr_repeat;
CREATE TABLE grr_repeat (
	`id` int(11) NOT NULL auto_increment,
	`start_time` int(11) NOT NULL default '0',
	`end_time` int(11) NOT NULL default '0',
	`rep_type` int(11) NOT NULL default '0',
	`end_date` int(11) NOT NULL default '0',
	`rep_opt` varchar(32) NOT NULL default '',
	`room_id` int(11) NOT NULL default '1',
	`timestamp` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
	`create_by` varchar(190) NOT NULL default '',
	`beneficiaire_ext` varchar(200) NOT NULL default '',
	`beneficiaire` varchar(190) NOT NULL default '',
	`name` varchar(80) NOT NULL default '',
	`type` char(2) NOT NULL default 'A',
	`description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
	`rep_num_weeks` tinyint(4) default '0',
	`overload_desc` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
	`jours` tinyint(2) NOT NULL default '0',
	`courrier` int(2) NOT NULL default '0',
	`nbparticipantmax` int(11) NOT NULL default '0',
	`vacances` tinyint(1) NOT NULL default '0',
	`feries` tinyint(1) NOT NULL default '0',
	PRIMARY KEY (`id`)
);

-- grr_room
DROP TABLE IF EXISTS grr_room;
CREATE TABLE grr_room (
	`id` int(11) NOT NULL auto_increment,
	`area_id` int(11) NOT NULL default '0',
	`room_name` varchar(60) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL default '',
	`description` varchar(60) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL default '',
	`capacity` int(11) NOT NULL default '0',
	`max_booking` smallint(6) NOT NULL default '-1',
	`statut_room` char(1) NOT NULL default '1',
	`show_fic_room` char(1) NOT NULL default 'n',
	`picture_room` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL default '',
	`comment_room` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
	`show_comment` CHAR(1) NOT NULL DEFAULT 'n',
	`delais_max_resa_room` smallint(6) NOT NULL default '-1',
	`delais_min_resa_room` mediumint NOT NULL default '0',
	`allow_action_in_past` char(1) NOT NULL default 'n',
	`dont_allow_modify` char(1) NOT NULL default 'n',
	`order_display` smallint(6) NOT NULL default '0',
	`delais_option_reservation` smallint(6) NOT NULL default '0',
	`type_affichage_reser` smallint(6) DEFAULT '0' NOT NULL,
	`moderate` tinyint(1) default '0',
	`qui_peut_reserver_pour` char(1) NOT NULL default '5',
	`active_ressource_empruntee` char(1) NOT NULL default 'y',
	`active_cle` char(1) NOT NULL default 'y',
	`active_participant` tinyint(1) NOT NULL DEFAULT '0',
	`inscription_participant` tinyint(1) NOT NULL DEFAULT '1',
	`nb_participant_defaut` smallint NOT NULL DEFAULT '0',
	`who_can_see` SMALLINT DEFAULT '0' NOT NULL,
	`booking_range` SMALLINT(6) NOT NULL DEFAULT '-1',
	`who_can_book` tinyint(1) NOT NULL DEFAULT '1',
	`confidentiel_resa` tinyint(1) NOT NULL DEFAULT '0',
	`couleur_active` tinyint(1) NOT NULL DEFAULT '0',
	`couleur_fond` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL default '#2ECC71',
	`couleur_texte` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL default '#000000',
	`couleur_icone` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL default '#000000',
	PRIMARY KEY (`id`)
);

-- grr_setting
DROP TABLE IF EXISTS grr_setting;
CREATE TABLE grr_setting (
	`NAME` varchar(32) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL default '',
	`VALUE` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
	PRIMARY KEY (`NAME`)
);

-- grr_site
DROP TABLE IF EXISTS grr_site;
CREATE TABLE grr_site (
	`id` int(11) NOT NULL AUTO_INCREMENT,
	`sitecode` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
	`sitename` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL default '',
	`access` CHAR(1) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT 'a',
	`adresse_ligne1` varchar(38) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
	`adresse_ligne2` varchar(38) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
	`adresse_ligne3` varchar(38) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
	`cp` varchar(5) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
	`ville` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
	`pays` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
	`tel` varchar(25) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
	`fax` varchar(25) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
	PRIMARY KEY (`id`),
	UNIQUE KEY `name` (`sitename`),
	UNIQUE KEY `code` (`sitecode`)
);

-- grr_type_area
DROP TABLE IF EXISTS grr_type_area;
CREATE TABLE grr_type_area (
	`id` int(11) NOT NULL auto_increment,
	`type_name` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL default '',
	`order_display` smallint(6) NOT NULL default '0',
	`couleur` smallint(6) NOT NULL default '0',
	`couleurhexa` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
	`couleurtexte` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL default '#000000',
	`couleuricone` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL default '#000000',
	`type_letter` char(2) NOT NULL default '',
	`disponible` VARCHAR(1) NOT NULL DEFAULT '2',
	PRIMARY KEY (`id`)
);

-- grr_utilisateurs
DROP TABLE IF EXISTS grr_utilisateurs;
CREATE TABLE grr_utilisateurs (
	`login` varchar(190) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL default '',
	`nom` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL default '',
	`prenom` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL default '',
	`password` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL default '',
	`changepwd` tinyint(1) NOT NULL DEFAULT '0',
	`email` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL default '',
	`telephone_mobile` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL default '',
	`telephone_fixe` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL default '',
	`statut` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL default '',
	`etat` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL default '',
	`default_site` smallint(6) NOT NULL default '0',
	`default_area` smallint(6) NOT NULL default '0',
	`default_room` smallint(6) NOT NULL default '0',
	`default_style` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL default '',
	`default_list_type` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL default '',
	`default_language` char(8) NOT NULL default '',
	`source` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL default 'local',
	`commentaire` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
	`desactive_mail` tinyint NOT NULL DEFAULT '0',
	`nb_tentative` tinyint NOT NULL DEFAULT '0',
	`date_blocage` int NOT NULL DEFAULT '0',
	`double_auth` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL default '',
	`popup` tinyint NOT NULL DEFAULT '0',
	`admin_tdb` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
	PRIMARY KEY (`login`)
);

-- grr_utilisateurs_demandes
DROP TABLE IF EXISTS grr_utilisateurs_demandes;
CREATE TABLE grr_utilisateurs_demandes (
	`idutilisateursdemandes` bigint(20) NOT NULL AUTO_INCREMENT,
	`nom` varchar(30) NOT NULL,
	`prenom` varchar(30) NOT NULL,
	`email` varchar(100) NOT NULL,
	`telephone` varchar(20) NOT NULL,
	`mdp` varchar(184) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
	`commentaire` text NOT NULL,
	`datedemande` date NOT NULL,
	`etat` tinyint(1) NOT NULL DEFAULT 0,
	`gestionnaire` varchar(40) NOT NULL DEFAULT '',
	`datechoix` date DEFAULT NULL,
	PRIMARY KEY (`idutilisateursdemandes`)
)DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- grr_demande_resa : demandes du formulaire de demande de réservation (contactresa), en attente de validation par un gestionnaire
-- statut : 0 en attente, 1 validée (réservation entry_id créée), 2 refusée
DROP TABLE IF EXISTS grr_demande_resa;
CREATE TABLE grr_demande_resa (
	`id` int(11) NOT NULL AUTO_INCREMENT,
	`date_demande` int(11) NOT NULL DEFAULT '0',
	`statut` tinyint(1) NOT NULL DEFAULT '0',
	`login` varchar(190) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '',
	`nom` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '',
	`prenom` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '',
	`email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '',
	`telephone` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '',
	`sujet` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
	`room_id` int(11) NOT NULL DEFAULT '0',
	`start_time` int(11) NOT NULL DEFAULT '0',
	`end_time` int(11) NOT NULL DEFAULT '0',
	`gestionnaire` varchar(190) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '',
	`date_traitement` int(11) NOT NULL DEFAULT '0',
	`motif` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
	`entry_id` int(11) NOT NULL DEFAULT '0',
	PRIMARY KEY (`id`),
	KEY `statut_room` (`statut`, `room_id`)
)DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- grr_utilisateurs_groupes
DROP TABLE IF EXISTS grr_utilisateurs_groupes;
CREATE TABLE grr_utilisateurs_groupes (
	`idutilisateursgroupes` bigint(20) NOT NULL AUTO_INCREMENT,
	`login` varchar(190) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
	`idgroupes` int(11) NOT NULL,
	PRIMARY KEY (`idutilisateursgroupes`),
	UNIQUE KEY `idutilisateurs` (`login`, `idgroupes`)
);

-- Données initiales
INSERT INTO grr_type_area VALUES (1, 'Cours', 1, 1, '#1abc9c', '#000000', '#000000', 'A', 2);
INSERT INTO grr_type_area VALUES (2, 'Réunion', 2, 2, '#C03000', '#000000', '#000000', 'B', 2);
INSERT INTO grr_type_area VALUES (3, 'Autre', 3, 3, '#4BB5C1', '#000000', '#000000', 'C', 2);
INSERT INTO grr_utilisateurs (`login`, `nom`, `prenom`, `password`, `changepwd`, `email`, `statut`, `etat`, `default_site`, `default_area`, `default_room`, `default_style`, `default_list_type`, `default_language`, `source`, `commentaire`, `desactive_mail`, `nb_tentative`, `date_blocage`, `popup`) VALUES ('ADMINISTRATEUR', 'Administrateur', 'grr', 'VariableInstal05', 0, 'VariableInstal06', 'administrateur', 'actif', 0, 0, 0, 'default', 'item', 'VariableInstal08','local', '', 0,0,0,0);
INSERT INTO grr_area (`id`, `area_name`, `access`, `order_display`, `ip_adr`, `morningstarts_area`, `eveningends_area`, `duree_max_resa_area`, `resolution_area`, `eveningends_minutes_area`, `weekstarts_area`, `twentyfourhour_format_area`, `calendar_default_values`, `enable_periods`, `display_days`, `id_type_par_defaut`, `duree_par_defaut_reservation_area`, `max_booking`) VALUES (1, 'Domaine 1', 'a', 0, '', 8, 19, -1, 1800, 0, 1, 1, 'n', 'n', 'yyyyyyy', -1, 1800, -1);
INSERT INTO grr_room (`id`, `area_id`, `room_name`, `description`, `capacity`, `max_booking`, `statut_room`, `show_fic_room`, `picture_room`, `comment_room`, `show_comment`, `delais_max_resa_room`, `delais_min_resa_room`, `allow_action_in_past`, `dont_allow_modify`, `order_display`, `delais_option_reservation`, `type_affichage_reser`, `moderate`, `qui_peut_reserver_pour`, `active_ressource_empruntee`, `active_cle`, `who_can_see`) VALUES (NULL, '1', 'Ressource 1', '', '0', '-1', '1', 'n', '', '', 'n', '-1', '0', 'n', 'n', '0', '0', '0', '0', '5', 'y', 'y', '0');
INSERT INTO grr_setting VALUES ('company', 'VariableInstal01');
INSERT INTO grr_setting VALUES ('firstversion', 'VariableInstal07');
INSERT INTO grr_setting VALUES ('grr_url', 'VariableInstal02');
INSERT INTO grr_setting VALUES ('technical_support_email', 'VariableInstal04');
INSERT INTO grr_setting VALUES ('webmaster_email', 'VariableInstal03');
INSERT INTO grr_page VALUES ('cgu', 'CGU', 'Les CGU', 0,'','',0,0,0);
INSERT INTO grr_page VALUES ('contactresa', 'contactresa', '', 0,'','',0,0,0);
INSERT INTO grr_page VALUES ('popup', 'Information', 'Test', 0, '1', '', 1, 0, 0);
