<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $adminEmail = env('DEMO_ADMIN_EMAIL');
        $adminPassword = env('DEMO_ADMIN_PASSWORD');

        if (empty($adminEmail) || empty($adminPassword)) {
            throw new \RuntimeException(
                'Please configure DEMO_ADMIN_EMAIL and DEMO_ADMIN_PASSWORD in your local .env file.'
            );
        }

        $admin = User::firstOrNew([
            'email' => $adminEmail,
        ]);

        $admin->forceFill([
            'name' => 'BoardingFinder Admin',
            'password' => $adminPassword,
            'is_admin' => true,
        ])->save();

        $userEmail = env('DEMO_USER_EMAIL');
        $userPassword = env('DEMO_USER_PASSWORD');

        if (!empty($userEmail) && !empty($userPassword)) {
            User::firstOrCreate(
                ['email' => $userEmail],
                [
                    'name' => 'Demo User',
                    'password' => $userPassword,
                    'is_admin' => false,
                ]
            );
        }

        $this->call(ListingSeeder::class);
    }
}