<?php

namespace App\Http\Controllers;

use App\Http\Requests\OrganizationUser\AddOrganizationUserRequest;
use App\Http\Requests\OrganizationUser\StoreOrganizationUserRequest;
use App\Services\OrganizationUserService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class OrganizationUserController extends Controller
{
    protected OrganizationUserService $organizationUserService;

    public function __construct(
        OrganizationUserService $organizationUserService
    ) {
        $this->organizationUserService = $organizationUserService;
    }

    /**
     * Get all users belonging to an organization.
     */
    public function index(
        Request $request,
        int $organizationId
    ): JsonResponse {

        $filters = $request->only([
            'search',
            'status',
            'role_id',
            'per_page',
        ]);

        $filters['per_page'] = min(
            max((int) ($filters['per_page'] ?? 10), 1),
            100
        );

        $members = $this->organizationUserService
            ->getOrganizationUsers($organizationId, $filters);

        return response()->json([
            'success' => true,
            'message' => 'Organization members retrieved successfully.',
            'data' => $members,
        ], 200);
    }

    /**
     * Add an existing user to an organization.
     */
    public function storeExistingUser(
        AddOrganizationUserRequest $request,
        int $organizationId
    ): JsonResponse {

        $membership = $this->organizationUserService
            ->addExistingUser(
                $organizationId,
                $request->validated()
            );

        $membership->load([
            'user.role',
            'role',
            'organization',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Existing user added to organization successfully.',
            'data' => $membership,
        ], 201);
    }

    /**
     * Create a new user under an organization.
     */
    public function storeNewUser(
        StoreOrganizationUserRequest $request,
        int $organizationId
    ): JsonResponse {

        $membership = $this->organizationUserService
            ->createOrganizationUser(
                $organizationId,
                $request->validated()
            );

        $membership->load([
            'user.role',
            'role',
            'organization',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'New user created and added to organization successfully.',
            'data' => $membership,
        ], 201);
    }

    /**
     * Remove a user from an organization.
     */
    public function destroy(
        int $organizationId,
        int $userId
    ): JsonResponse {

        $this->organizationUserService
            ->removeOrganizationUser($organizationId, $userId);

        return response()->json([
            'success' => true,
            'message' => 'User removed from organization successfully.',
            'data' => null,
        ], 200);
    }

    /**
     * Get all organizations associated with a user.
     */
    public function userOrganizations(int $userId): JsonResponse
    {
        $organizations = $this->organizationUserService
            ->getUserOrganizations($userId);

        return response()->json([
            'success' => true,
            'message' => 'User organizations retrieved successfully.',
            'data' => $organizations,
        ], 200);
    }
}
