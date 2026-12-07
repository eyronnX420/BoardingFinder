<?php

namespace Database\Seeders;

use App\Models\Listing;
use App\Models\User;
use Illuminate\Database\Seeder;

class ListingSeeder extends Seeder
{
    /** Demonstration records only; these are not verified real properties. */
    public function run(): void
    {
        $items = json_decode(file_get_contents(database_path('seeders/listings.json')), true, 512, JSON_THROW_ON_ERROR);
        $owner = User::where('email', env('DEMO_OWNER_EMAIL', 'owner@example.com'))->first();
        $allowed = ['San Pablo', 'Calauan', 'Los Baños', 'Bay'];

        foreach ($items as $data) {
            $parts = array_map('trim', explode(',', $data['address']));
            $municipality = trim(explode(',', $data['location'])[0]);
            $listing = Listing::firstOrCreate(
                ['name' => $data['name']],
                [
                    'location' => $data['location'],
                    'municipality' => $municipality,
                    'barangay' => $parts[1] ?? null,
                    'address' => $data['address'],
                    'price' => $data['price'],
                    'room_type' => $data['roomType'],
                    'slots' => $data['slots'],
                    'rating' => $data['rating'],
                    'amenities' => $data['amenities'],
                    'inclusions' => $data['inclusions'],
                    'rules' => $data['rules'],
                    'description' => $data['description'],
                    'owner_name' => $data['owner']['name'],
                    'owner_phone' => $data['owner']['phone'],
                    'owner_email' => $data['owner']['email'],
                    'lat' => $data['map']['lat'] ?? null,
                    'lng' => $data['map']['lng'] ?? null,
                ]
            );

            $updates = ['municipality' => $municipality, 'barangay' => $parts[1] ?? null];
            if ($owner && in_array($municipality, $allowed, true) && ! $listing->owner_user_id) {
                $updates['owner_user_id'] = $owner->id;
            }
            $listing->update($updates);

            if (! $listing->wasRecentlyCreated) continue;

            foreach ($data['images'] ?? [] as $path) $listing->images()->create(['path' => $path]);
            foreach ($data['reviews'] ?? [] as $review) {
                $listing->reviews()->create(['name' => $review['name'], 'rating' => $review['rating'], 'body' => $review['text']]);
            }
        }
    }
}
