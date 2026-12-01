@extends('layouts.admin')

@section('title', 'Add Specialist')
@section('header_title', 'Register New Specialist')
@section('header_subtitle', 'Add a master cosmetologist, hair artist, or esthetician to the team')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="bg-white p-8 rounded-3xl border border-[#EDE4D3] shadow-sm">
        <form action="{{ route('admin.specialists.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <!-- Name -->
                <div>
                    <label for="name" class="block text-xs uppercase tracking-wider font-semibold text-[#7A6E5F] mb-2">Full Name *</label>
                    <input type="text" name="name" id="name" value="{{ old('name') }}" required placeholder="e.g. Sumi Rahman"
                           class="w-full px-4 py-2.5 rounded-xl border border-[#EDE4D3] text-sm focus:outline-none focus:border-[#C5A880] focus:ring-1 focus:ring-[#C5A880]">
                </div>

                <!-- Professional Title -->
                <div>
                    <label for="title" class="block text-xs uppercase tracking-wider font-semibold text-[#7A6E5F] mb-2">Professional Title *</label>
                    <input type="text" name="title" id="title" value="{{ old('title') }}" required placeholder="e.g. Master Cosmetologist & Founder"
                           class="w-full px-4 py-2.5 rounded-xl border border-[#EDE4D3] text-sm focus:outline-none focus:border-[#C5A880] focus:ring-1 focus:ring-[#C5A880]">
                </div>

                <!-- Experience Years -->
                <div>
                    <label for="experience_years" class="block text-xs uppercase tracking-wider font-semibold text-[#7A6E5F] mb-2">Years of Experience *</label>
                    <input type="number" name="experience_years" id="experience_years" value="{{ old('experience_years', 5) }}" required min="0" max="60"
                           class="w-full px-4 py-2.5 rounded-xl border border-[#EDE4D3] text-sm focus:outline-none focus:border-[#C5A880] focus:ring-1 focus:ring-[#C5A880]">
                </div>

                <!-- Rating -->
                <div>
                    <label for="rating" class="block text-xs uppercase tracking-wider font-semibold text-[#7A6E5F] mb-2">Rating (1.0 to 5.0) *</label>
                    <input type="number" step="0.1" name="rating" id="rating" value="{{ old('rating', '5.0') }}" required min="1" max="5"
                           class="w-full px-4 py-2.5 rounded-xl border border-[#EDE4D3] text-sm focus:outline-none focus:border-[#C5A880] focus:ring-1 focus:ring-[#C5A880]">
                </div>
            </div>

            <!-- Bio -->
            <div>
                <label for="bio" class="block text-xs uppercase tracking-wider font-semibold text-[#7A6E5F] mb-2">Professional Biography *</label>
                <textarea name="bio" id="bio" rows="4" required placeholder="Describe their mastery, credentials, and salon artistry..."
                          class="w-full px-4 py-2.5 rounded-xl border border-[#EDE4D3] text-sm focus:outline-none focus:border-[#C5A880] focus:ring-1 focus:ring-[#C5A880]">{{ old('bio') }}</textarea>
            </div>

            <!-- Specialties -->
            <div>
                <label for="specialties_raw" class="block text-xs uppercase tracking-wider font-semibold text-[#7A6E5F] mb-2">Specialties (Comma or newline separated)</label>
                <input type="text" name="specialties_raw" id="specialties_raw" value="{{ old('specialties_raw') }}" placeholder="Signature Make-up, Hydra Facial, Hair Rebonding"
                       class="w-full px-4 py-2.5 rounded-xl border border-[#EDE4D3] text-sm focus:outline-none focus:border-[#C5A880] focus:ring-1 focus:ring-[#C5A880]">
            </div>

            <!-- Photo Upload & URL -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 p-4 rounded-2xl bg-[#FAF7F2] border border-[#EDE4D3]">
                <div>
                    <label for="photo_file" class="block text-xs uppercase tracking-wider font-semibold text-[#7A6E5F] mb-2">Upload Portrait Photo</label>
                    <input type="file" name="photo_file" id="photo_file" accept="image/*"
                           class="w-full text-xs text-[#7A6E5F] file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-[#1A2C24] file:text-white hover:file:bg-[#233A30]">
                </div>
                <div>
                    <label for="photo_url" class="block text-xs uppercase tracking-wider font-semibold text-[#7A6E5F] mb-2">Or Photo URL / Path</label>
                    <input type="text" name="photo_url" id="photo_url" value="{{ old('photo_url') }}" placeholder="/images/therapists/sumi-rahman.jpg"
                           class="w-full px-4 py-2.5 rounded-xl border border-[#EDE4D3] text-sm bg-white focus:outline-none focus:border-[#C5A880] focus:ring-1 focus:ring-[#C5A880]">
                </div>
            </div>

            <!-- Availability -->
            <div class="pt-2">
                <label class="flex items-center gap-2 cursor-pointer text-sm font-medium text-[#1A2C24]">
                    <input type="checkbox" name="is_available" value="1" {{ old('is_available', true) ? 'checked' : '' }}
                           class="w-4 h-4 rounded text-[#1A2C24] border-[#EDE4D3] focus:ring-[#C5A880]">
                    <span>Currently Available for Guest Bookings</span>
                </label>
            </div>

            <!-- Actions -->
            <div class="flex items-center justify-end gap-3 pt-6 border-t border-[#EDE4D3]">
                <a href="{{ route('admin.specialists.index') }}" class="px-5 py-2.5 rounded-xl border border-[#EDE4D3] text-xs font-semibold text-[#7A6E5F] hover:bg-[#FAF7F2] transition">
                    Cancel
                </a>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#1A2C24] text-white text-xs font-semibold uppercase tracking-wider hover:bg-[#233A30] transition shadow-sm">
                    Save Specialist
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
