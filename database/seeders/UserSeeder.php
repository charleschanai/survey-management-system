<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Create admin
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@test.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'email_verified_at' => now(),
        ]);

        // Create surveyer
        User::create([
            'name' => 'John Surveyer',
            'email' => 'surveyer@test.com',
            'password' => Hash::make('password123'),
            'role' => 'surveyer',
            'email_verified_at' => now(),
        ]);

        // Create regular users
        User::create([
            'name' => 'Jane User',
            'email' => 'user@test.com',
            'password' => Hash::make('password123'),
            'role' => 'user',
            'email_verified_at' => now(),
        ]);

        User::create([
            'name' => 'Bob Respondent',
            'email' => 'bob@test.com',
            'password' => Hash::make('password123'),
            'role' => 'user',
            'email_verified_at' => now(),
        ]);
    }
}
