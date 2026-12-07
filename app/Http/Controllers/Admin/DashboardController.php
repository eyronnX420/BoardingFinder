<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Listing;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
        ]);

        $areas = ['San Pablo', 'Calauan', 'Los Baños', 'Bay'];
        $query = Listing::query()->whereIn('municipality', $areas)->with('images')->orderBy('name');

        if (! empty($filters['q'])) {
            $search = trim($filters['q']);
            $query->where(fn ($builder) => $builder
                ->where('name', 'like', "%{$search}%")
                ->orWhere('location', 'like', "%{$search}%")
                ->orWhere('address', 'like', "%{$search}%"));
        }

        return view('admin.dashboard', [
            'listings' => $query->paginate(10)->withQueryString(),
            'totalListings' => Listing::whereIn('municipality', $areas)->count(),
            'totalSlots' => (int) Listing::whereIn('municipality', $areas)->sum('slots'),
            'fullListings' => Listing::whereIn('municipality', $areas)->where('slots', 0)->count(),
            'avgPrice' => (int) round(Listing::whereIn('municipality', $areas)->avg('price') ?? 0),
        ]);
    }
}
