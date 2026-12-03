<?php

namespace App\Http\Controllers\Admin;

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
        return view('admin.listings.form', ['listing' => new Listing(['rating' => 0, 'slots' => 1])]);
    }

    public function store(Request $request)
    {
        $listing = Listing::create($this->payload($request));
        $this->storeImages($listing, $request);

        return redirect()->route('admin.dashboard')->with('status', 'Boarding house listing added successfully.');
    }

    public function edit(Listing $listing)
    {
        $listing->load('images');

        return view('admin.listings.form', compact('listing'));
    }

    public function update(Request $request, Listing $listing)
    {
        $listing->update($this->payload($request));

        $removeIds = collect($request->input('remove_images', []))
            ->filter(fn ($id) => filter_var($id, FILTER_VALIDATE_INT) !== false)
            ->map(fn ($id) => (int) $id)
            ->all();

        $imagesToRemove = $listing->images()->whereIn('id', $removeIds)->get();
        foreach ($imagesToRemove as $image) {
            $this->deleteImage($image);
        }

        $this->storeImages($listing, $request);

        return redirect()->route('admin.dashboard')->with('status', 'Boarding house listing updated successfully.');
    }

    public function destroy(Listing $listing)
    {
        foreach ($listing->images as $image) {
            $this->deleteImage($image);
        }

        $listing->reviews()->delete();
        $listing->delete();

        return redirect()->route('admin.dashboard')->with('status', 'Boarding house listing deleted.');
    }

    private function payload(Request $request): array
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'location' => ['required', 'string', 'max:255'],
            'address' => ['required', 'string', 'max:255'],
            'price' => ['required', 'integer', 'min:0'],
            'room_type' => ['required', 'string', 'max:255'],
            'slots' => ['required', 'integer', 'min:0'],
            'rating' => ['nullable', 'numeric', 'min:0', 'max:5'],
            'description' => ['required', 'string', 'max:5000'],
            'owner_name' => ['required', 'string', 'max:255'],
            'owner_phone' => ['required', 'string', 'max:50'],
            'owner_email' => ['nullable', 'email', 'max:255'],
            'lat' => ['nullable', 'required_with:lng', 'numeric', 'between:-90,90'],
            'lng' => ['nullable', 'required_with:lat', 'numeric', 'between:-180,180'],
            'amenities' => ['nullable', 'string', 'max:2000'],
            'inclusions' => ['nullable', 'string', 'max:2000'],
            'rules' => ['nullable', 'string', 'max:3000'],
            'images' => ['nullable', 'array', 'max:8'],
            'images.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);

        $split = fn (?string $text, string $pattern) => array_values(array_filter(
            array_map('trim', preg_split($pattern, (string) $text) ?: [])
        ));

        return Arr::except($validated, ['images', 'amenities', 'inclusions', 'rules', 'rating', 'lat', 'lng']) + [
            'rating' => $validated['rating'] ?? 0,
            // Coordinates stay empty until the admin enters the correct property pin.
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
            $path = $file->store('listings', 'public');
            $listing->images()->create(['path' => $path]);
        }
    }

    private function deleteImage(ListingImage $image): void
    {
        if (! Str::startsWith($image->path, ['http://', 'https://'])) {
            Storage::disk('public')->delete($image->path);
        }

        $image->delete();
    }
}
