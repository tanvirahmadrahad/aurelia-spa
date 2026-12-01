<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Therapist;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ReceptionController extends Controller
{
    /**
     * Display the front-desk reception control center.
     */
    public function index(Request $request): View
    {
        $selectedStatus = $request->string('status')->value();
        $selectedTherapistId = $request->integer('therapist_id');
        $selectedDate = $request->string('date')->value();

        $query = Booking::with(['service.category', 'therapist']);

        if ($selectedStatus) {
            $query->where('status', $selectedStatus);
        }

        if ($selectedTherapistId) {
            $query->where('therapist_id', $selectedTherapistId);
        }

        if ($selectedDate) {
            $query->whereDate('booking_date', $selectedDate);
        }

        $bookings = $query->orderBy('booking_date', 'asc')
            ->orderBy('time_slot', 'asc')
            ->paginate(15)
            ->withQueryString();

        $therapists = Therapist::all();

        // Dashboard Metrics
        $totalBookings = Booking::count();
        $todayBookings = Booking::whereDate('booking_date', now()->toDateString())->count();
        $pendingBookings = Booking::where('status', 'pending')->count();
        $completedBookings = Booking::where('status', 'completed')->count();
        $totalRevenue = Booking::where('status', '!=', 'cancelled')->sum('total_price');

        return view('reception.index', compact(
            'bookings',
            'therapists',
            'selectedStatus',
            'selectedTherapistId',
            'selectedDate',
            'totalBookings',
            'todayBookings',
            'pendingBookings',
            'completedBookings',
            'totalRevenue'
        ));
    }

    /**
     * Update the status and internal note of a booking.
     */
    public function updateStatus(int $id, Request $request): RedirectResponse|JsonResponse
    {
        $booking = Booking::findOrFail($id);

        $validated = $request->validate([
            'status' => ['required', 'in:pending,confirmed,completed,cancelled'],
            'status_note' => ['nullable', 'string', 'max:500'],
        ]);

        $booking->update([
            'status' => $validated['status'],
            'status_note' => $validated['status_note'] ?? $booking->status_note,
        ]);

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'booking' => $booking,
                'message' => 'Booking status updated successfully.',
            ]);
        }

        return back()->with('success', "Booking #{$booking->reference_code} successfully updated to '{$booking->status_label}'.");

    }
}
