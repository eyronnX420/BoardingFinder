<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class OwnerApprovalController extends Controller
{
    public function update(Request $request, User $user)
    {
        abort_unless($user->isOwner(), 404);

        $data = $request->validate(['status' => ['required', 'in:approved,rejected']]);

        // owner_status is not mass-assignable on purpose, so set it explicitly.
        $user->forceFill(['owner_status' => $data['status']])->save();

        return back()->with('status', $user->name.' was '.$data['status'].' as a boarding house owner.');
    }
}
