<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Category;
use App\Models\Coupon;
use App\Models\Service;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AdminCouponController extends Controller
{
    /**
     * Display a listing of coupons and promo codes with KPI stats and filters.
     */
    public function index(Request $request): View
    {
        // Auto-run migration if new schema columns do not exist yet on remote production
        if (! Schema::hasColumn('coupons', 'usage_limit_per_user')) {
            Artisan::call('migrate', ['--force' => true]);
            Artisan::call('view:clear');
        }

        $search = $request->string('search')->trim()->value();
        $status = $request->string('status')->value() ?: 'all';

        $query = Coupon::with(['category', 'service'])
            ->withCount('bookings')
            ->latest();

        if ($search) {
            $query->where('code', 'like', "%{$search}%");
        }

        if ($status === 'active') {
            $query->where('is_active', true)
                ->where(function ($q) {
                    $q->whereNull('expires_at')->orWhere('expires_at', '>=', now());
                });
        } elseif ($status === 'expired') {
            $query->whereNotNull('expires_at')->where('expires_at', '<', now());
        } elseif ($status === 'disabled') {
            $query->where('is_active', false);
        }

        $coupons = $query->get();

        // Calculate KPI Stats
        $allCoupons = Coupon::all();
        $totalCoupons = $allCoupons->count();
        $activeCoupons = $allCoupons->filter(fn ($c) => $c->is_active && (! $c->expires_at || $c->expires_at->isFuture()))->count();
        $totalRedemptions = (int) $allCoupons->sum('times_used');
        $totalDiscountGiven = (float) Booking::whereNotNull('coupon_id')->sum('discount_amount');
        $totalRevenueWithCoupons = (float) Booking::whereNotNull('coupon_id')->sum('total_price');

        $categories = Category::orderBy('name')->get();
        $services = Service::where('is_active', true)->orderBy('name')->get();

        return view('admin.coupons.index', compact(
            'coupons',
            'search',
            'status',
            'totalCoupons',
            'activeCoupons',
            'totalRedemptions',
            'totalDiscountGiven',
            'totalRevenueWithCoupons',
            'categories',
            'services'
        ));
    }

    /**
     * Store a newly created coupon in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:50', 'unique:coupons,code'],
            'discount_type' => ['required', 'string', 'in:percentage,fixed_bdt'],
            'discount_value' => ['required', 'numeric', 'min:1'],
            'max_discount_amount' => ['nullable', 'numeric', 'min:1'],
            'min_spend' => ['nullable', 'numeric', 'min:0'],
            'starts_at' => ['nullable', 'date'],
            'expires_at' => ['nullable', 'date'],
            'usage_limit' => ['nullable', 'integer', 'min:1'],
            'usage_limit_per_user' => ['nullable', 'integer', 'min:1'],
            'first_time_only' => ['nullable', 'boolean'],
            'category_id' => ['nullable', 'exists:categories,id'],
            'service_id' => ['nullable', 'exists:services,id'],
            'show_in_announcement' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $startsAt = ! empty($validated['starts_at']) ? Carbon::parse($validated['starts_at']) : null;
        $expiresAt = ! empty($validated['expires_at']) ? Carbon::parse($validated['expires_at']) : null;

        $coupon = Coupon::create([
            'code' => strtoupper(trim($validated['code'])),
            'discount_type' => $validated['discount_type'],
            'discount_value' => $validated['discount_value'],
            'max_discount_amount' => $validated['discount_type'] === 'percentage' ? ($validated['max_discount_amount'] ?? null) : null,
            'min_spend' => $validated['min_spend'] ?? 0,
            'starts_at' => $startsAt,
            'expires_at' => $expiresAt,
            'usage_limit' => $validated['usage_limit'] ?? null,
            'usage_limit_per_user' => $validated['usage_limit_per_user'] ?? null,
            'first_time_only' => $request->boolean('first_time_only'),
            'category_id' => $validated['category_id'] ?? null,
            'service_id' => $validated['service_id'] ?? null,
            'show_in_announcement' => $request->boolean('show_in_announcement'),
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('admin.coupons.index')
            ->with('success', 'Promo coupon "'.$coupon->code.'" was successfully created.');
    }

    /**
     * Update the specified coupon.
     */
    public function update(Request $request, Coupon $coupon): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:50', Rule::unique('coupons', 'code')->ignore($coupon->id)],
            'discount_type' => ['required', 'string', 'in:percentage,fixed_bdt'],
            'discount_value' => ['required', 'numeric', 'min:1'],
            'max_discount_amount' => ['nullable', 'numeric', 'min:1'],
            'min_spend' => ['nullable', 'numeric', 'min:0'],
            'starts_at' => ['nullable', 'date'],
            'expires_at' => ['nullable', 'date'],
            'usage_limit' => ['nullable', 'integer', 'min:1'],
            'usage_limit_per_user' => ['nullable', 'integer', 'min:1'],
            'first_time_only' => ['nullable', 'boolean'],
            'category_id' => ['nullable', 'exists:categories,id'],
            'service_id' => ['nullable', 'exists:services,id'],
            'show_in_announcement' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $startsAt = ! empty($validated['starts_at']) ? Carbon::parse($validated['starts_at']) : null;
        $expiresAt = ! empty($validated['expires_at']) ? Carbon::parse($validated['expires_at']) : null;

        $coupon->update([
            'code' => strtoupper(trim($validated['code'])),
            'discount_type' => $validated['discount_type'],
            'discount_value' => $validated['discount_value'],
            'max_discount_amount' => $validated['discount_type'] === 'percentage' ? ($validated['max_discount_amount'] ?? null) : null,
            'min_spend' => $validated['min_spend'] ?? 0,
            'starts_at' => $startsAt,
            'expires_at' => $expiresAt,
            'usage_limit' => $validated['usage_limit'] ?? null,
            'usage_limit_per_user' => $validated['usage_limit_per_user'] ?? null,
            'first_time_only' => $request->boolean('first_time_only'),
            'category_id' => $validated['category_id'] ?? null,
            'service_id' => $validated['service_id'] ?? null,
            'show_in_announcement' => $request->boolean('show_in_announcement'),
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('admin.coupons.index')
            ->with('success', 'Promo coupon "'.$coupon->code.'" was successfully updated.');
    }

    /**
     * Delete the specified coupon.
     */
    public function destroy(Coupon $coupon): RedirectResponse
    {
        $code = $coupon->code;
        $coupon->delete();

        return redirect()->route('admin.coupons.index')
            ->with('success', 'Coupon "'.$code.'" has been removed.');
    }

    /**
     * Toggle active status.
     */
    public function toggleActive(Coupon $coupon): RedirectResponse
    {
        $coupon->update(['is_active' => ! $coupon->is_active]);

        return back()->with('success', 'Status updated for coupon "'.$coupon->code.'".');
    }

    /**
     * Clone an existing coupon with a new unique code.
     */
    public function clone(Coupon $coupon): RedirectResponse
    {
        $baseCode = $coupon->code;
        $counter = 1;
        do {
            $newCode = $baseCode.'_COPY'.($counter > 1 ? $counter : '');
            $counter++;
        } while (Coupon::where('code', $newCode)->exists());

        $newCoupon = $coupon->replicate();
        $newCoupon->code = $newCode;
        $newCoupon->times_used = 0;
        $newCoupon->is_active = true;
        $newCoupon->save();

        return redirect()->route('admin.coupons.index')
            ->with('success', 'Coupon "'.$coupon->code.'" was duplicated as "'.$newCode.'".');
    }

    /**
     * Fetch redemption logs / history for a coupon as JSON.
     */
    public function logs(Coupon $coupon): JsonResponse
    {
        $bookings = $coupon->bookings()
            ->with(['service', 'therapist'])
            ->latest()
            ->get()
            ->map(function ($booking) {
                return [
                    'id' => $booking->id,
                    'reference_code' => $booking->reference_code,
                    'customer_name' => $booking->customer_name,
                    'customer_phone' => $booking->customer_phone,
                    'customer_email' => $booking->customer_email,
                    'service_name' => $booking->service?->name ?? 'Ritual',
                    'booking_date' => $booking->booking_date,
                    'time_slot' => $booking->time_slot,
                    'original_price' => (float) $booking->original_price,
                    'discount_amount' => (float) $booking->discount_amount,
                    'total_price' => (float) $booking->total_price,
                    'status' => $booking->status,
                    'created_at' => $booking->created_at?->format('M d, Y h:i A') ?? '-',
                    'view_url' => route('admin.bookings.show', $booking),
                ];
            });

        return response()->json([
            'coupon' => [
                'id' => $coupon->id,
                'code' => $coupon->code,
                'discount_type' => $coupon->discount_type,
                'discount_value' => $coupon->discount_value,
                'times_used' => $coupon->times_used,
            ],
            'bookings' => $bookings,
            'total_discount_given' => (float) $bookings->sum('discount_amount'),
            'total_volume' => (float) $bookings->sum('total_price'),
        ]);
    }

    /**
     * Export coupon redemption history to CSV file.
     */
    public function exportLogs(Coupon $coupon): StreamedResponse
    {
        $bookings = $coupon->bookings()->with(['service', 'therapist'])->latest()->get();

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="coupon-'.$coupon->code.'-redemptions-'.date('Ymd-His').'.csv"',
        ];

        return response()->stream(function () use ($bookings, $coupon) {
            $file = fopen('php://output', 'w');
            fputcsv($file, [
                'Coupon Code',
                'Booking Reference',
                'Guest Name',
                'Guest Phone',
                'Guest Email',
                'Ritual/Service',
                'Appointment Date',
                'Time Slot',
                'Original Price (BDT)',
                'Discount Received (BDT)',
                'Total Paid (BDT)',
                'Booking Status',
                'Redeemed At',
            ]);

            foreach ($bookings as $b) {
                fputcsv($file, [
                    $coupon->code,
                    $b->reference_code,
                    $b->customer_name,
                    $b->customer_phone,
                    $b->customer_email,
                    $b->service?->name ?? '',
                    $b->booking_date,
                    $b->time_slot,
                    number_format((float) $b->original_price, 2, '.', ''),
                    number_format((float) $b->discount_amount, 2, '.', ''),
                    number_format((float) $b->total_price, 2, '.', ''),
                    ucfirst($b->status),
                    $b->created_at?->format('Y-m-d H:i:s') ?? '',
                ]);
            }

            fclose($file);
        }, 200, $headers);
    }
}
