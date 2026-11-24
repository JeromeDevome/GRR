<?php

namespace Devome\Grr\Api;

use SecuAccess;

/**
 * Réservations : lecture, création (réservation unique) et suppression.
 *
 * La création applique, dans le même ordre, les contrôles du formulaire web
 * (ReservationEditSubmitController) : droits, dates, délais, durée, horaires d'ouverture,
 * jours fermés, conflits, quotas, modération, puis notifications par mail.
 */
final class EntryService
{
    private const LIST_LIMIT = 2000;
    private const MODERATION = [0 => 'none', 1 => 'pending', 2 => 'accepted', 3 => 'refused'];

    /** @var array<int, array<string, mixed>|null> */
    private array $rooms = [];
    /** @var array<int, int> */
    private array $levels = [];
    /** @var array<string, array{name: string, color: string, text_color: string}>|null */
    private ?array $typeLabels = null;

    public function __construct(
        private readonly GrrApiContext $context,
        private readonly CatalogService $catalog,
    ) {
    }

    /**
     * @param array{room_id?: ?int, area_id?: ?int, mine?: bool} $filters
     * @return array{data: list<array<string, mixed>>, truncated: bool}
     */
    public function list(string $login, int $from, int $to, array $filters, bool $withPermissions = false): array
    {
        $roomIds = $this->visibleRoomIds($login, $filters['room_id'] ?? null, $filters['area_id'] ?? null);
        if ($roomIds === []) {
            return ['data' => [], 'truncated' => false];
        }

        $sql = 'SELECT * FROM '.TABLE_PREFIX.'_entry WHERE supprimer = 0 AND start_time < ? AND end_time > ?'
            .' AND room_id IN ('.implode(',', array_map('intval', $roomIds)).')';
        $types = 'ii';
        $params = [$to, $from];
        if (!empty($filters['mine'])) {
            $sql .= ' AND (beneficiaire = ? OR create_by = ?)';
            $types .= 'ss';
            $params[] = $login;
            $params[] = $login;
        }
        $sql .= ' ORDER BY start_time, room_id LIMIT '.(self::LIST_LIMIT + 1);

        $entries = [];
        $res = grr_sql_query($sql, $types, $params);
        while ($res && ($row = $res->fetch_assoc())) {
            $entries[] = $this->serialize($login, $row, $withPermissions, false);
        }

        $truncated = count($entries) > self::LIST_LIMIT;

        return ['data' => array_slice($entries, 0, self::LIST_LIMIT), 'truncated' => $truncated];
    }

    /** @return array<string, mixed> */
    public function get(string $login, int $id): array
    {
        $row = $this->entryRow($id);
        if ($row === null || !$this->canSeeRoom($login, (int) $row['room_id'])) {
            throw ApiException::notFound('Réservation introuvable.');
        }

        return $this->serialize($login, $row, true, true);
    }

