@extends('layouts.app')

@section('title', 'My Orders - ShopNext')

@section('content')
<div class="w-full max-w-6xl mx-auto">

    <!-- Top Navigation Hub (Synchronized with Customer Dashboard) -->
    <div class="flex flex-wrap items-center gap-1.5 sm:gap-2 mb-6 sm:mb-8 bg-white/80 backdrop-blur-md p-2 rounded-2xl border border-slate-200/80 shadow-2xs">
        <a href="{{ route('customer.dashboard') }}" class="h-10 px-4 rounded-xl text-xs font-bold text-slate-600 hover:text-indigo-600 hover:bg-slate-100/80 transition-all duration-200 flex items-center gap-2 group">
            <svg class="w-4 h-4 text-slate-400 group-hover:text-indigo-600 transition-colors" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25a2.25 2.25 0 0113.5 18v-2.25z" />
            </svg>
            <span>Overview</span>
        </a>

        <a href="{{ route('customer.orders') }}" class="h-10 px-4 rounded-xl text-xs font-extrabold bg-indigo-50 text-indigo-700 border-2 border-indigo-400 shadow-xs flex items-center gap-2">
            <svg class="w-4 h-4 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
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

        <a href="{{ route('customer.profile') }}" class="h-10 px-4 rounded-xl text-xs font-bold text-slate-600 hover:text-indigo-600 hover:bg-slate-100/80 transition-all duration-200 flex items-center gap-2 group">
            <svg class="w-4 h-4 text-slate-400 group-hover:text-indigo-600 transition-colors" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
            </svg>
            <span>Profile &amp; Settings</span>
        </a>
    </div>

    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl sm:text-3xl font-black text-slate-900 font-display tracking-tight">My Orders</h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1 font-medium">Track your shipments, view detailed invoice breakdowns, and review purchased products</p>
        </div>
        <a href="{{ route('customer.profile') }}" class="h-10 px-4 rounded-xl bg-white hover:bg-slate-50 text-slate-700 hover:text-indigo-600 border border-slate-200/90 text-xs font-bold transition-all duration-200 flex items-center gap-2 shadow-2xs hover:shadow-xs active:scale-[0.98] group self-start sm:self-auto">
            <svg class="w-4 h-4 text-slate-400 group-hover:text-indigo-600 transition-colors" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9.594 3.94c.09-.542.56-.94 1.11-.94h2.593c.55 0 1.02.398 1.11.94l.213 1.281c.063.374.313.686.645.87.074.04.147.083.22.127.324.196.72.257 1.075.124l1.217-.456a1.125 1.125 0 011.37.49l1.296 2.247a1.125 1.125 0 01-.26 1.431l-1.003.827c-.293.24-.438.613-.431.992a6.759 6.759 0 010 .255c-.007.378.138.75.43.99l1.005.828c.424.35.534.954.26 1.43l-1.298 2.247a1.125 1.125 0 01-1.369.491l-1.217-.456c-.355-.133-.75-.072-1.076.124a6.57 6.57 0 01-.22.128c-.331.183-.581.495-.644.869l-.213 1.28c-.09.543-.56.941-1.11.941h-2.594c-.55 0-1.02-.398-1.11-.94l-.213-1.281c-.062-.374-.312-.686-.644-.87a6.52 6.52 0 01-.22-.127c-.325-.196-.72-.257-1.076-.124l-1.217.456a1.125 1.125 0 01-1.369-.49l-1.297-2.247a1.125 1.125 0 01.26-1.431l1.004-.827c.292-.24.437-.613.43-.992a6.932 6.932 0 010-.255c.007-.378-.138-.75-.43-.99l-1.004-.828a1.125 1.125 0 01-.26-1.43l1.297-2.247a1.125 1.125 0 011.37-.491l1.216.456c.356.133.751.072 1.076-.124.072-.044.146-.087.22-.128.332-.183.582-.495.644-.869l.214-1.281z" />
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
            </svg>
            <span>Edit Profile</span>
        </a>
    </div>

    <!-- Status Filter Tabs (Section 4.14) -->
    <div class="flex flex-wrap items-center gap-1.5 sm:gap-2 mb-6 bg-white p-2 rounded-2xl border border-slate-200/90 shadow-2xs">
        <a href="{{ route('customer.orders') }}" class="h-10 px-4 rounded-xl text-xs font-bold transition-all duration-200 flex items-center gap-1.5 active:scale-[0.98] {{ !$status ? 'bg-indigo-50 text-indigo-700 border-2 border-indigo-400 shadow-xs' : 'text-slate-700 hover:text-indigo-600 hover:bg-slate-100' }}">
            <span>All Orders</span>
            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ !$status ? 'bg-indigo-200/70 text-indigo-800' : 'bg-slate-200/70 text-slate-600' }}">{{ $counts['all'] }}</span>
        </a>
        <a href="{{ route('customer.orders', ['status' => 'pending']) }}" class="h-10 px-4 rounded-xl text-xs font-bold transition-all duration-200 flex items-center gap-1.5 active:scale-[0.98] {{ $status === 'pending' ? 'bg-amber-50 text-amber-700 border-2 border-amber-400 shadow-xs' : 'text-slate-700 hover:text-amber-600 hover:bg-slate-100' }}">
            <span>Pending</span>
            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $status === 'pending' ? 'bg-amber-200/70 text-amber-800' : 'bg-slate-200/70 text-slate-600' }}">{{ $counts['pending'] }}</span>
        </a>
        <a href="{{ route('customer.orders', ['status' => 'confirmed']) }}" class="h-10 px-4 rounded-xl text-xs font-bold transition-all duration-200 flex items-center gap-1.5 active:scale-[0.98] {{ $status === 'confirmed' ? 'bg-blue-50 text-blue-700 border-2 border-blue-400 shadow-xs' : 'text-slate-700 hover:text-blue-600 hover:bg-slate-100' }}">
            <span>Confirmed</span>
            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $status === 'confirmed' ? 'bg-blue-200/70 text-blue-800' : 'bg-slate-200/70 text-slate-600' }}">{{ $counts['confirmed'] }}</span>
        </a>
        <a href="{{ route('customer.orders', ['status' => 'delivered']) }}" class="h-10 px-4 rounded-xl text-xs font-bold transition-all duration-200 flex items-center gap-1.5 active:scale-[0.98] {{ $status === 'delivered' ? 'bg-emerald-50 text-emerald-700 border-2 border-emerald-400 shadow-xs' : 'text-slate-700 hover:text-emerald-600 hover:bg-slate-100' }}">
            <span>Delivered</span>
            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $status === 'delivered' ? 'bg-emerald-200/70 text-emerald-800' : 'bg-slate-200/70 text-slate-600' }}">{{ $counts['delivered'] }}</span>
        </a>
        <a href="{{ route('customer.orders', ['status' => 'cancelled']) }}" class="h-10 px-4 rounded-xl text-xs font-bold transition-all duration-200 flex items-center gap-1.5 active:scale-[0.98] {{ $status === 'cancelled' ? 'bg-rose-50 text-rose-700 border-2 border-rose-400 shadow-xs' : 'text-slate-700 hover:text-rose-600 hover:bg-slate-100' }}">
            <span>Cancelled</span>
            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $status === 'cancelled' ? 'bg-rose-200/70 text-rose-800' : 'bg-slate-200/70 text-slate-600' }}">{{ $counts['cancelled'] }}</span>
        </a>
    </div>

    @if($orders->isEmpty())
        <div class="bg-white rounded-3xl p-12 text-center border border-slate-200/90 shadow-2xs max-w-md mx-auto">
            <div class="w-16 h-16 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center mx-auto mb-4 text-2xl">
                📦
            </div>
            <h3 class="text-base font-bold text-slate-900 mb-1">No Orders Found</h3>
            <p class="text-xs text-slate-500 mb-5">You have no orders matching the selected filter status.</p>
            <a href="{{ route('products.index') }}" class="inline-flex px-5 py-2.5 rounded-xl bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-500 hover:to-purple-500 text-white text-xs font-bold shadow-md shadow-indigo-600/25 transition active:scale-[0.98]">
                Start Shopping
            </a>
        </div>
    @else
        <div class="space-y-5">
            @foreach($orders as $order)
                <div class="bg-white rounded-3xl p-6 sm:p-7 border border-slate-200/90 shadow-2xs hover:shadow-xs transition-all duration-200">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b border-slate-100">
                        <div class="flex flex-wrap items-center gap-3">
                            <span class="text-sm font-black text-slate-900 font-display">#{{ $order->order_number }}</span>
                            <span class="text-xs text-slate-400">&bull; {{ $order->created_at->format('M d, Y h:i A') }}</span>

                            <!-- Status Badge -->
                            @php
                                $badgeColor = match($order->order_status) {
                                    'confirmed' => 'bg-emerald-100 text-emerald-800',
                                    'processing' => 'bg-blue-100 text-blue-800',
                                    'shipped' => 'bg-purple-100 text-purple-800',
                                    'delivered' => 'bg-emerald-600 text-white',
                                    'cancelled' => 'bg-rose-100 text-rose-800',
                                    default => 'bg-amber-100 text-amber-800',
                                };
                            @endphp
                            <span class="px-2.5 py-0.5 rounded-full text-[11px] font-black uppercase tracking-wider {{ $badgeColor }}">
                                {{ ucfirst($order->order_status) }}
                            </span>
                        </div>

                        <div class="flex items-center gap-3">
                            <span class="text-sm font-black text-indigo-600">৳{{ number_format($order->total_amount, 2) }}</span>
                            <a href="{{ route('customer.orders.show', $order) }}" class="h-9 px-3.5 rounded-xl bg-slate-100 hover:bg-indigo-50 text-slate-700 hover:text-indigo-600 border border-slate-200/80 hover:border-indigo-200 text-xs font-bold transition-all flex items-center gap-1.5 shadow-2xs group active:scale-[0.98]">
                                <span>View Details</span>
                                <svg class="w-3.5 h-3.5 text-slate-400 group-hover:text-indigo-600 group-hover:translate-x-0.5 transition-all" fill="none" viewBox="0 0 24 24" stroke-width="2.3" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                                </svg>
                            </a>
                        </div>
                    </div>

                    <!-- Items Preview with Clickable Product Links -->
                    <div class="py-4 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
                        @foreach($order->items as $item)
                            @if($item->product)
                                <a href="{{ route('products.show', $item->product) }}" 
                                   title="Click to view {{ $item->product_name }}"
                                   class="flex items-center gap-3 p-2.5 rounded-2xl bg-slate-50/80 hover:bg-indigo-50/60 border border-slate-100 hover:border-indigo-200 transition-all duration-200 group">
                                    <img src="{{ $item->product_image ?? 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=100' }}" 
                                         alt="{{ $item->product_name }}"
                                         class="w-12 h-12 rounded-xl object-cover bg-slate-200 shrink-0 group-hover:scale-105 transition-transform duration-200 shadow-2xs">
                                    <div class="overflow-hidden min-w-0 flex-1">
                                        <h4 class="text-xs font-bold text-slate-800 group-hover:text-indigo-600 truncate transition-colors">
                                            {{ $item->product_name }}
                                        </h4>
                                        <div class="text-[11px] text-slate-500 mt-0.5">
                                            Qty: {{ $item->quantity }} @if($item->selected_size) &bull; Size: {{ $item->selected_size }} @endif
                                        </div>
                                        <div class="text-xs font-black text-slate-900 mt-0.5">৳{{ number_format($item->subtotal, 2) }}</div>
                                    </div>
                                </a>
                            @else
                                <div class="flex items-center gap-3 p-2.5 rounded-2xl bg-slate-50/80 border border-slate-100">
                                    <img src="{{ $item->product_image ?? 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=100' }}" 
                                         alt="{{ $item->product_name }}"
                                         class="w-12 h-12 rounded-xl object-cover bg-slate-200 shrink-0 shadow-2xs">
                                    <div class="overflow-hidden min-w-0 flex-1">
                                        <h4 class="text-xs font-bold text-slate-800 truncate">
                                            {{ $item->product_name }}
                                        </h4>
                                        <div class="text-[11px] text-slate-500 mt-0.5">
                                            Qty: {{ $item->quantity }} @if($item->selected_size) &bull; Size: {{ $item->selected_size }} @endif
                                        </div>
                                        <div class="text-xs font-black text-slate-900 mt-0.5">৳{{ number_format($item->subtotal, 2) }}</div>
                                    </div>
                                </div>
                            @endif
                        @endforeach
                    </div>

                    <!-- Payment & Actions Footer -->
                    <div class="pt-3 border-t border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs">
                        <div class="flex items-center gap-4 text-slate-500 flex-wrap">
                            <span>Payment: <strong class="text-slate-700 uppercase">{{ $order->payment_method }} ({{ $order->payment_channel ?? 'Advance' }})</strong></span>
                            <span>&bull;</span>
                            <span>Payment Status: <strong class="text-slate-700 capitalize">{{ str_replace('_', ' ', $order->payment_status) }}</strong></span>
                            @if($order->due_amount > 0)
                                <span>&bull;</span>
                                <span class="text-amber-700 font-bold">Due upon delivery: ৳{{ number_format($order->due_amount, 2) }}</span>
                            @endif
                        </div>

                        <!-- Cancellation Button (Section 4.14 Item 9) -->
                        @if($order->canBeCancelled())
                            <form action="{{ route('customer.orders.cancel', $order) }}" method="POST" onsubmit="return confirm('Are you sure you want to cancel this order? Note: If already paid, the product amount will be refunded excluding the non-refundable delivery charge.');">
                                @csrf
                                <button type="submit" class="text-rose-600 hover:text-rose-800 font-bold text-xs underline cursor-pointer">
                                    Cancel Order
                                </button>
                            </form>
                        @elseif($order->order_status === 'cancelled')
                            <div class="text-rose-600 font-semibold text-xs">
                                Order Cancelled @if($order->refund_amount > 0) &bull; Refund of ৳{{ number_format($order->refund_amount, 2) }} {{ $order->refund_status }} @endif
                            </div>
                        @endif
                    </div>
                </div>
            @endforeach

            <div class="mt-8 flex justify-center">
                {{ $orders->links() }}
            </div>
        </div>
    @endif
</div>
@endsection
