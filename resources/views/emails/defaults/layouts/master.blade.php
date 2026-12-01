<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $subject ?? "Sumi's Beauty World" }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400..900;1,400..900&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body style="margin: 0; padding: 0; background-color: #F8F5F0; font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; -webkit-font-smoothing: antialiased; color: #2C2723;">
    <table width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color: #F8F5F0; padding: 36px 12px;">
        <tr>
            <td align="center">
                <!-- Main Container -->
                <table width="100%" cellpadding="0" cellspacing="0" border="0" style="max-width: 640px; background-color: #FFFFFF; border-radius: 18px; overflow: hidden; border: 1px solid #E8DFD5; box-shadow: 0 10px 30px rgba(26, 44, 36, 0.08);">
                    
                    <!-- Top Gold Decorative Stripe -->
                    <tr>
                        <td height="5" style="background: linear-gradient(90deg, #1A2C24 0%, #C5A880 35%, #F3DE9C 50%, #C5A880 65%, #1A2C24 100%); line-height: 5px; font-size: 5px;">&nbsp;</td>
                    </tr>

                    <!-- Header -->
                    <tr>
                        <td align="center" style="background-color: #1A2C24; padding: 40px 28px 36px 28px;">
                            <table width="100%" cellpadding="0" cellspacing="0" border="0">
                                <tr>
                                    <td align="center">
                                        <div style="font-family: 'Playfair Display', Georgia, serif; font-size: 25px; font-weight: 700; color: #FAF7F2; letter-spacing: 0.16em; text-transform: uppercase;">
                                            Sumi's Beauty World
                                        </div>
                                        <div style="font-size: 11px; font-weight: 600; color: #C5A880; letter-spacing: 0.3em; text-transform: uppercase; margin-top: 8px;">
                                            Luxury Salon &amp; Spa Sanctuary
                                        </div>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <!-- Main Body Content Slot -->
                    <tr>
                        <td style="padding: 38px 36px; font-size: 15px; line-height: 1.7; color: #3A3229;">
                            @yield('content')
                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td style="background-color: #14221C; padding: 32px 24px; border-top: 1px solid rgba(197, 168, 128, 0.2);">
                            <table width="100%" cellpadding="0" cellspacing="0" border="0" style="text-align: center;">
                                <tr>
                                    <td style="font-family: 'Playfair Display', Georgia, serif; font-size: 15px; font-weight: 600; color: #FAF7F2; letter-spacing: 0.08em;">
                                        Sumi's Beauty World
                                    </td>
                                </tr>
                                <tr>
                                    <td style="font-size: 12px; color: #A89F91; line-height: 1.6; padding-top: 8px;">
                                        {{ site_setting('site_address', 'Concord Arcadia Shopping Mall, 1st Floor, Science Lab, Dhanmondi, Dhaka') }}<br>
                                        Inquiries &amp; Concierge: {{ site_setting('site_phone', '+880 1700 000000') }} | {{ site_setting('site_email', 'info@sumisbeautyworld.com') }}
                                    </td>
                                </tr>
                                <tr>
                                    <td style="padding-top: 16px;">
                                        <table align="center" cellpadding="0" cellspacing="0" border="0">
                                            <tr>
                                                <td style="padding: 0 8px;">
                                                    <a href="{{ route('home') }}" style="color: #C5A880; font-size: 11px; text-decoration: none; font-weight: 600; letter-spacing: 0.1em; text-transform: uppercase;">Website</a>
                                                </td>
                                                <td style="color: #6B5E4F; font-size: 11px;">|</td>
                                                <td style="padding: 0 8px;">
                                                    <a href="{{ route('services.index') }}" style="color: #C5A880; font-size: 11px; text-decoration: none; font-weight: 600; letter-spacing: 0.1em; text-transform: uppercase;">Treatments</a>
                                                </td>
                                                <td style="color: #6B5E4F; font-size: 11px;">|</td>
                                                <td style="padding: 0 8px;">
                                                    <a href="{{ route('booking.index') }}" style="color: #C5A880; font-size: 11px; text-decoration: none; font-weight: 600; letter-spacing: 0.1em; text-transform: uppercase;">Reserve</a>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="font-size: 11px; color: #6B5E4F; padding-top: 20px;">
                                        &copy; {{ date('Y') }} Sumi's Beauty World. All rights reserved.
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                </table>
            </td>
        </tr>
    </table>
</body>
</html>
