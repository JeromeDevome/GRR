<?php
/**
 * admin_page_generale.php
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

$grr_script_name = 'admin_page_generale.php';

// Accès à la page
SecuAccess::CheckAccess(6, $back);

include('../include/import.class.php');

$msg        = '';
$dossier    = '../personnalisation/'.$gc_DossierImg.'/logos/';


$d['dossierLogo'] = $dossier;


// les variables attendues : type et valeur par défaut
$form_vars = array(
	'p_submit'                        => array('int', 0),
	'p_sync'                          => array('int', 0),            // 1 : thème, 2 : langue
	'p_sup_img'                       => array('int', 0),            // 1 : suppression du logo
	'p_authentification_obli'         => array('int', 0),
	'p_redirection_https'             => array('int', 0),
	'p_iframe_sites_autorises'        => array('', ''),              // contrôlé par SecuCadre::Normaliser
	'p_company'                       => array('', ''), // HTML permis (affiché tel quel), comme en 4.6
	'p_grr_url'                       => array('string', ''),
	'p_use_grr_url'                   => array('int', 0),
	'p_webmaster_name'                => array('string', ''),
	'p_webmaster_email'               => array('string', ''),
	'p_technical_support_email'       => array('string', ''),
	'p_fuseau_horaire'                => array('string', ''),            // vide : celui de config.inc.php
	'p_message_accueil'               => array('', ''),                    // HTML de l'éditeur, brut (le type string l'encodait à chaque enregistrement)
	'p_langues_dispo_array'           => array('array', array()),
	'p_default_css'                   => array('alphanumeric', ''),
	'p_default_language'              => array('string', ''),
	'p_envoyer_email_avec_formulaire' => array('int', 0)
);
// récupération des valeurs des variables passées en paramètres
foreach($form_vars as $var => $params)
	$$var = SecuChaine::GetFormVarSecure($var, $params[0], $params[1]);


/** Accès & Droits **/
    if ($p_submit == 1) {
         $settings_results[] = Settings::set2("authentification_obli", $p_authentification_obli);
         $settings_results[] = Settings::set2("redirection_https", $p_redirection_https);

         // Sites autorisés à afficher GRR dans un cadre (iframe)
         list($iframeValide, $iframeSites, $iframeRefuses) = SecuCadre::Normaliser($p_iframe_sites_autorises);
         if ($iframeValide)
             $settings_results[] = Settings::set2("iframe_sites_autorises", $iframeSites);
         else
             $settings_results[] = array(4, get_vocab('iframe_sites_erreur').' '.htmlspecialchars(implode(' ', $iframeRefuses), ENT_QUOTES));
    }

/** Configuration **/
    if ($p_submit == 1) {

        // Nom de l'établissement
        $settings_results[] = Settings::set2("company", $p_company);

        // URL de GRR
        $settings_results[] = Settings::set2("grr_url", $p_grr_url);
        $settings_results[] = Settings::set2("use_grr_url", $p_use_grr_url);

        // Nom du gestionnaire
        $settings_results[] = Settings::set2("webmaster_name", $p_webmaster_name);

        // Email du gestionnaire
        $settings_results[] = Settings::set2("webmaster_email", $p_webmaster_email);

        // Email du support technique
        $settings_results[] = Settings::set2("technical_support_email", $p_technical_support_email);

        // Fuseau horaire (vide : celui de config.inc.php)
        if ($p_fuseau_horaire == '' || Settings::fuseauHoraireValide($p_fuseau_horaire))
            $settings_results[] = Settings::set2("fuseau_horaire", $p_fuseau_horaire);
        else
            $settings_results[] = array(4, get_vocab('fuseau_horaire_invalide').' : '.htmlspecialchars($p_fuseau_horaire));
    }

