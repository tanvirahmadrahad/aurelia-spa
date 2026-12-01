@extends('layouts.app')

@section('title', 'Signature Spa Treatments & Wellness Rituals — AURELIA Sanctuary')
@section('meta_description', 'Explore our signature luxury day spa treatments: Aromatherapy massages, volcanic hot stone bodywork, 24K gold radiant facials, herbal foot soaks, and cedar saunas.')

@section('content')
<div class="py-20 sm:py-28 bg-[#F4EEE4] text-[#2E2925] min-h-screen font-sans">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-24">
        
        <!-- Header -->
        <div class="text-center max-w-3xl mx-auto space-y-4">
            <span class="pill-sanctuary">
                Signature Day Spa Menu
            </span>
            <h1 class="font-serif-luxury text-3xl sm:text-5xl font-normal text-[#171513] tracking-tight">
                Our Bespoke Thermal &amp; Wellness Rituals
            </h1>
            <p class="text-sm sm:text-base text-[#57534E] font-light leading-relaxed">
                From full-body aromatherapy massages and heated volcanic basalt stone therapy to radiant 24K gold facials and soothing rose petal mineral foot baths.
            </p>

            <!-- Category Links -->
            <div class="flex flex-wrap items-center justify-center gap-2.5 pt-4">
                <a href="{{ route('services.index') }}" 
                   class="px-5 py-2.5 rounded-full text-xs uppercase tracking-wider font-semibold transition {{ !$selectedCategorySlug ? 'bg-[#141A16] text-[#E6CB9A] border border-[#CFA96E]/50 shadow-md' : 'bg-[#FDFBF7] text-[#3A423C] border border-[#DFD2BC] hover:border-[#CFA96E] hover:text-[#141A16]' }}">
                    All Treatments ({{ $services->count() }})
                </a>
                @foreach($categories as $cat)
                    <a href="{{ route('services.index') }}?category={{ $cat->slug }}" 
                       class="px-5 py-2.5 rounded-full text-xs uppercase tracking-wider font-semibold transition {{ $selectedCategorySlug == $cat->slug ? 'bg-[#141A16] text-[#E6CB9A] border border-[#CFA96E]/50 shadow-md' : 'bg-[#FDFBF7] text-[#3A423C] border border-[#DFD2BC] hover:border-[#CFA96E] hover:text-[#141A16]' }}">
                        {{ $cat->name }}
                    </a>
                @endforeach
            </div>

            <!-- Instant Live Ritual Search -->
            <div class="pt-2 max-w-md mx-auto relative">
                <div class="relative">
                    <input type="text" id="ritual-search-input" placeholder="Search treatments, massages, facials, or botanicals..." 
                           class="input-luxury w-full px-5 py-3.5 pl-11 rounded-full text-xs shadow-2xs">
                    <svg class="w-4 h-4 text-[#8E6A34] absolute left-4 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </div>
            </div>
        </div>

        <!-- Services Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8" id="rituals-grid">
            @foreach($services as $service)
                <div class="ritual-card card-luxury-elevated rounded-3xl p-7 flex flex-col justify-between group"
                     data-name="{{ strtolower($service->name) }}"
                     data-category="{{ strtolower($service->category->name ?? '') }}"
                     data-desc="{{ strtolower($service->description) }}">
                    <div>
                        <div class="relative h-60 rounded-2xl overflow-hidden bg-[#EAE0D0] mb-6">
                            <img src="{{ asset($service->image_url ?? 'images/services/spa.jpg') }}" alt="{{ $service->name }}" 
                                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700 ease-out">
                            <div class="absolute top-3.5 left-3.5 bg-[#FDFBF7]/95 text-[#18231D] text-[10px] uppercase font-semibold tracking-wider px-3 py-1 rounded-full backdrop-blur-xs border border-[#DFD2BC]">
                                {{ $service->category->name ?? 'Sanctuary' }}
                            </div>
                            <div class="absolute bottom-3.5 right-3.5 bg-[#141A16]/90 border border-[#CFA96E]/40 text-[#E6CB9A] text-[11px] font-medium px-3 py-1 rounded-full">
                                {{ $service->duration_minutes }} Mins
                            </div>
                        </div>

                        <div class="space-y-3">
                            <h3 class="font-serif-luxury text-2xl text-[#18231D] group-hover:text-[#8E6A34] transition-colors">
                                {{ $service->name }}
                            </h3>
                            <p class="text-xs text-[#525A53] font-light leading-relaxed line-clamp-3">
                                {{ $service->tagline ?? $service->description }}
                            </p>

                            <!-- Aroma Notes Pills -->
                            @if(!empty($service->aroma_pairings))
                                <div class="flex flex-wrap gap-1.5 pt-1">
                                    @foreach(array_slice($service->aroma_pairings, 0, 2) as $aroma)
                                        <span class="text-[10px] uppercase tracking-wider bg-[#EAE0D0] text-[#234033] px-2.5 py-0.5 rounded-full border border-[#DFD2BC] font-medium">
                                            {{ $aroma }}
                                        </span>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </div>

                    <div class="mt-6 pt-5 border-t border-[#EFE6D8] flex items-center justify-between">
                        <div>
                            <span class="text-[10px] uppercase tracking-wider text-[#626A63] block">Investment</span>
                            <span class="font-serif-luxury text-xl font-semibold text-[#18231D]">
                                ৳ {{ number_format($service->price) }}
                            </span>
                        </div>
                        <div class="flex items-center gap-2">
                            <a href="{{ route('services.show', $service->slug) }}" 
                               class="btn-luxury-outline px-4 py-2 rounded-full text-[11px] uppercase tracking-wider font-semibold">
                                Details
                            </a>
                            <a href="{{ route('booking.index') }}?service_id={{ $service->id }}" 
                               class="btn-luxury-forest px-5 py-2 rounded-full text-[11px] uppercase tracking-wider font-semibold">
                                Book
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- 3. The 5-Phase Aurelia Treatment Protocol -->
        <section class="py-16 sm:py-20 border-t border-b border-[#E3D7C4]">
            <div class="space-y-12">
                <div class="text-center max-w-2xl mx-auto space-y-3">
                    <span class="pill-sanctuary">The Guest Experience</span>
                    <h2 class="font-serif-luxury text-3xl sm:text-4xl text-[#171513]">
                        The Five-Phase Ritual Architecture
                    </h2>
                    <p class="text-xs sm:text-sm text-[#57534E] font-light">
                        Every appointment at Aurelia follows a deliberate rhythm designed to progressively quiet the nervous system.
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-5 gap-6">
                    <div class="p-6 rounded-3xl bg-white border border-[#E3D7C4] shadow-xs space-y-3">
                        <span class="w-8 h-8 rounded-full bg-[#EAE0D0] text-[#B49464] flex items-center justify-center text-xs font-mono font-bold">01</span>
                        <h4 class="font-serif-luxury text-lg text-[#171513]">Arrival &amp; Foot Cleansing</h4>
                        <p class="text-xs text-[#57534E] font-light leading-relaxed">
                            Warm rose petal and mineral salt foot wash with welcome herbal white tea to mark the transition from outside rush to sanctuary calm.
                        </p>
                    </div>

                    <div class="p-6 rounded-3xl bg-white border border-[#E3D7C4] shadow-xs space-y-3">
                        <span class="w-8 h-8 rounded-full bg-[#EAE0D0] text-[#B49464] flex items-center justify-center text-xs font-mono font-bold">02</span>
                        <h4 class="font-serif-luxury text-lg text-[#171513]">Diagnostic Dialogue</h4>
                        <p class="text-xs text-[#57534E] font-light leading-relaxed">
                            A confidential consultation mapping physical tension, pressure sensitivity, and custom organic aromatherapy oil selection.
                        </p>
                    </div>

                    <div class="p-6 rounded-3xl bg-white border border-[#E3D7C4] shadow-xs space-y-3">
                        <span class="w-8 h-8 rounded-full bg-[#EAE0D0] text-[#B49464] flex items-center justify-center text-xs font-mono font-bold">03</span>
                        <h4 class="font-serif-luxury text-lg text-[#171513]">Master Treatment</h4>
                        <p class="text-xs text-[#57534E] font-light leading-relaxed">
                            Continuous, unhurried bodywork or facial therapy delivered on heated contour beds in acoustic candlelit suites.
                        </p>
                    </div>

                    <div class="p-6 rounded-3xl bg-white border border-[#E3D7C4] shadow-xs space-y-3">
                        <span class="w-8 h-8 rounded-full bg-[#EAE0D0] text-[#B49464] flex items-center justify-center text-xs font-mono font-bold">04</span>
                        <h4 class="font-serif-luxury text-lg text-[#171513]">Warm Herbal Towel Wrap</h4>
                        <p class="text-xs text-[#57534E] font-light leading-relaxed">
                            Steamed eucalyptus and lavender compresses gently applied to feet, neck, and hands to lock in deep botanical hydration.
                        </p>
                    </div>

                    <div class="p-6 rounded-3xl bg-white border border-[#E3D7C4] shadow-xs space-y-3">
                        <span class="w-8 h-8 rounded-full bg-[#EAE0D0] text-[#B49464] flex items-center justify-center text-xs font-mono font-bold">05</span>
                        <h4 class="font-serif-luxury text-lg text-[#171513]">Grounding Aftercare</h4>
                        <p class="text-xs text-[#57534E] font-light leading-relaxed">
                            Unrushed recovery in our relaxation lounge with cold-pressed ginger-honey elixir and artisanal dates before departure.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- 4. Certified Organic Botanicals & Precious Elements -->
        <section class="space-y-12">
            <div class="text-center max-w-2xl mx-auto space-y-3">
                <span class="pill-sanctuary">Formulation Integrity</span>
                <h2 class="font-serif-luxury text-3xl sm:text-4xl text-[#171513]">
                    Pure Botanicals &amp; Precious Elements
                </h2>
                <p class="text-xs sm:text-sm text-[#57534E] font-light">
                    Every elixir, oil, and scrub applied to your skin is strictly free from synthetic fragrance, parabens, and mineral petroleum.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                <div class="p-7 rounded-3xl bg-white border border-[#E3D7C4] shadow-xs text-center space-y-3">
                    <div class="w-16 h-16 mx-auto rounded-full bg-[#F4EEE4] border border-[#E3D7C4] flex items-center justify-center text-2xl">
                        🌹
                    </div>
                    <h4 class="font-serif-luxury text-xl text-[#171513]">Bulgarian Rose Otto</h4>
                    <p class="text-xs text-[#57534E] font-light leading-relaxed">
                        Steam-distilled from freshly hand-picked petals. Rebalances cellular pH, combats oxidative stress, and soothes sensitive skin.
                    </p>
                </div>

                <div class="p-7 rounded-3xl bg-white border border-[#E3D7C4] shadow-xs text-center space-y-3">
                    <div class="w-16 h-16 mx-auto rounded-full bg-[#F4EEE4] border border-[#E3D7C4] flex items-center justify-center text-2xl">
                        🌋
                    </div>
                    <h4 class="font-serif-luxury text-xl text-[#171513]">Himalayan Basalt Stone</h4>
                    <p class="text-xs text-[#57534E] font-light leading-relaxed">
                        Rich in natural iron and magnesium. Retains gentle thermal energy to penetrate 4–5 cm into deep myofascial tissue.
                    </p>
                </div>

                <div class="p-7 rounded-3xl bg-white border border-[#E3D7C4] shadow-xs text-center space-y-3">
                    <div class="w-16 h-16 mx-auto rounded-full bg-[#F4EEE4] border border-[#E3D7C4] flex items-center justify-center text-2xl">
                        ✨
                    </div>
                    <h4 class="font-serif-luxury text-xl text-[#171513]">24K Colloidal Gold</h4>
                    <p class="text-xs text-[#57534E] font-light leading-relaxed">
                        Micro-fine bioactive gold flakes paired with marine collagen to accelerate cellular regeneration and restore radiance.
                    </p>
                </div>

                <div class="p-7 rounded-3xl bg-white border border-[#E3D7C4] shadow-xs text-center space-y-3">
                    <div class="w-16 h-16 mx-auto rounded-full bg-[#F4EEE4] border border-[#E3D7C4] flex items-center justify-center text-2xl">
                        🌿
                    </div>
                    <h4 class="font-serif-luxury text-xl text-[#171513]">Wild French Lavender</h4>
                    <p class="text-xs text-[#57534E] font-light leading-relaxed">
                        High-altitude Provence lavender known for exceptional linalool content that downregulates cortisol and induces deep calm.
                    </p>
                </div>
            </div>
        </section>

        <!-- 5. Treatment Room Comforts & Suite Amenities -->
        <section class="bg-white rounded-3xl p-8 sm:p-12 border border-[#E3D7C4] shadow-xs space-y-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                <div class="lg:col-span-5 space-y-4">
                    <span class="pill-sanctuary">Suite Architecture</span>
                    <h3 class="font-serif-luxury text-2xl sm:text-3xl text-[#171513]">
                        Private Candlelit Treatment Suites
                    </h3>
                    <p class="text-xs sm:text-sm text-[#57534E] font-light leading-relaxed">
                        Every suite at Aurelia is an isolated sanctuary designed for uninterrupted stillness. We believe physical relaxation requires complete acoustic, olfactory, and thermal comfort.
                    </p>
                    <ul class="space-y-2.5 text-xs text-[#57534E] font-light pt-2">
                        <li class="flex items-center gap-2.5">
                            <span class="w-1.5 h-1.5 rounded-full bg-[#B49464]"></span>
                            <span><strong>Acoustic Isolation:</strong> Double-wall sound insulation to eliminate exterior noise.</span>
                        </li>
                        <li class="flex items-center gap-2.5">
                            <span class="w-1.5 h-1.5 rounded-full bg-[#B49464]"></span>
                            <span><strong>Heated Ergonomic Beds:</strong> Memory foam contouring with adjustable warmth zones.</span>
                        </li>
                        <li class="flex items-center gap-2.5">
                            <span class="w-1.5 h-1.5 rounded-full bg-[#B49464]"></span>
                            <span><strong>En-Suite Rainforest Showers:</strong> Private rainfall shower with organic botanical amenities.</span>
                        </li>
                        <li class="flex items-center gap-2.5">
                            <span class="w-1.5 h-1.5 rounded-full bg-[#B49464]"></span>
                            <span><strong>Dyson Hair Amenities:</strong> Complete luxury grooming tools for effortless post-treatment care.</span>
                        </li>
                    </ul>
                </div>

                <div class="lg:col-span-7 grid grid-cols-2 gap-4">
                    <div class="rounded-2xl overflow-hidden h-48 sm:h-56 border border-[#E3D7C4] shadow-sm">
                        <img src="{{ asset('images/services/spa.jpg') }}" alt="Private Treatment Suite" class="w-full h-full object-cover">
                    </div>
                    <div class="rounded-2xl overflow-hidden h-48 sm:h-56 border border-[#E3D7C4] shadow-sm">
                        <img src="{{ asset('images/home/candleroom-1.jpg') }}" alt="Day Spa Hot Stone Ambiance" class="w-full h-full object-cover">
                    </div>
                </div>
            </div>
        </section>

        <!-- 6. Treatment Frequently Asked Questions -->
        <section class="space-y-10">
            <div class="text-center max-w-2xl mx-auto space-y-3">
                <span class="pill-sanctuary">Guest Guidance</span>
                <h2 class="font-serif-luxury text-3xl sm:text-4xl text-[#171513]">
                    Treatment FAQs &amp; Preparation
                </h2>
                <p class="text-xs sm:text-sm text-[#57534E] font-light">
                    Everything you need to know before visiting our day spa sanctuary.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 max-w-5xl mx-auto">
                <div class="p-6 rounded-2xl bg-white border border-[#E3D7C4] space-y-2">
                    <h4 class="font-serif-luxury text-lg text-[#171513]">When should I arrive for my appointment?</h4>
                    <p class="text-xs text-[#57534E] font-light leading-relaxed">
                        We recommend arriving 15 to 20 minutes prior to your scheduled treatment time. This allows you to sip welcome herbal tea, complete your health intake dialogue, change into our plush robes, and decompress without rush.
                    </p>
                </div>

                <div class="p-6 rounded-2xl bg-white border border-[#E3D7C4] space-y-2">
                    <h4 class="font-serif-luxury text-lg text-[#171513]">What should I wear during treatments?</h4>
                    <p class="text-xs text-[#57534E] font-light leading-relaxed">
                        Arrive in whatever feels comfortable. We provide disposable spa garments, organic cotton slippers, and plush bathrobes. During bodywork, our therapists use professional draping techniques so you are comfortably covered at all times.
                    </p>
                </div>

                <div class="p-6 rounded-2xl bg-white border border-[#E3D7C4] space-y-2">
                    <h4 class="font-serif-luxury text-lg text-[#171513]">Can I request my therapist's pressure level?</h4>
                    <p class="text-xs text-[#57534E] font-light leading-relaxed">
                        Absolutely. Prior to beginning, your specialist will discuss your preferred pressure (gentle Swedish, medium tension release, or firm deep tissue). They will also check in with you during the first few minutes to ensure optimal comfort.
                    </p>
                </div>

                <div class="p-6 rounded-2xl bg-white border border-[#E3D7C4] space-y-2">
                    <h4 class="font-serif-luxury text-lg text-[#171513]">What if I have allergies or sensitive skin?</h4>
                    <p class="text-xs text-[#57534E] font-light leading-relaxed">
                        All our oils and facial formulations are hypoallergenic and 100% botanical. Please note any skin sensitivities or allergies on your intake card, and your specialist will curate a fragrance-free sweet almond or jojoba oil blend.
                    </p>
                </div>
            </div>
        </section>

        <!-- 7. Booking Invitation -->
        <div class="p-10 sm:p-14 rounded-3xl bg-[#141A16] border border-[#CFA96E]/35 text-[#FDFBF7] text-center max-w-4xl mx-auto space-y-4 shadow-[0_24px_60px_rgba(12,18,14,0.28)]">
            <span class="text-xs uppercase tracking-widest text-[#CFA96E] font-semibold block">Begin Your Restoration</span>
            <h3 class="font-serif-luxury text-3xl sm:text-4xl font-light text-[#FDFBF7]">Experience the Healing Power of Aurelia</h3>
            <p class="text-sm text-[#C2CCC5] font-light max-w-xl mx-auto leading-relaxed">
                Reserve your private massage suite, radiant facial, or hydrothermal bath pass online with instant slot confirmation.
            </p>
            <div class="pt-4 flex flex-wrap items-center justify-center gap-4">
                <a href="{{ route('booking.index') }}" class="btn-luxury-gold inline-flex items-center gap-2 px-8 py-4 rounded-full text-xs uppercase tracking-widest">
                    <span>Book Treatment Online</span>
                    <svg class="w-4 h-4 text-[#141A16]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                </a>
                <a href="{{ route('contact') }}" class="inline-flex items-center gap-2 px-8 py-4 rounded-full border border-[#CFA96E]/45 hover:bg-[#CFA96E]/15 text-[#E6CB9A] text-xs uppercase tracking-widest font-medium transition duration-300">
                    <span>Speak with Concierge</span>
                </a>
            </div>
        </div>

    </div>
</div>
@endsection

@push('scripts')
<script>
    (function() {
        const searchInput = document.getElementById('ritual-search-input');
        const cards = document.querySelectorAll('.ritual-card');
        if (!searchInput) return;

        searchInput.addEventListener('input', function(e) {
            const query = e.target.value.toLowerCase().trim();
            cards.forEach(card => {
                const name = card.getAttribute('data-name') || '';
                const cat = card.getAttribute('data-category') || '';
                const desc = card.getAttribute('data-desc') || '';
                if (name.includes(query) || cat.includes(query) || desc.includes(query)) {
                    card.style.display = 'flex';
                } else {
                    card.style.display = 'none';
                }
            });
        });
    })();
</script>
@endpush