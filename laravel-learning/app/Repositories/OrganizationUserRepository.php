<?php

namespace App\Repositories;

use App\Models\OrganizationUser;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class OrganizationUserRepository
{
    /**
     * Get organization users with pagination and filters.
     */
    public function getByOrganizationId(
        int $organizationId,
        array $filters = []
    ): LengthAwarePaginator {
        $query = OrganizationUser::with([
            'user.role',
            'role',
        ])->where('organization_id', $organizationId);

        // Search by user name, username or email.
        if (!empty($filters['search'])) {
            $search = $filters['search'];

            $query->whereHas('user', function ($q) use ($search) {
                $q->where('firstname', 'LIKE', "%{$search}%")
                    ->orWhere('lastname', 'LIKE', "%{$search}%")
                    ->orWhere('username', 'LIKE', "%{$search}%")
                    ->orWhere('email', 'LIKE', "%{$search}%");
            });
        }

        // Filter by membership status.
        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        // Filter by organization-specific role.
        if (!empty($filters['role_id'])) {
            $query->where('role_id', $filters['role_id']);
        }

        return $query
            ->orderByDesc('id')
            ->paginate($filters['per_page'] ?? 10);
    }

    /**
     * Find a specific organization membership.
     */
    public function findMembership(
        int $organizationId,
        int $userId
    ): ?OrganizationUser {
        return OrganizationUser::with([
            'user.role',
            'role',
            'organization',
        ])
        ->where('organization_id', $organizationId)
        ->where('user_id', $userId)
        ->first();
    }

    /**
     * Add an existing user to an organization.
     */
    public function create(array $data): OrganizationUser
    {
        return OrganizationUser::create($data);
    }

    /**
     * Update organization membership.
     */
    public function update(
        OrganizationUser $membership,
        array $data
    ): bool {
        return $membership->update($data);
    }

    /**
     * Remove a user from an organization.
     */
    public function delete(OrganizationUser $membership): bool
    {
        return $membership->delete();
    }

    /**
     * Check whether a user is already mapped.
     */
    public function exists(
        int $organizationId,
        int $userId
    ): bool {
        return OrganizationUser::where('organization_id', $organizationId)
            ->where('user_id', $userId)
            ->exists();
    }

    /**
     * Get all memberships of a user.
     */
    public function getByUserId(int $userId): array
    {
        return OrganizationUser::with([
            'organization',
            'role',
        ])
        ->where('user_id', $userId)
        ->get()
        ->all();
    }
}
