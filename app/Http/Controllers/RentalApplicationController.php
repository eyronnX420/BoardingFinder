<?php

namespace App\Http\Controllers;

use App\Models\Listing;
use App\Models\RentalApplication;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RentalApplicationController extends Controller
{
    public function store(Request $request, Listing $listing)
    {
        abort_unless($request->user()->role === 'renter', 403, 'Only renter accounts can apply.');
        abort_unless($listing->isInCoverage(), 404);

        if ($listing->slots < 1) {
            return back()->withErrors(['application' => 'Sorry, this property has no available slots right now.']);
        }

        $data = $request->validate([
            'full_name' => ['required', 'string', 'max:255'],
            'contact_number' => ['required', 'string', 'max:50'],
            'preferred_move_in' => ['required', 'date', 'after_or_equal:today'],
            'message' => ['nullable', 'string', 'max:1500'],
        ]);

        $alreadyApplied = RentalApplication::where('listing_id', $listing->id)
            ->where('user_id', $request->user()->id)
            ->whereIn('status', ['pending', 'approved'])->exists();
        if ($alreadyApplied) {
            return back()->withErrors(['application' => 'You already have a pending or approved application for this property.']);
        }

        RentalApplication::create($data + [
            'listing_id' => $listing->id,
            'user_id' => $request->user()->id,
            'status' => 'pending',
        ]);

        return back()->with('status', 'Your application was sent. The owner will review it.');
    }

    public function mine(Request $request)
    {
        $applications = $request->user()->rentalApplications()->with('listing.images')->latest()->paginate(10);
        return view('renter.applications', compact('applications'));
    }

    /** Renter withdraws a pending application or leaves an approved one; an approved slot is given back. */
    public function cancel(Request $request, RentalApplication $application)
    {
        abort_unless($request->user()->role === 'renter', 403);
        abort_unless((int) $application->user_id === (int) $request->user()->id, 403);

        $cancelled = false;

        DB::transaction(function () use ($application, &$cancelled) {
            $locked = RentalApplication::whereKey($application->id)->lockForUpdate()->firstOrFail();

            if (! in_array($locked->status, ['pending', 'approved'], true)) {
                return;
            }

            if ($locked->status === 'approved') {
                Listing::withTrashed()->whereKey($locked->listing_id)->lockForUpdate()->firstOrFail()->increment('slots');
            }

            $locked->status = 'cancelled';
            $locked->save();
            $cancelled = true;
        });

        return back()->with('status', $cancelled
            ? 'Your application was cancelled.'
            : 'This application can no longer be cancelled.');
    }

    public function updateStatus(Request $request, RentalApplication $application)
    {
        abort_unless($request->user()->isApprovedOwner(), 403);
        abort_unless((int) $application->listing->owner_user_id === (int) $request->user()->id, 403);

        $data = $request->validate(['status' => ['required', 'in:approved,rejected,vacated']]);

        $message = 'Application status updated.';

        DB::transaction(function () use ($application, $data, &$message) {
            $locked = RentalApplication::whereKey($application->id)->lockForUpdate()->firstOrFail();

            // Tenant moved out: the slot becomes available again.
            if ($data['status'] === 'vacated') {
                if ($locked->status !== 'approved') {
                    $message = 'Only approved applications can be marked as vacated.';
                    return;
                }

                Listing::withTrashed()->whereKey($locked->listing_id)->lockForUpdate()->firstOrFail()->increment('slots');
                $locked->status = 'vacated';
                $locked->save();
                $message = 'Marked as vacated. One slot is available again.';
                return;
            }

            if ($locked->status !== 'pending') {
                $message = 'This application was already handled.';
                return;
            }

            if ($data['status'] === 'approved') {
                $listing = Listing::withTrashed()->whereKey($locked->listing_id)->lockForUpdate()->firstOrFail();
                if ($listing->slots < 1) {
                    $locked->status = 'rejected';
                    $locked->save();
                    $message = 'No slots left, so the application was rejected.';
                    return;
                }
                $listing->decrement('slots');
            }

            $locked->status = $data['status'];
            $locked->save();
        });

        return back()->with('status', $message);
    }
}
