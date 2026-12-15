@extends('layouts.app')

@section('title', 'Shopping Cart - ShopNext')

@section('content')
<div class="w-full">
    @if(auth()->check() && auth()->user()->isCustomer())
        <!-- Unified Buyer Navigation Hub -->
        @include('partials.customer-nav')
    @endif

    <!-- Header Section -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
        <div>
            <div class="flex items-center gap-3">
                <h1 class="text-2xl sm:text-3xl font-black text-slate-900 font-display">Shopping Cart</h1>
                @if($cartItems->isNotEmpty())
                    <span id="cartItemCountPill" class="px-3 py-1 rounded-full bg-indigo-50 border border-indigo-200 text-indigo-700 text-xs font-black">
                        {{ $cartItems->sum('quantity') }} {{ Str::plural('Item', $cartItems->sum('quantity')) }}
                    </span>
                @endif
            </div>
            <p class="text-xs sm:text-sm text-slate-500 mt-1 font-medium">Review and manage your selected physical store items before checkout</p>
        </div>
        <a href="{{ route('products.index') }}" class="h-10 px-4 rounded-xl bg-slate-100 hover:bg-indigo-50 text-slate-700 hover:text-indigo-600 border border-slate-200/90 hover:border-indigo-200 text-xs font-bold transition-all flex items-center gap-2 shadow-2xs group self-start sm:self-auto">
            <svg class="w-4 h-4 text-slate-500 group-hover:text-indigo-600 group-hover:-translate-x-0.5 transition-all" fill="none" viewBox="0 0 24 24" stroke-width="2.3" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
            </svg>
            <span>Continue Shopping</span>
        </a>
    </div>

    @if($cartItems->isEmpty())
        <!-- Modern Empty State -->
        <div class="bg-white rounded-3xl p-10 sm:p-16 text-center border border-slate-200/90 shadow-2xs max-w-lg mx-auto">
            <div class="w-20 h-20 rounded-3xl bg-indigo-50 border border-indigo-100 flex items-center justify-center mx-auto mb-5 shadow-inner">
                <svg class="w-10 h-10 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 00-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.148a.75.75 0 00-.718-.977H5.25m2.25 8.125l-1.05-5.25m0 0l-.383-1.437M7.5 14.25L5.106 5.25m0 0H3.75M16.5 19.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zm-7.5 0a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0z" />
                </svg>
            </div>
            <h3 class="text-xl font-black text-slate-900 font-display mb-2">Your Shopping Cart is Empty</h3>
            <p class="text-xs sm:text-sm text-slate-500 mb-6 max-w-sm mx-auto leading-relaxed">
                Looks like you haven't added any products yet. Browse through our real-time in-store catalog and grab your favorite items!
            </p>
            <a href="{{ route('products.index') }}" class="h-11 px-6 rounded-2xl bg-indigo-600 hover:bg-indigo-700 text-white font-extrabold text-xs sm:text-sm shadow-md hover:shadow-lg shadow-indigo-600/25 transition-all inline-flex items-center gap-2">
                <svg class="w-4 h-4 text-indigo-200" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 10-7.5 0v4.5m11.356-1.993l1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 01-1.12-1.243l1.264-12A1.125 1.125 0 015.513 7.5h12.974c.576 0 1.059.435 1.119 1.007zM8.625 10.5a.375.375 0 11-.75 0 .375.375 0 01.75 0zm7.5 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" />
                </svg>
                <span>Browse Store Products</span>
            </a>
        </div>
    @else
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Cart Items List (Section 4.8) -->
            <div class="lg:col-span-2 space-y-4">
                @foreach($cartItems as $item)
                    @php $product = $item->product; @endphp
                    <div data-cart-card="{{ $item->id }}" class="bg-white rounded-3xl p-4 sm:p-6 border border-slate-200/90 hover:border-indigo-300 shadow-2xs hover:shadow-md transition-all duration-200 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-5 group">
                        
                        <!-- Left: Product Image & Metadata -->
                        <div class="flex items-center gap-4 flex-1 min-w-0">
                            <a href="{{ route('products.show', $product) }}" class="block shrink-0 overflow-hidden rounded-2xl bg-slate-50 border border-slate-100 shadow-2xs">
                                <img src="{{ $product->image_url ?? 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=200' }}" 
                                     alt="{{ $product->name }}" 
                                     class="w-20 h-20 sm:w-24 sm:h-24 object-cover group-hover:scale-105 transition-transform duration-300"
                                     loading="lazy">
                            </a>

                            <div class="min-w-0 flex-1">
                                <div class="flex items-center gap-2 mb-1.5 flex-wrap">
                                    <span class="text-[10px] font-extrabold uppercase tracking-wider text-indigo-700 bg-indigo-50 px-2 py-0.5 rounded-md border border-indigo-100">
                                        {{ $product->category }}
                                    </span>
                                    <span class="text-[11px] text-slate-500 font-semibold truncate">
                                        By {{ $product->seller->store_name ?? $product->seller->name ?? 'ShopNext' }}
                                    </span>
                                    @if($item->size)
                                        <span class="bg-slate-100 border border-slate-200/80 px-2 py-0.5 rounded-md text-[10px] font-bold text-slate-700">
                                            Size: {{ $item->size }}
                                        </span>
                                    @endif
                                </div>

                                <a href="{{ route('products.show', $product) }}" class="text-sm sm:text-base font-extrabold text-slate-900 hover:text-indigo-600 transition-colors line-clamp-1 block leading-snug">
                                    {{ $product->name }}
                                </a>

                                <div class="mt-2 flex items-baseline gap-2">
                                    <span class="text-sm sm:text-base font-black text-slate-900 font-display">
                                        ৳{{ number_format($product->price, 2) }}
                                    </span>
                                    @if($product->hasDiscount())
                                        <span class="text-xs text-slate-400 font-semibold line-through">
                                            ৳{{ number_format($product->original_price, 2) }}
                                        </span>
                                    @endif
                                    <span class="text-[10px] text-slate-400 font-medium">/ unit</span>
                                </div>
                            </div>
                        </div>

                        <!-- Right: Quantity Controller, Subtotal & Remove Action -->
                        <div class="flex items-center justify-between sm:justify-end w-full sm:w-auto sm:shrink-0 gap-4 sm:gap-5 pt-3 sm:pt-0 border-t sm:border-t-0 border-slate-100">
                            
                            <!-- Quantity Stepper Pill -->
                            <div class="flex items-center p-1 rounded-2xl bg-slate-100 border border-slate-200/80 shadow-2xs shrink-0">
                                <form action="{{ route('cart.update', $item) }}" method="POST" class="m-0 js-cart-qty-form">
                                    @csrf
                                    <input type="hidden" name="action" value="decrease">
                                    <button type="submit" 
                                            class="w-7 h-7 sm:w-8 sm:h-8 rounded-xl bg-white hover:bg-rose-50 text-slate-700 hover:text-rose-600 border border-slate-200/60 transition-all flex items-center justify-center shadow-2xs cursor-pointer disabled:opacity-30" 
                                            title="Decrease quantity">
                                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 12h-15" />
                                        </svg>
                                    </button>
                                </form>

                                <span data-item-qty class="w-8 sm:w-9 text-center text-xs sm:text-sm font-black text-slate-900 tabular-nums">
                                    {{ $item->quantity }}
                                </span>

                                <form action="{{ route('cart.update', $item) }}" method="POST" class="m-0 js-cart-qty-form">
                                    @csrf
                                    <input type="hidden" name="action" value="increase">
                                    <button type="submit" 
                                            class="w-7 h-7 sm:w-8 sm:h-8 rounded-xl bg-white hover:bg-emerald-50 text-slate-700 hover:text-emerald-600 border border-slate-200/60 transition-all flex items-center justify-center shadow-2xs cursor-pointer disabled:opacity-30 disabled:cursor-not-allowed" 
                                            @if($item->quantity >= $product->stock) disabled @endif 
                                            data-btn-increase title="Increase quantity">
                                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                                        </svg>
                                    </button>
                                </form>
                            </div>

                            <!-- Item Total & Stock Info -->
                            <div class="text-right w-[115px] sm:w-[130px] shrink-0">
                                <span class="text-[9px] uppercase font-bold text-slate-400 block tracking-wider">Subtotal</span>
                                <div data-item-subtotal class="text-base sm:text-lg font-black text-indigo-600 font-display tabular-nums whitespace-nowrap">
                                    ৳{{ number_format($item->subtotal, 2) }}
                                </div>
                                <div class="text-[10px] font-bold {{ $product->stock <= 5 ? 'text-amber-600' : 'text-emerald-600' }} mt-0.5">
                                    {{ $product->stock }} left in stock
                                </div>
                            </div>

                            <!-- Remove Item Button -->
                            <form action="{{ route('cart.remove', $item) }}" method="POST" class="m-0 shrink-0">
                                @csrf
                                @method('DELETE')
                                <button type="submit" 
                                        class="w-8 h-8 sm:w-9 sm:h-9 rounded-xl bg-slate-100 hover:bg-rose-50 text-slate-400 hover:text-rose-600 border border-slate-200/80 hover:border-rose-200 transition-all flex items-center justify-center shadow-2xs cursor-pointer group/del" 
                                        title="Remove item from cart">
                                    <svg class="w-4 h-4 text-slate-400 group-hover/del:text-rose-600 transition" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                                    </svg>
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Bill Calculation & Summary (Section 4.8 & 4.10) -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-3xl p-6 sm:p-7 border border-slate-200/90 shadow-sm sticky top-28">
                    
                    <!-- Sidebar Header -->
                    <div class="flex items-center gap-2.5 pb-4 border-b border-slate-100">
                        <div class="w-8 h-8 rounded-xl bg-indigo-50 border border-indigo-100 flex items-center justify-center text-indigo-600 shrink-0">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 10-7.5 0v4.5m11.356-1.993l1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 01-1.12-1.243l1.264-12A1.125 1.125 0 015.513 7.5h12.974c.576 0 1.059.435 1.119 1.007zM8.625 10.5a.375.375 0 11-.75 0 .375.375 0 01.75 0zm7.5 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-base font-extrabold text-slate-900 leading-tight">Order Summary</h3>
                            <p class="text-[11px] text-slate-500 font-medium">Pricing details & delivery charge</p>
                        </div>
                    </div>

                    <!-- Delivery Zone Selector (Inside Dhaka vs Outside Dhaka) -->
                    <div class="pt-4 pb-3 border-b border-slate-100">
                        <label class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-500 mb-2">
                            Delivery Location *
                        </label>
                        <div class="grid grid-cols-2 gap-2" id="deliveryZoneSelector">
                            <button type="button"
                                    data-delivery-zone="Dhaka"
                                    class="js-delivery-zone-btn px-3 py-2.5 rounded-xl border text-left transition-all cursor-pointer {{ $deliveryZone === 'Dhaka' ? 'bg-indigo-600 text-white border-indigo-600 shadow-sm' : 'bg-slate-50 text-slate-700 border-slate-200 hover:border-indigo-300' }}">
                                <span class="block text-xs font-extrabold leading-tight">Inside Dhaka</span>
                                <span class="block text-[11px] font-bold opacity-90 mt-0.5">৳{{ number_format($deliveryFeeInside, 0) }}</span>
                            </button>
                            <button type="button"
                                    data-delivery-zone="Outside Dhaka"
                                    class="js-delivery-zone-btn px-3 py-2.5 rounded-xl border text-left transition-all cursor-pointer {{ $deliveryZone === 'Outside Dhaka' ? 'bg-indigo-600 text-white border-indigo-600 shadow-sm' : 'bg-slate-50 text-slate-700 border-slate-200 hover:border-indigo-300' }}">
                                <span class="block text-xs font-extrabold leading-tight">Outside Dhaka</span>
                                <span class="block text-[11px] font-bold opacity-90 mt-0.5">৳{{ number_format($deliveryFeeOutside, 0) }}</span>
                            </button>
                        </div>
                    </div>

                    <!-- Cost Breakdown -->
                    <div class="space-y-3 py-4 text-xs font-semibold text-slate-600 border-b border-slate-100">
                        <div class="flex justify-between items-center">
                            <span>Products Subtotal</span>
                            <span id="summarySubtotal" class="text-slate-900 font-black font-display text-sm tabular-nums">৳{{ number_format($subtotal, 2) }}</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="flex items-center gap-1.5">
                                <span>Advance Delivery Fee</span>
                                <span id="summaryDeliveryZoneLabel" class="text-[10px] font-bold text-indigo-600 bg-indigo-50 px-1.5 py-0.2 rounded border border-indigo-100">{{ $deliveryZone === 'Outside Dhaka' ? 'Outside Dhaka' : 'Inside Dhaka' }}</span>
                            </span>
                            <span id="summaryDelivery" class="text-slate-900 font-black font-display text-sm tabular-nums">৳{{ number_format($deliveryCharge, 2) }}</span>
                        </div>

                        <!-- Policy Note Box -->
                        <div class="p-3.5 bg-amber-50/90 rounded-2xl border border-amber-200/80 text-amber-950 text-[11px] leading-relaxed flex items-start gap-2.5 shadow-2xs">
                            <svg class="w-4 h-4 text-amber-600 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
                            </svg>
                            <div>
                                <strong class="font-extrabold text-amber-900">COD Advance Policy:</strong> The <span id="codPolicyDeliveryFee" class="font-bold">৳{{ number_format($deliveryCharge, 2) }}</span> delivery fee is paid in advance via bKash, Nagad, or Cards to confirm dispatch. Product amount is collected in cash at your doorstep.
                            </div>
                        </div>
                    </div>

                    <!-- Grand Total -->
                    <div class="flex justify-between items-center py-4 my-1">
                        <div>
                            <span class="text-xs font-extrabold text-slate-500 uppercase tracking-wider block">Estimated Total</span>
                            <span class="text-[11px] text-slate-400 font-medium">Includes delivery fee</span>
                        </div>
                        <div class="text-right">
                            <span id="summaryTotal" class="text-2xl font-black text-indigo-600 font-display tabular-nums">৳{{ number_format($total, 2) }}</span>
                        </div>
                    </div>

                    <!-- Proceed to Checkout Button -->
                    <a href="{{ route('checkout.index') }}" 
                       class="w-full h-12 rounded-2xl bg-indigo-600 hover:bg-indigo-700 active:bg-indigo-800 text-white font-extrabold text-sm shadow-md hover:shadow-lg shadow-indigo-600/25 transition-all flex items-center justify-center gap-2 group cursor-pointer">
                        <svg class="w-4 h-4 text-indigo-200 group-hover:text-white transition" fill="none" viewBox="0 0 24 24" stroke-width="2.3" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z" />
                        </svg>
                        <span>Proceed to Checkout</span>
                    </a>

                    <!-- Trust & Security Signals -->
                    <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-center gap-3 text-[11px] font-bold text-slate-500">
                        <span class="flex items-center gap-1">
                            <svg class="w-3.5 h-3.5 text-emerald-600" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                            </svg>
                            100% Secure
                        </span>
                        <span>&bull;</span>
                        <span class="flex items-center gap-1">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                            SSLCommerz &amp; COD
                        </span>
                    </div>

                </div>
            </div>
        </div>
    @endif
