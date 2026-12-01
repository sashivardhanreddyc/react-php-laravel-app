<?php

namespace App\Repositories;

use App\Models\Organization;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class OrganizationRepository
{
    /**
     * Get all organizations with pagination and search.
     */
    public function getAll(array $filters = []): LengthAwarePaginator
    {
        $query = Organization::query();

        // Search by organization name or email.
        if (!empty($filters['search'])) {
            $search = $filters['search'];

            $query->where(function ($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                    ->orWhere('email', 'LIKE', "%{$search}%");
            });
        }

        // Filter by organization status.
        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        return $query
            ->orderByDesc('id')
            ->paginate($filters['per_page'] ?? 10);
    }

    /**
     * Find organization by ID.
     */
    public function findById(int $id): ?Organization
    {
        return Organization::with('users.role')
            ->find($id);
    }

    /**
     * Find organization by slug.
     */
    public function findBySlug(string $slug): ?Organization
    {
        return Organization::where('slug', $slug)->first();
    }

    /**
     * Create a new organization.
     */
    public function create(array $data): Organization
    {
        return Organization::create($data);
    }

    /**
     * Update an existing organization.
     */
    public function update(Organization $organization, array $data): bool
    {
        return $organization->update($data);
    }

    /**
     * Delete an organization.
     */
    public function delete(Organization $organization): bool
    {
        return $organization->delete();
    }

    /**
     * Check whether an organization exists.
     */
    public function exists(int $id): bool
    {
        return Organization::whereKey($id)->exists();
    }

    /**
     * Get active organizations.
     */
    public function getActiveOrganizations(): Collection
    {
        return Organization::where('status', 'active')
            ->orderBy('name')
            ->get();
    }
}
