<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'email' => 'admin@admin.com',
            'password' => bcrypt('password'), // Use a secure password
            'type' => 'admin',
            'name' => 'Admin User',
            'role_id' => 1,
            'status' => 'active',
            'is_active' => true,
        ]);

        User::create([
            'email' => 'user@user.com',
            'password' => bcrypt('password'),
            'type' => 'user',
            'name' => 'Test User',
            'role_id' => 2,
            'status' => 'active',
            'is_active' => true,
        ]);

        User::create([
            'email' => 'preparer@preparer.com',
            'password' => bcrypt('password'),
            'type' => 'preparer',
            'name' => 'Test Preparer',
            'role_id' => 3,
            'status' => 'active',
            'is_active' => true,
        ]);
    }
}
