@extends('layouts.app')

@section('title', 'Customer Dashboard - ShopNext')

@section('content')
<div class="w-full">

    <!-- Unified Buyer Navigation Hub -->
    @include('partials.customer-nav')

    <!-- Modern Sleek Buyer Hero Header Card -->
    @php
        $latestOrder = $recentOrders->first();
        $inProgressCount = ($counts['pending'] ?? 0) + ($counts['confirmed'] ?? 0);
    @endphp
    <div class="rounded-3xl bg-gradient-to-br from-slate-900 via-slate-900 to-indigo-950 text-white p-5 sm:p-7 shadow-xl border border-slate-800/90 mb-8 relative overflow-hidden">
        <div class="absolute -right-20 -top-20 w-72 h-72 bg-indigo-500/15 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute -left-20 -bottom-20 w-64 h-64 bg-emerald-500/10 rounded-full blur-3xl pointer-events-none"></div>

        <div class="relative z-10 flex flex-col lg:flex-row lg:items-center justify-between gap-6">
            <!-- Left Identity & Account Info -->
            <div class="flex items-start sm:items-center gap-4 min-w-0">
                <div class="relative shrink-0">
                    <div class="w-14 h-14 sm:w-16 sm:h-16 rounded-2xl bg-gradient-to-tr from-indigo-600 via-indigo-500 to-purple-600 text-white font-black text-lg sm:text-xl flex items-center justify-center shadow-lg shadow-indigo-600/30 border border-white/20">
                        {{ strtoupper(substr($user->name, 0, 2)) }}
                    </div>
                    <span class="absolute -bottom-1 -right-1 flex h-3.5 w-3.5">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-3.5 w-3.5 bg-emerald-500 border-2 border-slate-900"></span>
                    </span>
                </div>

                <div class="min-w-0 space-y-1.5">
                    <div class="flex flex-wrap items-center gap-1.5 sm:gap-2">
                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold uppercase tracking-wider bg-indigo-500/20 text-indigo-300 border border-indigo-500/30">
                            Buyer Account Hub
                        </span>
                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-extrabold uppercase tracking-wider bg-emerald-500/20 text-emerald-300 border border-emerald-500/30">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                            <span>Verified Buyer</span>
                        </span>
                        @if($user->created_at)
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-white/10 text-slate-300 border border-white/10">
                                Member since {{ $user->created_at->format('M Y') }}
                            </span>
                        @endif
                    </div>

                    <h1 class="text-xl sm:text-2xl font-black text-white font-display tracking-tight truncate">
                        Hello, {{ $user->name }}!
                    </h1>

                    <div class="flex flex-wrap items-center gap-x-3 gap-y-1 text-xs text-slate-300 font-medium">
                        <span class="inline-flex items-center gap-1.5 truncate">
                            <svg class="w-3.5 h-3.5 text-indigo-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75" />
                            </svg>
                            <span class="truncate">{{ $user->email }}</span>
                        </span>

                        @if($user->city)
                            <span class="text-slate-600">&bull;</span>
                            <span class="inline-flex items-center gap-1">
                                <svg class="w-3.5 h-3.5 text-emerald-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z" />
                                </svg>
                                <span>{{ $user->city }}</span>
                            </span>
                        @else
                            <span class="text-slate-600">&bull;</span>
                            <a href="{{ route('customer.profile') }}" class="inline-flex items-center gap-1 text-amber-300 hover:text-amber-200 underline underline-offset-2 transition">
                                <span>Add delivery city</span>
                            </a>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Right Informative Quick-Stats & Latest Order Strip -->
            <div class="flex flex-col sm:items-end gap-3 shrink-0 pt-3 lg:pt-0 border-t lg:border-t-0 border-white/10">
                <div class="grid grid-cols-3 gap-2.5 w-full sm:w-auto">
                    <a href="{{ route('customer.orders', ['status' => 'pending']) }}" class="px-3.5 py-2.5 rounded-2xl bg-white/5 hover:bg-white/10 border border-white/10 transition text-center min-w-[92px]">
                        <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block">In Progress</span>
                        <span class="text-lg sm:text-xl font-black font-display {{ $inProgressCount > 0 ? 'text-amber-300' : 'text-white' }}">{{ $inProgressCount }}</span>
                    </a>

                    <a href="{{ route('customer.orders', ['status' => 'delivered']) }}" class="px-3.5 py-2.5 rounded-2xl bg-white/5 hover:bg-white/10 border border-white/10 transition text-center min-w-[92px]">
                        <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block">Delivered</span>
                        <span class="text-lg sm:text-xl font-black font-display text-emerald-300">{{ $counts['delivered'] }}</span>
                    </a>

                    <div class="px-3.5 py-2.5 rounded-2xl bg-white/5 border border-white/10 text-center min-w-[100px]">
                        <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block">Total Spent</span>
                        <span class="text-lg sm:text-xl font-black font-display text-indigo-300">৳{{ number_format($totalSpent, 0) }}</span>
                    </div>
                </div>

                @if($latestOrder)
                    <a href="{{ route('orders.track', ['order_number' => $latestOrder->order_number]) }}" class="inline-flex items-center justify-between sm:justify-end gap-2.5 px-3.5 py-1.5 rounded-xl bg-white/5 hover:bg-white/10 border border-white/10 text-xs transition group w-full sm:w-auto">
                        <span class="flex items-center gap-1.5 text-slate-300">
                            <span class="w-1.5 h-1.5 rounded-full {{ $latestOrder->order_status === 'delivered' ? 'bg-emerald-400' : ($latestOrder->order_status === 'cancelled' ? 'bg-rose-400' : 'bg-amber-400 animate-pulse') }}"></span>
                            <span>Latest: <strong class="text-white font-mono">#{{ $latestOrder->order_number }}</strong></span>
                            <span class="px-1.5 py-0.5 rounded-md text-[10px] font-black uppercase bg-white/10 text-indigo-200">{{ ucfirst($latestOrder->order_status) }}</span>
                        </span>
                        <span class="text-indigo-300 group-hover:text-white font-bold flex items-center gap-1">
                            <span>Track</span>
                            <svg class="w-3.5 h-3.5 group-hover:translate-x-0.5 transition-transform" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                            </svg>
                        </span>
                    </a>
                @endif
            </div>
        </div>
    </div>

    <!-- Section Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-4">
        <div>
            <h2 class="text-base sm:text-lg font-black text-slate-900 font-display flex items-center gap-2">
                <svg class="w-5 h-5 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z" />
                </svg>
                <span>Account &amp; Order Overview</span>
            </h2>
            <p class="text-xs text-slate-500 font-medium">Real-time purchase summary, active shipments, and lifetime spending</p>
        </div>
        <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-bold bg-slate-100 text-slate-700 border border-slate-200/80 shadow-2xs self-start sm:self-auto">
            <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
            <span>Real-Time Database Sync</span>
        </span>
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

    <!-- Recent Orders Card -->
    <div class="bg-white rounded-3xl border border-slate-200/90 shadow-2xs overflow-hidden mb-8">
        <div class="p-6 border-b border-slate-100 flex items-center justify-between">
            <div>
                <h3 class="text-base font-extrabold text-slate-900 flex items-center gap-2">
                    <svg class="w-4 h-4 text-indigo-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 01-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h1.125c.621 0 1.125-.504 1.125-1.125V14.25m-18 0h18" />
                    </svg>
                    <span>Recent Order Activity</span>
                </h3>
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
