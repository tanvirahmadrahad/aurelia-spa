@extends('layouts.admin')

@section('title', 'Manual Walk-in / Phone Booking')
@section('header_title', 'Register New Appointment')
@section('header_subtitle', 'Create a booking for walk-in or telephone consultation guests')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white p-5 sm:p-8 rounded-3xl border border-[#EDE4D3] shadow-sm">
        <form action="{{ route('admin.bookings.manual.store') }}" method="POST" class="space-y-6">
            @csrf

            <!-- Guest Contact Details -->
            <div class="border-b border-[#EDE4D3] pb-6">
                <h2 class="text-xs uppercase tracking-wider font-semibold text-[#7A6E5F] mb-4">Guest Information</h2>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                    <div>
                        <label for="customer_name" class="block text-xs uppercase tracking-wider font-semibold text-[#7A6E5F] mb-1.5">Guest Name *</label>
                        <input type="text" name="customer_name" id="customer_name" value="{{ old('customer_name') }}" required placeholder="e.g. Nusrat Jahan"
                               class="w-full px-4 py-2.5 rounded-xl border border-[#EDE4D3] text-sm focus:outline-none focus:border-[#C5A880] focus:ring-1 focus:ring-[#C5A880]">
                    </div>

                    <div>
                        <label for="customer_phone" class="block text-xs uppercase tracking-wider font-semibold text-[#7A6E5F] mb-1.5">Phone Number *</label>
                        <input type="text" name="customer_phone" id="customer_phone" value="{{ old('customer_phone') }}" required placeholder="e.g. 01700112233"
                               class="w-full px-4 py-2.5 rounded-xl border border-[#EDE4D3] text-sm focus:outline-none focus:border-[#C5A880] focus:ring-1 focus:ring-[#C5A880]">
                    </div>

                    <div>
                        <label for="customer_email" class="block text-xs uppercase tracking-wider font-semibold text-[#7A6E5F] mb-1.5">Email Address (Optional)</label>
                        <input type="email" name="customer_email" id="customer_email" value="{{ old('customer_email') }}" placeholder="guest@example.com"
                               class="w-full px-4 py-2.5 rounded-xl border border-[#EDE4D3] text-sm focus:outline-none focus:border-[#C5A880] focus:ring-1 focus:ring-[#C5A880]">
                    </div>
                </div>
            </div>

            <!-- Treatment Selection & Pricing -->
            <div class="border-b border-[#EDE4D3] pb-6">
                <h2 class="text-xs uppercase tracking-wider font-semibold text-[#7A6E5F] mb-4">Treatment &amp; Pricing</h2>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                    <div>
                        <label for="service_id" class="block text-xs uppercase tracking-wider font-semibold text-[#7A6E5F] mb-1.5">Selected Treatment *</label>
                        <select name="service_id" id="service_id" required class="w-full px-4 py-2.5 rounded-xl border border-[#EDE4D3] text-sm focus:outline-none focus:border-[#C5A880] focus:ring-1 focus:ring-[#C5A880]">
                            <option value="">Select Treatment Ritual</option>
                            @foreach($services as $service)
                                <option value="{{ $service->id }}" {{ old('service_id') == $service->id ? 'selected' : '' }} data-price="{{ $service->price }}">
                                    {{ $service->name }} — ৳ {{ number_format($service->price, 2) }} ({{ $service->duration_minutes }}m)
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="custom_price" class="block text-xs uppercase tracking-wider font-semibold text-[#7A6E5F] mb-1.5">Custom Price Override (Optional)</label>
                        <input type="number" step="0.01" name="custom_price" id="custom_price" value="{{ old('custom_price') }}" placeholder="Leave empty for catalog price"
                               class="w-full px-4 py-2.5 rounded-xl border border-[#EDE4D3] text-sm focus:outline-none focus:border-[#C5A880] focus:ring-1 focus:ring-[#C5A880]">
                    </div>

                    <div>
                        <label for="coupon_code" class="block text-xs uppercase tracking-wider font-semibold text-[#7A6E5F] mb-1.5">Apply Promo Code (Optional)</label>
                        <input type="text" name="coupon_code" id="coupon_code" value="{{ old('coupon_code') }}" placeholder="e.g. SUMI2026"
                               class="w-full px-4 py-2.5 rounded-xl border border-[#EDE4D3] text-sm uppercase font-mono focus:outline-none focus:border-[#C5A880] focus:ring-1 focus:ring-[#C5A880]">
                    </div>
                </div>
            </div>

            <!-- Schedule & Specialist Assignment -->
            <div class="border-b border-[#EDE4D3] pb-6">
                <h2 class="text-xs uppercase tracking-wider font-semibold text-[#7A6E5F] mb-4">Schedule &amp; Specialist Assignment</h2>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                    <div>
                        <label for="booking_date" class="block text-xs uppercase tracking-wider font-semibold text-[#7A6E5F] mb-1.5">Appointment Date *</label>
                        <input type="date" name="booking_date" id="booking_date" value="{{ old('booking_date', now()->toDateString()) }}" required
                               class="w-full px-4 py-2.5 rounded-xl border border-[#EDE4D3] text-sm focus:outline-none focus:border-[#C5A880] focus:ring-1 focus:ring-[#C5A880]">
                    </div>

                    <div>
                        <label for="time_slot" class="block text-xs uppercase tracking-wider font-semibold text-[#7A6E5F] mb-1.5">Time Slot *</label>
                        <select name="time_slot" id="time_slot" required class="w-full px-4 py-2.5 rounded-xl border border-[#EDE4D3] text-sm focus:outline-none focus:border-[#C5A880] focus:ring-1 focus:ring-[#C5A880]">
                            @foreach(['10:00 AM', '11:00 AM', '11:30 AM', '12:30 PM', '02:00 PM', '03:00 PM', '04:30 PM', '06:00 PM', '07:30 PM'] as $slot)
                                <option value="{{ $slot }}" {{ old('time_slot') === $slot ? 'selected' : '' }}>{{ $slot }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="therapist_id" class="block text-xs uppercase tracking-wider font-semibold text-[#7A6E5F] mb-1.5">Assigned Specialist</label>
                        <select name="therapist_id" id="therapist_id" class="w-full px-4 py-2.5 rounded-xl border border-[#EDE4D3] text-sm focus:outline-none focus:border-[#C5A880] focus:ring-1 focus:ring-[#C5A880]">
                            <option value="">Any Available Specialist</option>
                            @foreach($specialists as $sp)
                                <option value="{{ $sp->id }}" {{ old('therapist_id') == $sp->id ? 'selected' : '' }}>
                                    {{ $sp->name }} ({{ $sp->title }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

            <!-- Ritual Preferences & Initial Status -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                <div>
                    <label for="status" class="block text-xs uppercase tracking-wider font-semibold text-[#7A6E5F] mb-1.5">Initial Status *</label>
                    <select name="status" id="status" required class="w-full px-4 py-2.5 rounded-xl border border-[#EDE4D3] text-sm focus:outline-none focus:border-[#C5A880] focus:ring-1 focus:ring-[#C5A880]">
                        <option value="confirmed" {{ old('status', 'confirmed') === 'confirmed' ? 'selected' : '' }}>Confirmed (Ready for Service)</option>
                        <option value="pending" {{ old('status') === 'pending' ? 'selected' : '' }}>Pending Review</option>
                        <option value="completed" {{ old('status') === 'completed' ? 'selected' : '' }}>Completed</option>
                    </select>
                </div>

                <div>
                    <label for="aroma_preference" class="block text-xs uppercase tracking-wider font-semibold text-[#7A6E5F] mb-1.5">Aroma Preference</label>
                    <input type="text" name="aroma_preference" id="aroma_preference" value="{{ old('aroma_preference') }}" placeholder="e.g. Lavender, Rosewater"
                           class="w-full px-4 py-2.5 rounded-xl border border-[#EDE4D3] text-sm focus:outline-none focus:border-[#C5A880] focus:ring-1 focus:ring-[#C5A880]">
                </div>

                <div>
                    <label for="pressure_preference" class="block text-xs uppercase tracking-wider font-semibold text-[#7A6E5F] mb-1.5">Massage / Pressure</label>
                    <input type="text" name="pressure_preference" id="pressure_preference" value="{{ old('pressure_preference') }}" placeholder="e.g. Gentle, Medium"
                           class="w-full px-4 py-2.5 rounded-xl border border-[#EDE4D3] text-sm focus:outline-none focus:border-[#C5A880] focus:ring-1 focus:ring-[#C5A880]">
                </div>
            </div>

            <!-- Notes -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div>
                    <label for="special_notes" class="block text-xs uppercase tracking-wider font-semibold text-[#7A6E5F] mb-1.5">Guest Instructions / Special Requests</label>
                    <textarea name="special_notes" id="special_notes" rows="3" placeholder="Specific hair or skin concerns..."
                              class="w-full px-4 py-2.5 rounded-xl border border-[#EDE4D3] text-sm focus:outline-none focus:border-[#C5A880] focus:ring-1 focus:ring-[#C5A880]">{{ old('special_notes') }}</textarea>
                </div>

                <div>
                    <label for="status_note" class="block text-xs uppercase tracking-wider font-semibold text-[#7A6E5F] mb-1.5">Internal Reception Remarks</label>
                    <textarea name="status_note" id="status_note" rows="3" placeholder="e.g. Walk-in guest confirmed at reception counter."
                              class="w-full px-4 py-2.5 rounded-xl border border-[#EDE4D3] text-sm focus:outline-none focus:border-[#C5A880] focus:ring-1 focus:ring-[#C5A880]">{{ old('status_note', 'Walk-in / Phone appointment registered by front desk.') }}</textarea>
                </div>
            </div>

            <!-- Submit -->
            <div class="flex flex-col-reverse sm:flex-row items-stretch sm:items-center justify-end gap-3 pt-6 border-t border-[#EDE4D3]">
                <a href="{{ route('admin.bookings.index') }}" class="w-full sm:w-auto px-5 py-2.5 rounded-xl border border-[#EDE4D3] text-xs font-semibold text-[#7A6E5F] hover:bg-[#FAF7F2] transition text-center">
                    Cancel
                </a>
                <button type="submit" class="w-full sm:w-auto px-6 py-2.5 rounded-xl bg-[#1A2C24] text-white text-xs font-semibold uppercase tracking-wider hover:bg-[#233A30] transition shadow-sm text-center">
                    Confirm &amp; Register Appointment
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
