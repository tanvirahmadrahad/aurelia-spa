<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    /**
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'slug',
        'icon',
        'description',
        'display_order',
    ];

    /**
     * Get the services associated with this category.
     */
    public function services(): HasMany
    {
        return $this->hasMany(Service::class)->orderBy('is_featured', 'desc');
    }
}
