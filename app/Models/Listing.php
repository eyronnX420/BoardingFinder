<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Listing extends Model
{
    protected $fillable = [
        'owner_user_id', 'name', 'location', 'municipality', 'barangay', 'address',
        'price', 'room_type', 'slots', 'rating', 'amenities', 'inclusions', 'rules',
        'description', 'owner_name', 'owner_phone', 'owner_email', 'lat', 'lng',
    ];

    protected function casts(): array
    {
        return [
            'amenities' => 'array', 'inclusions' => 'array', 'rules' => 'array',
            'price' => 'integer', 'slots' => 'integer', 'rating' => 'float',
            'lat' => 'float', 'lng' => 'float',
        ];
    }

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_user_id');
    }

    public function images(): HasMany
    {
        return $this->hasMany(ListingImage::class)->orderBy('id');
    }

    public function applications(): HasMany
    {
        return $this->hasMany(RentalApplication::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function getCoverUrlAttribute(): string
    {
        return $this->images->first()?->url ?? asset('images/placeholder.svg');
    }
}
