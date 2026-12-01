@extends('layouts.app')

@section('title', 'Day Spa Atmosphere & Treatment Suites Gallery — AURELIA')
@section('meta_description', 'Explore our candlelit massage suites, Nordic cedar saunas, volcanic stone soaking tubs, and rose petal foot spa suites.')

@section('content')
<div class="bg-[#F4EEE4] text-[#171513] min-h-screen">
    <!-- 1. Header Banner -->
    <section class="py-20 sm:py-28 border-b border-[#E3D7C4] relative overflow-hidden bg-[#EAE0D0]/85">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10 space-y-4">
            <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-[#F4EEE4] text-[#B49464] text-xs font-semibold uppercase tracking-widest border border-[#E3D7C4] shadow-2xs">
                <span class="w-1.5 h-1.5 rounded-full bg-[#B49464]"></span>
                Visual Sanctum &bull; Spa Atmosphere
            </span>
            <h1 class="font-serif-luxury text-4xl sm:text-5xl lg:text-6xl font-light text-[#171513] tracking-tight leading-tight">
                Sanctuary Portfolio &amp; Luxury Day Spa Suites
            </h1>
            <p class="text-base sm:text-lg text-[#5C554E] max-w-2xl mx-auto font-light leading-relaxed">
                Step inside our private bamboo massage suites, heated volcanic stone rooms, Finnish cedar saunas, and rose petal foot basins. Click any photograph to view in high definition.
            </p>
        </div>
    </section>

    <!-- 2. Gallery Content & Interactive Grid -->
    <section class="py-20 sm:py-28 bg-[#F4EEE4]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-16">
            
            <!-- Gallery Grid with Lightbox Triggers -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8" id="gallery-grid">
                @foreach($galleryItems as $item)
                    <div class="gallery-card group bg-white rounded-3xl overflow-hidden border border-[#E3D7C4] hover:border-[#B49464] shadow-[0_4px_30px_rgba(23,21,19,0.03)] hover:shadow-[0_12px_40px_rgba(23,21,19,0.08)] transition-all duration-500 cursor-pointer"
                         data-img="{{ $item->image_url }}"
                         data-title="{{ $item->title }}"
                         data-caption="{{ $item->caption ?? 'Aurelia Luxury Spa Suite' }}">
                        <div class="relative h-80 overflow-hidden bg-[#EBE5DB]">
                            <img src="{{ $item->image_url }}" alt="{{ $item->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700 ease-out">
                            <div class="absolute inset-0 bg-gradient-to-t from-[#171513]/70 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                            
                            <!-- Expand icon button hint -->
                            <div class="absolute top-4 right-4 w-9 h-9 rounded-full bg-black/40 backdrop-blur-md text-white flex items-center justify-center opacity-0 group-hover:opacity-100 transition-all duration-300 shadow-md">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4"/></svg>
                            </div>

                            <div class="absolute bottom-5 left-5 right-5 text-white translate-y-2 group-hover:translate-y-0 opacity-0 group-hover:opacity-100 transition-all duration-300 space-y-1">
                                <span class="text-[10px] uppercase tracking-widest text-[#B49464] font-semibold block">Click to Expand</span>
                                <h3 class="font-serif-luxury text-lg font-light">{{ $item->title }}</h3>
                            </div>
                        </div>
                        <div class="p-6 space-y-1.5">
                            <h4 class="font-serif-luxury text-xl font-normal text-[#171513]">{{ $item->title }}</h4>
                            @if($item->caption)
                                <p class="text-xs text-[#5C554E] font-light leading-relaxed">{{ $item->caption }}</p>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- 3. Architectural Materials & Ambiance Details -->
            <div class="rounded-3xl bg-white p-8 sm:p-12 border border-[#E3D7C4] shadow-xs space-y-8">
                <div class="text-center max-w-2xl mx-auto space-y-3">
                    <span class="pill-sanctuary">Material Harmony</span>
                    <h3 class="font-serif-luxury text-3xl font-light text-[#171513]">The Architecture of Physical Tranquility</h3>
                    <p class="text-xs sm:text-sm text-[#5C554E] font-light leading-relaxed">
                        Every stone, bench, and candle at Aurelia is carefully selected to soothe sensory overload from the moment you step through our heavy bronze doors.
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                    <div class="p-6 rounded-2xl bg-[#F4EEE4] border border-[#E3D7C4] space-y-2 text-center">
                        <span class="text-2xl block mb-1">🪨</span>
                        <h4 class="font-serif-luxury text-lg text-[#171513]">Swiss Valser Stone</h4>
                        <p class="text-xs text-[#5C554E] font-light">
                            Thermally conductive quartzite quarried in Switzerland, honed smooth for bare skin comfort.
                        </p>
                    </div>

                    <div class="p-6 rounded-2xl bg-[#F4EEE4] border border-[#E3D7C4] space-y-2 text-center">
                        <span class="text-2xl block mb-1">🌲</span>
                        <h4 class="font-serif-luxury text-lg text-[#171513]">Finnish Red Cedar</h4>
                        <p class="text-xs text-[#57534E] font-light">
                            Naturally antibacterial timber emitting aromatic cedar pinene when heated by steam löyly.
                        </p>
                    </div>

                    <div class="p-6 rounded-2xl bg-[#F4EEE4] border border-[#E3D7C4] space-y-2 text-center">
                        <span class="text-2xl block mb-1">🕯️</span>
                        <h4 class="font-serif-luxury text-lg text-[#171513]">Warm Amber Candles</h4>
                        <p class="text-xs text-[#57534E] font-light">
                            Soft, flicker-free beeswax candlelight calibrated to 2200K color temperature for circadian calm.
                        </p>
                    </div>

                    <div class="p-6 rounded-2xl bg-[#F4EEE4] border border-[#E3D7C4] space-y-2 text-center">
                        <span class="text-2xl block mb-1">🔇</span>
                        <h4 class="font-serif-luxury text-lg text-[#171513]">Acoustic Decoupling</h4>
                        <p class="text-xs text-[#57534E] font-light">
                            Specialized sound-dampening acoustic plaster wall construction dropping ambient sound below 28 decibels.
                        </p>
                    </div>
                </div>
            </div>

            <!-- 4. Guest Atmosphere Reviews -->
            <div class="space-y-8">
                <div class="text-center max-w-xl mx-auto space-y-2">
                    <span class="pill-sanctuary">Guest Impressions</span>
                    <h3 class="font-serif-luxury text-2xl sm:text-3xl font-light text-[#171513]">Whispers from Our Sanctuary</h3>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="p-6 rounded-2xl bg-white border border-[#E3D7C4] space-y-3">
                        <p class="text-xs text-[#5C554E] font-light italic leading-relaxed">
                            "Entering Aurelia feels like leaving Dhaka completely. The scent of wild lavender, the heavy stone soaking tubs, and the absolute silence in the suites are beyond anything I expected."
                        </p>
                        <div class="pt-2 border-t border-[#F5F1EB] flex items-center justify-between text-xs">
                            <strong class="text-[#171513]">Farhana Chowdhury</strong>
                            <span class="text-[#B49464]">★★★★★</span>
                        </div>
                    </div>

                    <div class="p-6 rounded-2xl bg-white border border-[#E3D7C4] space-y-3">
                        <p class="text-xs text-[#5C554E] font-light italic leading-relaxed">
                            "The hot basalt stone massage under Astrid's care melted weeks of laptop neck stiffness in 90 minutes. The heated treatment beds are remarkably comfortable."
                        </p>
                        <div class="pt-2 border-t border-[#F5F1EB] flex items-center justify-between text-xs">
                            <strong class="text-[#171513]">Dr. Asif Kamal</strong>
                            <span class="text-[#B49464]">★★★★★</span>
                        </div>
                    </div>

                    <div class="p-6 rounded-2xl bg-white border border-[#E3D7C4] space-y-3">
                        <p class="text-xs text-[#5C554E] font-light italic leading-relaxed">
                            "The 24K gold facial left my skin glowing for days. After the treatment, relaxing in the cedar lounge with the fresh ginger tea was pure heaven."
                        </p>
                        <div class="pt-2 border-t border-[#F5F1EB] flex items-center justify-between text-xs">
                            <strong class="text-[#171513]">Nabila Haque</strong>
                            <span class="text-[#B49464]">★★★★★</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 5. Booking Invitation -->
            <div class="p-10 sm:p-14 rounded-3xl bg-[#141A16] border border-[#CFA96E]/35 text-[#FDFBF7] text-center max-w-3xl mx-auto shadow-[0_24px_60px_rgba(12,18,14,0.28)] space-y-4">
                <span class="text-xs uppercase tracking-widest text-[#CFA96E] font-semibold block">Immerse Yourself in Reality</span>
                <h3 class="font-serif-luxury text-3xl sm:text-4xl font-light text-[#FDFBF7]">Experience Day Spa Tranquility with Your Own Senses</h3>
                <p class="text-sm text-[#C2CCC5] font-light max-w-xl mx-auto leading-relaxed">
                    Photographs capture only a fraction of the serenity. Book your massage or rejuvenating facial ritual today.
                </p>
                <div class="pt-4 flex flex-wrap items-center justify-center gap-4">
                    <a href="{{ route('booking.index') }}" class="btn-luxury-gold inline-flex items-center gap-2 px-8 py-4 rounded-full text-xs uppercase tracking-widest">
                        <span>Book Spa Treatment</span>
                        <svg class="w-4 h-4 text-[#141A16]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                    </a>
                    <a href="{{ route('packages') }}" class="inline-flex items-center gap-2 px-8 py-4 rounded-full border border-[#CFA96E]/45 hover:bg-[#CFA96E]/15 text-[#E6CB9A] text-xs uppercase tracking-widest font-medium transition duration-300">
                        <span>View Day Spa Retreats</span>
                    </a>
                </div>
            </div>
        </div>
    </section>
</div>

<!-- Interactive Lightbox Modal -->
<div id="gallery-lightbox" class="fixed inset-0 z-50 bg-black/90 backdrop-blur-md hidden items-center justify-center p-4 transition-all duration-300">
    <div class="relative max-w-4xl w-full max-h-[90vh] flex flex-col items-center">
        <!-- Close Button -->
        <button type="button" id="lightbox-close" class="absolute -top-12 right-0 sm:right-2 text-white/80 hover:text-white p-2 rounded-full bg-white/10 hover:bg-white/20 transition cursor-pointer" aria-label="Close Lightbox">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>

        <div class="w-full rounded-2xl overflow-hidden shadow-2xl bg-[#141A16] border border-white/10 flex flex-col">
            <div class="relative max-h-[70vh] flex items-center justify-center overflow-hidden bg-black">
                <img id="lightbox-img" src="" alt="Aurelia Gallery Preview" class="max-h-[70vh] w-auto max-w-full object-contain">
            </div>
            <div class="p-6 bg-[#141A16] text-white flex items-center justify-between border-t border-white/10">
                <div class="space-y-1">
                    <h3 id="lightbox-title" class="font-serif-luxury text-xl font-light">Chamber Title</h3>
                    <p id="lightbox-caption" class="text-xs text-[#A8A29E] font-light">Caption description</p>
                </div>
                <a href="{{ route('booking.index') }}" class="px-5 py-2.5 rounded-full bg-white text-[#171513] hover:bg-[#F4EEE4] text-xs font-semibold uppercase tracking-wider transition shrink-0">
                    Book Visit
                </a>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    (function() {
        const lightbox = document.getElementById('gallery-lightbox');
        const lightboxImg = document.getElementById('lightbox-img');
        const lightboxTitle = document.getElementById('lightbox-title');
        const lightboxCaption = document.getElementById('lightbox-caption');
        const closeBtn = document.getElementById('lightbox-close');
        const cards = document.querySelectorAll('.gallery-card');

        if (!lightbox) return;

        cards.forEach(card => {
            card.addEventListener('click', function() {
                const img = this.getAttribute('data-img');
                const title = this.getAttribute('data-title');
                const caption = this.getAttribute('data-caption');

                lightboxImg.src = img;
                lightboxTitle.textContent = title;
                lightboxCaption.textContent = caption;

                lightbox.classList.remove('hidden');
                lightbox.classList.add('flex');
            });
        });

        function closeLightbox() {
            lightbox.classList.add('hidden');
            lightbox.classList.remove('flex');
        }

        if (closeBtn) closeBtn.addEventListener('click', closeLightbox);
        lightbox.addEventListener('click', function(e) {
            if (e.target === lightbox) closeLightbox();
        });

        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape' && !lightbox.classList.contains('hidden')) {
                closeLightbox();
            }
        });
    })();
</script>
@endpush