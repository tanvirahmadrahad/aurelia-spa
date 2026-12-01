@extends('layouts.admin')

@section('title', 'Booking Details — ' . $booking->reference_code)
@section('header_title', 'Appointment Details')
@section('header_subtitle', 'Reference: ' . $booking->reference_code)

@section('content')
<div class="max-w-5xl mx-auto space-y-6">

    <!-- Top Navigation & Summary -->
    <div class="flex items-center justify-between">
        <a href="{{ route('admin.bookings.index') }}" class="inline-flex items-center gap-2 text-xs font-semibold text-[#7A6E5F] hover:text-[#1A2C24] transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            <span>Back to All Bookings</span>
        </a>

        <div class="flex items-center gap-3">
            <a href="{{ route('admin.bookings.print', $booking) }}" target="_blank" class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-xl bg-white border border-[#C5A880] text-[#1A2C24] hover:bg-[#C5A880] hover:text-white text-xs font-semibold transition shadow-xs">
                <svg class="w-4 h-4 text-[#C5A880]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                <span>Print Voucher</span>
            </a>
            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold border {{ $booking->status_badge_class }}">
                {{ $booking->status_label }}
            </span>
            <form action="{{ route('admin.bookings.destroy', $booking) }}" method="POST" onsubmit="return confirm('Permanently delete this booking?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="px-3 py-1.5 rounded-xl border border-rose-200 text-rose-600 hover:bg-rose-50 text-xs font-semibold transition">
                    Delete
                </button>
            </form>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <!-- Left 2 Cols: Details -->
        <div class="lg:col-span-2 space-y-6">

            <!-- Guest & Treatment Card -->
            <div class="bg-white p-6 sm:p-8 rounded-3xl border border-[#EDE4D3] shadow-sm space-y-6">
                <div>
                    <h2 class="text-xs uppercase tracking-wider font-semibold text-[#7A6E5F] mb-3">Guest Information</h2>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 p-4 rounded-2xl bg-[#FAF7F2] border border-[#EDE4D3]">
                        <div>
                            <p class="text-[11px] text-[#7A6E5F]">Guest Name</p>
                            <p class="font-bold text-[#1A2C24] text-sm mt-0.5">{{ $booking->customer_name }}</p>
                        </div>
                        <div>
                            <p class="text-[11px] text-[#7A6E5F]">Contact Phone</p>
                            <a href="tel:{{ $booking->customer_phone }}" class="font-bold text-[#C5A880] hover:underline text-sm mt-0.5 block">
                                {{ $booking->customer_phone }}
                            </a>
                        </div>
                        <div>
                            <p class="text-[11px] text-[#7A6E5F]">Email Address</p>
                            <a href="mailto:{{ $booking->customer_email }}" class="font-medium text-[#1A2C24] hover:underline text-xs mt-0.5 block truncate">
                                {{ $booking->customer_email }}
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Treatment Service Info -->
                <div class="border-t border-[#EDE4D3] pt-6">
                    <h2 class="text-xs uppercase tracking-wider font-semibold text-[#7A6E5F] mb-3">Treatment Selection</h2>
                    <div class="flex items-center gap-4 p-4 rounded-2xl bg-[#FAF7F2] border border-[#EDE4D3]">
                        @if($booking->service)
                            <img src="{{ $booking->service->image_url }}" alt="{{ $booking->service->name }}" class="w-16 h-16 rounded-xl object-cover border border-[#EDE4D3]">
                            <div class="flex-1">
                                <h3 class="font-bold text-[#1A2C24] text-base">{{ $booking->service->name }}</h3>
                                <p class="text-xs text-[#7A6E5F]">{{ $booking->service->category->name ?? '' }} • {{ $booking->service->duration_minutes }} minutes</p>
                            </div>
                        @else
                            <div class="flex-1">
                                <h3 class="font-bold text-[#1A2C24] text-base">Custom Treatment Service</h3>
                            </div>
                        @endif
                        <div class="text-right">
                            @if($booking->discount_amount > 0)
                                <span class="text-xs text-[#7A6E5F] line-through block">৳ {{ number_format($booking->original_price, 2) }}</span>
                                <span class="text-[11px] text-emerald-700 font-semibold block">Coupon Discount: -৳ {{ number_format($booking->discount_amount, 2) }}</span>
                            @endif
                            <span class="text-xs text-[#7A6E5F] block">Total Amount</span>
                            <span class="text-lg font-serif font-bold text-[#1A2C24]">৳ {{ number_format($booking->total_price, 2) }}</span>
                        </div>
                    </div>
                </div>

                <!-- Schedule & Preferences -->
                <div class="border-t border-[#EDE4D3] pt-6">
                    <h2 class="text-xs uppercase tracking-wider font-semibold text-[#7A6E5F] mb-3">Schedule & Ritual Preferences</h2>
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 text-xs">
                        <div class="p-3.5 rounded-xl bg-[#FAF7F2] border border-[#EDE4D3]">
                            <span class="text-[#7A6E5F] block">Appointment Date</span>
                            <span class="font-bold text-[#1A2C24] mt-1 block">{{ $booking->booking_date->format('l, M d, Y') }}</span>
                        </div>
                        <div class="p-3.5 rounded-xl bg-[#FAF7F2] border border-[#EDE4D3]">
                            <span class="text-[#7A6E5F] block">Time Slot</span>
                            <span class="font-bold text-[#1A2C24] mt-1 block">{{ $booking->time_slot }}</span>
                        </div>
                        <div class="p-3.5 rounded-xl bg-[#FAF7F2] border border-[#EDE4D3]">
                            <span class="text-[#7A6E5F] block">Aroma Choice</span>
                            <span class="font-bold text-[#1A2C24] mt-1 block">{{ $booking->aroma_preference ?? 'None' }}</span>
                        </div>
                        <div class="p-3.5 rounded-xl bg-[#FAF7F2] border border-[#EDE4D3]">
                            <span class="text-[#7A6E5F] block">Pressure</span>
                            <span class="font-bold text-[#1A2C24] mt-1 block">{{ $booking->pressure_preference ?? 'Standard' }}</span>
                        </div>
                    </div>
                </div>

                <!-- Guest Special Notes -->
                @if($booking->special_notes)
                    <div class="border-t border-[#EDE4D3] pt-6">
                        <h2 class="text-xs uppercase tracking-wider font-semibold text-[#7A6E5F] mb-2">Guest Special Instructions / Requests</h2>
                        <div class="p-4 rounded-xl bg-amber-50/60 border border-amber-200 text-xs text-[#2C2723] leading-relaxed">
                            {{ $booking->special_notes }}
                        </div>
                    </div>
                @endif

                <!-- Internal Admin Remarks -->
                @if($booking->status_note)
                    <div class="border-t border-[#EDE4D3] pt-6">
                        <h2 class="text-xs uppercase tracking-wider font-semibold text-[#7A6E5F] mb-2">Internal Sanctuary Remarks</h2>
                        <div class="p-4 rounded-xl bg-emerald-50/60 border border-emerald-200 text-xs text-emerald-900 leading-relaxed font-mono">
                            {{ $booking->status_note }}
                        </div>
                    </div>
                @endif
            </div>

        </div>

        <!-- Right 1 Col: Management & Assignment Panel -->
        <div class="lg:col-span-1">
            <div class="bg-white p-6 rounded-3xl border border-[#EDE4D3] shadow-sm sticky top-28 space-y-6">
                <div>
                    <h2 class="font-serif font-bold text-base text-[#1A2C24]">Update Appointment</h2>
                    <p class="text-xs text-[#7A6E5F] mt-0.5">Change status, reassign master, or add notes</p>
                </div>

                <form action="{{ route('admin.bookings.status', $booking) }}" method="POST" class="space-y-4">
                    @csrf

                    <!-- Status -->
                    <div>
                        <label for="status" class="block text-xs uppercase tracking-wider font-semibold text-[#7A6E5F] mb-1.5">Booking Status *</label>
                        <select name="status" id="status" required class="w-full px-4 py-2.5 rounded-xl border border-[#EDE4D3] text-sm focus:outline-none focus:border-[#C5A880] focus:ring-1 focus:ring-[#C5A880]">
                            <option value="pending" {{ $booking->status === 'pending' ? 'selected' : '' }}>Pending Review</option>
                            <option value="confirmed" {{ $booking->status === 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                            <option value="completed" {{ $booking->status === 'completed' ? 'selected' : '' }}>Completed</option>
                            <option value="cancelled" {{ $booking->status === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                        </select>
                    </div>

                    <!-- Assigned Specialist -->
                    <div>
                        <label for="therapist_id" class="block text-xs uppercase tracking-wider font-semibold text-[#7A6E5F] mb-1.5">Assigned Specialist</label>
                        <select name="therapist_id" id="therapist_id" class="w-full px-4 py-2.5 rounded-xl border border-[#EDE4D3] text-sm focus:outline-none focus:border-[#C5A880] focus:ring-1 focus:ring-[#C5A880]">
                            <option value="">Any Available Specialist</option>
                            @foreach($specialists as $sp)
                                <option value="{{ $sp->id }}" {{ $booking->therapist_id == $sp->id ? 'selected' : '' }}>
                                    {{ $sp->name }} ({{ $sp->title }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Status Note / Internal Remarks -->
                    <div>
                        <label for="status_note" class="block text-xs uppercase tracking-wider font-semibold text-[#7A6E5F] mb-1.5">Sanctuary Remarks / Note</label>
                        <textarea name="status_note" id="status_note" rows="3" placeholder="e.g. Confirmed via phone call. Room 2 booked."
                                  class="w-full px-4 py-2.5 rounded-xl border border-[#EDE4D3] text-xs focus:outline-none focus:border-[#C5A880] focus:ring-1 focus:ring-[#C5A880]">{{ old('status_note', $booking->status_note) }}</textarea>
                    </div>

                    <button type="submit" class="w-full py-3 rounded-xl bg-[#1A2C24] text-white text-xs font-semibold uppercase tracking-wider hover:bg-[#233A30] transition shadow-sm">
                        Save Status & Notes
                    </button>
                </form>

                <div class="pt-4 border-t border-[#EDE4D3] text-[11px] text-[#7A6E5F] space-y-1">
                    <p>Created: {{ $booking->created_at->format('M d, Y h:i A') }}</p>
                    <p>Last Modified: {{ $booking->updated_at->format('M d, Y h:i A') }}</p>
                </div>
            </div>
        </div>

    </div>

</div>
@endsection
