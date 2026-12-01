<?php

namespace App\Http\Controllers;

use App\Mail\AdminBookingAlertMail;
use App\Mail\BookingConfirmationMail;
use App\Models\Booking;
use App\Models\Category;
use App\Models\Coupon;
use App\Models\Service;
use App\Models\Therapist;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class BookingController extends Controller
{
    /**
     * Time slots available at Sumi's Beauty World sanctuary.
     *
     * @var list<string>
     */
    protected array $timeSlots = [
        '09:30 AM', '11:00 AM', '12:30 PM', '02:00 PM',
        '03:30 PM', '05:00 PM', '06:30 PM', '08:00 PM',
    ];

    /**
     * Show the multi-step appointment reservation portal.
     */
    public function index(Request $request): View
    {
        $services = Service::with('category')->where('is_active', true)->get();
        $categories = Category::orderBy('display_order')->get();
        $therapists = Therapist::where('is_available', true)->get();
        $timeSlots = $this->timeSlots;

        $preselectedServiceId = $request->integer('service_id') ?: null;
        if (! $preselectedServiceId && $request->filled('service_slug')) {
            $slug = $request->string('service_slug')->trim()->value();
            $matchedService = $services->first(function (Service $service) use ($slug): bool {
                return $service->slug === $slug || str_contains($service->slug, $slug);
            });
            $preselectedServiceId = $matchedService?->id;
        }
        $preselectedTherapistId = $request->integer('therapist_id') ?: null;
        $preselectedCouponCode = $request->string('coupon')->trim()->value() ?: old('coupon_code');
        $preselectedDate = $request->string('preferred_date')->trim()->value() ?: null;

        return view('booking.index', compact(
            'services',
            'categories',
            'therapists',
            'timeSlots',
            'preselectedServiceId',
            'preselectedTherapistId',
            'preselectedCouponCode',
            'preselectedDate'
        ));
    }

    /**
     * Store a newly created appointment reservation.
     */
    public function store(Request $request): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'customer_name' => ['required', 'string', 'max:100'],
            'customer_phone' => ['required', 'string', 'min:10', 'max:25'],
            'customer_email' => ['nullable', 'email', 'max:100'],
            'service_id' => ['required', 'exists:services,id'],
            'therapist_id' => ['nullable', 'exists:therapists,id'],
            'booking_date' => ['required', 'date', 'after_or_equal:today'],
            'time_slot' => ['required', 'string', 'max:20'],
            'aroma_preference' => ['nullable', 'string', 'max:100'],
            'pressure_preference' => ['nullable', 'string', 'max:100'],
            'enhancements' => ['nullable', 'array'],
            'enhancements.*' => ['string', 'max:255'],
            'special_notes' => ['nullable', 'string', 'max:1000'],
            'coupon_code' => ['nullable', 'string', 'max:50'],
        ], [
            'customer_name.required' => 'Please enter your full name.',
            'customer_phone.required' => 'Please provide a contact phone number.',
            'customer_phone.min' => 'Please enter a valid phone number.',
            'service_id.required' => 'Please select a treatment ritual.',
            'booking_date.required' => 'Please select your preferred appointment date.',
            'booking_date.after_or_equal' => 'The appointment date must be today or a future date.',
            'time_slot.required' => 'Please select a convenient time slot.',
        ]);

        $service = Service::findOrFail($validated['service_id']);
        $originalPrice = (float) $service->price;
        $totalPrice = $originalPrice;
        $discountAmount = 0.0;
        $couponId = null;

        if ($request->filled('coupon_code')) {
            $coupon = Coupon::where('code', strtoupper(trim($request->coupon_code)))->first();
            if ($coupon && $coupon->isValid($originalPrice, $validated['customer_phone'], $validated['customer_email'] ?? null, $service->id)) {
                $discountAmount = $coupon->calculateDiscount($originalPrice);
                $totalPrice = max(0.0, $originalPrice - $discountAmount);
                $couponId = $coupon->id;
                $coupon->increment('times_used');
            }
        }

        // Generate unique reference code: e.g. SBW-2026-X8R4
        do {
            $reference = 'SBW-'.date('Y').'-'.strtoupper(Str::random(4));
        } while (Booking::where('reference_code', $reference)->exists());

        $booking = Booking::create([
            'reference_code' => $reference,
            'customer_name' => $validated['customer_name'],
            'customer_phone' => $validated['customer_phone'],
            'customer_email' => $validated['customer_email'] ?? null,
            'service_id' => $service->id,
            'therapist_id' => $validated['therapist_id'] ?? null,
            'booking_date' => $validated['booking_date'],
            'time_slot' => $validated['time_slot'],
            'aroma_preference' => $validated['aroma_preference'] ?? null,
            'pressure_preference' => $validated['pressure_preference'] ?? null,
            'special_notes' => $validated['special_notes'] ?? null,
            'coupon_id' => $couponId,
            'original_price' => $originalPrice,
            'discount_amount' => $discountAmount,
            'total_price' => $totalPrice,
            'status' => 'pending',
            'status_note' => 'Booked online. Front desk will confirm shortly.',
        ]);

        // Trigger automated emails if mail is enabled
        try {
            if (site_setting('mail_enabled', '0') === '1') {
                $booking->load(['service.category', 'therapist']);

                // 1. Send confirmation slip to customer if email is provided
                if (! empty($booking->customer_email)) {
                    Mail::to($booking->customer_email)
                        ->send(new BookingConfirmationMail($booking));
                }

                // 2. Send real-time alert to salon admin/owner
                $adminEmail = site_setting('admin_alert_email', site_setting('site_email'));
                if (! empty($adminEmail)) {
                    Mail::to($adminEmail)
                        ->send(new AdminBookingAlertMail($booking));
                }
            }
        } catch (\Throwable) {
            // Fail-safe: continue without blocking booking completion
        }

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'reference_code' => $reference,
                'booking' => $booking->load(['service', 'therapist']),
                'message' => 'Your spa appointment has been registered successfully!',
            ]);
        }

        return redirect()->route('booking.confirmation', ['reference' => $reference])
            ->with('success', 'Your spa session has been reserved successfully! Please save your reference code.');
    }

    /**
     * Show booking confirmation slip.
     */
    public function confirmation(string $reference): View
    {
        $booking = Booking::with(['service.category', 'therapist'])
            ->where('reference_code', $reference)
            ->firstOrFail();

        return view('booking.confirmation', compact('booking'));
    }

    /**
     * Search and view booking status by reference code or phone.
     */
    public function lookup(Request $request): View
    {
        $search = $request->string('search')->trim()->value();
        $bookings = collect();

        if ($search) {
            $bookings = Booking::with(['service.category', 'therapist'])
                ->where('reference_code', strtoupper($search))
                ->orWhere('customer_phone', 'like', "%{$search}%")
                ->orderByDesc('id')
                ->get();
        }

        return view('booking.lookup', compact('bookings', 'search'));
    }

    /**
     * Cancel an existing appointment.
     */
    public function cancel(string $reference, Request $request): RedirectResponse
    {
        $booking = Booking::where('reference_code', $reference)->firstOrFail();

        if ($booking->status === 'completed') {
            return back()->with('error', 'Completed bookings cannot be cancelled.');
        }

        $booking->update([
            'status' => 'cancelled',
            'status_note' => 'Cancelled upon guest request.',
        ]);

        return back()->with('success', 'Your appointment has been cancelled successfully.');
    }
}
