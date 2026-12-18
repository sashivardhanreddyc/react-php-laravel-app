<?php

namespace Database\Seeders;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Organization;

class OrganizationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $organizations = [
            [
                'name' => 'Blue Technologies',
                'email' => 'info@bluetechnologies.com',
                'phone' => '9876543210',
                'address' => 'Hyderabad, India',
                'status' => 'active',
            ],
            [
                'name' => 'ABC Solutions',
                'email' => 'info@abcsolutions.com',
                'phone' => '9876543211',
                'address' => 'Bangalore, India',
                'status' => 'active',
            ],
        ];

        foreach ($organizations as $organization) {
            Organization::updateOrCreate(
                ['email' => $organization['email']],
                $organization
            );
        }
    }
}