    /**
     * @param array{room_id: int, start: int, end: int, name: string, description: string, type: ?string, beneficiary: ?string, extra_fields: array<int, mixed>, notify: bool} $input
     * @return array{entry: array<string, mixed>, warnings: list<string>}
     */
    public function create(string $login, array $input): array
    {
        global $enable_periods, $dformat;

        $roomId = $input['room_id'];
        $room = $this->room($roomId);
        if ($room === null || !$this->canSeeRoom($login, $roomId)) {
            throw ApiException::unprocessable('validation_failed', 'Ressource introuvable.', ['fields' => ['room_id' => 'Ressource introuvable ou non accessible.']]);
        }
        $areaId = (int) $room['area_id'];
        $this->context->loadAreaPlanning($areaId);
        if ($enable_periods === 'y') {
            throw ApiException::unprocessable('periods_not_supported', 'Ce domaine fonctionne par créneaux nommés : réservation non disponible via l\'API v1.');
        }

        $start = $input['start'];
        $end = $input['end'];
        $level = $this->level($login, $roomId);

        if (!$this->catalog->canBook($login, $room)) {
            throw ApiException::forbidden('booking_not_allowed', 'Vous ne pouvez pas réserver cette ressource.');
        }

        // Bénéficiaire
        $beneficiary = $input['beneficiary'] ?? $login;
        if (strcasecmp($beneficiary, $login) !== 0) {
            $exists = grr_sql_query1('SELECT COUNT(*) FROM '.TABLE_PREFIX."_utilisateurs WHERE login = ? AND etat = 'actif'", 's', [$beneficiary]);
            if ((int) $exists < 1) {
                throw ApiException::unprocessable('validation_failed', 'Bénéficiaire inconnu.', ['fields' => ['beneficiary' => 'Utilisateur GRR inconnu ou désactivé.']]);
            }
            if (!verif_qui_peut_reserver_pour($roomId, $login, $beneficiary)) {
                throw ApiException::forbidden('booking_for_others_not_allowed', 'Vous ne pouvez pas réserver pour une autre personne sur cette ressource.');
            }
        }

        // Règles de dates (mêmes contrôles et même ordre que le formulaire web)
        $now = time();
        $checks = [
            ['booking_in_past', 'Réservation dans le passé ou trop proche.', static fn () => verif_booking_date($login, -1, $roomId, $start, $now, $enable_periods)],
            ['max_duration_exceeded', 'Durée maximale de réservation dépassée pour ce domaine.', static fn () => verif_duree_max_resa_area($login, $roomId, $start, $end)],
            ['too_far_in_advance', 'Réservation trop éloignée dans le temps pour cette ressource.', static fn () => verif_delais_max_resa_room($login, $roomId, $start)],
            ['too_late', 'Délai minimal avant la réservation non respecté.', static fn () => verif_delais_min_resa_room($login, $roomId, $start, $enable_periods)],
            ['outside_opening_hours', 'Début ou fin en dehors des horaires du domaine.', static fn () => verif_heure_debut_fin($start, $end, $areaId)],
            ['closed_day', 'Jour non réservable dans ce domaine.', static fn () => !resa_est_hors_reservation2($start, $end, $areaId)],
            ['closed_day', 'Jour fermé à la réservation (calendrier).', static fn () => !resa_est_hors_reservation(
                mktime(0, 0, 0, (int) date('m', $start), (int) date('d', $start), (int) date('Y', $start)),
                mktime(0, 0, 0, (int) date('m', $end), (int) date('d', $end), (int) date('Y', $end))
            )],
        ];
        foreach ($checks as [$code, $message, $check]) {
            if (!$check()) {
                throw ApiException::unprocessable($code, $message);
            }
        }
        if (SecuAccess::UserArea($login, $areaId) == 0) {
            throw ApiException::forbidden('booking_not_allowed', 'Accès au domaine refusé.');
        }

        $type = $this->resolveType($login, $areaId, $input['type']);
        $overload = $this->resolveExtraFields($areaId, $input['extra_fields']);

        $lock = TABLE_PREFIX.'_entry';
        if (!grr_sql_mutex_lock($lock)) {
            throw new ApiException(503, 'busy', 'Serveur occupé, réessayez dans un instant.');
        }
        try {
            $conflicts = $this->conflicts($roomId, $start, $end);
            if ($conflicts !== []) {
                throw ApiException::conflict('slot_unavailable', 'Le créneau est déjà réservé.', ['conflicts' => $conflicts]);
            }
            if (UserRoomMaxBooking($login, $roomId, 1) == 0) {
                throw ApiException::forbidden('quota_exceeded', 'Nombre maximal de réservations atteint pour cette ressource.');
            }

            $moderate = ((int) $room['moderate'] === 1 && $level < 3) ? 1 : 0;
            $participants = (int) $room['active_participant'] === 1 ? (int) $room['nb_participant_defaut'] : 0;

            $id = $this->context->inProjectDir(static function () use ($start, $end, $roomId, $login, $beneficiary, $input, $type, $overload, $moderate, $participants): int {
                // Comme le formulaire web (GetFormVarSecure 'string'), la base stocke ces textes échappés en HTML
                $name = \SecuChaine::CleanInput($input['name']);
                $description = \SecuChaine::CleanInput($input['description']);
                mrbsCreateSingleEntry(0, $start, $end, 0, 0, $roomId, $login, $beneficiary, '', $name, $type, $description, -1, $overload, $moderate, 0, '-', 0, 0, $participants);
                $id = (int) grr_sql_insert_id();
                insertLogResa($id, 1, 'Création via API');

                return $id;
            });
        } finally {
            grr_sql_mutex_unlock($lock);
        }

        if ($id < 1) {
            throw new \RuntimeException('La réservation n\'a pas été enregistrée.');
        }

        $warnings = [];
        $notify = $level < 3 || $input['notify'];
        if ((string) \Settings::get('automatic_mail') === '1' && $notify) {
            $warnings = $this->mail($id, $moderate === 1 ? 5 : 1, (string) $dformat);
        }

        return ['entry' => $this->get($login, $id), 'warnings' => $warnings];
    }

