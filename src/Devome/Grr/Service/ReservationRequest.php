<?php

namespace Devome\Grr\Service;

use Email;
use SecuAccess;
use Settings;

/**
 * Demandes de réservation du formulaire « contactresa », stockées dans la table tampon _demande_resa.
 * Elles n'apparaissent pas dans les plannings : un gestionnaire de la ressource les valide
 * (création de la réservation) ou les refuse.
 */
final class ReservationRequest
{
    public const STATUT_ATTENTE = 0;
    public const STATUT_VALIDEE = 1;
    public const STATUT_REFUSEE = 2;

    /**
     * Enregistre une demande ; retourne son id, 0 en cas d'échec
     *
     * @param array{login: string, nom: string, prenom: string, email: string, telephone: string, sujet: string, room_id: int, start_time: int, end_time: int} $demande
     */
    public static function create(array $demande): int
    {
        $ok = grr_sql_command(
            'INSERT INTO '.TABLE_PREFIX.'_demande_resa (date_demande, statut, login, nom, prenom, email, telephone, sujet, room_id, start_time, end_time, motif)'
            .' VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
            'iissssssiiis',
            [
                time(), self::STATUT_ATTENTE, $demande['login'], $demande['nom'], $demande['prenom'], $demande['email'],
                $demande['telephone'], $demande['sujet'], $demande['room_id'], $demande['start_time'], $demande['end_time'], '',
            ]
        );

        return $ok < 0 ? 0 : (int) grr_sql_insert_id();
    }

    /**
     * Demandes en attente sur les ressources que l'utilisateur gère (gestionnaire de ressource ou administrateur)
     *
     * @return list<array<string, mixed>>
     */
    public static function pending(string $user): array
    {
        $condition = self::managedRoomsCondition($user);
        if ($condition === null) {
            return [];
        }

        $res = grr_sql_query(
            'SELECT d.*, r.room_name, a.area_name FROM '.TABLE_PREFIX.'_demande_resa d'
            .' JOIN '.TABLE_PREFIX.'_room r ON r.id = d.room_id'
            .' JOIN '.TABLE_PREFIX.'_area a ON a.id = r.area_id'
            .' WHERE d.statut = '.self::STATUT_ATTENTE.$condition
            .' ORDER BY d.start_time',
            $condition === '' ? null : 'sss',
            $condition === '' ? null : [$user, $user, $user]
        );
        $demandes = [];
        if ($res) {
            while ($row = mysqli_fetch_assoc($res)) {
                $demandes[] = $row;
            }
            grr_sql_free($res);
        }

        return $demandes;
    }

    /** Nombre de demandes en attente (bandeau) : 0 si la base n'est pas encore mise à jour */
    public static function countPending(string $user): int
    {
        try {
            return count(self::pending($user));
        } catch (\RuntimeException) { // table absente en mode débogage (grr_debug)
            return 0;
        }
    }

    /**
     * Valide une demande : crée la réservation si le créneau est libre
     *
     * @return array{0: bool, 1: string} succès, message (clé de traduction ou message d'erreur)
     */
    public static function accept(int $id, string $user): array
    {
        $demande = self::loadForManager($id, $user);
        if ($demande === null) {
            return [false, get_vocab('demande_resa_introuvable')];
        }

        $roomId = (int) $demande['room_id'];
        $conflits = mrbsCheckFree($roomId, (int) $demande['start_time'], (int) $demande['end_time'], 0, 0);
        if ($conflits !== '') {
            return [false, get_vocab('demande_resa_conflit').'<ul>'.$conflits.'</ul>'];
        }

        $type = self::defaultType((int) $demande['area_id']);
        if ($type === '') {
            return [false, get_vocab('demande_resa_aucun_type')];
        }

        // Bénéficiaire : le compte de l'utilisateur connecté lors de la demande, sinon un bénéficiaire extérieur « nom|email »
        $beneficiaire = '';
        $beneficiaireExt = '';
        if ($demande['login'] !== '' && grr_sql_query1('SELECT COUNT(*) FROM '.TABLE_PREFIX.'_utilisateurs WHERE login = ?', 's', [(string) $demande['login']]) > 0) {
            $beneficiaire = $demande['login'];
        } else {
            $beneficiaireExt = concat_nom_email(trim($demande['prenom'].' '.$demande['nom']), $demande['email']);
            if (!is_string($beneficiaireExt) || $beneficiaireExt === '-1' || $beneficiaireExt === '-2') {
                $beneficiaireExt = trim(str_replace('|', '', $demande['prenom'].' '.$demande['nom']));
            }
        }

        $breve = mb_substr(trim(preg_replace('/\s+/', ' ', (string) $demande['sujet'])), 0, 80);
        mrbsCreateSingleEntry(0, (int) $demande['start_time'], (int) $demande['end_time'], 0, 0, $roomId, $user, $beneficiaire, $beneficiaireExt,
            $breve, $type, (string) $demande['sujet'], -1, '', 0, 0, '-', 0, 0, 0);
        $entryId = (int) grr_sql_insert_id();

        grr_sql_command(
            'UPDATE '.TABLE_PREFIX.'_demande_resa SET statut = ?, gestionnaire = ?, date_traitement = ?, entry_id = ? WHERE id = ?',
            'isiii',
            [self::STATUT_VALIDEE, $user, time(), $entryId, $id]
        );
        self::notify($demande, true, '');

        return [true, get_vocab('demande_resa_validee')];
    }

