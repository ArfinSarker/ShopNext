@extends('layouts.app')

@section('title', 'Admin Overview - ShopNext')

@section('content')
<div class="w-full">

    <!-- Unified Admin Navigation Hub -->
    @include('partials.admin-nav')

    <!-- Top Admin Modern Hero Header -->
    <div class="rounded-3xl bg-gradient-to-br from-slate-900 via-slate-900 to-indigo-950 border border-slate-800/90 p-5 sm:p-7 text-white shadow-xl mb-8 relative overflow-hidden">
        <!-- Subtle Ambient Glow -->
        <div class="absolute -right-20 -top-20 w-80 h-80 bg-rose-500/15 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute -left-20 -bottom-20 w-80 h-80 bg-indigo-500/15 rounded-full blur-3xl pointer-events-none"></div>

        <div class="relative z-10 flex flex-col lg:flex-row lg:items-center justify-between gap-6">
            <!-- Left Identity & Platform Summary -->
            <div class="flex items-start sm:items-center gap-4 min-w-0">
                <div class="relative shrink-0">
                    <div class="w-14 h-14 sm:w-16 sm:h-16 rounded-2xl bg-gradient-to-tr from-rose-600 via-rose-500 to-indigo-600 text-white font-black text-lg sm:text-xl flex items-center justify-center shadow-lg shadow-rose-600/30 border border-white/20">
                        {{ strtoupper(substr(auth()->user()->name ?? 'AD', 0, 2)) }}
                    </div>
                    <span class="absolute -bottom-1 -right-1 flex h-3.5 w-3.5">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-3.5 w-3.5 bg-emerald-500 border-2 border-slate-900"></span>
                    </span>
                </div>

                <div class="min-w-0 space-y-1.5">
                    <div class="flex flex-wrap items-center gap-1.5 sm:gap-2">
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[10px] font-extrabold uppercase tracking-wider bg-rose-500/20 text-rose-300 border border-rose-500/30">
                            <span class="w-1.5 h-1.5 rounded-full bg-rose-400"></span>
                            Admin Control Center
                        </span>
                        @if($pendingSellersCount > 0)
                            <a href="{{ route('admin.sellers', ['status' => 'pending']) }}" class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[10px] font-extrabold uppercase tracking-wider bg-amber-500/20 hover:bg-amber-500/30 text-amber-300 border border-amber-500/40 transition">
                                <span class="w-1.5 h-1.5 rounded-full bg-amber-400 animate-pulse"></span>
                                <span>{{ $pendingSellersCount }} Pending {{ $pendingSellersCount === 1 ? 'Seller' : 'Sellers' }}</span>
                            </a>
                        @endif
                        @if($pendingOrders > 0)
                            <a href="{{ route('admin.orders') }}" class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[10px] font-extrabold uppercase tracking-wider bg-indigo-500/20 hover:bg-indigo-500/30 text-indigo-200 border border-indigo-500/40 transition">
                                <span class="w-1.5 h-1.5 rounded-full bg-indigo-400 animate-pulse"></span>
                                <span>{{ $pendingOrders }} Pending {{ $pendingOrders === 1 ? 'Order' : 'Orders' }}</span>
                            </a>
                        @endif
                    </div>

                    <h1 class="text-xl sm:text-2xl font-black font-display tracking-tight text-white truncate">
                        ShopNext Platform Overview
                    </h1>

                    <div class="flex flex-wrap items-center gap-x-3 gap-y-1 text-xs text-slate-300 font-medium">
                        <span class="inline-flex items-center gap-1.5">
                            <svg class="w-3.5 h-3.5 text-rose-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                            </svg>
                            <span>{{ auth()->user()->name ?? 'Administrator' }}</span>
                        </span>
                        <span class="text-slate-600">&bull;</span>
                        <span><strong class="text-white">{{ number_format($totalCustomers) }}</strong> Buyers</span>
                        <span class="text-slate-600">&bull;</span>
                        <span><strong class="text-white">{{ number_format($totalProducts) }}</strong> Products</span>
                    </div>
                </div>
            </div>

            <!-- Right Informative Quick-Stats & Action Strip -->
            <div class="flex flex-col sm:items-end gap-3 shrink-0 pt-3 lg:pt-0 border-t lg:border-t-0 border-white/10">
                <div class="grid grid-cols-3 gap-2.5 w-full sm:w-auto">
                    <a href="{{ route('admin.sellers') }}" class="px-3.5 py-2.5 rounded-2xl bg-white/5 hover:bg-white/10 border border-white/10 transition text-center min-w-[92px]">
                        <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block">Sellers</span>
                        <span class="text-lg sm:text-xl font-black font-display text-white">{{ number_format($totalSellers) }}</span>
                    </a>

                    <div class="px-3.5 py-2.5 rounded-2xl bg-white/5 border border-white/10 text-center min-w-[100px]">
                        <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block">Today Sales</span>
                        <span class="text-lg sm:text-xl font-black font-display text-emerald-300">৳{{ number_format($dailySales, 0) }}</span>
                    </div>

                    <a href="{{ route('admin.commissions') }}" class="px-3.5 py-2.5 rounded-2xl bg-white/5 hover:bg-white/10 border border-white/10 transition text-center min-w-[100px]">
                        <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block">Fees Earned</span>
                        <span class="text-lg sm:text-xl font-black font-display text-purple-300">৳{{ number_format($totalPlatformFees, 0) }}</span>
                    </a>
                </div>

                <div class="flex flex-wrap items-center gap-2 w-full sm:w-auto justify-between sm:justify-end">
                    <a href="{{ route('admin.orders') }}" class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-xl bg-white/5 hover:bg-white/10 border border-white/10 text-xs transition group">
                        <span class="w-1.5 h-1.5 rounded-full {{ $pendingPayments > 0 ? 'bg-amber-400 animate-pulse' : 'bg-emerald-400' }}"></span>
                        <span class="text-slate-300">Pending Payments: <strong class="text-white">{{ $pendingPayments }}</strong></span>
                        <svg class="w-3.5 h-3.5 text-rose-300 group-hover:text-white group-hover:translate-x-0.5 transition-all" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                        </svg>
                    </a>
                    <a href="{{ route('admin.commissions') }}" class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-xl bg-rose-600 hover:bg-rose-500 text-white font-bold text-xs shadow-sm transition group">
                        <span>Settlements</span>
                        <svg class="w-3.5 h-3.5 text-rose-200 group-hover:translate-x-0.5 transition-transform" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                        </svg>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Tier 1: Primary Financial & Order Metrics (4 Columns) -->
    <div class="mb-6">
        <div class="flex items-center justify-between mb-3">
            <h2 class="text-xs font-black uppercase tracking-wider text-slate-500 flex items-center gap-2">
                <svg class="w-4 h-4 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m0 0v-.375c0-.621-.504-1.125-1.125-1.125H3.75M20.25 6v9m0 0H2.25m18 0v3.75c0 .621-.504 1.125-1.125 1.125H3.75A1.125 1.125 0 012.625 18.75V15" />
                </svg>
                <span>Financial &amp; Revenue Overview</span>
            </h2>
            <span class="inline-flex items-center gap-1.5 text-[11px] font-bold text-emerald-600">
                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                Real-Time Database Sync
            </span>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <!-- 1. Lifetime Gross Marketplace Volume (GMV) -->
            <div class="bg-white rounded-2xl p-5 border border-slate-200/90 shadow-2xs hover:shadow-md hover:border-slate-300 transition-all duration-200">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-xs font-bold text-slate-500 tracking-wide">Gross Volume (GMV)</span>
                    <div class="w-9 h-9 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818l.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                </div>
                <div class="text-2xl font-black text-slate-900 font-display tracking-tight">৳{{ number_format($totalPlatformSales, 2) }}</div>
                <div class="flex items-center justify-between text-xs mt-2 pt-2 border-t border-slate-100">
                    <span class="text-slate-400 font-medium">Lifetime GMV</span>
                    <span class="text-emerald-600 font-bold">Processed</span>
                </div>
            </div>

            <!-- 2. Current Month Sales -->
            <div class="bg-white rounded-2xl p-5 border border-slate-200/90 shadow-2xs hover:shadow-md hover:border-slate-300 transition-all duration-200">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-xs font-bold text-slate-500 tracking-wide">Current Month Sales</span>
                    <div class="w-9 h-9 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18L9 11.25l4.306 4.307a11.95 11.95 0 015.814-5.519l2.74-1.22m0 0l-5.94-2.28m5.94 2.28l-2.28 5.941" />
                        </svg>
                    </div>
                </div>
                <div class="text-2xl font-black text-indigo-600 font-display tracking-tight">৳{{ number_format($monthlySales, 2) }}</div>
                <div class="flex items-center justify-between text-xs mt-2 pt-2 border-t border-slate-100">
                    <span class="text-slate-400 font-medium">Today's volume</span>
                    <span class="font-bold text-slate-700">৳{{ number_format($dailySales, 2) }}</span>
                </div>
            </div>

            <!-- 3. Platform Fee Revenue -->
            <div class="bg-white rounded-2xl p-5 border border-slate-200/90 shadow-2xs hover:shadow-md hover:border-slate-300 transition-all duration-200">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-xs font-bold text-slate-500 tracking-wide">Platform Fee Revenue</span>
                    <div class="w-9 h-9 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m0 0v-.375c0-.621-.504-1.125-1.125-1.125H3.75M20.25 6v9m0 0H2.25m18 0v3.75c0 .621-.504 1.125-1.125 1.125H3.75A1.125 1.125 0 012.625 18.75V15" />
                        </svg>
                    </div>
                </div>
                <div class="text-2xl font-black text-purple-600 font-display tracking-tight">৳{{ number_format($totalPlatformFees, 2) }}</div>
                <div class="flex items-center justify-between text-xs mt-2 pt-2 border-t border-slate-100">
                    <span class="text-slate-400 font-medium">Settled fees</span>
                    <span class="text-emerald-600 font-bold">৳{{ number_format($completedSellerFees, 2) }}</span>
                </div>
            </div>

            <!-- 4. Total Platform Orders -->
            <div class="bg-white rounded-2xl p-5 border border-slate-200/90 shadow-2xs hover:shadow-md hover:border-slate-300 transition-all duration-200">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-xs font-bold text-slate-500 tracking-wide">Total Platform Orders</span>
                    <div class="w-9 h-9 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z" />
                        </svg>
                    </div>
                </div>
                <div class="text-2xl font-black text-slate-900 font-display tracking-tight">{{ number_format($totalOrders) }}</div>
                <div class="flex items-center justify-between text-xs mt-2 pt-2 border-t border-slate-100">
                    <span class="text-slate-400 font-medium">Pending fulfillment</span>
                    <span class="{{ $pendingOrders > 0 ? 'text-amber-600 font-black' : 'text-slate-600 font-bold' }}">{{ $pendingOrders }} Orders</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Tier 2: Operational & Governance Metrics (4 Columns) -->
    <div class="mb-8">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <!-- 5. Registered Merchants -->
            <div class="bg-white rounded-2xl p-4.5 border border-slate-200/80 shadow-2xs hover:shadow-sm transition-all duration-200">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-xs font-bold text-slate-500">Registered Sellers</span>
                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $pendingSellersCount > 0 ? 'bg-amber-100 text-amber-700' : 'bg-slate-100 text-slate-600' }}">
                        {{ $pendingSellersCount }} Pending
                    </span>
                </div>
                <div class="text-xl font-black text-slate-900 font-display">{{ number_format($totalSellers) }}</div>
                <div class="text-[11px] text-slate-400 mt-1">Active verified merchants</div>
            </div>

            <!-- 6. Total Customers -->
            <div class="bg-white rounded-2xl p-4.5 border border-slate-200/80 shadow-2xs hover:shadow-sm transition-all duration-200">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-xs font-bold text-slate-500">Customer Accounts</span>
                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-700">Verified</span>
                </div>
                <div class="text-xl font-black text-slate-900 font-display">{{ number_format($totalCustomers) }}</div>
                <div class="text-[11px] text-slate-400 mt-1">Platform buyer accounts</div>
            </div>

            <!-- 7. Product Catalog -->
            <div class="bg-white rounded-2xl p-4.5 border border-slate-200/80 shadow-2xs hover:shadow-sm transition-all duration-200">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-xs font-bold text-slate-500">Live Listings</span>
                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-indigo-100 text-indigo-700">Catalog</span>
                </div>
                <div class="text-xl font-black text-slate-900 font-display">{{ number_format($totalProducts) }}</div>
                <div class="text-[11px] text-slate-400 mt-1">Across all categories</div>
            </div>

            <!-- 8. Unsettled Commission Fees -->
            <div class="bg-white rounded-2xl p-4.5 border border-slate-200/80 shadow-2xs hover:shadow-sm transition-all duration-200">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-xs font-bold text-slate-500">Pending Fees</span>
                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $pendingPayments > 0 ? 'bg-amber-100 text-amber-700' : 'bg-slate-100 text-slate-600' }}">
                        {{ $pendingPayments }} Payments
                    </span>
                </div>
                <div class="text-xl font-black text-amber-600 font-display">৳{{ number_format($pendingSellerFees, 2) }}</div>
                <div class="text-[11px] text-slate-400 mt-1">Unsettled fees awaiting payment</div>
            </div>
        </div>
    </div>

    <!-- Tier 3: Merchant & Product Performance Rankings (Left-to-Right Full Width, Zero Horizontal Scroll) -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        
        <!-- Top Performing Merchants (Sleek Ranked Cards: Fits perfectly without horizontal scrolling) -->
        <div class="bg-white rounded-3xl border border-slate-200 shadow-xs overflow-hidden flex flex-col">
            <div class="p-5 sm:p-6 border-b border-slate-100 flex items-center justify-between gap-3">
                <div>
                    <h3 class="text-base font-black text-slate-900 font-display flex items-center gap-2">
                        <svg class="w-4 h-4 text-purple-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 21v-7.5a.75.75 0 01.75-.75h3a.75.75 0 01.75.75V21m-4.5 0H2.36m11.14 0H18m0 0h3.64m-1.39 0V9.349m-16.5 11.651V9.35m0 0a3.001 3.001 0 003.75-.614A2.993 2.993 0 009 9.35c.75 0 1.453-.277 2-.741a2.993 2.993 0 002 .741 2.993 2.993 0 002-.741 3.001 3.001 0 003.75.614z" />
                        </svg>
                        <span>Top-Performing Merchants</span>
                    </h3>
                    <p class="text-xs text-slate-500 mt-0.5">Ranked by gross sales volume and platform commissions</p>
                </div>
                <a href="{{ route('admin.sellers') }}" class="h-8 sm:h-9 px-3 rounded-xl bg-slate-50 hover:bg-rose-50 text-slate-700 hover:text-rose-700 border border-slate-200/80 hover:border-rose-200 text-xs font-bold transition flex items-center gap-1.5 shrink-0 shadow-2xs">
                    <span>All Sellers</span>
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2.3" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                    </svg>
                </a>
            </div>

            <div class="p-4 sm:p-5 divide-y divide-slate-100 flex-1">
                @forelse($sellerSales as $index => $s)
                    <div class="py-3 sm:py-3.5 first:pt-0 last:pb-0 flex items-center justify-between gap-3 group">
                        <!-- Left: Rank & Merchant Profile -->
                        <div class="flex items-center gap-3 min-w-0">
                            <span class="w-7 h-7 rounded-xl flex items-center justify-center text-xs font-black shrink-0 {{ $index === 0 ? 'bg-amber-100 text-amber-800 border border-amber-300' : ($index === 1 ? 'bg-slate-200 text-slate-700' : ($index === 2 ? 'bg-amber-50 text-amber-700' : 'bg-slate-100 text-slate-500')) }}">
                                {{ $index + 1 }}
                            </span>
                            <div class="min-w-0">
                                <div class="font-extrabold text-xs sm:text-sm text-slate-900 truncate group-hover:text-rose-600 transition-colors">
                                    {{ $s->store_name ?? $s->name }}
                                </div>
                                <div class="text-[11px] text-slate-400 truncate flex items-center gap-1.5 mt-0.5">
                                    <span class="font-medium text-slate-600">{{ $s->products_count }} listings</span>
                                    <span>&bull;</span>
                                    <span>{{ number_format($s->commission_rate, 1) }}% fee</span>
                                </div>
                            </div>
                        </div>

                        <!-- Right: Gross Sales & Generated Platform Fees -->
                        <div class="text-right shrink-0">
                            <div class="text-xs sm:text-sm font-black text-slate-900 font-display">
                                ৳{{ number_format($s->total_sales ?? 0, 2) }}
                            </div>
                            <div class="text-[11px] font-bold text-emerald-600 mt-0.5">
                                +৳{{ number_format($s->total_fees ?? 0, 2) }} <span class="text-[10px] text-slate-400 font-normal">fee</span>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="py-12 text-center text-slate-400 text-xs">
                        No merchant sales activity recorded yet.
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Top-Selling Products (Sleek Ranked Cards) -->
        <div class="bg-white rounded-3xl border border-slate-200 shadow-xs overflow-hidden flex flex-col">
            <div class="p-5 sm:p-6 border-b border-slate-100 flex items-center justify-between gap-3">
                <div>
                    <h3 class="text-base font-black text-slate-900 font-display flex items-center gap-2">
                        <svg class="w-4 h-4 text-amber-500 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 18.75h-9m9 0a3 3 0 013 3h-15a3 3 0 013-3m9 0v-3.375c0-.621-.503-1.125-1.125-1.125h-.871M7.5 18.75v-3.375c0-.621.504-1.125 1.125-1.125h.872m5.007 0H9.497m5.007 0a7.454 7.454 0 01-.982-3.172M9.497 14.25a7.454 7.454 0 00.981-3.172M5.25 4.236c-.982.143-1.954.317-2.916.52A6.003 6.003 0 007.73 9.728M5.25 4.236V4.5c0 2.108.966 3.99 2.48 5.228M5.25 4.236V2.721C7.456 2.41 9.71 2.25 12 2.25c2.291 0 4.545.16 6.75.47v1.516M7.73 9.728a6.726 6.726 0 002.748 1.35m8.272-6.842V4.5c0 2.108-.966 3.99-2.48 5.228m2.48-5.492a46.32 46.32 0 012.916.52 6.003 6.003 0 01-5.395 4.972m0 0a6.726 6.726 0 01-2.749 1.35m0 0a6.772 6.772 0 01-3.044 0" />
                        </svg>
                        <span>Top-Selling Products</span>
                    </h3>
                    <p class="text-xs text-slate-500 mt-0.5">Leading items by gross unit volume ordered</p>
                </div>
            </div>

            <div class="p-4 sm:p-5 divide-y divide-slate-100 flex-1">
                @forelse($bestSellingProducts as $index => $bp)
                    <div class="py-3 sm:py-3.5 first:pt-0 last:pb-0 flex items-center justify-between gap-3 group">
                        <!-- Left: Rank & Product Details -->
                        <div class="flex items-center gap-3 min-w-0">
                            <span class="w-7 h-7 rounded-xl flex items-center justify-center text-xs font-black shrink-0 {{ $index === 0 ? 'bg-indigo-100 text-indigo-800 border border-indigo-200' : 'bg-slate-100 text-slate-600' }}">
                                {{ $index + 1 }}
                            </span>
                            <div class="min-w-0">
                                <div class="font-extrabold text-xs sm:text-sm text-slate-800 truncate group-hover:text-indigo-600 transition-colors">
                                    {{ $bp->product_name }}
                                </div>
                                <div class="text-[11px] text-slate-400 mt-0.5">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-indigo-50 text-indigo-700">
                                        {{ $bp->total_qty }} {{ $bp->total_qty === 1 ? 'unit sold' : 'units sold' }}
                                    </span>
                                </div>
                            </div>
                        </div>

                        <!-- Right: Gross Revenue -->
                        <div class="text-right shrink-0">
                            <div class="text-xs sm:text-sm font-black text-indigo-600 font-display">
                                ৳{{ number_format($bp->total_revenue, 2) }}
                            </div>
                            <div class="text-[10px] text-slate-400 font-medium mt-0.5">
                                gross revenue
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="py-12 text-center text-slate-400 text-xs">
                        No product sales recorded yet.
                    </div>
                @endforelse
            </div>
        </div>

    </div>

    <!-- Tier 4: Recent Platform Orders Table -->
    <div class="bg-white rounded-3xl border border-slate-200 shadow-xs overflow-hidden mb-8">
        <div class="p-5 sm:p-6 border-b border-slate-100 flex items-center justify-between gap-3">
            <div>
                <h3 class="text-base font-black text-slate-900 font-display flex items-center gap-2">
                    <svg class="w-4 h-4 text-rose-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z" />
                    </svg>
                    <span>Recent Platform Orders</span>
                </h3>
                <p class="text-xs text-slate-500 mt-0.5">Latest transactions processed across customer accounts</p>
            </div>
            <a href="{{ route('admin.orders') }}" class="h-8 sm:h-9 px-3.5 rounded-xl bg-slate-50 hover:bg-rose-50 text-slate-700 hover:text-rose-700 border border-slate-200/80 hover:border-rose-200 text-xs font-bold transition flex items-center gap-1.5 shrink-0 shadow-2xs">
                <span>View All Orders</span>
                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2.3" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                </svg>
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50/80 text-slate-500 uppercase font-black text-[11px] tracking-wider border-b border-slate-100">
                    <tr>
                        <th class="px-5 sm:px-6 py-3.5">Order Number</th>
                        <th class="px-5 sm:px-6 py-3.5">Customer</th>
                        <th class="px-5 sm:px-6 py-3.5">Date</th>
                        <th class="px-5 sm:px-6 py-3.5">Total Amount</th>
                        <th class="px-5 sm:px-6 py-3.5">Payment</th>
                        <th class="px-5 sm:px-6 py-3.5">Status</th>
                        <th class="px-5 sm:px-6 py-3.5 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium">
                    @forelse($recentOrders as $ro)
                        <tr class="hover:bg-slate-50/60 transition-colors">
                            <td class="px-5 sm:px-6 py-4 font-black text-slate-900 font-display">
                                #{{ $ro->order_number }}
                            </td>
                            <td class="px-5 sm:px-6 py-4">
                                <div class="font-bold text-slate-800">{{ $ro->customer_name }}</div>
                                <div class="text-[10px] text-slate-400">{{ $ro->customer->email ?? '' }}</div>
                            </td>
                            <td class="px-5 sm:px-6 py-4 text-slate-500 font-medium">
                                {{ $ro->created_at->format('M d, Y') }}
                            </td>
                            <td class="px-5 sm:px-6 py-4 font-black text-slate-900 font-display text-sm">
                                ৳{{ number_format($ro->total_amount, 2) }}
                            </td>
                            <td class="px-5 sm:px-6 py-4">
                                <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-black uppercase bg-slate-100 text-slate-700">
                                    {{ $ro->payment_method }}
                                </span>
                            </td>
                            <td class="px-5 sm:px-6 py-4">
                                @php
                                    $statusClasses = match(strtolower($ro->order_status)) {
                                        'completed', 'delivered' => 'bg-emerald-50 text-emerald-700 border border-emerald-200',
                                        'pending' => 'bg-amber-50 text-amber-700 border border-amber-200',
                                        'processing' => 'bg-blue-50 text-blue-700 border border-blue-200',
                                        'cancelled' => 'bg-rose-50 text-rose-700 border border-rose-200',
                                        default => 'bg-slate-50 text-slate-700 border border-slate-200'
                                    };
                                @endphp
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-extrabold capitalize {{ $statusClasses }}">
                                    {{ $ro->order_status }}
                                </span>
                            </td>
                            <td class="px-5 sm:px-6 py-4 text-right">
                                <a href="{{ route('admin.orders.show', $ro) }}" class="inline-flex items-center px-3 py-1.5 rounded-xl bg-slate-100 hover:bg-rose-600 text-slate-700 hover:text-white font-bold text-xs transition-all shadow-2xs">
                                    Manage
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center text-slate-400 text-xs">
                                No customer orders placed yet.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
