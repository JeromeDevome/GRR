<?php
/**
 * AdminFonctions.php
 * Fonctions Général de l'administration
 * Dernière modification : $Date: 2026-02-28 12:20$
 * @author    JeromeB & Yan Naessens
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

class AdminFonctions
{
    // Nombre d'utilisateur enregisté et actif
	public static function NombreUtilisateurs()	{
		$sql = "SELECT count(login) FROM ".TABLE_PREFIX."_utilisateurs WHERE etat = 'actif'";
		$res = grr_sql_query($sql);
        	$tmpsql = mysqli_fetch_array($res);
		$nb_utilisateur = $tmpsql[0];
		grr_sql_free($res);

		return $nb_utilisateur;
	}

    // Nombre d'utilisateur actuellement connecté
	public static function NombreDeConnecter() {
		$sql = "SELECT count(login) FROM ".TABLE_PREFIX."_log WHERE end > now()";
		$res = grr_sql_query($sql);
        	$tmpsql = mysqli_fetch_array($res);
		$nb_connect = $tmpsql[0];
		grr_sql_free($res);

		return $nb_connect;
	}

	public static function Warning() // Alerte
	{
        global $gm_versionReposite, $gm_version_grr, $gc_WarningBackup, $gc_WarningDossierInstall, $gc_WarningVersionTest, $gc_WarningSSL;

        $alerteTDB = array();

        if ($gc_WarningVersionTest == 1 && (stristr($gm_version_grr, 'a') || stristr($gm_version_grr, 'b') || stristr($gm_version_grr, 'RC') || stristr($gm_versionReposite, 'github') || stristr($gm_versionReposite, 'alpha')|| stristr($gm_versionReposite, 'beta') || stristr($gm_versionReposite, 'RC') )){
            $alerteTDB[] = array('type' =>"danger", 'MessageWarning' => get_vocab('admin_alerte_version_dev'), 'NomLien' => get_vocab('admin_alerte_version_dev_lien'), 'lien' => "https://github.com/JeromeDevome/GRR/releases");
		}

		if ( time() < Settings::get("begin_bookings") || time() > Settings::get("end_bookings"))
		{
            $alerteTDB[] = array('type' =>"danger", 'MessageWarning' => get_vocab('admin_alerte_dates_fermees'), 'NomLien' => get_vocab('admin_alerte_dates_lien'), 'lien' => "?p=admin_page_reservation");
		} elseif( (time() + 2592000) < Settings::get("begin_bookings") || (time() + 2592000) > Settings::get("end_bookings"))
		{
            $alerteTDB[] = array('type' =>"warning", 'MessageWarning' => get_vocab('admin_alerte_dates_bientot'), 'NomLien' => get_vocab('admin_alerte_dates_lien'), 'lien' => "?p=admin_page_reservation");
		}

		if ($gc_WarningBackup == 1  && (time() - 2592000) > Settings::get("backup_date") ){
            $alerteTDB[] = array('type' =>"warning", 'MessageWarning' => get_vocab('admin_alerte_sauvegarde'), 'NomLien' => get_vocab('admin_alerte_sauvegarde_lien'), 'lien' => "admin_save_mysql.php?p_flag_connect=yes");
		}

        if ($gc_WarningSSL == 1 && (empty($_SERVER['HTTPS']) || $_SERVER['HTTPS'] == 'off')) {
            $alerteTDB[] = array('type' =>"warning", 'MessageWarning' => get_vocab('admin_alerte_https'), 'NomLien' => get_vocab('admin_alerte_https_lien'), 'lien' => "?p=admin_page_generale");
        }

       if($gc_WarningDossierInstall == 1 && file_exists('../installation/')){
            $alerteTDB[] = array('type' =>"danger", 'MessageWarning' => get_vocab('admin_alerte_installation'), 'NomLien' => "", 'lien' => "");
        }

        // Clé secrète de chiffrement des mots de passe (SMTP) : sans clé valide, ils restent en clair
        Settings::chiffrerSecrets();
        $etatCle = SecuCrypto::EtatCle();
        if ($etatCle == SecuCrypto::CLE_ABSENTE || $etatCle == SecuCrypto::CLE_TROP_COURTE) {
            $message = get_vocab($etatCle == SecuCrypto::CLE_ABSENTE ? 'admin_alerte_cle_secrete_absente' : 'admin_alerte_cle_secrete_courte');
            $message .= ' '.get_vocab('admin_alerte_cle_secrete_exemple')." \$gx_cleSecrete = '".bin2hex(random_bytes(32))."';";
            $alerteTDB[] = array('type' =>"warning", 'MessageWarning' => $message, 'NomLien' => "", 'lien' => "");
        } elseif ($etatCle == SecuCrypto::OPENSSL_ABSENT) {
            $alerteTDB[] = array('type' =>"warning", 'MessageWarning' => get_vocab('admin_alerte_cle_secrete_openssl'), 'NomLien' => "", 'lien' => "");
        }
        if (Settings::secretIllisible('grr_mail_Password')) {
            $alerteTDB[] = array('type' =>"danger", 'MessageWarning' => get_vocab('admin_alerte_smtp_pwd_illisible'), 'NomLien' => get_vocab('admin_alerte_smtp_pwd_illisible_lien'), 'lien' => "?p=admin_mail_serveur");
        }
        foreach (Settings::secretsFichiers() as $fichier => $variable) {
            if (SecuCrypto::Dechiffre((string) SecuCrypto::LireVariableFichier($fichier, $variable)) === false)
                $alerteTDB[] = array('type' =>"danger", 'MessageWarning' => get_vocab('admin_alerte_ldap_pwd_illisible'), 'NomLien' => get_vocab('admin_alerte_ldap_pwd_illisible_lien'), 'lien' => "?p=admin_config_ldap");
        }

       if(Settings::get("ActiveModeDemo") == 1){
            $alerteTDB[] = array('type' =>"info", 'MessageWarning' => get_vocab('admin_alerte_demo'), 'NomLien' => "", 'lien' => "");
        }

		return $alerteTDB;
	}


	// Liste des dernières connexions
    public static function DernieresConnexion($nbAretouner) {
        // les X utilisateurs sui ce sont connectés en derniers
        $sql = "SELECT u.login, l.START, l.END FROM ".TABLE_PREFIX."_log l LEFT JOIN ".TABLE_PREFIX."_utilisateurs u ON l.LOGIN = u.login ORDER BY START desc LIMIT ?";
        $logsConnexion = array();
        $res = grr_sql_query($sql, "i", [(int)$nbAretouner]);
        while ($res && ($row = mysqli_fetch_assoc($res))) {
            if (strtotime($row["END"]) > time())
                $clos = 0;
            else
                $clos = 1;
            $logsConnexion[] = array('login' => $row["login"], 'debut' => $row["START"], 'clos' => $clos );
        }
        return $logsConnexion;
    }

    /**
     * Fonction : ReservationsAModerer($user, $idSite, $idArea, $idRoom)
     * Description : si c'est un admin ou un gestionnaire de ressource qui est connecté, retourne un tableau contenant le nombre de réservations à modérer et un sous-tableau contenant, pour chaque réservation à modérer, [id,room_id,start_time,create_by,beneficiaire]
     * $idSite, $idArea, $idRoom : site, domaine ou ressource à examiner pour un administrateur non général (0 = aucun)
    */
    public static function ReservationsAModerer($user, $idSite = 0, $idArea = 0, $idRoom = 0)
    {   
        global $dformat;
        $listeModeration = array();
        $sql = "";
        if (SecuAccess::UserLevel($user,-1) > 5) // admin général
        {
            $sql = "SELECT e.id,r.room_name,e.start_time,create_by,beneficiaire FROM ".TABLE_PREFIX."_entry e JOIN ".TABLE_PREFIX."_room r ON e.room_id = r.id WHERE e.moderate = 1 AND e.supprimer = 0";
        }
        elseif (($idSite > 0) && (SecuAccess::UserLevel($user,$idSite,'site') > 4)) // admin du site
        {
            $params = [(int) $idSite];
            $sql = "SELECT e.id,r.room_name,e.start_time,create_by,beneficiaire FROM ".TABLE_PREFIX."_entry e JOIN ".TABLE_PREFIX."_room r ON e.room_id = r.id JOIN ".TABLE_PREFIX."_j_site_area j ON r.area_id = j.id_area WHERE (j.id_site = ? AND e.moderate = 1 AND e.supprimer = 0)";
        }
        elseif (($idArea > 0) && (SecuAccess::UserLevel($user,$idArea,'area') > 3)) // admin du domaine
        {
            $params = [(int) $idArea];
            $sql = "SELECT e.id,r.room_name,e.start_time,create_by,beneficiaire FROM ".TABLE_PREFIX."_entry e JOIN ".TABLE_PREFIX."_room r ON e.room_id = r.id JOIN ".TABLE_PREFIX."_area a ON r.area_id = a.id WHERE (a.id = ? AND e.moderate = 1 AND e.supprimer = 0)";
        }
        elseif (($idRoom > 0) && (SecuAccess::UserLevel($user,$idRoom,'room') > 2)) // gestionnaire de la ressource
        {
            $params = [(int) $idRoom];
            $sql = "SELECT e.id,r.room_name,e.start_time,create_by,beneficiaire FROM ".TABLE_PREFIX."_entry e JOIN ".TABLE_PREFIX."_room r ON e.room_id = r.id WHERE (e.room_id = ? AND e.moderate = 1  AND e.supprimer = 0 ) ";
        }
        if ($sql != ""){
            $res = grr_sql_query($sql, isset($params) ? "i" : null, $params ?? null);
            if ($res)
            {
                foreach($res as $row) 
                {
                    $link = "../app.php?p=vuereservation&id=".$row['id']."&mode=page";
                    $listeModeration[] = array('ressource' => $row['room_name'], 'debut' => time_date_string($row['start_time'], $dformat), 'createur' => $row['create_by'], 'beneficiaire' => $row['beneficiaire'], 'lien' => $link );
                }
            }
        }
        $nbAModerer = count($listeModeration);
        return array($nbAModerer, $listeModeration);
    }

    // Recharche Maj GRR
    public static function RechercheMajGRR() {
        global $gm_version_grr, $gm_grr_devel_url, $gc_Recherche_MAJ;

        $resultText = "";
        $resultNum = 0; // 0 : pas de résultat, 1 : pas de recherche, 2 : maj à jour, 3 :  maj dispo
        $derniereVersion = "";


        if($gc_Recherche_MAJ == 1)
        {

            $url = "https://grr.devome.com/API/majgrr.php";
            $opts = [
                    'http' => [
                            'method' => 'GET',
                            'timeout' => 2,
                            'header' => [
                                    'User-Agent: PHP'
                            ]
                    ]
            ];
            
            $ctx = stream_context_create($opts);
            $json = @file_get_contents( $url, 0, $ctx );
            
            $myObj = json_decode($json);

            if($json === FALSE) {
                $resultText = "<span class=\"label label-info\">".get_vocab("maj_impossible_rechercher")."</span>". get_vocab("maj_go_www")."<a href=\"".$gm_grr_devel_url."\">".get_vocab("mrbs")."</a>";
                $resultNum = 0;
            } else{

                $derniereVersion = substr($myObj->tag_name,1);

                if (version_compare($gm_version_grr, $derniereVersion, '<')) {
                    $resultText = "<span class=\"label label-warning\">".get_vocab("maj_dispo")." : ".$myObj->tag_name." - ".$myObj->published_at."</span>";
                    $resultNum = 3;
                } else{
                    $resultText = "<span class=\"label label-success\">".get_vocab("maj_dispo_aucune")."</span>";
                    $resultNum = 2;
                }
            }
        } else {
            $resultText = "<span class=\"label label-info\">".get_vocab("maj_recherche_desactive")."</span> ". get_vocab("maj_go_www")."<a href=\"".$gm_grr_devel_url."\">".get_vocab("mrbs")."</a>";
            $resultNum = 1;
        }

        return array($resultText, $resultNum, $derniereVersion);
    }

    /**
     * Recherche des mises à jour des modules externes.
     *
     * Chaque module décrit ses versions publiées dans un JSON (format de maj.json) :
     *   { "ref": "...", "versions": [ { "version", "date", "grr_mini", "grr_max", "url", "notes" }, ... ] }
     * - $module_url_maj renseigné dans infos.php : GRR lit ce JSON (https uniquement) ;
     * - $module_url_maj vide : GRR interroge en un seul appel le serveur officiel, qui renvoie
     *   { "<ref>": { "ref": "...", "versions": [...] }, ... } pour les modules qu'il connaît.
     * Les réponses sont mises en cache (24 h, 1 h en cas d'échec) dans var/cache/modules_maj.json.
     *
     * @param array $modules [dossier => ['ref' => ..., 'version' => ..., 'url_maj' => ...]]
     * @return array [dossier => ['etat' => 'a_jour'|'dispo'|'incompatible'|'impossible', 'version', 'date', 'url', 'notes']]
     *               Un module absent du résultat n'a pas pu être vérifié (recherche désactivée, module inconnu du serveur).
     */
    public static function RechercheMajModules(array $modules) {
        global $gm_version_grr, $gm_grr_devel_url, $gc_Recherche_MAJ;

        $resultats = array();
        if ($gc_Recherche_MAJ != 1 || count($modules) == 0)
            return $resultats;

        $cache = self::MajModulesCacheLire();
        $cacheModifie = false;

        // 1. Modules sans URL propre : un seul appel au serveur officiel
        $refsCentrales = array();
        foreach ($modules as $module) {
            if ($module['url_maj'] === '')
                $refsCentrales[] = $module['ref'];
        }
        $central = null;
        if (count($refsCentrales) > 0) {
            $refsCentrales = array_values(array_unique($refsCentrales));
            sort($refsCentrales);
            $url = $gm_grr_devel_url."API/majmodules.php?".http_build_query(array('grr' => $gm_version_grr, 'ref' => $refsCentrales));
            $central = self::MajModulesTelecharger('central:'.implode(',', $refsCentrales), $url, $cache, $cacheModifie, $refsCentrales);
        }

        // 2. Comparaison, module par module
        foreach ($modules as $dossier => $module) {
            if ($module['url_maj'] === '') {
                if ($central === false) {
                    $resultats[$dossier] = array('etat' => 'impossible');
                    continue;
                }
                if (!is_array($central) || !isset($central[$module['ref']]) || !is_array($central[$module['ref']]))
                    continue; // Module inconnu du serveur officiel : rien à afficher
                $donnees = $central[$module['ref']];
            } else {
                if (!self::MajModulesUrlValide($module['url_maj'])) {
                    $resultats[$dossier] = array('etat' => 'impossible');
                    continue;
                }
                $donnees = self::MajModulesTelecharger('url:'.$module['url_maj'], $module['url_maj'], $cache, $cacheModifie);
                if (!is_array($donnees)) {
                    $resultats[$dossier] = array('etat' => 'impossible');
                    continue;
                }
            }

            // Le JSON doit concerner ce module
            if (isset($donnees['ref']) && $donnees['ref'] !== $module['ref']) {
                $resultats[$dossier] = array('etat' => 'impossible');
                continue;
            }

            $resultats[$dossier] = self::MajModulesComparer($module['version'], $donnees, $gm_version_grr);
        }

        if ($cacheModifie)
            self::MajModulesCacheEcrire($cache);

        return $resultats;
    }

    /**
     * Modules externes présents dans personnalisation/modules, décrits pour RechercheMajModules().
     * infos.php est lu dans la portée de la fonction : ses variables ne passent pas d'un module à l'autre.
     * @return array [dossier => ['ref' => ..., 'version' => ..., 'url_maj' => ...]]
     */
    public static function DescripteursMajModules() {
        $modules = array();
        $racine = dirname(__DIR__, 2).'/personnalisation/modules/';
        if (!is_dir($racine))
            return $modules;
        foreach (new DirectoryIterator($racine) as $fichier) {
            if (!$fichier->isDir() || $fichier->isDot())
                continue;
            $dossier = $fichier->getFilename();
            $descripteur = self::DescripteurMajModule($racine.$dossier.'/infos.php', $dossier);
            if ($descripteur !== null)
                $modules[$dossier] = $descripteur;
        }
        return $modules;
    }

    private static function DescripteurMajModule($infos, $dossier) {
        if (!is_file($infos))
            return null;
        $module_nom = "";
        $module_ref = "";
        $module_version = "";
        $module_url_maj = "";
        include $infos;
        if ($module_nom == "")
            return null;
        return array(
            'ref' => (is_string($module_ref) && $module_ref !== '') ? $module_ref : $dossier,
            'version' => (string)$module_version,
            'url_maj' => is_string($module_url_maj) ? trim($module_url_maj) : '',
        );
    }

    /**
     * Synthèse pour le tableau de bord : nombre de modules à mettre à jour et nombre de modules vérifiés.
     * @return array ['dispo' => int, 'verifies' => int]
     */
    public static function SyntheseMajModules() {
        $dispo = 0;
        $verifies = 0;
        foreach (self::RechercheMajModules(self::DescripteursMajModules()) as $maj) {
            if ($maj['etat'] == 'dispo')
                $dispo++;
            if ($maj['etat'] == 'dispo' || $maj['etat'] == 'a_jour')
                $verifies++;
        }
        return array('dispo' => $dispo, 'verifies' => $verifies);
    }

    // Choisit la version la plus récente compatible avec cette version de GRR et la compare à la version installée
    private static function MajModulesComparer($versionInstallee, array $donnees, $versionGRR) {
        if (!isset($donnees['versions']) || !is_array($donnees['versions']))
            return array('etat' => 'impossible');

        $meilleure = null;
        $versionValide = false;
        foreach ($donnees['versions'] as $v) {
            if (!is_array($v) || !self::MajModulesVersionValide($v['version'] ?? null))
                continue;
            $versionValide = true;
            $mini = $v['grr_mini'] ?? '';
            $maxi = $v['grr_max'] ?? '';
            if ($mini !== '' && (!self::MajModulesVersionValide($mini) || version_compare($versionGRR, $mini, '<')))
                continue;
            if ($maxi !== '' && (!self::MajModulesVersionValide($maxi) || version_compare($versionGRR, $maxi, '>')))
                continue;
            if ($meilleure === null || version_compare($v['version'], $meilleure['version'], '>'))
                $meilleure = $v;
        }

        if (!$versionValide)
            return array('etat' => 'impossible');
        if ($meilleure === null)
            return array('etat' => 'incompatible');

        $date = (isset($meilleure['date']) && is_string($meilleure['date']) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $meilleure['date'])) ? $meilleure['date'] : '';
        $url = (isset($meilleure['url']) && self::MajModulesUrlValide($meilleure['url'])) ? $meilleure['url'] : '';
        $notes = (isset($meilleure['notes']) && is_string($meilleure['notes'])) ? mb_substr(trim(strip_tags($meilleure['notes'])), 0, 300) : '';

        return array(
            'etat' => version_compare((string)$versionInstallee, $meilleure['version'], '<') ? 'dispo' : 'a_jour',
            'version' => $meilleure['version'],
            'date' => $date,
            'url' => $url,
            'notes' => $notes,
        );
    }

    private static function MajModulesVersionValide($version) {
        return is_string($version) && preg_match('/^[0-9][0-9A-Za-z.\-]{0,29}$/', $version);
    }

    private static function MajModulesUrlValide($url) {
        return is_string($url) && strlen($url) <= 500 && filter_var($url, FILTER_VALIDATE_URL) !== false
            && strtolower((string)parse_url($url, PHP_URL_SCHEME)) === 'https';
    }

    // Lit un JSON distant (via le cache) ; renvoie le tableau décodé, ou false en cas d'échec
    // $refsAttendues (serveur officiel) : si l'une manque dans la réponse en cache, elle est revérifiée au bout d'1 h et non de 24 h,
    // pour qu'un module ajouté au serveur après coup soit vu rapidement.
    private static function MajModulesTelecharger($cle, $url, array &$cache, &$cacheModifie, array $refsAttendues = array()) {
        $maintenant = time();
        if (isset($cache[$cle]['t'])) {
            $duree = $cache[$cle]['ok'] ? 86400 : 3600;
            if ($cache[$cle]['ok']) {
                foreach ($refsAttendues as $ref) {
                    if (!is_array($cache[$cle]['data']) || !isset($cache[$cle]['data'][$ref])) {
                        $duree = 3600;
                        break;
                    }
                }
            }
            if ($maintenant - $cache[$cle]['t'] < $duree)
                return $cache[$cle]['ok'] ? $cache[$cle]['data'] : false;
        }

        $ctx = stream_context_create(array(
            'http' => array(
                'method' => 'GET',
                'timeout' => 2,
                'follow_location' => 1,
                'max_redirects' => 3, // GitHub redirige releases/latest/download vers le fichier
                'header' => array('User-Agent: PHP', 'Accept: application/json'),
            ),
        ));
        $json = @file_get_contents($url, false, $ctx, 0, 200000);
        $donnees = ($json === false) ? null : json_decode($json, true);
        $ok = is_array($donnees);

        $cache[$cle] = array('t' => $maintenant, 'ok' => $ok, 'data' => $ok ? $donnees : null);
        $cacheModifie = true;

        return $ok ? $donnees : false;
    }

    private static function MajModulesCacheFichier() {
        return dirname(__DIR__, 2).'/var/cache/modules_maj.json';
    }

    private static function MajModulesCacheLire() {
        $fichier = self::MajModulesCacheFichier();
        if (!is_file($fichier))
            return array();
        $cache = json_decode((string)@file_get_contents($fichier), true);
        if (!is_array($cache))
            return array();
        // Purge des entrées de plus de 7 jours (modules supprimés, URL changées)
        foreach ($cache as $cle => $entree) {
            if (!isset($entree['t']) || time() - $entree['t'] > 604800)
                unset($cache[$cle]);
        }
        return $cache;
    }

    private static function MajModulesCacheEcrire(array $cache) {
        $fichier = self::MajModulesCacheFichier();
        if (!is_dir(dirname($fichier)))
            @mkdir(dirname($fichier), 0775, true);
        @file_put_contents($fichier, json_encode($cache), LOCK_EX);
    }
}

?>
