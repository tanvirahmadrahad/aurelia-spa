@extends('layouts.app')

@section('title', 'Sanctuary Pass Confirmation — AURELIA | ' . $booking->reference_code)

@section('content')
<div class="py-14 sm:py-20 bg-[#F4EEE4] text-[#18231D] min-h-screen">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
        
        <!-- Success Alert Header -->
        <div class="text-center space-y-3 no-print">
            <div class="w-16 h-16 rounded-full bg-[#141A16] text-[#E6CB9A] border border-[#CFA96E]/55 flex items-center justify-center mx-auto shadow-[0_10px_30px_rgba(14,22,17,0.2)]">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
            </div>
            <span class="text-[11px] uppercase tracking-[0.24em] text-[#8E6A34] font-bold block">Appointment Reserved Successfully</span>
            <h1 class="font-serif-luxury text-3xl sm:text-4xl font-bold text-[#18231D]">
                YOUR SANCTUARY <span class="italic font-normal text-[#8E6A34]">PASS IS READY</span>
            </h1>
            <p class="text-sm text-[#525A53] font-light max-w-lg mx-auto">
                Please retain your VIP boarding reference below. Present this obsidian pass at our Gulshan-2 concierge desk upon arrival.
            </p>
        </div>

        <!-- VIP Forest-Obsidian Digital Boarding Pass -->
        <div id="printable-pass" class="bg-[#141A16] text-[#FDFBF7] rounded-[2rem] border border-[#CFA96E]/45 shadow-[0_28px_70px_rgba(12,18,14,0.3)] overflow-hidden relative">
            <!-- Brushed Champagne Gold Crown Line -->
            <div class="h-1.5 w-full bg-gradient-to-r from-[#8E6A34] via-[#E6CB9A] to-[#8E6A34]"></div>
            
            <!-- Top Pass Header Bar -->
            <div class="bg-[#101512] p-6 sm:p-9 flex flex-col sm:flex-row sm:items-center justify-between gap-5 border-b border-[#CFA96E]/25">
                <div class="flex items-center gap-4">
                    <!-- Bespoke Botanical Crest SVG -->
                    <div class="w-14 h-14 rounded-2xl bg-[#1A241E] text-[#E6CB9A] border border-[#CFA96E]/55 flex items-center justify-center shadow-lg shrink-0">
                        <svg class="w-8 h-8" viewBox="0 0 32 32" fill="none" stroke="currentColor" stroke-width="1.35" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M6 25V15a10 10 0 0120 0v10"/>
                            <path d="M16 10c2.2 3.2 2.2 6.8 0 10-2.2-3.2-2.2-6.8 0-10z"/>
                            <path d="M16 20c-2.6-1.8-4.5-4.3-4.6-6.8 2.2.7 3.8 2.2 4.6 4.1"/>
                            <path d="M16 20c2.6-1.8 4.5-4.3 4.6-6.8-2.2.7-3.8 2.2-4.6 4.1"/>
                            <path d="M10 25h12"/>
                        </svg>
                    </div>
                    <div>
                        <div class="font-serif-luxury text-xl sm:text-2xl font-semibold tracking-[0.14em] text-[#E6CB9A] uppercase">AURELIA SANCTUARY</div>
                        <div class="text-[11px] text-[#CFA96E] font-semibold uppercase tracking-[0.22em] mt-0.5">Digital Appointment Pass</div>
                    </div>
                </div>

                <div class="text-left sm:text-right">
                    <div class="text-[10px] text-[#9EABA2] uppercase tracking-[0.22em] font-medium">Booking Reference</div>
                    <div class="font-mono text-xl sm:text-2xl font-bold text-[#E6CB9A] tracking-[0.14em] mt-0.5">
                        {{ $booking->reference_code }}
                    </div>
                </div>
            </div>

            <!-- Upper Itinerary Details -->
            <div class="p-6 sm:p-9 space-y-6">
                
                <!-- Status & Timestamp Banner -->
                <div class="flex flex-wrap items-center justify-between gap-2 px-4 py-3.5 rounded-2xl border border-[#CFA96E]/25 bg-white/[0.04]">
                    <div class="flex items-center gap-2.5">
                        <span class="w-2.5 h-2.5 rounded-full bg-[#68C481] shadow-[0_0_8px_#68C481]"></span>
                        <span class="text-xs font-bold uppercase tracking-[0.18em] text-[#E6CB9A]">Status: {{ $booking->status_label }}</span>
                    </div>
                    <span class="text-xs text-[#9EABA2] font-light">Issued {{ $booking->created_at->format('M d, Y - h:i A') }}</span>
                </div>

                <!-- Guest Information -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 text-sm">
                    <div>
                        <span class="text-[10px] text-[#9EABA2] uppercase tracking-[0.2em] block mb-1">Guest Name</span>
                        <span class="font-serif-luxury text-xl text-[#FDFBF7]">{{ $booking->customer_name }}</span>
                    </div>
                    <div>
                        <span class="text-[10px] text-[#9EABA2] uppercase tracking-[0.2em] block mb-1">Concierge Contact</span>
                        <span class="font-mono text-base text-[#FDFBF7]">{{ $booking->customer_phone }}</span>
                    </div>
                </div>

                <!-- Ritual & Specialist -->
                <div class="border-t border-[#CFA96E]/20 pt-5 grid grid-cols-1 sm:grid-cols-2 gap-6 text-sm">
                    <div>
                        <span class="text-[10px] text-[#9EABA2] uppercase tracking-[0.2em] block mb-1">Selected Ritual</span>
                        <span class="font-serif-luxury text-lg text-[#E6CB9A] font-semibold block">{{ $booking->service->name }}</span>
                        <span class="text-xs text-[#B8C4BC] font-light">{{ $booking->service->category->name ?? 'Sanctuary Protocol' }} &bull; {{ $booking->service->duration_minutes }} Minutes</span>
                    </div>
                    <div>
                        <span class="text-[10px] text-[#9EABA2] uppercase tracking-[0.2em] block mb-1">Assigned Specialist</span>
                        <span class="font-serif-luxury text-lg text-[#FDFBF7] block">
                            {{ $booking->therapist ? $booking->therapist->name : 'Any Available Specialist' }}
                        </span>
                        @if($booking->therapist)
                            <span class="text-xs text-[#CFA96E]">{{ $booking->therapist->title }}</span>
                        @endif
                    </div>
                </div>

                <!-- Date & Time Window -->
                <div class="border-t border-[#CFA96E]/20 pt-5 grid grid-cols-1 sm:grid-cols-2 gap-6 text-sm">
                    <div>
                        <span class="text-[10px] text-[#9EABA2] uppercase tracking-[0.2em] block mb-1">Scheduled Date</span>
                        <span class="text-base font-semibold text-[#FDFBF7] flex items-center gap-2.5">
                            <svg class="w-4 h-4 text-[#CFA96E]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            <span>{{ $booking->booking_date->format('M d, Y') }}</span>
                        </span>
                    </div>
                    <div>
                        <span class="text-[10px] text-[#9EABA2] uppercase tracking-[0.2em] block mb-1">Arrival Time Slot</span>
                        <span class="text-base font-semibold text-[#FDFBF7] flex items-center gap-2.5">
                            <svg class="w-4 h-4 text-[#CFA96E]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <span>{{ $booking->time_slot }}</span>
                        </span>
                    </div>
                </div>

            </div>

            <!-- Dashed Boarding Pass Perforation With Side Notches -->
            <div class="relative flex items-center px-6 sm:px-9">
                <span class="ticket-notch -ml-10 sm:-ml-13 w-8 h-8 rounded-full bg-[#F4EEE4] border border-[#CFA96E]/45 shrink-0"></span>
                <div class="flex-1 border-t-2 border-dashed border-[#CFA96E]/35 mx-2"></div>
                <span class="ticket-notch -mr-10 sm:-mr-13 w-8 h-8 rounded-full bg-[#F4EEE4] border border-[#CFA96E]/45 shrink-0"></span>
            </div>

            <!-- Lower Voucher Stub: Sensory Customizations, Luminous Gold Total & Barcode -->
            <div class="p-6 sm:p-9 space-y-6 bg-[#17201A]/75">
                
                <!-- Sensory Customizations Block -->
                <div class="bg-white/[0.04] border border-[#CFA96E]/25 p-5 rounded-2xl text-xs space-y-2.5">
                    <div class="font-semibold text-[#E6CB9A] flex items-center gap-2 uppercase tracking-[0.16em] text-[11px]">
                        <svg class="w-4 h-4 text-[#CFA96E]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                        <span>Your Sensory Customizations</span>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 text-[#C5D0C8]">
                        <div>&bull; Essential Oil: <strong class="text-[#FDFBF7]">{{ $booking->aroma_preference ?? 'Standard' }}</strong></div>
                        <div>&bull; Pressure Level: <strong class="text-[#FDFBF7]">{{ $booking->pressure_preference ?? 'Medium' }}</strong></div>
                        @if($booking->special_notes)
                            <div class="sm:col-span-2 text-[#E6CB9A]/90 italic font-light">&bull; Focus Request: {{ $booking->special_notes }}</div>
                        @endif
                    </div>
                </div>

                <!-- Total Payable & Barcode Card -->
                <div class="pt-2 flex flex-col sm:flex-row sm:items-center justify-between gap-6">
                    <div>
                        <span class="text-[10px] text-[#9EABA2] uppercase tracking-[0.22em] block mb-1">Total Payable</span>
                        <span class="font-serif-luxury text-4xl sm:text-5xl font-bold text-[#E6CB9A] tracking-tight">
                            ৳ {{ number_format($booking->total_price) }}
                        </span>
                        <span class="text-[11px] text-[#B8C4BC] block mt-1">Payable at private lounge concierge upon check-in</span>
                    </div>

                    <!-- Pearl Silk Contrast Barcode Plate -->
                    <div class="bg-[#FDFBF7] px-4 py-3.5 rounded-2xl border border-[#CFA96E]/60 text-center shadow-lg">
                        <div class="flex items-center justify-center gap-[2.5px] h-10 px-2 overflow-hidden">
                            @for($b = 0; $b < 32; $b++)
                                <span class="bg-[#141A16] inline-block h-full" style="width: {{ ($b % 3 == 0) ? '3px' : (($b % 2 == 0) ? '1.5px' : '2px') }};"></span>
                            @endfor
                        </div>
                        <span class="text-[10px] font-mono text-[#141A16] font-semibold mt-1.5 block tracking-[0.22em]">
                            * {{ $booking->reference_code }} *
                        </span>
                    </div>
                </div>

            </div>

            <!-- Pass Footer Notice -->
            <div class="bg-[#101512] px-6 py-4 border-t border-[#CFA96E]/25 text-center text-xs text-[#9EABA2] flex items-center justify-center gap-2">
                <svg class="w-4 h-4 text-[#CFA96E] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                <span>Aurelia Sanctuary: Lotus Enclave, 14 Lakeview Avenue, Gulshan-2, Dhaka &bull; Concierge: +880 1800 287354</span>
            </div>
        </div>

        @php
            $gcalTitle = urlencode('Aurelia Sanctuary: ' . $booking->service->name);
            $gcalDate = $booking->booking_date->format('Ymd');
            $gcalDetails = urlencode('Reservation Reference: ' . $booking->reference_code . ' | Ritual: ' . $booking->service->name . ' | Specialist: ' . ($booking->therapist ? $booking->therapist->name : 'Any Available Specialist'));
            $gcalLocation = urlencode('Aurelia Sanctuary, Lotus Enclave, 14 Lakeview Avenue, Gulshan-2, Dhaka');
            $googleCalendarUrl = "https://calendar.google.com/calendar/render?action=TEMPLATE&text={$gcalTitle}&dates={$gcalDate}T040000Z/{$gcalDate}T060000Z&details={$gcalDetails}&location={$gcalLocation}";
        @endphp

        <!-- Action Buttons -->
        <div class="mt-8 flex flex-wrap items-center justify-center gap-3.5 no-print">
            <button type="button" onclick="window.print()" class="btn-luxury-gold px-7 py-3.5 rounded-full text-xs uppercase tracking-[0.16em] inline-flex items-center gap-2 cursor-pointer">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                <span>Print Pass</span>
            </button>

            <a href="{{ $googleCalendarUrl }}" target="_blank" rel="noopener noreferrer" class="btn-luxury-forest px-7 py-3.5 rounded-full text-xs uppercase tracking-[0.16em] inline-flex items-center gap-2">
                <svg class="w-4 h-4 text-[#E6CB9A]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                <span>Add to Google Calendar</span>
            </a>

            <button type="button" id="add-to-calendar-btn" class="btn-luxury-outline px-7 py-3.5 rounded-full text-xs uppercase tracking-[0.16em] inline-flex items-center gap-2 cursor-pointer">
                <svg class="w-4 h-4 text-[#8E6A34]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                </svg>
                <span>Download .ics</span>
            </button>
        </div>

        <div class="flex flex-wrap items-center justify-center gap-6 pt-2 text-xs no-print">
            <a href="{{ route('booking.lookup') }}?search={{ $booking->reference_code }}" class="font-semibold text-[#1E352B] hover:text-[#8E6A34] underline underline-offset-4 transition">
                Track Booking Status &rarr;
            </a>
            <a href="{{ route('home') }}" class="font-medium text-[#626A63] hover:text-[#18231D] transition">
                Return to Sanctuary
            </a>
        </div>

    </div>
