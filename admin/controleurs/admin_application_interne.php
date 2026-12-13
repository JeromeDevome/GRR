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

// les variables attendues : type et valeur par défaut
// mots de passe et chemin lus bruts (type '') : un filtrage HTML altérerait les caractères spéciaux
$form_vars = array(
	'p_submit'                    => array('int', 0),
	'p_api_actif'                 => array('int', 0),
	'p_api_token_duree'           => array('int', 30),
	'p_api_revoquer'              => array('int', 0),
	'p_verif_reservation_auto'    => array('int', 0),
	'p_motdepasse_verif_auto_grr' => array('string', ''),
	'p_chemin_complet_grr'        => array('string', ''),
	'p_motdepasse_backup'         => array('string', '')
);
// récupération des valeurs des variables passées en paramètres
foreach($form_vars as $var => $params)
	$$var = SecuChaine::GetFormVarSecure($var, $params[0], $params[1]);
// champs texte : on écarte les tableaux et on retire les espaces autour
foreach (array('p_motdepasse_verif_auto_grr', 'p_chemin_complet_grr', 'p_motdepasse_backup') as $var)
	$$var = is_string($$var) ? trim($$var) : '';

/** API REST **/
    if ($p_submit == 1) {
        $settings_results[] = Settings::set2("api_actif", $p_api_actif);

        // Durée de validité des jetons (en jours), entre 1 jour et 1 an
        if ($p_api_token_duree >= 1 && $p_api_token_duree <= 365)
            $settings_results[] = Settings::set2("api_token_duree", $p_api_token_duree);
        else
            $settings_results[] = array(4, $trad['api_admin_duree_erreur']);

        // Révocation de tous les jetons (toutes les applications devront se reconnecter)
        if ($p_api_revoquer == 1)
            grr_sql_command("DELETE FROM ".TABLE_PREFIX."_api_token");
    }

/** Tâches automatiques (verif_auto_grr.php, sauvegarde) **/
    if ($p_submit == 1) {
        $p_verif_reservation_auto = ($p_verif_reservation_auto == 1) ? 1 : 0;

        if ($p_verif_reservation_auto == 0) {
            // Suppression automatique désactivée : mot de passe et chemin ne servent plus
            $p_motdepasse_verif_auto_grr = '';
            $p_chemin_complet_grr = '';
        }

        if ($p_verif_reservation_auto == 1 && $p_motdepasse_verif_auto_grr == '') {
            $settings_results[] = array(4, $trad['verif_reservation_auto_mdp_requis']);
        } else {
            $settings_results[] = Settings::set2("verif_reservation_auto", $p_verif_reservation_auto);
            $settings_results[] = Settings::set2("motdepasse_verif_auto_grr", $p_motdepasse_verif_auto_grr, true);
            $settings_results[] = Settings::set2("chemin_complet_grr", $p_chemin_complet_grr, true);
        }

        $settings_results[] = Settings::set2("motdepasse_backup", $p_motdepasse_backup, true);
    }

    $d['apiNbJetons'] =max(0, (int) grr_sql_query1("SELECT COUNT(*) FROM ".TABLE_PREFIX."_api_token WHERE date_expiration > ".time()));
    $d['apiUrl'] = rtrim((string) Settings::get('grr_url'), '/').'/api/v1/';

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
