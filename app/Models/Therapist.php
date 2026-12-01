<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Therapist extends Model
{
    /**
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'title',
        'bio',
        'photo_url',
        'experience_years',
        'rating',
        'reviews_count',
        'specialties',
        'is_available',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'specialties' => 'array',
            'rating' => 'float',
            'experience_years' => 'integer',
            'reviews_count' => 'integer',
            'is_available' => 'boolean',
        ];
    }

    /**
     * Get bookings handled by this therapist.
     */
    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }
}
