@extends('layouts.app')

@section('title', 'Customer Dashboard - ShopNext')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

    <!-- Welcome Hero -->
    <div class="bg-gradient-to-r from-slate-900 to-indigo-950 rounded-3xl p-6 sm:p-8 text-white shadow-xl mb-8 flex flex-col md:flex-row items-start md:items-center justify-between gap-6 border border-slate-800">
        <div>
            <div class="flex items-center gap-2 mb-2">
                <span class="px-3 py-1 rounded-full text-xs font-black uppercase tracking-wider bg-indigo-500/20 text-indigo-300 border border-indigo-500/30">
                    Customer Account Hub
                </span>
                <span class="px-3 py-1 rounded-full text-xs font-black uppercase tracking-wider bg-emerald-500/20 text-emerald-300 border border-emerald-500/30">
                    Verified Buyer
                </span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-black font-display tracking-tight text-white">
                Hello, {{ $user->name }}! 👋
            </h1>
            <p class="text-xs sm:text-sm text-slate-300 mt-1 max-w-xl">
                Track your active orders, monitor delivery progress, view purchased items, and submit product ratings.
            </p>
        </div>

        <!-- Quick Actions -->
        <div class="flex flex-wrap items-center gap-2 shrink-0">
            <a href="{{ route('products.index') }}" class="px-5 py-2.5 rounded-2xl bg-indigo-600 hover:bg-indigo-700 text-white font-extrabold text-xs shadow-md transition">
                🛍️ Continue Shopping
            </a>
            <a href="{{ route('cart.index') }}" class="px-4 py-2.5 rounded-2xl bg-slate-800 hover:bg-slate-700 text-slate-200 font-bold text-xs border border-slate-700 transition">
                🛒 View Cart ({{ $counts['cart'] }})
            </a>
            <a href="{{ route('customer.profile') }}" class="px-4 py-2.5 rounded-2xl bg-slate-800 hover:bg-slate-700 text-slate-200 font-bold text-xs border border-slate-700 transition">
                ⚙️ Profile Settings
            </a>
        </div>
    </div>

    <!-- KPI Metric Cards (Section 4.14) -->
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-4 mb-8">
        <!-- 1. All Orders -->
        <a href="{{ route('customer.orders') }}" class="bg-white rounded-3xl p-5 border border-slate-200 shadow-xs hover:border-indigo-500 hover:shadow-md transition group">
            <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">All Orders</span>
            <div class="text-2xl font-black text-slate-900 mt-1 group-hover:text-indigo-600 transition">{{ $counts['all'] }}</div>
            <span class="text-[11px] text-slate-500">Lifetime purchases</span>
        </a>

        <!-- 2. Pending Orders -->
        <a href="{{ route('customer.orders', ['status' => 'pending']) }}" class="bg-white rounded-3xl p-5 border border-slate-200 shadow-xs hover:border-amber-500 hover:shadow-md transition group">
            <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">Pending</span>
            <div class="text-2xl font-black text-amber-600 mt-1">{{ $counts['pending'] }}</div>
            <span class="text-[11px] text-slate-500">Awaiting dispatch</span>
        </a>

        <!-- 3. Confirmed Orders -->
        <a href="{{ route('customer.orders', ['status' => 'confirmed']) }}" class="bg-white rounded-3xl p-5 border border-slate-200 shadow-xs hover:border-blue-500 hover:shadow-md transition group">
            <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">Confirmed</span>
            <div class="text-2xl font-black text-blue-600 mt-1">{{ $counts['confirmed'] }}</div>
            <span class="text-[11px] text-slate-500">Being processed</span>
        </a>

        <!-- 4. Delivered Orders -->
        <a href="{{ route('customer.orders', ['status' => 'delivered']) }}" class="bg-white rounded-3xl p-5 border border-slate-200 shadow-xs hover:border-emerald-500 hover:shadow-md transition group">
            <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">Delivered</span>
            <div class="text-2xl font-black text-emerald-600 mt-1">{{ $counts['delivered'] }}</div>
            <span class="text-[11px] text-slate-500">Completed shipments</span>
        </a>

        <!-- 5. Cancelled Orders -->
        <a href="{{ route('customer.orders', ['status' => 'cancelled']) }}" class="bg-white rounded-3xl p-5 border border-slate-200 shadow-xs hover:border-rose-500 hover:shadow-md transition group">
            <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">Cancelled</span>
            <div class="text-2xl font-black text-rose-600 mt-1">{{ $counts['cancelled'] }}</div>
            <span class="text-[11px] text-slate-500">Refund eligible</span>
        </a>

        <!-- 6. Total Spent -->
        <div class="bg-white rounded-3xl p-5 border border-slate-200 shadow-xs">
            <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">Total Spent</span>
            <div class="text-xl font-black text-indigo-600 mt-1">৳{{ number_format($totalSpent, 0) }}</div>
            <span class="text-[11px] text-slate-500">Completed transactions</span>
        </div>
    </div>

    <!-- Quick Navigation Hub -->
    <div class="flex flex-wrap items-center gap-2 mb-8 bg-white p-2 rounded-2xl border border-slate-200 shadow-xs">
        <a href="{{ route('customer.dashboard') }}" class="px-4 py-2 rounded-xl text-xs font-bold bg-indigo-600 text-white shadow-xs">
            Overview
        </a>
        <a href="{{ route('customer.orders') }}" class="px-4 py-2 rounded-xl text-xs font-bold text-slate-700 hover:bg-slate-100 transition">
            My Orders ({{ $counts['all'] }})
        </a>
        <a href="{{ route('cart.index') }}" class="px-4 py-2 rounded-xl text-xs font-bold text-slate-700 hover:bg-slate-100 transition">
            Shopping Cart ({{ $counts['cart'] }})
        </a>
        <a href="{{ route('customer.reviews') }}" class="px-4 py-2 rounded-xl text-xs font-bold text-slate-700 hover:bg-slate-100 transition">
            My Product Reviews ({{ $counts['reviews'] }})
        </a>
        <a href="{{ route('customer.profile') }}" class="px-4 py-2 rounded-xl text-xs font-bold text-slate-700 hover:bg-slate-100 transition">
            Address Book &amp; Profile
        </a>
    </div>

    <!-- Recent Orders (Section 4.14 & 4.15) -->
    <div class="bg-white rounded-3xl border border-slate-200 shadow-xs overflow-hidden mb-8">
        <div class="p-6 border-b border-slate-100 flex items-center justify-between">
            <div>
                <h3 class="text-base font-extrabold text-slate-900">Recent Order Activity</h3>
                <p class="text-xs text-slate-500 mt-0.5">Track real-time delivery statuses and courier progress</p>
            </div>
            <a href="{{ route('customer.orders') }}" class="text-xs font-bold text-indigo-600 hover:text-indigo-800">
                View All Orders &rarr;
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
                                        'confirmed' => 'bg-emerald-100 text-emerald-800',
                                        'processing' => 'bg-blue-100 text-blue-800',
                                        'shipped' => 'bg-purple-100 text-purple-800',
                                        'delivered' => 'bg-emerald-600 text-white',
                                        'cancelled' => 'bg-rose-100 text-rose-800',
                                        default => 'bg-amber-100 text-amber-800',
                                    };
                                @endphp
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider {{ $badge }}">
                                    {{ ucfirst($order->order_status) }}
                                </span>
                            </div>

                            <!-- Items snippet -->
                            <div class="text-xs text-slate-600 mt-2 font-medium">
                                {{ $order->items->pluck('product_name')->join(', ') }}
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

                            <a href="{{ route('customer.orders.show', $order) }}" class="px-4 py-2 rounded-xl bg-indigo-50 hover:bg-indigo-100 text-indigo-700 font-bold text-xs transition">
                                Track Order &rarr;
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

</div>
@endsection
