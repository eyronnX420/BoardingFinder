<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $configuredAdminEmail = env('DEMO_ADMIN_EMAIL');
        $admin = $configuredAdminEmail
            ? User::firstOrNew(['email' => $configuredAdminEmail])
            : (User::where('is_admin', true)->first() ?? User::firstOrNew(['email' => 'admin@example.com']));

        $isNewAdmin = ! $admin->exists;
        $admin->forceFill([
            'name' => $admin->name ?: 'BoardingFinder Admin',
            'role' => 'admin',
            'is_admin' => true,
            ...($isNewAdmin ? ['password' => env('DEMO_ADMIN_PASSWORD', 'password')] : []),
        ])->save();

        User::firstOrCreate(
            ['email' => 'user@example.com'],
            ['name' => 'Demo Renter', 'password' => 'password', 'role' => 'renter', 'is_admin' => false]
        );

        User::firstOrCreate(
            ['email' => env('DEMO_OWNER_EMAIL', 'owner@example.com')],
            [
                'name' => 'Demo Boarding House Owner',
                'phone' => '09170000000',
                'password' => env('DEMO_OWNER_PASSWORD', 'Owner12345!'),
                'role' => 'owner',
                'is_admin' => false,
            ]
        );

        $this->call(ListingSeeder::class);
    }
}