/** Apparence **/
    if ($p_submit == 1) {

        // Enregistrement du logo
        if (!empty($_FILES['doc_file']['tmp_name']))
        {
            list($nomImage, $resultImport) = Import::Image($dossier, 'logo');

            if($resultImport == ""){
                $settings_results[] = Settings::set2("logo", $nomImage);
            } else {
                $settings_results[] = array(3, get_vocab('admin_msg_logo_import_erreur').' '.$resultImport);
            }
        }

        // Message personnalisé dans le bandeau
        $settings_results[] = Settings::set2("message_accueil", $p_message_accueil);

        // Langues disponibles
        if (!empty($p_langues_dispo_array)) { // Obligé d'avoir une langue de disponible
            $langues_str = implode(';', $p_langues_dispo_array);
            $settings_results[] = Settings::set2("langues_dispo", $langues_str);
        }

        // Style/thème
        $settings_results[] = Settings::set2("default_css", $p_default_css);

        // Langue par défaut
        if (!Settings::set('default_language', $p_default_language))
            $settings_results[] = array(4, get_vocab('message_records_error')." : default_language");
        else {
            // S'assurer que la langue par défaut est toujours dans les langues disponibles
            // et que seules les langues valides (définies dans $gm_liste_language) sont conservées
            $langues_dispo_value = Settings::get('langues_dispo');
            $langues_dispo_list = array_filter(explode(';', $langues_dispo_value));

            // Filtrer pour ne garder que les langues valides
            $langues_valides = array_intersect($langues_dispo_list, $gm_liste_language);

            // Ajouter la langue par défaut si elle est valide et pas déjà présente
            if (in_array($p_default_language, $gm_liste_language) && !in_array($p_default_language, $langues_valides)) {
                $langues_valides[] = $p_default_language;
            }

            // Réenregistrer les langues filtrées
            if (!empty($langues_valides)) {
                $settings_results[] = Settings::set2("langues_dispo", implode(';', $langues_valides));
            }
        }
        unset($_SESSION['default_language']);

        // Lien mail ou fomulaire de contact
        $settings_results[] = Settings::set2("envoyer_email_avec_formulaire", $p_envoyer_email_avec_formulaire);

    }

    // Suppression du logo
    if ($p_sup_img == 1 && Settings::get('logo') != '') {
        SecuCsrf::ControlerEcriture('UPDATE '.TABLE_PREFIX.'_setting'); // jeton CSRF contrôlé avant d'effacer le fichier
        $ok1 = false;
        if ($f = @fopen("$dossier/.test", 'w')) {
            @fputs($f, '<'.'?php $ok1 = true; ?'.'>');
            @fclose($f);
            include "$dossier/.test";
        }
        if (!$ok1) {
            $settings_results[] = array(3, get_vocab('admin_msg_image_suppr_erreur'));
            $ok = 'no';
        } else {
            $nom_picture = $dossier.Settings::get('logo');
            if (@file_exists($nom_picture)) {
                unlink($nom_picture);
            }
            $settings_results[] = Settings::set2("logo", '');
        }
    }

    // Synchronisation des langues et thèmes pour les utilisateurs
    if ($p_sync == 1) {
        $sql = "UPDATE ".TABLE_PREFIX."_utilisateurs SET default_style=''"; // Vide = choix admin
        if (grr_sql_command($sql) < 0)
            fatal_error(0, grr_sql_error());
        else
            $d['enregistrement'] = get_vocab('admin_page_reservation_sync_terminee')."<br />";
    } elseif ($p_sync == 2) {
        $sql = "UPDATE ".TABLE_PREFIX."_utilisateurs SET default_language=?";
        if (grr_sql_command($sql, "s", [(string)Settings::get('default_language')]) < 0)
            fatal_error(0, grr_sql_error());
        else
            $d['enregistrement'] = get_vocab('admin_page_reservation_sync_terminee')."<br />";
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

// Fuseaux horaires, regroupés par région (Europe/Paris → Europe)
$d['fuseauxHoraires'] = [];
foreach (timezone_identifiers_list() as $fuseau) {
    $region = strstr($fuseau, '/', true) ?: $fuseau;
    $d['fuseauxHoraires'][$region][] = $fuseau;
}
$d['fuseauConfig'] = Settings::$fuseauConfig ?? date_default_timezone_get();
$d['heureFuseau'] = date('d/m/Y H:i');

// Choix de la feuille de style
$themesDispo = [];
foreach ($gm_liste_themes as $i => $theme) {
    $themesDispo[] = ["id"  => $theme, "nom" => $gm_liste_name_themes[$i]];
}

// Langues disponibles (pour la sélection multiple)
$langues_dispo_value = Settings::get('langues_dispo');
$d['langues_dispo_saved'] = array_filter(explode(';', $langues_dispo_value));

echo $twig->render($page.'.twig', array('liensMenu' => $menuAdminT, 'liensMenuN2' => $menuAdminTN2, 'd' => $d, 'trad' => $trad, 'settings' => $AllSettings, 'liste_language' => $gm_liste_language, 'themesDispo' => $themesDispo));

?>