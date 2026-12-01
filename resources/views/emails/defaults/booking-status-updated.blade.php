@extends('emails.layouts.master')

@section('content')
<table width="100%" cellpadding="0" cellspacing="0" border="0">
    <!-- Notice Badge -->
    <tr>
        <td style="font-size: 11px; font-weight: 700; color: #9B7B4B; letter-spacing: 0.22em; text-transform: uppercase;">
            Status Update
        </td>
    </tr>
    <tr>
        <td style="font-family: 'Playfair Display', Georgia, serif; font-size: 22px; font-weight: 700; color: #1A2C24; line-height: 1.3; padding-top: 6px;">
            Appointment Status: {{ ucfirst($booking->status) }}
        </td>
    </tr>
    <tr>
        <td style="font-size: 14px; color: #5C5245; line-height: 1.6; padding-top: 12px;">
            Dear {{ $booking->customer_name }}, the operational status of your appointment (Ref: <strong>{{ $booking->reference_code }}</strong>) has been updated by our concierge desk.
        </td>
    </tr>

    <!-- Status Highlight Box -->
    <tr>
        <td style="padding-top: 20px;">
            <table width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color: #FAF7F2; border-radius: 12px; border: 1px solid #EDE4D3; padding: 18px;">
                <tr>
                    <td>
                        <div style="font-size: 11px; font-weight: 700; color: #7A6E5F; text-transform: uppercase; letter-spacing: 0.15em;">Current Status</div>
                        <div style="font-family: 'Playfair Display', Georgia, serif; font-size: 20px; font-weight: 700; color: #1A2C24; padding-top: 4px;">
                            {{ ucfirst($booking->status) }}
                        </div>
                        @if($booking->status_note)
                        <div style="font-size: 12px; color: #5C5245; padding-top: 6px; font-style: italic;">
                            "{{ $booking->status_note }}"
                        </div>
                        @endif
                    </td>
                </tr>
            </table>
        </td>
    </tr>

    <!-- Summary Details -->
    <tr>
        <td style="padding-top: 20px;">
            <table width="100%" cellpadding="0" cellspacing="0" border="0" style="font-size: 13px; color: #3A3229;">
                <tr>
                    <td style="padding: 6px 0; color: #7A6E5F; width: 35%;">Treatment:</td>
                    <td style="padding: 6px 0; font-weight: 600; color: #1A2C24;">{{ $booking->service->name ?? $booking->service->title ?? 'Bespoke Ritual' }}</td>
                </tr>
                <tr>
                    <td style="padding: 6px 0; color: #7A6E5F;">Specialist:</td>
                    <td style="padding: 6px 0; color: #1A2C24;">{{ $booking->therapist->name ?? 'Assigned Specialist' }}</td>
                </tr>
                <tr>
                    <td style="padding: 6px 0; color: #7A6E5F;">Date &amp; Time:</td>
                    <td style="padding: 6px 0; font-weight: 600; color: #1A2C24;">{{ $booking->booking_date }} at {{ $booking->time_slot }}</td>
                </tr>
            </table>
        </td>
    </tr>

    <!-- Action Button -->
    <tr>
        <td align="center" style="padding-top: 28px;">
            <table cellpadding="0" cellspacing="0" border="0">
                <tr>
                    <td align="center" style="background-color: #1A2C24; border-radius: 10px; padding: 13px 26px;">
                        <a href="{{ route('booking.confirmation', ['reference' => $booking->reference_code ?? 'SAMPLE']) }}" style="color: #FAF7F2; font-size: 12px; font-weight: 700; letter-spacing: 0.16em; text-transform: uppercase; text-decoration: none; display: inline-block;">
                            View Digital Voucher
                        </a>
                    </td>
                </tr>
            </table>
        </td>
    </tr>
</table>
@endsection
