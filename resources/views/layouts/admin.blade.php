<!DOCTYPE html>
<html lang="en" class="h-full bg-[#F4EFE6]">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Admin Sanctuary') — Sumi's Beauty World</title>

    <!-- Favicon -->
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><circle cx='50' cy='50' r='48' fill='%231A2C24' stroke='%23C5A880' stroke-width='2'/><text x='50%' y='58%' dominant-baseline='middle' text-anchor='middle' font-family='Georgia,serif' font-size='42' fill='%23C5A880'>S</text></svg>">

    <!-- Fonts & Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        [x-cloak] { display: none !important; }
        /* Hide browser default number input spin-button arrows */
        input[type="number"]::-webkit-outer-spin-button,
        input[type="number"]::-webkit-inner-spin-button {
            -webkit-appearance: none !important;
            margin: 0 !important;
        }
        input[type="number"] {
            -moz-appearance: textfield !important;
            appearance: textfield !important;
        }
    </style>
</head>
<body class="h-full text-[#2C2723] antialiased selection:bg-[#C5A880]/30 selection:text-[#1A2C24]">

    <div class="min-h-full flex">

        <!-- Desktop Sidebar Navigation -->
        <aside class="hidden lg:flex lg:w-72 lg:flex-col lg:fixed lg:inset-y-0 bg-[#1A2C24] text-[#FAF7F2] border-r border-[#C5A880]/20 z-40">
            <!-- Brand Lockup -->
            <div class="flex items-center justify-between h-20 px-6 border-b border-[#FAF7F2]/10 bg-[#14221C]">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 group">
                    <img src="{{ asset('images/logo.svg') }}" alt="Sumi's Beauty World" class="h-10 w-auto invert brightness-200">
                    <span class="text-xs uppercase tracking-[0.2em] font-semibold text-[#C5A880] border-l border-[#C5A880]/30 pl-3">Admin</span>
                </a>
            </div>

            <!-- Navigation Links -->
            <div class="flex-1 flex flex-col justify-between overflow-y-auto px-4 py-6 space-y-6">
                <nav class="space-y-1.5 text-sm font-medium">
                    <!-- Dashboard -->
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3.5 px-3.5 py-2.5 rounded-xl transition-all duration-200 {{ request()->routeIs('admin.dashboard') ? 'bg-[#C5A880] text-[#1A2C24] font-semibold shadow-sm' : 'text-[#FAF7F2]/80 hover:bg-white/5 hover:text-white' }}">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                        <span>Dashboard</span>
                    </a>

                    <!-- Bookings / Appointments -->
                    <a href="{{ route('admin.bookings.index') }}" class="flex items-center justify-between px-3.5 py-2.5 rounded-xl transition-all duration-200 {{ request()->routeIs('admin.bookings.*') ? 'bg-[#C5A880] text-[#1A2C24] font-semibold shadow-sm' : 'text-[#FAF7F2]/80 hover:bg-white/5 hover:text-white' }}">
                        <div class="flex items-center gap-3.5">
                            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            <span>Bookings</span>
                        </div>
                        @php $pendingCount = \App\Models\Booking::where('status', 'pending')->count(); @endphp
                        @if($pendingCount > 0)
                            <span class="px-2 py-0.5 text-xs font-bold rounded-full {{ request()->routeIs('admin.bookings.*') ? 'bg-[#1A2C24] text-[#FAF7F2]' : 'bg-amber-400 text-[#1A2C24]' }}">{{ $pendingCount }}</span>
                        @endif
                    </a>

                    <!-- Services -->
                    <a href="{{ route('admin.services.index') }}" class="flex items-center gap-3.5 px-3.5 py-2.5 rounded-xl transition-all duration-200 {{ request()->routeIs('admin.services.*') ? 'bg-[#C5A880] text-[#1A2C24] font-semibold shadow-sm' : 'text-[#FAF7F2]/80 hover:bg-white/5 hover:text-white' }}">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/></svg>
                        <span>Services</span>
                    </a>

                    <!-- Categories -->
                    <a href="{{ route('admin.categories.index') }}" class="flex items-center gap-3.5 px-3.5 py-2.5 rounded-xl transition-all duration-200 {{ request()->routeIs('admin.categories.*') ? 'bg-[#C5A880] text-[#1A2C24] font-semibold shadow-sm' : 'text-[#FAF7F2]/80 hover:bg-white/5 hover:text-white' }}">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                        <span>Categories</span>
                    </a>

                    <!-- Specialists / Beauticians -->
                    <a href="{{ route('admin.specialists.index') }}" class="flex items-center gap-3.5 px-3.5 py-2.5 rounded-xl transition-all duration-200 {{ request()->routeIs('admin.specialists.*') ? 'bg-[#C5A880] text-[#1A2C24] font-semibold shadow-sm' : 'text-[#FAF7F2]/80 hover:bg-white/5 hover:text-white' }}">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                        <span>Specialists</span>
                    </a>

                    <!-- Inquiries -->
                    <a href="{{ route('admin.inquiries.index') }}" class="flex items-center justify-between px-3.5 py-2.5 rounded-xl transition-all duration-200 {{ request()->routeIs('admin.inquiries.*') ? 'bg-[#C5A880] text-[#1A2C24] font-semibold shadow-sm' : 'text-[#FAF7F2]/80 hover:bg-white/5 hover:text-white' }}">
                        <div class="flex items-center gap-3.5">
                            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                            <span>Inquiries</span>
                        </div>
                        @php $newInqCount = \App\Models\Inquiry::where('status', 'new')->count(); @endphp
                        @if($newInqCount > 0)
                            <span class="px-2 py-0.5 text-xs font-bold rounded-full {{ request()->routeIs('admin.inquiries.*') ? 'bg-[#1A2C24] text-[#FAF7F2]' : 'bg-emerald-400 text-[#1A2C24]' }}">{{ $newInqCount }}</span>
                        @endif
                    </a>

                    <!-- Gallery Portfolio -->
                    <a href="{{ route('admin.gallery.index') }}" class="flex items-center gap-3.5 px-3.5 py-2.5 rounded-xl transition-all duration-200 {{ request()->routeIs('admin.gallery.*') ? 'bg-[#C5A880] text-[#1A2C24] font-semibold shadow-sm' : 'text-[#FAF7F2]/80 hover:bg-white/5 hover:text-white' }}">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        <span>Gallery</span>
                    </a>

                    <!-- Coupons & Promo Codes -->
                    <a href="{{ route('admin.coupons.index') }}" class="flex items-center gap-3.5 px-3.5 py-2.5 rounded-xl transition-all duration-200 {{ request()->routeIs('admin.coupons.*') ? 'bg-[#C5A880] text-[#1A2C24] font-semibold shadow-sm' : 'text-[#FAF7F2]/80 hover:bg-white/5 hover:text-white' }}">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"/></svg>
                        <span>Coupons</span>
                    </a>

                    <!-- Memberships -->
                    <a href="{{ route('admin.packages.index') }}" class="flex items-center gap-3.5 px-3.5 py-2.5 rounded-xl transition-all duration-200 {{ request()->routeIs('admin.packages.*') ? 'bg-[#C5A880] text-[#1A2C24] font-semibold shadow-sm' : 'text-[#FAF7F2]/80 hover:bg-white/5 hover:text-white' }}">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span>Memberships</span>
                    </a>

                    <!-- Testimonials -->
                    <a href="{{ route('admin.testimonials.index') }}" class="flex items-center gap-3.5 px-3.5 py-2.5 rounded-xl transition-all duration-200 {{ request()->routeIs('admin.testimonials.*') ? 'bg-[#C5A880] text-[#1A2C24] font-semibold shadow-sm' : 'text-[#FAF7F2]/80 hover:bg-white/5 hover:text-white' }}">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/></svg>
                        <span>Reviews</span>
                    </a>

                    <!-- Email Templates Studio -->
                    <a href="{{ route('admin.email-templates.index') }}" class="flex items-center gap-3.5 px-3.5 py-2.5 rounded-xl transition-all duration-200 {{ request()->routeIs('admin.email-templates.*') ? 'bg-[#C5A880] text-[#1A2C24] font-semibold shadow-sm' : 'text-[#FAF7F2]/80 hover:bg-white/5 hover:text-white' }}">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        <span>Email Templates</span>
                    </a>

                    <!-- Site Settings -->
                    <a href="{{ route('admin.settings.index') }}" class="flex items-center gap-3.5 px-3.5 py-2.5 rounded-xl transition-all duration-200 {{ request()->routeIs('admin.settings.*') ? 'bg-[#C5A880] text-[#1A2C24] font-semibold shadow-sm' : 'text-[#FAF7F2]/80 hover:bg-white/5 hover:text-white' }}">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        <span>Site Settings</span>
                    </a>
                </nav>

                <!-- Bottom User & Live Portal Link -->
                <div class="pt-4 border-t border-[#FAF7F2]/10 space-y-2">
                    <a href="{{ route('home') }}" target="_blank" class="flex items-center justify-between px-3.5 py-2 rounded-xl text-xs font-medium text-[#FAF7F2]/70 hover:bg-white/5 hover:text-white transition">
                        <span class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-[#C5A880]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                            View Live Website
                        </span>
                        <svg class="w-3.5 h-3.5 text-[#C5A880]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </a>

                    <a href="{{ route('admin.profile.edit') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs text-[#FAF7F2]/80 hover:bg-white/5 hover:text-white transition {{ request()->routeIs('admin.profile.*') ? 'bg-white/10 text-white font-semibold' : '' }}">
                        <div class="w-7 h-7 rounded-full bg-[#C5A880] text-[#1A2C24] font-bold flex items-center justify-center shrink-0 text-xs">
                            {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
                        </div>
                        <div class="truncate">
                            <p class="font-semibold text-white truncate">{{ auth()->user()->name ?? 'Admin' }}</p>
                            <p class="text-[11px] text-[#FAF7F2]/60 truncate">{{ auth()->user()->email ?? '' }}</p>
                        </div>
                    </a>
                </div>
            </div>
        </aside>

        <!-- Mobile Sidebar Drawer -->
        <div id="admin-mobile-drawer" class="fixed inset-0 z-50 lg:hidden hidden">
            <div id="admin-backdrop" class="fixed inset-0 bg-black/60 backdrop-blur-sm"></div>
            <div class="fixed inset-y-0 left-0 w-72 bg-[#1A2C24] text-[#FAF7F2] p-6 flex flex-col justify-between overflow-y-auto shadow-2xl">
                <div>
                    <div class="flex items-center justify-between pb-6 border-b border-[#FAF7F2]/10">
                        <img src="{{ asset('images/logo.svg') }}" alt="Sumi's Beauty World" class="h-9 w-auto invert brightness-200">
                        <button type="button" id="admin-close-mobile-btn" class="p-2 text-[#FAF7F2]/70 hover:text-white">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>
                    <nav class="mt-6 space-y-1 text-sm">
                        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg {{ request()->routeIs('admin.dashboard') ? 'bg-[#C5A880] text-[#1A2C24] font-semibold' : 'text-[#FAF7F2]/80' }}">Dashboard</a>
                        <a href="{{ route('admin.bookings.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg {{ request()->routeIs('admin.bookings.*') ? 'bg-[#C5A880] text-[#1A2C24] font-semibold' : 'text-[#FAF7F2]/80' }}">Bookings</a>
                        <a href="{{ route('admin.services.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg {{ request()->routeIs('admin.services.*') ? 'bg-[#C5A880] text-[#1A2C24] font-semibold' : 'text-[#FAF7F2]/80' }}">Services</a>
                        <a href="{{ route('admin.categories.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg {{ request()->routeIs('admin.categories.*') ? 'bg-[#C5A880] text-[#1A2C24] font-semibold' : 'text-[#FAF7F2]/80' }}">Categories</a>
                        <a href="{{ route('admin.specialists.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg {{ request()->routeIs('admin.specialists.*') ? 'bg-[#C5A880] text-[#1A2C24] font-semibold' : 'text-[#FAF7F2]/80' }}">Specialists</a>
                        <a href="{{ route('admin.gallery.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg {{ request()->routeIs('admin.gallery.*') ? 'bg-[#C5A880] text-[#1A2C24] font-semibold' : 'text-[#FAF7F2]/80' }}">Gallery</a>
                        <a href="{{ route('admin.coupons.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg {{ request()->routeIs('admin.coupons.*') ? 'bg-[#C5A880] text-[#1A2C24] font-semibold' : 'text-[#FAF7F2]/80' }}">Coupons</a>
                        <a href="{{ route('admin.inquiries.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg {{ request()->routeIs('admin.inquiries.*') ? 'bg-[#C5A880] text-[#1A2C24] font-semibold' : 'text-[#FAF7F2]/80' }}">Inquiries</a>
                        <a href="{{ route('admin.packages.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg {{ request()->routeIs('admin.packages.*') ? 'bg-[#C5A880] text-[#1A2C24] font-semibold' : 'text-[#FAF7F2]/80' }}">Memberships</a>
                        <a href="{{ route('admin.testimonials.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg {{ request()->routeIs('admin.testimonials.*') ? 'bg-[#C5A880] text-[#1A2C24] font-semibold' : 'text-[#FAF7F2]/80' }}">Reviews</a>
                        <a href="{{ route('admin.email-templates.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg {{ request()->routeIs('admin.email-templates.*') ? 'bg-[#C5A880] text-[#1A2C24] font-semibold' : 'text-[#FAF7F2]/80' }}">Email Templates</a>
                        <a href="{{ route('admin.settings.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg {{ request()->routeIs('admin.settings.*') ? 'bg-[#C5A880] text-[#1A2C24] font-semibold' : 'text-[#FAF7F2]/80' }}">Site Settings</a>
                    </nav>
                </div>
                <div class="pt-6 border-t border-[#FAF7F2]/10 space-y-3">
                    <a href="{{ route('admin.profile.edit') }}" class="block text-sm text-[#FAF7F2]/80 hover:text-white">Profile & Password</a>
                    <form action="{{ route('admin.logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="w-full text-left text-sm text-rose-300 hover:text-rose-200">Sign Out</button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Main Wrapper -->
        <div class="lg:pl-72 flex flex-col flex-1">

            <!-- Topbar Header -->
            <header class="sticky top-0 z-30 flex items-center justify-between h-20 px-4 sm:px-8 bg-[#FAF7F2]/95 backdrop-blur-md border-b border-[#EDE4D3]">
                <div class="flex items-center gap-4">
                    <button type="button" id="admin-open-mobile-btn" class="p-2 -ml-2 text-[#2C2723] lg:hidden rounded-lg hover:bg-[#EDE4D3] focus:outline-none">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"/></svg>
                    </button>
                    <div class="min-w-0">
                        <h1 class="text-base sm:text-xl font-serif font-bold text-[#1A2C24] truncate">@yield('header_title', 'Management Sanctuary')</h1>
                        <p class="text-xs text-[#7A6E5F] truncate max-w-[190px] sm:max-w-none">@yield('header_subtitle', 'Sumi\'s Beauty World Administrative Portal')</p>
                    </div>
                </div>

                <!-- User Topbar Actions -->
                <div class="flex items-center gap-3 sm:gap-4">
                    <a href="{{ route('home') }}" target="_blank" class="hidden sm:inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full text-xs font-semibold bg-[#EDE4D3]/70 text-[#1A2C24] hover:bg-[#EDE4D3] transition">
                        <span>Live Site</span>
                        <svg class="w-3.5 h-3.5 text-[#1A2C24]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                    </a>

                    <div class="h-6 w-px bg-[#EDE4D3] hidden sm:block"></div>

                    <!-- Profile quick menu / Logout -->
                    <div class="flex items-center gap-3">
                        <a href="{{ route('admin.profile.edit') }}" class="flex items-center gap-2 group">
                            <div class="w-9 h-9 rounded-full bg-[#1A2C24] text-[#C5A880] font-bold text-sm flex items-center justify-center border border-[#C5A880]/40 group-hover:border-[#C5A880] transition">
                                {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
                            </div>
                            <span class="text-xs font-semibold text-[#1A2C24] hidden md:inline group-hover:text-[#C5A880] transition">{{ auth()->user()->name ?? 'Admin' }}</span>
                        </a>

                        <form action="{{ route('admin.logout') }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" title="Sign out" class="p-2 text-[#7A6E5F] hover:text-rose-600 rounded-lg hover:bg-rose-50 transition">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                            </button>
                        </form>
                    </div>
                </div>
            </header>

            <!-- Notification Messages -->
            <main class="flex-1 px-4 sm:px-8 py-8 max-w-7xl w-full mx-auto">
                @if(session('success'))
                    <div class="mb-6 flex items-center gap-3 p-4 bg-emerald-50 border border-emerald-200 text-emerald-900 rounded-2xl shadow-sm">
                        <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                        <p class="text-sm font-medium">{{ session('success') }}</p>
                    </div>
                @endif

                @if(session('error'))
                    <div class="mb-6 flex items-center gap-3 p-4 bg-rose-50 border border-rose-200 text-rose-900 rounded-2xl shadow-sm">
                        <svg class="w-5 h-5 text-rose-600 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/></svg>
                        <p class="text-sm font-medium">{{ session('error') }}</p>
                    </div>
                @endif

                @if($errors->any())
                    <div class="mb-6 p-4 bg-rose-50 border border-rose-200 text-rose-900 rounded-2xl shadow-sm">
                        <div class="flex items-center gap-2 mb-2 font-semibold text-sm">
                            <svg class="w-5 h-5 text-rose-600 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                            <span>Please correct the errors below:</span>
                        </div>
                        <ul class="list-disc list-inside text-xs space-y-1">
                            @foreach($errors->all() as $err)
                                <li>{{ $err }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>

            <!-- Admin Sanctuary Footer -->
            <footer class="mt-auto border-t border-[#EDE4D3] py-5 px-6 text-center text-xs text-[#7A6E5F]">
                &copy; {{ date('Y') }} Sumi's Beauty World. All administrative rights reserved.
            </footer>
        </div>
    </div>

    <!-- Scripts for Mobile Drawer Toggle -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const openBtn = document.getElementById('admin-open-mobile-btn');
            const closeBtn = document.getElementById('admin-close-mobile-btn');
            const drawer = document.getElementById('admin-mobile-drawer');
            const backdrop = document.getElementById('admin-backdrop');

            if (openBtn && drawer) {
                openBtn.addEventListener('click', () => drawer.classList.remove('hidden'));
            }
            if (closeBtn && drawer) {
                closeBtn.addEventListener('click', () => drawer.classList.add('hidden'));
            }
            if (backdrop && drawer) {
                backdrop.addEventListener('click', () => drawer.classList.add('hidden'));
            }
        });
    </script>
    @stack('scripts')
</body>
</html>
