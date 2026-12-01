@extends('layouts.app')

@section('title', 'Reception & Concierge Portal — Sumi\'s Beauty World')

@section('content')
<div class="py-10 bg-[#FAF7F2] min-h-screen">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Top Reception Header -->
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8 pb-6 border-b border-[#EDE4D3]">
            <div>
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#1A2C24] text-[#D4AF37] text-xs font-semibold uppercase tracking-wider">
                    Front Desk Operations
                </span>
                <h1 class="font-serif-luxury text-3xl font-bold text-[#1A2C24] mt-2">
                    Appointment & Concierge Management
                </h1>
                <p class="text-xs text-[#7A6646] mt-1">Monitor live guest arrivals, confirm pending reservations, and manage practitioner rosters.</p>
            </div>

            <div class="flex items-center gap-3">
                <a href="{{ route('booking.index') }}" class="px-5 py-2.5 rounded-xl bg-[#1A2C24] text-white hover:bg-[#294638] text-xs font-semibold tracking-wider uppercase transition shadow flex items-center gap-2">
                    <span>+ Walk-in Booking</span>
                </a>
                <a href="{{ route('home') }}" class="px-4 py-2.5 rounded-xl bg-white border border-[#EDE4D3] text-[#4A3E31] text-xs font-semibold hover:bg-[#EDE4D3] transition">
                    View Website
                </a>
            </div>
        </div>

        <!-- 4 Metric KPI Cards -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6 mb-10">
            
            <div class="bg-white p-5 rounded-2xl border border-[#EDE4D3] shadow-sm">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold text-[#7A6646]">Today's Appointments</span>
                    <span class="w-8 h-8 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    </span>
                </div>
                <div class="font-serif-luxury text-3xl font-bold text-[#1A2C24] mt-3">{{ $todayBookings }}</div>
                <div class="text-[11px] text-[#7A6646] mt-1">Sessions scheduled for today</div>
            </div>

            <div class="bg-white p-5 rounded-2xl border border-[#EDE4D3] shadow-sm">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold text-amber-700">Pending Review</span>
                    <span class="w-8 h-8 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </span>
                </div>
                <div class="font-serif-luxury text-3xl font-bold text-amber-600 mt-3">{{ $pendingBookings }}</div>
                <div class="text-[11px] text-amber-700 mt-1">Awaiting confirmation outreach</div>
            </div>

            <div class="bg-white p-5 rounded-2xl border border-[#EDE4D3] shadow-sm">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold text-emerald-700">Completed Sessions</span>
                    <span class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M5 13l4 4L19 7"/></svg>
                    </span>
                </div>
                <div class="font-serif-luxury text-3xl font-bold text-emerald-700 mt-3">{{ $completedBookings }}</div>
                <div class="text-[11px] text-emerald-700 mt-1">Successfully concluded rituals</div>
            </div>

            <div class="bg-white p-5 rounded-2xl border border-[#EDE4D3] shadow-sm">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold text-[#7A6646]">Gross Volume</span>
                    <span class="px-2 py-1 rounded-lg bg-[#FAF7F2] text-[#D4AF37] flex items-center justify-center text-xs font-bold">BDT</span>
                </div>
                <div class="font-serif-luxury text-2xl font-bold text-[#1A2C24] mt-3">BDT {{ number_format($totalRevenue) }}</div>
                <div class="text-[11px] text-[#7A6646] mt-1">Across {{ $totalBookings }} total bookings</div>
            </div>

        </div>

        <!-- Filter Controls Bar -->
        <div class="bg-white p-5 rounded-2xl border border-[#EDE4D3] shadow-sm mb-8">
            <form action="{{ route('reception.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-4 gap-4 items-end">
                <div>
                    <label class="block text-xs font-semibold text-[#7A6646] mb-1">Filter by Status</label>
                    <select name="status" class="w-full text-xs bg-[#FAF7F2] border border-[#EDE4D3] rounded-xl px-3 py-2 text-[#2C2723] focus:outline-none">
                        <option value="">All Statuses</option>
                        <option value="pending" {{ $selectedStatus === 'pending' ? 'selected' : '' }}>Pending Review</option>
                        <option value="confirmed" {{ $selectedStatus === 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                        <option value="completed" {{ $selectedStatus === 'completed' ? 'selected' : '' }}>Completed</option>
                        <option value="cancelled" {{ $selectedStatus === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-[#7A6646] mb-1">Specialist</label>
                    <select name="therapist_id" class="w-full text-xs bg-[#FAF7F2] border border-[#EDE4D3] rounded-xl px-3 py-2 text-[#2C2723] focus:outline-none">
                        <option value="">All Therapists</option>
                        @foreach($therapists as $th)
                            <option value="{{ $th->id }}" {{ $selectedTherapistId == $th->id ? 'selected' : '' }}>
                                {{ $th->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-[#7A6646] mb-1">Date</label>
                    <input type="date" name="date" value="{{ $selectedDate }}"
                           class="w-full text-xs bg-[#FAF7F2] border border-[#EDE4D3] rounded-xl px-3 py-2 text-[#2C2723] focus:outline-none">
                </div>

                <div class="flex items-center gap-2">
                    <button type="submit" class="flex-1 py-2 px-4 rounded-xl bg-[#1A2C24] text-white hover:bg-[#294638] text-xs font-semibold transition">
                        Apply Filter
                    </button>
                    @if($selectedStatus || $selectedTherapistId || $selectedDate)
                        <a href="{{ route('reception.index') }}" class="py-2 px-3 rounded-xl bg-gray-100 hover:bg-gray-200 text-xs text-gray-700 font-semibold transition">
                            Reset
                        </a>
                    @endif
                </div>
            </form>
        </div>

        <!-- Bookings Management Table -->
        <div class="bg-white rounded-3xl border border-[#EDE4D3] shadow-sm overflow-hidden">
            <div class="p-6 border-b border-[#F8F4EC] flex items-center justify-between">
                <h2 class="font-serif-luxury text-xl font-bold text-[#1A2C24]">
                    Appointments Roster ({{ $bookings->total() }} Total)
                </h2>
                <span class="text-xs text-[#7A6646]">Page {{ $bookings->currentPage() }} of {{ $bookings->lastPage() }}</span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-[#FAF7F2] text-[#7A6646] uppercase tracking-wider text-[10px] border-b border-[#EDE4D3]">
                        <tr>
                            <th class="py-3.5 px-4">Reference & Guest</th>
                            <th class="py-3.5 px-4">Ritual & Practitioner</th>
                            <th class="py-3.5 px-4">Date & Slot</th>
                            <th class="py-3.5 px-4">Sensory Preferences</th>
                            <th class="py-3.5 px-4">Tariff</th>
                            <th class="py-3.5 px-4">Status</th>
                            <th class="py-3.5 px-4 text-right">Update Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#F8F4EC]">
                        @forelse($bookings as $b)
                            <tr class="hover:bg-[#FAF7F2]/60 transition">
                                <td class="py-4 px-4">
                                    <span class="font-mono font-bold text-[#D4AF37] bg-[#1A2C24] px-2.5 py-0.5 rounded text-[11px] inline-block">
                                        {{ $b->reference_code }}
                                    </span>
                                    <div class="font-bold text-[#1A2C24] mt-1">{{ $b->customer_name }}</div>
                                    <div class="text-[11px] text-[#6B5E4F] font-mono">{{ $b->customer_phone }}</div>
                                </td>

                                <td class="py-4 px-4">
                                    <div class="font-semibold text-[#1A2C24]">{{ $b->service->name }}</div>
                                    <div class="text-[11px] text-[#7A6646]">{{ $b->service->duration_minutes }} Mins</div>
                                    <div class="text-[11px] text-[#3F6E56] font-medium mt-0.5">
                                        {{ $b->therapist ? $b->therapist->name : 'Unassigned' }}
                                    </div>
                                </td>

                                <td class="py-4 px-4">
                                    <div class="font-bold text-[#1A2C24] font-mono flex items-center gap-1.5">
                                        <svg class="w-3.5 h-3.5 text-[#7A6646]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                        <span>{{ $b->booking_date->format('M d, Y') }}</span>
                                    </div>
                                    <div class="text-[11px] text-[#7A6646] font-mono flex items-center gap-1.5 mt-0.5">
                                        <svg class="w-3.5 h-3.5 text-[#7A6646]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                        <span>{{ $b->time_slot }}</span>
                                    </div>
                                </td>

                                <td class="py-4 px-4 text-[11px] text-[#6B5E4F] max-w-xs">
                                    <div>Aroma: <span class="font-medium text-[#1A2C24]">{{ $b->aroma_preference ?? 'Standard' }}</span></div>
                                    <div>Pressure: <span class="font-medium text-[#1A2C24]">{{ $b->pressure_preference ?? 'Medium' }}</span></div>
                                    @if($b->special_notes)
                                        <div class="text-[10px] text-amber-700 truncate" title="{{ $b->special_notes }}">Note: {{ $b->special_notes }}</div>
                                    @endif
                                </td>

                                <td class="py-4 px-4 font-serif-luxury font-bold text-sm text-[#1A2C24]">
                                    BDT {{ number_format($b->total_price) }}
                                </td>

                                <td class="py-4 px-4">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-bold border {{ $b->status_badge_class }}">
                                        {{ $b->status_label }}
                                    </span>
                                </td>

                                <td class="py-4 px-4 text-right">
                                    <form action="{{ route('reception.status', $b->id) }}" method="POST" class="inline-flex items-center gap-1.5">
                                        @csrf
                                        <select name="status" class="text-[11px] bg-[#FAF7F2] border border-[#EDE4D3] rounded-lg px-2 py-1 text-[#2C2723] focus:outline-none">
                                            <option value="pending" {{ $b->status === 'pending' ? 'selected' : '' }}>Pending</option>
                                            <option value="confirmed" {{ $b->status === 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                                            <option value="completed" {{ $b->status === 'completed' ? 'selected' : '' }}>Completed</option>
                                            <option value="cancelled" {{ $b->status === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                        </select>
                                        <button type="submit" class="px-2.5 py-1 rounded-lg bg-[#1A2C24] text-white text-[11px] font-semibold hover:bg-[#294638] transition">
                                            Update
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="py-12 text-center text-sm text-[#7A6646]">
                                    No appointment records found matching your filters.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if($bookings->hasPages())
                <div class="p-4 border-t border-[#EDE4D3] bg-[#FAF7F2]">
                    {{ $bookings->links() }}
                </div>
            @endif
        </div>

    </div>
</div>
@endsection
