@extends('layouts.app')

@section('title', 'Order #' . $order->order_number . ' - ShopNext')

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

    <!-- Page Header & Status -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
        <div>
            <div class="flex items-center gap-2 mb-2">
                <a href="{{ route('customer.orders') }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-white hover:bg-slate-50 text-slate-700 hover:text-indigo-600 border border-slate-200/90 text-xs font-bold transition shadow-2xs hover:shadow-xs active:scale-[0.98] group">
                    <svg class="w-3.5 h-3.5 text-slate-400 group-hover:text-indigo-600 group-hover:-translate-x-0.5 transition-all" fill="none" viewBox="0 0 24 24" stroke-width="2.3" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
                    </svg>
                    <span>Back to My Orders</span>
                </a>
            </div>

            <h1 class="text-2xl sm:text-3xl font-black text-slate-900 font-display tracking-tight">
                Order #{{ $order->order_number }}
            </h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1 font-medium">
                Placed on {{ $order->created_at->format('M d, Y \a\t h:i A') }}
            </p>
        </div>

        <div class="flex items-center gap-3">
            @php
                $statusColors = [
                    'pending' => 'bg-amber-50 text-amber-700 border border-amber-200',
                    'payment_verification' => 'bg-indigo-50 text-indigo-700 border border-indigo-200',
                    'confirmed' => 'bg-emerald-50 text-emerald-700 border border-emerald-200',
                    'processing' => 'bg-blue-50 text-blue-700 border border-blue-200',
                    'shipped' => 'bg-purple-50 text-purple-700 border border-purple-200',
                    'delivered' => 'bg-emerald-600 text-white shadow-sm shadow-emerald-600/30',
                    'cancelled' => 'bg-rose-50 text-rose-700 border border-rose-200',
                    'returned_refunded' => 'bg-slate-100 text-slate-700 border border-slate-200',
                ];
            @endphp
            <span class="inline-flex items-center gap-1.5 px-4 py-1.5 rounded-full text-xs font-black uppercase tracking-wider {{ $statusColors[$order->order_status] ?? 'bg-slate-100 text-slate-800' }}">
                <span class="w-2 h-2 rounded-full {{ in_array($order->order_status, ['confirmed', 'delivered']) ? 'bg-emerald-500' : ($order->order_status === 'cancelled' ? 'bg-rose-500' : 'bg-amber-500') }}"></span>
                <span>{{ str_replace('_', ' ', $order->order_status) }}</span>
            </span>
        </div>
    </div>

    <!-- Order Tracking Progress Bar (Section 4.15) -->
    @if($order->order_status !== 'cancelled')
        @php
            $steps = ['pending', 'confirmed', 'processing', 'shipped', 'delivered'];
            $currentIndex = array_search($order->order_status, $steps);
            if ($currentIndex === false) {
                $currentIndex = 1; // default to confirmed if payment_verification
            }
        @endphp
        <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/90 shadow-2xs mb-8">
            <h3 class="text-xs font-extrabold uppercase tracking-wider text-slate-400 mb-6 flex items-center gap-2">
                <svg class="w-4 h-4 text-indigo-500" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 01-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h1.125c.621 0 1.125-.504 1.125-1.125V14.25m-18 0h18" />
                </svg>
                <span>Live Order Tracking Timeline</span>
            </h3>

            <div class="relative flex items-center justify-between px-2 sm:px-6">
                <!-- Background track -->
                <div class="absolute left-6 right-6 top-4 sm:top-5 h-1 bg-slate-100 -z-0"></div>
                <div class="absolute left-6 top-4 sm:top-5 h-1 bg-gradient-to-r from-indigo-600 via-indigo-600 to-purple-600 transition-all duration-500 -z-0" 
                     style="width: calc({{ ($currentIndex / (count($steps) - 1)) * 100 }}% - 24px);"></div>

                @foreach($steps as $idx => $step)
                    @php $isDone = $idx <= $currentIndex; @endphp
                    <div class="relative z-10 flex flex-col items-center">
                        <div class="w-8 h-8 sm:w-10 sm:h-10 rounded-2xl flex items-center justify-center text-xs font-black transition-all duration-200 {{ $isDone ? 'bg-gradient-to-br from-indigo-600 to-purple-600 text-white shadow-md shadow-indigo-600/30' : 'bg-slate-100 text-slate-400 border border-slate-200/80' }}">
                            @if($idx < $currentIndex)
                                <svg class="w-4 h-4 text-white" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                                </svg>
                            @else 
                                <span>{{ $idx + 1 }}</span>
                            @endif
                        </div>
                        <span class="text-[10px] sm:text-[11px] font-bold uppercase tracking-wider mt-2.5 {{ $isDone ? 'text-indigo-600 font-black' : 'text-slate-400' }}">
                            {{ ucfirst($step) }}
                        </span>
                    </div>
                @endforeach
            </div>

            @if($order->tracking_notes)
                <div class="mt-8 p-4 rounded-2xl bg-indigo-50/70 border border-indigo-100 text-xs text-indigo-900 flex items-start gap-3">
                    <div class="w-6 h-6 rounded-lg bg-indigo-600 text-white flex items-center justify-center shrink-0">
                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z"/></svg>
                    </div>
                    <div>
                        <div class="font-bold text-slate-900">Courier Tracking Updates:</div>
                        <p class="mt-0.5 text-slate-600 font-medium">{{ $order->tracking_notes }}</p>
                    </div>
                </div>
            @endif
        </div>
    @else
        <div class="bg-rose-50 border border-rose-200 rounded-3xl p-6 mb-8 text-rose-900 shadow-2xs">
            <div class="flex items-center gap-2 font-bold text-sm mb-1">
                <svg class="w-5 h-5 text-rose-600" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
                <span>Order Cancelled</span>
            </div>
            <p class="text-xs text-rose-700 font-medium">Reason: {{ $order->cancellation_reason ?? 'Cancelled by customer' }}</p>
            @if($order->refund_amount > 0)
                <p class="text-xs font-bold text-rose-800 mt-2">
                    Refund Amount: ৳{{ number_format($order->refund_amount, 2) }} (Status: {{ ucfirst($order->refund_status) }}). Delivery charge of ৳{{ number_format($order->delivery_charge, 2) }} was excluded per platform policy.
                </p>
            @endif
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 sm:gap-8 items-start">
        
        <!-- Left Column: Ordered Products Card (2 Cols) -->
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/90 shadow-2xs">
                <div class="flex items-center justify-between pb-5 border-b border-slate-100 mb-6">
                    <div>
                        <h2 class="text-lg font-black text-slate-900 font-display">
                            Ordered Products ({{ $order->items->count() }})
                        </h2>
                        <p class="text-xs text-slate-500 font-medium mt-0.5">Click any product image or title to view full item specifications</p>
                    </div>
                    <span class="px-2.5 py-1 rounded-xl text-xs font-bold bg-slate-100 text-slate-700">
                        {{ $order->items->sum('quantity') }} Total Units
                    </span>
                </div>

                <!-- Products List with Clickable Links -->
                <div class="space-y-4">
                    @foreach($order->items as $item)
                        @php
                            $productUrl = $item->product ? route('products.show', $item->product) : route('products.show', $item->product_id);
                        @endphp
                        
                        <div class="p-4 rounded-2xl bg-slate-50/70 hover:bg-indigo-50/40 border border-slate-100 hover:border-indigo-200 transition-all duration-200 group">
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
                                            <span>Unit: ৳{{ number_format($item->unit_price, 2) }}</span>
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
                                    <div class="text-base sm:text-lg font-black text-indigo-600">
                                        ৳{{ number_format($item->subtotal, 2) }}
                                    </div>
                                    <a href="{{ $productUrl }}" class="inline-flex items-center gap-1 text-[11px] font-bold text-indigo-600 hover:text-indigo-800 transition-colors mt-1 group-hover:underline">
                                        <span>View Product</span>
                                        <svg class="w-3 h-3 group-hover:translate-x-0.5 transition-transform" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                                        </svg>
                                    </a>
                                </div>
                            </div>

                            <!-- Review & Rating Section for Delivered Orders (Section 4.16) -->
                            @if($order->order_status === 'delivered')
                                @php
                                    $existingReview = $order->reviews->where('product_id', $item->product_id)->first();
                                @endphp
                                <div class="bg-white rounded-2xl p-4 mt-3 border border-slate-200/80 shadow-2xs">
                                    @if($existingReview)
                                        <div class="flex items-center justify-between text-xs mb-1">
                                            <div class="font-extrabold text-slate-900 flex items-center gap-1.5">
                                                <svg class="w-4 h-4 text-emerald-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                                                <span>Your Review for this item</span>
                                            </div>
                                            <div class="text-amber-500 font-bold flex items-center gap-0.5">
                                                @for($i = 1; $i <= 5; $i++)
                                                    <svg class="w-3.5 h-3.5 {{ $i <= $existingReview->rating ? 'text-amber-400 fill-current' : 'text-slate-200 fill-current' }}" viewBox="0 0 20 20">
                                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                                    </svg>
                                                @endfor
                                                <span class="ml-1 text-slate-700">({{ $existingReview->rating }}/5)</span>
                                            </div>
                                        </div>
                                        <p class="text-xs text-slate-600 italic">"{{ $existingReview->comment }}"</p>
                                    @else
                                        <form action="{{ route('customer.reviews.submit') }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="product_id" value="{{ $item->product_id }}">
                                            <input type="hidden" name="order_id" value="{{ $order->id }}">
                                            <div class="text-xs font-extrabold text-slate-900 mb-2">Rate &amp; Review {{ $item->product_name }}</div>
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
                                            <button type="submit" class="mt-2.5 px-5 h-9 rounded-xl bg-indigo-600 hover:bg-indigo-700 active:bg-indigo-800 text-white font-bold text-xs shadow-sm hover:shadow transition-all flex items-center gap-1.5 cursor-pointer">
                                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4.5 12.75l6 6 9-13.5"/></svg>
                                                <span>Submit Review</span>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Right Column: Bill Breakdown & Delivery Address (1 Col) -->
        <div class="lg:col-span-1 space-y-6">
            
            <!-- Financial Details Card (Section 4.10) -->
            <div class="bg-white rounded-3xl p-6 border border-slate-200/90 shadow-2xs">
                <h3 class="text-base font-black text-slate-900 font-display pb-3 border-b border-slate-100">
                    Payment &amp; Bill Breakdown
                </h3>

                <div class="space-y-3 py-4 text-xs font-semibold text-slate-600 border-b border-slate-100">
                    <div class="flex justify-between items-center">
                        <span class="text-slate-500">Product Subtotal</span>
                        <span class="text-slate-900 font-bold">৳{{ number_format($order->subtotal, 2) }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-slate-500">Delivery Charge</span>
                        <span class="text-slate-900 font-bold">৳{{ number_format($order->delivery_charge, 2) }}</span>
                    </div>
                    @if($order->discount_amount > 0)
                        <div class="flex justify-between items-center text-emerald-600">
                            <span>Discount Voucher</span>
                            <span class="font-bold">-৳{{ number_format($order->discount_amount, 2) }}</span>
                        </div>
                    @endif
                    <div class="flex justify-between items-center text-base font-black text-slate-900 pt-3 border-t border-slate-100">
                        <span>Total Amount</span>
                        <span class="text-indigo-600 text-lg">৳{{ number_format($order->total_amount, 2) }}</span>
                    </div>
                </div>

                <div class="space-y-2.5 py-4 text-xs">
                    <div class="flex justify-between items-center">
                        <span class="text-slate-400 font-medium">Payment Method:</span>
                        <span class="font-bold uppercase text-slate-800 px-2 py-0.5 rounded-lg bg-slate-100">{{ $order->payment_method }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-slate-400 font-medium">Channel / Card:</span>
                        <span class="font-bold text-slate-800">{{ $order->payment_channel ?? 'Advance Fee' }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-slate-400 font-medium">Advance Paid:</span>
                        <span class="font-bold text-emerald-600">৳{{ number_format($order->advance_paid, 2) }}</span>
                    </div>
                    @if($order->due_amount > 0)
                        <div class="flex justify-between items-center p-3 rounded-2xl bg-amber-50/80 border border-amber-200/80 text-amber-950 font-bold mt-2">
                            <span>Amount Due on Delivery:</span>
                            <span class="text-sm font-black">৳{{ number_format($order->due_amount, 2) }}</span>
                        </div>
                    @endif
                </div>

                <!-- Cancel Button -->
                @if($order->canBeCancelled())
                    <form action="{{ route('customer.orders.cancel', $order) }}" method="POST" onsubmit="return confirm('Are you sure you want to cancel this order? If already paid online, product cost will be refunded excluding the non-refundable delivery charge.');" class="mt-4 pt-4 border-t border-slate-100">
                        @csrf
                        <button type="submit" class="w-full h-11 px-4 rounded-xl border border-rose-200 text-rose-600 hover:bg-rose-50 hover:border-rose-300 text-xs font-bold transition-all flex items-center justify-center gap-2 cursor-pointer active:scale-[0.98]">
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
                <div class="text-xs text-slate-600 space-y-2 mt-4">
                    <div class="font-extrabold text-slate-900 text-sm">{{ $order->customer_name }}</div>
                    <div class="leading-relaxed">{{ $order->shipping_address }}</div>
                    <div>{{ $order->shipping_city }} @if($order->shipping_postal_code) - {{ $order->shipping_postal_code }} @endif</div>
                    <div class="pt-2 border-t border-slate-100 space-y-1.5">
                        <div class="flex items-center gap-2 text-slate-500">
                            <span>Phone:</span>
                            <strong class="text-slate-800">{{ $order->customer_phone }}</strong>
                        </div>
                        <div class="flex items-center gap-2 text-slate-500">
                            <span>Email:</span>
                            <strong class="text-slate-800">{{ $order->customer_email }}</strong>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
