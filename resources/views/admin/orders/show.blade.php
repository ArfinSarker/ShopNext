@extends('layouts.app')

@section('title', 'Manage Order #' . $order->order_number . ' - ShopNext Admin')

@section('content')
<div class="w-full">
    <!-- Unified Admin Navigation Hub -->
    @include('partials.admin-nav')

    <div class="flex items-center justify-between mb-8">
        <div>
            <div class="text-xs font-bold text-slate-500 mb-1">
                <a href="{{ route('admin.orders') }}" class="hover:text-indigo-600"><svg class="w-4 h-4 inline-block mr-1 -mt-0.5" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" /></svg>Back to Orders Directory</a>
            </div>
            <h1 class="text-2xl sm:text-3xl font-black text-slate-900 font-display">
                Order Control: #{{ $order->order_number }}
            </h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">Placed on {{ $order->created_at->format('M d, Y h:i A') }}</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Order Items & Seller Breakdown -->
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-sm">
                <h3 class="text-base font-extrabold text-slate-900 mb-4">Ordered Products &amp; Commission Ledger</h3>
                <div class="divide-y divide-slate-100">
                    @foreach($order->items as $item)
                        <div class="py-4 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 text-xs">
                            <div class="flex items-center gap-3">
                                <img src="{{ $item->product_image ?? 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=100' }}" class="w-14 h-14 rounded-xl object-cover bg-slate-100">
                                <div>
                                    <div class="font-bold text-sm text-slate-900">{{ $item->product_name }}</div>
                                    <div class="text-slate-500">Seller: <strong class="text-slate-800">{{ $item->seller->store_name ?? $item->seller->name ?? 'ShopNext' }}</strong></div>
                                    <div class="text-slate-400">Qty: {{ $item->quantity }} @if($item->selected_size) &bull; Size: {{ $item->selected_size }} @endif</div>
                                </div>
                            </div>
                            <div class="text-right">
                                <div class="font-black text-slate-900 text-sm">৳{{ number_format($item->subtotal, 2) }}</div>
                                <div class="text-rose-600 font-bold text-[11px]">Platform Fee: ৳{{ number_format($item->commission_fee, 2) }} ({{ number_format($item->commission_rate, 1) }}%)</div>
                                <div class="text-emerald-600 font-bold text-[11px]">Seller Net: ৳{{ number_format($item->seller_earning, 2) }}</div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Customer & Shipping Information -->
            <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-sm">
                <h3 class="text-base font-extrabold text-slate-900 mb-4">Customer &amp; Shipping Details</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                    <div>
                        <span class="text-slate-400 font-bold block mb-1">Customer Name:</span>
                        <span class="font-bold text-slate-800 text-sm">{{ $order->customer_name }}</span>
                    </div>
                    <div>
                        <span class="text-slate-400 font-bold block mb-1">Contact Phone:</span>
                        <span class="font-bold text-slate-800 text-sm">{{ $order->customer_phone }}</span>
                    </div>
                    <div>
                        <span class="text-slate-400 font-bold block mb-1">Email:</span>
                        <span class="font-semibold text-slate-700">{{ $order->customer_email }}</span>
                    </div>
                    <div>
                        <span class="text-slate-400 font-bold block mb-1">City / Region:</span>
                        <span class="font-bold text-slate-800">{{ $order->shipping_city }}</span>
                    </div>
                    <div class="sm:col-span-2">
                        <span class="text-slate-400 font-bold block mb-1">Shipping Address:</span>
                        <span class="font-semibold text-slate-700">{{ $order->shipping_address }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Order Status & Lifecycle Control (Section 4.12) -->
        <div class="lg:col-span-1 space-y-6">
            <div class="bg-white rounded-3xl p-6 border border-slate-200 shadow-sm">
                <h3 class="text-base font-extrabold text-slate-900 pb-3 border-b border-slate-100 mb-4">
                    Update Order Status (Section 4.12)
                </h3>

                <form action="{{ route('admin.orders.status', $order) }}" method="POST">
                    @csrf
                    <div class="space-y-4 text-xs font-bold text-slate-700">
                        <div>
                            <label class="block mb-1">Order Status *</label>
                            <select name="order_status" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs font-bold text-slate-800 bg-white">
                                <option value="pending" {{ $order->order_status === 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="payment_verification" {{ $order->order_status === 'payment_verification' ? 'selected' : '' }}>Payment Verification</option>
                                <option value="confirmed" {{ $order->order_status === 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                                <option value="processing" {{ $order->order_status === 'processing' ? 'selected' : '' }}>Processing</option>
                                <option value="shipped" {{ $order->order_status === 'shipped' ? 'selected' : '' }}>Shipped</option>
                                <option value="delivered" {{ $order->order_status === 'delivered' ? 'selected' : '' }}>Delivered</option>
                                <option value="cancelled" {{ $order->order_status === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                <option value="returned_refunded" {{ $order->order_status === 'returned_refunded' ? 'selected' : '' }}>Returned / Refunded</option>
                            </select>
                        </div>

                        <div>
                            <label class="block mb-1">Payment Status *</label>
                            <select name="payment_status" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs font-bold text-slate-800 bg-white">
                                <option value="pending" {{ $order->payment_status === 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="advance_paid" {{ $order->payment_status === 'advance_paid' ? 'selected' : '' }}>Advance Paid (COD Delivery Fee)</option>
                                <option value="paid" {{ $order->payment_status === 'paid' ? 'selected' : '' }}>Paid (Fully Completed)</option>
                                <option value="failed" {{ $order->payment_status === 'failed' ? 'selected' : '' }}>Failed</option>
                                <option value="refunded" {{ $order->payment_status === 'refunded' ? 'selected' : '' }}>Refunded</option>
                            </select>
                        </div>

                        <div>
                            <label class="block mb-1">Courier Tracking Notes</label>
                            <textarea name="tracking_notes" rows="2" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs font-normal" placeholder="e.g. Dispatched via Pathao Courier tracking ID #PT123456">{{ $order->tracking_notes }}</textarea>
                        </div>

                        <button type="submit" class="w-full py-3 px-4 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-bold text-xs shadow-sm transition">
                            Save Changes
                        </button>
                    </div>
                </form>
            </div>

            <!-- Bill Breakdown Summary -->
            <div class="bg-white rounded-3xl p-6 border border-slate-200 shadow-sm text-xs">
                <h4 class="font-extrabold text-slate-900 pb-3 border-b border-slate-100 mb-3">Financials</h4>
                <div class="space-y-2 font-semibold text-slate-600">
                    <div class="flex justify-between">
                        <span>Subtotal:</span>
                        <span class="text-slate-900">৳{{ number_format($order->subtotal, 2) }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span>Delivery Fee:</span>
                        <span class="text-slate-900">৳{{ number_format($order->delivery_charge, 2) }}</span>
                    </div>
                    <div class="flex justify-between text-sm font-black text-slate-900 pt-2 border-t border-slate-100">
                        <span>Grand Total:</span>
                        <span class="text-indigo-600">৳{{ number_format($order->total_amount, 2) }}</span>
                    </div>
                    <div class="flex justify-between text-emerald-600 font-bold pt-1">
                        <span>Advance Paid:</span>
                        <span>৳{{ number_format($order->advance_paid, 2) }}</span>
                    </div>
                    @if($order->due_amount > 0)
                        <div class="flex justify-between text-amber-600 font-bold">
                            <span>Balance Due:</span>
                            <span>৳{{ number_format($order->due_amount, 2) }}</span>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
