
@extends('layouts.app')

@section('title', $listing->name.' | BoardingFinder')

@section('content')

@php
    $user = auth()->user();

    $isAdmin = $user && $user->isAdmin();
    $isOwner = $user && $user->role === 'owner';
    $isOwnListing = $isOwner && (int) $listing->owner_user_id === (int) $user->id;

    $canContactOwner = !$isAdmin && !$isOwnListing;
    $canApply = $user && $user->role === 'renter';
@endphp

<main class="container detail-page">

    @if($isAdmin)
        <a class="back" href="{{ route('admin.dashboard') }}">
            <i class="fa-solid fa-arrow-left"></i> Back to Admin Dashboard
        </a>
    @elseif($isOwner)
        <a class="back" href="{{ route('owner.dashboard') }}">
            <i class="fa-solid fa-arrow-left"></i> Back to Owner Dashboard
        </a>
    @else
        <a class="back" href="{{ route('listings.index') }}">
            <i class="fa-solid fa-arrow-left"></i> Back to results
        </a>
    @endif

    <div class="gallery">
        <div class="gallery-main">
            <img id="mainImg" src="{{ $listing->cover_url }}" alt="Photo of {{ $listing->name }}">
        </div>

        @if($listing->images->count() > 1)
            <div class="thumbs" aria-label="Property photo gallery">
                @foreach($listing->images as $i => $img)
                    <button
                        class="thumb {{ $i === 0 ? 'active' : '' }}"
                        type="button"
                        data-src="{{ $img->url }}"
                        aria-label="Show property photo {{ $i + 1 }}"
                    >
                        <img src="{{ $img->url }}" alt="{{ $listing->name }} photo {{ $i + 1 }}" loading="lazy">
                    </button>
                @endforeach
            </div>
        @endif
    </div>

    <div class="detail-title">
        <div>
            <span class="section-kicker">Boarding house details</span>
            <h1>{{ $listing->name }}</h1>
            <div class="loc">
                <i class="fa-solid fa-location-dot"></i>
                {{ $listing->address }}
            </div>
        </div>

        <span class="rating">
    @if($listing->rating > 0)
        <i class="fa-solid fa-star"></i>
        {{ number_format($listing->rating, 1) }}
        <span class="note">({{ $listing->reviews->count() }} {{ \Illuminate\Support\Str::plural('review', $listing->reviews->count()) }})</span>
    @else
        <span class="note">No reviews yet</span>
    @endif
