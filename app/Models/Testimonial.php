<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Testimonial extends Model
{
    /**
     * @var list<string>
     */
    protected $fillable = [
        'client_name',
        'client_city',
        'treatment_name',
        'rating',
        'review_text',
        'avatar_url',
        'date_label',
        'is_featured',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'rating' => 'integer',
            'is_featured' => 'boolean',
        ];
    }

    /**
     * Alias accessor for comment.
     */
    public function getCommentAttribute(): ?string
    {
        return $this->review_text;
    }

    /**
     * Alias accessor for treatment_received.
     */
    public function getTreatmentReceivedAttribute(): ?string
    {
        return $this->treatment_name;
    }
}