    /**
     * @param int $series 0 : cette réservation ; 1 : toute la série ; 2 : cette réservation et les suivantes de la série
     * @return array{deleted: bool, warnings: list<string>}
     */
    public function delete(string $login, int $id, int $series): array
    {
        global $enable_periods, $can_delete_or_create, $dformat;

        $row = $this->entryRow($id);
        if ($row === null || !$this->canSeeRoom($login, (int) $row['room_id'])) {
            throw ApiException::notFound('Réservation introuvable.');
        }

        $roomId = (int) $row['room_id'];
        $room = $this->room($roomId);
        $areaId = (int) $room['area_id'];
        if (SecuAccess::UserLevel($login, -1) < 1
            || !SecuAccess::IsAllowedToModifyResa($login, $id)
            || SecuAccess::UserArea($login, $areaId) == 0
        ) {
            throw ApiException::forbidden('delete_not_allowed', 'Vous ne pouvez pas supprimer cette réservation.');
        }

        $this->context->loadAreaPlanning($areaId);
        $userCanBook = (int) $room['who_can_book'] === 1 || SecuAccess::UserBookingResourceRestrict($login, $roomId);
        $dateAllowed = verif_booking_date($login, $id, $roomId, -1, time(), $enable_periods);
        if (!$dateAllowed || ($can_delete_or_create !== 'y' && $userCanBook)) {
            throw ApiException::forbidden('delete_not_allowed', 'Cette réservation ne peut plus être supprimée.');
        }

        // Le mail d'annulation doit partir avant la suppression (il relit la réservation)
        $warnings = [];
        if ((string) \Settings::get('automatic_mail') === '1') {
            $warnings = $this->mail($id, 3, (string) $dformat);
        }

        $deleted = (bool) $this->context->inProjectDir(static fn () => mrbsDelEntry($login, $id, $series, 1));
        if (!$deleted) {
            throw ApiException::forbidden('delete_not_allowed', 'La réservation n\'a pas pu être supprimée.');
        }

        return ['deleted' => true, 'warnings' => $warnings];
    }

    /** @return array<string, mixed>|null */
    private function entryRow(int $id): ?array
    {
        $res = grr_sql_query('SELECT * FROM '.TABLE_PREFIX.'_entry WHERE id = ? AND supprimer = 0', 'i', [$id]);
        $row = $res ? $res->fetch_assoc() : null;

        return $row ?: null;
    }

