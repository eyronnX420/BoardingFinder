<?php

namespace App\Http\Controllers;

use App\Models\Listing;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Builder;

class ListingController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'location' => ['nullable', 'string', 'in:San Pablo,Calauan,Los Baños,Bay'],
            'barangay' => ['nullable', 'string', 'max:255'],
            'room_type' => ['nullable', 'string', 'max:255'],
            'min' => ['nullable', 'integer', 'min:0'],
            'max' => ['nullable', 'integer', 'min:0'],
            'slots' => ['nullable', 'integer', 'min:1'],
            'sort' => ['nullable', 'in:recommended,price_low,price_high,newest'],
        ]);

        if (isset($filters['min'], $filters['max']) && $filters['min'] > $filters['max']) {
            return back()->withErrors(['max' => 'Maximum price must be greater than or equal to minimum price.'])->withInput();
        }

        $query = Listing::query()->inCoverage();

        if (! empty($filters['q'])) {
            $search = trim($filters['q']);
            $query->where(fn (Builder $builder) => $builder
                ->where('name', 'like', "%{$search}%")
                ->orWhere('municipality', 'like', "%{$search}%")
                ->orWhere('location', 'like', "%{$search}%")
                ->orWhere('barangay', 'like', "%{$search}%")
                ->orWhere('address', 'like', "%{$search}%"));
        }

        if (! empty($filters['location'])) {
            $query->inMunicipality($filters['location']);
        }
        if (! empty($filters['barangay'])) $query->where('barangay', $filters['barangay']);
        if (! empty($filters['room_type'])) $query->where('room_type', $filters['room_type']);
        if (isset($filters['min'])) $query->where('price', '>=', $filters['min']);
        if (isset($filters['max'])) $query->where('price', '<=', $filters['max']);
        if (isset($filters['slots'])) $query->where('slots', '>=', $filters['slots']);

        $mapData = (clone $query)->whereNotNull('lat')->whereNotNull('lng')
            ->get(['id', 'name', 'municipality', 'location', 'barangay', 'price', 'lat', 'lng'])
            ->map(fn (Listing $listing) => [
                'name' => $listing->name,
                'location' => trim(($listing->barangay ? $listing->barangay . ', ' : '') . $listing->municipality_name),
                'price' => $listing->price,
                'lat' => $listing->lat,
                'lng' => $listing->lng,
                'url' => route('listings.show', $listing),
            ])->values();

        match ($filters['sort'] ?? 'recommended') {
            'price_low' => $query->orderBy('price')->orderByDesc('rating'),
            'price_high' => $query->orderByDesc('price')->orderByDesc('rating'),
            'newest' => $query->latest(),
            default => $query->orderByDesc('rating')->orderBy('price'),
        };

        $barangayQuery = Listing::query()->inCoverage();
        if (! empty($filters['location'])) $barangayQuery->inMunicipality($filters['location']);

        return view('listings.index', [
            'listings' => $query->with('images')->paginate(9)->withQueryString(),
            'locations' => Listing::MUNICIPALITIES,
            'barangays' => $barangayQuery->whereNotNull('barangay')->where('barangay', '!=', '')
                ->select('barangay')->distinct()->orderBy('barangay')->pluck('barangay'),
            'roomTypes' => Listing::query()->inCoverage()
                ->select('room_type')->distinct()->orderBy('room_type')->pluck('room_type'),
            'mapData' => $mapData,
        ]);
    }

    public function show(Listing $listing)
    {
        abort_unless($listing->isInCoverage(), 404);

        $listing->load(['images', 'reviews' => fn ($query) => $query->latest()]);

        // Only renters whose application was approved can review (see ReviewController).
        $user = auth()->user();
        $canReview = $user && $user->role === 'renter'
            && $listing->applications()->where('user_id', $user->id)->whereIn('status', ['approved', 'vacated'])->exists();
        $myReview = $canReview ? $listing->reviews->firstWhere('user_id', $user->id) : null;

        return view('listings.show', compact('listing', 'canReview', 'myReview'));
    }
}