    /**
     * Refuse une demande (motif facultatif, transmis au demandeur)
     *
     * @return array{0: bool, 1: string}
     */
    public static function refuse(int $id, string $user, string $motif): array
    {
        $demande = self::loadForManager($id, $user);
        if ($demande === null) {
            return [false, get_vocab('demande_resa_introuvable')];
        }

        grr_sql_command(
            'UPDATE '.TABLE_PREFIX.'_demande_resa SET statut = ?, gestionnaire = ?, date_traitement = ?, motif = ? WHERE id = ?',
            'isisi',
            [self::STATUT_REFUSEE, $user, time(), $motif, $id]
        );
        self::notify($demande, false, $motif);

        return [true, get_vocab('demande_resa_refusee')];
    }

    /**
     * Demande en attente que l'utilisateur peut traiter (gestionnaire de la ressource ou plus), sinon null
     *
     * @return array<string, mixed>|null
     */
    private static function loadForManager(int $id, string $user): ?array
    {
        $res = grr_sql_query(
            'SELECT d.*, r.room_name, r.area_id, a.area_name FROM '.TABLE_PREFIX.'_demande_resa d'
            .' JOIN '.TABLE_PREFIX.'_room r ON r.id = d.room_id'
            .' JOIN '.TABLE_PREFIX.'_area a ON a.id = r.area_id'
            .' WHERE d.id = ? AND d.statut = ?',
            'ii',
            [$id, self::STATUT_ATTENTE]
        );
        $demande = $res ? mysqli_fetch_assoc($res) : null;
        if ($res) {
            grr_sql_free($res);
        }
        if (!$demande || SecuAccess::UserLevel($user, (int) $demande['room_id']) < 3) {
            return null;
        }

        return $demande;
    }

    /**
     * Restriction SQL aux ressources gérées par l'utilisateur :
     * '' pour un administrateur général (toutes), null s'il ne gère rien,
     * sinon une condition à trois paramètres « s » (login)
     */
    private static function managedRoomsCondition(string $user): ?string
    {
        if ($user === '') {
            return null;
        }
        $niveau = max(SecuAccess::UserLevel($user, -1), SecuAccess::UserLevel($user, -1, 'area'));
        if ($niveau < 3) {
            return null;
        }
        if ($niveau > 5) {
            return '';
        }

        return ' AND (d.room_id IN (SELECT id_room FROM '.TABLE_PREFIX.'_j_user_room WHERE login = ?)'
            .' OR r.area_id IN (SELECT id_area FROM '.TABLE_PREFIX.'_j_useradmin_area WHERE login = ?)'
            .' OR r.area_id IN (SELECT jsa.id_area FROM '.TABLE_PREFIX.'_j_site_area jsa WHERE jsa.id_site IN (SELECT id_site FROM '.TABLE_PREFIX.'_j_useradmin_site WHERE login = ?)))';
    }