</div>

@push('scripts')
<style>
    @media print {
        header, footer, .no-print {
            display: none !important;
        }
        body {
            background: white !important;
            color: #141A16 !important;
        }
        #printable-pass {
            background: white !important;
            color: #141A16 !important;
            box-shadow: none !important;
            border: 1.5px solid #8E6A34 !important;
        }
        #printable-pass * {
            color: #141A16 !important;
            background-color: transparent !important;
        }
        #printable-pass .ticket-notch {
            background: white !important;
            border-color: #8E6A34 !important;
        }
    }
</style>

<script>
    document.getElementById('add-to-calendar-btn')?.addEventListener('click', function() {
        const title = "Aurelia Sanctuary: {{ addslashes($booking->service->name) }}";
        const description = "Reservation reference: {{ $booking->reference_code }}\nRitual: {{ addslashes($booking->service->name) }}\nSpecialist: {{ addslashes($booking->therapist ? $booking->therapist->name : 'Assigned Practitioner') }}";
        const location = "Aurelia Sanctuary, Lotus Enclave, 14 Lakeview Avenue, Gulshan-2, Dhaka";
        const dateStr = "{{ $booking->booking_date->format('Ymd') }}";

        const icsContent = "BEGIN:VCALENDAR\nVERSION:2.0\nPRODID:-//Aurelia Sanctuary//Appointment//EN\nBEGIN:VEVENT\nSUMMARY:" + title + "\nDESCRIPTION:" + description + "\nLOCATION:" + location + "\nDTSTART:" + dateStr + "T100000Z\nDTEND:" + dateStr + "T120000Z\nSTATUS:CONFIRMED\nEND:VEVENT\nEND:VCALENDAR";

        const blob = new Blob([icsContent], { type: 'text/calendar;charset=utf-8' });
        const link = document.createElement('a');
        link.href = window.URL.createObjectURL(blob);
        link.setAttribute('download', 'Aurelia-Pass-{{ $booking->reference_code }}.ics');
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
    });
</script>
@endpush
@endsection
