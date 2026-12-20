<?php

namespace Devome\Grr\Controller;

use Devome\Grr\Service\GrrApplicationContext;
use Devome\Grr\Service\LegacyControllerResponse;
use Exception;
use Import;
use SecuAccess;
use SecuChaine;
use Settings;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Contracts\Translation\TranslatorInterface;

final class ReservationEditSubmitController
{
    public function __construct(
        private readonly GrrApplicationContext $applicationContext,
        private readonly TranslatorInterface $translator,
        private readonly LegacyControllerResponse $response,
    ) {
    }

    public function submit(Request $request): Response
    {
        return $this->submitWithBootstrap($request, $this->applicationContext->boot());
    }

    /**
     * @param array{context: array<string, mixed>, headers: array<string, list<string>>, status: int} $bootstrap
     */
    public function submitWithBootstrap(Request $request, array $bootstrap): Response
    {
        \SecuCsrf::ActiverGarde('app/editentreetrt'); // écriture en GET : jeton exigé (formulaire POST ou en-tête AJAX)
        $context = $bootstrap['context'];
        foreach ($context as $name => $value) {
            $GLOBALS[$name] = $value;
        }
        $_GET = $request->query->all();
        $_POST = $request->request->all();
        $_REQUEST = array_merge($_GET, $_POST, $_COOKIE);
        $this->populateLegacyUploads($request);
        $this->validateLegacyUploads($context);

        return $this->response->capture($bootstrap, function () use ($context): void {
            global $gc_SessionName, $gc_SameSite, $room, $area, $id_site, $gc_modulesActifs;
            global $d, $vocab, $resolution, $morningstarts, $eveningends, $eveningends_minutes;
            global $weekstarts, $twentyfourhour_format, $enable_periods, $periods_name, $display_day, $nb_display_day;
            global $description_breve, $description_complete, $dformat, $can_delete_or_create, $AllSettings, $twig;
            $d = $context['d'] ?? [];
            $vocab = $context['vocab'] ?? [];
            extract($context, EXTR_SKIP);

            /**
             * editentreetrt.php
             * Vérifie la validité des données de l'édition puis si OK crée une réservation (ou une série)
             * en cas d'erreur, c'est editentreetrt.twig qui affiche l'erreur et un formulaire d'options
             * Ce script fait partie de l'application GRR
             * Dernière modification : $Date: 2025-11-25 16:24$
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
             // les modifications apportées semblent OK avec la méthode GET, à vérifier quand on passera edit_entry en méthode POST
            $grr_script_name = "editentreetrt.php";


            $user =$d['gNomUser'];

            //print_r($_GET);

            // on devrait arriver sur cette page depuis editentree ou editentreetrt, 
            // il faudrait vérifier la page d'appel en pensant au timeout qui renvoie vers login.php

            // les variables attendues et leur type
            $form_vars = array(
              'Err'                => 'string',
              'envoyer_notif'      => 'int', // 0 ou 1
              'create_by'          => 'string',
              'name'               => 'string',
              'description'        => 'string',
              'start_day'          => 'int',
              'start_month'        => 'int',
              'start_year'         => 'int',
              'start_'             => 'string', // par ex. 12:00 
              'start_time'         => 'int',
              'hour'               => 'int', // depuis un planning
              'minute'             => 'int',
              'day'                => 'int',
              'month'              => 'int',
              'year'               => 'int',
              'end_day'            => 'int',
              'end_month'          => 'int',
              'end_year'           => 'int',
              'end_'               => 'string', // par ex. 14:00 
              'end_time'           => 'int',
              'all_day'            => 'string',  // yes ou vide
              'type'               => 'string',
              'rooms'              => 'array',
              'room'               => 'int',     // celle de la page d'appel
              'returl'             => 'string',  // là où aller en cas d'abandon
              'id'                 => 'int',     // id de la réservation en modification ou copie
              'rep_id'             => 'int',     // modification ou copie d'une série
              'edit_type'          => 'string',  // de quelle édition s'agit-il ? ne semble pas dans GRR
              'rep_type'           => 'int',
              'rep_end_date'       => 'string',
              'rep_day'            => 'array',   // array of bools 0|1
              'rep_opt'            => 'string',
              'rep_num_weeks'      => 'int',
              'entry_type'         => 'int',
              'repeat_id'          => 'int',
              'benef_ext_nom'      => 'string',
              'benef_ext_email'    => 'string',
              'beneficiaire'       => 'string',
              'statut_entry'       => 'string',
              'option_reservation' => 'int',
              'moderate'           => 'int',
              'courrier'           => 'string',
              'clef'               => 'string',
              'oldRessource'       => 'int', 
              'areas'              => 'int', 
              'rep_month'          => 'int', 
              'rep_month_abs1'     => 'int',
              'rep_month_abs2'     => 'int',
              'rep_end_day'        => 'int',
              'rep_end_month'      => 'int',
              'rep_end_year'       => 'int', 
              'rep_id'             => 'int',
              'rep_jour_'          => 'int',
              'cycle_cplt'         => 'string',
              'page'               => 'string', // récupérable dans page_ret, à filtrer parmi celles qui sont acceptables (plannings)
              'room_back'          => 'int', // pallie l'absence de day_all
              'page_ret'           => 'string',
              'type_affichage_reser' => 'int',
              'duration'           => 'string',
              'confirm_reservation'=> 'string',
              'period'             => 'int',
              'end_period'         => 'int',
              'dur_units'          => 'string',
              'del_entry_in_conflict' => 'string',
              'skip_entry_in_conflict' => 'string',
              'nbparticipantmax'   => 'int',
              'vacances'           => 'int', // 0: ts les jours, 1: jours de vacances scolaires, 2: jours hors vacances
              'feries'             => 'int',  // 0: ts les jours, 1: jours fériés, 2: jours ouvrés
              'start_hour'         => 'int',
              'start_minute'       => 'int',
              'end_hour'           => 'int',
              'end_minute'         => 'int'
            );
            // tableau à compléter autant que nécessaire
            // récupération des valeurs des variables passées en paramètres
            foreach($form_vars as $var => $var_type)
            {
                if ($var_type != "array"){
                    $$var = SecuChaine::GetFormVar($var, $var_type);
                    if ($var_type == "string" && $$var != ''){$$var = trim($$var);}
                }
                else{ // traitement d'un tableau
                    $$var = SecuChaine::GetFormVar($var,'');
                    $$var = (array) $$var;
                }
            }
            // traiter aussi les champs additionnels (addon_x)!
            // si appelé depuis drag&drop, on n'a transmis que les paramètres modifiés ;
            // compléter le reste avec les données de l'entrée existante
            if (isset($_REQUEST['dragdrop']) && isset($id) && $id) {
                $sql = "SELECT * FROM " . TABLE_PREFIX . "_entry WHERE id=?";
                $res2 = grr_sql_query($sql, "i", [intval($id)]);
                if ($res2 && ($row2 = grr_sql_row_keyed($res2,0))) {

                    foreach ($row2 as $colonne => $valeur) {
                        if (!isset($$colonne)) {
                            $$colonne = $valeur;
                        }
                    }
                    // bénéficiaire extérieur : beneficiaire_ext ("nom|email") est recalculé plus bas à partir de
                    // benef_ext_nom et benef_ext_email, non transmis par le drag&drop => on les reconstitue
                    if (!isset($benef_ext_nom) && !empty($row2['beneficiaire_ext'])) {
                        $partiesBenefExt = explode('|', (string) $row2['beneficiaire_ext'], 2);
                        $benef_ext_nom = $partiesBenefExt[0];
                        $benef_ext_email = $partiesBenefExt[1] ?? '';
                    }
                    // restauration des champs additionnels pour drag&drop : ces champs ne sont pas transmis
                    $areaDrag = mrbsGetRoomArea(isset($rooms[0]) ? $rooms[0] : intval($row2['room_id']));
                    if ($areaDrag) {
                        $overload_fields_drag = mrbsOverloadGetFieldslist($areaDrag);
                        foreach ($overload_fields_drag as $fld) {
                            $fid = $fld['id'];
                            $fieldname = "addon_".$fid;
                            if (!isset($$fieldname) || $$fieldname === '') {
                                $val = grrExtractValueFromOverloadDesc($row2['overload_desc'], $fid);
                                if ($val !== null) {
                                    $$fieldname = $val;
                                }
                            }
                        }
                    }
                }
            }
            // Mode vérification (formulaire de réservation, avant enregistrement) : tous les contrôles sont faits,
            // rien n'est enregistré ni supprimé ; la réponse est un JSON (voir repondreVerification)
            $verification = (isset($_REQUEST['verifier']) && $_REQUEST['verifier'] == '1');
            if ($verification) {
                unset($del_entry_in_conflict, $skip_entry_in_conflict);
            }
            // vérification
            /*echo "<br>vérification<br>";
            foreach($form_vars as $var => $var_type)
            {
                echo $var.' -> ';print_r($$var);
                echo '<br/>';
            }*/
            //return;
            // traitement des données
            // données communes
            $d['err_type'] = ''; // contient la partie du message dans le <h2>
            $d['err_msg'] = ''; // contient la partie complémentaire du message d'erreur
            $message_error = "";
            try {
                if (!$verification && (!isset($name) or (trim($name) == "")) && (Settings::get("remplissage_description_breve") != '0')){
                    $d['err_type'] = 'required';
                    throw new Exception('erreur');
                }
                $beneficiaire = isset($beneficiaire)? SecuChaine::CleanInput($beneficiaire) : "";
                $benef_ext_nom = isset($benef_ext_nom)? SecuChaine::CleanInput($benef_ext_nom) : "";
                $benef_ext_email = isset($benef_ext_email)? SecuChaine::CleanInput($benef_ext_email) : "";
                $beneficiaire_ext = concat_nom_email($benef_ext_nom, $benef_ext_email);

                if ($beneficiaire == "-1")// est-ce possible ?
                    $beneficiaire = $user;
                elseif ($beneficiaire == "0")
                {
                    if (($beneficiaire_ext == "-1") && !$verification)// est-ce possible ?
                    {
                        $d['err_type']="required";
                        throw new Exception('erreur');
                    }
                    if ($beneficiaire_ext == "-2")// est-ce possible ?
                    {
                        $d['err_type']='invalid_owner_email_address';
                        throw new Exception('erreur');
                    }
                    $beneficiaire = "";
                }

                if ((!isset($rooms[0])||(intval($rooms[0])==0))){
                    $d['err_type']="choose_a_room";
                    throw new Exception('erreur');
                }
                else {
                    $room = intval($rooms[0]); // si besoin on renvoie sur la première ressource de la sélection
                    $area = mrbsGetRoomArea($room);
                }
                if(!isset($nbparticipantmax))
                    $nbparticipantmax = 0;
                // les champs additionnels dépendant du domaine, on ne peut les traiter avant 
                $overload_data = array();
                $overload_fields_list = mrbsOverloadGetFieldslist($area);
                foreach ($overload_fields_list as $overfield=>$fieldtype)
                {
                    $id_field = $overload_fields_list[$overfield]["id"];
                    $fieldname = "addon_".$id_field;
                    $form_value = SecuChaine::GetFormVar($fieldname);
                    if ($form_value !== NULL) {
                        $$fieldname = $form_value;
                    }
                    if (($overload_fields_list[$overfield]["type"] == "numeric") && 
                        (isset($$fieldname) && ($$fieldname != '') && (!preg_match("`^[0-9]*\.{0,1}[0-9]*$`",$$fieldname))))
                    {
                        $d['err_type'] = 'invalid_parameters';
                        $d['err_msg'] = $overload_fields_list[$overfield]["name"].$this->translator->trans("deux_points").$this->translator->trans("is_not_numeric");
                        throw new Exception('erreur');
                    }
                    if (!$verification && ($overload_fields_list[$overfield]["obligatoire"] == "y") && (isset($$fieldname) && ($$fieldname != '')) == false)
                    {
                        $d['err_type'] = 'required';
                        throw new Exception('erreur');
                    }

                    if (isset($$fieldname))
                        $overload_data[$id_field] = $$fieldname;
                    else
                        $overload_data[$id_field] = "";
                }
                get_planning_area_values($area);

                if (!isset($start_day) || !isset($start_month) || !isset($start_year)) // erreur fatale : date incomplète
                {
                    $d['err_type']="incomplete_date";
                    throw new Exception('erreur');
                }
                if (check_begin_end_bookings($start_day, $start_month, $start_year))
                {
                    $date = mktime(0, 0, 0, $start_month, $start_day, $start_year); // date saisie (et non la date affichée par la page)
                    $d['err_type'] = "nobookings";
                    $d['err_msg'] = '<h3> '.affiche_date($date).'</h3>';
                    $d['err_msg'] .= $this->translator->trans("begin_bookings").'<b>'.affiche_date(Settings::get("begin_bookings")).'</b><br />';
                    $d['err_msg'] .= $this->translator->trans("end_bookings").'<b>'.affiche_date(Settings::get("end_bookings")).'</b>';
                    throw new Exception('erreur');
                }
                if (($enable_periods == 'y')&&(!isset($period))){
                    $d['err_type'] = 'missing_period';
                    throw new Exception('erreur');
                }
                
                if (isset($start_)){
                    $debut = array();
                    $debut = explode(':', $start_);
                    $start_hour = $debut[0];
                    $start_minute = isset($debut[1])? $debut[1]:'00';
                    $pos = strpos($start_minute," ");
                    if ($pos !== false){
                        $debmin = explode(' ',$start_minute);
                        $start_minute = $debmin[0];
                        if ($debmin[1] == "pm"){$start_hour += 12;}
                    }
                }
                if (isset($start_hour)){
                    $start_hour = intval($start_hour);
                    if ($start_hour > 23)
                        $start_hour = 23;
                }
                if (isset($start_minute)){
                    $start_minute = intval($start_minute);
                    if ($start_minute > 59)
                        $start_minute = 59;
                }
                if ($type_affichage_reser == 0) // définition par start_time et duration
                {
                    if ($enable_periods == 'y') // par créneaux
                    {
                        $resolution = 60;
                        $start_hour = 12;
                        $start_minute = $period;
                        $max_periods = count($periods_name);
                        if ( $dur_units == "periods" && (((int)$start_minute + (int)$duration) > $max_periods))
                            $duration = (24 * 60 * floor($duration / $max_periods)) + ($duration % $max_periods); // cas d'un changement d'heure été/hiver ???
                    }
                    $units = 1.0;
                    switch($dur_units)
                    {
                        case "years":
                        $units *= 52;
                        case "weeks":
                        $units *= 7;
                        case "days":
                        $units *= 24;
                        case "hours":
                        $units *= 60;
                        case "periods":
                        case "minutes":
                        $units *= 60;
                        case "seconds":
                        break;
                    }
                    if (isset($all_day) && ($all_day == "yes") && ($dur_units != "days"))
                    {
                        if ($enable_periods == 'y')
                        {
                            $start_time = mktime(12, 0, 0, $start_month, $start_day, $start_year);
                            $end_time   = mktime(12, $max_periods, 0, $start_month, $start_day, $start_year); // pointe sur 12:n où n est le nombre de périodes, ce n'est pas un créneau valide
                        }
                        else
                        {
                            $start_time = mktime($morningstarts, 0, 0, $start_month, $start_day, $start_year);
                            $end_time   = mktime($eveningends, $eveningends_minutes, 0, $start_month, $start_day, $start_year);
                        }
                    }
                    else
                    {
                        $start_time = mktime($start_hour, $start_minute, 0, $start_month, $start_day, $start_year);
                        $end_time   = mktime($start_hour, $start_minute, 0, $start_month, $start_day, $start_year) + intval($units) * floatval($duration);
                        if ($end_time >= $start_time){
                            $diff = $end_time - $start_time;
                            if (($tmp = $diff % $resolution) != 0 || $diff == 0)
                                $end_time += $resolution - $tmp; // arrondi à la résolution supérieure
                        }// sinon, erreur récupérée ensuite
                    }
                    $end_day = date("d",$end_time);
                    $end_month = date("m",$end_time);
                    $end_year = date("Y",$end_time);
                }
                else // définition par début et fin
                {
                    if ($enable_periods == 'y')
                    {
                        $resolution = 60;
                        $start_hour = 12;
                        $start_minute = $period;
                        $end_hour = 12;
                        if (isset($end_period))
                            $end_minute = $end_period + 1;
                        else{
                            $d['err_type'] = 'missing_end_period';
                            throw new Exception('erreur');
                        }
                    }
                    else 
                    {
                        $fin = array();
                        $fin = explode(':', SecuChaine::CleanInput($end_));
                        $end_hour = $fin[0];
                        $end_minute = $fin[1];
                        $pos = strpos($fin[1],' ');
                        if ($pos !== false){
                            $finmin = explode(" ",$fin[1]);
                            if ($finmin[1] == "pm"){$end_hour += 12;}
                        }
                    }
                    if (!isset($end_day) || !isset($end_month) || !isset($end_year) || !isset($end_hour) || !isset($end_minute) ){
                        $d['err_type'] = 'incomplete_end_date';
                        throw new Exception('erreur');
                    }
                    else
                    {
                        $minyear = date("Y", Settings::get("begin_bookings"));
                        $maxyear = date("Y", Settings::get("end_bookings"));
                        if ($end_day < 1)
                            $end_day = 1;
                        if ($end_day > 31)
                            $end_day = 31;
                        if ($end_month < 1)
                            $end_month = 1;
                        if ($end_month > 12)
                            $end_month = 12;
                        if ($end_year < $minyear)
                            $end_year = $minyear;
                        if ($end_year > $maxyear)
                            $end_year = $maxyear;
                        $start_time = mktime($start_hour, $start_minute, 0, $start_month, $start_day, $start_year);
                        $end_time   = mktime($end_hour, $end_minute, 0, $end_month, $end_day, $end_year);
                        if ($end_time >= $start_time){
                            $diff = $end_time - $start_time;
                            if (($tmp = $diff % $resolution) != 0 || $diff == 0)
                                $end_time += $resolution - $tmp; // arrondi à la résolution
                        }
                    }
                }
                if (($end_time <= $start_time)||(!checkdate($end_month, $end_day, $end_year)))
                {
                    $d['err_type'] = 'error_end_date';
                    $d['err_msg'] = 'debut '.$start_time.' fin '.$end_time;
                    $d['err_msg'] .= '<br />date de fin '.$end_day.'/'.$end_month.'/'.$end_year;
                    throw new Exception('erreur');
                }
                $starttime_midnight = mktime(0, 0, 0, $start_month, $start_day, $start_year);
                $endtime_midnight = mktime(0, 0, 0, $end_month, $end_day, $end_year);
                if (resa_est_hors_reservation($starttime_midnight , $endtime_midnight))
                {
                    $d['err_type'] = 'error_begin_end_date';
                    throw new Exception('erreur');
                }
                // ici on doit avoir start_time et end_time validés
                $end_hour = date("H",$end_time);
                $end_minute = date("i",$end_time);
                $clef = (isset($clef) && ($clef == '1'))? 1 : 0;
                $courrier = (isset($courrier) &&($courrier == '1'))? 1 : 0;
                $duration = str_replace(",", ".", "$duration ");
                $statut_entry = isset($statut_entry)? $statut_entry : "-";
                $rep_jour_c = isset($rep_jour_)? $rep_jour_ : 0;
                $cycle_cplt = isset($cycle_cplt)? intval($cycle_cplt) : 0;

                if ($cycle_cplt)
                    $rep_jour_c =-1; // indique que le cycle complet est sélectionné
                if (($rep_type == 3) && ($rep_month == 3))
                    $rep_type = 3;
                if (($rep_type == 3) && ($rep_month == 5))
                    $rep_type = 5;
                // paramètres pour une série
                if (isset($rep_type) && ($rep_type != 0) && isset($rep_end_month) && isset($rep_end_day) && isset($rep_end_year))
                {
                    $rep_enddate = mktime($end_hour, $end_minute, 0, $rep_end_month, $rep_end_day, $rep_end_year);
                    if ($rep_enddate > Settings::get("end_bookings"))
                        $rep_enddate = Settings::get("end_bookings");
                }
                else
                    $rep_type = 0; // ce n'est pas une série ou les paramètres sont incomplets
                if (!isset($rep_day))
                    $rep_day = array();
                $rep_opt = ""; // chaîne des jours choisis
                if ($rep_type == 2)
                {
                    for ($i = 0; $i < 7; $i++)
                        $rep_opt .= empty($rep_day[$i])? "0" : "1";
                }
                // filtres de périodicité : uniquement si l'affichage et l'option de périodicité correspondants sont activés dans l'administration
                $vacances = (Settings::get("show_holidays") == 1 && Settings::get("periodicite_hors_vacances") == 1 && in_array(intval($vacances), array(1, 2))) ? intval($vacances) : 0;
                $feries = (Settings::get("show_feries") == 1 && Settings::get("periodicite_hors_feries") == 1 && in_array(intval($feries), array(1, 2))) ? intval($feries) : 0;
                $filtresRep = array($vacances, $feries);
                if ($rep_type != 0)
                    $reps = mrbsGetRepeatEntryList($start_time, isset($rep_enddate)? $rep_enddate : 0, $rep_type, $rep_opt, $gc_max_rep_entrys, $rep_num_weeks, $rep_jour_c, $area, $rep_month_abs1, $rep_month_abs2, $filtresRep);
                $create_by = isset($create_by)? SecuChaine::CleanInput($create_by) : $user;
                if (isset($room_back) && ($room_back != '0'))
                    $room_back = ''; // room_back c'est NULL, '' ou '0'
                if (!isset($option_reservation))
                    $option_reservation = -1;
                if (isset($confirm_reservation))
                    $option_reservation = -1;
               // echo $page;
                $page = verif_page();
              //  echo $page;
                $referer = (isset($_SERVER['HTTP_REFERER']))? htmlspecialchars_decode($_SERVER['HTTP_REFERER'],ENT_QUOTES) :'';
                // $_SERVER['HTTP_REFERER'] ne contient pas les informations correctes s'il y a eu changement de ressource/domaine lors de l'édition de la réservation : il vaut mieux calculer la page précédente et peut-être plus tôt
                $referer = explode('?',$referer);
                if (!$referer[0])
                {
                    $back = "./editentree";
                }
                else 
                    $back = $referer[0]; 
                // les autres paramètres devraient être dans les hiddenInputs
                // print_r($back);
                // page de retour vers un planning en cas d'abandon
                $d['page_ret'] = (isset($page_ret))? $page_ret : page_accueil();
                // les ressources
                foreach ($rooms as $key=>$room_id){
                    $rooms[$key] = intval($room_id);
                }
                $date_now = time();
                if (!isset($id)){ // nouvelle réservation
                    $ignore_id = 0;
                    $repeat_id = 0;
                }
                else { // modification d'une réservation existante
                    $ignore_id = $id;
                    $repeat_id = grr_sql_query1("SELECT repeat_id FROM ".TABLE_PREFIX."_entry WHERE id=?", "i", [(int)$id]);
                    if ($repeat_id < 0)
                        $repeat_id = 0;
                }
                // bloque les accès concurrents à la table
                if (!grr_sql_mutex_lock("".TABLE_PREFIX."_entry")){
                    $d['err_type'] = 'failed_to_acquire';
                    throw new Exception('erreur');
                }
                // teste s'il est autorisé et possible de réserver
                foreach ( $rooms as $room_id )
                {
                    if ($rep_type != 0 && !empty($reps)) // périodicité
                    {
                        $diff = $end_time - $start_time;
                        if (!grrCheckOverlap($reps, $diff)){
                            $d['err_type'] = 'error_chevauchement';
                            throw new Exception('erreur');
                        }
                        if (!verif_duree_max_periodicite($user, $room_id, $start_time, $reps)){
                            $d['err_type'] = 'error_duree_max_periodicite';
                            $d['err_msg'] = $this->translator->trans('duree_max_periodicite_2').' '.duree_max_periodicite(grr_sql_query1("SELECT area_id FROM ".TABLE_PREFIX."_room WHERE id = ?", "i", [(int) $room_id])).' '.$this->translator->trans('days');
                            throw new Exception('erreur');
                        }
                        $i = 0;
                        while ($i < count($reps)) // s'arrête à la première erreur par les exceptions
                        {
                            if ((SecuAccess::UserLevel($user,-1) < 2) && (SecuAccess::VisitorBookingResource($user,$room_id) == 0)){
                                $d['err_type'] = 'reservation_impossible';
                                $d['err_msg'] = $this->translator->trans('norights');
                                throw new Exception('erreur');
                            }
                            if (!(verif_booking_date($user, -1, $room_id, $reps[$i], $date_now, $enable_periods))){
                                $d['err_type'] = 'booking_in_past';
                                $d['err_msg'] = $this->translator->trans('booking_in_past_explain_with_periodicity');
                                throw new Exception('erreur');
                            }
                            if (!(verif_duree_max_resa_area($user, $room_id, $start_time, $end_time))){
                                $d['err_type'] = 'duree_max_resa_aera';
                                throw new Exception('erreur');
                            }
                            if (!(verif_delais_max_resa_room($user, $room_id, $reps[$i]))){
                                $d['err_type'] = 'error_delais_max_resa_room';
                                throw new Exception('erreur');
                            }
                            if (!(verif_delais_min_resa_room($user, $room_id, $reps[$i], $enable_periods))){
                                $d['err_type'] = 'error_delais_min_resa_room';
                                throw new Exception('erreur');
                            }
                            if (!(verif_date_option_reservation($option_reservation, $reps[$i]))){
                                $d['err_type'] = 'error_date_confirm_reservation';
                                throw new Exception('erreur');
                            }
                            if (!(verif_qui_peut_reserver_pour($room_id, $user, $beneficiaire))){
                                $d['err_type'] = 'error_qui_peut_reserver_pour';
                                throw new Exception('erreur');
                            }
                            if (!(verif_heure_debut_fin($reps[$i], $reps[$i]+$diff, $area))){
                                $d['err_type'] = 'error_heure_debut_fin';
                                throw new Exception('erreur');
                            }
                            $i++;
                        }
                    }
                    else // réservation unique
                    {
                        if ((SecuAccess::UserLevel($user,$room_id,'room') < 2) && (SecuAccess::VisitorBookingResource($user,$room_id) == 0)){
                                $d['err_type'] = 'booking_room_out';
                                throw new Exception('erreur');
                        }
                        if (isset($id) && ($id != 0))
                        {
                            if (!(verif_booking_date($user, $id, $room_id, $start_time, $date_now, $enable_periods, $end_time))){
                                $d['err_type'] = 'booking_in_past';
                                $d['err_msg'] = $this->translator->trans('booking_in_past_explain');
                                throw new Exception('erreur');
                            }
                        }
                        else
                        {
                            if (!(verif_booking_date($user, -1, $room_id, $start_time, $date_now, $enable_periods))){
                                $d['err_type'] = 'booking_in_past';
                                $d['err_msg'] = $this->translator->trans('booking_in_past_explain');
                                throw new Exception('erreur');
                            }
                        }
                        if (!(verif_duree_max_resa_area($user, $room_id, $start_time, $end_time))){
                            $d['err_type'] = 'duree_max_resa_aera';
                            throw new Exception('erreur');
                        }
                        if (!(verif_delais_max_resa_room($user, $room_id, $start_time))){
                            $d['err_type'] = 'error_delais_max_resa_room';
                            throw new Exception('erreur');
                        }
                        if (!(verif_delais_min_resa_room($user, $room_id, $start_time, $enable_periods))){
                            $d['err_type'] = 'error_delais_min_resa_room';
                            throw new Exception('erreur');
                        }
                        if (!(verif_date_option_reservation($option_reservation, $start_time))){
                            $d['err_type'] = 'error_date_confirm_reservation';
                            throw new Exception('erreur');
                        }
                        if (!(verif_qui_peut_reserver_pour($room_id, $user, $beneficiaire))){
                            $d['err_type'] = 'error_qui_peut_reserver_pour';
                            throw new Exception('erreur');
                        }
                        if (!(verif_heure_debut_fin($start_time, $end_time, $area))){
                            $d['err_type'] = 'error_heure_debut_fin';
                            throw new Exception('erreur');
                        }
                        if (resa_est_hors_reservation2($start_time, $end_time, $area)){
                            $d['err_type'] = 'error_heure_debut_fin';
                            throw new Exception('erreur');
                        }
                    }
                    $statut_room = grr_sql_query1("SELECT statut_room from ".TABLE_PREFIX."_room where id = ?", "i", [(int)$room_id]);
                    if (($statut_room == "0") && SecuAccess::UserLevel($user,$room_id) < 3)
                    {
                        $d['err_type'] = 'booking_room_out';
                        throw new Exception('erreur');
                    }
                    if (!SecuAccess::UserResource($user, $room_id))
                    {
                        $d['err_type'] = 'booking_room_out';
                        throw new Exception('erreur');
                    }
                    // Ressource restreinte (« qui peut réserver ») : mêmes règles que le planning
                    // (sans ce contrôle, choisir la ressource dans le formulaire contournait la restriction)
                    $who_can_book_room = intval(grr_sql_query1("SELECT who_can_book FROM ".TABLE_PREFIX."_room WHERE id = ?", "i", [intval($room_id)]));
                    if (($who_can_book_room != 1) && (SecuAccess::UserLevel($user, $room_id) < 3) && !SecuAccess::UserBookingResourceRestrict($user, $room_id))
                    {
                        $d['err_type'] = 'booking_room_out';
                        throw new Exception('erreur');
                    }
                    // Domaine à accès restreint : contrôle pour chaque ressource, pas seulement pour la première
                    if (SecuAccess::UserArea($user, mrbsGetRoomArea($room_id)) == 0)
                    {
                        $d['err_type'] = "accessdenied";
                        $d['err_msg'] = $this->translator->trans("norights");
                        throw new Exception('erreur');
                    }
                }
                if (isset($id) && ($id != 0)){
                    if (!SecuAccess::IsAllowedToModifyResa($user, $id)){
                        $d['err_type'] = "accessdenied";
                        $d['err_msg'] = $this->translator->trans("norights");
                        throw new Exception('erreur');
                    }
                }
                if (SecuAccess::UserArea($user, $area) == 0){
                    $d['err_type'] = "accessdenied";
                    $d['err_msg'] = $this->translator->trans("norights");
                    throw new Exception('erreur');
                }
               // echo '1er tests passés';
                // en cas de conflit, on forme une chaîne à afficher pour la gestion des conflits
                $conflits = "";
                foreach ($rooms as $room_id)
                {
                    if ($rep_type != 0 && !empty($reps))
                    {
                        $diff = $end_time - $start_time;
                        $ignore = array();
                        if (count($reps) < $gc_max_rep_entrys)
                        {
                            if (isset($skip_entry_in_conflict) && ($skip_entry_in_conflict == 'yes')){
                                // stocke dans $ignore la liste des nouvelles réservations en conflit
                                for ($i = 0; $i < count($reps); $i++){
                                    $tmp = mrbsCheckFree($room_id, $reps[$i], $reps[$i] + $diff, $ignore_id, $repeat_id);
                                    if (!empty($tmp)){
                                        $ignore[] = $reps[$i];
                                    }
                                }
                            } elseif(isset($del_entry_in_conflict) && ($del_entry_in_conflict == 'yes')){
                                for ($i = 0; $i < count($reps); $i++)
                                {
                                    grrDelEntryInConflict($room_id, $reps[$i], $reps[$i] + $diff, $ignore_id, $repeat_id, 0);
                                }
                            } else
                            {
                                for ($i = 0; $i < count($reps); $i++)
                                {
                                    $tmp = mrbsCheckFree($room_id, $reps[$i], $reps[$i] + $diff, $ignore_id, $repeat_id);
                                    if (!empty($tmp))
                                        $conflits = $conflits . $tmp;
                                }
                            }
                        }
                        else
                        {
                            $conflits .= $this->translator->trans("too_may_entrys") . "<p>";
                            $hide_title  = 1;
                        }
                    }
                    else
                    {
                        if (isset($del_entry_in_conflict) && ($del_entry_in_conflict == 'yes'))
                            grrDelEntryInConflict($room_id, $start_time, $end_time-1, $ignore_id, $repeat_id, 0);
                        $conflits .= mrbsCheckFree($room_id, $start_time, $end_time - 1, $ignore_id, $repeat_id);
                    }
                }
                if ($conflits != ''){
                    throw new Exception('conflit');
                }
                // pas de conflit, pas d'erreur, on peut envisager de poser les réservations...
                // quelques vérifications supplémentaires
                // reste-t-il qqch à réserver ?
                if ($rep_type != 0 && empty($reps)){
                    throw new Exception('serie_vide');
                }
                $compt_room = 0;
            	foreach ($rooms as $room_id) // vérification des quotas
            	{
            		if (isset($id) and ($id != 0))
            			$compt = 0; // modification : le nombre de réservations est inchangé
            		else
            			$compt = 1; // création
            		if ($rep_type != 0 && !empty($reps))
            		{
            			if (UserRoomMaxBooking(getUserName(), $room_id, count($reps) - 1 + $compt + $compt_room) == 0)
            			{
            				if ($verification) {
            					grr_sql_mutex_unlock("".TABLE_PREFIX."_entry");
            					$this->repondreVerification('erreur', $this->translator->trans('accessdenied'), $this->translator->trans('accessdeniedtoomanybooking'));
            					return;
            				}
            				showAccessDeniedMaxBookings($day, $month, $year, $room_id, $back);
            				return;
            			}
            			else
            				$compt_room += 1;
            		}
            		else
            		{
            			if (UserRoomMaxBooking(getUserName(), $room_id, $compt + $compt_room) == 0)
            			{
            				if ($verification) {
            					grr_sql_mutex_unlock("".TABLE_PREFIX."_entry");
            					$this->repondreVerification('erreur', $this->translator->trans('accessdenied'), $this->translator->trans('accessdeniedtoomanybooking'));
            					return;
            				}
            				showAccessDeniedMaxBookings($day, $month, $year, $room_id, $back);
            				return;
            			}
            			else
            				$compt_room += 1;
            		}
            	}
            	if ($verification) { // tous les contrôles sont passés : rien n'est enregistré
            		grr_sql_mutex_unlock("".TABLE_PREFIX."_entry");
            		$this->repondreVerification('ok');
            		return;
            	}
            	foreach ($rooms as $room_id)
            	{

                    if(SecuAccess::UserLevel($user,$room_id,'room') < 3)
                        $envoy_notif = 1;
                    elseif(isset($envoyer_notif) && ($envoyer_notif == 1))
                        $envoy_notif = 1;
                    else
                        $envoy_notif = 0;

                    // modération
            		$moderate = grr_sql_query1("SELECT moderate FROM ".TABLE_PREFIX."_room WHERE id = ?", "i", [(int)$room_id]);
            		if ($moderate == 1)
            		{
            			$send_mail_moderate = 1;
            			if (isset($id))
            			{
            				$old_entry_moderate =  grr_sql_query1("SELECT moderate FROM ".TABLE_PREFIX."_entry where id=?", "i", [(int)$id]);
            				if (SecuAccess::UserLevel($user,$room_id) < 3)
            					$entry_moderate = 1;
            				else
            					$entry_moderate = $old_entry_moderate;
            				if ($entry_moderate != 1)
            					$send_mail_moderate = 0;
            			}
            			else
            			{
            				if (SecuAccess::UserLevel($user,$room_id) < 3)
            					$entry_moderate = 1;
            				else
            				{
            					$entry_moderate = 0;
            					$send_mail_moderate = 0;
            				}
            			}
            		}
            		else
            		{
            			$entry_moderate = 0;
            			$send_mail_moderate = 0;
            		}
            		if ($rep_type != 0) // Réservation périodique
            		{
            			$id_first_resa = mrbsCreateRepeatingEntrys($start_time, $end_time, $rep_type, $rep_enddate, $rep_opt, $room_id, $create_by, $beneficiaire, $beneficiaire_ext, $name, $type, $description, $rep_num_weeks, $option_reservation, $overload_data, $entry_moderate, $rep_jour_c, $courrier, $nbparticipantmax, $rep_month_abs1, $rep_month_abs2, $ignore, $filtresRep);
            			if (Settings::get("automatic_mail") == 1 && $envoy_notif == 1)
            			{
                            if (isset($id_first_resa) && ($id_first_resa != 0))
                            {
                                if (isset($id) && ($id != 0)) // modification d'une résa existante
                                    $message_error = send_mail($id, 2, $dformat, array(), $oldRessource, array(
                                        'rep_type' => $rep_type,
                                        'rep_end_date' => $rep_enddate,
                                        'rep_opt' => $rep_opt,
                                        'rep_num_weeks' => $rep_num_weeks
                                    ));
                                else // création
                                    if ($send_mail_moderate)
                                        $message_error = send_mail($id_first_resa, 5, $dformat); // à modérer
                                    else
                                        $message_error = send_mail($id_first_resa, 1, $dformat, array(), $oldRessource);
                            }
            				/*else // ici $id_first_resa n'est pas défini ou nul, i.e. la série de réservations n'est pas posée => message à modifier ?
            				{
            					if ($send_mail_moderate)
            						$message_error = send_mail($id_first_resa, 5, $dformat);
            					else
            						$message_error = send_mail($id_first_resa, 1, $dformat);
            				}*/
            			}
            			// Modules (ex. notifications Teams), indépendamment des mails automatiques
            			if (isset($id_first_resa) && ($id_first_resa != 0))
            				hook_reservation($id_first_resa, (isset($id) && ($id != 0)) ? 2 : ($send_mail_moderate ? 5 : 1));
                        mrbsDelEntry(getUserName(), $id, 1, 1);
            		}
            		else // Réservation unique
            		{
            			if ($repeat_id > 0)
            				$entry_type = 2;
            			else
            				$entry_type = 0;
            			if($id > 0)
            				$differenceAvAp = compareEntrys($id, $start_time, $end_time, $entry_type, $repeat_id, $room_id, $create_by, $beneficiaire, $beneficiaire_ext, $name, $type, $description, $option_reservation, $overload_data, $entry_moderate, $rep_jour_c, $statut_entry, $clef, $courrier,$nbparticipantmax);
            			mrbsCreateSingleEntry($id, $start_time, $end_time, $entry_type, $repeat_id, $room_id, $create_by, $beneficiaire, $beneficiaire_ext, $name, $type, $description, $option_reservation, $overload_data, $entry_moderate, $rep_jour_c, $statut_entry, $clef, $courrier,$nbparticipantmax);
            			if($id == 0 || $id == NULL) // Création réservation unique
            			{
            				$id = grr_sql_insert_id();
            				insertLogResa($id, 1, 'Création via calendrier');
            				hook_reservation($id, $send_mail_moderate ? 5 : 1);
            				if (Settings::get("automatic_mail") == 1 && $envoy_notif == 1)
            				{
            					if ($send_mail_moderate)
            						$message_error = send_mail($id,5,$dformat);
            					else
            						$message_error = send_mail($id,1,$dformat);
            				}
            			}
            			else // Modification réservation unique
            			{
            				insertLogResa($id, 2, $differenceAvAp);
            				hook_reservation($id, $send_mail_moderate ? 5 : 2);
            				if (Settings::get("automatic_mail") == 1 && $envoy_notif == 1)
            				{
            					if ($send_mail_moderate)
            						$message_error = send_mail($id,5,$dformat);
            					else
            						$message_error = send_mail($id,2,$dformat, array(), $oldRessource, array());
            				}
                        }
                        }
                        // conserve l'id créé pour l'import des fichiers avant réinitialisation
                        $id_for_import = $id;
                        $id = 0; // JeromeB : Réinit l'id de réservation sinon en cas de double ressource celle-ci passe en modif
                    }
                    grr_sql_mutex_unlock("".TABLE_PREFIX."_entry");

                    // si des fichiers ont été envoyés, lance l'import en utilisant l'id de réservation conservé
                    if (!empty($_FILES) && is_array($_FILES) && isset($id_for_import) && $id_for_import > 0){
                        require_once dirname(__DIR__, 4).'/include/import.class.php';
                        Import::DocumentResa($id_for_import);
                    }

                    // drag&drop caller wants a simple response, not a redirect
                    if (isset($_REQUEST['dragdrop'])) {
                        if (isset($d['err_type']) && $d['err_type'] !== '') {
                            echo $this->translator->trans($d['err_type']);
                        } else {
                            echo 'ok';
                        }
                        return;
                    }

            	$area = mrbsGetRoomArea($room_id);
            	$_SESSION['displ_msg'] = 'yes';
            	if ($message_error != "") // si erreur, retour à la page d'appel
                {
                    $_SESSION['session_message_error'] = $message_error;
                        if (($room_back != '0')&&(strpos($page, '0') === false)){
                            Header("Location: {$page}?year=$start_year&month=$start_month&day=$start_day&area=$area&room=$room");
                        }
                        else Header("Location: {$page}?year=$start_year&month=$start_month&day=$start_day&area=$area");
                }
            	else // sinon, retour sur la page de la réservation validée
                {
                    if (($room_back != '0')&&(strpos($page, '0') === false))
                    {
                        Header("Location: {$page}?year=$start_year&month=$start_month&day=$start_day&area=$area&room=$room");
                    }
                    else Header("Location: {$page}?year=$start_year&month=$start_month&day=$start_day&area=$area");
                }
            	return;
            }// fin try
            catch (Exception $e){
                // redirection ou fin de page demandée par une fonction de GRR : ce n'est pas une erreur de saisie
                if ($e instanceof \Devome\Grr\Http\PageInterruption)
                    throw $e;
                $ex = $e->getMessage();
                if (!in_array($ex, array('erreur', 'conflit', 'serie_vide'))) // exception inattendue : journalisée, affichée comme une erreur
                    error_log('GRR editentreetrt : '.get_class($e).' : '.$ex.' ('.$e->getFile().':'.$e->getLine().')');
                $Err = "y";
                // dans tous les cas, calcul des hidden inputs
                $hiddenInputs = ""; // chaîne des hidden inputs 
                foreach($form_vars as $var=>$var_type){
                    if ($var_type == "array"){
                        foreach($$var as $key => $value){
                                $hiddenInputs .= "<input type='hidden' name='{$var}[$key]' value='".htmlspecialchars($value, ENT_QUOTES, 'UTF-8')."' >";
                        }
                    }
                    elseif(isset($$var)&& ($$var != NULL)){
                        $hiddenInputs .= "<input type='hidden' name='".$var."' value='".htmlspecialchars($$var, ENT_QUOTES, 'UTF-8')."' >";
                    }
                }
                if (isset($overload_fields_list)){ // devrait être superflu
                    foreach ($overload_fields_list as $overfield=>$fieldtype){
                        $id_field = $overload_fields_list[$overfield]["id"];
                        $fieldname = "addon_".$id_field;
                        $$fieldname = SecuChaine::GetFormVar($fieldname,'string');
                        if ($$fieldname != NULL){
                            $hiddenInputs .= "<input type='hidden' name='".$fieldname."' value='".htmlspecialchars($$fieldname, ENT_QUOTES, 'UTF-8')."' >";
                        }
                    }
                }

                $d['ex'] = $ex;
                $d['hiddenInputs'] = $hiddenInputs;

                if ($ex == 'conflit'){
                    $d['htmlConflit'] = "";
                        if (!isset($hide_title))
                        {
                            $d['htmlConflit'] .= $this->translator->trans("conflict");
                            $d['htmlConflit'] .= "<UL>";
                        }
                        $d['htmlConflit'] .= $conflits;
                    if (!isset($hide_title))
                        $d['htmlConflit'] .= "</UL>";
                    if (SecuAccess::UserLevel($user,$area,'area') >= 4){
                        $d['htmlConflit'] .= '<center>';
                        $d['htmlConflit'] .= '<form method="GET">';
                        $d['htmlConflit'] .= '<input type="hidden" name="p" value="editentreetrt">';
                        $d['htmlConflit'] .= $hiddenInputs;
                        $d['htmlConflit'] .= '<input type="hidden" name="del_entry_in_conflict" value="yes" />';
                        $d['htmlConflit'] .= '<input class="btn btn-danger" type="submit" value="'.$this->translator->trans("del_entry_in_conflict").'" />';
                        $d['htmlConflit'] .= '</form>';
                        if ($rep_type != 0){
                            $d['htmlConflit'] .= '<form method="GET">';
                            $d['htmlConflit'] .= '<input type="hidden" name="p" value="editentreetrt">';
                            $d['htmlConflit'] .= $hiddenInputs;
                            $d['htmlConflit'] .= '<input type="hidden" name="skip_entry_in_conflict" value="yes" />';
                            $d['htmlConflit'] .= '<input class="btn btn-success" type="submit" value="'.$this->translator->trans("skip_entry_in_conflict").'" />';
                            $d['htmlConflit'] .= '</form>';
                        }
                        $d['htmlConflit'] .= '</center><br />';
                    }
                    $d['htmlConflit'] .= '<form action="app.php" method="GET">'; // retour à la page d'édition
                    $d['htmlConflit'] .= '<input type="hidden" name="p" value="editentree">';
                    $d['htmlConflit'] .= $hiddenInputs;
                    $d['htmlConflit'] .= "<input class='btn btn-primary' type='submit' value='".$this->translator->trans('returnprev')."' />";
                    $d['htmlConflit'] .= '</form>';
                }
            }

            // if we were invoked by drag&drop, output a simple status string instead of rendering the full page
            aftersubmit:
            if ($verification) {
                grr_sql_mutex_unlock("".TABLE_PREFIX."_entry");
                $ex = isset($ex) ? $ex : 'erreur';
                if ($ex == 'conflit' || $ex == 'serie_vide') {
                    // les gestionnaires du domaine peuvent enregistrer malgré tout : la page suivante propose de supprimer ou d'ignorer les réservations en conflit
                    $peutForcer = isset($area) && (SecuAccess::UserLevel($user, $area, 'area') >= 4);
                    $detail = ($ex == 'serie_vide') ? $this->translator->trans('all_entries_in_conflict') : $this->translator->trans('conflict').'<ul>'.$conflits.'</ul>';
                    $this->repondreVerification('conflit', $this->translator->trans('sched_conflict'), $detail, $peutForcer);
                }
                else
                    $this->repondreVerification('erreur', $this->translator->trans($d['err_type'] != '' ? $d['err_type'] : 'error'), ($d['err_msg'] != '' || $ex == 'erreur') ? $d['err_msg'] : htmlspecialchars($ex, ENT_QUOTES, 'UTF-8'));
                return;
            }
            if (isset($_REQUEST['dragdrop'])) {
                if (isset($ex) && ($ex == 'conflit' || $ex == 'serie_vide')) {
                    echo 'conflit';
                } elseif (isset($d['err_type']) && $d['err_type'] !== '') {
                    echo $this->translator->trans($d['err_type']);
                } elseif (isset($ex) && $ex !== '') {
                    echo $this->translator->trans('error');
                } else {
                    echo 'ok';
                }
                return;
            }

            echo $twig->render('editentreetrt.twig', array('d' => $d, 'settings' => $AllSettings));

        });
    }

