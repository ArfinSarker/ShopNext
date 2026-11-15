@extends('layouts.app')

@section('title', 'Administrator Profile & Platform Security - ShopNext')

@section('content')
<div class="w-full max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-8">

    <!-- Top Navigation Hub (Admin Control Hub) -->
    <div class="flex flex-wrap items-center gap-1.5 sm:gap-2 mb-6 sm:mb-8 bg-white/80 backdrop-blur-md p-2 rounded-2xl border border-slate-200/80 shadow-2xs">
        <a href="{{ route('admin.dashboard') }}" class="h-10 px-4 rounded-xl text-xs font-bold text-slate-600 hover:text-rose-600 hover:bg-rose-50/50 transition-all duration-200 flex items-center gap-2 group">
            <svg class="w-4 h-4 text-slate-400 group-hover:text-rose-600 transition-colors" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 6a7.5 7.5 0 107.5 7.5h-7.5V6z" />
                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 10.5H21A7.5 7.5 0 0013.5 3v7.5z" />
            </svg>
            <span>Overview</span>
        </a>

        <a href="{{ route('admin.sellers') }}" class="h-10 px-4 rounded-xl text-xs font-bold text-slate-600 hover:text-rose-600 hover:bg-rose-50/50 transition-all duration-200 flex items-center gap-2 group">
            <svg class="w-4 h-4 text-slate-400 group-hover:text-rose-600 transition-colors" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 21v-7.5a.75.75 0 01.75-.75h3a.75.75 0 01.75.75V21m-4.5 0H2.36m11.14 0H18m0 0h3.64m-1.39 0V9.349m-16.5 11.651V9.35m0 0a3.001 3.001 0 003.75-.614A2.993 2.993 0 009 9.35c.75 0 1.453-.277 2-.741a2.993 2.993 0 002 .741 2.993 2.993 0 002-.741 3.001 3.001 0 003.75.614z" />
            </svg>
            <span>Sellers &amp; Approvals</span>
        </a>

        <a href="{{ route('admin.orders') }}" class="h-10 px-4 rounded-xl text-xs font-bold text-slate-600 hover:text-rose-600 hover:bg-rose-50/50 transition-all duration-200 flex items-center gap-2 group">
            <svg class="w-4 h-4 text-slate-400 group-hover:text-rose-600 transition-colors" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z" />
            </svg>
            <span>Platform Orders</span>
        </a>

        <a href="{{ route('admin.commissions') }}" class="h-10 px-4 rounded-xl text-xs font-bold text-slate-600 hover:text-rose-600 hover:bg-rose-50/50 transition-all duration-200 flex items-center gap-2 group">
            <svg class="w-4 h-4 text-slate-400 group-hover:text-rose-600 transition-colors" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m0 0v-.375c0-.621-.504-1.125-1.125-1.125H3.75M20.25 6v9m0 0H2.25m18 0v3.75c0 .621-.504 1.125-1.125 1.125H3.75A1.125 1.125 0 012.625 18.75V15" />
            </svg>
            <span>Commissions</span>
        </a>

        <a href="{{ route('admin.settings') }}" class="h-10 px-4 rounded-xl text-xs font-bold text-slate-600 hover:text-rose-600 hover:bg-rose-50/50 transition-all duration-200 flex items-center gap-2 group">
            <svg class="w-4 h-4 text-slate-400 group-hover:text-rose-600 transition-colors" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9.594 3.94c.09-.542.56-.94 1.11-.94h2.593c.55 0 1.02.398 1.11.94l.213 1.281c.063.374.313.686.645.87.074.04.147.083.22.127.324.196.72.257 1.075.124l1.217-.456a1.125 1.125 0 011.37.49l1.296 2.247a1.125 1.125 0 01-.26 1.431l-1.003.827c-.293.24-.438.613-.431.992a6.759 6.759 0 010 .255c-.007.378.138.75.43.99l1.005.828c.424.35.534.954.26 1.43l-1.298 2.247a1.125 1.125 0 01-1.369.491l-1.217-.456c-.355-.133-.75-.072-1.076.124a6.57 6.57 0 01-.22.128c-.331.183-.581.495-.644.869l-.213 1.28c-.09.543-.56.941-1.11.941h-2.594c-.55 0-1.02-.398-1.11-.94l-.213-1.281c-.062-.374-.312-.686-.644-.87a6.52 6.52 0 01-.22-.127c-.325-.196-.72-.257-1.076-.124l-1.217.456a1.125 1.125 0 01-1.369-.49l-1.297-2.247a1.125 1.125 0 01.26-1.431l1.004-.827c.292-.24.437-.613.43-.992a6.932 6.932 0 010-.255c.007-.378-.138-.75-.43-.99l-1.004-.828a1.125 1.125 0 01-.26-1.43l1.297-2.247a1.125 1.125 0 011.37-.491l1.216.456c.356.133.751.072 1.076-.124.072-.044.146-.087.22-.128.332-.183.582-.495.644-.869l.214-1.281z" />
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
            </svg>
            <span>Platform Settings</span>
        </a>

        <a href="{{ route('admin.profile') }}" class="h-10 px-4 rounded-xl text-xs font-extrabold bg-rose-50 text-rose-700 border-2 border-rose-400 shadow-xs flex items-center gap-2">
            <svg class="w-4 h-4 text-rose-600" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
            </svg>
            <span>Admin Profile &amp; Security</span>
        </a>
    </div>

    <!-- Alert Notifications -->
    @if(session('success'))
        <div class="mb-6 p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-900 text-xs sm:text-sm font-semibold flex items-center gap-3 shadow-2xs">
            <div class="w-7 h-7 rounded-lg bg-emerald-600 text-white flex items-center justify-center shrink-0">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                </svg>
            </div>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if(session('password_success'))
        <div class="mb-6 p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-900 text-xs sm:text-sm font-semibold flex items-center gap-3 shadow-2xs">
            <div class="w-7 h-7 rounded-lg bg-rose-600 text-white flex items-center justify-center shrink-0">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
            <span>{{ session('password_success') }}</span>
        </div>
    @endif

    @if($errors->any())
        <div class="mb-6 p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-900 text-xs font-semibold shadow-2xs">
            <div class="font-extrabold flex items-center gap-2 text-rose-800 mb-1">
                <svg class="w-4 h-4 text-rose-600" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
                </svg>
                <span>Please correct the errors below:</span>
            </div>
            <ul class="list-disc list-inside space-y-0.5 text-rose-700 ml-5">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Admin Identity Header Card (Dark Rose/Slate gradient) -->
    <div class="rounded-3xl bg-gradient-to-r from-slate-900 via-slate-800 to-rose-950 text-white p-6 sm:p-8 shadow-sm border border-slate-800 mb-8 relative overflow-hidden">
        <div class="absolute -right-16 -top-16 w-64 h-64 bg-rose-500/10 rounded-full blur-3xl pointer-events-none"></div>

        <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div class="flex items-start sm:items-center gap-4">
                <div class="w-16 h-16 sm:w-20 sm:h-20 rounded-2xl bg-rose-600 text-white font-black text-xl sm:text-2xl flex items-center justify-center shrink-0 shadow-lg shadow-rose-600/30 border-2 border-rose-400">
                    AD
                </div>
                <div>
                    <div class="flex flex-wrap items-center gap-2 mb-1.5">
                        <span class="px-2.5 py-0.5 rounded-lg text-[10px] font-black uppercase tracking-wider bg-rose-500/20 text-rose-300 border border-rose-500/30">
                            Super Administrator
                        </span>
                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-lg text-[10px] font-black uppercase tracking-wider bg-emerald-500/20 text-emerald-300 border border-emerald-500/30">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                            <span>Platform Root Access</span>
                        </span>
                    </div>

                    <h1 class="text-2xl sm:text-3xl font-black text-white font-display tracking-tight">
                        {{ $admin->name }}
                    </h1>
                    <p class="text-xs sm:text-sm text-slate-300 mt-1 font-medium flex items-center gap-2">
                        <span>Role: <strong class="text-white">Main Platform Admin</strong></span>
                        <span>&bull;</span>
                        <span class="font-mono text-rose-300">{{ $admin->email }}</span>
                    </p>
                </div>
            </div>

            <!-- Platform Quick Stats -->
            <div class="grid grid-cols-4 gap-2.5 pt-4 md:pt-0 border-t md:border-t-0 border-slate-700/60 text-center">
                <div class="px-3 py-2 rounded-2xl bg-white/5 border border-white/10">
                    <span class="text-[9px] font-bold uppercase tracking-wider text-slate-400 block">Sellers</span>
                    <span class="text-base sm:text-lg font-black text-white font-mono">{{ $totalSellers }}</span>
                </div>
                <div class="px-3 py-2 rounded-2xl bg-white/5 border border-white/10">
                    <span class="text-[9px] font-bold uppercase tracking-wider text-slate-400 block">Customers</span>
                    <span class="text-base sm:text-lg font-black text-white font-mono">{{ $totalCustomers }}</span>
                </div>
                <div class="px-3 py-2 rounded-2xl bg-white/5 border border-white/10">
                    <span class="text-[9px] font-bold uppercase tracking-wider text-slate-400 block">Products</span>
                    <span class="text-base sm:text-lg font-black text-white font-mono">{{ $totalProducts }}</span>
                </div>
                <div class="px-3 py-2 rounded-2xl bg-white/5 border border-white/10">
                    <span class="text-[9px] font-bold uppercase tracking-wider text-slate-400 block">Orders</span>
                    <span class="text-base sm:text-lg font-black text-white font-mono">{{ $totalOrders }}</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 sm:gap-8 items-start">
        
        <!-- Left Column: Administrator Account Information (2 Cols) -->
        <div class="lg:col-span-2 space-y-6">
            
            <!-- Account Info Form -->
            <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/90 shadow-2xs">
                <div class="flex items-center gap-3 pb-4 border-b border-slate-100 mb-6">
                    <div class="w-8 h-8 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-base font-black text-slate-900 font-display">Administrator Identity &amp; Contact</h2>
                        <p class="text-xs text-slate-500 font-medium">Manage your administrator identity and primary contact phone</p>
                    </div>
                </div>

                <form action="{{ route('admin.profile.update') }}" method="POST">
                    @csrf

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1.5">Administrator Name *</label>
                            <input 
                                type="text" 
                                name="name" 
                                value="{{ old('name', $admin->name) }}" 
                                required
                                class="w-full h-11 px-4 rounded-xl border border-slate-200 focus:border-rose-600 focus:ring-4 focus:ring-rose-500/10 text-sm font-semibold outline-none transition"
                            >
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1.5">Administrator Phone *</label>
                            <input 
                                type="text" 
                                name="phone" 
                                value="{{ old('phone', $admin->phone) }}" 
                                required
                                class="w-full h-11 px-4 rounded-xl border border-slate-200 focus:border-rose-600 focus:ring-4 focus:ring-rose-500/10 text-sm font-semibold outline-none transition"
                            >
                        </div>

                        <div class="sm:col-span-2">
                            <label class="block text-xs font-bold text-slate-700 mb-1.5">Master Login Email</label>
                            <div class="relative">
                                <input 
                                    type="email" 
                                    value="{{ $admin->email }}" 
                                    disabled 
                                    class="w-full h-11 px-4 rounded-xl border border-slate-200 bg-slate-50 text-slate-500 text-sm font-semibold cursor-not-allowed"
                                >
                                <span class="absolute right-3.5 top-3 text-[10px] font-bold text-rose-700 bg-rose-50 px-2 py-0.5 rounded border border-rose-200">
                                    Root Admin
                                </span>
                            </div>
                            <p class="text-[11px] text-slate-400 mt-1">Master Administrator email is strictly bound to environment platform configurations.</p>
                        </div>
                    </div>

                    <div class="mt-8 pt-5 border-t border-slate-100 flex items-center justify-end">
                        <button 
                            type="submit" 
                            class="h-11 px-8 rounded-xl bg-gradient-to-r from-rose-600 to-indigo-600 hover:from-rose-500 hover:to-indigo-500 text-white font-black text-xs shadow-md shadow-rose-600/25 transition-all duration-200 cursor-pointer active:scale-[0.98] flex items-center gap-2"
                        >
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                            </svg>
                            <span>Save Admin Details</span>
                        </button>
                    </div>
                </form>
            </div>

            <!-- Quick Platform Management Hub -->
            <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/90 shadow-2xs">
                <h3 class="text-sm font-black text-slate-900 font-display mb-4 flex items-center gap-2">
                    <svg class="w-4 h-4 text-rose-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                    <span>Administrative Shortcut Operations</span>
                </h3>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <a href="{{ route('admin.sellers') }}" class="p-4 rounded-2xl bg-slate-50 hover:bg-rose-50 border border-slate-200/80 hover:border-rose-200 transition group block">
                        <div class="text-xs font-black text-slate-900 group-hover:text-rose-600 transition">Seller Approvals</div>
                        <div class="text-[11px] text-slate-500 mt-0.5">{{ $pendingSellers }} Pending Request(s)</div>
                    </a>
                    <a href="{{ route('admin.settings') }}" class="p-4 rounded-2xl bg-slate-50 hover:bg-rose-50 border border-slate-200/80 hover:border-rose-200 transition group block">
                        <div class="text-xs font-black text-slate-900 group-hover:text-rose-600 transition">Platform Settings</div>
                        <div class="text-[11px] text-slate-500 mt-0.5">Fees, SSL &amp; Rules</div>
                    </a>
                    <a href="{{ route('admin.commissions') }}" class="p-4 rounded-2xl bg-slate-50 hover:bg-rose-50 border border-slate-200/80 hover:border-rose-200 transition group block">
                        <div class="text-xs font-black text-slate-900 group-hover:text-rose-600 transition">Commission Ledger</div>
                        <div class="text-[11px] text-slate-500 mt-0.5">Settle 5% platform fees</div>
                    </a>
                </div>
            </div>

        </div>

        <!-- Right Column: Administrator Master Password & Security (1 Col) -->
        <div class="lg:col-span-1 space-y-6">
            
            <div class="bg-white rounded-3xl p-6 border border-slate-200/90 shadow-2xs">
                <div class="flex items-center gap-3 pb-4 border-b border-slate-100 mb-5">
                    <div class="w-8 h-8 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-base font-black text-slate-900 font-display">Master Security</h3>
                        <p class="text-[11px] text-slate-500 font-medium">Update Administrator Password</p>
                    </div>
                </div>

                <form action="{{ route('admin.password.update') }}" method="POST" class="space-y-4">
                    @csrf

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Current Password *</label>
                        <input 
                            type="password" 
                            name="current_password" 
                            required 
                            placeholder="Enter current password"
                            class="w-full h-10 px-3.5 rounded-xl border border-slate-200 focus:border-rose-600 focus:ring-4 focus:ring-rose-500/10 text-xs font-semibold outline-none transition"
                        >
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">New Master Password *</label>
                        <input 
                            type="password" 
                            name="password" 
                            required 
                            placeholder="Min. 6 characters"
                            class="w-full h-10 px-3.5 rounded-xl border border-slate-200 focus:border-rose-600 focus:ring-4 focus:ring-rose-500/10 text-xs font-semibold outline-none transition"
                        >
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Confirm New Password *</label>
                        <input 
                            type="password" 
                            name="password_confirmation" 
                            required 
                            placeholder="Repeat new password"
                            class="w-full h-10 px-3.5 rounded-xl border border-slate-200 focus:border-rose-600 focus:ring-4 focus:ring-rose-500/10 text-xs font-semibold outline-none transition"
                        >
                    </div>

                    <button 
                        type="submit" 
                        class="w-full h-10 mt-2 rounded-xl bg-slate-900 hover:bg-slate-800 text-white font-bold text-xs shadow-sm transition active:scale-[0.98] cursor-pointer flex items-center justify-center gap-2"
                    >
                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z" />
                        </svg>
                        <span>Change Master Password</span>
                    </button>
                </form>
            </div>

            <!-- Platform Authority Notice -->
            <div class="bg-rose-50/70 rounded-3xl p-5 border border-rose-100 text-xs text-rose-950 shadow-2xs">
                <div class="font-extrabold flex items-center gap-2 mb-1.5 text-rose-900">
                    <svg class="w-4 h-4 text-rose-600" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z"/></svg>
                    <span>Main Admin Authority</span>
                </div>
                <p class="text-[11px] text-rose-800 leading-relaxed font-medium">
                    This account holds top-level authority over marketplace merchants, global product approvals, order lifecycles, and database parameters.
                </p>
            </div>

        </div>
    </div>
</div>
@endsection
