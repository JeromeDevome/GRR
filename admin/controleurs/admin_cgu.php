<?php
/**
 * admin_cgu.php
 * Interface permettant à l'administrateur la configuration de certains paramètres généraux
 * Ce script fait partie de l'application GRR.
 * Dernière modification : $Date: 2026-08-26 17:00$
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


$grr_script_name = "admin_cgu.php";

require_once("../include/pages.class.php");

$msg = "";

// Accès à la page
SecuAccess::CheckAccess(6, $back);

if (!Pages::load()) {
    die(get_vocab('admin_msg_erreur_chargement_pages'));
}

// les variables attendues : array(type, valeur par défaut)
$form_vars = array(
    'p_submit' => array('int', 0),
    'p_titre'  => array('string', ''),
    'p_CGU'    => array('', '')      // HTML de l'éditeur, non filtré
);
// récupération des valeurs des variables passées en paramètres
foreach($form_vars as $var => $params)
    $$var = SecuChaine::GetFormVarSecure($var, $params[0], $params[1]);

/** Enregistrement de la page **/
if ($p_submit == 1) {
	VerifyModeDemo();
    if (!Pages::set("cgu", $p_titre, $p_CGU))
        $msg = get_vocab('message_records_error')." : CGU<br />";
}
/**/


// Si pas de problème, message de confirmation
if ($p_submit == 1) {
    if ($msg == '') {
        $d['enregistrement'] = 1;
    } else{
        $d['enregistrement'] = $msg;
    }
}

$pages = Pages::getAll();

echo $twig->render($page.'.twig', array('liensMenu' => $menuAdminT, 'liensMenuN2' => $menuAdminTN2, 'd' => $d, 'trad' => $trad, 'settings' => $AllSettings, 'pages' => $pages));

?>