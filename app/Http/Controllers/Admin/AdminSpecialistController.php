<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Therapist;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AdminSpecialistController extends Controller
{
    /**
     * Display a listing of beauticians and specialists.
     */
    public function index(Request $request): View
    {
        $query = Therapist::withCount('bookings');

        if ($request->filled('search')) {
            $term = '%'.$request->string('search').'%';
            $query->where(function ($q) use ($term): void {
                $q->where('name', 'like', $term)
                    ->orWhere('title', 'like', $term)
                    ->orWhere('bio', 'like', $term);
            });
        }

        if ($request->filled('status')) {
            if ($request->status === 'available') {
                $query->where('is_available', true);
            } elseif ($request->status === 'unavailable') {
                $query->where('is_available', false);
            }
        }

        $specialists = $query->orderBy('name')->paginate(12)->withQueryString();

        return view('admin.specialists.index', compact('specialists'));
    }

    /**
     * Show form for creating a new specialist.
     */
    public function create(): View
    {
        return view('admin.specialists.create');
    }

    /**
     * Store a newly created specialist in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'title' => ['required', 'string', 'max:255'],
            'bio' => ['required', 'string'],
            'experience_years' => ['required', 'integer', 'min:0', 'max:60'],
            'rating' => ['required', 'numeric', 'min:1', 'max:5'],
            'reviews_count' => ['nullable', 'integer', 'min:0'],
            'specialties_raw' => ['nullable', 'string'],
            'photo_url' => ['nullable', 'string', 'max:500'],
            'photo_file' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:4096'],
            'is_available' => ['nullable', 'boolean'],
        ]);

        $photoUrl = $validated['photo_url'] ?? '/images/therapists/sumi-rahman.jpg';

        if ($request->hasFile('photo_file')) {
            $file = $request->file('photo_file');
            $filename = time().'-'.Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)).'.'.$file->getClientOriginalExtension();
            $destination = public_path('images/uploads/therapists');
            if (! file_exists($destination)) {
                mkdir($destination, 0755, true);
            }
            $file->move($destination, $filename);
            $photoUrl = '/images/uploads/therapists/'.$filename;
        }

        $specialties = $this->parseSpecialties($request->input('specialties_raw'));

        Therapist::create([
            'name' => $validated['name'],
            'title' => $validated['title'],
            'bio' => $validated['bio'],
            'photo_url' => $photoUrl,
            'experience_years' => $validated['experience_years'],
            'rating' => $validated['rating'],
            'reviews_count' => $validated['reviews_count'] ?? 0,
            'specialties' => $specialties,
            'is_available' => $request->boolean('is_available', true),
        ]);

        return redirect()->route('admin.specialists.index')
            ->with('success', 'Specialist "'.$validated['name'].'" added successfully.');
    }

    /**
     * Show form for editing the specified specialist.
     */
    public function edit(Therapist $specialist): View
    {
        return view('admin.specialists.edit', compact('specialist'));
    }

    /**
     * Update the specified specialist in storage.
     */
    public function update(Request $request, Therapist $specialist): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'title' => ['required', 'string', 'max:255'],
            'bio' => ['required', 'string'],
            'experience_years' => ['required', 'integer', 'min:0', 'max:60'],
            'rating' => ['required', 'numeric', 'min:1', 'max:5'],
            'reviews_count' => ['nullable', 'integer', 'min:0'],
            'specialties_raw' => ['nullable', 'string'],
            'photo_url' => ['nullable', 'string', 'max:500'],
            'photo_file' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:4096'],
            'is_available' => ['nullable', 'boolean'],
        ]);

        $photoUrl = $specialist->photo_url;

        if ($request->hasFile('photo_file')) {
            $file = $request->file('photo_file');
            $filename = time().'-'.Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)).'.'.$file->getClientOriginalExtension();
            $destination = public_path('images/uploads/therapists');
            if (! file_exists($destination)) {
                mkdir($destination, 0755, true);
            }
            $file->move($destination, $filename);
            $photoUrl = '/images/uploads/therapists/'.$filename;
        } elseif ($request->filled('photo_url')) {
            $photoUrl = $validated['photo_url'];
        }

        $specialties = $this->parseSpecialties($request->input('specialties_raw'));

        $specialist->update([
            'name' => $validated['name'],
            'title' => $validated['title'],
            'bio' => $validated['bio'],
            'photo_url' => $photoUrl,
            'experience_years' => $validated['experience_years'],
            'rating' => $validated['rating'],
            'reviews_count' => $validated['reviews_count'] ?? $specialist->reviews_count,
            'specialties' => $specialties,
            'is_available' => $request->boolean('is_available'),
        ]);

        return redirect()->route('admin.specialists.index')
            ->with('success', 'Specialist profile for "'.$specialist->name.'" updated.');
    }

    /**
     * Remove the specified specialist from storage.
     */
    public function destroy(Therapist $specialist): RedirectResponse
    {
        $name = $specialist->name;
        $specialist->delete();

        return redirect()->route('admin.specialists.index')
            ->with('success', 'Specialist "'.$name.'" has been removed.');
    }

    /**
     * Toggle availability status.
     */
    public function toggleAvailability(Therapist $specialist): RedirectResponse
    {
        $specialist->update(['is_available' => ! $specialist->is_available]);

        return back()->with('success', 'Availability updated for "'.$specialist->name.'".');
    }

    /**
     * Parse comma or newline separated specialties.
     *
     * @return list<string>
     */
    private function parseSpecialties(?string $input): array
    {
        if (empty($input)) {
            return [];
        }

        $items = preg_split('/[\r\n,]+/', $input);
        $clean = [];
        foreach ($items as $item) {
            $trimmed = trim($item);
            if (! empty($trimmed)) {
                $clean[] = $trimmed;
            }
        }

        return $clean;
    }
}
