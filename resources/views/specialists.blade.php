@extends('layouts.app')

@section('title', 'Certified Day Spa Therapists & Estheticians — AURELIA')
@section('meta_description', 'Meet our licensed spa massage therapists, certified aesthetic facialists, and wellness practitioners dedicated to restorative healing touch.')

@section('content')
<div class="bg-[#F4EEE4] text-[#171513] min-h-screen">
    
    <!-- 1. Header Banner -->
    <section class="py-20 sm:py-28 border-b border-[#E3D7C4] relative overflow-hidden bg-[#EAE0D0]/85">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10 space-y-4">
            <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-[#F4EEE4] text-[#5F6F52] text-xs font-semibold uppercase tracking-widest border border-[#E3D7C4] shadow-2xs">
                <span class="w-1.5 h-1.5 rounded-full bg-[#5F6F52] animate-pulse"></span>
                The Curators of Wellness &bull; Healing Hands
            </span>
            <h1 class="font-serif text-4xl sm:text-5xl lg:text-6xl font-light text-[#171513] tracking-tight leading-tight">
                Our Master Healers &amp; Certified Spa Therapists
            </h1>
            <p class="text-base sm:text-lg text-[#5C554E] max-w-2xl mx-auto font-light leading-relaxed">
                Meet our certified team of massage therapists, licensed facial aestheticians, and holistic wellness experts dedicated to your relaxation and rejuvenation.
            </p>
        </div>
    </section>

    <!-- 2. Specialists Grid -->
    <section class="py-20 sm:py-28 bg-[#F4EEE4] border-b border-[#E3D7C4]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-16 space-y-3">
                <span class="text-xs uppercase tracking-widest text-[#B49464] font-semibold">Licensed Practitioners</span>
                <h2 class="font-serif text-3xl sm:text-4xl font-light text-[#171513]">
                    MEET OUR CERTIFIED MASTERS
                </h2>
                <p class="text-sm text-[#5C554E] font-light">
                    Select a specialist during booking to match your pressure preference and wellness goals.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 sm:gap-10">
                @foreach($therapists as $therapist)
                    <div class="group card-luxury-elevated rounded-3xl p-6 sm:p-7 flex flex-col justify-between">
                        <div>
                            <!-- Portrait Frame -->
                            <div class="relative h-80 rounded-2xl overflow-hidden bg-[#EBE5DB] mb-6">
                                <img src="{{ $therapist->photo_url }}" alt="{{ $therapist->name }}" 
                                     class="w-full h-full object-cover object-top group-hover:scale-105 transition-transform duration-700 ease-out">
                                <div class="absolute top-4 right-4 bg-[#141A16]/90 backdrop-blur-sm text-[#E6CB9A] text-xs font-semibold px-3 py-1 rounded-full border border-[#CFA96E]/40 flex items-center gap-1.5 shadow-sm">
                                    <svg class="w-3.5 h-3.5 fill-[#CFA96E]" viewBox="0 0 20 20">
                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                    </svg>
                                    <span>{{ number_format($therapist->rating, 1) }}</span>
                                </div>
                                <div class="absolute bottom-4 left-4 bg-[#FDFBF7]/95 backdrop-blur-sm text-[#18231D] text-[11px] font-medium px-3 py-1 rounded-full border border-[#DFD2BC]">
                                    {{ $therapist->experience_years }}+ Years Mastery
                                </div>
                            </div>

                            <div class="space-y-2">
                                <h3 class="font-serif-luxury text-2xl font-normal text-[#18231D] group-hover:text-[#8E6A34] transition-colors">
                                    {{ $therapist->name }}
                                </h3>
                                <span class="text-xs text-[#234033] font-semibold uppercase tracking-wider block">
                                    {{ $therapist->title }}
                                </span>
                                <p class="text-sm text-[#525A53] font-light leading-relaxed pt-1">
                                    {{ $therapist->bio }}
                                </p>
                            </div>

                            <!-- Specialization Badges -->
                            @if(!empty($therapist->specialties))
                                <div class="mt-5 flex flex-wrap gap-2">
                                    @foreach($therapist->specialties as $specialty)
                                        <span class="text-[11px] uppercase tracking-wider bg-[#EAE0D0] text-[#234033] px-3 py-1 rounded-full border border-[#DFD2BC] font-medium">
                                            {{ $specialty }}
                                        </span>
                                    @endforeach
                                </div>
                            @endif
                        </div>

                        <!-- Action Button -->
                        <div class="mt-8 pt-5 border-t border-[#E3D7C4]">
                            <a href="{{ route('booking.index') }}?therapist_id={{ $therapist->id }}" 
                               class="btn-luxury-forest w-full inline-flex items-center justify-center gap-2 py-3.5 px-5 rounded-full text-xs uppercase tracking-widest font-semibold">
                                <span>Reserve With {{ explode(' ', $therapist->name)[0] }}</span>
                                <svg class="w-3.5 h-3.5 text-[#E6CB9A]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- 3. The Philosophy of Healing Touch & Standards -->
    <section class="py-20 sm:py-28 bg-[#EAE0D0]/65 border-b border-[#DFD2BC]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-16">
            <div class="text-center max-w-3xl mx-auto space-y-3">
                <span class="text-xs uppercase tracking-widest text-[#B49464] font-semibold">Excellence in Practice</span>
                <h2 class="font-serif text-3xl sm:text-4xl font-light text-[#171513]">
                    OUR HOLISTIC CLINICAL STANDARDS
                </h2>
                <p class="text-sm text-[#5C554E] font-light leading-relaxed">
                    Every member of our practitioner team adheres to rigorous international standards of anatomy, hygiene, and ethical practice.
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="bg-[#F4EEE4] p-7 rounded-3xl border border-[#E3D7C4] space-y-3">
                    <span class="text-xs font-mono text-[#B49464] font-bold block">500+ Hours</span>
                    <h4 class="font-serif text-lg text-[#171513]">Clinical Anatomy Training</h4>
                    <p class="text-xs text-[#5C554E] font-light leading-relaxed">
                        Extensive certification in myofascial pathways, spinal alignment, and lymphatic circulation.
                    </p>
                </div>

                <div class="bg-[#F4EEE4] p-7 rounded-3xl border border-[#E3D7C4] space-y-3">
                    <span class="text-xs font-mono text-[#5F6F52] font-bold block">Tailored Touch</span>
                    <h4 class="font-serif text-lg text-[#171513]">Calibrated Pressure</h4>
                    <p class="text-xs text-[#5C554E] font-light leading-relaxed">
                        Therapists consult with you to calibrate light relaxation, firm Swedish, or intense deep tissue trigger relief.
                    </p>
                </div>

                <div class="bg-[#F4EEE4] p-7 rounded-3xl border border-[#E3D7C4] space-y-3">
                    <span class="text-xs font-mono text-[#C2785C] font-bold block">Cold-Pressed</span>
                    <h4 class="font-serif text-lg text-[#171513]">Custom Botanical Blending</h4>
                    <p class="text-xs text-[#5C554E] font-light leading-relaxed">
                        Oil blends formulated specifically for your skin sensitivity, tension levels, and scent preference.
                    </p>
                </div>

                <div class="bg-[#F4EEE4] p-7 rounded-3xl border border-[#E3D7C4] space-y-3">
                    <span class="text-xs font-mono text-[#171513] font-bold block">Sanctity</span>
                    <h4 class="font-serif text-lg text-[#171513]">Complete Guest Dignity</h4>
                    <p class="text-xs text-[#5C554E] font-light leading-relaxed">
                        Professional draping protocol observed at all times, ensuring absolute modesty, comfort, and safety.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- 4. The 4-Step Consultation Process -->
    <section class="py-20 sm:py-28 bg-[#F4EEE4] border-b border-[#E3D7C4]">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
            <div class="text-center max-w-2xl mx-auto space-y-3">
                <span class="text-xs uppercase tracking-widest text-[#B49464] font-semibold">Personalized Care</span>
                <h2 class="font-serif text-3xl sm:text-4xl font-light text-[#171513]">
                    THE PRE-TREATMENT CONSULTATION
                </h2>
                <p class="text-sm text-[#5C554E] font-light">
                    Every session begins with a five-minute personalized dialogue with your therapist.
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div class="bg-white p-7 rounded-3xl border border-[#E3D7C4] space-y-2">
                    <div class="flex items-center gap-2">
                        <span class="w-6 h-6 rounded-full bg-[#141A16] text-white flex items-center justify-center text-xs font-serif">1</span>
                        <h5 class="font-serif text-lg text-[#171513]">Focus &amp; Tension Mapping</h5>
                    </div>
                    <p class="text-xs text-[#5C554E] font-light leading-relaxed pl-8">
                        Highlight where your body holds stress—such as upper shoulders, lower spine, or tired feet—so your therapist focuses time where it matters most.
                    </p>
                </div>

                <div class="bg-white p-7 rounded-3xl border border-[#E3D7C4] space-y-2">
                    <div class="flex items-center gap-2">
                        <span class="w-6 h-6 rounded-full bg-[#141A16] text-white flex items-center justify-center text-xs font-serif">2</span>
                        <h5 class="font-serif text-lg text-[#171513]">Aromatherapy Scent Inhalation</h5>
                    </div>
                    <p class="text-xs text-[#5C554E] font-light leading-relaxed pl-8">
                        Sample three organic essential oil pairings (e.g. Lavender-Bergamot for sleep, Cypress-Peppermint for energy) to let your senses guide the blend.
                    </p>
                </div>

                <div class="bg-white p-7 rounded-3xl border border-[#E3D7C4] space-y-2">
                    <div class="flex items-center gap-2">
                        <span class="w-6 h-6 rounded-full bg-[#141A16] text-white flex items-center justify-center text-xs font-serif">3</span>
                        <h5 class="font-serif text-lg text-[#171513]">Pressure &amp; Temperature Check</h5>
                    </div>
                    <p class="text-xs text-[#5C554E] font-light leading-relaxed pl-8">
                        Confirm stone temperature and pressure preferences before the treatment begins, with regular check-ins during the session.
                    </p>
                </div>

                <div class="bg-white p-7 rounded-3xl border border-[#E3D7C4] space-y-2">
                    <div class="flex items-center gap-2">
                        <span class="w-6 h-6 rounded-full bg-[#141A16] text-white flex items-center justify-center text-xs font-serif">4</span>
                        <h5 class="font-serif text-lg text-[#171513]">Silence Preference</h5>
                    </div>
                    <p class="text-xs text-[#5C554E] font-light leading-relaxed pl-8">
                        Choose total acoustic silence with gentle ambient chimes, or quiet therapist guidance throughout your ritual.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- 5. Client Testimonials for Our Therapists -->
    <section class="py-20 sm:py-28 bg-[#EAE0D0]/65 border-b border-[#DFD2BC]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-16">
            <div class="text-center max-w-3xl mx-auto space-y-3">
                <span class="pill-sanctuary">Guest Reflections</span>
                <h2 class="font-serif-luxury text-3xl sm:text-4xl font-light text-[#18231D]">
                    TESTIMONIALS &amp; REVIEWS
                </h2>
                <div class="section-ornament"><span class="section-ornament-diamond">&diams;</span></div>
                <p class="text-sm text-[#525A53] font-light">
                    What our guests say about their transformative sessions with our therapists.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="card-luxury-elevated p-8 rounded-3xl space-y-4">
                    <div class="flex items-center gap-1 text-[#CFA96E]">
                        @for($i=0; $i<5; $i++)
                            <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                        @endfor
                    </div>
                    <p class="text-xs sm:text-sm text-[#525A53] font-light leading-relaxed italic">
                        "Sumi Rahman's basalt hot stone massage completely resolved months of chronic neck and lower back tightness. The warm stones and cypress oil felt like heaven."
                    </p>
                    <div class="pt-2 border-t border-[#E3D7C4] flex items-center justify-between">
                        <span class="text-xs font-semibold text-[#18231D]">Nabila Farhana</span>
                        <span class="text-[11px] text-[#626A63]">Hot Stone Therapy</span>
                    </div>
                </div>

                <div class="card-luxury-elevated p-8 rounded-3xl space-y-4">
                    <div class="flex items-center gap-1 text-[#CFA96E]">
                        @for($i=0; $i<5; $i++)
                            <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                        @endfor
                    </div>
                    <p class="text-xs sm:text-sm text-[#525A53] font-light leading-relaxed italic">
                        "Meherun Nesa is arguably the most skilled esthetician in the city. The 24K gold facial left my skin visibly glowing, sculpted, and hydrated for days."
                    </p>
                    <div class="pt-2 border-t border-[#E3D7C4] flex items-center justify-between">
                        <span class="text-xs font-semibold text-[#18231D]">Tahmina Haque</span>
                        <span class="text-[11px] text-[#626A63]">24K Gold Facial</span>
                    </div>
                </div>

                <div class="card-luxury-elevated p-8 rounded-3xl space-y-4">
                    <div class="flex items-center gap-1 text-[#CFA96E]">
                        @for($i=0; $i<5; $i++)
                            <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                        @endfor
                    </div>
                    <p class="text-xs sm:text-sm text-[#525A53] font-light leading-relaxed italic">
                        "The couples suite with Sabrina Khan and the team was an extraordinary anniversary experience. Rose petal foot soak, heated beds, and absolute peace."
                    </p>
                    <div class="pt-2 border-t border-[#E3D7C4] flex items-center justify-between">
                        <span class="text-xs font-semibold text-[#18231D]">Dr. Asif Kamal</span>
                        <span class="text-[11px] text-[#626A63]">VIP Couples Suite</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 6. Call to Action Finale -->
    <section class="py-20 sm:py-24 bg-[#141A16] text-white text-center border-t border-[#CFA96E]/25">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            <span class="text-xs uppercase tracking-[0.2em] text-[#CFA96E] font-semibold block">Reserve Your Practitioner</span>
            <h2 class="font-serif-luxury text-3xl sm:text-5xl font-light text-[#FDFBF7] leading-tight">
                Experience the Transformative Power of Healing Touch
            </h2>
            <p class="text-sm sm:text-base text-[#C2CCC5] font-light max-w-xl mx-auto leading-relaxed">
                Choose your practitioner and your preferred treatment time slot with our convenient online booking system.
            </p>
            <div class="pt-4 flex flex-col sm:flex-row items-center justify-center gap-4">
                <a href="{{ route('booking.index') }}" class="btn-luxury-gold w-full sm:w-auto px-8 py-4 rounded-full text-xs uppercase tracking-widest">
                    Book Treatment with a Specialist
                </a>
                <a href="{{ route('services.index') }}" class="w-full sm:w-auto px-8 py-4 rounded-full border border-[#CFA96E]/45 hover:bg-[#CFA96E]/15 text-[#E6CB9A] text-xs uppercase tracking-widest font-medium transition duration-300">
                    Explore All Treatments &rarr;
                </a>
            </div>
        </div>
    </section>

</div>
@endsection
