@extends('layouts.admin')

@section('title', 'Treatment Categories')
@section('header_title', 'Treatment Categories')
@section('header_subtitle', 'Organize salon and spa treatments into distinct luxury classifications')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

    <!-- Categories List -->
    <div class="lg:col-span-2 space-y-4">
        <div class="bg-white rounded-3xl border border-[#EDE4D3] shadow-sm overflow-hidden">
            <div class="p-6 border-b border-[#EDE4D3] flex items-center justify-between">
                <div>
                    <h2 class="font-serif font-bold text-base text-[#1A2C24]">Configured Categories</h2>
                    <p class="text-xs text-[#7A6E5F]">Ordered by sanctuary display priority</p>
                </div>
                <span class="text-xs font-semibold text-[#1A2C24] bg-[#FAF7F2] px-3 py-1 rounded-full border border-[#EDE4D3]">
                    {{ $categories->count() }} Categories
                </span>
            </div>

            <div class="divide-y divide-[#EDE4D3]/70">
                @foreach($categories as $category)
                    <div class="p-5 flex items-start justify-between gap-4 hover:bg-[#FAF7F2]/40 transition">
                        <div class="space-y-1.5 flex-1">
                            <div class="flex items-center gap-3">
                                <span class="w-8 h-8 rounded-lg bg-[#FAF7F2] border border-[#EDE4D3] flex items-center justify-center text-xs font-bold text-[#1A2C24]">
                                    {{ $category->display_order }}
                                </span>
                                <h3 class="font-bold text-[#1A2C24] text-sm">{{ $category->name }}</h3>
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-semibold bg-[#EDE4D3]/60 text-[#1A2C24]">
                                    {{ $category->services_count }} Treatments
                                </span>
                            </div>
                            <p class="text-xs text-[#7A6E5F]">{{ $category->description }}</p>
                            <p class="text-[11px] font-mono text-[#C5A880]">Slug: {{ $category->slug }} • Icon: {{ $category->icon }}</p>
                        </div>

                        <!-- Edit / Delete Actions -->
                        <div class="flex items-center gap-1 shrink-0">
                            <!-- Toggle inline edit or form -->
                            <details class="relative">
                                <summary class="p-2 text-[#7A6E5F] hover:text-[#1A2C24] rounded-lg hover:bg-[#EDE4D3] cursor-pointer list-none">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                                </summary>
                                <div class="absolute right-0 mt-2 w-80 bg-white p-5 rounded-2xl border border-[#EDE4D3] shadow-xl z-20">
                                    <form action="{{ route('admin.categories.update', $category) }}" method="POST" class="space-y-3">
                                        @csrf
                                        @method('PUT')
                                        <div>
                                            <label class="block text-[11px] uppercase font-bold text-[#7A6E5F] mb-1">Name</label>
                                            <input type="text" name="name" value="{{ $category->name }}" required class="w-full px-3 py-1.5 rounded-lg border border-[#EDE4D3] text-xs">
                                        </div>
                                        <div>
                                            <label class="block text-[11px] uppercase font-bold text-[#7A6E5F] mb-1">Icon Key</label>
                                            <input type="text" name="icon" value="{{ $category->icon }}" required class="w-full px-3 py-1.5 rounded-lg border border-[#EDE4D3] text-xs">
                                        </div>
                                        <div>
                                            <label class="block text-[11px] uppercase font-bold text-[#7A6E5F] mb-1">Display Order</label>
                                            <input type="number" name="display_order" value="{{ $category->display_order }}" required class="w-full px-3 py-1.5 rounded-lg border border-[#EDE4D3] text-xs">
                                        </div>
                                        <div>
                                            <label class="block text-[11px] uppercase font-bold text-[#7A6E5F] mb-1">Description</label>
                                            <textarea name="description" rows="2" class="w-full px-3 py-1.5 rounded-lg border border-[#EDE4D3] text-xs">{{ $category->description }}</textarea>
                                        </div>
                                        <button type="submit" class="w-full py-2 bg-[#1A2C24] text-white text-xs font-semibold rounded-lg hover:bg-[#233A30]">
                                            Save Changes
                                        </button>
                                    </form>
                                </div>
                            </details>

                            @if($category->services_count === 0)
                                <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" onsubmit="return confirm('Delete category {{ $category->name }}?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-2 text-rose-600 hover:text-rose-800 rounded-lg hover:bg-rose-50" title="Delete category">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Add Category Form -->
    <div class="lg:col-span-1">
        <div class="bg-white p-6 rounded-3xl border border-[#EDE4D3] shadow-sm sticky top-28">
            <h2 class="font-serif font-bold text-base text-[#1A2C24] mb-1">Create New Category</h2>
            <p class="text-xs text-[#7A6E5F] mb-5">Define a new classification for services</p>

            <form action="{{ route('admin.categories.store') }}" method="POST" class="space-y-4">
                @csrf

                <div>
                    <label for="name" class="block text-xs uppercase tracking-wider font-semibold text-[#7A6E5F] mb-1.5">Category Name *</label>
                    <input type="text" name="name" id="name" value="{{ old('name') }}" required placeholder="e.g. Bridal & Glamour"
                           class="w-full px-4 py-2.5 rounded-xl border border-[#EDE4D3] text-sm focus:outline-none focus:border-[#C5A880] focus:ring-1 focus:ring-[#C5A880]">
                </div>

                <div>
                    <label for="icon" class="block text-xs uppercase tracking-wider font-semibold text-[#7A6E5F] mb-1.5">Icon Identifier *</label>
                    <input type="text" name="icon" id="icon" value="{{ old('icon', 'sparkles') }}" required placeholder="sparkles, heart, scissors, eye, etc."
                           class="w-full px-4 py-2.5 rounded-xl border border-[#EDE4D3] text-sm focus:outline-none focus:border-[#C5A880] focus:ring-1 focus:ring-[#C5A880]">
                </div>

                <div>
                    <label for="display_order" class="block text-xs uppercase tracking-wider font-semibold text-[#7A6E5F] mb-1.5">Display Priority *</label>
                    <input type="number" name="display_order" id="display_order" value="{{ old('display_order', $categories->max('display_order') + 1) }}" required min="0"
                           class="w-full px-4 py-2.5 rounded-xl border border-[#EDE4D3] text-sm focus:outline-none focus:border-[#C5A880] focus:ring-1 focus:ring-[#C5A880]">
                </div>

                <div>
                    <label for="description" class="block text-xs uppercase tracking-wider font-semibold text-[#7A6E5F] mb-1.5">Description</label>
                    <textarea name="description" id="description" rows="3" placeholder="Short description of this department..."
                              class="w-full px-4 py-2.5 rounded-xl border border-[#EDE4D3] text-sm focus:outline-none focus:border-[#C5A880] focus:ring-1 focus:ring-[#C5A880]">{{ old('description') }}</textarea>
                </div>

                <button type="submit" class="w-full py-3 rounded-xl bg-[#1A2C24] text-white text-xs font-semibold uppercase tracking-wider hover:bg-[#233A30] transition shadow-sm">
                    Add Category
                </button>
            </form>
        </div>
    </div>

</div>
@endsection
