<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@nexacoretech.co.ke'],
            [
                'name'              => 'Admin User',
                'password'          => Hash::make('Admin@123!'),
                'role'              => 'admin',
                'is_active'         => true,
                'email_verified_at' => now(),
            ]
        );

        User::firstOrCreate(
            ['email' => 'client@nexacoretech.co.ke'],
            [
                'name'              => 'Demo Client',
                'phone'             => '0712345678',
                'company_name'      => 'Demo Company Ltd',
                'password'          => Hash::make('Client@123!'),
                'role'              => 'client',
                'is_active'         => true,
                'email_verified_at' => now(),
            ]
        );
    }
}
