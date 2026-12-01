<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MembershipPlan extends Model
{
    /**
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'subtitle',
        'monthly_price',
        'billing_period',
        'perks',
        'is_popular',
        'badge',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'perks' => 'array',
            'monthly_price' => 'float',
            'is_popular' => 'boolean',
        ];
    }
}
