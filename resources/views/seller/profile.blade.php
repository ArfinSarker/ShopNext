@extends('layouts.app')

@section('title', 'Merchant Profile & Store Settings - ' . ($seller->store_name ?? 'ShopNext'))

@section('content')
<div class="w-full max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-8">

    <!-- Top Navigation Hub (Seller Business Management) -->
    <div class="flex flex-wrap items-center gap-1.5 sm:gap-2 mb-6 sm:mb-8 bg-white/80 backdrop-blur-md p-2 rounded-2xl border border-slate-200/80 shadow-2xs">
        <a href="{{ route('seller.dashboard') }}" class="h-10 px-4 rounded-xl text-xs font-bold text-slate-600 hover:text-purple-600 hover:bg-purple-50/50 transition-all duration-200 flex items-center gap-2 group">
            <svg class="w-4 h-4 text-slate-400 group-hover:text-purple-600 transition-colors" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25a2.25 2.25 0 0113.5 18v-2.25z" />
            </svg>
            <span>Overview</span>
        </a>

        <a href="{{ route('seller.orders') }}" class="h-10 px-4 rounded-xl text-xs font-bold text-slate-600 hover:text-purple-600 hover:bg-purple-50/50 transition-all duration-200 flex items-center gap-2 group">
            <svg class="w-4 h-4 text-slate-400 group-hover:text-purple-600 transition-colors" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z" />
            </svg>
            <span>Store Orders</span>
        </a>

        <a href="{{ route('products.index') }}" class="h-10 px-4 rounded-xl text-xs font-bold text-slate-600 hover:text-purple-600 hover:bg-purple-50/50 transition-all duration-200 flex items-center gap-2 group">
            <svg class="w-4 h-4 text-slate-400 group-hover:text-purple-600 transition-colors" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M21 7.5l-9-5.25L3 7.5m18 0l-9 5.25m9-5.25v9l-9 5.25M3 7.5l9 5.25M3 7.5v9l9 5.25m0-9v9" />
            </svg>
            <span>Products &amp; Inventory</span>
        </a>

        <a href="{{ route('seller.commissions') }}" class="h-10 px-4 rounded-xl text-xs font-bold text-slate-600 hover:text-purple-600 hover:bg-purple-50/50 transition-all duration-200 flex items-center gap-2 group">
            <svg class="w-4 h-4 text-slate-400 group-hover:text-purple-600 transition-colors" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m0 0v-.375c0-.621-.504-1.125-1.125-1.125H3.75M20.25 6v9m0 0H2.25m18 0v3.75c0 .621-.504 1.125-1.125 1.125H3.75A1.125 1.125 0 012.625 18.75V15" />
            </svg>
            <span>Commission Ledger</span>
        </a>

        <a href="{{ route('seller.profile') }}" class="h-10 px-4 rounded-xl text-xs font-extrabold bg-purple-50 text-purple-700 border-2 border-purple-400 shadow-xs flex items-center gap-2">
            <svg class="w-4 h-4 text-purple-600" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 21v-7.5a.75.75 0 01.75-.75h3a.75.75 0 01.75.75V21m-4.5 0H2.36m11.14 0H18m0 0h3.64m-1.39 0V9.349m-16.5 11.651V9.35m0 0a3.001 3.001 0 003.75-.614A2.993 2.993 0 009 9.35c.75 0 1.453-.277 2-.741a2.993 2.993 0 002 .741 2.993 2.993 0 002-.741 3.001 3.001 0 003.75.614z" />
            </svg>
            <span>Store Profile &amp; Settings</span>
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
        <div class="mb-6 p-4 rounded-2xl bg-purple-50 border border-purple-200 text-purple-900 text-xs sm:text-sm font-semibold flex items-center gap-3 shadow-2xs">
            <div class="w-7 h-7 rounded-lg bg-purple-600 text-white flex items-center justify-center shrink-0">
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

    <!-- Seller Identity & Store Header Card (Dark Purple/Slate gradient) -->
    <div class="rounded-3xl bg-gradient-to-r from-slate-900 via-slate-800 to-purple-950 text-white p-6 sm:p-8 shadow-sm border border-slate-800 mb-8 relative overflow-hidden">
        <div class="absolute -right-16 -top-16 w-64 h-64 bg-purple-500/10 rounded-full blur-3xl pointer-events-none"></div>

        <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div class="flex items-start sm:items-center gap-4">
                <div class="w-16 h-16 sm:w-20 sm:h-20 rounded-2xl bg-purple-600 text-white font-black text-xl sm:text-2xl flex items-center justify-center shrink-0 shadow-lg shadow-purple-600/30 border-2 border-purple-400">
                    {{ strtoupper(substr($seller->store_name ?? $seller->name, 0, 2)) }}
                </div>
                <div>
                    <div class="flex flex-wrap items-center gap-2 mb-1.5">
                        <span class="px-2.5 py-0.5 rounded-lg text-[10px] font-black uppercase tracking-wider bg-purple-500/20 text-purple-300 border border-purple-500/30">
                            Merchant Partner
                        </span>
                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-lg text-[10px] font-black uppercase tracking-wider bg-emerald-500/20 text-emerald-300 border border-emerald-500/30">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                            <span>{{ $seller->status === 'active' ? 'Verified & Active' : ucfirst($seller->status) }}</span>
                        </span>
                    </div>

                    <h1 class="text-2xl sm:text-3xl font-black text-white font-display tracking-tight">
                        {{ $seller->store_name ?? 'My Retail Store' }}
                    </h1>
                    <p class="text-xs sm:text-sm text-slate-300 mt-1 font-medium flex items-center gap-2">
                        <span>Owner: <strong class="text-white">{{ $seller->name }}</strong></span>
                        <span>&bull;</span>
                        <span class="font-mono text-purple-300">{{ $seller->email }}</span>
                    </p>
                </div>
            </div>

            <!-- Store Quick Stats -->
            <div class="grid grid-cols-3 gap-3 pt-4 md:pt-0 border-t md:border-t-0 border-slate-700/60 text-center">
                <div class="px-3 py-2 rounded-2xl bg-white/5 border border-white/10">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block">Products</span>
                    <span class="text-lg sm:text-xl font-black text-white font-mono">{{ $totalProducts }}</span>
                </div>
                <div class="px-3 py-2 rounded-2xl bg-white/5 border border-white/10">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block">Orders</span>
                    <span class="text-lg sm:text-xl font-black text-white font-mono">{{ $totalOrders }}</span>
                </div>
                <div class="px-3 py-2 rounded-2xl bg-white/5 border border-white/10">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block">Fee Rate</span>
                    <span class="text-lg sm:text-xl font-black text-purple-300 font-mono">{{ number_format($commissionRate, 1) }}%</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 sm:gap-8 items-start">
        
        <!-- Left Column: Store Profile & Merchant Details (2 Cols) -->
        <div class="lg:col-span-2 space-y-6">
            
            <form action="{{ route('seller.profile.update') }}" method="POST">
                @csrf

                <!-- 1. Store & Brand Profile -->
                <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/90 shadow-2xs mb-6">
                    <div class="flex items-center gap-3 pb-4 border-b border-slate-100 mb-6">
                        <div class="w-8 h-8 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 21v-7.5a.75.75 0 01.75-.75h3a.75.75 0 01.75.75V21m-4.5 0H2.36m11.14 0H18m0 0h3.64m-1.39 0V9.349m-16.5 11.651V9.35m0 0a3.001 3.001 0 003.75-.614A2.993 2.993 0 009 9.35c.75 0 1.453-.277 2-.741a2.993 2.993 0 002 .741 2.993 2.993 0 002-.741 3.001 3.001 0 003.75.614z" />
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-base font-black text-slate-900 font-display">Store &amp; Brand Profile</h2>
                            <p class="text-xs text-slate-500 font-medium">Public store identity displayed to customers on product pages and receipts</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div class="sm:col-span-2">
                            <label class="block text-xs font-bold text-slate-700 mb-1.5">Store / Brand Name *</label>
                            <input 
                                type="text" 
                                name="store_name" 
                                value="{{ old('store_name', $seller->store_name) }}" 
                                required 
                                placeholder="e.g. Apex Tech &amp; Gadgets"
                                class="w-full h-11 px-4 rounded-xl border border-slate-200 focus:border-purple-600 focus:ring-4 focus:ring-purple-500/10 text-sm font-semibold outline-none transition"
                            >
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1.5">Public Store Hotline / Phone</label>
                            <input 
                                type="text" 
                                name="store_phone" 
                                value="{{ old('store_phone', $seller->store_phone) }}" 
                                placeholder="e.g. 01811223344"
                                class="w-full h-11 px-4 rounded-xl border border-slate-200 focus:border-purple-600 focus:ring-4 focus:ring-purple-500/10 text-sm font-semibold outline-none transition"
                            >
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1.5">Platform Commission Rate</label>
                            <div class="w-full h-11 px-4 rounded-xl border border-slate-200 bg-slate-50 text-slate-600 text-xs font-bold flex items-center justify-between">
                                <span>{{ number_format($commissionRate, 2) }}% Standard Fee</span>
                                <span class="text-[10px] text-slate-400 uppercase">Fixed by Admin</span>
                            </div>
                        </div>

                        <div class="sm:col-span-2">
                            <label class="block text-xs font-bold text-slate-700 mb-1.5">Physical Shop / Showroom Address</label>
                            <input 
                                type="text" 
                                name="store_address" 
                                value="{{ old('store_address', $seller->store_address) }}" 
                                placeholder="e.g. Multiplan Center, Level 4, Elephant Road, Dhaka"
                                class="w-full h-11 px-4 rounded-xl border border-slate-200 focus:border-purple-600 focus:ring-4 focus:ring-purple-500/10 text-sm font-semibold outline-none transition"
                            >
                        </div>

                        <div class="sm:col-span-2">
                            <label class="block text-xs font-bold text-slate-700 mb-1.5">Store Tagline / Bio</label>
                            <textarea 
                                name="store_description" 
                                rows="3" 
                                placeholder="Describe what authentic products your physical store specializes in..."
                                class="w-full p-4 rounded-xl border border-slate-200 focus:border-purple-600 focus:ring-4 focus:ring-purple-500/10 text-xs sm:text-sm font-medium outline-none transition"
                            >{{ old('store_description', $seller->store_description) }}</textarea>
                        </div>
                    </div>
                </div>

                <!-- 2. Merchant Owner Personal Contact -->
                <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/90 shadow-2xs mb-6">
                    <div class="flex items-center gap-3 pb-4 border-b border-slate-100 mb-6">
                        <div class="w-8 h-8 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-base font-black text-slate-900 font-display">Merchant Owner Information</h2>
                            <p class="text-xs text-slate-500 font-medium">Personal contact for store verification, payouts, and platform notices</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1.5">Owner Full Name *</label>
                            <input 
                                type="text" 
                                name="name" 
                                value="{{ old('name', $seller->name) }}" 
                                required
                                class="w-full h-11 px-4 rounded-xl border border-slate-200 focus:border-purple-600 focus:ring-4 focus:ring-purple-500/10 text-sm font-semibold outline-none transition"
                            >
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1.5">Owner Direct Mobile *</label>
                            <input 
                                type="text" 
                                name="phone" 
                                value="{{ old('phone', $seller->phone) }}" 
                                required
                                class="w-full h-11 px-4 rounded-xl border border-slate-200 focus:border-purple-600 focus:ring-4 focus:ring-purple-500/10 text-sm font-semibold outline-none transition"
                            >
                        </div>

                        <div class="sm:col-span-2">
                            <label class="block text-xs font-bold text-slate-700 mb-1.5">Registered Login Email</label>
                            <div class="relative">
                                <input 
                                    type="email" 
                                    value="{{ $seller->email }}" 
                                    disabled 
                                    class="w-full h-11 px-4 rounded-xl border border-slate-200 bg-slate-50 text-slate-500 text-sm font-semibold cursor-not-allowed"
                                >
                                <span class="absolute right-3.5 top-3 text-[10px] font-bold text-slate-400 bg-white px-2 py-0.5 rounded border border-slate-200">
                                    Primary ID
                                </span>
                            </div>
                            <p class="text-[11px] text-slate-400 mt-1">To change your registered business email, please submit a request to the main platform administrator.</p>
                        </div>
                    </div>

                    <div class="mt-8 pt-5 border-t border-slate-100 flex items-center justify-end">
                        <button 
                            type="submit" 
                            class="h-11 px-8 rounded-xl bg-gradient-to-r from-purple-600 to-indigo-600 hover:from-purple-500 hover:to-indigo-500 text-white font-black text-xs shadow-md shadow-purple-600/25 transition-all duration-200 cursor-pointer active:scale-[0.98] flex items-center gap-2"
                        >
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                            </svg>
                            <span>Save Merchant Profile</span>
                        </button>
                    </div>
                </div>
            </form>

        </div>

        <!-- Right Column: Password & Account Security (1 Col) -->
        <div class="lg:col-span-1 space-y-6">
            
            <!-- Security & Password Card -->
            <div class="bg-white rounded-3xl p-6 border border-slate-200/90 shadow-2xs">
                <div class="flex items-center gap-3 pb-4 border-b border-slate-100 mb-5">
                    <div class="w-8 h-8 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-base font-black text-slate-900 font-display">Merchant Security</h3>
                        <p class="text-[11px] text-slate-500 font-medium">Update your login credentials</p>
                    </div>
                </div>

                <form action="{{ route('seller.password.update') }}" method="POST" class="space-y-4">
                    @csrf

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Current Password *</label>
                        <input 
                            type="password" 
                            name="current_password" 
                            required 
                            placeholder="Enter current password"
                            class="w-full h-10 px-3.5 rounded-xl border border-slate-200 focus:border-purple-600 focus:ring-4 focus:ring-purple-500/10 text-xs font-semibold outline-none transition"
                        >
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">New Password *</label>
                        <input 
                            type="password" 
                            name="password" 
                            required 
                            placeholder="Min. 6 characters"
                            class="w-full h-10 px-3.5 rounded-xl border border-slate-200 focus:border-purple-600 focus:ring-4 focus:ring-purple-500/10 text-xs font-semibold outline-none transition"
                        >
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Confirm New Password *</label>
                        <input 
                            type="password" 
                            name="password_confirmation" 
                            required 
                            placeholder="Repeat new password"
                            class="w-full h-10 px-3.5 rounded-xl border border-slate-200 focus:border-purple-600 focus:ring-4 focus:ring-purple-500/10 text-xs font-semibold outline-none transition"
                        >
                    </div>

                    <button 
                        type="submit" 
                        class="w-full h-10 mt-2 rounded-xl bg-slate-900 hover:bg-slate-800 text-white font-bold text-xs shadow-sm transition active:scale-[0.98] cursor-pointer flex items-center justify-center gap-2"
                    >
                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z" />
                        </svg>
                        <span>Change Password</span>
                    </button>
                </form>
            </div>

            <!-- Store Public Info Card -->
            <div class="bg-white rounded-3xl p-6 border border-slate-200/90 shadow-2xs">
                <h3 class="text-xs font-extrabold uppercase tracking-wider text-slate-400 mb-3 flex items-center gap-2">
                    <svg class="w-4 h-4 text-purple-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/></svg>
                    <span>Storefront Public Presence</span>
                </h3>
                <div class="space-y-3 text-xs text-slate-600">
                    <div>
                        <span class="text-slate-400 block text-[10px] uppercase font-bold">Public Store Slug:</span>
                        <code class="text-purple-700 font-mono font-bold">{{ $seller->store_slug ?? 'N/A' }}</code>
                    </div>
                    <div>
                        <span class="text-slate-400 block text-[10px] uppercase font-bold">Total Platform Earnings:</span>
                        <strong class="text-slate-900 font-mono text-sm">৳{{ number_format($totalEarnings, 2) }}</strong>
                    </div>
                    <div class="pt-2 border-t border-slate-100">
                        <a href="{{ route('products.index') }}" class="w-full py-2 px-3 rounded-xl bg-purple-50 hover:bg-purple-100 text-purple-700 text-xs font-bold text-center block transition">
                            View Live Marketplace &rarr;
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