    /**
     * Type de la réservation créée, parmi les types autorisés dans le domaine :
     * type choisi dans l'administration (réglage demande_resa_type), sinon type par défaut du domaine,
     * sinon le premier type disponible dans le domaine
     */
    private static function defaultType(int $areaId): string
    {
        $typesDomaine = 'SELECT t.id, t.type_letter FROM '.TABLE_PREFIX.'_type_area t'
            .' WHERE NOT EXISTS (SELECT 1 FROM '.TABLE_PREFIX.'_j_type_area j WHERE j.id_type = t.id AND j.id_area = ?)';
        $idsPreferes = [
            (int) Settings::get('demande_resa_type'),
            (int) grr_sql_query1('SELECT id_type_par_defaut FROM '.TABLE_PREFIX.'_area WHERE id=?', 'i', [(int) $areaId]),
        ];
        foreach ($idsPreferes as $idType) {
            if ($idType > 0) {
                $lettre = grr_sql_query1('SELECT type_letter FROM ('.$typesDomaine.') x WHERE x.id = ?', 'ii', [$areaId, $idType]);
                if ($lettre !== -1 && $lettre !== '') {
                    return (string) $lettre;
                }
            }
        }
        // une seule colonne : grr_sql_query1 renvoie -1 sinon
        $lettre = grr_sql_query1('SELECT x.type_letter FROM ('.$typesDomaine.' ORDER BY t.order_display, t.type_letter LIMIT 1) x', 'i', [$areaId]);

        return ($lettre === -1 || $lettre === null) ? '' : (string) $lettre;
    }

    /** Courriel au demandeur : demande validée (modèle mails_demanderesa2) ou refusée (mails_demanderesa3) */
    private static function notify(array $demande, bool $validee, string $motif): void
    {
        // langue du site : celle du demandeur n'est pas connue
        self::sendMail($validee ? 'mails_demanderesa2' : 'mails_demanderesa3', $demande, (string) $demande['email'],
            (string) Settings::get('default_language'), '', $motif);
    }

    /**
     * Envoi d'un modèle de mail des demandes de réservation (Administration > Mails, onglet « Demande réservation »)
     *
     * @param string $modele  mails_demanderesa (dépôt), mails_demanderesa2 (acceptée), mails_demanderesa3 (refusée)
     * @param array<string, mixed> $demande nom, prenom, email, telephone, sujet, room_name, area_name, start_time, end_time
     * @param string $expediteur '' : adresse du site (webmaster_email)
     */
    public static function sendMail(string $modele, array $demande, string $destinataires, string $locale, string $expediteur = '', string $motif = ''): void
    {
        if ($destinataires === '' || Settings::get('grr_mail_method') == 'bloque') { // envoi des courriels désactivé
            return;
        }
        if ($locale === '') {
            $locale = 'fr-fr';
        }
        $mail = self::renderMail($modele, $demande, $locale, $motif);
        if ($mail === null) {
            return;
        }
        require_once dirname(__DIR__, 4).'/include/mail.class.php';
        Email::Envois($destinataires, $mail[0], $mail[1], $expediteur, '', '', '', $modele.'_'.$locale);
    }

    /**
     * Titre et contenu d'un modèle de mail, variables remplacées ; null si le modèle est introuvable
     *
     * @param array<string, mixed> $demande
     * @return array{0: string, 1: string}|null
     */
    public static function renderMail(string $modele, array $demande, string $locale, string $motif = ''): ?array
    {
        require_once dirname(__DIR__, 4).'/include/pages.class.php';
        $gabarit = \Pages::getMail($modele, $locale);
        if (!is_array($gabarit) || !isset($gabarit[0], $gabarit[1])) {
            return null;
        }

        $h = static fn ($texte): string => htmlspecialchars((string) $texte, ENT_QUOTES);
        $codes = [
            '%nomdusite%' => $h(Settings::get('title_home_page')),
            '%nometablissement%' => $h(Settings::get('company')),
            '%urlgrr%' => traite_grr_url('', 'y'),
            '%webmasteremail%' => $h(Settings::get('webmaster_email')),
            '%formnom%' => $h($demande['nom']),
            '%formprenom%' => $h($demande['prenom']),
            '%formemail%' => $h($demande['email']),
            '%formtelephone%' => $h($demande['telephone']),
            '%resadescription%' => nl2br($h($demande['sujet'])),
            '%domaine%' => $h($demande['area_name']),
            '%ressource%' => $h($demande['room_name']),
            '%resadatedebut%' => date('d/m/Y H:i', (int) $demande['start_time']),
            '%resadatefin%' => date('d/m/Y H:i', (int) $demande['end_time']),
            '%decisionmotif%' => $motif !== '' ? nl2br($h($motif)) : '-',
        ];
        // le titre n'est pas du HTML : valeurs sans échappement ni retours à la ligne
        $codesTitre = array_map(static fn ($valeur): string => trim(preg_replace('/\s+/', ' ', html_entity_decode(strip_tags((string) $valeur), ENT_QUOTES))), $codes);

        return [
            str_replace(array_keys($codesTitre), $codesTitre, (string) $gabarit[0]),
            str_replace(array_keys($codes), $codes, (string) $gabarit[1]),
        ];
    }
}
