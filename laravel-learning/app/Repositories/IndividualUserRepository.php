<?php

namespace App\Repositories;

use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class IndividualUserRepository
{
    /**
     * Get individual users with pagination and filters.
     *
     * Individual users are users without organization mappings.
     */
    public function getAll(array $filters = []): LengthAwarePaginator
    {
        $query = User::query()
            ->with('role')
            ->whereDoesntHave('organizations');

        // Search by name, username or email.
        if (!empty($filters['search'])) {
            $search = $filters['search'];

            $query->where(function ($q) use ($search) {
                $q->where('firstname', 'LIKE', "%{$search}%")
                    ->orWhere('lastname', 'LIKE', "%{$search}%")
                    ->orWhere('username', 'LIKE', "%{$search}%")
                    ->orWhere('email', 'LIKE', "%{$search}%");
            });
        }

        // Filter by account status.
        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        // Filter by global role.
        if (!empty($filters['role_id'])) {
            $query->where('role_id', $filters['role_id']);
        }

        return $query
            ->orderByDesc('id')
            ->paginate($filters['per_page'] ?? 10);
    }

    /**
     * Find an individual user by ID.
     */
    public function findById(int $id): ?User
    {
        return User::with('role')
            ->whereDoesntHave('organizations')
            ->find($id);
    }

    /**
     * Create an individual user.
     */
    public function create(array $data): User
    {
        return User::create($data);
    }

    /**
     * Update an individual user.
     */
    public function update(User $user, array $data): bool
    {
        return $user->update($data);
    }

    /**
     * Delete an individual user.
     */
    public function delete(User $user): bool
    {
        return $user->delete();
    }

    /**
     * Check whether an individual user exists.
     */
    public function exists(int $id): bool
    {
        return User::whereDoesntHave('organizations')
            ->whereKey($id)
            ->exists();
    }
}
