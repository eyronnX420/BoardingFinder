<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Listing extends Model
{
    protected $fillable = [
        'name',
        'location',
        'address',
        'price',
        'room_type',
        'slots',
        'rating',
        'amenities',
        'inclusions',
        'rules',
        'description',
        'owner_name',
        'owner_phone',
        'owner_email',
        'lat',
        'lng',
    ];

    protected function casts(): array
    {
        return [
            'amenities' => 'array',
            'inclusions' => 'array',
            'rules' => 'array',
            'price' => 'integer',
            'slots' => 'integer',
            'rating' => 'float',
            'lat' => 'float',
            'lng' => 'float',
        ];
    }

    public function images(): HasMany
    {
        return $this->hasMany(ListingImage::class)->orderBy('id');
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
