@extends('layouts.app')

@section('title', 'Administrator Profile - ShopNext')

@section('content')
<div class="w-full pb-16">

    <!-- Unified Admin Navigation Hub -->
    @include('partials.admin-nav')

    <!-- Flash Notifications -->
    @if(session('success'))
        <div class="mb-6 p-4 rounded-2xl bg-emerald-50 border border-emerald-200/90 text-emerald-900 text-xs sm:text-sm font-semibold flex items-center justify-between gap-3 shadow-xs">
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-xl bg-emerald-600 text-white flex items-center justify-center shrink-0 shadow-sm shadow-emerald-600/30">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                    </svg>
                </div>
                <span>{{ session('success') }}</span>
            </div>
            <button type="button" onclick="this.parentElement.remove()" class="text-emerald-700 hover:text-emerald-900 p-1 rounded-lg hover:bg-emerald-100/60 transition cursor-pointer">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
    @endif

    @if(session('password_success'))
        <div class="mb-6 p-4 rounded-2xl bg-emerald-50 border border-emerald-200/90 text-emerald-900 text-xs sm:text-sm font-semibold flex items-center justify-between gap-3 shadow-xs">
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-xl bg-emerald-600 text-white flex items-center justify-center shrink-0 shadow-sm shadow-emerald-600/30">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <span>{{ session('password_success') }}</span>
            </div>
            <button type="button" onclick="this.parentElement.remove()" class="text-emerald-700 hover:text-emerald-900 p-1 rounded-lg hover:bg-emerald-100/60 transition cursor-pointer">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
    @endif

    @if(isset($errors) && $errors->any())
        <div class="mb-6 p-5 rounded-2xl bg-rose-50 border border-rose-200 text-rose-900 text-xs font-semibold shadow-xs">
            <div class="font-extrabold flex items-center gap-2 text-rose-800 mb-2">
                <svg class="w-4 h-4 text-rose-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
                </svg>
                <span>Please fix the following errors:</span>
            </div>
            <ul class="list-disc list-inside space-y-1 text-rose-700 ml-5 font-medium">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Admin Overview Card -->
    <div class="rounded-3xl bg-gradient-to-r from-slate-900 via-slate-800 to-indigo-950 text-white p-6 sm:p-8 shadow-xl border border-slate-800/90 mb-8 relative overflow-hidden">
        <div class="absolute -right-20 -top-20 w-80 h-80 bg-indigo-500/15 rounded-full blur-3xl pointer-events-none"></div>

        <div class="relative z-10 flex flex-col lg:flex-row lg:items-center justify-between gap-6">
            
            <!-- Left: Avatar & Details -->
            <div class="flex items-start sm:items-center gap-5">
                <div class="relative shrink-0">
                    <div class="w-16 h-16 sm:w-20 sm:h-20 rounded-2xl bg-gradient-to-tr from-indigo-600 via-indigo-700 to-purple-600 text-white font-black text-xl sm:text-2xl flex items-center justify-center shadow-lg shadow-indigo-600/30 border-2 border-white/20">
                        {{ strtoupper(substr($admin->name, 0, 2)) }}
                    </div>
                    <span class="absolute -bottom-1 -right-1 flex h-4 w-4">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-4 w-4 bg-emerald-500 border-2 border-slate-900"></span>
                    </span>
                </div>

                <div>
                    <div class="flex flex-wrap items-center gap-2 mb-1.5">
                        <span class="px-2.5 py-0.5 rounded-lg text-[10px] font-black uppercase tracking-wider bg-rose-500/20 text-rose-300 border border-rose-500/30">
                            Super Administrator
                        </span>
                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-lg text-[10px] font-black uppercase tracking-wider bg-emerald-500/20 text-emerald-300 border border-emerald-500/30">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                            <span>Full Access</span>
                        </span>
                    </div>

                    <h1 class="text-2xl sm:text-3xl font-black text-white font-display tracking-tight">
                        {{ $admin->name }}
                    </h1>
                    
                    <div class="text-xs sm:text-sm text-slate-300 mt-1 font-medium flex flex-wrap items-center gap-x-3 gap-y-1">
                        <span class="font-mono text-indigo-200">{{ $admin->email }}</span>
                        @if($admin->phone)
                            <span class="text-slate-600 hidden sm:inline">&bull;</span>
                            <span class="text-slate-300">{{ $admin->phone }}</span>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Right: Platform Stats -->
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5 pt-4 lg:pt-0 border-t lg:border-t-0 border-slate-700/60">
                <div class="p-3 rounded-2xl bg-white/5 backdrop-blur-md border border-white/10 text-center">
                    <span class="text-[9px] font-bold uppercase tracking-wider text-slate-400 block mb-0.5">Sellers</span>
                    <span class="text-lg sm:text-xl font-black text-white font-mono">{{ $totalSellers }}</span>
                    @if($pendingSellers > 0)
                        <span class="text-[9px] font-bold text-amber-400 block mt-0.5">{{ $pendingSellers }} Pending</span>
                    @else
                        <span class="text-[9px] font-bold text-emerald-400 block mt-0.5">All Active</span>
                    @endif
                </div>

                <div class="p-3 rounded-2xl bg-white/5 backdrop-blur-md border border-white/10 text-center">
                    <span class="text-[9px] font-bold uppercase tracking-wider text-slate-400 block mb-0.5">Customers</span>
                    <span class="text-lg sm:text-xl font-black text-white font-mono">{{ $totalCustomers }}</span>
                    <span class="text-[9px] font-bold text-slate-400 block mt-0.5">Total Users</span>
                </div>

                <div class="p-3 rounded-2xl bg-white/5 backdrop-blur-md border border-white/10 text-center">
                    <span class="text-[9px] font-bold uppercase tracking-wider text-slate-400 block mb-0.5">Products</span>
                    <span class="text-lg sm:text-xl font-black text-white font-mono">{{ $totalProducts }}</span>
                    <span class="text-[9px] font-bold text-indigo-300 block mt-0.5">Catalog</span>
                </div>

                <div class="p-3 rounded-2xl bg-white/5 backdrop-blur-md border border-white/10 text-center">
                    <span class="text-[9px] font-bold uppercase tracking-wider text-slate-400 block mb-0.5">Orders</span>
                    <span class="text-lg sm:text-xl font-black text-white font-mono">{{ $totalOrders }}</span>
                    <span class="text-[9px] font-bold text-emerald-400 block mt-0.5">Placed</span>
                </div>
            </div>

        </div>
    </div>

    <!-- Balanced 2-Column Grid (Personal Info + Password) -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 lg:gap-8 items-stretch mb-8">
        
        <!-- Left Column: Personal Information -->
        <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/90 shadow-2xs flex flex-col justify-between">
            <div>
                <!-- Card Header -->
                <div class="flex items-center gap-3 pb-5 border-b border-slate-100 mb-6">
                    <div class="w-10 h-10 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-lg font-black text-slate-900 font-display">Profile Information</h2>
                        <p class="text-xs text-slate-500 font-medium">Update your administrator name and contact phone number</p>
                    </div>
                </div>

                <!-- Form -->
                <form id="profile-form" action="{{ route('admin.profile.update') }}" method="POST" class="space-y-5">
                    @csrf

                    <!-- Full Name -->
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-2">
                            <span>Full Name</span>
                            <span class="text-rose-500">*</span>
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                </svg>
                            </div>
                            <input 
                                type="text" 
                                name="name" 
                                value="{{ old('name', $admin->name) }}" 
                                required
                                placeholder="Your full name"
                                class="w-full h-11 pl-10 pr-4 rounded-xl border border-slate-200/90 text-sm font-semibold text-slate-800 placeholder:text-slate-400 bg-slate-50/50 hover:bg-white focus:bg-white focus:border-indigo-600 focus:ring-4 focus:ring-indigo-500/10 outline-none transition"
                            >
                        </div>
                    </div>

                    <!-- Phone Number -->
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-2">
                            <span>Phone Number</span>
                            <span class="text-rose-500">*</span>
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                </svg>
                            </div>
                            <input 
                                type="text" 
                                name="phone" 
                                value="{{ old('phone', $admin->phone) }}" 
                                required
                                placeholder="e.g. 01799001122"
                                class="w-full h-11 pl-10 pr-4 rounded-xl border border-slate-200/90 text-sm font-semibold text-slate-800 placeholder:text-slate-400 bg-slate-50/50 hover:bg-white focus:bg-white focus:border-indigo-600 focus:ring-4 focus:ring-indigo-500/10 outline-none transition"
                            >
                        </div>
                    </div>

                    <!-- Email Address (Read-only) -->
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <label class="text-xs font-bold text-slate-700">Email Address</label>
                            <span class="text-[10px] font-bold text-slate-400 bg-slate-100 px-2 py-0.5 rounded-md">Fixed Account Email</span>
                        </div>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207" />
                                </svg>
                            </div>
                            <input 
                                type="email" 
                                value="{{ $admin->email }}" 
                                disabled
                                class="w-full h-11 pl-10 pr-4 rounded-xl border border-slate-200/80 text-sm font-semibold text-slate-500 bg-slate-50/80 cursor-not-allowed select-all"
                            >
                        </div>
                    </div>

                </form>
            </div>

            <!-- Action Button -->
            <div class="pt-6 mt-6 border-t border-slate-100 flex items-center justify-end">
                <button 
                    type="submit" 
                    form="profile-form"
                    class="h-11 px-7 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-bold text-xs shadow-sm shadow-indigo-600/25 transition-all duration-200 cursor-pointer active:scale-[0.98] flex items-center gap-2"
                >
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                    </svg>
                    <span>Save Changes</span>
                </button>
            </div>
        </div>

        <!-- Right Column: Change Password -->
        <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/90 shadow-2xs flex flex-col justify-between">
            <div>
                <!-- Card Header -->
                <div class="flex items-center gap-3 pb-5 border-b border-slate-100 mb-6">
                    <div class="w-10 h-10 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z" />
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-lg font-black text-slate-900 font-display">Change Password</h2>
                        <p class="text-xs text-slate-500 font-medium">Ensure your account is protected with a secure password</p>
                    </div>
                </div>

                <!-- Form -->
                <form id="password-form" action="{{ route('admin.password.update') }}" method="POST" class="space-y-5">
                    @csrf

                    <!-- Current Password -->
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-2">
                            <span>Current Password</span>
                            <span class="text-rose-500">*</span>
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                </svg>
                            </div>
                            <input 
                                type="password" 
                                name="current_password" 
                                required 
                                placeholder="Enter your current password"
                                class="w-full h-11 pl-10 pr-4 rounded-xl border border-slate-200/90 text-sm font-semibold text-slate-800 placeholder:text-slate-400 bg-slate-50/50 hover:bg-white focus:bg-white focus:border-indigo-600 focus:ring-4 focus:ring-indigo-500/10 outline-none transition"
                            >
                        </div>
                    </div>

                    <!-- New Password -->
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <label class="text-xs font-bold text-slate-700">
                                <span>New Password</span>
                                <span class="text-rose-500">*</span>
                            </label>
                            <span class="text-[11px] text-slate-400 font-medium">Min. 6 characters</span>
                        </div>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z" />
                                </svg>
                            </div>
                            <input 
                                type="password" 
                                name="password" 
                                required 
                                placeholder="Enter a strong new password"
                                class="w-full h-11 pl-10 pr-4 rounded-xl border border-slate-200/90 text-sm font-semibold text-slate-800 placeholder:text-slate-400 bg-slate-50/50 hover:bg-white focus:bg-white focus:border-indigo-600 focus:ring-4 focus:ring-indigo-500/10 outline-none transition"
                            >
                        </div>
                    </div>

                    <!-- Confirm New Password -->
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-2">
                            <span>Confirm New Password</span>
                            <span class="text-rose-500">*</span>
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <input 
                                type="password" 
                                name="password_confirmation" 
                                required 
                                placeholder="Repeat your new password"
                                class="w-full h-11 pl-10 pr-4 rounded-xl border border-slate-200/90 text-sm font-semibold text-slate-800 placeholder:text-slate-400 bg-slate-50/50 hover:bg-white focus:bg-white focus:border-indigo-600 focus:ring-4 focus:ring-indigo-500/10 outline-none transition"
                            >
                        </div>
                    </div>

                </form>
            </div>

            <!-- Action Button -->
            <div class="pt-6 mt-6 border-t border-slate-100 flex items-center justify-end">
                <button 
                    type="submit" 
                    form="password-form"
                    class="h-11 px-7 rounded-xl bg-slate-900 hover:bg-slate-800 text-white font-bold text-xs shadow-sm transition-all duration-200 cursor-pointer active:scale-[0.98] flex items-center gap-2"
                >
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z" />
                    </svg>
                    <span>Update Password</span>
                </button>
            </div>
        </div>

    </div>

    <!-- Quick Operations Hub -->
    <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/90 shadow-2xs">
        <div class="flex items-center justify-between pb-4 border-b border-slate-100 mb-5">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-2xl bg-slate-100 text-slate-700 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 13.5l10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75z" />
                    </svg>
                </div>
                <div>
                    <h3 class="text-base font-black text-slate-900 font-display">Administrative Shortcuts</h3>
                    <p class="text-xs text-slate-500 font-medium">Quick access to essential management modules</p>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            
            <a href="{{ route('admin.sellers') }}" class="group p-4 rounded-2xl bg-slate-50/70 hover:bg-white border border-slate-200/80 hover:border-indigo-300 hover:shadow-md transition-all block">
                <div class="flex items-center justify-between mb-2">
                    <div class="w-8 h-8 rounded-xl bg-indigo-100 text-indigo-700 flex items-center justify-center group-hover:scale-110 transition-transform">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                    </div>
                    @if($pendingSellers > 0)
                        <span class="px-2 py-0.5 rounded-full text-[9px] font-black bg-amber-100 text-amber-800 border border-amber-200 animate-pulse">
                            {{ $pendingSellers }} Pending
                        </span>
                    @else
                        <span class="px-2 py-0.5 rounded-full text-[9px] font-bold bg-slate-100 text-slate-600">
                            {{ $totalSellers }} Active
                        </span>
                    @endif
                </div>
                <div class="text-xs font-black text-slate-900 group-hover:text-indigo-600 transition">Merchants &amp; Sellers</div>
                <div class="text-[11px] text-slate-500 mt-1">Review onboarding &amp; manage seller accounts</div>
            </a>

            <a href="{{ route('admin.settings') }}" class="group p-4 rounded-2xl bg-slate-50/70 hover:bg-white border border-slate-200/80 hover:border-rose-300 hover:shadow-md transition-all block">
                <div class="flex items-center justify-between mb-2">
                    <div class="w-8 h-8 rounded-xl bg-rose-100 text-rose-700 flex items-center justify-center group-hover:scale-110 transition-transform">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    </div>
                    <span class="px-2 py-0.5 rounded-full text-[9px] font-bold bg-slate-100 text-slate-600">
                        Live Database
                    </span>
                </div>
                <div class="text-xs font-black text-slate-900 group-hover:text-rose-600 transition">Platform Settings</div>
                <div class="text-[11px] text-slate-500 mt-1">Marketplace branding, delivery fees &amp; policy rules</div>
            </a>

            <a href="{{ route('admin.commissions') }}" class="group p-4 rounded-2xl bg-slate-50/70 hover:bg-white border border-slate-200/80 hover:border-emerald-300 hover:shadow-md transition-all block">
                <div class="flex items-center justify-between mb-2">
                    <div class="w-8 h-8 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center group-hover:scale-110 transition-transform">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <span class="px-2 py-0.5 rounded-full text-[9px] font-bold bg-emerald-100 text-emerald-800">
                        Commission Fees
                    </span>
                </div>
                <div class="text-xs font-black text-slate-900 group-hover:text-emerald-600 transition">Commission Ledger</div>
                <div class="text-[11px] text-slate-500 mt-1">Platform revenue &amp; seller fee distribution</div>
            </a>

        </div>
    </div>

</div>
@endsection
