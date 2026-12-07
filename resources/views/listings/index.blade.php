@extends('layouts.app')
@section('title', 'Find Boarding Houses | BoardingFinder')
@push('head')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.min.css">
<style>
.pup-campus-icon{background:#7f1d1d;border:3px solid #facc15;border-radius:50% 50% 50% 0;transform:rotate(-45deg);width:34px!important;height:34px!important;display:flex;align-items:center;justify-content:center;box-shadow:0 3px 12px #1118}
.pup-campus-icon span{transform:rotate(45deg);color:#fff;font-size:17px;font-weight:800}
.pup-map-label{font-weight:800;color:#7f1d1d;background:#fff;border:1px solid #facc15;border-radius:6px;padding:3px 7px;box-shadow:0 1px 5px #0003;white-space:nowrap}
.map-legend{display:flex;gap:18px;flex-wrap:wrap;margin:8px 0 14px;color:#536071;font-size:.85rem}.map-legend span{display:inline-flex;align-items:center;gap:7px}.legend-pup{width:12px;height:12px;border-radius:50%;background:#7f1d1d;border:2px solid #facc15}
</style>
@endpush
@section('content')
<div class="page-head"><div class="container"><span class="section-kicker">Browse available places</span><h1>Find a boarding house</h1><p>Explore boarding houses in San Pablo, Calauan, Los Baños, and Bay.</p></div></div>
<main class="container listing-page">
  <form class="filters" method="GET" action="{{ route('listings.index') }}">
    <div class="field filter-search"><label for="q">Search keyword</label><input id="q" name="q" type="search" value="{{ request('q') }}" placeholder="Name, barangay, or address"></div>
    <div class="field"><label for="location">Municipality</label><select id="location" name="location" onchange="this.form.submit()"><option value="">All municipalities</option>@foreach($locations as $loc)<option value="{{ $loc }}" @selected(request('location') === $loc)>{{ $loc }}</option>@endforeach</select></div>
    <div class="field"><label for="barangay">Barangay</label><select id="barangay" name="barangay"><option value="">All barangays</option>@foreach($barangays as $brgy)<option value="{{ $brgy }}" @selected(request('barangay') === $brgy)>{{ $brgy }}</option>@endforeach</select></div>
    <div class="field"><label for="room_type">Room type</label><select id="room_type" name="room_type"><option value="">Any room type</option>@foreach($roomTypes as $type)<option value="{{ $type }}" @selected(request('room_type') === $type)>{{ $type }}</option>@endforeach</select></div>
    <div class="field"><label for="min">Min. monthly price</label><input id="min" name="min" type="number" min="0" value="{{ request('min') }}" placeholder="₱0"></div>
    <div class="field"><label for="max">Max. monthly price</label><input id="max" name="max" type="number" min="0" value="{{ request('max') }}" placeholder="Any"></div>
    <div class="field"><label for="slots">Available slots</label><select id="slots" name="slots"><option value="">Any</option>@foreach([1,2,3,4,5] as $n)<option value="{{ $n }}" @selected((string)request('slots') === (string)$n)>{{ $n }} or more</option>@endforeach</select></div>
    <div class="field"><label for="sort">Sort by</label><select id="sort" name="sort"><option value="recommended" @selected(request('sort','recommended')==='recommended')>Recommended</option><option value="price_low" @selected(request('sort')==='price_low')>Price: low to high</option><option value="price_high" @selected(request('sort')==='price_high')>Price: high to low</option><option value="newest" @selected(request('sort')==='newest')>Newest</option></select></div>
    <div class="filter-actions"><button class="btn" type="submit"><i class="fa-solid fa-filter"></i> Apply filters</button><a class="btn btn-outline" href="{{ route('listings.index') }}">Reset</a></div>
  </form>
  <div class="listing-toolbar"><p class="result-count"><strong>{{ $listings->total() }}</strong> boarding house{{ $listings->total()===1?'':'s' }} found</p><span class="note">Prices are monthly and should be confirmed with the owner.</span></div>
  <div class="map-heading"><h2><i class="fa-solid fa-map-location-dot"></i> Explore on map</h2><span>Campus reference and available listing pins</span></div>
  <div class="map-legend"><span><i class="legend-pup"></i> PUP Calauan Campus (reference point)</span><span><i class="fa-solid fa-location-dot"></i> Boarding house</span></div>
  <div id="map" class="listings-map" aria-label="Map highlighting PUP Calauan Campus and boarding house locations"></div>
  @if($listings->isEmpty())
    <div class="empty"><i class="fa-solid fa-house-circle-xmark"></i><h3>No boarding houses found</h3><p>Try a different municipality or adjust your filters.</p><a class="btn" href="{{ route('listings.index') }}">Clear all filters</a></div>
  @else
    <div class="grid">@foreach($listings as $l) @include('partials.card', ['l'=>$l]) @endforeach</div>
    <div class="pagination-wrap">{{ $listings->onEachSide(1)->links() }}</div>
  @endif
</main>
@endsection
@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.min.js"></script>
<script>
(() => {
  const places = @json($mapData);
  const element = document.getElementById('map');
  if (!window.L || !element) { if(element) element.textContent = 'Map could not load. Please check your internet connection.'; return; }
  const pup = [14.14810195, 121.3119607];
  const map = L.map(element, {scrollWheelZoom:false}).setView(pup, 12);
  L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {maxZoom:19, attribution:'&copy; OpenStreetMap contributors'}).addTo(map);
  const esc = value => String(value).replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
  const bounds = [pup];
  const pupIcon = L.divIcon({className:'',html:'<div class="pup-campus-icon"><span>P</span></div>',iconSize:[34,34],iconAnchor:[17,34]});
  L.marker(pup,{icon:pupIcon,zIndexOffset:1000}).addTo(map).bindPopup('<strong>PUP Calauan Campus</strong><br>Barangay Kanluran, Calauan, Laguna<br><em>Reference point for nearby boarding houses</em>').bindTooltip('PUP Calauan Campus',{permanent:true,direction:'right',className:'pup-map-label'});
  places.forEach(place => {
    const lat=Number(place.lat), lng=Number(place.lng);
    if(!Number.isFinite(lat)||!Number.isFinite(lng)) return;
    bounds.push([lat,lng]);
    L.marker([lat,lng]).addTo(map).bindPopup(`<strong>${esc(place.name)}</strong><br>${esc(place.location)}<br>₱${Number(place.price).toLocaleString('en-PH')}/month<br><a href="${esc(place.url)}">View details</a>`);
  });
  if(bounds.length>1) map.fitBounds(bounds,{padding:[35,35],maxZoom:14});
})();
</script>
@endpush
