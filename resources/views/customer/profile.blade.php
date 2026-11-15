@extends('layouts.app')

@section('title', 'My Profile & Account Security - ShopNext')

@section('content')
<div class="w-full max-w-4xl mx-auto">
    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
        <div>
            <div class="flex items-center gap-3">
                <h1 class="text-2xl sm:text-3xl font-black text-slate-900 font-display">My Profile &amp; Settings</h1>
                <span class="px-3 py-0.5 rounded-full text-xs font-bold uppercase tracking-wider {{ $user->isAdmin() ? 'bg-rose-50 text-rose-700 border border-rose-200' : ($user->isSeller() ? 'bg-purple-50 text-purple-700 border border-purple-200' : 'bg-indigo-50 text-indigo-700 border border-indigo-200') }}">
                    {{ $user->role }}
                </span>
            </div>
            <p class="text-xs sm:text-sm text-slate-500 mt-1 font-medium">Manage your personal details, default shipping address, and account password</p>
        </div>

        <a href="{{ route('customer.dashboard') }}" class="h-10 px-4 rounded-xl bg-slate-100 hover:bg-indigo-50 text-slate-700 hover:text-indigo-600 border border-slate-200/90 hover:border-indigo-200 text-xs font-bold transition-all flex items-center gap-2 shadow-2xs group self-start sm:self-auto">
            <svg class="w-4 h-4 text-slate-500 group-hover:text-indigo-600 group-hover:-translate-x-0.5 transition-all" fill="none" viewBox="0 0 24 24" stroke-width="2.3" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
            </svg>
            <span>Back to Dashboard</span>
        </a>
    </div>

    <!-- Account Identity Banner -->
    <div class="bg-gradient-to-r from-slate-900 via-indigo-950 to-slate-900 rounded-3xl p-6 sm:p-7 text-white shadow-md mb-8 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-5 border border-slate-800">
        <div class="flex items-center gap-4">
            <div class="w-14 h-14 rounded-2xl {{ $user->isAdmin() ? 'bg-rose-600' : ($user->isSeller() ? 'bg-purple-600' : 'bg-indigo-600') }} flex items-center justify-center font-black text-lg text-white shadow-inner shrink-0">
                {{ strtoupper(substr($user->name, 0, 2)) }}
            </div>
            <div>
                <h2 class="text-lg sm:text-xl font-black font-display tracking-tight leading-snug">{{ $user->name }}</h2>
                <div class="flex items-center gap-2 text-xs text-slate-300 mt-1 flex-wrap">
                    <span>{{ $user->email }}</span>
                    <span>&bull;</span>
                    <span>{{ $user->phone ?: 'No phone added' }}</span>
                </div>
            </div>
        </div>
        <div class="text-left sm:text-right text-xs text-slate-400 border-t sm:border-t-0 pt-3 sm:pt-0 border-slate-800 w-full sm:w-auto">
            <span class="block">Member Since</span>
            <strong class="text-slate-200 text-sm font-semibold">{{ $user->created_at ? $user->created_at->format('M d, Y') : 'Active User' }}</strong>
        </div>
    </div>

    <div class="space-y-8">
        <!-- 1. Personal Information & Shipping Address Card -->
        <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/90 shadow-2xs">
            <div class="flex items-center gap-3 pb-5 border-b border-slate-100 mb-6">
                <div class="w-9 h-9 rounded-xl bg-indigo-50 border border-indigo-100 flex items-center justify-center text-indigo-600 shrink-0">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                    </svg>
                </div>
                <div>
                    <h3 class="text-base font-black text-slate-900 font-display">Personal Information</h3>
                    <p class="text-xs text-slate-500 font-medium">Update your name, contact phone, and delivery address</p>
                </div>
            </div>

            @if(session('profile_success'))
                <div class="mb-6 p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-950 text-xs font-bold flex items-center gap-2 shadow-2xs">
                    <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                    </svg>
                    <span>{{ session('profile_success') }}</span>
                </div>
            @endif

            <form action="{{ route('customer.profile.update') }}" method="POST">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 sm:gap-6">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Full Name</label>
                        <input type="text" 
                               name="name" 
                               value="{{ old('name', $user->name) }}" 
                               required 
                               class="w-full h-11 px-4 rounded-xl border border-slate-200 text-sm font-semibold text-slate-800 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 outline-none transition">
                        @error('name')
                            <p class="text-xs text-rose-600 font-medium mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Email Address</label>
                        <input type="email" 
                               value="{{ $user->email }}" 
                               disabled 
                               class="w-full h-11 px-4 rounded-xl border border-slate-200 bg-slate-50 text-slate-500 text-sm font-semibold outline-none cursor-not-allowed">
                        <p class="text-[11px] text-slate-400 mt-1">Email address is tied to your account login.</p>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Contact Phone Number</label>
                        <input type="text" 
                               name="phone" 
                               value="{{ old('phone', $user->phone) }}" 
                               required 
                               placeholder="e.g. 01700000000" 
                               class="w-full h-11 px-4 rounded-xl border border-slate-200 text-sm font-semibold text-slate-800 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 outline-none transition">
                        @error('phone')
                            <p class="text-xs text-rose-600 font-medium mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">City / District</label>
                        <input type="text" 
                               name="city" 
                               value="{{ old('city', $user->city) }}" 
                               placeholder="e.g. Dhaka, Chittagong, Sylhet" 
                               class="w-full h-11 px-4 rounded-xl border border-slate-200 text-sm font-semibold text-slate-800 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 outline-none transition">
                        @error('city')
                            <p class="text-xs text-rose-600 font-medium mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="sm:col-span-2">
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Default Delivery Street Address</label>
                        <textarea name="address" 
                                  rows="3" 
                                  placeholder="House/Apartment #, Road, Area/Thana, Landmark..." 
                                  class="w-full p-4 rounded-xl border border-slate-200 text-sm font-semibold text-slate-800 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 outline-none transition">{{ old('address', $user->address) }}</textarea>
                        @error('address')
                            <p class="text-xs text-rose-600 font-medium mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="mt-6 pt-5 border-t border-slate-100 flex items-center justify-end">
                    <button type="submit" class="h-11 px-6 rounded-xl bg-indigo-600 hover:bg-indigo-700 active:bg-indigo-800 text-white font-extrabold text-xs sm:text-sm shadow-md hover:shadow-lg shadow-indigo-600/25 transition-all flex items-center gap-2 cursor-pointer">
                        <svg class="w-4 h-4 text-indigo-200" fill="none" viewBox="0 0 24 24" stroke-width="2.3" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                        </svg>
                        <span>Save Profile Changes</span>
                    </button>
                </div>
            </form>
        </div>

        <!-- 2. Security & Password Change Card (Section 4.1 Security) -->
        <div id="password-section" class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/90 shadow-2xs scroll-mt-24">
            <div class="flex items-center gap-3 pb-5 border-b border-slate-100 mb-6">
                <div class="w-9 h-9 rounded-xl bg-rose-50 border border-rose-100 flex items-center justify-center text-rose-600 shrink-0">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z" />
                    </svg>
                </div>
                <div>
                    <h3 class="text-base font-black text-slate-900 font-display">Account Security &amp; Change Password</h3>
                    <p class="text-xs text-slate-500 font-medium">Ensure your account is using a long, random password to stay secure</p>
                </div>
            </div>

            @if(session('password_success'))
                <div class="mb-6 p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-950 text-xs font-bold flex items-center gap-2 shadow-2xs">
                    <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                    </svg>
                    <span>{{ session('password_success') }}</span>
                </div>
            @endif

            <form action="{{ route('customer.password.update') }}" method="POST">
                @csrf
                <div class="space-y-5 max-w-xl">
                    <!-- Current Password -->
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Current Password</label>
                        <input type="password" 
                               name="current_password" 
                               required 
                               placeholder="••••••••" 
                               class="w-full h-11 px-4 rounded-xl border border-slate-200 text-sm font-semibold text-slate-800 focus:border-rose-500 focus:ring-2 focus:ring-rose-100 outline-none transition">
                        @error('current_password')
                            <p class="text-xs text-rose-600 font-bold mt-1.5 flex items-center gap-1">
                                <svg class="w-3.5 h-3.5 text-rose-500" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                </svg>
                                <span>{{ $message }}</span>
                            </p>
                        @enderror
                    </div>

                    <!-- New Password -->
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">New Password</label>
                        <input type="password" 
                               name="password" 
                               required 
                               placeholder="••••••••" 
                               class="w-full h-11 px-4 rounded-xl border border-slate-200 text-sm font-semibold text-slate-800 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 outline-none transition">
                        <p class="text-[11px] text-slate-400 mt-1">Must be at least 6 characters long.</p>
                        @error('password')
                            <p class="text-xs text-rose-600 font-bold mt-1.5 flex items-center gap-1">
                                <svg class="w-3.5 h-3.5 text-rose-500" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                </svg>
                                <span>{{ $message }}</span>
                            </p>
                        @enderror
                    </div>

                    <!-- Confirm Password -->
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Confirm New Password</label>
                        <input type="password" 
                               name="password_confirmation" 
                               required 
                               placeholder="••••••••" 
                               class="w-full h-11 px-4 rounded-xl border border-slate-200 text-sm font-semibold text-slate-800 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 outline-none transition">
                    </div>
                </div>

                <div class="mt-8 pt-5 border-t border-slate-100 flex items-center justify-between">
                    <span class="text-xs text-slate-500 font-medium">
                        🛡️ Changes take effect immediately
                    </span>

                    <button type="submit" class="h-11 px-6 rounded-xl bg-slate-900 hover:bg-indigo-600 active:bg-indigo-700 text-white font-extrabold text-xs sm:text-sm shadow-md transition-all flex items-center gap-2 cursor-pointer">
                        <svg class="w-4 h-4 text-slate-300" fill="none" viewBox="0 0 24 24" stroke-width="2.3" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z" />
                        </svg>
                        <span>Update Password</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
