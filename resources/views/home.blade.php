@extends('layouts.app')
@section('title', 'BoardingFinder | Find a Place to Stay')
@section('content')
<header class="hero">
  <div class="container hero-content">
    <span class="eyebrow"><i class="fa-solid fa-location-dot"></i> A simpler way to find a place to stay</span>
    <h1>Find a place that feels<br class="desktop-break"> closer to home.</h1>
    <p>Discover boarding houses near your school or workplace. Compare monthly rates, amenities, available slots, and locations in one place.</p>
    <form class="search-bar" method="GET" action="{{ route('listings.index') }}">
      <label class="sr-only" for="homeSearch">Search by name or location</label>
      <i class="fa-solid fa-magnifying-glass search-icon"></i>
      <input id="homeSearch" name="q" type="search" placeholder="Search a town, barangay, or boarding house...">
      <button class="btn" type="submit">Find a place <i class="fa-solid fa-arrow-right"></i></button>
    </form>
    <div class="hero-trust"><span><i class="fa-solid fa-check"></i> Compare prices</span><span><i class="fa-solid fa-check"></i> Check availability</span><span><i class="fa-solid fa-check"></i> View locations</span></div>
  </div>
</header>

<section class="section">
  <div class="container">
    <div class="section-head">
      <div><span class="section-kicker">Explore your options</span><h2>Featured boarding houses</h2></div>
      <a class="link-more" href="{{ route('listings.index') }}">View all listings <i class="fa-solid fa-arrow-right"></i></a>
    </div>
    @if($featured->isNotEmpty())
      <div class="grid">@foreach($featured as $l) @include('partials.card', ['l' => $l]) @endforeach</div>
    @else
      <div class="empty"><i class="fa-solid fa-house-circle-check"></i><h3>New places coming soon</h3><p>There are no featured boarding houses yet.</p></div>
    @endif
  </div>
</section>

<section class="section bg-white">
  <div class="container">
    <div class="section-head"><div><span class="section-kicker">Search by area</span><h2>Popular locations</h2></div></div>
    @if($locations->isNotEmpty())
      <div class="loc-grid">
        @foreach($locations as $loc)
          <a class="loc-card" href="{{ route('listings.index', ['location' => $loc->location]) }}">
            <span class="loc-card-icon"><i class="fa-solid fa-location-dot"></i></span>
            <h3>{{ $loc->location }}</h3>
            <span>{{ $loc->total }} boarding house{{ $loc->total === 1 ? '' : 's' }}</span>
          </a>
        @endforeach
      </div>
    @endif
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="section-head"><div><span class="section-kicker">A straightforward process</span><h2>Find your next place in three steps</h2></div></div>
    <div class="steps">
      <div class="step"><div class="step-icon"><i class="fa-solid fa-magnifying-glass"></i></div><h3>Search</h3><p>Choose a location and set a monthly budget that works for you.</p></div>
      <div class="step"><div class="step-icon"><i class="fa-solid fa-scale-balanced"></i></div><h3>Compare</h3><p>Review photos, room types, amenities, house rules, and map locations.</p></div>
      <div class="step"><div class="step-icon"><i class="fa-solid fa-phone"></i></div><h3>Contact</h3><p>Reach the boarding house owner directly to confirm details and arrange a visit.</p></div>
    </div>
  </div>
</section>
@endsection
