@extends('layouts.app')

@section('title', 'Secure Checkout - ShopNext')

@section('content')
<div class="w-full">
    <div class="mb-8">
        <h1 class="text-2xl sm:text-3xl font-black text-slate-900 font-display">Secure Checkout</h1>
        <p class="text-xs sm:text-sm text-slate-500 mt-1">Review your order and provide delivery information</p>
    </div>

    <form action="{{ route('checkout.process') }}" method="POST">
        @csrf
        @if($isBuyNow)
            <input type="hidden" name="is_buy_now" value="1">
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Left: Delivery Information & Payment Method -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Delivery Information Card -->
                <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-sm">
                    <h3 class="text-base font-extrabold text-slate-900 mb-4 flex items-center gap-2">
                        <span class="w-6 h-6 rounded-full bg-indigo-600 text-white flex items-center justify-center text-xs">1</span>
                        Delivery Information
                    </h3>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Full Name *</label>
                            <input type="text" name="customer_name" value="{{ old('customer_name', $user->name ?? '') }}" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-indigo-500 outline-none">
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Contact Phone Number *</label>
                            <input type="text" name="customer_phone" value="{{ old('customer_phone', $user->phone ?? '') }}" required placeholder="e.g. 01700000000" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-indigo-500 outline-none">
                        </div>

                        <div class="sm:col-span-2">
                            <label class="block text-xs font-bold text-slate-700 mb-1">Email Address *</label>
                            <input type="email" name="customer_email" value="{{ old('customer_email', $user->email ?? '') }}" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-indigo-500 outline-none">
                        </div>

                        <div class="sm:col-span-2">
                            <label class="block text-xs font-bold text-slate-700 mb-1">Street / House Address *</label>
                            <textarea name="shipping_address" rows="2" required placeholder="House, Road, Area, Ward..." class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-indigo-500 outline-none">{{ old('shipping_address', $user->address ?? '') }}</textarea>
                        </div>

                        @php
                            $currentCity = old('shipping_city', $selectedCity);
                        @endphp
                        <div class="sm:col-span-2">
                            <label class="block text-xs font-bold text-slate-700 mb-2">Delivery Location (Inside / Outside Dhaka) *</label>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3" id="shipping_city_cards">
                                <label class="js-checkout-zone-card flex items-center justify-between p-3.5 rounded-2xl border-2 cursor-pointer transition {{ $currentCity === 'Dhaka' ? 'border-indigo-600 bg-indigo-50/70' : 'border-slate-200 bg-white hover:border-indigo-300' }}">
                                    <span class="flex items-center gap-2.5">
                                        <input type="radio" name="shipping_city" value="Dhaka" class="text-indigo-600 focus:ring-indigo-500 h-4 w-4" {{ $currentCity === 'Dhaka' ? 'checked' : '' }} required>
                                        <span>
                                            <span class="block text-xs font-extrabold text-slate-900">Inside Dhaka</span>
                                            <span class="block text-[11px] text-slate-500">Standard city delivery</span>
                                        </span>
                                    </span>
                                    <span class="text-sm font-black text-indigo-600">৳{{ number_format($deliveryFeeInside, 0) }}</span>
                                </label>
                                <label class="js-checkout-zone-card flex items-center justify-between p-3.5 rounded-2xl border-2 cursor-pointer transition {{ $currentCity === 'Outside Dhaka' ? 'border-indigo-600 bg-indigo-50/70' : 'border-slate-200 bg-white hover:border-indigo-300' }}">
                                    <span class="flex items-center gap-2.5">
                                        <input type="radio" name="shipping_city" value="Outside Dhaka" class="text-indigo-600 focus:ring-indigo-500 h-4 w-4" {{ $currentCity === 'Outside Dhaka' ? 'checked' : '' }} required>
                                        <span>
                                            <span class="block text-xs font-extrabold text-slate-900">Outside Dhaka</span>
                                            <span class="block text-[11px] text-slate-500">Nationwide courier delivery</span>
                                        </span>
                                    </span>
                                    <span class="text-sm font-black text-indigo-600">৳{{ number_format($deliveryFeeOutside, 0) }}</span>
                                </label>
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Postal Code</label>
                            <input type="text" name="shipping_postal_code" value="{{ old('shipping_postal_code') }}" placeholder="e.g. 1205" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-indigo-500 outline-none">
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Order Notes (Optional)</label>
                            <input type="text" name="order_notes" value="{{ old('order_notes') }}" placeholder="Specific instructions for delivery courier..." class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-indigo-500 outline-none">
                        </div>
                    </div>
                </div>

                <!-- Payment Method (Section 4.10 & 4.11) -->
                <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-sm">
                    <h3 class="text-base font-extrabold text-slate-900 mb-4 flex items-center gap-2">
                        <span class="w-6 h-6 rounded-full bg-indigo-600 text-white flex items-center justify-center text-xs">2</span>
                        Payment Method
                    </h3>

                    <div class="space-y-4">
                        <!-- Option 1: Cash on Delivery with Advance Delivery Charge -->
                        <label class="flex items-start gap-4 p-4 rounded-2xl border-2 border-indigo-200 bg-indigo-50/40 cursor-pointer hover:bg-indigo-50 transition">
                            <input type="radio" name="payment_method" value="cod" checked class="mt-1 text-indigo-600 focus:ring-indigo-500 h-4 w-4">
                            <div>
                                <div class="flex items-center gap-2">
                                    <span class="font-extrabold text-sm text-slate-900">Cash on Delivery (COD)</span>
                                    <span class="px-2 py-0.5 rounded text-[10px] font-black uppercase tracking-wider bg-amber-100 text-amber-800">Advance Delivery Fee</span>
                                </div>
                                <p class="text-xs text-slate-600 mt-1 leading-relaxed">
                                    Pay the delivery charge (<strong id="cod_advance_fee_display">৳{{ number_format($deliveryCharge, 2) }}</strong>) in advance via SSLCommerz to confirm your order. The remaining product amount of <strong>৳{{ number_format($subtotal, 2) }}</strong> will be paid in cash upon delivery.
                                </p>
                            </div>
                        </label>

                        <!-- Option 2: Full Online Payment via SSLCommerz -->
                        <label class="flex items-start gap-4 p-4 rounded-2xl border border-slate-200 bg-white cursor-pointer hover:bg-slate-50 transition">
                            <input type="radio" name="payment_method" value="sslcommerz" class="mt-1 text-indigo-600 focus:ring-indigo-500 h-4 w-4">
                            <div>
                                <div class="flex items-center gap-2">
                                    <span class="font-extrabold text-sm text-slate-900">Online Payment (SSLCommerz)</span>
                                    <span class="px-2 py-0.5 rounded text-[10px] font-black uppercase tracking-wider bg-emerald-100 text-emerald-800">Instant Full Payment</span>
                                </div>
                                <p class="text-xs text-slate-600 mt-1 leading-relaxed">
                                    Pay 100% online securely with <strong>bKash, Nagad, Rocket, VISA, Mastercard, or Amex</strong> through the SSLCommerz payment gateway.
                                </p>
                                <div class="flex items-center gap-2 mt-2">
                                    <span class="px-2 py-0.5 rounded bg-slate-100 text-slate-700 text-[11px] font-bold">bKash</span>
                                    <span class="px-2 py-0.5 rounded bg-slate-100 text-slate-700 text-[11px] font-bold">Nagad</span>
                                    <span class="px-2 py-0.5 rounded bg-slate-100 text-slate-700 text-[11px] font-bold">Debit / Credit Card</span>
                                </div>
                            </div>
                        </label>
                    </div>
                </div>
            </div>

            <!-- Right: Order Summary & Bill Calculation (Section 4.10) -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-3xl p-6 border border-slate-200 shadow-sm sticky top-28">
                    <h3 class="text-base font-extrabold text-slate-900 pb-4 border-b border-slate-100">
                        Order Summary ({{ $items->count() }} {{ Str::plural('item', $items->count()) }})
                    </h3>

                    <!-- Item list -->
                    <div class="divide-y divide-slate-100 max-h-60 overflow-y-auto no-scrollbar py-2">
                        @foreach($items as $item)
                            <div class="py-2.5 flex items-center justify-between text-xs">
                                <div class="flex items-center gap-2">
                                    <img src="{{ $item->product->image_url ?? 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=100' }}" class="w-10 h-10 rounded-lg object-cover bg-slate-100">
                                    <div>
                                        <div class="font-bold text-slate-900 line-clamp-1">{{ $item->product->name }}</div>
                                        <div class="text-[11px] text-slate-500">Qty: {{ $item->quantity }} @if($item->size) &bull; Size: {{ $item->size }} @endif</div>
                                    </div>
                                </div>
                                <span class="font-black text-slate-800">৳{{ number_format($item->subtotal, 2) }}</span>
                            </div>
                        @endforeach
                    </div>

                    <!-- Bill Breakdown -->
                    <div class="space-y-2 py-4 border-t border-slate-100 text-xs font-semibold text-slate-600">
                        <div class="flex justify-between">
                            <span>Product Subtotal</span>
                            <span class="text-slate-900 font-bold">৳{{ number_format($subtotal, 2) }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span>Delivery Charge</span>
                            <span class="text-slate-900 font-bold" id="delivery_charge_display">৳{{ number_format($deliveryCharge, 2) }}</span>
                        </div>
                        <div class="flex justify-between text-emerald-600">
                            <span>Applicable Discount</span>
                            <span class="font-bold">-৳0.00</span>
                        </div>
                    </div>

                    <!-- Total Amount -->
                    <div class="flex justify-between items-center py-4 border-t border-slate-100 text-base font-black text-slate-900">
                        <span>Grand Total</span>
                        <span class="text-xl text-indigo-600" id="total_amount_display">৳{{ number_format($total, 2) }}</span>
                    </div>

                    <button type="submit" class="w-full py-4 px-4 rounded-2xl bg-indigo-600 hover:bg-indigo-700 text-white font-black text-sm shadow-md hover:shadow-lg transition-all flex items-center justify-center gap-2 group">
                        <span>Place Order &amp; Pay</span>
                        <svg class="w-4 h-4 text-indigo-200 group-hover:text-white group-hover:translate-x-1 transition-all" fill="none" viewBox="0 0 24 24" stroke-width="2.3" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                        </svg>
                    </button>

                    <p class="text-[11px] text-slate-400 text-center mt-3">
                        🔒 Safe & Encrypted 256-Bit SSL Checkout
                    </p>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
    const cityRadios = document.querySelectorAll('input[name="shipping_city"]');
    const zoneCards = document.querySelectorAll('.js-checkout-zone-card');
    const deliveryDisplay = document.getElementById('delivery_charge_display');
    const totalDisplay = document.getElementById('total_amount_display');
    const codFeeDisplay = document.getElementById('cod_advance_fee_display');
    const subtotal = {{ $subtotal }};
    const feeInside = {{ $deliveryFeeInside }};
    const feeOutside = {{ $deliveryFeeOutside }};

    cityRadios.forEach(function (radio) {
        radio.addEventListener('change', function () {
            const fee = this.value === 'Dhaka' ? feeInside : feeOutside;
            if (deliveryDisplay) deliveryDisplay.textContent = '৳' + fee.toFixed(2);
            if (totalDisplay) totalDisplay.textContent = '৳' + (subtotal + fee).toFixed(2);
            if (codFeeDisplay) codFeeDisplay.textContent = '৳' + fee.toFixed(2);

            zoneCards.forEach(function (card) {
                const input = card.querySelector('input[name="shipping_city"]');
                const active = input && input.checked;
                card.classList.toggle('border-indigo-600', active);
                card.classList.toggle('bg-indigo-50/70', active);
                card.classList.toggle('border-slate-200', !active);
                card.classList.toggle('bg-white', !active);
            });
        });
    });
</script>
@endsection
