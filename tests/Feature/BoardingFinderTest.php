<?php

namespace Tests\Feature;

use App\Models\Listing;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BoardingFinderTest extends TestCase
{
    use RefreshDatabase;

    private function listing(array $overrides = []): Listing
    {
        return Listing::create(array_merge([
            'name' => 'Sample Boarding House',
            'location' => 'Bay, Laguna',
            'address' => 'Sample Street, Bay, Laguna',
            'price' => 3500,
            'room_type' => 'Shared room',
            'slots' => 2,
            'rating' => 4.5,
            'amenities' => ['Wi-Fi', 'Kitchen'],
            'inclusions' => ['Water'],
            'rules' => ['No smoking'],
            'description' => 'A sample place for feature testing.',
            'owner_name' => 'Sample Owner',
            'owner_phone' => '09170000000',
            'owner_email' => 'owner@example.test',
            'lat' => 14.18,
            'lng' => 121.28,
        ], $overrides));
    }

    public function test_visitors_can_browse_listings_without_logging_in(): void
    {
        $listing = $this->listing();

        $this->get(route('home'))->assertOk()->assertSee('Find a place that feels');
        $this->get(route('listings.index'))->assertOk()->assertSee($listing->name);
        $this->get(route('listings.show', $listing))->assertOk()->assertSee($listing->name);
        $this->get(route('about'))->assertOk();
    }

    public function test_listing_filters_can_find_a_property_by_budget_and_room_type(): void
    {
        $this->listing(['name' => 'Affordable Shared House', 'price' => 2800, 'room_type' => 'Shared room']);
        $this->listing(['name' => 'Premium Private Room', 'price' => 8500, 'room_type' => 'Private room']);

        $response = $this->get(route('listings.index', [
            'min' => 2000,
            'max' => 4000,
            'room_type' => 'Shared room',
        ]));

        $response->assertOk()
            ->assertSee('Affordable Shared House')
            ->assertDontSee('Premium Private Room');
    }

    public function test_non_admin_users_cannot_open_admin_dashboard(): void
    {
        $user = User::factory()->create(['is_admin' => false]);

        $this->actingAs($user)
            ->get(route('admin.dashboard'))
            ->assertForbidden();
    }

    public function test_guests_are_sent_to_login_when_opening_admin_dashboard(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
    }

    public function test_public_registration_cannot_grant_administrator_access(): void
    {
        $this->post(route('register'), [
            'name' => 'New Member',
            'email' => 'member@example.test',
            'password' => 'correct-horse-battery',
            'password_confirmation' => 'correct-horse-battery',
            'is_admin' => true,
        ])->assertRedirect(route('login'));

        $this->assertDatabaseHas('users', [
            'email' => 'member@example.test',
            'is_admin' => false,
        ]);
    }

    public function test_admin_can_create_a_boarding_house_listing(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $response = $this->actingAs($admin)->post(route('admin.listings.store'), [
            'name' => 'New Test Boarding House',
            'location' => 'Calauan, Laguna',
            'address' => 'Test Address, Calauan, Laguna',
            'price' => 3200,
            'room_type' => 'Shared room',
            'slots' => 3,
            'rating' => 0,
            'description' => 'A newly added test property.',
            'owner_name' => 'Test Owner',
            'owner_phone' => '09170000001',
            'owner_email' => 'test-owner@example.test',
            'amenities' => "Wi-Fi, Study area",
            'inclusions' => "Water",
            'rules' => "No smoking\nKeep the room clean",
            // Coordinates are optional when the precise property pin is not known.
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertDatabaseHas('listings', [
            'name' => 'New Test Boarding House',
            'location' => 'Calauan, Laguna',
            'lat' => null,
            'lng' => null,
        ]);
    }
}
