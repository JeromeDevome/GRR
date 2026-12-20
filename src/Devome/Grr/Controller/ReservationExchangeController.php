<?php

namespace Devome\Grr\Controller;

use Devome\Grr\Service\GrrApplicationContext;
use Devome\Grr\Service\LegacyControllerResponse;
use SecuAccess;
use SecuChaine;
use Settings;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

final class ReservationExchangeController
{
    /** @var array<int, mixed> mode de créneaux (enable_periods) du domaine de chaque ressource */
    private array $enablePeriodsCache = [];

    /** @var array<int, bool> droits de l'utilisateur courant sur chaque ressource */
    private array $roomRightsCache = [];

    public function __construct(
        private readonly GrrApplicationContext $applicationContext,
        private readonly LegacyControllerResponse $response,
    ) {
    }

    public function exchange(Request $request): Response
    {
        $bootstrap = $this->applicationContext->boot();
        \SecuCsrf::ActiverGarde('app/echangeresa'); // écriture en GET : jeton exigé (lien ?csrf_jeton=… ou en-tête AJAX)
        $context = $bootstrap['context'];
        foreach ($context as $name => $value) {
            $GLOBALS[$name] = $value;
        }
        $_GET = $request->query->all();
        $_POST = $request->request->all();
        $_REQUEST = array_merge($_GET, $_POST, $_COOKIE);

        return $this->response->capture($bootstrap, function () use ($context): void {
            global $d, $vocab, $resolution, $morningstarts, $eveningends, $eveningends_minutes;
            global $weekstarts, $twentyfourhour_format, $enable_periods, $periods_name, $display_day, $nb_display_day;
            global $description_breve, $description_complete, $dformat, $can_delete_or_create, $AllSettings, $twig;
            $d = $context['d'] ?? [];
            $vocab = $context['vocab'] ?? [];
            extract($context, EXTR_SKIP);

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


            $current_user = getUserName();
            if ((Settings::get("authentification_obli") == 0) && ($current_user == ''))
            	$type_session = "no_session";
            else
            	$type_session = "with_session";

            $series = isset($_GET["series"]) ? $_GET["series"] : NULL;
            if (isset($series))
            	$series = intval($series);
            $page = verif_page();

            // appel depuis le drag&drop de la vue jour : réponses JSON au lieu de pages
            $ajax = isset($_GET['ajax']);
            $repondreAjax = function (array $donnees): void {
                header('Content-Type: application/json; charset=utf-8');
                echo json_encode($donnees, JSON_UNESCAPED_UNICODE);
            };
            $refuserAjax = function (string $message = '') use ($repondreAjax): void {
                $repondreAjax(['statut' => 'erreur', 'message' => $message !== '' ? $message : get_vocab('accessdenied')]);
            };

            if (isset($_GET["id"]))
            	$id = intval($_GET["id"]);
            else {
                if ($ajax) { $refuserAjax(); return; }
                header("Location: ./jour");
            	return;
            }

            if (Settings::get("fct_echange_resa") != 1){
                if ($ajax) { $refuserAjax(); return; }
                header("Location: ./jour");
            	return;
            }


            if (isset($_GET["id_alt"]))
                $idAlt = intval($_GET['id_alt']);
            elseif ($ajax) {
                $refuserAjax();
                return;
            }

            $d['cssTypeResa'] = cssTypeResa();

            $resa1      = array(); // resa de base
            $resaDispo  = array(); // resa pouvant être échangé
            $resa2      = array(); // resa sélectionné pour échange

            // refus : réponse JSON pour le drag&drop, sinon page d'accès refusé
            $refuser = function (string $message = '', ?string $retour = null) use ($ajax, $refuserAjax): void {
                if ($ajax)
                    $refuserAjax($message);
                else
                    showAccessDenied($retour ?? page_accueil());
            };

            // Contrôle des droits sur la réservation de base, à chaque étape
            $resa1 = mrbsGetEntryInfo($id);
            if (!$resa1)
            {
                $refuser(); // l'utilisateur ne peut accéder à cette réservation... on le renvoie vers la page d'accueil
                return;
            }
            $back = (isset($_SERVER['HTTP_REFERER']))? htmlspecialchars_decode($_SERVER['HTTP_REFERER'], ENT_QUOTES) : page_accueil() ;
            $day   = date("d", $resa1["start_time"]);
            $month = date("m", $resa1["start_time"]);
            $year  = date("Y", $resa1["start_time"]);
            $area  = mrbsGetRoomArea($resa1["room_id"]);
            if (SecuAccess::UserLevel($current_user, -1) < 1)
            {
                $refuser('', $back);
                return;
            }
            if (!SecuAccess::IsAllowedToModifyResa($current_user, $id)) // droits de l'utilisateur connecté (et non du bénéficiaire)
            {
                $refuser(get_vocab('swap_entry_refus_modification'), $back);
                return;
            }
            if (SecuAccess::UserArea($current_user, $area) == 0)
            {
                $refuser('', $back);
                return;
            }
            // est-il encore temps, ou l'utilisateur peut-il modifier la réservation ?
            $room_id = $resa1["room_id"];
            $date_now = time();
            get_planning_area_values($area);
            if ((!(verif_booking_date($current_user, $id, $room_id, -1, $date_now, $enable_periods))) || ($can_delete_or_create != "y"))
            {
                $refuser(get_vocab('swap_entry_refus_delai'), $back);
                return;
            }

            if ($resa1['start_time'] <= time()){ // pas d'échange dans le passé, y compris pour un administrateur
                if ($ajax) { $refuserAjax(get_vocab('swap_entry_passe')); return; }
                $d['etape'] = 5;
                $_SESSION['ret_page'] = $back;
            }
            elseif (isset($idAlt)){ // les paramètres sont connus
                $resa2 = mrbsGetEntryInfo($idAlt);
                // l'échange est-il (toujours) possible ? les paramètres viennent de l'URL et le planning a pu changer depuis l'étape 1
                if (!$this->isExchangeable($current_user, $id, $resa1, $idAlt, $resa2))
                {
                    if ($ajax) { $refuserAjax(get_vocab('swap_entry_impossible')); return; }
                    $d['etape'] = 4; // échange impossible
                }
                elseif (isset($_GET['choix'])){ // Etape 3: la demande d'échange est confirmée
                    VerifyModeDemo();
                    // chaque réservation prend la ressource et les horaires de l'autre
                    $nouv1 = $this->newPosition($resa1, $resa2);
                    $nouv2 = $this->newPosition($resa2, $resa1);
                    $res3 = $this->moveEntry($idAlt, $resa2, $nouv2);
                    $res4 = -1;
                    if ($res3 >= 0){
                        $res4 = $this->moveEntry($id, $resa1, $nouv1);
                        if ($res4 >= 0){
                            // historique des deux réservations
                            $this->logExchange($idAlt, $resa2, $nouv2, $id, $resa1);
                            $this->logExchange($id, $resa1, $nouv1, $idAlt, $resa2);
                            $d['etape'] = 3; // échange réussi, envoyer un mail si programmé
                            if (Settings::get("automatic_mail") == 1){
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
                    if ($ajax) {
                        if (($d['etape'] ?? 0) == 3)
                            $repondreAjax(['statut' => 'ok']);
                        else
                            $refuserAjax(get_vocab('error'));
                        return;
                    }
                }
                else { // Etape 2: on demande confirmation
                    $d['etape'] = 2;
                    // horaires après l'échange (chaque réservation garde sa durée)
                    $nouv1 = $this->newPosition($resa1, $resa2);
                    $nouv2 = $this->newPosition($resa2, $resa1);
                    $resa1 = $this->displayEntry($id, $resa1);
                    $resa2 = $this->displayEntry($idAlt, $resa2);
                    $resa1['apresDebut'] = time_date_string($nouv1['start_time'],$dformat);
                    $resa1['apresFin'] = time_date_string($nouv1['end_time'],$dformat);
                    $resa1['apresRessource'] = $this->roomDescription($nouv1['room_id']);
                    $resa2['apresDebut'] = time_date_string($nouv2['start_time'],$dformat);
                    $resa2['apresFin'] = time_date_string($nouv2['end_time'],$dformat);
                    $resa2['apresRessource'] = $this->roomDescription($nouv2['room_id']);

                    if ($ajax) { // la popup de confirmation affiche les deux réservations, avant et après l'échange
                        $resume = static fn (array $r): array => [
                            'nom' => (string) $r['name'],
                            'debut' => (string) $r['resaDebut'],
                            'fin' => (string) $r['resaFin'],
                            'ressource' => (string) $r['resaRessource'],
                            'beneficiaire' => (string) $r['beneficiaire'],
                            'type' => (string) $r['resaType'],
                            'apresDebut' => (string) $r['apresDebut'],
                            'apresFin' => (string) $r['apresFin'],
                            'apresRessource' => (string) $r['apresRessource'],
                        ];
                        $repondreAjax(['statut' => 'ok', 'resa1' => $resume($resa1), 'resa2' => $resume($resa2)]);
                        return;
                    }
                }
            }
            else { // Etape 1: on connaît $id de la réservation à échanger, on va en chercher une autre pour l'échange
                // définit l'adresse de retour, à passer à swap_entry et à cancel
                $room_back = isset($_GET['room_back'])? $_GET['room_back'] : $room_id ;
                $_SESSION['ret_page'] = $page."?year=".$year."&month=".$month."&day=".$day."&area=".$area; // "&" brut : échappé par Twig à l'affichage
                if ((!strpos($page,"all"))&&($room_back != '0')){
                   $_SESSION['ret_page'] .= "&room=".intval($room_back);
                }
                // recherche les réservations à venir, sur n'importe quelle ressource (y compris la même) et à n'importe quel horaire
                // pas d'échange dans le passé : seules les réservations qui n'ont pas encore commencé sont proposées
                $sql = "SELECT id, room_id FROM ".TABLE_PREFIX."_entry WHERE (start_time > ? AND id != ? AND supprimer = 0) ORDER BY start_time, room_id";
                $reps = grr_sql_query($sql, "ii", [time(), (int)$id]);
                if (!$reps)
                    grr_sql_error($reps);
                else {
                    // on ne garde que les réservations que l'utilisateur peut échanger, et sans conflit après l'échange
                    foreach($reps as $a){
                        // filtre rapide sur les droits de la ressource (en cache) avant de charger la réservation
                        if (!$this->canUseRoom($current_user, (int) $a['room_id']))
                            continue;
                        $resaPossible = mrbsGetEntryInfo($a['id']);
                        if ($this->isExchangeable($current_user, $id, $resa1, (int) $a['id'], $resaPossible))
                            $resaDispo[] = $this->displayEntry((int) $a['id'], $resaPossible);
                    }
                }

                $resa1 = $this->displayEntry($id, $resa1);

                $d['etape'] = 1;
            }

            if(isset($_SESSION['ret_page']))
                $d['ret_page'] = $_SESSION['ret_page'];

            echo $twig->render('echangeresa.twig', array('d' => $d, 'settings' => $AllSettings, 'resa1' => $resa1, 'resa2' => $resa2, 'resaDispo' => $resaDispo));

        });
    }

    /* Mode de créneaux (heures ou intitulés) du domaine d'une ressource, mis en cache */
    private function roomEnablePeriods(int $roomId): mixed
    {
        if (!array_key_exists($roomId, $this->enablePeriodsCache)) {
            $this->enablePeriodsCache[$roomId] = grr_sql_query1(
                'SELECT a.enable_periods FROM '.TABLE_PREFIX.'_area a JOIN '.TABLE_PREFIX.'_room r ON r.area_id = a.id WHERE r.id = ?', 'i', [$roomId]
            );
        }

        return $this->enablePeriodsCache[$roomId];
    }

    /* Droits de $user sur la ressource (accès, fiche de réservation, ressource restreinte), mis en cache */
    private function canUseRoom(string $user, int $roomId): bool
    {
        if (!array_key_exists($roomId, $this->roomRightsCache)) {
            $whoCanBook = grr_sql_query1('SELECT who_can_book FROM '.TABLE_PREFIX.'_room WHERE id=?', 'i', [(int) $roomId]);
            $userCanBook = $whoCanBook || SecuAccess::UserBookingResourceRestrict($user, $roomId);
            $this->roomRightsCache[$roomId] = SecuAccess::UserArea($user, (int) mrbsGetRoomArea($roomId)) != 0
                && SecuAccess::UserResource($user, $roomId)
                && SecuAccess::UserSheetReservation($user, $roomId)
                && $userCanBook;
        }

        return $this->roomRightsCache[$roomId];
    }

    /* Vérifie qu'une réservation peut être placée sur $roomId de $start à $end :
     * - aucun conflit avec une autre réservation que les deux réservations échangées ($id1, $id2)
     * - délais minimum / maximum de réservation, durée maximale, réservation dans le passé
     * - heures d'ouverture et jours affichés du domaine
     */
    private function canPlace(string $user, int $roomId, int $start, int $end, int $id1, int $id2): bool
    {
        $nb = grr_sql_query1(
            'SELECT COUNT(*) FROM '.TABLE_PREFIX.'_entry WHERE room_id = ?'
            .' AND start_time < ? AND end_time > ?'
            .' AND supprimer = 0 AND id NOT IN (?, ?)',
            'iiiii', [$roomId, $end, $start, $id1, $id2]
        );
        if ($nb != 0) {
            return false;
        }
        $enablePeriods = $this->roomEnablePeriods($roomId);
        if (!verif_booking_date($user, -1, $roomId, $start, time(), $enablePeriods)) {
            return false;
        }
        if (!verif_delais_max_resa_room($user, $roomId, $start)) {
            return false;
        }
        if (!verif_delais_min_resa_room($user, $roomId, $start, $enablePeriods)) {
            return false;
        }
        if (!verif_duree_max_resa_area($user, $roomId, $start, $end)) {
            return false;
        }
        // mêmes contrôles que la soumission d'une réservation :
        // la réservation conservant sa durée, sa nouvelle fin peut dépasser l'heure de fin du domaine
        $areaId = mrbsGetRoomArea($roomId);
        if (resa_est_hors_reservation2($start, $end, $areaId)) {
            return false;
        }
        if (!verif_heure_debut_fin($start, $end, $areaId)) {
            return false;
        }

        return true;
    }

    /* Nouvelle position d'une réservation après l'échange :
     * elle prend la ressource et l'heure de début de $target, et conserve sa propre durée
     */
    private function newPosition(array $entry, array $target): array
    {
        return [
            'room_id' => (int) $target['room_id'],
            'start_time' => (int) $target['start_time'],
            'end_time' => (int) $target['start_time'] + ((int) $entry['end_time'] - (int) $entry['start_time']),
        ];
    }

    /* Détermine si la réservation $resa2 peut être échangée avec $resa1 par $user.
     * L'échange donne à chaque réservation la ressource ET l'heure de début de l'autre,
     * chaque réservation conservant sa durée initiale.
     * Les deux réservations peuvent être sur la même ressource (échange des créneaux) ou non.
     */
    private function isExchangeable(string $user, int $id1, array $resa1, int $id2, mixed $resa2): bool
    {
        if (empty($resa2) || $id1 == $id2) {
            return false;
        }
        // pas d'échange dans le passé, y compris pour un administrateur : les deux réservations ne doivent pas avoir commencé
        if ($resa1['start_time'] <= time() || $resa2['start_time'] <= time()) {
            return false;
        }
        $room1 = (int) $resa1['room_id'];
        $room2 = (int) $resa2['room_id'];
        $sameRoom = ($room1 === $room2);
        // rien à échanger si même ressource et même heure de début
        if ($sameRoom && $resa1['start_time'] == $resa2['start_time']) {
            return false;
        }
        // on ne mélange pas un domaine en heures et un domaine en créneaux nommés
        if ($this->roomEnablePeriods($room1) != $this->roomEnablePeriods($room2)) {
            return false;
        }

        // droits sur la ressource de la candidate
        if (!$this->canUseRoom($user, $room2)) {
            return false;
        }
        // l'utilisateur doit avoir le droit de modifier la candidate (sa réservation, ou droits de gestionnaire)
        if (!SecuAccess::IsAllowedToModifyResa($user, $id2)) {
            return false;
        }
        // la candidate doit encore être modifiable (pas dans le passé)
        if (!verif_booking_date($user, $id2, $room2, -1, time(), $this->roomEnablePeriods($room2))) {
            return false;
        }
        // nombre maximum de réservations : seulement si la réservation de base change de ressource
        if (!$sameRoom && !UserRoomMaxBooking($user, $room2, 1)) {
            return false;
        }

        // nouvelles positions : chaque réservation garde sa durée
        $new1 = $this->newPosition($resa1, $resa2);
        $new2 = $this->newPosition($resa2, $resa1);

        // sur la même ressource, les deux nouveaux créneaux ne doivent pas se chevaucher
        if ($sameRoom && $new1['start_time'] < $new2['end_time'] && $new2['start_time'] < $new1['end_time']) {
            return false;
        }

        // $resa1 prend la place de $resa2, et inversement (chacune avec sa propre durée)
        return $this->canPlace($user, $new1['room_id'], $new1['start_time'], $new1['end_time'], $id1, $id2)
            && $this->canPlace($user, $new2['room_id'], $new2['start_time'], $new2['end_time'], $id1, $id2);
    }

    /* Place la réservation $id à la position $new calculée par newPosition()
     * Une occurrence de périodicité dont les horaires changent devient une occurrence modifiée (entry_type = 2), comme à la soumission d'une réservation
     */
    private function moveEntry(int $id, array $entry, array $new): int
    {
        $sql = 'UPDATE '.TABLE_PREFIX.'_entry SET room_id = ?, start_time = ?, end_time = ?';
        if ($entry['repeat_id'] > 0 && ($entry['start_time'] != $new['start_time'] || $entry['end_time'] != $new['end_time'])) {
            $sql .= ', entry_type = 2';
        }
        $sql .= ' WHERE id = ?';

        return (int) grr_sql_command($sql, 'iiii', [(int) $new['room_id'], (int) $new['start_time'], (int) $new['end_time'], $id]);
    }

    /* Historique de la réservation $id (table log_resa, action 9 = échange) :
     * réservation avec laquelle elle a été échangée, position avant et après
     */
    private function logExchange(int $id, array $entry, array $new, int $otherId, array $otherEntry): void
    {
        global $dformat;

        $infos = get_vocab('swap_entry_log').$otherId.' ('.htmlspecialchars($otherEntry['name']).')<br>'
            .get_vocab('swap_entry_avant').' : '.htmlspecialchars($this->roomDescription((int) $entry['room_id'])).', '
            .time_date_string($entry['start_time'], $dformat).' - '.time_date_string($entry['end_time'], $dformat).'<br>'
            .get_vocab('swap_entry_apres').' : '.htmlspecialchars($this->roomDescription($new['room_id'])).', '
            .time_date_string($new['start_time'], $dformat).' - '.time_date_string($new['end_time'], $dformat);
        insertLogResa($id, 9, $infos);
    }

    /* Complète les informations affichées dans le tableau */
    private function displayEntry(int $id, array $entry): array
    {
        global $dformat;

        $entry['resaId'] = $id;
        $entry['resaDebut'] = time_date_string($entry['start_time'], $dformat);
        $entry['resaFin'] = time_date_string($entry['end_time'], $dformat);
        $entry['resaRessource'] = $this->roomDescription((int) $entry['room_id']);
        $entry['resaType'] = $this->reservationType($entry['type']);

        return $entry;
    }

    private function reservationType(string $type): string
    {
        $result = grr_sql_query(
            'SELECT type_name FROM '.TABLE_PREFIX.'_type_area WHERE type_letter=?',
            's', [$type]
        );
        if (!$result) {
            throw new \RuntimeException('Unable to load the reservation type.');
        }

        $row = grr_sql_row($result, 0);
        grr_sql_free($result);

        return (string) ($row[0] ?? '');
    }

    private function roomDescription(int $roomId): string
    {
        $result = grr_sql_query(
            'SELECT room_name, description FROM '.TABLE_PREFIX.'_room WHERE id=?', 'i', [(int) $roomId]
        );
        if (!$result) {
            throw new \RuntimeException('Unable to load the resource description.');
        }

        $row = grr_sql_row($result, 0);
        grr_sql_free($result);
        if (!$row) {
            return '';
        }

        return (string) $row[0].($row[1] !== '' ? ' ('.$row[1].')' : '');
    }
}
