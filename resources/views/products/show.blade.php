@extends('layouts.app')

@section('title', $product->name . ' - ShopNext')

@section('content')
<div class="w-full">

    <!-- Unified Seller Navigation Hub for Authenticated Sellers -->
    @if(auth()->check() && (auth()->user()->isSeller() || auth()->user()->isAdmin()))
        @include('partials.seller-nav')
    @endif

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
                @php
                    $allProductImages = $product->all_images;
                    $hasMultipleImages = count($allProductImages) > 1;
                @endphp
                
                <div class="relative w-full aspect-square rounded-3xl bg-slate-50 overflow-hidden border border-slate-200/90 shadow-sm group/slider" id="productImageSliderContainer">
                    <!-- Smooth Sliding Track -->
                    <div id="productSliderTrack" class="flex h-full w-full transition-transform duration-500 ease-out will-change-transform select-none">
                        @foreach($allProductImages as $idx => $imgSrc)
                            <div class="w-full h-full shrink-0 relative flex items-center justify-center p-3 bg-gradient-to-b from-slate-50 via-white to-slate-50/60">
                                <img 
                                    src="{{ $imgSrc }}" 
                                    alt="{{ $product->name }} - View {{ $idx + 1 }}" 
                                    class="max-w-full max-h-full object-contain cursor-zoom-in drop-shadow-xs transition-transform duration-300 hover:scale-[1.02]"
                                    onclick="openImageZoom({{ $idx }})"
                                    loading="{{ $idx === 0 ? 'eager' : 'lazy' }}"
                                    draggable="false"
                                >
                            </div>
                        @endforeach
                    </div>
                    
                    <!-- Floating Badges -->
                    <div class="absolute top-4 left-4 flex flex-col gap-2 z-10 pointer-events-none">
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
                    <div class="absolute top-4 right-4 z-10 pointer-events-none">
                        @if($product->isAvailable())
                            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-emerald-600/95 backdrop-blur-md text-white text-xs font-bold shadow-md">
                                <span class="w-1.5 h-1.5 rounded-full bg-white animate-pulse"></span>
                                <span>In Stock ({{ $product->stock }} {{ Str::plural($product->unit, $product->stock) }})</span>
                            </span>
                        @else
                            <span class="px-3 py-1.5 rounded-xl bg-slate-900/90 backdrop-blur-md text-rose-300 text-xs font-bold shadow-md">
                                Out of Stock
                            </span>
                        @endif
                    </div>

                    <!-- Zoom Overlay Button (Bottom Right) -->
                    <button 
                        type="button" 
                        onclick="openImageZoom(currentImageIndex)" 
                        class="absolute bottom-4 right-4 z-20 h-9 px-3.5 rounded-full bg-white/95 hover:bg-white text-slate-800 text-xs font-bold shadow-md backdrop-blur-md border border-slate-200/90 flex items-center gap-1.5 transition-all hover:scale-105 active:scale-95 cursor-pointer"
                        title="Click to Zoom Fullscreen"
                    >
                        <svg class="w-4 h-4 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607zM10.5 7.5v6m3-3h-6" />
                        </svg>
                        <span class="hidden sm:inline">Zoom</span>
                    </button>

                    <!-- Carousel Controls & Slide Indicator (If multiple images) -->
                    @if($hasMultipleImages)
                        <!-- Previous Slide Button -->
                        <button 
                            type="button" 
                            onclick="prevSlide()" 
                            class="absolute left-3.5 top-1/2 -translate-y-1/2 w-10 h-10 rounded-full bg-white/90 hover:bg-white text-slate-800 shadow-md backdrop-blur-md flex items-center justify-center transition-all opacity-85 hover:opacity-100 hover:scale-110 active:scale-95 z-20 cursor-pointer border border-slate-200/80"
                            title="Previous Image"
                        >
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5" />
                            </svg>
                        </button>

                        <!-- Next Slide Button -->
                        <button 
                            type="button" 
                            onclick="nextSlide()" 
                            class="absolute right-3.5 top-1/2 -translate-y-1/2 w-10 h-10 rounded-full bg-white/90 hover:bg-white text-slate-800 shadow-md backdrop-blur-md flex items-center justify-center transition-all opacity-85 hover:opacity-100 hover:scale-110 active:scale-95 z-20 cursor-pointer border border-slate-200/80"
                            title="Next Image"
                        >
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" />
                            </svg>
                        </button>

                        <!-- Slide Counter Indicator -->
                        <div class="absolute bottom-4 left-4 z-20 bg-slate-900/80 backdrop-blur-md text-white px-3 py-1.5 rounded-full text-xs font-bold flex items-center gap-1.5 shadow-md border border-white/10">
                            <span id="sliderCurrentNum" class="font-extrabold text-white">1</span>
                            <span class="text-slate-400">/</span>
                            <span class="text-slate-300">{{ count($allProductImages) }}</span>
                        </div>
                    @endif
                </div>

                <!-- Multiple Images Thumbnails Strip -->
                @if($hasMultipleImages)
                    <div class="relative w-full">
                        <div 
                            id="thumbnailStripContainer" 
                            class="flex items-center gap-2.5 overflow-x-auto py-2 px-1 scroll-smooth no-scrollbar"
                            style="scrollbar-width: none; -ms-overflow-style: none;"
                        >
                            @foreach($allProductImages as $idx => $imgSrc)
                                <button 
                                    type="button" 
                                    onclick="goToSlide({{ $idx }})" 
                                    class="thumb-btn relative w-16 h-16 sm:w-18 sm:h-18 rounded-2xl overflow-hidden border-2 transition-all duration-200 shrink-0 cursor-pointer bg-slate-50 flex items-center justify-center p-1.5 {{ $idx === 0 ? 'border-indigo-600 shadow-md ring-4 ring-indigo-500/20 scale-105 opacity-100' : 'border-slate-200/90 opacity-60 hover:opacity-100 hover:border-slate-300' }}"
                                    data-index="{{ $idx }}"
                                    title="View Image {{ $idx + 1 }}"
                                >
                                    <img src="{{ $imgSrc }}" alt="{{ $product->name }} Thumbnail {{ $idx + 1 }}" class="w-full h-full object-contain pointer-events-none select-none">
                                </button>
                            @endforeach
                        </div>
                    </div>
                @endif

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

    <!-- Full-Screen Interactive Zoom Lightbox Modal -->
    <div id="imageZoomModal" class="hidden fixed inset-0 z-50 bg-slate-950/95 backdrop-blur-md flex flex-col justify-between p-4 sm:p-6 transition-opacity duration-300">
        
        <!-- Modal Top Bar -->
        <div class="flex items-center justify-between z-20 text-white">
            <div class="flex items-center gap-3">
                <span class="text-xs sm:text-sm font-extrabold bg-white/10 px-3 py-1 rounded-xl backdrop-blur-sm border border-white/10">
                    <span id="zoomModalCounter">1 of {{ count($allProductImages) }}</span>
                </span>
                <span class="text-xs sm:text-sm font-bold text-slate-300 truncate max-w-xs sm:max-w-md">{{ $product->name }}</span>
            </div>

            <div class="flex items-center gap-2">
                <!-- Zoom In/Out Buttons -->
                <button type="button" onclick="zoomIn()" class="w-9 h-9 rounded-xl bg-white/10 hover:bg-white/20 text-white flex items-center justify-center transition border border-white/10 cursor-pointer" title="Zoom In (+)">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                </button>
                <button type="button" onclick="zoomOut()" class="w-9 h-9 rounded-xl bg-white/10 hover:bg-white/20 text-white flex items-center justify-center transition border border-white/10 cursor-pointer" title="Zoom Out (-)">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 12h-15"/></svg>
                </button>
                <button type="button" onclick="resetZoom()" class="px-2.5 h-9 rounded-xl bg-white/10 hover:bg-white/20 text-xs font-bold text-white flex items-center justify-center transition border border-white/10 cursor-pointer" title="Reset Zoom">
                    Reset
                </button>
                <!-- Close Button -->
                <button type="button" onclick="closeImageZoom()" class="w-9 h-9 rounded-xl bg-rose-600/80 hover:bg-rose-600 text-white flex items-center justify-center transition shadow-lg cursor-pointer ml-2" title="Close (Esc)">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
        </div>

        <!-- Modal Center Stage (Interactive Image Container) -->
        <div class="relative flex-1 flex items-center justify-center overflow-hidden my-4 select-none" id="zoomStage">
            <img 
                id="zoomedImage" 
                src="{{ $allProductImages[0] }}" 
                alt="Zoomed Product" 
                class="max-w-full max-h-[75vh] object-contain transition-transform duration-200 transform origin-center shadow-2xl cursor-zoom-in"
                style="transform: scale(1);"
                onclick="toggleZoomClick(event)"
            >

            @if($hasMultipleImages)
                <!-- Prev Button In Modal -->
                <button type="button" onclick="event.stopPropagation(); modalPrevSlide();" class="absolute left-4 top-1/2 -translate-y-1/2 w-12 h-12 rounded-2xl bg-white/15 hover:bg-white/30 text-white backdrop-blur-md flex items-center justify-center transition shadow-xl border border-white/10 cursor-pointer">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5"/></svg>
                </button>
                <!-- Next Button In Modal -->
                <button type="button" onclick="event.stopPropagation(); modalNextSlide();" class="absolute right-4 top-1/2 -translate-y-1/2 w-12 h-12 rounded-2xl bg-white/15 hover:bg-white/30 text-white backdrop-blur-md flex items-center justify-center transition shadow-xl border border-white/10 cursor-pointer">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/></svg>
                </button>
            @endif
        </div>

        <!-- Modal Bottom Thumbnails Strip -->
        @if($hasMultipleImages)
            <div class="flex items-center justify-center gap-2 overflow-x-auto py-2 z-20">
                @foreach($allProductImages as $mIdx => $mSrc)
                    <button 
                        type="button" 
                        onclick="goToSlide({{ $mIdx }}); updateModalImage({{ $mIdx }});" 
                        class="modal-thumb-btn w-12 h-12 rounded-xl overflow-hidden border-2 transition shrink-0 cursor-pointer {{ $mIdx === 0 ? 'border-indigo-400 scale-105' : 'border-white/20 opacity-50 hover:opacity-100' }}"
                        data-index="{{ $mIdx }}"
                    >
                        <img src="{{ $mSrc }}" class="w-full h-full object-cover">
                    </button>
                @endforeach
            </div>
        @else
            <div></div>
        @endif
    </div>

