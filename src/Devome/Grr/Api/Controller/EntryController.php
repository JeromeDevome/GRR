<?php

namespace Devome\Grr\Api\Controller;

use Devome\Grr\Api\ApiException;
use Devome\Grr\Api\ApiInput;
use Devome\Grr\Api\EntryService;
use Devome\Grr\Api\GrrApiContext;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class EntryController
{
    public function __construct(
        private readonly GrrApiContext $context,
        private readonly EntryService $entries,
    ) {
    }

    /** Planning : réservations d'une ressource, d'un domaine ou de tout ce qui est visible, sur une période. */
    #[Route('/entries', name: 'grr_api_entries', methods: ['GET'])]
    public function list(Request $request): JsonResponse
    {
        $user = $this->context->authenticate($request);
        [$from, $to] = ApiInput::period($request);
        $filters = [
            'room_id' => self::optionalId($request, 'room_id'),
            'area_id' => self::optionalId($request, 'area_id'),
        ];
        $result = $this->entries->list($user->login, $from, $to, $filters);

        return new JsonResponse([
            'data' => $result['data'],
            'meta' => ['from' => ApiInput::formatDate($from), 'to' => ApiInput::formatDate($to), 'count' => count($result['data']), 'truncated' => $result['truncated']],
        ]);
    }

    #[Route('/entries/{id}', name: 'grr_api_entry', requirements: ['id' => '\d+'], methods: ['GET'])]
    public function show(Request $request, int $id): JsonResponse
    {
        $user = $this->context->authenticate($request);

        return new JsonResponse(['data' => $this->entries->get($user->login, $id)]);
    }

    #[Route('/entries', name: 'grr_api_entry_create', methods: ['POST'])]
    public function create(Request $request): JsonResponse
    {
        $user = $this->context->authenticate($request);
        $input = ApiInput::newEntry(ApiInput::body($request));
        $result = $this->entries->create($user->login, $input);

        $payload = ['data' => $result['entry']];
        if ($result['warnings'] !== []) {
            $payload['meta'] = ['warnings' => $result['warnings']];
        }

        $location = $request->getSchemeAndHttpHost().$request->getBaseUrl().rtrim($request->getPathInfo(), '/').'/'.$result['entry']['id'];

        return new JsonResponse($payload, Response::HTTP_CREATED, ['Location' => $location]);
    }

    #[Route('/entries/{id}', name: 'grr_api_entry_delete', requirements: ['id' => '\d+'], methods: ['DELETE'])]
    public function delete(Request $request, int $id): Response
    {
        $user = $this->context->authenticate($request);
        $series = $request->query->getInt('series', 0);
        if (!in_array($series, [0, 1, 2], true)) {
            throw ApiException::badRequest('invalid_parameter', '« series » vaut 0 (cette réservation), 1 (toute la série) ou 2 (celle-ci et les suivantes).');
        }

        $result = $this->entries->delete($user->login, $id, $series);
        if ($result['warnings'] !== []) {
            return new JsonResponse(['meta' => ['warnings' => $result['warnings']]]);
        }

        return new Response(null, Response::HTTP_NO_CONTENT);
    }

    private static function optionalId(Request $request, string $name): ?int
    {
        if (!$request->query->has($name) || $request->query->get($name) === '') {
            return null;
        }
        $value = (string) $request->query->get($name);
        if (!ctype_digit($value)) {
            throw ApiException::badRequest('invalid_parameter', sprintf('« %s » doit être un entier.', $name));
        }

        return (int) $value;
    }
}
