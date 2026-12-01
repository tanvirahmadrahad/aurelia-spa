@extends('layouts.app')

@section('title', 'Reserve Sanctuary Pass & Ritual — AURELIA')
@section('meta_description', 'Reserve your appointment for hydrothermal bath circuits, Nordic contrast therapy, or cellular body rituals.')

@section('content')
<div class="bg-[#F4EEE4] text-[#18231D] min-h-screen">

    <!-- 1. Editorial Header Banner & 6-Step Progress Ribbon -->
    <section class="py-16 sm:py-20 bg-[#EAE0D0]/85 border-b border-[#DFD2BC] relative overflow-hidden">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-5 relative z-10">
            <span class="pill-sanctuary shadow-2xs">
                <span class="w-1.5 h-1.5 rounded-full bg-[#CFA96E] animate-pulse"></span>
                <span>Sanctuary Reservations</span>
            </span>
            <h1 class="font-serif-luxury text-4xl sm:text-5xl lg:text-[3.5rem] font-normal text-[#18231D] tracking-tight leading-tight">
                Book Your Restorative Session
            </h1>
            <div class="section-ornament"><span class="section-ornament-diamond">&diams;</span></div>
            <p class="text-sm sm:text-base text-[#525A53] font-light max-w-2xl mx-auto">
                Curate your bespoke wellness sequence below—select your treatment ritual, preferred healer, sensorial oils, and comfortable time window.
            </p>

            <!-- Sleek 6-Step Journey Ribbon -->
            <div class="pt-3 flex flex-wrap items-center justify-center gap-2 sm:gap-3 text-[11px] uppercase tracking-widest">
                <a href="#step-ritual" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-[#141A16] text-[#E6CB9A] font-semibold border border-[#CFA96E]/40 shadow-xs">
                    <span class="font-mono text-[10px]">01</span>
                    <span>Ritual</span>
                </a>
                <span class="text-[#C9B79B] hidden sm:inline">&bull;</span>
                <a href="#step-specialist" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-[#FDFBF7] text-[#3A423C] hover:text-[#18231D] font-medium border border-[#DFD2BC] transition">
                    <span class="font-mono text-[10px] text-[#8E6A34]">02</span>
                    <span>Specialist</span>
                </a>
                <span class="text-[#C9B79B] hidden sm:inline">&bull;</span>
                <a href="#step-schedule" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-[#FDFBF7] text-[#3A423C] hover:text-[#18231D] font-medium border border-[#DFD2BC] transition">
                    <span class="font-mono text-[10px] text-[#8E6A34]">03</span>
                    <span>Schedule</span>
                </a>
                <span class="text-[#C9B79B] hidden sm:inline">&bull;</span>
                <a href="#step-senses" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-[#FDFBF7] text-[#3A423C] hover:text-[#18231D] font-medium border border-[#DFD2BC] transition">
                    <span class="font-mono text-[10px] text-[#8E6A34]">04</span>
                    <span>Senses</span>
                </a>
                <span class="text-[#C9B79B] hidden sm:inline">&bull;</span>
                <a href="#step-upgrades" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-[#FDFBF7] text-[#3A423C] hover:text-[#18231D] font-medium border border-[#DFD2BC] transition">
                    <span class="font-mono text-[10px] text-[#8E6A34]">05</span>
                    <span>Upgrades</span>
                </a>
                <span class="text-[#C9B79B] hidden sm:inline">&bull;</span>
                <a href="#step-guest-info" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-[#FDFBF7] text-[#3A423C] hover:text-[#18231D] font-medium border border-[#DFD2BC] transition">
                    <span class="font-mono text-[10px] text-[#8E6A34]">06</span>
                    <span>Details</span>
                </a>
            </div>
        </div>
    </section>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16">
        <form action="{{ route('booking.store') }}" method="POST" id="booking-form" class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-start">
            @csrf

            <!-- Left Column: Multi-Step Luxury Selection Flow (7 cols) -->
            <div class="lg:col-span-7 space-y-8">

                <!-- STEP 1: Select Your Treatment Ritual -->
                <div id="step-ritual" class="card-luxury-elevated rounded-3xl p-6 sm:p-8 space-y-6">
                    <div class="flex items-center gap-4 pb-5 border-b border-[#EFE6D8]">
                        <span class="w-9 h-9 rounded-full bg-[#141A16] text-[#E6CB9A] border border-[#CFA96E]/50 flex items-center justify-center font-serif-luxury font-semibold text-sm shrink-0 shadow-xs">01</span>
                        <div>
                            <h2 class="font-serif-luxury text-2xl sm:text-[1.65rem] font-normal text-[#18231D]">Select Your Treatment Ritual</h2>
                            <p class="text-xs text-[#626A63] font-light">Filter by discipline and choose your preferred signature session</p>
                        </div>
                    </div>

                    <!-- Category Filter Pills -->
                    <div class="flex flex-wrap gap-2" id="ritual-category-filters">
                        <button type="button" data-cat-filter="all"
                                class="cat-filter-btn px-3.5 py-1.5 rounded-full text-[11px] font-semibold uppercase tracking-wider transition cursor-pointer bg-[#141A16] text-[#E6CB9A] border border-[#CFA96E]/50 shadow-xs">
                            All ({{ $services->count() }})
                        </button>
                        @foreach($categories as $cat)
                            <button type="button" data-cat-filter="{{ $cat->id }}"
                                    class="cat-filter-btn px-3.5 py-1.5 rounded-full text-[11px] font-medium uppercase tracking-wider transition cursor-pointer bg-[#FBF7F0] text-[#525A53] border border-[#DFD2BC] hover:border-[#CFA96E] hover:text-[#18231D]">
                                {{ $cat->name }}
                            </button>
                        @endforeach
                    </div>

                    @php
                        $selectedServiceId = (int) old('service_id', $preselectedServiceId ?? ($services->first()->id ?? 0));
                    @endphp
                    <div class="space-y-3">
                        <label class="block text-[11px] uppercase tracking-[0.2em] text-[#8E6A34] font-semibold">Available Rituals *</label>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5 max-h-[430px] overflow-y-auto pr-1.5 luxury-scroll" id="rituals-list">
                            @foreach($services as $srv)
                                @php $isSrvSelected = $selectedServiceId === (int) $srv->id; @endphp
                                <label data-category-id="{{ $srv->category_id }}"
                                       class="service-option cursor-pointer p-3.5 rounded-2xl border transition-all duration-200 flex items-center gap-3.5 relative {{ $isSrvSelected ? 'bg-[#141A16] text-[#FDFBF7] border-[#CFA96E] shadow-[0_12px_30px_rgba(14,22,17,0.22)]' : 'bg-[#FBF7F0] text-[#18231D] border-[#DFD2BC] hover:border-[#CFA96E] hover:bg-white' }}">
                                    <input type="radio" name="service_id" value="{{ $srv->id }}"
                                           data-name="{{ $srv->name }}"
                                           data-price="{{ $srv->price }}"
                                           data-duration="{{ $srv->duration_minutes }}"
                                           data-category="{{ $srv->category->name ?? 'Ritual' }}"
                                           {{ $isSrvSelected ? 'checked' : '' }}
                                           class="sr-only">

                                    <div class="w-14 h-14 rounded-xl overflow-hidden shrink-0 border border-[#CFA96E]/30 bg-[#EAE0D0]">
                                        <img src="{{ asset($srv->image_url ?? 'images/services/spa.jpg') }}" alt="{{ $srv->name }}" class="w-full h-full object-cover">
                                    </div>

                                    <div class="flex-1 min-w-0 pr-5">
                                        <span class="srv-cat block text-[9px] uppercase tracking-widest font-semibold truncate {{ $isSrvSelected ? 'text-[#CFA96E]' : 'text-[#8E6A34]' }}">
                                            {{ $srv->category->name ?? 'Sanctuary' }}
                                        </span>
                                        <span class="srv-name block text-xs font-semibold truncate mt-0.5 {{ $isSrvSelected ? 'text-[#FDFBF7]' : 'text-[#18231D]' }}">
                                            {{ $srv->name }}
                                        </span>
                                        <div class="flex items-center justify-between mt-1.5">
                                            <span class="srv-dur inline-flex items-center gap-1 text-[11px] font-light {{ $isSrvSelected ? 'text-[#C2CCC5]' : 'text-[#626A63]' }}">
                                                <svg class="w-3 h-3 text-[#CFA96E]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                                <span>{{ $srv->duration_minutes }}m</span>
                                            </span>
                                            <span class="srv-price font-serif-luxury text-sm font-semibold {{ $isSrvSelected ? 'text-[#E6CB9A]' : 'text-[#18231D]' }}">
                                                ৳ {{ number_format($srv->price) }}
                                            </span>
                                        </div>
                                    </div>

                                    <!-- Custom Luxury Radio Check Badge -->
                                    <span class="srv-check absolute top-3 right-3 w-5 h-5 rounded-full flex items-center justify-center transition-all {{ $isSrvSelected ? 'bg-[#CFA96E] text-[#141A16]' : 'border border-[#C9B79B] bg-white/70 text-transparent' }}">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                                    </span>
                                </label>
                            @endforeach
                        </div>
                        @error('service_id')
                            <p class="text-xs text-rose-600 font-medium">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- STEP 2: Select Healer / Specialist -->
                <div id="step-specialist" class="card-luxury-elevated rounded-3xl p-6 sm:p-8 space-y-6">
                    <div class="flex items-center gap-4 pb-5 border-b border-[#EFE6D8]">
                        <span class="w-9 h-9 rounded-full bg-[#141A16] text-[#E6CB9A] border border-[#CFA96E]/50 flex items-center justify-center font-serif-luxury font-semibold text-sm shrink-0 shadow-xs">02</span>
                        <div>
                            <h2 class="font-serif-luxury text-2xl sm:text-[1.65rem] font-normal text-[#18231D]">Select Healer / Specialist</h2>
                            <p class="text-xs text-[#626A63] font-light">Choose a preferred practitioner or allow concierge matching</p>
                        </div>
                    </div>

                    @php
                        $selectedTherapistId = old('therapist_id', $preselectedTherapistId ?? '');
                        $isAnyTherapist = empty($selectedTherapistId);
                    @endphp
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                        <!-- Any Available Specialist -->
                        <label class="therapist-option cursor-pointer p-4 rounded-2xl border transition-all duration-200 flex items-center gap-3.5 relative {{ $isAnyTherapist ? 'bg-[#141A16] text-[#FDFBF7] border-[#CFA96E] shadow-[0_12px_30px_rgba(14,22,17,0.22)]' : 'bg-[#FBF7F0] text-[#18231D] border-[#DFD2BC] hover:border-[#CFA96E] hover:bg-white' }}">
                            <input type="radio" name="therapist_id" value=""
                                   data-name="Any Available Specialist"
                                   {{ $isAnyTherapist ? 'checked' : '' }}
                                   class="sr-only">
                            <div class="th-avatar w-11 h-11 rounded-full flex items-center justify-center shrink-0 border {{ $isAnyTherapist ? 'bg-[#1E352B] border-[#CFA96E] text-[#E6CB9A]' : 'bg-[#EAE0D0] border-[#DFD2BC] text-[#8E6A34]' }}">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/></svg>
                            </div>
                            <div class="flex-1 min-w-0 pr-5">
                                <div class="th-name text-xs font-semibold {{ $isAnyTherapist ? 'text-[#FDFBF7]' : 'text-[#18231D]' }}">Any Available Specialist</div>
                                <div class="th-sub text-[11px] font-light mt-0.5 {{ $isAnyTherapist ? 'text-[#C2CCC5]' : 'text-[#626A63]' }}">Concierge assigns ideal master</div>
                            </div>
                            <span class="th-check absolute top-3.5 right-3.5 w-5 h-5 rounded-full flex items-center justify-center transition-all {{ $isAnyTherapist ? 'bg-[#CFA96E] text-[#141A16]' : 'border border-[#C9B79B] bg-white/70 text-transparent' }}">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                            </span>
                        </label>

                        @foreach($therapists as $th)
                            @php $isThSelected = (string) $selectedTherapistId === (string) $th->id; @endphp
                            <label class="therapist-option cursor-pointer p-4 rounded-2xl border transition-all duration-200 flex items-center gap-3.5 relative {{ $isThSelected ? 'bg-[#141A16] text-[#FDFBF7] border-[#CFA96E] shadow-[0_12px_30px_rgba(14,22,17,0.22)]' : 'bg-[#FBF7F0] text-[#18231D] border-[#DFD2BC] hover:border-[#CFA96E] hover:bg-white' }}">
                                <input type="radio" name="therapist_id" value="{{ $th->id }}"
                                       data-name="{{ $th->name }}"
                                       {{ $isThSelected ? 'checked' : '' }}
                                       class="sr-only">
                                <img src="{{ $th->photo_url }}" alt="{{ $th->name }}" class="th-photo w-11 h-11 rounded-full object-cover shrink-0 border-2 {{ $isThSelected ? 'border-[#CFA96E]' : 'border-[#DFD2BC]' }}">
                                <div class="flex-1 min-w-0 pr-5">
                                    <div class="th-name text-xs font-semibold truncate {{ $isThSelected ? 'text-[#FDFBF7]' : 'text-[#18231D]' }}">{{ $th->name }}</div>
                                    <div class="th-sub text-[11px] font-light flex items-center gap-1.5 mt-0.5 {{ $isThSelected ? 'text-[#C2CCC5]' : 'text-[#626A63]' }}">
                                        <span class="inline-flex items-center gap-0.5 text-[#CFA96E] font-semibold">
                                            <svg class="w-3 h-3 fill-[#CFA96E]" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                            {{ $th->rating }}
                                        </span>
                                        <span>&bull; {{ $th->experience_years }} yrs exp</span>
                                    </div>
                                </div>
                                <span class="th-check absolute top-3.5 right-3.5 w-5 h-5 rounded-full flex items-center justify-center transition-all {{ $isThSelected ? 'bg-[#CFA96E] text-[#141A16]' : 'border border-[#C9B79B] bg-white/70 text-transparent' }}">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                                </span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <!-- STEP 3: Select Date & Time Slot -->
                <div id="step-schedule" class="card-luxury-elevated rounded-3xl p-6 sm:p-8 space-y-6">
                    <div class="flex items-center gap-4 pb-5 border-b border-[#EFE6D8]">
                        <span class="w-9 h-9 rounded-full bg-[#141A16] text-[#E6CB9A] border border-[#CFA96E]/50 flex items-center justify-center font-serif-luxury font-semibold text-sm shrink-0 shadow-xs">03</span>
                        <div>
                            <h2 class="font-serif-luxury text-2xl sm:text-[1.65rem] font-normal text-[#18231D]">Select Date &amp; Time Slot</h2>
                            <p class="text-xs text-[#626A63] font-light">Reserve your preferred sanctuary entry date and private session window</p>
                        </div>
                    </div>

                    @php
                        $selectedDate = old('booking_date', $preselectedDate ?? date('Y-m-d'));
                        $selectedSlot = old('time_slot', $timeSlots[0] ?? '');
                    @endphp
                    <div class="space-y-6">
                        <div>
                            <label for="booking-date-input" class="block text-[11px] uppercase tracking-[0.2em] text-[#8E6A34] font-semibold mb-2">Appointment Date *</label>
                            <input type="date" id="booking-date-input" name="booking_date" required min="{{ date('Y-m-d') }}" value="{{ $selectedDate }}"
                                   class="input-luxury w-full sm:w-1/2 text-xs font-medium rounded-xl px-4 py-3 @error('booking_date') border-rose-500 ring-2 ring-rose-200 @enderror">
                            @error('booking_date')
                                <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-[11px] uppercase tracking-[0.2em] text-[#8E6A34] font-semibold mb-2.5">Available Time Windows *</label>
                            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                                @foreach($timeSlots as $slot)
                                    @php
                                        $isSlotSelected = $selectedSlot === $slot;
                                        $slotPaceHint = match($slot) {
                                            '09:30 AM' => 'Serene Morning',
                                            '11:00 AM' => 'Quiet Flow',
                                            '12:30 PM' => 'Calm Midday',
                                            '02:00 PM' => 'Soft Light',
                                            '03:30 PM' => '2 Suites Left',
                                            '05:00 PM' => 'Golden Hour',
                                            '06:30 PM' => 'Popular Slot',
                                            '08:00 PM' => 'Night Sanctuary',
                                            default => 'Private Entry',
                                        };
                                    @endphp
                                    <label class="slot-pill cursor-pointer px-3 py-3.5 rounded-xl border text-center transition-all duration-200 flex flex-col items-center justify-center gap-1 {{ $isSlotSelected ? 'bg-[#141A16] text-[#E6CB9A] border-[#CFA96E] font-semibold shadow-md' : 'bg-[#FBF7F0] text-[#18231D] border-[#DFD2BC] hover:border-[#CFA96E] hover:bg-white' }}">
                                        <input type="radio" name="time_slot" value="{{ $slot }}" required
                                               {{ $isSlotSelected ? 'checked' : '' }}
                                               class="sr-only">
                                        <span class="inline-flex items-center gap-2">
                                            <span class="slot-dot w-1.5 h-1.5 rounded-full {{ $isSlotSelected ? 'bg-[#CFA96E]' : 'bg-[#C9B79B]' }}"></span>
                                            <span class="text-xs tracking-wide">{{ $slot }}</span>
                                        </span>
                                        <span class="slot-hint text-[9px] uppercase tracking-[0.15em] font-medium {{ $isSlotSelected ? 'text-[#C8B088]' : 'text-[#7D756A]' }}">
                                            {{ $slotPaceHint }}
                                        </span>
                                    </label>
                                @endforeach
                            </div>
                            @error('time_slot')
                                <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- STEP 4: Sensorial Customization (Interactive Cards synced with Hidden Accessible Selects) -->
                <div id="step-senses" class="card-luxury-elevated rounded-3xl p-6 sm:p-8 space-y-6">
                    <div class="flex items-center gap-4 pb-5 border-b border-[#EFE6D8]">
                        <span class="w-9 h-9 rounded-full bg-[#141A16] text-[#E6CB9A] border border-[#CFA96E]/50 flex items-center justify-center font-serif-luxury font-semibold text-sm shrink-0 shadow-xs">04</span>
                        <div>
                            <h2 class="font-serif-luxury text-2xl sm:text-[1.65rem] font-normal text-[#18231D]">Sensorial Customization</h2>
                            <p class="text-xs text-[#626A63] font-light">Tailor your botanical essential oil pairing and touch intensity</p>
                        </div>
                    </div>

                    @php
                        $selectedAroma = old('aroma_preference', 'French Lavender');
                        $selectedPressure = old('pressure_preference', 'Medium (Balanced)');
                        $aromaItems = [
                            ['value' => 'French Lavender', 'title' => 'French Lavender', 'note' => 'Deep Sleep & Calm'],
                            ['value' => 'Eucalyptus Mint', 'title' => 'Eucalyptus Mint', 'note' => 'Respiratory Detox'],
                            ['value' => 'Royal Sandalwood', 'title' => 'Royal Sandalwood', 'note' => 'Grounding Stillness'],
                            ['value' => 'Damascus Rose', 'title' => 'Damascus Rose', 'note' => 'Petal Radiance'],
                            ['value' => 'Wild Alpine Pine', 'title' => 'Wild Alpine Pine', 'note' => 'Nordic Vitality'],
                        ];
                        $pressureItems = [
                            ['value' => 'Gentle Relaxation', 'title' => 'Gentle', 'sub' => 'Light & Soothing', 'bars' => 1],
                            ['value' => 'Medium (Balanced)', 'title' => 'Balanced', 'sub' => 'Flow & Decompression', 'bars' => 2],
                            ['value' => 'Deep Pressure', 'title' => 'Deep Release', 'sub' => 'Myofascial Focus', 'bars' => 3],
                        ];
                    @endphp

                    <!-- Underlying Selects (Kept in DOM for exact form submission & Laravel validation retention) -->
                    <select id="aroma-select" name="aroma_preference" class="sr-only" tabindex="-1" aria-hidden="true">
                        <option value="French Lavender" {{ $selectedAroma === 'French Lavender' ? 'selected' : '' }}>French Lavender (Deep Sleep &amp; Calm)</option>
                        <option value="Eucalyptus Mint" {{ $selectedAroma === 'Eucalyptus Mint' ? 'selected' : '' }}>Eucalyptus &amp; Peppermint (Respiratory Detox)</option>
                        <option value="Royal Sandalwood" {{ $selectedAroma === 'Royal Sandalwood' ? 'selected' : '' }}>Royal Sandalwood (Grounding &amp; Meditation)</option>
                        <option value="Damascus Rose" {{ $selectedAroma === 'Damascus Rose' ? 'selected' : '' }}>Damascus Rose (Softness &amp; Warmth)</option>
                        <option value="Wild Alpine Pine" {{ $selectedAroma === 'Wild Alpine Pine' ? 'selected' : '' }}>Wild Alpine Pine (Nordic Vitality)</option>
                    </select>

                    <select id="pressure-select" name="pressure_preference" class="sr-only" tabindex="-1" aria-hidden="true">
                        <option value="Gentle Relaxation" {{ $selectedPressure === 'Gentle Relaxation' ? 'selected' : '' }}>Gentle (Light &amp; Calming)</option>
                        <option value="Medium (Balanced)" {{ $selectedPressure === 'Medium (Balanced)' ? 'selected' : '' }}>Medium (Balanced Decompression)</option>
                        <option value="Deep Pressure" {{ $selectedPressure === 'Deep Pressure' ? 'selected' : '' }}>Deep Pressure (Myofascial Trigger Point)</option>
                    </select>

                    <!-- Interactive Aroma Pairing Selector Cards -->
                    <div class="space-y-2.5">
                        <label class="block text-[11px] uppercase tracking-[0.2em] text-[#8E6A34] font-semibold">Essential Oil Pairing</label>
                        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-2.5">
                            @foreach($aromaItems as $aroma)
                                @php $isAromaActive = $selectedAroma === $aroma['value']; @endphp
                                <button type="button" data-value="{{ $aroma['value'] }}"
                                        class="aroma-card cursor-pointer text-left p-3 rounded-2xl border transition-all duration-200 {{ $isAromaActive ? 'bg-[#141A16] text-[#FDFBF7] border-[#CFA96E] shadow-md' : 'bg-[#FBF7F0] text-[#18231D] border-[#DFD2BC] hover:border-[#CFA96E] hover:bg-white' }}">
                                    <span class="aroma-dot inline-block w-2 h-2 rounded-full mb-1.5 {{ $isAromaActive ? 'bg-[#CFA96E]' : 'bg-[#C9B79B]' }}"></span>
                                    <span class="aroma-title block text-xs font-semibold leading-tight {{ $isAromaActive ? 'text-[#FDFBF7]' : 'text-[#18231D]' }}">{{ $aroma['title'] }}</span>
                                    <span class="aroma-note block text-[10px] mt-0.5 font-light {{ $isAromaActive ? 'text-[#C2CCC5]' : 'text-[#626A63]' }}">{{ $aroma['note'] }}</span>
                                </button>
                            @endforeach
                        </div>
                    </div>

                    <!-- Interactive Pressure Intensity Selector Cards -->
                    <div class="space-y-2.5">
                        <label class="block text-[11px] uppercase tracking-[0.2em] text-[#8E6A34] font-semibold">Therapeutic Touch Pressure</label>
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                            @foreach($pressureItems as $press)
                                @php $isPressActive = $selectedPressure === $press['value']; @endphp
                                <button type="button" data-value="{{ $press['value'] }}"
                                        class="pressure-card cursor-pointer p-3.5 rounded-2xl border transition-all duration-200 flex items-center justify-between gap-3 {{ $isPressActive ? 'bg-[#141A16] text-[#FDFBF7] border-[#CFA96E] shadow-md' : 'bg-[#FBF7F0] text-[#18231D] border-[#DFD2BC] hover:border-[#CFA96E] hover:bg-white' }}">
                                    <div class="text-left">
                                        <span class="press-title block text-xs font-semibold {{ $isPressActive ? 'text-[#FDFBF7]' : 'text-[#18231D]' }}">{{ $press['title'] }}</span>
                                        <span class="press-sub block text-[10px] font-light {{ $isPressActive ? 'text-[#C2CCC5]' : 'text-[#626A63]' }}">{{ $press['sub'] }}</span>
                                    </div>
                                    <div class="flex items-end gap-1 h-4 shrink-0" aria-hidden="true">
                                        @for($b = 1; $b <= 3; $b++)
                                            <span class="w-1.5 rounded-full transition-colors {{ $b === 1 ? 'h-2' : ($b === 2 ? 'h-3' : 'h-4') }} {{ $b <= $press['bars'] ? 'bg-[#CFA96E]' : ($isPressActive ? 'bg-white/20' : 'bg-[#DFD2BC]') }}"></span>
                                        @endfor
                                    </div>
                                </button>
                            @endforeach
                        </div>
                    </div>

                    <!-- Special Notes -->
                    <div>
                        <label for="special-notes-input" class="block text-[11px] uppercase tracking-[0.2em] text-[#8E6A34] font-semibold mb-1.5">Special Medical Notes or Focus Areas (Optional)</label>
                        <textarea id="special-notes-input" name="special_notes" rows="2" placeholder="e.g. Focus extra time on neck/shoulders, sensitive skin, avoid lower back, etc."
                                  class="input-luxury w-full text-xs rounded-xl px-4 py-3">{{ old('special_notes') }}</textarea>
                    </div>
                </div>

                <!-- STEP 5: Curated Enhancements & Upgrades -->
                <div id="step-upgrades" class="card-luxury-elevated rounded-3xl p-6 sm:p-8 space-y-6">
                    <div class="flex items-center gap-4 pb-5 border-b border-[#EFE6D8]">
                        <span class="w-9 h-9 rounded-full bg-[#141A16] text-[#E6CB9A] border border-[#CFA96E]/50 flex items-center justify-center font-serif-luxury font-semibold text-sm shrink-0 shadow-xs">05</span>
                        <div>
                            <h2 class="font-serif-luxury text-2xl sm:text-[1.65rem] font-normal text-[#18231D]">Curated Enhancements &amp; Upgrades</h2>
                            <p class="text-xs text-[#626A63] font-light">Optional additions to deepen restoration during your suite session</p>
                        </div>
                    </div>

                    @php
                        $selectedEnhancements = (array) old('enhancements', []);
                        $addons = [
                            [
                                'value' => '24K Gold Collagen Eye Recovery Mask',
                                'label' => '24K Gold Eye Mask',
                                'price' => 800,
                                'desc' => 'Cellular peptide immersion reducing dark circles & puffiness',
                            ],
                            [
                                'value' => 'Infrared Sauna Pre-Immersion (30 Mins)',
                                'label' => 'Infrared Sauna (30m)',
                                'price' => 1200,
                                'desc' => 'Pre-massage dry thermal heat for deep myofascial release',
                            ],
                            [
                                'value' => 'Warm Himalayan Herbal Decoction Compress',
                                'label' => 'Warm Herbal Compress',
                                'price' => 600,
                                'desc' => 'Steamed herbal poultices easing chronic spinal & neck knots',
                            ],
                            [
                                'value' => 'Personalized Take-Home Botanical Aroma Elixir (30ml)',
                                'label' => 'Take-Home Aroma (30ml)',
                                'price' => 950,
                                'desc' => 'Custom-blended dispensary bottle to extend serenity at home',
                            ],
                        ];
                    @endphp
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                        @foreach($addons as $addon)
                            @php $isAddonChecked = in_array($addon['value'], $selectedEnhancements); @endphp
                            <label class="addon-option cursor-pointer p-4 rounded-2xl border transition-all duration-200 flex items-start gap-3.5 {{ $isAddonChecked ? 'bg-[#141A16] text-[#FDFBF7] border-[#CFA96E] shadow-md' : 'bg-[#FBF7F0] text-[#18231D] border-[#DFD2BC] hover:border-[#CFA96E] hover:bg-white' }}">
                                <input type="checkbox" name="enhancements[]" value="{{ $addon['value'] }}" data-addon-price="{{ $addon['price'] }}"
                                       {{ $isAddonChecked ? 'checked' : '' }}
                                       class="addon-checkbox sr-only">

                                <span class="addon-box w-5 h-5 rounded-md flex items-center justify-center shrink-0 mt-0.5 transition-all {{ $isAddonChecked ? 'bg-[#CFA96E] text-[#141A16]' : 'border border-[#C9B79B] bg-white text-transparent' }}">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                                </span>

                                <div class="flex-1 min-w-0">
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="addon-title text-xs font-semibold {{ $isAddonChecked ? 'text-[#FDFBF7]' : 'text-[#18231D]' }}">{{ $addon['label'] }}</span>
                                        <span class="addon-price text-[11px] font-mono font-semibold px-2 py-0.5 rounded-full shrink-0 {{ $isAddonChecked ? 'bg-[#CFA96E]/20 text-[#E6CB9A]' : 'bg-[#EAE0D0] text-[#8E6A34]' }}">+ ৳ {{ number_format($addon['price']) }}</span>
                                    </div>
                                    <p class="addon-desc text-[11px] mt-1 font-light leading-snug {{ $isAddonChecked ? 'text-[#C2CCC5]' : 'text-[#626A63]' }}">{{ $addon['desc'] }}</p>
                                </div>
                            </label>
                        @endforeach
                    </div>
                </div>

                <!-- STEP 6: Guest Information -->
                <div id="step-guest-info" class="card-luxury-elevated rounded-3xl p-6 sm:p-8 space-y-6">
                    <div class="flex items-center gap-4 pb-5 border-b border-[#EFE6D8]">
                        <span class="w-9 h-9 rounded-full bg-[#141A16] text-[#E6CB9A] border border-[#CFA96E]/50 flex items-center justify-center font-serif-luxury font-semibold text-sm shrink-0 shadow-xs">06</span>
                        <div>
                            <h2 class="font-serif-luxury text-2xl sm:text-[1.65rem] font-normal text-[#18231D]">Guest Information</h2>
                            <p class="text-xs text-[#626A63] font-light">Provide your contact details to issue your instant digital Sanctuary Pass</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="customer_name" class="block text-[11px] uppercase tracking-[0.2em] text-[#8E6A34] font-semibold mb-1.5">Full Name *</label>
                            <div class="relative">
                                <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-[#9E9488] pointer-events-none">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                </span>
                                <input type="text" id="customer_name" name="customer_name" required value="{{ old('customer_name') }}" placeholder="e.g. Eleanor Vance"
                                       class="input-luxury w-full text-xs rounded-xl pl-10 pr-4 py-3 @error('customer_name') border-rose-500 ring-2 ring-rose-200 @enderror">
                            </div>
                            @error('customer_name')
                                <p class="mt-1 text-[11px] text-rose-600 font-medium">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="customer_phone" class="block text-[11px] uppercase tracking-[0.2em] text-[#8E6A34] font-semibold mb-1.5">Phone Number *</label>
                            <div class="relative">
                                <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-[#9E9488] pointer-events-none">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                                </span>
                                <input type="tel" id="customer_phone" name="customer_phone" required minlength="10" maxlength="25" value="{{ old('customer_phone') }}" placeholder="017xxxxxxxx or +88017xxxxxxxx"
                                       class="input-luxury w-full text-xs rounded-xl pl-10 pr-4 py-3 @error('customer_phone') border-rose-500 ring-2 ring-rose-200 @enderror">
                            </div>
                            @error('customer_phone')
                                <p class="mt-1 text-[11px] text-rose-600 font-medium">{{ $message }}</p>
                            @else
                                <p class="mt-1 text-[10px] text-[#78716C] font-light">Minimum 10 digits required for confirmation &amp; SMS</p>
                            @enderror
                        </div>

                        <div class="sm:col-span-2">
                            <label for="customer_email" class="block text-[11px] uppercase tracking-[0.2em] text-[#8E6A34] font-semibold mb-1.5">Email Address (Optional — for digital pass receipt)</label>
                            <div class="relative">
                                <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-[#9E9488] pointer-events-none">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                                </span>
                                <input type="email" id="customer_email" name="customer_email" value="{{ old('customer_email') }}" placeholder="eleanor@example.com"
                                       class="input-luxury w-full text-xs rounded-xl pl-10 pr-4 py-3 @error('customer_email') border-rose-500 ring-2 ring-rose-200 @enderror">
                            </div>
                            @error('customer_email')
                                <p class="mt-1 text-[11px] text-rose-600 font-medium">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

            </div>

            <!-- Right Column: Dark Forest-Obsidian Reservation Summary Pass (5 cols) -->
            <div class="lg:col-span-5">
                <div class="sticky top-28 bg-[#141A16] text-[#F4EEE4] rounded-3xl overflow-hidden shadow-[0_26px_65px_rgba(12,18,14,0.32)] border border-[#CFA96E]/35">
                    <!-- Top Brushed Champagne Gold Accent Strip -->
                    <div class="h-[3px] w-full bg-gradient-to-r from-[#B48948] via-[#E6CB9A] to-[#B48948]"></div>

                    <div class="p-6 sm:p-8 space-y-6">
                        <div class="flex items-start justify-between gap-4">
                            <div>
                                <span class="text-[11px] uppercase tracking-[0.22em] text-[#CFA96E] font-semibold block">Reservation Summary</span>
                                <h3 class="font-serif-luxury text-2xl sm:text-3xl font-normal text-[#FDFBF7] mt-1">Aurelia Sanctum Pass</h3>
                            </div>
                            <span class="px-3 py-1 rounded-full bg-[#CFA96E]/15 border border-[#CFA96E]/35 text-[#E6CB9A] text-[10px] font-mono uppercase tracking-wider shrink-0">
                                Live Pass
                            </span>
                        </div>

                        <div class="space-y-3 text-xs border-y border-white/10 py-5">
                            <div class="flex justify-between items-start gap-3">
                                <span class="text-[#9EABA2] shrink-0">Selected Ritual:</span>
                                <span id="summary-service-name" class="font-semibold text-right text-[#FDFBF7]">Loading...</span>
                            </div>
                            <div class="flex justify-between items-center gap-3">
                                <span class="text-[#9EABA2]">Category:</span>
                                <span id="summary-category" class="font-medium text-[#D5DDD7] text-right">-</span>
                            </div>
                            <div class="flex justify-between items-center gap-3">
                                <span class="text-[#9EABA2]">Duration:</span>
                                <span id="summary-duration" class="font-medium text-[#E6CB9A]">- Minutes</span>
                            </div>
                            <div class="flex justify-between items-center gap-3">
                                <span class="text-[#9EABA2]">Specialist:</span>
                                <span id="summary-therapist" class="font-medium text-[#FDFBF7] text-right">Any Available</span>
                            </div>
                            <div class="flex justify-between items-center gap-3">
                                <span class="text-[#9EABA2]">Schedule:</span>
                                <span id="summary-schedule" class="font-medium text-[#D5DDD7] text-right">-</span>
                            </div>
                            <div class="flex justify-between items-center gap-3">
                                <span class="text-[#9EABA2]">Senses &amp; Touch:</span>
                                <span id="summary-senses" class="font-medium text-[#D5DDD7] text-right">-</span>
                            </div>
                        </div>

                        <!-- Payment Policy -->
                        <div class="bg-white/[0.04] p-4 rounded-2xl border border-[#CFA96E]/20 text-xs space-y-1 text-[#C2CCC5]">
                            <div class="text-[#E6CB9A] font-semibold flex items-center gap-2">
                                <svg class="w-4 h-4 text-[#CFA96E]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                                <span>Sanctuary Concierge Settlement</span>
                            </div>
                            <p class="text-[11px] leading-relaxed font-light text-[#B2BDB5]">
                                Zero online prepayment required. Settle seamlessly upon completion at our concierge desk via card or cash.
                            </p>
                        </div>

                        <!-- Privilege Voucher / Coupon -->
                        <div class="bg-white/[0.04] p-4 rounded-2xl border border-[#CFA96E]/25 space-y-3">
                            <div class="flex items-center justify-between">
                                <label for="coupon-code-input" class="text-[11px] uppercase tracking-wider font-semibold text-[#E6CB9A] flex items-center gap-1.5 cursor-pointer">
                                    <svg class="w-3.5 h-3.5 text-[#CFA96E]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                                    <span>Privilege Voucher / Coupon</span>
                                </label>
                                <button type="button" id="quick-coupon-pill" class="text-[10px] font-mono px-2 py-0.5 rounded bg-[#CFA96E]/20 text-[#E6CB9A] border border-[#CFA96E]/40 hover:bg-[#CFA96E] hover:text-[#141A16] transition cursor-pointer">
                                    Tap: AURELIA25
                                </button>
                            </div>
                            <div class="flex gap-2 items-stretch">
                                <div class="relative flex-1 min-w-0">
                                    <input type="text" id="coupon-code-input" name="coupon_code" placeholder="E.G. AURELIA25"
                                           value="{{ old('coupon_code', $preselectedCouponCode ?? '') }}"
                                           class="w-full h-full min-w-0 px-3.5 py-2.5 rounded-xl bg-[#1C251F] border border-[#CFA96E]/35 text-xs text-[#FDFBF7] placeholder-[#8E9A91] uppercase tracking-wider focus:outline-none focus:border-[#E6CB9A] transition">
                                </div>
                                <button type="button" id="apply-coupon-btn" class="btn-luxury-gold px-5 py-2.5 text-xs uppercase tracking-wider rounded-xl shrink-0 flex items-center justify-center gap-1.5 cursor-pointer">
                                    <span>Apply</span>
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M9 5l7 7-7 7"/></svg>
                                </button>
                            </div>
                            <div id="coupon-feedback" class="text-[11px] hidden font-medium"></div>
                        </div>

                        <!-- Total Price Calculation Breakdown -->
                        <div class="space-y-2.5 pt-2 border-t border-white/10">
                            <div class="flex justify-between items-center text-xs">
                                <span class="text-[#9EABA2]">Base Ritual:</span>
                                <span id="summary-base-price" class="font-medium text-[#FDFBF7]">৳ 0</span>
                            </div>
                            <div class="flex justify-between items-center text-xs" id="summary-addons-row" style="display: none;">
                                <span class="text-[#9EABA2]">Enhancements:</span>
                                <span id="summary-addons-price" class="font-medium text-[#E6CB9A]">+ ৳ 0</span>
                            </div>
                            <div class="flex justify-between items-center text-xs text-emerald-300" id="summary-discount-row" style="display: none;">
                                <span class="flex items-center gap-1.5">
                                    <span>Privilege Discount:</span>
                                    <span id="summary-coupon-badge" class="text-[10px] px-1.5 py-0.5 rounded bg-emerald-400/15 text-emerald-300 border border-emerald-400/30 font-mono"></span>
                                </span>
                                <span id="summary-discount-price" class="font-semibold">- ৳ 0</span>
                            </div>
                            <div class="flex justify-between items-baseline pt-4 border-t border-white/15">
                                <span class="text-xs uppercase font-semibold text-[#CFA96E] tracking-[0.18em]">Total Due:</span>
                                <div class="text-right">
                                    <span id="summary-total" class="font-serif-luxury text-3xl sm:text-4xl font-normal text-[#E6CB9A]">৳ 0</span>
                                    <div class="text-[10px] text-[#9EABA2] mt-0.5">Taxes &amp; mineral amenities included</div>
                                </div>
                            </div>
                        </div>

                        <!-- Primary Gold Submit Button -->
                        <button type="submit" class="btn-luxury-gold w-full py-4 px-6 rounded-full text-xs tracking-[0.2em] uppercase cursor-pointer flex items-center justify-center gap-2">
                            <span>Confirm Appointment Pass</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                        </button>

                        <div class="text-center text-[11px] text-[#9EABA2] flex items-center justify-center gap-1.5 font-light">
                            <svg class="w-3.5 h-3.5 text-[#CFA96E]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                            <span>Instant reference code generated upon booking</span>
                        </div>
                    </div>
                </div>
            </div>

        </form>
    </div>
</div>

@push('scripts')
<script>
    let currentDiscount = 0;
    let appliedCoupon = null;

    function updateSummary() {
        let basePrice = 0;
        const selectedService = document.querySelector('input[name="service_id"]:checked');
        if (selectedService) {
            document.getElementById('summary-service-name').innerText = selectedService.getAttribute('data-name');
            document.getElementById('summary-category').innerText = selectedService.getAttribute('data-category');
            document.getElementById('summary-duration').innerText = selectedService.getAttribute('data-duration') + ' Minutes';
            basePrice = Number(selectedService.getAttribute('data-price')) || 0;
            document.getElementById('summary-base-price').innerText = '৳ ' + basePrice.toLocaleString();
        }

        const selectedTherapist = document.querySelector('input[name="therapist_id"]:checked');
        if (selectedTherapist) {
            document.getElementById('summary-therapist').innerText = selectedTherapist.getAttribute('data-name');
        }

        const dateVal = document.getElementById('booking-date-input')?.value || '';
        const selectedSlot = document.querySelector('input[name="time_slot"]:checked')?.value || '';
        const scheduleEl = document.getElementById('summary-schedule');
        if (scheduleEl) {
            scheduleEl.innerText = [dateVal, selectedSlot].filter(Boolean).join(' • ') || '-';
        }

        const aromaVal = document.getElementById('aroma-select')?.value || '';
        const pressVal = document.getElementById('pressure-select')?.value || '';
        const sensesEl = document.getElementById('summary-senses');
        if (sensesEl) {
            const shortPress = pressVal.split(' ')[0];
            sensesEl.innerText = [aromaVal, shortPress].filter(Boolean).join(' • ') || '-';
        }

        // Calculate Addons
        let addonsTotal = 0;
        document.querySelectorAll('.addon-checkbox:checked').forEach(function(box) {
            addonsTotal += Number(box.dataset.addonPrice) || 0;
        });

        const addonsRow = document.getElementById('summary-addons-row');
        const addonsPriceEl = document.getElementById('summary-addons-price');
        if (addonsTotal > 0) {
            addonsRow.style.display = 'flex';
            addonsPriceEl.innerText = '+ ৳ ' + addonsTotal.toLocaleString();
        } else {
            addonsRow.style.display = 'none';
        }

        const discountRow = document.getElementById('summary-discount-row');
        const discountPriceEl = document.getElementById('summary-discount-price');
        const couponBadge = document.getElementById('summary-coupon-badge');

        if (currentDiscount > 0) {
            discountRow.style.display = 'flex';
            discountPriceEl.innerText = '- ৳ ' + currentDiscount.toLocaleString();
            if (couponBadge && appliedCoupon) {
                couponBadge.innerText = appliedCoupon.code;
            }
        } else {
            discountRow.style.display = 'none';
        }

        const grandTotal = Math.max(0, (basePrice + addonsTotal) - currentDiscount);
        document.getElementById('summary-total').innerText = '৳ ' + grandTotal.toLocaleString();
    }

    function applyCoupon() {
        const input = document.getElementById('coupon-code-input');
        const feedback = document.getElementById('coupon-feedback');
        if (!input || !feedback) return;
        const code = input.value.trim().toUpperCase();

        if (!code) {
            currentDiscount = 0;
            appliedCoupon = null;
            feedback.className = 'text-[11px] text-rose-300 block';
            feedback.innerText = 'Please enter a voucher code.';
            updateSummary();
            return;
        }

        const selectedService = document.querySelector('input[name="service_id"]:checked');
        const basePrice = selectedService ? (Number(selectedService.getAttribute('data-price')) || 0) : 0;
        let addonsTotal = 0;
        document.querySelectorAll('.addon-checkbox:checked').forEach(box => {
            addonsTotal += Number(box.dataset.addonPrice) || 0;
        });
        const subtotal = basePrice + addonsTotal;

        feedback.className = 'text-[11px] text-[#9EABA2] block';
        feedback.innerText = 'Validating voucher code...';

        const tokenMeta = document.querySelector('meta[name="csrf-token"]');
        const csrfToken = tokenMeta ? tokenMeta.getAttribute('content') : '';

        fetch('{{ route("coupon.check") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                code: code,
                total_amount: subtotal,
                service_id: selectedService ? selectedService.value : null,
                customer_phone: document.querySelector('input[name="customer_phone"]')?.value.trim() || null,
                customer_email: document.querySelector('input[name="customer_email"]')?.value.trim() || null
            })
        })
        .then(res => res.json())
        .then(data => {
            if (data.valid) {
                currentDiscount = data.discount;
                appliedCoupon = data.coupon;
                feedback.className = 'text-[11px] text-emerald-300 block font-medium';
                feedback.innerText = 'Privilege code ' + data.coupon.code + ' applied: saved ৳ ' + data.discount.toLocaleString();
            } else {
                currentDiscount = 0;
                appliedCoupon = null;
                feedback.className = 'text-[11px] text-rose-300 block';
                feedback.innerText = data.message || 'Invalid voucher code';
            }
            updateSummary();
        })
        .catch(() => {
            currentDiscount = 0;
            appliedCoupon = null;
            feedback.className = 'text-[11px] text-rose-300 block';
            feedback.innerText = 'Could not validate voucher. Please try again.';
            updateSummary();
        });
    }

    function syncCardHighlights() {
        // 1. Ritual Service Cards
        document.querySelectorAll('.service-option').forEach(card => {
            const radio = card.querySelector('input[type="radio"]');
            const cat = card.querySelector('.srv-cat');
            const name = card.querySelector('.srv-name');
            const dur = card.querySelector('.srv-dur');
            const price = card.querySelector('.srv-price');
            const check = card.querySelector('.srv-check');
            const active = Boolean(radio && radio.checked);

            card.classList.toggle('bg-[#141A16]', active);
            card.classList.toggle('text-[#FDFBF7]', active);
            card.classList.toggle('border-[#CFA96E]', active);
            card.classList.toggle('shadow-[0_12px_30px_rgba(14,22,17,0.22)]', active);
            card.classList.toggle('bg-[#FBF7F0]', !active);
            card.classList.toggle('text-[#18231D]', !active);
            card.classList.toggle('border-[#DFD2BC]', !active);
            card.classList.toggle('hover:bg-white', !active);

            if (cat) {
                cat.classList.toggle('text-[#CFA96E]', active);
                cat.classList.toggle('text-[#8E6A34]', !active);
            }
            if (name) {
                name.classList.toggle('text-[#FDFBF7]', active);
                name.classList.toggle('text-[#18231D]', !active);
            }
            if (dur) {
                dur.classList.toggle('text-[#C2CCC5]', active);
                dur.classList.toggle('text-[#626A63]', !active);
            }
            if (price) {
                price.classList.toggle('text-[#E6CB9A]', active);
                price.classList.toggle('text-[#18231D]', !active);
            }
            if (check) {
                check.classList.toggle('bg-[#CFA96E]', active);
                check.classList.toggle('text-[#141A16]', active);
                check.classList.toggle('border', !active);
                check.classList.toggle('border-[#C9B79B]', !active);
                check.classList.toggle('bg-white/70', !active);
                check.classList.toggle('text-transparent', !active);
            }
        });

        // 2. Specialist Cards
        document.querySelectorAll('.therapist-option').forEach(card => {
            const radio = card.querySelector('input[type="radio"]');
            const name = card.querySelector('.th-name');
            const sub = card.querySelector('.th-sub');
            const check = card.querySelector('.th-check');
            const photo = card.querySelector('.th-photo');
            const avatar = card.querySelector('.th-avatar');
            const active = Boolean(radio && radio.checked);

            card.classList.toggle('bg-[#141A16]', active);
            card.classList.toggle('text-[#FDFBF7]', active);
            card.classList.toggle('border-[#CFA96E]', active);
            card.classList.toggle('shadow-[0_12px_30px_rgba(14,22,17,0.22)]', active);
            card.classList.toggle('bg-[#FBF7F0]', !active);
            card.classList.toggle('text-[#18231D]', !active);
            card.classList.toggle('border-[#DFD2BC]', !active);
            card.classList.toggle('hover:bg-white', !active);

            if (name) {
                name.classList.toggle('text-[#FDFBF7]', active);
                name.classList.toggle('text-[#18231D]', !active);
            }
            if (sub) {
                sub.classList.toggle('text-[#C2CCC5]', active);
                sub.classList.toggle('text-[#626A63]', !active);
            }
            if (photo) {
                photo.classList.toggle('border-[#CFA96E]', active);
                photo.classList.toggle('border-[#DFD2BC]', !active);
            }
            if (avatar) {
                avatar.classList.toggle('bg-[#1E352B]', active);
                avatar.classList.toggle('border-[#CFA96E]', active);
                avatar.classList.toggle('text-[#E6CB9A]', active);
                avatar.classList.toggle('bg-[#EAE0D0]', !active);
                avatar.classList.toggle('border-[#DFD2BC]', !active);
                avatar.classList.toggle('text-[#8E6A34]', !active);
            }
            if (check) {
                check.classList.toggle('bg-[#CFA96E]', active);
                check.classList.toggle('text-[#141A16]', active);
                check.classList.toggle('border', !active);
                check.classList.toggle('border-[#C9B79B]', !active);
                check.classList.toggle('bg-white/70', !active);
                check.classList.toggle('text-transparent', !active);
            }
        });

        // 3. Time Slot Pills
        document.querySelectorAll('.slot-pill').forEach(pill => {
            const radio = pill.querySelector('input[type="radio"]');
            const dot = pill.querySelector('.slot-dot');
            const hint = pill.querySelector('.slot-hint');
            const active = Boolean(radio && radio.checked);

            pill.classList.toggle('bg-[#141A16]', active);
            pill.classList.toggle('text-[#E6CB9A]', active);
            pill.classList.toggle('border-[#CFA96E]', active);
            pill.classList.toggle('font-semibold', active);
            pill.classList.toggle('shadow-md', active);
            pill.classList.toggle('bg-[#FBF7F0]', !active);
            pill.classList.toggle('text-[#18231D]', !active);
            pill.classList.toggle('border-[#DFD2BC]', !active);
            pill.classList.toggle('hover:bg-white', !active);

            if (dot) {
                dot.classList.toggle('bg-[#CFA96E]', active);
                dot.classList.toggle('bg-[#C9B79B]', !active);
            }
            if (hint) {
                hint.classList.toggle('text-[#C8B088]', active);
                hint.classList.toggle('text-[#7D756A]', !active);
            }
        });

        // 4. Aroma Cards
        const currentAroma = document.getElementById('aroma-select')?.value;
        document.querySelectorAll('.aroma-card').forEach(btn => {
            const active = btn.getAttribute('data-value') === currentAroma;
            const dot = btn.querySelector('.aroma-dot');
            const title = btn.querySelector('.aroma-title');
            const note = btn.querySelector('.aroma-note');

            btn.classList.toggle('bg-[#141A16]', active);
            btn.classList.toggle('text-[#FDFBF7]', active);
            btn.classList.toggle('border-[#CFA96E]', active);
            btn.classList.toggle('shadow-md', active);
            btn.classList.toggle('bg-[#FBF7F0]', !active);
            btn.classList.toggle('text-[#18231D]', !active);
            btn.classList.toggle('border-[#DFD2BC]', !active);
            btn.classList.toggle('hover:bg-white', !active);

            if (dot) {
                dot.classList.toggle('bg-[#CFA96E]', active);
                dot.classList.toggle('bg-[#C9B79B]', !active);
            }
            if (title) {
                title.classList.toggle('text-[#FDFBF7]', active);
                title.classList.toggle('text-[#18231D]', !active);
            }
            if (note) {
                note.classList.toggle('text-[#C2CCC5]', active);
                note.classList.toggle('text-[#626A63]', !active);
            }
        });

        // 5. Pressure Cards
        const currentPressure = document.getElementById('pressure-select')?.value;
        document.querySelectorAll('.pressure-card').forEach(btn => {
            const active = btn.getAttribute('data-value') === currentPressure;
            const title = btn.querySelector('.press-title');
            const sub = btn.querySelector('.press-sub');

            btn.classList.toggle('bg-[#141A16]', active);
            btn.classList.toggle('text-[#FDFBF7]', active);
            btn.classList.toggle('border-[#CFA96E]', active);
            btn.classList.toggle('shadow-md', active);
            btn.classList.toggle('bg-[#FBF7F0]', !active);
            btn.classList.toggle('text-[#18231D]', !active);
            btn.classList.toggle('border-[#DFD2BC]', !active);
            btn.classList.toggle('hover:bg-white', !active);

            if (title) {
                title.classList.toggle('text-[#FDFBF7]', active);
                title.classList.toggle('text-[#18231D]', !active);
            }
            if (sub) {
                sub.classList.toggle('text-[#C2CCC5]', active);
                sub.classList.toggle('text-[#626A63]', !active);
            }
        });

        // 6. Addon Checkbox Cards
        document.querySelectorAll('.addon-option').forEach(card => {
            const box = card.querySelector('.addon-checkbox');
            const checkUI = card.querySelector('.addon-box');
            const title = card.querySelector('.addon-title');
            const price = card.querySelector('.addon-price');
            const desc = card.querySelector('.addon-desc');
            const active = Boolean(box && box.checked);

            card.classList.toggle('bg-[#141A16]', active);
            card.classList.toggle('text-[#FDFBF7]', active);
            card.classList.toggle('border-[#CFA96E]', active);
            card.classList.toggle('shadow-md', active);
            card.classList.toggle('bg-[#FBF7F0]', !active);
            card.classList.toggle('text-[#18231D]', !active);
            card.classList.toggle('border-[#DFD2BC]', !active);
            card.classList.toggle('hover:bg-white', !active);

            if (checkUI) {
                checkUI.classList.toggle('bg-[#CFA96E]', active);
                checkUI.classList.toggle('text-[#141A16]', active);
                checkUI.classList.toggle('border', !active);
                checkUI.classList.toggle('border-[#C9B79B]', !active);
                checkUI.classList.toggle('bg-white', !active);
                checkUI.classList.toggle('text-transparent', !active);
            }
            if (title) {
                title.classList.toggle('text-[#FDFBF7]', active);
                title.classList.toggle('text-[#18231D]', !active);
            }
            if (price) {
                price.classList.toggle('bg-[#CFA96E]/20', active);
                price.classList.toggle('text-[#E6CB9A]', active);
                price.classList.toggle('bg-[#EAE0D0]', !active);
                price.classList.toggle('text-[#8E6A34]', !active);
            }
            if (desc) {
                desc.classList.toggle('text-[#C2CCC5]', active);
                desc.classList.toggle('text-[#626A63]', !active);
            }
        });
    }

    // Category filter tabs for rituals
    document.querySelectorAll('.cat-filter-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const filter = this.getAttribute('data-cat-filter');
            document.querySelectorAll('.cat-filter-btn').forEach(b => {
                const isThis = b === this;
                b.className = isThis
                    ? 'cat-filter-btn px-3.5 py-1.5 rounded-full text-[11px] font-semibold uppercase tracking-wider transition cursor-pointer bg-[#141A16] text-[#E6CB9A] border border-[#CFA96E]/50 shadow-xs'
                    : 'cat-filter-btn px-3.5 py-1.5 rounded-full text-[11px] font-medium uppercase tracking-wider transition cursor-pointer bg-[#FBF7F0] text-[#525A53] border border-[#DFD2BC] hover:border-[#CFA96E] hover:text-[#18231D]';
            });
            document.querySelectorAll('.service-option').forEach(card => {
                const match = filter === 'all' || card.getAttribute('data-category-id') === filter;
                card.style.display = match ? 'flex' : 'none';
            });
        });
    });

    // Event bindings for radios, checkboxes, date & sensorial cards
    document.querySelectorAll('input[name="service_id"]').forEach(el => el.addEventListener('change', () => {
        syncCardHighlights();
        updateSummary();
        if (appliedCoupon) applyCoupon();
    }));
    document.querySelectorAll('input[name="therapist_id"]').forEach(el => el.addEventListener('change', () => {
        syncCardHighlights();
        updateSummary();
    }));
    document.querySelectorAll('input[name="time_slot"]').forEach(el => el.addEventListener('change', () => {
        syncCardHighlights();
        updateSummary();
    }));
    document.getElementById('booking-date-input')?.addEventListener('change', updateSummary);

    document.querySelectorAll('.aroma-card').forEach(btn => btn.addEventListener('click', function() {
        const select = document.getElementById('aroma-select');
        if (select) {
            select.value = this.getAttribute('data-value');
        }
        syncCardHighlights();
        updateSummary();
    }));

    document.querySelectorAll('.pressure-card').forEach(btn => btn.addEventListener('click', function() {
        const select = document.getElementById('pressure-select');
        if (select) {
            select.value = this.getAttribute('data-value');
        }
        syncCardHighlights();
        updateSummary();
    }));

    document.querySelectorAll('.addon-checkbox').forEach(el => el.addEventListener('change', () => {
        syncCardHighlights();
        updateSummary();
        if (appliedCoupon) applyCoupon();
    }));

    document.getElementById('quick-coupon-pill')?.addEventListener('click', () => {
        const input = document.getElementById('coupon-code-input');
        if (input) {
            input.value = 'AURELIA25';
            applyCoupon();
        }
    });

    document.querySelector('input[name="customer_phone"]')?.addEventListener('blur', () => {
        if (appliedCoupon) applyCoupon();
    });
    document.querySelector('input[name="customer_email"]')?.addEventListener('blur', () => {
        if (appliedCoupon) applyCoupon();
    });

    document.getElementById('apply-coupon-btn')?.addEventListener('click', applyCoupon);
    document.getElementById('coupon-code-input')?.addEventListener('keydown', function(e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            applyCoupon();
        }
    });

    // Clean & append chosen enhancements into special notes on submit
    document.getElementById('booking-form')?.addEventListener('submit', function() {
        const checkedAddons = [];
        document.querySelectorAll('.addon-checkbox:checked').forEach(function(box) {
            checkedAddons.push(box.value);
        });

        const notesInput = document.getElementById('special-notes-input');
        if (notesInput) {
            let cleanNotes = notesInput.value.replace(/\[Selected Enhancements:[^\]]*\]/g, '').trim();
            if (checkedAddons.length > 0) {
                const addonText = '[Selected Enhancements: ' + checkedAddons.join(', ') + ']';
                cleanNotes = (cleanNotes ? cleanNotes + ' ' : '') + addonText;
            }
            notesInput.value = cleanNotes;
        }
    });

    syncCardHighlights();
    updateSummary();
    if (document.getElementById('coupon-code-input')?.value.trim()) {
        applyCoupon();
    }

    const activeService = document.querySelector('input[name="service_id"]:checked');
    if (activeService) {
        activeService.closest('.service-option')?.scrollIntoView({ block: 'nearest' });
    }

    @if($errors->any())
        setTimeout(() => {
            const firstError = document.querySelector('.border-rose-500') || document.querySelector('.text-rose-600');
            if (firstError) {
                firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
                const inputToFocus = firstError.closest('div')?.querySelector('input, select, textarea');
                if (inputToFocus) inputToFocus.focus();
            }
        }, 150);
    @endif
</script>
@endpush
@endsection
