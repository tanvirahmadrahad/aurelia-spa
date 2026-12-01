@extends('layouts.admin')

@section('title', 'Services Catalog')
@section('header_title', 'Services & Treatments Catalog')
@section('header_subtitle', 'Manage treatment pricing in BDT, durations, descriptions, and media')

@section('content')
<div class="space-y-6">

    <!-- Header Actions & Filters -->
    <div class="bg-white p-6 rounded-3xl border border-[#EDE4D3] shadow-sm flex flex-col md:flex-row items-center justify-between gap-4">
        <form method="GET" action="{{ route('admin.services.index') }}" class="flex-1 w-full grid grid-cols-1 sm:grid-cols-3 gap-3">
            <!-- Search -->
            <div>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search treatment by name..."
                       class="w-full px-4 py-2.5 rounded-xl border border-[#EDE4D3] text-sm focus:outline-none focus:border-[#C5A880] focus:ring-1 focus:ring-[#C5A880]">
            </div>

            <!-- Category -->
            <div>
                <select name="category_id" class="w-full px-4 py-2.5 rounded-xl border border-[#EDE4D3] text-sm focus:outline-none focus:border-[#C5A880] focus:ring-1 focus:ring-[#C5A880]">
                    <option value="">All Categories</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Status & Submit -->
            <div class="flex items-center gap-2">
                <select name="status" class="w-full px-4 py-2.5 rounded-xl border border-[#EDE4D3] text-sm focus:outline-none focus:border-[#C5A880] focus:ring-1 focus:ring-[#C5A880]">
                    <option value="">All Statuses</option>
                    <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active Only</option>
                    <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Inactive Only</option>
                    <option value="featured" {{ request('status') === 'featured' ? 'selected' : '' }}>Featured Only</option>
                </select>
                <button type="submit" class="px-4 py-2.5 rounded-xl bg-[#1A2C24] text-white text-xs font-semibold hover:bg-[#233A30] transition shrink-0">
                    Filter
                </button>
                @if(request()->anyFilled(['search', 'category_id', 'status']))
                    <a href="{{ route('admin.services.index') }}" class="px-3 py-2.5 rounded-xl bg-gray-100 text-gray-600 text-xs font-semibold hover:bg-gray-200 transition shrink-0">
                        Reset
                    </a>
                @endif
            </div>
        </form>

        <a href="{{ route('admin.services.create') }}" class="w-full md:w-auto inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-[#C5A880] text-[#1A2C24] font-semibold text-xs uppercase tracking-wider hover:bg-[#D4AF37] transition shadow-sm shrink-0">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            <span>Add Treatment</span>
        </a>
    </div>

    <!-- Services Table -->
    <div class="bg-white rounded-3xl border border-[#EDE4D3] shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-[#FAF7F2] text-[#7A6E5F] text-[11px] uppercase tracking-wider font-semibold border-b border-[#EDE4D3]">
                    <tr>
                        <th class="py-3.5 px-6">Treatment</th>
                        <th class="py-3.5 px-6">Category</th>
                        <th class="py-3.5 px-6">Duration</th>
                        <th class="py-3.5 px-6">Price (BDT)</th>
                        <th class="py-3.5 px-6">Featured</th>
                        <th class="py-3.5 px-6">Status</th>
                        <th class="py-3.5 px-6 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#EDE4D3]/70">
                    @forelse($services as $service)
                        <tr class="hover:bg-[#FAF7F2]/50 transition">
                            <td class="py-4 px-6">
                                <div class="flex items-center gap-3">
                                    <img src="{{ $service->image_url }}" alt="{{ $service->name }}" class="w-12 h-12 rounded-xl object-cover border border-[#EDE4D3] shrink-0">
                                    <div>
                                        <p class="font-bold text-[#1A2C24]">{{ $service->name }}</p>
                                        <p class="text-xs text-[#7A6E5F] line-clamp-1">{{ $service->tagline }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="py-4 px-6 text-xs text-[#7A6E5F]">
                                <span class="px-2.5 py-1 rounded-full bg-[#FAF7F2] border border-[#EDE4D3] font-medium text-[#1A2C24]">
                                    {{ $service->category->name ?? 'Unassigned' }}
                                </span>
                            </td>
                            <td class="py-4 px-6 text-xs text-[#7A6E5F]">
                                {{ $service->duration_minutes }} mins
                            </td>
                            <td class="py-4 px-6 font-semibold text-[#1A2C24]">
                                ৳ {{ number_format($service->price, 2) }}
                            </td>
                            <td class="py-4 px-6">
                                <form action="{{ route('admin.services.toggle-featured', $service) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="px-2.5 py-1 rounded-full text-xs font-semibold border transition {{ $service->is_featured ? 'bg-amber-100 text-amber-800 border-amber-300' : 'bg-gray-100 text-gray-600 border-gray-200' }}">
                                        {{ $service->is_featured ? 'Featured' : 'Standard' }}
                                    </button>
                                </form>
                            </td>
                            <td class="py-4 px-6">
                                <form action="{{ route('admin.services.toggle-active', $service) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="px-2.5 py-1 rounded-full text-xs font-semibold border transition {{ $service->is_active ? 'bg-emerald-100 text-emerald-800 border-emerald-300' : 'bg-rose-100 text-rose-800 border-rose-300' }}">
                                        {{ $service->is_active ? 'Active' : 'Disabled' }}
                                    </button>
                                </form>
                            </td>
                            <td class="py-4 px-6 text-right">
                                <div class="inline-flex items-center gap-2">
                                    <a href="{{ route('admin.services.edit', $service) }}" class="p-2 text-[#7A6E5F] hover:text-[#1A2C24] hover:bg-[#EDE4D3] rounded-lg transition" title="Edit service">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                                    </a>
                                    <form action="{{ route('admin.services.destroy', $service) }}" method="POST" onsubmit="return confirm('Are you sure you want to remove this service from the catalog?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-2 text-rose-600 hover:text-rose-800 hover:bg-rose-50 rounded-lg transition" title="Delete service">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-10 text-center text-sm text-[#7A6E5F]">
                                No services found matching your criteria.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($services->hasPages())
            <div class="p-4 border-t border-[#EDE4D3]">
                {{ $services->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
