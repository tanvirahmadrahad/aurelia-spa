<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GalleryItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AdminGalleryController extends Controller
{
    /**
     * Display a listing of gallery portfolio items.
     */
    public function index(): View
    {
        $items = GalleryItem::orderBy('display_order')->get();

        return view('admin.gallery.index', compact('items'));
    }

    /**
     * Store a newly created gallery item.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category_slug' => ['required', 'string', 'in:all,hair,makeup,skin,nails-spa,sanctuary'],
            'caption' => ['nullable', 'string', 'max:500'],
            'display_order' => ['required', 'integer', 'min:0'],
            'image_url' => ['nullable', 'string', 'max:500'],
            'image_file' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:5120'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $imageUrl = $validated['image_url'] ?? '/images/services/facial.jpg';

        if ($request->hasFile('image_file')) {
            $file = $request->file('image_file');
            $filename = time().'-'.Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)).'.'.$file->getClientOriginalExtension();
            $destination = public_path('images/uploads/gallery');
            if (! file_exists($destination)) {
                mkdir($destination, 0755, true);
            }
            $file->move($destination, $filename);
            $imageUrl = '/images/uploads/gallery/'.$filename;
        }

        GalleryItem::create([
            'title' => $validated['title'],
            'category_slug' => $validated['category_slug'],
            'caption' => $validated['caption'],
            'display_order' => $validated['display_order'],
            'image_url' => $imageUrl,
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('admin.gallery.index')
            ->with('success', 'Gallery portfolio item "'.$validated['title'].'" added successfully.');
    }

    /**
     * Update specified gallery item.
     */
    public function update(Request $request, GalleryItem $gallery): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category_slug' => ['required', 'string', 'in:all,hair,makeup,skin,nails-spa,sanctuary'],
            'caption' => ['nullable', 'string', 'max:500'],
            'display_order' => ['required', 'integer', 'min:0'],
            'image_url' => ['nullable', 'string', 'max:500'],
            'image_file' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:5120'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $imageUrl = $gallery->image_url;

        if ($request->hasFile('image_file')) {
            $file = $request->file('image_file');
            $filename = time().'-'.Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)).'.'.$file->getClientOriginalExtension();
            $destination = public_path('images/uploads/gallery');
            if (! file_exists($destination)) {
                mkdir($destination, 0755, true);
            }
            $file->move($destination, $filename);
            $imageUrl = '/images/uploads/gallery/'.$filename;
        } elseif ($request->filled('image_url')) {
            $imageUrl = $validated['image_url'];
        }

        $gallery->update([
            'title' => $validated['title'],
            'category_slug' => $validated['category_slug'],
            'caption' => $validated['caption'],
            'display_order' => $validated['display_order'],
            'image_url' => $imageUrl,
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('admin.gallery.index')
            ->with('success', 'Gallery item "'.$gallery->title.'" updated.');
    }

    /**
     * Remove the specified gallery item.
     */
    public function destroy(GalleryItem $gallery): RedirectResponse
    {
        $title = $gallery->title;
        $gallery->delete();

        return redirect()->route('admin.gallery.index')
            ->with('success', 'Gallery item "'.$title.'" has been removed.');
    }

    /**
     * Toggle active state.
     */
    public function toggleActive(GalleryItem $gallery): RedirectResponse
    {
        $gallery->update(['is_active' => ! $gallery->is_active]);

        return back()->with('success', 'Visibility status updated for "'.$gallery->title.'".');
    }
}
