<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'AURELIA — Thermal Baths & Botanical Sanctuary')</title>
    <meta name="description" content="@yield('meta_description', 'Aurelia is a tranquil subterranean thermal sanctuary featuring 6 mineral water circuits, Finnish cedar saunas, cold plunge contrast therapy, and bespoke restorative rituals.')">

    <!-- Favicon: Forest Obsidian & Champagne Gold Botanical Emblem -->
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><circle cx='50' cy='50' r='48' fill='%23141A16'/><path d='M50 20 L55 38 L73 38 L59 49 L64 67 L50 56 L36 67 L41 49 L27 38 L45 38 Z' fill='%23D4B483'/></svg>">

    <!-- Google Fonts: Cormorant Garamond, Playfair Display & Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,500;0,600;1,400;1,500&family=Playfair+Display:ital,wght@0,400;0,500;0,600;0,700;1,400&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        [x-cloak] { display: none !important; }
        .font-serif-luxury { font-family: 'Playfair Display', 'Cormorant Garamond', Georgia, serif; }
        .font-sans-ui { font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif; }
    </style>
</head>
<body class="bg-[#F4EEE4] text-[#242A25] font-sans-ui antialiased selection:bg-[#1E352B] selection:text-[#F5EFE6]">

    @php
        $isHomeRoute = request()->routeIs('home');
    @endphp

    <!-- Main Luxury Header: Transparent Botanical Overlay on Hero -> Deep Forest-Obsidian Glass on Scroll -->
    <header id="main-header"
            data-transparent="{{ $isHomeRoute ? 'true' : 'false' }}"
            class="{{ $isHomeRoute ? 'fixed top-0 left-0 right-0 bg-gradient-to-b from-[#101612]/80 via-[#101612]/35 to-transparent border-b border-transparent' : 'sticky top-0 bg-[#141A16]/95 backdrop-blur-xl border-b border-[#C9A66B]/25 shadow-[0_10px_35px_rgba(12,17,14,0.22)]' }} z-50 transition-all duration-500">
        <!-- Subtle Brushed Gold Top Accent Line -->
        <div id="header-gold-line" class="h-[2px] w-full bg-gradient-to-r from-transparent via-[#CFA96E]/75 to-transparent {{ $isHomeRoute ? 'opacity-65' : 'opacity-100' }} transition-opacity duration-500"></div>

        <div class="max-w-[1520px] mx-auto px-4 sm:px-6 lg:px-10">
            <div class="flex items-center justify-between h-20">
                
                <!-- Brand Identity: Bespoke Botanical Arch & Lotus Monogram + AURELIA -->
                <a href="{{ route('home') }}" class="flex items-center gap-2.5 sm:gap-3 group py-1 shrink-0 whitespace-nowrap">
                    <span class="w-8 h-8 sm:w-9 sm:h-9 rounded-full border border-[#CFA96E]/45 bg-[#141A16]/60 flex items-center justify-center group-hover:border-[#E6CB9A] transition-colors shrink-0">
                        <svg class="w-4.5 h-4.5 sm:w-5 sm:h-5 text-[#E6CB9A]" viewBox="0 0 32 32" fill="none" stroke="currentColor" stroke-width="1.35" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M6 25V15a10 10 0 0120 0v10"/>
                            <path d="M16 10c2.2 3.2 2.2 6.8 0 10-2.2-3.2-2.2-6.8 0-10z"/>
                            <path d="M16 20c-2.6-1.8-4.5-4.3-4.6-6.8 2.2.7 3.8 2.2 4.6 4.1"/>
                            <path d="M16 20c2.6-1.8 4.5-4.3 4.6-6.8-2.2.7-3.8 2.2-4.6 4.1"/>
                            <path d="M10 25h12"/>
                        </svg>
                    </span>
                    <div class="flex flex-col">
                        <div class="flex items-center gap-1.5">
                            <span class="font-serif-luxury text-xl sm:text-[1.7rem] font-semibold tracking-[0.13em] sm:tracking-[0.16em] text-[#E6CB9A] uppercase leading-none group-hover:text-[#F5E4C3] transition">
                                AURELIA
                            </span>
                            <span class="text-[#CFA96E] text-xs font-serif group-hover:scale-125 transition-transform">&diams;</span>
                        </div>
                        <span class="text-[8.5px] sm:text-[10px] uppercase tracking-[0.22em] sm:tracking-[0.26em] text-[#9EABA2] font-medium mt-1 leading-none group-hover:text-[#D5C9B6] transition">
                            Day Spa &bull; Sanctuary
                        </span>
                    </div>
                </a>

                <!-- Desktop Navigation Menu -->
                <nav class="hidden lg:flex items-center gap-5 xl:gap-7 text-[13px] font-medium text-[#EAE4D8] whitespace-nowrap">
                    
                    <!-- Home -->
                    <a href="{{ route('home') }}" class="relative py-2 transition {{ request()->routeIs('home') ? 'text-[#E6CB9A] font-semibold' : 'text-[#EAE4D8] hover:text-[#E6CB9A]' }}">
                        Home
                        @if(request()->routeIs('home'))
                            <span class="absolute bottom-0 left-0 right-0 h-[1.5px] bg-gradient-to-r from-transparent via-[#CFA96E] to-transparent"></span>
                        @endif
                    </a>

                    <!-- SPA TREATMENTS MEGA DROPDOWN -->
                    <div class="relative group py-2">
                        <a href="{{ route('services.index') }}" class="inline-flex items-center gap-1.5 transition {{ request()->routeIs('services.*') ? 'text-[#E6CB9A] font-semibold' : 'text-[#EAE4D8] hover:text-[#E6CB9A] group-hover:text-[#E6CB9A]' }}">
                            <span>Treatments</span>
                            <svg class="w-3.5 h-3.5 text-[#9EABA2] group-hover:text-[#E6CB9A] group-hover:rotate-180 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </a>
                        
                        <!-- Rich Visual Mega Dropdown Panel -->
                        <div class="absolute top-full -left-24 hidden group-hover:block w-[680px] pt-3 z-50 whitespace-normal">
                            <div class="bg-[#FCF9F3] rounded-3xl shadow-[0_24px_65px_rgba(12,18,14,0.28)] border border-[#DFD2BC] p-6">
                                <div class="flex items-center justify-between pb-3.5 border-b border-[#EAE0D0] mb-4">
                                    <span class="text-[11px] uppercase tracking-widest text-[#8E6A34] font-semibold">
                                        Signature Day Spa Menu
                                    </span>
                                    <a href="{{ route('services.index') }}" class="text-[11px] font-semibold text-[#1E352B] hover:text-[#8E6A34] transition uppercase tracking-wider flex items-center gap-1">
                                        <span>View All Treatments</span>
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                                    </a>
                                </div>

                                <!-- 4 Visual Treatment Categories (Wired to Real DB Category Slugs) -->
                                <div class="grid grid-cols-2 gap-4">
                                    <!-- Card 1: Massages & Bodywork -->
                                    <a href="{{ route('services.index', ['category' => 'holistic-bodywork']) }}" class="group/item flex gap-3.5 p-3 rounded-2xl bg-[#F4EEE4]/80 hover:bg-white border border-[#E4D8C5] hover:border-[#C9A66B] transition shadow-xs">
                                        <div class="w-16 h-16 rounded-xl overflow-hidden shrink-0 bg-stone-200">
                                            <img src="{{ asset('images/services/spa.jpg') }}" alt="Massages &amp; Bodywork" class="w-full h-full object-cover group-hover/item:scale-110 transition-transform duration-500">
                                        </div>
                                        <div class="space-y-1 min-w-0">
                                            <h5 class="font-semibold text-[#18231D] font-serif-luxury text-base group-hover/item:text-[#8E6A34] transition-colors truncate">Massages &amp; Bodywork</h5>
                                            <p class="text-[11px] text-[#535A54] leading-snug line-clamp-2 font-light">Aromatherapy, volcanic hot stones, Swedish &amp; deep tissue tension release.</p>
                                            <span class="text-[10px] font-mono text-[#1E352B] font-semibold block pt-0.5">From ৳ 4,200</span>
                                        </div>
                                    </a>

                                    <!-- Card 2: 24K Gold & Facials -->
                                    <a href="{{ route('services.index', ['category' => 'cellular-facials']) }}" class="group/item flex gap-3.5 p-3 rounded-2xl bg-[#F4EEE4]/80 hover:bg-white border border-[#E4D8C5] hover:border-[#C9A66B] transition shadow-xs">
                                        <div class="w-16 h-16 rounded-xl overflow-hidden shrink-0 bg-stone-200">
                                            <img src="{{ asset('images/services/facial.jpg') }}" alt="24K Gold &amp; Facials" class="w-full h-full object-cover group-hover/item:scale-110 transition-transform duration-500">
                                        </div>
                                        <div class="space-y-1 min-w-0">
                                            <h5 class="font-semibold text-[#18231D] font-serif-luxury text-base group-hover/item:text-[#8E6A34] transition-colors truncate">24K Gold &amp; Facials</h5>
                                            <p class="text-[11px] text-[#535A54] leading-snug line-clamp-2 font-light">Cellular hydra-radiance, anti-aging lifting &amp; organic botanical glow.</p>
                                            <span class="text-[10px] font-mono text-[#1E352B] font-semibold block pt-0.5">From ৳ 4,500</span>
                                        </div>
                                    </a>

                                    <!-- Card 3: Hydrotherapy & Baths -->
                                    <a href="{{ route('services.index', ['category' => 'thermal-waters']) }}" class="group/item flex gap-3.5 p-3 rounded-2xl bg-[#F4EEE4]/80 hover:bg-white border border-[#E4D8C5] hover:border-[#C9A66B] transition shadow-xs">
                                        <div class="w-16 h-16 rounded-xl overflow-hidden shrink-0 bg-stone-200">
                                            <img src="{{ asset('images/resource/insta2.jpg') }}" alt="Thermal Baths &amp; Hydrotherapy" class="w-full h-full object-cover group-hover/item:scale-110 transition-transform duration-500">
                                        </div>
                                        <div class="space-y-1 min-w-0">
                                            <h5 class="font-semibold text-[#18231D] font-serif-luxury text-base group-hover/item:text-[#8E6A34] transition-colors truncate">Thermal Baths &amp; Soaks</h5>
                                            <p class="text-[11px] text-[#535A54] leading-snug line-clamp-2 font-light">6-pool mineral thermal circuit, Dead Sea salt float &amp; rose petal baths.</p>
                                            <span class="text-[10px] font-mono text-[#1E352B] font-semibold block pt-0.5">From ৳ 3,800</span>
                                        </div>
                                    </a>

                                    <!-- Card 4: Cedar Sauna & Contrast -->
                                    <a href="{{ route('services.index', ['category' => 'contrast-biohacking']) }}" class="group/item flex gap-3.5 p-3 rounded-2xl bg-[#F4EEE4]/80 hover:bg-white border border-[#E4D8C5] hover:border-[#C9A66B] transition shadow-xs">
                                        <div class="w-16 h-16 rounded-xl overflow-hidden shrink-0 bg-stone-200">
                                            <img src="{{ asset('images/curated/spa-1.jpg') }}" alt="Cedar Sauna &amp; Contrast" class="w-full h-full object-cover group-hover/item:scale-110 transition-transform duration-500">
                                        </div>
                                        <div class="space-y-1 min-w-0">
                                            <h5 class="font-semibold text-[#18231D] font-serif-luxury text-base group-hover/item:text-[#8E6A34] transition-colors truncate">Cedar Sauna &amp; Contrast</h5>
                                            <p class="text-[11px] text-[#535A54] leading-snug line-clamp-2 font-light">85°C Finnish cedar heat, glacial cold plunge &amp; eucalyptus herbal steam.</p>
                                            <span class="text-[10px] font-mono text-[#1E352B] font-semibold block pt-0.5">From ৳ 2,800</span>
                                        </div>
                                    </a>
                                </div>

                                <!-- Dropdown Bottom Perk Bar -->
                                <div class="mt-4 pt-3.5 border-t border-[#EAE0D0] flex items-center justify-between text-xs text-[#6A6F6A]">
                                    <span class="flex items-center gap-1.5 text-[11px]">
                                        <span class="text-[#B48B4E]">✦</span> Complimentary rose water foot bath &amp; herbal elixir with every session
                                    </span>
                                    <a href="{{ route('booking.index') }}" class="text-[11px] font-semibold text-[#1E352B] hover:text-[#8E6A34] transition uppercase tracking-wider">
                                        Book Online &rarr;
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Thermal Circuit -->
                    <a href="{{ route('thermal-circuit') }}" class="relative py-2 transition {{ request()->routeIs('thermal-circuit') ? 'text-[#E6CB9A] font-semibold' : 'text-[#EAE4D8] hover:text-[#E6CB9A]' }}">
                        Thermal Circuit
                        @if(request()->routeIs('thermal-circuit'))
                            <span class="absolute bottom-0 left-0 right-0 h-[1.5px] bg-gradient-to-r from-transparent via-[#CFA96E] to-transparent"></span>
                        @endif
                    </a>

                    <!-- Contrast Lounge -->
                    <a href="{{ route('contrast-lounge') }}" class="relative py-2 transition {{ request()->routeIs('contrast-lounge') ? 'text-[#E6CB9A] font-semibold' : 'text-[#EAE4D8] hover:text-[#E6CB9A]' }}">
                        Contrast Lounge
                        @if(request()->routeIs('contrast-lounge'))
                            <span class="absolute bottom-0 left-0 right-0 h-[1.5px] bg-gradient-to-r from-transparent via-[#CFA96E] to-transparent"></span>
                        @endif
                    </a>

                    <!-- Packages -->
                    <a href="{{ route('packages') }}" class="relative py-2 transition {{ request()->routeIs('packages') ? 'text-[#E6CB9A] font-semibold' : 'text-[#EAE4D8] hover:text-[#E6CB9A]' }}">
                        Packages
                        @if(request()->routeIs('packages'))
                            <span class="absolute bottom-0 left-0 right-0 h-[1.5px] bg-gradient-to-r from-transparent via-[#CFA96E] to-transparent"></span>
                        @endif
                    </a>

                    <!-- Sanctuary Dropdown -->
                    <div class="relative group py-2">
                        <button type="button" class="inline-flex items-center gap-1 transition {{ request()->routeIs('about', 'specialists', 'gallery', 'gift-cards') ? 'text-[#E6CB9A] font-semibold' : 'text-[#EAE4D8] hover:text-[#E6CB9A] group-hover:text-[#E6CB9A]' }}">
                            <span>Sanctuary</span>
                            <svg class="w-3.5 h-3.5 text-[#9EABA2] group-hover:text-[#E6CB9A] group-hover:rotate-180 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>
                        <div class="absolute top-full left-0 hidden group-hover:block w-64 pt-3 z-50 whitespace-normal">
                            <div class="bg-[#FCF9F3] rounded-2xl shadow-[0_20px_50px_rgba(12,18,14,0.25)] border border-[#DFD2BC] py-3">
                                <a href="{{ route('about') }}" class="block px-5 py-2.5 text-xs text-[#18231D] hover:bg-[#F4EEE4] hover:text-[#8E6A34] transition">
                                    <span class="font-semibold block">Our Story &amp; Philosophy</span>
                                    <span class="text-[10px] text-[#6A6F6A] font-light">Peter Zumthor inspired architecture</span>
                                </a>
                                <a href="{{ route('specialists') }}" class="block px-5 py-2.5 text-xs text-[#18231D] hover:bg-[#F4EEE4] hover:text-[#8E6A34] transition">
                                    <span class="font-semibold block">Master Healers &amp; Therapists</span>
                                    <span class="text-[10px] text-[#6A6F6A] font-light">Licensed holistic anatomy experts</span>
                                </a>
                                <a href="{{ route('gallery') }}" class="block px-5 py-2.5 text-xs text-[#18231D] hover:bg-[#F4EEE4] hover:text-[#8E6A34] transition">
                                    <span class="font-semibold block">Sanctuary Suites Gallery</span>
                                    <span class="text-[10px] text-[#6A6F6A] font-light">Explore candlelit treatment rooms</span>
                                </a>
                                <a href="{{ route('gift-cards') }}" class="block px-5 py-2.5 text-xs text-[#18231D] hover:bg-[#F4EEE4] hover:text-[#8E6A34] transition border-t border-[#EFE6D7] mt-1 pt-2.5">
                                    <span class="font-semibold block">Gift Vouchers &amp; Cards</span>
                                    <span class="text-[10px] text-[#6A6F6A] font-light">Wax-sealed bespoke wellness gifts</span>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Contact -->
                    <a href="{{ route('contact') }}" class="relative py-2 transition {{ request()->routeIs('contact') ? 'text-[#E6CB9A] font-semibold' : 'text-[#EAE4D8] hover:text-[#E6CB9A]' }}">
                        Contact
                        @if(request()->routeIs('contact'))
                            <span class="absolute bottom-0 left-0 right-0 h-[1.5px] bg-gradient-to-r from-transparent via-[#CFA96E] to-transparent"></span>
                        @endif
                    </a>
                </nav>

                <!-- Right Header Actions: Track Pass + Brushed Gold Book Visit CTA -->
                <div class="flex items-center gap-4 shrink-0 whitespace-nowrap">
                    
                    <!-- Track Pass Ghost Link -->
                    <a href="{{ route('booking.lookup') }}" class="hidden xl:inline-flex text-xs uppercase tracking-[0.14em] font-medium text-[#D6CFC2] hover:text-[#E6CB9A] transition py-2 px-2">
                        Track Pass
                    </a>

                    <!-- Luminous Brushed Champagne Gold CTA Pill (sticky bottom bar serves <640px mobile cleanly) -->
                    <a href="{{ route('booking.index') }}" 
                       class="hidden sm:inline-flex items-center gap-2 px-5 sm:px-6 py-2.5 sm:py-3 rounded-full bg-gradient-to-r from-[#DEC08D] via-[#CCA66A] to-[#B88E4F] hover:from-[#E8CE9F] hover:to-[#C69C5D] text-[#141A16] font-bold text-xs tracking-[0.14em] uppercase transition duration-300 shadow-[0_4px_20px_rgba(204,166,106,0.32)] group whitespace-nowrap">
                        <span>Book Visit</span>
                        <svg class="w-3.5 h-3.5 text-[#141A16] group-hover:translate-x-0.5 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                        </svg>
                    </a>

                    <!-- Mobile Menu Hamburger Button -->
                    <button type="button" id="mobile-menu-toggle" class="p-2 text-[#EAE4D8] hover:text-[#E6CB9A] transition lg:hidden cursor-pointer" aria-label="Toggle Navigation">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <line x1="3" y1="6" x2="21" y2="6" stroke-width="2" stroke-linecap="round"/>
                            <line x1="3" y1="12" x2="21" y2="12" stroke-width="2" stroke-linecap="round"/>
                            <line x1="3" y1="18" x2="21" y2="18" stroke-width="2" stroke-linecap="round"/>
                        </svg>
                    </button>

                </div>

            </div>
        </div>

        <!-- Mobile Menu Drawer (Deep Forest Obsidian) -->
        <div id="mobile-menu-drawer" class="hidden lg:hidden border-t border-[#C9A66B]/20 bg-[#141A16] px-6 py-6 shadow-2xl transition-all">
            <nav class="flex flex-col space-y-3.5 text-sm font-medium text-[#EAE4D8]">
                <a href="{{ route('home') }}" class="py-1 text-[#E6CB9A] font-bold">Home</a>
                <a href="{{ route('services.index') }}" class="py-1 hover:text-[#E6CB9A]">Spa Treatments Menu</a>
                <a href="{{ route('thermal-circuit') }}" class="py-1 hover:text-[#E6CB9A]">The 6-Pool Thermal Circuit</a>
                <a href="{{ route('contrast-lounge') }}" class="py-1 hover:text-[#E6CB9A]">Nordic Contrast Lounge</a>
                <a href="{{ route('packages') }}" class="py-1 hover:text-[#E6CB9A]">Day Spa Retreats &amp; Passes</a>
                <a href="{{ route('about') }}" class="py-1 hover:text-[#E6CB9A]">Our Story &amp; Philosophy</a>
                <a href="{{ route('specialists') }}" class="py-1 hover:text-[#E6CB9A]">Master Therapists</a>
                <a href="{{ route('gallery') }}" class="py-1 hover:text-[#E6CB9A]">Sanctuary Gallery</a>
                <a href="{{ route('gift-cards') }}" class="py-1 hover:text-[#E6CB9A]">Gift Vouchers &amp; Cards</a>
                <a href="{{ route('booking.lookup') }}" class="py-1 hover:text-[#E6CB9A]">Track Reservation Pass</a>
                <a href="{{ route('contact') }}" class="py-1 hover:text-[#E6CB9A]">Contact &amp; Valet Parking</a>
                <div class="pt-3">
                    <a href="{{ route('booking.index') }}" class="w-full py-3 rounded-full bg-gradient-to-r from-[#DEC08D] to-[#B88E4F] text-[#141A16] text-xs uppercase tracking-widest font-bold flex items-center justify-center gap-2">
                        <span>Book Sanctuary Visit</span>
                        <svg class="w-3.5 h-3.5 text-[#141A16]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                    </a>
                </div>
            </nav>
        </div>
    </header>

    <!-- Main Dynamic Page Content -->
    <main>
        @yield('content')
    </main>

    <!-- Floating Live WhatsApp Concierge Button (lifted on mobile above bottom booking bar) -->
    <a href="https://wa.me/8801800287354?text=Hello%20Aurelia%20Sanctuary%2C%20I%20would%20like%20to%20inquire%20about%20a%20spa%20treatment%20appointment." 
       target="_blank" 
       rel="noopener noreferrer"
       class="fixed bottom-20 right-4 lg:bottom-6 lg:right-6 z-50 w-13 h-13 sm:w-14 sm:h-14 rounded-full bg-[#141A16] text-[#25D366] shadow-[0_8px_30px_rgba(12,18,14,0.3)] border border-[#C9A66B]/40 flex items-center justify-center hover:scale-110 active:scale-95 transition-all duration-300 group print:hidden"
       aria-label="Chat on WhatsApp with Concierge">
        <svg class="w-7 h-7 fill-[#25D366] group-hover:scale-105 transition-transform" viewBox="0 0 24 24">
            <path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.582 2.128 2.182-.573c.978.58 1.911.928 3.145.929 3.178 0 5.767-2.587 5.768-5.766.001-3.187-2.575-5.77-5.764-5.771zm3.392 8.244c-.144.405-.837.774-1.17.824-.312.045-.694.072-2.133-.518-1.745-.716-2.882-2.483-2.969-2.599-.087-.116-.708-.941-.708-1.793s.448-1.273.607-1.446c.159-.173.346-.217.462-.217l.332.006c.106.005.249-.04.39.298.144.347.491 1.2.534 1.287.043.087.072.188.014.304-.058.116-.087.188-.173.289l-.26.304c-.087.086-.177.18-.076.354.101.174.449.741.964 1.201.662.591 1.221.774 1.394.86.174.086.275.072.376-.043.101-.116.433-.506.549-.68.116-.173.231-.144.39-.086s1.011.477 1.184.564.289.13.332.202c.045.072.045.419-.099.824zm-3.392-12.416c-5.514 0-10 4.486-10 10 0 1.76.459 3.414 1.261 4.858l-1.291 4.717 4.83-1.267c1.394.764 2.983 1.192 4.671 1.192 5.514 0 10-4.486 10-10s-4.486-10-10-10z"/>
        </svg>
    </a>

    <!-- Mobile Sticky Luxury Bottom Booking Bar -->
    <div class="lg:hidden fixed bottom-0 left-0 right-0 z-40 bg-[#141A16]/95 backdrop-blur-xl border-t border-[#C9A66B]/30 px-4 py-3 shadow-[0_-10px_30px_rgba(10,14,12,0.45)] print:hidden">
        <div class="max-w-lg mx-auto flex items-center justify-between gap-3">
            <a href="{{ route('services.index') }}" class="flex-1 py-2.5 px-3 rounded-full border border-[#C9A66B]/35 text-[#E6CB9A] text-[11px] font-semibold uppercase tracking-[0.16em] text-center hover:bg-white/5 transition">
                Treatments
            </a>
            <a href="{{ route('booking.index') }}" class="btn-luxury-gold flex-[1.35] py-2.5 px-4 rounded-full text-[11px] font-bold uppercase tracking-[0.16em] text-center inline-flex items-center justify-center gap-1.5">
                <span>Book Visit</span>
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
            </a>
        </div>
    </div>

    <!-- World-Class Luxury Spa Footer: Matching Deep Forest-Obsidian & Brushed Gold -->
    <footer class="bg-[#121814] text-[#EAE4D8] pt-20 pb-24 lg:pb-12 border-t border-[#C9A66B]/25">
        <div class="max-w-[1520px] mx-auto px-4 sm:px-6 lg:px-10">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12 mb-16">
                
                <!-- Col 1: Brand & Philosophy -->
                <div class="space-y-4">
                    <div class="flex items-center gap-3">
                        <span class="w-9 h-9 rounded-full border border-[#CFA96E]/40 bg-white/5 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5 text-[#E6CB9A]" viewBox="0 0 32 32" fill="none" stroke="currentColor" stroke-width="1.35" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M6 25V15a10 10 0 0120 0v10"/>
                                <path d="M16 10c2.2 3.2 2.2 6.8 0 10-2.2-3.2-2.2-6.8 0-10z"/>
                                <path d="M16 20c-2.6-1.8-4.5-4.3-4.6-6.8 2.2.7 3.8 2.2 4.6 4.1"/>
                                <path d="M16 20c2.6-1.8 4.5-4.3 4.6-6.8-2.2.7-3.8 2.2-4.6 4.1"/>
                                <path d="M10 25h12"/>
                            </svg>
                        </span>
                        <div>
                            <div class="flex items-center gap-1.5">
                                <span class="font-serif-luxury text-2xl font-semibold tracking-[0.16em] text-[#E6CB9A] uppercase leading-none">
                                    AURELIA
                                </span>
                                <span class="text-[#CFA96E] text-xs font-serif">&diams;</span>
                            </div>
                            <span class="block text-[9px] uppercase tracking-[0.28em] text-[#9EABA2] font-medium leading-none mt-1">
                                Day Spa &bull; Botanical Sanctuary
                            </span>
                        </div>
                    </div>
                    <p class="text-[#B8C0B9] text-xs sm:text-sm leading-relaxed font-light pt-2">
                        A subterranean thermal sanctuary dedicated to the science of hydrothermal stillness, Finnish contrast therapy, and bespoke restorative rituals.
                    </p>
                    <div class="flex items-center gap-3 pt-2">
                        <span class="w-8 h-8 rounded-full bg-white/5 border border-[#C9A66B]/25 flex items-center justify-center text-[#E6CB9A] text-xs hover:bg-[#C9A66B] hover:text-[#121814] transition cursor-pointer">FB</span>
                        <span class="w-8 h-8 rounded-full bg-white/5 border border-[#C9A66B]/25 flex items-center justify-center text-[#E6CB9A] text-xs hover:bg-[#C9A66B] hover:text-[#121814] transition cursor-pointer">IG</span>
                        <span class="w-8 h-8 rounded-full bg-white/5 border border-[#C9A66B]/25 flex items-center justify-center text-[#E6CB9A] text-xs hover:bg-[#C9A66B] hover:text-[#121814] transition cursor-pointer">PIN</span>
                    </div>
                </div>

                <!-- Col 2: Treatments & Experiences -->
                <div>
                    <h4 class="font-serif-luxury text-base font-normal text-[#E6CB9A] uppercase tracking-wider mb-4 border-b border-[#C9A66B]/20 pb-2">
                        Signature Rituals
                    </h4>
                    <ul class="space-y-2 text-[13px] text-[#B8C0B9] font-light">
                        <li><a href="{{ route('services.index') }}" class="hover:text-[#E6CB9A] transition">Swedish &amp; Aromatherapy Massage</a></li>
                        <li><a href="{{ route('services.index') }}" class="hover:text-[#E6CB9A] transition">Volcanic Basalt Stone Therapy</a></li>
                        <li><a href="{{ route('services.index') }}" class="hover:text-[#E6CB9A] transition">Radiant 24K Gold Facials</a></li>
                        <li><a href="{{ route('services.index') }}" class="hover:text-[#E6CB9A] transition">Rose Petal Foot Spa Basins</a></li>
                        <li><a href="{{ route('thermal-circuit') }}" class="hover:text-[#E6CB9A] transition">The 6-Pool Thermal Circuit</a></li>
                        <li><a href="{{ route('contrast-lounge') }}" class="hover:text-[#E6CB9A] transition">Nordic Contrast Lounge</a></li>
                        <li><a href="{{ route('gift-cards') }}" class="hover:text-[#E6CB9A] transition">Gift Vouchers &amp; Bespoke Cards</a></li>
                    </ul>
                </div>

                <!-- Col 3: Hours & Visiting Etiquette -->
                <div>
                    <h4 class="font-serif-luxury text-base font-normal text-[#E6CB9A] uppercase tracking-wider mb-4 border-b border-[#C9A66B]/20 pb-2">
                        Sanctuary Hours
                    </h4>
                    <ul class="space-y-2.5 text-[12px] text-[#B8C0B9] font-light">
                        <li class="flex justify-between">
                            <span>Monday – Thursday:</span>
                            <span class="text-[#F5EFE6] font-medium">08:00 – 22:30</span>
                        </li>
                        <li class="flex justify-between">
                            <span>Friday – Sunday:</span>
                            <span class="text-[#F5EFE6] font-medium">08:00 – 23:00</span>
                        </li>
                        <li class="pt-3 text-[11px] text-[#8E9A91] leading-relaxed">
                            * Private acoustic suites and candlelit soaking tubs require advance reservation. Maximum 14 guests admitted per hour to preserve acoustic stillness.
                        </li>
                    </ul>
                </div>

                <!-- Col 4: Concierge & Address -->
                <div>
                    <h4 class="font-serif-luxury text-base font-normal text-[#E6CB9A] uppercase tracking-wider mb-4 border-b border-[#C9A66B]/20 pb-2">
                        Concierge Desk
                    </h4>
                    <address class="not-italic space-y-3 text-[#B8C0B9] text-[12px] font-light">
                        <p class="flex items-start gap-2.5">
                            <svg class="w-4 h-4 text-[#CFA96E] shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            <span>Lotus Enclave, 14 Lakeview Avenue, Gulshan-2, Dhaka</span>
                        </p>
                        <p class="flex items-center gap-2.5">
                            <svg class="w-4 h-4 text-[#CFA96E] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                            <a href="tel:+8801800287354" class="hover:text-[#E6CB9A] transition font-mono">+880 1800 287354</a>
                        </p>
                        <p class="flex items-center gap-2.5">
                            <svg class="w-4 h-4 text-[#CFA96E] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                            <a href="mailto:concierge@aurelia-sanctuary.com" class="hover:text-[#E6CB9A] transition">concierge@aurelia-sanctuary.com</a>
                        </p>
                    </address>
                </div>

            </div>

            <!-- Bottom Copyright Bar -->
            <div class="border-t border-[#C9A66B]/15 pt-8 flex flex-col sm:flex-row items-center justify-between gap-4 text-[11px] text-[#8E9A91]">
                <p>&copy; {{ date('Y') }} AURELIA Sanctuary. All Rights Reserved. Dedicated to hydrothermal silence &amp; holistic wellness.</p>
                <div class="flex items-center gap-6">
                    <a href="{{ route('about') }}" class="hover:text-[#E6CB9A] transition">Sanctuary Covenant</a>
                    <a href="{{ route('services.index') }}" class="hover:text-[#E6CB9A] transition">Treatment Menu</a>
                    <a href="{{ route('packages') }}" class="hover:text-[#E6CB9A] transition">Day Passes</a>
                    <a href="{{ route('gift-cards') }}" class="hover:text-[#E6CB9A] transition">Gift Vouchers</a>
                    <a href="{{ route('booking.lookup') }}" class="hover:text-[#E6CB9A] transition">Track Pass</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Mobile Drawer, Transparent-to-Glass Header & Scroll Choreography Scripts -->
    <script>
        document.documentElement.classList.add('js-reveal');

        (function() {
            var mobileBtn = document.getElementById('mobile-menu-toggle');
            var mobileDrawer = document.getElementById('mobile-menu-drawer');
            var header = document.getElementById('main-header');
            var goldLine = document.getElementById('header-gold-line');
            var isTransparentHero = header && header.getAttribute('data-transparent') === 'true';

            function updateHeaderGlass() {
                if (!header || !isTransparentHero) {
                    return;
                }
                var drawerOpen = mobileDrawer && !mobileDrawer.classList.contains('hidden');
                if (window.scrollY > 40 || drawerOpen) {
                    header.classList.remove('bg-gradient-to-b', 'from-[#101612]/80', 'via-[#101612]/35', 'to-transparent', 'border-transparent');
                    header.classList.add('bg-[#141A16]/95', 'backdrop-blur-xl', 'border-[#C9A66B]/25', 'shadow-[0_10px_35px_rgba(12,17,14,0.22)]');
                    if (goldLine) {
                        goldLine.classList.remove('opacity-65');
                        goldLine.classList.add('opacity-100');
                    }
                } else {
                    header.classList.add('bg-gradient-to-b', 'from-[#101612]/80', 'via-[#101612]/35', 'to-transparent', 'border-transparent');
                    header.classList.remove('bg-[#141A16]/95', 'backdrop-blur-xl', 'border-[#C9A66B]/25', 'shadow-[0_10px_35px_rgba(12,17,14,0.22)]');
                    if (goldLine) {
                        goldLine.classList.add('opacity-65');
                        goldLine.classList.remove('opacity-100');
                    }
                }
            }

            if (mobileBtn && mobileDrawer) {
                mobileBtn.addEventListener('click', function() {
                    mobileDrawer.classList.toggle('hidden');
                    updateHeaderGlass();
                });
            }

            if (isTransparentHero) {
                window.addEventListener('scroll', updateHeaderGlass, { passive: true });
                updateHeaderGlass();
            }

            // Scroll Reveal Choreography (immediate reveal for above/within-viewport elements + observer)
            var revealEls = document.querySelectorAll('.reveal-up');
            function revealVisibleInViewport() {
                var thresholdY = window.innerHeight * 1.1;
                revealEls.forEach(function(el) {
                    if (!el.classList.contains('is-visible')) {
                        var rect = el.getBoundingClientRect();
                        if (rect.top <= thresholdY) {
                            el.classList.add('is-visible');
                        }
                    }
                });
            }

            revealVisibleInViewport();

            if ('IntersectionObserver' in window) {
                var observer = new IntersectionObserver(function(entries, obs) {
                    entries.forEach(function(entry) {
                        if (entry.isIntersecting) {
                            entry.target.classList.add('is-visible');
                            obs.unobserve(entry.target);
                        }
                    });
                }, { threshold: 0.05 });

                revealEls.forEach(function(el) {
                    if (!el.classList.contains('is-visible')) {
                        observer.observe(el);
                    }
                });
            } else {
                revealEls.forEach(function(el) {
                    el.classList.add('is-visible');
                });
            }
        })();
    </script>

    @stack('scripts')
</body>
</html>
