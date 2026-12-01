@extends('layouts.admin')

@section('title', 'Booking Appointments')
@section('header_title', 'Appointment Reservations')
@section('header_subtitle', 'Manage scheduled treatments, assigned specialists, and guest statuses')

@section('content')
<div class="space-y-6">

    <!-- Actions Bar -->
    <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-4">
        <div class="flex items-center gap-2">
            <span class="text-xs uppercase tracking-wider font-semibold text-[#7A6E5F]">Overview:</span>
            <span class="text-xs font-bold text-[#1A2C24]">{{ $bookings->total() }} Total Reservations</span>
        </div>
        <div class="flex flex-wrap items-center gap-2.5 w-full sm:w-auto">
            <a href="{{ route('admin.bookings.export', request()->query()) }}" class="flex-1 sm:flex-initial inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-white border border-[#EDE4D3] text-[#1A2C24] text-xs font-semibold hover:border-[#C5A880] hover:bg-[#FAF7F2] transition shadow-xs text-center">
                <svg class="w-4 h-4 text-[#C5A880]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                <span>Export CSV</span>
            </a>
            <a href="{{ route('admin.bookings.create') }}" class="flex-1 sm:flex-initial inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-[#1A2C24] text-white text-xs font-semibold hover:bg-[#233A30] transition shadow-xs text-center whitespace-nowrap">
                <svg class="w-4 h-4 text-[#C5A880]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                <span>Walk-in / Phone Booking</span>
            </a>
        </div>
    </div>

    <!-- Filters Bar -->
    <div class="bg-white p-6 rounded-3xl border border-[#EDE4D3] shadow-sm">
        <form method="GET" action="{{ route('admin.bookings.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
            <!-- Search -->
            <div class="lg:col-span-2">
                <label class="block text-[11px] uppercase tracking-wider font-semibold text-[#7A6E5F] mb-1">Search</label>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Reference, guest name, phone..."
                       class="w-full px-3.5 py-2 rounded-xl border border-[#EDE4D3] text-sm focus:outline-none focus:border-[#C5A880] focus:ring-1 focus:ring-[#C5A880]">
            </div>

            <!-- Status -->
            <div>
                <label class="block text-[11px] uppercase tracking-wider font-semibold text-[#7A6E5F] mb-1">Status</label>
                <select name="status" class="w-full px-3.5 py-2 rounded-xl border border-[#EDE4D3] text-sm focus:outline-none focus:border-[#C5A880] focus:ring-1 focus:ring-[#C5A880]">
                    <option value="">All Statuses</option>
                    <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending Review</option>
                    <option value="confirmed" {{ request('status') === 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                    <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Completed</option>
                    <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                </select>
            </div>

            <!-- Specialist -->
            <div>
                <label class="block text-[11px] uppercase tracking-wider font-semibold text-[#7A6E5F] mb-1">Specialist</label>
                <select name="therapist_id" class="w-full px-3.5 py-2 rounded-xl border border-[#EDE4D3] text-sm focus:outline-none focus:border-[#C5A880] focus:ring-1 focus:ring-[#C5A880]">
                    <option value="">All Specialists</option>
                    @foreach($specialists as $sp)
                        <option value="{{ $sp->id }}" {{ request('therapist_id') == $sp->id ? 'selected' : '' }}>{{ $sp->name }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Date & Submit -->
            <div class="flex items-end gap-2">
                <div class="flex-1">
                    <label class="block text-[11px] uppercase tracking-wider font-semibold text-[#7A6E5F] mb-1">Date</label>
                    <input type="date" name="date" value="{{ request('date') }}"
                           class="w-full px-3.5 py-2 rounded-xl border border-[#EDE4D3] text-sm focus:outline-none focus:border-[#C5A880] focus:ring-1 focus:ring-[#C5A880]">
                </div>
                <button type="submit" class="px-4 py-2 rounded-xl bg-[#1A2C24] text-white text-xs font-semibold hover:bg-[#233A30] transition shrink-0 h-[38px]">
                    Filter
                </button>
                @if(request()->anyFilled(['search', 'status', 'therapist_id', 'date', 'service_id']))
                    <a href="{{ route('admin.bookings.index') }}" class="px-3 py-2 rounded-xl bg-gray-100 text-gray-600 text-xs font-semibold hover:bg-gray-200 transition shrink-0 h-[38px] flex items-center justify-center">
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Bookings Table -->
    <div class="bg-white rounded-3xl border border-[#EDE4D3] shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-[#FAF7F2] text-[#7A6E5F] text-[11px] uppercase tracking-wider font-semibold border-b border-[#EDE4D3]">
                    <tr>
                        <th class="py-3.5 px-6">Reference</th>
                        <th class="py-3.5 px-6">Guest Info</th>
                        <th class="py-3.5 px-6">Treatment</th>
                        <th class="py-3.5 px-6">Specialist</th>
                        <th class="py-3.5 px-6">Schedule</th>
                        <th class="py-3.5 px-6">Total (BDT)</th>
                        <th class="py-3.5 px-6">Status</th>
                        <th class="py-3.5 px-6 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#EDE4D3]/70">
                    @forelse($bookings as $booking)
                        <tr class="hover:bg-[#FAF7F2]/50 transition">
                            <td class="py-4 px-6 font-mono text-xs font-bold text-[#1A2C24]">
                                {{ $booking->reference_code }}
                            </td>
                            <td class="py-4 px-6">
                                <p class="font-medium text-[#1A2C24]">{{ $booking->customer_name }}</p>
                                <p class="text-xs text-[#7A6E5F]">{{ $booking->customer_phone }}</p>
                                <p class="text-[11px] text-[#7A6E5F]/70">{{ $booking->customer_email }}</p>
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
                            <td class="py-4 px-6 font-semibold text-[#1A2C24]">
                                ৳ {{ number_format($booking->total_price, 2) }}
                            </td>
                            <td class="py-4 px-6">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold border {{ $booking->status_badge_class }}">
                                    {{ $booking->status_label }}
                                </span>
                            </td>
                            <td class="py-4 px-6 text-right">
                                <div class="inline-flex items-center gap-2">
                                    <a href="{{ route('admin.bookings.show', $booking) }}" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg text-xs font-semibold bg-[#EDE4D3]/60 text-[#1A2C24] hover:bg-[#EDE4D3] transition">
                                        <span>Manage</span>
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                    </a>
                                    <form action="{{ route('admin.bookings.destroy', $booking) }}" method="POST" onsubmit="return confirm('Remove booking {{ $booking->reference_code }}?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-1.5 text-rose-600 hover:text-rose-800 hover:bg-rose-50 rounded-lg transition" title="Delete booking">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-10 text-center text-sm text-[#7A6E5F]">
                                No booking appointments found matching the selected filters.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($bookings->hasPages())
            <div class="p-4 border-t border-[#EDE4D3]">
                {{ $bookings->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
