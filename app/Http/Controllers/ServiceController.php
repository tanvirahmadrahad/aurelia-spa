<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Service;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    /**
     * Display a listing of spa services, optionally filtered by category.
     */
    public function index(Request $request): View|JsonResponse
    {
        $selectedCategorySlug = $request->string('category')->value();
        $categories = Category::orderBy('display_order', 'asc')->get();

        $query = Service::with('category')->where('is_active', true);

        if ($selectedCategorySlug) {
            $query->whereHas('category', function ($q) use ($selectedCategorySlug) {
                $q->where('slug', $selectedCategorySlug);
            });
        }

        $services = $query->orderBy('is_featured', 'desc')->get();

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'services' => $services,
            ]);
        }

        return view('services.index', compact('services', 'categories', 'selectedCategorySlug'));
    }

    /**
     * Display the specified spa service details.
     */
    public function show(string $slug, Request $request): View|JsonResponse
    {
        $service = Service::with('category')->where('slug', $slug)->firstOrFail();
        $relatedServices = Service::with('category')
            ->where('category_id', $service->category_id)
            ->where('id', '!=', $service->id)
            ->take(3)
            ->get();

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'service' => $service,
                'related' => $relatedServices,
            ]);
        }

        return view('services.show', compact('service', 'relatedServices'));
    }
}
