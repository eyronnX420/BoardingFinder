<?php

namespace App\Http\Controllers;

use App\Models\Listing;
use Illuminate\Http\Request;

class ListingController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'location' => ['nullable', 'string', 'max:255'],
            'room_type' => ['nullable', 'string', 'max:255'],
            'min' => ['nullable', 'integer', 'min:0'],
            'max' => ['nullable', 'integer', 'min:0'],
            'slots' => ['nullable', 'integer', 'min:1'],
            'sort' => ['nullable', 'in:recommended,price_low,price_high,newest'],
        ]);

        if (isset($filters['min'], $filters['max']) && $filters['min'] > $filters['max']) {
            return back()->withErrors(['max' => 'Maximum price must be greater than or equal to minimum price.'])->withInput();
        }

        $query = Listing::query();

        if (! empty($filters['q'])) {
            $search = trim($filters['q']);
            $query->where(fn ($builder) => $builder
                ->where('name', 'like', "%{$search}%")
                ->orWhere('location', 'like', "%{$search}%")
                ->orWhere('address', 'like', "%{$search}%"));
        }

        if (! empty($filters['location'])) {
            $query->where('location', $filters['location']);
        }

        if (! empty($filters['room_type'])) {
            $query->where('room_type', $filters['room_type']);
        }

        if (isset($filters['min'])) {
            $query->where('price', '>=', $filters['min']);
        }

        if (isset($filters['max'])) {
            $query->where('price', '<=', $filters['max']);
        }

        if (isset($filters['slots'])) {
            $query->where('slots', '>=', $filters['slots']);
        }

        // Keep map markers for every matching listing, not only the current page.
        $mapData = (clone $query)
            ->whereNotNull('lat')
            ->whereNotNull('lng')
            ->get(['id', 'name', 'location', 'price', 'lat', 'lng'])
            ->map(fn (Listing $listing) => [
                'name' => $listing->name,
                'location' => $listing->location,
                'price' => $listing->price,
                'lat' => $listing->lat,
                'lng' => $listing->lng,
                'url' => route('listings.show', $listing),
            ])
            ->values();

        match ($filters['sort'] ?? 'recommended') {
            'price_low' => $query->orderBy('price')->orderByDesc('rating'),
            'price_high' => $query->orderByDesc('price')->orderByDesc('rating'),
            'newest' => $query->latest(),
            default => $query->orderByDesc('rating')->orderBy('price'),
        };

        return view('listings.index', [
            'listings' => $query->with('images')->paginate(9)->withQueryString(),
            'locations' => Listing::query()->select('location')->distinct()->orderBy('location')->pluck('location'),
            'roomTypes' => Listing::query()->select('room_type')->distinct()->orderBy('room_type')->pluck('room_type'),
            'mapData' => $mapData,
        ]);
    }

    public function show(Listing $listing)
    {
        $listing->load(['images', 'reviews' => fn ($query) => $query->latest()]);

        return view('listings.show', compact('listing'));
    }
}
