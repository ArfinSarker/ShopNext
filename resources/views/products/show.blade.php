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
                            <div class="w-full h-full shrink-0 relative bg-slate-100">
                                <img 
                                    src="{{ $imgSrc }}" 
                                    alt="{{ $product->name }} - View {{ $idx + 1 }}" 
                                    class="w-full h-full object-cover cursor-zoom-in transition-transform duration-300 hover:scale-[1.02]"
                                    onclick="openImageZoom({{ $idx }})"
                                    loading="{{ $idx === 0 ? 'eager' : 'lazy' }}"
                                    draggable="false"
                                >
                            </div>
                        @endforeach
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
                                        class="thumb-btn relative w-16 h-16 sm:w-18 sm:h-18 rounded-2xl overflow-hidden border-2 transition-all duration-200 shrink-0 cursor-pointer bg-slate-100 {{ $idx === 0 ? 'border-indigo-600 shadow-md ring-4 ring-indigo-500/20 scale-105 opacity-100' : 'border-slate-200/90 opacity-60 hover:opacity-100 hover:border-slate-300' }}"
                                        data-index="{{ $idx }}"
                                        title="View Image {{ $idx + 1 }}"
                                    >
                                        <img src="{{ $imgSrc }}" alt="{{ $product->name }} Thumbnail {{ $idx + 1 }}" class="w-full h-full object-cover pointer-events-none select-none">
                                    </button>
                            @endforeach
                        </div>
                    </div>
                @endif

            </div>

            <!-- Right Column: Product Details & Purchase Form -->
            <div class="lg:col-span-7 flex flex-col justify-between">
                <div>
                    <!-- Category & Status Badges -->
                    <div class="flex flex-wrap items-center gap-2 mb-3.5">
                        <span class="px-3 py-1 rounded-xl bg-indigo-50 text-indigo-700 text-xs font-bold border border-indigo-100">
                            {{ $product->category }}
                        </span>

                        @if($product->is_featured)
                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-xl bg-amber-500 text-white text-[11px] font-black uppercase tracking-wider shadow-2xs">
                                <span>★</span> Featured
                            </span>
                        @endif

                        @if($product->isAvailable())
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-xl bg-emerald-50 text-emerald-700 border border-emerald-200 text-xs font-bold">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                                <span>In Stock ({{ $product->stock }} {{ Str::plural($product->unit, $product->stock) }})</span>
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-xl bg-rose-50 text-rose-700 border border-rose-200 text-xs font-bold">
                                Out of Stock
                            </span>
                        @endif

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
                        <div class="min-w-0">
                            <span class="text-[11px] font-extrabold text-indigo-900/60 uppercase tracking-wider block">Product Price</span>
                            <div class="flex flex-wrap items-center gap-2.5 mt-1">
                                <span class="text-3xl sm:text-4xl font-black text-indigo-950 font-display tracking-tight whitespace-nowrap">
                                    ৳{{ number_format($product->price, 2) }}
                                </span>
                                @if($product->hasDiscount())
                                    <span class="text-base text-slate-400 line-through font-bold whitespace-nowrap">
                                        ৳{{ number_format($product->original_price, 2) }}
                                    </span>
                                    <span class="px-2.5 py-1 rounded-lg bg-rose-600 text-white text-[11px] font-black uppercase tracking-wide whitespace-nowrap shrink-0 shadow-2xs">
                                        Save {{ $product->discount_percent }}%
                                    </span>
                                @endif
                            </div>
                        </div>
                        @php
                            $feeInside = \App\Models\PlatformSetting::getDeliveryFeeInside();
                            $feeOutside = \App\Models\PlatformSetting::getDeliveryFeeOutside();
                            $activeDeliveryZone = session('delivery_zone', (auth()->check() && auth()->user()->city && strcasecmp(trim(auth()->user()->city), 'Dhaka') !== 0 ? 'Outside Dhaka' : 'Dhaka'));
                            if (!in_array($activeDeliveryZone, ['Dhaka', 'Outside Dhaka'], true)) {
                                $activeDeliveryZone = 'Dhaka';
                            }
                        @endphp
                        <div class="sm:text-right sm:border-l sm:border-indigo-200/70 sm:pl-5 text-xs text-indigo-900/80 space-y-1 shrink-0 whitespace-nowrap">
                            <div><span class="font-bold text-slate-700">Stock:</span> <span class="font-semibold text-emerald-700">{{ $product->stock }} {{ Str::plural($product->unit, $product->stock) }}</span></div>
                            <div><span class="font-bold text-slate-700">Delivery:</span> Inside Dhaka ৳{{ number_format($feeInside, 0) }} / Outside ৳{{ number_format($feeOutside, 0) }}</div>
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

                    <!-- Delivery Location Selection -->
                    <div class="mb-5">
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                            Select Delivery Location:
                        </label>
                        <div class="grid grid-cols-2 gap-2.5">
                            <button type="button" onclick="selectDeliveryZone('Dhaka')" data-zone-btn="Dhaka"
                                    class="delivery-zone-btn px-4 py-2.5 rounded-xl text-left border transition cursor-pointer {{ $activeDeliveryZone === 'Dhaka' ? 'border-indigo-600 bg-indigo-50 text-indigo-700 shadow-xs' : 'border-slate-200 bg-white text-slate-700 hover:border-slate-300' }}">
                                <span class="block text-xs font-extrabold">Inside Dhaka</span>
                                <span class="block text-[11px] font-bold opacity-85">Delivery Fee: ৳{{ number_format($feeInside, 0) }}</span>
                            </button>
                            <button type="button" onclick="selectDeliveryZone('Outside Dhaka')" data-zone-btn="Outside Dhaka"
                                    class="delivery-zone-btn px-4 py-2.5 rounded-xl text-left border transition cursor-pointer {{ $activeDeliveryZone === 'Outside Dhaka' ? 'border-indigo-600 bg-indigo-50 text-indigo-700 shadow-xs' : 'border-slate-200 bg-white text-slate-700 hover:border-slate-300' }}">
                                <span class="block text-xs font-extrabold">Outside Dhaka</span>
                                <span class="block text-[11px] font-bold opacity-85">Delivery Fee: ৳{{ number_format($feeOutside, 0) }}</span>
                            </button>
                        </div>
                    </div>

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
                                <input type="hidden" name="delivery_zone" id="cart-form-zone" value="{{ $activeDeliveryZone }}">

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
                                <input type="hidden" name="delivery_zone" id="buy-now-zone" value="{{ $activeDeliveryZone }}">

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
                                    <a href="{{ route('seller.products.edit', $product) }}" class="h-9 px-3.5 rounded-xl bg-amber-500 hover:bg-amber-400 text-slate-900 font-bold transition inline-flex items-center gap-1.5 shadow-2xs">
                                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10"/></svg>
                                        <span>Edit Product</span>
                                    </a>

                                    <form action="{{ route('seller.products.destroy', $product) }}" method="POST" class="inline m-0" data-confirm-title="Delete Product" data-confirm="Are you sure you want to delete this product? This action cannot be undone." data-confirm-btn="Delete Product">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="h-9 px-3.5 rounded-xl bg-rose-50 hover:bg-rose-600 text-rose-600 hover:text-white border border-rose-200 hover:border-rose-600 font-bold transition inline-flex items-center gap-1.5 cursor-pointer shadow-2xs">
                                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/></svg>
                                            <span>Delete</span>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @endif
                    @endauth
                </div>
            </div>

        </div>

        <!-- Full-Width Verified Seller Store Banner (Section 4.2) -->
        @php
            $sellerName = $product->seller->store_name ?? $product->seller->name ?? 'ShopNext Official';
        @endphp
        <div class="border-t border-slate-100 px-6 sm:px-10 py-5 bg-gradient-to-r from-slate-50 via-indigo-50/40 to-purple-50/30">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white rounded-2xl p-4 sm:p-5 border border-slate-200/90 shadow-2xs">
                <div class="flex items-center gap-4 min-w-0">
                    <div class="relative shrink-0">
                        @if($product->seller?->store_logo_url)
                            <img src="{{ $product->seller->store_logo_url }}" alt="{{ $sellerName }}" class="w-12 h-12 sm:w-14 sm:h-14 rounded-2xl object-cover shadow-md border border-slate-200 bg-white">
                        @else
                            <div class="w-12 h-12 sm:w-14 sm:h-14 rounded-2xl bg-gradient-to-tr from-indigo-600 to-purple-600 text-white font-black text-base sm:text-lg flex items-center justify-center shadow-md shadow-indigo-600/20">
                                {{ strtoupper(substr($sellerName, 0, 2)) }}
                            </div>
                        @endif
                        <span class="absolute -bottom-1 -right-1 flex h-3.5 w-3.5">
                            <span class="relative inline-flex rounded-full h-3.5 w-3.5 bg-emerald-500 border-2 border-white"></span>
                        </span>
                    </div>

                    <div class="min-w-0">
                        <div class="flex flex-wrap items-center gap-2 mb-0.5">
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-extrabold uppercase tracking-wider bg-indigo-50 text-indigo-700 border border-indigo-200">
                                <svg class="w-3 h-3 text-indigo-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                                Verified Seller
                            </span>
                            @if($product->seller?->city)
                                <span class="text-[11px] font-semibold text-slate-500">&bull; {{ $product->seller->city }}</span>
                            @endif
                        </div>
                        <h4 class="text-sm sm:text-base font-black text-slate-900 font-display truncate">
                            {{ $sellerName }}
                        </h4>
                        <p class="text-xs text-slate-500 truncate mt-0.5">
                            {{ $product->seller?->store_description ?? 'Trusted ShopNext merchant delivering quality products across Bangladesh.' }}
                        </p>
                    </div>
                </div>

                <a href="{{ route('products.index', ['seller' => $product->seller_id]) }}" class="h-10 px-5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-extrabold shadow-sm shadow-indigo-600/20 transition-all inline-flex items-center justify-center gap-2 shrink-0 group">
                    <span>Visit Store</span>
                    <svg class="w-3.5 h-3.5 text-indigo-200 group-hover:translate-x-0.5 transition-transform" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                    </svg>
                </a>
            </div>
        </div>

        <!-- Specifications & Full Description (Section 4.5 Item 5 & 6) -->
        <div class="border-t border-slate-100 p-6 sm:p-10 bg-slate-50/60">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Description Card -->
                <div class="bg-white rounded-2xl p-5 sm:p-6 border border-slate-200/90 shadow-2xs flex flex-col">
                    <div class="flex items-center gap-3 pb-3.5 mb-4 border-b border-slate-100">
                        <div class="w-8 h-8 rounded-xl bg-indigo-50 text-indigo-600 border border-indigo-100 flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25H12" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-sm sm:text-base font-black text-slate-900 font-display">Product Description</h3>
                            <p class="text-[11px] text-slate-400 font-medium">Overview &amp; key product highlights</p>
                        </div>
                    </div>

                    @if(!empty($product->description))
                        <div class="prose max-w-none text-slate-600 text-xs sm:text-sm leading-relaxed whitespace-pre-line font-medium">
                            {{ $product->description }}
                        </div>
                    @else
                        <div class="flex-1 flex flex-col items-center justify-center p-6 rounded-xl bg-slate-50/80 border border-dashed border-slate-200 text-center">
                            <span class="text-xs font-semibold text-slate-400">No detailed description provided by the seller.</span>
                        </div>
                    @endif
                </div>

                <!-- Specifications Card (Section 4.5 Item 6) -->
                <div class="bg-white rounded-2xl p-5 sm:p-6 border border-slate-200/90 shadow-2xs flex flex-col">
                    <div class="flex items-center gap-3 pb-3.5 mb-4 border-b border-slate-100">
                        <div class="w-8 h-8 rounded-xl bg-purple-50 text-purple-600 border border-purple-100 flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9.594 3.94c.09-.542.56-.94 1.11-.94h2.593c.55 0 1.02.398 1.11.94l.213 1.281c.063.374.313.686.645.87.074.04.147.083.22.127.324.196.72.257 1.075.124l1.217-.456a1.125 1.125 0 011.37.49l1.296 2.247a1.125 1.125 0 01-.26 1.431l-1.003.827c-.293.24-.438.613-.431.992a6.759 6.759 0 010 .255c-.007.378.138.75.43.99l1.005.828c.424.35.534.954.26 1.43l-1.298 2.247a1.125 1.125 0 01-1.369.491l-1.217-.456c-.355-.133-.75-.072-1.076.124a6.57 6.57 0 01-.22.128c-.331.183-.581.495-.644.869l-.213 1.28c-.09.543-.56.941-1.11.941h-2.594c-.55 0-1.02-.398-1.11-.94l-.213-1.281c-.062-.374-.312-.686-.644-.87a6.52 6.52 0 01-.22-.127c-.325-.196-.72-.257-1.076-.124l-1.217.456a1.125 1.125 0 01-1.369-.49l-1.297-2.247a1.125 1.125 0 01.26-1.431l1.004-.827c.292-.24.437-.613.43-.992a6.932 6.932 0 010-.255c.007-.378-.138-.75-.43-.99l-1.004-.828a1.125 1.125 0 01-.26-1.43l1.297-2.247a1.125 1.125 0 011.37-.491l1.216.456c.356.133.751.072 1.076-.124.072-.044.146-.087.22-.128.332-.183.582-.495.644-.869l.214-1.281z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-sm sm:text-base font-black text-slate-900 font-display">Technical Specifications</h3>
                            <p class="text-[11px] text-slate-400 font-medium">Dimensions, materials &amp; item attributes</p>
                        </div>
                    </div>

                    @php $specs = $product->specifications_list; @endphp
                    @if(!empty($specs))
                        <div class="rounded-xl border border-slate-200/80 overflow-hidden bg-white">
                            <table class="w-full text-xs text-left">
                                <tbody class="divide-y divide-slate-100">
                                    @foreach($specs as $key => $val)
                                        <tr class="hover:bg-slate-50/80 transition-colors">
                                            <td class="px-4 py-2.5 font-bold text-slate-700 bg-slate-50/70 w-2/5">{{ $key }}</td>
                                            <td class="px-4 py-2.5 text-slate-600 font-medium">{{ $val }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="flex-1 flex flex-col items-center justify-center p-6 rounded-xl bg-slate-50/80 border border-dashed border-slate-200 text-center">
                            <span class="text-xs font-semibold text-slate-400">No specific attributes listed for this product.</span>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Customer Reviews & Rating Section (Section 4.5 Item 10 & 11, Section 4.16) -->
        <div class="border-t border-slate-100 p-6 sm:p-10 bg-white">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6 pb-4 border-b border-slate-100">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-500 border border-amber-100 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                        </svg>
                    </div>
                    <div>
                        <div class="flex items-center gap-2">
                            <h3 class="text-base sm:text-lg font-black text-slate-900 font-display">Customer Reviews &amp; Ratings</h3>
                            <span class="px-2.5 py-0.5 rounded-full bg-indigo-50 text-indigo-700 border border-indigo-100 text-xs font-extrabold">{{ $product->reviews->count() }}</span>
                        </div>
                        <p class="text-xs text-slate-500 mt-0.5 font-medium">Verified purchaser feedback &amp; product ratings</p>
                    </div>
                </div>

                <div class="inline-flex items-center gap-2.5 px-4 py-2 rounded-2xl bg-slate-50 border border-slate-200/80 self-start sm:self-auto">
                    <span class="text-lg font-black font-display text-slate-900">{{ number_format($product->rating_avg, 1) }}</span>
                    <div class="flex items-center gap-0.5 text-amber-400">
                        @for($s = 1; $s <= 5; $s++)
                            <svg class="w-3.5 h-3.5 {{ $s <= round($product->rating_avg) ? 'text-amber-400 fill-current' : 'text-slate-200 fill-current' }}" viewBox="0 0 20 20">
                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                            </svg>
                        @endfor
                    </div>
                    <span class="text-[11px] font-bold text-slate-500">out of 5.0</span>
                </div>
            </div>

            @if($sortedReviews->isEmpty())
                <div class="p-8 sm:p-10 rounded-2xl bg-slate-50/70 border border-dashed border-slate-200 text-center">
                    <div class="w-12 h-12 rounded-2xl bg-amber-50 border border-amber-100 text-amber-500 flex items-center justify-center mx-auto mb-3">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M11.48 3.499a.562.562 0 011.04 0l2.125 5.111a.563.563 0 00.475.345l5.518.442c.499.04.701.663.321.988l-4.204 3.602a.563.563 0 00-.182.557l1.285 5.385a.562.562 0 01-.84.61l-4.725-2.885a.563.563 0 00-.586 0L6.982 20.54a.562.562 0 01-.84-.61l1.285-5.386a.562.562 0 00-.182-.557l-4.204-3.602a.563.563 0 01.321-.988l5.518-.442a.563.563 0 00.475-.345L11.48 3.5z" />
                        </svg>
                    </div>
                    <h4 class="text-sm font-extrabold text-slate-800 mb-1">No Customer Reviews Yet</h4>
                    <p class="text-xs text-slate-500 max-w-md mx-auto">Be the first verified buyer to share your experience after your order is delivered.</p>
                </div>
            @else
                @php
                    $reactionMeta = [
                        'like' => ['emoji' => '👍', 'label' => 'Like'],
                        'love' => ['emoji' => '❤️', 'label' => 'Love'],
                        'helpful' => ['emoji' => '💡', 'label' => 'Helpful'],
                        'wow' => ['emoji' => '😮', 'label' => 'Wow'],
                    ];
                @endphp
                <div class="grid grid-cols-1 gap-4">
                    @foreach($sortedReviews as $rev)
                        @php
                            $userReaction = auth()->check() ? optional($rev->reactions->firstWhere('user_id', auth()->id()))->type : null;
                            $reactionCounts = $rev->reactions->groupBy('type')->map->count()->toArray();
                            $totalReactions = $rev->reactions->count();
                            $repliesCount = $rev->replies->count();
                        @endphp
                        <div id="review-{{ $rev->id }}"
                             class="p-5 sm:p-6 rounded-2xl bg-slate-50/70 border border-slate-200/80 hover:border-indigo-200 transition-all text-xs flex flex-col justify-between scroll-mt-24"
                             data-review-card="{{ $rev->id }}">
                            <div>
                                <div class="flex items-center justify-between gap-2 mb-3">
                                    <div class="flex items-center gap-2.5 min-w-0">
                                        <div class="w-9 h-9 rounded-xl bg-indigo-600 text-white font-black flex items-center justify-center text-xs shrink-0">
                                            {{ strtoupper(substr($rev->user->name ?? 'U', 0, 1)) }}
                                        </div>
                                        <div class="min-w-0">
                                            <span class="font-bold text-slate-900 text-sm block truncate">{{ $rev->user->name ?? 'Verified Buyer' }}</span>
                                            <span class="text-[10px] text-emerald-600 font-bold inline-flex items-center gap-1">
                                                ✓ Verified Purchase &bull; <span class="text-slate-400 font-medium">{{ $rev->created_at->diffForHumans() }}</span>
                                            </span>
                                        </div>
                                    </div>
                                    <div class="flex items-center gap-0.5 text-amber-400 shrink-0">
                                        @for($i = 1; $i <= 5; $i++)
                                            <svg class="w-4 h-4 {{ $i <= $rev->rating ? 'text-amber-400 fill-current' : 'text-slate-200 fill-current' }}" viewBox="0 0 20 20">
                                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                            </svg>
                                        @endfor
                                    </div>
                                </div>

                                <p class="text-slate-700 text-xs sm:text-sm leading-relaxed">{{ $rev->comment }}</p>

                                @if(!empty($rev->image_urls))
                                    <div class="flex flex-wrap gap-2.5 mt-3">
                                        @foreach($rev->image_urls as $imgUrl)
                                            <a href="{{ $imgUrl }}" target="_blank"
                                               class="group relative w-20 h-20 rounded-xl overflow-hidden border border-slate-200 bg-white shadow-2xs hover:border-indigo-400 transition">
                                                <img src="{{ $imgUrl }}" alt="Customer review photo" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" loading="lazy">
                                            </a>
                                        @endforeach
                                    </div>
                                @endif
                            </div>

                            <!-- FB-Style Engagement Summary & Action Bar -->
                            <div class="mt-4 pt-3 border-t border-slate-200/70">
                                <div class="flex flex-wrap items-center justify-between gap-3">
                                    <!-- Reactions Picker + Summary -->
                                    <div class="flex flex-wrap items-center gap-1.5">
                                        @auth
                                            @foreach($reactionMeta as $rKey => $rInfo)
                                                @php $rCount = $reactionCounts[$rKey] ?? 0; $isActiveR = ($userReaction === $rKey); @endphp
                                                <button type="button"
                                                        onclick="toggleReviewReaction({{ $rev->id }}, '{{ $rKey }}', '{{ route('reviews.react', $rev) }}')"
                                                        data-react-btn="{{ $rev->id }}-{{ $rKey }}"
                                                        class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-bold border transition cursor-pointer {{ $isActiveR ? 'bg-indigo-600 text-white border-indigo-600 shadow-2xs' : 'bg-white text-slate-600 border-slate-200 hover:border-indigo-300' }}">
                                                    <span>{{ $rInfo['emoji'] }}</span>
                                                    <span>{{ $rInfo['label'] }}</span>
                                                    <span class="tabular-nums opacity-85" data-react-count="{{ $rev->id }}-{{ $rKey }}">{{ $rCount > 0 ? $rCount : '' }}</span>
                                                </button>
                                            @endforeach
                                        @else
                                            <div class="inline-flex items-center gap-2 text-[11px] font-bold text-slate-500">
                                                @foreach($reactionMeta as $rKey => $rInfo)
                                                    @if(($reactionCounts[$rKey] ?? 0) > 0)
                                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-white border border-slate-200">
                                                            <span>{{ $rInfo['emoji'] }}</span>
                                                            <span>{{ $reactionCounts[$rKey] }}</span>
                                                        </span>
                                                    @endif
                                                @endforeach
                                                <a href="{{ route('login') }}" class="text-indigo-600 hover:underline font-bold">Sign in to react</a>
                                            </div>
                                        @endauth
                                    </div>

                                    <!-- Reply Toggle & Total Counts -->
                                    <div class="flex items-center gap-3">
                                        <span class="text-[11px] font-bold text-slate-500" id="review-total-reacts-{{ $rev->id }}">
                                            {{ $totalReactions }} {{ Str::plural('React', $totalReactions) }}
                                        </span>
                                        <button type="button"
                                                onclick="toggleRepliesDrawer({{ $rev->id }}, true)"
                                                class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white border border-slate-200 hover:border-indigo-300 text-slate-700 font-bold text-[11px] transition cursor-pointer">
                                            <svg class="w-3.5 h-3.5 text-indigo-500" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 8.25h9m-9 3H12m-9.75 1.51c0 1.6 1.123 2.994 2.707 3.227 1.129.166 2.27.293 3.423.379.35.026.67.21.865.501L12 21l2.755-4.133a1.14 1.14 0 01.865-.501 48.172 48.172 0 003.423-.379c1.584-.233 2.707-1.626 2.707-3.228V6.741c0-1.602-1.123-2.995-2.707-3.228A48.394 48.394 0 0012 3c-2.392 0-4.744.175-7.043.513C3.373 3.746 2.25 5.14 2.25 6.741v6.018z" />
                                            </svg>
                                            <span>Reply (<span id="review-reply-count-{{ $rev->id }}">{{ $repliesCount }}</span>)</span>
                                        </button>
                                    </div>
                                </div>

                                <!-- Facebook-Style Collapsible Replies Dropdown Toggle -->
                                <div class="mt-2.5 {{ $repliesCount === 0 ? 'hidden' : '' }}" id="review-replies-toggle-wrap-{{ $rev->id }}">
                                    <button type="button"
                                            onclick="toggleRepliesDrawer({{ $rev->id }}, false)"
                                            id="review-replies-toggle-{{ $rev->id }}"
                                            class="inline-flex items-center gap-1.5 text-[11px] font-extrabold text-indigo-600 hover:text-indigo-500 transition cursor-pointer">
                                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2.3" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 15l6-6m0 0l-6-6m6 6H9a6 6 0 000 12h3" />
                                        </svg>
                                        <span id="review-replies-toggle-text-{{ $rev->id }}">View {{ $repliesCount }} {{ Str::plural('reply', $repliesCount) }}</span>
                                        <svg id="review-replies-chevron-{{ $rev->id }}" class="w-3.5 h-3.5 transition-transform duration-200" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                                        </svg>
                                    </button>
                                </div>

                                <!-- Collapsible Replies Drawer (Closed by default like Facebook) -->
                                <div class="hidden mt-3 space-y-2.5" id="review-replies-drawer-{{ $rev->id }}">
                                    <!-- Replies Thread -->
                                    <div class="space-y-2.5 pl-3 sm:pl-5 border-l-2 border-indigo-200/70 {{ $repliesCount === 0 ? 'hidden' : '' }}" id="review-replies-list-{{ $rev->id }}">
                                        @foreach($rev->replies as $reply)
                                            @php
                                                $replyRole = 'Customer';
                                                $replyBadgeClass = 'bg-slate-100 text-slate-600 border-slate-200';
                                                if ($reply->user && $reply->user->isAdmin()) {
                                                    $replyRole = 'Admin';
                                                    $replyBadgeClass = 'bg-rose-50 text-rose-700 border-rose-200';
                                                } elseif ($reply->user && (int) $reply->user_id === (int) $product->seller_id) {
                                                    $replyRole = 'Seller';
                                                    $replyBadgeClass = 'bg-indigo-50 text-indigo-700 border-indigo-200';
                                                }
                                            @endphp
                                            <div class="p-3 rounded-xl bg-white border border-slate-200/80 flex items-start justify-between gap-3" data-reply-id="{{ $reply->id }}">
                                                <div class="flex items-start gap-2.5 min-w-0">
                                                    @if($reply->user?->store_logo_url)
                                                        <img src="{{ $reply->user->store_logo_url }}" alt="{{ $reply->user->name }}" class="w-7 h-7 rounded-lg object-cover shrink-0 border border-slate-200 bg-white">
                                                    @else
                                                        <div class="w-7 h-7 rounded-lg bg-slate-800 text-white font-black flex items-center justify-center text-[10px] shrink-0">
                                                            {{ strtoupper(substr($reply->user->name ?? 'U', 0, 1)) }}
                                                        </div>
                                                    @endif
                                                    <div class="min-w-0">
                                                        <div class="flex flex-wrap items-center gap-1.5">
                                                            <span class="font-bold text-slate-900">{{ $reply->user->name ?? 'User' }}</span>
                                                            <span class="px-1.5 py-0.5 rounded text-[9px] font-extrabold uppercase border {{ $replyBadgeClass }}">{{ $replyRole }}</span>
                                                            <span class="text-[10px] text-slate-400">{{ $reply->created_at->diffForHumans() }}</span>
                                                        </div>
                                                        <p class="text-slate-600 mt-1 leading-relaxed break-words">{{ $reply->comment }}</p>
                                                    </div>
                                                </div>
                                                @auth
                                                    @if((int) $reply->user_id === (int) auth()->id() || auth()->user()->isAdmin())
                                                        <form action="{{ route('reviews.replies.destroy', $reply) }}" method="POST"
                                                              data-confirm-title="Delete Reply"
                                                              data-confirm="Are you sure you want to delete this reply?"
                                                              data-confirm-btn="Delete"
                                                              class="shrink-0">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="text-[10px] font-bold text-rose-500 hover:text-rose-700 cursor-pointer">Delete</button>
                                                        </form>
                                                    @endif
                                                @endauth
                                            </div>
                                        @endforeach
                                    </div>

                                    <!-- Inline Reply Form -->
                                    @auth
                                        <form onsubmit="submitReviewReply(event, {{ $rev->id }}, '{{ route('reviews.replies.store', $rev) }}')"
                                              id="review-reply-form-{{ $rev->id }}"
                                              class="flex items-center gap-2 pl-3 sm:pl-5">
                                            @csrf
                                            <input type="text"
                                                   id="review-reply-input-{{ $rev->id }}"
                                                   placeholder="Write a reply to {{ $rev->user->name ?? 'this review' }}..."
                                                   required
                                                   maxlength="1000"
                                                   class="flex-1 px-3.5 py-2 rounded-xl border border-slate-200 bg-white text-xs text-slate-900 focus:ring-2 focus:ring-indigo-500 outline-none">
                                            <button type="submit"
                                                    class="px-4 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-extrabold text-xs transition cursor-pointer shrink-0">
                                                Post Reply
                                            </button>
                                        </form>
                                    @else
                                        <div class="pl-3 sm:pl-5 text-[11px] text-slate-500">
                                            <a href="{{ route('login') }}" class="text-indigo-600 font-bold hover:underline">Sign in</a> to write a reply.
                                        </div>
                                    @endauth
                                </div>
                            </div>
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
                btn.className = 'thumb-btn relative w-16 h-16 sm:w-18 sm:h-18 rounded-2xl overflow-hidden border-2 transition-all duration-200 shrink-0 cursor-pointer bg-slate-100 border-indigo-600 shadow-md ring-4 ring-indigo-500/20 scale-105 opacity-100';
                btn.scrollIntoView({ behavior: 'smooth', block: 'nearest', inline: 'center' });
            } else {
                btn.className = 'thumb-btn relative w-16 h-16 sm:w-18 sm:h-18 rounded-2xl overflow-hidden border-2 transition-all duration-200 shrink-0 cursor-pointer bg-slate-100 border-slate-200/90 opacity-60 hover:opacity-100 hover:border-slate-300';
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

    function selectDeliveryZone(zone) {
        const cartZone = document.getElementById('cart-form-zone');
        const buyZone = document.getElementById('buy-now-zone');
        if (cartZone) cartZone.value = zone;
        if (buyZone) buyZone.value = zone;
        document.querySelectorAll('.delivery-zone-btn').forEach(btn => {
            if (btn.getAttribute('data-zone-btn') === zone) {
                btn.className = 'delivery-zone-btn px-4 py-2.5 rounded-xl text-left border transition cursor-pointer border-indigo-600 bg-indigo-50 text-indigo-700 shadow-xs';
            } else {
                btn.className = 'delivery-zone-btn px-4 py-2.5 rounded-xl text-left border transition cursor-pointer border-slate-200 bg-white text-slate-700 hover:border-slate-300';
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

    function toggleRepliesDrawer(reviewId, focusInput) {
        const drawer = document.getElementById('review-replies-drawer-' + reviewId);
        const toggleText = document.getElementById('review-replies-toggle-text-' + reviewId);
        const chevron = document.getElementById('review-replies-chevron-' + reviewId);
        const countEl = document.getElementById('review-reply-count-' + reviewId);
        if (!drawer) return;

        const isOpening = drawer.classList.contains('hidden');
        if (focusInput && !isOpening) {
            const input = document.getElementById('review-reply-input-' + reviewId);
            if (input) input.focus();
            return;
        }

        drawer.classList.toggle('hidden');
        const count = countEl ? parseInt(countEl.textContent, 10) || 0 : 0;
        if (toggleText) {
            toggleText.textContent = isOpening
                ? 'Hide replies'
                : ('View ' + count + ' ' + (count === 1 ? 'reply' : 'replies'));
        }
        if (chevron) {
            chevron.classList.toggle('rotate-180', isOpening);
        }

        if (isOpening && focusInput) {
            const input = document.getElementById('review-reply-input-' + reviewId);
            if (input) input.focus();
        }
    }

    async function toggleReviewReaction(reviewId, type, url) {
        try {
            const res = await fetch(url, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify({ type: type })
            });
            const data = await res.json();
            if (!res.ok || !data.success) {
                if (data.message) showShopNextToast(data.message, 'error');
                return;
            }

            ['like', 'love', 'helpful', 'wow'].forEach(function (k) {
                const btn = document.querySelector('[data-react-btn="' + reviewId + '-' + k + '"]');
                const cnt = document.querySelector('[data-react-count="' + reviewId + '-' + k + '"]');
                if (btn) {
                    const active = data.user_reaction === k;
                    btn.className = active
                        ? 'inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-bold border transition cursor-pointer bg-indigo-600 text-white border-indigo-600 shadow-2xs'
                        : 'inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-bold border transition cursor-pointer bg-white text-slate-600 border-slate-200 hover:border-indigo-300';
                }
                if (cnt) {
                    const c = (data.counts && data.counts[k]) ? data.counts[k] : 0;
                    cnt.textContent = c > 0 ? c : '';
                }
            });

            const totalEl = document.getElementById('review-total-reacts-' + reviewId);
            if (totalEl) {
                totalEl.textContent = data.total_reactions + ' ' + (data.total_reactions === 1 ? 'React' : 'Reacts');
            }
        } catch (err) {
            showShopNextToast('Failed to update reaction.', 'error');
        }
    }

    async function submitReviewReply(event, reviewId, url) {
        event.preventDefault();
        const input = document.getElementById('review-reply-input-' + reviewId);
        const comment = input ? input.value.trim() : '';
        if (!comment) return;

        try {
            const res = await fetch(url, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify({ comment: comment })
            });
            const data = await res.json();
            if (!res.ok || !data.success) {
                if (data.message) showShopNextToast(data.message, 'error');
                return;
            }

            const list = document.getElementById('review-replies-list-' + reviewId);
            if (list && data.reply) {
                list.classList.remove('hidden');
                const badgeClass = data.reply.role_label === 'Admin'
                    ? 'bg-rose-50 text-rose-700 border-rose-200'
                    : (data.reply.role_label === 'Seller'
                        ? 'bg-indigo-50 text-indigo-700 border-indigo-200'
                        : 'bg-slate-100 text-slate-600 border-slate-200');

                const item = document.createElement('div');
                item.className = 'p-3 rounded-xl bg-white border border-slate-200/80 flex items-start justify-between gap-3';
                item.setAttribute('data-reply-id', data.reply.id);

                const left = document.createElement('div');
                left.className = 'flex items-start gap-2.5 min-w-0';

                const avatar = document.createElement('div');
                avatar.className = 'w-7 h-7 rounded-lg bg-slate-800 text-white font-black flex items-center justify-center text-[10px] shrink-0';
                avatar.textContent = data.reply.user_initial;

                const body = document.createElement('div');
                body.className = 'min-w-0';

                const meta = document.createElement('div');
                meta.className = 'flex flex-wrap items-center gap-1.5';
                const nameEl = document.createElement('span');
                nameEl.className = 'font-bold text-slate-900';
                nameEl.textContent = data.reply.user_name;
                const roleEl = document.createElement('span');
                roleEl.className = 'px-1.5 py-0.5 rounded text-[9px] font-extrabold uppercase border ' + badgeClass;
                roleEl.textContent = data.reply.role_label;
                const timeEl = document.createElement('span');
                timeEl.className = 'text-[10px] text-slate-400';
                timeEl.textContent = data.reply.created_at_human;
                meta.append(nameEl, roleEl, timeEl);

                const p = document.createElement('p');
                p.className = 'text-slate-600 mt-1 leading-relaxed break-words';
                p.textContent = data.reply.comment;

                body.append(meta, p);
                left.append(avatar, body);
                item.appendChild(left);
                list.appendChild(item);
            }

            if (input) input.value = '';
            const countEl = document.getElementById('review-reply-count-' + reviewId);
            if (countEl) countEl.textContent = data.replies_count;
            const toggleWrap = document.getElementById('review-replies-toggle-wrap-' + reviewId);
            const toggleText = document.getElementById('review-replies-toggle-text-' + reviewId);
            const chevron = document.getElementById('review-replies-chevron-' + reviewId);
            if (toggleWrap) toggleWrap.classList.remove('hidden');
            if (toggleText) toggleText.textContent = 'Hide replies';
            if (chevron) chevron.classList.add('rotate-180');
            showShopNextToast('Reply posted!', 'success');
        } catch (err) {
            showShopNextToast('Failed to post reply.', 'error');
        }
    }

    document.addEventListener('DOMContentLoaded', function () {
        if (window.location.hash && window.location.hash.startsWith('#review-')) {
            const revId = window.location.hash.replace('#review-', '');
            const drawer = document.getElementById('review-replies-drawer-' + revId);
            if (drawer && drawer.classList.contains('hidden')) {
                toggleRepliesDrawer(revId, false);
            }
        }
    });
</script>
@endsection
