<?php

namespace Devome\Grr\Api;

use SecuAccess;

/**
 * Sites, domaines, ressources et types de réservation visibles par l'utilisateur de l'API.
 * Les droits sont ceux du code legacy (SecuAccess) : l'API ne montre rien de plus que l'interface web.
 */
final class CatalogService
{
    public function __construct(
        private readonly GrrApiContext $context,
    ) {
    }

    /** @return list<array<string, mixed>> */
    public function sites(string $login): array
    {
        if ((string) \Settings::get('module_multisite') !== '1') {
            return [];
        }

        $sites = [];
        $res = grr_sql_query('SELECT id, sitecode, sitename, adresse_ligne1, adresse_ligne2, adresse_ligne3, cp, ville, pays, tel FROM '.TABLE_PREFIX.'_site ORDER BY sitename');
        while ($res && ($row = $res->fetch_assoc())) {
            if (SecuAccess::UserSite($login, $row['id']) == 0) {
                continue;
            }
            $sites[] = [
                'id' => (int) $row['id'],
                'code' => $row['sitecode'],
                'name' => ApiInput::plain($row['sitename']),
                'address' => array_values(array_filter([$row['adresse_ligne1'], $row['adresse_ligne2'], $row['adresse_ligne3']], static fn ($l) => (string) $l !== '')),
                'postal_code' => $row['cp'],
                'city' => $row['ville'],
                'country' => $row['pays'],
                'phone' => $row['tel'],
            ];
        }

        return $sites;
    }

    /** @return list<array<string, mixed>> */
    public function areas(string $login, ?int $siteId = null): array
    {
        $sql = 'SELECT a.id FROM '.TABLE_PREFIX.'_area a';
        $types = null;
        $params = null;
        if ($siteId !== null) {
            $sql .= ' JOIN '.TABLE_PREFIX.'_j_site_area j ON j.id_area = a.id WHERE j.id_site = ?';
            $types = 'i';
            $params = [$siteId];
        }
        $sql .= ' ORDER BY a.order_display, a.area_name';

        $areas = [];
        $res = grr_sql_query($sql, $types, $params);
        while ($res && ($row = $res->fetch_row())) {
            $area = $this->area($login, (int) $row[0]);
            if ($area !== null) {
                $areas[] = $area;
            }
        }

        return $areas;
    }

    /** @return array<string, mixed>|null null si le domaine n'existe pas ou n'est pas accessible */
    public function area(string $login, int $areaId): ?array
    {
        global $resolution, $morningstarts, $eveningends, $eveningends_minutes, $weekstarts, $enable_periods, $periods_name, $display_day;

        $res = grr_sql_query(
            'SELECT id, area_name, access, order_display, max_booking, duree_max_resa_area, duree_par_defaut_reservation_area, id_type_par_defaut FROM '.TABLE_PREFIX.'_area WHERE id = ?',
            'i',
            [$areaId]
        );
        $row = $res ? $res->fetch_assoc() : null;
        if (!$row || SecuAccess::UserArea($login, $areaId) == 0) {
            return null;
        }

        $this->context->loadAreaPlanning($areaId);
        $siteId = (string) \Settings::get('module_multisite') === '1' ? (int) mrbsGetAreaSite($areaId) : null;

        return [
            'id' => (int) $row['id'],
            'name' => ApiInput::plain($row['area_name']),
            'site_id' => $siteId ?: null,
            'restricted' => $row['access'] === 'r',
            'order' => (int) $row['order_display'],
            'mode' => $enable_periods === 'y' ? 'periods' : 'time',
            'periods' => $enable_periods === 'y' ? array_map([ApiInput::class, 'plain'], array_values((array) $periods_name)) : [],
            'day_start' => sprintf('%02d:00', (int) $morningstarts),
            'day_end' => $enable_periods === 'y' ? null : sprintf('%02d:%02d', (int) $eveningends, (int) $eveningends_minutes),
            'resolution' => (int) $resolution,
            'week_starts' => (int) $weekstarts,
            // 0 = dimanche … 6 = samedi
            'open_days' => array_keys(array_filter((array) $display_day)),
            'default_duration' => (int) $row['duree_par_defaut_reservation_area'],
            // en secondes ; exprimée en minutes en mode horaire, en jours en mode créneaux
            'max_duration' => (int) $row['duree_max_resa_area'] > 0
                ? (int) $row['duree_max_resa_area'] * ($enable_periods === 'y' ? 86400 : 60)
                : null,
            'max_booking' => (int) $row['max_booking'] >= 0 ? (int) $row['max_booking'] : null,
            'user_level' => SecuAccess::UserLevel($login, $areaId, 'area'),
        ];
    }

    /** @return list<array<string, mixed>> */
    public function rooms(string $login, int $areaId): array
    {
        if (SecuAccess::UserArea($login, $areaId) == 0) {
            throw ApiException::notFound('Domaine introuvable.');
        }

        $rooms = [];
        $res = grr_sql_query('SELECT * FROM '.TABLE_PREFIX.'_room WHERE area_id = ? ORDER BY order_display, room_name', 'i', [$areaId]);
        while ($res && ($row = $res->fetch_assoc())) {
            if (SecuAccess::UserResource($login, $row['id'])) {
                $rooms[] = $this->serializeRoom($login, $row);
            }
        }

        return $rooms;
    }

