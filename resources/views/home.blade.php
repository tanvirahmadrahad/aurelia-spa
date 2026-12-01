@extends('layouts.app')

@section('title', 'AURELIA — Luxury Day Spa & Botanical Sanctuary')
@section('meta_description', 'Experience soothing luxury with private candlelit massage suites, 6 sacred thermal pools, Finnish cedar saunas, and bespoke botanical spa treatments at Aurelia Sanctuary.')

@section('content')

    <!-- HERO SECTION: Full-Bleed Edge-to-Edge Cinematic Sanctuary (Zero Awkward Side Margins) -->
    <section class="relative w-full overflow-hidden min-h-[600px] sm:min-h-[660px] lg:min-h-[720px] xl:min-h-[760px] flex items-center justify-center text-center bg-[#121814] select-none group">
                
                <!-- Hero Carousel Slides -->
                <div id="hero-slider" class="absolute inset-0 z-0">
                    <!-- Slide 0: Candlelit Treatment Room with Massage Table & Towels -->
                    <div class="hero-slide absolute inset-0 transition-opacity duration-1000 ease-in-out opacity-100" data-slide="0">
                        <img src="{{ asset('images/home/velura-hero-suite.jpg') }}" 
                             alt="Aurelia Sanctuary Luxury Candlelit Suite" 
                             class="w-full h-full object-cover object-center scale-105 transition-transform duration-10000 ease-out">
                    </div>

                    <!-- Slide 1: Steaming Thermal Lagoon & Warm Stones -->
                    <div class="hero-slide absolute inset-0 transition-opacity duration-1000 ease-in-out opacity-0 pointer-events-none" data-slide="1">
                        <img src="{{ asset('images/home/velura-hero-bath.jpg') }}" 
                             alt="Steaming Geothermal Lagoon Pool" 
                             class="w-full h-full object-cover object-center scale-105 transition-transform duration-10000 ease-out">
                    </div>

                    <!-- Slide 2: Luxury Cedar Steam Bath & Sauna -->
                    <div class="hero-slide absolute inset-0 transition-opacity duration-1000 ease-in-out opacity-0 pointer-events-none" data-slide="2">
                        <img src="{{ asset('images/home/velura-hero-sauna.jpg') }}" 
                             alt="Nordic Herbal Steam Sauna" 
                             class="w-full h-full object-cover object-center scale-105 transition-transform duration-10000 ease-out">
                    </div>
                </div>

                <!-- Warm Botanical Vignette Overlay -->
                <div class="absolute inset-0 bg-gradient-to-t from-[#101612]/85 via-[#141A16]/30 to-[#101612]/55 z-10"></div>

                <!-- Glassmorphic Slider Navigation: Left Arrow -->
                <button type="button" id="hero-prev" 
                        class="hidden sm:flex absolute left-4 sm:left-8 lg:left-12 top-1/2 -translate-y-1/2 z-30 w-11 h-11 sm:w-12 sm:h-12 rounded-full border border-[#E6CB9A]/35 bg-[#141A16]/45 hover:bg-[#141A16]/80 backdrop-blur-md items-center justify-center text-[#F5EFE6] hover:text-[#E6CB9A] transition-all duration-300 shadow-xl cursor-pointer"
                        aria-label="Previous Slide">
                    <svg class="w-4 h-4 sm:w-4.5 sm:h-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M15 19l-7-7 7-7"/>
                    </svg>
                </button>

                <!-- Glassmorphic Slider Navigation: Right Arrow -->
                <button type="button" id="hero-next" 
                        class="hidden sm:flex absolute right-4 sm:right-8 lg:right-12 top-1/2 -translate-y-1/2 z-30 w-11 h-11 sm:w-12 sm:h-12 rounded-full border border-[#E6CB9A]/35 bg-[#141A16]/45 hover:bg-[#141A16]/80 backdrop-blur-md items-center justify-center text-[#F5EFE6] hover:text-[#E6CB9A] transition-all duration-300 shadow-xl cursor-pointer"
                        aria-label="Next Slide">
                    <svg class="w-4 h-4 sm:w-4.5 sm:h-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M9 5l7 7-7 7"/>
                    </svg>
                </button>

                <!-- Centered Majestic Headline & Controls -->
                <div class="relative z-20 px-4 sm:px-10 pt-28 sm:pt-32 pb-24 max-w-4xl mx-auto text-white flex flex-col items-center justify-center">
                    
                    <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-[#141A16]/55 backdrop-blur-md border border-[#E6CB9A]/35 text-[#E6CB9A] text-[10px] sm:text-[11px] font-semibold tracking-[0.24em] uppercase mb-5 shadow-lg">
                        <span class="w-1.5 h-1.5 rounded-full bg-[#CFA96E]"></span>
                        <span>Botanical Day Spa &bull; Thermal Sanctuary</span>
                    </span>

                    <!-- Main Grand Editorial Serif Headline -->
                    <h1 class="font-serif-luxury text-3xl sm:text-5xl md:text-6xl lg:text-[4.4rem] xl:text-[5rem] font-semibold tracking-[0.03em] text-[#FDFBF7] uppercase leading-[1.06] drop-shadow-xl">
                        WHERE BEAUTY MEETS<br>
                        <span class="italic font-normal text-[#E6CB9A] normal-case tracking-[0.02em]">Timeless Luxury</span>
                    </h1>

                    <!-- Subtitle -->
                    <p class="mt-4 sm:mt-5 text-sm sm:text-base md:text-lg text-[#EBE4D6] font-light tracking-wide max-w-xl mx-auto drop-shadow-md">
                        Candlelit massage suites, 6 sacred geothermal pools, and cold-pressed botanical skincare crafted for deep restorative calm.
                    </p>

                    <!-- Action Buttons -->
                    <div class="mt-8 flex flex-col sm:flex-row items-center gap-3.5">
                        <a href="#treatments-catalog" 
                           class="btn-luxury-gold inline-flex items-center gap-2.5 px-8 py-3.5 rounded-full text-xs tracking-[0.18em] uppercase">
                            <svg class="w-4 h-4 text-[#141A16]" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M12 2C12 2 13 6 16 8C19 10 22 10 22 10C22 10 19 14 16 16C13 18 12 22 12 22C12 22 11 18 8 16C5 14 2 10 2 10C2 10 5 10 8 8C11 6 12 2 12 2Z"/>
                            </svg>
                            <span>DISCOVER TREATMENTS</span>
                        </a>

                        <a href="{{ route('thermal-circuit') }}" 
                           class="inline-flex items-center gap-2 px-7 py-3.5 rounded-full border border-[#E6CB9A]/60 text-[#FDFBF7] font-medium text-xs tracking-[0.18em] uppercase hover:bg-[#E6CB9A]/15 hover:border-[#E6CB9A] transition-all duration-300 backdrop-blur-md bg-[#141A16]/45 shadow-lg">
                            <span>6-POOL THERMAL CIRCUIT</span>
                        </a>
                    </div>

                </div>

                <!-- Slide Indicators (Dots) -->
                <div class="absolute bottom-14 sm:bottom-16 left-1/2 -translate-x-1/2 z-30 flex items-center gap-2.5">
                    <button type="button" class="hero-dot w-2.5 h-2.5 rounded-full bg-[#E6CB9A] transition-all duration-300 cursor-pointer" data-index="0" aria-label="Slide 1"></button>
                    <button type="button" class="hero-dot w-2.5 h-2.5 rounded-full bg-white/40 hover:bg-white/80 transition-all duration-300 cursor-pointer" data-index="1" aria-label="Slide 2"></button>
                    <button type="button" class="hero-dot w-2.5 h-2.5 rounded-full bg-white/40 hover:bg-white/80 transition-all duration-300 cursor-pointer" data-index="2" aria-label="Slide 3"></button>
                </div>

                <!-- Subtle Animated Hairline Gold Slide Progress Bar -->
                <div class="absolute bottom-0 left-0 right-0 h-[3px] bg-white/10 z-30 overflow-hidden">
                    <div id="hero-progress-bar" class="h-full w-full bg-gradient-to-r from-[#CFA96E] via-[#F0D9AA] to-[#CFA96E] hero-progress-animate"></div>
                </div>

    </section>

    <!-- QUICK CONCIERGE BOOKING FILTER STRIP -->
    <section class="max-w-[1520px] mx-auto px-4 sm:px-6 lg:px-8 mb-14">
        <div class="bg-[#FDFBF7]/98 backdrop-blur-md rounded-3xl p-5 sm:p-6 shadow-[0_22px_55px_rgba(16,22,18,0.14)] border border-[#DFD2BC] -mt-10 sm:-mt-12 relative z-30">
            <form action="{{ route('booking.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 items-end">
                <div>
                    <label class="block text-[11px] font-bold uppercase tracking-wider text-[#626A63] mb-1.5">Select Ritual</label>
                    <select name="service_id" class="input-luxury w-full rounded-xl px-4 py-3 text-xs font-medium">
                        <option value="">All Signature Rituals</option>
                        @foreach($allServices as $s)
                            <option value="{{ $s->id }}">{{ $s->name }} ({{ $s->duration_minutes }}m) — ৳{{ number_format($s->price) }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-[11px] font-bold uppercase tracking-wider text-[#626A63] mb-1.5">Preferred Date</label>
                    <input type="date" name="preferred_date" min="{{ date('Y-m-d') }}" value="{{ date('Y-m-d', strtotime('+1 day')) }}" 
                           class="input-luxury w-full rounded-xl px-4 py-2.5 text-xs font-medium">
                </div>

                <div>
                    <label class="block text-[11px] font-bold uppercase tracking-wider text-[#626A63] mb-1.5">Guests / Suite</label>
                    <select name="guests_count" class="input-luxury w-full rounded-xl px-4 py-3 text-xs font-medium">
                        <option value="1">1 Guest (Individual Suite)</option>
                        <option value="2">2 Guests (Couples Candlelit Suite)</option>
                        <option value="3">3+ Guests (VIP Private Sanctuary)</option>
                    </select>
                </div>

                <div>
                    <button type="submit" 
                       class="btn-luxury-forest w-full inline-flex items-center justify-center gap-2 py-3.5 rounded-xl font-bold text-xs uppercase tracking-wider cursor-pointer">
                        <span>Check Availability</span>
                        <svg class="w-4 h-4 text-[#E6CB9A]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                    </button>
                </div>
            </form>
        </div>
    </section>

    <!-- SANCTUARY CREDENTIALS & HERITAGE RIBBON -->
    <section class="max-w-[1520px] mx-auto px-4 sm:px-6 lg:px-8 mb-10 reveal-up">
        <div class="rounded-2xl bg-[#EAE0D0]/75 border border-[#DFD2BC] px-6 py-4 flex flex-wrap items-center justify-center lg:justify-between gap-4 sm:gap-8 text-[11px] font-semibold uppercase tracking-[0.2em] text-[#354038]">
            <span class="inline-flex items-center gap-2">
                <span class="w-1.5 h-1.5 rounded-full bg-[#CFA96E]"></span>
                14 Guests / Hr Acoustic Cap
            </span>
            <span class="hidden sm:inline text-[#C9B79B]">&bull;</span>
            <span class="inline-flex items-center gap-2">
                <span class="w-1.5 h-1.5 rounded-full bg-[#CFA96E]"></span>
                6 Swiss Quartzite Mineral Baths
            </span>
            <span class="hidden sm:inline text-[#C9B79B]">&bull;</span>
            <span class="inline-flex items-center gap-2">
                <span class="w-1.5 h-1.5 rounded-full bg-[#CFA96E]"></span>
                100% Cold-Pressed Organic Botanicals
            </span>
            <span class="hidden lg:inline text-[#C9B79B]">&bull;</span>
            <span class="inline-flex items-center gap-2 text-[#18231D]">
                <span class="text-[#CFA96E]">&#9733;</span>
                4.9 Rated Dhaka Sanctuary
            </span>
        </div>
    </section>

    <!-- SECTION 1: 4 CORE PILLARS -->
    <section class="py-14 bg-[#F4EEE4] border-b border-[#E3D7C4]">
        <div class="max-w-[1520px] mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                
                <div class="reveal-up card-luxury-elevated p-7 rounded-3xl flex flex-col justify-between group">
                    <div>
                        <div class="w-14 h-14 rounded-2xl bg-[#141A16] border border-[#CFA96E]/45 text-[#E6CB9A] flex items-center justify-center mb-5 shadow-md group-hover:scale-110 transition-transform">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="1.35" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 3.5c-3.5 4.3-5.5 7.4-5.5 10.2a5.5 5.5 0 0011 0c0-2.8-2-5.9-5.5-10.2z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 19.5c2.2 1 4.8 1 7.5 0s5.3-1 7.5 0"/>
                            </svg>
                        </div>
                        <h3 class="font-serif-luxury text-xl font-bold text-[#18231D] mb-2">Natural Geothermal Waters</h3>
                        <p class="text-xs sm:text-sm text-[#525A53] leading-relaxed font-light">
                            Continuously replenished mineral lagoons saturated with bioactive volcanic silica, magnesium, and natural restorative salts.
                        </p>
                    </div>
                    <div class="mt-4 pt-3 border-t border-[#EFE6D8] flex items-center text-[11px] font-semibold text-[#8E6A34] tracking-wider uppercase">
                        <span>Purity Verified</span>
                    </div>
                </div>

                <div class="reveal-up reveal-delay-1 card-luxury-elevated p-7 rounded-3xl flex flex-col justify-between group">
                    <div>
                        <div class="w-14 h-14 rounded-2xl bg-[#141A16] border border-[#CFA96E]/45 text-[#E6CB9A] flex items-center justify-center mb-5 shadow-md group-hover:scale-110 transition-transform">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="1.35" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 4C11.5 4 6 8.5 6 16.5c0 1.4.2 2.5.6 3.5 1-.2 2.2-.4 3.4-.4 7 0 10-5 10-12.5 0-1.1-.3-2.2-1-3.1z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 20c3-4.5 6.8-8.2 11.5-11.5"/>
                            </svg>
                        </div>
                        <h3 class="font-serif-luxury text-xl font-bold text-[#18231D] mb-2">Organic Cold-Pressed Botanicals</h3>
                        <p class="text-xs sm:text-sm text-[#525A53] leading-relaxed font-light">
                            100% steam-distilled Bulgarian rose, French lavender, frankincense, and jojoba. Free from chemical preservatives.
                        </p>
                    </div>
                    <div class="mt-4 pt-3 border-t border-[#EFE6D8] flex items-center text-[11px] font-semibold text-[#8E6A34] tracking-wider uppercase">
                        <span>100% Certified Organic</span>
                    </div>
                </div>

                <div class="reveal-up reveal-delay-2 card-luxury-elevated p-7 rounded-3xl flex flex-col justify-between group">
                    <div>
                        <div class="w-14 h-14 rounded-2xl bg-[#141A16] border border-[#CFA96E]/45 text-[#E6CB9A] flex items-center justify-center mb-5 shadow-md group-hover:scale-110 transition-transform">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="1.35" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5c2.2 3.2 2.2 6.5 0 9.5-2.2-3-2.2-6.3 0-9.5z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 14c-3.8-1-6.5-3.3-7.5-6.5 3.1.4 5.5 2 7.5 4.8"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 14c3.8-1 6.5-3.3 7.5-6.5-3.1.4-5.5 2-7.5 4.8"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 18.5h14"/>
                            </svg>
                        </div>
                        <h3 class="font-serif-luxury text-xl font-bold text-[#18231D] mb-2">Master Licensed Specialists</h3>
                        <p class="text-xs sm:text-sm text-[#525A53] leading-relaxed font-light">
                            Our therapists hold international certifications in Swedish relaxation, deep fascial release, and neuromuscular pressure therapy.
                        </p>
                    </div>
                    <div class="mt-4 pt-3 border-t border-[#EFE6D8] flex items-center text-[11px] font-semibold text-[#8E6A34] tracking-wider uppercase">
                        <span>Expert Hands</span>
                    </div>
                </div>

                <div class="reveal-up reveal-delay-3 card-luxury-elevated p-7 rounded-3xl flex flex-col justify-between group">
                    <div>
                        <div class="w-14 h-14 rounded-2xl bg-[#141A16] border border-[#CFA96E]/45 text-[#E6CB9A] flex items-center justify-center mb-5 shadow-md group-hover:scale-110 transition-transform">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="1.35" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 20V11a7 7 0 0114 0v9"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 7.5c.9 1.3.9 2.7 0 3.8-.9-1.1-.9-2.5 0-3.8z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 13h3v7h-3z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 20h18"/>
                            </svg>
                        </div>
                        <h3 class="font-serif-luxury text-xl font-bold text-[#18231D] mb-2">Private Acoustic Candlelit Suites</h3>
                        <p class="text-xs sm:text-sm text-[#525A53] leading-relaxed font-light">
                            Acoustically insulated treatment suites where phone notifications vanish, allowing true deep parasympathetic nervous recovery.
                        </p>
                    </div>
                    <div class="mt-4 pt-3 border-t border-[#EFE6D8] flex items-center text-[11px] font-semibold text-[#8E6A34] tracking-wider uppercase">
                        <span>Total Serenity</span>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- SECTION 2: EXPERIENCE LUXURIOUS SPA & BODY CARE SERVICES (CATEGORIES) -->
    <section class="py-24 bg-[#EAE0D0]/65 border-b border-[#DFD2BC]">
        <div class="max-w-[1520px] mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="text-center max-w-3xl mx-auto mb-16">
                <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full text-[11px] font-bold uppercase tracking-widest bg-[#EFF3EC] text-[#1E352B] border border-[#D4DFD1] mb-3">
                    Curated Categories
                </span>
                <h2 class="font-serif-luxury text-3xl sm:text-5xl font-bold text-[#18231D] leading-tight">
                    Experience Luxurious Spa <br>&amp; Body Care Services
                </h2>
                <div class="section-ornament"><span class="section-ornament-diamond">&diams;</span></div>
                <p class="text-[#525A53] text-sm sm:text-base mt-3 font-light leading-relaxed">
                    Choose from our tailored wellness journeys designed to rejuvenate every layer of your mind, body, and spirit.
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                <!-- Cat 1 -->
                <div class="bg-[#FDFBF7] rounded-3xl p-8 border border-[#DFD2BC] hover:border-[#C9A66B] shadow-xs hover:shadow-2xl transition-all duration-300 flex flex-col justify-between text-center group">
                    <div>
                        <div class="w-28 h-28 mx-auto rounded-full overflow-hidden shadow-lg mb-6 group-hover:scale-105 transition-transform duration-500 ring-2 ring-[#CFA96E]/40 ring-offset-4 ring-offset-[#FDFBF7]">
                            <img src="{{ asset('images/resource/treatment-tab5.jpg') }}" alt="Aromatherapy & Body Massage" class="w-full h-full object-cover">
                        </div>
                        <span class="text-[11px] font-bold text-[#8E6A34] uppercase tracking-widest block mb-1">Ritual 01</span>
                        <h3 class="font-serif-luxury text-2xl font-bold text-[#18231D] mb-2">Aromatherapy &amp; Body Massage</h3>
                        <p class="text-xs text-[#525A53] font-light leading-relaxed mb-4">
                            Relieve tension with custom blended essential oils and intuitive rhythmic touch.
                        </p>
                    </div>
                    <div class="pt-4 border-t border-[#EFE6D8]">
                        <a href="{{ route('services.index', ['category' => 'holistic-bodywork']) }}" class="text-xs font-bold uppercase tracking-wider text-[#1E352B] hover:text-[#8E6A34] transition inline-flex items-center gap-1.5">
                            <span>Explore Rituals</span>
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                        </a>
                    </div>
                </div>

                <!-- Cat 2 -->
                <div class="bg-[#FDFBF7] rounded-3xl p-8 border border-[#DFD2BC] hover:border-[#C9A66B] shadow-xs hover:shadow-2xl transition-all duration-300 flex flex-col justify-between text-center group">
                    <div>
                        <div class="w-28 h-28 mx-auto rounded-full overflow-hidden shadow-lg mb-6 group-hover:scale-105 transition-transform duration-500 ring-2 ring-[#CFA96E]/40 ring-offset-4 ring-offset-[#FDFBF7]">
                            <img src="{{ asset('images/resource/treatment-tab2.jpg') }}" alt="Radiant Facial Skincare" class="w-full h-full object-cover">
                        </div>
                        <span class="text-[11px] font-bold text-[#8E6A34] uppercase tracking-widest block mb-1">Ritual 02</span>
                        <h3 class="font-serif-luxury text-2xl font-bold text-[#18231D] mb-2">Radiant Facial &amp; Skincare</h3>
                        <p class="text-xs text-[#525A53] font-light leading-relaxed mb-4">
                            Deep pore purification, cellular botanical hydration, and sculpting crystal contouring.
                        </p>
                    </div>
                    <div class="pt-4 border-t border-[#EFE6D8]">
                        <a href="{{ route('services.index', ['category' => 'cellular-facials']) }}" class="text-xs font-bold uppercase tracking-wider text-[#1E352B] hover:text-[#8E6A34] transition inline-flex items-center gap-1.5">
                            <span>Explore Facials</span>
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                        </a>
                    </div>
                </div>

                <!-- Cat 3 -->
                <div class="bg-[#FDFBF7] rounded-3xl p-8 border border-[#DFD2BC] hover:border-[#C9A66B] shadow-xs hover:shadow-2xl transition-all duration-300 flex flex-col justify-between text-center group">
                    <div>
                        <div class="w-28 h-28 mx-auto rounded-full overflow-hidden shadow-lg mb-6 group-hover:scale-105 transition-transform duration-500 ring-2 ring-[#CFA96E]/40 ring-offset-4 ring-offset-[#FDFBF7]">
                            <img src="{{ asset('images/home/candleroom-1.jpg') }}" alt="Hot Stone & Thermal Soaks" class="w-full h-full object-cover">
                        </div>
                        <span class="text-[11px] font-bold text-[#8E6A34] uppercase tracking-widest block mb-1">Ritual 03</span>
                        <h3 class="font-serif-luxury text-2xl font-bold text-[#18231D] mb-2">Hot Stone &amp; Thermal Soak</h3>
                        <p class="text-xs text-[#525A53] font-light leading-relaxed mb-4">
                            Volcanic basalt stones and geothermal mineral baths melting deep spinal tension.
                        </p>
                    </div>
                    <div class="pt-4 border-t border-[#EFE6D8]">
                        <a href="{{ route('services.index', ['category' => 'thermal-waters']) }}" class="text-xs font-bold uppercase tracking-wider text-[#1E352B] hover:text-[#8E6A34] transition inline-flex items-center gap-1.5">
                            <span>Explore Thermal Baths</span>
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                        </a>
                    </div>
                </div>

                <!-- Cat 4 -->
                <div class="bg-[#FDFBF7] rounded-3xl p-8 border border-[#DFD2BC] hover:border-[#C9A66B] shadow-xs hover:shadow-2xl transition-all duration-300 flex flex-col justify-between text-center group">
                    <div>
                        <div class="w-28 h-28 mx-auto rounded-full overflow-hidden shadow-lg mb-6 group-hover:scale-105 transition-transform duration-500 ring-2 ring-[#CFA96E]/40 ring-offset-4 ring-offset-[#FDFBF7]">
                            <img src="{{ asset('images/resource/treatment-tab1.jpg') }}" alt="Rose Petal Foot & Nail Spa" class="w-full h-full object-cover">
                        </div>
                        <span class="text-[11px] font-bold text-[#8E6A34] uppercase tracking-widest block mb-1">Ritual 04</span>
                        <h3 class="font-serif-luxury text-2xl font-bold text-[#18231D] mb-2">Rose Petal Foot &amp; Hand Spa</h3>
                        <p class="text-xs text-[#525A53] font-light leading-relaxed mb-4">
                            Exfoliating rose water soak, botanical scrub, and soothing acupressure therapy.
                        </p>
                    </div>
                    <div class="pt-4 border-t border-[#EFE6D8]">
                        <a href="{{ route('services.index', ['category' => 'private-suites']) }}" class="text-xs font-bold uppercase tracking-wider text-[#1E352B] hover:text-[#8E6A34] transition inline-flex items-center gap-1.5">
                            <span>Explore Retreats</span>
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </section>

    <!-- INTERACTIVE CONCIERGE RITUAL MATCHER QUIZ (SERVER-DRIVEN VIA POST /recommend) -->
    @php
        $initialQuizService = $featuredServices->first() ?? $allServices->first();
    @endphp
    <section id="ritual-concierge" class="py-20 bg-[#F4EEE4] border-b border-[#E3D7C4] reveal-up">
        <div class="max-w-[1520px] mx-auto px-4 sm:px-6 lg:px-8">
            <div class="rounded-[2rem] bg-[#141A16] text-[#FDFBF7] border border-[#CFA96E]/35 shadow-[0_26px_70px_rgba(12,18,14,0.28)] overflow-hidden">
                <div class="grid grid-cols-1 lg:grid-cols-12">

                    <!-- Left Column: Interactive Mood & Sensory Questionnaire -->
                    <div class="lg:col-span-7 p-8 sm:p-12 lg:p-14 flex flex-col justify-between">
                        <div>
                            <span class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-[0.22em] bg-[#CFA96E]/15 text-[#E6CB9A] border border-[#CFA96E]/35 mb-4">
                                Private Concierge Consultation
                            </span>
                            <h2 class="font-serif-luxury text-3xl sm:text-4xl font-bold text-[#FDFBF7] leading-tight">
                                Find Your Ideal <span class="italic font-normal text-[#E6CB9A]">Sanctuary Ritual</span>
                            </h2>
                            <p class="text-sm text-[#B8C4BC] font-light mt-2.5 max-w-xl">
                                Share how your body feels today and where your attention calls for relief. Our master formulation desk matches your exact botanical ritual.
                            </p>

                            <!-- Question 1: Nervous System & Tension Level -->
                            <div class="mt-8">
                                <label class="block text-[11px] font-bold uppercase tracking-[0.2em] text-[#CFA96E] mb-3">
                                    01 &bull; Current Fatigue &amp; Tension Level
                                </label>
                                <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5">
                                    <button type="button" data-quiz-stress="low" class="quiz-stress-pill px-4 py-3 rounded-xl border border-[#CFA96E]/25 bg-white/5 text-left transition cursor-pointer hover:border-[#CFA96E]/60">
                                        <span class="block text-xs font-semibold text-[#FDFBF7]">Light Unwind</span>
                                        <span class="block text-[10px] text-[#9EABA2] mt-0.5">Gentle calm &amp; glow</span>
                                    </button>
                                    <button type="button" data-quiz-stress="medium" class="quiz-stress-pill px-4 py-3 rounded-xl border border-[#CFA96E] bg-[#CFA96E]/20 text-left transition cursor-pointer shadow-inner">
                                        <span class="block text-xs font-semibold text-[#E6CB9A]">Midweek Reset</span>
                                        <span class="block text-[10px] text-[#D8D1C4] mt-0.5">Shoulder &amp; sleep fog</span>
                                    </button>
                                    <button type="button" data-quiz-stress="high" class="quiz-stress-pill px-4 py-3 rounded-xl border border-[#CFA96E]/25 bg-white/5 text-left transition cursor-pointer hover:border-[#CFA96E]/60">
                                        <span class="block text-xs font-semibold text-[#FDFBF7]">Deep Burnout</span>
                                        <span class="block text-[10px] text-[#9EABA2] mt-0.5">Intense fascial relief</span>
                                    </button>
                                </div>
                            </div>

                            <!-- Question 2: Primary Sanctuary Focus -->
                            <div class="mt-7">
                                <label class="block text-[11px] font-bold uppercase tracking-[0.2em] text-[#CFA96E] mb-3">
                                    02 &bull; Desired Sensory Medium
                                </label>
                                <div class="flex flex-wrap gap-2.5">
                                    <button type="button" data-quiz-focus="relaxation" class="quiz-focus-pill px-4 py-2.5 rounded-full border border-[#CFA96E] bg-[#CFA96E] text-[#141A16] text-xs font-bold tracking-wider uppercase transition cursor-pointer">
                                        Deep Massage
                                    </button>
                                    <button type="button" data-quiz-focus="contrast" class="quiz-focus-pill px-4 py-2.5 rounded-full border border-[#CFA96E]/30 bg-white/5 text-[#EAE4D8] text-xs font-medium tracking-wider uppercase hover:border-[#CFA96E] transition cursor-pointer">
                                        Thermal &amp; Cold Plunge
                                    </button>
                                    <button type="button" data-quiz-focus="skin" class="quiz-focus-pill px-4 py-2.5 rounded-full border border-[#CFA96E]/30 bg-white/5 text-[#EAE4D8] text-xs font-medium tracking-wider uppercase hover:border-[#CFA96E] transition cursor-pointer">
                                        24K Botanical Facial
                                    </button>
                                    <button type="button" data-quiz-focus="sound" class="quiz-focus-pill px-4 py-2.5 rounded-full border border-[#CFA96E]/30 bg-white/5 text-[#EAE4D8] text-xs font-medium tracking-wider uppercase hover:border-[#CFA96E] transition cursor-pointer">
                                        Sound &amp; Quiet
                                    </button>
                                    <button type="button" data-quiz-focus="suite" class="quiz-focus-pill px-4 py-2.5 rounded-full border border-[#CFA96E]/30 bg-white/5 text-[#EAE4D8] text-xs font-medium tracking-wider uppercase hover:border-[#CFA96E] transition cursor-pointer">
                                        Private Soak Suite
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="mt-9 pt-6 border-t border-white/10 flex flex-wrap items-center justify-between gap-4">
                            <p class="text-[11px] text-[#9EABA2]">
                                Tailored in real time from our live sanctuary treatment compendium.
                            </p>
                            <button type="button" id="quiz-match-btn" class="btn-luxury-gold px-7 py-3.5 rounded-full text-xs font-bold uppercase tracking-[0.18em] inline-flex items-center gap-2 cursor-pointer">
                                <span id="quiz-btn-label">Match My Ritual</span>
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                            </button>
                        </div>
                    </div>

                    <!-- Right Column: Live Concierge Recommendation Card -->
                    <div class="lg:col-span-5 bg-[#1B241E] border-t lg:border-t-0 lg:border-l border-[#CFA96E]/25 p-8 sm:p-10 flex flex-col justify-between">
                        <div id="quiz-result-card" class="transition-opacity duration-300 space-y-5">
                            <div class="flex items-center justify-between">
                                <span class="text-[10px] font-bold uppercase tracking-[0.22em] text-[#CFA96E]">Concierge Prescription</span>
                                <span id="quiz-result-duration" class="px-3 py-1 rounded-full bg-[#141A16] border border-[#CFA96E]/35 text-[11px] text-[#E6CB9A] font-semibold">
                                    {{ $initialQuizService ? $initialQuizService->duration_minutes . ' Minutes' : '75 Minutes' }}
                                </span>
                            </div>

                            <div class="aspect-[16/10] rounded-2xl overflow-hidden border border-[#CFA96E]/30 relative shadow-xl">
                                <img id="quiz-result-image"
                                     src="{{ $initialQuizService && $initialQuizService->image_url ? asset($initialQuizService->image_url) : asset('images/home/velura-hero-suite.jpg') }}"
                                     alt="Recommended Sanctuary Ritual"
                                     class="w-full h-full object-cover">
                                <div class="absolute inset-0 bg-gradient-to-t from-[#121814]/80 via-transparent to-transparent"></div>
                                <span id="quiz-result-category" class="absolute bottom-3 left-3 px-3 py-1 rounded-full bg-[#141A16]/80 backdrop-blur-md text-[10px] uppercase tracking-widest text-[#E6CB9A] border border-[#CFA96E]/30 font-semibold">
                                    {{ $initialQuizService?->category?->name ?? 'Signature Sanctuary' }}
                                </span>
                            </div>

                            <div>
                                <div class="flex items-baseline justify-between gap-3">
                                    <h3 id="quiz-result-title" class="font-serif-luxury text-2xl font-bold text-[#FDFBF7]">
                                        {{ $initialQuizService?->name ?? 'Deep Botanical Stillness Massage' }}
                                    </h3>
                                    <span id="quiz-result-price" class="font-serif-luxury text-xl font-bold text-[#E6CB9A] shrink-0">
                                        ৳ {{ number_format($initialQuizService?->price ?? 5500) }}
                                    </span>
                                </div>
                                <p id="quiz-result-message" class="text-xs sm:text-sm text-[#D0D8D1] font-light leading-relaxed mt-2">
                                    {{ $initialQuizService?->tagline ?? 'Our master therapist prescription blends warm magnesium oil with slow parasympathetic tension release.' }}
                                </p>
                            </div>
                        </div>

                        <div class="pt-6 mt-6 border-t border-white/10">
                            <a id="quiz-result-link"
                               href="{{ $initialQuizService ? route('booking.index', ['service_id' => $initialQuizService->id]) : route('booking.index') }}"
                               class="w-full py-3.5 px-6 rounded-full border border-[#CFA96E]/60 bg-[#141A16] hover:bg-[#CFA96E] text-[#E6CB9A] hover:text-[#141A16] text-xs font-bold uppercase tracking-[0.18em] transition-all duration-300 flex items-center justify-center gap-2">
                                <span>Reserve This Match</span>
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                            </a>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section>

    <!-- SECTION 3: SPECIAL PRIVILEGE OFFER BANNER (DEEP BOTANICAL FOREST & CHAMPAGNE GOLD) -->
    <section class="max-w-[1520px] mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="relative rounded-3xl overflow-hidden text-white p-8 sm:p-14 shadow-[0_22px_55px_rgba(14,24,18,0.28)] border border-[#CFA96E]/35 flex flex-col lg:flex-row items-center justify-between gap-8"
             style="background: linear-gradient(135deg, #121B16 0%, #1F362B 52%, #15231C 100%);">
            <div class="absolute -right-24 -top-24 w-72 h-72 rounded-full bg-[#CFA96E]/15 blur-3xl pointer-events-none"></div>
            <div class="relative z-10 max-w-2xl text-center lg:text-left">
                <span class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-widest bg-[#CFA96E]/15 backdrop-blur-md text-[#E6CB9A] border border-[#CFA96E]/35 mb-4">
                    Exclusive Seasonal Privilege
                </span>
                <h2 class="font-serif-luxury text-3xl sm:text-4xl lg:text-5xl font-bold leading-tight mb-3 text-[#FDFBF7]">
                    Enjoy 25% Off Your First Luxury Spa Ritual
                </h2>
                <p class="text-[#D4DDD6] text-sm sm:text-base font-light leading-relaxed">
                    Complimentary 30-min Rose Petal Mineral Foot Bath or Scalp Acupressure included with any 90-minute signature reservation this week.
                </p>
                <div class="mt-4 flex flex-wrap items-center justify-center lg:justify-start gap-3">
                    <span class="text-xs text-[#C6D1C9]">Use Privilege Code:</span>
                    <span class="px-3.5 py-1 rounded-md bg-[#E6CB9A] text-[#141A16] font-mono font-bold text-xs shadow-sm">AURELIA25</span>
                </div>
            </div>

            <div class="relative z-10 flex-shrink-0">
                <a href="{{ route('booking.index') }}" class="btn-luxury-gold inline-flex items-center justify-center gap-2 px-8 py-4 rounded-full text-xs uppercase tracking-wider shadow-xl">
                    <span>Claim Your 25% Privilege</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                </a>
            </div>
        </div>
    </section>

    <!-- SECTION 4: BESPOKE TREATMENTS MENU (EDITORIAL LISTING) -->
    <section id="treatments-catalog" class="py-24 bg-[#F4EEE4] border-b border-[#E3D7C4]">
        <div class="max-w-[1520px] mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="flex flex-col md:flex-row md:items-end justify-between mb-16 gap-6">
                <div>
                    <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full text-[11px] font-bold uppercase tracking-widest bg-[#EFF3EC] text-[#1E352B] border border-[#D4DFD1] mb-3">
                        Curated Menu
                    </span>
                    <h2 class="font-serif-luxury text-3xl sm:text-5xl font-bold text-[#18231D]">
                        Signature Treatments for Deep Renewal
                    </h2>
                    <p class="text-[#525A53] text-sm sm:text-base max-w-xl mt-3 font-light">
                        Indulge in our master-curated massage therapies, botanical facial radiance, and whole-body restorative treatments.
                    </p>
                </div>

                <a href="{{ route('services.index') }}" 
                   class="inline-flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-[#1E352B] hover:text-[#8E6A34] transition">
                    <span>View All ({{ $allServices->count() }}) Treatments</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                </a>
            </div>

            <!-- Treatments Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($featuredServices as $service)
                    <div class="bg-[#FDFBF7] rounded-3xl overflow-hidden border border-[#E4D8C5] hover:border-[#C9A66B] shadow-xs hover:shadow-xl transition-all duration-300 flex flex-col justify-between group">
                        
                        <div>
                            <!-- Image with Smooth Zoom -->
                            <div class="relative h-60 overflow-hidden">
                                <img src="{{ asset($service->image_url ?? 'images/services/spa.jpg') }}" alt="{{ $service->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                                <div class="absolute inset-0 bg-gradient-to-t from-[#121814]/70 via-transparent to-transparent"></div>
                                
                                <div class="absolute top-4 left-4 px-3 py-1 rounded-full bg-[#FDFBF7]/95 backdrop-blur-md text-[#1E352B] text-xs font-bold tracking-wider uppercase shadow-sm">
                                    {{ $service->duration_minutes }} Minutes
                                </div>

                                <div class="absolute bottom-4 right-4 px-3.5 py-1.5 rounded-xl bg-[#141A16]/90 border border-[#CFA96E]/40 text-[#E6CB9A] text-xs font-bold shadow-md">
                                    ৳{{ number_format($service->price, 0) }}
                                </div>
                            </div>

                            <!-- Content -->
                            <div class="p-6 sm:p-7">
                                <span class="text-[11px] font-bold text-[#8E6A34] uppercase tracking-wider block mb-1">
                                    {{ $service->category->name ?? 'Signature Ritual' }}
                                </span>

                                <h3 class="font-serif-luxury text-2xl font-bold text-[#18231D] mb-2 group-hover:text-[#8E6A34] transition">
                                    {{ $service->name }}
                                </h3>

                                <p class="text-xs text-[#6B726C] italic mb-3">
                                    {{ $service->tagline }}
                                </p>

                                <p class="text-xs sm:text-sm text-[#525A53] leading-relaxed font-light mb-4">
                                    {{ Str::limit($service->description, 140) }}
                                </p>

                                @if(!empty($service->benefits))
                                    <div class="flex flex-wrap gap-1.5 pt-3 border-t border-[#EFE6D8]">
                                        @foreach(array_slice($service->benefits, 0, 3) as $benefit)
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-[10px] bg-[#EFF3EC] text-[#234033] font-medium border border-[#DAE3D7]">
                                                {{ $benefit }}
                                            </span>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        </div>

                        <!-- Card Footer -->
                        <div class="p-6 sm:p-7 pt-0">
                            <div class="pt-4 border-t border-[#EFE6D8] flex items-center justify-between">
                                <a href="{{ route('booking.index', ['service_id' => $service->id]) }}" class="btn-luxury-forest w-full text-center py-3 rounded-xl text-xs font-bold uppercase tracking-wider">
                                    Book This Ritual &rarr;
                                </a>
                            </div>
                        </div>

                    </div>
                @endforeach
            </div>

        </div>
    </section>

    <!-- SECTION 5: OUR STORY & SANCTUARY PHILOSOPHY -->
    <section class="py-24 bg-[#EAE0D0]/65 border-b border-[#DFD2BC]">
        <div class="max-w-[1520px] mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                
                <!-- Left Story Column (7 Cols) -->
                <div class="lg:col-span-7 space-y-6">
                    <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full text-[11px] font-bold uppercase tracking-widest bg-[#FBF7EF] text-[#8E6A34] border border-[#E4D8C5]">
                        Our Story &amp; Philosophy
                    </span>
                    
                    <h2 class="font-serif-luxury text-3xl sm:text-5xl font-bold text-[#18231D] leading-tight">
                        Where wellness meets luxury <br>
                        to refresh, renew, and inspire you
                    </h2>

                    <p class="text-[#525A53] text-sm sm:text-base leading-relaxed font-light">
                        Step into Aurelia Sanctuary and indulge in botanical skincare, therapeutic bodywork, and restorative hydrothermal bathing designed to harmonize body and mind. With international expertise and pure cold-pressed botanicals, every detail invites stillness.
                    </p>

                    <div class="grid grid-cols-2 gap-6 pt-4 border-t border-[#DFD2BC]">
                        <div class="flex items-start gap-3">
                            <div class="w-10 h-10 rounded-xl bg-[#EFF3EC] border border-[#DAE3D7] text-[#1E352B] flex items-center justify-center shrink-0">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            </div>
                            <div>
                                <h4 class="font-serif-luxury text-base font-bold text-[#18231D]">100% Organic</h4>
                                <p class="text-xs text-[#5E665F] font-light mt-0.5">Cold-pressed botanical oils &amp; volcanic salts.</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-3">
                            <div class="w-10 h-10 rounded-xl bg-[#FBF5E8] border border-[#E6D5B4] text-[#8E6A34] flex items-center justify-center shrink-0">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            </div>
                            <div>
                                <h4 class="font-serif-luxury text-base font-bold text-[#18231D]">Awarded #1 Spa</h4>
                                <p class="text-xs text-[#5E665F] font-light mt-0.5">Voted premier wellness sanctuary 2026.</p>
                            </div>
                        </div>
                    </div>

                    <div class="pt-6 flex flex-col sm:flex-row items-start sm:items-center gap-6">
                        <a href="{{ route('booking.index') }}" 
                           class="btn-luxury-forest inline-flex items-center justify-center gap-2 w-full sm:w-auto px-8 py-4 rounded-full font-bold text-xs uppercase tracking-wider">
                            Reserve An Appointment &rarr;
                        </a>
                        <div class="text-xs text-[#5E665F]">
                            <span>Booking Concierge: </span>
                            <a href="tel:+8801800287354" class="font-bold text-[#18231D] hover:text-[#8E6A34] transition">+880 1800 287354</a>
                        </div>
                    </div>
                </div>

                <!-- Right Visual Collage (5 Cols) -->
                <div class="lg:col-span-5 grid grid-cols-2 gap-4">
                    <div class="rounded-3xl overflow-hidden shadow-xl border border-[#DFD2BC] aspect-4/5">
                        <img src="{{ asset('images/resource/abt-img1.jpg') }}" alt="Aurelia Treatment" class="w-full h-full object-cover hover:scale-105 transition-transform duration-700">
                    </div>
                    <div class="rounded-3xl overflow-hidden shadow-xl border border-[#DFD2BC] aspect-4/5 mt-8">
                        <img src="{{ asset('images/resource/abt-img2.jpg') }}" alt="Aurelia Skincare" class="w-full h-full object-cover hover:scale-105 transition-transform duration-700">
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- SECTION 6: THE 6 SACRED THERMAL WATERS (DEEP BOTANICAL OBSIDIAN CONTRAST BAND) -->
    <section id="thermal-pools" class="py-24 bg-[#141B17] text-[#F4EEE4] border-b border-[#C9A66B]/20 relative overflow-hidden">
        <div class="absolute -left-32 top-24 w-96 h-96 rounded-full bg-[#2A4A3B]/25 blur-[110px] pointer-events-none"></div>
        <div class="absolute -right-32 bottom-24 w-96 h-96 rounded-full bg-[#CFA96E]/12 blur-[110px] pointer-events-none"></div>

        <div class="max-w-[1520px] mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            
            <div class="text-center max-w-3xl mx-auto mb-16">
                <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full text-[11px] font-bold uppercase tracking-widest bg-[#CFA96E]/15 text-[#E6CB9A] border border-[#CFA96E]/35 mb-3">
                    Hydrothermal Bath Circuit
                </span>
                <h2 class="font-serif-luxury text-3xl sm:text-5xl font-bold text-[#FDFBF7]">
                    The 6 Sacred Thermal Waters
                </h2>
                <div class="section-ornament"><span class="section-ornament-diamond">&diams;</span></div>
                <p class="text-[#C2CCC5] text-sm sm:text-base mt-3 font-light leading-relaxed">
                    Designed along traditional Roman and Nordic thermal bathing circuits. Move progressively from warm mineral waters to cold contrast plunges to awaken vascular elasticity.
                </p>
            </div>

            <!-- Pools Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @php
                    $thermalCircuits = [
                        ['name' => 'Sacred Rose Petal Thermal Lagoon', 'roman' => 'The Floral Caldarium Bath', 'type' => 'Infused Himalayan Mineral & Rose Petal Waters', 'desc' => 'Naturally heated mineral water saturated with Bulgarian rose hydrosol, organic Dead Sea salts, and restorative magnesium to soothe tight musculature.', 'temp_c' => 38, 'temp_f' => 100, 'mins' => 30, 'img' => 'images/sanctuary/caldarium-pool.jpg', 'stage' => 1],
                        ['name' => 'Volcanic Cedar Finnish Sauna', 'roman' => 'Nordic Herbal Heat Chamber', 'type' => 'Dry Radiative Volcanic Basalt Heat', 'desc' => 'Sustainably harvested Finnish cedar paired with natural volcanic basalt rocks. Gentle mountain pine infusions activate restorative heat shock proteins.', 'temp_c' => 85, 'temp_f' => 185, 'mins' => 15, 'img' => 'images/sanctuary/nordic-sauna.jpg', 'stage' => 2],
                        ['name' => 'Crystalline Glacier Cold Plunge', 'roman' => 'Alpine Frigidarium Pool', 'type' => 'Alpine Quartz Filtered Electrolyte Water', 'desc' => 'A pure cold plunge basin continuously filtered through alpine quartz crystals. Full-body contrast immersion awakens vascular elasticity and mental clarity.', 'temp_c' => 12, 'temp_f' => 54, 'mins' => 3, 'img' => 'images/sanctuary/cold-plunge.jpg', 'stage' => 3],
                        ['name' => 'Dead Sea Magnesium Floatarium', 'roman' => 'Zero-Gravity Sensory Quietude', 'type' => 'High-Density Pharmaceutical Grade Magnesium', 'desc' => 'Body-temperature water saturated with 35% dissolved magnesium density. Eliminates tactile gravity while serene stillness induces deep theta state.', 'temp_c' => 36, 'temp_f' => 97, 'mins' => 45, 'img' => 'images/sanctuary/flotarium-water.jpg', 'stage' => 4],
                        ['name' => 'Wild Eucalyptus Herbal Steam Suite', 'roman' => 'Aromatic Vapor Laconicum', 'type' => 'Botanical Micro-Mist Vapor', 'desc' => 'Warm enveloping steam infused with wild Tasmanian eucalyptus and French lavender to open airways, detoxify pores, and deeply calm the senses.', 'temp_c' => 45, 'temp_f' => 113, 'mins' => 20, 'img' => 'images/sanctuary/herbal-steam.jpg', 'stage' => 5],
                        ['name' => 'Warm Obsidian Tepidarium Lounge', 'roman' => 'Radiant Ergonomic Stone Loungers', 'type' => 'Conductive Geothermal Radiant Heat', 'desc' => 'Ergonomically contoured heated stone loungers calibrated to human body core temperature. Sip complimentary botanical teas in candlelit tranquility.', 'temp_c' => 35, 'temp_f' => 95, 'mins' => 30, 'img' => 'images/sanctuary/tepidarium-lounge.jpg', 'stage' => 6],
                    ];
                @endphp

                @foreach($thermalCircuits as $pool)
                    <div class="bg-[#1B241F] rounded-3xl overflow-hidden border border-[#C9A66B]/20 hover:border-[#CFA96E]/60 shadow-lg hover:shadow-2xl transition-all duration-300 flex flex-col justify-between group">
                        
                        <div>
                            <div class="relative h-64 overflow-hidden">
                                <img src="{{ asset($pool['img']) }}" alt="{{ $pool['name'] }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                                <div class="absolute inset-0 bg-gradient-to-t from-[#141B17]/85 via-transparent to-transparent"></div>
                                
                                <div class="absolute top-4 left-4 px-3 py-1 rounded-full bg-[#141A16]/85 border border-[#CFA96E]/35 backdrop-blur-md text-[#E6CB9A] text-xs font-bold tracking-wider uppercase shadow-sm">
                                    Stage 0{{ $pool['stage'] }}
                                </div>

                                <div class="absolute bottom-4 right-4 px-3 py-1 rounded-xl bg-gradient-to-r from-[#DEC08D] to-[#B88E4F] text-[#141A16] text-xs font-bold shadow-md">
                                    {{ $pool['temp_c'] }}°C / {{ $pool['temp_f'] }}°F
                                </div>
                            </div>

                            <div class="p-6 sm:p-7">
                                <span class="text-[11px] font-bold text-[#CFA96E] uppercase tracking-wider block mb-1">
                                    {{ $pool['type'] }}
                                </span>
                                
                                <h3 class="font-serif-luxury text-2xl font-bold text-[#FDFBF7] mb-2 group-hover:text-[#E6CB9A] transition">
                                    {{ $pool['name'] }}
                                </h3>

                                <p class="text-xs text-[#9EABA2] italic mb-3">
                                    {{ $pool['roman'] }}
                                </p>

                                <p class="text-xs sm:text-sm text-[#C2CCC5] leading-relaxed font-light mb-4">
                                    {{ $pool['desc'] }}
                                </p>
                            </div>
                        </div>

                        <div class="p-6 sm:p-7 pt-0">
                            <div class="pt-4 border-t border-white/10 flex items-center justify-between text-xs text-[#9EABA2]">
                                <span class="flex items-center gap-1.5">
                                    <svg class="w-4 h-4 text-[#CFA96E]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    <span>Optimal: {{ $pool['mins'] }} Mins</span>
                                </span>
                                <a href="{{ route('booking.index') }}" class="font-bold text-[#E6CB9A] hover:text-white uppercase tracking-wider text-[11px] transition">
                                    Reserve &rarr;
                                </a>
                            </div>
                        </div>

                    </div>
                @endforeach
            </div>

        </div>
    </section>

    <!-- SECTION 7: MASTER SPECIALISTS -->
    <section class="py-24 bg-[#F4EEE4] border-b border-[#E3D7C4]">
        <div class="max-w-[1520px] mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="text-center max-w-3xl mx-auto mb-16">
                <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full text-[11px] font-bold uppercase tracking-widest bg-[#EFF3EC] text-[#1E352B] border border-[#D4DFD1] mb-3">
                    Master Practitioners
                </span>
                <h2 class="font-serif-luxury text-3xl sm:text-5xl font-bold text-[#18231D]">
                    Certified Spa Specialists &amp; Healers
                </h2>
                <div class="section-ornament"><span class="section-ornament-diamond">&diams;</span></div>
                <p class="text-[#525A53] text-sm sm:text-base mt-3 font-light leading-relaxed">
                    Internationally accredited aestheticians, somatic therapists, and contrast guides committed to your restorative transformation.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                @foreach($therapists as $specialist)
                    <div class="bg-[#FDFBF7] rounded-3xl overflow-hidden border border-[#E4D8C5] hover:border-[#C9A66B] shadow-xs hover:shadow-xl transition-all duration-300 flex flex-col justify-between group">
                        <div>
                            <div class="relative h-72 overflow-hidden">
                                <img src="{{ asset($specialist->photo_url) }}" alt="{{ $specialist->name }}" class="w-full h-full object-cover object-top group-hover:scale-105 transition-transform duration-700">
                                <div class="absolute inset-0 bg-gradient-to-t from-[#121814]/70 via-transparent to-transparent"></div>
                                <div class="absolute bottom-4 left-4 right-4 flex items-center justify-between text-white">
                                    <span class="text-xs font-semibold uppercase tracking-wider bg-[#141A16]/75 border border-[#CFA96E]/30 backdrop-blur-md px-3 py-1 rounded-full text-[#F5EFE6]">
                                        {{ $specialist->experience_years }}+ Yrs Experience
                                    </span>
                                    <div class="flex items-center gap-1 text-[#E6CB9A] text-xs font-bold">
                                        <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                        <span>5.0</span>
                                    </div>
                                </div>
                            </div>

                            <div class="p-6">
                                <h3 class="font-serif-luxury text-2xl font-bold text-[#18231D] mb-1 group-hover:text-[#8E6A34] transition">
                                    {{ $specialist->name }}
                                </h3>
                                <p class="text-xs font-semibold text-[#8E6A34] uppercase tracking-wider mb-3">
                                    {{ $specialist->title }}
                                </p>
                                <p class="text-xs sm:text-sm text-[#525A53] font-light leading-relaxed mb-4">
                                    {{ $specialist->bio }}
                                </p>

                                @if(!empty($specialist->specialties))
                                    <div class="flex flex-wrap gap-1.5 pt-3 border-t border-[#EFE6D8]">
                                        @foreach($specialist->specialties as $spec)
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded text-[10px] bg-[#F4EEE4] text-[#234033] font-medium border border-[#E4D8C5]">
                                                {{ $spec }}
                                            </span>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        </div>

                        <div class="p-6 pt-0">
                            <a href="{{ route('booking.index') }}" class="btn-luxury-outline w-full inline-flex items-center justify-center py-2.5 rounded-xl text-xs font-bold uppercase tracking-wider">
                                Book With Specialist &rarr;
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>

        </div>
    </section>

    <!-- BOTANICAL ORIGIN & SACRED INGREDIENTS PROVENANCE STRIP -->
    <section class="py-16 bg-[#F4EEE4] border-b border-[#E3D7C4] reveal-up">
        <div class="max-w-[1520px] mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row md:items-end justify-between mb-10 gap-4">
                <div>
                    <span class="text-[11px] font-bold uppercase tracking-[0.22em] text-[#8E6A34] block mb-2">
                        Botanical Provenance
                    </span>
                    <h2 class="font-serif-luxury text-2xl sm:text-4xl font-bold text-[#18231D]">
                        Raw Elements Sourced at <span class="italic font-normal text-[#8E6A34]">Origin Purity</span>
                    </h2>
                </div>
                <p class="text-xs sm:text-sm text-[#525A53] font-light max-w-md">
                    Every oil, salt, and heated stone entering our suites is harvested single-origin without synthetic stabilizers.
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @php
                    $botanicalProvenance = [
                        ['origin' => 'Kazanlak Valley • Bulgaria', 'name' => 'Bulgarian Rose Otto', 'note' => 'First-dawn petal steam distillation locking bioactive antioxidants for deep cellular facial calm.'],
                        ['origin' => 'Geothermal Rim • Java', 'name' => 'Volcanic Basalt Stones', 'note' => 'Iron-rich river-tumbled magma stones prized for ultra-slow deep myofascial heat radiation.'],
                        ['origin' => 'Lapland Timber • Finland', 'name' => 'Finnish Red Cedar', 'note' => 'Kiln-cured heartwood releasing warm aromatic phytoncides inside our 85°C dry contrast suites.'],
                        ['origin' => 'Southern Basin • Dead Sea', 'name' => 'Dead Sea Magnesium', 'note' => 'Pharmaceutical-grade mineral salt micro-crystals replenishing neuromuscular stillness in soak pools.'],
                    ];
                @endphp

                @foreach($botanicalProvenance as $idx => $item)
                    <div class="card-luxury-elevated rounded-2xl p-6 reveal-up reveal-delay-{{ $idx + 1 }}">
                        <span class="text-[10px] font-bold uppercase tracking-[0.18em] text-[#8E6A34] block mb-2">
                            {{ $item['origin'] }}
                        </span>
                        <h3 class="font-serif-luxury text-xl font-bold text-[#18231D] mb-2">
                            {{ $item['name'] }}
                        </h3>
                        <p class="text-xs text-[#525A53] font-light leading-relaxed">
                            {{ $item['note'] }}
                        </p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- SECTION 8: GUEST ENDORSEMENTS / REVIEWS -->
    <section class="py-24 bg-[#EAE0D0]/65 border-b border-[#DFD2BC]">
        <div class="max-w-[1520px] mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="text-center max-w-3xl mx-auto mb-16">
                <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full text-[11px] font-bold uppercase tracking-widest bg-[#FBF7EF] text-[#8E6A34] border border-[#E4D8C5] mb-3">
                    Guest Endorsements
                </span>
                <h2 class="font-serif-luxury text-3xl sm:text-5xl font-bold text-[#18231D]">
                    Words from Our Cherished Guests
                </h2>
                <div class="section-ornament"><span class="section-ornament-diamond">&diams;</span></div>
                <p class="text-[#525A53] text-sm sm:text-base mt-3 font-light leading-relaxed">
                    Read unvarnished feedback from guests who have experienced our thermal bathing sanctuaries and restorative rituals.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                @php
                    $guestReviews = [
                        ['name' => 'Tahsin Chowdhury', 'city' => 'Gulshan-2, Dhaka', 'ritual' => 'Candlelit Swedish Bodywork', 'text' => 'Stepping into Aurelia felt like entering a private Swiss alpine sanctuary. The candlelit atmosphere, warm stones, and silence are incomparable in Dhaka.', 'avatar' => 'images/resource/review1.jpg'],
                        ['name' => 'Farhana Anam', 'city' => 'Banani, Dhaka', 'ritual' => 'Radiant 24K Botanical Facial', 'text' => 'My skin had an instant youthful luminosity that lasted weeks. The therapists are remarkably respectful, intuitive, and genuinely world-class.', 'avatar' => 'images/resource/review2.jpg'],
                        ['name' => 'Syed Mahbubur Rahman', 'city' => 'Baridhara, Dhaka', 'ritual' => 'Roman Hydrothermal Circuit', 'text' => 'The contrast between the 40°C mineral bath and the ice plunge completely melted away my chronic executive fatigue. Truly a 5-star haven.', 'avatar' => 'images/resource/review3.jpg'],
                    ];
                @endphp

                @foreach($guestReviews as $review)
                    <div class="bg-[#FDFBF7] rounded-3xl p-8 border border-[#DFD2BC] hover:border-[#C9A66B] shadow-xs hover:shadow-xl transition-all duration-300 flex flex-col justify-between">
                        <div>
                            <!-- Champagne Gold Star Rating -->
                            <div class="flex items-center gap-1 text-[#C59B57] mb-5">
                                @for($i = 0; $i < 5; $i++)
                                    <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                @endfor
                            </div>

                            <p class="text-[#3A423C] text-sm sm:text-base italic leading-relaxed font-light mb-6">
                                &ldquo;{{ $review['text'] }}&rdquo;
                            </p>
                        </div>

                        <div class="flex items-center gap-3.5 pt-5 border-t border-[#EFE6D8]">
                            <img src="{{ asset($review['avatar']) }}" alt="{{ $review['name'] }}" class="w-12 h-12 rounded-full object-cover border border-[#CFA96E]/50">
                            <div>
                                <h4 class="font-serif-luxury text-base font-bold text-[#18231D] leading-snug">
                                    {{ $review['name'] }}
                                </h4>
                                <span class="text-xs text-[#626A63] block">
                                    {{ $review['city'] }} &bull; <strong class="text-[#1E352B] font-medium">{{ $review['ritual'] }}</strong>
                                </span>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

        </div>
    </section>

    <!-- SECTION 9: INSTAGRAM SHOWCASE -->
    <section class="py-20 bg-[#F4EEE4]">
        <div class="max-w-[1520px] mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between mb-10 gap-4">
                <div>
                    <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full text-[11px] font-bold uppercase tracking-widest bg-[#EFF3EC] text-[#1E352B] border border-[#D4DFD1] mb-2">
                        Atmosphere &amp; Aesthetic
                    </span>
                    <h3 class="font-serif-luxury text-2xl sm:text-4xl font-bold text-[#18231D]">
                        Follow Our Sanctuary @AureliaSanctuary
                    </h3>
                </div>
                <a href="https://instagram.com" target="_blank" rel="noopener noreferrer" 
                   class="inline-flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-[#1E352B] hover:text-[#8E6A34] transition">
                    <span>Follow on Instagram</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                </a>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 sm:gap-6">
                <div class="relative rounded-2xl overflow-hidden aspect-square group shadow-sm border border-[#E4D8C5]">
                    <img src="{{ asset('images/resource/insta1.jpg') }}" alt="Aurelia Ambience 1" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                    <div class="absolute inset-0 bg-[#141A16]/0 group-hover:bg-[#141A16]/45 transition-colors flex items-center justify-center">
                        <span class="text-[#E6CB9A] text-xs font-bold uppercase tracking-wider opacity-0 group-hover:opacity-100 transition-opacity">@Aurelia</span>
                    </div>
                </div>

                <div class="relative rounded-2xl overflow-hidden aspect-square group shadow-sm border border-[#E4D8C5]">
                    <img src="{{ asset('images/resource/insta2.jpg') }}" alt="Aurelia Ambience 2" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                    <div class="absolute inset-0 bg-[#141A16]/0 group-hover:bg-[#141A16]/45 transition-colors flex items-center justify-center">
                        <span class="text-[#E6CB9A] text-xs font-bold uppercase tracking-wider opacity-0 group-hover:opacity-100 transition-opacity">@Aurelia</span>
                    </div>
                </div>

                <div class="relative rounded-2xl overflow-hidden aspect-square group shadow-sm border border-[#E4D8C5]">
                    <img src="{{ asset('images/resource/insta3.jpg') }}" alt="Aurelia Ambience 3" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                    <div class="absolute inset-0 bg-[#141A16]/0 group-hover:bg-[#141A16]/45 transition-colors flex items-center justify-center">
                        <span class="text-[#E6CB9A] text-xs font-bold uppercase tracking-wider opacity-0 group-hover:opacity-100 transition-opacity">@Aurelia</span>
                    </div>
                </div>

                <div class="relative rounded-2xl overflow-hidden aspect-square group shadow-sm border border-[#E4D8C5]">
                    <img src="{{ asset('images/resource/insta4.jpg') }}" alt="Aurelia Ambience 4" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                    <div class="absolute inset-0 bg-[#141A16]/0 group-hover:bg-[#141A16]/45 transition-colors flex items-center justify-center">
                        <span class="text-[#E6CB9A] text-xs font-bold uppercase tracking-wider opacity-0 group-hover:opacity-100 transition-opacity">@Aurelia</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Hero Slider Logic
        const slides = document.querySelectorAll('.hero-slide');
        const dots = document.querySelectorAll('.hero-dot');
        const prevBtn = document.getElementById('hero-prev');
        const nextBtn = document.getElementById('hero-next');
        const progressBar = document.getElementById('hero-progress-bar');
        let currentSlide = 0;
        let slideInterval;

        function resetProgressBar() {
            if (!progressBar) {
                return;
            }
            progressBar.classList.remove('hero-progress-animate');
            void progressBar.offsetWidth;
            progressBar.classList.add('hero-progress-animate');
        }

        function showSlide(index) {
            slides.forEach((slide, i) => {
                if (i === index) {
                    slide.classList.remove('opacity-0', 'pointer-events-none');
                    slide.classList.add('opacity-100');
                } else {
                    slide.classList.remove('opacity-100');
                    slide.classList.add('opacity-0', 'pointer-events-none');
                }
            });

            dots.forEach((dot, i) => {
                if (i === index) {
                    dot.classList.remove('bg-white/40');
                    dot.classList.add('bg-[#E6CB9A]');
                } else {
                    dot.classList.remove('bg-[#E6CB9A]');
                    dot.classList.add('bg-white/40');
                }
            });
            currentSlide = index;
            resetProgressBar();
        }

        function nextSlide() {
            let next = (currentSlide + 1) % slides.length;
            showSlide(next);
        }

        function prevSlide() {
            let prev = (currentSlide - 1 + slides.length) % slides.length;
            showSlide(prev);
        }

        if (nextBtn && prevBtn && slides.length > 0) {
            nextBtn.addEventListener('click', () => {
                clearInterval(slideInterval);
                nextSlide();
                startAutoplay();
            });

            prevBtn.addEventListener('click', () => {
                clearInterval(slideInterval);
                prevSlide();
                startAutoplay();
            });

            dots.forEach((dot) => {
                dot.addEventListener('click', function() {
                    clearInterval(slideInterval);
                    const idx = parseInt(this.getAttribute('data-index'), 10);
                    showSlide(idx);
                    startAutoplay();
                });
            });

            function startAutoplay() {
                slideInterval = setInterval(nextSlide, 6500);
            }

            startAutoplay();
        }

        // Interactive Concierge Ritual Quiz Logic
        let selectedStress = 'medium';
        let selectedFocus = 'relaxation';
        const stressPills = document.querySelectorAll('.quiz-stress-pill');
        const focusPills = document.querySelectorAll('.quiz-focus-pill');
        const matchBtn = document.getElementById('quiz-match-btn');
        const btnLabel = document.getElementById('quiz-btn-label');
        const resultCard = document.getElementById('quiz-result-card');

        stressPills.forEach((pill) => {
            pill.addEventListener('click', function() {
                selectedStress = this.getAttribute('data-quiz-stress');
                stressPills.forEach((p) => {
                    p.classList.remove('border-[#CFA96E]', 'bg-[#CFA96E]/20', 'shadow-inner');
                    p.classList.add('border-[#CFA96E]/25', 'bg-white/5');
                    p.querySelector('span:first-child').classList.remove('text-[#E6CB9A]');
                    p.querySelector('span:first-child').classList.add('text-[#FDFBF7]');
                });
                this.classList.remove('border-[#CFA96E]/25', 'bg-white/5');
                this.classList.add('border-[#CFA96E]', 'bg-[#CFA96E]/20', 'shadow-inner');
                this.querySelector('span:first-child').classList.remove('text-[#FDFBF7]');
                this.querySelector('span:first-child').classList.add('text-[#E6CB9A]');
            });
        });

        focusPills.forEach((pill) => {
            pill.addEventListener('click', function() {
                selectedFocus = this.getAttribute('data-quiz-focus');
                focusPills.forEach((p) => {
                    p.classList.remove('bg-[#CFA96E]', 'text-[#141A16]', 'font-bold', 'border-[#CFA96E]');
                    p.classList.add('bg-white/5', 'text-[#EAE4D8]', 'font-medium', 'border-[#CFA96E]/30');
                });
                this.classList.remove('bg-white/5', 'text-[#EAE4D8]', 'font-medium', 'border-[#CFA96E]/30');
                this.classList.add('bg-[#CFA96E]', 'text-[#141A16]', 'font-bold', 'border-[#CFA96E]');
            });
        });

        if (matchBtn) {
            matchBtn.addEventListener('click', async function() {
                const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
                if (btnLabel) {
                    btnLabel.textContent = 'Formulating...';
                }
                if (resultCard) {
                    resultCard.style.opacity = '0.55';
                }

                try {
                    const response = await fetch('{{ route('recommend') }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': csrfToken
                        },
                        body: JSON.stringify({
                            stress: selectedStress,
                            focus: selectedFocus
                        })
                    });

                    const payload = await response.json();
                    if (payload && payload.success && payload.service) {
                        const s = payload.service;
                        const titleEl = document.getElementById('quiz-result-title');
                        const priceEl = document.getElementById('quiz-result-price');
                        const durEl = document.getElementById('quiz-result-duration');
                        const catEl = document.getElementById('quiz-result-category');
                        const msgEl = document.getElementById('quiz-result-message');
                        const imgEl = document.getElementById('quiz-result-image');
                        const linkEl = document.getElementById('quiz-result-link');

                        if (titleEl) { titleEl.textContent = s.name; }
                        if (priceEl) { priceEl.textContent = '৳ ' + Number(s.price).toLocaleString('en-US'); }
                        if (durEl) { durEl.textContent = s.duration_minutes + ' Minutes'; }
                        if (catEl) { catEl.textContent = (s.category && s.category.name) ? s.category.name : 'Signature Sanctuary'; }
                        if (msgEl) { msgEl.textContent = payload.message || s.tagline || s.description; }
                        if (imgEl && s.image_url) {
                            const normalized = s.image_url.startsWith('/') ? s.image_url : '/' + s.image_url;
                            imgEl.src = normalized;
                        }
                        if (linkEl) {
                            linkEl.href = '{{ route('booking.index') }}?service_id=' + s.id;
                        }
                    }
                } catch (err) {
                    console.error('Recommendation lookup failed:', err);
                } finally {
                    if (btnLabel) {
                        btnLabel.textContent = 'Match My Ritual';
                    }
                    if (resultCard) {
                        resultCard.style.opacity = '1';
                    }
                }
            });
        }
    });
</script>
@endpush
