@extends('layouts.admin')

@section('title', 'Promo Codes & Discounts')
@section('header_title', 'Promo Codes & Discount Vouchers')
@section('header_subtitle', 'Manage promotional codes, percentage discounts, guest usage limits, and redemption logs')

@section('content')
<style>
    /* Hide browser default number input spin-button arrows */
    input[type="number"]::-webkit-outer-spin-button,
    input[type="number"]::-webkit-inner-spin-button {
        -webkit-appearance: none !important;
        margin: 0 !important;
    }
    input[type="number"] {
        -moz-appearance: textfield !important;
        appearance: textfield !important;
    }
</style>
<div class="space-y-8">

    <!-- Top KPI Overview Statistics -->
    <div class="grid grid-cols-2 lg:grid-cols-5 gap-4">
        <div class="bg-white p-5 rounded-3xl border border-[#EDE4D3] shadow-sm">
            <div class="flex items-center justify-between text-xs text-[#7A6E5F] font-semibold uppercase tracking-wider mb-2">
                <span>Total Coupons</span>
                <svg class="w-4 h-4 text-[#C5A880]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
            </div>
            <div class="font-serif font-bold text-2xl text-[#1A2C24]">{{ $totalCoupons }}</div>
            <p class="text-[11px] text-[#7A6E5F] mt-1">{{ $activeCoupons }} currently active</p>
        </div>

        <div class="bg-white p-5 rounded-3xl border border-[#EDE4D3] shadow-sm">
            <div class="flex items-center justify-between text-xs text-[#7A6E5F] font-semibold uppercase tracking-wider mb-2">
                <span>Active & Live</span>
                <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <div class="font-serif font-bold text-2xl text-emerald-700">{{ $activeCoupons }}</div>
            <p class="text-[11px] text-[#7A6E5F] mt-1">Ready for checkout</p>
        </div>

        <div class="bg-white p-5 rounded-3xl border border-[#EDE4D3] shadow-sm">
            <div class="flex items-center justify-between text-xs text-[#7A6E5F] font-semibold uppercase tracking-wider mb-2">
                <span>Redemptions</span>
                <svg class="w-4 h-4 text-[#C5A880]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <div class="font-serif font-bold text-2xl text-[#1A2C24]">{{ number_format($totalRedemptions) }}</div>
            <p class="text-[11px] text-[#7A6E5F] mt-1">Times redeemed by guests</p>
        </div>

        <div class="bg-white p-5 rounded-3xl border border-[#EDE4D3] shadow-sm">
            <div class="flex items-center justify-between text-xs text-[#7A6E5F] font-semibold uppercase tracking-wider mb-2">
                <span>Total Discount</span>
                <svg class="w-4 h-4 text-[#C5A880]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <div class="font-serif font-bold text-2xl text-[#C5A880]">৳ {{ number_format($totalDiscountGiven, 0) }}</div>
            <p class="text-[11px] text-[#7A6E5F] mt-1">Total client savings</p>
        </div>

        <div class="col-span-2 lg:col-span-1 bg-white p-5 rounded-3xl border border-[#EDE4D3] shadow-sm">
            <div class="flex items-center justify-between text-xs text-[#7A6E5F] font-semibold uppercase tracking-wider mb-2">
                <span>Gross Volume</span>
                <svg class="w-4 h-4 text-[#3F6E56]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
            </div>
            <div class="font-serif font-bold text-2xl text-[#1A2C24]">৳ {{ number_format($totalRevenueWithCoupons, 0) }}</div>
            <p class="text-[11px] text-[#7A6E5F] mt-1">Sales generated via promo</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

        <!-- Left 2 Cols: Coupons List with Search & Filters -->
        <div class="lg:col-span-2 space-y-4">
            <div class="bg-white rounded-3xl border border-[#EDE4D3] shadow-sm p-6">
                
                <!-- Header & Search/Filter Controls -->
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-5 border-b border-[#EDE4D3]">
                    <div>
                        <h2 class="font-serif font-bold text-base text-[#1A2C24]">Configured Promo Vouchers</h2>
                        <p class="text-xs text-[#7A6E5F]">Available for guest redemption during online appointment checkout</p>
                    </div>

                    <!-- Search & Status Filter Form -->
                    <form method="GET" action="{{ route('admin.coupons.index') }}" class="flex items-center gap-2">
                        <div class="relative">
                            <input type="text" name="search" value="{{ $search }}" placeholder="Search by code..."
                                   class="pl-8 pr-3 py-1.5 text-xs rounded-xl border border-[#EDE4D3] focus:outline-none focus:border-[#C5A880]">
                            <svg class="w-3.5 h-3.5 text-[#7A6E5F] absolute left-2.5 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        </div>

                        <select name="status" onchange="this.form.submit()" class="text-xs py-1.5 px-3 rounded-xl border border-[#EDE4D3] bg-white text-[#1A2C24] focus:outline-none focus:border-[#C5A880]">
                            <option value="all" {{ $status === 'all' ? 'selected' : '' }}>All Status</option>
                            <option value="active" {{ $status === 'active' ? 'selected' : '' }}>Active Only</option>
                            <option value="expired" {{ $status === 'expired' ? 'selected' : '' }}>Expired</option>
                            <option value="disabled" {{ $status === 'disabled' ? 'selected' : '' }}>Disabled</option>
                        </select>
                        @if($search || $status !== 'all')
                            <a href="{{ route('admin.coupons.index') }}" class="p-1.5 text-xs text-[#7A6E5F] hover:text-[#1A2C24] rounded-lg hover:bg-[#FAF7F2]" title="Reset filters">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                            </a>
                        @endif
                    </form>
                </div>

                <!-- Coupons Rows -->
                <div class="divide-y divide-[#EDE4D3]/70 mt-3">
                    @forelse($coupons as $coupon)
                        <div class="py-5 flex flex-col sm:flex-row sm:items-start justify-between gap-4">
                            <div class="space-y-2 flex-1">
                                <!-- Top Row: Code Badge, Copy, Share Link, Discount -->
                                <div class="flex items-center gap-2.5 flex-wrap">
                                    <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-xl bg-[#1A2C24] text-[#C5A880] border border-[#3F6E56]/40 shadow-xs">
                                        <span class="font-mono font-bold text-sm tracking-wider">{{ $coupon->code }}</span>
                                        <button type="button" onclick="copyText('{{ $coupon->code }}', this)" title="Copy coupon code" class="text-white/60 hover:text-white transition p-0.5">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                                        </button>
                                    </div>

                                    <button type="button" onclick="copyText('{{ url('/booking?coupon='.$coupon->code) }}', this, 'Link Copied!')"
                                            class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-[#FAF7F2] border border-[#EDE4D3] text-[11px] font-semibold text-[#7A6E5F] hover:text-[#1A2C24] hover:border-[#C5A880] transition"
                                            title="Copy direct shareable booking URL">
                                        <svg class="w-3 h-3 text-[#C5A880]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/></svg>
                                        <span>Share Link</span>
                                    </button>

                                    <span class="text-xs font-bold text-[#1A2C24] px-2 py-0.5 rounded-md bg-[#EDE4D3]/50">
                                        @if($coupon->discount_type === 'percentage')
                                            {{ number_format($coupon->discount_value, 0) }}% Off
                                            @if($coupon->max_discount_amount)
                                                <span class="text-[10px] text-[#7A6E5F] font-normal">(Max: ৳{{ number_format($coupon->max_discount_amount, 0) }})</span>
                                            @endif
                                        @else
                                            ৳ {{ number_format($coupon->discount_value, 0) }} Flat Discount
                                        @endif
                                    </span>

                                    <!-- Status Badge -->
                                    @if(! $coupon->is_active)
                                        <span class="px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider rounded-md bg-gray-100 text-gray-600 border border-gray-200">
                                            Disabled
                                        </span>
                                    @elseif($coupon->expires_at && $coupon->expires_at->isPast())
                                        <span class="px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider rounded-md bg-rose-100 text-rose-700 border border-rose-200">
                                            Expired
                                        </span>
                                    @elseif($coupon->starts_at && $coupon->starts_at->isFuture())
                                        <span class="px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider rounded-md bg-amber-100 text-amber-800 border border-amber-200">
                                            Upcoming ({{ $coupon->starts_at->format('M d') }})
                                        </span>
                                    @else
                                        <span class="px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider rounded-md bg-emerald-100 text-emerald-800 border border-emerald-200">
                                            Active
                                        </span>
                                    @endif

                                    @if($coupon->show_in_announcement)
                                        <span class="px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider rounded-md bg-purple-100 text-purple-800 border border-purple-200" title="Visible on homepage banner">
                                            Announcement Bar
                                        </span>
                                    @endif
                                </div>

                                <!-- Metadata & Limitations Breakdown -->
                                <div class="text-xs text-[#7A6E5F] space-y-1">
                                    <div class="flex items-center gap-3 flex-wrap text-[11.5px]">
                                        <span>Min spend: <strong class="text-[#1A2C24]">৳ {{ number_format($coupon->min_spend, 2) }}</strong></span>
                                        <span>•</span>
                                        @if($coupon->expires_at)
                                            <span>Expires: <strong class="text-[#1A2C24]">{{ $coupon->expires_at->format('M d, Y h:i A') }}</strong></span>
                                        @else
                                            <span class="text-emerald-700 font-medium">No expiry date</span>
                                        @endif
                                        <span>•</span>
                                        <span>Used: <strong class="text-[#1A2C24]">{{ $coupon->times_used }}</strong>@if($coupon->usage_limit) / {{ $coupon->usage_limit }} limit @endif</span>
                                        @if($coupon->usage_limit_per_user)
                                            <span>•</span>
                                            <span>Limit: <strong class="text-[#1A2C24]">{{ $coupon->usage_limit_per_user }} time(s)/guest</strong></span>
                                        @endif
                                    </div>

                                    <!-- Tags: Category / Service / First-Time -->
                                    <div class="flex items-center gap-2 flex-wrap pt-0.5">
                                        @if($coupon->first_time_only)
                                            <span class="inline-flex items-center gap-1 text-[10.5px] px-2 py-0.5 rounded bg-amber-50 text-amber-800 border border-amber-200">
                                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                                First-Time Guests Only
                                            </span>
                                        @endif
                                        @if($coupon->category)
                                            <span class="text-[10.5px] px-2 py-0.5 rounded bg-[#FAF7F2] text-[#7A6E5F] border border-[#EDE4D3]">
                                                Category: <strong>{{ $coupon->category->name }}</strong>
                                            </span>
                                        @endif
                                        @if($coupon->service)
                                            <span class="text-[10.5px] px-2 py-0.5 rounded bg-[#FAF7F2] text-[#7A6E5F] border border-[#EDE4D3]">
                                                Ritual: <strong>{{ $coupon->service->name }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <!-- Right Actions: Logs, Edit, Clone, Toggle, Delete -->
                            <div class="flex items-center gap-1.5 shrink-0 pt-1 sm:pt-0">
                                <!-- View Logs Button -->
                                <button type="button" onclick="openLogsModal({{ $coupon->id }}, '{{ $coupon->code }}')"
                                        class="px-2.5 py-1.5 rounded-xl border border-[#EDE4D3] text-xs font-semibold text-[#1A2C24] hover:bg-[#FAF7F2] hover:border-[#C5A880] transition flex items-center gap-1 shadow-2xs"
                                        title="View redemptions and usage history">
                                    <svg class="w-3.5 h-3.5 text-[#C5A880]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/></svg>
                                    <span>Logs ({{ $coupon->bookings_count }})</span>
                                </button>

                                <!-- Edit Button -->
                                <button type="button" onclick='openEditModal(@json($coupon))'
                                        class="p-1.5 rounded-xl border border-[#EDE4D3] text-[#7A6E5F] hover:text-[#1A2C24] hover:bg-[#FAF7F2] hover:border-[#C5A880] transition"
                                        title="Edit promo code parameters">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                </button>

                                <!-- Duplicate / Clone Button -->
                                <form action="{{ route('admin.coupons.clone', $coupon) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="p-1.5 rounded-xl border border-[#EDE4D3] text-[#7A6E5F] hover:text-[#1A2C24] hover:bg-[#FAF7F2] transition" title="Clone / duplicate this coupon">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7v8a2 2 0 002 2h6M8 7V5a2 2 0 012-2h4.586a1 1 0 01.707.293l4.414 4.414a1 1 0 01.293.707V15a2 2 0 01-2 2h-2M8 7H6a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2v-2"/></svg>
                                    </button>
                                </form>

                                <!-- Toggle Active Form -->
                                <form action="{{ route('admin.coupons.toggle-active', $coupon) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="px-2.5 py-1 rounded-full text-[11px] font-semibold border transition {{ $coupon->is_active ? 'bg-emerald-50 text-emerald-800 border-emerald-300 hover:bg-emerald-100' : 'bg-gray-100 text-gray-600 border-gray-200 hover:bg-gray-200' }}">
                                        {{ $coupon->is_active ? 'Active' : 'Disabled' }}
                                    </button>
                                </form>

                                <!-- Delete Form -->
                                <form action="{{ route('admin.coupons.destroy', $coupon) }}" method="POST" onsubmit="return confirm('Remove promo coupon {{ $coupon->code }}? Past booking invoices will keep discount amounts.');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-1.5 text-rose-600 hover:text-rose-800 hover:bg-rose-50 rounded-xl transition" title="Delete coupon">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <div class="py-12 text-center text-sm text-[#7A6E5F]">
                            No promotional discount coupons matched your criteria.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Right 1 Col: Create Promo Code Form -->
        <div class="lg:col-span-1">
            <div class="bg-white p-6 rounded-3xl border border-[#EDE4D3] shadow-sm sticky top-28 space-y-5">
                <div>
                    <h2 class="font-serif font-bold text-base text-[#1A2C24]">Create Promo Code</h2>
                    <p class="text-xs text-[#7A6E5F]">Issue a new discount voucher with automated code generation and smart limitations</p>
                </div>

                <form action="{{ route('admin.coupons.store') }}" method="POST" class="space-y-4">
                    @csrf

                    <!-- Coupon Code with 1-Click Generate Button -->
                    <div>
                        <div class="flex items-center justify-between mb-1.5">
                            <label for="create_code" class="block text-xs uppercase tracking-wider font-semibold text-[#7A6E5F]">Coupon Code *</label>
                            <button type="button" onclick="generatePromoCode('create_code')" class="inline-flex items-center gap-1 text-[11px] font-bold text-[#C5A880] hover:text-[#1A2C24] transition">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                                <span>Generate Code</span>
                            </button>
                        </div>
                        <div class="relative">
                            <input type="text" name="code" id="create_code" value="{{ old('code') }}" required placeholder="e.g. SUMI2026, BRIDAL15"
                                   class="w-full px-4 py-2.5 rounded-xl border border-[#EDE4D3] text-sm uppercase font-mono font-bold tracking-wider focus:outline-none focus:border-[#C5A880] focus:ring-1 focus:ring-[#C5A880]">
                        </div>
                    </div>

                    <!-- Discount Type -->
                    <div>
                        <label for="create_discount_type" class="block text-xs uppercase tracking-wider font-semibold text-[#7A6E5F] mb-1.5">Discount Type *</label>
                        <select name="discount_type" id="create_discount_type" onchange="toggleMaxCap('create')" required class="w-full px-4 py-2.5 rounded-xl border border-[#EDE4D3] text-sm focus:outline-none focus:border-[#C5A880] focus:ring-1 focus:ring-[#C5A880]">
                            <option value="percentage" {{ old('discount_type') === 'percentage' ? 'selected' : '' }}>Percentage (%) Off</option>
                            <option value="fixed_bdt" {{ old('discount_type') === 'fixed_bdt' ? 'selected' : '' }}>Flat Amount (৳ BDT) Off</option>
                        </select>
                    </div>

                    <!-- Discount Value with +/- 1 Stepper -->
                    <div>
                        <label for="create_discount_value" class="block text-xs uppercase tracking-wider font-semibold text-[#7A6E5F] mb-1.5">Discount Value *</label>
                        <div class="flex rounded-xl border border-[#EDE4D3] overflow-hidden focus-within:border-[#C5A880] focus-within:ring-1 focus-within:ring-[#C5A880]">
                            <button type="button" onclick="stepNumber('create_discount_value', -1, 1)" class="px-3.5 bg-[#FAF7F2] text-[#1A2C24] font-bold text-base hover:bg-[#EDE4D3] transition shrink-0 select-none">-</button>
                            <input type="number" step="1" min="1" name="discount_value" id="create_discount_value" value="{{ old('discount_value', 15) }}" required
                                   class="w-full text-center py-2.5 text-sm font-semibold text-[#1A2C24] focus:outline-none">
                            <button type="button" onclick="stepNumber('create_discount_value', 1, 1)" class="px-3.5 bg-[#FAF7F2] text-[#1A2C24] font-bold text-base hover:bg-[#EDE4D3] transition shrink-0 select-none">+</button>
                        </div>
                    </div>

                    <!-- Max Discount Cap (Only for Percentage) -->
                    <div id="create_max_cap_wrapper">
                        <label for="create_max_discount_amount" class="block text-xs uppercase tracking-wider font-semibold text-[#7A6E5F] mb-1.5">Max Discount Cap (BDT ৳) — Optional</label>
                        <div class="flex rounded-xl border border-[#EDE4D3] overflow-hidden focus-within:border-[#C5A880] focus-within:ring-1 focus-within:ring-[#C5A880]">
                            <button type="button" onclick="stepNumber('create_max_discount_amount', -1, 0)" class="px-3.5 bg-[#FAF7F2] text-[#1A2C24] font-bold text-base hover:bg-[#EDE4D3] transition shrink-0 select-none">-</button>
                            <input type="number" step="1" min="0" name="max_discount_amount" id="create_max_discount_amount" value="{{ old('max_discount_amount') }}" placeholder="Leave blank for uncapped"
                                   class="w-full text-center py-2 text-sm focus:outline-none">
                            <button type="button" onclick="stepNumber('create_max_discount_amount', 1, 0)" class="px-3.5 bg-[#FAF7F2] text-[#1A2C24] font-bold text-base hover:bg-[#EDE4D3] transition shrink-0 select-none">+</button>
                        </div>
                        <p class="text-[10px] text-[#7A6E5F] mt-1">Prevents excessively high discounts on luxury packages</p>
                    </div>

                    <!-- Minimum Spend with +/- Stepper -->
                    <div>
                        <label for="create_min_spend" class="block text-xs uppercase tracking-wider font-semibold text-[#7A6E5F] mb-1.5">Minimum Spend (BDT ৳)</label>
                        <div class="flex rounded-xl border border-[#EDE4D3] overflow-hidden focus-within:border-[#C5A880] focus-within:ring-1 focus-within:ring-[#C5A880]">
                            <button type="button" onclick="stepNumber('create_min_spend', -1, 0)" class="px-3.5 bg-[#FAF7F2] text-[#1A2C24] font-bold text-base hover:bg-[#EDE4D3] transition shrink-0 select-none">-</button>
                            <input type="number" step="1" min="0" name="min_spend" id="create_min_spend" value="{{ old('min_spend', 0) }}"
                                   class="w-full text-center py-2.5 text-sm font-semibold text-[#1A2C24] focus:outline-none">
                            <button type="button" onclick="stepNumber('create_min_spend', 1, 0)" class="px-3.5 bg-[#FAF7F2] text-[#1A2C24] font-bold text-base hover:bg-[#EDE4D3] transition shrink-0 select-none">+</button>
                        </div>
                    </div>

                    <!-- Campaign Date & Time Range (Starts At & Expires At) -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label for="create_starts_at" class="block text-xs uppercase tracking-wider font-semibold text-[#7A6E5F] mb-1.5">Start Date & Time</label>
                            <input type="datetime-local" name="starts_at" id="create_starts_at" value="{{ old('starts_at') }}"
                                   class="w-full px-3 py-2 rounded-xl border border-[#EDE4D3] text-xs focus:outline-none focus:border-[#C5A880]">
                        </div>
                        <div>
                            <label for="create_expires_at" class="block text-xs uppercase tracking-wider font-semibold text-[#7A6E5F] mb-1.5">Expiry Date & Time</label>
                            <input type="datetime-local" name="expires_at" id="create_expires_at" value="{{ old('expires_at') }}"
                                   class="w-full px-3 py-2 rounded-xl border border-[#EDE4D3] text-xs focus:outline-none focus:border-[#C5A880]">
                        </div>
                    </div>

                    <!-- Usage Limits: Global vs Per User -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label for="create_usage_limit" class="block text-xs uppercase tracking-wider font-semibold text-[#7A6E5F] mb-1.5">Max Total Usages</label>
                            <div class="flex rounded-xl border border-[#EDE4D3] overflow-hidden focus-within:border-[#C5A880]">
                                <button type="button" onclick="stepNumber('create_usage_limit', -1, 1)" class="px-2.5 bg-[#FAF7F2] text-xs font-bold hover:bg-[#EDE4D3]">-</button>
                                <input type="number" step="1" min="1" name="usage_limit" id="create_usage_limit" value="{{ old('usage_limit') }}" placeholder="Unlimited"
                                       class="w-full text-center py-2 text-xs focus:outline-none">
                                <button type="button" onclick="stepNumber('create_usage_limit', 1, 1)" class="px-2.5 bg-[#FAF7F2] text-xs font-bold hover:bg-[#EDE4D3]">+</button>
                            </div>
                        </div>

                        <div>
                            <label for="create_usage_limit_per_user" class="block text-xs uppercase tracking-wider font-semibold text-[#7A6E5F] mb-1.5">Limit Per Guest</label>
                            <div class="flex rounded-xl border border-[#EDE4D3] overflow-hidden focus-within:border-[#C5A880]">
                                <button type="button" onclick="stepNumber('create_usage_limit_per_user', -1, 1)" class="px-2.5 bg-[#FAF7F2] text-xs font-bold hover:bg-[#EDE4D3]">-</button>
                                <input type="number" step="1" min="1" name="usage_limit_per_user" id="create_usage_limit_per_user" value="{{ old('usage_limit_per_user', 1) }}" placeholder="e.g. 1"
                                       class="w-full text-center py-2 text-xs focus:outline-none">
                                <button type="button" onclick="stepNumber('create_usage_limit_per_user', 1, 1)" class="px-2.5 bg-[#FAF7F2] text-xs font-bold hover:bg-[#EDE4D3]">+</button>
                            </div>
                        </div>
                    </div>

                    <!-- Optional Category and Service Restrictions -->
                    <div class="space-y-3 pt-1 border-t border-[#EDE4D3]/70">
                        <div>
                            <label for="create_category_id" class="block text-xs uppercase tracking-wider font-semibold text-[#7A6E5F] mb-1">Applicable Category (Optional)</label>
                            <select name="category_id" id="create_category_id" class="w-full px-3 py-2 rounded-xl border border-[#EDE4D3] text-xs focus:outline-none focus:border-[#C5A880]">
                                <option value="">All Categories & Treatments</option>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="create_service_id" class="block text-xs uppercase tracking-wider font-semibold text-[#7A6E5F] mb-1">Applicable Ritual Only (Optional)</label>
                            <select name="service_id" id="create_service_id" class="w-full px-3 py-2 rounded-xl border border-[#EDE4D3] text-xs focus:outline-none focus:border-[#C5A880]">
                                <option value="">All Rituals & Services</option>
                                @foreach($services as $srv)
                                    <option value="{{ $srv->id }}" {{ old('service_id') == $srv->id ? 'selected' : '' }}>{{ $srv->name }} (৳{{ number_format($srv->price) }})</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <!-- Checkboxes: First Time, Announcement Bar, Activate -->
                    <div class="space-y-2 pt-2 border-t border-[#EDE4D3]/70">
                        <label class="flex items-center gap-2 cursor-pointer text-xs font-medium text-[#1A2C24]">
                            <input type="checkbox" name="first_time_only" value="1" {{ old('first_time_only') ? 'checked' : '' }}
                                   class="w-4 h-4 rounded text-[#1A2C24] border-[#EDE4D3] focus:ring-[#C5A880]">
                            <span>First-time guests only (New customers)</span>
                        </label>

                        <label class="flex items-center gap-2 cursor-pointer text-xs font-medium text-[#1A2C24]">
                            <input type="checkbox" name="show_in_announcement" value="1" {{ old('show_in_announcement') ? 'checked' : '' }}
                                   class="w-4 h-4 rounded text-[#1A2C24] border-[#EDE4D3] focus:ring-[#C5A880]">
                            <span>Display in top website announcement banner</span>
                        </label>

                        <label class="flex items-center gap-2 cursor-pointer text-xs font-medium text-[#1A2C24]">
                            <input type="checkbox" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }}
                                   class="w-4 h-4 rounded text-[#1A2C24] border-[#EDE4D3] focus:ring-[#C5A880]">
                            <span>Activate Immediately</span>
                        </label>
                    </div>

                    <button type="submit" class="w-full py-3.5 rounded-xl bg-[#1A2C24] text-white text-xs font-semibold uppercase tracking-wider hover:bg-[#233A30] transition shadow-md flex items-center justify-center gap-2">
                        <svg class="w-4 h-4 text-[#C5A880]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                        <span>Create Promo Coupon</span>
                    </button>
                </form>
            </div>
        </div>

    </div>
</div>

<!-- ======================= MODAL: EDIT PROMO COUPON ======================= -->
<div id="editCouponModal" class="fixed inset-0 z-50 hidden bg-black/60 backdrop-blur-xs flex items-center justify-center p-4 overflow-y-auto">
    <div class="bg-white rounded-3xl max-w-xl w-full p-6 sm:p-7 border border-[#EDE4D3] shadow-2xl relative my-8 max-h-[90vh] overflow-y-auto">
        <div class="flex items-center justify-between pb-4 border-b border-[#EDE4D3] mb-5">
            <div>
                <h3 class="font-serif font-bold text-lg text-[#1A2C24]">Edit Promo Voucher</h3>
                <p class="text-xs text-[#7A6E5F]">Update parameters, limits, and validity dates for <span id="modal_edit_coupon_code_heading" class="font-mono font-bold text-[#C5A880]"></span></p>
            </div>
            <button type="button" onclick="closeEditModal()" class="p-1.5 rounded-xl text-gray-400 hover:text-gray-700 hover:bg-gray-100 transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        <form id="editCouponForm" method="POST" action="" class="space-y-4">
            @csrf
            @method('PUT')

            <!-- Code with Generate -->
            <div>
                <div class="flex items-center justify-between mb-1.5">
                    <label for="edit_code" class="block text-xs uppercase tracking-wider font-semibold text-[#7A6E5F]">Coupon Code *</label>
                    <button type="button" onclick="generatePromoCode('edit_code')" class="inline-flex items-center gap-1 text-[11px] font-bold text-[#C5A880] hover:text-[#1A2C24]">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                        <span>Regenerate</span>
                    </button>
                </div>
                <input type="text" name="code" id="edit_code" required
                       class="w-full px-4 py-2.5 rounded-xl border border-[#EDE4D3] text-sm uppercase font-mono font-bold tracking-wider focus:outline-none focus:border-[#C5A880]">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="edit_discount_type" class="block text-xs uppercase tracking-wider font-semibold text-[#7A6E5F] mb-1.5">Discount Type *</label>
                    <select name="discount_type" id="edit_discount_type" onchange="toggleMaxCap('edit')" required class="w-full px-3.5 py-2.5 rounded-xl border border-[#EDE4D3] text-sm focus:outline-none focus:border-[#C5A880]">
                        <option value="percentage">Percentage (%) Off</option>
                        <option value="fixed_bdt">Flat Amount (৳ BDT) Off</option>
                    </select>
                </div>

                <div>
                    <label for="edit_discount_value" class="block text-xs uppercase tracking-wider font-semibold text-[#7A6E5F] mb-1.5">Discount Value *</label>
                    <div class="flex rounded-xl border border-[#EDE4D3] overflow-hidden">
                        <button type="button" onclick="stepNumber('edit_discount_value', -1, 1)" class="px-3 bg-[#FAF7F2] font-bold text-base hover:bg-[#EDE4D3] select-none">-</button>
                        <input type="number" step="1" min="1" name="discount_value" id="edit_discount_value" required class="w-full text-center py-2 text-sm font-semibold focus:outline-none">
                        <button type="button" onclick="stepNumber('edit_discount_value', 1, 1)" class="px-3 bg-[#FAF7F2] font-bold text-base hover:bg-[#EDE4D3] select-none">+</button>
                    </div>
                </div>
            </div>

            <div id="edit_max_cap_wrapper">
                <label for="edit_max_discount_amount" class="block text-xs uppercase tracking-wider font-semibold text-[#7A6E5F] mb-1.5">Max Discount Cap (BDT ৳)</label>
                <div class="flex rounded-xl border border-[#EDE4D3] overflow-hidden">
                    <button type="button" onclick="stepNumber('edit_max_discount_amount', -1, 0)" class="px-3.5 bg-[#FAF7F2] text-[#1A2C24] font-bold text-base hover:bg-[#EDE4D3] select-none">-</button>
                    <input type="number" step="1" min="0" name="max_discount_amount" id="edit_max_discount_amount" placeholder="Leave blank for uncapped" class="w-full text-center py-2 text-sm focus:outline-none">
                    <button type="button" onclick="stepNumber('edit_max_discount_amount', 1, 0)" class="px-3.5 bg-[#FAF7F2] text-[#1A2C24] font-bold text-base hover:bg-[#EDE4D3] select-none">+</button>
                </div>
            </div>

            <div>
                <label for="edit_min_spend" class="block text-xs uppercase tracking-wider font-semibold text-[#7A6E5F] mb-1.5">Minimum Spend (BDT ৳)</label>
                <div class="flex rounded-xl border border-[#EDE4D3] overflow-hidden">
                    <button type="button" onclick="stepNumber('edit_min_spend', -1, 0)" class="px-3.5 bg-[#FAF7F2] text-[#1A2C24] font-bold text-base hover:bg-[#EDE4D3] select-none">-</button>
                    <input type="number" step="1" min="0" name="min_spend" id="edit_min_spend" class="w-full text-center py-2 text-sm font-semibold focus:outline-none">
                    <button type="button" onclick="stepNumber('edit_min_spend', 1, 0)" class="px-3.5 bg-[#FAF7F2] text-[#1A2C24] font-bold text-base hover:bg-[#EDE4D3] select-none">+</button>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label for="edit_starts_at" class="block text-xs uppercase tracking-wider font-semibold text-[#7A6E5F] mb-1.5">Start Date & Time</label>
                    <input type="datetime-local" name="starts_at" id="edit_starts_at" class="w-full px-3 py-2 rounded-xl border border-[#EDE4D3] text-xs focus:outline-none focus:border-[#C5A880]">
                </div>
                <div>
                    <label for="edit_expires_at" class="block text-xs uppercase tracking-wider font-semibold text-[#7A6E5F] mb-1.5">Expiry Date & Time</label>
                    <input type="datetime-local" name="expires_at" id="edit_expires_at" class="w-full px-3 py-2 rounded-xl border border-[#EDE4D3] text-xs focus:outline-none focus:border-[#C5A880]">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label for="edit_usage_limit" class="block text-xs uppercase tracking-wider font-semibold text-[#7A6E5F] mb-1.5">Max Total Usages</label>
                    <div class="flex rounded-xl border border-[#EDE4D3] overflow-hidden">
                        <button type="button" onclick="stepNumber('edit_usage_limit', -1, 1)" class="px-2.5 bg-[#FAF7F2] text-xs font-bold hover:bg-[#EDE4D3]">-</button>
                        <input type="number" step="1" min="1" name="usage_limit" id="edit_usage_limit" placeholder="Unlimited" class="w-full text-center py-2 text-xs focus:outline-none">
                        <button type="button" onclick="stepNumber('edit_usage_limit', 1, 1)" class="px-2.5 bg-[#FAF7F2] text-xs font-bold hover:bg-[#EDE4D3]">+</button>
                    </div>
                </div>

                <div>
                    <label for="edit_usage_limit_per_user" class="block text-xs uppercase tracking-wider font-semibold text-[#7A6E5F] mb-1.5">Limit Per Guest</label>
                    <div class="flex rounded-xl border border-[#EDE4D3] overflow-hidden">
                        <button type="button" onclick="stepNumber('edit_usage_limit_per_user', -1, 1)" class="px-2.5 bg-[#FAF7F2] text-xs font-bold hover:bg-[#EDE4D3]">-</button>
                        <input type="number" step="1" min="1" name="usage_limit_per_user" id="edit_usage_limit_per_user" placeholder="e.g. 1" class="w-full text-center py-2 text-xs focus:outline-none">
                        <button type="button" onclick="stepNumber('edit_usage_limit_per_user', 1, 1)" class="px-2.5 bg-[#FAF7F2] text-xs font-bold hover:bg-[#EDE4D3]">+</button>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-2 border-t border-[#EDE4D3]/70">
                <div>
                    <label for="edit_category_id" class="block text-xs uppercase tracking-wider font-semibold text-[#7A6E5F] mb-1">Applicable Category</label>
                    <select name="category_id" id="edit_category_id" class="w-full px-3 py-2 rounded-xl border border-[#EDE4D3] text-xs focus:outline-none focus:border-[#C5A880]">
                        <option value="">All Categories</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="edit_service_id" class="block text-xs uppercase tracking-wider font-semibold text-[#7A6E5F] mb-1">Applicable Ritual</label>
                    <select name="service_id" id="edit_service_id" class="w-full px-3 py-2 rounded-xl border border-[#EDE4D3] text-xs focus:outline-none focus:border-[#C5A880]">
                        <option value="">All Rituals</option>
                        @foreach($services as $srv)
                            <option value="{{ $srv->id }}">{{ $srv->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="space-y-2 pt-2 border-t border-[#EDE4D3]/70">
                <label class="flex items-center gap-2 cursor-pointer text-xs font-medium text-[#1A2C24]">
                    <input type="checkbox" name="first_time_only" id="edit_first_time_only" value="1"
                           class="w-4 h-4 rounded text-[#1A2C24] border-[#EDE4D3] focus:ring-[#C5A880]">
                    <span>First-time guests only (New customers)</span>
                </label>
                <label class="flex items-center gap-2 cursor-pointer text-xs font-medium text-[#1A2C24]">
                    <input type="checkbox" name="show_in_announcement" id="edit_show_in_announcement" value="1"
                           class="w-4 h-4 rounded text-[#1A2C24] border-[#EDE4D3] focus:ring-[#C5A880]">
                    <span>Display in top website announcement banner</span>
                </label>
                <label class="flex items-center gap-2 cursor-pointer text-xs font-medium text-[#1A2C24]">
                    <input type="checkbox" name="is_active" id="edit_is_active" value="1"
                           class="w-4 h-4 rounded text-[#1A2C24] border-[#EDE4D3] focus:ring-[#C5A880]">
                    <span>Coupon is Active</span>
                </label>
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-[#EDE4D3]">
                <button type="button" onclick="closeEditModal()" class="px-4 py-2.5 rounded-xl border border-[#EDE4D3] text-xs font-semibold text-[#7A6E5F] hover:bg-[#FAF7F2] transition">
                    Cancel
                </button>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#1A2C24] text-white text-xs font-semibold uppercase tracking-wider hover:bg-[#233A30] transition shadow-md">
                    Save Changes
                </button>
            </div>
        </form>
    </div>
</div>

<!-- ======================= MODAL: REDEMPTION LOGS ======================= -->
<div id="logsModal" class="fixed inset-0 z-50 hidden bg-black/60 backdrop-blur-xs flex items-center justify-center p-4 overflow-y-auto">
    <div class="bg-white rounded-3xl max-w-3xl w-full p-6 sm:p-7 border border-[#EDE4D3] shadow-2xl relative my-8 max-h-[90vh] flex flex-col">
        <!-- Modal Header -->
        <div class="flex items-center justify-between pb-4 border-b border-[#EDE4D3] shrink-0">
            <div>
                <div class="flex items-center gap-2">
                    <h3 class="font-serif font-bold text-lg text-[#1A2C24]">Redemption History & Logs</h3>
                    <span id="logs_coupon_badge" class="font-mono font-bold text-xs px-2.5 py-0.5 rounded-lg bg-[#1A2C24] text-[#C5A880]"></span>
                </div>
                <p class="text-xs text-[#7A6E5F] mt-0.5">List of guests who applied this promo code during reservation checkout</p>
            </div>
            <div class="flex items-center gap-2">
                <a id="logs_export_csv_btn" href="#" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-[#FAF7F2] border border-[#EDE4D3] text-xs font-semibold text-[#1A2C24] hover:border-[#C5A880] transition shadow-2xs">
                    <svg class="w-3.5 h-3.5 text-[#C5A880]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                    <span>Export CSV</span>
                </a>
                <button type="button" onclick="closeLogsModal()" class="p-1.5 rounded-xl text-gray-400 hover:text-gray-700 hover:bg-gray-100 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
        </div>

        <!-- KPI Mini Stats in Modal -->
        <div class="grid grid-cols-3 gap-3 py-4 border-b border-[#EDE4D3]/70 shrink-0">
            <div class="bg-[#FAF7F2] p-3 rounded-2xl border border-[#EDE4D3]">
                <div class="text-[10px] text-[#7A6E5F] uppercase font-semibold">Total Redemptions</div>
                <div id="logs_stat_times" class="font-serif font-bold text-lg text-[#1A2C24] mt-0.5">0</div>
            </div>
            <div class="bg-[#FAF7F2] p-3 rounded-2xl border border-[#EDE4D3]">
                <div class="text-[10px] text-[#7A6E5F] uppercase font-semibold">Total Discount Disbursed</div>
                <div id="logs_stat_discount" class="font-serif font-bold text-lg text-[#C5A880] mt-0.5">৳ 0</div>
            </div>
            <div class="bg-[#FAF7F2] p-3 rounded-2xl border border-[#EDE4D3]">
                <div class="text-[10px] text-[#7A6E5F] uppercase font-semibold">Settled Booking Volume</div>
                <div id="logs_stat_volume" class="font-serif font-bold text-lg text-[#3F6E56] mt-0.5">৳ 0</div>
            </div>
        </div>

        <!-- Table Container -->
        <div class="overflow-y-auto flex-1 mt-3 divide-y divide-[#EDE4D3]/60" id="logs_table_body">
            <div class="py-12 text-center text-xs text-[#7A6E5F]">Loading redemption logs...</div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // 1-Click Random Code Generator
    function generatePromoCode(targetId) {
        const prefixes = ['SUMI', 'GLAM', 'AURA', 'BEAUTY', 'ROYAL', 'VIP', 'SPA', 'RADIANCE', 'SANCTUARY'];
        const randomPrefix = prefixes[Math.floor(Math.random() * prefixes.length)];
        const randomSuffix = Math.random().toString(36).substring(2, 6).toUpperCase();
        const code = `${randomPrefix}${randomSuffix}`;
        const input = document.getElementById(targetId);
        if (input) {
            input.value = code;
        }
    }

    // Number Stepper (+ / -) helper
    function stepNumber(inputId, delta, min = 0, max = Infinity) {
        const input = document.getElementById(inputId);
        if (!input) return;
        let val = parseFloat(input.value) || 0;
        val = Math.max(min, Math.min(max, val + delta));
        input.value = val;
    }

    // Copy to Clipboard
    function copyText(text, btnElement, successMsg = 'Copied!') {
        if (!navigator.clipboard) {
            const textarea = document.createElement('textarea');
            textarea.value = text;
            document.body.appendChild(textarea);
            textarea.select();
            document.execCommand('copy');
            document.body.removeChild(textarea);
        } else {
            navigator.clipboard.writeText(text);
        }
        const originalHtml = btnElement.innerHTML;
        btnElement.innerHTML = `<span class="text-emerald-700 font-bold">${successMsg}</span>`;
        setTimeout(() => { btnElement.innerHTML = originalHtml; }, 1800);
    }

    // Toggle Max Discount Cap visibility based on discount type
    function toggleMaxCap(prefix) {
        const select = document.getElementById(prefix + '_discount_type');
        const wrapper = document.getElementById(prefix + '_max_cap_wrapper');
        if (select && wrapper) {
            wrapper.style.display = select.value === 'percentage' ? 'block' : 'none';
        }
    }

    // Edit Modal Management
    function openEditModal(coupon) {
        document.getElementById('editCouponForm').action = `/admin/coupons/${coupon.id}`;
        document.getElementById('modal_edit_coupon_code_heading').innerText = coupon.code;
        document.getElementById('edit_code').value = coupon.code;
        document.getElementById('edit_discount_type').value = coupon.discount_type;
        document.getElementById('edit_discount_value').value = coupon.discount_value;
        document.getElementById('edit_max_discount_amount').value = coupon.max_discount_amount || '';
        document.getElementById('edit_min_spend').value = coupon.min_spend || 0;
        document.getElementById('edit_starts_at').value = coupon.starts_at ? coupon.starts_at.substring(0, 16) : '';
        document.getElementById('edit_expires_at').value = coupon.expires_at ? coupon.expires_at.substring(0, 16) : '';
        document.getElementById('edit_usage_limit').value = coupon.usage_limit || '';
        document.getElementById('edit_usage_limit_per_user').value = coupon.usage_limit_per_user || '';
        document.getElementById('edit_category_id').value = coupon.category_id || '';
        document.getElementById('edit_service_id').value = coupon.service_id || '';
        document.getElementById('edit_first_time_only').checked = !!coupon.first_time_only;
        document.getElementById('edit_show_in_announcement').checked = !!coupon.show_in_announcement;
        document.getElementById('edit_is_active').checked = !!coupon.is_active;

        toggleMaxCap('edit');
        document.getElementById('editCouponModal').classList.remove('hidden');
    }

    function closeEditModal() {
        document.getElementById('editCouponModal').classList.add('hidden');
    }

    // Logs Modal Management
    function openLogsModal(couponId, couponCode) {
        document.getElementById('logs_coupon_badge').innerText = couponCode;
        document.getElementById('logs_export_csv_btn').href = `/admin/coupons/${couponId}/export-logs`;
        document.getElementById('logs_table_body').innerHTML = '<div class="py-12 text-center text-xs text-[#7A6E5F]">Loading redemption logs...</div>';
        document.getElementById('logsModal').classList.remove('hidden');

        fetch(`/admin/coupons/${couponId}/logs`)
            .then(res => res.json())
            .then(data => {
                document.getElementById('logs_stat_times').innerText = data.bookings.length;
                document.getElementById('logs_stat_discount').innerText = '৳ ' + Number(data.total_discount_given).toLocaleString();
                document.getElementById('logs_stat_volume').innerText = '৳ ' + Number(data.total_volume).toLocaleString();

                if (!data.bookings || data.bookings.length === 0) {
                    document.getElementById('logs_table_body').innerHTML = '<div class="py-12 text-center text-xs text-[#7A6E5F]">No guest redemptions recorded yet for this voucher.</div>';
                    return;
                }

                let html = '<div class="divide-y divide-[#EDE4D3]/60">';
                data.bookings.forEach(b => {
                    const statusClass = b.status === 'confirmed' ? 'bg-emerald-100 text-emerald-800' :
                                       (b.status === 'completed' ? 'bg-blue-100 text-blue-800' : 'bg-amber-100 text-amber-800');
                    html += `
                        <div class="py-3 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs">
                            <div>
                                <div class="flex items-center gap-2">
                                    <a href="${b.view_url}" class="font-mono font-bold text-[#1A2C24] hover:text-[#C5A880] underline">${b.reference_code}</a>
                                    <span class="font-bold text-[#1A2C24]">${b.customer_name}</span>
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase ${statusClass}">${b.status}</span>
                                </div>
                                <div class="text-[11px] text-[#7A6E5F] mt-0.5">
                                    ${b.customer_phone || ''} ${b.customer_email ? '• ' + b.customer_email : ''} • Ritual: <strong>${b.service_name}</strong> • ${b.booking_date} (${b.time_slot})
                                </div>
                            </div>
                            <div class="text-right shrink-0">
                                <div class="text-emerald-700 font-bold">- ৳ ${Number(b.discount_amount).toLocaleString()}</div>
                                <div class="text-[11px] text-[#7A6E5F]">Paid: ৳ ${Number(b.total_price).toLocaleString()}</div>
                            </div>
                        </div>
                    `;
                });
                html += '</div>';
                document.getElementById('logs_table_body').innerHTML = html;
            })
            .catch(() => {
                document.getElementById('logs_table_body').innerHTML = '<div class="py-8 text-center text-xs text-rose-600">Failed to load logs. Please try again.</div>';
            });
    }

    function closeLogsModal() {
        document.getElementById('logsModal').classList.add('hidden');
    }

    // Close modals on Esc key
    window.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            closeEditModal();
            closeLogsModal();
        }
    });

    toggleMaxCap('create');
</script>
@endpush
@endsection
