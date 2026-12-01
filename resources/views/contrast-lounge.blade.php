@extends('layouts.app')

@section('title', 'Nordic Contrast Lounge & Biohacking Recovery — AURELIA Sanctuary')
@section('meta_description', 'Experience the Nordic contrast tradition at Aurelia. Alternate between an 85°C Finnish dry cedar sauna and sub-zero glacial ice plunges with guided breathwork.')

@section('content')
<div class="bg-[#F4EEE4] text-[#2E2925] font-sans">
    
    <!-- 1. Header Banner -->
    <section class="py-24 border-b border-[#DFD2BC] bg-[#EAE0D0] relative overflow-hidden">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-5 relative z-10">
            <span class="pill-sanctuary">
                The Nordic Tradition
            </span>
            <h1 class="font-serif-luxury text-4xl sm:text-6xl font-normal text-[#171513] tracking-tight leading-tight">
                Nordic Contrast Suite &amp; Recovery Lounge
            </h1>
            <p class="text-base sm:text-lg text-[#57534E] max-w-3xl mx-auto font-light leading-relaxed">
                Alternate between an 85°C Finnish cedarwood sauna and 3°C glacial cold plunges with guided box breathwork. A sacred ritual to clear systemic inflammation, reset vagal tone, and awaken deep mental calm.
            </p>
            <div class="pt-4 flex flex-wrap items-center justify-center gap-4">
                <a href="{{ route('booking.index') }}?service_slug=nordic-contrast" class="btn-luxury-forest px-8 py-4 rounded-full text-xs uppercase tracking-[0.18em] font-semibold">
                    Book Contrast Session (৳ 3,800)
                </a>
                <a href="#science" class="btn-luxury-outline px-8 py-4 rounded-full text-xs uppercase tracking-[0.16em] font-semibold">
                    The Science of Contrast
                </a>
            </div>
        </div>
    </section>

    <!-- 2. The 3 Primary Pillars -->
    <section class="py-24 border-b border-[#DFD2BC] bg-[#F4EEE4]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
            
            <div class="text-center max-w-2xl mx-auto space-y-3">
                <span class="pill-sanctuary">Polarity Modalities</span>
                <h2 class="font-serif-luxury text-3xl sm:text-4xl text-[#171513]">
                    Fire, Ice &amp; Cellular Restoration
                </h2>
                <p class="text-xs sm:text-sm text-[#57534E] font-light">
                    Engineered according to modern sports science and classical Nordic sauna culture.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                
                <!-- 1. Sauna -->
                <div class="card-sanctuary rounded-3xl overflow-hidden flex flex-col justify-between group shadow-sm">
                    <div>
                        <div class="relative h-60 overflow-hidden">
                            <img src="{{ asset('images/sanctuary/cedar-sauna.jpg') }}" alt="Finnish Cedar Sauna" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                            <div class="absolute top-4 left-4 w-9 h-9 rounded-full bg-white/95 text-[#C2785C] flex items-center justify-center font-serif-luxury font-bold text-sm shadow-sm">
                                01
                            </div>
                            <div class="absolute bottom-4 left-4 px-3 py-1 rounded-full bg-black/60 text-white text-[10px] font-mono backdrop-blur-xs">
                                85°C &bull; Finnish Cedar
                            </div>
                        </div>
                        <div class="p-7 space-y-2.5">
                            <span class="text-[10px] text-[#C2785C] uppercase tracking-wider font-semibold block">Thermogenesis</span>
                            <h3 class="font-serif-luxury text-2xl font-normal text-[#171513]">Finnish Cedar Sauna</h3>
                            <p class="text-xs sm:text-sm text-[#57534E] leading-relaxed font-light">
                                Intense 85°C dry heat triggers heat-shock proteins (HSP90), boosts natural growth hormone, dilates arteries, and releases deep postural tension with aromatic eucalyptus löyly steam.
                            </p>
                        </div>
                    </div>
                    <div class="px-7 pb-6 pt-3 border-t border-[#F5F1EB] text-xs text-[#78716C]">
                        <strong>Target:</strong> 15–20 minutes per cycle
                    </div>
                </div>

                <!-- 2. Ice Plunge -->
                <div class="card-sanctuary rounded-3xl overflow-hidden flex flex-col justify-between group shadow-sm">
                    <div>
                        <div class="relative h-60 overflow-hidden">
                            <img src="{{ asset('images/sanctuary/cold-plunge.jpg') }}" alt="Glacial Cold Plunge" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                            <div class="absolute top-4 left-4 w-9 h-9 rounded-full bg-white/95 text-[#5F6F52] flex items-center justify-center font-serif-luxury font-bold text-sm shadow-sm">
                                02
                            </div>
                            <div class="absolute bottom-4 left-4 px-3 py-1 rounded-full bg-black/60 text-white text-[10px] font-mono backdrop-blur-xs">
                                3°C &bull; Glacial Tub
                            </div>
                        </div>
                        <div class="p-7 space-y-2.5">
                            <span class="text-[10px] text-[#5F6F52] uppercase tracking-wider font-semibold block">Cryotherapy</span>
                            <h3 class="font-serif-luxury text-2xl font-normal text-[#171513]">Glacial Cold Plunge (3°C)</h3>
                            <p class="text-xs sm:text-sm text-[#57534E] leading-relaxed font-light">
                                Continuous filtered ice bath immersion. Induces immediate vasoconstriction and a natural 250% dopamine surge for lasting mental calm, resilience, and laser focus.
                            </p>
                        </div>
                    </div>
                    <div class="px-7 pb-6 pt-3 border-t border-[#F5F1EB] text-xs text-[#78716C]">
                        <strong>Target:</strong> 2–3 minutes per cycle
                    </div>
                </div>

                <!-- 3. Red Light & Compression -->
                <div class="card-sanctuary rounded-3xl overflow-hidden flex flex-col justify-between group shadow-sm">
                    <div>
                        <div class="relative h-60 overflow-hidden">
                            <img src="{{ asset('images/sanctuary/tepidarium-lounge.jpg') }}" alt="Restoration Lounge" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                            <div class="absolute top-4 left-4 w-9 h-9 rounded-full bg-white/95 text-[#B49464] flex items-center justify-center font-serif-luxury font-bold text-sm shadow-sm">
                                03
                            </div>
                            <div class="absolute bottom-4 left-4 px-3 py-1 rounded-full bg-black/60 text-white text-[10px] font-mono backdrop-blur-xs">
                                660nm &amp; 850nm NIR
                            </div>
                        </div>
                        <div class="p-7 space-y-2.5">
                            <span class="text-[10px] text-[#B49464] uppercase tracking-wider font-semibold block">Somatic Rest</span>
                            <h3 class="font-serif-luxury text-2xl font-normal text-[#171513]">Normatec &amp; Red Light</h3>
                            <p class="text-xs sm:text-sm text-[#57534E] leading-relaxed font-light">
                                Sequential pneumatic compression flushes lymphatic metabolic waste while clinical photobiomodulation charges cellular ATP renewal on zero-gravity ergonomic daybeds.
                            </p>
                        </div>
                    </div>
                    <div class="px-7 pb-6 pt-3 border-t border-[#F5F1EB] text-xs text-[#78716C]">
                        <strong>Target:</strong> 30 minutes in private lounge
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- 3. Scientific Mechanisms -->
    <section id="science" class="py-24 border-b border-[#DFD2BC] bg-[#EAE0D0]">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
            <div class="text-center space-y-3">
                <span class="pill-sanctuary">
                    Biological Adaptation
                </span>
                <h2 class="font-serif-luxury text-3xl sm:text-4xl font-normal text-[#171513]">
                    What Happens Within Your Biology
                </h2>
                <p class="text-xs sm:text-sm text-[#57534E] font-light max-w-lg mx-auto">
                    Contrast therapy is deliberate acute hormesis — applying short bursts of natural thermal contrast to unlock long-term cellular vitality.
                </p>
            </div>

            <div class="space-y-4">
                <div class="p-6 rounded-2xl bg-white border border-[#DFD2BC] flex items-start gap-5 shadow-xs">
                    <div class="w-10 h-10 rounded-full bg-[#F4EEE4] text-[#C2785C] flex items-center justify-center font-bold font-serif-luxury text-sm shrink-0 border border-[#DFD2BC]">
                        I
                    </div>
                    <div>
                        <h4 class="font-serif-luxury text-lg font-normal text-[#171513]">Vascular Gymnastics</h4>
                        <p class="text-xs text-[#78716C] mt-1 leading-relaxed font-light">
                            Extreme vasodilation in 85°C heat followed by rapid vasoconstriction in 3°C water acts like a natural pump for your circulatory system, promoting arterial elasticity and flushing trapped cellular debris.
                        </p>
                    </div>
                </div>

                <div class="p-6 rounded-2xl bg-white border border-[#DFD2BC] flex items-start gap-5 shadow-xs">
                    <div class="w-10 h-10 rounded-full bg-[#F4EEE4] text-[#5F6F52] flex items-center justify-center font-bold font-serif-luxury text-sm shrink-0 border border-[#DFD2BC]">
                        II
                    </div>
                    <div>
                        <h4 class="font-serif-luxury text-lg font-normal text-[#171513]">Vagal Tone &amp; Heart Rate Variability</h4>
                        <p class="text-xs text-[#78716C] mt-1 leading-relaxed font-light">
                            Meeting the glacial plunge with slow, controlled nasal box breathing trains your parasympathetic nervous system to remain calm under physiological stress, lowering daily anxiety.
                        </p>
                    </div>
                </div>

                <div class="p-6 rounded-2xl bg-white border border-[#DFD2BC] flex items-start gap-5 shadow-xs">
                    <div class="w-10 h-10 rounded-full bg-[#F4EEE4] text-[#B49464] flex items-center justify-center font-bold font-serif-luxury text-sm shrink-0 border border-[#DFD2BC]">
                        III
                    </div>
                    <div>
                        <h4 class="font-serif-luxury text-lg font-normal text-[#171513]">Mitochondrial Biogenesis</h4>
                        <p class="text-xs text-[#78716C] mt-1 leading-relaxed font-light">
                            Thermal contrast stimulates cellular autophagy and prompts cells to manufacture fresh, efficient mitochondria that generate clean ATP energy, fighting chronic fatigue.
                        </p>
                    </div>
                </div>
            </div>

            <!-- 4-Cycle Recommended Roadmap -->
            <div class="p-8 rounded-3xl bg-white border border-[#DFD2BC] shadow-xs space-y-6">
                <h4 class="font-serif-luxury text-2xl text-[#171513] text-center">
                    The 60-Minute Contrast Sequence
                </h4>
                <div class="grid grid-cols-1 sm:grid-cols-4 gap-4">
                    <div class="p-4 rounded-xl bg-[#F4EEE4] border border-[#DFD2BC] text-center space-y-1">
                        <span class="text-[10px] font-mono font-bold text-[#C2785C] uppercase">Round 1</span>
                        <h5 class="text-sm font-semibold text-[#171513]">15 Mins Sauna</h5>
                        <p class="text-[11px] text-[#78716C]">Awaken core heat &amp; initial sweat.</p>
                    </div>
                    <div class="p-4 rounded-xl bg-[#F4EEE4] border border-[#DFD2BC] text-center space-y-1">
                        <span class="text-[10px] font-mono font-bold text-[#5F6F52] uppercase">Round 2</span>
                        <h5 class="text-sm font-semibold text-[#171513]">2 Mins Ice Plunge</h5>
                        <p class="text-[11px] text-[#78716C]">Box breathing &amp; dopamine spike.</p>
                    </div>
                    <div class="p-4 rounded-xl bg-[#F4EEE4] border border-[#DFD2BC] text-center space-y-1">
                        <span class="text-[10px] font-mono font-bold text-[#C2785C] uppercase">Round 3</span>
                        <h5 class="text-sm font-semibold text-[#171513]">15 Mins Sauna</h5>
                        <p class="text-[11px] text-[#78716C]">Löyly steam &amp; deep fascia release.</p>
                    </div>
                    <div class="p-4 rounded-xl bg-[#F4EEE4] border border-[#DFD2BC] text-center space-y-1">
                        <span class="text-[10px] font-mono font-bold text-[#B49464] uppercase">Round 4</span>
                        <h5 class="text-sm font-semibold text-[#171513]">25 Mins Rest</h5>
                        <p class="text-[11px] text-[#78716C]">Red light therapy &amp; electrolyte tea.</p>
                    </div>
                </div>
            </div>

            <div class="text-center pt-4">
                <a href="{{ route('booking.index') }}?service_slug=nordic-contrast" class="btn-luxury-forest inline-flex items-center gap-3 px-8 py-4 rounded-full text-xs uppercase tracking-[0.18em] font-semibold">
                    <span>Reserve Guided Contrast Session (৳ 3,800)</span>
                    <svg class="w-4 h-4 text-[#E6CB9A]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                </a>
            </div>
        </div>
    </section>

    <!-- 4. Contrast FAQs -->
    <section class="py-20 bg-[#EAE0D0]/65 border-b border-[#DFD2BC]">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
            <div class="text-center space-y-3">
                <span class="pill-sanctuary">Common Questions</span>
                <h2 class="font-serif-luxury text-3xl sm:text-4xl text-[#171513]">
                    Contrast Therapy FAQs
                </h2>
                <p class="text-xs sm:text-sm text-[#57534E] font-light">
                    Everything you need to know about experiencing the hot-cold contrast circuit.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="p-6 rounded-2xl bg-[#F4EEE4] border border-[#DFD2BC] space-y-2">
                    <h4 class="font-serif-luxury text-lg text-[#171513]">I've never done an ice plunge before. Can I do this?</h4>
                    <p class="text-xs text-[#57534E] font-light leading-relaxed">
                        Yes! Our contrast masters guide beginners every second. You can start with just 30 to 60 seconds. With guided breathwork, you will be surprised how quickly the initial shock transforms into intense euphoria.
                    </p>
                </div>

                <div class="p-6 rounded-2xl bg-[#F4EEE4] border border-[#DFD2BC] space-y-2">
                    <h4 class="font-serif-luxury text-lg text-[#171513]">Is contrast therapy safe for everyone?</h4>
                    <p class="text-xs text-[#57534E] font-light leading-relaxed">
                        Contrast is safe for most healthy adults. However, if you are pregnant, have cardiovascular disease, uncontrolled hypertension, or epilepsy, please consult your physician beforehand.
                    </p>
                </div>

                <div class="p-6 rounded-2xl bg-[#F4EEE4] border border-[#DFD2BC] space-y-2">
                    <h4 class="font-serif-luxury text-lg text-[#171513]">Should I end on hot or cold?</h4>
                    <p class="text-xs text-[#57534E] font-light leading-relaxed">
                        To maximize metabolic and brown adipose fat activation, we encourage ending on cold, allowing your body to naturally reheat itself. If deep sleep is your goal, ending with the warm rest lounge is preferred.
                    </p>
                </div>

                <div class="p-6 rounded-2xl bg-[#F4EEE4] border border-[#DFD2BC] space-y-2">
                    <h4 class="font-serif-luxury text-lg text-[#171513]">What amenities are provided in the lounge?</h4>
                    <p class="text-xs text-[#57534E] font-light leading-relaxed">
                        We provide organic electrolyte water, chilled cucumber towels, Joovv clinical red light panels, Normatec recovery boots, and private rain showers with luxury organic botanicals.
                    </p>
                </div>
            </div>
        </div>
    </section>

</div>
@endsection