@extends('layouts.app')

@section('title', 'Architecture, Philosophy & Our Story — AURELIA')
@section('meta_description', 'Aurelia is an architectural sanctuary carved from natural basalt stone and cedar warmth. Dedicated to holistic day spa wellness, restorative touch, and acoustic stillness.')

@section('content')
<div class="bg-[#F4EEE4] text-[#171513] min-h-screen">
    
    <!-- 1. Header Banner -->
    <section class="py-20 sm:py-28 border-b border-[#DFD2BC] relative overflow-hidden bg-[#EAE0D0]/85">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10 space-y-4">
            <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-[#FDFBF7] text-[#8E6A34] text-xs font-semibold uppercase tracking-widest border border-[#DFD2BC] shadow-2xs">
                <span class="w-1.5 h-1.5 rounded-full bg-[#CFA96E] animate-pulse"></span>
                Crafting Timeless Elegance &bull; Architecture of Silence &bull; Holistic Care
            </span>
            <h1 class="font-serif text-4xl sm:text-5xl lg:text-6xl font-light text-[#18231D] tracking-tight leading-tight">
                The Architecture of Silence
            </h1>
            <p class="text-base sm:text-lg text-[#525A53] max-w-2xl mx-auto font-light leading-relaxed">
                Aurelia was born from a desire to escape the sensory overload of modern urban life. An unhurried day spa sanctuary sculpted from natural basalt stone, cedar warmth, and restorative silence.
            </p>
        </div>
    </section>

    <!-- 2. The Architectural Story & Founding Philosophy -->
    <section class="py-20 sm:py-28 bg-[#F4EEE4] border-b border-[#E3D7C4]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-16 items-center">
                <!-- Visual Stone Photo Frame -->
                <div class="relative space-y-6">
                    <div class="relative rounded-3xl overflow-hidden shadow-[0_12px_50px_rgba(23,21,19,0.08)] border border-[#E3D7C4]">
                        <img src="{{ asset('images/resource/insta2.jpg') }}" alt="Aurelia Subterranean Thermal Architecture" class="w-full h-[480px] sm:h-[540px] object-cover">
                        <div class="absolute inset-0 bg-gradient-to-t from-[#171513]/70 via-transparent to-transparent"></div>
                        <div class="absolute bottom-8 left-8 right-8 text-white space-y-1">
                            <span class="text-xs uppercase tracking-widest text-[#B49464] font-semibold block">Acoustic Day Spa Haven</span>
                            <h3 class="font-serif text-2xl sm:text-3xl font-light">Natural Basalt &amp; Cedar Wood</h3>
                            <p class="text-xs text-stone-300 font-light">A tranquil retreat insulated from the hustle of the city</p>
                        </div>
                    </div>
                </div>

                <!-- Text Story -->
                <div class="space-y-6">
                    <span class="text-xs uppercase tracking-widest text-[#B49464] font-semibold block">The Aurelia Philosophy</span>
                    <h2 class="font-serif text-3xl sm:text-4xl font-light text-[#171513] leading-snug">
                        "In true stillness and healing touch, the body remembers how to renew itself."
                    </h2>
                    <div class="w-16 h-0.5 bg-[#B49464]"></div>
                    <div class="space-y-4 text-base text-[#5C554E] leading-relaxed font-sans font-light">
                        <p>
                            Aurelia was established with a singular mission: to provide an uncompromising sanctuary of calm where busy individuals can disconnect from daily pressures and reconnect with their physical and mental well-being.
                        </p>
                        <p>
                            Inspired by European balneotherapy traditions, minimalist Japanese ryokan aesthetics, and modern wellness science, every suite is designed with soundproof walls, heated ergonomic treatment beds, warm amber lighting, and natural aromatic scents.
                        </p>
                        <p>
                            Here, self-care is not a rushed indulgence. It is an intentional, restorative journey—where skilled therapists work with warm volcanic stones, custom cold-pressed botanical oils, and proven massage techniques to melt deep muscular tension and awaken your inner radiance.
                        </p>
                    </div>

                    <!-- Key Sanctuary Stats Grid -->
                    <div class="pt-6 border-t border-[#E3D7C4] grid grid-cols-2 sm:grid-cols-4 gap-6 text-[#171513]">
                        <div>
                            <span class="text-3xl sm:text-4xl font-serif font-light text-[#B49464]">12</span>
                            <span class="text-xs text-[#8C827A] uppercase tracking-wider block mt-1">Private Suites</span>
                        </div>
                        <div>
                            <span class="text-3xl sm:text-4xl font-serif font-light text-[#C2785C]">85°C</span>
                            <span class="text-xs text-[#8C827A] uppercase tracking-wider block mt-1">Cedar Sauna</span>
                        </div>
                        <div>
                            <span class="text-3xl sm:text-4xl font-serif font-light text-[#5F6F52]">100%</span>
                            <span class="text-xs text-[#8C827A] uppercase tracking-wider block mt-1">Pure Botanicals</span>
                        </div>
                        <div>
                            <span class="text-3xl sm:text-4xl font-serif font-light text-[#171513]">14 Max</span>
                            <span class="text-xs text-[#8C827A] uppercase tracking-wider block mt-1">Guests / Hour</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 3. The 5 Core Pillars of Aurelia Rejuvenation -->
    <section class="py-20 sm:py-28 bg-white border-b border-[#E3D7C4]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-16">
            <div class="text-center max-w-3xl mx-auto space-y-3">
                <span class="text-xs uppercase tracking-widest text-[#B49464] font-semibold">Our Guiding Values</span>
                <h2 class="font-serif text-3xl sm:text-4xl font-light text-[#171513]">
                    THE FIVE PILLARS OF AURELIA WELLNESS
                </h2>
                <p class="text-sm text-[#5C554E] font-light leading-relaxed">
                    Every ritual, product, and protocol at Aurelia is rooted in these foundational principles of holistic care.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-5 gap-6">
                <!-- Pillar 1 -->
                <div class="p-6 rounded-3xl bg-[#F4EEE4] border border-[#E3D7C4] space-y-3 hover:border-[#B49464] transition-all duration-300 group">
                    <div class="w-10 h-10 rounded-2xl bg-white border border-[#E3D7C4] flex items-center justify-center text-[#B49464] shadow-2xs group-hover:scale-110 transition-transform">
                        <span class="font-serif font-bold text-sm">01</span>
                    </div>
                    <h4 class="font-serif text-xl font-normal text-[#171513]">Acoustic Stillness</h4>
                    <p class="text-xs text-[#5C554E] font-light leading-relaxed">
                        Acoustically insulated rooms that eliminate traffic and city noise, allowing your nervous system to fully decompress.
                    </p>
                </div>

                <!-- Pillar 2 -->
                <div class="p-6 rounded-3xl bg-[#F4EEE4] border border-[#E3D7C4] space-y-3 hover:border-[#B49464] transition-all duration-300 group">
                    <div class="w-10 h-10 rounded-2xl bg-white border border-[#E3D7C4] flex items-center justify-center text-[#B49464] shadow-2xs group-hover:scale-110 transition-transform">
                        <span class="font-serif font-bold text-sm">02</span>
                    </div>
                    <h4 class="font-serif text-xl font-normal text-[#171513]">Pure Botanicals</h4>
                    <p class="text-xs text-[#5C554E] font-light leading-relaxed">
                        Small-batch, cold-pressed essential oils from wild French lavender, eucalyptus, sweet almond, and neroli blossoms.
                    </p>
                </div>

                <!-- Pillar 3 -->
                <div class="p-6 rounded-3xl bg-[#F4EEE4] border border-[#E3D7C4] space-y-3 hover:border-[#B49464] transition-all duration-300 group">
                    <div class="w-10 h-10 rounded-2xl bg-white border border-[#E3D7C4] flex items-center justify-center text-[#B49464] shadow-2xs group-hover:scale-110 transition-transform">
                        <span class="font-serif font-bold text-sm">03</span>
                    </div>
                    <h4 class="font-serif text-xl font-normal text-[#171513]">Master Touch</h4>
                    <p class="text-xs text-[#5C554E] font-light leading-relaxed">
                        Licensed therapists with extensive training in Swedish, Deep Tissue, Ayurvedic, and volcanic stone techniques.
                    </p>
                </div>

                <!-- Pillar 4 -->
                <div class="p-6 rounded-3xl bg-[#F4EEE4] border border-[#E3D7C4] space-y-3 hover:border-[#B49464] transition-all duration-300 group">
                    <div class="w-10 h-10 rounded-2xl bg-white border border-[#E3D7C4] flex items-center justify-center text-[#B49464] shadow-2xs group-hover:scale-110 transition-transform">
                        <span class="font-serif font-bold text-sm">04</span>
                    </div>
                    <h4 class="font-serif text-xl font-normal text-[#171513]">Thermal Harmony</h4>
                    <p class="text-xs text-[#5C554E] font-light leading-relaxed">
                        85°C dry cedar sauna paired with soothing mineral soaking baths to detoxify skin and ease muscular soreness.
                    </p>
                </div>

                <!-- Pillar 5 -->
                <div class="p-6 rounded-3xl bg-[#F4EEE4] border border-[#E3D7C4] space-y-3 hover:border-[#B49464] transition-all duration-300 group">
                    <div class="w-10 h-10 rounded-2xl bg-white border border-[#E3D7C4] flex items-center justify-center text-[#B49464] shadow-2xs group-hover:scale-110 transition-transform">
                        <span class="font-serif font-bold text-sm">05</span>
                    </div>
                    <h4 class="font-serif text-xl font-normal text-[#171513]">Total Privacy</h4>
                    <p class="text-xs text-[#5C554E] font-light leading-relaxed">
                        Dedicated private treatment rooms and couples suites ensuring complete seclusion, dignity, and personal comfort.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- 4. The 4 Sanctuary Environments -->
    <section class="py-20 sm:py-28 bg-[#F4EEE4] border-b border-[#E3D7C4]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-16 space-y-3">
                <span class="text-xs uppercase tracking-widest text-[#B49464] font-semibold">Sanctuary Suites</span>
                <h2 class="font-serif text-3xl sm:text-4xl font-light text-[#171513]">
                    FOUR ENVIRONMENTS OF RESTORATION
                </h2>
                <p class="text-sm text-[#5C554E] font-light">
                    Engineered to take your senses through water, heat, sound, and deep botanical rest.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 sm:gap-8">
                <div class="bg-white rounded-3xl p-7 border border-[#E3D7C4] space-y-3 hover:border-[#B49464] transition-all duration-300 shadow-2xs">
                    <span class="text-xs uppercase tracking-widest text-[#B49464] font-semibold block">Chamber I</span>
                    <h3 class="font-serif text-xl font-normal text-[#171513]">The Thermal Pools</h3>
                    <p class="text-sm text-[#5C554E] leading-relaxed font-light">
                        Caldarium, Frigidarium, and Tepidarium mineral pools under natural stone arches where warm water lulls the mind.
                    </p>
                </div>

                <div class="bg-white rounded-3xl p-7 border border-[#E3D7C4] space-y-3 hover:border-[#C2785C] transition-all duration-300 shadow-2xs">
                    <span class="text-xs uppercase tracking-widest text-[#C2785C] font-semibold block">Chamber II</span>
                    <h3 class="font-serif text-xl font-normal text-[#171513]">The Nordic Sauna Suite</h3>
                    <p class="text-sm text-[#5C554E] leading-relaxed font-light">
                        Finnish aromatic cedar saunas, cold plunge tubs, and guided breathwork benches for longevity conditioning.
                    </p>
                </div>

                <div class="bg-white rounded-3xl p-7 border border-[#E3D7C4] space-y-3 hover:border-[#5F6F52] transition-all duration-300 shadow-2xs">
                    <span class="text-xs uppercase tracking-widest text-[#5F6F52] font-semibold block">Chamber III</span>
                    <h3 class="font-serif text-xl font-normal text-[#171513]">Aromatherapy &amp; Herbal Altar</h3>
                    <p class="text-sm text-[#5C554E] leading-relaxed font-light">
                        Tranquil acoustic relaxation lounge with pure essential oil infusions and restorative organic herbal teas.
                    </p>
                </div>

                <div class="bg-white rounded-3xl p-7 border border-[#E3D7C4] space-y-3 hover:border-[#B49464] transition-all duration-300 shadow-2xs">
                    <span class="text-xs uppercase tracking-widest text-[#B49464] font-semibold block">Chamber IV</span>
                    <h3 class="font-serif text-xl font-normal text-[#171513]">The Flotarium Pods</h3>
                    <p class="text-sm text-[#5C554E] leading-relaxed font-light">
                        800kg of medical magnesium sulfate allows effortless zero-gravity floating with complete sensory unloading.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- 5. The Guest Journey: What to Expect from Arrival to Departure -->
    <section class="py-20 sm:py-28 bg-[#EAE0D0]/65 border-b border-[#E3D7C4]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-16">
            <div class="text-center max-w-3xl mx-auto space-y-3">
                <span class="text-xs uppercase tracking-widest text-[#B49464] font-semibold">The Aurelia Ritual</span>
                <h2 class="font-serif text-3xl sm:text-4xl font-light text-[#171513]">
                    YOUR GUEST SANCTUARY JOURNEY
                </h2>
                <p class="text-sm text-[#5C554E] font-light leading-relaxed">
                    From the moment you step through our arched doors, every detail is orchestrated for seamless relaxation.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-4 gap-8 relative">
                <!-- Step 1 -->
                <div class="space-y-4 text-center sm:text-left">
                    <div class="w-12 h-12 rounded-2xl bg-[#141A16] text-white flex items-center justify-center font-serif text-lg font-light shadow-md mx-auto sm:mx-0">
                        1
                    </div>
                    <h4 class="font-serif text-xl text-[#171513]">Warm Herbal Welcome</h4>
                    <p class="text-xs sm:text-sm text-[#5C554E] font-light leading-relaxed">
                        Arrive 15 minutes before your session to sip hot lemongrass-ginger tea and select your custom aromatherapy oil blend with our concierge.
                    </p>
                </div>

                <!-- Step 2 -->
                <div class="space-y-4 text-center sm:text-left">
                    <div class="w-12 h-12 rounded-2xl bg-[#141A16] text-white flex items-center justify-center font-serif text-lg font-light shadow-md mx-auto sm:mx-0">
                        2
                    </div>
                    <h4 class="font-serif text-xl text-[#171513]">Linen Robe &amp; Foot Soak</h4>
                    <p class="text-xs sm:text-sm text-[#5C554E] font-light leading-relaxed">
                        Slip into a plush Turkish waffle linen robe and comfortable spa slippers. Enjoy an organic rose petal and mineral salt foot wash.
                    </p>
                </div>

                <!-- Step 3 -->
                <div class="space-y-4 text-center sm:text-left">
                    <div class="w-12 h-12 rounded-2xl bg-[#141A16] text-white flex items-center justify-center font-serif text-lg font-light shadow-md mx-auto sm:mx-0">
                        3
                    </div>
                    <h4 class="font-serif text-xl text-[#171513]">Therapeutic Session</h4>
                    <p class="text-xs sm:text-sm text-[#5C554E] font-light leading-relaxed">
                        Recline on heated ergonomic memory beds while your certified practitioner executes your personalized massage, facial, or body scrub.
                    </p>
                </div>

                <!-- Step 4 -->
                <div class="space-y-4 text-center sm:text-left">
                    <div class="w-12 h-12 rounded-2xl bg-[#141A16] text-white flex items-center justify-center font-serif text-lg font-light shadow-md mx-auto sm:mx-0">
                        4
                    </div>
                    <h4 class="font-serif text-xl text-[#171513]">Grounding Aftercare</h4>
                    <p class="text-xs sm:text-sm text-[#5C554E] font-light leading-relaxed">
                        Awaken gently with warm scented towels, artisan dark chocolate truffles, and quiet time in our amber candlelit relaxation lounge.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- 6. Sanctuary Etiquette & House Guidelines -->
    <section class="py-20 sm:py-28 bg-[#F4EEE4] border-b border-[#E3D7C4]">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
            <div class="text-center max-w-2xl mx-auto space-y-3">
                <span class="text-xs uppercase tracking-widest text-[#B49464] font-semibold">Preserving Stillness</span>
                <h2 class="font-serif text-3xl sm:text-4xl font-light text-[#171513]">
                    SANCTUARY COVENANT &amp; ETIQUETTE
                </h2>
                <p class="text-sm text-[#5C554E] font-light">
                    To maintain our serene atmosphere for all guests, we kindly invite you to observe the following courtesies:
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                <div class="bg-white p-7 rounded-3xl border border-[#E3D7C4] space-y-2.5">
                    <span class="text-xs font-semibold uppercase tracking-wider text-[#B49464] block">Digital Detox</span>
                    <h5 class="font-serif text-lg text-[#171513]">Silent Devices</h5>
                    <p class="text-xs text-[#5C554E] font-light leading-relaxed">
                        Please silence all mobile phones upon arrival and stow them in private lockers to protect everyone’s peace.
                    </p>
                </div>

                <div class="bg-white p-7 rounded-3xl border border-[#E3D7C4] space-y-2.5">
                    <span class="text-xs font-semibold uppercase tracking-wider text-[#5F6F52] block">Vocal Decorum</span>
                    <h5 class="font-serif text-lg text-[#171513]">Whispered Tones</h5>
                    <p class="text-xs text-[#5C554E] font-light leading-relaxed">
                        We observe quiet contemplation in all hallways, relaxation rooms, and shared hydrothermal suites.
                    </p>
                </div>

                <div class="bg-white p-7 rounded-3xl border border-[#E3D7C4] space-y-2.5">
                    <span class="text-xs font-semibold uppercase tracking-wider text-[#C2785C] block">Punctuality</span>
                    <h5 class="font-serif text-lg text-[#171513]">15-Min Arrival</h5>
                    <p class="text-xs text-[#5C554E] font-light leading-relaxed">
                        Please arrive 15 minutes before your scheduled appointment to enjoy your welcome drink and consultation unhurried.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- 7. Call to Action Finale -->
    <section class="py-20 sm:py-24 bg-[#141A16] text-white text-center">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            <span class="text-xs uppercase tracking-[0.2em] text-[#B49464] font-semibold block">Experience Aurelia</span>
            <h2 class="font-serif text-3xl sm:text-5xl font-light leading-tight">
                Step into a World of Calm, Silence &amp; Holistic Care
            </h2>
            <p class="text-sm sm:text-base text-stone-300 font-light max-w-xl mx-auto leading-relaxed">
                Reservations are required to maintain strict capacity limits. Reserve your private massage suite or day retreat today.
            </p>
            <div class="pt-4 flex flex-col sm:flex-row items-center justify-center gap-4">
                <a href="{{ route('booking.index') }}" class="btn-luxury-gold w-full sm:w-auto px-8 py-4 rounded-full text-xs uppercase tracking-widest">
                    Reserve a Visit to Aurelia
                </a>
                <a href="{{ route('services.index') }}" class="w-full sm:w-auto px-8 py-4 rounded-full border border-[#CFA96E]/45 hover:bg-[#CFA96E]/15 text-[#E6CB9A] text-xs uppercase tracking-widest font-medium transition duration-300">
                    Explore Treatment Menu &rarr;
                </a>
            </div>
        </div>
    </section>

</div>
@endsection
