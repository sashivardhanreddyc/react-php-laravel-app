<?php

namespace App\Services;

use App\Models\Role;
use App\Models\User;
use App\Repositories\IndividualUserRepository;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class IndividualUserService
{
    protected IndividualUserRepository $individualUserRepository;

    public function __construct(
        IndividualUserRepository $individualUserRepository
    ) {
        $this->individualUserRepository = $individualUserRepository;
    }

    /**
     * Get individual users with filters and pagination.
     */
    public function getAllIndividualUsers(
        array $filters = []
    ): LengthAwarePaginator {

        return $this->individualUserRepository->getAll($filters);
    }

    /**
     * Get individual user details.
     */
    public function getIndividualUserById(int $id): User
    {
        $user = $this->individualUserRepository->findById($id);

        if (!$user) {
            throw (new ModelNotFoundException())
                ->setModel(User::class, [$id]);
        }

        return $user;
    }

    /**
     * Create a new individual user.
     */
    public function createIndividualUser(array $data): User
    {
        return DB::transaction(function () use ($data) {

            // Resolve default global role.
            $role = Role::where('slug', 'user')
                ->where('status', 'active')
                ->first();

            if (!$role) {
                throw ValidationException::withMessages([
                    'role_id' => [
                        'The default global user role is not configured.'
                    ],
                ]);
            }

            return $this->individualUserRepository->create([
                'firstname' => $data['firstname'],
                'lastname' => $data['lastname'],
                'username' => $data['username'],
                'email' => $data['email'],
                'password' => $data['password'],
                'role_id' => $role->id,
                'status' => $data['status'] ?? 'active',
            ]);
        });
    }

    /**
     * Update an individual user.
     */
    public function updateIndividualUser(
        int $id,
        array $data
    ): User {

        return DB::transaction(function () use ($id, $data) {

            $user = $this->individualUserRepository->findById($id);

            if (!$user) {
                throw (new ModelNotFoundException())
                    ->setModel(User::class, [$id]);
            }

            // Do not allow clients to change global role_id
            // through this update operation.
            unset($data['role_id']);

            $this->individualUserRepository->update($user, $data);

            return $user->fresh('role');
        });
    }

    /**
     * Delete an individual user.
     */
    public function deleteIndividualUser(int $id): bool
    {
        return DB::transaction(function () use ($id) {

            $user = $this->individualUserRepository->findById($id);

            if (!$user) {
                throw (new ModelNotFoundException())
                    ->setModel(User::class, [$id]);
            }

            return $this->individualUserRepository->delete($user);
        });
    }
}
