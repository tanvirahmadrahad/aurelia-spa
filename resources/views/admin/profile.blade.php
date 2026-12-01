@extends('layouts.admin')

@section('title', 'Admin Profile & Security')
@section('header_title', 'Admin Profile & Security')
@section('header_subtitle', 'Manage administrator credentials and account password')

@section('content')
<div class="max-w-4xl mx-auto space-y-8">

    <!-- Profile Details Card -->
    <div class="bg-white p-6 sm:p-8 rounded-3xl border border-[#EDE4D3] shadow-sm space-y-6">
        <div class="border-b border-[#EDE4D3] pb-4">
            <h2 class="font-serif font-bold text-lg text-[#1A2C24]">Profile Information</h2>
            <p class="text-xs text-[#7A6E5F]">Update your administrative name and notification email</p>
        </div>

        <form action="{{ route('admin.profile.update') }}" method="POST" class="space-y-4">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div>
                    <label for="name" class="block text-xs uppercase tracking-wider font-semibold text-[#7A6E5F] mb-2">Display Name *</label>
                    <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}" required
                           class="w-full px-4 py-2.5 rounded-xl border border-[#EDE4D3] text-sm focus:outline-none focus:border-[#C5A880] focus:ring-1 focus:ring-[#C5A880]">
                </div>

                <div>
                    <label for="email" class="block text-xs uppercase tracking-wider font-semibold text-[#7A6E5F] mb-2">Email Address *</label>
                    <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}" required
                           class="w-full px-4 py-2.5 rounded-xl border border-[#EDE4D3] text-sm focus:outline-none focus:border-[#C5A880] focus:ring-1 focus:ring-[#C5A880]">
                </div>
            </div>

            <div class="flex items-center justify-end pt-4">
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#1A2C24] text-white text-xs font-semibold uppercase tracking-wider hover:bg-[#233A30] transition shadow-sm">
                    Save Profile Changes
                </button>
            </div>
        </form>
    </div>

    <!-- Password Security Card -->
    <div class="bg-white p-6 sm:p-8 rounded-3xl border border-[#EDE4D3] shadow-sm space-y-6">
        <div class="border-b border-[#EDE4D3] pb-4">
            <h2 class="font-serif font-bold text-lg text-[#1A2C24]">Update Access Password</h2>
            <p class="text-xs text-[#7A6E5F]">Ensure your administrator account uses a strong, unique password</p>
        </div>

        <form action="{{ route('admin.profile.password') }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label for="current_password" class="block text-xs uppercase tracking-wider font-semibold text-[#7A6E5F] mb-2">Current Password *</label>
                <input type="password" name="current_password" id="current_password" required placeholder="••••••••••••"
                       class="w-full max-w-md px-4 py-2.5 rounded-xl border border-[#EDE4D3] text-sm focus:outline-none focus:border-[#C5A880] focus:ring-1 focus:ring-[#C5A880]">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 max-w-2xl">
                <div>
                    <label for="password" class="block text-xs uppercase tracking-wider font-semibold text-[#7A6E5F] mb-2">New Password * (Min 8 characters)</label>
                    <input type="password" name="password" id="password" required placeholder="••••••••••••"
                           class="w-full px-4 py-2.5 rounded-xl border border-[#EDE4D3] text-sm focus:outline-none focus:border-[#C5A880] focus:ring-1 focus:ring-[#C5A880]">
                </div>

                <div>
                    <label for="password_confirmation" class="block text-xs uppercase tracking-wider font-semibold text-[#7A6E5F] mb-2">Confirm New Password *</label>
                    <input type="password" name="password_confirmation" id="password_confirmation" required placeholder="••••••••••••"
                           class="w-full px-4 py-2.5 rounded-xl border border-[#EDE4D3] text-sm focus:outline-none focus:border-[#C5A880] focus:ring-1 focus:ring-[#C5A880]">
                </div>
            </div>

            <div class="flex items-center justify-end pt-4">
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#1A2C24] text-white text-xs font-semibold uppercase tracking-wider hover:bg-[#233A30] transition shadow-sm">
                    Change Password
                </button>
            </div>
        </form>
    </div>

</div>
@endsection
