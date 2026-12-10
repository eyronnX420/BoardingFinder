@extends('layouts.app')
@section('title', 'Admin Dashboard | BoardingFinder')
@section('content')
<main class="container admin-page">
    <div class="admin-heading">
        <div>
            <span class="section-kicker">Workspace</span>
            <h1>Admin dashboard</h1>
            <p>Monitor and moderate the boarding house information shown to visitors.</p>
        </div>
    </div>

    <div class="stats">
        <div class="stat">
            <i class="fa-solid fa-house"></i>
            <div><strong>{{ number_format($totalListings) }}</strong><span>Total listings</span></div>
        </div>
        <div class="stat">
            <i class="fa-solid fa-bed"></i>
            <div><strong>{{ number_format($totalSlots) }}</strong><span>Available slots</span></div>
        </div>
        <div class="stat">
            <i class="fa-solid fa-ban"></i>
            <div><strong>{{ number_format($fullListings) }}</strong><span>Fully occupied</span></div>
        </div>
        <div class="stat">
            <i class="fa-solid fa-peso-sign"></i>
            <div><strong>₱{{ number_format($avgPrice) }}</strong><span>Average monthly price</span></div>
        </div>
    </div>

    @if($pendingOwners->isNotEmpty())
    <section class="panel" style="margin-bottom:20px">
        <h2>Owner accounts waiting for approval ({{ $pendingOwners->count() }})</h2>
        <p class="note">Owners can add listings only after you approve their account. Check the name and contact number first.</p>
        <div class="table-scroll">
            <table class="admin-table">
                <thead><tr><th>Name</th><th>Email</th><th>Phone</th><th>Registered</th><th>Actions</th></tr></thead>
                <tbody>
                    @foreach($pendingOwners as $pending)
                    <tr>
                        <td><strong>{{ $pending->name }}</strong></td>
                        <td>{{ $pending->email }}</td>
                        <td>{{ $pending->phone }}</td>
                        <td>{{ $pending->created_at?->format('M d, Y') }}</td>
                        <td class="actions">
                            <form class="inline" method="POST" action="{{ route('admin.owners.update', $pending) }}">
                                @csrf @method('PATCH')
                                <input type="hidden" name="status" value="approved">
                                <button class="btn" type="submit">Approve</button>
                            </form>
                            <form class="inline" method="POST" action="{{ route('admin.owners.update', $pending) }}" onsubmit="return confirm('Reject this owner account?')">
                                @csrf @method('PATCH')
                                <input type="hidden" name="status" value="rejected">
                                <button class="btn btn-outline" type="submit">Reject</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>
    @endif

    <section class="panel">
        <form class="admin-bar" method="GET" action="{{ route('admin.dashboard') }}">
            <div>
                <h2>Boarding house listings</h2>
                <p class="note">Review, update, or archive property information and photos. Owners submit their own listings.</p>
            </div>
            <label class="sr-only" for="adminSearch">Search listings</label>
            <input id="adminSearch" class="admin-search" name="q" type="search" value="{{ request('q') }}" placeholder="Search name, area, or address...">
            <button class="btn btn-outline" type="submit">Search</button>
        </form>

        <div class="table-scroll">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Photo</th>
                        <th>Boarding house</th>
                        <th>Location</th>
                        <th>Monthly price</th>
                        <th>Slots</th>
                        <th>Rating</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($listings as $listing)
                        <tr>
                            <td class="tcell-img">
                                <img src="{{ $listing->cover_url }}" alt="{{ $listing->name }}">
                            </td>
                            <td>
                                <strong>{{ $listing->name }}</strong>
                                <small class="table-subtext">{{ $listing->room_type }}</small>
                            </td>
                            <td>{{ $listing->location }}</td>
                            <td>₱{{ number_format($listing->price) }}</td>
                            <td>
                                @if ((int) $listing->slots === 0)
                                    <span class="badge full table-badge">Full</span>
                                @else
                                    {{ $listing->slots }} available
                                @endif
                            </td>
                            <td>
                                @if($listing->rating > 0)
    <i class="fa-solid fa-star star-icon"></i>
    {{ number_format($listing->rating, 1) }}
@else
    <span class="rating-new">No reviews yet</span>
@endif
                            </td>
                            <td class="actions">
                                <a class="icon-btn" href="{{ route('listings.show', $listing) }}" target="_blank" rel="noopener noreferrer" title="View public listing" aria-label="View {{ $listing->name }}">
                                    <i class="fa-solid fa-eye"></i>
                                </a>
                                <a class="icon-btn" href="{{ route('admin.listings.edit', $listing) }}" title="Edit listing" aria-label="Edit {{ $listing->name }}">
                                    <i class="fa-solid fa-pen"></i>
                                </a>
                                <form class="inline" method="POST" action="{{ route('admin.listings.destroy', $listing) }}" onsubmit="return confirm('Archive this listing? It will be hidden from the public and pending applications will be rejected.')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="icon-btn danger" type="submit" title="Archive listing" aria-label="Archive {{ $listing->name }}">
                                        <i class="fa-solid fa-box-archive"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="table-empty">No listings found. Add your first boarding house to get started.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination-wrap">
            {{ $listings->onEachSide(1)->links() }}
        </div>
    </section>

    @if($archivedListings->isNotEmpty())
    <section class="panel" style="margin-top:20px">
        <h2>Archived listings ({{ $archivedListings->count() }})</h2>
        <p class="note">Hidden from the public. Applications, messages, and reviews are kept.</p>
        <div class="table-scroll">
            <table class="admin-table">
                <thead><tr><th>Boarding house</th><th>Location</th><th>Archived</th><th>Action</th></tr></thead>
                <tbody>
                    @foreach($archivedListings as $archived)
                    <tr>
                        <td><strong>{{ $archived->name }}</strong></td>
                        <td>{{ $archived->municipality_name }}</td>
                        <td>{{ $archived->deleted_at?->format('M d, Y') }}</td>
                        <td class="actions">
                            <form class="inline" method="POST" action="{{ route('admin.listings.restore', $archived->id) }}">
                                @csrf @method('PATCH')
                                <button class="btn btn-small" type="submit">Restore</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>
    @endif

    <p class="admin-disclaimer">
        <i class="fa-solid fa-circle-info"></i>
        Only publish accurate property information and photos you have permission to use. Confirm availability with the owner regularly.
    </p>
</main>
@endsection
