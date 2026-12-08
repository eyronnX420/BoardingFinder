<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Listing;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
        ]);

        $query = Listing::query()->inCoverage()->with('images')->orderBy('name');

        if (! empty($filters['q'])) {
            $search = trim($filters['q']);
            $query->where(fn ($builder) => $builder
                ->where('name', 'like', "%{$search}%")
                ->orWhere('location', 'like', "%{$search}%")
                ->orWhere('address', 'like', "%{$search}%"));
        }

        return view('admin.dashboard', [
            'pendingOwners' => User::where('role', 'owner')->where('owner_status', 'pending')->orderBy('created_at')->get(),
            'archivedListings' => Listing::onlyTrashed()->orderByDesc('deleted_at')->get(),
            'listings' => $query->paginate(10)->withQueryString(),
            'totalListings' => Listing::inCoverage()->count(),
            'totalSlots' => (int) Listing::inCoverage()->sum('slots'),
            'fullListings' => Listing::inCoverage()->where('slots', 0)->count(),
            'avgPrice' => (int) round(Listing::inCoverage()->avg('price') ?? 0),
        ]);
    }
}
