@extends('layouts.app')

@section('title', 'Shopping Cart - ShopNext')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-2xl sm:text-3xl font-black text-slate-900 font-display">Shopping Cart</h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">Review your selected items before checkout</p>
        </div>
        <a href="{{ route('products.index') }}" class="h-10 px-4 rounded-xl bg-slate-100 hover:bg-indigo-50 text-slate-700 hover:text-indigo-600 border border-slate-200/80 hover:border-indigo-200 text-xs font-bold transition-all flex items-center gap-2 shadow-2xs group">
            <svg class="w-3.5 h-3.5 text-slate-400 group-hover:text-indigo-600 group-hover:-translate-x-0.5 transition-all" fill="none" viewBox="0 0 24 24" stroke-width="2.3" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
            </svg>
            <span>Continue Shopping</span>
        </a>
    </div>

    @if($cartItems->isEmpty())
        <div class="bg-white rounded-3xl p-12 text-center border border-slate-200 shadow-sm max-w-xl mx-auto">
            <div class="w-20 h-20 bg-indigo-50 text-indigo-600 rounded-3xl flex items-center justify-center mx-auto mb-4 text-3xl">
                🛒
            </div>
            <h3 class="text-lg font-bold text-slate-900 mb-2">Your Cart is Empty</h3>
            <p class="text-xs sm:text-sm text-slate-500 mb-6">Looks like you haven't added anything to your cart yet.</p>
            <a href="{{ route('products.index') }}" class="inline-flex items-center px-6 py-3 rounded-2xl bg-indigo-600 text-white font-bold text-sm shadow-sm hover:bg-indigo-700 transition">
                Start Exploring Products
            </a>
        </div>
    @else
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Cart Items List (Section 4.8) -->
            <div class="lg:col-span-2 space-y-4">
                @foreach($cartItems as $item)
                    @php $product = $item->product; @endphp
                    <div class="bg-white rounded-2xl p-4 sm:p-6 border border-slate-200 shadow-xs flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                        <div class="flex items-center gap-4">
                            <img src="{{ $product->image_url ?? 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=200' }}" alt="{{ $product->name }}" class="w-20 h-20 rounded-xl object-cover bg-slate-100 border border-slate-100 shrink-0">
                            <div>
                                <a href="{{ route('products.show', $product) }}" class="text-sm font-bold text-slate-900 hover:text-indigo-600 line-clamp-1">
                                    {{ $product->name }}
                                </a>
                                <div class="flex items-center gap-2 mt-1 text-xs text-slate-500">
                                    <span>Seller: <strong class="text-slate-700">{{ $product->seller->store_name ?? $product->seller->name ?? 'ShopNext' }}</strong></span>
                                    @if($item->size)
                                        <span>&bull;</span>
                                        <span class="bg-slate-100 px-2 py-0.5 rounded text-[11px] font-semibold text-slate-600">Size: {{ $item->size }}</span>
                                    @endif
                                </div>
                                <div class="mt-2 text-sm font-black text-slate-900">
                                    ৳{{ number_format($product->price, 2) }}
                                </div>
                            </div>
                        </div>

                        <!-- Quantity Selector & Actions -->
                        <div class="flex items-center justify-between sm:justify-end w-full sm:w-auto gap-4 pt-3 sm:pt-0 border-t sm:border-t-0 border-slate-100">
                            <!-- Stock Validation & Quantity -->
                            <div class="flex items-center border border-slate-200 rounded-xl overflow-hidden bg-slate-50">
                                <form action="{{ route('cart.update', $item) }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="action" value="decrease">
                                    <button type="submit" class="w-8 h-8 flex items-center justify-center text-slate-600 hover:bg-slate-200 font-bold text-sm">
                                        -
                                    </button>
                                </form>
                                <span class="w-10 text-center text-xs font-bold text-slate-800">
                                    {{ $item->quantity }}
                                </span>
                                <form action="{{ route('cart.update', $item) }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="action" value="increase">
                                    <button type="submit" class="w-8 h-8 flex items-center justify-center text-slate-600 hover:bg-slate-200 font-bold text-sm" @if($item->quantity >= $product->stock) disabled @endif>
                                        +
                                    </button>
                                </form>
                            </div>

                            <!-- Subtotal for item -->
                            <div class="text-right min-w-[80px]">
                                <div class="text-sm font-black text-indigo-600">
                                    ৳{{ number_format($item->subtotal, 2) }}
                                </div>
                                <div class="text-[10px] text-slate-400">
                                    {{ $product->stock }} left in stock
                                </div>
                            </div>

                            <!-- Remove item -->
                            <form action="{{ route('cart.remove', $item) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-rose-500 hover:text-rose-700 p-1 rounded-lg hover:bg-rose-50 transition" title="Remove item">
                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                    </svg>
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Bill Calculation & Summary (Section 4.8 & 4.10) -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-3xl p-6 border border-slate-200 shadow-sm sticky top-28">
                    <h3 class="text-base font-extrabold text-slate-900 pb-4 border-b border-slate-100">
                        Order Bill Summary
                    </h3>

                    <div class="space-y-3 py-4 text-xs font-semibold text-slate-600 border-b border-slate-100">
                        <div class="flex justify-between">
                            <span>Products Subtotal</span>
                            <span class="text-slate-900 font-bold">৳{{ number_format($subtotal, 2) }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span>Delivery Charge</span>
                            <span class="text-slate-900 font-bold">৳{{ number_format($deliveryCharge, 2) }}</span>
                        </div>
                        <div class="p-3 bg-amber-50 rounded-xl border border-amber-200 text-amber-900 text-[11px] leading-tight font-medium">
                            <strong>Note on COD:</strong> For Cash on Delivery, the ৳{{ number_format($deliveryCharge, 2) }} delivery charge is paid in advance to confirm your order. Product price is collected on delivery.
                        </div>
                    </div>

                    <div class="flex justify-between items-center py-4 text-base font-black text-slate-900">
                        <span>Total Amount</span>
                        <span class="text-xl text-indigo-600">৳{{ number_format($total, 2) }}</span>
                    </div>

                    <a href="{{ route('checkout.index') }}" class="w-full flex items-center justify-center gap-2 py-3.5 px-4 rounded-2xl bg-indigo-600 hover:bg-indigo-700 text-white font-extrabold text-sm shadow-md hover:shadow-lg transition-all group">
                        <span>Proceed to Checkout</span>
                        <svg class="w-4 h-4 text-indigo-200 group-hover:text-white group-hover:translate-x-1 transition-all" fill="none" viewBox="0 0 24 24" stroke-width="2.3" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                        </svg>
                    </a>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection
