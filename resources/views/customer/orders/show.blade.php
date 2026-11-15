@extends('layouts.app')

@section('title', 'Order #' . $order->order_number . ' - ShopNext')

@section('content')
<div class="w-full">
    <div class="flex items-center justify-between mb-8">
        <div>
            <div class="flex items-center gap-2 mb-2">
                <a href="{{ route('customer.orders') }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-slate-100 hover:bg-indigo-50 text-slate-700 hover:text-indigo-600 border border-slate-200/80 text-xs font-bold transition shadow-2xs group">
                    <svg class="w-3.5 h-3.5 text-slate-400 group-hover:text-indigo-600 group-hover:-translate-x-0.5 transition-all" fill="none" viewBox="0 0 24 24" stroke-width="2.3" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
                    </svg>
                    <span>Back to My Orders</span>
                </a>
            </div>
            <h1 class="text-2xl sm:text-3xl font-black text-slate-900 font-display">
                Order #{{ $order->order_number }}
            </h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">Placed on {{ $order->created_at->format('M d, Y \a\t h:i A') }}</p>
        </div>

        <div class="flex items-center gap-3">
            @php
                $statusColors = [
                    'pending' => 'bg-amber-100 text-amber-800',
                    'payment_verification' => 'bg-indigo-100 text-indigo-800',
                    'confirmed' => 'bg-emerald-100 text-emerald-800',
                    'processing' => 'bg-blue-100 text-blue-800',
                    'shipped' => 'bg-purple-100 text-purple-800',
                    'delivered' => 'bg-emerald-600 text-white',
                    'cancelled' => 'bg-rose-100 text-rose-800',
                    'returned_refunded' => 'bg-slate-200 text-slate-800',
                ];
            @endphp
            <span class="px-4 py-1.5 rounded-full text-xs font-black uppercase tracking-wider {{ $statusColors[$order->order_status] ?? 'bg-slate-100 text-slate-800' }}">
                {{ str_replace('_', ' ', $order->order_status) }}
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
        <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-sm mb-8">
            <h3 class="text-xs font-extrabold uppercase tracking-wider text-slate-400 mb-6">
                Order Tracking Timeline
            </h3>

            <div class="relative flex items-center justify-between">
                <!-- Background track -->
                <div class="absolute left-0 top-1/2 -translate-y-1/2 h-1 w-full bg-slate-100 -z-0"></div>
                <div class="absolute left-0 top-1/2 -translate-y-1/2 h-1 bg-indigo-600 transition-all duration-500 -z-0" style="width: {{ ($currentIndex / (count($steps) - 1)) * 100 }}%;"></div>

                @foreach($steps as $idx => $step)
                    @php $isDone = $idx <= $currentIndex; @endphp
                    <div class="relative z-10 flex flex-col items-center">
                        <div class="w-8 h-8 rounded-full flex items-center justify-center text-xs font-black transition {{ $isDone ? 'bg-indigo-600 text-white shadow-md' : 'bg-slate-200 text-slate-500' }}">
                            @if($idx < $currentIndex) ✓ @else {{ $idx + 1 }} @endif
                        </div>
                        <span class="text-[11px] font-bold uppercase tracking-wider mt-2 {{ $isDone ? 'text-indigo-600' : 'text-slate-400' }}">
                            {{ ucfirst($step) }}
                        </span>
                    </div>
                @endforeach
            </div>

            @if($order->tracking_notes)
                <div class="mt-6 p-4 rounded-2xl bg-indigo-50 border border-indigo-100 text-xs text-indigo-900 flex items-start gap-3">
                    <span class="text-base">📍</span>
                    <div>
                        <div class="font-bold">Live Tracking Note:</div>
                        <p class="mt-0.5">{{ $order->tracking_notes }}</p>
                    </div>
                </div>
            @endif
        </div>
    @else
        <div class="bg-rose-50 border border-rose-200 rounded-3xl p-6 mb-8 text-rose-900">
            <div class="flex items-center gap-2 font-bold text-sm mb-1">
                <span>✕ Order Cancelled</span>
            </div>
            <p class="text-xs text-rose-700">Reason: {{ $order->cancellation_reason ?? 'Cancelled by customer' }}</p>
            @if($order->refund_amount > 0)
                <p class="text-xs font-bold text-rose-800 mt-2">
                    Refund Amount: ৳{{ number_format($order->refund_amount, 2) }} (Status: {{ ucfirst($order->refund_status) }}). Delivery charge of ৳{{ number_format($order->delivery_charge, 2) }} was excluded per platform policy.
                </p>
            @endif
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Order Items -->
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-sm">
                <h3 class="text-base font-extrabold text-slate-900 mb-6">
                    Ordered Products ({{ $order->items->count() }})
                </h3>

                <div class="divide-y divide-slate-100">
                    @foreach($order->items as $item)
                        <div class="py-4 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                            <div class="flex items-center gap-4">
                                @if($item->product)
                                    <a href="{{ route('products.show', $item->product) }}" class="shrink-0 group">
                                        <img src="{{ $item->product_image ?? 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=150' }}" 
                                             alt="{{ $item->product_name }}"
                                             class="w-16 h-16 rounded-2xl object-cover bg-slate-100 border border-slate-100 group-hover:scale-105 transition-transform duration-200 shadow-2xs">
                                    </a>
                                    <div>
                                        <a href="{{ route('products.show', $item->product) }}" class="font-bold text-sm text-slate-900 hover:text-indigo-600 transition-colors">
                                            {{ $item->product_name }}
                                        </a>
                                        <div class="text-xs text-slate-500 mt-0.5">
                                            Qty: {{ $item->quantity }} &bull; Unit: ৳{{ number_format($item->unit_price, 2) }}
                                            @if($item->selected_size) &bull; <span class="font-semibold text-slate-700">Size: {{ $item->selected_size }}</span> @endif
                                        </div>
                                        <div class="text-[11px] text-slate-400">SKU: {{ $item->product_sku ?? 'N/A' }}</div>
                                    </div>
                                @else
                                    <img src="{{ $item->product_image ?? 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=150' }}" class="w-16 h-16 rounded-2xl object-cover bg-slate-100 border border-slate-100 shadow-2xs">
                                    <div>
                                        <div class="font-bold text-sm text-slate-900">{{ $item->product_name }}</div>
                                        <div class="text-xs text-slate-500 mt-0.5">
                                            Qty: {{ $item->quantity }} &bull; Unit: ৳{{ number_format($item->unit_price, 2) }}
                                            @if($item->selected_size) &bull; <span class="font-semibold text-slate-700">Size: {{ $item->selected_size }}</span> @endif
                                        </div>
                                        <div class="text-[11px] text-slate-400">SKU: {{ $item->product_sku ?? 'N/A' }}</div>
                                    </div>
                                @endif
                            </div>

                            <div class="text-right">
                                <div class="text-base font-black text-indigo-600">
                                    ৳{{ number_format($item->subtotal, 2) }}
                                </div>
                            </div>
                        </div>

                        <!-- Review & Rating Section for Delivered Orders (Section 4.16) -->
                        @if($order->order_status === 'delivered')
                            @php
                                $existingReview = $order->reviews->where('product_id', $item->product_id)->first();
                            @endphp
                            <div class="bg-slate-50 rounded-2xl p-4 my-2 border border-slate-200">
                                @if($existingReview)
                                    <div class="flex items-center justify-between text-xs mb-1">
                                        <div class="font-bold text-slate-800">Your Review</div>
                                        <div class="text-amber-500 font-bold">
                                            {{ str_repeat('★', $existingReview->rating) }}{{ str_repeat('☆', 5 - $existingReview->rating) }}
                                        </div>
                                    </div>
                                    <p class="text-xs text-slate-600 italic">"{{ $existingReview->comment }}"</p>
                                @else
                                    <form action="{{ route('customer.reviews.submit') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="product_id" value="{{ $item->product_id }}">
                                        <input type="hidden" name="order_id" value="{{ $order->id }}">
                                        <div class="text-xs font-bold text-slate-800 mb-2">Write a Review for {{ $item->product_name }}</div>
                                        <div class="flex items-center gap-2 mb-2">
                                            <span class="text-xs text-slate-500">Rating:</span>
                                            <select name="rating" class="text-xs rounded-lg border border-slate-300 px-2 py-1 bg-white font-bold text-amber-600">
                                                <option value="5">★★★★★ (5 Stars)</option>
                                                <option value="4">★★★★☆ (4 Stars)</option>
                                                <option value="3">★★★☆☆ (3 Stars)</option>
                                                <option value="2">★★☆☆☆ (2 Stars)</option>
                                                <option value="1">★☆☆☆☆ (1 Star)</option>
                                            </select>
                                        </div>
                                        <textarea name="comment" rows="2" required placeholder="Share your experience with this product..." class="w-full text-xs p-2.5 rounded-xl border border-slate-300 outline-none focus:ring-2 focus:ring-indigo-500"></textarea>
                                        <button type="submit" class="mt-2 px-4 py-1.5 rounded-xl bg-indigo-600 text-white font-bold text-xs hover:bg-indigo-700 transition">
                                            Submit Review
                                        </button>
                                    </form>
                                @endif
                            </div>
                        @endif
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Order Summary & Delivery Address -->
        <div class="lg:col-span-1 space-y-6">
            <!-- Financial Details Card (Section 4.10) -->
            <div class="bg-white rounded-3xl p-6 border border-slate-200 shadow-sm">
                <h3 class="text-base font-extrabold text-slate-900 pb-3 border-b border-slate-100">
                    Payment & Bill Breakdown
                </h3>

                <div class="space-y-2.5 py-4 text-xs font-semibold text-slate-600 border-b border-slate-100">
                    <div class="flex justify-between">
                        <span>Product Subtotal</span>
                        <span class="text-slate-900 font-bold">৳{{ number_format($order->subtotal, 2) }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span>Delivery Charge</span>
                        <span class="text-slate-900 font-bold">৳{{ number_format($order->delivery_charge, 2) }}</span>
                    </div>
                    <div class="flex justify-between text-base font-black text-slate-900 pt-2 border-t border-slate-100">
                        <span>Total Amount</span>
                        <span class="text-indigo-600">৳{{ number_format($order->total_amount, 2) }}</span>
                    </div>
                </div>

                <div class="space-y-2 py-4 text-xs">
                    <div class="flex justify-between">
                        <span class="text-slate-500">Payment Method:</span>
                        <span class="font-bold uppercase text-slate-800">{{ $order->payment_method }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-500">Channel / Card:</span>
                        <span class="font-bold text-slate-800">{{ $order->payment_channel ?? 'Advance Fee' }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-500">Advance Paid:</span>
                        <span class="font-bold text-emerald-600">৳{{ number_format($order->advance_paid, 2) }}</span>
                    </div>
                    @if($order->due_amount > 0)
                        <div class="flex justify-between p-2 rounded-xl bg-amber-50 text-amber-900 font-bold">
                            <span>Amount Due on Delivery:</span>
                            <span>৳{{ number_format($order->due_amount, 2) }}</span>
                        </div>
                    @endif
                </div>

                <!-- Cancel Button -->
                @if($order->canBeCancelled())
                    <form action="{{ route('customer.orders.cancel', $order) }}" method="POST" onsubmit="return confirm('Cancel this order? If paid online, product cost will be refunded excluding delivery charge.');" class="mt-4 pt-4 border-t border-slate-100">
                        @csrf
                        <button type="submit" class="w-full py-2.5 px-4 rounded-xl border border-rose-300 text-rose-600 hover:bg-rose-50 text-xs font-bold transition">
                            Cancel This Order
                        </button>
                    </form>
                @endif
            </div>

            <!-- Delivery Address Card -->
            <div class="bg-white rounded-3xl p-6 border border-slate-200 shadow-sm">
                <h3 class="text-base font-extrabold text-slate-900 pb-3 border-b border-slate-100">
                    Delivery Address
                </h3>
                <div class="text-xs text-slate-600 space-y-1.5 mt-3">
                    <div class="font-bold text-slate-900">{{ $order->customer_name }}</div>
                    <div>{{ $order->shipping_address }}</div>
                    <div>{{ $order->shipping_city }} @if($order->shipping_postal_code) - {{ $order->shipping_postal_code }} @endif</div>
                    <div class="pt-2 text-slate-500">📞 Phone: <strong class="text-slate-800">{{ $order->customer_phone }}</strong></div>
                    <div class="text-slate-500">✉️ Email: <strong class="text-slate-800">{{ $order->customer_email }}</strong></div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
