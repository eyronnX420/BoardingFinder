<?php

namespace App\Http\Controllers;

use App\Models\Listing;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReviewController extends Controller
{
    public function store(Request $request, Listing $listing)
    {
        $user = $request->user();

        abort_unless($user->role === 'renter', 403, 'Only renter accounts can write reviews.');
        abort_unless($listing->isInCoverage(), 404);

        $hasStayed = $listing->applications()
            ->where('user_id', $user->id)
            ->whereIn('status', ['approved', 'vacated'])
            ->exists();

        if (! $hasStayed) {
            return back()->withErrors(['review' => 'You can review a boarding house only after the owner approved your application.']);
        }

        $data = $request->validate([
            'rating' => ['required', 'integer', 'between:1,5'],
            'body' => ['required', 'string', 'max:1500'],
        ]);

        // One review per renter per listing: sending again updates the same review.
        DB::transaction(function () use ($listing, $user, $data) {
            Review::updateOrCreate(
                ['listing_id' => $listing->id, 'user_id' => $user->id],
                ['name' => $user->name, 'rating' => $data['rating'], 'body' => $data['body']]
            );

            $listing->recalculateRating();
        });

        return redirect()->route('listings.show', $listing)->with('status', 'Thank you! Your review was saved.');
    }
}
