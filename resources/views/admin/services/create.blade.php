@extends('layouts.admin')

@section('title', 'Add New Treatment Service')
@section('header_title', 'Add New Treatment')
@section('header_subtitle', 'Create a new beauty, hair, facial, or spa service')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white p-8 rounded-3xl border border-[#EDE4D3] shadow-sm">
        <form action="{{ route('admin.services.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <!-- Service Name -->
                <div>
                    <label for="name" class="block text-xs uppercase tracking-wider font-semibold text-[#7A6E5F] mb-2">Service Name *</label>
                    <input type="text" name="name" id="name" value="{{ old('name') }}" required placeholder="e.g. Eyebrows Threading"
                           class="w-full px-4 py-2.5 rounded-xl border border-[#EDE4D3] text-sm focus:outline-none focus:border-[#C5A880] focus:ring-1 focus:ring-[#C5A880]">
                </div>

                <!-- Category -->
                <div>
                    <label for="category_id" class="block text-xs uppercase tracking-wider font-semibold text-[#7A6E5F] mb-2">Category *</label>
                    <select name="category_id" id="category_id" required class="w-full px-4 py-2.5 rounded-xl border border-[#EDE4D3] text-sm focus:outline-none focus:border-[#C5A880] focus:ring-1 focus:ring-[#C5A880]">
                        <option value="">Select a Category</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Price in BDT -->
                <div>
                    <label for="price" class="block text-xs uppercase tracking-wider font-semibold text-[#7A6E5F] mb-2">Price in BDT (৳) *</label>
                    <input type="number" step="0.01" name="price" id="price" value="{{ old('price') }}" required placeholder="e.g. 150.00"
                           class="w-full px-4 py-2.5 rounded-xl border border-[#EDE4D3] text-sm focus:outline-none focus:border-[#C5A880] focus:ring-1 focus:ring-[#C5A880]">
                </div>

                <!-- Duration in Minutes -->
                <div>
                    <label for="duration_minutes" class="block text-xs uppercase tracking-wider font-semibold text-[#7A6E5F] mb-2">Duration (Minutes) *</label>
                    <input type="number" name="duration_minutes" id="duration_minutes" value="{{ old('duration_minutes', 45) }}" required min="5" max="600"
                           class="w-full px-4 py-2.5 rounded-xl border border-[#EDE4D3] text-sm focus:outline-none focus:border-[#C5A880] focus:ring-1 focus:ring-[#C5A880]">
                </div>
            </div>

            <!-- Tagline -->
            <div>
                <label for="tagline" class="block text-xs uppercase tracking-wider font-semibold text-[#7A6E5F] mb-2">Short Tagline *</label>
                <input type="text" name="tagline" id="tagline" value="{{ old('tagline') }}" required placeholder="e.g. Precision arch definition and clean facial framing"
                       class="w-full px-4 py-2.5 rounded-xl border border-[#EDE4D3] text-sm focus:outline-none focus:border-[#C5A880] focus:ring-1 focus:ring-[#C5A880]">
            </div>

            <!-- Description -->
            <div>
                <label for="description" class="block text-xs uppercase tracking-wider font-semibold text-[#7A6E5F] mb-2">Detailed Description *</label>
                <textarea name="description" id="description" rows="4" required placeholder="Describe the luxury experience, techniques, and results..."
                          class="w-full px-4 py-2.5 rounded-xl border border-[#EDE4D3] text-sm focus:outline-none focus:border-[#C5A880] focus:ring-1 focus:ring-[#C5A880]">{{ old('description') }}</textarea>
            </div>

            <!-- Image Upload & URL -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 p-4 rounded-2xl bg-[#FAF7F2] border border-[#EDE4D3]">
                <div>
                    <label for="image_file" class="block text-xs uppercase tracking-wider font-semibold text-[#7A6E5F] mb-2">Upload Service Image</label>
                    <input type="file" name="image_file" id="image_file" accept="image/*"
                           class="w-full text-xs text-[#7A6E5F] file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-[#1A2C24] file:text-white hover:file:bg-[#233A30]">
                    <p class="text-[11px] text-[#7A6E5F] mt-1">PNG, JPG, or WEBP up to 4MB.</p>
                </div>
                <div>
                    <label for="image_url" class="block text-xs uppercase tracking-wider font-semibold text-[#7A6E5F] mb-2">Or Image URL / Path</label>
                    <input type="text" name="image_url" id="image_url" value="{{ old('image_url') }}" placeholder="/images/services/facial.jpg"
                           class="w-full px-4 py-2.5 rounded-xl border border-[#EDE4D3] text-sm bg-white focus:outline-none focus:border-[#C5A880] focus:ring-1 focus:ring-[#C5A880]">
                    <p class="text-[11px] text-[#7A6E5F] mt-1">Leave empty to use default category image.</p>
                </div>
            </div>

            <!-- Benefits (One per line) -->
            <div>
                <label for="benefits_raw" class="block text-xs uppercase tracking-wider font-semibold text-[#7A6E5F] mb-2">Key Benefits (One per line)</label>
                <textarea name="benefits_raw" id="benefits_raw" rows="3" placeholder="Flawless symmetry and clean arches&#10;Gentle on sensitive skin&#10;Long lasting results"
                          class="w-full px-4 py-2.5 rounded-xl border border-[#EDE4D3] text-sm font-mono focus:outline-none focus:border-[#C5A880] focus:ring-1 focus:ring-[#C5A880]">{{ old('benefits_raw') }}</textarea>
            </div>

            <!-- Aroma Pairings (One per line) -->
            <div>
                <label for="aroma_pairings_raw" class="block text-xs uppercase tracking-wider font-semibold text-[#7A6E5F] mb-2">Aroma Pairings / Ingredients (One per line)</label>
                <textarea name="aroma_pairings_raw" id="aroma_pairings_raw" rows="3" placeholder="Pure Rosewater Mist&#10;Organic Aloe Vera Gel&#10;Chamomile Calming Serum"
                          class="w-full px-4 py-2.5 rounded-xl border border-[#EDE4D3] text-sm font-mono focus:outline-none focus:border-[#C5A880] focus:ring-1 focus:ring-[#C5A880]">{{ old('aroma_pairings_raw') }}</textarea>
            </div>

            <!-- Featured & Active Checkboxes -->
            <div class="flex items-center gap-6 pt-2">
                <label class="flex items-center gap-2 cursor-pointer text-sm font-medium text-[#1A2C24]">
                    <input type="checkbox" name="is_featured" value="1" {{ old('is_featured') ? 'checked' : '' }}
                           class="w-4 h-4 rounded text-[#1A2C24] border-[#EDE4D3] focus:ring-[#C5A880]">
                    <span>Feature on Homepage</span>
                </label>
                <label class="flex items-center gap-2 cursor-pointer text-sm font-medium text-[#1A2C24]">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }}
                           class="w-4 h-4 rounded text-[#1A2C24] border-[#EDE4D3] focus:ring-[#C5A880]">
                    <span>Active in Online Catalog</span>
                </label>
            </div>

            <!-- Actions -->
            <div class="flex items-center justify-end gap-3 pt-6 border-t border-[#EDE4D3]">
                <a href="{{ route('admin.services.index') }}" class="px-5 py-2.5 rounded-xl border border-[#EDE4D3] text-xs font-semibold text-[#7A6E5F] hover:bg-[#FAF7F2] transition">
                    Cancel
                </a>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#1A2C24] text-white text-xs font-semibold uppercase tracking-wider hover:bg-[#233A30] transition shadow-sm">
                    Save Service
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
