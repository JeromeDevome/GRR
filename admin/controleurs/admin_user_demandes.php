<?php
/**
 * admin_user_demandes.php
 * interface de gestion des utilisateurs de l'application GRR
 * Ce script fait partie de l'application GRR
 * Dernière modification : $Date: 2026-12-12 17:15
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

include_once('../include/pages.class.php');

$grr_script_name = "admin_user_demandes.php";

// Accès à la page : administrateur général ou gestionnaire des utilisateurs
if ((SecuAccess::UserLevel(getUserName(), -1) < 6) && (SecuAccess::UserLevel(getUserName(), -1,'user') != 1))
{
	showAccessDenied($back);
	exit();
}

if (!Pages::load())
	die(get_vocab('admin_msg_erreur_chargement_pages'));

// les variables attendues et leur type
$form_vars = array(
	'p_choix' => array('int', 0), // 1 : acceptation de la demande, 2 : refus
	'p_iddemande' => array('int', 0), // id de la demande traitée
	'p_login' => array('string', ''), // identifiant du compte créé (acceptation)
	'p_statut' => array('alphanumeric', 'visiteur'), // statut du compte créé (acceptation)
);
// récupération des valeurs des variables passées en paramètres
foreach($form_vars as $var => $params)
    $$var = SecuChaine::GetFormVarSecure($var, $params[0], $params[1]);

// Statuts proposés par le formulaire uniquement (un compte créé depuis une demande ne peut pas être gestionnaire ou administrateur)
if (!in_array($p_statut, array('visiteur', 'utilisateur'), true))
	$p_statut = 'visiteur';

$erreur = false;
$msg = "";
$col = array();
$trad['TitrePage'] = get_vocab('admin_user_demandes_titre');

if ($p_choix == 1 || $p_choix == 2)
{

	VerifyModeDemo();

	$sql = "SELECT * FROM ".TABLE_PREFIX."_utilisateurs_demandes WHERE idutilisateursdemandes = '".$p_iddemande."' AND etat <> '1'";
	$resDemande = grr_sql_query($sql);
	$nombreligne = grr_sql_count ($resDemande);
	if ($nombreligne != 0)
	{
		$demande = grr_sql_row_keyed($resDemande, 0);

		require_once '../include/mail.class.php';

		$expediteur = Settings::get("webmaster_email");

		//Infos générales
		$codes = [
			'%nomdusite%' => Settings::get('title_home_page'),
			'%nometablissement%' => Settings::get('company'),
			'%urlgrr%' =>  traite_grr_url("","y"),
			'%webmasteremail%' => Settings::get("webmaster_email"),
			'%formnom%' => $demande['nom'],
			'%formprenom%' => $demande['prenom'],
			'%formemail%' => $demande['email'],
			'%formtelephone%' => $demande['telephone'],
			'%formcommentaire%' => $demande['commentaire']
		];

		if($p_choix == 1) // Acceptation de la demande
		{
			$p_login = trim($p_login);

			$test_login = preg_replace("/([A-Za-z0-9_@.-])/","",$p_login);
			if($test_login == ""){

				$sql = "SELECT * FROM ".TABLE_PREFIX."_utilisateurs WHERE login = '".SecuChaine::ProtectDataSql($p_login)."'";
				$res = grr_sql_query($sql);
				$nombreligne = grr_sql_count ($res);
				if ($nombreligne != 0 || $p_login == "")
				{
					$msg = get_vocab("error_exist_login");
					$erreur = true;
				}
				else
				{
					$defautSite = intval(Settings::get("default_site"));
					$defautDomaine = intval(Settings::get("default_area"));
					$defautRessource = intval(Settings::get("default_room"));

					$sql = "INSERT INTO ".TABLE_PREFIX."_utilisateurs SET
					nom='".SecuChaine::ProtectDataSql($demande['nom'])."',
					prenom='".SecuChaine::ProtectDataSql($demande['prenom'])."',
					login='".SecuChaine::ProtectDataSql($p_login)."',
					password='".SecuChaine::ProtectDataSql($demande['mdp'])."',
					changepwd='0',
					statut='".SecuChaine::ProtectDataSql($p_statut)."',
					email='".SecuChaine::ProtectDataSql($demande['email'])."',
					etat='actif',
					default_site = '".$defautSite."',
					default_area = '".$defautDomaine."',
					default_room = '".$defautRessource."',
					default_style = '".SecuChaine::ProtectDataSql(Settings::get("default_css"))."',
					default_list_type = '".SecuChaine::ProtectDataSql(Settings::get("area_list_format"))."',
					default_language = '".SecuChaine::ProtectDataSql(Settings::get("default_language"))."',
					source='local'";

					if (grr_sql_command($sql) < 0)
					{
						fatal_error(0, get_vocab("msg_login_created_error") . grr_sql_error());
						$erreur = true;
					}

					$codes['%identifiant%'] = $p_login;

					// Mail au demandeur
					$templateMail1 = Pages::getMail('mails_demandecompte2', $locale);
					$sujetEncode1 = str_replace(array_keys($codes), $codes, $templateMail1[0]);
					$msgEncode1 = str_replace(array_keys($codes), $codes, $templateMail1[1]);
					Email::Envois($demande['email'], $sujetEncode1, $msgEncode1, $expediteur, '', '', '', 'mails_demandecompte2_'.$locale);

				}
			}
			else
			{
				$msg = get_vocab("erreur_caract_login");
				$erreur = true;
			}

		}
		elseif($p_choix == 2) // Refus de la demande
		{
			// Mail au demandeur
			$templateMail2 = Pages::getMail('mails_demandecompte3', $locale);
			$sujetEncode2 = str_replace(array_keys($codes), $codes, $templateMail2[0]);
			$msgEncode2 = str_replace(array_keys($codes), $codes, $templateMail2[1]);
			Email::Envois($demande['email'], $sujetEncode2, $msgEncode2, $expediteur, '', '', '', 'mails_demandecompte3_'.$locale);
		}

		// Dans tout les cas on met à jour le choix sauf si il y a eu une erreur
		if($erreur == false)
		{
			$sql = "UPDATE ".TABLE_PREFIX."_utilisateurs_demandes SET
			etat='".$p_choix."',
			gestionnaire='".SecuChaine::ProtectDataSql(getUserName())."',
			datedemande='".date("Ymd")."'
			WHERE idutilisateursdemandes='".$p_iddemande."'";
			if (grr_sql_command($sql) < 0)
			{
				fatal_error(0, get_vocab("message_records_error") . grr_sql_error());
			}
		}

	} else	{
		$msg = get_vocab('admin_msg_demande_introuvable');
	}

	// Message de confirmation ou d'erreur
	$_SESSION['displ_msg'] = 'yes';
	if ($msg == '') {
		$d['enregistrement'] = 1;
	} else{
		$d['enregistrement'] = $msg;
	}
}


/* Identifiant proposé pour le compte, selon la structure choisie dans la configuration (fct_crea_cpt_login) */
function login_propose($structure, $nom, $prenom, $mail)
{
	$initiale = mb_substr($prenom, 0, 1);
	switch ($structure)
	{
		case 1:  $login = $nom; break;
		case 3:  $login = $nom.$prenom; break;
		case 4:  $login = $prenom; break;
		case 5:
		case 6:  $login = $initiale.".".$nom; break;
		case 7:  $login = mb_substr($prenom, 0, 2).".".$nom; break;
		case 8:  $login = $prenom.".".$nom; break;
		case 9:  $login = $prenom.$nom; break;
		case 10: $login = $mail; break;
		default: $login = $nom.".".$prenom; break; // 2 et valeur non définie
	}
	return strtoupper(remplacer_accents($login));
}

$structureLogin = intval(Settings::get('fct_crea_cpt_login'));

// Demandes en attente (l'échappement HTML est fait par Twig)
$sql = "SELECT idutilisateursdemandes, nom, prenom, email, telephone, commentaire, datedemande FROM ".TABLE_PREFIX."_utilisateurs_demandes WHERE etat = '0' ORDER BY nom,prenom";
$res = grr_sql_query($sql);
if ($res)
{
	for ($i = 0; ($row = grr_sql_row($res, $i)); $i++)
	{
		$col[] = array(
			'id' => $row[0],
			'login' => login_propose($structureLogin, $row[1], $row[2], $row[3]),
			'nom' => $row[1],
			'prenom' => $row[2],
			'email' => $row[3],
			'telephone' => $row[4],
			'commentaire' => $row[5],
			'date' => $row[6],
		);
	}
}

echo $twig->render($page.'.twig', array('liensMenu' => $menuAdminT, 'liensMenuN2' => $menuAdminTN2, 'd' => $d, 'trad' => $trad, 'settings' => $AllSettings, 'demandes' => $col));

?>