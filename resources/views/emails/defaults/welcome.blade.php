@extends('emails.layouts.master')

@section('content')
<table width="100%" cellpadding="0" cellspacing="0" border="0">
    <!-- Salutation -->
    <tr>
        <td style="font-size: 11px; font-weight: 700; color: #9B7B4B; letter-spacing: 0.22em; text-transform: uppercase;">
            Sanctuary Privilege
        </td>
    </tr>
    <tr>
        <td style="font-family: 'Playfair Display', Georgia, serif; font-size: 24px; font-weight: 700; color: #1A2C24; line-height: 1.3; padding-top: 8px;">
            Welcome to Sumi's Beauty World, {{ $name }}
        </td>
    </tr>
    <tr>
        <td style="font-size: 14px; color: #5C5245; line-height: 1.7; padding-top: 16px;">
            It is our distinct honor to welcome you into our community of discerning patrons. At Sumi's Beauty World, we unite authentic international dermatological formulations, clinical precision, and holistic tranquility to deliver transformative beauty rituals.
        </td>
    </tr>

    <!-- Signature Offer / Privilege Coupon Box -->
    @if(!empty($promoCode))
    <tr>
        <td style="padding-top: 24px;">
            <table width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color: #FBF8F3; border: 1px dashed #C5A880; border-radius: 12px; padding: 20px;">
                <tr>
                    <td align="center">
                        <div style="font-size: 10px; font-weight: 700; color: #9B7B4B; letter-spacing: 0.2em; text-transform: uppercase;">
                            Exclusive First-Visit Privilege
                        </div>
                        <div style="font-family: 'Playfair Display', Georgia, serif; font-size: 26px; font-weight: 700; color: #1A2C24; letter-spacing: 0.1em; padding-top: 6px;">
                            {{ $promoCode }}
                        </div>
                        <div style="font-size: 12px; color: #6B5E4F; padding-top: 4px;">
                            Enjoy 15% complimentary savings on your maiden appointment. Apply this code during online reservation or present it upon arrival.
                        </div>
                    </td>
                </tr>
            </table>
        </td>
    </tr>
    @endif

    <!-- Signature Treatments Grid -->
    <tr>
        <td style="padding-top: 28px;">
            <div style="font-family: 'Playfair Display', Georgia, serif; font-size: 16px; font-weight: 700; color: #1A2C24; padding-bottom: 12px; border-bottom: 1px solid #EDE4D3;">
                Our Signature Sanctuary Rituals
            </div>
            <table width="100%" cellpadding="0" cellspacing="0" border="0" style="margin-top: 14px;">
                <tr>
                    <td width="50%" valign="top" style="padding: 8px 12px 14px 0;">
                        <div style="font-size: 13px; font-weight: 700; color: #1A2C24;">Silk Rebonding &amp; Keratin</div>
                        <div style="font-size: 12px; color: #6B5E4F; line-height: 1.5; padding-top: 3px;">Mirror-shine silky straightness with German protective complexes.</div>
                    </td>
                    <td width="50%" valign="top" style="padding: 8px 0 14px 12px;">
                        <div style="font-size: 13px; font-weight: 700; color: #1A2C24;">Clinical Hydra Facial</div>
                        <div style="font-size: 12px; color: #6B5E4F; line-height: 1.5; padding-top: 3px;">7-step vacuum vortex infusion for instant glass-skin radiance.</div>
                    </td>
                </tr>
                <tr>
                    <td width="50%" valign="top" style="padding: 8px 12px 14px 0;">
                        <div style="font-size: 13px; font-weight: 700; color: #1A2C24;">Couture Bridal Make-up</div>
                        <div style="font-size: 12px; color: #6B5E4F; line-height: 1.5; padding-top: 3px;">16-hour sweat-resistant HD bridal glamour by Sumi Rahman.</div>
                    </td>
                    <td width="50%" valign="top" style="padding: 8px 0 14px 12px;">
                        <div style="font-size: 13px; font-weight: 700; color: #1A2C24;">Sculpted Nail Artistry</div>
                        <div style="font-size: 12px; color: #6B5E4F; line-height: 1.5; padding-top: 3px;">OPI &amp; gel extensions crafted with surgical autoclave hygiene.</div>
                    </td>
                </tr>
            </table>
        </td>
    </tr>

    <!-- Action Button -->
    <tr>
        <td align="center" style="padding-top: 32px; padding-bottom: 12px;">
            <table cellpadding="0" cellspacing="0" border="0">
                <tr>
                    <td align="center" style="background-color: #1A2C24; border-radius: 10px; padding: 14px 32px;">
                        <a href="{{ route('booking.index') }}" style="color: #FAF7F2; font-size: 12px; font-weight: 700; letter-spacing: 0.18em; text-transform: uppercase; text-decoration: none; display: inline-block;">
                            Reserve Your Session
                        </a>
                    </td>
                </tr>
            </table>
        </td>
    </tr>

    <!-- Help note -->
    <tr>
        <td style="font-size: 12px; color: #7A6E5F; line-height: 1.6; text-align: center; padding-top: 16px;">
            Have questions or special requests? Speak directly with our front desk concierge at 
            <a href="tel:{{ site_setting('site_phone', '+8801700000000') }}" style="color: #9B7B4B; text-decoration: none; font-weight: 600;">{{ site_setting('site_phone', '+880 1700 000000') }}</a>.
        </td>
    </tr>
</table>
@endsection
