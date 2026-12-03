@extends('layouts.app')
@section('title', 'Find Boarding Houses | BoardingFinder')
@push('head')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.min.css">
@endpush
@section('content')
<div class="page-head"><div class="container"><span class="section-kicker">Browse available places</span><h1>Find a boarding house</h1><p>Compare locations, monthly prices, room types, and available slots.</p></div></div>
<main class="container listing-page">
  <form class="filters" method="GET" action="{{ route('listings.index') }}">
    <div class="field filter-search"><label for="q">Search keyword</label><input id="q" name="q" type="search" value="{{ request('q') }}" placeholder="Name, town, or address"></div>
    <div class="field"><label for="location">Location</label><select id="location" name="location"><option value="">All locations</option>@foreach($locations as $loc)<option value="{{ $loc }}" @selected(request('location') === $loc)>{{ $loc }}</option>@endforeach</select></div>
    <div class="field"><label for="room_type">Room type</label><select id="room_type" name="room_type"><option value="">Any room type</option>@foreach($roomTypes as $type)<option value="{{ $type }}" @selected(request('room_type') === $type)>{{ $type }}</option>@endforeach</select></div>
    <div class="field"><label for="min">Min. monthly price</label><input id="min" name="min" type="number" min="0" value="{{ request('min') }}" placeholder="₱0"></div>
    <div class="field"><label for="max">Max. monthly price</label><input id="max" name="max" type="number" min="0" value="{{ request('max') }}" placeholder="Any"></div>
    <div class="field"><label for="slots">Available slots</label><select id="slots" name="slots"><option value="">Any</option>@foreach([1, 2, 3, 4, 5] as $n)<option value="{{ $n }}" @selected((string) request('slots') === (string) $n)>{{ $n }} or more</option>@endforeach</select></div>
    <div class="field"><label for="sort">Sort by</label><select id="sort" name="sort"><option value="recommended" @selected(request('sort', 'recommended') === 'recommended')>Recommended</option><option value="price_low" @selected(request('sort') === 'price_low')>Price: low to high</option><option value="price_high" @selected(request('sort') === 'price_high')>Price: high to low</option><option value="newest" @selected(request('sort') === 'newest')>Newest</option></select></div>
    <div class="filter-actions"><button class="btn" type="submit"><i class="fa-solid fa-filter"></i> Apply filters</button><a class="btn btn-outline" href="{{ route('listings.index') }}">Reset</a></div>
  </form>

  <div class="listing-toolbar">
    <p class="result-count"><strong>{{ $listings->total() }}</strong> boarding house{{ $listings->total() === 1 ? '' : 's' }} found</p>
    <span class="note">Prices are monthly and should be confirmed with the owner.</span>
  </div>

  @if($mapData->isNotEmpty())
    <div class="map-heading"><h2><i class="fa-solid fa-map-location-dot"></i> Explore on map</h2><span>Showing matching listing locations</span></div>
    <div id="map" class="listings-map" aria-label="Map showing boarding house locations"></div>
  @else
    <div class="map-unavailable"><i class="fa-solid fa-map-location-dot"></i><span>No map pins are available for the current results.</span></div>
  @endif

  @if($listings->isEmpty())
    <div class="empty"><i class="fa-solid fa-house-circle-xmark"></i><h3>No boarding houses found</h3><p>Try a different location or adjust your price and room filters.</p><a class="btn" href="{{ route('listings.index') }}">Clear all filters</a></div>
  @else
    <div class="grid">@foreach($listings as $l) @include('partials.card', ['l' => $l]) @endforeach</div>
    <div class="pagination-wrap">{{ $listings->onEachSide(1)->links() }}</div>
  @endif
</main>
@endsection
@push('scripts')
@if($mapData->isNotEmpty())
<script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.min.js"></script>
<script>
  const boardingPlaces = @json($mapData);
  const mapElement = document.getElementById('map');
  if (window.L && mapElement) {
    const map = L.map(mapElement, { scrollWheelZoom: false }).setView([14.17, 121.26], 10);
    L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
      maxZoom: 18,
      attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
    }).addTo(map);
    const escapeHtml = value => String(value).replace(/[&<>"']/g, char => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[char]));
    const markerBounds = [];
    boardingPlaces.forEach(place => {
      const lat = Number(place.lat);
      const lng = Number(place.lng);
      if (!Number.isFinite(lat) || !Number.isFinite(lng)) return;
      markerBounds.push([lat, lng]);
      L.marker([lat, lng]).addTo(map).bindPopup(
        `<strong>${escapeHtml(place.name)}</strong><br>${escapeHtml(place.location)}<br>₱${Number(place.price).toLocaleString('en-PH')}/month<br><a href="${place.url}">View details</a>`
      );
    });
    if (markerBounds.length) map.fitBounds(markerBounds, { padding: [32, 32], maxZoom: 13 });
  } else if (mapElement) {
    mapElement.innerHTML = '<p class="map-fallback">The interactive map could not load. Check your internet connection or open a property to view its map.</p>';
  }
</script>
@endif
@endpush
