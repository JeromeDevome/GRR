<?php
/**
 * admin_mails.php
 * Interface permettant à l'administrateur la configuration de certains paramètres généraux
 * Ce script fait partie de l'application GRR.
 * Dernière modification : $Date: 2026-02-28 12:10$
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

require_once("../include/pages.class.php");
$grr_script_name = "admin_mails.php";

SecuAccess::CheckAccess(6, $back);

if (!Pages::load()) {
    die(get_vocab('admin_msg_erreur_chargement_pages'));
}
$msg = "";

// les variables attendues et leur type
$form_vars = array(
	'p_ok' => array('int', 0), // 1 : enregistrement des modèles de mails
	'p_reinit' => array('alphanumeric', ''), // nom d'un modèle (ex : mails_resa_1_1_fr-fr) ou "tous" : remise aux valeurs par défaut
);
// récupération des valeurs des variables passées en paramètres
foreach($form_vars as $var => $params)
    $$var = SecuChaine::GetFormVarSecure($var, $params[0], $params[1]);

// Modèles de mails modifiables, regroupés par onglet : identifiant de l'onglet => (libellé de l'onglet, modèles => description du destinataire)
// Chaque modèle a, par langue, un titre p_<code>_titre_<langue> et un contenu p_<code>_<langue>
$mails_onglets = array(
	'entetepied' => array('titre' => 'mail_type_entete_pied', 'mails' => array(
		'mails_entete' => 'mail_desc_entete',
		'mails_pied' => 'mail_desc_pied')),
	'mailtest' => array('titre' => 'mail_type_adm_test', 'mails' => array(
		'mails_test' => 'mail_desc_admin_test')),
	'resacreation' => array('titre' => 'mail_type_resa_creation', 'mails' => array(
		'mails_resa_1_1' => 'mail_desc_dest_adm',
		'mails_resa_1_2' => 'mail_desc_dest_beneficiaire')),
	'resamodification' => array('titre' => 'mail_type_resa_modif', 'mails' => array(
		'mails_resa_2_1' => 'mail_desc_dest_adm',
		'mails_resa_2_2' => 'mail_desc_dest_beneficiaire',
		'mails_resa_2_3' => 'mail_desc_dest_gestionnaire')),
	'resasuppression' => array('titre' => 'mail_type_resa_sup', 'mails' => array(
		'mails_resa_3_1' => 'mail_desc_dest_adm',
		'mails_resa_3_2' => 'mail_desc_dest_beneficiaire',
		'mails_resa_3_3' => 'mail_desc_dest_gestionnaire')),
	'resasuppressionauto' => array('titre' => 'mail_type_resa_sup_auto', 'mails' => array(
		'mails_resa_4_1' => 'mail_desc_dest_adm',
		'mails_resa_4_2' => 'mail_desc_dest_beneficiaire')),
	'resamoderation' => array('titre' => 'mail_type_resa_moderation', 'mails' => array(
		'mails_resa_5_1' => 'mail_desc_dest_adm',
		'mails_resa_5_2' => 'mail_desc_dest_beneficiaire',
		'mails_resa_5_3' => 'mail_desc_dest_gestionnaire')),
	'resamoderationdecision' => array('titre' => 'mail_type_resa_moderation_decision', 'mails' => array(
		'mails_resa_6_1' => 'mail_desc_dest_adm',
		'mails_resa_6_2' => 'mail_desc_dest_beneficiaire')),
	'retardrestitution' => array('titre' => 'mail_type_resa_retard', 'mails' => array(
		'mails_resa_7_1' => 'mail_desc_dest_adm',
		'mails_resa_7_2' => 'mail_desc_dest_beneficiaire',
		'mails_resa_7_3' => 'mail_desc_dest_adm')),
	'creationcompte' => array('titre' => 'mails_creationcompte', 'mails' => array(
		'mails_creationcompte' => 'mail_desc_compte_creation_admin')),
	'demandecompte' => array('titre' => 'mail_type_compte_demande', 'mails' => array(
		'mails_demandecompte' => 'mail_desc_compte_creation',
		'mails_demandecompte2' => 'mail_desc_compte_decision1',
		'mails_demandecompte3' => 'mail_desc_compte_decision2')),
	'demanderesa' => array('titre' => 'mail_type_resa_demande', 'mails' => array(
		'mails_demanderesa' => 'mail_desc_resa_demande_depot',
		'mails_demanderesa2' => 'mail_desc_resa_demande_acceptee',
		'mails_demanderesa3' => 'mail_desc_resa_demande_refusee')),
	'reinitmdp' => array('titre' => 'mail_type_reinit_mdp', 'mails' => array(
		'mails_reinitmdp' => 'mail_desc_reinit_mdp')),
	'doubleauth' => array('titre' => 'double_auth_titre', 'mails' => array(
		'mails_doubleauth' => 'mails_desc_double_auth')),
);
// En-tête et pied : sans titre, et n'affichent rien si leur contenu est vide
$mails_habillage = array('mails_entete', 'mails_pied');
$mails_codes = array();
foreach ($mails_onglets as $onglet)
	$mails_codes = array_merge($mails_codes, array_keys($onglet['mails']));

// Langues affichées : celles activées dans la configuration générale (réglage langues_dispo), dans l'ordre de $gm_liste_language
$langues_mails = array_values(array_intersect($gm_liste_language, array_filter(explode(';', (string)Settings::get('langues_dispo')))));
if (empty($langues_mails))
    $langues_mails = $gm_liste_language;

/* Enregistrement de la page */
// Seuls les modèles reçus sont enregistrés : ceux des langues désactivées (absents du formulaire) sont conservés tels quels

