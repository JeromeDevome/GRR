<?php
/**
 * echangeresa.php
 * Interface d'échange d'une réservation avec une autre, à choisir
 * Ce script fait partie de l'application GRR
 * Dernière modification : $Date: 2026-12-15 10:00$
 * @author    Laurent Delineau & JeromeB & Yan Naessens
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

$grr_script_name = "echangeresa.php";

$trad = $vocab;

$current_user = getUserName();
if ((Settings::get("authentification_obli") == 0) && ($current_user == ''))
	$type_session = "no_session";
else
	$type_session = "with_session";

$series = isset($_GET["series"]) ? $_GET["series"] : NULL;
if (isset($series))
	$series = intval($series);
$page = verif_page();

if (isset($_GET["id"]))
	$id = intval($_GET["id"]);
else {
    header("Location: ./app.php?p=jour");
	die();
}

if (Settings::get("fct_echange_resa") != "y"){
    header("Location: ./app.php?p=jour");
	die();
}


if (isset($_GET["id_alt"]))
    $idAlt = intval($_GET['id_alt']);

$d['cssTypeResa'] = cssTypeResa();

$resa1      = array(); // resa de base
$resaDispo  = array(); // resa pouvant être échangé
$resa2      = array(); // resa sélectionné pour échange

function libelle($type){ // rend la description du type_lettre de réservation
    $sql = "SELECT type_name FROM ".TABLE_PREFIX."_type_area WHERE type_letter ='".$type."' ";
    $res = grr_sql_query($sql);
    if ($res){
        return grr_sql_row($res,0)[0];
    }
    else
        print(grr_sql_error($res));
    grr_sql_free($res);
}

function roomDesc($id_room){ // rend nom (description) à partir de l'identifiant de la ressource
    $sql = "SELECT room_name,description FROM ".TABLE_PREFIX."_room WHERE id = '".$id_room."' ";
    $res = grr_sql_query($sql);
    if ($res){
        $data = grr_sql_row($res,0);
        $desc = $data[0];
        if ($data[1]!=''){$desc .= ' ('.$data[1].')';}
        return $desc;
    }
    else
        print(grr_sql_error($res));
    grr_sql_free($res);
}

/* Mode de créneaux (heures ou intitulés) du domaine d'une ressource, mis en cache */
function enablePeriodsRessource($id_room){
    static $cache = array();
    if (!isset($cache[$id_room]))
        $cache[$id_room] = grr_sql_query1("SELECT a.enable_periods FROM ".TABLE_PREFIX."_area a JOIN ".TABLE_PREFIX."_room r ON r.area_id = a.id WHERE r.id = '".intval($id_room)."'");
    return $cache[$id_room];
}

/* Droits de $user sur la ressource $id_room (accès, fiche de réservation, ressource restreinte), mis en cache */
function droitsRessourceEchange($user, $id_room){
    static $cache = array();
    if (!isset($cache[$id_room])){
        $who_can_book = grr_sql_query1("SELECT who_can_book FROM ".TABLE_PREFIX."_room WHERE id='".intval($id_room)."' ");
        $user_can_book = $who_can_book || (SecuAccess::UserBookingResourceRestrict($user, $id_room));
        $cache[$id_room] = (SecuAccess::UserResource($user, $id_room)
            && SecuAccess::UserSheetReservation($user, $id_room)
            && $user_can_book);
    }
    return $cache[$id_room];
}

/* Vérifie qu'une réservation peut être placée sur $id_room de $start à $end :
 * - aucun conflit avec une autre réservation que les deux réservations échangées ($id1, $id2)
 * - délais minimum / maximum de réservation, durée maximale, réservation dans le passé
 */
