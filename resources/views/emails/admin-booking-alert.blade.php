@extends('emails.layouts.master')

@section('content')
<table width="100%" cellpadding="0" cellspacing="0" border="0">
    <!-- Notice Badge -->
    <tr>
        <td style="font-size: 11px; font-weight: 700; color: #b45309; letter-spacing: 0.22em; text-transform: uppercase;">
            Admin Reservation Alert
        </td>
    </tr>
    <tr>
        <td style="font-family: 'Playfair Display', Georgia, serif; font-size: 22px; font-weight: 700; color: #1A2C24; line-height: 1.3; padding-top: 6px;">
            New Online Booking: {{ $booking->reference_code }}
        </td>
    </tr>
    <tr>
        <td style="font-size: 14px; color: #5C5245; line-height: 1.6; padding-top: 12px;">
            A new guest appointment has just been registered through the public portal. Please review the particulars below and arrange front-desk preparation.
        </td>
    </tr>

    <!-- Guest & Appointment Details -->
    <tr>
        <td style="padding-top: 22px;">
            <table width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color: #FAF7F2; border-radius: 12px; border: 1px solid #EDE4D3; overflow: hidden;">
                <tr>
                    <td colspan="2" style="padding: 12px 18px; background-color: #F2ECE1; font-family: 'Playfair Display', Georgia, serif; font-size: 13px; font-weight: 700; color: #1A2C24;">
                        Guest &amp; Treatment Summary
                    </td>
                </tr>
                <tr>
                    <td style="padding: 10px 18px; font-size: 12px; color: #7A6E5F; border-bottom: 1px solid #EDE4D3; width: 38%;">Guest Name</td>
                    <td style="padding: 10px 18px; font-size: 13px; font-weight: 700; color: #1A2C24; border-bottom: 1px solid #EDE4D3;">
                        {{ $booking->customer_name }}
                    </td>
                </tr>
                <tr>
                    <td style="padding: 10px 18px; font-size: 12px; color: #7A6E5F; border-bottom: 1px solid #EDE4D3;">Phone Number</td>
                    <td style="padding: 10px 18px; font-size: 13px; font-weight: 600; color: #1A2C24; border-bottom: 1px solid #EDE4D3;">
                        <a href="tel:{{ $booking->customer_phone }}" style="color: #1A2C24; text-decoration: none;">{{ $booking->customer_phone }}</a>
                    </td>
                </tr>
                @if($booking->customer_email)
                <tr>
                    <td style="padding: 10px 18px; font-size: 12px; color: #7A6E5F; border-bottom: 1px solid #EDE4D3;">Guest Email</td>
                    <td style="padding: 10px 18px; font-size: 12px; color: #1A2C24; border-bottom: 1px solid #EDE4D3;">
                        {{ $booking->customer_email }}
                    </td>
                </tr>
                @endif
                <tr>
                    <td style="padding: 10px 18px; font-size: 12px; color: #7A6E5F; border-bottom: 1px solid #EDE4D3;">Service Booked</td>
                    <td style="padding: 10px 18px; font-size: 13px; font-weight: 600; color: #1A2C24; border-bottom: 1px solid #EDE4D3;">
                        {{ $booking->service->name ?? $booking->service->title ?? 'Bespoke Service' }}
                    </td>
                </tr>
                <tr>
                    <td style="padding: 10px 18px; font-size: 12px; color: #7A6E5F; border-bottom: 1px solid #EDE4D3;">Requested Specialist</td>
                    <td style="padding: 10px 18px; font-size: 13px; color: #1A2C24; border-bottom: 1px solid #EDE4D3;">
                        {{ $booking->therapist->name ?? 'Any Senior Specialist' }}
                    </td>
                </tr>
                <tr>
                    <td style="padding: 10px 18px; font-size: 12px; color: #7A6E5F; border-bottom: 1px solid #EDE4D3;">Slot</td>
                    <td style="padding: 10px 18px; font-size: 13px; font-weight: 700; color: #9B7B4B; border-bottom: 1px solid #EDE4D3;">
                        {{ $booking->booking_date }} at {{ $booking->time_slot }}
                    </td>
                </tr>
                <tr>
                    <td style="padding: 10px 18px; font-size: 12px; color: #7A6E5F; border-bottom: 1px solid #EDE4D3;">Amount Payable</td>
                    <td style="padding: 10px 18px; font-size: 13px; font-weight: 700; color: #1A2C24; border-bottom: 1px solid #EDE4D3;">
                        BDT {{ number_format($booking->total_price) }}
                    </td>
                </tr>
                @if($booking->special_notes)
                <tr>
                    <td style="padding: 10px 18px; font-size: 12px; color: #7A6E5F;">Guest Instructions</td>
                    <td style="padding: 10px 18px; font-size: 12px; color: #1A2C24; font-style: italic;">
                        "{{ $booking->special_notes }}"
                    </td>
                </tr>
                @endif
            </table>
        </td>
    </tr>

    <!-- Action Link -->
    <tr>
        <td align="center" style="padding-top: 28px;">
            <table cellpadding="0" cellspacing="0" border="0">
                <tr>
                    <td align="center" style="background-color: #1A2C24; border-radius: 10px; padding: 13px 26px;">
                        <a href="{{ !empty($booking->id) ? route('admin.bookings.show', $booking) : route('admin.bookings.index') }}" style="color: #FAF7F2; font-size: 12px; font-weight: 700; letter-spacing: 0.16em; text-transform: uppercase; text-decoration: none; display: inline-block;">
                            Manage Booking in Admin
                        </a>
                    </td>
                </tr>
            </table>
        </td>
    </tr>
</table>
@endsection
