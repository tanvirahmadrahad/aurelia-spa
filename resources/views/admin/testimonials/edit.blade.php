@extends('layouts.admin')

@section('title', 'Edit Review — ' . $testimonial->client_name)
@section('header_title', 'Edit Client Review')
@section('header_subtitle', 'Updating feedback from ' . $testimonial->client_name)

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="bg-white p-8 rounded-3xl border border-[#EDE4D3] shadow-sm">
        <form action="{{ route('admin.testimonials.update', $testimonial) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <!-- Client Name -->
                <div>
                    <label for="client_name" class="block text-xs uppercase tracking-wider font-semibold text-[#7A6E5F] mb-2">Client Name *</label>
                    <input type="text" name="client_name" id="client_name" value="{{ old('client_name', $testimonial->client_name) }}" required
                           class="w-full px-4 py-2.5 rounded-xl border border-[#EDE4D3] text-sm focus:outline-none focus:border-[#C5A880] focus:ring-1 focus:ring-[#C5A880]">
                </div>

                <!-- Client City -->
                <div>
                    <label for="client_city" class="block text-xs uppercase tracking-wider font-semibold text-[#7A6E5F] mb-2">Location / City *</label>
                    <input type="text" name="client_city" id="client_city" value="{{ old('client_city', $testimonial->client_city) }}" required
                           class="w-full px-4 py-2.5 rounded-xl border border-[#EDE4D3] text-sm focus:outline-none focus:border-[#C5A880] focus:ring-1 focus:ring-[#C5A880]">
                </div>

                <!-- Treatment Name -->
                <div>
                    <label for="treatment_name" class="block text-xs uppercase tracking-wider font-semibold text-[#7A6E5F] mb-2">Treatment Received *</label>
                    <input type="text" name="treatment_name" id="treatment_name" value="{{ old('treatment_name', $testimonial->treatment_name) }}" required
                           class="w-full px-4 py-2.5 rounded-xl border border-[#EDE4D3] text-sm focus:outline-none focus:border-[#C5A880] focus:ring-1 focus:ring-[#C5A880]">
                </div>

                <!-- Rating -->
                <div>
                    <label for="rating" class="block text-xs uppercase tracking-wider font-semibold text-[#7A6E5F] mb-2">Star Rating (1 to 5) *</label>
                    <select name="rating" id="rating" required class="w-full px-4 py-2.5 rounded-xl border border-[#EDE4D3] text-sm focus:outline-none focus:border-[#C5A880] focus:ring-1 focus:ring-[#C5A880]">
                        <option value="5" {{ old('rating', $testimonial->rating) == 5 ? 'selected' : '' }}>5 Stars — Outstanding</option>
                        <option value="4" {{ old('rating', $testimonial->rating) == 4 ? 'selected' : '' }}>4 Stars — Very Good</option>
                        <option value="3" {{ old('rating', $testimonial->rating) == 3 ? 'selected' : '' }}>3 Stars — Good</option>
                    </select>
                </div>
            </div>

            <!-- Date Label -->
            <div>
                <label for="date_label" class="block text-xs uppercase tracking-wider font-semibold text-[#7A6E5F] mb-2">Date Label *</label>
                <input type="text" name="date_label" id="date_label" value="{{ old('date_label', $testimonial->date_label) }}" required
                       class="w-full px-4 py-2.5 rounded-xl border border-[#EDE4D3] text-sm focus:outline-none focus:border-[#C5A880] focus:ring-1 focus:ring-[#C5A880]">
            </div>

            <!-- Review Text -->
            <div>
                <label for="review_text" class="block text-xs uppercase tracking-wider font-semibold text-[#7A6E5F] mb-2">Review Testimonial Text *</label>
                <textarea name="review_text" id="review_text" rows="4" required
                          class="w-full px-4 py-2.5 rounded-xl border border-[#EDE4D3] text-sm focus:outline-none focus:border-[#C5A880] focus:ring-1 focus:ring-[#C5A880]">{{ old('review_text', $testimonial->review_text) }}</textarea>
            </div>

            <!-- Current Avatar & Upload -->
            <div class="p-4 rounded-2xl bg-[#FAF7F2] border border-[#EDE4D3] space-y-4">
                <div class="flex items-center gap-4">
                    <img src="{{ $testimonial->avatar_url }}" alt="{{ $testimonial->client_name }}" class="w-14 h-14 rounded-full object-cover border border-[#EDE4D3]">
                    <div>
                        <p class="text-xs font-semibold text-[#1A2C24]">Current Client Photo</p>
                        <p class="text-[11px] font-mono text-[#7A6E5F] break-all">{{ $testimonial->avatar_url }}</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2 border-t border-[#EDE4D3]">
                    <div>
                        <label for="avatar_file" class="block text-xs uppercase tracking-wider font-semibold text-[#7A6E5F] mb-2">Upload Replacement Photo</label>
                        <input type="file" name="avatar_file" id="avatar_file" accept="image/*"
                               class="w-full text-xs text-[#7A6E5F] file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-[#1A2C24] file:text-white hover:file:bg-[#233A30]">
                    </div>
                    <div>
                        <label for="avatar_url" class="block text-xs uppercase tracking-wider font-semibold text-[#7A6E5F] mb-2">Or Image URL</label>
                        <input type="text" name="avatar_url" id="avatar_url" value="{{ old('avatar_url', $testimonial->avatar_url) }}"
                               class="w-full px-4 py-2.5 rounded-xl border border-[#EDE4D3] text-sm bg-white focus:outline-none focus:border-[#C5A880] focus:ring-1 focus:ring-[#C5A880]">
                    </div>
                </div>
            </div>

            <!-- Featured Toggle -->
            <div class="pt-2">
                <label class="flex items-center gap-2 cursor-pointer text-sm font-medium text-[#1A2C24]">
                    <input type="checkbox" name="is_featured" value="1" {{ old('is_featured', $testimonial->is_featured) ? 'checked' : '' }}
                           class="w-4 h-4 rounded text-[#1A2C24] border-[#EDE4D3] focus:ring-[#C5A880]">
                    <span>Feature this testimonial on the homepage</span>
                </label>
            </div>

            <!-- Actions -->
            <div class="flex items-center justify-end gap-3 pt-6 border-t border-[#EDE4D3]">
                <a href="{{ route('admin.testimonials.index') }}" class="px-5 py-2.5 rounded-xl border border-[#EDE4D3] text-xs font-semibold text-[#7A6E5F] hover:bg-[#FAF7F2] transition">
                    Cancel
                </a>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#1A2C24] text-white text-xs font-semibold uppercase tracking-wider hover:bg-[#233A30] transition shadow-sm">
                    Update Review
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