</div>
@endsection
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.js-cart-qty-form').forEach(function (form) {
        form.addEventListener('submit', async function (e) {
            e.preventDefault();
            const card = form.closest('[data-cart-card]');
            const btn = form.querySelector('button[type="submit"]');
            if (btn) btn.disabled = true;
            try {
                const res = await fetch(form.action, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: new FormData(form)
                });
                const data = await res.json();
                if (!res.ok || !data.success) {
                    if (data.message) showShopNextToast(data.message, 'error');
                    return;
                }
                if (data.removed) {
                    if (data.cart_count === 0) {
                        window.location.reload();
                        return;
                    }
                    if (card) card.remove();
                } else if (card) {
                    const qtyEl = card.querySelector('[data-item-qty]');
                    const subEl = card.querySelector('[data-item-subtotal]');
                    const incBtn = card.querySelector('[data-btn-increase]');
                    if (qtyEl) qtyEl.textContent = data.quantity;
                    if (subEl) subEl.textContent = '৳' + data.item_subtotal;
                    if (incBtn) incBtn.disabled = data.quantity >= data.stock;
                }
                const pill = document.getElementById('cartItemCountPill');
                if (pill) pill.textContent = data.cart_count + ' ' + (data.cart_count === 1 ? 'Item' : 'Items');
                const sSub = document.getElementById('summarySubtotal');
                const sDel = document.getElementById('summaryDelivery');
                const sTot = document.getElementById('summaryTotal');
                const sCod = document.getElementById('codPolicyDeliveryFee');
                if (sSub) sSub.textContent = '৳' + data.subtotal;
                if (sDel) sDel.textContent = '৳' + data.delivery_charge;
                if (sTot) sTot.textContent = '৳' + data.total;
                if (sCod) sCod.textContent = '৳' + data.delivery_charge;
                const headerBadge = document.querySelector('#quickCartBtn span');
                if (headerBadge) headerBadge.textContent = data.cart_count;
            } catch (err) {
                form.submit();
            } finally {
                if (btn && !btn.hasAttribute('data-btn-increase')) btn.disabled = false;
                if (btn && btn.hasAttribute('data-btn-increase')) {
                    const qtyEl = card && card.querySelector('[data-item-qty]');
                    // keep disabled state synced by response; if fetch errored, re-enable
                    if (!qtyEl) btn.disabled = false;
                }
            }
        });
    });

    const zoneButtons = document.querySelectorAll('.js-delivery-zone-btn');
    zoneButtons.forEach(function (btn) {
        btn.addEventListener('click', async function () {
            const zone = btn.getAttribute('data-delivery-zone');
            zoneButtons.forEach(function (other) {
                const isActive = other === btn;
                other.classList.toggle('bg-indigo-600', isActive);
                other.classList.toggle('text-white', isActive);
                other.classList.toggle('border-indigo-600', isActive);
                other.classList.toggle('shadow-sm', isActive);
                other.classList.toggle('bg-slate-50', !isActive);
                other.classList.toggle('text-slate-700', !isActive);
                other.classList.toggle('border-slate-200', !isActive);
            });

            try {
                const res = await fetch("{{ route('cart.delivery-zone') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: JSON.stringify({ delivery_zone: zone })
                });
                const data = await res.json();
                if (!res.ok || !data.success) {
                    if (data.message) showShopNextToast(data.message, 'error');
                    return;
                }
                const sDel = document.getElementById('summaryDelivery');
                const sTot = document.getElementById('summaryTotal');
                const sCod = document.getElementById('codPolicyDeliveryFee');
                const sLbl = document.getElementById('summaryDeliveryZoneLabel');
                if (sDel) sDel.textContent = '৳' + data.delivery_charge;
                if (sTot) sTot.textContent = '৳' + data.total;
                if (sCod) sCod.textContent = '৳' + data.delivery_charge;
                if (sLbl) sLbl.textContent = zone === 'Outside Dhaka' ? 'Outside Dhaka' : 'Inside Dhaka';
            } catch (err) {
                showShopNextToast('Failed to update delivery location.', 'error');
            }
        });
    });
});
</script>
@endpush

