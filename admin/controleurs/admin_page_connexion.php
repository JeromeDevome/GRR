<?php
/**
 * admin_page_connexion.php
 * Interface permettant à l'administrateur la configuration de certains paramètres généraux
 * Ce script fait partie de l'application GRR.
 * Dernière modification : $Date: 2026-05-30 14:20$
 * @author    JeromeB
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

$grr_script_name = 'admin_page_connexion.php';

// Accès à la page
SecuAccess::CheckAccess(6, $back);

include('../include/import.class.php');

$trad       = $vocab;
$trad['TitrePage']     = get_vocab('admin_menu_connexion_externe');
$trad['SousTitrePage'] = get_vocab('admin_titre_page_connexion');
$msg        = '';
$dossier    = '../personnalisation/'.$gc_DossierImg.'/logos/';

$d['dossierLogo'] = $dossier;

// les variables attendues : array(type, valeur par défaut)
$form_vars = array(
    'p_submit'                 => array('int', 0),
    'p_disable_login'          => array('int', 0),
    'p_ip_autorise'            => array('string', ''),
    'p_horaireconnexionde'     => array('string', ''),
    'p_horaireconnexiona'      => array('string', ''),
    'p_sessionMaxLength'       => array('int', 30),     // en minutes
    'p_url_disconnect'         => array('string', ''),
    'p_connexion_echecs_max'   => array('int', 5),      // 0 : pas de blocage
    'p_connexion_duree_blocage'=> array('int', 15),     // en minutes
    'p_login_template'         => array('int', 1),
    'p_title_home_page'        => array('', ''), // HTML permis (affiché tel quel), comme en 4.6
    'p_message_home_page'      => array('', ''), // HTML permis (affiché tel quel sur la page de connexion), comme en 4.6
    'p_login_logo'             => array('int', 0),
    'p_login_nom'              => array('int', 0),
    'p_sup_img'                => array('int', 0),      // 1 : suppression de l'image de connexion
    'p_fct_crea_cpt'           => array('int', 0),
    'p_fct_crea_cpt_login'     => array('int', 1),
    'p_fct_crea_cpt_statut'    => array('int', 1),
    'p_fct_crea_cpt_captcha'   => array('int', 0),
    'p_fct_reinit_mdp'         => array('int', 0),
    'p_fct_reinit_mdp_captcha' => array('int', 0),
    'p_fct_reinit_mdp_duree'   => array('int', 60),     // en minutes
    'p_double_auth'            => array('int', 0),      // 0 : désactivée, 1 : facultative, 2 : administrateurs, 3 : tous
    'p_double_auth_confiance'  => array('int', 30)      // en jours, 0 : pas d'appareil de confiance
);
// récupération des valeurs des variables passées en paramètres
foreach($form_vars as $var => $params)
    $$var = SecuChaine::GetFormVarSecure($var, $params[0], $params[1]);

/** Accès & Droits **/
    if ($p_submit == 1) {

        // Désactivation de la connexion
        $settings_results[] = Settings::set2("disable_login", $p_disable_login);

        // Restriction iP
        $ctrlIp = true;
        if($p_ip_autorise != "")
            $ctrlIp = SecuChaine::ValideNetworkIp($p_ip_autorise);

        if ($ctrlIp == false)
            $settings_results[] = array(4, get_vocab('admin_msg_ip_autorise_format'));
        else
            $settings_results[] = Settings::set2("ip_autorise", $p_ip_autorise, true);

        // Heure de connexion
        $settings_results[] = Settings::set2("horaireconnexionde", $p_horaireconnexionde, true);
        $settings_results[] = Settings::set2("horaireconnexiona", $p_horaireconnexiona, true);

        // Durée de session
        if ($p_sessionMaxLength < 1)
            $p_sessionMaxLength = 30;
        $settings_results[] = Settings::set2("sessionMaxLength", $p_sessionMaxLength, true);

        // URL de déconnexion
        $settings_results[] = Settings::set2("url_disconnect", $p_url_disconnect, true);

        // Blocage après plusieurs échecs de connexion : nombre d'échecs (0 à 100, 0 = pas de blocage) et durée (1 à 1440 minutes)
        if ($p_connexion_echecs_max >= 0 && $p_connexion_echecs_max <= 100)
            $settings_results[] = Settings::set2("connexion_echecs_max", $p_connexion_echecs_max);
        else
            $settings_results[] = array(4, $trad['connexion_echecs_max_erreur']);

        if ($p_connexion_duree_blocage >= 1 && $p_connexion_duree_blocage <= 1440)
            $settings_results[] = Settings::set2("connexion_duree_blocage", $p_connexion_duree_blocage);
        else
            $settings_results[] = array(4, $trad['connexion_duree_blocage_erreur']);

    }

