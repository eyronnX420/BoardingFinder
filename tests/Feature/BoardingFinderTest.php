<?php

namespace Tests\Feature;

use App\Models\ApplicationMessage;
use App\Models\Listing;
use App\Models\RentalApplication;
use App\Models\User;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class BoardingFinderTest extends TestCase
{
    use RefreshDatabase;

    private function listing(array $overrides = []): Listing
    {
        return Listing::create(array_merge([
            'name' => 'Sample Boarding House',
            'location' => 'Bay, Laguna',
            'municipality' => 'Bay',
            'barangay' => 'Poblacion',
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
        $user = User::factory()->create(['role' => 'renter']);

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
            'account_type' => 'renter',
            'is_admin' => true,
            'role' => 'admin',
        ])->assertRedirect(route('listings.index'));

        $this->assertDatabaseHas('users', [
            'email' => 'member@example.test',
            'role' => 'renter',
        ]);
    }

    public function test_owner_can_create_a_boarding_house_listing(): void
    {
        $owner = User::factory()->create(['role' => 'owner', 'owner_status' => 'approved', 'phone' => '09170000001']);

        $response = $this->actingAs($owner)->post(route('owner.listings.store'), [
            'name' => 'New Test Boarding House',
            'municipality' => 'Calauan',
            'barangay' => 'Poblacion',
            'address' => 'Test Address, Calauan, Laguna',
            'price' => 3200,
            'room_type' => 'Shared room',
            'slots' => 3,
            'description' => 'A newly added test property.',
            'amenities' => 'Wi-Fi, Study area',
            'inclusions' => 'Water',
            'rules' => "No smoking\nKeep the room clean",
        ]);

        $response->assertRedirect(route('owner.dashboard'));
        $this->assertDatabaseHas('listings', [
            'name' => 'New Test Boarding House',
            'municipality' => 'Calauan',
            'owner_user_id' => $owner->id,
            'lat' => null,
            'lng' => null,
        ]);
    }

    public function test_renter_application_stays_pending_until_owner_approves_and_then_reduces_slots(): void
    {
        $owner = User::factory()->create(['role' => 'owner', 'owner_status' => 'approved', 'phone' => '09170000001']);
        $renter = User::factory()->create(['role' => 'renter']);
        $listing = $this->listing(['owner_user_id' => $owner->id, 'slots' => 2]);

        $this->actingAs($renter)->post(route('applications.store', $listing), [
            'full_name' => $renter->name,
            'contact_number' => '09170000002',
            'preferred_move_in' => now()->addDay()->toDateString(),
            'message' => 'I would like to ask about the room.',
        ])->assertRedirect();

        $application = RentalApplication::firstOrFail();
        $this->assertSame('pending', $application->status);
        $this->assertDatabaseHas('listings', ['id' => $listing->id, 'slots' => 2]);

        $this->actingAs($owner)->patch(route('owner.applications.update', $application), [
            'status' => 'approved',
        ])->assertRedirect();

        $this->assertDatabaseHas('rental_applications', ['id' => $application->id, 'status' => 'approved']);
        $this->assertDatabaseHas('listings', ['id' => $listing->id, 'slots' => 1]);
    }

    public function test_new_owner_registration_starts_pending_and_cannot_open_owner_area(): void
    {
        $this->post(route('register'), [
            'name' => 'New Owner',
            'email' => 'newowner@example.test',
            'password' => 'correct-horse-battery',
            'password_confirmation' => 'correct-horse-battery',
            'account_type' => 'owner',
            'phone' => '09170000009',
        ])->assertRedirect(route('home'));

        $owner = User::where('email', 'newowner@example.test')->firstOrFail();
        $this->assertSame('pending', $owner->owner_status);

        $this->actingAs($owner)->get(route('owner.dashboard'))->assertForbidden();
        $this->actingAs($owner)->get(route('owner.listings.create'))->assertForbidden();
    }

    public function test_admin_can_approve_a_pending_owner(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $owner = User::factory()->create(['role' => 'owner', 'owner_status' => 'pending', 'phone' => '09170000003']);

        $this->actingAs($admin)->patch(route('admin.owners.update', $owner), ['status' => 'approved'])->assertRedirect();

        $this->assertSame('approved', $owner->fresh()->owner_status);
        $this->actingAs($owner->fresh())->get(route('owner.dashboard'))->assertOk();
    }

    public function test_non_admin_cannot_approve_owners(): void
    {
        $renter = User::factory()->create(['role' => 'renter']);
        $owner = User::factory()->create(['role' => 'owner', 'owner_status' => 'pending']);

        $this->actingAs($renter)->patch(route('admin.owners.update', $owner), ['status' => 'approved'])->assertForbidden();
        $this->assertSame('pending', $owner->fresh()->owner_status);
    }

    public function test_owner_update_keeps_the_existing_rating(): void
    {
        $owner = User::factory()->create(['role' => 'owner', 'owner_status' => 'approved', 'phone' => '09170000001']);
        $listing = $this->listing(['owner_user_id' => $owner->id, 'rating' => 4.5]);

        $this->actingAs($owner)->put(route('owner.listings.update', $listing), [
            'name' => 'Renamed House',
            'municipality' => 'Bay',
            'barangay' => 'Poblacion',
            'address' => 'Sample Street, Bay, Laguna',
            'price' => 3600,
            'room_type' => 'Shared room',
            'slots' => 2,
            'description' => 'Updated description.',
        ])->assertRedirect(route('owner.dashboard'));

        $this->assertEquals(4.5, $listing->fresh()->rating);
        $this->assertSame('Renamed House', $listing->fresh()->name);
    }

    public function test_admin_edit_keeps_municipality_and_location_in_sync(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $listing = $this->listing();

        $this->actingAs($admin)->get(route('admin.listings.edit', $listing))->assertOk();

        $this->actingAs($admin)->put(route('admin.listings.update', $listing), [
            'name' => $listing->name,
            'municipality' => 'Calauan',
            'barangay' => 'Dayap',
            'address' => 'Sample Street, Calauan, Laguna',
            'price' => 3500,
            'room_type' => 'Shared room',
            'slots' => 2,
            'rating' => 4.5,
            'description' => 'Moved to Calauan.',
            'owner_name' => 'Sample Owner',
            'owner_phone' => '09170000000',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertDatabaseHas('listings', [
            'id' => $listing->id,
            'municipality' => 'Calauan',
            'barangay' => 'Dayap',
            'location' => 'Calauan, Laguna',
        ]);

        $this->actingAs($admin)->put(route('admin.listings.update', $listing), [
            'name' => $listing->name,
            'municipality' => 'Manila',
            'barangay' => 'X',
            'address' => 'Somewhere',
            'price' => 3500,
            'room_type' => 'Shared room',
            'slots' => 2,
            'description' => 'Outside coverage.',
            'owner_name' => 'Sample Owner',
            'owner_phone' => '09170000000',
        ])->assertSessionHasErrors('municipality');
    }

    public function test_only_the_renter_and_listing_owner_can_open_an_application_conversation(): void
    {
        $owner = User::factory()->create(['role' => 'owner', 'owner_status' => 'approved', 'phone' => '09170000001']);
        $otherOwner = User::factory()->create(['role' => 'owner', 'owner_status' => 'approved', 'phone' => '09170000004']);
        $renter = User::factory()->create(['role' => 'renter']);
        $stranger = User::factory()->create(['role' => 'renter']);
        $listing = $this->listing(['owner_user_id' => $owner->id]);

        $application = RentalApplication::create([
            'listing_id' => $listing->id,
            'user_id' => $renter->id,
            'full_name' => $renter->name,
            'contact_number' => '09170000002',
            'preferred_move_in' => now()->addDay()->toDateString(),
            'status' => 'pending',
        ]);

        $this->actingAs($renter)->get(route('messages.show', $application))->assertOk();
        $this->actingAs($owner)->get(route('messages.show', $application))->assertOk();
        $this->actingAs($stranger)->get(route('messages.show', $application))->assertForbidden();
        $this->actingAs($otherOwner)->get(route('messages.show', $application))->assertForbidden();
    }

    private function application(Listing $listing, User $renter, string $status = 'pending'): RentalApplication
    {
        return RentalApplication::create([
            'listing_id' => $listing->id,
            'user_id' => $renter->id,
            'full_name' => $renter->name,
            'contact_number' => '09170000002',
            'preferred_move_in' => now()->addDay()->toDateString(),
            'status' => $status,
        ]);
    }

    private function approvedOwner(): User
    {
        return User::factory()->create(['role' => 'owner', 'owner_status' => 'approved', 'phone' => '09170000001']);
    }

    // ---------- B1: reviews ----------

    public function test_renter_can_review_only_after_approval_and_rating_is_the_average(): void
    {
        $listing = $this->listing(['rating' => 0]);
        $renter = User::factory()->create(['role' => 'renter']);
        $other = User::factory()->create(['role' => 'renter']);

        $this->actingAs($renter)->post(route('reviews.store', $listing), ['rating' => 5, 'body' => 'Great place'])
            ->assertSessionHasErrors('review');
        $this->assertDatabaseCount('reviews', 0);

        $this->application($listing, $renter, 'approved');
        $this->application($listing, $other, 'approved');

        $this->actingAs($renter)->post(route('reviews.store', $listing), ['rating' => 5, 'body' => 'Great place'])->assertRedirect();
        $this->actingAs($other)->post(route('reviews.store', $listing), ['rating' => 3, 'body' => 'Okay'])->assertRedirect();
        $this->assertEquals(4.0, $listing->fresh()->rating);

        // Sending again updates the same review instead of adding another one.
        $this->actingAs($renter)->post(route('reviews.store', $listing), ['rating' => 4, 'body' => 'Still good'])->assertRedirect();
        $this->assertDatabaseCount('reviews', 2);
        $this->assertEquals(3.5, $listing->fresh()->rating);
    }

    public function test_review_rating_must_be_between_one_and_five(): void
    {
        $listing = $this->listing();
        $renter = User::factory()->create(['role' => 'renter']);
        $this->application($listing, $renter, 'approved');

        $this->actingAs($renter)->post(route('reviews.store', $listing), ['rating' => 9, 'body' => 'x'])
            ->assertSessionHasErrors('rating');
    }

    // ---------- B2: slots come back ----------

    public function test_renter_cancelling_an_approved_application_gives_the_slot_back(): void
    {
        $listing = $this->listing(['slots' => 1]);
        $renter = User::factory()->create(['role' => 'renter']);
        $application = $this->application($listing, $renter, 'approved');

        $this->actingAs($renter)->patch(route('renter.applications.cancel', $application))->assertRedirect();
        $this->assertDatabaseHas('rental_applications', ['id' => $application->id, 'status' => 'cancelled']);
        $this->assertDatabaseHas('listings', ['id' => $listing->id, 'slots' => 2]);

        // A second cancel must not add another slot.
        $this->actingAs($renter)->patch(route('renter.applications.cancel', $application))->assertRedirect();
        $this->assertDatabaseHas('listings', ['id' => $listing->id, 'slots' => 2]);
    }

    public function test_cancelling_a_pending_application_does_not_change_slots_and_other_renters_cannot_cancel(): void
    {
        $listing = $this->listing(['slots' => 2]);
        $renter = User::factory()->create(['role' => 'renter']);
        $stranger = User::factory()->create(['role' => 'renter']);
        $application = $this->application($listing, $renter);

        $this->actingAs($stranger)->patch(route('renter.applications.cancel', $application))->assertForbidden();

        $this->actingAs($renter)->patch(route('renter.applications.cancel', $application))->assertRedirect();
        $this->assertDatabaseHas('rental_applications', ['id' => $application->id, 'status' => 'cancelled']);
        $this->assertDatabaseHas('listings', ['id' => $listing->id, 'slots' => 2]);
    }

    public function test_owner_marking_a_tenant_as_vacated_gives_the_slot_back(): void
    {
        $owner = $this->approvedOwner();
        $renter = User::factory()->create(['role' => 'renter']);
        $listing = $this->listing(['owner_user_id' => $owner->id, 'slots' => 0]);
        $approved = $this->application($listing, $renter, 'approved');

        $this->actingAs($owner)->patch(route('owner.applications.update', $approved), ['status' => 'vacated'])->assertRedirect();
        $this->assertDatabaseHas('rental_applications', ['id' => $approved->id, 'status' => 'vacated']);
        $this->assertDatabaseHas('listings', ['id' => $listing->id, 'slots' => 1]);

        // A pending application cannot be marked as vacated.
        $other = User::factory()->create(['role' => 'renter']);
        $pending = $this->application($listing, $other);
        $this->actingAs($owner)->patch(route('owner.applications.update', $pending), ['status' => 'vacated'])->assertRedirect();
        $this->assertDatabaseHas('rental_applications', ['id' => $pending->id, 'status' => 'pending']);
        $this->assertDatabaseHas('listings', ['id' => $listing->id, 'slots' => 1]);
    }

    // ---------- B3: archive instead of delete ----------

    public function test_owner_delete_archives_the_listing_and_keeps_history(): void
    {
        $owner = $this->approvedOwner();
        $renter = User::factory()->create(['role' => 'renter']);
        $tenant = User::factory()->create(['role' => 'renter']);
        $listing = $this->listing(['owner_user_id' => $owner->id]);
        $pending = $this->application($listing, $renter);
        $approved = $this->application($listing, $tenant, 'approved');

        $this->actingAs($owner)->delete(route('owner.listings.destroy', $listing))->assertRedirect(route('owner.dashboard'));

        $this->assertSoftDeleted('listings', ['id' => $listing->id]);
        $this->assertDatabaseHas('rental_applications', ['id' => $pending->id, 'status' => 'rejected']);
        $this->assertDatabaseHas('rental_applications', ['id' => $approved->id, 'status' => 'approved']);

        $this->get(route('listings.show', $listing))->assertNotFound();
        $this->actingAs($tenant)->get(route('renter.applications'))->assertOk()->assertSee($listing->name);
    }

    public function test_admin_can_archive_and_restore_a_listing(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $listing = $this->listing();

        $this->actingAs($admin)->delete(route('admin.listings.destroy', $listing))->assertRedirect(route('admin.dashboard'));
        $this->assertSoftDeleted('listings', ['id' => $listing->id]);
        $this->actingAs($admin)->get(route('admin.dashboard'))->assertOk()->assertSee('Archived listings');

        $this->actingAs($admin)->patch(route('admin.listings.restore', $listing->id))->assertRedirect(route('admin.dashboard'));
        $this->assertNotSoftDeleted('listings', ['id' => $listing->id]);
        $this->get(route('listings.show', $listing))->assertOk();
    }

    // ---------- B4: one coverage rule ----------

    public function test_old_listings_without_municipality_still_work_and_outside_towns_are_blocked(): void
    {
        $renter = User::factory()->create(['role' => 'renter']);
        $legacy = $this->listing(['municipality' => null, 'location' => 'Bay, Laguna']);
        $outside = $this->listing(['name' => 'Far Away House', 'municipality' => 'Manila', 'location' => 'Manila']);

        $payload = [
            'full_name' => $renter->name,
            'contact_number' => '09170000002',
            'preferred_move_in' => now()->addDay()->toDateString(),
        ];

        $this->actingAs($renter)->get(route('listings.show', $legacy))->assertOk();
        $this->actingAs($renter)->post(route('applications.store', $legacy), $payload)->assertRedirect();
        $this->assertDatabaseHas('rental_applications', ['listing_id' => $legacy->id, 'user_id' => $renter->id]);

        $this->actingAs($renter)->post(route('applications.store', $outside), $payload)->assertNotFound();
        $this->get(route('listings.show', $outside))->assertNotFound();
    }

    // ---------- B5: friendly message when there are no slots ----------

    public function test_applying_to_a_full_property_shows_a_message_instead_of_an_error_page(): void
    {
        $listing = $this->listing(['slots' => 0]);
        $renter = User::factory()->create(['role' => 'renter']);

        $this->actingAs($renter)->post(route('applications.store', $listing), [
            'full_name' => $renter->name,
            'contact_number' => '09170000002',
            'preferred_move_in' => now()->addDay()->toDateString(),
        ])->assertSessionHasErrors('application');

        $this->assertDatabaseCount('rental_applications', 0);
    }

    // ---------- B6: auto-login and email verification ----------

    public function test_registering_logs_the_user_in_and_marks_the_email_verified_when_verification_is_off(): void
    {
        $this->post(route('register'), [
            'name' => 'Auto Login',
            'email' => 'auto@example.test',
            'password' => 'correct-horse-battery',
            'password_confirmation' => 'correct-horse-battery',
            'account_type' => 'renter',
        ])->assertRedirect(route('listings.index'));

        $this->assertAuthenticated();
        $this->assertNotNull(User::where('email', 'auto@example.test')->first()->email_verified_at);
    }

    public function test_when_verification_is_required_registration_sends_an_email(): void
    {
        config(['boardingfinder.require_email_verification' => true]);
        Notification::fake();

        $this->post(route('register'), [
            'name' => 'Needs Verify',
            'email' => 'verify@example.test',
            'password' => 'correct-horse-battery',
            'password_confirmation' => 'correct-horse-battery',
            'account_type' => 'renter',
        ])->assertRedirect(route('verification.notice'));

        $user = User::where('email', 'verify@example.test')->firstOrFail();
        $this->assertNull($user->email_verified_at);
        Notification::assertSentTo($user, VerifyEmail::class);
    }

    public function test_unverified_users_are_blocked_until_they_verify_when_required(): void
    {
        config(['boardingfinder.require_email_verification' => true]);
        $user = User::factory()->unverified()->create(['role' => 'renter']);

        $this->actingAs($user)->get(route('renter.applications'))->assertRedirect(route('verification.notice'));
        $this->actingAs($user)->get(route('verification.notice'))->assertOk();

        $url = URL::temporarySignedRoute('verification.verify', now()->addMinutes(60), [
            'id' => $user->getKey(),
            'hash' => sha1($user->getEmailForVerification()),
        ]);
        $this->actingAs($user)->get($url)->assertRedirect(route('home'));
        $this->assertTrue($user->fresh()->hasVerifiedEmail());

        $this->actingAs($user->fresh())->get(route('renter.applications'))->assertOk();
    }

    public function test_unverified_users_can_use_the_site_when_verification_is_not_required(): void
    {
        $user = User::factory()->unverified()->create(['role' => 'renter']);

        $this->actingAs($user)->get(route('renter.applications'))->assertOk();
    }

    // ---------- B7: admin tools ----------

    public function test_disabled_accounts_cannot_log_in_or_keep_using_the_site(): void
    {
        $disabled = User::factory()->create(['role' => 'renter', 'disabled_at' => now()]);

        $this->post('/login', [
            'email' => $disabled->email,
            'password' => 'password',
            'account_type' => 'renter',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();

        $this->actingAs($disabled)->get(route('renter.applications'))->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_admin_can_disable_and_enable_users_but_not_other_admins(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $otherAdmin = User::factory()->create(['role' => 'admin']);
        $renter = User::factory()->create(['role' => 'renter']);

        $this->actingAs($admin)->get(route('admin.users.index'))->assertOk()->assertSee($renter->email);

        $this->actingAs($admin)->patch(route('admin.users.toggle', $renter))->assertRedirect();
        $this->assertNotNull($renter->fresh()->disabled_at);

        $this->actingAs($admin)->patch(route('admin.users.toggle', $renter))->assertRedirect();
        $this->assertNull($renter->fresh()->disabled_at);

        $this->actingAs($admin)->patch(route('admin.users.toggle', $otherAdmin))->assertForbidden();
    }

    public function test_non_admins_cannot_open_admin_user_and_application_pages(): void
    {
        $renter = User::factory()->create(['role' => 'renter']);

        $this->actingAs($renter)->get(route('admin.users.index'))->assertForbidden();
        $this->actingAs($renter)->get(route('admin.applications.index'))->assertForbidden();
        $this->actingAs($renter)->patch(route('admin.users.toggle', $renter))->assertForbidden();
    }

    public function test_admin_can_read_conversations_but_not_send_or_mark_messages_as_read(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $owner = $this->approvedOwner();
        $renter = User::factory()->create(['role' => 'renter']);
        $listing = $this->listing(['owner_user_id' => $owner->id]);
        $application = $this->application($listing, $renter);

        $message = ApplicationMessage::create([
            'rental_application_id' => $application->id,
            'sender_id' => $renter->id,
            'message' => 'Is the room still available?',
        ]);

        $this->actingAs($admin)->get(route('admin.applications.index'))->assertOk()->assertSee($listing->name);
        $this->actingAs($admin)->get(route('messages.show', $application))->assertOk()->assertSee('Is the room still available?');
        $this->assertNull($message->fresh()->read_at);

        $this->actingAs($admin)->post(route('messages.store', $application), ['message' => 'Hello'])->assertForbidden();
        $this->assertDatabaseCount('application_messages', 1);
    }
}
