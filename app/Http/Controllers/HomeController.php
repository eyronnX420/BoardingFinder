<?php

namespace App\Http\Controllers;

use App\Models\Listing;

class HomeController extends Controller
{
    public function index()
    {
        $locations = collect(Listing::MUNICIPALITIES)->map(fn ($municipality) => (object) [
            'municipality' => $municipality,
            'total' => Listing::inMunicipality($municipality)->count(),
        ]);

        $featured = Listing::with('images')
            ->inCoverage()
            ->where('slots', '>', 0)
            ->orderByDesc('rating')
            ->take(3)
            ->get();

        return view('home', ['featured' => $featured, 'locations' => $locations]);
    }
}