function placementPossible($user, $id_room, $start, $end, $id1, $id2){
    $nb = grr_sql_query1("SELECT COUNT(*) FROM ".TABLE_PREFIX."_entry WHERE room_id = '".intval($id_room)."' AND start_time < '".intval($end)."' AND end_time > '".intval($start)."' AND supprimer = 0 AND id NOT IN (".intval($id1).",".intval($id2).")");
    if ($nb != 0)
        return false;
    $enable_periods = enablePeriodsRessource($id_room);
    if (!verif_booking_date($user, -1, $id_room, $start, time(), $enable_periods))
        return false;
    if (!verif_delais_max_resa_room($user, $id_room, $start))
        return false;
    if (!verif_delais_min_resa_room($user, $id_room, $start, $enable_periods))
        return false;
    if (!verif_duree_max_resa_area($user, $id_room, $start, $end))
        return false;
    // heures d'ouverture et jours affichés du domaine (mêmes contrôles que editentreetrt.php)
    // la réservation conservant sa durée, sa nouvelle fin peut dépasser l'heure de fin du domaine
    $id_area = mrbsGetRoomArea($id_room);
    if (resa_est_hors_reservation2($start, $end, $id_area))
        return false;
    if (!verif_heure_debut_fin($start, $end, $id_area))
        return false;
    return true;
}

/* Nouvelle position d'une réservation après l'échange :
 * elle prend la ressource et l'heure de début de $cible, et conserve sa propre durée
 * @return array : room_id, start_time, end_time
 */
function nouvellePosition($resa, $cible){
    return array(
        'room_id'    => $cible['room_id'],
        'start_time' => $cible['start_time'],
        'end_time'   => $cible['start_time'] + ($resa['end_time'] - $resa['start_time'])
    );
}

/* Détermine si la réservation $resa2 peut être échangée avec $resa1 par $user.
 * L'échange donne à chaque réservation la ressource ET l'heure de début de l'autre,
 * chaque réservation conservant sa durée initiale.
 * Les deux réservations peuvent être sur la même ressource (échange des créneaux) ou non.
 * @param string $user
 * @param int $id1 / array $resa1 : la réservation de base
 * @param int $id2 / array $resa2 : la réservation candidate
 * @return bool
 */
function resaEchangeable($user, $id1, $resa1, $id2, $resa2){
    if (empty($resa2) || ($id1 == $id2))
        return false;
    // pas d'échange dans le passé, y compris pour un administrateur : les deux réservations ne doivent pas avoir commencé
    if (($resa1['start_time'] <= time()) || ($resa2['start_time'] <= time()))
        return false;
    $memeRessource = ($resa1['room_id'] == $resa2['room_id']);
    // rien à échanger si même ressource et même heure de début
    if ($memeRessource && ($resa1['start_time'] == $resa2['start_time']))
        return false;
    // on ne mélange pas un domaine en heures et un domaine en créneaux nommés
    if (enablePeriodsRessource($resa1['room_id']) != enablePeriodsRessource($resa2['room_id']))
        return false;

    // droits sur la ressource de la candidate
    if (!droitsRessourceEchange($user, $resa2['room_id']))
        return false;
    // l'utilisateur doit avoir le droit de modifier la candidate (sa réservation, ou droits de gestionnaire)
    if (!SecuAccess::IsAllowedToModifyResa($user, $id2))
        return false;
    // la candidate doit encore être modifiable (pas dans le passé)
    if (!verif_booking_date($user, $id2, $resa2['room_id'], -1, time(), enablePeriodsRessource($resa2['room_id'])))
        return false;
    // nombre maximum de réservations : seulement si la réservation de base change de ressource
    if (!$memeRessource && !UserRoomMaxBooking($user, $resa2['room_id'], 1))
        return false;

    // nouvelles positions : chaque réservation garde sa durée
    $nouv1 = nouvellePosition($resa1, $resa2);
    $nouv2 = nouvellePosition($resa2, $resa1);

    // sur la même ressource, les deux nouveaux créneaux ne doivent pas se chevaucher
    if ($memeRessource && ($nouv1['start_time'] < $nouv2['end_time']) && ($nouv2['start_time'] < $nouv1['end_time']))
        return false;

    // $resa1 prend la place de $resa2 (avec sa propre durée)
    if (!placementPossible($user, $nouv1['room_id'], $nouv1['start_time'], $nouv1['end_time'], $id1, $id2))
        return false;
    // $resa2 prend la place de $resa1 (avec sa propre durée)
    if (!placementPossible($user, $nouv2['room_id'], $nouv2['start_time'], $nouv2['end_time'], $id1, $id2))
        return false;

    return true;
}

/* Place la réservation $id à la position $nouv (ressource, début, fin) calculée par nouvellePosition()
 * Une occurrence de périodicité dont les horaires changent devient une occurrence modifiée (entry_type = 2), comme dans editentreetrt.php
 */
