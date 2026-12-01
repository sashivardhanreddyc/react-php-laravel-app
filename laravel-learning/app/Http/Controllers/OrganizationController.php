<?php

namespace App\Http\Controllers;

use App\Http\Requests\Organization\StoreOrganizationRequest;
use App\Http\Requests\Organization\UpdateOrganizationRequest;
use App\Services\OrganizationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class OrganizationController extends Controller
{
    protected OrganizationService $organizationService;

    public function __construct(
        OrganizationService $organizationService
    ) {
        $this->organizationService = $organizationService;
    }

    /**
     * Get all organizations.
     */
    public function index(Request $request): JsonResponse
    {
        $filters = $request->only([
            'search',
            'status',
            'per_page',
        ]);

        $filters['per_page'] = min(
            max((int) ($filters['per_page'] ?? 10), 1),
            100
        );

        $organizations = $this->organizationService
            ->getAllOrganizations($filters);

        return response()->json([
            'success' => true,
            'message' => 'Organizations retrieved successfully.',
            'data' => $organizations,
        ], 200);
    }

    /**
     * Create a new organization.
     */
    public function store(
        StoreOrganizationRequest $request
    ): JsonResponse {

        $organization = $this->organizationService
            ->createOrganization($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Organization created successfully.',
            'data' => $organization,
        ], 201);
    }

    /**
     * Get organization details.
     */
    public function show(int $id): JsonResponse
    {
        $organization = $this->organizationService
            ->getOrganizationById($id);

        return response()->json([
            'success' => true,
            'message' => 'Organization retrieved successfully.',
            'data' => $organization,
        ], 200);
    }

    /**
     * Update organization details.
     */
    public function update(
        UpdateOrganizationRequest $request,
        int $id
    ): JsonResponse {

        $organization = $this->organizationService
            ->updateOrganization($id, $request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Organization updated successfully.',
            'data' => $organization,
        ], 200);
    }

    /**
     * Delete an organization.
     */
    public function destroy(int $id): JsonResponse
    {
        $this->organizationService->deleteOrganization($id);

        return response()->json([
            'success' => true,
            'message' => 'Organization deleted successfully.',
            'data' => null,
        ], 200);
    }
}
