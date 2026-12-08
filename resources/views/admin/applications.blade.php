@extends('layouts.app')
@section('title', 'Applications | BoardingFinder')
@section('content')
<main class="container admin-page">
    <div class="admin-heading">
        <div>
            <span class="section-kicker">Workspace</span>
            <h1>Rental applications</h1>
            <p>Monitor every application and open the conversation (read-only) when a dispute needs review.</p>
        </div>
    </div>

    <section class="panel">
        <form class="admin-bar" method="GET" action="{{ route('admin.applications.index') }}">
            <div><h2>All applications</h2></div>
            <label class="sr-only" for="appSearch">Search</label>
            <input id="appSearch" class="admin-search" name="q" type="search" value="{{ request('q') }}" placeholder="Search renter or property...">
            <select name="status" aria-label="Status">
                <option value="">All statuses</option>
                @foreach(['pending','approved','rejected','cancelled','vacated'] as $status)
                    <option value="{{ $status }}" @selected(request('status') === $status)>{{ ucfirst($status) }}</option>
                @endforeach
            </select>
            <button class="btn btn-outline" type="submit">Filter</button>
        </form>

        <div class="table-scroll">
            <table class="admin-table">
                <thead>
                    <tr><th>Renter</th><th>Property</th><th>Owner</th><th>Move-in</th><th>Status</th><th>Submitted</th><th>Messages</th></tr>
                </thead>
                <tbody>
                    @forelse($applications as $application)
                        <tr>
                            <td><strong>{{ $application->full_name }}</strong><small class="table-subtext">{{ $application->applicant->email ?? '' }}</small></td>
                            <td>{{ $application->listing->name }}@if($application->listing->trashed()) <small class="table-subtext">(archived)</small>@endif</td>
                            <td>{{ $application->listing->owner->name ?? $application->listing->owner_name }}</td>
                            <td>{{ $application->preferred_move_in->format('M d, Y') }}</td>
                            <td><span class="application-status {{ $application->status }}">{{ ucfirst($application->status) }}</span></td>
                            <td>{{ $application->created_at->format('M d, Y') }}</td>
                            <td>
                                <a class="btn btn-small btn-outline" href="{{ route('messages.show', $application) }}">
                                    <i class="fa-solid fa-comments"></i> View ({{ $application->messages_count }})
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="table-empty">No applications found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination-wrap">{{ $applications->onEachSide(1)->links() }}</div>
    </section>
</main>
@endsection