function placerResa($id, $resa, $nouv){
    $sql = "UPDATE ".TABLE_PREFIX."_entry SET room_id = '".intval($nouv['room_id'])."', start_time = '".intval($nouv['start_time'])."', end_time = '".intval($nouv['end_time'])."'";
    if (($resa['repeat_id'] > 0) && (($resa['start_time'] != $nouv['start_time']) || ($resa['end_time'] != $nouv['end_time'])))
        $sql .= ", entry_type = 2";
    $sql .= " WHERE id = ".intval($id);
    return grr_sql_command($sql);
}

/* Historique de la réservation $id (table log_resa, action 9 = échange) :
 * réservation avec laquelle elle a été échangée, position avant et après
 */
function logEchange($id, $resa, $nouv, $idAutre, $resaAutre){
    global $dformat;
    $infos = get_vocab('swap_entry_log').$idAutre." (".htmlspecialchars($resaAutre['name']).")<br>"
        .get_vocab('swap_entry_avant')." : ".htmlspecialchars(roomDesc($resa['room_id'])).", ".time_date_string($resa['start_time'],$dformat)." - ".time_date_string($resa['end_time'],$dformat)."<br>"
        .get_vocab('swap_entry_apres')." : ".htmlspecialchars(roomDesc($nouv['room_id'])).", ".time_date_string($nouv['start_time'],$dformat)." - ".time_date_string($nouv['end_time'],$dformat);
    insertLogResa(intval($id), 9, SecuChaine::ProtectDataSql($infos));
}

function resaAffichage($id, $resa){ // complète les informations affichées dans le tableau
    global $dformat;
    $resa['resaId'] = $id;
    $resa['resaDebut'] = time_date_string($resa['start_time'],$dformat);
    $resa['resaFin'] = time_date_string($resa['end_time'],$dformat);
    $resa['resaRessource'] = roomDesc($resa['room_id']);
    $resa['resaType'] = libelle($resa['type']);
    return $resa;
}

// Contrôle des droits sur la réservation de base, à chaque étape
$back = page_accueil();
$resa1 = mrbsGetEntryInfo($id);
if (!$resa1)
{
    showAccessDenied(page_accueil()); // l'utilisateur ne peut accéder à cette réservation... on le renvoie vers la page d'accueil
    exit();
}
$back = (isset($_SERVER['HTTP_REFERER']))? htmlspecialchars_decode($_SERVER['HTTP_REFERER'], ENT_QUOTES) : page_accueil() ;
$day   = date("d", $resa1["start_time"]);
$month = date("m", $resa1["start_time"]);
$year  = date("Y", $resa1["start_time"]);
$area  = mrbsGetRoomArea($resa1["room_id"]);
if (SecuAccess::UserLevel($current_user, -1) < 1)
{
    showAccessDenied($back);
    exit();
}
if (!SecuAccess::IsAllowedToModifyResa($current_user, $id)) // droits de l'utilisateur connecté (et non du bénéficiaire)
{
    showAccessDenied($back);
    exit;
}
if (SecuAccess::UserArea($current_user, $area) == 0)
{
    showAccessDenied($back);
    exit();
}
// est-il encore temps, ou l'utilisateur peut-il modifier la réservation ?
$room_id = $resa1["room_id"];
$date_now = time();
get_planning_area_values($area);
if ((!(verif_booking_date($current_user, $id, $room_id, -1, $date_now, $enable_periods))) || ((verif_booking_date($current_user, $id, $room_id, -1, $date_now, $enable_periods)) && ($can_delete_or_create != "y")))
{
    showAccessDenied($back);
    exit();
}

