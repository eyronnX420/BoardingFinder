<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'role' => ['nullable', 'in:renter,owner,admin'],
        ]);

        $query = User::query()->orderBy('role')->orderBy('name');

        if (! empty($filters['role'])) {
            $query->where('role', $filters['role']);
        }

        if (! empty($filters['q'])) {
            $search = trim($filters['q']);
            $query->where(fn ($builder) => $builder
                ->where('name', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%"));
        }

        return view('admin.users', ['users' => $query->paginate(15)->withQueryString()]);
    }

    /** Disable or re-enable an account. Listings and history stay as they are. */
    public function toggle(User $user)
    {
        abort_if($user->isAdmin(), 403, 'Administrator accounts cannot be disabled here.');

        $user->forceFill(['disabled_at' => $user->isDisabled() ? null : now()])->save();

        return back()->with('status', $user->name.($user->isDisabled() ? ' was disabled.' : ' was enabled again.'));
    }
}
