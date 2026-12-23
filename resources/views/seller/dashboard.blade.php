@extends('layouts.app')

@section('title', 'Seller Dashboard - ' . ($seller->store_name ?? 'ShopNext Merchant'))

@section('content')
<div class="w-full">

    <!-- Unified Seller Navigation Hub -->
    @include('partials.seller-nav')

    <!-- Modern Sleek Seller Hero Header Card -->
    <div class="rounded-3xl bg-gradient-to-br from-slate-900 via-slate-900 to-indigo-950 text-white p-5 sm:p-7 shadow-xl border border-slate-800/90 mb-8 relative overflow-hidden">
        <div class="absolute -right-20 -top-20 w-72 h-72 bg-purple-500/15 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute -left-20 -bottom-20 w-64 h-64 bg-indigo-500/15 rounded-full blur-3xl pointer-events-none"></div>

        <div class="relative z-10 flex flex-col lg:flex-row lg:items-center justify-between gap-6">
            <!-- Left Identity & Store Summary -->
            <div class="flex items-start sm:items-center gap-4 min-w-0">
                <div class="relative shrink-0">
                    @if($seller->store_logo_url)
                        <img src="{{ $seller->store_logo_url }}" alt="{{ $seller->store_name ?? $seller->name }}" class="w-14 h-14 sm:w-16 sm:h-16 rounded-2xl object-cover shadow-lg shadow-purple-600/30 border border-white/20 bg-white">
                    @else
                        <div class="w-14 h-14 sm:w-16 sm:h-16 rounded-2xl bg-gradient-to-tr from-purple-600 via-indigo-600 to-indigo-500 text-white font-black text-lg sm:text-xl flex items-center justify-center shadow-lg shadow-purple-600/30 border border-white/20">
                            {{ strtoupper(substr($seller->store_name ?? $seller->name, 0, 2)) }}
                        </div>
                    @endif
                    <span class="absolute -bottom-1 -right-1 flex h-3.5 w-3.5">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-3.5 w-3.5 bg-emerald-500 border-2 border-slate-900"></span>
                    </span>
                </div>

                <div class="min-w-0 space-y-1.5">
                    <div class="flex flex-wrap items-center gap-1.5 sm:gap-2">
                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold uppercase tracking-wider bg-purple-500/20 text-purple-300 border border-purple-500/30">
                            Seller Merchant Center
                        </span>
                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-extrabold uppercase tracking-wider bg-emerald-500/20 text-emerald-300 border border-emerald-500/30">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                            <span>{{ $seller->status === 'active' ? 'Active Store' : ucfirst($seller->status) }}</span>
                        </span>
                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-white/10 text-slate-300 border border-white/10">
                            Fee: {{ number_format($seller->commission_rate, 1) }}%
                        </span>
                    </div>

                    <h1 class="text-xl sm:text-2xl font-black text-white font-display tracking-tight truncate">
                        {{ $seller->store_name ?? $seller->name }}
                    </h1>

                    <div class="flex flex-wrap items-center gap-x-3 gap-y-1 text-xs text-slate-300 font-medium">
                        <span class="inline-flex items-center gap-1.5">
                            <svg class="w-3.5 h-3.5 text-purple-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                            </svg>
                            <span>Owner: <strong class="text-white">{{ $seller->name }}</strong></span>
                        </span>
                        <span class="text-slate-600">&bull;</span>
                        <span><strong class="text-white">{{ $activeListings }}/{{ $totalListings }}</strong> Active Listings</span>
                        <span class="text-slate-600">&bull;</span>
                        <span><strong class="text-white">{{ number_format($totalStock) }}</strong> In Stock</span>
                        @if($lowStockCount > 0)
                            <span class="text-slate-600">&bull;</span>
                            <span class="text-amber-300 font-bold">{{ $lowStockCount }} Low Stock</span>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Right Informative Quick-Stats & Action Strip -->
            <div class="flex flex-col sm:items-end gap-3 shrink-0 pt-3 lg:pt-0 border-t lg:border-t-0 border-white/10">
                <div class="grid grid-cols-3 gap-2.5 w-full sm:w-auto">
                    <div class="px-3.5 py-2.5 rounded-2xl bg-white/5 border border-white/10 text-center min-w-[96px]">
                        <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block">Today Sales</span>
                        <span class="text-lg sm:text-xl font-black font-display text-white">৳{{ number_format($dailySales, 0) }}</span>
                    </div>

                    <div class="px-3.5 py-2.5 rounded-2xl bg-white/5 border border-white/10 text-center min-w-[100px]">
                        <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block">Monthly Net</span>
                        <span class="text-lg sm:text-xl font-black font-display text-emerald-300">৳{{ number_format($monthlyNetRevenue, 0) }}</span>
                    </div>

                    <a href="{{ route('seller.commissions') }}" class="px-3.5 py-2.5 rounded-2xl bg-white/5 hover:bg-white/10 border border-white/10 transition text-center min-w-[100px]">
                        <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block">Total Sales</span>
                        <span class="text-lg sm:text-xl font-black font-display text-indigo-300">৳{{ number_format($totalSales, 0) }}</span>
                    </a>
                </div>

                <div class="flex flex-wrap items-center gap-2 w-full sm:w-auto justify-between sm:justify-end">
                    <button type="button" onclick="document.getElementById('seller-category-modal').classList.remove('hidden')" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-white/5 hover:bg-white/10 text-amber-300 hover:text-white font-bold text-xs border border-white/10 transition cursor-pointer">
                        <span>+ Category</span>
                    </button>
                    <a href="{{ route('seller.products.create') }}" class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white font-bold text-xs shadow-sm transition">
                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                        </svg>
                        <span>Add Product</span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Financial Performance Cards (Modern SaaS KPIs) -->
    <div class="mb-8">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-4">
            <div>
                <h2 class="text-base sm:text-lg font-black text-slate-900 font-display flex items-center gap-2">
                    <svg class="w-5 h-5 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z" />
                    </svg>
                    <span>Sales &amp; Financial Performance</span>
                </h2>
                <p class="text-xs text-slate-500 font-medium">Real-time revenue analytics, commission deductions, and estimated net profit margin</p>
            </div>
            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-bold bg-slate-100 text-slate-700 border border-slate-200/80 shadow-2xs self-start sm:self-auto">
                <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                <span>Billing Period: {{ now()->format('F Y') }}</span>
            </span>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-5">
            <!-- 1. Today's Sales -->
            <div class="bg-white rounded-2xl sm:rounded-3xl p-5 sm:p-6 border border-slate-200/90 shadow-2xs hover:shadow-xs hover:border-slate-300 transition-all">
                <div class="flex items-center justify-between gap-2 mb-3">
                    <span class="text-xs font-extrabold uppercase tracking-wider text-slate-500">Today's Sales</span>
                    <div class="w-8 h-8 rounded-xl bg-slate-100 text-slate-600 flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                </div>
                <div class="flex items-baseline gap-1 whitespace-nowrap overflow-hidden">
                    <span class="text-lg font-bold text-slate-400 select-none">৳</span>
                    <span class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight tabular-nums">
                        {{ number_format($dailySales, 2) }}
                    </span>
                </div>
                <div class="flex items-center gap-1.5 text-xs font-semibold text-emerald-600 mt-2.5">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                    <span>Live 24h store transactions</span>
                </div>
            </div>

            <!-- 2. Monthly Gross Revenue -->
            <div class="bg-white rounded-2xl sm:rounded-3xl p-5 sm:p-6 border border-slate-200/90 shadow-2xs hover:shadow-xs hover:border-slate-300 transition-all">
                <div class="flex items-center justify-between gap-2 mb-3">
                    <span class="text-xs font-extrabold uppercase tracking-wider text-slate-500">Monthly Revenue</span>
                    <div class="w-8 h-8 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m0 0v-.375c0-.621-.504-1.125-1.125-1.125H3.75M20.25 6v9m0 0H2.25m18 0v3.75c0 .621-.504 1.125-1.125 1.125H3.75A1.125 1.125 0 012.625 18.75V15" />
                        </svg>
                    </div>
                </div>
                <div class="flex items-baseline gap-1 whitespace-nowrap overflow-hidden">
                    <span class="text-lg font-bold text-slate-400 select-none">৳</span>
                    <span class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight tabular-nums">
                        {{ number_format($monthlySales, 2) }}
                    </span>
                </div>
                <div class="text-xs font-medium text-slate-500 mt-2.5">
                    Gross customer sales this month
                </div>
            </div>

            <!-- 3. Platform Fee Rate -->
            <div class="bg-white rounded-2xl sm:rounded-3xl p-5 sm:p-6 border border-slate-200/90 shadow-2xs hover:shadow-xs hover:border-slate-300 transition-all">
                <div class="flex items-center justify-between gap-2 mb-3">
                    <span class="text-xs font-extrabold uppercase tracking-wider text-slate-500">Platform Fee ({{ number_format($seller->commission_rate, 0) }}%)</span>
                    <div class="w-8 h-8 rounded-xl bg-amber-50 text-amber-700 flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818l.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                </div>
                <div class="flex items-baseline gap-1 whitespace-nowrap overflow-hidden">
                    <span class="text-lg font-bold text-slate-400 select-none">৳</span>
                    <span class="text-2xl sm:text-3xl font-black text-rose-600 tracking-tight tabular-nums">
                        {{ number_format($monthlyPlatformFees, 2) }}
                    </span>
                </div>
                <div class="text-xs font-medium text-slate-500 mt-2.5">
                    Deducted at {{ number_format($seller->commission_rate, 0) }}% standard rate
                </div>
            </div>

            <!-- 4. Estimated Profit / Loss -->
            <div class="bg-white rounded-2xl sm:rounded-3xl p-5 sm:p-6 border border-slate-200/90 shadow-2xs hover:shadow-xs hover:border-slate-300 transition-all">
                <div class="flex items-center justify-between gap-2 mb-3">
                    <span class="text-xs font-extrabold uppercase tracking-wider text-slate-500">Estimated Profit</span>
                    <div class="w-8 h-8 rounded-xl {{ $monthlyEstimatedProfit >= 0 ? 'bg-emerald-50 text-emerald-600' : 'bg-rose-50 text-rose-600' }} flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                            @if($monthlyEstimatedProfit >= 0)
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18L9 11.25l4.306 4.307a11.95 11.95 0 015.814-5.519l2.74-1.22m0 0l-5.94-2.28m5.94 2.28l-2.28 5.941" />
                            @else
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6L9 12.75l4.306-4.307a11.95 11.95 0 015.814 5.519l2.74 1.22m0 0l-5.94 2.28m5.94-2.28l-2.28-5.941" />
                            @endif
                        </svg>
                    </div>
                </div>
                <div class="flex items-baseline gap-1 whitespace-nowrap overflow-hidden">
                    <span class="text-lg font-bold text-slate-400 select-none">৳</span>
                    <span class="text-2xl sm:text-3xl font-black {{ $monthlyEstimatedProfit >= 0 ? 'text-emerald-600' : 'text-rose-600' }} tracking-tight tabular-nums">
                        {{ number_format(abs($monthlyEstimatedProfit), 2) }}
                    </span>
                </div>
                <div class="flex items-center gap-1.5 mt-2.5">
                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[11px] font-bold {{ $monthlyEstimatedProfit >= 0 ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-rose-50 text-rose-700 border border-rose-200' }}">
                        <svg class="w-3 h-3 {{ $monthlyEstimatedProfit >= 0 ? 'text-emerald-600' : 'text-rose-600' }}" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                            @if($monthlyEstimatedProfit >= 0)
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 19.5l15-15m0 0H8.25m11.25 0v11.25" />
                            @else
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 4.5l15 15m0 0V8.25m0 11.25H8.25" />
                            @endif
                        </svg>
                        <span>{{ $monthlyEstimatedProfit >= 0 ? 'Net Profit' : 'Net Loss' }}</span>
                    </span>
                    <span class="text-[11px] text-slate-500 font-medium">After COGS &amp; fees</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Inventory Overview Status (Section 4.13) -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-8">
        <div class="bg-white rounded-2xl p-4 sm:p-5 border border-slate-200/90 shadow-2xs flex items-center justify-between">
            <div>
                <span class="text-xs font-bold text-slate-400 uppercase tracking-wider block">Product Listings</span>
                <div class="text-lg sm:text-xl font-black text-slate-900 mt-0.5">
                    {{ $totalListings }} Total Items
                </div>
                <span class="text-[11px] font-bold text-indigo-600">{{ $activeListings }} Active in Catalog</span>
            </div>
            <div class="w-10 h-10 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9.568 3H5.25A2.25 2.25 0 003 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 005.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 009.568 3z" />
                </svg>
            </div>
        </div>

        <div class="bg-white rounded-2xl p-4 sm:p-5 border border-slate-200/90 shadow-2xs flex items-center justify-between">
            <div>
                <span class="text-xs font-bold text-slate-400 uppercase tracking-wider block">Warehouse Stock</span>
                <div class="text-lg sm:text-xl font-black text-slate-900 mt-0.5">
                    {{ $totalStock }} Total Units
                </div>
                <span class="text-[11px] font-bold text-emerald-600">Physical shop inventory</span>
            </div>
            <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z" />
                </svg>
            </div>
        </div>

        <div class="bg-white rounded-2xl p-4 sm:p-5 border border-slate-200/90 shadow-2xs flex items-center justify-between">
            <div>
                <span class="text-xs font-bold text-slate-400 uppercase tracking-wider block">Stock Health</span>
                <div class="text-lg sm:text-xl font-black {{ $lowStockCount > 0 ? 'text-amber-600' : 'text-slate-900' }} mt-0.5">
                    {{ $lowStockCount > 0 ? $lowStockCount . ' Low Stock (<5)' : 'Optimal Levels' }}
                </div>
                <span class="text-[11px] font-bold {{ $lowStockCount > 0 ? 'text-amber-600' : 'text-emerald-600' }}">
                    {{ $lowStockCount > 0 ? 'Needs restock replenishment' : 'No stock shortages' }}
                </span>
            </div>
            <div class="w-10 h-10 rounded-xl {{ $lowStockCount > 0 ? 'bg-amber-50 text-amber-600' : 'bg-slate-50 text-slate-600' }} flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
                </svg>
            </div>
        </div>
    </div>

    <!-- Recent Customer Orders Section -->
    <div class="bg-white rounded-3xl border border-slate-200/90 shadow-2xs overflow-hidden mb-8">
        <div class="p-6 sm:p-8 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h3 class="text-base sm:text-lg font-black text-slate-900 font-display flex items-center gap-2">
                    <svg class="w-5 h-5 text-purple-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z" />
                    </svg>
                    <span>Recent Customer Orders</span>
                    <span class="text-xs font-extrabold px-2.5 py-0.5 rounded-full bg-purple-50 text-purple-700 border border-purple-100">
                        {{ $recentOrders->count() }}
                    </span>
                </h3>
                <p class="text-xs text-slate-500 font-medium mt-0.5">Orders containing physical store items pending packing or transit dispatch</p>
            </div>
            <a href="{{ route('seller.orders') }}" class="h-10 px-4 rounded-xl bg-slate-50 hover:bg-purple-50 text-slate-700 hover:text-purple-700 border border-slate-200 hover:border-purple-200 text-xs font-bold transition-all flex items-center gap-2 shadow-2xs group self-start sm:self-auto">
                <span>View Complete Orders Pipeline</span>
                <svg class="w-3.5 h-3.5 text-slate-400 group-hover:text-purple-600 group-hover:translate-x-0.5 transition-all" fill="none" viewBox="0 0 24 24" stroke-width="2.3" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                </svg>
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50/80 text-slate-500 uppercase tracking-wider font-extrabold text-[11px] border-b border-slate-100">
                    <tr>
                        <th class="px-5 py-3.5 whitespace-nowrap">Order &amp; Customer</th>
                        <th class="px-5 py-3.5 whitespace-nowrap">Package Items</th>
                        <th class="px-5 py-3.5 whitespace-nowrap">Net Payout (Breakdown)</th>
                        <th class="px-5 py-3.5 text-center whitespace-nowrap">Status</th>
                        <th class="px-5 py-3.5 text-center whitespace-nowrap">Dispatch Control</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium text-slate-700">
                    @forelse($recentOrders as $order)
                        @php
                            $sellerItems = $order->items->where('seller_id', $seller->id);
                            $orderGross = $sellerItems->sum('subtotal');
                            $orderFee = $sellerItems->sum('commission_fee');
                            $orderEarning = $sellerItems->sum('seller_earning');
                        @endphp
                        <tr class="hover:bg-slate-50/60 transition-colors">
                            <td class="px-5 py-3.5 whitespace-nowrap align-top">
                                <span class="font-extrabold text-slate-900 block font-mono text-xs">
                                    #{{ $order->order_number }}
                                </span>
                                <div class="text-[10px] text-slate-400 font-medium flex items-center gap-1 mt-0.5">
                                    <span>{{ $order->created_at->format('M d, Y') }}</span>
                                    <span>&bull;</span>
                                    <span>{{ $order->created_at->format('h:i A') }}</span>
                                </div>
                                <div class="text-[10px] text-slate-500 font-medium mt-0.5">
                                    Customer: <strong class="text-slate-700">{{ $order->customer_name }}</strong>
                                </div>
                            </td>
                            <td class="px-5 py-3.5 align-top">
                                <div class="space-y-1.5">
                                    @foreach($sellerItems as $item)
                                        @php
                                            $productUrl = $item->product ? route('products.show', $item->product) : '#';
                                        @endphp
                                        <div class="flex items-start gap-2">
                                            <span class="font-extrabold text-slate-900 bg-slate-100 px-1.5 py-0.5 rounded text-[10px] border border-slate-200/70 shrink-0">{{ $item->quantity }}x</span>
                                            <div class="min-w-0">
                                                <a href="{{ $productUrl }}" class="font-bold text-slate-900 hover:text-purple-600 transition leading-snug line-clamp-1 block text-xs">
                                                    {{ $item->product_name }}
                                                </a>
                                                <div class="text-[10px] text-slate-400 font-medium flex items-center gap-1">
                                                    @if($item->selected_size)
                                                        <span class="text-purple-700 font-bold bg-purple-50 px-1 rounded border border-purple-200/60 text-[9px]">{{ $item->selected_size }}</span>
                                                    @endif
                                                    <span class="font-mono">SKU: {{ $item->product_sku ?? 'N/A' }}</span>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </td>
                            <td class="px-5 py-3.5 whitespace-nowrap align-top">
                                <div class="font-black text-emerald-600 tracking-tight tabular-nums text-sm flex items-baseline gap-0.5">
                                    <span class="text-xs font-bold text-emerald-500 select-none">৳</span>
                                    <span>{{ number_format($orderEarning, 2) }}</span>
                                </div>
                                <div class="text-[10px] text-slate-400 font-medium mt-0.5">
                                    Sale: ৳{{ number_format($orderGross, 2) }} &bull; Fee: -৳{{ number_format($orderFee, 2) }}
                                </div>
                            </td>
                            <td class="px-5 py-3.5 whitespace-nowrap align-middle text-center">
                                @php
                                    $orderStatus = $order->order_status ?? 'pending';
                                    $statusPill = match($orderStatus) {
                                        'pending' => 'bg-amber-50 text-amber-700 border border-amber-200',
                                        'confirmed' => 'bg-blue-50 text-blue-700 border border-blue-200',
                                        'processing' => 'bg-indigo-50 text-indigo-700 border border-indigo-200',
                                        'shipped' => 'bg-purple-50 text-purple-700 border border-purple-200',
                                        'delivered' => 'bg-emerald-50 text-emerald-700 border border-emerald-200',
                                        'cancelled' => 'bg-rose-50 text-rose-700 border border-rose-200',
                                        default => 'bg-slate-100 text-slate-700 border border-slate-200',
                                    };
                                @endphp
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-black uppercase tracking-wider {{ $statusPill }}">
                                    <span>{{ str_replace('_', ' ', $orderStatus) }}</span>
                                </span>
                            </td>
                            <td class="px-5 py-3.5 text-center whitespace-nowrap align-middle">
                                @if($order->order_status !== 'delivered' && $order->order_status !== 'cancelled')
                                    <form action="{{ route('seller.orders.status', $order) }}" method="POST" class="inline-flex items-center justify-center gap-1.5">
                                        @csrf
                                        <select name="order_status" class="text-xs rounded-xl border border-slate-200 py-1 px-2 bg-white font-semibold text-slate-700 focus:border-purple-600 outline-none shadow-2xs">
                                            <option value="processing" {{ $order->order_status === 'processing' ? 'selected' : '' }}>Packing</option>
                                            <option value="shipped" {{ $order->order_status === 'shipped' ? 'selected' : '' }}>Shipped</option>
                                            <option value="delivered" {{ $order->order_status === 'delivered' ? 'selected' : '' }}>Delivered</option>
                                        </select>
                                        <button type="submit" class="h-7 px-2.5 rounded-lg bg-purple-600 hover:bg-purple-700 text-white font-bold text-[11px] shadow-2xs transition active:scale-95 cursor-pointer">
                                            Update
                                        </button>
                                    </form>
                                @elseif(in_array($order->order_status, ['cancelled', 'returned_refunded']))
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-rose-50 text-rose-700 border border-rose-200/80 text-[11px] font-bold">
                                        <svg class="w-3.5 h-3.5 text-rose-500 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2.4" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                        </svg>
                                        <span>{{ $order->order_status === 'returned_refunded' ? 'Returned' : 'Cancelled' }}</span>
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-emerald-50 text-emerald-700 border border-emerald-200/80 text-[11px] font-bold">
                                        <svg class="w-3.5 h-3.5 text-emerald-500 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                                        <span>Delivered</span>
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center text-slate-400">
                                <div class="w-12 h-12 mx-auto rounded-2xl bg-slate-100 flex items-center justify-center text-slate-400 mb-3">
                                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z"/></svg>
                                </div>
                                <span class="font-bold text-sm text-slate-600">No customer orders placed yet</span>
                                <p class="text-xs text-slate-400 mt-1">Orders containing items from your store will appear here in real time.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Seller Products Inventory Table -->
    <div class="bg-white rounded-3xl border border-slate-200/90 shadow-2xs overflow-hidden">
        <div class="p-6 sm:p-8 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h3 class="text-base sm:text-lg font-black text-slate-900 font-display flex items-center gap-2">
                    <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 7.5l-9-5.25L3 7.5m18 0l-9 5.25m9-5.25v9l-9 5.25M3 7.5l9 5.25M3 7.5v9l9 5.25m0-9v9" />
                    </svg>
                    <span>Store Product Catalog</span>
                    <span class="text-xs font-extrabold px-2.5 py-0.5 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-100">
                        {{ $sellerProducts->count() }} Shown
                    </span>
                </h3>
                <p class="text-xs text-slate-500 font-medium mt-0.5">Manage stock units, prices, specs, and estimated gross margins per item</p>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('products.index') }}" class="h-10 px-4 rounded-xl bg-slate-50 hover:bg-slate-100 text-slate-700 font-bold text-xs border border-slate-200 transition-all flex items-center gap-1.5 shadow-2xs">
                    <span>View All Catalog</span>
                </a>
                <a href="{{ route('seller.products.create') }}" class="h-10 px-4 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs transition-all flex items-center gap-1.5 shadow-sm active:scale-[0.98]">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                    </svg>
                    <span>Add Product</span>
                </a>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50/80 text-slate-500 uppercase tracking-wider font-extrabold text-[11px] border-b border-slate-100">
                    <tr>
                        <th class="px-5 py-3.5">Product Specs</th>
                        <th class="px-5 py-3.5">Pricing &amp; Net Margin</th>
                        <th class="px-5 py-3.5">Inventory</th>
                        <th class="px-5 py-3.5">Status</th>
                        <th class="px-5 py-3.5 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium text-slate-700">
                    @forelse($sellerProducts as $prod)
                        <tr class="hover:bg-slate-50/60 transition-colors group">
                            <td class="px-5 py-3.5 flex items-center gap-3">
                                <div class="relative shrink-0 overflow-hidden rounded-xl border border-slate-200/80 bg-white p-0.5 shadow-2xs group-hover:scale-105 transition-transform">
                                    <img src="{{ $prod->image_url ?: 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=100' }}" 
                                         alt="{{ $prod->name }}" 
                                         class="w-10 h-10 rounded-lg object-cover bg-slate-100">
                                </div>
                                <div class="min-w-0">
                                    <a href="{{ route('products.show', $prod) }}" class="font-extrabold text-sm text-slate-900 group-hover:text-purple-600 transition line-clamp-1 block">
                                        {{ $prod->name }}
                                    </a>
                                    <div class="text-[10px] text-slate-400 mt-0.5 flex items-center gap-1.5 flex-wrap">
                                        <span class="px-1.5 py-0.5 rounded bg-slate-100 text-slate-600 font-bold text-[10px]">
                                            {{ $prod->category }}
                                        </span>
                                        <span>&bull;</span>
                                        <span class="font-mono">SKU: {{ $prod->sku }}</span>
                                    </div>
                                </div>
                            </td>
                            <td class="px-5 py-3.5 whitespace-nowrap">
                                <div class="font-black text-slate-900 tracking-tight tabular-nums text-sm flex items-baseline gap-0.5">
                                    <span class="text-xs font-bold text-slate-400 select-none">৳</span>
                                    <span>{{ number_format($prod->price, 2) }}</span>
                                </div>
                                <div class="text-[10px] text-slate-500 font-medium mt-0.5">
                                    Cost: ৳{{ number_format($prod->cost_price) }} &bull; Margin: <strong class="text-emerald-600 font-bold">+৳{{ number_format($prod->price - ($prod->price * ($seller->commission_rate/100)) - $prod->cost_price) }}</strong>
                                </div>
                            </td>
                            <td class="px-5 py-3.5 whitespace-nowrap">
                                @if($prod->stock > 5)
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 font-bold text-[11px] border border-emerald-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                        <span>{{ $prod->stock }} Units</span>
                                    </span>
                                @elseif($prod->stock > 0)
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-amber-50 text-amber-700 font-bold text-[11px] border border-amber-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                        <span>{{ $prod->stock }} Low</span>
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-rose-50 text-rose-700 font-bold text-[11px] border border-rose-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                                        <span>Out of Stock</span>
                                    </span>
                                @endif
                            </td>
                            <td class="px-5 py-3.5 whitespace-nowrap">
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-black uppercase tracking-wider {{ $prod->status === 'active' ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-600' }}">
                                    {{ $prod->status }}
                                </span>
                            </td>
                            <td class="px-5 py-3.5 text-right whitespace-nowrap">
                                <div class="flex items-center justify-end gap-1.5">
                                    <a href="{{ route('seller.products.edit', $prod) }}" class="h-7 px-2.5 rounded-lg bg-slate-100 hover:bg-purple-50 text-slate-700 hover:text-purple-700 font-bold text-xs transition border border-slate-200/80 flex items-center gap-1">
                                        <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10"/></svg>
                                        <span>Edit</span>
                                    </a>
                                    <form action="{{ route('seller.products.destroy', $prod) }}" method="POST" data-confirm-title="Delete Product" data-confirm="Are you sure you want to delete this product?" data-confirm-btn="Delete Product" class="inline m-0">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="h-7 w-7 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-600 font-bold text-xs transition border border-rose-200 flex items-center justify-center cursor-pointer active:scale-95" title="Delete Product">
                                            &times;
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center text-slate-400">
                                <div class="w-12 h-12 mx-auto rounded-2xl bg-slate-100 flex items-center justify-center text-slate-400 mb-3">
                                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                                </div>
                                <span class="font-bold text-sm text-slate-600">No products in catalog yet</span>
                                <p class="text-xs text-slate-400 mt-1">Start by adding your first product to the ShopNext marketplace.</p>
                                <a href="{{ route('seller.products.create') }}" class="mt-4 inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs transition">
                                    <span>+ Add First Product</span>
                                </a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Seller Add Category Modal -->
    <div id="seller-category-modal" class="hidden fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
        <div class="bg-white rounded-3xl p-6 sm:p-7 max-w-md w-full shadow-2xl border border-slate-200">
            <div class="flex items-center justify-between mb-4">
                <div class="flex items-center gap-2.5">
                    <span class="w-9 h-9 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center font-bold text-base">📦</span>
                    <div>
                        <h3 class="text-base font-extrabold text-slate-900">Add New Category</h3>
                        <p class="text-[11px] text-slate-400">Create a new department in ShopNext catalog</p>
                    </div>
                </div>
                <button type="button" onclick="document.getElementById('seller-category-modal').classList.add('hidden')" class="w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-500 flex items-center justify-center font-bold text-sm transition cursor-pointer">&times;</button>
            </div>

            <form action="{{ route('seller.categories.store') }}" method="POST">
                @csrf
                <div class="space-y-4 text-xs font-bold text-slate-700">
                    <div>
                        <label class="block mb-1">Category Name <span class="text-rose-500">*</span></label>
                        <input type="text" name="name" required placeholder="e.g. Smart Watches & Wearables" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm font-medium outline-none focus:ring-2 focus:ring-purple-500">
                    </div>

                    <div>
                        <label class="block mb-1">Category Icon / Emoji</label>
                        <div class="flex items-center gap-2 mb-2">
                            <span id="dashboardCategoryEmojiPreview" class="w-10 h-10 rounded-xl bg-purple-50 border border-purple-200 flex items-center justify-center text-xl shrink-0">📦</span>
                            <input type="text" name="icon" id="dashboardCategoryIconInput" value="📦" placeholder="e.g. ⌚ or 🎧" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm font-medium outline-none focus:ring-2 focus:ring-purple-500">
                        </div>
                        <!-- Emoji Quick Picker Grid -->
                        <div class="p-2 bg-slate-50 rounded-xl border border-slate-200/80">
                            <p class="text-[10px] text-slate-400 font-bold mb-1">Choose from popular icons:</p>
                            <div class="grid grid-cols-8 gap-1 text-base text-center">
                                <button type="button" onclick="selectDashboardCategoryEmoji('📱')" class="p-1 hover:bg-white rounded hover:shadow-xs transition cursor-pointer">📱</button>
                                <button type="button" onclick="selectDashboardCategoryEmoji('💻')" class="p-1 hover:bg-white rounded hover:shadow-xs transition cursor-pointer">💻</button>
                                <button type="button" onclick="selectDashboardCategoryEmoji('🎧')" class="p-1 hover:bg-white rounded hover:shadow-xs transition cursor-pointer">🎧</button>
                                <button type="button" onclick="selectDashboardCategoryEmoji('🔌')" class="p-1 hover:bg-white rounded hover:shadow-xs transition cursor-pointer">🔌</button>
                                <button type="button" onclick="selectDashboardCategoryEmoji('👕')" class="p-1 hover:bg-white rounded hover:shadow-xs transition cursor-pointer">👕</button>
                                <button type="button" onclick="selectDashboardCategoryEmoji('👟')" class="p-1 hover:bg-white rounded hover:shadow-xs transition cursor-pointer">👟</button>
                                <button type="button" onclick="selectDashboardCategoryEmoji('🤖')" class="p-1 hover:bg-white rounded hover:shadow-xs transition cursor-pointer">🤖</button>
                                <button type="button" onclick="selectDashboardCategoryEmoji('🎮')" class="p-1 hover:bg-white rounded hover:shadow-xs transition cursor-pointer">🎮</button>
                                <button type="button" onclick="selectDashboardCategoryEmoji('⌚')" class="p-1 hover:bg-white rounded hover:shadow-xs transition cursor-pointer">⌚</button>
                                <button type="button" onclick="selectDashboardCategoryEmoji('📸')" class="p-1 hover:bg-white rounded hover:shadow-xs transition cursor-pointer">📸</button>
                                <button type="button" onclick="selectDashboardCategoryEmoji('🏠')" class="p-1 hover:bg-white rounded hover:shadow-xs transition cursor-pointer">🏠</button>
                                <button type="button" onclick="selectDashboardCategoryEmoji('⚡')" class="p-1 hover:bg-white rounded hover:shadow-xs transition cursor-pointer">⚡</button>
                                <button type="button" onclick="selectDashboardCategoryEmoji('🎒')" class="p-1 hover:bg-white rounded hover:shadow-xs transition cursor-pointer">🎒</button>
                                <button type="button" onclick="selectDashboardCategoryEmoji('🚗')" class="p-1 hover:bg-white rounded hover:shadow-xs transition cursor-pointer">🚗</button>
                                <button type="button" onclick="selectDashboardCategoryEmoji('🛠️')" class="p-1 hover:bg-white rounded hover:shadow-xs transition cursor-pointer">🛠️</button>
                                <button type="button" onclick="selectDashboardCategoryEmoji('📦')" class="p-1 hover:bg-white rounded hover:shadow-xs transition cursor-pointer">📦</button>
                            </div>
                        </div>
                    </div>

                    <div>
                        <label class="block mb-1">Short Description</label>
                        <textarea name="description" rows="2" placeholder="Brief summary of items in this category..." class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm font-medium outline-none focus:ring-2 focus:ring-purple-500"></textarea>
                    </div>

                    <div class="pt-2 flex items-center justify-end gap-2">
                        <button type="button" onclick="document.getElementById('seller-category-modal').classList.add('hidden')" class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-600 transition font-bold cursor-pointer">
                            Cancel
                        </button>
                        <button type="submit" class="px-5 py-2 rounded-xl bg-purple-600 hover:bg-purple-700 text-white transition font-bold shadow-sm cursor-pointer">
                            Save Category
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script>
    function selectDashboardCategoryEmoji(emoji) {
        const iconInput = document.getElementById('dashboardCategoryIconInput');
        const iconPreview = document.getElementById('dashboardCategoryEmojiPreview');
        if (iconInput) iconInput.value = emoji;
        if (iconPreview) iconPreview.textContent = emoji;
    }
</script>
@endpush
