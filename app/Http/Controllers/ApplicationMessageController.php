<?php

namespace App\Http\Controllers;

use App\Models\RentalApplication;
use Illuminate\Http\Request;

class ApplicationMessageController extends Controller
{
    public function ownerIndex(Request $request)
    {
        abort_unless($request->user()->isApprovedOwner(), 403);

        $applications = RentalApplication::whereHas('listing', function ($query) use ($request) {
            $query->where('owner_user_id', $request->user()->id);
        })
            ->with(['listing', 'applicant', 'messages.sender'])
            ->withCount('messages')
            ->latest()
            ->paginate(15);

        return view('owner.messages.index', compact('applications'));
    }

    public function show(Request $request, RentalApplication $application)
    {
        $this->authorizeConversation($request, $application, allowAdmin: true);

        // Administrators only read; they must not mark messages as read for the real recipient.
        if (! $request->user()->isAdmin()) {
            $application->messages()
                ->where('sender_id', '!=', $request->user()->id)
                ->whereNull('read_at')
                ->update(['read_at' => now()]);
        }

        $application->load(['listing', 'applicant', 'messages.sender']);

        return view('messages.show', compact('application'));
    }

    public function store(Request $request, RentalApplication $application)
    {
        $this->authorizeConversation($request, $application);

        $data = $request->validate([
            'message' => ['required', 'string', 'max:3000'],
        ]);

        $application->messages()->create([
            'sender_id' => $request->user()->id,
            'message' => $data['message'],
        ]);

        return back()->with('status', 'Message sent successfully.');
    }

    private function authorizeConversation(
        Request $request,
        RentalApplication $application,
        bool $allowAdmin = false
    ): void {
        $user = $request->user();

        $isRenter = (int) $application->user_id === (int) $user->id
            && $user->role === 'renter';

        $isOwner = $user->isApprovedOwner()
            && (int) $application->listing->owner_user_id === (int) $user->id;

        abort_unless($isRenter || $isOwner || ($allowAdmin && $user->isAdmin()), 403);
    }
}
