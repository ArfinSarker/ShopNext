@extends('layouts.app')

@section('title', 'Account Settings - ShopNext')

@section('content')
<div class="w-full max-w-6xl mx-auto">

    <!-- Top Navigation Hub (Synchronized with Customer Dashboard) -->
    <div class="flex flex-wrap items-center gap-1.5 sm:gap-2 mb-6 sm:mb-8 bg-white p-2 rounded-2xl border border-slate-200/90 shadow-2xs">
        <a href="{{ route('customer.dashboard') }}" class="h-10 px-4 rounded-xl text-xs font-bold text-slate-700 hover:text-indigo-600 hover:bg-slate-100 transition flex items-center gap-2">
            <svg class="w-4 h-4 text-slate-500" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25a2.25 2.25 0 0113.5 18v-2.25z" />
            </svg>
            <span>Overview</span>
        </a>

        <a href="{{ route('customer.orders') }}" class="h-10 px-4 rounded-xl text-xs font-bold text-slate-700 hover:text-indigo-600 hover:bg-slate-100 transition flex items-center gap-2">
            <svg class="w-4 h-4 text-slate-500" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z" />
            </svg>
            <span>My Orders {{ isset($counts['all']) ? '(' . $counts['all'] . ')' : '' }}</span>
        </a>

        <a href="{{ route('cart.index') }}" class="h-10 px-4 rounded-xl text-xs font-bold text-slate-700 hover:text-indigo-600 hover:bg-slate-100 transition flex items-center gap-2">
            <svg class="w-4 h-4 text-slate-500" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 00-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.148a.75.75 0 00-.718-.977H5.25m2.25 8.125l-1.05-5.25m0 0l-.383-1.437M7.5 14.25L5.106 5.25m0 0H3.75M16.5 19.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zm-7.5 0a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0z" />
            </svg>
            <span>Shopping Cart {{ isset($counts['cart']) ? '(' . $counts['cart'] . ')' : '' }}</span>
        </a>

        <a href="{{ route('customer.reviews') }}" class="h-10 px-4 rounded-xl text-xs font-bold text-slate-700 hover:text-indigo-600 hover:bg-slate-100 transition flex items-center gap-2">
            <svg class="w-4 h-4 text-slate-500" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M11.48 3.499a.562.562 0 011.04 0l2.125 5.111a.563.563 0 00.475.345l5.518.442c.499.04.701.663.321.988l-4.204 3.602a.563.563 0 00-.182.557l1.285 5.385a.562.562 0 01-.84.61l-4.725-2.885a.563.563 0 00-.586 0L6.982 20.54a.562.562 0 01-.84-.61l1.285-5.386a.562.562 0 00-.182-.557l-4.204-3.602a.563.563 0 01.321-.988l5.518-.442a.563.563 0 00.475-.345L11.48 3.5z" />
            </svg>
            <span>My Product Reviews {{ isset($counts['reviews']) ? '(' . $counts['reviews'] . ')' : '' }}</span>
        </a>

        <a href="{{ route('customer.profile') }}" class="h-10 px-4 rounded-xl text-xs font-bold bg-indigo-50 text-indigo-700 border-2 border-indigo-400 shadow-xs flex items-center gap-2">
            <svg class="w-4 h-4 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
            </svg>
            <span>Profile &amp; Settings</span>
        </a>
    </div>

    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
        <div>
            <h1 class="text-2xl sm:text-3xl font-black text-slate-900 font-display tracking-tight">Account Settings</h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1 font-medium">Manage your personal details, default shipping address, and password</p>
        </div>

        <a href="{{ route('customer.dashboard') }}" class="h-10 px-4 rounded-xl bg-white hover:bg-slate-50 text-slate-700 hover:text-indigo-600 border border-slate-200/90 text-xs font-bold transition-all flex items-center gap-2 shadow-2xs group self-start sm:self-auto">
            <svg class="w-4 h-4 text-slate-400 group-hover:text-indigo-600 group-hover:-translate-x-0.5 transition-all" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
            </svg>
            <span>Back to Dashboard</span>
        </a>
    </div>

    <!-- Feedback Alerts -->
    @if(session('profile_success') || session('success'))
        <div class="mb-6 p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-900 text-xs sm:text-sm font-bold flex items-center justify-between shadow-2xs">
            <div class="flex items-center gap-2.5">
                <div class="w-6 h-6 rounded-full bg-emerald-600 text-white flex items-center justify-center shrink-0">
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                    </svg>
                </div>
                <span>{{ session('profile_success') ?: session('success') }}</span>
            </div>
            <button type="button" onclick="this.parentElement.remove()" class="text-emerald-700 hover:text-emerald-900 p-1 cursor-pointer">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
    @endif

    @if(session('password_success'))
        <div class="mb-6 p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-900 text-xs sm:text-sm font-bold flex items-center justify-between shadow-2xs">
            <div class="flex items-center gap-2.5">
                <div class="w-6 h-6 rounded-full bg-emerald-600 text-white flex items-center justify-center shrink-0">
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                    </svg>
                </div>
                <span>{{ session('password_success') }}</span>
            </div>
            <button type="button" onclick="this.parentElement.remove()" class="text-emerald-700 hover:text-emerald-900 p-1 cursor-pointer">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
    @endif

    <!-- Clean Professional Grid (Sidebar + Main Content) -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 items-start">

        <!-- Left Sidebar: User Profile & Fast Links (4 Cols) -->
        <div class="lg:col-span-4 space-y-6">

            <!-- Profile Summary Card -->
            <div class="bg-white rounded-3xl p-6 border border-slate-200/90 shadow-2xs">
                <div class="flex items-center gap-4 pb-5 border-b border-slate-100">
                    <div class="w-14 h-14 rounded-2xl bg-indigo-600 flex items-center justify-center font-black text-xl text-white shadow-sm shrink-0">
                        {{ strtoupper(substr($user->name, 0, 2)) }}
                    </div>
                    <div class="min-w-0">
                        <div class="flex items-center gap-2">
                            <h2 class="text-base font-black text-slate-900 font-display truncate">{{ $user->name }}</h2>
                        </div>
                        <p class="text-xs text-slate-500 font-medium truncate mt-0.5">{{ $user->email }}</p>
                        <span class="inline-block mt-1.5 px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider {{ $user->isAdmin() ? 'bg-rose-50 text-rose-700 border border-rose-200' : ($user->isSeller() ? 'bg-purple-50 text-purple-700 border border-purple-200' : 'bg-slate-100 text-slate-700 border border-slate-200') }}">
                            {{ $user->role }}
                        </span>
                    </div>
                </div>

                <!-- Meaningful Account Metrics -->
                <div class="grid grid-cols-3 gap-2 py-4 border-b border-slate-100 text-center">
                    <a href="{{ route('customer.orders') }}" class="p-2 rounded-xl hover:bg-slate-50 transition">
                        <span class="block text-lg font-black text-slate-900">{{ $counts['all'] ?? 0 }}</span>
                        <span class="text-[11px] text-slate-400 font-medium">Orders</span>
                    </a>
                    <a href="{{ route('cart.index') }}" class="p-2 rounded-xl hover:bg-slate-50 transition">
                        <span class="block text-lg font-black text-slate-900">{{ $counts['cart'] ?? 0 }}</span>
                        <span class="text-[11px] text-slate-400 font-medium">In Cart</span>
                    </a>
                    <a href="{{ route('customer.reviews') }}" class="p-2 rounded-xl hover:bg-slate-50 transition">
                        <span class="block text-lg font-black text-slate-900">{{ $counts['reviews'] ?? 0 }}</span>
                        <span class="text-[11px] text-slate-400 font-medium">Reviews</span>
                    </a>
                </div>

                <!-- Account Information Details -->
                <div class="pt-4 space-y-3 text-xs">
                    <div class="flex items-center justify-between text-slate-600">
                        <span class="text-slate-400 font-medium">Phone</span>
                        <span class="font-bold text-slate-800">{{ $user->phone ?: 'Not provided' }}</span>
                    </div>

                    <div class="flex items-center justify-between text-slate-600">
                        <span class="text-slate-400 font-medium">City / District</span>
                        <span class="font-bold text-slate-800">{{ $user->city ?: 'Not set' }}</span>
                    </div>

                    <div class="flex items-center justify-between text-slate-600">
                        <span class="text-slate-400 font-medium">Member Since</span>
                        <span class="font-bold text-slate-800">{{ $user->created_at ? $user->created_at->format('M d, Y') : 'Active User' }}</span>
                    </div>
                </div>

                <!-- Quick Navigation Jump Links -->
                <div class="mt-5 pt-4 border-t border-slate-100 flex items-center gap-2">
                    <a href="#personal-info" class="flex-1 py-2 px-3 rounded-xl bg-slate-50 hover:bg-indigo-50 text-slate-700 hover:text-indigo-600 text-xs font-bold text-center border border-slate-200 transition">
                        Personal Info
                    </a>
                    <a href="#password-section" class="flex-1 py-2 px-3 rounded-xl bg-slate-50 hover:bg-indigo-50 text-slate-700 hover:text-indigo-600 text-xs font-bold text-center border border-slate-200 transition">
                        Password
                    </a>
                </div>
            </div>

            <!-- Need Help Card -->
            <div class="bg-slate-50 rounded-3xl p-5 border border-slate-200/90 text-xs">
                <div class="flex items-center gap-2.5 mb-2">
                    <svg class="w-4 h-4 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9.879 7.519c1.171-1.025 3.071-1.025 4.242 0 1.172 1.025 1.172 2.687 0 3.712-.203.179-.43.326-.67.442-.745.361-1.45.999-1.45 1.827v.75M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9 5.25h.008v.008H12v-.008z" />
                    </svg>
                    <span class="font-bold text-slate-900">Need Assistance?</span>
                </div>
                <p class="text-slate-500 font-medium leading-relaxed mb-3">
                    Have questions about an active shipment or need to update your email address? Contact our support team.
                </p>
                <a href="{{ route('track.order.page') }}" class="font-bold text-indigo-600 hover:text-indigo-700 transition inline-flex items-center gap-1">
                    <span>Track Active Order</span>
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                    </svg>
                </a>
            </div>

        </div>

        <!-- Right Main Panel: Edit Profile & Password Cards (8 Cols) -->
        <div class="lg:col-span-8 space-y-6 sm:space-y-8">

            <!-- 1. Personal Information & Shipping Address Card -->
            <div id="personal-info" class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/90 shadow-2xs scroll-mt-24">
                <div class="flex items-center gap-3 pb-5 border-b border-slate-100 mb-6">
                    <div class="w-10 h-10 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-lg font-black text-slate-900 font-display">Personal Information &amp; Address</h2>
                        <p class="text-xs text-slate-500 font-medium">Update your contact details and default delivery address for future orders</p>
                    </div>
                </div>

                <form action="{{ route('customer.profile.update') }}" method="POST">
                    @csrf
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 sm:gap-6">
                        
                        <!-- Full Name -->
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-2">
                                <span>Full Name</span>
                                <span class="text-rose-500">*</span>
                            </label>
                            <input type="text" 
                                   name="name" 
                                   value="{{ old('name', $user->name) }}" 
                                   required 
                                   placeholder="Your full name"
                                   class="w-full h-11 px-4 rounded-xl border border-slate-200 text-sm font-semibold text-slate-800 placeholder:text-slate-400 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 outline-none transition">
                            @error('name')
                                <p class="text-xs text-rose-600 font-bold mt-1.5">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Email Address (Fixed Login) -->
                        <div>
                            <div class="flex items-center justify-between mb-2">
                                <label class="text-xs font-bold text-slate-700">Email Address</label>
                                <span class="text-[11px] font-semibold text-slate-400">Account Login ID</span>
                            </div>
                            <input type="email" 
                                   value="{{ $user->email }}" 
                                   disabled 
                                   class="w-full h-11 px-4 rounded-xl border border-slate-200 bg-slate-50 text-slate-500 text-sm font-semibold outline-none cursor-not-allowed select-none">
                            <p class="text-[11px] text-slate-400 mt-1">Contact customer support if you need to change your registered email.</p>
                        </div>

                        <!-- Phone Number -->
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-2">
                                <span>Phone Number</span>
                                <span class="text-rose-500">*</span>
                            </label>
                            <input type="text" 
                                   name="phone" 
                                   value="{{ old('phone', $user->phone) }}" 
                                   required 
                                   placeholder="e.g. 01712345678" 
                                   class="w-full h-11 px-4 rounded-xl border border-slate-200 text-sm font-semibold text-slate-800 placeholder:text-slate-400 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 outline-none transition">
                            @error('phone')
                                <p class="text-xs text-rose-600 font-bold mt-1.5">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- City / District -->
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-2">
                                <span>City / District</span>
                            </label>
                            <input type="text" 
                                   name="city" 
                                   value="{{ old('city', $user->city) }}" 
                                   placeholder="e.g. Dhaka, Chittagong, Sylhet" 
                                   class="w-full h-11 px-4 rounded-xl border border-slate-200 text-sm font-semibold text-slate-800 placeholder:text-slate-400 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 outline-none transition">
                            @error('city')
                                <p class="text-xs text-rose-600 font-bold mt-1.5">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Default Street Delivery Address -->
                        <div class="sm:col-span-2">
                            <label class="block text-xs font-bold text-slate-700 mb-2">
                                <span>Default Delivery Address</span>
                            </label>
                            <textarea name="address" 
                                      rows="3" 
                                      placeholder="House / Apartment #, Road #, Area, Landmark..." 
                                      class="w-full p-4 rounded-xl border border-slate-200 text-sm font-semibold text-slate-800 placeholder:text-slate-400 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 outline-none transition">{{ old('address', $user->address) }}</textarea>
                            <p class="text-[11px] text-slate-400 mt-1">This address will automatically pre-fill during checkout.</p>
                            @error('address')
                                <p class="text-xs text-rose-600 font-bold mt-1.5">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="mt-6 pt-5 border-t border-slate-100 flex items-center justify-end">
                        <button type="submit" class="h-11 px-6 rounded-xl bg-indigo-600 hover:bg-indigo-700 active:bg-indigo-800 text-white font-extrabold text-xs sm:text-sm shadow-sm hover:shadow transition-all flex items-center gap-2 cursor-pointer">
                            <svg class="w-4 h-4 text-indigo-200" fill="none" viewBox="0 0 24 24" stroke-width="2.3" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                            </svg>
                            <span>Save Profile Changes</span>
                        </button>
                    </div>
                </form>
            </div>

            <!-- 2. Security & Password Change Card -->
            <div id="password-section" class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/90 shadow-2xs scroll-mt-24">
                <div class="flex items-center gap-3 pb-5 border-b border-slate-100 mb-6">
                    <div class="w-10 h-10 rounded-2xl bg-slate-100 text-slate-700 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z" />
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-lg font-black text-slate-900 font-display">Password &amp; Security</h2>
                        <p class="text-xs text-slate-500 font-medium">Update your password to keep your account secure</p>
                    </div>
                </div>

                <form action="{{ route('customer.password.update') }}" method="POST">
                    @csrf
                    <div class="space-y-5 max-w-xl">

                        <!-- Current Password -->
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-2">
                                <span>Current Password</span>
                                <span class="text-rose-500">*</span>
                            </label>
                            <div class="relative">
                                <input type="password" 
                                       id="current_password"
                                       name="current_password" 
                                       required 
                                       placeholder="Enter current password" 
                                       class="w-full h-11 px-4 pr-11 rounded-xl border border-slate-200 text-sm font-semibold text-slate-800 placeholder:text-slate-400 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 outline-none transition">
                                <button type="button" 
                                        onclick="togglePasswordVisibility('current_password', 'current-pwd-icon')" 
                                        class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-slate-600 transition cursor-pointer"
                                        title="Show / Hide Password">
                                    <svg id="current-pwd-icon" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                </button>
                            </div>
                            @error('current_password')
                                <p class="text-xs text-rose-600 font-bold mt-1.5">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- New Password -->
                        <div>
                            <div class="flex items-center justify-between mb-2">
                                <label class="text-xs font-bold text-slate-700">
                                    <span>New Password</span>
                                    <span class="text-rose-500">*</span>
                                </label>
                                <span class="text-[11px] text-slate-400">At least 6 characters</span>
                            </div>
                            <div class="relative">
                                <input type="password" 
                                       id="new_password"
                                       name="password" 
                                       required 
                                       placeholder="Enter new password" 
                                       class="w-full h-11 px-4 pr-11 rounded-xl border border-slate-200 text-sm font-semibold text-slate-800 placeholder:text-slate-400 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 outline-none transition">
                                <button type="button" 
                                        onclick="togglePasswordVisibility('new_password', 'new-pwd-icon')" 
                                        class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-slate-600 transition cursor-pointer"
                                        title="Show / Hide Password">
                                    <svg id="new-pwd-icon" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                </button>
                            </div>
                            @error('password')
                                <p class="text-xs text-rose-600 font-bold mt-1.5">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Confirm New Password -->
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-2">
                                <span>Confirm New Password</span>
                                <span class="text-rose-500">*</span>
                            </label>
                            <div class="relative">
                                <input type="password" 
                                       id="password_confirmation"
                                       name="password_confirmation" 
                                       required 
                                       placeholder="Re-type new password" 
                                       class="w-full h-11 px-4 pr-11 rounded-xl border border-slate-200 text-sm font-semibold text-slate-800 placeholder:text-slate-400 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 outline-none transition">
                                <button type="button" 
                                        onclick="togglePasswordVisibility('password_confirmation', 'confirm-pwd-icon')" 
                                        class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-slate-600 transition cursor-pointer"
                                        title="Show / Hide Password">
                                    <svg id="confirm-pwd-icon" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="mt-8 pt-5 border-t border-slate-100 flex items-center justify-end">
                        <button type="submit" class="h-11 px-6 rounded-xl bg-slate-900 hover:bg-indigo-600 active:bg-indigo-700 text-white font-extrabold text-xs sm:text-sm shadow-sm hover:shadow transition-all flex items-center gap-2 cursor-pointer">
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
</div>

<!-- Password Visibility Toggle Script -->
<script>
function togglePasswordVisibility(inputId, iconId) {
    const input = document.getElementById(inputId);
    const icon = document.getElementById(iconId);
    if (!input || !icon) return;

    if (input.type === 'password') {
        input.type = 'text';
        icon.innerHTML = `<path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88" />`;
    } else {
        input.type = 'password';
        icon.innerHTML = `<path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" /><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />`;
    }
}
</script>
@endsection
