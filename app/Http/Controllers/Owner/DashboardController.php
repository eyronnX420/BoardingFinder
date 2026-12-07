<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $query = $request->user()->listings()->with(['images', 'applications.applicant'])->latest();

        return view('owner.dashboard', [
            'listings' => $query->paginate(10)->withQueryString(),
            'totalListings' => $request->user()->listings()->count(),
            'availableSlots' => (int) $request->user()->listings()->sum('slots'),
            'applications' => \App\Models\RentalApplication::whereHas('listing', fn ($q) => $q->where('owner_user_id', $request->user()->id))->with(['listing', 'applicant'])->latest()->take(20)->get(),
        ]);
    }
}
