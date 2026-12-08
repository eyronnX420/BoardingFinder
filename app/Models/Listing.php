<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Listing extends Model
{
    use SoftDeletes;

    /** Towns covered by the directory. */
    public const MUNICIPALITIES = ['San Pablo', 'Calauan', 'Los Baños', 'Bay'];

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

    /** Listings inside the covered towns (also matches old "Town, Laguna" values). */
    public function scopeInCoverage(Builder $query): void
    {
        $legacy = array_map(fn ($town) => $town.', Laguna', self::MUNICIPALITIES);

        $query->where(function (Builder $scope) use ($legacy) {
            $scope->whereIn('municipality', self::MUNICIPALITIES)
                ->orWhereIn('municipality', $legacy)
                ->orWhereIn('location', $legacy);
        });
    }

    public function scopeInMunicipality(Builder $query, string $municipality): void
    {
        $legacy = $municipality.', Laguna';

        $query->where(function (Builder $scope) use ($municipality, $legacy) {
            $scope->where('municipality', $municipality)
                ->orWhere('municipality', $legacy)
                ->orWhere('location', $legacy);
        });
    }

    /** Town name without the ", Laguna" suffix, falling back to the old location field. */
    public function getMunicipalityNameAttribute(): string
    {
        return trim(str_replace(', Laguna', '', (string) ($this->municipality ?: $this->location)));
    }

    public function isInCoverage(): bool
    {
        return in_array($this->municipality_name, self::MUNICIPALITIES, true);
    }

    /** Rating is the average of all reviews (0 when there are none). */
    public function recalculateRating(): void
    {
        $average = $this->reviews()->avg('rating');

        $this->forceFill(['rating' => $average ? round((float) $average, 1) : 0])->save();
    }

    /** Hide the listing but keep its applications, messages, reviews and photos. */
    public function archive(): void
    {
        DB::transaction(function () {
            $this->applications()->where('status', 'pending')->update(['status' => 'rejected']);
            $this->delete();
        });
    }

    public function getCoverUrlAttribute(): string
    {
        return $this->images->first()?->url ?? asset('images/placeholder.svg');
    }
}
