<?php

namespace Database\Seeders;

use App\Enums\Role;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
            User::updateOrCreate(['email' => 'admin@example.com'], [
                'name' => 'Admin',
                'password' => Hash::make('password'),
                'role' => Role::Admin,
            ]);

        User::updateOrCreate(['email' => 'agent@example.com'], [
                'name' => 'Agent',
                'password' => Hash::make('password'),
                'role' => Role::Agent,
            ]);

            User::updateOrCreate(['email' => 'user@example.com'], [
                'name' => 'User',
                'password' => Hash::make('password'),
                'role' => Role::Customer,
            ]);

    }
}
