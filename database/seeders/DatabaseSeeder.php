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
            : (User::where('role', 'admin')->first() ?? User::firstOrNew(['email' => 'admin@example.com']));

        // The password is set only when the admin account is first created.
        $isNewAdmin = ! $admin->exists;
        $admin->forceFill([
            'name' => $admin->name ?: 'BoardingFinder Admin',
            'role' => 'admin',
            'email_verified_at' => $admin->email_verified_at ?? now(),
            ...($isNewAdmin ? ['password' => env('DEMO_ADMIN_PASSWORD', 'password')] : []),
        ])->save();

        $renter = User::firstOrCreate(
            ['email' => 'user@example.com'],
            ['name' => 'Demo Renter', 'password' => 'password', 'role' => 'renter']
        );
        $renter->forceFill(['email_verified_at' => $renter->email_verified_at ?? now()])->save();

        $owner = User::firstOrCreate(
            ['email' => env('DEMO_OWNER_EMAIL', 'owner@example.com')],
            [
                'name' => 'Demo Boarding House Owner',
                'phone' => '09170000000',
                'password' => env('DEMO_OWNER_PASSWORD', 'Owner12345!'),
                'role' => 'owner',
            ]
        );
        // Demo owner is pre-approved so the sample listings can be managed right away.
        $owner->forceFill(['owner_status' => 'approved', 'email_verified_at' => $owner->email_verified_at ?? now()])->save();

        $this->call(ListingSeeder::class);
    }
}