    /**
     * @param array<string, mixed> $row ligne de _entry
     * @return array<string, mixed>
     */
    private function serialize(string $login, array $row, bool $withPermissions, bool $withExtraFields): array
    {
        $id = (int) $row['id'];
        $roomId = (int) $row['room_id'];
        $room = $this->room($roomId) ?? [];
        $level = $this->level($login, $roomId);
        $isMine = strcasecmp((string) $row['beneficiaire'], $login) === 0 || strcasecmp((string) $row['create_by'], $login) === 0;
        $hidden = (int) ($room['confidentiel_resa'] ?? 0) === 1 && !$isMine && $level < 3;
        $type = $this->typeLabels()[(string) $row['type']] ?? null;

        $entry = [
            'id' => $id,
            'room_id' => $roomId,
            'area_id' => isset($room['area_id']) ? (int) $room['area_id'] : null,
            'start' => ApiInput::formatDate((int) $row['start_time']),
            'end' => ApiInput::formatDate((int) $row['end_time']),
            // Textes stockés échappés en HTML par GRR : l'API échange du texte brut
            'name' => $hidden ? null : ApiInput::plain((string) $row['name']),
            'description' => $hidden ? null : ApiInput::plain((string) $row['description']),
            'type' => $hidden ? null : [
                'letter' => $row['type'],
                'name' => $type['name'] ?? null,
                'color' => $type['color'] ?? null,
                'text_color' => $type['text_color'] ?? null,
            ],
            'beneficiary' => $hidden ? null : ($row['beneficiaire'] !== '' ? $row['beneficiaire'] : null),
            'beneficiary_ext' => $hidden ? null : ($row['beneficiaire_ext'] !== '' ? $row['beneficiaire_ext'] : null),
            'created_by' => $hidden ? null : $row['create_by'],
            'confidential' => $hidden,
            'mine' => $isMine,
            'moderation' => self::MODERATION[(int) $row['moderate']] ?? 'none',
            'borrowed' => $row['statut_entry'] === 'y',
            'series_id' => (int) $row['repeat_id'] > 0 ? (int) $row['repeat_id'] : null,
            'max_participants' => (int) $row['nbparticipantmax'],
            'updated_at' => $row['timestamp'] !== null ? ApiInput::formatDate((int) strtotime((string) $row['timestamp'])) : null,
        ];

        if ($withExtraFields && !$hidden) {
            $entry['extra_fields'] = [];
            foreach (mrbsEntryGetOverloadDesc($id) as $name => $field) {
                if ($field['confidentiel'] === 'y' && !$isMine && $level < 3) {
                    continue;
                }
                $entry['extra_fields'][] = ['id' => (int) $field['id'], 'name' => ApiInput::plain((string) $name), 'value' => $field['valeur']];
            }
        }

        if ($withPermissions) {
            $canModify = (bool) SecuAccess::IsAllowedToModifyResa($login, $id);
            $entry['can_delete'] = $canModify && $this->dateAllowsChange($login, $id, $roomId);
        }

        return $entry;
    }

    private function dateAllowsChange(string $login, int $id, int $roomId): bool
    {
        global $enable_periods;
        $this->context->loadAreaPlanning((int) ($this->room($roomId)['area_id'] ?? 0));

        return (bool) verif_booking_date($login, $id, $roomId, -1, time(), $enable_periods);
    }

    /** @return list<int> */
    private function visibleRoomIds(string $login, ?int $roomId, ?int $areaId): array
    {
        if ($roomId !== null) {
            if (!$this->canSeeRoom($login, $roomId) || ($areaId !== null && (int) $this->room($roomId)['area_id'] !== $areaId)) {
                throw ApiException::notFound('Ressource introuvable.');
            }

            return [$roomId];
        }

        if ($areaId !== null) {
            if (SecuAccess::UserArea($login, $areaId) == 0) {
                throw ApiException::notFound('Domaine introuvable.');
            }
            $res = grr_sql_query('SELECT id FROM '.TABLE_PREFIX.'_room WHERE area_id = ?', 'i', [$areaId]);
        } else {
            $res = grr_sql_query('SELECT id FROM '.TABLE_PREFIX.'_room');
        }

        $ids = [];
        while ($res && ($row = $res->fetch_row())) {
            if ($this->canSeeRoom($login, (int) $row[0])) {
                $ids[] = (int) $row[0];
            }
        }

        return $ids;
    }

    private function canSeeRoom(string $login, int $roomId): bool
    {
        $room = $this->room($roomId);

        return $room !== null
            && SecuAccess::UserArea($login, (int) $room['area_id']) != 0
            && SecuAccess::UserResource($login, $roomId);
    }

    /** @return array<string, mixed>|null */
    private function room(int $roomId): ?array
    {
        if (!array_key_exists($roomId, $this->rooms)) {
            $this->rooms[$roomId] = $this->catalog->roomRow($roomId);
        }

        return $this->rooms[$roomId];
    }

    private function level(string $login, int $roomId): int
    {
        return $this->levels[$roomId] ??= (int) SecuAccess::UserLevel($login, $roomId);
    }

