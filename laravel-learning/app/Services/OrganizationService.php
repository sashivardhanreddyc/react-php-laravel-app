<?php

namespace App\Services;

use App\Models\Organization;
use App\Repositories\OrganizatihonRepository;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class OrganizationService
{
    protected OrganizationRepository $organizationRepository;

    public function __construct(
        OrganizationRepository $organizationRepository
    ) {
        $this->organizationRepository = $organizationRepository;
    }

    /**
     * Get all organizations with filters and pagination.
     */
    public function getAllOrganizations(
        array $filters = []
    ): LengthAwarePaginator {
        return $this->organizationRepository->getAll($filters);
    }

    /**
     * Get organization details.
     */
    public function getOrganizationById(int $id): Organization
    {
        $organization = $this->organizationRepository->findById($id);

        if (!$organization) {
            throw (new ModelNotFoundException())
                ->setModel(Organization::class, [$id]);
        }

        return $organization;
    }

    /**
     * Create a new organization.
     */
    public function createOrganization(array $data): Organization
    {
        return DB::transaction(function () use ($data) {

            $data['slug'] = $this->generateUniqueSlug(
                $data['name']
            );

            $data['status'] = $data['status'] ?? 'active';

            return $this->organizationRepository->create($data);
        });
    }

    /**
     * Update an existing organization.
     */
    public function updateOrganization(
        int $id,
        array $data
    ): Organization {
        return DB::transaction(function () use ($id, $data) {

            $organization = $this->organizationRepository->findById($id);

            if (!$organization) {
                throw (new ModelNotFoundException())
                    ->setModel(Organization::class, [$id]);
            }

            if (
                isset($data['name']) &&
                $data['name'] !== $organization->name
            ) {
                $data['slug'] = $this->generateUniqueSlug(
                    $data['name']
                );
            }

            $this->organizationRepository->update(
                $organization,
                $data
            );

            return $organization->fresh();
        });
    }

    /**
     * Delete an organization.
     */
    public function deleteOrganization(int $id): bool
    {
        return DB::transaction(function () use ($id) {

            $organization = $this->organizationRepository->findById($id);

            if (!$organization) {
                throw (new ModelNotFoundException())
                    ->setModel(Organization::class, [$id]);
            }

            return $this->organizationRepository->delete(
                $organization
            );
        });
    }

    /**
     * Generate a unique organization slug.
     */
    private function generateUniqueSlug(string $name): string
    {
        $baseSlug = Str::slug($name);

        if ($baseSlug === '') {
            $baseSlug = 'organization';
        }

        $slug = $baseSlug;
        $counter = 1;

        while ($this->organizationRepository->findBySlug($slug)) {
            $slug = $baseSlug . '-' . $counter;
            $counter++;
        }

        return $slug;
    }
}
