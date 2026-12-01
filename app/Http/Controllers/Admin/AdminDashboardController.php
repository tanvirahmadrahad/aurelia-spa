<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Category;
use App\Models\Inquiry;
use App\Models\MembershipPlan;
use App\Models\Service;
use App\Models\Testimonial;
use App\Models\Therapist;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    /**
     * Display the primary admin management sanctuary.
     */
    public function index(): View
    {
        $metrics = [
            'total_bookings' => Booking::count(),
            'pending_bookings' => Booking::where('status', 'pending')->count(),
            'confirmed_bookings' => Booking::where('status', 'confirmed')->count(),
            'completed_bookings' => Booking::where('status', 'completed')->count(),
            'cancelled_bookings' => Booking::where('status', 'cancelled')->count(),
            'total_revenue' => (float) Booking::whereIn('status', ['confirmed', 'completed'])->sum('total_price'),
            'total_services' => Service::count(),
            'active_services' => Service::where('is_active', true)->count(),
            'total_specialists' => Therapist::count(),
            'available_specialists' => Therapist::where('is_available', true)->count(),
            'total_inquiries' => Inquiry::count(),
            'new_inquiries' => Inquiry::where('status', 'new')->count(),
            'total_packages' => MembershipPlan::count(),
            'total_testimonials' => Testimonial::count(),
            'total_categories' => Category::count(),
        ];

        $recentBookings = Booking::with(['service', 'therapist'])
            ->latest()
            ->take(8)
            ->get();

        $recentInquiries = Inquiry::latest()
            ->take(6)
            ->get();

        $popularServices = Service::withCount('bookings')
            ->orderByDesc('bookings_count')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('metrics', 'recentBookings', 'recentInquiries', 'popularServices'));
    }
}
