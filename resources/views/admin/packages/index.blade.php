@extends('layouts.admin')

@section('title', 'Membership Packages')
@section('header_title', 'Membership Packages')
@section('header_subtitle', 'Curate recurring luxury passes, VIP privileges, and monthly pricing in BDT')

@section('content')
<div class="space-y-6">

    <!-- Top Action Bar -->
    <div class="bg-white p-6 rounded-3xl border border-[#EDE4D3] shadow-sm flex items-center justify-between">
        <div>
            <h2 class="font-serif font-bold text-base text-[#1A2C24]">Active Membership Plans</h2>
            <p class="text-xs text-[#7A6E5F]">Displayed on the sanctuary Packages portal</p>
        </div>
        <a href="{{ route('admin.packages.create') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-[#C5A880] text-[#1A2C24] font-semibold text-xs uppercase tracking-wider hover:bg-[#D4AF37] transition shadow-sm">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            <span>Add Package</span>
        </a>
    </div>

    <!-- Packages Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($packages as $package)
            <div class="bg-white rounded-3xl border {{ $package->is_popular ? 'border-[#C5A880] ring-1 ring-[#C5A880]' : 'border-[#EDE4D3]' }} shadow-sm p-6 flex flex-col justify-between hover:shadow-md transition">
                <div class="space-y-4">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold uppercase tracking-wider text-[#7A6E5F]">{{ $package->billing_period }}</span>
                        @if($package->badge)
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-[#1A2C24] text-[#C5A880]">
                                {{ $package->badge }}
                            </span>
                        @endif
                    </div>

                    <div>
                        <h3 class="font-serif font-bold text-xl text-[#1A2C24]">{{ $package->name }}</h3>
                        <p class="text-xs text-[#7A6E5F] mt-1">{{ $package->subtitle }}</p>
                    </div>

                    <div class="pt-2">
                        <span class="text-3xl font-serif font-bold text-[#1A2C24]">৳ {{ number_format($package->monthly_price, 2) }}</span>
                        <span class="text-xs text-[#7A6E5F]">/ month</span>
                    </div>

                    @if(!empty($package->perks))
                        <div class="pt-4 border-t border-[#EDE4D3] space-y-2">
                            <p class="text-[11px] uppercase tracking-wider font-bold text-[#7A6E5F]">Included Perks:</p>
                            <ul class="text-xs space-y-2 text-[#2C2723]">
                                @foreach($package->perks as $perk)
                                    <li class="flex items-start gap-2">
                                        <svg class="w-4 h-4 text-[#C5A880] shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                        <span>{{ $perk }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                </div>

                <div class="flex items-center justify-end gap-2 pt-6 mt-6 border-t border-[#EDE4D3]">
                    <a href="{{ route('admin.packages.edit', $package) }}" class="px-4 py-2 rounded-xl text-xs font-semibold bg-[#EDE4D3]/60 text-[#1A2C24] hover:bg-[#EDE4D3] transition">
                        Edit
                    </a>
                    <form action="{{ route('admin.packages.destroy', $package) }}" method="POST" onsubmit="return confirm('Delete package {{ $package->name }}?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="p-2 text-rose-600 hover:text-rose-800 hover:bg-rose-50 rounded-xl transition" title="Delete package">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <div class="col-span-3 py-12 text-center text-sm text-[#7A6E5F] bg-white rounded-3xl border border-[#EDE4D3]">
                No membership plans configured yet.
            </div>
        @endforelse
    </div>

</div>
@endsection
