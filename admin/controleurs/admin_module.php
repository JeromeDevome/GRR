<?php
/**
 * admin_module.php
 * Interface permettant à l'administrateur la configuration des des modules (Jours Cycles, multisite, modules externes)
 * Ce script fait partie de l'application GRR
 * Dernière modification : $Date: 2026-12-12 14:30$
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
// Page réservée aux administrateurs généraux (contrôle propre à la page : la porte d'admin.php laisse passer les gestionnaires d'utilisateurs)
SecuAccess::CheckAccess(6, $back);

// les variables attendues et leur type
$form_vars = array(
	'p_activation' => array('alphanumeric', ''), // dossier du module externe à installer / activer / désactiver
	'p_ok' => array('int', 0), // 1 : soumission du formulaire d'import de module
);
// récupération des valeurs des variables passées en paramètres
foreach($form_vars as $var => $params)
    $$var = SecuChaine::GetFormVarSecure($var, $params[0], $params[1]);


$d['msgToast'] = "";

if (!Settings::load())
	die(get_vocab('admin_msg_erreur_chargement_settings'));

// Met à jour dans la BD le Jours/Cycles
if (isset($jours_cycles))
{
	if (Settings::get("jours_cycles_actif") == 1)
		$activeModuleInt = 0;
	else
		$activeModuleInt = 1;

	if (!Settings::set("jours_cycles_actif", $activeModuleInt))
		echo get_vocab('message_records_error')." : jours_cycles_actif<br />";
}




// Modules Externes

// Installation, Activation, Désactivation
if ($p_activation != '') {

	// Liste blanche : nom de dossier simple (filtré par GetFormVarSecure), existant dans personnalisation/modules (ni SQL, ni ../ possibles)
	$iter = $p_activation;
	if (!is_dir('../personnalisation/modules/'.$iter))
	{
		$iter = '';
		$d['enregistrement'] = 3;
		$d['msgToast'] = get_vocab('adm_cfg5_msg0');
	}

	$res = false;
	if ($iter != '')
	{
		$sql = "SELECT `nom`, `actif` FROM ".TABLE_PREFIX."_modulesext WHERE `nom` = ?;";
		$res = grr_sql_query($sql, "s", [(string)$iter]);
	}

	if ($res)
	{
		$nb = grr_sql_count($res);
		if($nb > 0){
			$row = grr_sql_row($res, 0);
			if($row[1] == 0){
				grr_sql_command("UPDATE ".TABLE_PREFIX."_modulesext SET actif = '1' WHERE `nom` = ?", "s", [(string)$iter]);
			} else{
				grr_sql_command("UPDATE ".TABLE_PREFIX."_modulesext SET actif = '0' WHERE `nom` = ?", "s", [(string)$iter]);
			}
		} else{
			if(is_file('../personnalisation/modules/'.$iter.'/installation.php') && is_file('../personnalisation/modules/'.$iter.'/infos.php')){
				include '../personnalisation/modules/'.$iter.'/installation.php';
				include '../personnalisation/modules/'.$iter.'/infos.php';
				Module::Installation($iter, $module_versionBDD);
				
			} else{
				$d['enregistrement'] = 3;
				$d['msgToast'] = get_vocab('adm_cfg5_msg0');
			}
		}
	}

}

// Import de module
if ($p_ok == 1 && $gc_upload_Module == 1) {
    // Enregistrement du logo
    //$_FILES['doc_file'] = isset($_FILES['doc_file']) ? $_FILES['doc_file'] : null;
    /* Test premier, juste pour bloquer les double extensions */
	if($_FILES['doc_file']['error'] > 0) {
        exit('Erreur n°'.$_FILES['file']['error']);
    }
    if (count(explode('.', $_FILES['doc_file']['name'])) > 2) {
		$d['enregistrement'] = 3;
        $d['msgToast'] .= get_vocab('adm_cfg5_err1');
    } elseif (preg_match("`\.([^.]+)$`", $_FILES['doc_file']['name'], $match)) {
        /* normalement, si on arrive ici l'image n'a qu'une extension */

        $ext = strtolower($match[1]);
        if ($ext != 'zip') {
			$d['enregistrement'] = 3;
            $d['msgToast'] .= get_vocab('adm_cfg5_err2');
        } else {
            /* deuxième test passé, l'extension est autorisée */

			if(is_uploaded_file($_FILES['doc_file']['tmp_name'])){
                /* je test si la destination est writable */
                $dest = '../temp/';
                $picturePath = $dest.$_FILES['doc_file']['name'];

                if (is_writable($dest)) {
                    /* je copie le logo pour valider avec la fonction move_uploaded_file */
                    $moveUploadReturn = move_uploaded_file($_FILES['doc_file']['tmp_name'], $picturePath);
                    if (!$moveUploadReturn) {
						$d['enregistrement'] = 3;
                        $d['msgToast'] .= get_vocab('adm_cfg5_err3d').$_FILES['doc_file']['name'].get_vocab('adm_cfg5_err3f');

                    } else {
						$zip = new ZipArchive;
						if ($zip->open($picturePath) === TRUE) {
							$zip->extractTo('../personnalisation/modules/');
							$zip->close();
						} else {
							$d['enregistrement'] = 3;
							$d['msgToast'] .= get_vocab('adm_cfg5_err8');
						}
						
                        $unlinkReturn = unlink($picturePath);
                        if (!$unlinkReturn) {
							$d['enregistrement'] = 3;
                            $d['msgToast'] = get_vocab('adm_cfg5_err9');
                        }
                    }

                } else {
					$d['enregistrement'] = 3;
                    $d['msgToast'] .= get_vocab('adm_cfg5_err5');
                }
			} else{
				$d['enregistrement'] = 3;
			    $d['msgToast'] .= get_vocab('adm_cfg5_err7');
			}
			
        }
    } elseif ($_FILES['doc_file']['name'] != '') {
		$d['enregistrement'] = 3;
        $d['msgToast'] .= get_vocab('adm_cfg5_err6');
    }
}


