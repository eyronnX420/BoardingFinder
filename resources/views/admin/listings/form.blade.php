@extends('layouts.app')
@section('title', 'Edit Listing | BoardingFinder')
@section('content')
<main class="container" style="padding-top:20px">
  <a class="back" href="{{ route('admin.dashboard') }}"><i class="fa-solid fa-arrow-left"></i> Back to dashboard</a>
  <div class="panel admin-form">
    <h2>Edit boarding house</h2>
    <p class="note">Enter accurate details so visitors can compare this property with other options.</p>
    @if($errors->any())<div class="form-error" role="alert"><strong>Please check these fields:</strong><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
    <form method="POST" enctype="multipart/form-data" action="{{ route('admin.listings.update', $listing) }}">
      @csrf @method('PUT')
      <div class="form-grid">
        <div class="field span2"><label>Boarding house name *</label><input name="name" value="{{ old('name', $listing->name) }}" required></div>
        @php $currentTown = old('municipality', $listing->municipality ?: trim(str_replace(', Laguna', '', (string) $listing->location))); @endphp
        <div class="field"><label>Municipality *</label><select name="municipality" required><option value="">Choose municipality</option>@foreach($municipalities as $municipality)<option value="{{ $municipality }}" @selected($currentTown === $municipality)>{{ $municipality }}</option>@endforeach</select></div>
        <div class="field"><label>Barangay *</label><input name="barangay" value="{{ old('barangay', $listing->barangay) }}" required placeholder="Enter actual barangay"></div>
        <div class="field"><label>Room type *</label><input name="room_type" value="{{ old('room_type', $listing->room_type) }}" required placeholder="e.g. Shared (2 pax)"></div>
        <div class="field span2"><label>Full address *</label><input name="address" value="{{ old('address', $listing->address) }}" required></div>
        <div class="field"><label>Monthly price (₱) *</label><input name="price" type="number" min="0" value="{{ old('price', $listing->price) }}" required></div>
        <div class="field"><label>Available slots *</label><input name="slots" type="number" min="0" value="{{ old('slots', $listing->slots) }}" required></div>
        <div class="field"><label>Rating</label><input value="{{ number_format($listing->rating, 1) }} (from renter reviews)" disabled></div>
        <div class="field"><label>Owner name *</label><input name="owner_name" value="{{ old('owner_name', $listing->owner_name) }}" required></div>
        <div class="field"><label>Owner phone *</label><input name="owner_phone" value="{{ old('owner_phone', $listing->owner_phone) }}" required></div>
        <div class="field"><label>Owner email</label><input name="owner_email" type="email" value="{{ old('owner_email', $listing->owner_email) }}"></div>
        <div class="field"><label for="lat">Map latitude</label><input id="lat" name="lat" type="number" step="any" min="-90" max="90" value="{{ old('lat', $listing->lat) }}" placeholder="e.g. 14.1475"></div>
        <div class="field"><label for="lng">Map longitude</label><input id="lng" name="lng" type="number" step="any" min="-180" max="180" value="{{ old('lng', $listing->lng) }}" placeholder="e.g. 121.3153"></div>
        <p class="note span2">Enter both coordinates from the correct property location. Leave both blank if the exact pin is not available; the system will not guess a location.</p>
        <div class="field span2"><label>Description *</label><textarea name="description" rows="3" required>{{ old('description', $listing->description) }}</textarea></div>
        <div class="field"><label>Amenities (separate with commas)</label><textarea name="amenities" rows="3">{{ old('amenities', implode(', ', $listing->amenities ?? [])) }}</textarea></div>
        <div class="field"><label>Inclusions (separate with commas)</label><textarea name="inclusions" rows="3">{{ old('inclusions', implode(', ', $listing->inclusions ?? [])) }}</textarea></div>
        <div class="field span2"><label>House rules (one per line)</label><textarea name="rules" rows="3">{{ old('rules', implode("\n", $listing->rules ?? [])) }}</textarea></div>
        <div class="field span2"><label>Property images (the first image is the cover)</label>
          @if($listing->exists && $listing->images->count())
            <div class="previews">@foreach($listing->images as $img)
              <label class="prev"><img src="{{ $img->url }}" alt=""><span class="cover" style="background:#b42318"><input type="checkbox" name="remove_images[]" value="{{ $img->id }}"> Remove</span></label>
            @endforeach</div>
          @endif
          <input id="fFiles" name="images[]" type="file" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" multiple style="margin-top:8px">
          <div class="previews" id="previews"></div>
          <p class="note">JPG, PNG, or WEBP. Maximum 4 MB per image and up to 8 new images per save. The first saved image is used as the cover photo.</p></div>
      </div>
      <div class="modal-foot"><a class="btn btn-outline" href="{{ route('admin.dashboard') }}">Cancel</a><button class="btn" type="submit">Save Listing</button></div>
    </form>
  </div>
</main>
@endsection
@push('scripts')
<script>
document.getElementById('fFiles').addEventListener('change', e => {
  const box = document.getElementById('previews'); box.innerHTML = '';
  [...e.target.files].forEach(f => {
    const d = document.createElement('div'); d.className = 'prev';
    const i = document.createElement('img'); i.src = URL.createObjectURL(f); d.appendChild(i); box.appendChild(d);
  });
});
</script>
@endpush
