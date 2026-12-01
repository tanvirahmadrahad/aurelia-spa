@extends('layouts.app')

@section('title', 'Bespoke Gift Vouchers & Wax-Sealed Cards — AURELIA Sanctuary')
@section('meta_description', 'Present a timeless sanctuary experience with Aurelia bespoke wax-sealed folio gift cards, rosewood gift boxes, and instant obsidian digital passes.')

@section('content')

    <!-- Editorial Page Header -->
    <section class="relative bg-[#141A16] text-[#FDFBF7] py-16 sm:py-20 border-b border-[#C9A66B]/25 overflow-hidden print:hidden">
        <div class="absolute -right-24 -top-24 w-80 h-80 rounded-full bg-[#CFA96E]/10 blur-3xl pointer-events-none"></div>
        <div class="max-w-[1520px] mx-auto px-4 sm:px-6 lg:px-10 relative z-10 text-center max-w-3xl">
            <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full text-[10px] font-bold uppercase tracking-[0.22em] bg-[#CFA96E]/15 text-[#E6CB9A] border border-[#CFA96E]/35 mb-4">
                The Art of Sanctuary Gifting
            </span>
            <h1 class="font-serif-luxury text-4xl sm:text-5xl lg:text-6xl font-bold leading-tight">
                Wax-Sealed <span class="italic font-normal text-[#E6CB9A]">Gift Vouchers</span>
            </h1>
            <p class="mt-4 text-sm sm:text-base text-[#D0D8D1] font-light leading-relaxed max-w-2xl mx-auto">
                Customize a golden-foil invitation to quietude — presented either as an embossed cotton-paper folio sealed in botanical wax or an instant Obsidian digital pass.
            </p>
        </div>
    </section>

    <!-- Interactive Bespoke Voucher Builder -->
    <section class="py-16 sm:py-20 bg-[#F4EEE4]">
        <div class="max-w-[1380px] mx-auto px-4 sm:px-6 lg:px-8">

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">

                <!-- Left Panel: Voucher Customization Studio -->
                <div class="lg:col-span-6 card-luxury-elevated rounded-3xl p-7 sm:p-10 print:hidden">
                    <span class="text-[11px] font-bold uppercase tracking-[0.22em] text-[#8E6A34] block mb-1">
                        Atelier Studio
                    </span>
                    <h2 class="font-serif-luxury text-2xl sm:text-3xl font-bold text-[#18231D] mb-6">
                        Personalize Your Invitation
                    </h2>

                    <!-- Step 1: Select Denomination Tier -->
                    <div class="mb-7">
                        <label class="block text-[11px] uppercase tracking-[0.2em] text-[#626A63] font-bold mb-3">
                            01 &bull; Select Sanctuary Value
                        </label>
                        <div class="grid grid-cols-2 gap-3">
                            @php
                                $giftTiers = [
                                    ['amount' => '৳ 4,500', 'title' => 'Serenity Escape', 'subtitle' => '60-Min Signature Massage or Facial'],
                                    ['amount' => '৳ 9,800', 'title' => 'Thermal Contrast Pass', 'subtitle' => '6-Pool Circuit & Nordic Cedar Suite'],
                                    ['amount' => '৳ 18,500', 'title' => 'Royal 24K Ritual', 'subtitle' => 'Half-Day Hydrotherapy & Gold Facial'],
                                    ['amount' => '৳ 24,000', 'title' => 'Full-Day Couples Oasis', 'subtitle' => 'Private Candlelit Suite for Two'],
                                ];
                            @endphp
                            @foreach($giftTiers as $idx => $tier)
                                <button type="button"
                                        data-tier-amount="{{ $tier['amount'] }}"
                                        data-tier-title="{{ $tier['title'] }}"
                                        class="gift-tier-btn text-left p-4 rounded-2xl border transition-all duration-200 cursor-pointer {{ $idx === 1 ? 'bg-[#141A16] text-[#FDFBF7] border-[#CFA96E] shadow-lg' : 'bg-[#FBF7F0] text-[#18231D] border-[#DFD2BC] hover:border-[#CFA96E]' }}">
                                    <span class="font-serif-luxury text-xl font-bold block {{ $idx === 1 ? 'text-[#E6CB9A]' : 'text-[#18231D]' }}">{{ $tier['amount'] }}</span>
                                    <span class="text-xs font-semibold block mt-0.5">{{ $tier['title'] }}</span>
                                    <span class="text-[10px] block mt-1 {{ $idx === 1 ? 'text-[#B8C4BC]' : 'text-[#6A6F6A]' }}">{{ $tier['subtitle'] }}</span>
                                </button>
                            @endforeach
                        </div>
                    </div>

                    <!-- Step 2: Presentation Medium -->
                    <div class="mb-7">
                        <label class="block text-[11px] uppercase tracking-[0.2em] text-[#626A63] font-bold mb-3">
                            02 &bull; Presentation Format
                        </label>
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5">
                            @php
                                $formats = [
                                    'Embossed Wax-Sealed Folio',
                                    'Obsidian Digital Pass',
                                    'Rosewood Lacquer Gift Box',
                                ];
                            @endphp
                            @foreach($formats as $idx => $format)
                                <button type="button"
                                        data-format="{{ $format }}"
                                        class="gift-format-btn px-3.5 py-2.5 rounded-xl border text-[11px] font-semibold text-center transition cursor-pointer {{ $idx === 0 ? 'bg-[#141A16] text-[#E6CB9A] border-[#CFA96E]' : 'bg-[#FBF7F0] text-[#354038] border-[#DFD2BC] hover:border-[#CFA96E]' }}">
                                    {{ $format }}
                                </button>
                            @endforeach
                        </div>
                    </div>

                    <!-- Step 3: Recipient & Personal Dedication -->
                    <div class="space-y-4">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="gift-recipient-input" class="block text-[11px] uppercase tracking-[0.18em] text-[#626A63] font-bold mb-1.5">
                                    Recipient Name
                                </label>
                                <input id="gift-recipient-input"
                                       type="text"
                                       maxlength="60"
                                       value="Samira Rahman"
                                       placeholder="Guest full name"
                                       class="input-luxury w-full rounded-xl px-4 py-3 text-sm">
                            </div>
                            <div>
                                <label for="gift-sender-input" class="block text-[11px] uppercase tracking-[0.18em] text-[#626A63] font-bold mb-1.5">
                                    Gifted By
                                </label>
                                <input id="gift-sender-input"
                                       type="text"
                                       maxlength="60"
                                       value="Tanvir & Family"
                                       placeholder="Your name"
                                       class="input-luxury w-full rounded-xl px-4 py-3 text-sm">
                            </div>
                        </div>

                        <div>
                            <label for="gift-note-input" class="block text-[11px] uppercase tracking-[0.18em] text-[#626A63] font-bold mb-1.5">
                                Personal Calligraphy Note
                            </label>
                            <textarea id="gift-note-input"
                                      rows="3"
                                      maxlength="220"
                                      class="input-luxury w-full rounded-xl px-4 py-3 text-sm"
                                      placeholder="Write a serene personal dedication...">Wishing you hours of uninterrupted silence, warm cedar steam, and deep restorative peace.</textarea>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="mt-8 pt-6 border-t border-[#EFE6D8] flex flex-col sm:flex-row gap-3">
                        <a href="{{ route('contact') }}" class="btn-luxury-gold flex-1 py-3.5 px-6 rounded-full text-xs font-bold uppercase tracking-[0.16em] text-center inline-flex items-center justify-center gap-2">
                            <span>Order via Concierge</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                        </a>
                        <button type="button" onclick="window.print()" class="btn-luxury-outline py-3.5 px-6 rounded-full text-xs font-bold uppercase tracking-[0.16em] cursor-pointer">
                            Print Voucher Preview
                        </button>
                    </div>
                </div>

                <!-- Right Panel: Live Dark-Obsidian Gold-Foil Wax-Sealed Voucher Preview -->
                <div class="lg:col-span-6 lg:sticky lg:top-28">
                    <div class="relative rounded-[2rem] bg-[#141A16] text-[#FDFBF7] p-3 sm:p-4 shadow-[0_30px_80px_rgba(12,18,14,0.32)] border border-[#CFA96E]/55">
                        <div class="rounded-[1.5rem] border border-[#CFA96E]/35 p-7 sm:p-10 relative overflow-hidden"
                             style="background: radial-gradient(circle at top right, rgba(207, 169, 110, 0.14), transparent 55%), linear-gradient(155deg, #17201A 0%, #101512 100%);">

                            <!-- Top Foil Stamp Bar -->
                            <div class="flex items-start justify-between gap-4 border-b border-[#CFA96E]/25 pb-6">
                                <div>
                                    <span class="text-[10px] font-bold uppercase tracking-[0.28em] text-[#CFA96E] block mb-1.5">
                                        Official Privilege Invitation
                                    </span>
                                    <h3 class="font-serif-luxury text-2xl sm:text-3xl font-semibold tracking-[0.14em] text-[#E6CB9A] uppercase">
                                        AURELIA
                                    </h3>
                                    <span class="text-[9px] uppercase tracking-[0.26em] text-[#9EABA2]">
                                        Day Spa &bull; Thermal Sanctuary
                                    </span>
                                </div>

                                <!-- Gold Botanical Wax Seal Medallion -->
                                <div class="w-16 h-16 sm:w-20 sm:h-20 rounded-full border-2 border-[#CFA96E]/60 bg-gradient-to-br from-[#DEC08D] via-[#B88E4F] to-[#8E6A34] flex items-center justify-center shadow-[0_8px_25px_rgba(207,169,110,0.35)] shrink-0">
                                    <div class="w-12 h-12 sm:w-14 sm:h-14 rounded-full border border-[#141A16]/35 flex flex-col items-center justify-center text-[#141A16]">
                                        <svg class="w-6 h-6" viewBox="0 0 32 32" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M16 7c2.4 3.5 2.4 7.5 0 11-2.4-3.5-2.4-7.5 0-11z"/>
                                            <path d="M16 18c-3-1.8-5.2-4.6-5.3-7.5 2.5.8 4.4 2.5 5.3 4.6"/>
                                            <path d="M16 18c3-1.8 5.2-4.6 5.3-7.5-2.5.8-4.4 2.5-5.3 4.6"/>
                                            <path d="M9.5 23h13"/>
                                        </svg>
                                        <span class="text-[7px] font-bold uppercase tracking-[0.2em]">Sealed</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Core Recipient & Value Reveal -->
                            <div class="py-8 space-y-6">
                                <div class="flex flex-wrap items-end justify-between gap-4">
                                    <div>
                                        <span class="text-[10px] uppercase tracking-[0.22em] text-[#9EABA2] block mb-1">
                                            Presented With Compliments To
                                        </span>
                                        <p id="preview-recipient" class="font-serif-luxury text-3xl sm:text-4xl italic text-[#FDFBF7]">
                                            Samira Rahman
                                        </p>
                                    </div>
                                    <div class="text-left sm:text-right">
                                        <span id="preview-tier-title" class="text-[10px] uppercase tracking-[0.22em] text-[#CFA96E] block mb-1">
                                            Thermal Contrast Pass
                                        </span>
                                        <p id="preview-amount" class="font-serif-luxury text-3xl sm:text-4xl font-bold text-[#E6CB9A]">
                                            ৳ 9,800
                                        </p>
                                    </div>
                                </div>

                                <!-- Calligraphy Note Block -->
                                <div class="rounded-2xl bg-white/[0.04] border border-[#CFA96E]/20 p-5">
                                    <p id="preview-note" class="font-serif-luxury italic text-base sm:text-lg text-[#EAE4D8] leading-relaxed">
                                        &ldquo;Wishing you hours of uninterrupted silence, warm cedar steam, and deep restorative peace.&rdquo;
                                    </p>
                                    <p class="text-[11px] uppercase tracking-[0.18em] text-[#CFA96E] mt-3 font-semibold">
                                        From &mdash; <span id="preview-sender" class="text-[#FDFBF7]">Tanvir &amp; Family</span>
                                    </p>
                                </div>
                            </div>

                            <!-- Footer Metadata Bar -->
                            <div class="pt-5 border-t border-[#CFA96E]/20 flex flex-wrap items-center justify-between gap-3 text-[11px] text-[#9EABA2]">
                                <span id="preview-format" class="px-3 py-1 rounded-full bg-white/5 border border-[#CFA96E]/30 text-[#E6CB9A] font-medium">
                                    Embossed Wax-Sealed Folio
                                </span>
                                <span class="tracking-wider uppercase text-[10px]">
                                    Valid 12 Months &bull; Gulshan-2, Dhaka
                                </span>
                            </div>

                        </div>
                    </div>

                    <p class="text-center text-xs text-[#626A63] mt-4 font-light print:hidden">
                        Each physical folio is hand-sealed on 450gsm cotton paper or dispatched instantly via email concierge.
                    </p>
                </div>

            </div>

            <!-- 3 Hospitality Guarantees -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-16 print:hidden">
                <div class="card-luxury-elevated rounded-2xl p-7">
                    <span class="text-[10px] font-bold uppercase tracking-[0.2em] text-[#8E6A34] block mb-2">Flexibility</span>
                    <h3 class="font-serif-luxury text-xl font-bold text-[#18231D] mb-2">12-Month Redemption</h3>
                    <p class="text-xs sm:text-sm text-[#525A53] font-light leading-relaxed">
                        Recipients may redeem the voucher value toward any massage ritual, thermal bathing circuit, or private suite date of their choosing.
                    </p>
                </div>

                <div class="card-luxury-elevated rounded-2xl p-7">
                    <span class="text-[10px] font-bold uppercase tracking-[0.2em] text-[#8E6A34] block mb-2">White-Glove Dispatch</span>
                    <h3 class="font-serif-luxury text-xl font-bold text-[#18231D] mb-2">Dhaka Courier Delivery</h3>
                    <p class="text-xs sm:text-sm text-[#525A53] font-light leading-relaxed">
                        Complimentary same-day private courier across Gulshan, Banani, and Baridhara for waxed cotton folios and cedar boxes.
                    </p>
                </div>

                <div class="card-luxury-elevated rounded-2xl p-7">
                    <span class="text-[10px] font-bold uppercase tracking-[0.2em] text-[#8E6A34] block mb-2">Guest Welcome</span>
                    <h3 class="font-serif-luxury text-xl font-bold text-[#18231D] mb-2">Complimentary Tea Ritual</h3>
                    <p class="text-xs sm:text-sm text-[#525A53] font-light leading-relaxed">
                        Every voucher holder is greeted with warm chamomile botanical elixir, eucalyptus towel service, and pre-ritual acoustic lounge access.
                    </p>
                </div>
            </div>

        </div>
    </section>

@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const tierBtns = document.querySelectorAll('.gift-tier-btn');
        const formatBtns = document.querySelectorAll('.gift-format-btn');
        const recipientInput = document.getElementById('gift-recipient-input');
        const senderInput = document.getElementById('gift-sender-input');
        const noteInput = document.getElementById('gift-note-input');

        const previewAmount = document.getElementById('preview-amount');
        const previewTierTitle = document.getElementById('preview-tier-title');
        const previewFormat = document.getElementById('preview-format');
        const previewRecipient = document.getElementById('preview-recipient');
        const previewSender = document.getElementById('preview-sender');
        const previewNote = document.getElementById('preview-note');

        tierBtns.forEach((btn) => {
            btn.addEventListener('click', function() {
                const amount = this.getAttribute('data-tier-amount');
                const title = this.getAttribute('data-tier-title');

                tierBtns.forEach((b) => {
                    b.classList.remove('bg-[#141A16]', 'text-[#FDFBF7]', 'border-[#CFA96E]', 'shadow-lg');
                    b.classList.add('bg-[#FBF7F0]', 'text-[#18231D]', 'border-[#DFD2BC]');
                    const priceSpan = b.querySelector('span:first-child');
                    const subSpan = b.querySelector('span:last-child');
                    if (priceSpan) {
                        priceSpan.classList.remove('text-[#E6CB9A]');
                        priceSpan.classList.add('text-[#18231D]');
                    }
                    if (subSpan) {
                        subSpan.classList.remove('text-[#B8C4BC]');
                        subSpan.classList.add('text-[#6A6F6A]');
                    }
                });

                this.classList.remove('bg-[#FBF7F0]', 'text-[#18231D]', 'border-[#DFD2BC]');
                this.classList.add('bg-[#141A16]', 'text-[#FDFBF7]', 'border-[#CFA96E]', 'shadow-lg');
                const activePrice = this.querySelector('span:first-child');
                const activeSub = this.querySelector('span:last-child');
                if (activePrice) {
                    activePrice.classList.remove('text-[#18231D]');
                    activePrice.classList.add('text-[#E6CB9A]');
                }
                if (activeSub) {
                    activeSub.classList.remove('text-[#6A6F6A]');
                    activeSub.classList.add('text-[#B8C4BC]');
                }

                if (previewAmount) { previewAmount.textContent = amount; }
                if (previewTierTitle) { previewTierTitle.textContent = title; }
            });
        });

        formatBtns.forEach((btn) => {
            btn.addEventListener('click', function() {
                const fmt = this.getAttribute('data-format');
                formatBtns.forEach((b) => {
                    b.classList.remove('bg-[#141A16]', 'text-[#E6CB9A]', 'border-[#CFA96E]');
                    b.classList.add('bg-[#FBF7F0]', 'text-[#354038]', 'border-[#DFD2BC]');
                });
                this.classList.remove('bg-[#FBF7F0]', 'text-[#354038]', 'border-[#DFD2BC]');
                this.classList.add('bg-[#141A16]', 'text-[#E6CB9A]', 'border-[#CFA96E]');
                if (previewFormat) { previewFormat.textContent = fmt; }
            });
        });

        if (recipientInput && previewRecipient) {
            recipientInput.addEventListener('input', function() {
                previewRecipient.textContent = this.value.trim() || 'Esteemed Guest';
            });
        }

        if (senderInput && previewSender) {
            senderInput.addEventListener('input', function() {
                previewSender.textContent = this.value.trim() || 'With Warmest Regards';
            });
        }

        if (noteInput && previewNote) {
            noteInput.addEventListener('input', function() {
                const text = this.value.trim() || 'Wishing you hours of uninterrupted silence and deep peace.';
                previewNote.innerHTML = '&ldquo;' + text.replace(/</g, '&lt;').replace(/>/g, '&gt;') + '&rdquo;';
            });
        }
    });
</script>
@endpush
