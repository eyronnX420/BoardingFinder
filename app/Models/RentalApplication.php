<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class RentalApplication extends Model
{
    protected $fillable = [
        'listing_id',
        'user_id',
        'full_name',
        'contact_number',
        'preferred_move_in',
        'message',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'preferred_move_in' => 'date',
        ];
    }

    public function listing(): BelongsTo
    {
        return $this->belongsTo(Listing::class)->withTrashed();
    }

    public function applicant(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function messages(): HasMany
    {
        return $this->hasMany(ApplicationMessage::class, 'rental_application_id');
    }
}