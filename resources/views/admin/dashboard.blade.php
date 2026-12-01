@extends('layouts.admin')

@section('title', 'Sanctuary Dashboard')
@section('header_title', 'Sanctuary Overview')
@section('header_subtitle', 'Real-time performance metrics, appointments, and guest requests')

@section('content')
<div class="space-y-8">

    <!-- KPI Metric Cards Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">

        <!-- Revenue Card -->
        <div class="bg-white p-6 rounded-3xl border border-[#EDE4D3] shadow-sm hover:shadow-md transition">
            <div class="flex items-center justify-between">
                <span class="text-xs uppercase tracking-wider font-semibold text-[#7A6E5F]">Estimated Revenue</span>
                <div class="w-10 h-10 rounded-2xl bg-emerald-50 text-emerald-700 flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
            </div>
            <div class="mt-4">
                <p class="text-2xl sm:text-3xl font-serif font-bold text-[#1A2C24]">৳ {{ number_format($metrics['total_revenue'], 2) }}</p>
                <p class="text-xs text-[#7A6E5F] mt-1">Confirmed & completed bookings</p>
            </div>
        </div>

        <!-- Bookings Card -->
        <div class="bg-white p-6 rounded-3xl border border-[#EDE4D3] shadow-sm hover:shadow-md transition">
            <div class="flex items-center justify-between">
                <span class="text-xs uppercase tracking-wider font-semibold text-[#7A6E5F]">Appointments</span>
                <div class="w-10 h-10 rounded-2xl bg-amber-50 text-amber-700 flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                </div>
            </div>
            <div class="mt-4">
                <p class="text-2xl sm:text-3xl font-serif font-bold text-[#1A2C24]">{{ $metrics['total_bookings'] }}</p>
                <div class="flex items-center gap-2 mt-1 text-xs">
                    <span class="text-amber-600 font-semibold">{{ $metrics['pending_bookings'] }} pending</span>
                    <span class="text-gray-300">•</span>
                    <span class="text-emerald-600 font-medium">{{ $metrics['confirmed_bookings'] }} confirmed</span>
                </div>
            </div>
        </div>

        <!-- Services Card -->
        <div class="bg-white p-6 rounded-3xl border border-[#EDE4D3] shadow-sm hover:shadow-md transition">
            <div class="flex items-center justify-between">
                <span class="text-xs uppercase tracking-wider font-semibold text-[#7A6E5F]">Treatments Catalog</span>
                <div class="w-10 h-10 rounded-2xl bg-[#EDE4D3] text-[#1A2C24] flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/></svg>
                </div>
            </div>
            <div class="mt-4">
                <p class="text-2xl sm:text-3xl font-serif font-bold text-[#1A2C24]">{{ $metrics['total_services'] }}</p>
                <p class="text-xs text-[#7A6E5F] mt-1">{{ $metrics['active_services'] }} active treatments in catalog</p>
            </div>
        </div>

        <!-- Inquiries Card -->
        <div class="bg-white p-6 rounded-3xl border border-[#EDE4D3] shadow-sm hover:shadow-md transition">
            <div class="flex items-center justify-between">
                <span class="text-xs uppercase tracking-wider font-semibold text-[#7A6E5F]">Client Inquiries</span>
                <div class="w-10 h-10 rounded-2xl bg-blue-50 text-blue-700 flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                </div>
            </div>
            <div class="mt-4">
                <p class="text-2xl sm:text-3xl font-serif font-bold text-[#1A2C24]">{{ $metrics['total_inquiries'] }}</p>
                <div class="flex items-center gap-2 mt-1 text-xs">
                    <span class="text-emerald-600 font-semibold">{{ $metrics['new_inquiries'] }} new messages</span>
                    <span class="text-gray-300">•</span>
                    <span class="text-[#7A6E5F]">{{ $metrics['total_specialists'] }} beauticians</span>
                </div>
            </div>
        </div>

    </div>

    <!-- Quick Management Action Bar -->
    <div class="bg-[#1A2C24] text-[#FAF7F2] p-6 rounded-3xl border border-[#C5A880]/30 shadow-md flex flex-wrap items-center justify-between gap-4">
        <div>
            <h2 class="font-serif font-bold text-lg text-white">Direct Management Actions</h2>
            <p class="text-xs text-[#FAF7F2]/70">Easily add new treatments, register specialists, or update site info</p>
        </div>
        <div class="flex flex-wrap items-center gap-3">
            <a href="{{ route('admin.services.create') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#C5A880] text-[#1A2C24] hover:bg-[#D4AF37] font-semibold text-xs transition shadow-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                <span>Add Treatment</span>
            </a>
            <a href="{{ route('admin.specialists.create') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white/10 hover:bg-white/20 text-white font-semibold text-xs transition border border-white/10">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
                <span>Add Specialist</span>
            </a>
            <a href="{{ route('admin.settings.index') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white/10 hover:bg-white/20 text-white font-semibold text-xs transition border border-white/10">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                <span>Edit Site Info</span>
            </a>
        </div>
    </div>

    <!-- Recent Bookings Table Section -->
    <div class="bg-white rounded-3xl border border-[#EDE4D3] shadow-sm overflow-hidden">
        <div class="p-6 border-b border-[#EDE4D3] flex items-center justify-between">
            <div>
                <h2 class="font-serif font-bold text-lg text-[#1A2C24]">Recent Appointment Bookings</h2>
                <p class="text-xs text-[#7A6E5F]">Latest bookings scheduled by guests</p>
            </div>
            <a href="{{ route('admin.bookings.index') }}" class="text-xs font-semibold text-[#1A2C24] hover:text-[#C5A880] transition flex items-center gap-1">
                <span>View all bookings</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-[#FAF7F2] text-[#7A6E5F] text-[11px] uppercase tracking-wider font-semibold border-b border-[#EDE4D3]">
                    <tr>
                        <th class="py-3.5 px-6">Reference</th>
                        <th class="py-3.5 px-6">Guest</th>
                        <th class="py-3.5 px-6">Treatment</th>
                        <th class="py-3.5 px-6">Specialist</th>
                        <th class="py-3.5 px-6">Schedule</th>
                        <th class="py-3.5 px-6">Price</th>
                        <th class="py-3.5 px-6">Status</th>
                        <th class="py-3.5 px-6 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#EDE4D3]/70">
                    @forelse($recentBookings as $booking)
                        <tr class="hover:bg-[#FAF7F2]/50 transition">
                            <td class="py-4 px-6 font-mono text-xs font-bold text-[#1A2C24]">
                                {{ $booking->reference_code }}
                            </td>
                            <td class="py-4 px-6">
                                <p class="font-medium text-[#1A2C24]">{{ $booking->customer_name }}</p>
                                <p class="text-xs text-[#7A6E5F]">{{ $booking->customer_phone }}</p>
                            </td>
                            <td class="py-4 px-6">
                                <span class="font-medium text-[#1A2C24]">{{ $booking->service->name ?? 'Custom Service' }}</span>
                            </td>
                            <td class="py-4 px-6 text-xs text-[#7A6E5F]">
                                {{ $booking->therapist->name ?? 'Any Specialist' }}
                            </td>
                            <td class="py-4 px-6 text-xs">
                                <p class="font-medium text-[#1A2C24]">{{ $booking->booking_date->format('M d, Y') }}</p>
                                <p class="text-[#7A6E5F]">{{ $booking->time_slot }}</p>
                            </td>
                            <td class="py-4 px-6 font-medium text-[#1A2C24]">
                                ৳ {{ number_format($booking->total_price, 2) }}
                            </td>
                            <td class="py-4 px-6">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold border {{ $booking->status_badge_class }}">
                                    {{ $booking->status_label }}
                                </span>
                            </td>
                            <td class="py-4 px-6 text-right">
                                <a href="{{ route('admin.bookings.show', $booking) }}" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg text-xs font-semibold bg-[#EDE4D3]/60 text-[#1A2C24] hover:bg-[#EDE4D3] transition">
                                    <span>Details</span>
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-8 text-center text-sm text-[#7A6E5F]">
                                No booking appointments recorded yet.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Dual Column Section: Recent Inquiries & Popular Services -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">

        <!-- Recent Inquiries -->
        <div class="bg-white rounded-3xl border border-[#EDE4D3] shadow-sm p-6">
            <div class="flex items-center justify-between pb-4 border-b border-[#EDE4D3]">
                <div>
                    <h2 class="font-serif font-bold text-base text-[#1A2C24]">Recent Client Inquiries</h2>
                    <p class="text-xs text-[#7A6E5F]">Inquiries sent from the contact portal</p>
                </div>
                <a href="{{ route('admin.inquiries.index') }}" class="text-xs font-semibold text-[#1A2C24] hover:text-[#C5A880] transition">
                    View all
                </a>
            </div>

            <div class="divide-y divide-[#EDE4D3]/70 mt-3">
                @forelse($recentInquiries as $inquiry)
                    <div class="py-3.5 flex items-start justify-between gap-4">
                        <div class="space-y-1">
                            <div class="flex items-center gap-2">
                                <span class="font-semibold text-sm text-[#1A2C24]">{{ $inquiry->name }}</span>
                                <span class="px-2 py-0.5 rounded text-[10px] font-semibold uppercase tracking-wider {{ $inquiry->status === 'new' ? 'bg-emerald-100 text-emerald-800' : 'bg-gray-100 text-gray-700' }}">
                                    {{ $inquiry->status }}
                                </span>
                            </div>
                            <p class="text-xs font-medium text-[#7A6E5F]">{{ $inquiry->subject ?? 'General Inquiry' }}</p>
                            <p class="text-xs text-[#2C2723]/80 line-clamp-1">{{ $inquiry->message }}</p>
                        </div>
                        <span class="text-[11px] text-[#7A6E5F] shrink-0">{{ $inquiry->created_at->diffForHumans() }}</span>
                    </div>
                @empty
                    <p class="py-6 text-center text-xs text-[#7A6E5F]">No client inquiries received yet.</p>
                @endforelse
            </div>
        </div>

        <!-- Popular Treatments -->
        <div class="bg-white rounded-3xl border border-[#EDE4D3] shadow-sm p-6">
            <div class="flex items-center justify-between pb-4 border-b border-[#EDE4D3]">
                <div>
                    <h2 class="font-serif font-bold text-base text-[#1A2C24]">Top Requested Treatments</h2>
                    <p class="text-xs text-[#7A6E5F]">Services with the highest appointment reservations</p>
                </div>
                <a href="{{ route('admin.services.index') }}" class="text-xs font-semibold text-[#1A2C24] hover:text-[#C5A880] transition">
                    Catalog
                </a>
            </div>

            <div class="divide-y divide-[#EDE4D3]/70 mt-3">
                @forelse($popularServices as $service)
                    <div class="py-3.5 flex items-center justify-between gap-4">
                        <div class="flex items-center gap-3">
                            <img src="{{ $service->image_url }}" alt="{{ $service->name }}" class="w-11 h-11 rounded-xl object-cover border border-[#EDE4D3]">
                            <div>
                                <p class="font-medium text-sm text-[#1A2C24]">{{ $service->name }}</p>
                                <p class="text-xs text-[#7A6E5F]">৳ {{ number_format($service->price, 2) }} • {{ $service->duration_minutes }} mins</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-[#FAF7F2] border border-[#EDE4D3] text-[#1A2C24]">
                                {{ $service->bookings_count }} bookings
                            </span>
                        </div>
                    </div>
                @empty
                    <p class="py-6 text-center text-xs text-[#7A6E5F]">No services data available.</p>
                @endforelse
            </div>
        </div>

    </div>

</div>
@endsection
