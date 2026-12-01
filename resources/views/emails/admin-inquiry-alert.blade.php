@extends('emails.layouts.master')

@section('content')
<table width="100%" cellpadding="0" cellspacing="0" border="0">
    <!-- Notice Badge -->
    <tr>
        <td style="font-size: 11px; font-weight: 700; color: #9B7B4B; letter-spacing: 0.22em; text-transform: uppercase;">
            Guest Inquiry Notification
        </td>
    </tr>
    <tr>
        <td style="font-family: 'Playfair Display', Georgia, serif; font-size: 22px; font-weight: 700; color: #1A2C24; line-height: 1.3; padding-top: 6px;">
            Inquiry from {{ $inquiry->name }}
        </td>
    </tr>
    <tr>
        <td style="font-size: 14px; color: #5C5245; line-height: 1.6; padding-top: 12px;">
            A visitor has submitted a message via the public inquiry form. Prompt response enhances guest conversion.
        </td>
    </tr>

    <!-- Inquiry Details Table -->
    <tr>
        <td style="padding-top: 20px;">
            <table width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color: #FAF7F2; border-radius: 12px; border: 1px solid #EDE4D3; overflow: hidden;">
                <tr>
                    <td colspan="2" style="padding: 12px 18px; background-color: #F2ECE1; font-family: 'Playfair Display', Georgia, serif; font-size: 13px; font-weight: 700; color: #1A2C24;">
                        Message Particulars
                    </td>
                </tr>
                <tr>
                    <td style="padding: 10px 18px; font-size: 12px; color: #7A6E5F; border-bottom: 1px solid #EDE4D3; width: 35%;">Category</td>
                    <td style="padding: 10px 18px; font-size: 12px; font-weight: 700; color: #9B7B4B; border-bottom: 1px solid #EDE4D3; text-transform: uppercase;">
                        {{ str_replace('_', ' ', $inquiry->type ?? 'contact') }}
                    </td>
                </tr>
                <tr>
                    <td style="padding: 10px 18px; font-size: 12px; color: #7A6E5F; border-bottom: 1px solid #EDE4D3;">Guest Name</td>
                    <td style="padding: 10px 18px; font-size: 13px; font-weight: 700; color: #1A2C24; border-bottom: 1px solid #EDE4D3;">
                        {{ $inquiry->name }}
                    </td>
                </tr>
                <tr>
                    <td style="padding: 10px 18px; font-size: 12px; color: #7A6E5F; border-bottom: 1px solid #EDE4D3;">Phone Number</td>
                    <td style="padding: 10px 18px; font-size: 13px; font-weight: 600; color: #1A2C24; border-bottom: 1px solid #EDE4D3;">
                        <a href="tel:{{ $inquiry->phone }}" style="color: #1A2C24; text-decoration: none;">{{ $inquiry->phone }}</a>
                    </td>
                </tr>
                @if($inquiry->email)
                <tr>
                    <td style="padding: 10px 18px; font-size: 12px; color: #7A6E5F; border-bottom: 1px solid #EDE4D3;">Email Address</td>
                    <td style="padding: 10px 18px; font-size: 12px; color: #1A2C24; border-bottom: 1px solid #EDE4D3;">
                        {{ $inquiry->email }}
                    </td>
                </tr>
                @endif
                @if($inquiry->subject)
                <tr>
                    <td style="padding: 10px 18px; font-size: 12px; color: #7A6E5F; border-bottom: 1px solid #EDE4D3;">Subject</td>
                    <td style="padding: 10px 18px; font-size: 13px; color: #1A2C24; border-bottom: 1px solid #EDE4D3;">
                        {{ $inquiry->subject }}
                    </td>
                </tr>
                @endif
                <tr>
                    <td colspan="2" style="padding: 14px 18px; font-size: 13px; color: #3A3229; line-height: 1.6; background-color: #FFFFFF;">
                        <strong style="color: #1A2C24; display: block; margin-bottom: 4px;">Message Content:</strong>
                        "{{ $inquiry->message }}"
                    </td>
                </tr>
            </table>
        </td>
    </tr>

    <!-- Action Link -->
    <tr>
        <td align="center" style="padding-top: 28px;">
            <table cellpadding="0" cellspacing="0" border="0">
                <tr>
                    <td align="center" style="background-color: #1A2C24; border-radius: 10px; padding: 13px 26px;">
                        <a href="{{ route('admin.inquiries.index') }}" style="color: #FAF7F2; font-size: 12px; font-weight: 700; letter-spacing: 0.16em; text-transform: uppercase; text-decoration: none; display: inline-block;">
                            View in Admin Inquiries
                        </a>
                    </td>
                </tr>
            </table>
        </td>
    </tr>
</table>
@endsection
