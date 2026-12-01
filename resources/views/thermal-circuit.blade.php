@extends('layouts.app')

@section('title', 'The 6-Pool Thermal Circuit — AURELIA Sanctuary')
@section('meta_description', 'Discover the 6 subterranean thermal chambers of Aurelia: Caldarium, Frigidarium, Tepidarium, Flotarium, Laconicum and Balneum.')

@section('content')
<div class="bg-[#F4EEE4] text-[#2E2925] font-sans">
    
    <!-- 1. Header Banner -->
    <section class="py-24 border-b border-[#DFD2BC] bg-[#EAE0D0] relative overflow-hidden">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-5 relative z-10">
            <span class="pill-sanctuary">
                Hydrothermal Restoration
            </span>
            <h1 class="font-serif-luxury text-4xl sm:text-6xl font-normal text-[#171513] tracking-tight leading-tight">
                The 6-Pool Thermal Circuit
            </h1>
            <p class="text-base sm:text-lg text-[#57534E] max-w-3xl mx-auto font-light leading-relaxed">
                Step into a quiet subterranean labyrinth constructed from Swiss Valser quartzite and raw basalt. Move unhurried between varying water temperatures to induce deep vascular exercise, muscular calm, and mental stillness.
            </p>
            <div class="pt-4 flex flex-wrap items-center justify-center gap-4">
                <a href="{{ route('booking.index') }}?service_slug=thermal-circuit" class="btn-luxury-forest px-8 py-4 rounded-full text-xs uppercase tracking-[0.18em] font-semibold">
                    Reserve Bath Circuit Pass (৳ 4,500)
                </a>
                <a href="#protocol" class="btn-luxury-outline px-8 py-4 rounded-full text-xs uppercase tracking-[0.16em] font-semibold">
                    View 90-Min Sequence
                </a>
            </div>
        </div>
    </section>

    <!-- 2. The 6 Detailed Bath Chambers -->
    <section class="py-24 border-b border-[#DFD2BC] bg-[#F4EEE4]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-16">
            
            <div class="text-center max-w-2xl mx-auto space-y-3">
                <span class="pill-sanctuary">Six Thermal Sanctuaries</span>
                <h2 class="font-serif-luxury text-3xl sm:text-4xl text-[#171513]">
                    Six Calibrated Hydrothermal Chambers
                </h2>
                <p class="text-xs sm:text-sm text-[#57534E] font-light">
                    Each subterranean bath is thermally and mineralogically engineered for targeted physiological responses.
                </p>
            </div>

            <!-- 1. Caldarium -->
            <div class="card-sanctuary rounded-3xl p-8 sm:p-10 grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                <div class="lg:col-span-5 relative h-72 rounded-2xl overflow-hidden shadow-md">
                    <img src="{{ asset('images/sanctuary/caldarium-pool.jpg') }}" alt="Caldarium Hot Bath" class="w-full h-full object-cover">
                    <div class="absolute top-4 left-4 px-3 py-1 rounded-full bg-white/90 text-[#221E1B] text-xs font-medium backdrop-blur-xs shadow-xs">
                        40°C &bull; Caldarium
                    </div>
                </div>
                <div class="lg:col-span-7 space-y-4">
                    <span class="text-[10px] uppercase tracking-widest text-[#C2785C] font-semibold block">Chamber I &bull; Hot Mineral Immersion</span>
                    <h3 class="font-serif-luxury text-3xl font-normal text-[#171513]">The Caldarium Hot Springs</h3>
                    <p class="text-sm text-[#57534E] leading-relaxed font-light">
                        Steaming thermal bath infused with Icelandic volcanic salts. The gentle heat increases peripheral circulation, softens chronic postural tension in the trapezius and lumbar regions, and initiates systemic cellular relaxation.
                    </p>
                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-4 pt-4 border-t border-[#F5F1EB] text-xs text-[#78716C]">
                        <div><strong class="text-[#171513]">Recommended:</strong> 15–20 Mins</div>
                        <div><strong class="text-[#171513]">Aroma:</strong> Bergamot &amp; Sage</div>
                        <div><strong class="text-[#171513]">Target:</strong> Muscular Knots</div>
                    </div>
                </div>
            </div>

            <!-- 2. Frigidarium -->
            <div class="card-sanctuary rounded-3xl p-8 sm:p-10 grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                <div class="lg:col-span-5 relative h-72 rounded-2xl overflow-hidden shadow-md">
                    <img src="{{ asset('images/sanctuary/cold-plunge.jpg') }}" alt="Frigidarium Cold Plunge" class="w-full h-full object-cover">
                    <div class="absolute top-4 left-4 px-3 py-1 rounded-full bg-white/90 text-[#221E1B] text-xs font-medium backdrop-blur-xs shadow-xs">
                        10°C &bull; Frigidarium
                    </div>
                </div>
                <div class="lg:col-span-7 space-y-4">
                    <span class="text-[10px] uppercase tracking-widest text-[#5F6F52] font-semibold block">Chamber II &bull; Glacial Vitality</span>
                    <h3 class="font-serif-luxury text-3xl font-normal text-[#171513]">The Glacial Frigidarium</h3>
                    <p class="text-sm text-[#57534E] leading-relaxed font-light">
                        Glacial immersion pool with continuous filtration. Instant vasoconstriction forces oxygenated blood into deep vital organs, prompting a natural surge in neuro-alertness and vagal tone recalibration.
                    </p>
                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-4 pt-4 border-t border-[#F5F1EB] text-xs text-[#78716C]">
                        <div><strong class="text-[#171513]">Recommended:</strong> 1–3 Mins</div>
                        <div><strong class="text-[#171513]">Aroma:</strong> Alpine Pine</div>
                        <div><strong class="text-[#171513]">Target:</strong> Endorphin Surge</div>
                    </div>
                </div>
            </div>

            <!-- 3. Tepidarium -->
            <div class="card-sanctuary rounded-3xl p-8 sm:p-10 grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                <div class="lg:col-span-5 relative h-72 rounded-2xl overflow-hidden shadow-md">
                    <img src="{{ asset('images/sanctuary/tepidarium-lounge.jpg') }}" alt="Tepidarium Warm Equilibrium" class="w-full h-full object-cover">
                    <div class="absolute top-4 left-4 px-3 py-1 rounded-full bg-white/90 text-[#221E1B] text-xs font-medium backdrop-blur-xs shadow-xs">
                        36°C &bull; Tepidarium
                    </div>
                </div>
                <div class="lg:col-span-7 space-y-4">
                    <span class="text-[10px] uppercase tracking-widest text-[#B49464] font-semibold block">Chamber III &bull; Neutral Homeostasis</span>
                    <h3 class="font-serif-luxury text-3xl font-normal text-[#171513]">The Neutral Tepidarium</h3>
                    <p class="text-sm text-[#57534E] leading-relaxed font-light">
                        Calibrated exactly to standard human body temperature. Floating in this equilibrium pool creates a feeling of weightlessness where sensory input stabilizes and autonomic heart rate downshifts into parasympathetic calm.
                    </p>
                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-4 pt-4 border-t border-[#F5F1EB] text-xs text-[#78716C]">
                        <div><strong class="text-[#171513]">Recommended:</strong> Unlimited</div>
                        <div><strong class="text-[#171513]">Aroma:</strong> French Lavender</div>
                        <div><strong class="text-[#171513]">Target:</strong> Autonomic Calm</div>
                    </div>
                </div>
            </div>

            <!-- 4. Flotarium Salt Sanctuary -->
            <div class="card-sanctuary rounded-3xl p-8 sm:p-10 grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                <div class="lg:col-span-5 relative h-72 rounded-2xl overflow-hidden shadow-md">
                    <img src="{{ asset('images/sanctuary/flotarium-water.jpg') }}" alt="Flotarium Salt Pool" class="w-full h-full object-cover">
                    <div class="absolute top-4 left-4 px-3 py-1 rounded-full bg-white/90 text-[#221E1B] text-xs font-medium backdrop-blur-xs shadow-xs">
                        36°C &bull; Dead Sea Salt
                    </div>
                </div>
                <div class="lg:col-span-7 space-y-4">
                    <span class="text-[10px] uppercase tracking-widest text-[#78716C] font-semibold block">Chamber IV &bull; Zero-Gravity Floating</span>
                    <h3 class="font-serif-luxury text-3xl font-normal text-[#171513]">The Salt Flotarium</h3>
                    <p class="text-sm text-[#57534E] leading-relaxed font-light">
                        High-density Dead Sea salt pool with over 800kg of medical magnesium sulfate. Allows effortless zero-gravity floating on top of the water without effort, lifting all compressional gravity load off every spinal disc and joint.
                    </p>
                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-4 pt-4 border-t border-[#F5F1EB] text-xs text-[#78716C]">
                        <div><strong class="text-[#171513]">Recommended:</strong> 25 Mins</div>
                        <div><strong class="text-[#171513]">Mineral:</strong> Magnesium Sulfate</div>
                        <div><strong class="text-[#171513]">Atmosphere:</strong> Acoustic Calm &amp; Stillness</div>
                    </div>
                </div>
            </div>

            <!-- 5. Laconicum & Vaporarium -->
            <div class="card-sanctuary rounded-3xl p-8 sm:p-10 grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                <div class="lg:col-span-5 relative h-72 rounded-2xl overflow-hidden shadow-md">
                    <img src="{{ asset('images/sanctuary/herbal-steam.jpg') }}" alt="Herbal Laconicum & Vaporarium" class="w-full h-full object-cover">
                    <div class="absolute top-4 left-4 px-3 py-1 rounded-full bg-white/90 text-[#221E1B] text-xs font-medium backdrop-blur-xs shadow-xs">
                        45°C &bull; Herbal Vaporarium
                    </div>
                </div>
                <div class="lg:col-span-7 space-y-4">
                    <span class="text-[10px] uppercase tracking-widest text-[#5F6F52] font-semibold block">Chamber V &bull; Respiratory Detoxification</span>
                    <h3 class="font-serif-luxury text-3xl font-normal text-[#171513]">The Herbal Laconicum</h3>
                    <p class="text-sm text-[#57534E] leading-relaxed font-light">
                        Subterranean stone steam cavern saturated with pure steam-distilled blue gum eucalyptus and mountain rosemary vapor. Opens bronchial passages, cleanses skin pores of micro-impurities, and eases respiratory tension.
                    </p>
                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-4 pt-4 border-t border-[#F5F1EB] text-xs text-[#78716C]">
                        <div><strong class="text-[#171513]">Recommended:</strong> 15 Mins</div>
                        <div><strong class="text-[#171513]">Botanical:</strong> Blue Gum Eucalyptus</div>
                        <div><strong class="text-[#171513]">Target:</strong> Bronchial Clearing</div>
                    </div>
                </div>
            </div>

            <!-- 6. Balneum Waterfall -->
            <div class="card-sanctuary rounded-3xl p-8 sm:p-10 grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                <div class="lg:col-span-5 relative h-72 rounded-2xl overflow-hidden shadow-md">
                    <img src="{{ asset('images/sanctuary/obsidian-pool.jpg') }}" alt="Obsidian Balneum Hydro-Massage Waterfall" class="w-full h-full object-cover">
                    <div class="absolute top-4 left-4 px-3 py-1 rounded-full bg-white/90 text-[#221E1B] text-xs font-medium backdrop-blur-xs shadow-xs">
                        34°C &bull; Hydro-Massage
                    </div>
                </div>
                <div class="lg:col-span-7 space-y-4">
                    <span class="text-[10px] uppercase tracking-widest text-[#B49464] font-semibold block">Chamber VI &bull; Cervical Hydro-Therapy</span>
                    <h3 class="font-serif-luxury text-3xl font-normal text-[#171513]">The Obsidian Balneum</h3>
                    <p class="text-sm text-[#57534E] leading-relaxed font-light">
                        Curved basalt pool featuring natural pressurized thermal cascades and underwater jet benches. Position your shoulders beneath the mineral waterfalls to break up deep neck, scapular, and spinal muscular tightness.
                    </p>
                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-4 pt-4 border-t border-[#F5F1EB] text-xs text-[#78716C]">
                        <div><strong class="text-[#171513]">Recommended:</strong> 15–20 Mins</div>
                        <div><strong class="text-[#171513]">Water:</strong> Thermal Mineral Waterfall</div>
                        <div><strong class="text-[#171513]">Target:</strong> Neck &amp; Trapezius Relief</div>
                    </div>
                </div>
            </div>

        </div>
    </section>

    <!-- 3. Protocol & Booking CTA -->
    <section id="protocol" class="py-20 border-b border-[#DFD2BC] bg-[#EAE0D0]">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-8">
            <span class="pill-sanctuary">
                Recommended Pathway
            </span>
            <h2 class="font-serif-luxury text-3xl sm:text-4xl font-normal text-[#171513]">
                The 90-Minute Signature Thermal Protocol
            </h2>
            <div class="grid grid-cols-1 sm:grid-cols-4 gap-4 text-left">
                <div class="p-5 rounded-2xl bg-white border border-[#DFD2BC] shadow-xs">
                    <span class="text-[#C2785C] font-semibold text-xs block mb-1">01. Warmth</span>
                    <h4 class="font-serif-luxury font-normal text-[#171513] text-lg">Caldarium &bull; 20m</h4>
                    <p class="text-xs text-[#78716C] mt-1 font-light">Dilate vessels and soften muscular tension.</p>
                </div>
                <div class="p-5 rounded-2xl bg-white border border-[#DFD2BC] shadow-xs">
                    <span class="text-[#5F6F52] font-semibold text-xs block mb-1">02. Contrast</span>
                    <h4 class="font-serif-luxury font-normal text-[#171513] text-lg">Frigidarium &bull; 2m</h4>
                    <p class="text-xs text-[#78716C] mt-1 font-light">Vascular constriction and natural endorphin awakening.</p>
                </div>
                <div class="p-5 rounded-2xl bg-white border border-[#DFD2BC] shadow-xs">
                    <span class="text-[#B49464] font-semibold text-xs block mb-1">03. Weightless</span>
                    <h4 class="font-serif-luxury font-normal text-[#171513] text-lg">Flotarium &bull; 25m</h4>
                    <p class="text-xs text-[#78716C] mt-1 font-light">Zero gravity spinal unloading in warm magnesium.</p>
                </div>
                <div class="p-5 rounded-2xl bg-white border border-[#DFD2BC] shadow-xs">
                    <span class="text-[#221E1B] font-semibold text-xs block mb-1">04. Balance</span>
                    <h4 class="font-serif-luxury font-normal text-[#171513] text-lg">Tepidarium &bull; 25m</h4>
                    <p class="text-xs text-[#78716C] mt-1 font-light">Deep calm recovery with artisan botanical tea.</p>
                </div>
            </div>

            <div class="pt-4">
                <a href="{{ route('booking.index') }}?service_slug=thermal-circuit" 
                   class="btn-luxury-forest inline-flex items-center gap-3 px-8 py-4 rounded-full text-xs uppercase tracking-[0.18em] font-semibold">
                    <span>Reserve Your Thermal Pass (৳ 4,500)</span>
                    <svg class="w-4 h-4 text-[#E6CB9A]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                </a>
            </div>
        </div>
    </section>

    <!-- 4. The Biological Science of Hydrothermal Contrasting -->
    <section class="py-20 border-b border-[#DFD2BC] bg-[#EAE0D0]/65">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
            <div class="text-center space-y-3">
                <span class="pill-sanctuary">Physiology</span>
                <h2 class="font-serif-luxury text-3xl sm:text-4xl text-[#171513]">
                    The Science of Hydrothermal Contrasting
                </h2>
                <p class="text-xs sm:text-sm text-[#57534E] font-light max-w-xl mx-auto">
                    Alternating between heat and cold is not merely pleasant — it is a clinically proven methodology for systemic biological recalibration.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="p-6 rounded-3xl bg-[#F4EEE4] border border-[#DFD2BC] space-y-3">
                    <span class="text-xs font-mono font-bold text-[#C2785C] uppercase tracking-wider block">Stage 1 &bull; Heat Shock</span>
                    <h4 class="font-serif-luxury text-xl text-[#171513]">Vascular Dilation &amp; HSP90</h4>
                    <p class="text-xs text-[#57534E] font-light leading-relaxed">
                        In the 40°C Caldarium, blood vessels expand up to 40%. The body manufactures heat shock proteins that repair damaged cellular structures and flush metabolic lactic acid.
                    </p>
                </div>

                <div class="p-6 rounded-3xl bg-[#F4EEE4] border border-[#DFD2BC] space-y-3">
                    <span class="text-xs font-mono font-bold text-[#5F6F52] uppercase tracking-wider block">Stage 2 &bull; Cold Shock</span>
                    <h4 class="font-serif-luxury text-xl text-[#171513]">Vasoconstriction &amp; Dopamine</h4>
                    <p class="text-xs text-[#57534E] font-light leading-relaxed">
                        Submerging in the 10°C Frigidarium triggers rapid vascular contraction, pumping fresh oxygenated blood to vital organs. Baseline dopamine rises by 250% for hours afterward.
                    </p>
                </div>

                <div class="p-6 rounded-3xl bg-[#F4EEE4] border border-[#DFD2BC] space-y-3">
                    <span class="text-xs font-mono font-bold text-[#B49464] uppercase tracking-wider block">Stage 3 &bull; Neutral Float</span>
                    <h4 class="font-serif-luxury text-xl text-[#171513]">Zero Gravity Decompression</h4>
                    <p class="text-xs text-[#57534E] font-light leading-relaxed">
                        800kg of medical magnesium sulfate in the Flotarium allows true zero-gravity spinal floating. Disc compression vanishes, joint inflammation recedes, and brainwaves shift to Theta.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- 5. Visiting Guidelines & FAQs -->
    <section class="py-20 bg-[#F4EEE4]">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
            <div class="text-center space-y-3">
                <span class="pill-sanctuary">Guest Preparation</span>
                <h2 class="font-serif-luxury text-3xl sm:text-4xl text-[#171513]">
                    Thermal Circuit FAQs &amp; Etiquette
                </h2>
                <p class="text-xs sm:text-sm text-[#57534E] font-light">
                    Guidelines to ensure total tranquility and comfort during your hydrotherapy visit.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="p-6 rounded-2xl bg-white border border-[#DFD2BC] space-y-2">
                    <h4 class="font-serif-luxury text-lg text-[#171513]">What should I bring with me?</h4>
                    <p class="text-xs text-[#57534E] font-light leading-relaxed">
                        Just your swimwear. Aurelia provides plush Turkish cotton bathrobes, nonslip thermal slippers, fresh towels, RFID lockers, and luxury shower amenities including organic shampoos.
                    </p>
                </div>

                <div class="p-6 rounded-2xl bg-white border border-[#DFD2BC] space-y-2">
                    <h4 class="font-serif-luxury text-lg text-[#171513]">Can I combine the Circuit with a Massage?</h4>
                    <p class="text-xs text-[#57534E] font-light leading-relaxed">
                        Yes, this is our most recommended sequence. Relaxing in the warm mineral waters for 45 minutes pre-treatment softens muscular fascia, allowing your therapist's strokes to penetrate deeper with less effort.
                    </p>
                </div>

                <div class="p-6 rounded-2xl bg-white border border-[#DFD2BC] space-y-2">
                    <h4 class="font-serif-luxury text-lg text-[#171513]">Is the water sanitized and fresh?</h4>
                    <p class="text-xs text-[#57534E] font-light leading-relaxed">
                        Every bath is continuously circulated through hospital-grade dual UV sterilization, active carbon filtration, and natural quartz sand without heavy chlorine odors or skin irritation.
                    </p>
                </div>

                <div class="p-6 rounded-2xl bg-white border border-[#DFD2BC] space-y-2">
                    <h4 class="font-serif-luxury text-lg text-[#171513]">What is the atmosphere inside the baths?</h4>
                    <p class="text-xs text-[#57534E] font-light leading-relaxed">
                        The entire subterranean circuit is an acoustic sanctuary. We maintain a whisper-only policy. Mobile phones and cameras are strictly checked into lockers to protect guest privacy and absolute peace.
                    </p>
                </div>
            </div>
        </div>
    </section>

</div>
@endsection