    /** @return array<string, mixed> */
    public function room(string $login, int $roomId): array
    {
        $row = $this->roomRow($roomId);
        if ($row === null
            || SecuAccess::UserArea($login, (int) $row['area_id']) == 0
            || !SecuAccess::UserResource($login, $roomId)
        ) {
            throw ApiException::notFound('Ressource introuvable.');
        }

        return $this->serializeRoom($login, $row);
    }

    /** @return array<string, mixed>|null */
    public function roomRow(int $roomId): ?array
    {
        $res = grr_sql_query('SELECT * FROM '.TABLE_PREFIX.'_room WHERE id = ?', 'i', [$roomId]);
        $row = $res ? $res->fetch_assoc() : null;

        return $row ?: null;
    }

    /**
     * Types de réservation utilisables dans un domaine (même règle que le formulaire web).
     *
     * @return list<array{letter: string, name: string, color: string, text_color: string, default: bool}>
     */
    public function types(string $login, int $areaId): array
    {
        if (SecuAccess::UserArea($login, $areaId) == 0) {
            throw ApiException::notFound('Domaine introuvable.');
        }

        $level = max(SecuAccess::UserLevel($login, -1, 'room'), SecuAccess::UserLevel($login, $areaId, 'area'));
        $defaultTypeId = (int) grr_sql_query1('SELECT id_type_par_defaut FROM '.TABLE_PREFIX.'_area WHERE id = ?', 'i', [$areaId]);

        $types = [];
        $res = grr_sql_query(
            'SELECT t.id, t.type_name, t.type_letter, t.couleurhexa, t.couleurtexte FROM '.TABLE_PREFIX.'_type_area t'
            .' WHERE t.disponible <= ? AND NOT EXISTS (SELECT 1 FROM '.TABLE_PREFIX.'_j_type_area j WHERE j.id_type = t.id AND j.id_area = ?)'
            .' ORDER BY t.order_display',
            'ii',
            [$level, $areaId]
        );
        while ($res && ($row = $res->fetch_assoc())) {
            $types[] = [
                'letter' => $row['type_letter'],
                'name' => ApiInput::plain($row['type_name']),
                'color' => $row['couleurhexa'],
                'text_color' => $row['couleurtexte'],
                'default' => (int) $row['id'] === $defaultTypeId,
            ];
        }

        return $types;
    }

    /**
     * Champs additionnels d'un domaine.
     *
     * @return list<array<string, mixed>>
     */
    public function extraFields(int $areaId): array
    {
        $fields = [];
        foreach (mrbsOverloadGetFieldslist($areaId) as $field) {
            $fields[] = [
                'id' => (int) $field['id'],
                'name' => ApiInput::plain($field['name']),
                'type' => $field['type'],
                'required' => $field['obligatoire'] === 'y',
                'confidential' => $field['confidentiel'] === 'y',
                'choices' => $field['list'] ?? [],
            ];
        }

        return $fields;
    }

    /**
     * Peut-on réserver cette ressource (hors contrôles liés aux dates) ?
     *
     * @param array<string, mixed> $room ligne de _room
     */
    public function canBook(string $login, array $room): bool
    {
        $roomId = (int) $room['id'];
        $level = SecuAccess::UserLevel($login, $roomId);
        if ($level < 2 && SecuAccess::VisitorBookingResource($login, $roomId) == 0) {
            return false;
        }
        if ((string) $room['statut_room'] === '0' && $level < 3) {
            return false;
        }
        if ((int) $room['who_can_book'] === 0 && $level < 3 && !SecuAccess::UserBookingResourceRestrict($login, $roomId)) {
            return false;
        }

        return true;
    }

    /** @param array<string, mixed> $row */
    private function serializeRoom(string $login, array $row): array
    {
        $roomId = (int) $row['id'];
        $level = SecuAccess::UserLevel($login, $roomId);

        return [
            'id' => $roomId,
            'area_id' => (int) $row['area_id'],
            'name' => ApiInput::plain($row['room_name']),
            'description' => ApiInput::plain($row['description']),
            'capacity' => (int) $row['capacity'],
            'order' => (int) $row['order_display'],
            'available' => (string) $row['statut_room'] !== '0',
            'moderated' => (int) $row['moderate'] === 1,
            'comment' => $row['show_comment'] === 'y' ? $row['comment_room'] : null, // HTML (éditeur riche)
            'max_booking' => (int) $row['max_booking'] >= 0 ? (int) $row['max_booking'] : null,
            'max_advance_days' => (int) $row['delais_max_resa_room'] >= 0 ? (int) $row['delais_max_resa_room'] : null,
            'min_advance_minutes' => (int) $row['delais_min_resa_room'],
            'allow_past' => $row['allow_action_in_past'] === 'y',
            'participants' => (int) $row['active_participant'] === 1,
            'user_level' => $level,
            'can_book' => $this->canBook($login, $row),
            'can_book_for_others' => $level >= (int) $row['qui_peut_reserver_pour'],
        ];
    }
}
