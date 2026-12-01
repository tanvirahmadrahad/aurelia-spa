@extends('layouts.admin')

@section('title', 'Edit Treatment — ' . $service->name)
@section('header_title', 'Edit Treatment Service')
@section('header_subtitle', 'Updating ' . $service->name)

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white p-8 rounded-3xl border border-[#EDE4D3] shadow-sm">
        <form action="{{ route('admin.services.update', $service) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <!-- Service Name -->
                <div>
                    <label for="name" class="block text-xs uppercase tracking-wider font-semibold text-[#7A6E5F] mb-2">Service Name *</label>
                    <input type="text" name="name" id="name" value="{{ old('name', $service->name) }}" required
                           class="w-full px-4 py-2.5 rounded-xl border border-[#EDE4D3] text-sm focus:outline-none focus:border-[#C5A880] focus:ring-1 focus:ring-[#C5A880]">
                </div>

                <!-- Category -->
                <div>
                    <label for="category_id" class="block text-xs uppercase tracking-wider font-semibold text-[#7A6E5F] mb-2">Category *</label>
                    <select name="category_id" id="category_id" required class="w-full px-4 py-2.5 rounded-xl border border-[#EDE4D3] text-sm focus:outline-none focus:border-[#C5A880] focus:ring-1 focus:ring-[#C5A880]">
                        <option value="">Select a Category</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ old('category_id', $service->category_id) == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Price in BDT -->
                <div>
                    <label for="price" class="block text-xs uppercase tracking-wider font-semibold text-[#7A6E5F] mb-2">Price in BDT (৳) *</label>
                    <input type="number" step="0.01" name="price" id="price" value="{{ old('price', $service->price) }}" required
                           class="w-full px-4 py-2.5 rounded-xl border border-[#EDE4D3] text-sm focus:outline-none focus:border-[#C5A880] focus:ring-1 focus:ring-[#C5A880]">
                </div>

                <!-- Duration in Minutes -->
                <div>
                    <label for="duration_minutes" class="block text-xs uppercase tracking-wider font-semibold text-[#7A6E5F] mb-2">Duration (Minutes) *</label>
                    <input type="number" name="duration_minutes" id="duration_minutes" value="{{ old('duration_minutes', $service->duration_minutes) }}" required min="5" max="600"
                           class="w-full px-4 py-2.5 rounded-xl border border-[#EDE4D3] text-sm focus:outline-none focus:border-[#C5A880] focus:ring-1 focus:ring-[#C5A880]">
                </div>
            </div>

            <!-- Tagline -->
            <div>
                <label for="tagline" class="block text-xs uppercase tracking-wider font-semibold text-[#7A6E5F] mb-2">Short Tagline *</label>
                <input type="text" name="tagline" id="tagline" value="{{ old('tagline', $service->tagline) }}" required
                       class="w-full px-4 py-2.5 rounded-xl border border-[#EDE4D3] text-sm focus:outline-none focus:border-[#C5A880] focus:ring-1 focus:ring-[#C5A880]">
            </div>

            <!-- Description -->
            <div>
                <label for="description" class="block text-xs uppercase tracking-wider font-semibold text-[#7A6E5F] mb-2">Detailed Description *</label>
                <textarea name="description" id="description" rows="4" required
                          class="w-full px-4 py-2.5 rounded-xl border border-[#EDE4D3] text-sm focus:outline-none focus:border-[#C5A880] focus:ring-1 focus:ring-[#C5A880]">{{ old('description', $service->description) }}</textarea>
            </div>

            <!-- Current Image & Upload -->
            <div class="p-4 rounded-2xl bg-[#FAF7F2] border border-[#EDE4D3] space-y-4">
                <div class="flex items-center gap-4">
                    <img src="{{ $service->image_url }}" alt="{{ $service->name }}" class="w-16 h-16 rounded-xl object-cover border border-[#EDE4D3]">
                    <div>
                        <p class="text-xs font-semibold text-[#1A2C24]">Current Service Image</p>
                        <p class="text-[11px] font-mono text-[#7A6E5F] break-all">{{ $service->image_url }}</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2 border-t border-[#EDE4D3]">
                    <div>
                        <label for="image_file" class="block text-xs uppercase tracking-wider font-semibold text-[#7A6E5F] mb-2">Replace with New File</label>
                        <input type="file" name="image_file" id="image_file" accept="image/*"
                               class="w-full text-xs text-[#7A6E5F] file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-[#1A2C24] file:text-white hover:file:bg-[#233A30]">
                    </div>
                    <div>
                        <label for="image_url" class="block text-xs uppercase tracking-wider font-semibold text-[#7A6E5F] mb-2">Or Direct Image URL</label>
                        <input type="text" name="image_url" id="image_url" value="{{ old('image_url', $service->image_url) }}"
                               class="w-full px-4 py-2.5 rounded-xl border border-[#EDE4D3] text-sm bg-white focus:outline-none focus:border-[#C5A880] focus:ring-1 focus:ring-[#C5A880]">
                    </div>
                </div>
            </div>

            <!-- Benefits -->
            <div>
                <label for="benefits_raw" class="block text-xs uppercase tracking-wider font-semibold text-[#7A6E5F] mb-2">Key Benefits (One per line)</label>
                <textarea name="benefits_raw" id="benefits_raw" rows="3"
                          class="w-full px-4 py-2.5 rounded-xl border border-[#EDE4D3] text-sm font-mono focus:outline-none focus:border-[#C5A880] focus:ring-1 focus:ring-[#C5A880]">{{ old('benefits_raw', is_array($service->benefits) ? implode("\n", $service->benefits) : '') }}</textarea>
            </div>

            <!-- Aroma Pairings -->
            <div>
                <label for="aroma_pairings_raw" class="block text-xs uppercase tracking-wider font-semibold text-[#7A6E5F] mb-2">Aroma Pairings / Ingredients (One per line)</label>
                <textarea name="aroma_pairings_raw" id="aroma_pairings_raw" rows="3"
                          class="w-full px-4 py-2.5 rounded-xl border border-[#EDE4D3] text-sm font-mono focus:outline-none focus:border-[#C5A880] focus:ring-1 focus:ring-[#C5A880]">{{ old('aroma_pairings_raw', is_array($service->aroma_pairings) ? implode("\n", $service->aroma_pairings) : '') }}</textarea>
            </div>

            <!-- Featured & Active -->
            <div class="flex items-center gap-6 pt-2">
                <label class="flex items-center gap-2 cursor-pointer text-sm font-medium text-[#1A2C24]">
                    <input type="checkbox" name="is_featured" value="1" {{ old('is_featured', $service->is_featured) ? 'checked' : '' }}
                           class="w-4 h-4 rounded text-[#1A2C24] border-[#EDE4D3] focus:ring-[#C5A880]">
                    <span>Feature on Homepage</span>
                </label>
                <label class="flex items-center gap-2 cursor-pointer text-sm font-medium text-[#1A2C24]">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', $service->is_active) ? 'checked' : '' }}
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
                    Update Treatment
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
