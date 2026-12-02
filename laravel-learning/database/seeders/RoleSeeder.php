<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {

            $roles = [
                [
                    'name' => 'Super Admin',
                    'slug' => 'superadmin',
                    'description' => 'Full application access',
                ],
                [
                    'name' => 'Admin',
                    'slug' => 'admin',
                    'description' => 'Application administrator',
                ],
                [
                    'name' => 'Organization Admin',
                    'slug' => 'org_admin',
                    'description' => 'Manages an organization',
                ],
                [
                    'name' => 'Organization User',
                    'slug' => 'org_user',
                    'description' => 'Regular organization member',
                ],
                [
                    'name' => 'User',
                    'slug' => 'user',
                    'description' => 'Individual application user',
                ],
            ];

            foreach ($roles as $role) {
                Role::updateOrCreate(
                    ['slug' => $role['slug']],
                    [
                        'name' => $role['name'],
                        'description' => $role['description'],
                        'status' => 'active',
                    ]
                );
            }

            // Assign the default role to existing users
            $defaultRole = Role::where('slug', 'user')->firstOrFail();

            User::whereNull('role_id')
                ->update(['role_id' => $defaultRole->id]);
        });
    }
}
