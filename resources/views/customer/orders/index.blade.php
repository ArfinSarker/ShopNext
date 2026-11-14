@extends('layouts.app')

@section('title', 'My Orders - ShopNext')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
        <div>
            <h1 class="text-2xl sm:text-3xl font-black text-slate-900 font-display">My Orders</h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">Track and manage your order history</p>
        </div>
        <a href="{{ route('customer.profile') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-xs font-bold text-slate-700 transition">
            <span>⚙️ Edit Profile</span>
        </a>
    </div>

    <!-- Status Filter Tabs (Section 4.14) -->
    <div class="flex flex-wrap items-center gap-2 mb-6 border-b border-slate-200 pb-4">
        <a href="{{ route('customer.orders') }}" class="px-4 py-2 rounded-xl text-xs font-bold transition {{ !$status ? 'bg-indigo-600 text-white shadow-xs' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
            All Orders ({{ $counts['all'] }})
        </a>
        <a href="{{ route('customer.orders', ['status' => 'pending']) }}" class="px-4 py-2 rounded-xl text-xs font-bold transition {{ $status === 'pending' ? 'bg-indigo-600 text-white shadow-xs' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
            Pending ({{ $counts['pending'] }})
        </a>
        <a href="{{ route('customer.orders', ['status' => 'confirmed']) }}" class="px-4 py-2 rounded-xl text-xs font-bold transition {{ $status === 'confirmed' ? 'bg-indigo-600 text-white shadow-xs' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
            Confirmed ({{ $counts['confirmed'] }})
        </a>
        <a href="{{ route('customer.orders', ['status' => 'delivered']) }}" class="px-4 py-2 rounded-xl text-xs font-bold transition {{ $status === 'delivered' ? 'bg-indigo-600 text-white shadow-xs' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
            Delivered ({{ $counts['delivered'] }})
        </a>
        <a href="{{ route('customer.orders', ['status' => 'cancelled']) }}" class="px-4 py-2 rounded-xl text-xs font-bold transition {{ $status === 'cancelled' ? 'bg-indigo-600 text-white shadow-xs' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
            Cancelled ({{ $counts['cancelled'] }})
        </a>
    </div>

    @if($orders->isEmpty())
        <div class="bg-white rounded-3xl p-12 text-center border border-slate-200 shadow-sm max-w-md mx-auto">
            <div class="text-4xl mb-3">📦</div>
            <h3 class="text-base font-bold text-slate-900 mb-1">No Orders Found</h3>
            <p class="text-xs text-slate-500 mb-4">You have no orders matching the selected filter.</p>
            <a href="{{ route('products.index') }}" class="inline-flex px-5 py-2.5 rounded-xl bg-indigo-600 text-white text-xs font-bold hover:bg-indigo-700 transition">
                Start Shopping
            </a>
        </div>
    @else
        <div class="space-y-4">
            @foreach($orders as $order)
                <div class="bg-white rounded-3xl p-6 border border-slate-200 shadow-xs hover:border-indigo-200 transition">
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
                            <a href="{{ route('customer.orders.show', $order) }}" class="px-4 py-1.5 rounded-xl bg-indigo-50 hover:bg-indigo-100 text-indigo-700 text-xs font-bold transition">
                                View Details &rarr;
                            </a>
                        </div>
                    </div>

                    <!-- Items Preview -->
                    <div class="py-4 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
                        @foreach($order->items as $item)
                            <div class="flex items-center gap-3 p-2 rounded-xl bg-slate-50 border border-slate-100">
                                <img src="{{ $item->product_image ?? 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=100' }}" class="w-12 h-12 rounded-lg object-cover bg-slate-200">
                                <div class="overflow-hidden">
                                    <h4 class="text-xs font-bold text-slate-800 truncate">{{ $item->product_name }}</h4>
                                    <div class="text-[11px] text-slate-500">
                                        Qty: {{ $item->quantity }} @if($item->selected_size) &bull; Size: {{ $item->selected_size }} @endif
                                    </div>
                                    <div class="text-xs font-black text-slate-900 mt-0.5">৳{{ number_format($item->subtotal, 2) }}</div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Payment & Actions Footer -->
                    <div class="pt-3 border-t border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs">
                        <div class="flex items-center gap-4 text-slate-500">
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
                                <button type="submit" class="text-rose-600 hover:text-rose-800 font-bold text-xs underline">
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

            <div class="mt-6">
                {{ $orders->links() }}
            </div>
        </div>
    @endif
</div>
@endsection
