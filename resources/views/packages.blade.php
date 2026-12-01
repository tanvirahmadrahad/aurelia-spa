@extends('layouts.app')

@section('title', 'Curated Day Spa Packages & Memberships — AURELIA')
@section('meta_description', 'Explore our curated luxury day spa packages: Half-day retreats, couple romance spa packages, and full-day restorative sanctuaries.')

@section('content')
<div class="bg-[#F4EEE4] text-[#171513] min-h-screen">
    
    <!-- 1. Header Banner -->
    <section class="py-20 sm:py-28 border-b border-[#E3D7C4] relative overflow-hidden bg-[#EAE0D0]/85">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10 space-y-4">
            <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-[#F4EEE4] text-[#B49464] text-xs font-semibold uppercase tracking-widest border border-[#E3D7C4] shadow-2xs">
                <span class="w-1.5 h-1.5 rounded-full bg-[#B49464] animate-pulse"></span>
                Privileges &bull; Day Spa Packages &bull; VIP Memberships
            </span>
            <h1 class="font-serif text-4xl sm:text-5xl lg:text-6xl font-light text-[#171513] tracking-tight leading-tight">
                Sanctuary Passes &amp; VIP Memberships
            </h1>
            <p class="text-base sm:text-lg text-[#5C554E] max-w-2xl mx-auto font-light leading-relaxed">
                Whether you seek a quiet afternoon of massage and facial restoration, an immersive couples retreat, or year-round unlimited sanctuary membership.
            </p>
        </div>
    </section>

    <!-- 2. Curated Combo Packages & Memberships -->
    <section class="py-20 sm:py-28 bg-[#F4EEE4] border-b border-[#E3D7C4]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-16 space-y-3">
                <span class="text-xs uppercase tracking-widest text-[#B49464] font-semibold">Bespoke Access</span>
                <h2 class="font-serif text-3xl sm:text-4xl font-light text-[#171513]">
                    CHOOSE YOUR DAY SPA RETREAT
                </h2>
                <p class="text-sm text-[#5C554E] font-light">
                    Every pass includes pre-warmed organic linen robes, plush bath towels, and cedar slippers.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 items-stretch">
                @foreach($memberships as $plan)
                    <div class="{{ $plan->is_popular ? 'bg-[#141A16] text-[#F4EEE4] border border-[#CFA96E] shadow-[0_24px_60px_rgba(14,22,17,0.28)] lg:-translate-y-2' : 'card-luxury-elevated text-[#18231D]' }} rounded-3xl p-8 sm:p-9 flex flex-col justify-between transition-all duration-300 relative">
                        @if($plan->badge)
                            <div class="absolute -top-3.5 right-8 px-4 py-1 rounded-full {{ $plan->is_popular ? 'bg-gradient-to-r from-[#DEC08D] to-[#B88E4F] text-[#141A16]' : 'bg-[#CFA96E] text-[#141A16]' }} text-[11px] font-bold uppercase tracking-widest shadow-sm">
                                {{ $plan->badge }}
                            </div>
                        @endif

                        <div class="space-y-4">
                            <span class="text-xs uppercase tracking-widest {{ $plan->is_popular ? 'text-[#CFA96E]' : 'text-[#8E6A34]' }} font-semibold block">{{ $plan->billing_period }}</span>
                            <h3 class="font-serif-luxury text-2xl sm:text-3xl font-normal {{ $plan->is_popular ? 'text-[#FDFBF7]' : 'text-[#18231D]' }}">{{ $plan->name }}</h3>
                            <p class="text-sm {{ $plan->is_popular ? 'text-[#C2CCC5]' : 'text-[#525A53]' }} font-light leading-relaxed min-h-[3rem]">
                                {{ $plan->subtitle }}
                            </p>

                            <div class="my-6 py-5 border-y {{ $plan->is_popular ? 'border-white/15' : 'border-[#E3D7C4]' }}">
                                <span class="text-xs {{ $plan->is_popular ? 'text-[#9EABA2]' : 'text-[#626A63]' }} block uppercase tracking-wider font-medium">Investment</span>
                                <div class="flex items-baseline gap-1 mt-1">
                                    <span class="text-3xl sm:text-4xl font-serif-luxury font-normal {{ $plan->is_popular ? 'text-[#E6CB9A]' : 'text-[#18231D]' }}">৳ {{ number_format($plan->monthly_price) }}</span>
                                    <span class="text-xs {{ $plan->is_popular ? 'text-[#9EABA2]' : 'text-[#626A63]' }}">/ {{ $plan->billing_period }}</span>
                                </div>
                            </div>

                            <ul class="space-y-3.5 text-sm {{ $plan->is_popular ? 'text-[#D5DDD7]' : 'text-[#525A53]' }}">
                                @if(!empty($plan->perks))
                                    @foreach($plan->perks as $perk)
                                        <li class="flex items-start gap-3">
                                            <div class="w-5 h-5 rounded-full {{ $plan->is_popular ? 'bg-[#CFA96E]/20 text-[#E6CB9A] border border-[#CFA96E]/35' : 'bg-[#EFF3EC] text-[#1E352B] border border-[#D4DFD1]' }} flex items-center justify-center shrink-0 mt-0.5">
                                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M5 13l4 4L19 7"/></svg>
                                            </div>
                                            <span class="leading-relaxed font-light">{{ $perk }}</span>
                                        </li>
                                    @endforeach
                                @endif
                            </ul>
                        </div>

                        <div class="mt-8 pt-6 border-t {{ $plan->is_popular ? 'border-white/15' : 'border-[#E3D7C4]' }}">
                            <a href="{{ route('booking.index') }}" 
                               class="w-full inline-flex items-center justify-center gap-2 py-4 px-6 rounded-full {{ $plan->is_popular ? 'btn-luxury-gold' : 'btn-luxury-forest font-semibold' }} text-xs uppercase tracking-widest">
                                <span>Reserve This Privilege</span>
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- 3. Signature Day Retreat Experiences (Timeline Itineraries) -->
    <section class="py-20 sm:py-28 bg-[#EAE0D0]/65 border-b border-[#DFD2BC]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-16">
            <div class="text-center max-w-3xl mx-auto space-y-3">
                <span class="pill-sanctuary">Curated Itineraries</span>
                <h2 class="font-serif-luxury text-3xl sm:text-4xl font-light text-[#18231D]">
                    SIGNATURE DAY SPA RETREAT ITINERARIES
                </h2>
                <div class="section-ornament"><span class="section-ornament-diamond">&diams;</span></div>
                <p class="text-sm text-[#525A53] font-light leading-relaxed">
                    Designed as uninterrupted blocks of restorative care, our half-day and full-day retreats deliver total renewal.
                </p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Retreat 1: Half-Day Rejuvenation Escape -->
                <div class="card-luxury-elevated rounded-3xl p-8 space-y-6 flex flex-col justify-between">
                    <div class="space-y-4">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-mono text-[#8E6A34] font-semibold uppercase tracking-wider">3 Hours Duration</span>
                            <span class="text-xs font-semibold px-3 py-1 rounded-full bg-[#F4EEE4] border border-[#E3D7C4] text-[#18231D]">Individual</span>
                        </div>
                        <h3 class="font-serif-luxury text-2xl text-[#18231D]">The Half-Day Awakening</h3>
                        <p class="text-xs text-[#525A53] font-light leading-relaxed">
                            An ideal escape from workday stress. Combines heat detoxification, deep muscular release, and radiant facial brightening.
                        </p>
                        
                        <div class="space-y-3 pt-3 border-t border-[#E3D7C4] text-xs text-[#525A53]">
                            <div class="flex items-start gap-2.5">
                                <span class="font-mono text-[#8E6A34] font-bold">01.</span>
                                <span>30 Mins — Finnish Cedar Sauna &amp; Eucalyptus Mist</span>
                            </div>
                            <div class="flex items-start gap-2.5">
                                <span class="font-mono text-[#8E6A34] font-bold">02.</span>
                                <span>60 Mins — Volcanic Basalt Hot Stone Full-Body Massage</span>
                            </div>
                            <div class="flex items-start gap-2.5">
                                <span class="font-mono text-[#8E6A34] font-bold">03.</span>
                                <span>60 Mins — Radiant 24K Gold Cellular Hydra-Facial</span>
                            </div>
                            <div class="flex items-start gap-2.5">
                                <span class="font-mono text-[#8E6A34] font-bold">04.</span>
                                <span>30 Mins — Relaxation Lounge Tea &amp; Artisan Truffles</span>
                            </div>
                        </div>
                    </div>
                    <div class="pt-4 border-t border-[#E3D7C4] flex items-center justify-between">
                        <div>
                            <span class="text-[10px] uppercase tracking-wider text-[#626A63] block font-mono">Retreat Investment</span>
                            <span class="font-serif-luxury text-2xl text-[#18231D]">৳ 9,800</span>
                        </div>
                        <a href="{{ route('booking.index') }}" class="btn-luxury-forest px-6 py-3 rounded-full text-xs uppercase tracking-wider font-semibold">
                            Book Retreat
                        </a>
                    </div>
                </div>

                <!-- Retreat 2: Couples Romance Haven (Flagship Dark Obsidian Feature) -->
                <div class="bg-[#141A16] text-[#F4EEE4] rounded-3xl p-8 border border-[#CFA96E] space-y-6 flex flex-col justify-between shadow-[0_24px_60px_rgba(14,22,17,0.28)] relative">
                    <div class="absolute -top-3.5 left-1/2 -translate-x-1/2 px-4 py-1 rounded-full bg-gradient-to-r from-[#DEC08D] to-[#B88E4F] text-[#141A16] text-[10.5px] font-bold uppercase tracking-widest shadow-sm">
                        Couples Favorite
                    </div>
                    <div class="space-y-4 pt-2">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-mono text-[#CFA96E] font-semibold uppercase tracking-wider">4 Hours Duration</span>
                            <span class="text-xs font-semibold px-3 py-1 rounded-full bg-[#CFA96E]/15 border border-[#CFA96E]/35 text-[#E6CB9A]">For 2 Guests</span>
                        </div>
                        <h3 class="font-serif-luxury text-2xl text-[#FDFBF7]">The Obsidian Couple's Sanctuary</h3>
                        <p class="text-xs text-[#C2CCC5] font-light leading-relaxed">
                            Private candlelit VIP suite reserved exclusively for two. Complete with warm stone soaking tub, couples massage, and fresh champagne or herbal elixirs.
                        </p>
                        
                        <div class="space-y-3 pt-3 border-t border-white/15 text-xs text-[#D5DDD7]">
                            <div class="flex items-start gap-2.5">
                                <span class="font-mono text-[#E6CB9A] font-bold">01.</span>
                                <span>45 Mins — Rose Petal Volcanic Stone Soaking Bath</span>
                            </div>
                            <div class="flex items-start gap-2.5">
                                <span class="font-mono text-[#E6CB9A] font-bold">02.</span>
                                <span>90 Mins — Side-by-Side Swedish &amp; Aromatherapy Massage</span>
                            </div>
                            <div class="flex items-start gap-2.5">
                                <span class="font-mono text-[#E6CB9A] font-bold">03.</span>
                                <span>45 Mins — Rose Petal Foot Spa &amp; Pedicure Care</span>
                            </div>
                            <div class="flex items-start gap-2.5">
                                <span class="font-mono text-[#E6CB9A] font-bold">04.</span>
                                <span>60 Mins — Private Lounge Relaxation with Fruits &amp; Elixir</span>
                            </div>
                        </div>
                    </div>
                    <div class="pt-4 border-t border-white/15 flex items-center justify-between">
                        <div>
                            <span class="text-[10px] uppercase tracking-wider text-[#9EABA2] block font-mono">Total for Two</span>
                            <span class="font-serif-luxury text-2xl text-[#E6CB9A]">৳ 18,500</span>
                        </div>
                        <a href="{{ route('booking.index') }}" class="btn-luxury-gold px-6 py-3 rounded-full text-xs uppercase tracking-wider">
                            Book Suite
                        </a>
                    </div>
                </div>

                <!-- Retreat 3: Full-Day Total Immersion -->
                <div class="card-luxury-elevated rounded-3xl p-8 space-y-6 flex flex-col justify-between">
                    <div class="space-y-4">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-mono text-[#8E6A34] font-semibold uppercase tracking-wider">6 Hours Duration</span>
                            <span class="text-xs font-semibold px-3 py-1 rounded-full bg-[#F4EEE4] border border-[#E3D7C4] text-[#18231D]">Full Day VIP</span>
                        </div>
                        <h3 class="font-serif-luxury text-2xl text-[#18231D]">The Grand Rejuvenation Day</h3>
                        <p class="text-xs text-[#525A53] font-light leading-relaxed">
                            A complete full-day wellness pilgrimage. Detoxification, full-body exfoliation, head spa, facial sculpting, and private gourmet wellness lunch.
                        </p>
                        
                        <div class="space-y-3 pt-3 border-t border-[#E3D7C4] text-xs text-[#525A53]">
                            <div class="flex items-start gap-2.5">
                                <span class="font-mono text-[#8E6A34] font-bold">01.</span>
                                <span>60 Mins — Cedar Sauna &amp; Contrast Cold Plunge Circuit</span>
                            </div>
                            <div class="flex items-start gap-2.5">
                                <span class="font-mono text-[#8E6A34] font-bold">02.</span>
                                <span>45 Mins — Dead Sea Mineral Salt Body Polish Scrub</span>
                            </div>
                            <div class="flex items-start gap-2.5">
                                <span class="font-mono text-[#8E6A34] font-bold">03.</span>
                                <span>90 Mins — Signature Volcanic Hot Stone Deep Bodywork</span>
                            </div>
                            <div class="flex items-start gap-2.5">
                                <span class="font-mono text-[#8E6A34] font-bold">04.</span>
                                <span>45 Mins — Rosemary Scalp Detox &amp; Thermal Head Spa</span>
                            </div>
                            <div class="flex items-start gap-2.5">
                                <span class="font-mono text-[#8E6A34] font-bold">05.</span>
                                <span>75 Mins — 24K Gold Facial &amp; Organic Gourmet Lunch</span>
                            </div>
                        </div>
                    </div>
                    <div class="pt-4 border-t border-[#E3D7C4] flex items-center justify-between">
                        <div>
                            <span class="text-[10px] uppercase tracking-wider text-[#626A63] block font-mono">Retreat Investment</span>
                            <span class="font-serif-luxury text-2xl text-[#18231D]">৳ 24,000</span>
                        </div>
                        <a href="{{ route('booking.index') }}" class="btn-luxury-forest px-6 py-3 rounded-full text-xs uppercase tracking-wider font-semibold">
                            Book Grand Day
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 4. What Every Package Includes -->
    <section class="py-20 sm:py-28 bg-[#F4EEE4] border-b border-[#E3D7C4]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-16">
            <div class="text-center max-w-3xl mx-auto space-y-3">
                <span class="pill-sanctuary">Included Privileges</span>
                <h2 class="font-serif-luxury text-3xl sm:text-4xl font-light text-[#18231D]">
                    COMPLIMENTARY RETREAT AMENITIES
                </h2>
                <div class="section-ornament"><span class="section-ornament-diamond">&diams;</span></div>
                <p class="text-sm text-[#525A53] font-light">
                    Every day pass and retreat experience includes our signature guest hospitality amenities.
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="card-luxury-elevated p-7 rounded-3xl space-y-3">
                    <div class="w-10 h-10 rounded-full bg-[#EFF3EC] text-[#1E352B] flex items-center justify-center font-serif-luxury text-lg font-bold border border-[#D4DFD1]">
                        ✓
                    </div>
                    <h4 class="font-serif-luxury text-lg text-[#18231D]">Plush Linen Robe &amp; Slippers</h4>
                    <p class="text-xs text-[#525A53] font-light leading-relaxed">
                        Pre-warmed Turkish organic waffle robes, cushioned spa slides, and fresh linen towels.
                    </p>
                </div>

                <div class="card-luxury-elevated p-7 rounded-3xl space-y-3">
                    <div class="w-10 h-10 rounded-full bg-[#EFF3EC] text-[#1E352B] flex items-center justify-center font-serif-luxury text-lg font-bold border border-[#D4DFD1]">
                        ✓
                    </div>
                    <h4 class="font-serif-luxury text-lg text-[#18231D]">Private Lockers &amp; Vanity</h4>
                    <p class="text-xs text-[#525A53] font-light leading-relaxed">
                        RFID secured lockers, rain shower suites, botanical body cleansers, and organic skincare amenities.
                    </p>
                </div>

                <div class="card-luxury-elevated p-7 rounded-3xl space-y-3">
                    <div class="w-10 h-10 rounded-full bg-[#EFF3EC] text-[#1E352B] flex items-center justify-center font-serif-luxury text-lg font-bold border border-[#D4DFD1]">
                        ✓
                    </div>
                    <h4 class="font-serif-luxury text-lg text-[#18231D]">Artisanal Tea Station</h4>
                    <p class="text-xs text-[#525A53] font-light leading-relaxed">
                        Unlimited fresh lemongrass, wild chamomile, ginger-honey elixirs, and alkaline water.
                    </p>
                </div>

                <div class="card-luxury-elevated p-7 rounded-3xl space-y-3">
                    <div class="w-10 h-10 rounded-full bg-[#EFF3EC] text-[#1E352B] flex items-center justify-center font-serif-luxury text-lg font-bold border border-[#D4DFD1]">
                        ✓
                    </div>
                    <h4 class="font-serif-luxury text-lg text-[#18231D]">Rose Petal Foot Welcome</h4>
                    <p class="text-xs text-[#525A53] font-light leading-relaxed">
                        A soothing 10-minute floral mineral soak and foot scrub preceding all treatment sessions.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- 5. Package FAQs -->
    <section class="py-20 sm:py-28 bg-[#EAE0D0]/65 border-b border-[#DFD2BC]">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
            <div class="text-center space-y-3">
                <span class="pill-sanctuary">Common Inquiries</span>
                <h2 class="font-serif-luxury text-3xl sm:text-4xl font-light text-[#18231D]">
                    FREQUENTLY ASKED QUESTIONS
                </h2>
                <div class="section-ornament"><span class="section-ornament-diamond">&diams;</span></div>
                <p class="text-sm text-[#525A53] font-light">
                    Everything you need to know before reserving your day pass or retreat.
                </p>
            </div>

            <div class="space-y-4">
                <div class="p-6 rounded-2xl bg-[#FDFBF7] border border-[#E4D8C5] space-y-2 shadow-2xs">
                    <h4 class="font-serif-luxury text-lg text-[#18231D]">How early should I arrive before my package starts?</h4>
                    <p class="text-xs sm:text-sm text-[#525A53] font-light leading-relaxed">
                        We recommend arriving 15 to 20 minutes prior to your scheduled start time. This gives you ample time to check in, change into your robe, and enjoy your complimentary herbal tea and consultation.
                    </p>
                </div>

                <div class="p-6 rounded-2xl bg-[#FDFBF7] border border-[#E4D8C5] space-y-2 shadow-2xs">
                    <h4 class="font-serif-luxury text-lg text-[#18231D]">Can I customize or swap treatments within a retreat?</h4>
                    <p class="text-xs sm:text-sm text-[#525A53] font-light leading-relaxed">
                        Yes. With 24 hours notice, our concierge can customize your retreat package (for example, swapping a Swedish massage for deep tissue or upgrading your facial).
                    </p>
                </div>

                <div class="p-6 rounded-2xl bg-[#FDFBF7] border border-[#E4D8C5] space-y-2 shadow-2xs">
                    <h4 class="font-serif-luxury text-lg text-[#18231D]">Can I purchase a package as a gift voucher for someone?</h4>
                    <p class="text-xs sm:text-sm text-[#525A53] font-light leading-relaxed">
                        Yes. We offer exquisite wax-sealed gift vouchers and digital gift passes. Contact our concierge desk or select "Gift Voucher" during online booking.
                    </p>
                </div>

                <div class="p-6 rounded-2xl bg-[#FDFBF7] border border-[#E4D8C5] space-y-2 shadow-2xs">
                    <h4 class="font-serif-luxury text-lg text-[#18231D]">What is the cancellation or rescheduling policy?</h4>
                    <p class="text-xs sm:text-sm text-[#525A53] font-light leading-relaxed">
                        Because capacity is strictly limited to 14 guests, we require at least 12 hours notice for cancellations or rescheduling without fee.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- 6. Call to Action Finale -->
    <section class="py-20 sm:py-24 bg-[#141A16] text-white text-center border-t border-[#CFA96E]/25">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            <span class="text-xs uppercase tracking-[0.2em] text-[#CFA96E] font-semibold block">Private Suite Reservations</span>
            <h2 class="font-serif-luxury text-3xl sm:text-5xl font-light text-[#FDFBF7] leading-tight">
                Curate Your Day of Uninterrupted Peace
            </h2>
            <p class="text-sm sm:text-base text-[#C2CCC5] font-light max-w-xl mx-auto leading-relaxed">
                Connect with our concierge desk to arrange custom bridal parties, couples suites, or corporate executive renewal sessions.
            </p>
            <div class="pt-4 flex flex-col sm:flex-row items-center justify-center gap-4">
                <a href="{{ route('booking.index') }}" class="btn-luxury-gold w-full sm:w-auto px-8 py-4 rounded-full text-xs uppercase tracking-widest">
                    Book a Day Spa Package
                </a>
                <a href="{{ route('contact') }}" class="w-full sm:w-auto px-8 py-4 rounded-full border border-[#CFA96E]/45 hover:bg-[#CFA96E]/15 text-[#E6CB9A] text-xs uppercase tracking-widest font-medium transition duration-300">
                    Consult with Concierge &rarr;
                </a>
            </div>
        </div>
    </section>

</div>
@endsection
