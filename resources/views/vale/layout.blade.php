<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'VELURA BEAUTY LOUNGE — Timeless Luxury & Wellness Sanctuary')</title>
    <meta name="description" content="@yield('meta_description', 'Experience soothing luxury with world-class beauty facilities, private thermal suites, and bespoke wellness treatments at Velura Beauty Lounge.')">

    <!-- Favicon SVG: Wine Floral Emblem -->
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><circle cx='50' cy='50' r='48' fill='%23FAF7F2'/><path d='M50 20 L55 38 L73 38 L59 49 L64 67 L50 56 L36 67 L41 49 L27 38 L45 38 Z' fill='%238E2B4B'/></svg>">

    <!-- Fonts: Playfair Display (Serif), Cormorant Garamond, Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;0,700;1,400;1,600&family=Playfair+Display:ital,wght@0,400;0,500;0,600;0,700;0,800;1,400;1,600&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        [x-cloak] { display: none !important; }
        .font-serif-luxury { font-family: 'Playfair Display', 'Cormorant Garamond', Georgia, serif; }
        .font-sans-ui { font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif; }
    </style>
</head>
<body class="bg-[#FAF7F2] text-[#2D2D2D] font-sans-ui antialiased selection:bg-[#FCE7ED] selection:text-[#8E2B4B]">

    <!-- Elegant Velura Top Navigation -->
    <header class="sticky top-0 z-50 bg-[#FAF7F2]/95 backdrop-blur-md transition-all">
        <div class="max-w-[1520px] mx-auto px-4 sm:px-6 lg:px-10">
            <div class="flex items-center justify-between h-20 sm:h-22">
                
                <!-- Brand Logo: VELURA BEAUTY LOUNGE -->
                <a href="{{ route('home') }}" class="flex flex-col group py-1">
                    <div class="flex items-start gap-1">
                        <span class="font-serif-luxury text-2xl sm:text-3xl font-semibold tracking-[0.12em] text-[#8E2B4B] uppercase leading-none group-hover:opacity-90 transition">
                            VELURA
                        </span>
                        <!-- Wine floral starburst emblem -->
                        <svg class="w-3.5 h-3.5 text-[#8E2B4B] -mt-0.5 group-hover:rotate-45 transition-transform duration-500" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M12 0L14.6 9.4L24 12L14.6 14.6L12 24L9.4 14.6L0 12L9.4 9.4L12 0Z"/>
                        </svg>
                    </div>
                    <span class="text-[9px] sm:text-[10px] uppercase tracking-[0.28em] text-[#8E2B4B] font-medium mt-1 leading-none">
                        BEAUTY LOUNGE
                    </span>
                </a>

                <!-- Main Desktop Navigation -->
                <nav class="hidden lg:flex items-center gap-7 xl:gap-9 text-[13px] font-medium text-[#2D2D2D]">
                    <!-- Home (Active with underline) -->
                    <div class="relative group py-2">
                        <a href="{{ route('home') }}" class="inline-flex items-center gap-1 font-semibold text-[#1C1518] hover:text-[#8E2B4B] transition">
                            <span class="border-b border-[#2D2D2D] pb-0.5">Home</span>
                            <svg class="w-3.5 h-3.5 text-stone-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </a>
                    </div>

                    <!-- Treatments -->
                    <a href="{{ route('vale.treatments') }}" class="hover:text-[#8E2B4B] transition py-2">
                        Treatments
                    </a>

                    <!-- Pricing with Dropdown -->
                    <div class="relative group py-2">
                        <a href="{{ route('vale.passes') }}" class="inline-flex items-center gap-1 hover:text-[#8E2B4B] transition">
                            <span>Pricing</span>
                            <svg class="w-3.5 h-3.5 text-stone-500 group-hover:text-[#8E2B4B] transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </a>
                        <!-- Pricing Dropdown -->
                        <div class="absolute left-0 mt-2 w-48 bg-white rounded-xl shadow-xl border border-stone-100 py-2 hidden group-hover:block transition-all z-50">
                            <a href="{{ route('vale.passes') }}" class="block px-4 py-2 text-xs text-stone-700 hover:bg-[#FAF7F2] hover:text-[#8E2B4B]">Day Packages &amp; Passes</a>
                            <a href="{{ route('vale.treatments') }}" class="block px-4 py-2 text-xs text-stone-700 hover:bg-[#FAF7F2] hover:text-[#8E2B4B]">A La Carte Treatments</a>
                            <a href="{{ route('vale.thermal-waters') }}" class="block px-4 py-2 text-xs text-stone-700 hover:bg-[#FAF7F2] hover:text-[#8E2B4B]">Thermal Bath Memberships</a>
                        </div>
                    </div>

                    <!-- Pages with Dropdown -->
                    <div class="relative group py-2">
                        <a href="{{ route('vale.about') }}" class="inline-flex items-center gap-1 hover:text-[#8E2B4B] transition">
                            <span>Pages</span>
                            <svg class="w-3.5 h-3.5 text-stone-500 group-hover:text-[#8E2B4B] transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </a>
                        <!-- Pages Dropdown -->
                        <div class="absolute left-0 mt-2 w-52 bg-white rounded-xl shadow-xl border border-stone-100 py-2 hidden group-hover:block transition-all z-50">
                            <a href="{{ route('vale.about') }}" class="block px-4 py-2 text-xs text-stone-700 hover:bg-[#FAF7F2] hover:text-[#8E2B4B]">About Velura Lounge</a>
                            <a href="{{ route('vale.healers') }}" class="block px-4 py-2 text-xs text-stone-700 hover:bg-[#FAF7F2] hover:text-[#8E2B4B]">Our Master Therapists</a>
                            <a href="{{ route('vale.thermal-waters') }}" class="block px-4 py-2 text-xs text-stone-700 hover:bg-[#FAF7F2] hover:text-[#8E2B4B]">The 6 Thermal Baths</a>
                            <a href="{{ route('vale.lookup') }}" class="block px-4 py-2 text-xs text-stone-700 hover:bg-[#FAF7F2] hover:text-[#8E2B4B]">Track Your Reservation</a>
                        </div>
                    </div>

                    <!-- Contact -->
                    <a href="{{ route('vale.contact') }}" class="hover:text-[#8E2B4B] transition py-2">
                        Contact
                    </a>

                    <!-- Book Appointment Link -->
                    <a href="#booking-engine" class="hover:text-[#8E2B4B] transition py-2">
                        Book Appointment
                    </a>
                </nav>

                <!-- Right Action Controls -->
                <div class="flex items-center gap-3 sm:gap-4">
                    <!-- Pill Button: BOOK APPOINTMENT -->
                    <a href="#booking-engine" 
                       class="hidden sm:inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-[#FAF0F3] border border-[#F3D5DE] text-[#8E2B4B] hover:bg-[#8E2B4B] hover:text-white transition-all duration-300 text-[11px] font-bold tracking-wider uppercase shadow-xs group">
                        <!-- Gift / Calendar Icon -->
                        <svg class="w-3.5 h-3.5 text-[#8E2B4B] group-hover:text-white transition-colors" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M20 7h-2.087A4.984 4.984 0 0 0 18 5c0-2.206-1.794-4-4-4a4.004 4.004 0 0 0-3.327 1.776L10 3.619l-.673-.843A4.004 4.004 0 0 0 6 1C3.794 1 2 2.794 2 5c0 .736.208 1.424.587 2H2C.897 7 0 7.897 0 9v3c0 .552.448 1 1 1h1v8c0 1.103.897 2 2 2h14c1.103 0 2-.897 2-2v-8h1c.552 0 1-.448 1-1V9c0-1.103-.897-2-2-2zm-6-4c1.103 0 2 .897 2 2 0 1.054-.817 1.918-1.854 1.994L13.111 7H11.55l.89-4.237C12.778 2.302 13.36 2 14 2zm-8 2c0-1.103.897-2 2-2 .64 0 1.222.302 1.56.763L10.45 7H8.889l-1.035-.006C6.817 6.918 6 6.054 6 5zM4 11V9h6v2H4zm8-2h6v2h-6V9zm6 12H4v-8h14v8z"/>
                        </svg>
                        <span>BOOK APPOINTMENT</span>
                    </a>

                    <!-- Hamburger Menu Button -->
                    <button type="button" id="mobile-menu-toggle" 
                            class="p-2 text-stone-800 hover:text-[#8E2B4B] transition rounded-lg"
                            aria-label="Open Navigation Menu">
                        <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7h16M4 12h16M4 17h16"/>
                        </svg>
                    </button>

                    <!-- Language Selector: English with Flag -->
                    <div class="relative group hidden md:block">
                        <button type="button" class="inline-flex items-center gap-1.5 text-xs text-stone-700 hover:text-[#8E2B4B] font-medium py-1 px-1">
                            <!-- US Flag SVG -->
                            <svg class="w-4 h-3 rounded-xs overflow-hidden shadow-xs shrink-0" viewBox="0 0 640 480">
                                <g fill-rule="evenodd">
                                    <path fill="#bd3d44" d="M0 0h640v480H0z"/>
                                    <path stroke="#fff" stroke-width="37" d="M0 55.5h640M0 129.5h640M0 203.5h640M0 277.5h640M0 351.5h640M0 425.5h640"/>
                                    <path fill="#192f5d" d="M0 0h256v258.5H0z"/>
                                    <circle cx="128" cy="129" r="60" fill="#fff"/>
                                </g>
                            </svg>
                            <span>English</span>
                            <svg class="w-3 h-3 text-stone-400 group-hover:text-stone-700 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>
                    </div>

                </div>

            </div>
        </div>

        <!-- Mobile Drawer Navigation -->
        <div id="mobile-menu-drawer" class="hidden lg:hidden bg-white border-b border-stone-200 px-6 py-6 space-y-3 font-medium text-sm shadow-xl">
            <a href="{{ route('home') }}" class="block text-[#8E2B4B] font-semibold py-1">Home</a>
            <a href="{{ route('vale.treatments') }}" class="block text-stone-800 hover:text-[#8E2B4B] py-1">Treatments Menu</a>
            <a href="{{ route('vale.passes') }}" class="block text-stone-800 hover:text-[#8E2B4B] py-1">Pricing &amp; Day Packages</a>
            <a href="{{ route('vale.about') }}" class="block text-stone-800 hover:text-[#8E2B4B] py-1">About Velura Lounge</a>
            <a href="{{ route('vale.thermal-waters') }}" class="block text-stone-800 hover:text-[#8E2B4B] py-1">The 6 Thermal Baths</a>
            <a href="{{ route('vale.healers') }}" class="block text-stone-800 hover:text-[#8E2B4B] py-1">Master Therapists</a>
            <a href="{{ route('vale.contact') }}" class="block text-stone-800 hover:text-[#8E2B4B] py-1">Contact Concierge</a>
            <a href="{{ route('vale.lookup') }}" class="block text-stone-800 hover:text-[#8E2B4B] py-1">Track Reservation</a>
            <div class="pt-4 border-t border-stone-100">
                <a href="#booking-engine" class="block w-full text-center py-3 rounded-full bg-[#8E2B4B] text-white text-xs font-bold uppercase tracking-wider shadow-md">
                    Book Appointment
                </a>
            </div>
        </div>
    </header>

    <!-- Main Content Injection -->
    <main>
        @yield('content')
    </main>

    <!-- Fixed Floating WhatsApp / Concierge Button (Bottom Right) -->
    <div class="fixed bottom-6 right-6 z-50">
        <a href="https://wa.me/8801711002233" target="_blank" rel="noopener noreferrer" 
           class="w-13 h-13 sm:w-14 sm:h-14 rounded-full bg-white shadow-2xl border-2 border-[#F3D5DE] flex items-center justify-center hover:scale-110 active:scale-95 transition-transform duration-300 group"
           title="WhatsApp Live Concierge">
            <!-- WhatsApp Icon in Wine -->
            <svg class="w-7 h-7 sm:w-8 sm:h-8 text-[#8E2B4B] group-hover:scale-105 transition-transform" viewBox="0 0 24 24" fill="currentColor">
                <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/>
            </svg>
        </a>
    </div>

    <!-- Velura Luxury Footer -->
    <footer class="bg-[#1C1518] text-stone-300 pt-16 pb-12 text-xs border-t border-stone-900 mt-20">
        <div class="max-w-[1520px] mx-auto px-4 sm:px-6 lg:px-10">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-12 mb-14">
                
                <!-- Col 1: Brand Manifesto -->
                <div class="space-y-4">
                    <div class="flex flex-col">
                        <div class="flex items-center gap-1.5">
                            <span class="font-serif-luxury text-2xl font-semibold tracking-[0.12em] text-[#E8A5B8] uppercase">
                                VELURA
                            </span>
                            <svg class="w-3 h-3 text-[#E8A5B8]" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M12 0L14.6 9.4L24 12L14.6 14.6L12 24L9.4 14.6L0 12L9.4 9.4L12 0Z"/>
                            </svg>
                        </div>
                        <span class="text-[9px] uppercase tracking-[0.28em] text-[#E8A5B8]/80 font-medium mt-1">
                            BEAUTY LOUNGE &amp; WELLNESS SANCTUARY
                        </span>
                    </div>
                    <p class="text-[13px] text-stone-400 leading-relaxed font-light">
                        Where beauty meets timeless luxury. Immerse yourself in restorative botanical treatments, candlelit suites, and hydrothermal mineral therapy.
                    </p>
                    <div class="pt-2">
                        <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-[10px] uppercase font-bold tracking-wider bg-[#2D1F24] text-[#E8A5B8] border border-[#482833]">
                            100% Certified Organic Botanicals
                        </span>
                    </div>
                </div>

                <!-- Col 2: Navigation Links -->
                <div>
                    <h4 class="font-serif-luxury text-base font-bold text-white uppercase tracking-wider mb-4 border-b border-[#3D252D] pb-2">
                        Velura Portals
                    </h4>
                    <ul class="space-y-2.5 text-[12px] text-stone-400">
                        <li><a href="{{ route('vale.treatments') }}" class="hover:text-[#E8A5B8] transition">Signature Rituals Menu</a></li>
                        <li><a href="{{ route('vale.thermal-waters') }}" class="hover:text-[#E8A5B8] transition">The 6 Thermal Baths</a></li>
                        <li><a href="{{ route('vale.healers') }}" class="hover:text-[#E8A5B8] transition">Master Beauty Specialists</a></li>
                        <li><a href="{{ route('vale.passes') }}" class="hover:text-[#E8A5B8] transition">Day Packages &amp; Pricing</a></li>
                        <li><a href="{{ route('vale.lookup') }}" class="hover:text-[#E8A5B8] transition">Track or Cancel Reservation</a></li>
                        <li><a href="{{ route('vale.about') }}" class="hover:text-[#E8A5B8] transition">About Velura Lounge</a></li>
                    </ul>
                </div>

                <!-- Col 3: Hours & Etiquette -->
                <div>
                    <h4 class="font-serif-luxury text-base font-bold text-white uppercase tracking-wider mb-4 border-b border-[#3D252D] pb-2">
                        Lounge Hours
                    </h4>
                    <ul class="space-y-2.5 text-[12px] text-stone-400">
                        <li class="flex justify-between">
                            <span>Monday – Thursday:</span>
                            <span class="text-white font-medium">8:00 AM – 10:00 PM</span>
                        </li>
                        <li class="flex justify-between">
                            <span>Friday – Sunday:</span>
                            <span class="text-white font-medium">8:00 AM – 11:00 PM</span>
                        </li>
                        <li class="pt-3 text-[11px] text-stone-500 leading-relaxed">
                            * Candlelit private couples suites and VIP relaxation lounge available upon advance reservation.
                        </li>
                    </ul>
                </div>

                <!-- Col 4: Concierge & Address -->
                <div>
                    <h4 class="font-serif-luxury text-base font-bold text-white uppercase tracking-wider mb-4 border-b border-[#3D252D] pb-2">
                        Concierge Desk
                    </h4>
                    <address class="not-italic space-y-3 text-stone-400 text-[12px]">
                        <p class="flex items-start gap-2.5">
                            <svg class="w-4 h-4 text-[#E8A5B8] shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            <span>Velura Beauty Lounge, 18 Lakeside Promenade, Gulshan-2, Dhaka</span>
                        </p>
                        <p class="flex items-center gap-2.5">
                            <svg class="w-4 h-4 text-[#E8A5B8] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                            <a href="tel:+8801711002233" class="hover:text-white transition">+880 1711 002233</a>
                        </p>
                        <p class="flex items-center gap-2.5">
                            <svg class="w-4 h-4 text-[#E8A5B8] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                            <a href="mailto:concierge@velura-spa.com" class="hover:text-white transition">concierge@velura-spa.com</a>
                        </p>
                    </address>
                </div>

            </div>

            <!-- Bottom Copyright Bar -->
            <div class="border-t border-stone-800/80 pt-8 flex flex-col sm:flex-row items-center justify-between gap-4 text-[11px] text-stone-500">
                <p>&copy; {{ date('Y') }} VELURA BEAUTY LOUNGE. All Rights Reserved. Crafted for high-end luxury &amp; holistic wellness.</p>
                <div class="flex items-center gap-6">
                    <a href="{{ route('vale.about') }}" class="hover:text-stone-300 transition">Privacy &amp; Terms</a>
                    <a href="{{ route('vale.treatments') }}" class="hover:text-stone-300 transition">Treatments</a>
                    <a href="{{ route('vale.thermal-waters') }}" class="hover:text-stone-300 transition">Thermal Baths</a>
                    <a href="{{ route('vale.passes') }}" class="hover:text-stone-300 transition">Day Packages</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Mobile Drawer & UI Scripts -->
    <script>
        (function() {
            var mobileBtn = document.getElementById('mobile-menu-toggle');
            var mobileDrawer = document.getElementById('mobile-menu-drawer');
            if (mobileBtn && mobileDrawer) {
                mobileBtn.addEventListener('click', function() {
                    mobileDrawer.classList.toggle('hidden');
                });
            }
        })();
    </script>

    @stack('scripts')
</body>
</html>
