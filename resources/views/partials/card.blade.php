<a class="card" href="{{ route('listings.show', $l) }}">
  <div class="card-img">
    <img src="{{ $l->cover_url }}" alt="Photo of {{ $l->name }}" loading="lazy">
    <span class="badge {{ $l->slots === 0 ? 'full' : '' }}">{{ $l->slots === 0 ? 'Fully occupied' : $l->slots.' slot'.($l->slots > 1 ? 's' : '').' available' }}</span>
  </div>
  <div class="card-body">
    <div class="card-top"><h3>{{ $l->name }}</h3>@if($l->rating > 0)<span class="rating"><i class="fa-solid fa-star"></i> {{ number_format($l->rating, 1) }}</span>@else<span class="rating rating-new">New</span>@endif</div>
    <div class="loc"><i class="fa-solid fa-location-dot"></i>{{ $l->location }}</div>
    <p class="card-room"><i class="fa-solid fa-bed"></i> {{ $l->room_type }}</p>
    <div class="tags">@foreach(array_slice($l->amenities ?? [], 0, 3) as $a)<span class="tag">{{ $a }}</span>@endforeach</div>
    <div class="card-foot"><span class="price">₱{{ number_format($l->price) }}<small> / month</small></span><span class="btn">View details</span></div>
  </div>
</a>
