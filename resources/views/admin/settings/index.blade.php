@extends('layouts.admin')

@section('title', 'Site Settings & Content')
@section('header_title', 'Sanctuary Configuration')
@section('header_subtitle', 'Edit site contact info, operating hours, hero headlines, and founder story')

@section('content')
<div class="max-w-4xl mx-auto">
    <form action="{{ route('admin.settings.update') }}" method="POST" class="space-y-8">
        @csrf

        <!-- 1. General Sanctuary Identity -->
        <div class="bg-white p-6 sm:p-8 rounded-3xl border border-[#EDE4D3] shadow-sm space-y-6">
            <div class="border-b border-[#EDE4D3] pb-4">
                <h2 class="font-serif font-bold text-lg text-[#1A2C24]">General Identity</h2>
                <p class="text-xs text-[#7A6E5F]">Global brand naming and metadata</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div>
                    <label for="site_name" class="block text-xs uppercase tracking-wider font-semibold text-[#7A6E5F] mb-2">Sanctuary Name</label>
                    <input type="text" name="site_name" id="site_name" value="{{ old('site_name', $settings['site_name']->value ?? "Sumi's Beauty World") }}" required
                           class="w-full px-4 py-2.5 rounded-xl border border-[#EDE4D3] text-sm focus:outline-none focus:border-[#C5A880] focus:ring-1 focus:ring-[#C5A880]">
                </div>

                <div>
                    <label for="site_tagline" class="block text-xs uppercase tracking-wider font-semibold text-[#7A6E5F] mb-2">Brand Tagline</label>
                    <input type="text" name="site_tagline" id="site_tagline" value="{{ old('site_tagline', $settings['site_tagline']->value ?? 'Luxury Beauty, Salon & Spa Sanctuary') }}" required
                           class="w-full px-4 py-2.5 rounded-xl border border-[#EDE4D3] text-sm focus:outline-none focus:border-[#C5A880] focus:ring-1 focus:ring-[#C5A880]">
                </div>
            </div>
        </div>

        <!-- 2. Contact Information & Studio Hours -->
        <div class="bg-white p-6 sm:p-8 rounded-3xl border border-[#EDE4D3] shadow-sm space-y-6">
            <div class="border-b border-[#EDE4D3] pb-4">
                <h2 class="font-serif font-bold text-lg text-[#1A2C24]">Contact & Operating Hours</h2>
                <p class="text-xs text-[#7A6E5F]">Studio address, direct telephone lines, and weekly schedules</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div>
                    <label for="site_phone" class="block text-xs uppercase tracking-wider font-semibold text-[#7A6E5F] mb-2">Primary Phone Line</label>
                    <input type="text" name="site_phone" id="site_phone" value="{{ old('site_phone', $settings['site_phone']->value ?? '+880 1700 000000') }}" required
                           class="w-full px-4 py-2.5 rounded-xl border border-[#EDE4D3] text-sm focus:outline-none focus:border-[#C5A880] focus:ring-1 focus:ring-[#C5A880]">
                </div>

                <div>
                    <label for="site_phone_secondary" class="block text-xs uppercase tracking-wider font-semibold text-[#7A6E5F] mb-2">Secondary / Concierge Phone</label>
                    <input type="text" name="site_phone_secondary" id="site_phone_secondary" value="{{ old('site_phone_secondary', $settings['site_phone_secondary']->value ?? '+1 (800) 555-0199') }}"
                           class="w-full px-4 py-2.5 rounded-xl border border-[#EDE4D3] text-sm focus:outline-none focus:border-[#C5A880] focus:ring-1 focus:ring-[#C5A880]">
                </div>

                <div>
                    <label for="site_email" class="block text-xs uppercase tracking-wider font-semibold text-[#7A6E5F] mb-2">Official Email</label>
                    <input type="email" name="site_email" id="site_email" value="{{ old('site_email', $settings['site_email']->value ?? 'concierge@sumisbeautyworld.com') }}" required
                           class="w-full px-4 py-2.5 rounded-xl border border-[#EDE4D3] text-sm focus:outline-none focus:border-[#C5A880] focus:ring-1 focus:ring-[#C5A880]">
                </div>

                <div>
                    <label for="site_address" class="block text-xs uppercase tracking-wider font-semibold text-[#7A6E5F] mb-2">Studio Physical Address</label>
                    <input type="text" name="site_address" id="site_address" value="{{ old('site_address', $settings['site_address']->value ?? 'Plot 42, Road 7/A, Gulshan-2, Dhaka') }}" required
                           class="w-full px-4 py-2.5 rounded-xl border border-[#EDE4D3] text-sm focus:outline-none focus:border-[#C5A880] focus:ring-1 focus:ring-[#C5A880]">
                </div>

                <div>
                    <label for="hours_mon_thu" class="block text-xs uppercase tracking-wider font-semibold text-[#7A6E5F] mb-2">Hours: Monday – Thursday</label>
                    <input type="text" name="hours_mon_thu" id="hours_mon_thu" value="{{ old('hours_mon_thu', $settings['hours_mon_thu']->value ?? '9:00 AM – 9:00 PM') }}" required
                           class="w-full px-4 py-2.5 rounded-xl border border-[#EDE4D3] text-sm focus:outline-none focus:border-[#C5A880] focus:ring-1 focus:ring-[#C5A880]">
                </div>

                <div>
                    <label for="hours_fri_sun" class="block text-xs uppercase tracking-wider font-semibold text-[#7A6E5F] mb-2">Hours: Friday – Sunday</label>
                    <input type="text" name="hours_fri_sun" id="hours_fri_sun" value="{{ old('hours_fri_sun', $settings['hours_fri_sun']->value ?? '10:00 AM – 10:00 PM') }}" required
                           class="w-full px-4 py-2.5 rounded-xl border border-[#EDE4D3] text-sm focus:outline-none focus:border-[#C5A880] focus:ring-1 focus:ring-[#C5A880]">
                </div>
            </div>
        </div>

        <!-- 3. Homepage Hero Banner Content -->
        <div class="bg-white p-6 sm:p-8 rounded-3xl border border-[#EDE4D3] shadow-sm space-y-6">
            <div class="border-b border-[#EDE4D3] pb-4">
                <h2 class="font-serif font-bold text-lg text-[#1A2C24]">Homepage Hero Section</h2>
                <p class="text-xs text-[#7A6E5F]">Headline and narrative welcoming guests on the homepage banner</p>
            </div>

            <div class="space-y-4">
                <div>
                    <label for="hero_title" class="block text-xs uppercase tracking-wider font-semibold text-[#7A6E5F] mb-2">Main Headline</label>
                    <input type="text" name="hero_title" id="hero_title" value="{{ old('hero_title', $settings['hero_title']->value ?? 'Reveal Your Authentic Elegance & Radiance') }}" required
                           class="w-full px-4 py-2.5 rounded-xl border border-[#EDE4D3] text-sm focus:outline-none focus:border-[#C5A880] focus:ring-1 focus:ring-[#C5A880]">
                </div>

                <div>
                    <label for="hero_subtitle" class="block text-xs uppercase tracking-wider font-semibold text-[#7A6E5F] mb-2">Hero Narrative Subtitle</label>
                    <textarea name="hero_subtitle" id="hero_subtitle" rows="3" required
                              class="w-full px-4 py-2.5 rounded-xl border border-[#EDE4D3] text-sm focus:outline-none focus:border-[#C5A880] focus:ring-1 focus:ring-[#C5A880]">{{ old('hero_subtitle', $settings['hero_subtitle']->value ?? 'Where couture hair artistry, clinical facial renewals, and glamorous bridal styling meet serene spa tranquility in Dhaka.') }}</textarea>
                </div>
            </div>
        </div>

        <!-- 4. About Sanctuary & Founder Philosophy -->
        <div class="bg-white p-6 sm:p-8 rounded-3xl border border-[#EDE4D3] shadow-sm space-y-6">
            <div class="border-b border-[#EDE4D3] pb-4">
                <h2 class="font-serif font-bold text-lg text-[#1A2C24]">Founder Philosophy & About Story</h2>
                <p class="text-xs text-[#7A6E5F]">Sumi Rahman's vision displayed on the About Sanctuary portal</p>
            </div>

            <div class="space-y-4">
                <div>
                    <label for="about_founder_quote" class="block text-xs uppercase tracking-wider font-semibold text-[#7A6E5F] mb-2">Founder Quote</label>
                    <input type="text" name="about_founder_quote" id="about_founder_quote" value="{{ old('about_founder_quote', $settings['about_founder_quote']->value ?? 'True beauty is an intimate harmony between external radiance and inner peace.') }}" required
                           class="w-full px-4 py-2.5 rounded-xl border border-[#EDE4D3] text-sm focus:outline-none focus:border-[#C5A880] focus:ring-1 focus:ring-[#C5A880]">
                </div>

                <div>
                    <label for="about_founder_story" class="block text-xs uppercase tracking-wider font-semibold text-[#7A6E5F] mb-2">Founder Story & Vision Narrative</label>
                    <textarea name="about_founder_story" id="about_founder_story" rows="4" required
                              class="w-full px-4 py-2.5 rounded-xl border border-[#EDE4D3] text-sm focus:outline-none focus:border-[#C5A880] focus:ring-1 focus:ring-[#C5A880]">{{ old('about_founder_story', $settings['about_founder_story']->value ?? "Sumi's Beauty World was established with a singular conviction: beauty salons should not be loud, rushed, or superficial. They should be sanctuaries of restoration, craftsmanship, and uncompromised quality.") }}</textarea>
                </div>
            </div>
        </div>

        <!-- 5. Promotional Announcement Bar -->
        <div class="bg-white p-6 sm:p-8 rounded-3xl border border-[#EDE4D3] shadow-sm space-y-6">
            <div class="border-b border-[#EDE4D3] pb-4 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                <div>
                    <h2 class="font-serif font-bold text-lg text-[#1A2C24]">Top Announcement Bar</h2>
                    <p class="text-xs text-[#7A6E5F]">Global top ribbon for special privileges, holiday schedules, or seasonal promotions</p>
                </div>
                <label class="inline-flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="announcement_enabled" value="1" {{ old('announcement_enabled', $settings['announcement_enabled']->value ?? '1') == '1' ? 'checked' : '' }}
                           class="w-4 h-4 rounded border-[#EDE4D3] text-[#1A2C24] focus:ring-[#C5A880]">
                    <span class="text-xs font-semibold text-[#1A2C24]">Display Bar</span>
                </label>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                <div>
                    <label for="announcement_badge" class="block text-xs uppercase tracking-wider font-semibold text-[#7A6E5F] mb-2">Badge Text</label>
                    <input type="text" name="announcement_badge" id="announcement_badge" value="{{ old('announcement_badge', $settings['announcement_badge']->value ?? 'Grand Festive Privilege') }}"
                           class="w-full px-4 py-2.5 rounded-xl border border-[#EDE4D3] text-sm focus:outline-none focus:border-[#C5A880] focus:ring-1 focus:ring-[#C5A880]">
                </div>

                <div class="sm:col-span-2">
                    <label for="announcement_text" class="block text-xs uppercase tracking-wider font-semibold text-[#7A6E5F] mb-2">Announcement Message</label>
                    <input type="text" name="announcement_text" id="announcement_text" value="{{ old('announcement_text', $settings['announcement_text']->value ?? 'Complimentary 24K Gold Eye Mask with any Hydra Facial or Hair Rebonding session this month.') }}"
                           class="w-full px-4 py-2.5 rounded-xl border border-[#EDE4D3] text-sm focus:outline-none focus:border-[#C5A880] focus:ring-1 focus:ring-[#C5A880]">
                </div>

                <div class="sm:col-span-3">
                    <label for="announcement_link" class="block text-xs uppercase tracking-wider font-semibold text-[#7A6E5F] mb-2">Target Action Link (Optional)</label>
                    <input type="text" name="announcement_link" id="announcement_link" value="{{ old('announcement_link', $settings['announcement_link']->value ?? '/booking') }}" placeholder="/booking or https://..."
                           class="w-full px-4 py-2.5 rounded-xl border border-[#EDE4D3] text-sm focus:outline-none focus:border-[#C5A880] focus:ring-1 focus:ring-[#C5A880]">
                </div>
            </div>
        </div>

        <!-- 6. WhatsApp Concierge & Social Media Links -->
        <div class="bg-white p-6 sm:p-8 rounded-3xl border border-[#EDE4D3] shadow-sm space-y-6">
            <div class="border-b border-[#EDE4D3] pb-4 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                <div>
                    <h2 class="font-serif font-bold text-lg text-[#1A2C24]">WhatsApp Concierge & Social Channels</h2>
                    <p class="text-xs text-[#7A6E5F]">Configure floating chat widget and public social connectivity</p>
                </div>
                <label class="inline-flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="whatsapp_enabled" value="1" {{ old('whatsapp_enabled', $settings['whatsapp_enabled']->value ?? '1') == '1' ? 'checked' : '' }}
                           class="w-4 h-4 rounded border-[#EDE4D3] text-[#1A2C24] focus:ring-[#C5A880]">
                    <span class="text-xs font-semibold text-[#1A2C24]">Display Floating Widget</span>
                </label>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div>
                    <label for="site_whatsapp" class="block text-xs uppercase tracking-wider font-semibold text-[#7A6E5F] mb-2">WhatsApp Direct Number (With Country Code)</label>
                    <input type="text" name="site_whatsapp" id="site_whatsapp" value="{{ old('site_whatsapp', $settings['site_whatsapp']->value ?? '+8801700000000') }}"
                           placeholder="+8801700000000"
                           class="w-full px-4 py-2.5 rounded-xl border border-[#EDE4D3] text-sm focus:outline-none focus:border-[#C5A880] focus:ring-1 focus:ring-[#C5A880]">
                    <span class="text-[11px] text-[#7A6E5F] mt-1 block">Floating WhatsApp widget will direct guests to this number</span>
                </div>

                <div>
                    <label for="google_maps_url" class="block text-xs uppercase tracking-wider font-semibold text-[#7A6E5F] mb-2">Google Maps Embed / Navigation URL</label>
                    <input type="text" name="google_maps_url" id="google_maps_url" value="{{ old('google_maps_url', $settings['google_maps_url']->value ?? 'https://maps.google.com') }}"
                           class="w-full px-4 py-2.5 rounded-xl border border-[#EDE4D3] text-sm focus:outline-none focus:border-[#C5A880] focus:ring-1 focus:ring-[#C5A880]">
                </div>

                <div>
                    <label for="social_facebook" class="block text-xs uppercase tracking-wider font-semibold text-[#7A6E5F] mb-2">Facebook Page URL</label>
                    <input type="text" name="social_facebook" id="social_facebook" value="{{ old('social_facebook', $settings['social_facebook']->value ?? 'https://facebook.com/sumisbeautyworld') }}"
                           class="w-full px-4 py-2.5 rounded-xl border border-[#EDE4D3] text-sm focus:outline-none focus:border-[#C5A880] focus:ring-1 focus:ring-[#C5A880]">
                </div>

                <div>
                    <label for="social_instagram" class="block text-xs uppercase tracking-wider font-semibold text-[#7A6E5F] mb-2">Instagram Profile URL</label>
                    <input type="text" name="social_instagram" id="social_instagram" value="{{ old('social_instagram', $settings['social_instagram']->value ?? 'https://instagram.com/sumisbeautyworld') }}"
                           class="w-full px-4 py-2.5 rounded-xl border border-[#EDE4D3] text-sm focus:outline-none focus:border-[#C5A880] focus:ring-1 focus:ring-[#C5A880]">
                </div>

                <div class="sm:col-span-2">
                    <label for="social_tiktok" class="block text-xs uppercase tracking-wider font-semibold text-[#7A6E5F] mb-2">TikTok Profile URL</label>
                    <input type="text" name="social_tiktok" id="social_tiktok" value="{{ old('social_tiktok', $settings['social_tiktok']->value ?? 'https://tiktok.com/@sumisbeautyworld') }}"
                           class="w-full px-4 py-2.5 rounded-xl border border-[#EDE4D3] text-sm focus:outline-none focus:border-[#C5A880] focus:ring-1 focus:ring-[#C5A880]">
                </div>
            </div>
        </div>

        <!-- 7. Search Engine Optimization (SEO) & Meta Data -->
        <div class="bg-white p-6 sm:p-8 rounded-3xl border border-[#EDE4D3] shadow-sm space-y-6">
            <div class="border-b border-[#EDE4D3] pb-4">
                <h2 class="font-serif font-bold text-lg text-[#1A2C24]">SEO & Meta Search Configuration</h2>
                <p class="text-xs text-[#7A6E5F]">Fine-tune how Sumi's Beauty World appears on Google, Bing, and social shares</p>
            </div>

            <div class="space-y-4">
                <div>
                    <label for="meta_title" class="block text-xs uppercase tracking-wider font-semibold text-[#7A6E5F] mb-2">SEO Meta Title</label>
                    <input type="text" name="meta_title" id="meta_title" value="{{ old('meta_title', $settings['meta_title']->value ?? "Sumi's Beauty World — Luxury Beauty, Salon & Spa Sanctuary") }}"
                           class="w-full px-4 py-2.5 rounded-xl border border-[#EDE4D3] text-sm focus:outline-none focus:border-[#C5A880] focus:ring-1 focus:ring-[#C5A880]">
                </div>

                <div>
                    <label for="meta_description" class="block text-xs uppercase tracking-wider font-semibold text-[#7A6E5F] mb-2">SEO Meta Description</label>
                    <textarea name="meta_description" id="meta_description" rows="3"
                              class="w-full px-4 py-2.5 rounded-xl border border-[#EDE4D3] text-sm focus:outline-none focus:border-[#C5A880] focus:ring-1 focus:ring-[#C5A880]">{{ old('meta_description', $settings['meta_description']->value ?? "Sumi's Beauty World offers premier hair rebonding, clinical hydra facials, couture bridal make-up, nail extensions, and holistic spa treatments in Dhaka.") }}</textarea>
                </div>

                <div>
                    <label for="meta_keywords" class="block text-xs uppercase tracking-wider font-semibold text-[#7A6E5F] mb-2">SEO Keywords (Comma separated)</label>
                    <input type="text" name="meta_keywords" id="meta_keywords" value="{{ old('meta_keywords', $settings['meta_keywords']->value ?? 'beauty parlour dhaka, salon, spa, hydra facial, hair rebonding, makeup, bridal, sumis beauty world') }}"
                           class="w-full px-4 py-2.5 rounded-xl border border-[#EDE4D3] text-sm focus:outline-none focus:border-[#C5A880] focus:ring-1 focus:ring-[#C5A880]">
                </div>
            </div>
        </div>

        <!-- 8. SMTP Mail Server & Automated Email Notifications -->
        <div class="bg-white p-6 sm:p-8 rounded-3xl border border-[#EDE4D3] shadow-sm space-y-6">
            <div class="border-b border-[#EDE4D3] pb-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div>
                    <h2 class="font-serif font-bold text-lg text-[#1A2C24]">SMTP Mail Transport &amp; Email Dispatch</h2>
                    <p class="text-xs text-[#7A6E5F]">Configure automated guest welcome letters, booking slips, and real-time admin alerts</p>
                </div>
                <div class="flex flex-wrap items-center gap-3">
                    <a href="{{ route('admin.email-templates.index') }}" class="text-xs font-semibold text-[#9B7B4B] hover:text-[#1A2C24] underline-offset-4 hover:underline">
                        View Email Templates &rarr;
                    </a>
                    <label class="inline-flex items-center gap-2 cursor-pointer bg-[#FAF7F2] px-3.5 py-1.5 rounded-full border border-[#EDE4D3]">
                        <input type="checkbox" name="mail_enabled" value="1" {{ old('mail_enabled', $settings['mail_enabled']->value ?? '0') == '1' ? 'checked' : '' }}
                               class="w-4 h-4 rounded border-[#EDE4D3] text-[#1A2C24] focus:ring-[#C5A880]">
                        <span class="text-xs font-semibold text-[#1A2C24]">Enable Email Dispatch</span>
                    </label>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                <div>
                    <label for="mail_driver" class="block text-xs uppercase tracking-wider font-semibold text-[#7A6E5F] mb-2">Mail Delivery Method</label>
                    <select name="mail_driver" id="mail_driver" class="w-full px-4 py-2.5 rounded-xl border border-[#EDE4D3] text-sm focus:outline-none focus:border-[#C5A880] focus:ring-1 focus:ring-[#C5A880] bg-white">
                        @php $driver = old('mail_driver', $settings['mail_driver']->value ?? 'sendmail'); @endphp
                        <option value="sendmail" {{ $driver === 'sendmail' ? 'selected' : '' }}>Hostinger Server Mail (Native Sendmail)</option>
                        <option value="smtp" {{ $driver === 'smtp' ? 'selected' : '' }}>SMTP Server (Hostinger / Custom)</option>
                    </select>
                </div>

                <div>
                    <label for="mail_from_address" class="block text-xs uppercase tracking-wider font-semibold text-[#7A6E5F] mb-2">From Email Address</label>
                    <input type="email" name="mail_from_address" id="mail_from_address" value="{{ old('mail_from_address', $settings['mail_from_address']->value ?? 'no-reply@sumisbeautyworld.com') }}"
                           placeholder="no-reply@sumisbeautyworld.com"
                           class="w-full px-4 py-2.5 rounded-xl border border-[#EDE4D3] text-sm focus:outline-none focus:border-[#C5A880] focus:ring-1 focus:ring-[#C5A880]">
                </div>

                <div>
                    <label for="mail_from_name" class="block text-xs uppercase tracking-wider font-semibold text-[#7A6E5F] mb-2">From Sender Name</label>
                    <input type="text" name="mail_from_name" id="mail_from_name" value="{{ old('mail_from_name', $settings['mail_from_name']->value ?? "Sumi's Beauty World") }}"
                           placeholder="Sumi's Beauty World"
                           class="w-full px-4 py-2.5 rounded-xl border border-[#EDE4D3] text-sm focus:outline-none focus:border-[#C5A880] focus:ring-1 focus:ring-[#C5A880]">
                </div>

                <div>
                    <label for="mail_host" class="block text-xs uppercase tracking-wider font-semibold text-[#7A6E5F] mb-2">SMTP Host</label>
                    <input type="text" name="mail_host" id="mail_host" value="{{ old('mail_host', $settings['mail_host']->value ?? 'smtp.hostinger.com') }}"
                           placeholder="smtp.hostinger.com"
                           class="w-full px-4 py-2.5 rounded-xl border border-[#EDE4D3] text-sm focus:outline-none focus:border-[#C5A880] focus:ring-1 focus:ring-[#C5A880]">
                </div>

                <div>
                    <label for="mail_port" class="block text-xs uppercase tracking-wider font-semibold text-[#7A6E5F] mb-2">SMTP Port</label>
                    <input type="number" name="mail_port" id="mail_port" value="{{ old('mail_port', $settings['mail_port']->value ?? '587') }}"
                           placeholder="587"
                           class="w-full px-4 py-2.5 rounded-xl border border-[#EDE4D3] text-sm focus:outline-none focus:border-[#C5A880] focus:ring-1 focus:ring-[#C5A880]">
                </div>

                <div>
                    <label for="mail_encryption" class="block text-xs uppercase tracking-wider font-semibold text-[#7A6E5F] mb-2">Security Encryption</label>
                    <select name="mail_encryption" id="mail_encryption" class="w-full px-4 py-2.5 rounded-xl border border-[#EDE4D3] text-sm focus:outline-none focus:border-[#C5A880] focus:ring-1 focus:ring-[#C5A880] bg-white">
                        @php $enc = old('mail_encryption', $settings['mail_encryption']->value ?? 'tls'); @endphp
                        <option value="tls" {{ $enc === 'tls' ? 'selected' : '' }}>TLS (Recommended / Port 587)</option>
                        <option value="ssl" {{ $enc === 'ssl' ? 'selected' : '' }}>SSL (Port 465)</option>
                        <option value="none" {{ $enc === 'none' ? 'selected' : '' }}>None</option>
                    </select>
                </div>

                <div>
                    <label for="mail_username" class="block text-xs uppercase tracking-wider font-semibold text-[#7A6E5F] mb-2">SMTP Username / Email</label>
                    <input type="text" name="mail_username" id="mail_username" value="{{ old('mail_username', $settings['mail_username']->value ?? 'no-reply@sumisbeautyworld.com') }}"
                           placeholder="no-reply@sumisbeautyworld.com"
                           class="w-full px-4 py-2.5 rounded-xl border border-[#EDE4D3] text-sm focus:outline-none focus:border-[#C5A880] focus:ring-1 focus:ring-[#C5A880]">
                </div>

                <div>
                    <label for="mail_password" class="block text-xs uppercase tracking-wider font-semibold text-[#7A6E5F] mb-2">SMTP Password / App Key</label>
                    <input type="password" name="mail_password" id="mail_password" value="{{ old('mail_password', $settings['mail_password']->value ?? '') }}"
                           placeholder="••••••••••••"
                           class="w-full px-4 py-2.5 rounded-xl border border-[#EDE4D3] text-sm focus:outline-none focus:border-[#C5A880] focus:ring-1 focus:ring-[#C5A880]">
                </div>

                <div>
                    <label for="admin_alert_email" class="block text-xs uppercase tracking-wider font-semibold text-[#7A6E5F] mb-2">Admin Notification Inbox</label>
                    <input type="email" name="admin_alert_email" id="admin_alert_email" value="{{ old('admin_alert_email', $settings['admin_alert_email']->value ?? 'info@sumisbeautyworld.com') }}"
                           placeholder="admin@sumisbeautyworld.com"
                           class="w-full px-4 py-2.5 rounded-xl border border-[#EDE4D3] text-sm focus:outline-none focus:border-[#C5A880] focus:ring-1 focus:ring-[#C5A880]">
                    <span class="text-[11px] text-[#7A6E5F] mt-1 block">Receives real-time alerts when guests book or inquire</span>
                </div>
            </div>
        </div>

        <!-- Submit Button -->
        <div class="flex items-center justify-end gap-4">
            <button type="submit" class="w-full sm:w-auto px-8 py-3.5 rounded-xl bg-[#1A2C24] text-white text-xs font-semibold uppercase tracking-wider hover:bg-[#233A30] transition shadow-md text-center">
                Save &amp; Publish Settings
            </button>
        </div>
    </form>

    <!-- Quick Diagnostic Test Email Card -->
    <div class="mt-8 bg-[#FAF7F2] p-6 sm:p-8 rounded-3xl border border-[#EDE4D3]">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h3 class="font-serif font-bold text-base text-[#1A2C24]">SMTP Diagnostic Test</h3>
                <p class="text-xs text-[#7A6E5F] mt-0.5">Send a test notification to verify your mail server authentication</p>
            </div>
            <form action="{{ route('admin.settings.test-email') }}" method="POST" class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2 max-w-md w-full sm:w-auto">
                @csrf
                <input type="email" name="test_email" required value="{{ auth()->user()->email ?? 'admin@sumisbeautyworld.com' }}"
                       placeholder="recipient@example.com"
                       class="px-4 py-2.5 rounded-xl border border-[#EDE4D3] text-sm bg-white focus:outline-none focus:border-[#C5A880] focus:ring-1 focus:ring-[#C5A880] w-full sm:w-64">
                <button type="submit" class="w-full sm:w-auto px-5 py-2.5 rounded-xl bg-[#9B7B4B] text-white text-xs font-semibold uppercase tracking-wider hover:bg-[#1A2C24] transition shrink-0 text-center">
                    Send Test Email
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
