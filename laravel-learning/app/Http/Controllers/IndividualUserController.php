<?php

namespace App\Http\Controllers;

use App\Http\Requests\User\StoreIndividualUserRequest;
use App\Http\Requests\User\UpdateIndividualUserRequest;
use App\Services\IndividualUserService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class IndividualUserController extends Controller
{
    protected IndividualUserService $individualUserService;

    public function __construct(
        IndividualUserService $individualUserService
    ) {
        $this->individualUserService = $individualUserService;
    }

    /**
     * Get all individual users.
     */
    public function index(Request $request): JsonResponse
    {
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

        $users = $this->individualUserService
            ->getAllIndividualUsers($filters);

        return response()->json([
            'success' => true,
            'message' => 'Individual users retrieved successfully.',
            'data' => $users,
        ], 200);
    }

    /**
     * Get individual user details.
     */
    public function show(int $id): JsonResponse
    {
        $user = $this->individualUserService
            ->getIndividualUserById($id);

        return response()->json([
            'success' => true,
            'message' => 'Individual user retrieved successfully.',
            'data' => $user,
        ], 200);
    }

    /**
     * Create an individual user.
     */
    public function store(
        StoreIndividualUserRequest $request
    ): JsonResponse {

        $user = $this->individualUserService
            ->createIndividualUser($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Individual user created successfully.',
            'data' => $user,
        ], 201);
    }

    /**
     * Update an individual user.
     */
    public function update(
        UpdateIndividualUserRequest $request,
        int $id
    ): JsonResponse {

        $user = $this->individualUserService
            ->updateIndividualUser($id, $request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Individual user updated successfully.',
            'data' => $user,
        ], 200);
    }

    /**
     * Delete an individual user.
     */
    public function destroy(int $id): JsonResponse
    {
        $this->individualUserService->deleteIndividualUser($id);

        return response()->json([
            'success' => true,
            'message' => 'Individual user deleted successfully.',
            'data' => null,
        ], 200);
    }
}
