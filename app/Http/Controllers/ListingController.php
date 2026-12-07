<?php

namespace App\Http\Controllers;

use App\Models\Listing;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Builder;

class ListingController extends Controller
{
    private array $municipalities = ['San Pablo', 'Calauan', 'Los Baños', 'Bay'];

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

        $query = Listing::query();
        $this->applyCoverage($query);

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
            $this->applyMunicipality($query, $filters['location']);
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
                'location' => trim(($listing->barangay ? $listing->barangay . ', ' : '') . $this->displayMunicipality($listing)),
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

        $barangayQuery = Listing::query();
        $this->applyCoverage($barangayQuery);
        if (! empty($filters['location'])) $this->applyMunicipality($barangayQuery, $filters['location']);

        return view('listings.index', [
            'listings' => $query->with('images')->paginate(9)->withQueryString(),
            'locations' => $this->municipalities,
            'barangays' => $barangayQuery->whereNotNull('barangay')->where('barangay', '!=', '')
                ->select('barangay')->distinct()->orderBy('barangay')->pluck('barangay'),
            'roomTypes' => Listing::query()->whereIn('municipality', $this->municipalities)
                ->orWhereIn('municipality', array_map(fn ($town) => $town . ', Laguna', $this->municipalities))
                ->select('room_type')->distinct()->orderBy('room_type')->pluck('room_type'),
            'mapData' => $mapData,
        ]);
    }

    private function applyCoverage(Builder $query): void
    {
        $legacyNames = array_map(fn ($town) => $town . ', Laguna', $this->municipalities);
        $query->where(function (Builder $scope) use ($legacyNames) {
            $scope->whereIn('municipality', $this->municipalities)
                ->orWhereIn('municipality', $legacyNames)
                ->orWhereIn('location', $legacyNames);
        });
    }

    private function applyMunicipality(Builder $query, string $municipality): void
    {
        $legacy = $municipality . ', Laguna';
        $query->where(function (Builder $scope) use ($municipality, $legacy) {
            $scope->where('municipality', $municipality)
                ->orWhere('municipality', $legacy)
                ->orWhere('location', $legacy);
        });
    }

    private function displayMunicipality(Listing $listing): string
    {
        $value = $listing->municipality ?: $listing->location;
        return trim(str_replace(', Laguna', '', $value));
    }

    public function show(Listing $listing)
    {
        $allowed = $this->municipalities;
        $municipality = trim(str_replace(', Laguna', '', $listing->municipality ?: $listing->location));
        abort_unless(in_array($municipality, $allowed, true), 404);
        $listing->load(['images', 'reviews' => fn ($query) => $query->latest()]);
        return view('listings.show', compact('listing'));
    }
}
