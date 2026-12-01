@extends('layouts.app')

@section('title', 'Concierge & Sanctuary Location — AURELIA')
@section('meta_description', 'Connect with the Aurelia Concierge desk for private suite reservations, corporate retreats, or arrival directions.')

@section('content')
<div class="bg-[#F4EEE4] text-[#171513] min-h-screen">
    <!-- 1. Header Banner -->
    <section class="py-20 sm:py-28 border-b border-[#E3D7C4] relative overflow-hidden bg-[#EAE0D0]/85">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10 space-y-4">
            <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-[#F4EEE4] text-[#B49464] text-xs font-semibold uppercase tracking-widest border border-[#E3D7C4]">
                <span class="w-1.5 h-1.5 rounded-full bg-[#B49464]"></span>
                Sanctum Concierge Desk
            </span>
            <h1 class="font-serif text-4xl sm:text-5xl lg:text-6xl font-light text-[#171513] tracking-tight leading-tight">
                Connect with Our Concierge
            </h1>
            <p class="text-base sm:text-lg text-[#5C554E] max-w-2xl mx-auto font-light leading-relaxed">
                We are at your service for confidential booking inquiries, private suite buyouts, corporate executive wellness retreats, or bespoke dietary compounding.
            </p>
        </div>
    </section>

    <!-- 2. Contact Grid -->
    <section class="py-20 sm:py-28 bg-[#F4EEE4]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">
                
                <!-- Left Details (5 cols) -->
                <div class="lg:col-span-5 space-y-8">
                    <!-- Info Card -->
                    <div class="bg-white rounded-3xl p-8 sm:p-9 border border-[#E3D7C4] shadow-[0_4px_30px_rgba(23,21,19,0.03)] space-y-6">
                        <div>
                            <span class="text-xs uppercase tracking-widest text-[#B49464] font-semibold block mb-1">Sanctum Location</span>
                            <h3 class="font-serif text-2xl font-light text-[#171513]">Aurelia Subterranean Sanctum</h3>
                        </div>
                        
                        <div class="space-y-6 text-sm text-[#5C554E]">
                            <div class="flex items-start gap-4">
                                <div class="w-10 h-10 rounded-full bg-[#F4EEE4] text-[#B49464] border border-[#E3D7C4] flex items-center justify-center shrink-0 mt-0.5">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                </div>
                                <div>
                                    <span class="font-semibold text-[#171513] block text-xs uppercase tracking-wider">Sanctuary Address</span>
                                    <p class="text-sm text-[#5C554E] mt-1 leading-relaxed font-light">
                                        {{ site_setting('site_address', 'Plot 14, Lotus Enclave, Lakeview Avenue, Gulshan-2, Dhaka') }}
                                    </p>
                                </div>
                            </div>

                            <div class="flex items-start gap-4">
                                <div class="w-10 h-10 rounded-full bg-[#F4EEE4] text-[#B49464] border border-[#E3D7C4] flex items-center justify-center shrink-0 mt-0.5">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                                </div>
                                <div>
                                    <span class="font-semibold text-[#171513] block text-xs uppercase tracking-wider">Concierge Telephone</span>
                                    <p class="text-sm text-[#5C554E] mt-1 font-light">
                                        <a href="tel:{{ site_setting('site_phone', '+880 1800 287354') }}" class="hover:text-[#B49464] transition">{{ site_setting('site_phone', '+880 1800 287354') }}</a>
                                    </p>
                                </div>
                            </div>

                            <div class="flex items-start gap-4">
                                <div class="w-10 h-10 rounded-full bg-[#F4EEE4] text-[#B49464] border border-[#E3D7C4] flex items-center justify-center shrink-0 mt-0.5">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                                </div>
                                <div>
                                    <span class="font-semibold text-[#171513] block text-xs uppercase tracking-wider">Direct Electronic Inquiries</span>
                                    <p class="text-sm text-[#5C554E] mt-1 font-light">
                                        <a href="mailto:{{ site_setting('site_email', 'concierge@aureliabaths.com') }}" class="hover:text-[#B49464] transition">{{ site_setting('site_email', 'concierge@aureliabaths.com') }}</a>
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Arrival & Hours -->
                        <div class="pt-6 border-t border-[#E3D7C4] space-y-4">
                            <h4 class="font-serif font-normal text-base text-[#171513]">Sanctuary Operating Hours</h4>
                            <div class="space-y-2 text-xs text-[#5C554E]">
                                <div class="flex justify-between py-1 border-b border-[#FAF8F5]">
                                    <span>Monday – Thursday:</span>
                                    <span class="font-semibold text-[#171513]">{{ site_setting('hours_mon_thu', '08:00 – 22:30') }}</span>
                                </div>
                                <div class="flex justify-between py-1 border-b border-[#FAF8F5]">
                                    <span>Friday – Sunday:</span>
                                    <span class="font-semibold text-[#171513]">{{ site_setting('hours_fri_sun', '07:30 – 23:30') }}</span>
                                </div>
                                <div class="flex justify-between py-1 text-[#8C827A]">
                                    <span>Last Entry:</span>
                                    <span>90 mins before closing</span>
                                </div>
                            </div>
                        </div>

                        <!-- Direct WhatsApp Concierge Button -->
                        <div class="pt-4 border-t border-[#E3D7C4]">
                            <a href="https://wa.me/8801800287354" target="_blank" rel="noopener noreferrer" 
                               class="btn-luxury-forest w-full inline-flex items-center justify-center gap-2.5 py-3.5 px-4 rounded-2xl text-xs font-semibold uppercase tracking-wider">
                                <svg class="w-4 h-4 text-[#E6CB9A]" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/></svg>
                                <span>Chat Live on WhatsApp</span>
                            </a>
                        </div>
                    </div>

                    <!-- Quick Transportation & Valet Info -->
                    <div class="card-luxury-elevated rounded-3xl p-7 space-y-4">
                        <span class="text-xs uppercase tracking-widest text-[#8E6A34] font-semibold block">Arrival &amp; Access</span>
                        <div class="space-y-3 text-xs text-[#525A53] font-light leading-relaxed">
                            <p>
                                <strong class="text-[#18231D]">Valet Parking:</strong> Complimentary subterranean valet parking is available at the Lotus Enclave entrance on Lakeview Avenue.
                            </p>
                            <p>
                                <strong class="text-[#18231D]">Private Elevator:</strong> Direct secure elevator to the sanctuary floor ensures complete confidentiality and discreet arrival.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Right Form (7 cols) -->
                <div class="lg:col-span-7 card-luxury-elevated rounded-3xl p-8 sm:p-10 space-y-6">
                    <div>
                        <span class="text-xs uppercase tracking-widest text-[#8E6A34] font-semibold block mb-1">Direct Inquiry Desk</span>
                        <h3 class="font-serif-luxury text-2xl sm:text-3xl font-light text-[#18231D]">Submit Confidential Inquiry</h3>
                        <p class="text-sm text-[#525A53] mt-1 font-light">
                            Our Head Concierge will reply within 3 business hours.
                        </p>
                    </div>

                    <form action="{{ route('inquiry.store') }}" method="POST" class="space-y-6">
                        @csrf
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                            <div>
                                <label for="name" class="block text-xs uppercase tracking-wider text-[#525A53] font-semibold mb-2">Full Name *</label>
                                <input type="text" name="name" id="name" required value="{{ old('name') }}" placeholder="Your Title &amp; Name" class="input-luxury w-full px-4 py-3 rounded-xl text-sm">
                            </div>
                            <div>
                                <label for="phone" class="block text-xs uppercase tracking-wider text-[#525A53] font-semibold mb-2">Phone Number *</label>
                                <input type="text" name="phone" id="phone" required value="{{ old('phone') }}" placeholder="+880 1..." class="input-luxury w-full px-4 py-3 rounded-xl text-sm">
                            </div>
                        </div>

                        <div>
                            <label for="email" class="block text-xs uppercase tracking-wider text-[#525A53] font-semibold mb-2">Email Address</label>
                            <input type="email" name="email" id="email" value="{{ old('email') }}" placeholder="patron@example.com" class="input-luxury w-full px-4 py-3 rounded-xl text-sm">
                        </div>

                        <div>
                            <label for="subject" class="block text-xs uppercase tracking-wider text-[#525A53] font-semibold mb-2">Inquiry Type</label>
                            <select name="subject" id="subject" class="input-luxury w-full px-4 py-3 rounded-xl text-sm">
                                <option value="Day Spa Package Booking">Day Spa Package Booking</option>
                                <option value="Private VIP Couples Suite">Private VIP Couples Suite</option>
                                <option value="Corporate Executive Retreat">Corporate Executive Retreat</option>
                                <option value="Bridal Spa Party">Bridal Spa Party</option>
                                <option value="Gift Voucher Order">Gift Voucher Order</option>
                                <option value="General Inquiry">General Inquiry</option>
                            </select>
                        </div>

                        <div>
                            <label for="message" class="block text-xs uppercase tracking-wider text-[#525A53] font-semibold mb-2">Message *</label>
                            <textarea name="message" id="message" rows="4" required placeholder="Tell us how we may curate your sanctuary visit..." class="input-luxury w-full px-4 py-3 rounded-xl text-sm">{{ old('message') }}</textarea>
                        </div>

                        <button type="submit" class="btn-luxury-forest w-full py-4 px-6 rounded-full text-xs uppercase tracking-widest font-semibold cursor-pointer">
                            Submit Confidential Inquiry
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- 3. Frequently Asked Contact Questions -->
    <section class="py-20 sm:py-28 bg-[#EAE0D0]/65 border-t border-b border-[#DFD2BC]">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
            <div class="text-center space-y-3">
                <span class="pill-sanctuary">Sanctuary Information</span>
                <h2 class="font-serif-luxury text-3xl sm:text-4xl font-light text-[#18231D]">
                    VISITING GUIDELINES &amp; POLICIES
                </h2>
                <div class="section-ornament"><span class="section-ornament-diamond">&diams;</span></div>
                <p class="text-sm text-[#525A53] font-light">
                    Everything to help prepare for your seamless arrival.
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div class="card-luxury-elevated p-6 rounded-2xl space-y-2">
                    <h5 class="font-serif-luxury text-lg text-[#18231D]">Do I need to book in advance?</h5>
                    <p class="text-xs text-[#525A53] font-light leading-relaxed">
                        Yes. Because we maintain strict capacity limits of 14 patrons per hour, reservations are strictly required to ensure tranquility and individual privacy.
                    </p>
                </div>

                <div class="card-luxury-elevated p-6 rounded-2xl space-y-2">
                    <h5 class="font-serif-luxury text-lg text-[#18231D]">What amenities are provided?</h5>
                    <p class="text-xs text-[#525A53] font-light leading-relaxed">
                        We provide organic waffle robes, cushioned slippers, plush bath towels, private digital lockers, rain showers, and natural botanical toiletries.
                    </p>
                </div>

                <div class="card-luxury-elevated p-6 rounded-2xl space-y-2">
                    <h5 class="font-serif-luxury text-lg text-[#18231D]">Can I request male or female therapists?</h5>
                    <p class="text-xs text-[#525A53] font-light leading-relaxed">
                        Absolutely. During the online booking process or via phone, you may select your preferred practitioner by name, gender, and specialty.
                    </p>
                </div>

                <div class="card-luxury-elevated p-6 rounded-2xl space-y-2">
                    <h5 class="font-serif-luxury text-lg text-[#18231D]">Are private group buyouts available?</h5>
                    <p class="text-xs text-[#525A53] font-light leading-relaxed">
                        Yes. The entire sanctuary or private couples wings can be reserved for private bridal, executive, or family gatherings with customized catering.
                    </p>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
