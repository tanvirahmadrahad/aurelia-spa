@extends('layouts.admin')

@section('title', 'Email Templates Studio')
@section('header_title', 'Email Templates Studio')
@section('header_subtitle', 'Preview and test luxury customer email communications and automated dispatch flows')

@section('content')
<div class="space-y-8">

    <!-- Top Info Banner -->
    <div class="bg-white p-6 sm:p-8 rounded-3xl border border-[#EDE4D3] shadow-sm flex flex-col md:flex-row md:items-center justify-between gap-6">
        <div class="space-y-1.5 max-w-2xl">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[#C5A880]/15 text-[#9B7B4B] text-[11px] font-semibold uppercase tracking-wider">
                <span class="w-1.5 h-1.5 rounded-full bg-[#9B7B4B]"></span>
                <span>Active Automated Dispatch</span>
            </div>
            <h2 class="font-serif font-bold text-xl text-[#1A2C24]">Luxury Sanctuary Email Architecture</h2>
            <p class="text-xs sm:text-sm text-[#7A6E5F] leading-relaxed">
                All templates are rendered with quiet luxury styling, responsive table structures, and Sumi's Beauty World brand typography. You can inspect the real HTML rendering in your browser or send sample dispatches to your personal inbox.
            </p>
        </div>
        <div class="flex items-center gap-3 shrink-0">
            <a href="{{ route('admin.settings.index') }}" class="px-5 py-2.5 rounded-xl border border-[#EDE4D3] text-xs font-semibold uppercase tracking-wider text-[#1A2C24] hover:bg-[#FAF7F2] transition">
                SMTP Settings
            </a>
        </div>
    </div>

    <!-- Template Catalog Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($templates as $key => $tpl)
            <div class="bg-white rounded-3xl border border-[#EDE4D3] shadow-sm p-6 sm:p-7 flex flex-col justify-between hover:shadow-md transition group">
                <div class="space-y-3">
                    <div class="flex items-center justify-between gap-2">
                        <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider {{ str_contains($tpl['audience'], 'Admin') ? 'bg-amber-100 text-amber-900' : 'bg-emerald-100 text-emerald-900' }}">
                            {{ $tpl['audience'] }}
                        </span>
                        <span class="text-[11px] text-[#A89F91] font-medium">
                            Trigger: {{ $tpl['trigger'] }}
                        </span>
                    </div>

                    <h3 class="font-serif font-bold text-lg text-[#1A2C24] group-hover:text-[#9B7B4B] transition">
                        {{ $tpl['title'] }}
                    </h3>

                    <p class="text-xs text-[#6B5E4F] leading-relaxed">
                        {{ $tpl['description'] }}
                    </p>
                </div>

                <div class="mt-6 pt-5 border-t border-[#F2ECE1] space-y-3">
                    <div class="flex items-center gap-2">
                        <!-- Code Edit & Studio Preview Button -->
                        <a href="{{ route('admin.email-templates.edit', $key) }}"
                           class="flex-1 text-center py-2.5 px-3 rounded-xl bg-[#1A2C24] text-[#FAF7F2] text-xs font-semibold uppercase tracking-wider hover:bg-[#233A30] transition flex items-center justify-center gap-1.5 shadow-xs">
                            <svg class="w-3.5 h-3.5 text-[#C5A880]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                            <span>Edit Code &amp; Preview</span>
                        </a>

                        <!-- Open Raw Preview in External Tab -->
                        <a href="{{ route('admin.email-templates.preview', $key) }}" target="_blank" title="Open in separate tab"
                           class="p-2.5 rounded-xl border border-[#EDE4D3] text-[#7A6E5F] hover:text-[#1A2C24] hover:bg-[#FAF7F2] transition flex items-center justify-center">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                        </a>
                    </div>

                    <!-- Dispatch Sample Form -->
                    <form action="{{ route('admin.email-templates.send-sample', $key) }}" method="POST" class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2">
                        @csrf
                        <input type="email" name="sample_email" required value="{{ auth()->user()->email ?? 'admin@sumisbeautyworld.com' }}"
                               placeholder="your@email.com"
                               class="w-full px-3 py-1.5 text-xs rounded-lg border border-[#EDE4D3] focus:outline-none focus:border-[#C5A880]">
                        <button type="submit" class="px-3 py-1.5 bg-[#F2ECE1] hover:bg-[#C5A880] text-[#1A2C24] text-[11px] font-bold rounded-lg uppercase tracking-wider transition shrink-0 whitespace-nowrap text-center">
                            Send Sample
                        </button>
                    </form>
                </div>
            </div>
        @endforeach
    </div>

</div>
@endsection
