<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Booking Voucher — {{ $booking->reference_code }} — Sumi's Beauty World</title>

    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><circle cx='50' cy='50' r='48' fill='%231A2C24' stroke='%23C5A880' stroke-width='2'/><text x='50%' y='58%' dominant-baseline='middle' text-anchor='middle' font-family='Georgia,serif' font-size='42' fill='%23C5A880'>S</text></svg>">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        @media print {
            body { background: white !important; padding: 0 !important; color: black !important; }
            .no-print { display: none !important; }
            .print-card { box-shadow: none !important; border: 1px solid #ddd !important; max-width: 100% !important; margin: 0 auto !important; }
        }
    </style>
</head>
<body class="bg-[#F4EFE6] text-[#2C2723] p-4 sm:p-8 antialiased selection:bg-[#C5A880]/30 selection:text-[#1A2C24]">

    <!-- Control Toolbar (Screen only) -->
    <div class="max-w-2xl mx-auto mb-6 flex items-center justify-between no-print">
        <a href="{{ route('admin.bookings.show', $booking) }}" class="inline-flex items-center gap-2 text-xs font-semibold text-[#7A6E5F] hover:text-[#1A2C24] transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            <span>Back to Booking Details</span>
        </a>

        <button type="button" onclick="window.print()" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-[#1A2C24] text-white text-xs font-semibold uppercase tracking-wider hover:bg-[#233A30] transition shadow-sm">
            <svg class="w-4 h-4 text-[#C5A880]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
            <span>Print Voucher</span>
        </button>
    </div>

    <!-- Luxury Printable Voucher Card -->
    <div class="max-w-2xl mx-auto bg-white rounded-3xl border border-[#EDE4D3] shadow-lg p-8 sm:p-10 print-card space-y-8 relative overflow-hidden">

        <!-- Top Accent Border -->
        <div class="absolute top-0 left-0 right-0 h-2 bg-gradient-to-r from-[#1A2C24] via-[#C5A880] to-[#1A2C24]"></div>

        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-6 border-b border-[#EDE4D3] pb-6">
            <div>
                <img src="{{ asset('images/logo.svg') }}" alt="Sumi's Beauty World" class="h-12 w-auto mb-2">
                <p class="text-xs uppercase tracking-widest text-[#C5A880] font-semibold">Luxury Beauty &amp; Spa Sanctuary</p>
                <p class="text-[11px] text-[#7A6E5F] mt-1">{{ site_setting('site_address', 'Plot 42, Road 7/A, Gulshan-2, Dhaka') }}</p>
                <p class="text-[11px] text-[#7A6E5F]">Hotline: {{ site_setting('site_phone', '+880 1700 000000') }}</p>
            </div>

            <div class="text-left sm:text-right">
                <span class="text-[10px] uppercase tracking-widest font-bold text-[#7A6E5F] block">Appointment Voucher</span>
                <p class="font-mono text-lg font-bold text-[#1A2C24] mt-0.5">{{ $booking->reference_code }}</p>
                <span class="inline-block mt-2 px-3 py-1 rounded-full text-xs font-semibold border {{ $booking->status_badge_class }}">
                    {{ $booking->status_label }}
                </span>
                <p class="text-[10px] text-[#7A6E5F] mt-1.5">Issued: {{ now()->format('M d, Y h:i A') }}</p>
            </div>
        </div>

        <!-- Guest & Schedule Grid -->
        <div class="grid grid-cols-2 gap-6 text-xs">
            <div class="space-y-1">
                <span class="text-[10px] uppercase tracking-wider font-bold text-[#7A6E5F] block">Guest Information</span>
                <p class="font-bold text-[#1A2C24] text-sm">{{ $booking->customer_name }}</p>
                <p class="text-[#7A6E5F]">Phone: {{ $booking->customer_phone }}</p>
                @if($booking->customer_email)
                    <p class="text-[#7A6E5F]">Email: {{ $booking->customer_email }}</p>
                @endif
            </div>

            <div class="space-y-1 text-right">
                <span class="text-[10px] uppercase tracking-wider font-bold text-[#7A6E5F] block">Reserved Session</span>
                <p class="font-bold text-[#1A2C24] text-sm">{{ $booking->booking_date->format('l, M d, Y') }}</p>
                <p class="text-[#C5A880] font-bold text-xs">{{ $booking->time_slot }}</p>
                <p class="text-[#7A6E5F]">Master: {{ $booking->therapist->name ?? 'Front Desk Assigned' }}</p>
            </div>
        </div>

        <!-- Treatment Table -->
        <div class="rounded-2xl border border-[#EDE4D3] overflow-hidden">
            <table class="w-full text-left text-xs">
                <thead class="bg-[#FAF7F2] text-[#7A6E5F] text-[10px] uppercase font-bold border-b border-[#EDE4D3]">
                    <tr>
                        <th class="py-3 px-4">Treatment Description</th>
                        <th class="py-3 px-4 text-center">Duration</th>
                        <th class="py-3 px-4 text-right">Amount (BDT)</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#EDE4D3]/70">
                    <tr>
                        <td class="py-3.5 px-4">
                            <p class="font-bold text-[#1A2C24]">{{ $booking->service->name ?? 'Custom Treatment' }}</p>
                            <p class="text-[11px] text-[#7A6E5F]">{{ $booking->service->tagline ?? '' }}</p>
                            @if($booking->aroma_preference || $booking->pressure_preference)
                                <p class="text-[10px] text-[#C5A880] mt-0.5">
                                    Preference: {{ $booking->aroma_preference ?? 'None' }} • {{ $booking->pressure_preference ?? 'Standard' }}
                                </p>
                            @endif
                        </td>
                        <td class="py-3.5 px-4 text-center font-medium text-[#7A6E5F]">
                            {{ $booking->service->duration_minutes ?? 45 }} mins
                        </td>
                        <td class="py-3.5 px-4 text-right font-medium text-[#1A2C24]">
                            ৳ {{ number_format($booking->original_price ?? $booking->total_price, 2) }}
                        </td>
                    </tr>
                </tbody>
                <tfoot class="bg-[#FAF7F2] border-t border-[#EDE4D3] font-semibold text-xs">
                    @if($booking->discount_amount > 0)
                        <tr>
                            <td colspan="2" class="py-2.5 px-4 text-right text-[#7A6E5F]">
                                Promotional Discount ({{ $booking->coupon->code ?? 'Voucher' }}):
                            </td>
                            <td class="py-2.5 px-4 text-right text-emerald-700">
                                - ৳ {{ number_format($booking->discount_amount, 2) }}
                            </td>
                        </tr>
                    @endif
                    <tr>
                        <td colspan="2" class="py-3 px-4 text-right text-[#1A2C24] uppercase tracking-wider text-xs font-bold">
                            Total Payable:
                        </td>
                        <td class="py-3 px-4 text-right font-serif font-bold text-base text-[#1A2C24]">
                            ৳ {{ number_format($booking->total_price, 2) }}
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>

        <!-- Special Notes / Instructions -->
        @if($booking->special_notes)
            <div class="p-3.5 rounded-xl bg-[#FAF7F2] border border-[#EDE4D3] text-xs space-y-1">
                <span class="text-[10px] uppercase font-bold text-[#7A6E5F]">Guest Notes:</span>
                <p class="text-[#2C2723]">{{ $booking->special_notes }}</p>
            </div>
        @endif

        <!-- Terms & Barcode representation -->
        <div class="pt-6 border-t border-[#EDE4D3] flex flex-col sm:flex-row items-center justify-between gap-4 text-[10px] text-[#7A6E5F]">
            <div class="space-y-0.5 text-center sm:text-left">
                <p class="font-bold text-[#1A2C24]">Sanctuary Protocols:</p>
                <p>Please arrive 10 minutes prior to scheduled session.</p>
                <p>Cancellations or retiming requests must be made 3 hours in advance.</p>
            </div>

            <div class="text-center font-mono">
                <div class="h-8 tracking-widest text-xs flex items-center justify-center font-bold text-[#1A2C24]">
                    ||| | ||||| || |||| ||| |||| |
                </div>
                <span class="text-[9px]">{{ $booking->reference_code }}</span>
            </div>
        </div>

    </div>

</body>
</html>
