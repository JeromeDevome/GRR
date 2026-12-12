<?php
/**
 * admin_module_config.php
 * Page d'administration générique des modules externes :
 * affiche la page "admin.php" d'un module actif (personnalisation/modules/<module>/admin.php)
 * Dernière modification : $Date: 2026-12-06 10:00$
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

$grr_script_name = "admin_module_config.php";

// Configuration des modules réservée aux administrateurs généraux
SecuAccess::CheckAccess(6, $back);

// Le module doit être un nom de dossier simple, actif, et fournir une page admin.php
$module = isset($_POST['m']) ? $_POST['m'] : (isset($_GET['m']) ? $_GET['m'] : '');
if (!is_string($module) || !preg_match('/^[A-Za-z0-9_-]+$/', $module)
	|| !in_array($module, Hook::Actifs(), true)
	|| !is_file('../personnalisation/modules/'.$module.'/admin.php'))
{
	showAccessDenied($back);
	exit();
}

$trad['TitrePage'] = 'Module';
$trad['SousTitrePage'] = 'Administration';
$d['moduleNom'] = $module;
$d['moduleContenu'] = '';      // HTML produit par le module (le module échappe lui-même ses données)
$d['enregistrement'] = 0;      // 1 = succès, 3 = erreur (message dans moduleMessage)
$d['moduleMessage'] = '';

include '../personnalisation/modules/'.$module.'/admin.php';

echo $twig->render('admin_module_config.twig', array('liensMenu' => $menuAdminT, 'liensMenuN2' => $menuAdminTN2, 'd' => $d, 'trad' => $trad, 'settings' => $AllSettings));
?>
