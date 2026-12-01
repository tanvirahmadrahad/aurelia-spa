<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Coupon extends Model
{
    /**
     * @var list<string>
     */
    protected $fillable = [
        'code',
        'discount_type',
        'discount_value',
        'max_discount_amount',
        'min_spend',
        'starts_at',
        'expires_at',
        'usage_limit',
        'usage_limit_per_user',
        'times_used',
        'first_time_only',
        'category_id',
        'service_id',
        'show_in_announcement',
        'is_active',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'discount_value' => 'float',
            'max_discount_amount' => 'float',
            'min_spend' => 'float',
            'starts_at' => 'datetime',
            'expires_at' => 'datetime',
            'usage_limit' => 'integer',
            'usage_limit_per_user' => 'integer',
            'times_used' => 'integer',
            'first_time_only' => 'boolean',
            'show_in_announcement' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Get bookings associated with this coupon.
     */
    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    /**
     * Optional category restriction.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Optional service restriction.
     */
    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    /**
     * Determine if coupon is currently valid.
     */
    public function isValid(
        float $amount = 0,
        ?string $customerPhone = null,
        ?string $customerEmail = null,
        ?int $serviceId = null
    ): bool {
        return $this->validationError($amount, $customerPhone, $customerEmail, $serviceId) === null;
    }

    /**
     * Return reason why coupon is invalid, or null if valid.
     */
    public function validationError(
        float $amount = 0,
        ?string $customerPhone = null,
        ?string $customerEmail = null,
        ?int $serviceId = null
    ): ?string {
        if (! $this->is_active) {
            return 'This promotional voucher is currently deactivated.';
        }

        if ($this->starts_at && $this->starts_at->isFuture()) {
            return 'This coupon campaign starts on '.$this->starts_at->format('M d, Y h:i A').'.';
        }

        if ($this->expires_at && $this->expires_at->isPast()) {
            return 'This promotional coupon expired on '.$this->expires_at->format('M d, Y h:i A').'.';
        }

        if ($this->usage_limit !== null && $this->times_used >= $this->usage_limit) {
            return 'This coupon has reached its maximum redemption limit.';
        }

        if ($amount > 0 && $this->min_spend > 0 && $amount < $this->min_spend) {
            $diff = $this->min_spend - $amount;

            return 'Minimum spend of ৳ '.number_format($this->min_spend, 2).' required (add ৳ '.number_format($diff, 2).' more).';
        }

        if ($this->service_id && $serviceId && (int) $this->service_id !== (int) $serviceId) {
            $requiredService = $this->service?->name ?? 'a specific ritual';

            return 'This coupon is valid exclusively for "'.$requiredService.'".';
        }

        if ($this->category_id && $serviceId) {
            $chosenService = Service::find($serviceId);
            if ($chosenService && (int) $chosenService->category_id !== (int) $this->category_id) {
                $categoryName = $this->category?->name ?? 'a specific category';

                return 'This coupon is valid only for rituals in "'.$categoryName.'".';
            }
        }

        // Check customer-specific constraints if phone/email provided
        $cleanPhone = $customerPhone ? trim($customerPhone) : null;
        $cleanEmail = $customerEmail ? trim(strtolower($customerEmail)) : null;

        if ($cleanPhone || $cleanEmail) {
            if ($this->first_time_only) {
                $hasPriorBookings = Booking::query()
                    ->where(function ($q) use ($cleanPhone, $cleanEmail) {
                        if ($cleanPhone) {
                            $q->where('customer_phone', $cleanPhone);
                        }
                        if ($cleanEmail) {
                            $cleanPhone ? $q->orWhere('customer_email', $cleanEmail) : $q->where('customer_email', $cleanEmail);
                        }
                    })
                    ->whereIn('status', ['confirmed', 'completed', 'pending'])
                    ->exists();

                if ($hasPriorBookings) {
                    return 'This exclusive offer is reserved for first-time guests only.';
                }
            }

            if ($this->usage_limit_per_user !== null && $this->usage_limit_per_user > 0) {
                $userRedemptionCount = Booking::query()
                    ->where('coupon_id', $this->id)
                    ->where(function ($q) use ($cleanPhone, $cleanEmail) {
                        if ($cleanPhone) {
                            $q->where('customer_phone', $cleanPhone);
                        }
                        if ($cleanEmail) {
                            $cleanPhone ? $q->orWhere('customer_email', $cleanEmail) : $q->where('customer_email', $cleanEmail);
                        }
                    })
                    ->whereIn('status', ['confirmed', 'completed', 'pending'])
                    ->count();

                if ($userRedemptionCount >= $this->usage_limit_per_user) {
                    return 'You have reached the maximum allowed redemption limit ('.$this->usage_limit_per_user.' time'.($this->usage_limit_per_user > 1 ? 's' : '').') for this voucher.';
                }
            }
        }

        return null;
    }

    /**
     * Calculate discount amount.
     */
    public function calculateDiscount(float $amount): float
    {
        if (! $this->isValid($amount)) {
            return 0.0;
        }

        if ($this->discount_type === 'percentage') {
            $discount = round(($amount * $this->discount_value) / 100, 2);
            if ($this->max_discount_amount !== null && $this->max_discount_amount > 0) {
                $discount = min($discount, (float) $this->max_discount_amount);
            }
        } else {
            $discount = round($this->discount_value, 2);
        }

        return min($amount, $discount);
    }
}
