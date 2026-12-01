@extends('emails.layouts.master')

@section('content')
<table width="100%" cellpadding="0" cellspacing="0" border="0">
    <tr>
        <td style="font-size: 11px; font-weight: 700; color: #15803d; letter-spacing: 0.22em; text-transform: uppercase;">
            Diagnostics Test
        </td>
    </tr>
    <tr>
        <td style="font-family: 'Playfair Display', Georgia, serif; font-size: 22px; font-weight: 700; color: #1A2C24; line-height: 1.3; padding-top: 6px;">
            SMTP Connection Authenticated Successfully
        </td>
    </tr>
    <tr>
        <td style="font-size: 14px; color: #5C5245; line-height: 1.6; padding-top: 12px;">
            This is a test notification verifying that the automated email transport protocol for <strong>Sumi's Beauty World</strong> is operational and properly configured.
        </td>
    </tr>

    <tr>
        <td style="padding-top: 20px;">
            <table width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color: #FAF7F2; border-radius: 12px; border: 1px solid #EDE4D3; padding: 18px; font-size: 12px; color: #5C5245;">
                <tr>
                    <td style="padding: 4px 0; font-weight: 600; color: #1A2C24; width: 35%;">Recipient:</td>
                    <td style="padding: 4px 0;">{{ $recipientEmail }}</td>
                </tr>
                <tr>
                    <td style="padding: 4px 0; font-weight: 600; color: #1A2C24;">Sent Timestamp:</td>
                    <td style="padding: 4px 0;">{{ $sentAt }}</td>
                </tr>
                <tr>
                    <td style="padding: 4px 0; font-weight: 600; color: #1A2C24;">Server Status:</td>
                    <td style="padding: 4px 0; color: #15803d; font-weight: 700;">Active &amp; Ready for Automated Dispatch</td>
                </tr>
            </table>
        </td>
    </tr>
</table>
@endsection
