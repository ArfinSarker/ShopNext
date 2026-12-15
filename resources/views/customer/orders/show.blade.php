@extends('layouts.app')

@section('title', 'Order #' . $order->order_number . ' - ShopNext')

@section('content')
<div class="w-full">

    <!-- Unified Buyer Navigation Hub -->
    @include('partials.customer-nav')

    <!-- Back Button & Breadcrumb -->
    <div class="flex items-center justify-between mb-4">
        <a href="{{ route('customer.orders') }}" class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-xl bg-white hover:bg-slate-50 text-slate-700 hover:text-indigo-600 border border-slate-200/90 text-xs font-bold transition shadow-2xs hover:shadow-xs active:scale-[0.98] group">
            <svg class="w-3.5 h-3.5 text-slate-400 group-hover:text-indigo-600 group-hover:-translate-x-0.5 transition-all" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
            </svg>
            <span>Back to My Orders</span>
        </a>

        <a href="{{ route('orders.track', ['order_number' => $order->order_number]) }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-indigo-600 hover:text-indigo-800 transition group">
            <svg class="w-3.5 h-3.5 text-indigo-500 group-hover:scale-110 transition-transform" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z" />
                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z" />
            </svg>
            <span>Track on Live Radar</span>
            <svg class="w-3.5 h-3.5 text-indigo-500 group-hover:translate-x-0.5 transition-transform" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
            </svg>
        </a>
    </div>

    <!-- Premium Dark Order Header Card -->
    <div class="rounded-3xl bg-gradient-to-r from-slate-900 via-slate-800 to-indigo-950 text-white p-6 sm:p-8 shadow-sm border border-slate-800 mb-8 relative overflow-hidden">
        <!-- Background decorative ambient glow -->
        <div class="absolute -right-16 -top-16 w-64 h-64 bg-indigo-500/10 rounded-full blur-3xl pointer-events-none"></div>

        <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div>
                <div class="flex flex-wrap items-center gap-2 mb-2">
                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-lg bg-white/10 text-slate-300 font-mono text-xs font-bold border border-white/10">
                        <svg class="w-3 h-3 text-indigo-400" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5.25 8.25h13.5m-13.5 7.5h13.5m-1.5-12l-1.5 16.5m-7.5-16.5l-1.5 16.5" />
                        </svg>
                        <span>ORDER ID</span>
                    </span>
                    <span class="text-xs text-slate-400">
                        Placed on {{ $order->created_at->format('M d, Y \a\t h:i A') }}
                    </span>
                </div>

                <h1 class="text-2xl sm:text-3xl font-black text-white font-display tracking-tight flex items-center gap-2.5">
                    <span>#{{ $order->order_number }}</span>
                </h1>

                <div class="flex flex-wrap items-center gap-3 text-xs text-slate-300 mt-2 font-medium">
                    <span class="flex items-center gap-1.5">
                        <svg class="w-3.5 h-3.5 text-indigo-400" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                        </svg>
                        <span>Customer: <strong class="text-white">{{ $order->customer_name }}</strong></span>
                    </span>
                    <span>&bull;</span>
                    <span class="flex items-center gap-1.5">
                        <svg class="w-3.5 h-3.5 text-purple-400" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 002.25-2.25V6.75A2.25 2.25 0 0019.5 4.5h-15A2.25 2.25 0 002.25 6.75v10.5A2.25 2.25 0 004.5 19.5z" />
                        </svg>
                        <span>Payment: <strong class="text-white uppercase">{{ $order->payment_method }} ({{ $order->payment_channel ?? 'Standard' }})</strong></span>
                    </span>
                </div>
            </div>

            <!-- Total Amount & Status Badge -->
            <div class="flex items-center md:items-end justify-between md:justify-center flex-row md:flex-col gap-3 pt-4 md:pt-0 border-t md:border-t-0 border-slate-700/60">
                <div class="text-left md:text-right">
                    <span class="text-[11px] uppercase tracking-wider text-slate-400 font-bold block mb-0.5">Total Bill</span>
                    <div class="flex items-baseline gap-1 md:justify-end">
                        <span class="text-base sm:text-lg font-bold text-slate-400 select-none">৳</span>
                        <span class="text-2xl sm:text-3xl font-black text-white tracking-tight tabular-nums">{{ number_format($order->total_amount, 2) }}</span>
                    </div>
                </div>

                @php
                    $statusConfig = match($order->order_status) {
                        'pending' => ['badge' => 'bg-amber-500/20 text-amber-300 border border-amber-500/30', 'dot' => 'bg-amber-400'],
                        'confirmed', 'payment_verification' => ['badge' => 'bg-blue-500/20 text-blue-300 border border-blue-500/30', 'dot' => 'bg-blue-400'],
                        'processing' => ['badge' => 'bg-indigo-500/20 text-indigo-300 border border-indigo-500/30', 'dot' => 'bg-indigo-400'],
                        'shipped' => ['badge' => 'bg-purple-500/20 text-purple-300 border border-purple-500/30', 'dot' => 'bg-purple-400'],
                        'delivered' => ['badge' => 'bg-emerald-500 text-white shadow-xs', 'dot' => 'bg-white'],
                        'cancelled' => ['badge' => 'bg-rose-500/20 text-rose-300 border border-rose-500/30', 'dot' => 'bg-rose-400'],
                        default => ['badge' => 'bg-slate-500/20 text-slate-300 border border-slate-500/30', 'dot' => 'bg-slate-400'],
                    };
                @endphp
                <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full text-xs font-black uppercase tracking-wider {{ $statusConfig['badge'] }}">
                    <span class="w-2 h-2 rounded-full {{ $statusConfig['dot'] }} animate-pulse"></span>
                    <span>{{ str_replace('_', ' ', $order->order_status) }}</span>
                </span>
            </div>
        </div>
    </div>

    <!-- Live Order Tracking Stepper Timeline -->
    @if($order->order_status !== 'cancelled')
        @php
            $steps = [
                ['key' => 'pending', 'label' => 'Order Placed', 'desc' => 'Order logged in system'],
                ['key' => 'confirmed', 'label' => 'Confirmed', 'desc' => 'Stock & payment verified'],
                ['key' => 'processing', 'label' => 'Packing', 'desc' => 'Packed at verified shop'],
                ['key' => 'shipped', 'label' => 'In Transit', 'desc' => 'Handed over to courier'],
                ['key' => 'delivered', 'label' => 'Delivered', 'desc' => 'Delivered to doorstep'],
            ];
            $stepKeys = array_column($steps, 'key');
            $currentIndex = array_search($order->order_status, $stepKeys);
            if ($currentIndex === false) {
                $currentIndex = ($order->order_status === 'payment_verification') ? 1 : 0;
            }
        @endphp
        <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/90 shadow-2xs mb-8">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-xs font-extrabold uppercase tracking-wider text-slate-400 flex items-center gap-2">
                    <svg class="w-4 h-4 text-indigo-500" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z" />
                    </svg>
                    <span>Live Order Tracking Timeline</span>
                </h3>
                <span class="text-[11px] font-bold text-indigo-600 bg-indigo-50 border border-indigo-100 px-3 py-1 rounded-full">
                    Step {{ $currentIndex + 1 }} of {{ count($steps) }} &bull; {{ $steps[$currentIndex]['label'] }}
                </span>
            </div>

            <!-- Stepper Bar -->
            <div class="relative py-4 px-2 sm:px-6">
                <!-- Background Track Line -->
                <div class="absolute left-6 right-6 top-8 sm:top-9 h-1 bg-slate-100 -z-0"></div>
                <!-- Active Filled Track Line -->
                <div class="absolute left-6 top-8 sm:top-9 h-1 bg-gradient-to-r from-indigo-600 via-indigo-600 to-purple-600 transition-all duration-700 -z-0" 
                     style="width: calc({{ count($steps) > 1 ? ($currentIndex / (count($steps) - 1)) * 100 : 0 }}% - 24px);"></div>

                <div class="relative z-10 grid grid-cols-5 gap-2">
                    @foreach($steps as $idx => $step)
                        @php
                            $isComplete = $idx <= $currentIndex;
                            $isCurrent = $idx === $currentIndex;
                        @endphp
                        <div class="flex flex-col items-center text-center">
                            <div class="w-8 h-8 sm:w-10 sm:h-10 rounded-2xl flex items-center justify-center text-xs font-black transition-all duration-200 {{ $isComplete ? 'bg-gradient-to-br from-indigo-600 to-purple-600 text-white shadow-md shadow-indigo-600/30 ring-4 ring-indigo-100' : 'bg-slate-100 text-slate-400 border border-slate-200/80' }}">
                                @if($idx < $currentIndex)
                                    <svg class="w-4 h-4 text-white" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                                    </svg>
                                @else
                                    <span>{{ $idx + 1 }}</span>
                                @endif
                            </div>
                            <span class="text-xs font-bold mt-2.5 {{ $isCurrent ? 'text-indigo-600 font-black' : ($isComplete ? 'text-slate-900 font-extrabold' : 'text-slate-400') }}">
                                {{ $step['label'] }}
                            </span>
                            <span class="text-[10px] text-slate-400 mt-0.5 hidden sm:block">
                                {{ $step['desc'] }}
                            </span>
                        </div>
                    @endforeach
                </div>
            </div>

            @if($order->tracking_notes)
                <div class="mt-8 p-4 rounded-2xl bg-indigo-50/70 border border-indigo-100 text-xs text-indigo-900 flex items-start gap-3">
                    <div class="w-7 h-7 rounded-xl bg-indigo-600 text-white flex items-center justify-center shrink-0 shadow-2xs">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2.3" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z" />
                        </svg>
                    </div>
                    <div>
                        <div class="font-extrabold text-slate-900">Live Courier Dispatch Note:</div>
                        <p class="mt-0.5 font-medium text-slate-700 leading-relaxed">{{ $order->tracking_notes }}</p>
                    </div>
                </div>
            @endif
        </div>
    @else
        <!-- Order Cancelled Banner -->
        <div class="bg-rose-50 border border-rose-200 rounded-3xl p-6 mb-8 text-rose-900 shadow-2xs">
            <div class="flex items-center gap-2 font-extrabold text-sm mb-1 text-rose-800">
                <svg class="w-5 h-5 text-rose-600" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
                <span>Order Cancelled</span>
            </div>
            <p class="text-xs text-rose-700 font-medium">Reason: {{ $order->cancellation_reason ?? 'Cancelled by customer' }}</p>
            @if($order->refund_amount > 0)
                <div class="mt-3 p-3 rounded-2xl bg-white border border-rose-200 text-xs font-bold text-rose-900 flex items-center gap-2">
                    <svg class="w-4 h-4 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span>Refund Amount: ৳{{ number_format($order->refund_amount, 2) }} (Status: {{ ucfirst($order->refund_status) }}). Delivery charge of ৳{{ number_format($order->delivery_charge, 2) }} was excluded per platform policy.</span>
                </div>
            @endif
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 sm:gap-8 items-start">
        
        <!-- Left Column: Ordered Products Card (2 Cols) -->
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/90 shadow-2xs">
                <div class="flex items-center justify-between pb-5 border-b border-slate-100 mb-6">
                    <div>
                        <h2 class="text-lg font-black text-slate-900 font-display flex items-center gap-2">
                            <span>Ordered Products</span>
                            <span class="text-xs font-extrabold px-2.5 py-0.5 rounded-full bg-indigo-50 text-indigo-700 border border-indigo-100">
                                {{ $order->items->count() }}
                            </span>
                        </h2>
                        <p class="text-xs text-slate-500 font-medium mt-0.5">Click any product image or title to view item specifications</p>
                    </div>
                    <span class="px-3 py-1 rounded-xl text-xs font-bold bg-slate-100 text-slate-700">
                        {{ $order->items->sum('quantity') }} Total Units
                    </span>
                </div>

                <!-- Products List with Clickable Links -->
                <div class="space-y-4">
                    @foreach($order->items as $item)
                        @php
                            $productUrl = $item->product ? route('products.show', $item->product) : route('products.show', $item->product_id);
                        @endphp
                        
                        <div class="p-4 sm:p-5 rounded-2xl bg-slate-50/70 hover:bg-indigo-50/30 border border-slate-200/80 hover:border-indigo-200 transition-all duration-200 group">
                            <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                                
                                <!-- Product Clickable Area (Image + Info) -->
                                <a href="{{ $productUrl }}" 
                                   title="Click to view {{ $item->product_name }}"
                                   class="flex items-center gap-4 flex-1 min-w-0">
                                    <div class="relative shrink-0 overflow-hidden rounded-2xl border border-slate-200/80 bg-white p-1 shadow-2xs group-hover:scale-105 transition-transform duration-200">
                                        <img src="{{ $item->product_image ?? 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=150' }}" 
                                             alt="{{ $item->product_name }}"
                                             class="w-16 h-16 sm:w-20 sm:h-20 rounded-xl object-cover">
                                    </div>
                                    <div class="min-w-0 flex-1">
                                        <h3 class="font-extrabold text-sm sm:text-base text-slate-900 group-hover:text-indigo-600 transition-colors line-clamp-2">
                                            {{ $item->product_name }}
                                        </h3>
                                        <div class="flex items-center gap-2 text-xs text-slate-500 mt-1 flex-wrap">
                                            <span class="font-semibold text-slate-700">Qty: {{ $item->quantity }}</span>
                                            <span>&bull;</span>
                                            <span>Unit: <span class="font-bold text-slate-400 select-none mr-0.5">৳</span><span class="font-bold text-slate-800 tracking-tight tabular-nums">{{ number_format($item->unit_price, 2) }}</span></span>
                                            @if($item->selected_size)
                                                <span>&bull;</span>
                                                <span class="px-2 py-0.5 rounded-md bg-white border border-slate-200 text-slate-700 font-bold text-[11px]">
                                                    Size: {{ $item->selected_size }}
                                                </span>
                                            @endif
                                        </div>
                                        <div class="text-[11px] text-slate-400 mt-1 font-mono">
                                            SKU: {{ $item->product_sku ?? 'N/A' }}
                                        </div>
                                    </div>
                                </a>

                                <!-- Price & Action Button -->
                                <div class="text-right sm:self-center shrink-0 flex sm:flex-col items-center sm:items-end justify-between sm:justify-center w-full sm:w-auto pt-2 sm:pt-0 border-t sm:border-t-0 border-slate-100">
                                    <div class="text-base sm:text-lg font-black text-indigo-600 tracking-tight tabular-nums flex items-baseline justify-end gap-0.5">
                                        <span class="text-xs font-bold text-indigo-400 select-none">৳</span>
                                        <span>{{ number_format($item->subtotal, 2) }}</span>
                                    </div>
                                    <a href="{{ $productUrl }}" class="inline-flex items-center gap-1 text-[11px] font-bold text-indigo-600 hover:text-indigo-800 transition-colors mt-1 group-hover:underline">
                                        <span>View Product</span>
                                        <svg class="w-3 h-3 group-hover:translate-x-0.5 transition-transform" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                                        </svg>
                                    </a>
                                </div>
                            </div>

                            <!-- Review & Rating Section for Delivered Orders -->
                            @if($order->order_status === 'delivered')
                                @php
                                    $itemReviews = $order->reviews->where('product_id', $item->product_id)->where('user_id', auth()->id());
                                @endphp
                                <div class="bg-white rounded-2xl p-4 mt-3 border border-slate-200/80 shadow-2xs space-y-3">
                                    @if($itemReviews->isNotEmpty())
                                        <div class="flex flex-wrap items-center justify-between gap-2 pb-2 border-b border-slate-100">
                                            <div class="text-xs font-extrabold text-slate-900 flex items-center gap-1.5">
                                                <svg class="w-4 h-4 text-emerald-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                                                <span>Your Reviews for this item ({{ $itemReviews->count() }})</span>
                                            </div>
                                            <button type="button"
                                                    onclick="document.getElementById('add-review-form-{{ $item->id }}').classList.toggle('hidden')"
                                                    class="px-3 py-1 rounded-lg bg-indigo-50 hover:bg-indigo-100 text-indigo-700 font-bold text-[11px] border border-indigo-200 transition cursor-pointer">
                                                + Add Another Review
                                            </button>
                                        </div>

                                        <div class="space-y-2.5">
                                            @foreach($itemReviews as $rev)
                                                <div class="p-3 rounded-xl bg-slate-50/80 border border-slate-200/70">
                                                    <div class="flex flex-wrap items-center justify-between gap-2 mb-1.5">
                                                        <div class="text-amber-500 font-bold flex items-center gap-0.5 text-xs">
                                                            @for($i = 1; $i <= 5; $i++)
                                                                <svg class="w-3.5 h-3.5 {{ $i <= $rev->rating ? 'text-amber-400 fill-current' : 'text-slate-200 fill-current' }}" viewBox="0 0 20 20">
                                                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                                                </svg>
                                                            @endfor
                                                            <span class="ml-1 text-slate-700">({{ $rev->rating }}/5)</span>
                                                            <span class="ml-2 text-[10px] font-medium text-slate-400">{{ $rev->created_at->format('M d, Y') }}</span>
                                                        </div>

                                                        <div class="flex items-center gap-2 text-[11px]">
                                                            <button type="button"
                                                                    onclick="document.getElementById('edit-review-form-{{ $rev->id }}').classList.toggle('hidden')"
                                                                    class="font-bold text-indigo-600 hover:text-indigo-800 cursor-pointer">
                                                                Edit
                                                            </button>
                                                            <form action="{{ route('customer.reviews.delete', $rev) }}" method="POST" class="inline" data-confirm-title="Delete Review" data-confirm="Delete this review?" data-confirm-btn="Delete Review">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit" class="font-bold text-rose-600 hover:text-rose-800 cursor-pointer">Delete</button>
                                                            </form>
                                                        </div>
                                                    </div>
                                                    <p class="text-xs text-slate-600 italic">"{{ $rev->comment }}"</p>
                                                    @if(!empty($rev->image_urls))
                                                        <div class="flex flex-wrap gap-2 mt-2">
                                                            @foreach($rev->image_urls as $imgUrl)
                                                                <a href="{{ $imgUrl }}" target="_blank" class="block w-14 h-14 rounded-lg overflow-hidden border border-slate-200 bg-white">
                                                                    <img src="{{ $imgUrl }}" alt="Review photo" class="w-full h-full object-cover">
                                                                </a>
                                                            @endforeach
                                                        </div>
                                                    @endif

                                                    <!-- Inline Edit Form -->
                                                    <form id="edit-review-form-{{ $rev->id }}" action="{{ route('customer.reviews.submit') }}" method="POST" enctype="multipart/form-data" class="hidden mt-3 pt-3 border-t border-slate-200/80">
                                                        @csrf
                                                        <input type="hidden" name="review_id" value="{{ $rev->id }}">
                                                        <input type="hidden" name="product_id" value="{{ $item->product_id }}">
                                                        <input type="hidden" name="order_id" value="{{ $order->id }}">
                                                        <div class="flex items-center gap-2 mb-2">
                                                            <span class="text-xs text-slate-500 font-medium">Rating:</span>
                                                            <select name="rating" class="text-xs rounded-xl border border-slate-200 px-3 py-1 bg-white font-bold text-amber-600 focus:border-indigo-500 outline-none">
                                                                @for($r = 5; $r >= 1; $r--)
                                                                    <option value="{{ $r }}" {{ $rev->rating == $r ? 'selected' : '' }}>{{ $r }} {{ $r === 1 ? 'Star' : 'Stars' }}</option>
                                                                @endfor
                                                            </select>
                                                        </div>
                                                        <textarea name="comment" rows="2" required class="w-full text-xs p-2.5 rounded-xl border border-slate-200 outline-none focus:border-indigo-500 bg-white">{{ $rev->comment }}</textarea>
                                                        @if(!empty($rev->images))
                                                            <div class="mt-2">
                                                                <span class="block text-[11px] font-bold text-slate-500 mb-1">Check photos to remove:</span>
                                                                <div class="flex flex-wrap gap-2">
                                                                    @foreach($rev->images as $idx => $rawPath)
                                                                        @php $thumbUrl = $rev->image_urls[$idx] ?? ''; @endphp
                                                                        @if($thumbUrl)
                                                                            <label class="relative inline-flex flex-col items-center gap-1 p-1 rounded-lg border border-slate-200 bg-white cursor-pointer">
                                                                                <img src="{{ $thumbUrl }}" class="w-12 h-12 rounded object-cover">
                                                                                <span class="inline-flex items-center gap-1 text-[10px] text-rose-600 font-bold">
                                                                                    <input type="checkbox" name="remove_images[]" value="{{ $rawPath }}" class="rounded text-rose-600">
                                                                                    Remove
                                                                                </span>
                                                                            </label>
                                                                        @endif
                                                                    @endforeach
                                                                </div>
                                                            </div>
                                                        @endif
                                                        <div class="mt-2">
                                                            <label class="block text-[11px] font-bold text-slate-500 mb-1">Add Photos (Optional, max 4 total)</label>
                                                            <input type="file" name="images[]" multiple accept="image/*" class="block w-full text-[11px] text-slate-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 cursor-pointer">
                                                        </div>
                                                        <div class="flex items-center gap-2 mt-2">
                                                            <button type="submit" class="px-4 h-8 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white font-bold text-xs cursor-pointer">Save Changes</button>
                                                            <button type="button" onclick="document.getElementById('edit-review-form-{{ $rev->id }}').classList.add('hidden')" class="px-3 h-8 rounded-lg bg-slate-200 hover:bg-slate-300 text-slate-700 font-bold text-xs cursor-pointer">Cancel</button>
                                                        </div>
                                                    </form>
                                                </div>
                                            @endforeach
                                        </div>
                                    @endif

                                    <!-- Add New / Additional Review Form -->
                                    <form id="add-review-form-{{ $item->id }}" action="{{ route('customer.reviews.submit') }}" method="POST" enctype="multipart/form-data" class="{{ $itemReviews->isNotEmpty() ? 'hidden pt-2 border-t border-slate-100' : '' }}">
                                        @csrf
                                        <input type="hidden" name="product_id" value="{{ $item->product_id }}">
                                        <input type="hidden" name="order_id" value="{{ $order->id }}">
                                        <div class="text-xs font-extrabold text-slate-900 mb-2">
                                            {{ $itemReviews->isNotEmpty() ? 'Add Another Review for ' . $item->product_name : 'Rate & Review ' . $item->product_name }}
                                        </div>
                                        <div class="flex items-center gap-2 mb-2">
                                            <span class="text-xs text-slate-500 font-medium">Rating:</span>
                                            <select name="rating" class="text-xs rounded-xl border border-slate-200 px-3 py-1.5 bg-white font-bold text-amber-600 focus:border-indigo-500 outline-none">
                                                <option value="5">★★★★★ (5 Stars - Excellent)</option>
                                                <option value="4">★★★★☆ (4 Stars - Very Good)</option>
                                                <option value="3">★★★☆☆ (3 Stars - Average)</option>
                                                <option value="2">★★☆☆☆ (2 Stars - Below Expectation)</option>
                                                <option value="1">★☆☆☆☆ (1 Star - Poor)</option>
                                            </select>
                                        </div>
                                        <textarea name="comment" rows="2" required placeholder="Share your experience with this product..." class="w-full text-xs p-3 rounded-xl border border-slate-200 outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 transition"></textarea>
                                        <div class="mt-2">
                                            <label class="block text-[11px] font-bold text-slate-500 mb-1">Upload Product Photos (Optional, up to 4 images)</label>
                                            <input type="file" name="images[]" multiple accept="image/*" class="block w-full text-[11px] text-slate-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 cursor-pointer">
                                        </div>
                                        <button type="submit" class="mt-2.5 px-5 h-9 rounded-xl bg-indigo-600 hover:bg-indigo-700 active:bg-indigo-800 text-white font-bold text-xs shadow-sm hover:shadow transition-all flex items-center gap-1.5 cursor-pointer">
                                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4.5 12.75l6 6 9-13.5"/></svg>
                                            <span>Submit Review</span>
                                        </button>
                                    </form>
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Right Column: Bill Breakdown & Delivery Address (1 Col) -->
        <div class="lg:col-span-1 space-y-6">
            
            <!-- Financial Details Card -->
            <div class="bg-white rounded-3xl p-6 border border-slate-200/90 shadow-2xs">
                <h3 class="text-base font-black text-slate-900 font-display pb-3 border-b border-slate-100 flex items-center gap-2">
                    <svg class="w-4 h-4 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 002.25-2.25V6.75A2.25 2.25 0 0019.5 4.5h-15A2.25 2.25 0 002.25 6.75v10.5A2.25 2.25 0 004.5 19.5z" />
                    </svg>
                    <span>Payment &amp; Bill Breakdown</span>
                </h3>

                <div class="space-y-3 py-4 text-xs font-semibold text-slate-600 border-b border-slate-100">
                    <div class="flex justify-between items-center">
                        <span class="text-slate-500">Product Subtotal</span>
                        <span class="text-slate-900 font-bold tracking-tight tabular-nums"><span class="text-slate-400 font-semibold select-none mr-0.5">৳</span>{{ number_format($order->subtotal, 2) }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-slate-500">Delivery Charge</span>
                        <span class="text-slate-900 font-bold tracking-tight tabular-nums"><span class="text-slate-400 font-semibold select-none mr-0.5">৳</span>{{ number_format($order->delivery_charge, 2) }}</span>
                    </div>
                    @if($order->discount_amount > 0)
                        <div class="flex justify-between items-center text-emerald-600">
                            <span>Discount Voucher</span>
                            <span class="font-bold text-emerald-600 tracking-tight tabular-nums">-<span class="select-none mr-0.5">৳</span>{{ number_format($order->discount_amount, 2) }}</span>
                        </div>
                    @endif
                    <div class="flex justify-between items-center text-base font-black text-slate-900 pt-3 border-t border-slate-100">
                        <span>Total Amount</span>
                        <span class="text-indigo-600 text-lg font-black tracking-tight tabular-nums"><span class="text-sm font-bold text-indigo-400 select-none mr-0.5">৳</span>{{ number_format($order->total_amount, 2) }}</span>
                    </div>
                </div>

                <div class="space-y-2.5 py-4 text-xs">
                    <div class="flex justify-between items-center">
                        <span class="text-slate-400 font-medium">Payment Method:</span>
                        <span class="font-bold uppercase text-slate-800 px-2.5 py-0.5 rounded-lg bg-slate-100">{{ $order->payment_method }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-slate-400 font-medium">Channel / Card:</span>
                        <span class="font-bold text-slate-800">{{ $order->payment_channel ?? 'Standard COD / Wallet' }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-slate-400 font-medium">Advance Paid:</span>
                        <span class="font-bold text-emerald-600 tracking-tight tabular-nums"><span class="font-semibold select-none mr-0.5">৳</span>{{ number_format($order->advance_paid, 2) }}</span>
                    </div>
                    @if($order->due_amount > 0)
                        <div class="flex justify-between items-center p-3 rounded-2xl bg-amber-50/90 border border-amber-200/80 text-amber-950 font-bold mt-2 shadow-2xs">
                            <span class="text-xs">Amount Due on Delivery:</span>
                            <span class="text-sm font-black text-amber-950 tracking-tight tabular-nums"><span class="text-xs font-bold text-amber-700/80 select-none mr-0.5">৳</span>{{ number_format($order->due_amount, 2) }}</span>
                        </div>
                    @else
                        <div class="flex justify-between items-center p-3 rounded-2xl bg-emerald-50 border border-emerald-200/80 text-emerald-950 font-bold mt-2 shadow-2xs">
                            <span class="text-xs">Payment Status:</span>
                            <span class="text-xs font-black uppercase text-emerald-700">Fully Paid</span>
                        </div>
                    @endif
                </div>

                <!-- Cancel Button -->
                @if($order->canBeCancelled())
                    <form action="{{ route('customer.orders.cancel', $order) }}" method="POST" data-confirm-title="Cancel Order" data-confirm="Are you sure you want to cancel this order? If already paid online, product cost will be refunded excluding the non-refundable delivery charge." data-confirm-btn="Cancel Order" class="mt-4 pt-4 border-t border-slate-100">
                        @csrf
                        <button type="submit" class="w-full h-11 px-4 rounded-xl border border-rose-200/90 bg-rose-50/50 hover:bg-rose-100/80 text-rose-700 text-xs font-bold transition-all flex items-center justify-center gap-2 cursor-pointer shadow-2xs hover:shadow-xs active:scale-[0.98]">
                            <svg class="w-4 h-4 text-rose-500" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                            <span>Cancel This Order</span>
                        </button>
                    </form>
                @endif
            </div>

            <!-- Delivery Address Card -->
            <div class="bg-white rounded-3xl p-6 border border-slate-200/90 shadow-2xs">
                <h3 class="text-base font-black text-slate-900 font-display pb-3 border-b border-slate-100 flex items-center gap-2">
                    <svg class="w-4 h-4 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z" />
                    </svg>
                    <span>Delivery Address</span>
                </h3>
                <div class="text-xs text-slate-600 space-y-2.5 mt-4">
                    <div class="font-extrabold text-slate-900 text-sm flex items-center gap-2">
                        <span>{{ $order->customer_name }}</span>
                        <span class="px-2 py-0.5 rounded-md bg-slate-100 text-slate-600 text-[10px] font-bold">Recipient</span>
                    </div>
                    <div class="leading-relaxed bg-slate-50 p-3 rounded-xl border border-slate-100 text-slate-700">
                        {{ $order->shipping_address }}
                    </div>
                    <div class="text-slate-700 font-medium">
                        {{ $order->shipping_city }} @if($order->shipping_postal_code) &bull; Postal Code: {{ $order->shipping_postal_code }} @endif
                    </div>
                    <div class="pt-2 border-t border-slate-100 space-y-1.5">
                        <div class="flex items-center gap-2 text-slate-500">
                            <span>Phone:</span>
                            <strong class="text-slate-800 font-mono">{{ $order->customer_phone }}</strong>
                        </div>
                        <div class="flex items-center gap-2 text-slate-500">
                            <span>Email:</span>
                            <strong class="text-slate-800">{{ $order->customer_email }}</strong>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Need Assistance Card -->
            <div class="rounded-3xl p-5 bg-gradient-to-br from-indigo-50/60 to-purple-50/60 border border-indigo-100/80 shadow-2xs">
                <div class="flex items-center gap-2.5 mb-2">
                    <div class="w-7 h-7 rounded-lg bg-indigo-600 text-white flex items-center justify-center shrink-0">
                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9.879 7.519c1.171-1.025 3.071-1.025 4.242 0 1.172 1.025 1.172 2.687 0 3.712-.203.179-.43.326-.67.442-.745.361-1.45.999-1.45 1.827v.75M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9 5.25h.008v.008H12v-.008z" />
                        </svg>
                    </div>
                    <span class="text-xs font-black text-slate-900">Need Help with this Order?</span>
                </div>
                <p class="text-[11px] text-slate-600 leading-relaxed mb-3">
                    Have questions about package delivery or need to update shipping instructions?
                </p>
                <div class="flex items-center gap-2">
                    <a href="{{ route('orders.track', ['order_number' => $order->order_number]) }}" class="flex-1 py-2 px-3 rounded-xl bg-white hover:bg-indigo-600 hover:text-white text-indigo-700 text-xs font-bold text-center border border-indigo-200 transition-all shadow-2xs">
                        Public Tracker
                    </a>
                    <a href="mailto:{{ $siteSettings['contact_email'] ?? 'support@shopnext.com' }}?subject={{ rawurlencode('Support Request for Order #' . $order->order_number) }}&body={{ rawurlencode('Hello Support Team,' . "\n\n" . 'I need help regarding my order #' . $order->order_number . '.' . "\n\n" . 'Thank you.') }}" class="flex-1 py-2 px-3 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold text-center transition-all shadow-2xs">
                        Contact Support
                    </a>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
