@extends('layouts.app')

@section('title', $product->name . ' - ShopNext')

@section('content')
<div class="w-full">

    <!-- Breadcrumbs Navigation -->
    <nav class="flex items-center gap-2 text-xs font-semibold text-slate-500 mb-6">
        <a href="{{ route('home') }}" class="hover:text-indigo-600">Home</a>
        <span>&bull;</span>
        <a href="{{ route('products.index') }}" class="hover:text-indigo-600">Products</a>
        <span>&bull;</span>
        <a href="{{ route('products.index', ['category' => $product->category]) }}" class="hover:text-indigo-600">{{ $product->category }}</a>
        <span>&bull;</span>
        <span class="text-slate-800 font-bold truncate max-w-sm">{{ $product->name }}</span>
    </nav>

    <!-- Product Hero Section (Section 4.5) -->
    <div class="bg-white rounded-3xl border border-slate-200/90 shadow-sm overflow-hidden mb-12">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 p-6 sm:p-10">
            
            <!-- Left Column: Product Images (Section 4.5 Item 2) -->
            <div class="lg:col-span-5 flex flex-col gap-4">
                <div class="relative w-full aspect-square rounded-2xl bg-slate-100 overflow-hidden border border-slate-200">
                    <img 
                        src="{{ $product->image_url ?: 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=800&auto=format&fit=crop&q=80' }}" 
                        alt="{{ $product->name }}" 
                        class="w-full h-full object-cover"
                    >
                    
                    <!-- Floating Badges -->
                    <div class="absolute top-4 left-4 flex flex-col gap-2">
                        @if($product->is_featured)
                            <span class="px-3 py-1 rounded-xl bg-amber-500 text-white text-xs font-black uppercase tracking-wider shadow-md flex items-center gap-1">
                                <span>★</span> Featured
                            </span>
                        @endif

                        @if($product->hasDiscount())
                            <span class="px-3 py-1 rounded-xl bg-rose-600 text-white text-xs font-black shadow-md">
                                Save {{ $product->discount_percent }}%
                            </span>
                        @endif
                    </div>

                    <!-- Availability Status (Section 4.5 Item 9) -->
                    <div class="absolute top-4 right-4">
                        @if($product->isAvailable())
                            <span class="px-3 py-1 rounded-xl bg-emerald-600 text-white text-xs font-bold shadow-md">
                                ● In Stock ({{ $product->stock }} {{ Str::plural($product->unit, $product->stock) }})
                            </span>
                        @else
                            <span class="px-3 py-1 rounded-xl bg-slate-900 text-rose-300 text-xs font-bold shadow-md">
                                Out of Stock
                            </span>
                        @endif
                    </div>
                </div>

                <!-- Seller Store Information (Section 4.2) -->
                <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-indigo-600 text-white flex items-center justify-center font-bold text-sm">
                            🏪
                        </div>
                        <div>
                            <span class="text-[10px] font-bold uppercase tracking-wider text-indigo-600">Verified Seller</span>
                            <h4 class="text-xs sm:text-sm font-extrabold text-slate-800">
                                {{ $product->seller->store_name ?? $product->seller->name ?? 'ShopNext Official' }}
                            </h4>
                        </div>
                    </div>
                    <a href="{{ route('products.index', ['seller' => $product->seller_id]) }}" class="inline-flex items-center gap-1 text-xs font-bold text-indigo-600 hover:text-indigo-800 group">
                        <span>View Store</span>
                        <svg class="w-3.5 h-3.5 text-indigo-500 group-hover:translate-x-0.5 transition-transform" fill="none" viewBox="0 0 24 24" stroke-width="2.3" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                        </svg>
                    </a>
                </div>
            </div>

            <!-- Right Column: Product Details & Purchase Form -->
            <div class="lg:col-span-7 flex flex-col justify-between">
                <div>
                    <!-- Category & Status Badges -->
                    <div class="flex flex-wrap items-center gap-2 mb-3">
                        <span class="px-3 py-1 rounded-xl bg-indigo-50 text-indigo-700 text-xs font-bold border border-indigo-100">
                            {{ $product->category }}
                        </span>
                        @if($product->sku)
                            <span class="px-3 py-1 rounded-xl bg-slate-100 text-slate-600 text-xs font-mono font-semibold">
                                SKU: {{ $product->sku }}
                            </span>
                        @endif

                        <!-- Average Rating & Review Count (Section 4.5 Item 10 & 11) -->
                        <div class="flex items-center gap-1.5 px-3 py-1 rounded-xl bg-amber-50 border border-amber-200 text-amber-900 text-xs font-bold">
                            <span class="text-amber-500">★</span>
                            <span>{{ number_format($product->rating_avg, 1) }}</span>
                            <span class="text-slate-400">({{ $product->reviews_count }} {{ Str::plural('review', $product->reviews_count) }})</span>
                        </div>
                    </div>

                    <!-- Title (Section 4.5 Item 1) -->
                    <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight leading-tight mb-4">
                        {{ $product->name }}
                    </h1>

                    <!-- Short Description -->
                    @if($product->short_description)
                        <p class="text-sm text-slate-600 mb-6 leading-relaxed">
                            {{ $product->short_description }}
                        </p>
                    @endif

                    <!-- Price Box (Section 4.5 Item 3 & 4) -->
                    <div class="p-5 rounded-2xl bg-indigo-50/60 border border-indigo-100 mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div>
                            <span class="text-xs font-bold text-indigo-900/60 uppercase tracking-wider">Product Price</span>
                            <div class="flex items-baseline gap-3 mt-1">
                                <span class="text-3xl sm:text-4xl font-black text-indigo-950 font-display">
                                    ৳{{ number_format($product->price, 2) }}
                                </span>
                                @if($product->hasDiscount())
                                    <span class="text-base text-slate-400 line-through font-bold">
                                        ৳{{ number_format($product->original_price, 2) }}
                                    </span>
                                    <span class="px-2 py-0.5 rounded-lg bg-rose-600 text-white text-xs font-black">
                                        {{ $product->discount_percent }}% OFF
                                    </span>
                                @endif
                            </div>
                        </div>
                        <div class="text-right sm:border-l sm:border-indigo-100 sm:pl-6 text-xs text-indigo-900/80">
                            <span class="font-bold">Available Stock:</span> {{ $product->stock }} {{ Str::plural($product->unit, $product->stock) }}<br>
                            <span class="font-bold">Delivery:</span> COD Advance Fee ৳60
                        </div>
                    </div>

                    <!-- Size / Variant Selection (Section 4.8 Item 6) -->
                    @php $sizes = $product->sizes_list; @endphp
                    @if(!empty($sizes))
                        <div class="mb-6">
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                                Select Preferred Size / Variant:
                            </label>
                            <div class="flex flex-wrap gap-2" id="size-options">
                                @foreach($sizes as $idx => $s)
                                    <button type="button" onclick="selectSize('{{ $s }}')" class="size-btn px-4 py-2 rounded-xl text-xs font-bold border transition {{ $idx === 0 ? 'border-indigo-600 bg-indigo-50 text-indigo-700' : 'border-slate-200 bg-white text-slate-700 hover:border-slate-300' }}">
                                        {{ $s }}
                                    </button>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <!-- Add to Cart & Buy Now Action Forms (Section 4.5 Item 12 & 13, Section 4.8, Section 4.9) -->
                    <div class="space-y-3 pt-2">
                        <div class="flex flex-col sm:flex-row items-center gap-3">
                            <!-- Quantity selector -->
                            <div class="flex items-center border border-slate-200 rounded-2xl bg-slate-50 overflow-hidden w-full sm:w-auto">
                                <button type="button" onclick="changeQty(-1)" class="w-10 h-12 flex items-center justify-center font-bold text-slate-600 hover:bg-slate-200 text-base">-</button>
                                <input type="number" id="product-qty" value="1" min="1" max="{{ $product->stock }}" class="w-12 text-center bg-transparent text-sm font-bold text-slate-900 outline-none">
                                <button type="button" onclick="changeQty(1)" class="w-10 h-12 flex items-center justify-center font-bold text-slate-600 hover:bg-slate-200 text-base">+</button>
                            </div>

                            <!-- Add to Cart Button (Section 4.8) -->
                            <form action="{{ route('cart.add') }}" method="POST" class="flex-1 w-full" id="add-to-cart-form">
                                @csrf
                                <input type="hidden" name="product_id" value="{{ $product->id }}">
                                <input type="hidden" name="quantity" id="cart-form-qty" value="1">
                                <input type="hidden" name="size" id="cart-form-size" value="{{ $sizes[0] ?? '' }}">

                                <button type="submit" @if(!$product->isAvailable()) disabled @endif class="w-full py-3.5 px-6 rounded-2xl bg-indigo-600 hover:bg-indigo-700 disabled:bg-slate-300 text-white font-extrabold text-sm shadow-md transition flex items-center justify-center gap-2">
                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2.3" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 10-7.5 0v4.5m11.356-1.993l1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 01-1.12-1.243l1.264-12A1.125 1.125 0 015.513 7.5h12.974c.576 0 1.059.435 1.119 1.007zM8.625 10.5a.375.375 0 11-.75 0 .375.375 0 01.75 0zm7.5 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" />
                                    </svg>
                                    <span>Add to Cart</span>
                                </button>
                            </form>

                            <!-- Buy Now Button (Section 4.9: Product -> Buy Now -> Checkout) -->
                            <form action="{{ route('cart.buy-now') }}" method="POST" class="flex-1 w-full" id="buy-now-form">
                                @csrf
                                <input type="hidden" name="product_id" value="{{ $product->id }}">
                                <input type="hidden" name="quantity" id="buy-now-qty" value="1">
                                <input type="hidden" name="size" id="buy-now-size" value="{{ $sizes[0] ?? '' }}">

                                <button type="submit" @if(!$product->isAvailable()) disabled @endif class="w-full py-3.5 px-6 rounded-2xl bg-emerald-600 hover:bg-emerald-700 disabled:bg-slate-300 text-white font-extrabold text-sm shadow-md transition flex items-center justify-center gap-2">
                                    <span>⚡ Buy Now</span>
                                </button>
                            </form>
                        </div>
                    </div>

                    <!-- Merchant / Admin Quick Actions -->
                    @auth
                        @if(auth()->user()->isAdmin() || (auth()->user()->isSeller() && $product->seller_id === auth()->id()))
                            <div class="mt-6 pt-4 border-t border-slate-100 flex items-center justify-between text-xs">
                                <span class="text-slate-500 font-bold">Seller Cost Price: ৳{{ number_format($product->cost_price, 2) }}</span>
                                <div class="flex items-center gap-2">
                                    <a href="{{ route('seller.products.edit', $product) }}" class="px-3 py-1.5 rounded-xl bg-amber-500 text-slate-900 font-bold">
                                        Edit Product
                                    </a>
                                </div>
                            </div>
                        @endif
                    @endauth
                </div>
            </div>

        </div>

        <!-- Specifications & Full Description (Section 4.5 Item 5 & 6) -->
        <div class="border-t border-slate-100 p-6 sm:p-10 bg-slate-50/50">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <!-- Description -->
                <div>
                    <h3 class="text-base font-extrabold text-slate-900 mb-3 flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-indigo-600"></span>
                        Product Description
                    </h3>
                    <div class="prose max-w-none text-slate-600 text-xs sm:text-sm leading-relaxed whitespace-pre-line font-medium">
                        {{ $product->description ?? 'No detailed description provided.' }}
                    </div>
                </div>

                <!-- Specifications Table (Section 4.5 Item 6) -->
                <div>
                    <h3 class="text-base font-extrabold text-slate-900 mb-3 flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-indigo-600"></span>
                        Technical Specifications
                    </h3>

                    @php $specs = $product->specifications_list; @endphp
                    @if(!empty($specs))
                        <div class="rounded-2xl border border-slate-200 overflow-hidden bg-white">
                            <table class="w-full text-xs text-left">
                                <tbody class="divide-y divide-slate-100">
                                    @foreach($specs as $key => $val)
                                        <tr class="hover:bg-slate-50">
                                            <td class="px-4 py-2.5 font-bold text-slate-700 bg-slate-50/70 w-1/3">{{ $key }}</td>
                                            <td class="px-4 py-2.5 text-slate-600">{{ $val }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p class="text-xs text-slate-500 italic">No specific attributes listed.</p>
                    @endif
                </div>
            </div>
        </div>

        <!-- Customer Reviews & Rating Section (Section 4.5 Item 10 & 11, Section 4.16) -->
        <div class="border-t border-slate-100 p-6 sm:p-10">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h3 class="text-lg font-extrabold text-slate-900 flex items-center gap-2">
                        <span>Customer Reviews &amp; Ratings</span>
                        <span class="px-2.5 py-0.5 rounded-full bg-indigo-50 text-indigo-700 text-xs font-bold">{{ $product->reviews->count() }}</span>
                    </h3>
                    <p class="text-xs text-slate-500 mt-0.5">Verified purchaser reviews for this product</p>
                </div>
            </div>

            @if($product->reviews->isEmpty())
                <div class="p-6 rounded-2xl bg-slate-50 border border-slate-200 text-center text-xs text-slate-500">
                    No customer reviews yet. Be the first verified buyer to leave a review!
                </div>
            @else
                <div class="space-y-4">
                    @foreach($product->reviews as $rev)
                        <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100 text-xs">
                            <div class="flex items-center justify-between mb-2">
                                <div class="flex items-center gap-2">
                                    <div class="w-7 h-7 rounded-full bg-indigo-600 text-white font-bold flex items-center justify-center text-[10px]">
                                        {{ strtoupper(substr($rev->user->name ?? 'U', 0, 1)) }}
                                    </div>
                                    <span class="font-bold text-slate-800">{{ $rev->user->name ?? 'Verified Buyer' }}</span>
                                    <span class="text-[10px] text-emerald-600 font-bold flex items-center gap-0.5">
                                        ✓ Verified Purchase
                                    </span>
                                </div>
                                <div class="text-amber-500 font-bold">
                                    {{ str_repeat('★', $rev->rating) }}{{ str_repeat('☆', 5 - $rev->rating) }}
                                </div>
                            </div>
                            <p class="text-slate-600 leading-relaxed">{{ $rev->comment }}</p>
                            <span class="text-[10px] text-slate-400 mt-2 block">{{ $rev->created_at->diffForHumans() }}</span>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    <!-- Related Products -->
    @if(isset($relatedProducts) && $relatedProducts->count() > 0)
        <div class="mt-12">
            <h2 class="text-xl font-extrabold text-slate-900 mb-6">
                Related Products in <span class="text-indigo-600">{{ $product->category }}</span>
            </h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($relatedProducts as $rel)
                    <div class="relative group bg-white rounded-2xl border border-slate-200/90 hover:border-indigo-400 overflow-hidden shadow-2xs hover:shadow-xl hover:-translate-y-1 transition-all duration-300 cursor-pointer">
                        <a href="{{ route('products.show', $rel) }}" class="absolute inset-0 z-0" aria-label="View {{ $rel->name }}"></a>
                        <div class="h-44 bg-slate-100 overflow-hidden">
                            <img src="{{ $rel->image_url ?: 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=400' }}" alt="{{ $rel->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500 ease-out" loading="lazy">
                        </div>
                        <div class="p-4">
                            <span class="text-[10px] font-bold text-indigo-600 uppercase bg-indigo-50 px-2 py-0.5 rounded border border-indigo-100/80">{{ $rel->category }}</span>
                            <h4 class="text-xs font-bold text-slate-900 group-hover:text-indigo-600 transition-colors truncate mt-2">
                                {{ $rel->name }}
                            </h4>
                            <div class="text-sm font-black text-slate-900 mt-2 font-display">
                                ৳{{ number_format($rel->price, 2) }}
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

</div>

<script>
    function changeQty(delta) {
        const input = document.getElementById('product-qty');
        let current = parseInt(input.value) || 1;
        let max = parseInt(input.max) || 999;
        let next = Math.max(1, Math.min(max, current + delta));
        input.value = next;
        document.getElementById('cart-form-qty').value = next;
        document.getElementById('buy-now-qty').value = next;
    }

    function selectSize(size) {
        document.getElementById('cart-form-size').value = size;
        document.getElementById('buy-now-size').value = size;
        document.querySelectorAll('.size-btn').forEach(btn => {
            if (btn.textContent.trim() === size) {
                btn.className = 'size-btn px-4 py-2 rounded-xl text-xs font-bold border transition border-indigo-600 bg-indigo-50 text-indigo-700';
            } else {
                btn.className = 'size-btn px-4 py-2 rounded-xl text-xs font-bold border transition border-slate-200 bg-white text-slate-700 hover:border-slate-300';
            }
        });
    }

    document.getElementById('product-qty').addEventListener('change', function() {
        let v = parseInt(this.value) || 1;
        document.getElementById('cart-form-qty').value = v;
        document.getElementById('buy-now-qty').value = v;
    });
</script>
@endsection
