<?php

namespace App\Http\Controllers;

use App\Models\Listing;

class HomeController extends Controller
{
    public function index()
    {
        return view('home', [
            'featured' => Listing::with('images')
                ->where('slots', '>', 0)
                ->orderByDesc('rating')
                ->take(3)
                ->get(),
            'locations' => Listing::query()
                ->selectRaw('location, count(*) as total')
                ->groupBy('location')
                ->orderBy('location')
                ->get(),
        ]);
    }
}