    /** @return array<string, array{name: string, color: string, text_color: string}> */
    private function typeLabels(): array
    {
        if ($this->typeLabels === null) {
            $this->typeLabels = [];
            $res = grr_sql_query('SELECT type_letter, type_name, couleurhexa, couleurtexte FROM '.TABLE_PREFIX.'_type_area');
            while ($res && ($row = $res->fetch_assoc())) {
                $this->typeLabels[(string) $row['type_letter']] = ['name' => ApiInput::plain($row['type_name']), 'color' => $row['couleurhexa'], 'text_color' => $row['couleurtexte']];
            }
        }

        return $this->typeLabels;
    }

    private function resolveType(string $login, int $areaId, ?string $requested): string
    {
        $types = $this->catalog->types($login, $areaId);
        if ($types === []) {
            throw ApiException::unprocessable('no_booking_type', 'Aucun type de réservation n\'est disponible dans ce domaine.');
        }

        if ($requested === null) {
            foreach ($types as $type) {
                if ($type['default']) {
                    return $type['letter'];
                }
            }
            if (count($types) === 1) {
                return $types[0]['letter'];
            }
            throw ApiException::unprocessable('validation_failed', 'Type de réservation requis.', [
                'fields' => ['type' => 'Choisir parmi : '.implode(', ', array_column($types, 'letter'))],
            ]);
        }

        foreach ($types as $type) {
            if (strcasecmp($type['letter'], $requested) === 0) {
                return $type['letter'];
            }
        }

        throw ApiException::unprocessable('validation_failed', 'Type de réservation non disponible.', [
            'fields' => ['type' => 'Choisir parmi : '.implode(', ', array_column($types, 'letter'))],
        ]);
    }

    /**
     * @param array<int, mixed> $values
     * @return array<int, mixed>
     */
    private function resolveExtraFields(int $areaId, array $values): array
    {
        $errors = [];
        $data = [];
        $known = [];
        foreach ($this->catalog->extraFields($areaId) as $field) {
            $id = $field['id'];
            $known[$id] = true;
            $value = $values[$id] ?? '';
            $isEmpty = $value === '' || $value === [] || $value === null;

            if ($field['required'] && $isEmpty) {
                $errors[(string) $id] = sprintf('« %s » est obligatoire.', $field['name']);
            } elseif (!$isEmpty && $field['type'] === 'numeric' && (is_array($value) || !preg_match('/^[0-9]*\.?[0-9]*$/', (string) $value))) {
                $errors[(string) $id] = sprintf('« %s » doit être un nombre.', $field['name']);
            } elseif (!$isEmpty && $field['choices'] !== []
                && array_diff(is_array($value) ? array_map('strval', $value) : [(string) $value], $field['choices']) !== []) {
                $errors[(string) $id] = sprintf('Valeur non proposée pour « %s ».', $field['name']);
            }
            $data[$id] = $isEmpty ? '' : (is_array($value) ? array_map('strval', $value) : (string) $value);
        }

        foreach (array_keys($values) as $id) {
            if (!isset($known[$id])) {
                $errors[(string) $id] = 'Champ additionnel inconnu dans ce domaine.';
            }
        }

        if ($errors !== []) {
            throw ApiException::unprocessable('validation_failed', 'Champs additionnels invalides.', ['fields' => ['extra_fields' => $errors]]);
        }

        return $data;
    }

    /** @return list<array{id: int, start: string, end: string}> */
    private function conflicts(int $roomId, int $start, int $end): array
    {
        $conflicts = [];
        $res = grr_sql_query(
            'SELECT id, start_time, end_time FROM '.TABLE_PREFIX.'_entry WHERE room_id = ? AND supprimer = 0 AND start_time < ? AND end_time > ? ORDER BY start_time',
            'iii',
            [$roomId, $end, $start]
        );
        while ($res && ($row = $res->fetch_row())) {
            $conflicts[] = ['id' => (int) $row[0], 'start' => ApiInput::formatDate((int) $row[1]), 'end' => ApiInput::formatDate((int) $row[2])];
        }

        return $conflicts;
    }

    /** @return list<string> */
    private function mail(int $id, int $action, string $dformat): array
    {
        try {
            $error = $this->context->inProjectDir(static fn () => send_mail($id, $action, $dformat));
        } catch (\Throwable $e) {
            return ['La notification par mail n\'a pas pu être envoyée.'];
        }

        return is_string($error) && trim(strip_tags($error)) !== '' ? [trim(strip_tags($error))] : [];
    }
}
