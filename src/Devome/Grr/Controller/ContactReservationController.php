<?php

namespace Devome\Grr\Controller;

use Devome\Grr\Service\GrrApplicationContext;
use Devome\Grr\Service\ReservationRequest;
use Gregwar\Captcha\PhraseBuilder;
use Pages;
use SecuAccess;
use SecuChaine;
use Settings;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Twig\Environment;

final class ContactReservationController
{
    public function __construct(
        private readonly Environment $twig,
        private readonly GrrApplicationContext $applicationContext,
    ) {
    }

    public function index(Request $request): Response
    {
        if ($request->query->get('p') !== 'contactresa') {
            throw new NotFoundHttpException();
        }

        $bootstrap = $this->applicationContext->boot();
        $context = $bootstrap['context'];
        global $d, $vocab;
        $d = $context['d'] ?? [];
        $vocab = $context['vocab'] ?? [];

        require_once dirname(__DIR__, 4).'/include/pages.class.php';
        if (!Pages::load()) {
            throw new \RuntimeException('Unable to load the contact-reservation page.');
        }

        $page = Pages::get('contactresa');
        if (!is_array($page)) {
            throw new NotFoundHttpException('The contact-reservation page is not configured.');
        }
        $d['TitrePage'] = $page[0];
        $d['CtnPage'] = $page[1];
        $d['msgErreur'] = '';
        $d['msgOk'] = '';

        if ($request->request->has('nom')) {
            $values = [];
            foreach ([
                'nom', 'prenom', 'email', 'telephone', 'sujet', 'area', 'room',
                'start_day', 'start_month', 'start_year', 'duree', 'heure', 'minutes',
                'dureemin', 'captcha',
            ] as $key) {
                $values[$key] = $this->postString($request, $key);
            }

            $missingFields = '';
            foreach ([
                'nom' => 'Votre nom',
                'prenom' => 'Votre prénom',
                'email' => 'Votre adresse email',
                'sujet' => 'Le sujet de votre demande',
                'area' => 'Le domaine n’est pas rempli',
                'room' => 'Aucune salle de choisie',
                'start_day' => 'Aucun jour choisi',
                'start_month' => 'Aucun mois choisi',
                'start_year' => 'Aucune année choisie',
                'duree' => 'Aucune durée choisie',
            ] as $key => $label) {
                if ($values[$key] === '') {
                    $missingFields .= $label.'<br/>';
                }
            }

            $captchaError = false;
            if (Settings::get('mail_contact_resa_captcha') == 1) {
                if (
                    !isset($_SESSION['phrase'])
                    || !PhraseBuilder::comparePhrases((string) $_SESSION['phrase'], $values['captcha'])
                ) {
                    $d['msgErreur'] .= $vocab['captcha_incorrect'].'<br/>';
                    $captchaError = true;
                }
                unset($_SESSION['phrase']);
            }

            if ($missingFields !== '' || $captchaError) {
                $d['msgErreur'] = "Erreur. Les champs suivants doivent être obligatoirement remplis :<br/><br/>"
                    .$d['msgErreur'].$missingFields;
            } else {
                // Domaine : la valeur du champ est « id/résolution »
                $areaId = filter_var(explode('/', $values['area'])[0], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
                if ($areaId === false) {
                    throw new BadRequestHttpException('The "area" field must be a positive integer.');
                }
                $roomId = filter_var($values['room'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
                $roomName = $roomId === false ? -1 : grr_sql_query1(
                    'SELECT room_name FROM '.TABLE_PREFIX.'_room WHERE id = ? AND area_id = ?',
                    'ii', [(int) $roomId, (int) $areaId]
                );
                $day = (int) $values['start_day'];
                $month = (int) $values['start_month'];
                $year = (int) $values['start_year'];
                $startTime = checkdate($month, $day, $year)
                    ? mktime((int) $values['heure'], (int) $values['minutes'], 0, $month, $day, $year)
                    : false;
                $endTime = $startTime === false ? false
                    : $startTime + max(0, (int) $values['duree']) * 3600 + max(0, (int) $values['dureemin']) * 60;

                if ($roomName === -1 || !SecuAccess::UserResource(getUserName(), (int) $roomId)) {
                    $d['msgErreur'] = get_vocab('demande_resa_ressource_invalide');
                } elseif ($startTime === false || $endTime <= $startTime) {
                    $d['msgErreur'] = get_vocab('demande_resa_creneau_invalide');
                } elseif (check_begin_end_bookings($day, $month, $year)) {
                    $d['msgErreur'] = get_vocab('nobookings').' '.affiche_date($startTime);
                } else {
                    // Demande stockée en attente : elle n'apparaît pas dans le planning tant qu'un gestionnaire ne l'a pas validée
                    $idDemande = ReservationRequest::create([
                        'login' => (($context['userConnecte'] ?? 'no_session') === 'with_session') ? (string) getUserName() : '',
                        'nom' => $values['nom'],
                        'prenom' => $values['prenom'],
                        'email' => $values['email'],
                        'telephone' => mb_substr($values['telephone'], 0, 20),
                        'sujet' => $values['sujet'],
                        'room_id' => (int) $roomId,
                        'start_time' => $startTime,
                        'end_time' => $endTime,
                    ]);
                    if ($idDemande === 0) {
                        throw new \RuntimeException('Unable to save the reservation request.');
                    }

                    // Mail de dépôt (modèle mails_demanderesa) : destinataire des demandes, et copie au demandeur si activé
                    $demandeMail = [
                        'nom' => $values['nom'],
                        'prenom' => $values['prenom'],
                        'email' => $values['email'],
                        'telephone' => $values['telephone'],
                        'sujet' => $values['sujet'],
                        'room_name' => (string) $roomName,
                        'area_name' => (string) grr_sql_query1('SELECT area_name FROM '.TABLE_PREFIX.'_area WHERE id=?', 'i', [(int) $areaId]),
                        'start_time' => $startTime,
                        'end_time' => $endTime,
                    ];
                    $locale = (string) ($context['locale'] ?? Settings::get('default_language'));
                    ReservationRequest::sendMail('mails_demanderesa', $demandeMail, (string) Settings::get('mail_destinataire'), $locale, $values['email']);
                    if (Settings::get('mail_user_destinataire')) {
                        ReservationRequest::sendMail('mails_demanderesa', $demandeMail, $values['email'], $locale, $values['email']);
                    }
                    $d['msgOk'] = get_vocab('demande_resa_enregistree');
                }
            }
        }

        if (($context['userConnecte'] ?? 'no_session') === 'with_session') {
            $result = grr_sql_query(
                'SELECT nom, prenom, email FROM '.TABLE_PREFIX.'_utilisateurs WHERE login=?',
                's', [(string) getUserName()]
            );
            if (!$result) {
                throw new \RuntimeException('Unable to load the current user profile.');
            }
            $user = grr_sql_row_keyed($result, 0);
            grr_sql_free($result);
            if ($user) {
                $d['prenomConnecte'] = $user['prenom'];
                $d['nomConnecte'] = $user['nom'];
                $d['emailConnecte'] = $user['email'];
            }
        }

        $domains = [];
        $result = grr_sql_query('SELECT id, area_name, resolution_area FROM '.TABLE_PREFIX.'_area ORDER BY area_name');
        if (!$result) {
            throw new \RuntimeException('Unable to load the domains for the contact-reservation form.');
        }
        for ($index = 0; ($domain = grr_sql_row_keyed($result, $index)); ++$index) {
            if (SecuAccess::UserArea(getUserName(), $domain['id']) == 1) {
                $domains[] = [
                    'id' => $domain['id'],
                    'nom' => $domain['area_name'],
                    'resolution' => $domain['resolution_area'],
                ];
            }
        }
        grr_sql_free($result);
        $d['jQuery_DatePicker'] = jQuery_DatePickerTwig('start_', true); // champ date HTML

        return new Response(
            $this->twig->render('contactresa.twig', [
                'd' => $d,
                'settings' => $context['AllSettings'] ?? [],
                'domaineDispo' => $domains,
            ]),
            $bootstrap['status'],
            $bootstrap['headers'],
        );
    }

    private function postString(Request $request, string $key): string
    {
        try {
            return $request->request->getString($key, '');
        } catch (\InvalidArgumentException $exception) {
            throw new BadRequestHttpException(sprintf('The "%s" field must be a string.', $key), $exception);
        }
    }
}