if ($resa1['start_time'] <= time()){ // pas d'échange dans le passé, y compris pour un administrateur
    $d['etape'] = 5;
    $_SESSION['ret_page'] = $back;
}
elseif (isset($idAlt)){ // les paramètres sont connus
    $resa2 = mrbsGetEntryInfo($idAlt);
    // l'échange est-il (toujours) possible ? les paramètres viennent de l'URL et le planning a pu changer depuis l'étape 1
    if (!resaEchangeable($current_user, $id, $resa1, $idAlt, $resa2))
    {
        $d['etape'] = 4; // échange impossible
    }
    elseif (isset($_GET['choix'])){ // Etape 3: la demande d'échange est confirmée
        VerifyModeDemo();
        // chaque réservation prend la ressource et les horaires de l'autre
        $res3 = placerResa($idAlt, $resa2, nouvellePosition($resa2, $resa1));
        $res4 = -1;
        if ($res3 >= 0){
            $res4 = placerResa($id, $resa1, nouvellePosition($resa1, $resa2));
            if ($res4 >= 0){
                // historique des deux réservations
                logEchange($idAlt, $resa2, nouvellePosition($resa2, $resa1), $id, $resa1);
                logEchange($id, $resa1, nouvellePosition($resa1, $resa2), $idAlt, $resa2);
                $d['etape'] = 3; // échange réussi, envoyer un mail si programmé
                if (Settings::get("automatic_mail") == 'yes'){
                    $_SESSION['session_message_error'] = send_mail($id,2,$dformat,array(),$resa1['room_id'], array());
                    $_SESSION['session_message_error'] = send_mail($idAlt,2,$dformat,array(),$resa2['room_id'], array());
                }
                hook_reservation($id, 2);
                hook_reservation($idAlt, 2);
            }
        }
        if ($res3 < 0 || $res4 < 0){
            $_SESSION['session_message_error'] = grr_sql_error();
        }
    }
    else { // Etape 2: on demande confirmation
        $d['etape'] = 2;
        // horaires après l'échange (chaque réservation garde sa durée)
        $nouv1 = nouvellePosition($resa1, $resa2);
        $nouv2 = nouvellePosition($resa2, $resa1);
        $resa1 = resaAffichage($id, $resa1);
        $resa2 = resaAffichage($idAlt, $resa2);
        $resa1['apresDebut'] = time_date_string($nouv1['start_time'],$dformat);
        $resa1['apresFin'] = time_date_string($nouv1['end_time'],$dformat);
        $resa1['apresRessource'] = roomDesc($nouv1['room_id']);
        $resa2['apresDebut'] = time_date_string($nouv2['start_time'],$dformat);
        $resa2['apresFin'] = time_date_string($nouv2['end_time'],$dformat);
        $resa2['apresRessource'] = roomDesc($nouv2['room_id']);
    }
}
else { // Etape 1: on connaît $id de la réservation à échanger, on va en chercher une autre pour l'échange
    // définit l'adresse de retour, à passer à swap_entry et à cancel
    $room_back = isset($_GET['room_back'])? $_GET['room_back'] : $room_id ;
    $_SESSION['ret_page'] = "app.php?p=".$page."&amp;year=".$year."&amp;month=".$month."&amp;day=".$day."&amp;area=".$area;
    if ((!strpos($page,"all"))&&($room_back != '0')){
       $_SESSION['ret_page'] .= "&amp;room=".intval($room_back);
    }
    // recherche les réservations à venir, sur n'importe quelle ressource (y compris la même) et à n'importe quel horaire
    // pas d'échange dans le passé : seules les réservations qui n'ont pas encore commencé sont proposées
    $sql = "SELECT id, room_id FROM ".TABLE_PREFIX."_entry WHERE (start_time > '".time()."' AND id != '".$id."' AND supprimer = 0) ORDER BY start_time, room_id";
    $reps = grr_sql_query($sql);
    if (!$reps)
        grr_sql_error($reps);
    else {
        // on ne garde que les réservations que l'utilisateur peut échanger, et sans conflit après l'échange
        foreach($reps as $a){
            // filtre rapide sur les droits de la ressource (en cache) avant de charger la réservation
            if (!droitsRessourceEchange($current_user, $a['room_id']))
                continue;
            $resaPossible = mrbsGetEntryInfo($a['id']);
            if (resaEchangeable($current_user, $id, $resa1, $a['id'], $resaPossible))
                $resaDispo[] = resaAffichage($a['id'], $resaPossible);
        }
    }

    $resa1 = resaAffichage($id, $resa1);

    $d['etape'] = 1;
}

if(isset($_SESSION['ret_page']))
    $d['ret_page'] = $_SESSION['ret_page'];

echo $twig->render('echangeresa.twig', array('trad' => $trad, 'd' => $d, 'settings' => $AllSettings, 'resa1' => $resa1, 'resa2' => $resa2, 'resaDispo' => $resaDispo));
?>