/** Apparence **/
    if ($p_submit == 1) {

        // Template de connexion
        $settings_results[] = Settings::set2("login_template", $p_login_template);

        // Titre de la page de connexion
        $settings_results[] = Settings::set2("title_home_page", $p_title_home_page);

        // Message de la page de connexion
        $settings_results[] = Settings::set2("message_home_page", $p_message_home_page);

        // Affichage du logo sur la page de connexion
        $settings_results[] = Settings::set2("login_logo", $p_login_logo);

        // Affichage du nom de l'établissement sur la page de connexion
        $settings_results[] = Settings::set2("login_nom", $p_login_nom);

        // Enregistrement de l'image de connexion
        if (!empty($_FILES['doc_file']['tmp_name']))
        {
            list($nomImage, $resultImport) = Import::Image($dossier, 'image_connexion');

            if($resultImport == ""){
                $settings_results[] = Settings::set2("image_connexion", $nomImage);
            } else {
                $settings_results[]= array(3, get_vocab('admin_msg_image_import_erreur').' '.$resultImport);
            }
        }
    }

    // Suppression de l'image de connexion
    if ($p_sup_img == 1 && Settings::get('image_connexion') != '') {
        SecuCsrf::ControlerEcriture('UPDATE '.TABLE_PREFIX.'_setting'); // jeton CSRF contrôlé avant d'effacer le fichier
        $ok1 = false;
        if ($f = @fopen("$dossier/.test", 'w')) {
            @fputs($f, '<'.'?php $ok1 = true; ?'.'>');
            @fclose($f);
            include "$dossier/.test";
        }
        if (!$ok1) {
            $settings_results[] = array(3, get_vocab('admin_msg_image_suppr_erreur'));
        } else {
            $nom_picture = $dossier.Settings::get('image_connexion');
            if (@file_exists($nom_picture)) {
                unlink($nom_picture);
            }
            $settings_results[] = Settings::set2("image_connexion", '');
        }
    }

/** Demande de création de compte **/
    if ($p_submit == 1) {

        // Activer lea fonction de création de compte
        $settings_results[] = Settings::set2("fct_crea_cpt", $p_fct_crea_cpt);

        // Identifiant par défaut
        $settings_results[] = Settings::set2("fct_crea_cpt_login", $p_fct_crea_cpt_login);

        // Statut par défaut
        $settings_results[] = Settings::set2("fct_crea_cpt_statut", $p_fct_crea_cpt_statut);

        // Activer le captcha pour la création de compte
        $settings_results[] = Settings::set2("fct_crea_cpt_captcha", $p_fct_crea_cpt_captcha);
    }

/** Réinitialisation du mot de passe par l'utilisateur **/
    if ($p_submit == 1) {
        $settings_results[] = Settings::set2("fct_reinit_mdp", $p_fct_reinit_mdp);
        $settings_results[] = Settings::set2("fct_reinit_mdp_captcha", $p_fct_reinit_mdp_captcha);

        // Durée de validité du lien (en minutes), entre 5 minutes et 24 heures
        if ($p_fct_reinit_mdp_duree >= 5 && $p_fct_reinit_mdp_duree <= 1440)
            $settings_results[] = Settings::set2("fct_reinit_mdp_duree", $p_fct_reinit_mdp_duree);
        else
            $settings_results[] = array(4, $trad['reinit_mdp_admin_duree_erreur']);
    }

/** Double authentification **/
    if ($p_submit == 1) {
        $doubleAuthOk = ($p_double_auth >= 0 && $p_double_auth <= 3);
        // Activation : un mail de contrôle doit partir, sinon plus personne ne pourrait se connecter
        if ($doubleAuthOk && $p_double_auth > 0 && (int)Settings::get('double_auth') === 0) {
            $compteAdmin = DoubleAuth::utilisateur(getUserName());
            if ($compteAdmin === null || $compteAdmin['email'] === '') {
                $doubleAuthOk = false;
                $settings_results[] = array(4, $trad['double_auth_admin_sans_email']);
            } elseif (!DoubleAuth::testerEnvoi($compteAdmin['email'])) {
                $doubleAuthOk = false;
                $settings_results[] = array(4, $trad['double_auth_admin_test_erreur']);
            } else
                $settings_results[] = array(2, str_replace('%email%', $compteAdmin['email'], $trad['double_auth_admin_test_ok']));
        }
        if ($doubleAuthOk)
            $settings_results[] = Settings::set2("double_auth", $p_double_auth, true);

        if ($p_double_auth_confiance >= 0 && $p_double_auth_confiance <= DoubleAuth::CONFIANCE_MAX)
            $settings_results[] = Settings::set2("double_auth_confiance", $p_double_auth_confiance);
        else
            $settings_results[] = array(4, $trad['double_auth_admin_confiance_erreur']);
    }

/** Résultat de l'enregistrement **/
if ($p_submit == 1){
    $d['settings_results'] = $settings_results;
}

/** Affichage de la page **/
if (!Settings::load()) {
    die(get_vocab('admin_msg_erreur_chargement_settings'));
}
$AllSettings = Settings::getAll();

echo $twig->render($page.'.twig', array('liensMenu' => $menuAdminT, 'liensMenuN2' => $menuAdminTN2, 'd' => $d, 'trad' => $trad, 'settings' => $AllSettings));

?>