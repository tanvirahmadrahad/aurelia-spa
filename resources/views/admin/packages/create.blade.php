@extends('layouts.admin')

@section('title', 'Create Membership Package')
@section('header_title', 'New Membership Plan')
@section('header_subtitle', 'Create a monthly subscription package with custom privileges')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="bg-white p-8 rounded-3xl border border-[#EDE4D3] shadow-sm">
        <form action="{{ route('admin.packages.store') }}" method="POST" class="space-y-6">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <!-- Package Name -->
                <div>
                    <label for="name" class="block text-xs uppercase tracking-wider font-semibold text-[#7A6E5F] mb-2">Package Name *</label>
                    <input type="text" name="name" id="name" value="{{ old('name') }}" required placeholder="e.g. Sumi VIP Radiance"
                           class="w-full px-4 py-2.5 rounded-xl border border-[#EDE4D3] text-sm focus:outline-none focus:border-[#C5A880] focus:ring-1 focus:ring-[#C5A880]">
                </div>

                <!-- Monthly Price -->
                <div>
                    <label for="monthly_price" class="block text-xs uppercase tracking-wider font-semibold text-[#7A6E5F] mb-2">Monthly Fee (BDT ৳) *</label>
                    <input type="number" step="0.01" name="monthly_price" id="monthly_price" value="{{ old('monthly_price') }}" required placeholder="7500.00"
                           class="w-full px-4 py-2.5 rounded-xl border border-[#EDE4D3] text-sm focus:outline-none focus:border-[#C5A880] focus:ring-1 focus:ring-[#C5A880]">
                </div>

                <!-- Billing Period -->
                <div>
                    <label for="billing_period" class="block text-xs uppercase tracking-wider font-semibold text-[#7A6E5F] mb-2">Billing Period Label *</label>
                    <input type="text" name="billing_period" id="billing_period" value="{{ old('billing_period', 'per month') }}" required
                           class="w-full px-4 py-2.5 rounded-xl border border-[#EDE4D3] text-sm focus:outline-none focus:border-[#C5A880] focus:ring-1 focus:ring-[#C5A880]">
                </div>

                <!-- Badge -->
                <div>
                    <label for="badge" class="block text-xs uppercase tracking-wider font-semibold text-[#7A6E5F] mb-2">Promotional Badge</label>
                    <input type="text" name="badge" id="badge" value="{{ old('badge') }}" placeholder="e.g. Most Popular, VIP Sanctuary"
                           class="w-full px-4 py-2.5 rounded-xl border border-[#EDE4D3] text-sm focus:outline-none focus:border-[#C5A880] focus:ring-1 focus:ring-[#C5A880]">
                </div>
            </div>

            <!-- Subtitle -->
            <div>
                <label for="subtitle" class="block text-xs uppercase tracking-wider font-semibold text-[#7A6E5F] mb-2">Subtitle / Summary *</label>
                <input type="text" name="subtitle" id="subtitle" value="{{ old('subtitle') }}" required placeholder="Complete monthly head-to-toe hair, skin & nail luxury"
                       class="w-full px-4 py-2.5 rounded-xl border border-[#EDE4D3] text-sm focus:outline-none focus:border-[#C5A880] focus:ring-1 focus:ring-[#C5A880]">
            </div>

            <!-- Perks -->
            <div>
                <label for="perks_raw" class="block text-xs uppercase tracking-wider font-semibold text-[#7A6E5F] mb-2">Included Perks (One privilege per line) *</label>
                <textarea name="perks_raw" id="perks_raw" rows="5" required placeholder="One monthly Clinical Hydra Facial session&#10;One full Menicure-Pedicure with herbal bath&#10;15% flat savings on all cosmetics"
                          class="w-full px-4 py-2.5 rounded-xl border border-[#EDE4D3] text-sm font-mono focus:outline-none focus:border-[#C5A880] focus:ring-1 focus:ring-[#C5A880]">{{ old('perks_raw') }}</textarea>
            </div>

            <!-- Is Popular -->
            <div class="pt-2">
                <label class="flex items-center gap-2 cursor-pointer text-sm font-medium text-[#1A2C24]">
                    <input type="checkbox" name="is_popular" value="1" {{ old('is_popular') ? 'checked' : '' }}
                           class="w-4 h-4 rounded text-[#1A2C24] border-[#EDE4D3] focus:ring-[#C5A880]">
                    <span>Highlight as Popular / Recommended Choice</span>
                </label>
            </div>

            <!-- Actions -->
            <div class="flex items-center justify-end gap-3 pt-6 border-t border-[#EDE4D3]">
                <a href="{{ route('admin.packages.index') }}" class="px-5 py-2.5 rounded-xl border border-[#EDE4D3] text-xs font-semibold text-[#7A6E5F] hover:bg-[#FAF7F2] transition">
                    Cancel
                </a>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#1A2C24] text-white text-xs font-semibold uppercase tracking-wider hover:bg-[#233A30] transition shadow-sm">
                    Create Package
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
