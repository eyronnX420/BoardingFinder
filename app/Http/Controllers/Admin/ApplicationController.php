<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RentalApplication;
use Illuminate\Http\Request;

class ApplicationController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->validate([
            'status' => ['nullable', 'in:pending,approved,rejected,cancelled,vacated'],
            'q' => ['nullable', 'string', 'max:100'],
        ]);

        $query = RentalApplication::with(['listing.owner', 'applicant'])->withCount('messages')->latest();

        if (! empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (! empty($filters['q'])) {
            $search = trim($filters['q']);
            $query->where(fn ($builder) => $builder
                ->where('full_name', 'like', "%{$search}%")
                ->orWhereHas('listing', fn ($listing) => $listing->where('name', 'like', "%{$search}%")));
        }

        return view('admin.applications', [
            'applications' => $query->paginate(15)->withQueryString(),
        ]);
    }
}
