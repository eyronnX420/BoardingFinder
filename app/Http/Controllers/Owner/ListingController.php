<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Listing;
use App\Models\ListingImage;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ListingController extends Controller
{

    public function create()
    {
        return view('owner.listings.form', ['listing' => new Listing(['slots' => 1, 'rating' => 0]), 'municipalities' => \App\Models\Listing::MUNICIPALITIES]);
    }

    public function store(Request $request)
    {
        $data = $this->payload($request);
        $data['rating'] = 0; // new listings start unrated
        $data['owner_user_id'] = $request->user()->id;
        $data['owner_name'] = $request->user()->name;
        $data['owner_phone'] = $request->user()->phone;
        $data['owner_email'] = $request->user()->email;
        $listing = Listing::create($data);
        $this->storeImages($listing, $request);

        return redirect()->route('owner.dashboard')->with('status', 'Your boarding house listing has been added.');
    }

    public function edit(Request $request, Listing $listing)
    {
        $this->authorizeOwner($request, $listing);
        $listing->load('images');

        return view('owner.listings.form', ['listing' => $listing, 'municipalities' => \App\Models\Listing::MUNICIPALITIES]);
    }

    public function update(Request $request, Listing $listing)
    {
        $this->authorizeOwner($request, $listing);
        $data = $this->payload($request);
        $data['owner_name'] = $request->user()->name;
        $data['owner_phone'] = $request->user()->phone;
        $data['owner_email'] = $request->user()->email;
        $listing->update($data);

        $removeIds = collect($request->input('remove_images', []))->filter(fn ($id) => filter_var($id, FILTER_VALIDATE_INT) !== false)->map(fn ($id) => (int) $id)->all();
        foreach ($listing->images()->whereIn('id', $removeIds)->get() as $image) {
            $this->deleteImage($image);
        }
        $this->storeImages($listing, $request);

        return redirect()->route('owner.dashboard')->with('status', 'Your listing has been updated.');
    }

    public function destroy(Request $request, Listing $listing)
    {
        $this->authorizeOwner($request, $listing);
        $listing->archive();

        return redirect()->route('owner.dashboard')->with('status', 'Your listing was archived and is now hidden from the public. Pending applications were rejected.');
    }

    private function authorizeOwner(Request $request, Listing $listing): void
    {
        abort_unless((int) $listing->owner_user_id === (int) $request->user()->id, 403, 'You can only manage your own listings.');
    }

    private function payload(Request $request): array
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'municipality' => ['required', 'in:'.implode(',', \App\Models\Listing::MUNICIPALITIES)],
            'barangay' => ['required', 'string', 'max:255'],
            'address' => ['required', 'string', 'max:255'],
            'price' => ['required', 'integer', 'min:0'],
            'room_type' => ['required', 'string', 'max:255'],
            'slots' => ['required', 'integer', 'min:0'],
            'description' => ['required', 'string', 'max:5000'],
            'lat' => ['nullable', 'required_with:lng', 'numeric', 'between:-90,90'],
            'lng' => ['nullable', 'required_with:lat', 'numeric', 'between:-180,180'],
            'amenities' => ['nullable', 'string', 'max:2000'],
            'inclusions' => ['nullable', 'string', 'max:2000'],
            'rules' => ['nullable', 'string', 'max:3000'],
            'images' => ['nullable', 'array', 'max:8'],
            'images.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);
        $split = fn (?string $text, string $pattern) => array_values(array_filter(array_map('trim', preg_split($pattern, (string) $text) ?: [])));
        $municipality = $validated['municipality'];

        return Arr::except($validated, ['images', 'amenities', 'inclusions', 'rules', 'municipality', 'barangay', 'lat', 'lng']) + [
            'location' => $municipality.', Laguna',
            'municipality' => $municipality,
            'barangay' => $validated['barangay'],
            'lat' => $validated['lat'] ?? null,
            'lng' => $validated['lng'] ?? null,
            'amenities' => $split($validated['amenities'] ?? null, '/,/'),
            'inclusions' => $split($validated['inclusions'] ?? null, '/,/'),
            'rules' => $split($validated['rules'] ?? null, '/\r\n|\r|\n/'),
        ];
    }

    private function storeImages(Listing $listing, Request $request): void
    {
        foreach ($request->file('images', []) as $file) {
            $listing->images()->create(['path' => $file->store('listings', 'public')]);
        }
    }

    private function deleteImage(ListingImage $image): void
    {
        if (! Str::startsWith($image->path, ['http://', 'https://'])) Storage::disk('public')->delete($image->path);
        $image->delete();
    }
}
