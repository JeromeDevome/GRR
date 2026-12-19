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
}

?>
