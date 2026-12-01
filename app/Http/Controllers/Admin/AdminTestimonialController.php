<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Testimonial;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AdminTestimonialController extends Controller
{
    /**
     * Display a listing of client testimonials.
     */
    public function index(): View
    {
        $testimonials = Testimonial::latest()->paginate(12);

        return view('admin.testimonials.index', compact('testimonials'));
    }

    /**
     * Show form for creating a review.
     */
    public function create(): View
    {
        return view('admin.testimonials.create');
    }

    /**
     * Store a newly created review in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'client_name' => ['required', 'string', 'max:255'],
            'client_city' => ['required', 'string', 'max:255'],
            'treatment_name' => ['required', 'string', 'max:255'],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'review_text' => ['required', 'string'],
            'date_label' => ['required', 'string', 'max:100'],
            'avatar_url' => ['nullable', 'string', 'max:500'],
            'avatar_file' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:4096'],
            'is_featured' => ['nullable', 'boolean'],
        ]);

        $avatarUrl = $validated['avatar_url'] ?? 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=200&q=80';

        if ($request->hasFile('avatar_file')) {
            $file = $request->file('avatar_file');
            $filename = time().'-'.Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)).'.'.$file->getClientOriginalExtension();
            $destination = public_path('images/uploads/avatars');
            if (! file_exists($destination)) {
                mkdir($destination, 0755, true);
            }
            $file->move($destination, $filename);
            $avatarUrl = '/images/uploads/avatars/'.$filename;
        }

        Testimonial::create([
            'client_name' => $validated['client_name'],
            'client_city' => $validated['client_city'],
            'treatment_name' => $validated['treatment_name'],
            'rating' => $validated['rating'],
            'review_text' => $validated['review_text'],
            'date_label' => $validated['date_label'],
            'avatar_url' => $avatarUrl,
            'is_featured' => $request->boolean('is_featured', true),
        ]);

        return redirect()->route('admin.testimonials.index')
            ->with('success', 'Client review from '.$validated['client_name'].' added successfully.');
    }

    /**
     * Show form for editing testimonial.
     */
    public function edit(Testimonial $testimonial): View
    {
        return view('admin.testimonials.edit', compact('testimonial'));
    }

    /**
     * Update specified testimonial.
     */
    public function update(Request $request, Testimonial $testimonial): RedirectResponse
    {
        $validated = $request->validate([
            'client_name' => ['required', 'string', 'max:255'],
            'client_city' => ['required', 'string', 'max:255'],
            'treatment_name' => ['required', 'string', 'max:255'],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'review_text' => ['required', 'string'],
            'date_label' => ['required', 'string', 'max:100'],
            'avatar_url' => ['nullable', 'string', 'max:500'],
            'avatar_file' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:4096'],
            'is_featured' => ['nullable', 'boolean'],
        ]);

        $avatarUrl = $testimonial->avatar_url;

        if ($request->hasFile('avatar_file')) {
            $file = $request->file('avatar_file');
            $filename = time().'-'.Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)).'.'.$file->getClientOriginalExtension();
            $destination = public_path('images/uploads/avatars');
            if (! file_exists($destination)) {
                mkdir($destination, 0755, true);
            }
            $file->move($destination, $filename);
            $avatarUrl = '/images/uploads/avatars/'.$filename;
        } elseif ($request->filled('avatar_url')) {
            $avatarUrl = $validated['avatar_url'];
        }

        $testimonial->update([
            'client_name' => $validated['client_name'],
            'client_city' => $validated['client_city'],
            'treatment_name' => $validated['treatment_name'],
            'rating' => $validated['rating'],
            'review_text' => $validated['review_text'],
            'date_label' => $validated['date_label'],
            'avatar_url' => $avatarUrl,
            'is_featured' => $request->boolean('is_featured'),
        ]);

        return redirect()->route('admin.testimonials.index')
            ->with('success', 'Review from '.$testimonial->client_name.' updated.');
    }

    /**
     * Delete testimonial.
     */
    public function destroy(Testimonial $testimonial): RedirectResponse
    {
        $name = $testimonial->client_name;
        $testimonial->delete();

        return redirect()->route('admin.testimonials.index')
            ->with('success', 'Review from '.$name.' deleted.');
    }

    /**
     * Toggle featured status.
     */
    public function toggleFeatured(Testimonial $testimonial): RedirectResponse
    {
        $testimonial->update(['is_featured' => ! $testimonial->is_featured]);

        return back()->with('success', 'Featured review toggle updated.');
    }
}
