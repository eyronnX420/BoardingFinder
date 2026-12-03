<?php

namespace Database\Seeders;

use App\Models\Listing;
use Illuminate\Database\Seeder;

class ListingSeeder extends Seeder
{
    /** Demonstration data only. These are not verified real properties. */
    public function run(): void
    {
        $items = json_decode(file_get_contents(database_path('seeders/listings.json')), true, 512, JSON_THROW_ON_ERROR);

        foreach ($items as $data) {
            $listing = Listing::firstOrCreate(
                ['name' => $data['name']],
                [
                    'location' => $data['location'],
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

            // Do not duplicate demo photos or reviews when the seeder is run again.
            if (! $listing->wasRecentlyCreated) {
                continue;
            }

            foreach ($data['images'] ?? [] as $path) {
                $listing->images()->create(['path' => $path]);
            }

            foreach ($data['reviews'] ?? [] as $review) {
                $listing->reviews()->create([
                    'name' => $review['name'],
                    'rating' => $review['rating'],
                    'body' => $review['text'],
                ]);
            }
        }
    }
}
