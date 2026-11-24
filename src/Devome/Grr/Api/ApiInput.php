<?php

namespace Devome\Grr\Api;

use Symfony\Component\HttpFoundation\Request;

/** Lecture et validation des données envoyées à l'API (indépendant de la base : testable seul). */
final class ApiInput
{
    /**
     * Corps JSON (ou, à défaut, formulaire) de la requête.
     *
     * @return array<string, mixed>
     */
    public static function body(Request $request): array
    {
        $content = trim((string) $request->getContent());
        if ($content === '') {
            return $request->request->all();
        }

        try {
            $data = json_decode($content, true, 32, JSON_THROW_ON_ERROR);
        } catch (\JsonException) {
            throw ApiException::badRequest('invalid_json', 'Le corps de la requête n\'est pas un JSON valide.');
        }
        if (!is_array($data) || array_is_list($data) && $data !== []) {
            throw ApiException::badRequest('invalid_json', 'Le corps de la requête doit être un objet JSON.');
        }

        return $data;
    }

    /**
     * Date ISO 8601 (« 2026-11-24T09:00:00+01:00 », ou sans fuseau : fuseau du serveur GRR)
     * ou horodatage Unix. Renvoie un horodatage Unix.
     */
    public static function dateTime(mixed $value, string $field): int
    {
        if (is_int($value) || (is_string($value) && ctype_digit($value))) {
            return (int) $value;
        }
        if (!is_string($value) || trim($value) === '') {
            throw ApiException::unprocessable('invalid_field', sprintf('Le champ « %s » doit être une date ISO 8601.', $field), ['field' => $field]);
        }

        $formats = [\DateTimeInterface::ATOM, 'Y-m-d\TH:i:sP', 'Y-m-d\TH:i:s.uP', 'Y-m-d\TH:i:s', 'Y-m-d\TH:i', 'Y-m-d H:i:s', 'Y-m-d H:i', 'Y-m-d'];
        foreach ($formats as $format) {
            $date = \DateTimeImmutable::createFromFormat('!'.$format, trim($value));
            $errors = \DateTimeImmutable::getLastErrors();
            if ($date !== false && ($errors === false || ($errors['warning_count'] === 0 && $errors['error_count'] === 0))) {
                return $date->getTimestamp();
            }
        }

        throw ApiException::unprocessable('invalid_field', sprintf('Le champ « %s » doit être une date ISO 8601.', $field), ['field' => $field]);
    }

    /** GRR stocke la plupart des textes saisis échappés en HTML : l'API renvoie du texte brut. */
    public static function plain(?string $text): ?string
    {
        return $text === null ? null : htmlspecialchars_decode($text, ENT_QUOTES | ENT_SUBSTITUTE | ENT_HTML401);
    }

    public static function formatDate(int $timestamp): string
    {
        return date(\DateTimeInterface::ATOM, $timestamp);
    }

    /**
     * Valide les données d'une nouvelle réservation (forme seulement : les règles de GRR sont
     * vérifiées ensuite par EntryService).
     *
     * @param array<string, mixed> $data
     * @return array{room_id: int, start: int, end: int, name: string, description: string, type: ?string, beneficiary: ?string, extra_fields: array<int, mixed>, notify: bool}
     */
    public static function newEntry(array $data): array
    {
        $errors = [];

        $roomId = $data['room_id'] ?? null;
        if (!is_int($roomId) && !(is_string($roomId) && ctype_digit($roomId))) {
            $errors['room_id'] = 'Identifiant de ressource entier requis.';
        }

        $start = $end = 0;
        foreach (['start', 'end'] as $field) {
            try {
                ${$field} = self::dateTime($data[$field] ?? null, $field);
            } catch (ApiException $e) {
                $errors[$field] = $e->getMessage();
            }
        }
        if (!isset($errors['start']) && !isset($errors['end']) && $end <= $start) {
            $errors['end'] = 'La fin doit être postérieure au début.';
        }

        $name = is_string($data['name'] ?? null) ? trim($data['name']) : '';
        if ($name === '') {
            $errors['name'] = 'Brève description requise.';
        } elseif (mb_strlen($name) > 80) {
            $errors['name'] = '80 caractères maximum.';
        }

        $description = $data['description'] ?? '';
        if (!is_string($description)) {
            $errors['description'] = 'Texte attendu.';
            $description = '';
        }

        $type = $data['type'] ?? null;
        if ($type !== null && (!is_string($type) || !preg_match('/^[A-Za-z0-9]{1,2}$/', $type))) {
            $errors['type'] = 'Lettre du type de réservation attendue (1 ou 2 caractères).';
        }

        $beneficiary = $data['beneficiary'] ?? null;
        if ($beneficiary !== null && (!is_string($beneficiary) || trim($beneficiary) === '' || mb_strlen($beneficiary) > 190)) {
            $errors['beneficiary'] = 'Identifiant GRR du bénéficiaire attendu.';
        }

        $extra = $data['extra_fields'] ?? [];
        $extraFields = [];
        if (!is_array($extra)) {
            $errors['extra_fields'] = 'Objet { "identifiant du champ": valeur } attendu.';
        } else {
            foreach ($extra as $id => $value) {
                if (!is_int($id) && !(is_string($id) && ctype_digit($id))) {
                    $errors['extra_fields'] = 'Les clés doivent être les identifiants numériques des champs additionnels.';
                    break;
                }
                if (!is_scalar($value) && !(is_array($value) && array_is_list($value))) {
                    $errors['extra_fields'] = 'Valeur invalide pour le champ '.$id.'.';
                    break;
                }
                $extraFields[(int) $id] = is_bool($value) ? (int) $value : $value;
            }
        }

        $notify = $data['notify'] ?? true;
        if (!is_bool($notify)) {
            $errors['notify'] = 'Booléen attendu.';
        }

        if ($errors !== []) {
            throw ApiException::unprocessable('validation_failed', 'Données de réservation invalides.', ['fields' => $errors]);
        }

        return [
            'room_id' => (int) $roomId,
            'start' => $start,
            'end' => $end,
            'name' => $name,
            'description' => $description,
            'type' => $type,
            'beneficiary' => $beneficiary !== null ? trim($beneficiary) : null,
            'extra_fields' => $extraFields,
            'notify' => (bool) $notify,
        ];
    }

    /**
     * Période demandée pour une liste de réservations (paramètres « from » et « to »).
     *
     * @param int|null $defaultFrom début par défaut (null : aujourd'hui à minuit)
     * @return array{0: int, 1: int}
     */
    public static function period(Request $request, ?int $defaultFrom = null, int $defaultDays = 7, int $maxDays = 366): array
    {
        $from = $request->query->has('from') ? self::dateTime($request->query->get('from'), 'from') : ($defaultFrom ?? (int) strtotime('today'));
        $to = $request->query->has('to') ? self::dateTime($request->query->get('to'), 'to') : $from + $defaultDays * 86400;
        if ($to <= $from) {
            throw ApiException::unprocessable('invalid_period', '« to » doit être postérieur à « from ».');
        }
        if ($to - $from > $maxDays * 86400) {
            throw ApiException::unprocessable('invalid_period', sprintf('Période limitée à %d jours.', $maxDays));
        }

        return [$from, $to];
    }
}