    /**
     * Réponse du mode vérification : statut 'ok', 'erreur' ou 'conflit'
     * $message est du HTML construit par le contrôleur (liste des conflits, explications)
     */
    private function repondreVerification(string $statut, string $titre = '', string $message = '', bool $peutForcer = false): void
    {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode([
            'statut' => $statut,
            'titre' => htmlspecialchars($titre, ENT_QUOTES, 'UTF-8'),
            'message' => $message,
            'peutForcer' => $peutForcer,
        ], JSON_UNESCAPED_UNICODE);
    }

    private function populateLegacyUploads(Request $request): void
    {
        if (isset($_FILES['myFiles'])) {
            return;
        }

        $uploads = $request->files->get('myFiles');
        if ($uploads === null) {
            return;
        }

        $uploads = is_array($uploads) ? array_values($uploads) : [$uploads];
        $uploads = array_values(array_filter($uploads, static fn ($upload): bool => $upload instanceof UploadedFile));
        if ($uploads === []) {
            return;
        }

        $_FILES['myFiles'] = [
            'name' => array_map(static fn (UploadedFile $upload): string => $upload->getClientOriginalName(), $uploads),
            'type' => array_map(static fn (UploadedFile $upload): string => $upload->getClientMimeType() ?? '', $uploads),
            'tmp_name' => array_map(static fn (UploadedFile $upload): string => $upload->getPathname(), $uploads),
            'error' => array_map(static fn (UploadedFile $upload): int => $upload->getError(), $uploads),
            'size' => array_map(static fn (UploadedFile $upload): int => $upload->getSize() ?? 0, $uploads),
        ];
    }

    /**
     * @param array<string, mixed> $context
     */
    private function validateLegacyUploads(array $context): void
    {
        $names = $_FILES['myFiles']['name'] ?? [];
        if (!is_array($names)) {
            $names = [$names];
        }

        $documentDirectory = $context['gc_DossierDoc'] ?? '';
        if ($names !== [] && (!is_string($documentDirectory) || $documentDirectory === '' || basename($documentDirectory) !== $documentDirectory)) {
            throw new \RuntimeException('The reservation-document directory is invalid.');
        }

        $uploadDirectory = dirname(__DIR__, 4).'/personnalisation/'.$documentDirectory;
        foreach ($names as $name) {
            if ($name === '') {
                continue;
            }
            if (
                !is_string($name)
                || basename($name) !== $name
                || str_contains($name, "\0")
                || str_contains($name, '/')
                || str_contains($name, '\\')
            ) {
                throw new \Symfony\Component\HttpKernel\Exception\BadRequestHttpException('Invalid uploaded filename.');
            }
            if (file_exists($uploadDirectory.'/'.$name)) {
                throw new \Symfony\Component\HttpKernel\Exception\BadRequestHttpException('An uploaded file with this name already exists.');
            }
        }
    }
}
