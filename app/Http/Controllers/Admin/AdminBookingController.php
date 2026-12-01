<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\BookingStatusUpdatedMail;
use App\Models\Booking;
use App\Models\Coupon;
use App\Models\Service;
use App\Models\Therapist;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AdminBookingController extends Controller
{
    /**
     * Display a listing of bookings with advanced filters.
     */
    public function index(Request $request): View
    {
        $query = Booking::with(['service', 'therapist'])->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('service_id')) {
            $query->where('service_id', $request->integer('service_id'));
        }

        if ($request->filled('therapist_id')) {
            $query->where('therapist_id', $request->integer('therapist_id'));
        }

        if ($request->filled('date')) {
            $query->whereDate('booking_date', $request->date);
        }

        if ($request->filled('search')) {
            $term = '%'.$request->string('search').'%';
            $query->where(function ($q) use ($term): void {
                $q->where('reference_code', 'like', $term)
                    ->orWhere('customer_name', 'like', $term)
                    ->orWhere('customer_phone', 'like', $term)
                    ->orWhere('customer_email', 'like', $term);
            });
        }

        $bookings = $query->paginate(15)->withQueryString();
        $services = Service::orderBy('name')->get();
        $specialists = Therapist::orderBy('name')->get();

        return view('admin.bookings.index', compact('bookings', 'services', 'specialists'));
    }

    /**
     * Show form to manually register a walk-in or phone call booking.
     */
    public function create(): View
    {
        $services = Service::where('is_active', true)->orderBy('name')->get();
        $specialists = Therapist::where('is_available', true)->orderBy('name')->get();
        $coupons = Coupon::where('is_active', true)->get();

        return view('admin.bookings.create', compact('services', 'specialists', 'coupons'));
    }

    /**
     * Store a manually created booking in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'customer_name' => ['required', 'string', 'max:255'],
            'customer_phone' => ['required', 'string', 'max:50'],
            'customer_email' => ['nullable', 'email', 'max:255'],
            'service_id' => ['required', 'exists:services,id'],
            'therapist_id' => ['nullable', 'exists:therapists,id'],
            'booking_date' => ['required', 'date'],
            'time_slot' => ['required', 'string', 'max:50'],
            'status' => ['required', 'string', 'in:pending,confirmed,completed,cancelled'],
            'aroma_preference' => ['nullable', 'string', 'max:100'],
            'pressure_preference' => ['nullable', 'string', 'max:100'],
            'special_notes' => ['nullable', 'string'],
            'status_note' => ['nullable', 'string'],
            'custom_price' => ['nullable', 'numeric', 'min:0'],
            'coupon_code' => ['nullable', 'string', 'max:50'],
        ]);

        $service = Service::findOrFail($validated['service_id']);
        $originalPrice = $request->filled('custom_price') ? (float) $request->custom_price : (float) $service->price;
        $totalPrice = $originalPrice;
        $discountAmount = 0.0;
        $couponId = null;

        if ($request->filled('coupon_code')) {
            $coupon = Coupon::where('code', strtoupper(trim($request->coupon_code)))->first();
            if ($coupon && $coupon->isValid($originalPrice)) {
                $discountAmount = $coupon->calculateDiscount($originalPrice);
                $totalPrice = max(0.0, $originalPrice - $discountAmount);
                $couponId = $coupon->id;
                $coupon->increment('times_used');
            }
        }

        // Generate unique reference
        do {
            $referenceCode = 'SBW-'.date('Y').'-'.mt_rand(1000, 9999);
        } while (Booking::where('reference_code', $referenceCode)->exists());

        $booking = Booking::create([
            'reference_code' => $referenceCode,
            'customer_name' => $validated['customer_name'],
            'customer_phone' => $validated['customer_phone'],
            'customer_email' => $validated['customer_email'] ?? 'walkin@sumisbeautyworld.com',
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
            'status' => $validated['status'],
            'status_note' => $validated['status_note'] ?? 'Walk-in / Phone appointment scheduled by administration.',
        ]);

        return redirect()->route('admin.bookings.show', $booking)
            ->with('success', 'Appointment '.$booking->reference_code.' created successfully.');
    }

    /**
     * Display the specified booking.
     */
    public function show(Booking $booking): View
    {
        $booking->load(['service', 'therapist', 'coupon']);
        $specialists = Therapist::orderBy('name')->get();

        return view('admin.bookings.show', compact('booking', 'specialists'));
    }

    /**
     * Render printable luxury booking voucher / receipt.
     */
    public function print(Booking $booking): View
    {
        $booking->load(['service', 'therapist', 'coupon']);

        return view('admin.bookings.print', compact('booking'));
    }

    /**
     * Export filtered bookings to CSV.
     */
    public function export(Request $request): StreamedResponse
    {
        $query = Booking::with(['service', 'therapist'])->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('date')) {
            $query->whereDate('booking_date', $request->date);
        }
        if ($request->filled('service_id')) {
            $query->where('service_id', $request->integer('service_id'));
        }

        $filename = 'sumis-beauty-world-bookings-'.date('Y-m-d').'.csv';

        return response()->streamDownload(function () use ($query): void {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, [
                'Reference Code',
                'Booking Date',
                'Time Slot',
                'Guest Name',
                'Guest Phone',
                'Guest Email',
                'Service',
                'Specialist',
                'Original Price (BDT)',
                'Discount (BDT)',
                'Total Price (BDT)',
                'Status',
                'Status Remarks',
                'Created At',
            ]);

            $query->chunk(100, function ($bookings) use ($handle): void {
                foreach ($bookings as $b) {
                    fputcsv($handle, [
                        $b->reference_code,
                        $b->booking_date->format('Y-m-d'),
                        $b->time_slot,
                        $b->customer_name,
                        $b->customer_phone,
                        $b->customer_email,
                        $b->service->name ?? 'Custom Service',
                        $b->therapist->name ?? 'Unassigned',
                        $b->original_price ?? $b->total_price,
                        $b->discount_amount ?? 0,
                        $b->total_price,
                        $b->status,
                        $b->status_note,
                        $b->created_at->toDateTimeString(),
                    ]);
                }
            });

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="'.$filename.'"',
        ]);
    }

    /**
     * Update the status and assignment for a booking.
     */
    public function updateStatus(Request $request, Booking $booking): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'string', 'in:pending,confirmed,completed,cancelled'],
            'therapist_id' => ['nullable', 'exists:therapists,id'],
            'status_note' => ['nullable', 'string', 'max:500'],
        ]);

        $updateData = [
            'status' => $validated['status'],
        ];

        if ($request->filled('therapist_id')) {
            $updateData['therapist_id'] = $validated['therapist_id'];
        }

        if ($request->filled('status_note')) {
            $updateData['status_note'] = $validated['status_note'];
        }

        $booking->update($updateData);

        // Send status update notification if mail is enabled and guest provided email
        try {
            if (site_setting('mail_enabled', '0') === '1' && ! empty($booking->customer_email) && ! str_contains($booking->customer_email, 'walkin@')) {
                $booking->load(['service', 'therapist']);
                Mail::to($booking->customer_email)
                    ->send(new BookingStatusUpdatedMail($booking));
            }
        } catch (\Throwable) {
            // Fail-safe
        }

        return back()->with('success', 'Booking '.$booking->reference_code.' status updated to '.ucfirst($validated['status']).'.');
    }

    /**
     * Remove the booking.
     */
    public function destroy(Booking $booking): RedirectResponse
    {
        $ref = $booking->reference_code;
        $booking->delete();

        return redirect()->route('admin.bookings.index')
            ->with('success', 'Booking appointment '.$ref.' was removed.');
    }
}
