<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $production = app()->isProduction();

        // In production, never fall back to a known password
        $password = env('ADMIN_PASSWORD') ?: ($production ? Str::password(20) : 'Admin@123!');

        $admin = User::firstOrCreate(
            ['email' => env('ADMIN_EMAIL', 'admin@nexacoretech.co.ke')],
            [
                'name'              => env('ADMIN_NAME', 'Admin User'),
                'password'          => Hash::make($password),
                'role'              => 'admin',
                'is_active'         => true,
                'email_verified_at' => now(),
            ]
        );

        if ($admin->wasRecentlyCreated && $production && !env('ADMIN_PASSWORD')) {
            $this->command?->warn("Admin created: {$admin->email} / {$password}");
            $this->command?->warn('Save this password now — it will not be shown again.');
        }

        // Demo client is for local development only
        if ($production) {
            return;
        }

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
