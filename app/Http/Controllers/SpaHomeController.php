<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\GalleryItem;
use App\Models\MembershipPlan;
use App\Models\Service;
use App\Models\Testimonial;
use App\Models\Therapist;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SpaHomeController extends Controller
{
    /**
     * Display the luxurious Sanctuary home page.
     */
    public function index(): View
    {
        $featuredServices = Service::with('category')
            ->where('is_active', true)
            ->where('is_featured', true)
            ->take(6)
            ->get();

        $allServices = Service::with('category')
            ->where('is_active', true)
            ->orderBy('price')
            ->get();

        $categories = Category::orderBy('display_order')->get();

        $therapists = Therapist::where('is_available', true)
            ->orderByDesc('rating')
            ->take(3)
            ->get();

        $memberships = MembershipPlan::orderBy('monthly_price', 'asc')->take(3)->get();

        $testimonials = Testimonial::where('is_featured', true)
            ->orderByDesc('id')
            ->take(3)
            ->get();

        return view('home', compact('featuredServices', 'allServices', 'categories', 'therapists', 'memberships', 'testimonials'));
    }

    /**
     * Display the dedicated Roman-Nordic Thermal Bath Circuit experience page.
     */
    public function thermalCircuit(): View
    {
        $thermalServices = Service::with('category')
            ->whereHas('category', fn ($q) => $q->where('slug', 'thermal-waters'))
            ->where('is_active', true)
            ->get();

        return view('thermal-circuit', compact('thermalServices'));
    }

    /**
     * Display the dedicated Modern Contrast Therapy & Biohacking Lounge page.
     */
    public function contrastLounge(): View
    {
        $contrastServices = Service::with('category')
            ->whereHas('category', fn ($q) => $q->where('slug', 'contrast-biohacking'))
            ->where('is_active', true)
            ->get();

        return view('contrast-lounge', compact('contrastServices'));
    }

    /**
     * Display the About Us, architecture, and philosophy page.
     */
    public function about(): View
    {
        return view('about');
    }

    /**
     * Display the Master Healers, Hydrotherapists & Specialists page.
     */
    public function specialists(): View
    {
        $therapists = Therapist::where('is_available', true)
            ->orderByDesc('rating')
            ->get();

        return view('specialists', compact('therapists'));
    }

    /**
     * Display the curated Sanctuary Lightbox Gallery page.
     */
    public function gallery(): View
    {
        $galleryItems = GalleryItem::where('is_active', true)
            ->orderBy('display_order')
            ->get();

        return view('gallery', compact('galleryItems'));
    }

    /**
     * Display Day Passes, Retreats, and Annual Memberships page.
     */
    public function packages(): View
    {
        $memberships = MembershipPlan::orderBy('monthly_price', 'asc')->get();

        return view('packages', compact('memberships'));
    }

    /**
     * Display curated Bespoke Gift Vouchers & Wax-Sealed Cards builder.
     */
    public function giftCards(): View
    {
        return view('gift-cards');
    }

    /**
     * Display Concierge Desk, Location, and Contact page.
     */
    public function contact(): View
    {
        return view('contact');
    }

    /**
     * Provide interactive treatment recommendations based on wellness quiz.
     */
    public function recommend(Request $request): JsonResponse
    {
        $stress = $request->string('stress', 'medium')->value();
        $focus = $request->string('focus', 'relaxation')->value();

        $query = Service::with('category')->where('is_active', true);

        if ($focus === 'contrast' || $stress === 'high') {
            $query->whereIn('slug', ['nordic-contrast', 'thermal-circuit', 'normatec-red-light']);
        } elseif ($focus === 'skin' || $focus === 'glow') {
            $query->whereIn('slug', ['cellular-hydra-facial', 'gold-caviar-facial']);
        } elseif ($focus === 'sound' || $focus === 'mental') {
            $query->whereIn('slug', ['tibetan-sound-bath', 'shirodhara-cascade']);
        } elseif ($focus === 'suite' || $focus === 'couple') {
            $query->whereIn('slug', ['obsidian-couple-suite', 'full-day-retreat']);
        } else {
            $query->whereIn('slug', ['thermal-circuit', 'volcanic-stone', 'flotarium-sanctuary']);
        }

        $service = $query->first() ?? Service::with('category')->where('is_featured', true)->first();

        return response()->json([
            'success' => true,
            'service' => $service,
            'message' => 'Based on your physical and mental wellness intention, this ritual is your optimal match.',
        ]);
    }
}
