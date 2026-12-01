@extends('layouts.admin')

@section('title', 'Gallery & Portfolio Management')
@section('header_title', 'Sanctuary Portfolio Gallery')
@section('header_subtitle', 'Upload and curate visual transformations, bridal glamour, and salon spaces')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

    <!-- Gallery Grid (Left 2 cols) -->
    <div class="lg:col-span-2 space-y-4">
        <div class="bg-white rounded-3xl border border-[#EDE4D3] shadow-sm p-6">
            <div class="flex items-center justify-between pb-4 border-b border-[#EDE4D3]">
                <div>
                    <h2 class="font-serif font-bold text-base text-[#1A2C24]">Showcase Portfolio</h2>
                    <p class="text-xs text-[#7A6E5F]">Displayed live on the website gallery portal</p>
                </div>
                <span class="px-3 py-1 rounded-full text-xs font-semibold bg-[#FAF7F2] border border-[#EDE4D3] text-[#1A2C24]">
                    {{ $items->count() }} Photos
                </span>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 mt-6">
                @forelse($items as $item)
                    <div class="rounded-2xl border border-[#EDE4D3] overflow-hidden bg-[#FAF7F2]/50 hover:shadow-md transition flex flex-col justify-between">
                        <div>
                            <div class="relative h-44 bg-[#EAE2D5] overflow-hidden group">
                                <img src="{{ $item->image_url }}" alt="{{ $item->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                <div class="absolute top-3 left-3">
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-[#1A2C24]/90 backdrop-blur-sm text-[#C5A880]">
                                        {{ ucfirst($item->category_slug) }}
                                    </span>
                                </div>
                                <div class="absolute top-3 right-3">
                                    <span class="w-6 h-6 rounded-full bg-white/90 backdrop-blur-sm text-xs font-bold text-[#1A2C24] flex items-center justify-center shadow-xs">
                                        {{ $item->display_order }}
                                    </span>
                                </div>
                            </div>

                            <div class="p-4 space-y-1">
                                <h3 class="font-bold text-sm text-[#1A2C24]">{{ $item->title }}</h3>
                                @if($item->caption)
                                    <p class="text-xs text-[#7A6E5F] line-clamp-2">{{ $item->caption }}</p>
                                @endif
                            </div>
                        </div>

                        <div class="p-4 pt-2 border-t border-[#EDE4D3] flex items-center justify-between">
                            <form action="{{ route('admin.gallery.toggle-active', $item) }}" method="POST">
                                @csrf
                                <button type="submit" class="px-2.5 py-1 rounded-full text-xs font-semibold border transition {{ $item->is_active ? 'bg-emerald-100 text-emerald-800 border-emerald-300' : 'bg-gray-100 text-gray-600 border-gray-200' }}">
                                    {{ $item->is_active ? 'Visible' : 'Hidden' }}
                                </button>
                            </form>

                            <div class="inline-flex items-center gap-1">
                                <!-- Quick Edit Dropdown/Details -->
                                <details class="relative">
                                    <summary class="p-1.5 text-[#7A6E5F] hover:text-[#1A2C24] hover:bg-[#EDE4D3] rounded-lg cursor-pointer list-none">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                                    </summary>
                                    <div class="absolute right-0 bottom-full mb-2 w-72 bg-white p-4 rounded-2xl border border-[#EDE4D3] shadow-xl z-20">
                                        <form action="{{ route('admin.gallery.update', $item) }}" method="POST" enctype="multipart/form-data" class="space-y-3">
                                            @csrf
                                            @method('PUT')
                                            <div>
                                                <label class="block text-[10px] uppercase font-bold text-[#7A6E5F] mb-1">Title</label>
                                                <input type="text" name="title" value="{{ $item->title }}" required class="w-full px-3 py-1.5 rounded-lg border border-[#EDE4D3] text-xs">
                                            </div>
                                            <div>
                                                <label class="block text-[10px] uppercase font-bold text-[#7A6E5F] mb-1">Category</label>
                                                <select name="category_slug" class="w-full px-3 py-1.5 rounded-lg border border-[#EDE4D3] text-xs">
                                                    <option value="hair" {{ $item->category_slug === 'hair' ? 'selected' : '' }}>Hair &amp; Rebonding</option>
                                                    <option value="makeup" {{ $item->category_slug === 'makeup' ? 'selected' : '' }}>Make-up &amp; Glamour</option>
                                                    <option value="skin" {{ $item->category_slug === 'skin' ? 'selected' : '' }}>Facial &amp; Skincare</option>
                                                    <option value="nails-spa" {{ $item->category_slug === 'nails-spa' ? 'selected' : '' }}>Nails &amp; Spa</option>
                                                    <option value="sanctuary" {{ $item->category_slug === 'sanctuary' ? 'selected' : '' }}>Sanctuary Spaces</option>
                                                </select>
                                            </div>
                                            <div>
                                                <label class="block text-[10px] uppercase font-bold text-[#7A6E5F] mb-1">Display Order</label>
                                                <input type="number" name="display_order" value="{{ $item->display_order }}" required class="w-full px-3 py-1.5 rounded-lg border border-[#EDE4D3] text-xs">
                                            </div>
                                            <div>
                                                <label class="block text-[10px] uppercase font-bold text-[#7A6E5F] mb-1">Replace Image File</label>
                                                <input type="file" name="image_file" accept="image/*" class="w-full text-[11px] text-[#7A6E5F]">
                                            </div>
                                            <input type="hidden" name="is_active" value="{{ $item->is_active ? '1' : '0' }}">
                                            <button type="submit" class="w-full py-2 bg-[#1A2C24] text-white text-xs font-semibold rounded-lg hover:bg-[#233A30]">
                                                Save Changes
                                            </button>
                                        </form>
                                    </div>
                                </details>

                                <form action="{{ route('admin.gallery.destroy', $item) }}" method="POST" onsubmit="return confirm('Remove gallery item {{ $item->title }}?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-1.5 text-rose-600 hover:text-rose-800 hover:bg-rose-50 rounded-lg transition" title="Delete image">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-2 py-12 text-center text-sm text-[#7A6E5F]">
                        No gallery portfolio items added yet.
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Upload Form (Right 1 col) -->
    <div class="lg:col-span-1">
        <div class="bg-white p-6 rounded-3xl border border-[#EDE4D3] shadow-sm sticky top-28">
            <h2 class="font-serif font-bold text-base text-[#1A2C24] mb-1">Upload New Photo</h2>
            <p class="text-xs text-[#7A6E5F] mb-5">Add a new beauty transformation to the gallery</p>

            <form action="{{ route('admin.gallery.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf

                <div>
                    <label for="title" class="block text-xs uppercase tracking-wider font-semibold text-[#7A6E5F] mb-1.5">Photo Title *</label>
                    <input type="text" name="title" id="title" value="{{ old('title') }}" required placeholder="e.g. Japanese Silk Rebonding"
                           class="w-full px-4 py-2.5 rounded-xl border border-[#EDE4D3] text-sm focus:outline-none focus:border-[#C5A880] focus:ring-1 focus:ring-[#C5A880]">
                </div>

                <div>
                    <label for="category_slug" class="block text-xs uppercase tracking-wider font-semibold text-[#7A6E5F] mb-1.5">Category Section *</label>
                    <select name="category_slug" id="category_slug" required class="w-full px-4 py-2.5 rounded-xl border border-[#EDE4D3] text-sm focus:outline-none focus:border-[#C5A880] focus:ring-1 focus:ring-[#C5A880]">
                        <option value="hair" {{ old('category_slug') === 'hair' ? 'selected' : '' }}>Hair &amp; Rebonding</option>
                        <option value="makeup" {{ old('category_slug') === 'makeup' ? 'selected' : '' }}>Make-up &amp; Glamour</option>
                        <option value="skin" {{ old('category_slug') === 'skin' ? 'selected' : '' }}>Facial &amp; Skincare</option>
                        <option value="nails-spa" {{ old('category_slug') === 'nails-spa' ? 'selected' : '' }}>Nails &amp; Spa</option>
                        <option value="sanctuary" {{ old('category_slug') === 'sanctuary' ? 'selected' : '' }}>Sanctuary Spaces</option>
                    </select>
                </div>

                <div>
                    <label for="display_order" class="block text-xs uppercase tracking-wider font-semibold text-[#7A6E5F] mb-1.5">Display Priority *</label>
                    <input type="number" name="display_order" id="display_order" value="{{ old('display_order', $items->max('display_order') + 1) }}" required min="0"
                           class="w-full px-4 py-2.5 rounded-xl border border-[#EDE4D3] text-sm focus:outline-none focus:border-[#C5A880] focus:ring-1 focus:ring-[#C5A880]">
                </div>

                <div>
                    <label for="image_file" class="block text-xs uppercase tracking-wider font-semibold text-[#7A6E5F] mb-1.5">Upload Image File</label>
                    <input type="file" name="image_file" id="image_file" accept="image/*"
                           class="w-full text-xs text-[#7A6E5F] file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-[#1A2C24] file:text-white hover:file:bg-[#233A30]">
                    <p class="text-[11px] text-[#7A6E5F] mt-1">PNG, JPG, or WEBP up to 5MB.</p>
                </div>

                <div>
                    <label for="image_url" class="block text-xs uppercase tracking-wider font-semibold text-[#7A6E5F] mb-1.5">Or Direct Image URL / Path</label>
                    <input type="text" name="image_url" id="image_url" value="{{ old('image_url') }}" placeholder="/images/services/facial.jpg"
                           class="w-full px-4 py-2.5 rounded-xl border border-[#EDE4D3] text-sm focus:outline-none focus:border-[#C5A880] focus:ring-1 focus:ring-[#C5A880]">
                </div>

                <div>
                    <label for="caption" class="block text-xs uppercase tracking-wider font-semibold text-[#7A6E5F] mb-1.5">Short Caption</label>
                    <textarea name="caption" id="caption" rows="2" placeholder="Brief visual summary..."
                              class="w-full px-4 py-2.5 rounded-xl border border-[#EDE4D3] text-sm focus:outline-none focus:border-[#C5A880] focus:ring-1 focus:ring-[#C5A880]">{{ old('caption') }}</textarea>
                </div>

                <div class="pt-1">
                    <label class="flex items-center gap-2 cursor-pointer text-xs font-medium text-[#1A2C24]">
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }}
                               class="w-4 h-4 rounded text-[#1A2C24] border-[#EDE4D3] focus:ring-[#C5A880]">
                        <span>Immediately Visible on Website</span>
                    </label>
                </div>

                <button type="submit" class="w-full py-3 rounded-xl bg-[#1A2C24] text-white text-xs font-semibold uppercase tracking-wider hover:bg-[#233A30] transition shadow-sm">
                    Upload &amp; Publish
                </button>
            </form>
        </div>
    </div>

</div>
@endsection
