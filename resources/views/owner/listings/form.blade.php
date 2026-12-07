@extends('layouts.app')
@section('title', ($listing->exists ? 'Edit' : 'Add').' My Property | BoardingFinder')
@section('content')
<main class="container" style="padding:28px 0"><a class="back" href="{{ route('owner.dashboard') }}"><i class="fa-solid fa-arrow-left"></i> Back to my dashboard</a>
  <div class="panel admin-form"><h2>{{ $listing->exists ? 'Edit my boarding house' : 'Add a boarding house' }}</h2><p class="note">Only list properties you own or are authorized to manage. Provide the exact map pin when available.</p>
    @if($errors->any())<div class="form-error" role="alert"><strong>Please check these fields:</strong><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
    <form method="POST" enctype="multipart/form-data" action="{{ $listing->exists ? route('owner.listings.update',$listing) : route('owner.listings.store') }}">@csrf @if($listing->exists)@method('PUT')@endif
      <div class="form-grid">
        <div class="field span2"><label>Boarding house name *</label><input name="name" value="{{ old('name',$listing->name) }}" required></div>
        <div class="field"><label>Municipality *</label><select name="municipality" required><option value="">Choose municipality</option>@foreach($municipalities as $municipality)<option value="{{ $municipality }}" @selected(old('municipality',$listing->municipality)===$municipality)>{{ $municipality }}</option>@endforeach</select></div>
        <div class="field"><label>Barangay *</label><input name="barangay" value="{{ old('barangay',$listing->barangay) }}" required placeholder="Enter actual barangay"></div>
        <div class="field span2"><label>Complete address *</label><input name="address" value="{{ old('address',$listing->address) }}" required></div>
        <div class="field"><label>Monthly rent (₱) *</label><input name="price" type="number" min="0" value="{{ old('price',$listing->price) }}" required></div>
        <div class="field"><label>Room type *</label><input name="room_type" value="{{ old('room_type',$listing->room_type) }}" required placeholder="e.g. Shared room"></div>
        <div class="field"><label>Available slots *</label><input name="slots" type="number" min="0" value="{{ old('slots',$listing->slots ?? 1) }}" required></div>
        <div class="field"><label>Map latitude</label><input name="lat" type="number" step="any" min="-90" max="90" value="{{ old('lat',$listing->lat) }}" placeholder="Exact latitude"></div>
        <div class="field"><label>Map longitude</label><input name="lng" type="number" step="any" min="-180" max="180" value="{{ old('lng',$listing->lng) }}" placeholder="Exact longitude"></div>
        <p class="note span2">Do not use the PUP campus coordinates as the property's pin. Leave both map fields blank if you do not know the exact property coordinates.</p>
        <div class="field span2"><label>Description *</label><textarea name="description" rows="3" required>{{ old('description',$listing->description) }}</textarea></div>
        <div class="field"><label>Amenities (comma separated)</label><textarea name="amenities" rows="3">{{ old('amenities',implode(', ',$listing->amenities ?? [])) }}</textarea></div>
        <div class="field"><label>Included in rent (comma separated)</label><textarea name="inclusions" rows="3">{{ old('inclusions',implode(', ',$listing->inclusions ?? [])) }}</textarea></div>
        <div class="field span2"><label>House rules (one per line)</label><textarea name="rules" rows="3">{{ old('rules',implode("\n",$listing->rules ?? [])) }}</textarea></div>
        <div class="field span2"><label>Property photos (up to 8 new photos)</label>
          @if($listing->exists && $listing->images->count())<div class="previews">@foreach($listing->images as $img)<label class="prev"><img src="{{ $img->url }}" alt=""><span class="cover"><input type="checkbox" name="remove_images[]" value="{{ $img->id }}"> Remove</span></label>@endforeach</div>@endif
          <input id="ownerFiles" name="images[]" type="file" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" multiple><p class="note">JPG, PNG, WEBP; maximum 4 MB each.</p><div class="previews" id="ownerPreviews"></div></div>
      </div><div class="modal-foot"><a class="btn btn-outline" href="{{ route('owner.dashboard') }}">Cancel</a><button class="btn" type="submit">Save property</button></div>
    </form>
  </div>
</main>
@endsection
@push('scripts')<script>document.getElementById('ownerFiles')?.addEventListener('change',e=>{const box=document.getElementById('ownerPreviews');box.innerHTML='';[...e.target.files].forEach(file=>{const div=document.createElement('div');div.className='prev';const img=document.createElement('img');img.src=URL.createObjectURL(file);div.appendChild(img);box.appendChild(div);});});</script>@endpush
