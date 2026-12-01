@extends('layouts.admin')

@section('title', 'Specialists & Beauticians')
@section('header_title', 'Specialists & Beauticians')
@section('header_subtitle', 'Manage master cosmetologists, hair artists, and aesthetics practitioners')

@section('content')
<div class="space-y-6">

    <!-- Search & Add Action Bar -->
    <div class="bg-white p-6 rounded-3xl border border-[#EDE4D3] shadow-sm flex flex-col md:flex-row items-center justify-between gap-4">
        <form method="GET" action="{{ route('admin.specialists.index') }}" class="flex-1 w-full flex items-center gap-3">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search specialist by name or title..."
                   class="w-full px-4 py-2.5 rounded-xl border border-[#EDE4D3] text-sm focus:outline-none focus:border-[#C5A880] focus:ring-1 focus:ring-[#C5A880]">
            
            <select name="status" class="px-4 py-2.5 rounded-xl border border-[#EDE4D3] text-sm focus:outline-none focus:border-[#C5A880] focus:ring-1 focus:ring-[#C5A880] shrink-0">
                <option value="">All Statuses</option>
                <option value="available" {{ request('status') === 'available' ? 'selected' : '' }}>Available</option>
                <option value="unavailable" {{ request('status') === 'unavailable' ? 'selected' : '' }}>Unavailable</option>
            </select>

            <button type="submit" class="px-4 py-2.5 rounded-xl bg-[#1A2C24] text-white text-xs font-semibold hover:bg-[#233A30] transition shrink-0">
                Filter
            </button>
            @if(request()->anyFilled(['search', 'status']))
                <a href="{{ route('admin.specialists.index') }}" class="px-3 py-2.5 rounded-xl bg-gray-100 text-gray-600 text-xs font-semibold hover:bg-gray-200 transition shrink-0">
                    Reset
                </a>
            @endif
        </form>

        <a href="{{ route('admin.specialists.create') }}" class="w-full md:w-auto inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-[#C5A880] text-[#1A2C24] font-semibold text-xs uppercase tracking-wider hover:bg-[#D4AF37] transition shadow-sm shrink-0">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            <span>Add Specialist</span>
        </a>
    </div>

    <!-- Specialists Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($specialists as $specialist)
            <div class="bg-white rounded-3xl border border-[#EDE4D3] shadow-sm p-6 flex flex-col justify-between hover:shadow-md transition">
                <div class="space-y-4">
                    <div class="flex items-center gap-4">
                        <img src="{{ $specialist->photo_url }}" alt="{{ $specialist->name }}" class="w-16 h-16 rounded-2xl object-cover border border-[#EDE4D3] shadow-sm shrink-0">
                        <div>
                            <h3 class="font-bold text-[#1A2C24] text-base">{{ $specialist->name }}</h3>
                            <p class="text-xs font-medium text-[#C5A880]">{{ $specialist->title }}</p>
                            <p class="text-[11px] text-[#7A6E5F] mt-0.5">{{ $specialist->experience_years }} years experience • Rating: {{ number_format($specialist->rating, 1) }} ({{ $specialist->reviews_count }})</p>
                        </div>
                    </div>

                    <p class="text-xs text-[#2C2723]/80 line-clamp-2">{{ $specialist->bio }}</p>

                    @if(!empty($specialist->specialties))
                        <div class="flex flex-wrap gap-1.5 pt-1">
                            @foreach($specialist->specialties as $spec)
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-medium bg-[#FAF7F2] border border-[#EDE4D3] text-[#1A2C24]">
                                    {{ $spec }}
                                </span>
                            @endforeach
                        </div>
                    @endif
                </div>

                <div class="flex items-center justify-between pt-5 mt-4 border-t border-[#EDE4D3]">
                    <form action="{{ route('admin.specialists.toggle-availability', $specialist) }}" method="POST">
                        @csrf
                        <button type="submit" class="px-2.5 py-1 rounded-full text-xs font-semibold border transition {{ $specialist->is_available ? 'bg-emerald-100 text-emerald-800 border-emerald-300' : 'bg-gray-100 text-gray-600 border-gray-200' }}">
                            {{ $specialist->is_available ? 'Available' : 'On Leave' }}
                        </button>
                    </form>

                    <div class="inline-flex items-center gap-2">
                        <a href="{{ route('admin.specialists.edit', $specialist) }}" class="p-2 text-[#7A6E5F] hover:text-[#1A2C24] hover:bg-[#EDE4D3] rounded-lg transition" title="Edit specialist">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                        </a>
                        <form action="{{ route('admin.specialists.destroy', $specialist) }}" method="POST" onsubmit="return confirm('Remove specialist {{ $specialist->name }}?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="p-2 text-rose-600 hover:text-rose-800 hover:bg-rose-50 rounded-lg transition" title="Delete specialist">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-3 py-12 text-center text-sm text-[#7A6E5F] bg-white rounded-3xl border border-[#EDE4D3]">
                No beauty specialists found matching your search.
            </div>
        @endforelse
    </div>

    @if($specialists->hasPages())
        <div class="bg-white p-4 rounded-2xl border border-[#EDE4D3]">
            {{ $specialists->links() }}
        </div>
    @endif

</div>
@endsection
