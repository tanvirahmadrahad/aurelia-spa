@extends('layouts.admin')

@section('title', 'Client Inquiries & Messages')
@section('header_title', 'Client Inquiries')
@section('header_subtitle', 'Review and resolve incoming messages, consultation queries, and bridal requests')

@section('content')
<div class="space-y-6">

    <!-- Filter Bar -->
    <div class="bg-white p-6 rounded-3xl border border-[#EDE4D3] shadow-sm">
        <form method="GET" action="{{ route('admin.inquiries.index') }}" class="grid grid-cols-1 sm:grid-cols-4 gap-3">
            <div class="sm:col-span-2">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by name, email, phone, or keyword..."
                       class="w-full px-4 py-2.5 rounded-xl border border-[#EDE4D3] text-sm focus:outline-none focus:border-[#C5A880] focus:ring-1 focus:ring-[#C5A880]">
            </div>

            <div>
                <select name="status" class="w-full px-4 py-2.5 rounded-xl border border-[#EDE4D3] text-sm focus:outline-none focus:border-[#C5A880] focus:ring-1 focus:ring-[#C5A880]">
                    <option value="">All Statuses</option>
                    <option value="new" {{ request('status') === 'new' ? 'selected' : '' }}>New</option>
                    <option value="in_progress" {{ request('status') === 'in_progress' ? 'selected' : '' }}>In Progress</option>
                    <option value="contacted" {{ request('status') === 'contacted' ? 'selected' : '' }}>Contacted</option>
                    <option value="resolved" {{ request('status') === 'resolved' ? 'selected' : '' }}>Resolved</option>
                </select>
            </div>

            <div class="flex items-center gap-2">
                <button type="submit" class="w-full px-4 py-2.5 rounded-xl bg-[#1A2C24] text-white text-xs font-semibold hover:bg-[#233A30] transition">
                    Filter
                </button>
                @if(request()->anyFilled(['search', 'status', 'type']))
                    <a href="{{ route('admin.inquiries.index') }}" class="px-3 py-2.5 rounded-xl bg-gray-100 text-gray-600 text-xs font-semibold hover:bg-gray-200 transition shrink-0">
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Inquiries List -->
    <div class="bg-white rounded-3xl border border-[#EDE4D3] shadow-sm overflow-hidden">
        <div class="divide-y divide-[#EDE4D3]/70">
            @forelse($inquiries as $inquiry)
                <div class="p-6 hover:bg-[#FAF7F2]/40 transition space-y-4">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                        <div class="flex items-center gap-3">
                            <span class="w-9 h-9 rounded-full bg-[#1A2C24] text-[#C5A880] font-bold text-sm flex items-center justify-center shrink-0">
                                {{ strtoupper(substr($inquiry->name, 0, 1)) }}
                            </span>
                            <div>
                                <h3 class="font-bold text-[#1A2C24] text-base">{{ $inquiry->name }}</h3>
                                <p class="text-xs text-[#7A6E5F]">
                                    <a href="tel:{{ $inquiry->phone }}" class="text-[#C5A880] hover:underline">{{ $inquiry->phone }}</a>
                                    @if($inquiry->email)
                                        • <a href="mailto:{{ $inquiry->email }}" class="text-[#7A6E5F] hover:underline">{{ $inquiry->email }}</a>
                                    @endif
                                </p>
                            </div>
                        </div>

                        <div class="flex items-center gap-3">
                            <!-- Status Selector Form -->
                            <form action="{{ route('admin.inquiries.status', $inquiry) }}" method="POST" class="inline">
                                @csrf
                                <select name="status" onchange="this.form.submit()"
                                        class="text-xs font-semibold px-3 py-1.5 rounded-xl border border-[#EDE4D3] {{ $inquiry->status === 'new' ? 'bg-emerald-50 text-emerald-800 border-emerald-300' : 'bg-white text-[#1A2C24]' }}">
                                    <option value="new" {{ $inquiry->status === 'new' ? 'selected' : '' }}>New</option>
                                    <option value="in_progress" {{ $inquiry->status === 'in_progress' ? 'selected' : '' }}>In Progress</option>
                                    <option value="contacted" {{ $inquiry->status === 'contacted' ? 'selected' : '' }}>Contacted</option>
                                    <option value="resolved" {{ $inquiry->status === 'resolved' ? 'selected' : '' }}>Resolved</option>
                                </select>
                            </form>

                            <form action="{{ route('admin.inquiries.destroy', $inquiry) }}" method="POST" onsubmit="return confirm('Delete this inquiry?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="p-2 text-rose-600 hover:text-rose-800 hover:bg-rose-50 rounded-lg transition" title="Delete message">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </button>
                            </form>
                        </div>
                    </div>

                    <!-- Subject & Content -->
                    <div class="bg-[#FAF7F2] p-4 rounded-2xl border border-[#EDE4D3] space-y-1.5">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-bold text-[#1A2C24]">
                                {{ $inquiry->subject ?: 'General Consultation' }}
                            </span>
                            <span class="text-[11px] text-[#7A6E5F]">{{ $inquiry->created_at->format('M d, Y h:i A') }}</span>
                        </div>
                        <p class="text-xs text-[#2C2723] whitespace-pre-wrap leading-relaxed">{{ $inquiry->message }}</p>
                    </div>
                </div>
            @empty
                <div class="py-12 text-center text-sm text-[#7A6E5F]">
                    No client inquiries recorded yet.
                </div>
            @endforelse
        </div>

        @if($inquiries->hasPages())
            <div class="p-4 border-t border-[#EDE4D3]">
                {{ $inquiries->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
