@extends('layouts.app')

@section('title', 'Track Order Status - ShopNext')

@section('content')
<div class="w-full">
    @if(auth()->check() && auth()->user()->isCustomer())
        <!-- Unified Buyer Navigation Hub -->
        @include('partials.customer-nav')
    @endif

    <!-- Hero Header -->
    <div class="text-center max-w-2xl mx-auto mb-8">
        <div class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full text-xs font-bold bg-indigo-50 text-indigo-700 border border-indigo-200/80 shadow-2xs mb-3">
            <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
            <span>Live Order Telemetry</span>
        </div>
        <h1 class="text-3xl sm:text-4xl font-black font-display tracking-tight text-slate-900">
            Track Your Order Status
        </h1>
        <p class="text-xs sm:text-sm text-slate-500 mt-2 font-medium">
            Enter your ShopNext Order ID to track real-time delivery progress from verified store packing to courier doorstep.
        </p>
    </div>

    <!-- Search Form Card -->
    <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/90 shadow-2xs mb-8">
        <form action="{{ route('orders.track') }}" method="GET" class="flex flex-col sm:flex-row items-stretch gap-3">
            <div class="relative flex-1">
                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400">
                    <svg class="w-5 h-5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5.25 8.25h13.5m-13.5 7.5h13.5m-1.5-12l-1.5 16.5m-7.5-16.5l-1.5 16.5" />
                    </svg>
                </div>
                <input 
                    type="text" 
                    name="order_number" 
                    value="{{ $query }}" 
                    placeholder="Enter Order ID (e.g. SN-20261115-F9DDP)..." 
                    required 
                    class="w-full h-12 pl-12 pr-4 rounded-2xl bg-slate-50/60 hover:bg-white focus:bg-white border border-slate-200/90 focus:border-indigo-600 text-slate-900 placeholder:text-slate-400 text-sm font-semibold outline-none focus:ring-4 focus:ring-indigo-500/10 transition-all duration-200"
                >
            </div>
            
            <button 
                type="submit" 
                class="inline-flex items-center justify-center gap-2 h-12 px-8 rounded-2xl bg-gradient-to-r from-indigo-600 via-indigo-600 to-purple-600 hover:from-indigo-500 hover:via-indigo-600 hover:to-purple-500 active:from-indigo-700 active:to-purple-700 text-white font-extrabold text-sm shadow-md shadow-indigo-600/25 hover:shadow-lg hover:shadow-indigo-600/35 transition-all duration-200 shrink-0 cursor-pointer active:scale-[0.98] group"
            >
                <span>Track Order</span>
                <svg class="w-4 h-4 text-indigo-200 group-hover:scale-110 group-hover:translate-x-0.5 transition-all" fill="none" viewBox="0 0 24 24" stroke-width="2.3" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                </svg>
            </button>
        </form>

        @if($myRecentOrders->isNotEmpty())
            <!-- Quick Track Pills for Authenticated Customer -->
            <div class="mt-5 pt-4 border-t border-slate-100">
                <div class="text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-2.5 flex items-center gap-1.5">
                    <svg class="w-3.5 h-3.5 text-indigo-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span>Quick Track From Your Recent Orders:</span>
                </div>
                <div class="flex flex-wrap items-center gap-2">
                    @foreach($myRecentOrders as $myOrder)
                        <a href="{{ route('orders.track', ['order_number' => $myOrder->order_number]) }}" class="inline-flex items-center gap-2 px-3 py-1.5 rounded-xl bg-slate-50 hover:bg-indigo-50 text-slate-700 hover:text-indigo-600 border border-slate-200/80 hover:border-indigo-200 text-xs font-bold transition-all duration-200 shadow-2xs hover:shadow-xs active:scale-[0.98] group">
                            <span>#{{ $myOrder->order_number }}</span>
                            <span class="text-[10px] px-2 py-0.5 rounded-full font-black uppercase {{ $myOrder->order_status === 'delivered' ? 'bg-emerald-100 text-emerald-700' : ($myOrder->order_status === 'cancelled' ? 'bg-rose-100 text-rose-700' : 'bg-indigo-100 text-indigo-700') }}">
                                {{ ucfirst($myOrder->order_status) }}
                            </span>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif
    </div>

    @if($searched)
        @if($order)
            <!-- Found Order Tracking Card -->
            <div class="bg-white rounded-3xl border border-slate-200/90 shadow-2xs overflow-hidden mb-8">
                
                <!-- Order Header Banner -->
                <div class="bg-gradient-to-r from-slate-900 via-indigo-950 to-slate-900 p-6 sm:p-7 text-white flex flex-col md:flex-row md:items-center justify-between gap-4 border-b border-slate-800">
                    <div>
                        <div class="flex items-center gap-2 mb-1">
                            <span class="text-xs font-bold text-indigo-300">Order ID:</span>
                            <h2 class="text-xl sm:text-2xl font-black font-display tracking-tight text-white">#{{ $order->order_number }}</h2>
                        </div>
                        <p class="text-xs text-slate-300 font-medium">
                            Placed on {{ $order->created_at->format('M d, Y \a\t h:i A') }} &bull; Customer: <span class="font-bold text-white">{{ $order->customer_name }}</span>
                        </p>
                    </div>

                    <div class="flex items-center gap-4">
                        <div class="text-left md:text-right">
                            <div class="text-[11px] text-slate-400 font-semibold uppercase tracking-wider mb-0.5">Total Bill</div>
                            <div class="text-xl sm:text-2xl font-black text-indigo-300 tracking-tight tabular-nums flex items-baseline md:justify-end gap-1">
                                <span class="text-sm font-bold text-indigo-400 select-none">৳</span>
                                <span>{{ number_format($order->total_amount, 2) }}</span>
                            </div>
                        </div>

                        @php
                            $statusBadge = match($order->order_status) {
                                'confirmed' => 'bg-emerald-500/20 text-emerald-300 border border-emerald-500/30',
                                'processing' => 'bg-blue-500/20 text-blue-300 border border-blue-500/30',
                                'shipped' => 'bg-purple-500/20 text-purple-300 border border-purple-500/30',
                                'delivered' => 'bg-emerald-500 text-white shadow-xs',
                                'cancelled' => 'bg-rose-500/20 text-rose-300 border border-rose-500/30',
                                default => 'bg-amber-500/20 text-amber-300 border border-amber-500/30',
                            };
                        @endphp
                        <span class="px-4 py-1.5 rounded-full text-xs font-black uppercase tracking-wider {{ $statusBadge }}">
                            {{ ucfirst($order->order_status) }}
                        </span>
                    </div>
                </div>

                <!-- Order Status Stepper Timeline -->
                @if($order->order_status !== 'cancelled')
                    @php
                        $steps = [
                            ['key' => 'pending', 'label' => 'Order Placed', 'desc' => 'Order logged in system'],
                            ['key' => 'confirmed', 'label' => 'Confirmed', 'desc' => 'Payment & stock verified'],
                            ['key' => 'processing', 'label' => 'Packing', 'desc' => 'Packed at verified shop'],
                            ['key' => 'shipped', 'label' => 'In Transit', 'desc' => 'Handed over to courier'],
                            ['key' => 'delivered', 'label' => 'Delivered', 'desc' => 'Reached destination'],
                        ];
                        $stepKeys = array_column($steps, 'key');
                        $currentIndex = array_search($order->order_status, $stepKeys);
                        if ($currentIndex === false) {
                            $currentIndex = 0;
                        }
                    @endphp

                    <div class="p-6 sm:p-8 border-b border-slate-100">
                        <div class="text-xs font-extrabold uppercase tracking-wider text-slate-400 mb-6 flex items-center gap-2">
                            <svg class="w-4 h-4 text-indigo-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                            <span>Live Delivery Progress</span>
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
                    <!-- Cancelled Order State -->
                    <div class="p-6 sm:p-8 border-b border-rose-100 bg-rose-50/60">
                        <div class="flex items-center gap-2 font-black text-rose-700 text-sm mb-1">
                            <svg class="w-5 h-5 text-rose-600" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                            <span>Order Has Been Cancelled</span>
                        </div>
                        <p class="text-xs text-rose-600 font-medium">
                            Cancellation Reason: {{ $order->cancellation_reason ?? 'Cancelled by customer request.' }}
                        </p>
                        @if($order->refund_amount > 0)
                            <div class="mt-3 p-3 rounded-xl bg-white border border-rose-200 text-xs font-bold text-rose-800">
                                Refund Status: ৳{{ number_format($order->refund_amount, 2) }} ({{ ucfirst($order->refund_status) }})
                            </div>
                        @endif
                    </div>
                @endif

                <!-- Order Details & Product Items -->
                <div class="p-6 sm:p-8 grid grid-cols-1 md:grid-cols-3 gap-6 items-start">
                    
                    <!-- Left: Clickable Products List (2 Cols) -->
                    <div class="md:col-span-2 space-y-3">
                        <div class="flex items-center justify-between mb-3">
                            <h4 class="text-xs font-extrabold uppercase tracking-wider text-slate-400">
                                Package Contents ({{ $order->items->count() }} {{ Str::plural('Item', $order->items->count()) }})
                            </h4>
                            <span class="text-[11px] text-slate-400 font-medium">Click product to view full details</span>
                        </div>

                        @foreach($order->items as $item)
                            @php
                                $productUrl = $item->product ? route('products.show', $item->product) : route('products.show', $item->product_id);
                            @endphp
                            
                            <a href="{{ $productUrl }}" 
                               title="Click to view {{ $item->product_name }}"
                               class="flex items-center gap-3.5 p-3.5 rounded-2xl bg-slate-50/80 hover:bg-indigo-50/60 border border-slate-100 hover:border-indigo-200 transition-all duration-200 group">
                                <div class="w-14 h-14 rounded-xl object-cover bg-white p-0.5 border border-slate-200/80 group-hover:scale-105 transition-transform duration-200 shrink-0 shadow-2xs overflow-hidden">
                                    <img src="{{ $item->product_image ?? 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=100' }}" 
                                         alt="{{ $item->product_name }}"
                                         class="w-full h-full object-cover rounded-lg">
                                </div>
                                <div class="flex-1 overflow-hidden min-w-0">
                                    <div class="text-xs font-bold text-slate-900 group-hover:text-indigo-600 truncate transition-colors">
                                        {{ $item->product_name }}
                                    </div>
                                    <div class="text-[11px] text-slate-500 mt-0.5 flex items-center gap-2 flex-wrap">
                                        <span>Qty: {{ $item->quantity }}</span>
                                        <span>&bull;</span>
                                        <span>Unit: <span class="font-bold text-slate-400 select-none mr-0.5">৳</span><span class="font-bold text-slate-700 tracking-tight tabular-nums">{{ number_format($item->unit_price, 2) }}</span></span>
                                        @if($item->selected_size)
                                            <span>&bull;</span>
                                            <span class="font-semibold text-slate-700">Size: {{ $item->selected_size }}</span>
                                        @endif
                                    </div>
                                </div>
                                <div class="text-right shrink-0">
                                    <div class="text-xs font-black text-indigo-600 tracking-tight tabular-nums flex items-baseline justify-end gap-0.5">
                                        <span class="text-[10px] font-bold text-indigo-400 select-none">৳</span>
                                        <span>{{ number_format($item->subtotal, 2) }}</span>
                                    </div>
                                    <span class="text-[10px] text-indigo-500 font-bold group-hover:underline flex items-center justify-end gap-0.5 mt-0.5">
                                        <span>View</span>
                                        <svg class="w-2.5 h-2.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
                                    </span>
                                </div>
                            </a>
                        @endforeach
                    </div>

                    <!-- Right: Shipping & Payment Summary (1 Col) -->
                    <div class="bg-slate-50/80 rounded-2xl p-5 border border-slate-200/80 space-y-4 text-xs">
                        <div>
                            <h4 class="text-[10px] font-extrabold uppercase tracking-wider text-slate-400 mb-1.5 flex items-center gap-1.5">
                                <svg class="w-3.5 h-3.5 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                <span>Delivery Destination</span>
                            </h4>
                            <div class="font-extrabold text-slate-900 text-sm">{{ $order->customer_name }}</div>
                            <div class="text-slate-600 mt-1 leading-relaxed">{{ $order->shipping_address }}</div>
                            <div class="text-slate-600 font-semibold">{{ $order->shipping_city }} @if($order->shipping_postal_code) - {{ $order->shipping_postal_code }} @endif</div>
                        </div>

                        <div class="pt-3 border-t border-slate-200/80 space-y-2">
                            <h4 class="text-[10px] font-extrabold uppercase tracking-wider text-slate-400 mb-2">Payment Details</h4>
                            <div class="flex justify-between items-center text-slate-600">
                                <span>Method:</span>
                                <span class="font-bold text-slate-800 uppercase px-2 py-0.5 rounded-md bg-white border border-slate-200">{{ $order->payment_method }}</span>
                            </div>
                            <div class="flex justify-between items-center text-slate-600">
                                <span>Status:</span>
                                <span class="font-bold capitalize text-slate-800">{{ str_replace('_', ' ', $order->payment_status) }}</span>
                            </div>
                            @if($order->due_amount > 0)
                                <div class="flex justify-between items-center font-bold text-amber-900 bg-amber-50/90 border border-amber-200/80 p-2.5 rounded-xl mt-2">
                                    <span>Due on Delivery:</span>
                                    <span class="text-sm font-black tracking-tight tabular-nums"><span class="text-xs font-bold text-amber-700 select-none mr-0.5">৳</span>{{ number_format($order->due_amount, 2) }}</span>
                                </div>
                            @endif
                        </div>

                        @auth
                            @if(auth()->id() === $order->customer_id)
                                <div class="pt-3 border-t border-slate-200/80">
                                    <a href="{{ route('customer.orders.show', $order) }}" class="w-full flex items-center justify-center gap-1.5 h-10 px-4 rounded-xl bg-indigo-600 hover:bg-indigo-700 active:bg-indigo-800 text-white font-bold text-xs shadow-sm hover:shadow transition-all duration-200 active:scale-[0.98] group">
                                        <span>View Complete Order Details</span>
                                        <svg class="w-3.5 h-3.5 text-indigo-200 group-hover:text-white group-hover:translate-x-0.5 transition-transform" fill="none" viewBox="0 0 24 24" stroke-width="2.3" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                                        </svg>
                                    </a>
                                </div>
                            @endif
                        @endauth
                    </div>

                </div>

            </div>
        @else
            <!-- Order Not Found -->
            <div class="bg-white rounded-3xl p-10 sm:p-12 text-center border border-slate-200 shadow-2xs max-w-md mx-auto mb-8">
                <div class="w-14 h-14 mx-auto rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center mb-4 border border-amber-200 shadow-sm">
                    <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
                    </svg>
                </div>
                <h3 class="text-base font-extrabold text-slate-900 mb-1">No Order Found</h3>
                <p class="text-xs text-slate-500 mb-6 font-medium leading-relaxed">
                    We could not locate an order matching "<strong class="text-slate-800">{{ $query }}</strong>". Please double check your order number or invoice receipt.
                </p>
                <a href="{{ route('orders.track') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs transition active:scale-[0.98]">
                    <span>Try Another Search</span>
                </a>
            </div>
        @endif
    @else
        <!-- Idle State: How Tracking Works -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
            <div class="bg-white rounded-2xl p-5 border border-slate-200/90 shadow-2xs hover:shadow-xs transition-shadow">
                <div class="w-8 h-8 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center font-black text-xs mb-3">1</div>
                <h4 class="text-xs font-extrabold text-slate-900 mb-1">Instant Order Log</h4>
                <p class="text-[11px] text-slate-500">Every placed order receives a unique #SN tracking ID instantly logged in system.</p>
            </div>

            <div class="bg-white rounded-2xl p-5 border border-slate-200/90 shadow-2xs hover:shadow-xs transition-shadow">
                <div class="w-8 h-8 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center font-black text-xs mb-3">2</div>
                <h4 class="text-xs font-extrabold text-slate-900 mb-1">Merchant Verification</h4>
                <p class="text-[11px] text-slate-500">Physical retail store managers verify real-time stock and pack your items.</p>
            </div>

            <div class="bg-white rounded-2xl p-5 border border-slate-200/90 shadow-2xs hover:shadow-xs transition-shadow">
                <div class="w-8 h-8 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center font-black text-xs mb-3">3</div>
                <h4 class="text-xs font-extrabold text-slate-900 mb-1">Courier Transit</h4>
                <p class="text-[11px] text-slate-500">Package is dispatched with real-time courier consignment telemetry notes.</p>
            </div>

            <div class="bg-white rounded-2xl p-5 border border-slate-200/90 shadow-2xs hover:shadow-xs transition-shadow">
                <div class="w-8 h-8 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center font-black text-xs mb-3">4</div>
                <h4 class="text-xs font-extrabold text-slate-900 mb-1">Secure Handover</h4>
                <p class="text-[11px] text-slate-500">Fast delivery right to your door with COD collection or prepaid verification.</p>
            </div>
        </div>
    @endif

</div>
@endsection
