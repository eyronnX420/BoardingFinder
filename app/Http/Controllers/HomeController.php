<?php

namespace App\Http\Controllers;

use App\Models\Listing;

class HomeController extends Controller
{
    private array $municipalities = ['San Pablo', 'Calauan', 'Los Baños', 'Bay'];

    public function index()
    {
        $locations = collect($this->municipalities)->map(function ($municipality) {
            $legacy = $municipality . ', Laguna';
            $total = Listing::query()->where(function ($query) use ($municipality, $legacy) {
                $query->where('municipality', $municipality)
                    ->orWhere('municipality', $legacy)
                    ->orWhere('location', $legacy);
            })->count();

            return (object) ['municipality' => $municipality, 'total' => $total];
        });

        $featured = Listing::with('images')->where(function ($query) {
            foreach ($this->municipalities as $municipality) {
                $legacy = $municipality . ', Laguna';
                $query->orWhere(function ($area) use ($municipality, $legacy) {
                    $area->where('municipality', $municipality)
                        ->orWhere('municipality', $legacy)
                        ->orWhere('location', $legacy);
                });
            }
        })->where('slots', '>', 0)->orderByDesc('rating')->take(3)->get();

        return view('home', ['featured' => $featured, 'locations' => $locations]);
    }
}
