<?php
/**
 * admin_open_mysql.php
 * Restauration de la base à partir d'un fichier de sauvegarde GRR (admin_save_mysql.php)
 * Étape 1 : envoi du fichier, contrôle et affichage de son en-tête
 * Étape 2 : confirmation (p_confirmer=1) et exécution des requêtes
 * Dernière modification : $Date: 2026-12-12 19:30$
 * @author    JeromeB & Laurent Delineau & Sylvain Payeur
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

$grr_script_name = "admin_open_mysql.php";

SecuAccess::CheckAccess(6, $back);
VerifyModeDemo();

// les variables attendues et leur type
$form_vars = array(
	'p_confirmer' => array('int', 0), // 1 : lancer la restauration du fichier envoyé à l'étape 1
);
// récupération des valeurs des variables passées en paramètres
foreach($form_vars as $var => $params)
    $$var = SecuChaine::GetFormVarSecure($var, $params[0], $params[1]);

// Le fichier en attente de confirmation n'est connu que par la session : aucun chemin ne transite par l'URL
$fichierAttente = isset($_SESSION['grr_restauration']) ? $_SESSION['grr_restauration'] : NULL;
$prefixeTemp = rtrim(str_replace('\\', '/', sys_get_temp_dir()), '/').'/grr_restauration_';

/**
 * Supprime le fichier en attente de restauration
 */
function restauration_abandon()
{
	if (isset($_SESSION['grr_restauration']['chemin']) && is_file($_SESSION['grr_restauration']['chemin']))
		@unlink($_SESSION['grr_restauration']['chemin']);
	unset($_SESSION['grr_restauration']);
}

$d['etat'] = 'alert-danger';
$d['fa'] = 'fa fa-ban';
$d['nomFichier'] = '';
$d['message'] = '';
$d['infos'] = array(); // en-tête du fichier de sauvegarde
$d['erreurs'] = array(); // requêtes en erreur
$d['confirmer'] = false;
$d['termine'] = false;

if ($gc_restaureBBD != 1)
	$d['message'] = get_vocab('admin_open_mysql_desactive');
elseif ($p_confirmer == 1)
{
	// Étape 2 : restauration
	if (!$fichierAttente || strpos($fichierAttente['chemin'], $prefixeTemp) !== 0 || !is_file($fichierAttente['chemin']) || !($file = fopen($fichierAttente['chemin'], 'r')))
	{
		restauration_abandon();
		$d['message'] = get_vocab('admin_open_mysql_aucune_attente');
	}
	else
	{
		$d['nomFichier'] = $fichierAttente['nom'];
		$nbRequetes = 0;
		while (!feof($file))
		{
			$line = fgets($file);
			if ($line === false)
				break;
			// une requête peut s'étendre sur plusieurs lignes, jusqu'au « ; »
			while ($line !== '' && $line[0] != '#' && !stristr($line, ';') && !feof($file))
				$line .= fgets($file);
			if (trim($line) === '')
				continue;
			$nbRequetes++;
			if (!grr_sql_query($line))
				$d['erreurs'][] = $line;
		}
		fclose($file);
		restauration_abandon();

		$d['termine'] = true;
		$d['message'] = str_replace('%nb%', $nbRequetes, get_vocab('admin_open_mysql_termine')).' ';
		if (count($d['erreurs']) > 0)
		{
			$d['message'] .= str_replace('%nb%', count($d['erreurs']), get_vocab('admin_open_mysql_avec_erreurs'));
			$d['etat'] = 'alert-warning';
			$d['fa'] = 'fa fa-exclamation-triangle';
		}
		else
		{
			$d['message'] .= get_vocab('admin_open_mysql_sans_erreur');
			$d['etat'] = 'alert-success';
			$d['fa'] = 'fa fa-check';
		}
	}
}
else
{
	// Étape 1 : contrôle du fichier envoyé
	restauration_abandon(); // un nouvel envoi remplace un éventuel fichier en attente
	$sql_file = isset($_FILES['sql_file']) ? $_FILES['sql_file'] : NULL;

	if (!$sql_file || $sql_file['error'] == UPLOAD_ERR_NO_FILE || $sql_file['name'] == '')
		$d['message'] = get_vocab('admin_import_users_csv11');
	elseif ($sql_file['error'] != UPLOAD_ERR_OK || !is_uploaded_file($sql_file['tmp_name']))
		$d['message'] = get_vocab('admin_open_mysql_lecture');
	else
	{
		$d['nomFichier'] = basename($sql_file['name']);

		// Types MIME acceptés pour les fichiers SQL
		$allowed_mimes = array('text/plain', 'text/x-sql', 'application/sql', 'application/x-sql');
		$finfo = finfo_open(FILEINFO_MIME_TYPE);
		$mime_type = finfo_file($finfo, $sql_file['tmp_name']);
		finfo_close($finfo);

		if (strtolower(pathinfo($sql_file['name'], PATHINFO_EXTENSION)) !== 'sql')
			$d['message'] = get_vocab('admin_open_mysql_extension');
		elseif (!in_array($mime_type, $allowed_mimes, true))
			$d['message'] = get_vocab('admin_open_mysql_type');
		elseif (!($file = fopen($sql_file['tmp_name'], 'r')))
			$d['message'] = get_vocab('admin_open_mysql_lecture');
		else
		{
			// En-tête écrit par admin_save_mysql.php : « #**************** BASE DE DONNEES nom **************** » puis 5 lignes « # ... »
			$line = (string)fgets($file);
			if (!preg_match('/^#\*+ BASE DE DONNEES (.*?) \*+/', $line, $m))
				$d['message'] = get_vocab('admin_open_mysql_pas_grr');
			else
			{
				$d['infos'][] = get_vocab('admin_open_mysql_bdd').' : '.$m[1];
				for ($i = 1; $i < 6; $i++)
				{
					$info = trim(substr((string)fgets($file), 2));
					if ($info !== '')
						$d['infos'][] = $info;
				}
			}
			fclose($file);

			if ($d['message'] == '')
			{
				// Copie sous un nom aléatoire jusqu'à la confirmation
				$chemin = $prefixeTemp.bin2hex(random_bytes(16)).'.sql';
				if (!move_uploaded_file($sql_file['tmp_name'], $chemin))
					$d['message'] = get_vocab('admin_open_mysql_lecture');
				else
				{
					$_SESSION['grr_restauration'] = array('chemin' => $chemin, 'nom' => $d['nomFichier']);
					$d['message'] = get_vocab('warning_restore');
					$d['etat'] = 'alert-warning';
					$d['fa'] = 'fa fa-exclamation-triangle';
					$d['confirmer'] = true;
				}
			}
		}
	}
}

echo $twig->render($page.'.twig', array('liensMenu' => $menuAdminT, 'liensMenuN2' => $menuAdminTN2, 'd' => $d, 'trad' => $trad, 'settings' => $AllSettings));
?>
