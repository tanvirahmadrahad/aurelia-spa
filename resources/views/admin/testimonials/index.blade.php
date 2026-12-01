@extends('layouts.admin')

@section('title', 'Client Reviews & Testimonials')
@section('header_title', 'Client Testimonials')
@section('header_subtitle', 'Manage real client feedback, ratings, and featured homepage endorsements')

@section('content')
<div class="space-y-6">

    <!-- Top Action Bar -->
    <div class="bg-white p-6 rounded-3xl border border-[#EDE4D3] shadow-sm flex items-center justify-between">
        <div>
            <h2 class="font-serif font-bold text-base text-[#1A2C24]">Verified Guest Reviews</h2>
            <p class="text-xs text-[#7A6E5F]">Displayed across the sanctuary homepage and testimonials feed</p>
        </div>
        <a href="{{ route('admin.testimonials.create') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-[#C5A880] text-[#1A2C24] font-semibold text-xs uppercase tracking-wider hover:bg-[#D4AF37] transition shadow-sm">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            <span>Add Review</span>
        </a>
    </div>

    <!-- Testimonials Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        @forelse($testimonials as $testimonial)
            <div class="bg-white rounded-3xl border border-[#EDE4D3] shadow-sm p-6 flex flex-col justify-between hover:shadow-md transition">
                <div class="space-y-4">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <img src="{{ $testimonial->avatar_url }}" alt="{{ $testimonial->client_name }}" class="w-12 h-12 rounded-full object-cover border border-[#EDE4D3]">
                            <div>
                                <h3 class="font-bold text-[#1A2C24] text-sm">{{ $testimonial->client_name }}</h3>
                                <p class="text-xs text-[#7A6E5F]">{{ $testimonial->client_city }} • {{ $testimonial->treatment_name }}</p>
                            </div>
                        </div>

                        <!-- Star Rating -->
                        <div class="flex items-center text-[#D4AF37]">
                            @for($i = 0; $i < $testimonial->rating; $i++)
                                <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                            @endfor
                        </div>
                    </div>

                    <p class="text-xs text-[#2C2723]/90 italic leading-relaxed">
                        &ldquo;{{ $testimonial->review_text }}&rdquo;
                    </p>

                    <p class="text-[11px] text-[#7A6E5F]">{{ $testimonial->date_label }}</p>
                </div>

                <div class="flex items-center justify-between pt-4 mt-4 border-t border-[#EDE4D3]">
                    <form action="{{ route('admin.testimonials.toggle-featured', $testimonial) }}" method="POST">
                        @csrf
                        <button type="submit" class="px-2.5 py-1 rounded-full text-xs font-semibold border transition {{ $testimonial->is_featured ? 'bg-amber-100 text-amber-800 border-amber-300' : 'bg-gray-100 text-gray-600 border-gray-200' }}">
                            {{ $testimonial->is_featured ? 'Featured on Home' : 'Standard' }}
                        </button>
                    </form>

                    <div class="inline-flex items-center gap-2">
                        <a href="{{ route('admin.testimonials.edit', $testimonial) }}" class="p-2 text-[#7A6E5F] hover:text-[#1A2C24] hover:bg-[#EDE4D3] rounded-lg transition" title="Edit review">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                        </a>
                        <form action="{{ route('admin.testimonials.destroy', $testimonial) }}" method="POST" onsubmit="return confirm('Delete review from {{ $testimonial->client_name }}?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="p-2 text-rose-600 hover:text-rose-800 hover:bg-rose-50 rounded-lg transition" title="Delete review">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-2 py-12 text-center text-sm text-[#7A6E5F] bg-white rounded-3xl border border-[#EDE4D3]">
                No client testimonials recorded yet.
            </div>
        @endforelse
    </div>

    @if($testimonials->hasPages())
        <div class="bg-white p-4 rounded-2xl border border-[#EDE4D3]">
            {{ $testimonials->links() }}
        </div>
    @endif

</div>
@endsection
