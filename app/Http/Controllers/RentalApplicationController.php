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
        abort_unless(in_array($listing->municipality, ['San Pablo', 'Calauan', 'Los Baños', 'Bay'], true), 404);
        abort_if($listing->slots < 1, 422, 'This property currently has no available slots.');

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

    public function updateStatus(Request $request, RentalApplication $application)
    {
        abort_unless($request->user()->role === 'owner', 403);
        abort_unless((int) $application->listing->owner_user_id === (int) $request->user()->id, 403);

        $data = $request->validate(['status' => ['required', 'in:approved,rejected']]);

        DB::transaction(function () use ($application, $data) {
            $locked = RentalApplication::whereKey($application->id)->lockForUpdate()->firstOrFail();
            if ($locked->status !== 'pending') return;

            if ($data['status'] === 'approved') {
                $listing = Listing::whereKey($locked->listing_id)->lockForUpdate()->firstOrFail();
                if ($listing->slots < 1) {
                    $locked->status = 'rejected';
                    $locked->save();
                    return;
                }
                $listing->decrement('slots');
            }

            $locked->status = $data['status'];
            $locked->save();
        });

        return back()->with('status', 'Application status updated.');
    }
}
