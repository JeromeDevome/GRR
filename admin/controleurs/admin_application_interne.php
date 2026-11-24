<?php
/**
 * admin_application_interne.php
 * Configuration de l'API REST utilisée par les applications internes
 * Ce script fait partie de l'application GRR.
 * Dernière modification : $Date: 2026-11-24 10:00$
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

$grr_script_name = 'admin_application_interne.php';

// Accès à la page
SecuAccess::CheckAccess(6, $back);

$trad = $vocab;
$trad['TitrePage'] = $trad['admin_application_interne'];

// les variables attendues et leur type
$form_vars = array(
    'submit' => 'int',
    'api_actif' => 'int',
    'api_token_duree' => 'int',
    'api_revoquer' => 'int'
);
// récupération des valeurs des variables passées en paramètres
foreach($form_vars as $var => $var_type)
    $$var = SecuChaine::GetFormVarSecure($var, $var_type);

/** API REST **/
    if ($submit == 1) {
        $settings_results[] = Settings::set2("api_actif", $api_actif);

        // Durée de validité des jetons (en jours), entre 1 jour et 1 an
        if ($api_token_duree >= 1 && $api_token_duree <= 365)
            $settings_results[] = Settings::set2("api_token_duree", $api_token_duree);
        else
            $settings_results[] = array(4, $trad['api_admin_duree_erreur']);

        // Révocation de tous les jetons (toutes les applications devront se reconnecter)
        if ($api_revoquer == 1)
            grr_sql_command("DELETE FROM ".TABLE_PREFIX."_api_token");
    }

/** Tâches automatiques (verif_auto_grr.php, sauvegarde) **/
    // Mots de passe et chemin lus bruts : un filtrage HTML altérerait les caractères spéciaux
    $champTexte = function ($nom) {
        return (isset($_POST[$nom]) && is_string($_POST[$nom])) ? trim($_POST[$nom]) : '';
    };

    if ($submit == 1) {
        $verif_reservation_auto = (SecuChaine::GetFormVarSecure('verif_reservation_auto', 'int') == 1) ? 1 : 0;
        $motdepasse_verif_auto_grr = $champTexte('motdepasse_verif_auto_grr');
        $chemin_complet_grr = $champTexte('chemin_complet_grr');

        if ($verif_reservation_auto == 0) {
            // Suppression automatique désactivée : mot de passe et chemin ne servent plus
            $motdepasse_verif_auto_grr = '';
            $chemin_complet_grr = '';
        }

        if ($verif_reservation_auto == 1 && $motdepasse_verif_auto_grr == '') {
            $settings_results[] = array(4, $trad['verif_reservation_auto_mdp_requis']);
        } else {
            $settings_results[] = Settings::set2("verif_reservation_auto", $verif_reservation_auto);
            $settings_results[] = Settings::set2("motdepasse_verif_auto_grr", $motdepasse_verif_auto_grr, true);
            $settings_results[] = Settings::set2("chemin_complet_grr", $chemin_complet_grr, true);
        }

        $settings_results[] = Settings::set2("motdepasse_backup", $champTexte('motdepasse_backup'), true);
    }

    $d['apiNbJetons'] =max(0, (int) grr_sql_query1("SELECT COUNT(*) FROM ".TABLE_PREFIX."_api_token WHERE date_expiration > ".time()));
    $d['apiUrl'] = rtrim((string) Settings::get('grr_url'), '/').'/api/v1/';

/** Résultat de l'enregistrement **/
if ($submit == 1){
    $d['settings_results'] = $settings_results;
}

/** Affichage de la page **/
if (!Settings::load()) {
    die('Erreur chargement settings');
}
$AllSettings = Settings::getAll();

echo $twig->render($page.'.twig', array('liensMenu' => $menuAdminT, 'liensMenuN2' => $menuAdminTN2, 'd' => $d, 'trad' => $trad, 'settings' => $AllSettings));

?>
