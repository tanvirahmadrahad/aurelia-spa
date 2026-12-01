<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GalleryItem extends Model
{
    /**
     * @var list<string>
     */
    protected $fillable = [
        'title',
        'category_slug',
        'image_url',
        'caption',
        'display_order',
        'is_active',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'display_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Get human readable category label.
     */
    public function getCategoryLabelAttribute(): string
    {
        return match ($this->category_slug) {
            'hair' => 'Hair & Rebonding',
            'makeup' => 'Make-up & Glamour',
            'skin' => 'Facial & Skincare',
            'nails-spa' => 'Nails & Spa',
            'sanctuary' => 'Sanctuary Spaces',
            default => 'Portfolio Artwork',
        };
    }
}
