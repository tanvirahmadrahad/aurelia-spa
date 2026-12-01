@extends('emails.layouts.master')

@section('content')
<table width="100%" cellpadding="0" cellspacing="0" border="0">
    <!-- Header Subtitle -->
    <tr>
        <td style="font-size: 11px; font-weight: 700; color: #9B7B4B; letter-spacing: 0.22em; text-transform: uppercase;">
            Appointment Confirmation
        </td>
    </tr>
    <tr>
        <td style="font-family: 'Playfair Display', Georgia, serif; font-size: 24px; font-weight: 700; color: #1A2C24; line-height: 1.3; padding-top: 8px;">
            Your Sanctuary Session is Reserved
        </td>
    </tr>
    <tr>
        <td style="font-size: 14px; color: #5C5245; line-height: 1.7; padding-top: 14px;">
            Dear {{ $booking->customer_name }}, thank you for selecting Sumi's Beauty World. Your appointment has been successfully recorded in our reservation registry.
        </td>
    </tr>

    <!-- Reference Code Highlight Box -->
    <tr>
        <td style="padding-top: 22px;">
            <table width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color: #1A2C24; border-radius: 12px; padding: 22px; text-align: center;">
                <tr>
                    <td>
                        <div style="font-size: 10px; font-weight: 700; color: #C5A880; letter-spacing: 0.25em; text-transform: uppercase;">
                            Reservation Reference Code
                        </div>
                        <div style="font-family: 'Playfair Display', Georgia, serif; font-size: 28px; font-weight: 700; color: #FAF7F2; letter-spacing: 0.12em; padding-top: 6px;">
                            {{ $booking->reference_code }}
                        </div>
                        <div style="font-size: 11px; color: #A89F91; padding-top: 6px;">
                            Please present this reference number upon arrival at our reception sanctuary.
                        </div>
                    </td>
                </tr>
            </table>
        </td>
    </tr>

    <!-- Appointment Breakdown Table -->
    <tr>
        <td style="padding-top: 26px;">
            <table width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color: #FAF7F2; border-radius: 12px; border: 1px solid #EDE4D3; overflow: hidden;">
                <tr>
                    <td colspan="2" style="padding: 14px 18px; background-color: #F2ECE1; border-bottom: 1px solid #E5DCCB; font-family: 'Playfair Display', Georgia, serif; font-size: 14px; font-weight: 700; color: #1A2C24;">
                        Session Particulars
                    </td>
                </tr>
                <tr>
                    <td style="padding: 12px 18px; font-size: 12px; color: #7A6E5F; border-bottom: 1px solid #EDE4D3; width: 40%;">Treatment</td>
                    <td style="padding: 12px 18px; font-size: 13px; font-weight: 600; color: #1A2C24; border-bottom: 1px solid #EDE4D3;">
                        {{ $booking->service->name ?? $booking->service->title ?? 'Bespoke Beauty Service' }}
                    </td>
                </tr>
                <tr>
                    <td style="padding: 12px 18px; font-size: 12px; color: #7A6E5F; border-bottom: 1px solid #EDE4D3;">Scheduled Specialist</td>
                    <td style="padding: 12px 18px; font-size: 13px; font-weight: 600; color: #1A2C24; border-bottom: 1px solid #EDE4D3;">
                        {{ $booking->therapist->name ?? 'Assigned Master Specialist' }}
                    </td>
                </tr>
                <tr>
                    <td style="padding: 12px 18px; font-size: 12px; color: #7A6E5F; border-bottom: 1px solid #EDE4D3;">Date &amp; Time</td>
                    <td style="padding: 12px 18px; font-size: 13px; font-weight: 600; color: #1A2C24; border-bottom: 1px solid #EDE4D3;">
                        {{ \Carbon\Carbon::parse($booking->booking_date)->format('l, F j, Y') }} at {{ $booking->time_slot }}
                    </td>
                </tr>
                @if($booking->aroma_preference || $booking->pressure_preference)
                <tr>
                    <td style="padding: 12px 18px; font-size: 12px; color: #7A6E5F; border-bottom: 1px solid #EDE4D3;">Preferences</td>
                    <td style="padding: 12px 18px; font-size: 12px; color: #1A2C24; border-bottom: 1px solid #EDE4D3;">
                        {{ $booking->aroma_preference ? 'Aroma: '.$booking->aroma_preference : '' }}
                        {{ ($booking->aroma_preference && $booking->pressure_preference) ? ' | ' : '' }}
                        {{ $booking->pressure_preference ? 'Pressure: '.$booking->pressure_preference : '' }}
                    </td>
                </tr>
                @endif
                <tr>
                    <td style="padding: 12px 18px; font-size: 12px; color: #7A6E5F; border-bottom: 1px solid #EDE4D3;">Billing Total</td>
                    <td style="padding: 12px 18px; font-size: 14px; font-weight: 700; color: #1A2C24; border-bottom: 1px solid #EDE4D3;">
                        BDT {{ number_format($booking->total_price) }}
                        @if($booking->discount_amount > 0)
                            <span style="font-size: 11px; font-weight: 600; color: #15803d; margin-left: 6px;">(Saved BDT {{ number_format($booking->discount_amount) }})</span>
                        @endif
                    </td>
                </tr>
                <tr>
                    <td style="padding: 12px 18px; font-size: 12px; color: #7A6E5F;">Status</td>
                    <td style="padding: 12px 18px; font-size: 12px; font-weight: 700; color: #9B7B4B; text-transform: uppercase; letter-spacing: 0.1em;">
                        {{ ucfirst($booking->status) }}
                    </td>
                </tr>
            </table>
        </td>
    </tr>

    <!-- Arrival Etiquette Box -->
    <tr>
        <td style="padding-top: 24px;">
            <table width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color: #F8F5F0; border-left: 3px solid #C5A880; padding: 14px 18px;">
                <tr>
                    <td style="font-size: 12px; color: #5C5245; line-height: 1.6;">
                        <strong style="color: #1A2C24;">Arrival Etiquette:</strong> Please arrive 10 to 15 minutes prior to your scheduled slot to savor our complimentary herbal infusion and settle peacefully into your treatment suite.
                    </td>
                </tr>
            </table>
        </td>
    </tr>

    <!-- Action Buttons -->
    <tr>
        <td align="center" style="padding-top: 30px;">
            <table cellpadding="0" cellspacing="0" border="0">
                <tr>
                    <td align="center" style="background-color: #1A2C24; border-radius: 10px; padding: 14px 28px;">
                        <a href="{{ route('booking.confirmation', ['reference' => $booking->reference_code ?? 'SAMPLE']) }}" style="color: #FAF7F2; font-size: 12px; font-weight: 700; letter-spacing: 0.16em; text-transform: uppercase; text-decoration: none; display: inline-block;">
                            View Digital Voucher Online
                        </a>
                    </td>
                </tr>
            </table>
        </td>
    </tr>
</table>
@endsection
