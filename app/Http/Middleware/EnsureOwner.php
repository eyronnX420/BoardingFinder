<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureOwner
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        abort_unless($user?->isOwner(), 403, 'Owners only.');

        if (! $user->isApprovedOwner()) {
            abort(403, $user->owner_status === 'rejected'
                ? 'Your owner account was not approved. Please contact the administrator.'
                : 'Your owner account is waiting for administrator approval.');
        }

        return $next($request);
    }
}
