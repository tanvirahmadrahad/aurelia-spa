@extends('vale.layout')

@section('title', 'VELURA BEAUTY LOUNGE — Where Beauty Meets Timeless Luxury')
@section('meta_description', 'Experience soothing luxury with world-class beauty facilities, private thermal suites, and bespoke wellness treatments at Velura Beauty Lounge.')

@section('content')

    <!-- HERO SECTION: Inset Luxury Card Matching Reference Design -->
    <div class="px-3 sm:px-6 lg:px-8 pt-2 pb-8 max-w-[1520px] mx-auto">
        <section class="relative rounded-[2.2rem] sm:rounded-[2.8rem] overflow-hidden min-h-[580px] sm:min-h-[640px] lg:min-h-[720px] xl:min-h-[760px] flex items-center justify-center text-center shadow-2xl select-none group">
            
            <!-- Hero Carousel Slides -->
            <div id="hero-slider" class="absolute inset-0 z-0">
                <!-- Slide 0: Candlelit Treatment Room with Massage Table & Towels -->
                <div class="hero-slide absolute inset-0 transition-opacity duration-1000 ease-in-out opacity-100" data-slide="0">
                    <img src="{{ asset('images/home/velura-hero-1.jpg') }}" 
                         alt="Velura Beauty Lounge Luxury Candlelit Suite" 
                         class="w-full h-full object-cover object-center scale-105 transition-transform duration-10000 ease-out">
                </div>

                <!-- Slide 1: Steaming Thermal Lagoon & Warm Stones -->
                <div class="hero-slide absolute inset-0 transition-opacity duration-1000 ease-in-out opacity-0 pointer-events-none" data-slide="1">
                    <img src="{{ asset('images/home/velura-hero-2.jpg') }}" 
                         alt="Steaming Geothermal Lagoon Pool" 
                         class="w-full h-full object-cover object-center scale-105 transition-transform duration-10000 ease-out">
                </div>

                <!-- Slide 2: Luxury Cedar Steam Bath & Sauna -->
                <div class="hero-slide absolute inset-0 transition-opacity duration-1000 ease-in-out opacity-0 pointer-events-none" data-slide="2">
                    <img src="{{ asset('images/home/velura-hero-3.jpg') }}" 
                         alt="Nordic Herbal Steam Sauna" 
                         class="w-full h-full object-cover object-center scale-105 transition-transform duration-10000 ease-out">
                </div>
            </div>

            <!-- Warm Atmospheric Vignette Overlay (Ensures Text Pops with Pristine Contrast) -->
            <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/35 to-black/45 z-10"></div>

            <!-- Glassmorphic Slider Navigation: Left Arrow -->
            <button type="button" id="hero-prev" 
                    class="absolute left-4 sm:left-7 lg:left-9 top-1/2 -translate-y-1/2 z-30 w-11 h-11 sm:w-12 sm:h-12 rounded-full border border-white/20 bg-black/25 hover:bg-black/55 backdrop-blur-md flex items-center justify-center text-white/80 hover:text-white transition-all duration-300 shadow-xl cursor-pointer"
                    aria-label="Previous Slide">
                <svg class="w-4 h-4 sm:w-4.5 sm:h-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M15 19l-7-7 7-7"/>
                </svg>
            </button>

            <!-- Glassmorphic Slider Navigation: Right Arrow -->
            <button type="button" id="hero-next" 
                    class="absolute right-4 sm:right-7 lg:right-9 top-1/2 -translate-y-1/2 z-30 w-11 h-11 sm:w-12 sm:h-12 rounded-full border border-white/20 bg-black/25 hover:bg-black/55 backdrop-blur-md flex items-center justify-center text-white/80 hover:text-white transition-all duration-300 shadow-xl cursor-pointer"
                    aria-label="Next Slide">
                <svg class="w-4 h-4 sm:w-4.5 sm:h-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M9 5l7 7-7 7"/>
                </svg>
            </button>

            <!-- Centered Majestic Headline & Controls -->
            <div class="relative z-20 px-4 sm:px-10 py-16 max-w-4xl mx-auto text-white flex flex-col items-center justify-center">
                
                <!-- Main Grand Serif Headline -->
                <h1 class="font-serif-luxury text-3xl sm:text-5xl md:text-6xl lg:text-[4.6rem] xl:text-[5.2rem] font-bold tracking-[0.03em] text-white uppercase leading-[1.08] drop-shadow-lg">
                    WHERE BEAUTY MEETS<br>
                    TIMELESS LUXURY!
                </h1>

                <!-- Subtitle -->
                <p class="mt-4 sm:mt-5 text-sm sm:text-base md:text-lg lg:text-xl text-stone-200 font-light tracking-wide max-w-xl mx-auto drop-shadow-md">
                    Experience soothing luxury with world-class beauty facilities.
                </p>

                <!-- Action Outlined Button -->
                <div class="mt-7 sm:mt-8 flex flex-col items-center gap-3.5">
                    <a href="#spa-rituals" 
                       class="inline-flex items-center gap-2.5 px-7 sm:px-8 py-3 rounded-md border border-white/80 text-white font-medium text-xs tracking-[0.2em] uppercase hover:bg-white hover:text-stone-900 transition-all duration-300 backdrop-blur-sm bg-black/20 shadow-lg group">
                        <!-- Floral Emblem SVG -->
                        <svg class="w-4 h-4 text-white group-hover:text-stone-900 transition-colors" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M12 2C12 2 13 6 16 8C19 10 22 10 22 10C22 10 19 14 16 16C13 18 12 22 12 22C12 22 11 18 8 16C5 14 2 10 2 10C2 10 5 10 8 8C11 6 12 2 12 2Z"/>
                        </svg>
                        <span>DISCOVER TREATMENTS</span>
                    </a>

                    <!-- Sub-badge: BEAUTY STUDIO -->
                    <div class="inline-flex items-center gap-2 text-white/90 text-[11px] sm:text-xs font-semibold tracking-[0.25em] uppercase mt-1">
                        <!-- Cog / Flower Icon -->
                        <svg class="w-3.5 h-3.5 text-white/80" fill="currentColor" viewBox="0 0 24 24">
                            <circle cx="12" cy="12" r="3"/>
                            <path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"/>
                        </svg>
                        <span>BEAUTY STUDIO</span>
                    </div>
                </div>

            </div>

            <!-- Slide Indicators (Dots) -->
            <div class="absolute bottom-5 left-1/2 -translate-x-1/2 z-30 flex items-center gap-2">
                <button type="button" class="hero-dot w-2.5 h-2.5 rounded-full bg-white transition-all duration-300" data-index="0" aria-label="Slide 1"></button>
                <button type="button" class="hero-dot w-2.5 h-2.5 rounded-full bg-white/40 hover:bg-white/80 transition-all duration-300" data-index="1" aria-label="Slide 2"></button>
                <button type="button" class="hero-dot w-2.5 h-2.5 rounded-full bg-white/40 hover:bg-white/80 transition-all duration-300" data-index="2" aria-label="Slide 3"></button>
            </div>

        </section>
    </div>

    <!-- QUICK CONCIERGE BOOKING FILTER STRIP -->
    <section class="max-w-[1520px] mx-auto px-4 sm:px-6 lg:px-8 mb-16">
        <div class="bg-white rounded-3xl p-5 sm:p-6 shadow-xl border border-stone-100 -mt-6 sm:-mt-10 relative z-30">
            <form action="#booking-engine" method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 items-end">
                <div>
                    <label class="block text-[11px] font-bold uppercase tracking-wider text-stone-500 mb-1.5">Select Ritual</label>
                    <select class="w-full bg-[#FAF7F2] border border-stone-200 rounded-xl px-4 py-3 text-xs text-stone-800 font-medium focus:outline-none focus:border-[#8E2B4B]">
                        <option>All Signature Rituals</option>
                        @foreach($allTreatments as $t)
                            <option value="{{ $t->id }}">{{ $t->name }} ({{ $t->duration_minutes }}m) — ৳{{ number_format($t->price) }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-[11px] font-bold uppercase tracking-wider text-stone-500 mb-1.5">Preferred Date</label>
                    <input type="date" min="{{ date('Y-m-d') }}" value="{{ date('Y-m-d', strtotime('+1 day')) }}" 
                           class="w-full bg-[#FAF7F2] border border-stone-200 rounded-xl px-4 py-2.5 text-xs text-stone-800 font-medium focus:outline-none focus:border-[#8E2B4B]">
                </div>

                <div>
                    <label class="block text-[11px] font-bold uppercase tracking-wider text-stone-500 mb-1.5">Guests / Suite</label>
                    <select class="w-full bg-[#FAF7F2] border border-stone-200 rounded-xl px-4 py-3 text-xs text-stone-800 font-medium focus:outline-none focus:border-[#8E2B4B]">
                        <option>1 Guest (Individual Suite)</option>
                        <option>2 Guests (Couples Candlelit Suite)</option>
                        <option>3+ Guests (VIP Private Sanctuary)</option>
                    </select>
                </div>

                <div>
                    <a href="#booking-engine" 
                       class="w-full inline-flex items-center justify-center gap-2 py-3.5 rounded-xl bg-[#8E2B4B] hover:bg-[#78233E] text-white font-bold text-xs uppercase tracking-wider transition-all shadow-md hover:shadow-lg">
                        <span>Check Availability</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                    </a>
                </div>
            </form>
        </div>
    </section>

    <!-- SECTION 1: VELURA WELLNESS PILLARS -->
    <section class="py-16 bg-[#FAF7F2] border-b border-stone-200/60">
        <div class="max-w-[1520px] mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                
                <div class="p-7 rounded-3xl bg-white border border-stone-200/70 shadow-xs hover:shadow-md transition">
                    <div class="w-12 h-12 rounded-2xl bg-[#FAF0F3] text-[#8E2B4B] flex items-center justify-center mb-5">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                    </div>
                    <h3 class="font-serif-luxury text-xl font-bold text-stone-900 mb-2">Natural Geothermal Waters</h3>
                    <p class="text-xs sm:text-sm text-stone-600 leading-relaxed font-light">
                        Continuously replenished mineral lagoons saturated with bioactive volcanic silica, magnesium, and natural restorative salts.
                    </p>
                </div>

                <div class="p-7 rounded-3xl bg-white border border-stone-200/70 shadow-xs hover:shadow-md transition">
                    <div class="w-12 h-12 rounded-2xl bg-[#FAF0F3] text-[#8E2B4B] flex items-center justify-center mb-5">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/></svg>
                    </div>
                    <h3 class="font-serif-luxury text-xl font-bold text-stone-900 mb-2">Organic Cold-Pressed Botanicals</h3>
                    <p class="text-xs sm:text-sm text-stone-600 leading-relaxed font-light">
                        100% steam-distilled Bulgarian rose, French lavender, frankincense, and jojoba. Free from chemical preservatives.
                    </p>
                </div>

                <div class="p-7 rounded-3xl bg-white border border-stone-200/70 shadow-xs hover:shadow-md transition">
                    <div class="w-12 h-12 rounded-2xl bg-[#FAF0F3] text-[#8E2B4B] flex items-center justify-center mb-5">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    </div>
                    <h3 class="font-serif-luxury text-xl font-bold text-stone-900 mb-2">Master Licensed Specialists</h3>
                    <p class="text-xs sm:text-sm text-stone-600 leading-relaxed font-light">
                        Our therapists hold international certifications in Swedish relaxation, deep fascial release, and neuromuscular pressure therapy.
                    </p>
                </div>

                <div class="p-7 rounded-3xl bg-white border border-stone-200/70 shadow-xs hover:shadow-md transition">
                    <div class="w-12 h-12 rounded-2xl bg-[#FAF0F3] text-[#8E2B4B] flex items-center justify-center mb-5">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                    </div>
                    <h3 class="font-serif-luxury text-xl font-bold text-stone-900 mb-2">Private Acoustic Candlelit Suites</h3>
                    <p class="text-xs sm:text-sm text-stone-600 leading-relaxed font-light">
                        Acoustically insulated treatment suites where phone notifications vanish, allowing true deep parasympathetic nervous recovery.
                    </p>
                </div>

            </div>
        </div>
    </section>

    <!-- SECTION 2: THE 6 SACRED THERMAL WATERS -->
    <section id="thermal-pools" class="py-24 bg-white border-b border-stone-200/60">
        <div class="max-w-[1520px] mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="text-center max-w-3xl mx-auto mb-16">
                <span class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full text-xs font-bold uppercase tracking-widest bg-[#FAF0F3] text-[#8E2B4B] border border-[#F3D5DE] mb-3">
                    Hydrothermal Bath Circuit
                </span>
                <h2 class="font-serif-luxury text-3xl sm:text-5xl font-bold text-stone-900">
                    The 6 Sacred Thermal Waters
                </h2>
                <p class="text-stone-600 text-sm sm:text-base mt-3 font-light leading-relaxed">
                    Designed along traditional Roman and Nordic thermal bathing circuits. Move progressively from warm mineral waters to cold contrast plunges to awaken vascular elasticity.
                </p>
            </div>

            <!-- Pools Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($pools as $pool)
                    <div class="bg-[#FAF7F2] rounded-3xl overflow-hidden border border-stone-200/80 shadow-xs hover:shadow-xl transition-all duration-300 flex flex-col justify-between group">
                        
                        <div>
                            <!-- Photo Container with Crisp Luxury Image -->
                            <div class="relative h-64 overflow-hidden">
                                <img src="{{ asset($pool->image_url) }}" alt="{{ $pool->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                                <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent"></div>
                                
                                <!-- Stage Badge -->
                                <div class="absolute top-4 left-4 px-3 py-1 rounded-full bg-white/95 backdrop-blur-md text-[#8E2B4B] text-xs font-bold tracking-wider uppercase shadow-sm">
                                    Stage 0{{ $pool->step_order }}
                                </div>

                                <!-- Temperature Badge -->
                                <div class="absolute bottom-4 right-4 px-3 py-1 rounded-xl bg-[#8E2B4B] text-white text-xs font-bold shadow-md">
                                    {{ $pool->temp_c }}°C / {{ $pool->temp_f }}°F
                                </div>
                            </div>

                            <!-- Content -->
                            <div class="p-6 sm:p-7">
                                <span class="text-[11px] font-bold text-[#8E2B4B] uppercase tracking-wider block mb-1">
                                    {{ $pool->water_type }}
                                </span>
                                
                                <h3 class="font-serif-luxury text-2xl font-bold text-stone-900 mb-2 group-hover:text-[#8E2B4B] transition">
                                    {{ $pool->name }}
                                </h3>

                                <p class="text-xs text-stone-500 italic mb-3">
                                    {{ $pool->roman_title }}
                                </p>

                                <p class="text-xs sm:text-sm text-stone-600 leading-relaxed font-light mb-4">
                                    {{ $pool->description }}
                                </p>

                                <!-- Benefits List -->
                                @if(!empty($pool->benefits))
                                    <div class="pt-4 border-t border-stone-200/60 space-y-1.5">
                                        @foreach(array_slice($pool->benefits, 0, 2) as $b)
                                            <div class="flex items-center gap-2 text-xs text-stone-700 font-medium">
                                                <svg class="w-4 h-4 text-[#8E2B4B] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                                <span>{{ $b }}</span>
                                            </div>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        </div>

                        <!-- Card Footer -->
                        <div class="p-6 sm:p-7 pt-0">
                            <div class="pt-4 border-t border-stone-200/60 flex items-center justify-between text-xs text-stone-500">
                                <span class="flex items-center gap-1.5 font-medium text-stone-700">
                                    <svg class="w-4 h-4 text-[#8E2B4B]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    Optimal Stay: {{ $pool->optimal_minutes }} Mins
                                </span>

                                <a href="#booking-engine" class="text-[#8E2B4B] hover:text-[#78233E] font-bold uppercase tracking-wider transition">
                                    Reserve &rarr;
                                </a>
                            </div>
                        </div>

                    </div>
                @endforeach
            </div>

        </div>
    </section>

    <!-- SECTION 3: SIGNATURE SPA RITUALS & MASSAGES -->
    <section id="spa-rituals" class="py-24 bg-[#FAF7F2] border-b border-stone-200/60">
        <div class="max-w-[1520px] mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="flex flex-col md:flex-row md:items-end justify-between mb-16 gap-6">
                <div>
                    <span class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full text-xs font-bold uppercase tracking-widest bg-[#FAF0F3] text-[#8E2B4B] border border-[#F3D5DE] mb-3">
                        Curated Treatment Menu
                    </span>
                    <h2 class="font-serif-luxury text-3xl sm:text-5xl font-bold text-stone-900">
                        Signature Spa Rituals
                    </h2>
                    <p class="text-stone-600 text-sm sm:text-base max-w-xl mt-3 font-light">
                        Indulge in our master-curated massage therapies, botanical facial radiance, and whole-body restorative treatments.
                    </p>
                </div>

                <a href="{{ route('vale.treatments') }}" 
                   class="inline-flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-[#8E2B4B] hover:text-[#78233E] transition">
                    <span>View Complete Menu ({{ $allTreatments->count() }})</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                </a>
            </div>

            <!-- Rituals Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($signatureTreatments as $treatment)
                    <div class="bg-white rounded-3xl overflow-hidden border border-stone-200/80 shadow-xs hover:shadow-xl transition-all duration-300 flex flex-col justify-between group">
                        
                        <div>
                            <!-- Image -->
                            <div class="relative h-60 overflow-hidden">
                                <img src="{{ asset($treatment->image_url) }}" alt="{{ $treatment->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                                <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent"></div>
                                
                                <div class="absolute top-4 left-4 px-3 py-1 rounded-full bg-white/95 backdrop-blur-md text-[#8E2B4B] text-xs font-bold tracking-wider uppercase shadow-sm">
                                    {{ $treatment->duration_minutes }} Minutes
                                </div>

                                <div class="absolute bottom-4 right-4 px-3.5 py-1.5 rounded-xl bg-[#8E2B4B] text-white text-xs font-bold shadow-md">
                                    ৳{{ number_format($treatment->price, 0) }}
                                </div>
                            </div>

                            <!-- Content -->
                            <div class="p-6 sm:p-7">
                                <span class="text-[11px] font-bold text-[#8E2B4B] uppercase tracking-wider block mb-1">
                                    {{ $treatment->category }}
                                </span>

                                <h3 class="font-serif-luxury text-2xl font-bold text-stone-900 mb-2 group-hover:text-[#8E2B4B] transition">
                                    {{ $treatment->name }}
                                </h3>

                                <p class="text-xs text-stone-500 italic mb-3">
                                    {{ $treatment->tagline }}
                                </p>

                                <p class="text-xs sm:text-sm text-stone-600 leading-relaxed font-light mb-4">
                                    {{ $treatment->description }}
                                </p>

                                <!-- Botanicals Tags -->
                                @if(!empty($treatment->botanical_pairings))
                                    <div class="flex flex-wrap gap-1.5 pt-3 border-t border-stone-100">
                                        @foreach($treatment->botanical_pairings as $bot)
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-[10px] bg-[#FAF0F3] text-[#8E2B4B] font-medium">
                                                {{ $bot }}
                                            </span>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        </div>

                        <!-- Card Footer -->
                        <div class="p-6 sm:p-7 pt-0">
                            <div class="pt-4 border-t border-stone-100 flex items-center justify-between">
                                <a href="#booking-engine" class="w-full text-center py-3 rounded-xl bg-[#8E2B4B] hover:bg-[#78233E] text-white text-xs font-bold uppercase tracking-wider transition shadow-sm">
                                    Book This Ritual &rarr;
                                </a>
                            </div>
                        </div>

                    </div>
                @endforeach
            </div>

        </div>
    </section>

    <!-- SECTION 4: SOMATIC DIAGNOSTIC TOOL -->
    <section class="py-24 bg-white border-b border-stone-200/60">
        <div class="max-w-[1520px] mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-[#FAF7F2] rounded-3xl p-8 sm:p-14 border border-stone-200/80 shadow-xl">
                
                <div class="max-w-3xl mb-12">
                    <span class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full text-xs font-bold uppercase tracking-widest bg-[#FAF0F3] text-[#8E2B4B] border border-[#F3D5DE] mb-3">
                        Personalized Consultation
                    </span>
                    <h2 class="font-serif-luxury text-3xl sm:text-5xl font-bold text-stone-900">
                        Customize Your Spa Journey
                    </h2>
                    <p class="text-stone-600 text-sm sm:text-base mt-3 font-light leading-relaxed">
                        Select your primary wellness intention and preferred thermal element to receive an individualized hydrotherapy sequence and botanical remedy.
                    </p>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 items-center">
                    
                    <!-- Diagnostic Selection Form -->
                    <div class="space-y-6">
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-stone-700 mb-2">1. Your Primary Focus</label>
                            <div class="grid grid-cols-2 sm:grid-cols-3 gap-2.5">
                                <button type="button" class="diag-stress px-4 py-3 rounded-xl border border-stone-200 bg-white hover:border-[#8E2B4B] text-xs font-semibold text-stone-700 transition active" data-val="fatigue">
                                    Physical Fatigue
                                </button>
                                <button type="button" class="diag-stress px-4 py-3 rounded-xl border border-stone-200 bg-white hover:border-[#8E2B4B] text-xs font-semibold text-stone-700 transition" data-val="sleep">
                                    Sleep Disruption
                                </button>
                                <button type="button" class="diag-stress px-4 py-3 rounded-xl border border-stone-200 bg-white hover:border-[#8E2B4B] text-xs font-semibold text-stone-700 transition" data-val="muscular">
                                    Muscular Tension
                                </button>
                                <button type="button" class="diag-stress px-4 py-3 rounded-xl border border-stone-200 bg-white hover:border-[#8E2B4B] text-xs font-semibold text-stone-700 transition" data-val="stress">
                                    Mental Stress
                                </button>
                                <button type="button" class="diag-stress px-4 py-3 rounded-xl border border-stone-200 bg-white hover:border-[#8E2B4B] text-xs font-semibold text-stone-700 transition" data-val="glow">
                                    Skin Radiance
                                </button>
                                <button type="button" class="diag-stress px-4 py-3 rounded-xl border border-stone-200 bg-white hover:border-[#8E2B4B] text-xs font-semibold text-stone-700 transition" data-val="detox">
                                    Lymphatic Detox
                                </button>
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-stone-700 mb-2">2. Preferred Thermal Element</label>
                            <div class="grid grid-cols-3 gap-2.5">
                                <button type="button" class="diag-element px-4 py-3 rounded-xl border border-[#8E2B4B] bg-[#FAF0F3] text-[#8E2B4B] text-xs font-semibold transition active" data-val="heat">
                                    Warm Mineral Heat
                                </button>
                                <button type="button" class="diag-element px-4 py-3 rounded-xl border border-stone-200 bg-white hover:border-[#8E2B4B] text-xs font-semibold text-stone-700 transition" data-val="contrast">
                                    Hot/Cold Contrast
                                </button>
                                <button type="button" class="diag-element px-4 py-3 rounded-xl border border-stone-200 bg-white hover:border-[#8E2B4B] text-xs font-semibold text-stone-700 transition" data-val="steam">
                                    Herbal Steam
                                </button>
                            </div>
                        </div>

                        <button type="button" id="diag-submit-btn" class="w-full py-4 rounded-xl bg-[#8E2B4B] hover:bg-[#78233E] text-white font-bold text-xs uppercase tracking-wider transition shadow-md">
                            Generate Personalized Prescription &rarr;
                        </button>
                    </div>

                    <!-- Prescribed Protocol Card Output -->
                    <div id="diag-result-card" class="bg-white rounded-2xl p-7 border border-stone-200/80 shadow-md">
                        <div class="flex items-center gap-2 text-xs font-bold text-[#8E2B4B] uppercase tracking-wider mb-2">
                            <span class="w-2 h-2 rounded-full bg-[#8E2B4B]"></span>
                            <span>Prescribed Sanctuary Protocol</span>
                        </div>
                        <h4 id="diag-treatment-name" class="font-serif-luxury text-2xl font-bold text-stone-900 mb-1">
                            Deep Tissue Hot Stone &amp; Lavender Immersion
                        </h4>
                        <p id="diag-rationale" class="text-xs text-stone-600 leading-relaxed font-light mb-6">
                            Tailored for profound musculoskeletal decompression and cellular relaxation. Calibrates autonomic tone through basalt heat transmission.
                        </p>

                        <div class="space-y-3 border-t border-stone-100 pt-4 text-xs">
                            <div class="flex justify-between py-1">
                                <span class="text-stone-500">Thermal Preparation:</span>
                                <span id="diag-prep" class="font-semibold text-stone-800">Silica Geothermal Lagoon (38°C)</span>
                            </div>
                            <div class="flex justify-between py-1">
                                <span class="text-stone-500">Duration &amp; Investment:</span>
                                <span id="diag-duration-price" class="font-semibold text-stone-800">90 Mins • ৳5,800</span>
                            </div>
                            <div class="flex justify-between py-1">
                                <span class="text-stone-500">Herbal Infusion:</span>
                                <span id="diag-tea" class="font-semibold text-stone-800">Wild Chamomile &amp; Linden Flower</span>
                            </div>
                        </div>

                        <div class="mt-6">
                            <a href="#booking-engine" class="block w-full text-center py-3 rounded-xl bg-[#FAF0F3] hover:bg-[#8E2B4B] text-[#8E2B4B] hover:text-white font-bold text-xs uppercase tracking-wider transition">
                                Reserve This Prescribed Sequence
                            </a>
                        </div>
                    </div>

                </div>

            </div>
        </div>
    </section>

    <!-- SECTION 5: MASTER THERAPISTS & SPECIALISTS -->
    <section class="py-24 bg-[#FAF7F2] border-b border-stone-200/60">
        <div class="max-w-[1520px] mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="text-center max-w-3xl mx-auto mb-16">
                <span class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full text-xs font-bold uppercase tracking-widest bg-[#FAF0F3] text-[#8E2B4B] border border-[#F3D5DE] mb-3">
                    Licensed Specialists
                </span>
                <h2 class="font-serif-luxury text-3xl sm:text-5xl font-bold text-stone-900">
                    Master Beauty Therapists
                </h2>
                <p class="text-stone-600 text-sm sm:text-base mt-3 font-light leading-relaxed">
                    Internationally trained practitioners dedicated to holistic somatic relaxation and restorative skincare.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Specialist 1 -->
                <div class="bg-white rounded-3xl overflow-hidden border border-stone-200/80 shadow-xs hover:shadow-xl transition-all duration-300 group">
                    <div class="relative h-72 overflow-hidden">
                        <img src="{{ asset('images/therapists/sumi-rahman.jpg') }}" alt="Dr. Astrid Lindholm" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent"></div>
                        <div class="absolute bottom-4 left-4 text-white">
                            <h3 class="font-serif-luxury text-xl font-bold">Dr. Astrid Lindholm, MD</h3>
                            <p class="text-xs text-stone-300">Director of Longevity Medicine</p>
                        </div>
                    </div>
                    <div class="p-6">
                        <p class="text-xs text-stone-600 font-light leading-relaxed mb-4">
                            Former clinical researcher at the Karolinska Institute. Specializes in hydrothermal medicine and bio-thermal circulation.
                        </p>
                        <div class="flex items-center justify-between text-xs text-stone-500 pt-3 border-t border-stone-100">
                            <span>18 Years Experience</span>
                            <span class="font-bold text-[#8E2B4B]">★ 5.0 (164 Reviews)</span>
                        </div>
                    </div>
                </div>

                <!-- Specialist 2 -->
                <div class="bg-white rounded-3xl overflow-hidden border border-stone-200/80 shadow-xs hover:shadow-xl transition-all duration-300 group">
                    <div class="relative h-72 overflow-hidden">
                        <img src="{{ asset('images/therapists/sabrina-khan.jpg') }}" alt="Dr. Soren Kjellberg" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent"></div>
                        <div class="absolute bottom-4 left-4 text-white">
                            <h3 class="font-serif-luxury text-xl font-bold">Dr. Soren Kjellberg, PhD</h3>
                            <p class="text-xs text-stone-300">Neurobiologist &amp; Cryo Specialist</p>
                        </div>
                    </div>
                    <div class="p-6">
                        <p class="text-xs text-stone-600 font-light leading-relaxed mb-4">
                            Expert in whole-body contrast recovery, vagus nerve pacing, and circadian sleep optimization.
                        </p>
                        <div class="flex items-center justify-between text-xs text-stone-500 pt-3 border-t border-stone-100">
                            <span>15 Years Experience</span>
                            <span class="font-bold text-[#8E2B4B]">★ 4.9 (148 Reviews)</span>
                        </div>
                    </div>
                </div>

                <!-- Specialist 3 -->
                <div class="bg-white rounded-3xl overflow-hidden border border-stone-200/80 shadow-xs hover:shadow-xl transition-all duration-300 group">
                    <div class="relative h-72 overflow-hidden">
                        <img src="{{ asset('images/therapists/nusrat-jahan.jpg') }}" alt="Freja Nygård" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent"></div>
                        <div class="absolute bottom-4 left-4 text-white">
                            <h3 class="font-serif-luxury text-xl font-bold">Freja Nygård</h3>
                            <p class="text-xs text-stone-300">Master of Fascial Alignment</p>
                        </div>
                    </div>
                    <div class="p-6">
                        <p class="text-xs text-stone-600 font-light leading-relaxed mb-4">
                            Trained in Copenhagen in kinetic myofascial release, pranayama breathing, and volcanic stone therapy.
                        </p>
                        <div class="flex items-center justify-between text-xs text-stone-500 pt-3 border-t border-stone-100">
                            <span>12 Years Experience</span>
                            <span class="font-bold text-[#8E2B4B]">★ 5.0 (192 Reviews)</span>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </section>

    <!-- SECTION 6: LIVE RESERVATION & BOOKING ENGINE -->
    <section id="booking-engine" class="py-24 bg-white">
        <div class="max-w-[1520px] mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="bg-[#FAF7F2] rounded-3xl p-8 sm:p-14 border border-stone-200/80 shadow-2xl">
                <div class="text-center max-w-3xl mx-auto mb-14">
                    <span class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full text-xs font-bold uppercase tracking-widest bg-[#FAF0F3] text-[#8E2B4B] border border-[#F3D5DE] mb-3">
                        Live Appointment Scheduling
                    </span>
                    <h2 class="font-serif-luxury text-3xl sm:text-5xl font-bold text-stone-900">
                        Reserve Your Sanctuary Session
                    </h2>
                    <p class="text-stone-600 text-sm sm:text-base mt-3 font-light leading-relaxed">
                        Instant booking with real-time pass generation. No advance payment required online.
                    </p>
                </div>

                <form action="{{ route('vale.reserve') }}" method="POST" class="max-w-4xl mx-auto space-y-6">
                    @csrf

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-stone-700 mb-2">Guest Full Name *</label>
                            <input type="text" name="guest_name" required placeholder="e.g. Tanvir Ahmad" 
                                   class="w-full bg-white border border-stone-200 rounded-xl px-4 py-3 text-xs text-stone-900 focus:outline-none focus:border-[#8E2B4B]">
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-stone-700 mb-2">Phone Number *</label>
                            <input type="tel" name="guest_phone" required placeholder="01711223344" 
                                   class="w-full bg-white border border-stone-200 rounded-xl px-4 py-3 text-xs text-stone-900 focus:outline-none focus:border-[#8E2B4B]">
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-stone-700 mb-2">Email Address</label>
                            <input type="email" name="guest_email" placeholder="guest@example.com" 
                                   class="w-full bg-white border border-stone-200 rounded-xl px-4 py-3 text-xs text-stone-900 focus:outline-none focus:border-[#8E2B4B]">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-stone-700 mb-2">Select Ritual / Treatment *</label>
                            <select name="treatment_id" required 
                                    class="w-full bg-white border border-stone-200 rounded-xl px-4 py-3 text-xs text-stone-900 focus:outline-none focus:border-[#8E2B4B]">
                                @foreach($allTreatments as $tr)
                                    <option value="{{ $tr->id }}">{{ $tr->name }} ({{ $tr->duration_minutes }}m) — ৳{{ number_format($tr->price) }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-stone-700 mb-2">Preferred Therapist</label>
                            <select name="healer_id" 
                                    class="w-full bg-white border border-stone-200 rounded-xl px-4 py-3 text-xs text-stone-900 focus:outline-none focus:border-[#8E2B4B]">
                                <option value="">Any Available Specialist</option>
                                <option value="1">Dr. Astrid Lindholm, MD (Director)</option>
                                <option value="2">Dr. Soren Kjellberg, PhD (Neurobiology)</option>
                                <option value="3">Freja Nygård (Master Therapist)</option>
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-stone-700 mb-2">Preferred Date *</label>
                            <input type="date" name="booking_date" required min="{{ date('Y-m-d') }}" value="{{ date('Y-m-d', strtotime('+1 day')) }}" 
                                   class="w-full bg-white border border-stone-200 rounded-xl px-4 py-3 text-xs text-stone-900 focus:outline-none focus:border-[#8E2B4B]">
                        </div>

                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-stone-700 mb-2">Preferred Time Slot *</label>
                            <select name="time_slot" required 
                                    class="w-full bg-white border border-stone-200 rounded-xl px-4 py-3 text-xs text-stone-900 focus:outline-none focus:border-[#8E2B4B]">
                                <option>10:00 AM</option>
                                <option>11:30 AM</option>
                                <option>02:00 PM</option>
                                <option>04:00 PM</option>
                                <option>06:00 PM</option>
                                <option>07:30 PM</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-stone-700 mb-2">Special Requests / Notes</label>
                        <textarea name="special_notes" rows="2" placeholder="e.g. Please arrange couples candlelit suite and light lavender aromatherapy." 
                                  class="w-full bg-white border border-stone-200 rounded-xl px-4 py-3 text-xs text-stone-900 focus:outline-none focus:border-[#8E2B4B]"></textarea>
                    </div>

                    <div class="pt-4">
                        <button type="submit" 
                                class="w-full py-4 rounded-xl bg-[#8E2B4B] hover:bg-[#78233E] text-white font-bold text-xs uppercase tracking-wider transition shadow-lg hover:shadow-xl">
                            Confirm Appointment &amp; Generate Digital Sanctuary Pass &rarr;
                        </button>
                    </div>
                </form>

            </div>

        </div>
    </section>

@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Hero Slider Automation & Navigation
        var slides = document.querySelectorAll('.hero-slide');
        var dots = document.querySelectorAll('.hero-dot');
        var prevBtn = document.getElementById('hero-prev');
        var nextBtn = document.getElementById('hero-next');
        var currentIndex = 0;
        var totalSlides = slides.length;
        var slideInterval = null;

        function showSlide(index) {
            if (index < 0) index = totalSlides - 1;
            if (index >= totalSlides) index = 0;
            currentIndex = index;

            slides.forEach(function(slide, i) {
                if (i === currentIndex) {
                    slide.classList.remove('opacity-0', 'pointer-events-none');
                    slide.classList.add('opacity-100');
                } else {
                    slide.classList.remove('opacity-100');
                    slide.classList.add('opacity-0', 'pointer-events-none');
                }
            });

            dots.forEach(function(dot, i) {
                if (i === currentIndex) {
                    dot.classList.remove('bg-white/40');
                    dot.classList.add('bg-white');
                } else {
                    dot.classList.remove('bg-white');
                    dot.classList.add('bg-white/40');
                }
            });
        }

        function nextSlide() {
            showSlide(currentIndex + 1);
        }

        function prevSlide() {
            showSlide(currentIndex - 1);
        }

        if (nextBtn) {
            nextBtn.addEventListener('click', function() {
                nextSlide();
                resetTimer();
            });
        }

        if (prevBtn) {
            prevBtn.addEventListener('click', function() {
                prevSlide();
                resetTimer();
            });
        }

        dots.forEach(function(dot) {
            dot.addEventListener('click', function() {
                var idx = parseInt(this.getAttribute('data-index'));
                showSlide(idx);
                resetTimer();
            });
        });

        function startTimer() {
            slideInterval = setInterval(nextSlide, 6000);
        }

        function resetTimer() {
            if (slideInterval) clearInterval(slideInterval);
            startTimer();
        }

        startTimer();

        // Somatic Diagnostic Tool Buttons
        var selectedStress = 'fatigue';
        var selectedElement = 'heat';

        document.querySelectorAll('.diag-stress').forEach(function(btn) {
            btn.addEventListener('click', function() {
                document.querySelectorAll('.diag-stress').forEach(function(b) {
                    b.classList.remove('border-[#8E2B4B]', 'bg-[#FAF0F3]', 'text-[#8E2B4B]');
                    b.classList.add('border-stone-200', 'bg-white', 'text-stone-700');
                });
                this.classList.remove('border-stone-200', 'bg-white', 'text-stone-700');
                this.classList.add('border-[#8E2B4B]', 'bg-[#FAF0F3]', 'text-[#8E2B4B]');
                selectedStress = this.getAttribute('data-val');
            });
        });

        document.querySelectorAll('.diag-element').forEach(function(btn) {
            btn.addEventListener('click', function() {
                document.querySelectorAll('.diag-element').forEach(function(b) {
                    b.classList.remove('border-[#8E2B4B]', 'bg-[#FAF0F3]', 'text-[#8E2B4B]');
                    b.classList.add('border-stone-200', 'bg-white', 'text-stone-700');
                });
                this.classList.remove('border-stone-200', 'bg-white', 'text-stone-700');
                this.classList.add('border-[#8E2B4B]', 'bg-[#FAF0F3]', 'text-[#8E2B4B]');
                selectedElement = this.getAttribute('data-val');
            });
        });

        var diagSubmit = document.getElementById('diag-submit-btn');
        if (diagSubmit) {
            diagSubmit.addEventListener('click', function() {
                fetch('{{ route("vale.diagnose") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({ stress: selectedStress, element: selectedElement })
                })
                .then(function(res) { return res.json(); })
                .then(function(data) {
                    if (data.success) {
                        document.getElementById('diag-treatment-name').textContent = data.treatment.name;
                        document.getElementById('diag-rationale').textContent = data.rationale;
                        document.getElementById('diag-prep').textContent = data.thermal_prep.name + ' (' + data.thermal_prep.temp_c + '°C)';
                        document.getElementById('diag-duration-price').textContent = data.treatment.duration_minutes + ' Mins • ৳' + Number(data.treatment.price).toLocaleString();
                        document.getElementById('diag-tea').textContent = data.herbal_tea;
                    }
                })
                .catch(function(err) { console.error('Diagnostic error:', err); });
            });
        }
    });
</script>
@endpush
