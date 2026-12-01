<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Service;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AdminServiceController extends Controller
{
    /**
     * Display a listing of services with search and filtering.
     */
    public function index(Request $request): View
    {
        $query = Service::with('category')->withCount('bookings');

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->integer('category_id'));
        }

        if ($request->filled('search')) {
            $term = '%'.$request->string('search').'%';
            $query->where(function ($q) use ($term): void {
                $q->where('name', 'like', $term)
                    ->orWhere('tagline', 'like', $term)
                    ->orWhere('description', 'like', $term);
            });
        }

        if ($request->filled('status')) {
            if ($request->status === 'active') {
                $query->where('is_active', true);
            } elseif ($request->status === 'inactive') {
                $query->where('is_active', false);
            } elseif ($request->status === 'featured') {
                $query->where('is_featured', true);
            }
        }

        $services = $query->orderBy('name')->paginate(12)->withQueryString();
        $categories = Category::orderBy('name')->get();

        return view('admin.services.index', compact('services', 'categories'));
    }

    /**
     * Show the form for creating a new service.
     */
    public function create(): View
    {
        $categories = Category::orderBy('name')->get();

        return view('admin.services.create', compact('categories'));
    }

    /**
     * Store a newly created service in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:255'],
            'tagline' => ['required', 'string', 'max:500'],
            'description' => ['required', 'string'],
            'duration_minutes' => ['required', 'integer', 'min:5', 'max:600'],
            'price' => ['required', 'numeric', 'min:0'],
            'image_url' => ['nullable', 'string', 'max:500'],
            'image_file' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:4096'],
            'benefits_raw' => ['nullable', 'string'],
            'aroma_pairings_raw' => ['nullable', 'string'],
            'is_featured' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $slug = Str::slug($validated['name']);
        if (Service::where('slug', $slug)->exists()) {
            $slug .= '-'.Str::random(5);
        }

        $imageUrl = $validated['image_url'] ?? '/images/services/facial.jpg';

        if ($request->hasFile('image_file')) {
            $file = $request->file('image_file');
            $filename = time().'-'.Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)).'.'.$file->getClientOriginalExtension();
            $destination = public_path('images/uploads/services');
            if (! file_exists($destination)) {
                mkdir($destination, 0755, true);
            }
            $file->move($destination, $filename);
            $imageUrl = '/images/uploads/services/'.$filename;
        }

        $benefits = $this->parseLines($request->input('benefits_raw'));
        $aromaPairings = $this->parseLines($request->input('aroma_pairings_raw'));

        Service::create([
            'category_id' => $validated['category_id'],
            'name' => $validated['name'],
            'slug' => $slug,
            'tagline' => $validated['tagline'],
            'description' => $validated['description'],
            'duration_minutes' => $validated['duration_minutes'],
            'price' => $validated['price'],
            'image_url' => $imageUrl,
            'benefits' => $benefits,
            'aroma_pairings' => $aromaPairings,
            'is_featured' => $request->boolean('is_featured'),
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('admin.services.index')
            ->with('success', 'Treatment service "'.$validated['name'].'" was successfully created.');
    }

    /**
     * Show the form for editing the specified service.
     */
    public function edit(Service $service): View
    {
        $categories = Category::orderBy('name')->get();

        return view('admin.services.edit', compact('service', 'categories'));
    }

    /**
     * Update the specified service in storage.
     */
    public function update(Request $request, Service $service): RedirectResponse
    {
        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:255'],
            'tagline' => ['required', 'string', 'max:500'],
            'description' => ['required', 'string'],
            'duration_minutes' => ['required', 'integer', 'min:5', 'max:600'],
            'price' => ['required', 'numeric', 'min:0'],
            'image_url' => ['nullable', 'string', 'max:500'],
            'image_file' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:4096'],
            'benefits_raw' => ['nullable', 'string'],
            'aroma_pairings_raw' => ['nullable', 'string'],
            'is_featured' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $imageUrl = $service->image_url;

        if ($request->hasFile('image_file')) {
            $file = $request->file('image_file');
            $filename = time().'-'.Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)).'.'.$file->getClientOriginalExtension();
            $destination = public_path('images/uploads/services');
            if (! file_exists($destination)) {
                mkdir($destination, 0755, true);
            }
            $file->move($destination, $filename);
            $imageUrl = '/images/uploads/services/'.$filename;
        } elseif ($request->filled('image_url')) {
            $imageUrl = $validated['image_url'];
        }

        $benefits = $this->parseLines($request->input('benefits_raw'));
        $aromaPairings = $this->parseLines($request->input('aroma_pairings_raw'));

        $service->update([
            'category_id' => $validated['category_id'],
            'name' => $validated['name'],
            'tagline' => $validated['tagline'],
            'description' => $validated['description'],
            'duration_minutes' => $validated['duration_minutes'],
            'price' => $validated['price'],
            'image_url' => $imageUrl,
            'benefits' => $benefits,
            'aroma_pairings' => $aromaPairings,
            'is_featured' => $request->boolean('is_featured'),
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('admin.services.index')
            ->with('success', 'Treatment service "'.$service->name.'" was updated successfully.');
    }

    /**
     * Remove the specified service from storage.
     */
    public function destroy(Service $service): RedirectResponse
    {
        $name = $service->name;
        $service->delete();

        return redirect()->route('admin.services.index')
            ->with('success', 'Treatment service "'.$name.'" has been removed.');
    }

    /**
     * Toggle the featured state.
     */
    public function toggleFeatured(Service $service): RedirectResponse
    {
        $service->update(['is_featured' => ! $service->is_featured]);

        return back()->with('success', 'Featured status updated for "'.$service->name.'".');
    }

    /**
     * Toggle the active state.
     */
    public function toggleActive(Service $service): RedirectResponse
    {
        $service->update(['is_active' => ! $service->is_active]);

        return back()->with('success', 'Active status updated for "'.$service->name.'".');
    }

    /**
     * Helper to parse newline or semicolon delimited string into array.
     *
     * @return list<string>
     */
    private function parseLines(?string $input): array
    {
        if (empty($input)) {
            return [];
        }

        $lines = preg_split('/[\r\n]+/', $input);
        $clean = [];
        foreach ($lines as $line) {
            $trimmed = trim($line, " \t\n\r\0\x0B•-");
            if (! empty($trimmed)) {
                $clean[] = $trimmed;
            }
        }

        return $clean;
    }
}
