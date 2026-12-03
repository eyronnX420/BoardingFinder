<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class ListingImage extends Model
{
    protected $fillable = ['listing_id', 'path'];

    /** Seeded photos may be remote URLs; uploaded photos are stored on the public disk. */
    public function getUrlAttribute(): string
    {
        return Str::startsWith($this->path, ['http://', 'https://'])
            ? $this->path
            : asset('storage/'.$this->path);
    }
}