</span>
    </div>

    <div class="detail-grid">

        <div>

            <section class="panel">
                <h2>About this place</h2>
                <p>{{ $listing->description }}</p>
            </section>

            <section class="panel">
                <h2>Amenities</h2>

                @if(count($listing->amenities ?? []))
                    <ul class="check-list">
                        @foreach($listing->amenities as $amenity)
                            <li><i class="fa-solid fa-check"></i>{{ $amenity }}</li>
                        @endforeach
                    </ul>
                @else
                    <p class="note">No amenities have been listed yet.</p>
                @endif

                <h2 class="panel-subhead">Included in the rent</h2>

                @if(count($listing->inclusions ?? []))
                    <ul class="check-list">
                        @foreach($listing->inclusions as $item)
                            <li><i class="fa-solid fa-circle-check"></i>{{ $item }}</li>
                        @endforeach
                    </ul>
                @else
                    <p class="note">Please contact the owner to confirm what is included.</p>
                @endif
            </section>

            <section class="panel">
                <h2>House rules</h2>

                @if(count($listing->rules ?? []))
                    <ul class="check-list rules">
                        @foreach($listing->rules as $rule)
                            <li><i class="fa-solid fa-circle-info"></i>{{ $rule }}</li>
                        @endforeach
                    </ul>
                @else
                    <p class="note">No house rules have been provided yet.</p>
                @endif
            </section>

            <section class="panel">
                <h2>Ratings and reviews</h2>

                @forelse($listing->reviews as $review)
                    <div class="review">
                        <strong>{{ $review->name }}</strong>

                        <span class="stars">
                            @for($i = 1; $i <= 5; $i++)
                                <i class="fa-{{ $i <= $review->rating ? 'solid' : 'regular' }} fa-star"></i>
                            @endfor
                        </span>

                        <p>{{ $review->body }}</p>
                    </div>
                @empty
                    <p class="note">No reviews have been added for this listing.</p>
                @endforelse

                @auth
                    @if($canReview)
                        <form class="review-form" method="POST" action="{{ route('reviews.store', $listing) }}">
                            @csrf
                            <h3>{{ $myReview ? 'Update your review' : 'Write a review' }}</h3>

                            <div class="field">
                                <label for="reviewRating">Rating</label>
                                <select id="reviewRating" name="rating" required>
                                    @for($i = 5; $i >= 1; $i--)
                                        <option value="{{ $i }}" @selected((int) old('rating', $myReview->rating ?? 5) === $i)>{{ $i }} {{ $i === 1 ? 'star' : 'stars' }}</option>
                                    @endfor
                                </select>
                            </div>

                            <div class="field">
                                <label for="reviewBody">Your experience</label>
                                <textarea id="reviewBody" name="body" rows="3" maxlength="1500" required>{{ old('body', $myReview->body ?? '') }}</textarea>
                            </div>

                            <button class="btn" type="submit">{{ $myReview ? 'Update review' : 'Post review' }}</button>
                        </form>
                    @elseif(auth()->user()->role === 'renter')
                        <p class="note">You can write a review after the owner approves your application.</p>
                    @endif
                @endauth
            </section>

            <section class="panel">
                <h2>Location</h2>

                @if($listing->lat !== null && $listing->lng !== null)
                    <iframe
                        class="map"
                        loading="lazy"
                        title="Map showing {{ $listing->name }} location"
                        src="https://www.openstreetmap.org/export/embed.html?bbox={{ $listing->lng - 0.01 }},{{ $listing->lat - 0.01 }},{{ $listing->lng + 0.01 }},{{ $listing->lat + 0.01 }}&layer=mapnik&marker={{ $listing->lat }},{{ $listing->lng }}"
                    ></iframe>

                    <a
                        class="link-more map-link"
                        href="https://www.google.com/maps?q={{ $listing->lat }},{{ $listing->lng }}"
                        target="_blank"
                        rel="noopener noreferrer"
                    >
                        <i class="fa-solid fa-up-right-from-square"></i> Get directions
                    </a>
                @else
                    <div class="map-unavailable">
                        <i class="fa-solid fa-map-location-dot"></i>
                        <span>The owner has not provided a map pin for this property yet.</span>
                    </div>
                @endif

                <p class="note">Confirm the exact address with the owner before visiting.</p>
            </section>

        </div>

        <aside class="side">
            <div class="panel contact-panel">

                <div class="price">
                    ₱{{ number_format($listing->price) }}
                    <small>/ month</small>
                </div>

                <div class="info-row">
                    <span>Room type</span>
                    <strong>{{ $listing->room_type }}</strong>
                </div>

                <div class="info-row">
                    <span>Available slots</span>
                    <strong class="{{ $listing->slots === 0 ? 'text-danger' : 'text-success' }}">
                        {{ $listing->slots > 0 ? $listing->slots : 'Fully occupied' }}
                    </strong>
                </div>

                <div class="info-row">
                    <span>Area</span>
                    <strong>{{ $listing->location }}</strong>
                </div>

                @if($isOwnListing)
                    <div class="application-box">
                        <h2>Your Property</h2>
                        <p class="note">
                            This is your own boarding house listing. You can manage it through your Owner Dashboard.
                        </p>

                        <a href="{{ route('owner.dashboard') }}" class="btn contact-cta">
                            <i class="fa-solid fa-gear"></i> Manage Property
                        </a>
                    </div>

                @elseif($isAdmin)
                    <div class="application-box">
                        <h2>Administrator View</h2>
                        <p class="note">
                            You are viewing this property as an administrator.
                        </p>

                        <a href="{{ route('admin.dashboard') }}" class="btn contact-cta">
                            <i class="fa-solid fa-gauge-high"></i> Admin Dashboard
                        </a>
                    </div>

                @else

                    @if($canContactOwner)
                        <div class="contact" style="margin-top:18px">
                            <h2>Contact the owner</h2>

                            <p>
                                <i class="fa-solid fa-user"></i>
                                {{ $listing->owner_name }}
                            </p>

                            <p>
                                <i class="fa-solid fa-phone"></i>
                                <a href="tel:{{ preg_replace('/[^0-9+]/', '', $listing->owner_phone) }}">
                                    {{ $listing->owner_phone }}
                                </a>
                            </p>

                            @if($listing->owner_email)
                                <p>
                                    <i class="fa-solid fa-envelope"></i>
                                    <a href="mailto:{{ $listing->owner_email }}">
                                        {{ $listing->owner_email }}
                                    </a>
                                </p>
                            @endif
                        </div>

                        <a
                            class="btn contact-cta"
                            href="tel:{{ preg_replace('/[^0-9+]/', '', $listing->owner_phone) }}"
                        >
                            <i class="fa-solid fa-phone"></i> Contact owner
                        </a>

                        <p class="note">
                            Ask about current availability, deposits, utility bills, and viewing schedules before making a decision.
                        </p>
                    @endif

                    @if($listing->slots > 0)

                        @auth
                            @if($canApply)
                                <div class="application-box">
                                    <h2>Apply to rent</h2>

                                    <p class="note">
                                        Your application will be pending until the owner reviews it. No payment is collected here.
                                    </p>

                                    <form method="POST" action="{{ route('applications.store', $listing) }}">
                                        @csrf

                                        <div class="field">
                                            <label>Full name</label>
                                            <input
                                                name="full_name"
                                                value="{{ old('full_name', auth()->user()->name) }}"
                                                required
                                            >
                                        </div>

                                        <div class="field">
                                            <label>Contact number</label>
                                            <input
                                                name="contact_number"
                                                value="{{ old('contact_number', auth()->user()->phone) }}"
                                                required
                                            >
                                        </div>

                                        <div class="field">
                                            <label>Preferred move-in date</label>
                                            <input
                                                type="date"
                                                name="preferred_move_in"
                                                min="{{ now()->toDateString() }}"
                                                value="{{ old('preferred_move_in') }}"
                                                required
                                            >
                                        </div>

                                        <div class="field">
                                            <label>Message (optional)</label>
                                            <textarea name="message" rows="3">{{ old('message') }}</textarea>
                                        </div>

                                        <button class="btn contact-cta" type="submit">
                                            Send rental application
                                        </button>
                                    </form>
                                </div>
                            @endif
                        @else
                            <p class="note">
                                Log in with a renter account to submit a rental application.
                            </p>

                            <a class="btn contact-cta" href="{{ route('login') }}">
                                Log in to apply
                            </a>
                        @endauth

                    @endif

                @endif

            </div>
        </aside>

    </div>
</main>

@endsection

@push('scripts')
<script>
    document.querySelectorAll('.thumb').forEach(thumbnail => {
        thumbnail.addEventListener('click', () => {
            document.querySelectorAll('.thumb').forEach(item => {
                item.classList.remove('active');
            });

            thumbnail.classList.add('active');
            document.getElementById('mainImg').src = thumbnail.dataset.src;
        });
    });
</script>
@endpush
