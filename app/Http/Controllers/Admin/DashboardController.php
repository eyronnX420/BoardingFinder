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

        $query = Listing::query()->with('images')->orderBy('name');

        if (! empty($filters['q'])) {
            $search = trim($filters['q']);
            $query->where(fn ($builder) => $builder
                ->where('name', 'like', "%{$search}%")
                ->orWhere('location', 'like', "%{$search}%")
                ->orWhere('address', 'like', "%{$search}%"));
        }

        return view('admin.dashboard', [
            'listings' => $query->paginate(10)->withQueryString(),
            'totalListings' => Listing::count(),
            'totalSlots' => (int) Listing::sum('slots'),
            'fullListings' => Listing::where('slots', 0)->count(),
            'avgPrice' => (int) round(Listing::avg('price') ?? 0),
        ]);
    }
}
