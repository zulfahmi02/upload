<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create Admin User (skip if already exists)
        if (!User::where('email', 'admin@example.com')->exists()) {
            User::create([
                'name' => 'Administratooooooor',
                'email' => 'admin@exxample.com',
                'password' => Hash::make('password'),
                'phone' => '0812345678900',
                'role' => 'admin',
                'is_active' => true,
                'theme' => 'light',
                'company_name' => 'PT Demo Company',
                'company_location' => 'Jakarta, Indonesia',
            ]);
            $this->command->info('Admin user created.');
        } else {
            $this->command->info('Admin user already exists, skipping.');
        }

        // Create Demo User (skip if already exists)
        if (!User::where('email', 'user@example.com')->exists()) {
            User::create([
                'name' => 'Demo User',
                'email' => 'user@example.com',
                'password' => Hash::make('password'),
                'phone' => '081987654321',
                'role' => 'user',
                'is_active' => true,
                'theme' => 'light',
                'company_name' => 'Demo Business',
                'company_location' => 'Surabaya, Indonesia',
            ]);
            $this->command->info('Demo user created.');
        } else {
            $this->command->info('Demo user already exists, skipping.');
        }
    }
}
