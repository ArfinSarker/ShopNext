@extends('layouts.app')

@section('title', 'My Orders - ShopNext')

@section('content')
<div class="w-full">

    <!-- Unified Buyer Navigation Hub -->
    @include('partials.customer-nav')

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
    <div class="grid grid-cols-2 sm:grid-cols-5 gap-1.5 mb-6 bg-white p-1.5 sm:p-2 rounded-2xl border border-slate-200/90 shadow-xs">
        <a href="{{ route('customer.orders') }}" class="h-10 px-3 rounded-xl text-xs transition-all duration-200 flex items-center justify-center gap-2 active:scale-[0.98] {{ !$status ? 'bg-indigo-600 text-white font-extrabold shadow-sm shadow-indigo-600/25 border border-indigo-600' : 'bg-slate-50 text-slate-700 hover:text-indigo-600 hover:bg-indigo-50/70 font-bold border border-slate-200/80' }}">
            <span>All Orders</span>
            <span class="px-2 py-0.5 rounded-full text-[10px] font-black {{ !$status ? 'bg-white/20 text-white' : 'bg-slate-200/80 text-slate-700' }}">{{ $counts['all'] }}</span>
        </a>
        <a href="{{ route('customer.orders', ['status' => 'pending']) }}" class="h-10 px-3 rounded-xl text-xs transition-all duration-200 flex items-center justify-center gap-2 active:scale-[0.98] {{ $status === 'pending' ? 'bg-amber-600 text-white font-extrabold shadow-sm shadow-amber-600/25 border border-amber-600' : 'bg-slate-50 text-slate-700 hover:text-amber-600 hover:bg-amber-50/70 font-bold border border-slate-200/80' }}">
            <span>Pending</span>
            <span class="px-2 py-0.5 rounded-full text-[10px] font-black {{ $status === 'pending' ? 'bg-white/20 text-white' : 'bg-slate-200/80 text-slate-700' }}">{{ $counts['pending'] }}</span>
        </a>
        <a href="{{ route('customer.orders', ['status' => 'confirmed']) }}" class="h-10 px-3 rounded-xl text-xs transition-all duration-200 flex items-center justify-center gap-2 active:scale-[0.98] {{ $status === 'confirmed' ? 'bg-blue-600 text-white font-extrabold shadow-sm shadow-blue-600/25 border border-blue-600' : 'bg-slate-50 text-slate-700 hover:text-blue-600 hover:bg-blue-50/70 font-bold border border-slate-200/80' }}">
            <span>Confirmed</span>
            <span class="px-2 py-0.5 rounded-full text-[10px] font-black {{ $status === 'confirmed' ? 'bg-white/20 text-white' : 'bg-slate-200/80 text-slate-700' }}">{{ $counts['confirmed'] }}</span>
        </a>
        <a href="{{ route('customer.orders', ['status' => 'delivered']) }}" class="h-10 px-3 rounded-xl text-xs transition-all duration-200 flex items-center justify-center gap-2 active:scale-[0.98] {{ $status === 'delivered' ? 'bg-emerald-600 text-white font-extrabold shadow-sm shadow-emerald-600/25 border border-emerald-600' : 'bg-slate-50 text-slate-700 hover:text-emerald-600 hover:bg-emerald-50/70 font-bold border border-slate-200/80' }}">
            <span>Delivered</span>
            <span class="px-2 py-0.5 rounded-full text-[10px] font-black {{ $status === 'delivered' ? 'bg-white/20 text-white' : 'bg-slate-200/80 text-slate-700' }}">{{ $counts['delivered'] }}</span>
        </a>
        <a href="{{ route('customer.orders', ['status' => 'cancelled']) }}" class="col-span-2 sm:col-span-1 h-10 px-3 rounded-xl text-xs transition-all duration-200 flex items-center justify-center gap-2 active:scale-[0.98] {{ $status === 'cancelled' ? 'bg-rose-600 text-white font-extrabold shadow-sm shadow-rose-600/25 border border-rose-600' : 'bg-slate-50 text-slate-700 hover:text-rose-600 hover:bg-rose-50/70 font-bold border border-slate-200/80' }}">
            <span>Cancelled</span>
            <span class="px-2 py-0.5 rounded-full text-[10px] font-black {{ $status === 'cancelled' ? 'bg-white/20 text-white' : 'bg-slate-200/80 text-slate-700' }}">{{ $counts['cancelled'] }}</span>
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
                    @php
                        $itemCount = $order->items->count();
                        $itemsGridClass = $itemCount === 1
                            ? 'grid-cols-1'
                            : ($itemCount === 2 ? 'grid-cols-1 md:grid-cols-2' : 'grid-cols-1 md:grid-cols-2 lg:grid-cols-3');
                    @endphp
                    <div class="py-4 grid {{ $itemsGridClass }} gap-3">
                        @foreach($order->items as $item)
                            @php
                                $itemInner = '
                                    <img src="' . e($item->product_image ?? 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=160') . '"
                                         alt="' . e($item->product_name) . '"
                                         class="w-14 h-14 sm:w-16 sm:h-16 rounded-xl object-cover bg-slate-200 shrink-0 group-hover:scale-105 transition-transform duration-200 shadow-2xs">
                                    <div class="min-w-0 flex-1 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                                        <div class="min-w-0">
                                            <h4 class="text-xs sm:text-sm font-extrabold text-slate-900 group-hover:text-indigo-600 leading-snug transition-colors">
                                                ' . e($item->product_name) . '
                                            </h4>
                                            <div class="flex flex-wrap items-center gap-2 text-[11px] text-slate-500 mt-1 font-medium">
                                                <span class="px-2 py-0.5 rounded-md bg-white border border-slate-200/80 font-bold text-slate-700">Qty: ' . e($item->quantity) . '</span>
                                                ' . ($item->selected_size ? '<span class="px-2 py-0.5 rounded-md bg-indigo-50 border border-indigo-200/70 font-bold text-indigo-700">Size: ' . e($item->selected_size) . '</span>' : '') . '
                                                <span>Unit: ৳' . number_format($item->unit_price ?? ($item->subtotal / max(1, $item->quantity)), 2) . '</span>
                                            </div>
                                        </div>
                                        <div class="sm:text-right shrink-0">
                                            <span class="text-sm font-black text-slate-900 font-display">৳' . number_format($item->subtotal, 2) . '</span>
                                        </div>
                                    </div>
                                ';
                            @endphp
                            @if($item->product)
                                <a href="{{ route('products.show', $item->product) }}"
                                   title="Click to view {{ $item->product_name }}"
                                   class="flex items-center gap-3.5 p-3 sm:p-3.5 rounded-2xl bg-slate-50/80 hover:bg-indigo-50/60 border border-slate-200/70 hover:border-indigo-300 transition-all duration-200 group">
                                    {!! $itemInner !!}
                                </a>
                            @else
                                <div class="flex items-center gap-3.5 p-3 sm:p-3.5 rounded-2xl bg-slate-50/80 border border-slate-200/70">
                                    {!! $itemInner !!}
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
                            <form action="{{ route('customer.orders.cancel', $order) }}" method="POST" class="m-0 shrink-0" data-confirm-title="Cancel Order" data-confirm="Are you sure you want to cancel this order? Note: If already paid, the product amount will be refunded excluding the non-refundable delivery charge." data-confirm-btn="Cancel Order">
                                @csrf
                                <button type="submit" class="h-9 px-3.5 rounded-xl bg-rose-50 hover:bg-rose-600 text-rose-600 hover:text-white border border-rose-200 hover:border-rose-600 font-bold text-xs transition-all inline-flex items-center gap-1.5 shadow-2xs cursor-pointer active:scale-[0.98]">
                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2.3" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9.75 9.75l4.5 4.5m0-4.5l-4.5 4.5M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    <span>Cancel Order</span>
                                </button>
                            </form>
                        @elseif($order->order_status === 'cancelled')
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-xl bg-rose-50 text-rose-600 border border-rose-200 font-bold text-xs">
                                Order Cancelled @if($order->refund_amount > 0) &bull; Refund of ৳{{ number_format($order->refund_amount, 2) }} {{ $order->refund_status }} @endif
                            </span>
                        @endif
                    </div>
                </div>
            @endforeach

            <div class="mt-8">
                {{ $orders->links() }}
            </div>
        </div>
    @endif
</div>
@endsection
