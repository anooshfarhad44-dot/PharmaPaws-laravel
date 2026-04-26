<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@pharmapaws.test'],
            [
                'name' => 'Admin',
                'password' => Hash::make('password'),
                'role' => User::ROLE_ADMIN,
                'email_verified_at' => now(),
                'is_verified' => true,
            ]
        );

        User::updateOrCreate(
            ['email' => 'customer@pharmapaws.test'],
            [
                'name' => 'Demo Customer',
                'password' => Hash::make('password'),
                'role' => User::ROLE_CUSTOMER,
                'email_verified_at' => now(),
                'is_verified' => true,
            ]
        );

        User::updateOrCreate(
            ['email' => 'chemist@pharmapaws.test'],
            [
                'name' => 'Demo Chemist',
                'password' => Hash::make('password'),
                'role' => User::ROLE_CHEMIST,
                'email_verified_at' => now(),
                'is_verified' => true,
                'pharmacy_name' => 'PharmaPaws Pharmacy',
                'pharmacy_address' => '123 Health St, Medical City',
            ]
        );
    }
}
