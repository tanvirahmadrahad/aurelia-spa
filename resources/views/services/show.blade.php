@extends('layouts.app')

@section('title', $service->name . ' — AURELIA Thermal Baths')
@section('meta_description', $service->name . ': ' . ($service->tagline ?? $service->description))

@section('content')
<div class="py-16 sm:py-24 bg-[#F4EEE4] text-[#171513] min-h-screen">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
        
        <!-- Breadcrumb Navigation -->
        <nav class="flex items-center gap-2 text-xs uppercase tracking-widest text-[#8C827A] font-medium">
            <a href="{{ route('home') }}" class="hover:text-[#171513] transition">Sanctuary</a>
            <span>/</span>
            <a href="{{ route('services.index') }}" class="hover:text-[#171513] transition">Rituals</a>
            <span>/</span>
            <a href="{{ route('services.index') }}?category={{ $service->category->slug ?? '' }}" class="hover:text-[#171513] transition">{{ $service->category->name ?? 'Protocol' }}</a>
            <span>/</span>
            <span class="text-[#171513] font-semibold">{{ $service->name }}</span>
        </nav>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-start">
            
            <!-- Left Details (7 cols) -->
            <div class="lg:col-span-7 space-y-8">
                
                <div class="bg-white rounded-3xl overflow-hidden border border-[#E3D7C4] shadow-[0_4px_30px_rgba(23,21,19,0.04)]">
                    <div class="relative h-[380px] sm:h-[440px] overflow-hidden bg-[#EBE5DB]">
                        <img src="{{ $service->image_url }}" alt="{{ $service->name }}" class="w-full h-full object-cover">
                        <div class="absolute inset-0 bg-gradient-to-t from-[#171513]/70 via-[#171513]/20 to-transparent"></div>
                        
                        <div class="absolute bottom-8 left-8 right-8 text-white space-y-2">
                            <span class="bg-white/90 backdrop-blur-md text-[#171513] text-[11px] font-semibold px-3 py-1 rounded-full uppercase tracking-widest inline-block shadow-sm">
                                {{ $service->category->name ?? 'Thermal Bath Ritual' }}
                            </span>
                            <h1 class="font-serif text-3xl sm:text-4xl lg:text-5xl font-light text-white leading-tight">
                                {{ $service->name }}
                            </h1>
                            @if($service->tagline)
                                <p class="text-sm text-stone-200 font-light italic">
                                    {{ $service->tagline }}
                                </p>
                            @endif
                        </div>
                    </div>

                    <div class="p-8 sm:p-10 space-y-8">
                        <div>
                            <span class="text-xs uppercase tracking-widest text-[#B49464] font-semibold block mb-2">Restorative Experience</span>
                            <h2 class="font-serif text-2xl sm:text-3xl font-light text-[#171513] mb-4">Ritual Overview</h2>
                            <p class="text-base text-[#5C554E] leading-relaxed font-sans font-light">
                                {{ $service->description }}
                            </p>
                        </div>

                        <!-- Benefits -->
                        @if($service->benefits && count($service->benefits))
                            <div class="pt-8 border-t border-[#E3D7C4]">
                                <span class="text-xs uppercase tracking-widest text-[#5F6F52] font-semibold block mb-2">Physiological Benefits</span>
                                <h3 class="font-serif text-xl font-light text-[#171513] mb-4">Therapeutic &amp; Cellular Adaptations</h3>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    @foreach($service->benefits as $benefit)
                                        <div class="flex items-start gap-3 text-sm text-[#5C554E]">
                                            <div class="w-5 h-5 rounded-full bg-[#5F6F52]/10 text-[#5F6F52] flex items-center justify-center shrink-0 mt-0.5">
                                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M5 13l4 4L19 7"/></svg>
                                            </div>
                                            <span class="leading-relaxed font-light">{{ $benefit }}</span>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        <!-- Aromatics & Botanical Compounding -->
                        @if($service->aroma_pairings && count($service->aroma_pairings))
                            <div class="pt-8 border-t border-[#E3D7C4]">
                                <span class="text-xs uppercase tracking-widest text-[#B49464] font-semibold block mb-2">Olfactory Stillness</span>
                                <h3 class="font-serif text-xl font-light text-[#171513] mb-4">Aromatic Botanical Infusions</h3>
                                <div class="flex flex-wrap gap-2.5">
                                    @foreach($service->aroma_pairings as $aroma)
                                        <span class="text-xs font-medium bg-[#EAE0D0] text-[#5C554E] px-4 py-2 rounded-full border border-[#E3D7C4]">
                                            {{ $aroma }}
                                        </span>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Right 1 Col: Dark Forest-Obsidian Reservation Pass Card (5 cols) -->
            <div class="lg:col-span-5 space-y-6">
                <div class="bg-[#141A16] text-[#F4EEE4] rounded-3xl overflow-hidden border border-[#CFA96E]/40 shadow-[0_26px_65px_rgba(12,18,14,0.3)] sticky top-28">
                    <div class="h-[3px] w-full bg-gradient-to-r from-[#B48948] via-[#E6CB9A] to-[#B48948]"></div>
                    <div class="p-8 space-y-6">
                        <div>
                            <span class="text-xs uppercase tracking-widest text-[#CFA96E] font-semibold block mb-1">Ritual Reservation</span>
                            <div class="flex items-baseline justify-between pb-4 border-b border-white/15">
                                <div>
                                    <span class="text-3xl sm:text-4xl font-serif-luxury font-normal text-[#E6CB9A]">৳ {{ number_format($service->price) }}</span>
                                    <span class="text-xs text-[#9EABA2] block mt-0.5">All mineral taxes included</span>
                                </div>
                                <span class="text-xs font-semibold px-3 py-1 rounded-full bg-[#CFA96E]/15 border border-[#CFA96E]/35 text-[#E6CB9A]">
                                    {{ $service->duration_minutes }} Minutes
                                </span>
                            </div>
                        </div>

                        <div class="space-y-4 text-sm text-[#D5DDD7]">
                            <div class="flex items-start gap-3">
                                <div class="w-6 h-6 rounded-full bg-[#CFA96E]/15 text-[#E6CB9A] border border-[#CFA96E]/35 flex items-center justify-center shrink-0 mt-0.5">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                </div>
                                <span><strong class="text-[#FDFBF7]">{{ $service->duration_minutes }} Minutes</strong> of uninterrupted therapeutic immersion</span>
                            </div>
                            <div class="flex items-start gap-3">
                                <div class="w-6 h-6 rounded-full bg-[#CFA96E]/15 text-[#E6CB9A] border border-[#CFA96E]/35 flex items-center justify-center shrink-0 mt-0.5">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                                </div>
                                <span>Includes warmed linen robe, private locker &amp; mountain mineral tea</span>
                            </div>
                            <div class="flex items-start gap-3">
                                <div class="w-6 h-6 rounded-full bg-[#CFA96E]/15 text-[#E6CB9A] border border-[#CFA96E]/35 flex items-center justify-center shrink-0 mt-0.5">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                                </div>
                                <span>Instant digital pass issued upon reservation; no prepayment required</span>
                            </div>
                        </div>

                        <a href="{{ route('booking.index') }}?service_id={{ $service->id }}" 
                           class="btn-luxury-gold w-full inline-flex items-center justify-center gap-2 py-4 px-6 rounded-full text-xs uppercase tracking-widest">
                            <span>Reserve This Treatment</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                        </a>

                        <div class="text-center pt-2">
                            <a href="tel:{{ site_setting('site_phone', '+880 1800 287354') }}" class="text-xs text-[#9EABA2] hover:text-[#E6CB9A] transition font-medium">
                                Concierge Inquiries: {{ site_setting('site_phone', '+880 1800 287354') }}
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
