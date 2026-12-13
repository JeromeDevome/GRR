<?php
/**
 * admin_page_compte.php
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

$grr_script_name = 'admin_page_compte.php';

// Accès à la page
SecuAccess::CheckAccess(6, $back);

// les variables attendues : type et valeur par défaut
$form_vars = array(
	'p_submit'                      => array('int', 0),
	'p_allow_users_modify_profil'   => array('int', 0),
	'p_allow_users_modify_email'    => array('int', 0),
	'p_allow_users_modify_telephone' => array('int', 0),
	'p_allow_users_modify_mdp'      => array('int', 0),
	'p_allow_users_modify_affichage' => array('int', 0),
	'p_allow_users_modify_domaine'  => array('int', 0),
	'p_allow_users_modify_theme'    => array('int', 0),
	'p_allow_users_modify_langue'   => array('int', 0),
	'p_mail_user_obligatoire'       => array('int', 0),
	'p_mail_user_unique'            => array('int', 0),
	'p_pass_leng'                   => array('int', 0),
	'p_pass_nb_min'                 => array('int', 0),
	'p_pass_nb_maj'                 => array('int', 0),
	'p_pass_nb_ch'                  => array('int', 0),
	'p_pass_nb_sp'                  => array('int', 0),
	'p_pass_simple'                 => array('int', 0),
	'p_pass_change_conditions'      => array('int', 0),
	'p_allow_my_connections'        => array('int', 0),
	'p_allow_my_reservations'       => array('int', 0)
);
// récupération des valeurs des variables passées en paramètres
foreach($form_vars as $var => $params)
	$$var = SecuChaine::GetFormVarSecure($var, $params[0], $params[1]);

/** Accès & Droits **/
    if ($p_submit == 1) {

        // Un gestionnaire d'utilisateurs ne peut pas Autoriser ou non la modification de ces paramètres
        if(SecuAccess::UserLevel(getUserName(), -1, 'user') !=  1){
            $settings_results[] = Settings::set2("allow_users_modify_profil", $p_allow_users_modify_profil);
            $settings_results[] = Settings::set2("allow_users_modify_email", $p_allow_users_modify_email);
            $settings_results[] = Settings::set2("allow_users_modify_telephone", $p_allow_users_modify_telephone);
            $settings_results[] = Settings::set2("allow_users_modify_mdp", $p_allow_users_modify_mdp);
            $settings_results[] = Settings::set2("allow_users_modify_affichage", $p_allow_users_modify_affichage);
            $settings_results[] = Settings::set2("allow_users_modify_domaine", $p_allow_users_modify_domaine);
            $settings_results[] = Settings::set2("allow_users_modify_theme", $p_allow_users_modify_theme);
            $settings_results[] = Settings::set2("allow_users_modify_langue", $p_allow_users_modify_langue);
            $settings_results[] = Settings::set2("mail_user_obligatoire", $p_mail_user_obligatoire);
            if($p_mail_user_unique == 1){
                // Avant d'activer le paramètre, on vérifie qu'il n'y a pas d'adresse mail en double dans la base
                $sql = "SELECT email, COUNT(*) AS count FROM ".TABLE_PREFIX."_utilisateurs WHERE email <> '' GROUP BY email HAVING COUNT(*) > 1;";
                $res = grr_sql_query($sql);
                $test = grr_sql_count($res);
                if ($test > 0)
                    $settings_results[] = array(4, $trad['mail_user_unique_error_admin']);
                else
                    $settings_results[] = Settings::set2("mail_user_unique", $p_mail_user_unique);
            } else {
                $settings_results[] = Settings::set2("mail_user_unique", $p_mail_user_unique);
            }
            $settings_results[] = Settings::set2("allow_my_connections", $p_allow_my_connections);
            $settings_results[] = Settings::set2("allow_my_reservations", $p_allow_my_reservations);
        }
    }

/** Mot de passe **/
    if ($p_submit == 1) {

        if($p_pass_leng >= ($p_pass_nb_min + $p_pass_nb_maj + $p_pass_nb_ch + $p_pass_nb_sp))
        {
            if($p_pass_leng < 1)
                $p_pass_leng = 8;

                $settings_results[] = Settings::set2("pass_leng", $p_pass_leng);
                $settings_results[] = Settings::set2("pass_nb_min", $p_pass_nb_min);
                $settings_results[] = Settings::set2("pass_nb_maj", $p_pass_nb_maj);
                $settings_results[] = Settings::set2("pass_nb_ch", $p_pass_nb_ch);
                $settings_results[] = Settings::set2("pass_nb_sp", $p_pass_nb_sp);
        } else {
            $settings_results[] = array(4, $trad['pass_leng_error']);
        }

        $settings_results[] = Settings::set2("pass_simple", $p_pass_simple, true);
        $settings_results[] = Settings::set2("pass_change_conditions", $p_pass_change_conditions);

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