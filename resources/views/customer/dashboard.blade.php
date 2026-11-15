@extends('layouts.app')

@section('title', 'Customer Dashboard - ShopNext')

@section('content')
<div class="w-full">

    <!-- Welcome Hero Section -->
    <div class="bg-gradient-to-br from-slate-900 via-indigo-950 to-slate-900 rounded-3xl p-6 sm:p-8 text-white shadow-xl mb-8 flex flex-col md:flex-row items-start md:items-center justify-between gap-6 border border-slate-800">
        <div>
            <div class="flex items-center gap-2 mb-2.5">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-indigo-500/20 text-indigo-300 border border-indigo-500/30">
                    <svg class="w-3.5 h-3.5 text-indigo-400" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904L9 18.75l-.813-2.846a4.5 4.5 0 00-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 003.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 003.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 00-3.09 3.09z" />
                    </svg>
                    <span>Customer Account Hub</span>
                </span>
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-emerald-500/20 text-emerald-300 border border-emerald-500/30">
                    <svg class="w-3.5 h-3.5 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                    </svg>
                    <span>Verified Buyer</span>
                </span>
            </div>
            
            <div class="flex items-center gap-3">
                <div class="w-11 h-11 rounded-2xl bg-indigo-600 border border-indigo-500 flex items-center justify-center font-black text-sm text-white shadow-md shrink-0">
                    {{ strtoupper(substr($user->name, 0, 2)) }}
                </div>
                <div>
                    <h1 class="text-2xl sm:text-3xl font-black font-display tracking-tight text-white">
                        Hello, {{ $user->name }}!
                    </h1>
                    <p class="text-xs sm:text-sm text-slate-300 mt-0.5 max-w-xl font-medium">
                        Track active orders, monitor live delivery progress, and manage your account.
                    </p>
                </div>
            </div>
        </div>

        <!-- Quick Action Buttons -->
        <div class="flex flex-wrap items-center gap-2.5 shrink-0">
            <a href="{{ route('products.index') }}" class="h-10 px-4 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-bold text-xs flex items-center gap-2 shadow-sm hover:shadow transition-all group">
                <svg class="w-4 h-4 text-indigo-200 group-hover:scale-110 transition-transform" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 10-7.5 0v4.5m11.356-1.993l1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 01-1.12-1.243l1.264-12A1.125 1.125 0 015.513 7.5h12.974c.576 0 1.059.435 1.119 1.007zM8.625 10.5a.375.375 0 11-.75 0 .375.375 0 01.75 0zm7.5 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" />
                </svg>
                <span>Continue Shopping</span>
            </a>

            <a href="{{ route('cart.index') }}" class="h-10 px-4 rounded-xl bg-slate-800/90 hover:bg-slate-800 text-slate-200 hover:text-white font-bold text-xs border border-slate-700/80 hover:border-slate-600 transition-all flex items-center gap-2 shadow-2xs group">
                <svg class="w-4 h-4 text-slate-400 group-hover:text-white transition-colors" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 00-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.148a.75.75 0 00-.718-.977H5.25m2.25 8.125l-1.05-5.25m0 0l-.383-1.437M7.5 14.25L5.106 5.25m0 0H3.75M16.5 19.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zm-7.5 0a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0z" />
                </svg>
                <span>View Cart ({{ $counts['cart'] }})</span>
            </a>

            <a href="{{ route('customer.profile') }}" class="h-10 px-4 rounded-xl bg-slate-800/90 hover:bg-slate-800 text-slate-200 hover:text-white font-bold text-xs border border-slate-700/80 hover:border-slate-600 transition-all flex items-center gap-2 shadow-2xs group">
                <svg class="w-4 h-4 text-slate-400 group-hover:text-white transition-colors" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9.594 3.94c.09-.542.56-.94 1.11-.94h2.593c.55 0 1.02.398 1.11.94l.213 1.281c.063.374.313.686.645.87.074.04.147.083.22.127.324.196.72.257 1.075.124l1.217-.456a1.125 1.125 0 011.37.49l1.296 2.247a1.125 1.125 0 01-.26 1.431l-1.003.827c-.293.24-.438.613-.431.992a6.759 6.759 0 010 .255c-.007.378.138.75.43.99l1.005.828c.424.35.534.954.26 1.43l-1.298 2.247a1.125 1.125 0 01-1.369.491l-1.217-.456c-.355-.133-.75-.072-1.076.124a6.57 6.57 0 01-.22.128c-.331.183-.581.495-.644.869l-.213 1.28c-.09.543-.56.941-1.11.941h-2.594c-.55 0-1.02-.398-1.11-.94l-.213-1.281c-.062-.374-.312-.686-.644-.87a6.52 6.52 0 01-.22-.127c-.325-.196-.72-.257-1.076-.124l-1.217.456a1.125 1.125 0 01-1.369-.49l-1.297-2.247a1.125 1.125 0 01.26-1.431l1.004-.827c.292-.24.437-.613.43-.992a6.932 6.932 0 010-.255c.007-.378-.138-.75-.43-.99l-1.004-.828a1.125 1.125 0 01-.26-1.43l1.297-2.247a1.125 1.125 0 011.37-.491l1.216.456c.356.133.751.072 1.076-.124.072-.044.146-.087.22-.128.332-.183.582-.495.644-.869l.214-1.281z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
                <span>Profile Settings</span>
            </a>
        </div>
    </div>

    <!-- KPI Metric Cards (6 Cards) -->
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3 sm:gap-4 mb-8">
        <!-- 1. All Orders -->
        <a href="{{ route('customer.orders') }}" class="bg-white rounded-2xl sm:rounded-3xl p-4 sm:p-5 border border-slate-200/90 shadow-2xs hover:border-indigo-400 hover:shadow-md transition-all duration-200 group flex flex-col justify-between">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">All Orders</span>
                <div class="w-7 h-7 rounded-lg bg-indigo-50 text-indigo-600 flex items-center justify-center shrink-0">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z" />
                    </svg>
                </div>
            </div>
            <div class="mt-3">
                <div class="text-2xl sm:text-3xl font-black font-display text-slate-900 group-hover:text-indigo-600 transition-colors">{{ $counts['all'] }}</div>
                <span class="text-[11px] text-slate-400 font-medium">Lifetime purchases</span>
            </div>
        </a>

        <!-- 2. Pending Orders -->
        <a href="{{ route('customer.orders', ['status' => 'pending']) }}" class="bg-white rounded-2xl sm:rounded-3xl p-4 sm:p-5 border border-slate-200/90 shadow-2xs hover:border-amber-400 hover:shadow-md transition-all duration-200 group flex flex-col justify-between">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Pending</span>
                <div class="w-7 h-7 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center shrink-0">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
            </div>
            <div class="mt-3">
                <div class="text-2xl sm:text-3xl font-black font-display text-amber-600">{{ $counts['pending'] }}</div>
                <span class="text-[11px] text-slate-400 font-medium">Awaiting dispatch</span>
            </div>
        </a>

        <!-- 3. Confirmed Orders -->
        <a href="{{ route('customer.orders', ['status' => 'confirmed']) }}" class="bg-white rounded-2xl sm:rounded-3xl p-4 sm:p-5 border border-slate-200/90 shadow-2xs hover:border-blue-400 hover:shadow-md transition-all duration-200 group flex flex-col justify-between">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Confirmed</span>
                <div class="w-7 h-7 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center shrink-0">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
            </div>
            <div class="mt-3">
                <div class="text-2xl sm:text-3xl font-black font-display text-blue-600">{{ $counts['confirmed'] }}</div>
                <span class="text-[11px] text-slate-400 font-medium">Being processed</span>
            </div>
        </a>

        <!-- 4. Delivered Orders -->
        <a href="{{ route('customer.orders', ['status' => 'delivered']) }}" class="bg-white rounded-2xl sm:rounded-3xl p-4 sm:p-5 border border-slate-200/90 shadow-2xs hover:border-emerald-400 hover:shadow-md transition-all duration-200 group flex flex-col justify-between">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Delivered</span>
                <div class="w-7 h-7 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 01-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h1.125c.621 0 1.125-.504 1.125-1.125V14.25m-18 0h18" />
                    </svg>
                </div>
            </div>
            <div class="mt-3">
                <div class="text-2xl sm:text-3xl font-black font-display text-emerald-600">{{ $counts['delivered'] }}</div>
                <span class="text-[11px] text-slate-400 font-medium">Completed shipments</span>
            </div>
        </a>

        <!-- 5. Cancelled Orders -->
        <a href="{{ route('customer.orders', ['status' => 'cancelled']) }}" class="bg-white rounded-2xl sm:rounded-3xl p-4 sm:p-5 border border-slate-200/90 shadow-2xs hover:border-rose-400 hover:shadow-md transition-all duration-200 group flex flex-col justify-between">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Cancelled</span>
                <div class="w-7 h-7 rounded-lg bg-rose-50 text-rose-600 flex items-center justify-center shrink-0">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9.75 9.75l4.5 4.5m0-4.5l-4.5 4.5M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
            </div>
            <div class="mt-3">
                <div class="text-2xl sm:text-3xl font-black font-display text-rose-600">{{ $counts['cancelled'] }}</div>
                <span class="text-[11px] text-slate-400 font-medium">Refund eligible</span>
            </div>
        </a>

        <!-- 6. Total Spent -->
        <div class="bg-white rounded-2xl sm:rounded-3xl p-4 sm:p-5 border border-slate-200/90 shadow-2xs flex flex-col justify-between">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Total Spent</span>
                <div class="w-7 h-7 rounded-lg bg-indigo-50 text-indigo-600 flex items-center justify-center shrink-0">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 00-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 01-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 003 15h-.75M15 10.5a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                </div>
            </div>
            <div class="mt-3">
                <div class="text-2xl sm:text-3xl font-black font-display text-indigo-600">৳{{ number_format($totalSpent, 0) }}</div>
                <span class="text-[11px] text-slate-400 font-medium">Completed orders</span>
            </div>
        </div>
    </div>

    <!-- Quick Navigation Hub -->
    <div class="flex flex-wrap items-center gap-1.5 sm:gap-2 mb-8 bg-white p-2 rounded-2xl border border-slate-200/90 shadow-2xs">
        <a href="{{ route('customer.dashboard') }}" class="h-10 px-4 rounded-xl text-xs font-bold bg-indigo-50 text-indigo-700 border-2 border-indigo-400 shadow-xs flex items-center gap-2">
            <svg class="w-4 h-4 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z" />
            </svg>
            <span>Overview</span>
        </a>

        <a href="{{ route('customer.orders') }}" class="h-10 px-4 rounded-xl text-xs font-bold text-slate-700 hover:text-indigo-600 hover:bg-slate-100 transition flex items-center gap-2">
            <svg class="w-4 h-4 text-slate-500" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z" />
            </svg>
            <span>My Orders ({{ $counts['all'] }})</span>
        </a>

        <a href="{{ route('cart.index') }}" class="h-10 px-4 rounded-xl text-xs font-bold text-slate-700 hover:text-indigo-600 hover:bg-slate-100 transition flex items-center gap-2">
            <svg class="w-4 h-4 text-slate-500" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 00-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.148a.75.75 0 00-.718-.977H5.25m2.25 8.125l-1.05-5.25m0 0l-.383-1.437M7.5 14.25L5.106 5.25m0 0H3.75M16.5 19.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zm-7.5 0a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0z" />
            </svg>
            <span>Shopping Cart ({{ $counts['cart'] }})</span>
        </a>

        <a href="{{ route('customer.reviews') }}" class="h-10 px-4 rounded-xl text-xs font-bold text-slate-700 hover:text-indigo-600 hover:bg-slate-100 transition flex items-center gap-2">
            <svg class="w-4 h-4 text-slate-500" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M11.48 3.499a.562.562 0 011.04 0l2.125 5.111a.563.563 0 00.475.345l5.518.442c.499.04.701.663.321.988l-4.204 3.602a.563.563 0 00-.182.557l1.285 5.385a.562.562 0 01-.84.61l-4.725-2.885a.563.563 0 00-.586 0L6.982 20.54a.562.562 0 01-.84-.61l1.285-5.386a.562.562 0 00-.182-.557l-4.204-3.602a.563.563 0 01.321-.988l5.518-.442a.563.563 0 00.475-.345L11.48 3.5z" />
            </svg>
            <span>My Product Reviews ({{ $counts['reviews'] }})</span>
        </a>

        <a href="{{ route('customer.profile') }}" class="h-10 px-4 rounded-xl text-xs font-bold text-slate-700 hover:text-indigo-600 hover:bg-slate-100 transition flex items-center gap-2">
            <svg class="w-4 h-4 text-slate-500" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
            </svg>
            <span>Address Book &amp; Profile</span>
        </a>
    </div>

    <!-- Recent Orders Card -->
    <div class="bg-white rounded-3xl border border-slate-200/90 shadow-2xs overflow-hidden mb-8">
        <div class="p-6 border-b border-slate-100 flex items-center justify-between">
            <div>
                <h3 class="text-base font-extrabold text-slate-900">Recent Order Activity</h3>
                <p class="text-xs text-slate-500 mt-0.5">Track real-time delivery statuses and courier progress</p>
            </div>
            <a href="{{ route('customer.orders') }}" class="h-9 px-3 rounded-xl bg-slate-100 hover:bg-indigo-50 text-slate-700 hover:text-indigo-600 border border-slate-200/80 hover:border-indigo-200 text-xs font-bold transition-all flex items-center gap-1.5 shadow-2xs group">
                <span>View All Orders</span>
                <svg class="w-3.5 h-3.5 text-slate-500 group-hover:text-indigo-600 transition" fill="none" viewBox="0 0 24 24" stroke-width="2.3" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                </svg>
            </a>
        </div>

        @if($recentOrders->isEmpty())
            <div class="p-12 text-center text-slate-400 text-xs">
                You haven't placed any orders yet. Discover our marketplace products!
            </div>
        @else
            <div class="divide-y divide-slate-100">
                @foreach($recentOrders as $order)
                    <div class="p-6 flex flex-col md:flex-row md:items-center justify-between gap-4 hover:bg-slate-50/50 transition">
                        <div>
                            <div class="flex items-center gap-3">
                                <span class="text-sm font-black text-slate-900 font-display">#{{ $order->order_number }}</span>
                                <span class="text-xs text-slate-400">&bull; {{ $order->created_at->format('M d, Y') }}</span>
                                
                                @php
                                    $badge = match($order->order_status) {
                                        'confirmed' => 'bg-emerald-50 text-emerald-700 border border-emerald-200',
                                        'processing' => 'bg-blue-50 text-blue-700 border border-blue-200',
                                        'shipped' => 'bg-purple-50 text-purple-700 border border-purple-200',
                                        'delivered' => 'bg-emerald-600 text-white shadow-xs',
                                        'cancelled' => 'bg-rose-50 text-rose-700 border border-rose-200',
                                        default => 'bg-amber-50 text-amber-700 border border-amber-200',
                                    };
                                @endphp
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider {{ $badge }}">
                                    {{ ucfirst($order->order_status) }}
                                </span>
                            </div>

                            <!-- Items snippet -->
                            <div class="text-xs text-slate-600 mt-2 font-medium flex flex-wrap items-center gap-1.5">
                                @foreach($order->items as $item)
                                    @if($item->product)
                                        <a href="{{ route('products.show', $item->product) }}" class="inline-flex items-center px-2 py-0.5 rounded-lg bg-slate-100 hover:bg-indigo-50 text-slate-700 hover:text-indigo-600 border border-slate-200/70 transition-colors">
                                            {{ $item->product_name }}
                                        </a>
                                    @else
                                        <span class="text-slate-600">{{ $item->product_name }}</span>
                                    @endif
                                    @if(!$loop->last) <span class="text-slate-300">&bull;</span> @endif
                                @endforeach
                            </div>
                            <div class="text-[11px] text-slate-400 mt-0.5">
                                Delivery to: {{ $order->shipping_city }} &bull; Payment: <span class="uppercase font-semibold text-slate-600">{{ $order->payment_method }}</span>
                            </div>
                        </div>

                        <div class="flex items-center gap-4 shrink-0">
                            <div class="text-right">
                                <div class="text-base font-black text-indigo-600">৳{{ number_format($order->total_amount, 2) }}</div>
                                @if($order->due_amount > 0)
                                    <div class="text-[10px] text-amber-600 font-bold">Due on delivery: ৳{{ number_format($order->due_amount, 2) }}</div>
                                @endif
                            </div>

                            <a href="{{ route('orders.track', ['order_number' => $order->order_number]) }}" class="h-9 px-3.5 rounded-xl bg-slate-100 hover:bg-indigo-50 text-slate-700 hover:text-indigo-600 border border-slate-200/80 hover:border-indigo-200 text-xs font-bold transition-all flex items-center gap-1.5 shadow-2xs group" title="Track Order">
                                <svg class="w-3.5 h-3.5 text-slate-500 group-hover:text-indigo-600 transition" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 01-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h1.125c.621 0 1.125-.504 1.125-1.125V14.25m-18 0h18" />
                                </svg>
                                <span>Track Order</span>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

</div>
@endsection