</div>

<script>
    const productImages = @json($allProductImages);
    let currentImageIndex = 0;
    let autoSlideTimer = null;
    let currentZoomScale = 1;

    function goToSlide(index) {
        if (!productImages[index]) return;
        currentImageIndex = index;

        // 1. Butter-smooth horizontal track translation
        const track = document.getElementById('productSliderTrack');
        if (track) {
            track.style.transform = `translateX(-${index * 100}%)`;
        }
        
        // 2. Counter update
        const counter = document.getElementById('sliderCurrentNum');
        if (counter) counter.textContent = index + 1;

        // 3. Thumbnails active state & auto-center in strip
        document.querySelectorAll('.thumb-btn').forEach((btn, idx) => {
            if (idx === index) {
                btn.className = 'thumb-btn relative w-16 h-16 sm:w-18 sm:h-18 rounded-2xl overflow-hidden border-2 transition-all duration-200 shrink-0 cursor-pointer bg-slate-50 flex items-center justify-center p-1.5 border-indigo-600 shadow-md ring-4 ring-indigo-500/20 scale-105 opacity-100';
                btn.scrollIntoView({ behavior: 'smooth', block: 'nearest', inline: 'center' });
            } else {
                btn.className = 'thumb-btn relative w-16 h-16 sm:w-18 sm:h-18 rounded-2xl overflow-hidden border-2 transition-all duration-200 shrink-0 cursor-pointer bg-slate-50 flex items-center justify-center p-1.5 border-slate-200/90 opacity-60 hover:opacity-100 hover:border-slate-300';
            }
        });
    }

    function nextSlide() {
        if (productImages.length <= 1) return;
        goToSlide((currentImageIndex + 1) % productImages.length);
    }

    function prevSlide() {
        if (productImages.length <= 1) return;
        goToSlide((currentImageIndex - 1 + productImages.length) % productImages.length);
    }

    function startAutoSlide() {
        if (productImages.length > 1) {
            stopAutoSlide();
            autoSlideTimer = setInterval(nextSlide, 3800);
        }
    }

    function stopAutoSlide() {
        if (autoSlideTimer) {
            clearInterval(autoSlideTimer);
            autoSlideTimer = null;
        }
    }

    // Auto-slide pause on hover
    const sliderContainer = document.getElementById('productImageSliderContainer');
    if (sliderContainer) {
        sliderContainer.addEventListener('mouseenter', stopAutoSlide);
        sliderContainer.addEventListener('mouseleave', startAutoSlide);

        // Touch Swipe Gestures
        let touchStartX = 0;
        let touchEndX = 0;

        sliderContainer.addEventListener('touchstart', function(e) {
            touchStartX = e.changedTouches[0].screenX;
            stopAutoSlide();
        }, { passive: true });

        sliderContainer.addEventListener('touchend', function(e) {
            touchEndX = e.changedTouches[0].screenX;
            const threshold = 40;
            if (touchEndX < touchStartX - threshold) {
                nextSlide();
            } else if (touchEndX > touchStartX + threshold) {
                prevSlide();
            }
            startAutoSlide();
        }, { passive: true });
    }

    // Start auto slide on load
    startAutoSlide();

    // Zoom Lightbox Modal
    function openImageZoom(index) {
        stopAutoSlide();
        currentImageIndex = index;
        updateModalImage(index);
        document.getElementById('imageZoomModal').classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    }

    function closeImageZoom() {
        document.getElementById('imageZoomModal').classList.add('hidden');
        document.body.style.overflow = '';
        resetZoom();
        startAutoSlide();
    }

    function updateModalImage(index) {
        currentImageIndex = index;
        const zoomImg = document.getElementById('zoomedImage');
        if (zoomImg) {
            zoomImg.src = productImages[index];
        }
        const counter = document.getElementById('zoomModalCounter');
        if (counter) {
            counter.textContent = `${index + 1} of ${productImages.length}`;
        }
        document.querySelectorAll('.modal-thumb-btn').forEach((btn, idx) => {
            if (idx === index) {
                btn.className = 'modal-thumb-btn w-12 h-12 rounded-xl overflow-hidden border-2 transition shrink-0 cursor-pointer border-indigo-400 scale-105';
            } else {
                btn.className = 'modal-thumb-btn w-12 h-12 rounded-xl overflow-hidden border-2 transition shrink-0 cursor-pointer border-white/20 opacity-50 hover:opacity-100';
            }
        });
        resetZoom();
    }

    function modalNextSlide() {
        if (productImages.length <= 1) return;
        const nextIdx = (currentImageIndex + 1) % productImages.length;
        goToSlide(nextIdx);
        updateModalImage(nextIdx);
    }

    function modalPrevSlide() {
        if (productImages.length <= 1) return;
        const prevIdx = (currentImageIndex - 1 + productImages.length) % productImages.length;
        goToSlide(prevIdx);
        updateModalImage(prevIdx);
    }

    function applyZoom() {
        const img = document.getElementById('zoomedImage');
        if (!img) return;
        img.style.transform = `scale(${currentZoomScale})`;
        if (currentZoomScale > 1) {
            img.classList.remove('cursor-zoom-in');
            img.classList.add('cursor-zoom-out');
        } else {
            img.classList.remove('cursor-zoom-out');
            img.classList.add('cursor-zoom-in');
        }
    }

    function zoomIn() {
        currentZoomScale = Math.min(currentZoomScale + 0.5, 3);
        applyZoom();
    }

    function zoomOut() {
        currentZoomScale = Math.max(currentZoomScale - 0.5, 1);
        applyZoom();
    }

    function resetZoom() {
        currentZoomScale = 1;
        applyZoom();
    }

    function toggleZoomClick(event) {
        if (currentZoomScale === 1) {
            currentZoomScale = 2;
        } else {
            currentZoomScale = 1;
        }
        applyZoom();
    }

    // Keyboard support for modal
    document.addEventListener('keydown', function(e) {
        const modal = document.getElementById('imageZoomModal');
        if (modal && !modal.classList.contains('hidden')) {
            if (e.key === 'Escape') closeImageZoom();
            if (e.key === 'ArrowRight') modalNextSlide();
            if (e.key === 'ArrowLeft') modalPrevSlide();
        }
    });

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

    const qtyInput = document.getElementById('product-qty');
    if (qtyInput) {
        qtyInput.addEventListener('change', function() {
            let v = parseInt(this.value) || 1;
            document.getElementById('cart-form-qty').value = v;
            document.getElementById('buy-now-qty').value = v;
        });
    }
</script>
@endsection