// Jour de Cycle
if (Settings::get("jours_cycles_actif") == 1)
	$d['dActiveJourCycle'] = 1;
else
	$d['dActiveJourCycle'] = 0;


// Multisite
if (Settings::get("module_multisite") == 1)
	$d['dActiveMultiSite'] = 1;
else
	$d['dActiveMultiSite'] = 0;

// Listes des modules Ext
$ligne = "";

$path = "../personnalisation/modules/"; // chemin vers le dossier
$iter = new DirectoryIterator($path);
$lienActivation = "";
$files = [];
$modulesext = array ();
foreach ($iter as $fileinfo) {
	if($fileinfo->isFile()) {

	} else {
		if($iter != "." && $iter != ".." && $iter != ""){
			$dossier = "".$iter;
			if(is_file('../personnalisation/modules/'.$dossier.'/infos.php')){
				$module_nom = "";
				include '../personnalisation/modules/'.$dossier.'/infos.php';
				if($module_nom != "") {

					if(isset($module_administrable) && $module_administrable == false)
					{
						$lienActivation = "";
						$activation = 0; // Non administrable

					}
					else
					{
						$sql = "SELECT `nom`, `actif` FROM ".TABLE_PREFIX."_modulesext WHERE `nom` = ?;";
						$res = grr_sql_query($sql, "s", [(string)$dossier]);
						if ($res)
						{
							$lienActivation = $dossier;
							$nb = grr_sql_count($res);
							if($nb > 0){
								$row = grr_sql_row($res, 0);
								
								if($row[1] == 0)
									$activation = 2; // Activer
								else
									$activation = 3; // Désactiver
							} else{
								$activation = 1; // Installer
							}
						}
					}

					$modulesext[] = array('nom' => $module_nom, 'dossier' => $dossier, 'description' => $module_description, 'version' => $module_version, 'auteur' => $module_autheur, 'copyright' => $module_copyright, 'activation' => $activation, 'lienActivation' => $lienActivation, 'configurable' => ($activation == 3 && is_file('../personnalisation/modules/'.$dossier.'/admin.php')));

				} else{
					$modulesext[] = array('nom' => '', 'dossier' => $dossier, 'description' => get_vocab('admin_msg_module_illisible'), 'version' => "", 'auteur' => "", 'copyright' => "", 'activation' => "");
					$activation = 4; // Impossible
					$lienActivation = "#";
				}
			}
			unset($infosModule);
		}
	}
}
unset($iter);

// Recherche des mises à jour des modules externes (désactivable par $gc_Recherche_MAJ)
$majModules = AdminFonctions::RechercheMajModules(AdminFonctions::DescripteursMajModules());
foreach ($modulesext as $i => $module) {
	$modulesext[$i]['maj'] = $majModules[$module['dossier']] ?? null;
}

// Formulaire import module
$d['upload_Module'] = $gc_upload_Module;

echo $twig->render($page.'.twig', array('liensMenu' => $menuAdminT, 'liensMenuN2' => $menuAdminTN2, 'd' => $d, 'trad' => $trad, 'settings' => $AllSettings, 'modulesext' => $modulesext));

?>