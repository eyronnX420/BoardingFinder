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

    <section class="panel">
        <form class="admin-bar" method="GET" action="{{ route('admin.dashboard') }}">
            <div>
                <h2>Boarding house listings</h2>
                <p class="note">Review, update, or remove property information and photos. Owners submit their own listings.</p>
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
                                <i class="fa-solid fa-star star-icon"></i>
                                {{ number_format($listing->rating, 1) }}
                            </td>
                            <td class="actions">
                                <a class="icon-btn" href="{{ route('listings.show', $listing) }}" target="_blank" rel="noopener noreferrer" title="View public listing" aria-label="View {{ $listing->name }}">
                                    <i class="fa-solid fa-eye"></i>
                                </a>
                                <a class="icon-btn" href="{{ route('admin.listings.edit', $listing) }}" title="Edit listing" aria-label="Edit {{ $listing->name }}">
                                    <i class="fa-solid fa-pen"></i>
                                </a>
                                <form class="inline" method="POST" action="{{ route('admin.listings.destroy', $listing) }}" onsubmit="return confirm('Delete this boarding house listing? This cannot be undone.')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="icon-btn danger" type="submit" title="Delete listing" aria-label="Delete {{ $listing->name }}">
                                        <i class="fa-solid fa-trash"></i>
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

    <p class="admin-disclaimer">
        <i class="fa-solid fa-circle-info"></i>
        Only publish accurate property information and photos you have permission to use. Confirm availability with the owner regularly.
    </p>
</main>
@endsection
