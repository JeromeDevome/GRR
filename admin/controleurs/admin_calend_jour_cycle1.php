<?php
/**
 * admin_calend_jour_cycle1.php
 * Interface permettant à l'administrateur la configuration des paramètres pour le module Jours Cycles
 * Ce script fait partie de l'application GRR
 * Dernière modification : $Date: 2017-12-16 14:00$
 * @author    Laurent Delineau & JeromeB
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

$grr_script_name = "admin_calend_jour_cycle1.php";

// Page réservée aux administrateurs généraux (la porte d'admin.php laisse passer les gestionnaires d'utilisateurs)
SecuAccess::CheckAccess(6, $back);

// les variables attendues : array(type, valeur par défaut)
$form_vars = array(
	'p_action'      => array('int', 0), // 1 : enregistrement
	'p_nombre_jours' => array('int', 0), // nombre de jours dans un cycle (1 à 20)
	'p_jour_debut'  => array('int', 0)  // numéro du jour qui commence le premier cycle
);
foreach ($form_vars as $var => $params)
	$$var = (int) SecuChaine::GetFormVarSecure($var, $params[0], $params[1]);

$trad['TitrePage'] = get_vocab('admin_calend_jour_cycle_titre');

if ($p_action == 1 && $_SERVER['REQUEST_METHOD'] === 'POST')
{
	VerifyModeDemo();
	if ($p_nombre_jours < 1 || $p_nombre_jours > 20 || $p_jour_debut < 1 || $p_jour_debut > $p_nombre_jours)
		$d['enregistrement'] = get_vocab('admin_calend_jour_cycle_debut_invalide');
	else
		$d['settings_results'] = array(
			Settings::set2('nombre_jours_Jours_Cycles', $p_nombre_jours),
			Settings::set2('jour_debut_Jours_Cycles', $p_jour_debut)
		);
}

$AllSettings = Settings::getAll();

echo $twig->render('admin_calend_jour_cycle1.twig', array('liensMenu' => $menuAdminT, 'liensMenuN2' => $menuAdminTN2, 'd' => $d, 'trad' => $trad, 'settings' => $AllSettings));
?>
