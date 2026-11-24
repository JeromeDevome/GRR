<?php

namespace Devome\Grr\Api\Controller;

use Devome\Grr\Api\ApiException;
use Devome\Grr\Api\CatalogService;
use Devome\Grr\Api\GrrApiContext;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

final class CatalogController
{
    public function __construct(
        private readonly GrrApiContext $context,
        private readonly CatalogService $catalog,
    ) {
    }

    #[Route('/sites', name: 'grr_api_sites', methods: ['GET'])]
    public function sites(Request $request): JsonResponse
    {
        $user = $this->context->authenticate($request);

        return new JsonResponse(['data' => $this->catalog->sites($user->login)]);
    }

    #[Route('/areas', name: 'grr_api_areas', methods: ['GET'])]
    public function areas(Request $request): JsonResponse
    {
        $user = $this->context->authenticate($request);
        $siteId = $request->query->has('site_id') ? $request->query->getInt('site_id') : null;

        return new JsonResponse(['data' => $this->catalog->areas($user->login, $siteId)]);
    }

    #[Route('/areas/{id}', name: 'grr_api_area', requirements: ['id' => '\d+'], methods: ['GET'])]
    public function area(Request $request, int $id): JsonResponse
    {
        $user = $this->context->authenticate($request);
        $area = $this->catalog->area($user->login, $id);
        if ($area === null) {
            throw ApiException::notFound('Domaine introuvable.');
        }

        return new JsonResponse(['data' => $area]);
    }

    #[Route('/areas/{id}/rooms', name: 'grr_api_area_rooms', requirements: ['id' => '\d+'], methods: ['GET'])]
    public function rooms(Request $request, int $id): JsonResponse
    {
        $user = $this->context->authenticate($request);

        return new JsonResponse(['data' => $this->catalog->rooms($user->login, $id)]);
    }

    #[Route('/areas/{id}/types', name: 'grr_api_area_types', requirements: ['id' => '\d+'], methods: ['GET'])]
    public function types(Request $request, int $id): JsonResponse
    {
        $user = $this->context->authenticate($request);

        return new JsonResponse(['data' => $this->catalog->types($user->login, $id)]);
    }

    #[Route('/areas/{id}/extra-fields', name: 'grr_api_area_extra_fields', requirements: ['id' => '\d+'], methods: ['GET'])]
    public function extraFields(Request $request, int $id): JsonResponse
    {
        $user = $this->context->authenticate($request);
        if ($this->catalog->area($user->login, $id) === null) {
            throw ApiException::notFound('Domaine introuvable.');
        }

        return new JsonResponse(['data' => $this->catalog->extraFields($id)]);
    }

    #[Route('/rooms/{id}', name: 'grr_api_room', requirements: ['id' => '\d+'], methods: ['GET'])]
    public function room(Request $request, int $id): JsonResponse
    {
        $user = $this->context->authenticate($request);

        return new JsonResponse(['data' => $this->catalog->room($user->login, $id)]);
    }
}
