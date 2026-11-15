@extends('layouts.app')

@section('title', 'Account Settings - ShopNext')

@section('content')
<div class="w-full max-w-6xl mx-auto">

    <!-- Top Navigation Hub (Synchronized with Customer Dashboard) -->
    <div class="flex flex-wrap items-center gap-1.5 sm:gap-2 mb-6 sm:mb-8 bg-white/80 backdrop-blur-md p-2 rounded-2xl border border-slate-200/80 shadow-2xs">
        <a href="{{ route('customer.dashboard') }}" class="h-10 px-4 rounded-xl text-xs font-bold text-slate-600 hover:text-indigo-600 hover:bg-slate-100/80 transition-all duration-200 flex items-center gap-2 group">
            <svg class="w-4 h-4 text-slate-400 group-hover:text-indigo-600 transition-colors" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z" />
            </svg>
            <span>Overview</span>
        </a>

        <a href="{{ route('customer.orders') }}" class="h-10 px-4 rounded-xl text-xs font-bold text-slate-600 hover:text-indigo-600 hover:bg-slate-100/80 transition-all duration-200 flex items-center gap-2 group">
            <svg class="w-4 h-4 text-slate-400 group-hover:text-indigo-600 transition-colors" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z" />
            </svg>
            <span>My Orders {{ isset($counts['all']) ? '(' . $counts['all'] . ')' : '' }}</span>
        </a>

        <a href="{{ route('cart.index') }}" class="h-10 px-4 rounded-xl text-xs font-bold text-slate-600 hover:text-indigo-600 hover:bg-slate-100/80 transition-all duration-200 flex items-center gap-2 group">
            <svg class="w-4 h-4 text-slate-400 group-hover:text-indigo-600 transition-colors" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 00-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.148a.75.75 0 00-.718-.977H5.25m2.25 8.125l-1.05-5.25m0 0l-.383-1.437M7.5 14.25L5.106 5.25m0 0H3.75M16.5 19.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zm-7.5 0a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0z" />
            </svg>
            <span>Shopping Cart {{ isset($counts['cart']) ? '(' . $counts['cart'] . ')' : '' }}</span>
        </a>

        <a href="{{ route('customer.reviews') }}" class="h-10 px-4 rounded-xl text-xs font-bold text-slate-600 hover:text-indigo-600 hover:bg-slate-100/80 transition-all duration-200 flex items-center gap-2 group">
            <svg class="w-4 h-4 text-slate-400 group-hover:text-indigo-600 transition-colors" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M11.48 3.499a.562.562 0 011.04 0l2.125 5.111a.563.563 0 00.475.345l5.518.442c.499.04.701.663.321.988l-4.204 3.602a.563.563 0 00-.182.557l1.285 5.385a.562.562 0 01-.84.61l-4.725-2.885a.563.563 0 00-.586 0L6.982 20.54a.562.562 0 01-.84-.61l1.285-5.386a.562.562 0 00-.182-.557l-4.204-3.602a.563.563 0 01.321-.988l5.518-.442a.563.563 0 00.475-.345L11.48 3.5z" />
            </svg>
            <span>My Product Reviews {{ isset($counts['reviews']) ? '(' . $counts['reviews'] . ')' : '' }}</span>
        </a>

        <a href="{{ route('customer.profile') }}" class="h-10 px-4 rounded-xl text-xs font-extrabold bg-indigo-50 text-indigo-700 border-2 border-indigo-400 shadow-xs flex items-center gap-2">
            <svg class="w-4 h-4 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
            </svg>
            <span>Profile &amp; Settings</span>
        </a>
    </div>

    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
        <div>
            <div class="flex items-center gap-3">
                <h1 class="text-2xl sm:text-3xl font-black text-slate-900 font-display tracking-tight">Account Settings</h1>
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-extrabold uppercase tracking-wider {{ $user->isAdmin() ? 'bg-rose-50 text-rose-700 border border-rose-200' : ($user->isSeller() ? 'bg-purple-50 text-purple-700 border border-purple-200' : 'bg-indigo-50 text-indigo-700 border border-indigo-200') }}">
                    <span class="w-1.5 h-1.5 rounded-full {{ $user->isAdmin() ? 'bg-rose-500' : ($user->isSeller() ? 'bg-purple-500' : 'bg-indigo-500') }}"></span>
                    <span>{{ $user->role }}</span>
                </span>
            </div>
            <p class="text-xs sm:text-sm text-slate-500 mt-1 font-medium">Manage your personal profile details, default shipping address, and password preferences</p>
        </div>

        <a href="{{ route('customer.dashboard') }}" class="h-10 px-4 rounded-xl bg-white hover:bg-slate-50 text-slate-700 hover:text-indigo-600 border border-slate-200/90 text-xs font-bold transition-all duration-200 flex items-center gap-2 shadow-2xs hover:shadow-xs active:scale-[0.98] group self-start sm:self-auto">
            <svg class="w-4 h-4 text-slate-400 group-hover:text-indigo-600 group-hover:-translate-x-0.5 transition-all" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
            </svg>
            <span>Back to Dashboard</span>
        </a>
    </div>

    <!-- Feedback Alerts -->
    @if(session('profile_success') || session('success'))
        <div class="mb-6 p-4 rounded-2xl bg-emerald-50/90 border border-emerald-200 text-emerald-950 text-xs sm:text-sm font-bold flex items-center justify-between shadow-2xs backdrop-blur-sm animate-fade-in">
            <div class="flex items-center gap-3">
                <div class="w-7 h-7 rounded-xl bg-emerald-600 text-white flex items-center justify-center shrink-0 shadow-sm shadow-emerald-600/30">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                    </svg>
                </div>
                <span>{{ session('profile_success') ?: session('success') }}</span>
            </div>
            <button type="button" onclick="this.parentElement.remove()" class="text-emerald-700 hover:text-emerald-900 p-1.5 rounded-lg hover:bg-emerald-100/60 transition cursor-pointer">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
    @endif

    @if(session('password_success'))
        <div class="mb-6 p-4 rounded-2xl bg-emerald-50/90 border border-emerald-200 text-emerald-950 text-xs sm:text-sm font-bold flex items-center justify-between shadow-2xs backdrop-blur-sm animate-fade-in">
            <div class="flex items-center gap-3">
                <div class="w-7 h-7 rounded-xl bg-emerald-600 text-white flex items-center justify-center shrink-0 shadow-sm shadow-emerald-600/30">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z" />
                    </svg>
                </div>
                <span>{{ session('password_success') }}</span>
            </div>
            <button type="button" onclick="this.parentElement.remove()" class="text-emerald-700 hover:text-emerald-900 p-1.5 rounded-lg hover:bg-emerald-100/60 transition cursor-pointer">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
    @endif

    <!-- Clean Professional Grid (Sidebar + Main Content) -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 items-start">

        <!-- Left Sidebar: User Profile & Fast Links (4 Cols) -->
        <div class="lg:col-span-4 space-y-6">

            <!-- Profile Summary Card -->
            <div class="bg-white rounded-3xl border border-slate-200/90 shadow-2xs hover:shadow-xs transition-shadow duration-200 overflow-hidden">
                <!-- Soft Header Accent Pattern -->
                <div class="h-20 bg-gradient-to-r from-indigo-500/10 via-purple-500/10 to-indigo-500/10 border-b border-slate-100 relative">
                    <div class="absolute inset-0 opacity-40 bg-[radial-gradient(#6366f1_1px,transparent_1px)] [background-size:10px_10px]"></div>
                </div>

                <div class="px-6 pb-6 pt-0 relative">
                    <!-- User Avatar -->
                    <div class="-mt-10 mb-3 flex items-end justify-between">
                        <div class="w-18 h-18 rounded-2xl bg-gradient-to-tr from-indigo-600 via-indigo-700 to-purple-600 ring-4 ring-white flex items-center justify-center font-black text-2xl text-white shadow-md shadow-indigo-600/25 shrink-0">
                            {{ strtoupper(substr($user->name, 0, 2)) }}
                        </div>
                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-xl text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200/80 shadow-2xs">
                            <svg class="w-3.5 h-3.5 text-emerald-600" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                            </svg>
                            <span>Active</span>
                        </span>
                    </div>

                    <h2 class="text-lg font-black text-slate-900 font-display tracking-tight leading-snug">{{ $user->name }}</h2>
                    <p class="text-xs text-slate-500 font-medium truncate mt-0.5">{{ $user->email }}</p>

                    <!-- Meaningful Account Metrics -->
                    <div class="grid grid-cols-3 gap-2 py-4 mt-4 border-t border-b border-slate-100 text-center">
                        <a href="{{ route('customer.orders') }}" class="p-2.5 rounded-2xl bg-slate-50/70 hover:bg-indigo-50/70 border border-slate-100 hover:border-indigo-100 transition-all duration-200 group">
                            <span class="block text-lg font-black text-slate-900 group-hover:text-indigo-600 transition-colors">{{ $counts['all'] ?? 0 }}</span>
                            <span class="text-[11px] text-slate-400 group-hover:text-indigo-500 font-medium transition-colors">Orders</span>
                        </a>
                        <a href="{{ route('cart.index') }}" class="p-2.5 rounded-2xl bg-slate-50/70 hover:bg-indigo-50/70 border border-slate-100 hover:border-indigo-100 transition-all duration-200 group">
                            <span class="block text-lg font-black text-slate-900 group-hover:text-indigo-600 transition-colors">{{ $counts['cart'] ?? 0 }}</span>
                            <span class="text-[11px] text-slate-400 group-hover:text-indigo-500 font-medium transition-colors">In Cart</span>
                        </a>
                        <a href="{{ route('customer.reviews') }}" class="p-2.5 rounded-2xl bg-slate-50/70 hover:bg-indigo-50/70 border border-slate-100 hover:border-indigo-100 transition-all duration-200 group">
                            <span class="block text-lg font-black text-slate-900 group-hover:text-indigo-600 transition-colors">{{ $counts['reviews'] ?? 0 }}</span>
                            <span class="text-[11px] text-slate-400 group-hover:text-indigo-500 font-medium transition-colors">Reviews</span>
                        </a>
                    </div>

                    <!-- Account Information Details -->
                    <div class="pt-4 space-y-3 text-xs">
                        <div class="flex items-center justify-between text-slate-600">
                            <span class="flex items-center gap-2 text-slate-400">
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                                <span>Phone</span>
                            </span>
                            <span class="font-bold text-slate-800">{{ $user->phone ?: 'Not provided' }}</span>
                        </div>

                        <div class="flex items-center justify-between text-slate-600">
                            <span class="flex items-center gap-2 text-slate-400">
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                <span>City / District</span>
                            </span>
                            <span class="font-bold text-slate-800">{{ $user->city ?: 'Not set' }}</span>
                        </div>

                        <div class="flex items-center justify-between text-slate-600">
                            <span class="flex items-center gap-2 text-slate-400">
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                <span>Member Since</span>
                            </span>
                            <span class="font-bold text-slate-800">{{ $user->created_at ? $user->created_at->format('M d, Y') : 'Active User' }}</span>
                        </div>
                    </div>

                    <!-- Quick Navigation Jump Links -->
                    <div class="mt-5 pt-4 border-t border-slate-100 flex items-center gap-2">
                        <a href="#personal-info" class="flex-1 py-2 px-3 rounded-xl bg-slate-50 hover:bg-indigo-50 text-slate-700 hover:text-indigo-600 text-xs font-bold text-center border border-slate-200/80 hover:border-indigo-200 transition-all flex items-center justify-center gap-1.5 active:scale-[0.98]">
                            <svg class="w-3.5 h-3.5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                            <span>Personal Info</span>
                        </a>
                        <a href="#password-section" class="flex-1 py-2 px-3 rounded-xl bg-slate-50 hover:bg-indigo-50 text-slate-700 hover:text-indigo-600 text-xs font-bold text-center border border-slate-200/80 hover:border-indigo-200 transition-all flex items-center justify-center gap-1.5 active:scale-[0.98]">
                            <svg class="w-3.5 h-3.5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                            <span>Password</span>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Need Help Card -->
            <div class="bg-gradient-to-br from-slate-50 via-indigo-50/30 to-slate-50 rounded-3xl p-5 border border-slate-200/90 text-xs shadow-2xs">
                <div class="flex items-center gap-2.5 mb-2">
                    <div class="w-7 h-7 rounded-lg bg-indigo-100 text-indigo-700 flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9.879 7.519c1.171-1.025 3.071-1.025 4.242 0 1.172 1.025 1.172 2.687 0 3.712-.203.179-.43.326-.67.442-.745.361-1.45.999-1.45 1.827v.75M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9 5.25h.008v.008H12v-.008z" />
                        </svg>
                    </div>
                    <span class="font-extrabold text-slate-900 text-sm">Need Assistance?</span>
                </div>
                <p class="text-slate-500 font-medium leading-relaxed mb-3.5">
                    Have questions about an active order or delivery? Track your live shipment progress instantly.
                </p>
                <a href="{{ route('orders.track') }}" class="font-extrabold text-indigo-600 hover:text-indigo-700 transition inline-flex items-center gap-1.5 group">
                    <span>Track Active Order</span>
                    <svg class="w-3.5 h-3.5 group-hover:translate-x-0.5 transition-transform" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                    </svg>
                </a>
            </div>

        </div>

        <!-- Right Main Panel: Edit Profile & Password Cards (8 Cols) -->
        <div class="lg:col-span-8 space-y-6 sm:space-y-8">

            <!-- 1. Personal Information & Shipping Address Card -->
            <div id="personal-info" class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/90 shadow-2xs hover:shadow-xs transition-shadow duration-200 scroll-mt-24">
                <div class="flex items-center justify-between pb-5 border-b border-slate-100 mb-6">
                    <div class="flex items-center gap-3">
                        <div class="w-11 h-11 rounded-2xl bg-indigo-50 border border-indigo-100/80 text-indigo-600 flex items-center justify-center shrink-0 shadow-2xs">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-lg font-black text-slate-900 font-display">Personal Details &amp; Address</h2>
                            <p class="text-xs text-slate-500 font-medium">Update your contact details and default delivery address for rapid checkout</p>
                        </div>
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
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                </div>
                                <input type="text" 
                                       name="name" 
                                       value="{{ old('name', $user->name) }}" 
                                       required 
                                       placeholder="Your full name"
                                       class="w-full h-11 pl-10 pr-4 rounded-xl border border-slate-200/90 text-sm font-semibold text-slate-800 placeholder:text-slate-400 bg-slate-50/50 hover:bg-white focus:bg-white focus:border-indigo-600 focus:ring-4 focus:ring-indigo-500/10 outline-none transition-all duration-200">
                            </div>
                            @error('name')
                                <p class="text-xs text-rose-600 font-bold mt-1.5 flex items-center gap-1">
                                    <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                                    <span>{{ $message }}</span>
                                </p>
                            @enderror
                        </div>

                        <!-- Email Address (Fixed Login) -->
                        <div>
                            <div class="flex items-center justify-between mb-2">
                                <label class="text-xs font-bold text-slate-700">Email Address</label>
                                <span class="inline-flex items-center gap-1 text-[11px] font-bold text-slate-400">
                                    <svg class="w-3 h-3 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                                    <span>Account ID</span>
                                </span>
                            </div>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                                </div>
                                <input type="email" 
                                       value="{{ $user->email }}" 
                                       disabled 
                                       class="w-full h-11 pl-10 pr-4 rounded-xl border border-slate-200 bg-slate-100/70 text-slate-500 text-sm font-semibold outline-none cursor-not-allowed select-none">
                            </div>
                            <p class="text-[11px] text-slate-400 mt-1">Primary email used for account authentication.</p>
                        </div>

                        <!-- Phone Number -->
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-2">
                                <span>Phone Number</span>
                                <span class="text-rose-500">*</span>
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                                </div>
                                <input type="text" 
                                       name="phone" 
                                       value="{{ old('phone', $user->phone) }}" 
                                       required 
                                       placeholder="e.g. 01712345678" 
                                       class="w-full h-11 pl-10 pr-4 rounded-xl border border-slate-200/90 text-sm font-semibold text-slate-800 placeholder:text-slate-400 bg-slate-50/50 hover:bg-white focus:bg-white focus:border-indigo-600 focus:ring-4 focus:ring-indigo-500/10 outline-none transition-all duration-200">
                            </div>
                            @error('phone')
                                <p class="text-xs text-rose-600 font-bold mt-1.5 flex items-center gap-1">
                                    <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                                    <span>{{ $message }}</span>
                                </p>
                            @enderror
                        </div>

                        <!-- City / District -->
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-2">
                                <span>City / District</span>
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                                </div>
                                <input type="text" 
                                       name="city" 
                                       value="{{ old('city', $user->city) }}" 
                                       placeholder="e.g. Dhaka, Chittagong, Sylhet" 
                                       class="w-full h-11 pl-10 pr-4 rounded-xl border border-slate-200/90 text-sm font-semibold text-slate-800 placeholder:text-slate-400 bg-slate-50/50 hover:bg-white focus:bg-white focus:border-indigo-600 focus:ring-4 focus:ring-indigo-500/10 outline-none transition-all duration-200">
                            </div>
                            @error('city')
                                <p class="text-xs text-rose-600 font-bold mt-1.5 flex items-center gap-1">
                                    <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                                    <span>{{ $message }}</span>
                                </p>
                            @enderror
                        </div>

                        <!-- Default Street Delivery Address -->
                        <div class="sm:col-span-2">
                            <label class="block text-xs font-bold text-slate-700 mb-2">
                                <span>Default Delivery Address</span>
                            </label>
                            <div class="relative">
                                <div class="absolute top-3.5 left-3.5 pointer-events-none text-slate-400">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                </div>
                                <textarea name="address" 
                                          rows="3" 
                                          placeholder="House / Apartment #, Road #, Area, Landmark..." 
                                          class="w-full pl-10 pr-4 py-3 rounded-xl border border-slate-200/90 text-sm font-semibold text-slate-800 placeholder:text-slate-400 bg-slate-50/50 hover:bg-white focus:bg-white focus:border-indigo-600 focus:ring-4 focus:ring-indigo-500/10 outline-none transition-all duration-200">{{ old('address', $user->address) }}</textarea>
                            </div>
                            <p class="text-[11px] text-slate-400 mt-1">This address automatically pre-fills during checkout.</p>
                            @error('address')
                                <p class="text-xs text-rose-600 font-bold mt-1.5 flex items-center gap-1">
                                    <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                                    <span>{{ $message }}</span>
                                </p>
                            @enderror
                        </div>
                    </div>

                    <div class="mt-6 pt-5 border-t border-slate-100 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3">
                        <span class="text-xs text-slate-400 font-medium flex items-center gap-1.5">
                            <svg class="w-4 h-4 text-emerald-500 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                            <span>Used automatically in 1-Click Buy Now &amp; Checkout</span>
                        </span>

                        <button type="submit" class="h-11 px-6 rounded-xl bg-gradient-to-r from-indigo-600 via-indigo-600 to-purple-600 hover:from-indigo-500 hover:via-indigo-600 hover:to-purple-500 active:from-indigo-700 active:to-purple-700 text-white font-extrabold text-xs sm:text-sm shadow-md shadow-indigo-600/25 hover:shadow-lg hover:shadow-indigo-600/35 transition-all duration-200 flex items-center gap-2 cursor-pointer active:scale-[0.98] group">
                            <svg class="w-4 h-4 text-indigo-200 group-hover:scale-110 transition-transform" fill="none" viewBox="0 0 24 24" stroke-width="2.3" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                            </svg>
                            <span>Save Profile Changes</span>
                        </button>
                    </div>
                </form>
            </div>

            <!-- 2. Security & Password Change Card -->
            <div id="password-section" class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/90 shadow-2xs hover:shadow-xs transition-shadow duration-200 scroll-mt-24">
                <div class="flex items-center gap-3 pb-5 border-b border-slate-100 mb-6">
                    <div class="w-11 h-11 rounded-2xl bg-slate-100/80 border border-slate-200/80 text-slate-700 flex items-center justify-center shrink-0 shadow-2xs">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z" />
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-lg font-black text-slate-900 font-display">Password &amp; Security</h2>
                        <p class="text-xs text-slate-500 font-medium">Update your password to keep your account safe and secure</p>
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
                                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                                </div>
                                <input type="password" 
                                       id="current_password"
                                       name="current_password" 
                                       required 
                                       placeholder="Enter current password" 
                                       class="w-full h-11 pl-10 pr-11 rounded-xl border border-slate-200/90 text-sm font-semibold text-slate-800 placeholder:text-slate-400 bg-slate-50/50 hover:bg-white focus:bg-white focus:border-indigo-600 focus:ring-4 focus:ring-indigo-500/10 outline-none transition-all duration-200">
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
                                <p class="text-xs text-rose-600 font-bold mt-1.5 flex items-center gap-1">
                                    <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                                    <span>{{ $message }}</span>
                                </p>
                            @enderror
                        </div>

                        <!-- New Password -->
                        <div>
                            <div class="flex items-center justify-between mb-2">
                                <label class="text-xs font-bold text-slate-700">
                                    <span>New Password</span>
                                    <span class="text-rose-500">*</span>
                                </label>
                                <span class="text-[11px] text-slate-400 font-medium">At least 6 characters</span>
                            </div>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/></svg>
                                </div>
                                <input type="password" 
                                       id="new_password"
                                       name="password" 
                                       required 
                                       placeholder="Enter new password" 
                                       class="w-full h-11 pl-10 pr-11 rounded-xl border border-slate-200/90 text-sm font-semibold text-slate-800 placeholder:text-slate-400 bg-slate-50/50 hover:bg-white focus:bg-white focus:border-indigo-600 focus:ring-4 focus:ring-indigo-500/10 outline-none transition-all duration-200">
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
                                <p class="text-xs text-rose-600 font-bold mt-1.5 flex items-center gap-1">
                                    <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                                    <span>{{ $message }}</span>
                                </p>
                            @enderror
                        </div>

                        <!-- Confirm New Password -->
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-2">
                                <span>Confirm New Password</span>
                                <span class="text-rose-500">*</span>
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                                </div>
                                <input type="password" 
                                       id="password_confirmation"
                                       name="password_confirmation" 
                                       required 
                                       placeholder="Re-type new password" 
                                       class="w-full h-11 pl-10 pr-11 rounded-xl border border-slate-200/90 text-sm font-semibold text-slate-800 placeholder:text-slate-400 bg-slate-50/50 hover:bg-white focus:bg-white focus:border-indigo-600 focus:ring-4 focus:ring-indigo-500/10 outline-none transition-all duration-200">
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
                        <button type="submit" class="h-11 px-6 rounded-xl bg-gradient-to-r from-slate-900 to-slate-800 hover:from-slate-800 hover:to-indigo-950 active:from-slate-950 active:to-slate-900 text-white font-extrabold text-xs sm:text-sm shadow-md shadow-slate-900/15 hover:shadow-lg transition-all duration-200 flex items-center gap-2 cursor-pointer active:scale-[0.98] group">
                            <svg class="w-4 h-4 text-slate-300 group-hover:scale-110 transition-transform" fill="none" viewBox="0 0 24 24" stroke-width="2.3" stroke="currentColor">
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
