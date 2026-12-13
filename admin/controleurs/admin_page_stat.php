<?php
/**
 * admin_page_stat.php
 * Interface permettant à l'administrateur la configuration de certains paramètres généraux
 * Ce script fait partie de l'application GRR.
 * Dernière modification : $Date: 2026-05-30 17:30$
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

$grr_script_name = 'admin_page_stat.php';

// Accès à la page
SecuAccess::CheckAccess(6, $back);

// les variables attendues : type et valeur par défaut
$form_vars = array(
	'p_submit'              => array('int', 0),
	'p_allow_search_level'  => array('int', 0),
	'p_default_report_days' => array('int', 0)
);
// récupération des valeurs des variables passées en paramètres
foreach($form_vars as $var => $params)
	$$var = SecuChaine::GetFormVarSecure($var, $params[0], $params[1]);


/** Accès & Droits **/
    if ($p_submit == 1) {
       $settings_results[] = Settings::set2("allow_search_level", $p_allow_search_level);
    }

/** Apparence **/
    if ($p_submit == 1) {
        $settings_results[] = Settings::set2("default_report_days", $p_default_report_days);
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