<?php

namespace App\Services;

use App\Models\Organization;
use App\Models\OrganizationUser;
use App\Models\Role;
use App\Models\User;
use App\Repositories\OrganizationRepository;
use App\Repositories\OrganizationUserRepository;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OrganizationUserService
{
    protected OrganizationRepository $organizationRepository;

    protected OrganizationUserRepository $organizationUserRepository;

    public function __construct(
        OrganizationRepository $organizationRepository,
        OrganizationUserRepository $organizationUserRepository
    ) {
        $this->organizationRepository = $organizationRepository;
        $this->organizationUserRepository = $organizationUserRepository;
    }

    /**
     * Get organization members.
     */
    public function getOrganizationUsers(
        int $organizationId,
        array $filters = []
    ): LengthAwarePaginator {

        $this->getOrganizationOrFail($organizationId);

        return $this->organizationUserRepository
            ->getByOrganizationId($organizationId, $filters);
    }

    /**
     * Add an existing user to an organization.
     */
    public function addExistingUser(
        int $organizationId,
        array $data
    ): OrganizationUser {

        return DB::transaction(function () use ($organizationId, $data) {

            $this->getOrganizationOrFail($organizationId);

            $user = User::find($data['userId']);

            if (!$user) {
                throw (new ModelNotFoundException())
                    ->setModel(User::class, [$data['userId']]);
            }

            // Prevent duplicate organization membership.
            if (
                $this->organizationUserRepository->exists(
                    $organizationId,
                    $user->id
                )
            ) {
                throw ValidationException::withMessages([
                    'userId' => [
                        'This user is already a member of this organization.'
                    ],
                ]);
            }

            // Only organization-specific roles are allowed here.
            $role = $this->getOrganizationRole($data['role_id']);

            return $this->organizationUserRepository->create([
                'organization_id' => $organizationId,
                'user_id' => $user->id,
                'role_id' => $role->id,
                'status' => $data['status'] ?? 'active',
            ]);
        });
    }

    /**
     * Create a new user and add them to an organization.
     */
    public function createOrganizationUser(
        int $organizationId,
        array $data
    ): OrganizationUser {

        return DB::transaction(function () use ($organizationId, $data) {

            $this->getOrganizationOrFail($organizationId);

            // Validate the organization-specific role.
            $organizationRole = $this->getOrganizationRole(
                $data['role_id']
            );

            // Resolve the default global user role.
            $globalRole = Role::where('slug', 'user')
                ->where('status', 'active')
                ->first();

            if (!$globalRole) {
                throw ValidationException::withMessages([
                    'role_id' => [
                        'The default global user role is not configured.'
                    ],
                ]);
            }

            // Create the user.
            // The User model's hashed password cast handles hashing.
            $user = User::create([
                'firstname' => $data['firstname'],
                'lastname' => $data['lastname'],
                'username' => $data['username'],
                'email' => $data['email'],
                'password' => $data['password'],
                'role_id' => $globalRole->id,
                'status' => $data['status'] ?? 'active',
            ]);

            // Create organization membership.
            return $this->organizationUserRepository->create([
                'organization_id' => $organizationId,
                'user_id' => $user->id,
                'role_id' => $organizationRole->id,
                'status' => $data['status'] ?? 'active',
            ]);
        });
    }

    /**
     * Remove a user from an organization.
     */
    public function removeOrganizationUser(
        int $organizationId,
        int $userId
    ): bool {

        return DB::transaction(function () use ($organizationId, $userId) {

            $membership = $this->organizationUserRepository
                ->findMembership($organizationId, $userId);

            if (!$membership) {
                throw (new ModelNotFoundException())
                    ->setModel(OrganizationUser::class);
            }

            // Delete only the membership.
            // Do not delete the actual user account.
            return $this->organizationUserRepository->delete(
                $membership
            );
        });
    }

    /**
     * Get all organizations belonging to a user.
     */
    public function getUserOrganizations(int $userId): array
    {
        $user = User::find($userId);

        if (!$user) {
            throw (new ModelNotFoundException())
                ->setModel(User::class, [$userId]);
        }

        return $this->organizationUserRepository->getByUserId($userId);
    }

    /**
     * Resolve organization.
     */
    private function getOrganizationOrFail(int $id): Organization
    {
        $organization = $this->organizationRepository->findById($id);

        if (!$organization) {
            throw (new ModelNotFoundException())
                ->setModel(Organization::class, [$id]);
        }

        return $organization;
    }

    /**
     * Only org_admin and org_user roles are allowed
     * for organization memberships.
     */
    private function getOrganizationRole(int $roleId): Role
    {
        $role = Role::where('id', $roleId)
            ->where('status', 'active')
            ->first();

        if (!$role || !in_array($role->slug, [
            'org_admin',
            'org_user',
        ], true)) {
            throw ValidationException::withMessages([
                'role_id' => [
                    'Please select a valid organization role.'
                ],
            ]);
        }

        return $role;
    }
}