if ($p_ok == 1)
{
    VerifyModeDemo();

    foreach($langues_mails as $langue)
    {
        foreach($mails_codes as $code)
        {
            // Contenu HTML (summernote) et titre lus bruts : htmlspecialchars casserait le HTML, Pages::set protège le SQL
            $contenu = SecuChaine::GetFormVarSecure('p_'.$code.'_'.$langue, '', NULL);
            // En-tête ou pied jamais renseigné dans une langue sans modèle par défaut (ex : fr-ca) : resté vide, il continue de suivre la langue principale
            if (in_array($code, $mails_habillage) && Pages::get($code.'_'.$langue) === null && !isset(Pages::mailsDefaut()[$code.'_'.$langue]) && trim(strip_tags((string)$contenu, '<img>')) === '')
                continue;
            if (isset($contenu)) {
                $titre = SecuChaine::GetFormVarSecure('p_'.$code.'_titre_'.$langue, '', '');
                if (!Pages::set($code."_".$langue, (string)$titre, (string)$contenu))
                    $msg .= get_vocab('message_records_error')." : ".$code."_".$langue."<br />";
            }
        }
    }

    // Si pas de problème, message de confirmation
    $_SESSION['displ_msg'] = 'yes';
    if ($msg == '') {
        $d['enregistrement'] = 1;
    } else{
        $d['enregistrement'] = $msg;
    }
}
/* Réinitialisation aux valeurs par défaut (include/mails_defaut.inc.php) */
elseif ($p_reinit != '')
{
    VerifyModeDemo();

    $mails_defaut = Pages::mailsDefaut();
    if ($p_reinit == 'tous')
        $a_reinitialiser = array_keys($mails_defaut);
    elseif (isset($mails_defaut[$p_reinit]))
        $a_reinitialiser = array($p_reinit);
    else
    {
        $a_reinitialiser = array();
        $msg .= get_vocab('admin_msg_mail_modele_sans_defaut')." ".$p_reinit." !<br />";
    }

    foreach ($a_reinitialiser as $mail_nom)
    {
        if (!Pages::reinitMail($mail_nom))
            $msg .= get_vocab('admin_msg_mail_reinit_erreur')." ".$mail_nom." !<br />";
    }

    $_SESSION['displ_msg'] = 'yes';
    if ($msg == '') {
        $d['enregistrement'] = 1;
    } else{
        $d['enregistrement'] = $msg;
    }
}

$pages = Pages::getAll();
// Modèles pas encore en base (GRR mis à jour sans passer par la mise à jour de la base) : valeur par défaut, celle utilisée à l'envoi
foreach (Pages::mailsDefaut() as $mail_nom => $mail)
{
    if (!isset($pages[$mail_nom]))
        $pages[$mail_nom] = array($mail['titre'], $mail['valeur'], 1, 0);
}

echo $twig->render($page.'.twig', array('liensMenu' => $menuAdminT, 'liensMenuN2' => $menuAdminTN2, 'd' => $d, 'trad' => $trad, 'settings' => $AllSettings, 'pages' => $pages, 'liste_language' => $langues_mails, 'mails_onglets' => $mails_onglets, 'mails_habillage' => $mails_habillage, 'mails_defaut' => array_keys(Pages::mailsDefaut())));

?>