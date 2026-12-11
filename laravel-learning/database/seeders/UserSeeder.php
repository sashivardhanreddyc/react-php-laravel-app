<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            [
                'firstname' => 'Super',
                'lastname' => 'Admin',
                'username' => 'superadmin',
                'email' => 'superadmin@example.com',
                'password' => Hash::make('Password@123'),
                'role_id' => 1,
                'status' => 'active',
            ],
            [
                'firstname' => 'Test',
                'lastname' => 'User',
                'username' => 'testuser',
                'email' => 'test@example.com',
                'password' => Hash::make('Password@123'),
                'role_id' => 5,
                'status' => 'active',
            ],
        ];

        foreach ($users as $user) {
            User::updateOrCreate(
                ['email' => $user['email']],
                $user
            );
        }
    }
}
