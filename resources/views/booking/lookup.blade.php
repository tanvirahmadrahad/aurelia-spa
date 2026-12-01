@extends('layouts.app')

@section('title', 'Track Reservation Pass — AURELIA')

@section('content')
<div class="py-16 sm:py-24 bg-[#F4EEE4] text-[#171513] min-h-screen">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
        
        <!-- Search Header -->
        <div class="text-center max-w-xl mx-auto space-y-3">
            <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-white text-[#B49464] text-xs font-semibold uppercase tracking-widest border border-[#E3D7C4] shadow-sm">
                <span class="w-1.5 h-1.5 rounded-full bg-[#B49464]"></span>
                Guest Concierge Portal
            </span>
            <h1 class="font-serif text-3xl sm:text-4xl font-light text-[#171513]">
                TRACK YOUR SANCTUM PASS
            </h1>
            <p class="text-sm text-[#5C554E] font-light">
                Enter your unique pass reference code or registered phone number to verify appointment details.
            </p>
        </div>

        <!-- Search Form Card -->
        <div class="card-luxury-elevated p-6 sm:p-8 rounded-3xl">
            <form action="{{ route('booking.lookup') }}" method="GET" class="flex flex-col sm:flex-row gap-3">
                <div class="flex-1 relative">
                    <input type="text" name="search" value="{{ $search }}" required
                           placeholder="Enter Booking Reference or Phone Number..."
                           class="input-luxury w-full text-sm rounded-2xl px-5 py-3.5">
                </div>
                <button type="submit" class="btn-luxury-forest px-8 py-3.5 rounded-2xl text-xs font-semibold tracking-widest uppercase flex items-center justify-center gap-2 shrink-0 cursor-pointer">
                    <svg class="w-4 h-4 text-[#E6CB9A]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    <span>Lookup Pass</span>
                </button>
            </form>
        </div>

        <!-- Results List -->
        @if($search)
            @if($bookings->count() > 0)
                <div class="space-y-6">
                    <h2 class="text-xs uppercase tracking-widest text-[#B49464] font-semibold">
                        Found {{ $bookings->count() }} Booking Record(s)
                    </h2>

                    @foreach($bookings as $booking)
                        <div class="bg-white rounded-3xl p-6 sm:p-8 border border-[#E3D7C4] shadow-[0_4px_30px_rgba(23,21,19,0.03)] space-y-5">
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-5 border-b border-[#E3D7C4]">
                                <div>
                                    <span class="text-xs font-semibold text-[#B49464] bg-[#F4EEE4] px-3.5 py-1 rounded-full border border-[#E3D7C4] inline-block">
                                        #{{ $booking->reference_code }}
                                    </span>
                                    <h3 class="font-serif text-2xl font-light text-[#171513] mt-2">
                                        {{ $booking->service->name }}
                                    </h3>
                                    <p class="text-xs text-[#8C827A] font-light">{{ $booking->service->category->name ?? 'Protocol' }} • {{ $booking->service->duration_minutes }} Minutes</p>
                                </div>

                                <div class="text-left sm:text-right">
                                    <span class="inline-flex items-center px-3.5 py-1 rounded-full text-xs font-semibold border border-[#5F6F52]/20 text-[#5F6F52] bg-[#5F6F52]/10">
                                        {{ $booking->status_label }}
                                    </span>
                                    <div class="text-3xl font-serif font-light text-[#171513] mt-1">
                                        ৳ {{ number_format($booking->total_price) }}
                                    </div>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 py-2 text-xs text-[#5C554E]">
                                <div>
                                    <span class="text-[#8C827A] block mb-1 uppercase tracking-wider">Scheduled Date:</span>
                                    <span class="font-medium text-[#171513] flex items-center gap-1.5">
                                        <svg class="w-3.5 h-3.5 text-[#B49464]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                        <span>{{ $booking->booking_date->format('M d, Y') }} ({{ $booking->time_slot }})</span>
                                    </span>
                                </div>
                                <div>
                                    <span class="text-[#8C827A] block mb-1 uppercase tracking-wider">Assigned Specialist:</span>
                                    <span class="font-medium text-[#171513]">{{ $booking->therapist ? $booking->therapist->name : 'Any Available Specialist' }}</span>
                                </div>
                                <div>
                                    <span class="text-[#8C827A] block mb-1 uppercase tracking-wider">Guest &amp; Phone:</span>
                                    <span class="font-medium text-[#171513]">{{ $booking->customer_name }} ({{ $booking->customer_phone }})</span>
                                </div>
                            </div>

                            @if($booking->status_note)
                                <div class="bg-[#F4EEE4] p-4 rounded-2xl border border-[#E3D7C4] text-xs text-[#5C554E]">
                                    <strong class="text-[#171513] font-semibold">Concierge Note:</strong> {{ $booking->status_note }}
                                </div>
                            @endif

                            <!-- Bottom Actions -->
                            <div class="flex flex-wrap items-center justify-between gap-3 pt-4 border-t border-[#E3D7C4]">
                                <a href="{{ route('booking.confirmation', $booking->reference_code) }}" class="text-xs font-semibold text-[#171513] hover:text-[#B49464] flex items-center gap-1.5 transition">
                                    <span>View &amp; Print Digital Pass</span>
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                                </a>

                                @if($booking->status !== 'cancelled' && $booking->status !== 'completed')
                                    <form action="{{ route('booking.cancel', $booking->reference_code) }}" method="POST" onsubmit="return confirm('Are you sure you want to cancel this appointment?');">
                                        @csrf
                                        <button type="submit" class="px-4 py-1.5 rounded-full bg-rose-50 text-rose-700 hover:bg-rose-100 border border-rose-200 text-xs font-medium transition">
                                            Cancel Appointment
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="bg-white rounded-3xl p-10 text-center border border-[#E3D7C4] space-y-3 shadow-sm">
                    <h3 class="font-serif text-2xl font-light text-[#171513]">No Records Found</h3>
                    <p class="text-sm text-[#5C554E] max-w-sm mx-auto font-light">
                        We could not locate any active reservations for "{{ $search }}". Please verify your reference code or phone number.
                    </p>
                    <div class="pt-3">
                        <a href="{{ route('booking.index') }}" class="inline-block px-7 py-3 rounded-full bg-[#141A16] hover:bg-[#1E352B] text-white text-xs font-semibold tracking-widest uppercase transition duration-300">
                            Book a New Ritual
                        </a>
                    </div>
                </div>
            @endif
        @else
            <!-- Default Info Box -->
            <div class="bg-white rounded-3xl p-8 border border-[#E3D7C4] text-center text-sm text-[#5C554E] space-y-2 shadow-sm">
                <div class="font-serif text-xl font-light text-[#171513]">How to Track Your Reservation?</div>
                <p class="font-light">Type your unique reference code provided on your pass or enter the contact phone number used during checkout.</p>
            </div>
        @endif

    </div>
</div>
@endsection
