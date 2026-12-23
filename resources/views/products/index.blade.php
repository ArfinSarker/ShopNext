@extends('layouts.app')

@section('title', 'Browse Products - ShopNext')

@section('content')
<div class="w-full">

    <!-- Unified Seller Navigation Hub for Authenticated Sellers -->
    @if(auth()->check() && (auth()->user()->isSeller() || auth()->user()->isAdmin()))
        @include('partials.seller-nav')
    @endif

    <!-- Modern Sleek Marketplace Catalog Hero Header -->
    @php
        $isAdminUser = auth()->check() && auth()->user()->isAdmin();
        $isSellerUser = auth()->check() && auth()->user()->isSeller();
        $catalogCategoriesCount = is_countable($categories ?? []) ? count($categories) : 0;

        if ($isSellerUser) {
            $sellerMyProductsCount = \App\Models\Product::where('seller_id', auth()->id())->count();
            $sellerInStockCount = \App\Models\Product::where('seller_id', auth()->id())->where('stock', '>', 0)->count();
            $sellerLowStockCount = \App\Models\Product::where('seller_id', auth()->id())->where('stock', '<=', 5)->count();
        } else {
            $catalogInStockCount = \App\Models\Product::where('status', 'active')->where('stock', '>', 0)->count();
            $catalogFeaturedCount = \App\Models\Product::where('status', 'active')->where('is_featured', true)->count();
            $catalogSellersCount = $isAdminUser ? \App\Models\User::where('role', 'seller')->where('is_approved', true)->count() : 0;
        }
    @endphp
    <div class="rounded-3xl bg-gradient-to-br from-slate-900 via-slate-900 to-indigo-950 border border-slate-800/90 p-5 sm:p-7 text-white shadow-xl mb-8 relative overflow-hidden">
        <div class="absolute -right-20 -top-20 w-72 h-72 bg-indigo-500/15 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute -left-20 -bottom-20 w-64 h-64 bg-emerald-500/10 rounded-full blur-3xl pointer-events-none"></div>

        <div class="relative z-10 flex flex-col lg:flex-row lg:items-center justify-between gap-6">
            <!-- Left Catalog Title & Role-Aware Highlights -->
            <div class="min-w-0 space-y-2.5">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold uppercase tracking-wider {{ $isSellerUser ? 'bg-purple-500/20 text-purple-300 border border-purple-500/30' : 'bg-indigo-500/20 text-indigo-300 border border-indigo-500/30' }}">
                        {{ $isSellerUser ? ($siteSettings['seller_catalog_badge'] ?? 'Store Inventory & Catalog') : ($siteSettings['products_badge'] ?? 'Multi-Vendor Catalog') }}
                    </span>
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[10px] font-extrabold uppercase tracking-wider bg-emerald-500/20 text-emerald-300 border border-emerald-500/30">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                        <span>{{ $totalCount }} Listed Products</span>
                    </span>
                    @if(request('category') && request('category') !== 'All')
                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold uppercase tracking-wider bg-purple-500/20 text-purple-200 border border-purple-500/30">
                            {{ request('category') }}
                        </span>
                    @endif
                </div>

                <h1 class="text-xl sm:text-3xl font-black font-display tracking-tight text-white">
                    @if($isSellerUser && request('scope') === 'my')
                        {{ auth()->user()->store_name ?? 'My Store' }} &bull; Inventory
                    @elseif($isSellerUser)
                        Manage Store &amp; Browse Catalog
                    @else
                        {{ $siteSettings['products_header_title'] ?? 'Explore Marketplace Products' }}
                    @endif
                </h1>

                <div class="flex flex-wrap items-center gap-2 pt-0.5">
                    @if($isSellerUser)
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-xl bg-white/5 border border-white/10 text-[11px] font-semibold text-slate-200">
                            <svg class="w-3.5 h-3.5 text-purple-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M21 7.5l-9-5.25L3 7.5m18 0l-9 5.25m9-5.25v9l-9 5.25M3 7.5l9 5.25M3 7.5v9l9 5.25m0-9v9" /></svg>
                            <span>Real-Time Stock Sync</span>
                        </span>
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-xl bg-white/5 border border-white/10 text-[11px] font-semibold text-slate-200">
                            <svg class="w-3.5 h-3.5 text-emerald-400 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                            <span>Direct Listing Control</span>
                        </span>
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-xl bg-white/5 border border-white/10 text-[11px] font-semibold text-slate-200">
                            <svg class="w-3.5 h-3.5 text-amber-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818l.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                            <span>Fee: {{ number_format(auth()->user()->commission_rate ?? 5, 1) }}%</span>
                        </span>
                    @else
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-xl bg-white/5 border border-white/10 text-[11px] font-semibold text-slate-200">
                            <svg class="w-3.5 h-3.5 text-emerald-400 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                            <span>Verified Sellers</span>
                        </span>
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-xl bg-white/5 border border-white/10 text-[11px] font-semibold text-slate-200">
                            <svg class="w-3.5 h-3.5 text-indigo-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 01-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h1.125c.621 0 1.125-.504 1.125-1.125V14.25m-18 0h18" /></svg>
                            <span>COD &amp; Fast Delivery</span>
                        </span>
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-xl bg-white/5 border border-white/10 text-[11px] font-semibold text-slate-200">
                            <svg class="w-3.5 h-3.5 text-amber-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z" /></svg>
                            <span>SSLCommerz Protected</span>
                        </span>
                    @endif
                </div>
            </div>

            <!-- Right Informative Quick-Stats & Action Strip (Role-Aware) -->
            <div class="flex flex-col sm:items-end gap-3 shrink-0 pt-3 lg:pt-0 border-t lg:border-t-0 border-white/10">
                @if($isSellerUser)
                    <div class="grid grid-cols-3 gap-2.5 w-full sm:w-auto">
                        <a href="{{ route('products.index', ['scope' => 'my']) }}" class="px-3.5 py-2.5 rounded-2xl bg-white/5 hover:bg-white/10 border border-white/10 transition text-center min-w-[92px]">
                            <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block">My Items</span>
                            <span class="text-lg sm:text-xl font-black font-display text-white">{{ number_format($sellerMyProductsCount) }}</span>
                        </a>

                        <div class="px-3.5 py-2.5 rounded-2xl bg-white/5 border border-white/10 text-center min-w-[92px]">
                            <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block">In Stock</span>
                            <span class="text-lg sm:text-xl font-black font-display text-emerald-300">{{ number_format($sellerInStockCount) }}</span>
                        </div>

                        <div class="px-3.5 py-2.5 rounded-2xl bg-white/5 border border-white/10 text-center min-w-[92px]">
                            <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block">Low Stock</span>
                            <span class="text-lg sm:text-xl font-black font-display {{ $sellerLowStockCount > 0 ? 'text-amber-300' : 'text-slate-300' }}">{{ number_format($sellerLowStockCount) }}</span>
                        </div>
                    </div>
                @else
                    <div class="grid grid-cols-3 gap-2.5 w-full sm:w-auto">
                        <div class="px-3.5 py-2.5 rounded-2xl bg-white/5 border border-white/10 text-center min-w-[90px]">
                            <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block">In Stock</span>
                            <span class="text-lg sm:text-xl font-black font-display text-emerald-300">{{ number_format($catalogInStockCount) }}</span>
                        </div>

                        <a href="{{ route('categories.index') }}" class="px-3.5 py-2.5 rounded-2xl bg-white/5 hover:bg-white/10 border border-white/10 transition text-center min-w-[90px]">
                            <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block">Categories</span>
                            <span class="text-lg sm:text-xl font-black font-display text-white">{{ number_format($catalogCategoriesCount) }}</span>
                        </a>

                        @if($isAdminUser)
                            <a href="{{ route('admin.sellers') }}" class="px-3.5 py-2.5 rounded-2xl bg-white/5 hover:bg-white/10 border border-white/10 transition text-center min-w-[90px]">
                                <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block">Sellers</span>
                                <span class="text-lg sm:text-xl font-black font-display text-indigo-300">{{ number_format($catalogSellersCount) }}</span>
                            </a>
                        @else
                            <div class="px-3.5 py-2.5 rounded-2xl bg-white/5 border border-white/10 text-center min-w-[90px]">
                                <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block">Featured</span>
                                <span class="text-lg sm:text-xl font-black font-display text-amber-300">{{ number_format($catalogFeaturedCount) }}</span>
                            </div>
                        @endif
                    </div>
                @endif

                @auth
                    @if(auth()->user()->isSeller() || auth()->user()->isAdmin())
                        <a href="{{ route('seller.products.create') }}" class="h-9 px-4 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white font-bold text-xs shadow-sm transition inline-flex items-center justify-center gap-1.5">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                            </svg>
                            <span>Add New Product</span>
                        </a>
                    @endif
                @endauth
            </div>
        </div>
    </div>

    <!-- Filters, Search & Sort Toolbar (Section 4.4) -->
    <div id="catalog-toolbar" class="bg-white rounded-3xl p-5 sm:p-6 border border-slate-200 shadow-xs mb-8 scroll-mt-24">
        <form id="catalogFilterForm" method="GET" action="{{ route('products.index') }}" class="flex flex-col xl:flex-row items-stretch xl:items-center justify-between gap-3.5">
            <input type="hidden" name="scope" id="catalogScopeInput" value="{{ request('scope', 'all') }}">

            <!-- Search Input (Section 4.4 Item 3) -->
            <div class="relative flex-1 min-w-[220px]">
                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                    </svg>
                </div>
                <input 
                    type="text" 
                    name="search" 
                    id="catalogSearchInput"
                    value="{{ request('search') }}"
                    placeholder="Search products by name, description, brand..."
                    class="w-full pl-11 pr-4 py-2.5 rounded-2xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-indigo-600 focus:outline-none focus:ring-2 focus:ring-indigo-600/20 text-xs sm:text-sm font-normal transition"
                >
            </div>

            <!-- Category Filter (Section 4.4 Item 2) -->
            <div class="flex flex-wrap items-center gap-3">
                <select 
                    name="category" 
                    id="catalogCategorySelect"
                    class="catalog-filter-input px-4 py-2.5 rounded-2xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-indigo-600 text-xs sm:text-sm font-bold text-slate-700 transition cursor-pointer"
                >
                    <option value="All">All Categories</option>
                    @foreach($categories as $cat)
                        @php $catName = is_object($cat) ? $cat->name : $cat; @endphp
                        <option value="{{ $catName }}" {{ request('category') === $catName ? 'selected' : '' }}>{{ $catName }}</option>
                    @endforeach
                </select>

                <!-- Sorting (Section 4.4 Item 5) -->
                <select 
                    name="sort" 
                    id="catalogSortSelect"
                    class="catalog-filter-input px-4 py-2.5 rounded-2xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-indigo-600 text-xs sm:text-sm font-bold text-slate-700 transition cursor-pointer"
                >
                    <option value="latest" {{ request('sort') === 'latest' ? 'selected' : '' }}>Sort: Newest First</option>
                    <option value="price_low" {{ request('sort') === 'price_low' ? 'selected' : '' }}>Price: Low to High</option>
                    <option value="price_high" {{ request('sort') === 'price_high' ? 'selected' : '' }}>Price: High to Low</option>
                    <option value="rating" {{ request('sort') === 'rating' ? 'selected' : '' }}>Rating: High to Low</option>
                </select>

                <!-- In Stock Checkbox (Section 4.4 Item 6) -->
                <label class="flex items-center gap-2 text-xs font-bold text-slate-700 cursor-pointer px-3 py-2.5 rounded-2xl bg-slate-50 border border-slate-200 select-none">
                    <input type="checkbox" name="in_stock" id="catalogInStockCheckbox" value="1" {{ request('in_stock') == '1' ? 'checked' : '' }} class="catalog-filter-input rounded text-indigo-600 cursor-pointer">
                    <span>In Stock Only</span>
                </label>

                <!-- Seller Scope -->
                @auth
                    @if(auth()->user()->isSeller() || auth()->user()->isAdmin())
                        <div class="catalog-scope-wrapper flex items-center bg-slate-100 p-1 rounded-2xl border border-slate-200">
                            <button type="button" onclick="setCatalogScope(event, 'all')" class="px-3 py-1.5 rounded-xl text-xs font-bold transition cursor-pointer {{ request('scope') !== 'my' ? 'bg-white text-indigo-700 shadow-xs' : 'text-slate-600 hover:text-slate-900' }}">
                                All
                            </button>
                            <button type="button" onclick="setCatalogScope(event, 'my')" class="px-3 py-1.5 rounded-xl text-xs font-bold transition cursor-pointer {{ request('scope') === 'my' ? 'bg-indigo-600 text-white shadow-xs' : 'text-slate-600 hover:text-slate-900' }}">
                                My Products
                            </button>
                        </div>
                    @endif
                @endauth

                <button type="submit" class="px-5 py-2.5 rounded-2xl bg-indigo-600 hover:bg-indigo-700 text-white font-bold text-xs sm:text-sm transition cursor-pointer">
                    Filter
                </button>

                @if(request('search') || (request('category') && request('category') !== 'All') || request('sort') || request('in_stock') || request('scope'))
                    <a href="{{ route('products.index') }}#catalog-toolbar" onclick="resetCatalogFilters(event)" class="px-3 py-2.5 rounded-2xl bg-slate-100 hover:bg-slate-200 text-slate-600 font-bold text-xs transition cursor-pointer">
                        ✕ Reset
                    </a>
                @endif
            </div>

        </form>
    </div>

    <!-- Products Catalog Results Container -->
    <div id="products-catalog-results" class="relative min-h-[350px]">
        <!-- Subtle Loading Indicator Overlay -->
        <div id="catalog-loading-overlay" class="hidden absolute inset-0 bg-white/70 backdrop-blur-2xs z-30 rounded-3xl flex items-center justify-center transition-all duration-200">
            <div class="flex items-center gap-2.5 px-5 py-3 rounded-2xl bg-slate-900 text-white text-xs font-bold shadow-2xl border border-slate-700">
                <svg class="animate-spin w-4 h-4 text-indigo-400 shrink-0" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                <span>Updating results...</span>
            </div>
        </div>

        @if($products->isEmpty())
            <div class="bg-white rounded-3xl p-12 text-center border border-slate-200 shadow-sm max-w-md mx-auto">
                <div class="text-4xl mb-3">🔍</div>
                <h3 class="text-base font-bold text-slate-900 mb-1">No Products Found</h3>
                <p class="text-xs text-slate-500 mb-4">Try adjusting your search keywords or category filters.</p>
                <a href="{{ route('products.index') }}#catalog-toolbar" onclick="resetCatalogFilters(event)" class="inline-flex px-5 py-2.5 rounded-xl bg-indigo-600 text-white text-xs font-bold hover:bg-indigo-700 transition cursor-pointer">
                    Clear Filters
                </a>
            </div>
        @else
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            @foreach($products as $product)
                <div onclick="if(!event.target.closest('button, form, input')) { window.location.href='{{ route('products.show', $product) }}'; }"
                     class="relative bg-white rounded-3xl border border-slate-200/90 hover:border-indigo-400 overflow-hidden shadow-2xs hover:shadow-xl hover:-translate-y-1.5 transition-all duration-300 flex flex-col h-full group cursor-pointer">

                    <!-- Product Image & Floating Badges -->
                    <a href="{{ route('products.show', $product) }}" class="block relative h-52 bg-slate-100 overflow-hidden shrink-0">
                        <img 
                            src="{{ $product->image_url ?: 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=500' }}" 
                            alt="{{ $product->name }}" 
                            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500 ease-out"
                            loading="lazy"
                        >
                        <!-- Discount Badge -->
                        <div class="absolute top-3 left-3 flex flex-col gap-1 z-1 pointer-events-none">
                            @if($product->hasDiscount())
                                <span class="px-2.5 py-1 rounded-lg bg-rose-600/95 backdrop-blur-xs text-white text-[10px] font-black tracking-wide shadow-sm flex items-center gap-1">
                                    <svg class="w-3 h-3 text-rose-200" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M17.707 9.293a1 1 0 010 1.414l-7 7a1 1 0 01-1.414 0l-7-7A.997.997 0 012 10V5a3 3 0 013-3h5c.256 0 .512.098.707.293l7 7zM5 6a1 1 0 100-2 1 1 0 000 2z" clip-rule="evenodd"/>
                                    </svg>
                                    <span>{{ $product->discount_percent }}% OFF</span>
                                </span>
                            @endif
                        </div>

                        <!-- In Stock Badge -->
                        <div class="absolute top-3 right-3 z-1 pointer-events-none">
                            @if($product->isAvailable())
                                <span class="px-2.5 py-1 rounded-lg bg-white/95 backdrop-blur-xs text-emerald-700 text-[10px] font-extrabold border border-emerald-200/80 shadow-xs flex items-center gap-1.5">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                                    <span>In Stock ({{ $product->stock }})</span>
                                </span>
                            @else
                                <span class="px-2.5 py-1 rounded-lg bg-slate-900/90 backdrop-blur-xs text-rose-300 text-[10px] font-extrabold border border-slate-700 shadow-xs flex items-center gap-1.5">
                                    <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                                    <span>Out of Stock</span>
                                </span>
                            @endif
                        </div>
                    </a>

                    <!-- Product Content Info (flex-1 to push Pricing to uniform bottom baseline) -->
                    <div class="p-5 pb-3 flex-1 flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between text-[11px] mb-2 gap-2 h-5">
                                <span class="font-extrabold text-indigo-600 uppercase text-[10px] tracking-wider truncate bg-indigo-50 px-2 py-0.5 rounded-md border border-indigo-100/80">{{ $product->category }}</span>
                                <span class="text-slate-400 font-medium text-[11px] truncate max-w-[130px]">By {{ $product->seller->store_name ?? 'ShopNext' }}</span>
                            </div>

                            <!-- Product Title: Fixed 2.75rem (44px) height ensures 1-line, 2-line or long titles take EXACT same vertical space -->
                            <div class="h-11 mb-1.5 flex items-start overflow-hidden">
                                <h3 class="text-sm font-extrabold text-slate-900 group-hover:text-indigo-600 transition-colors line-clamp-2 leading-snug">
                                    <a href="{{ route('products.show', $product) }}" class="hover:underline">
                                        {{ $product->name }}
                                    </a>
                                </h3>
                            </div>

                            <!-- Rating stars (Fixed height row) -->
                            <div class="h-5 flex items-center gap-1.5 text-xs">
                                <span class="text-amber-500 font-bold flex items-center gap-1">
                                    <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 20 20">
                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                    </svg>
                                    {{ number_format($product->rating_avg, 1) }}
                                </span>
                                <span class="text-slate-400 text-[11px] font-medium">({{ $product->reviews_count }})</span>
                            </div>
                        </div>

                        <!-- Pricing (Anchored at exact same baseline across all cards) -->
                        <div class="mt-3 pt-3 border-t border-slate-100 flex items-baseline gap-2 h-10 shrink-0">
                            <a href="{{ route('products.show', $product) }}" class="group/price flex items-baseline gap-2">
                                <span class="text-xl font-black text-slate-900 font-display tracking-tight group-hover/price:text-indigo-600 transition">
                                    ৳{{ number_format($product->price, 2) }}
                                </span>
                                @if($product->hasDiscount())
                                    <span class="text-xs text-slate-400 line-through font-semibold">
                                        ৳{{ number_format($product->original_price, 2) }}
                                    </span>
                                @endif
                            </a>
                        </div>
                    </div>

                    <!-- Card Actions (Buttons inside relative z-10 for independent clicks) -->
                    <div class="p-5 pt-0 relative z-10" onclick="event.stopPropagation()">
                        <div class="grid grid-cols-2 gap-2">
                            <!-- Quick Add to Cart -->
                            <form action="{{ route('cart.add') }}" method="POST" class="m-0">
                                @csrf
                                <input type="hidden" name="product_id" value="{{ $product->id }}">
                                <input type="hidden" name="quantity" value="1">
                                <button type="submit" 
                                        @if(!$product->isAvailable()) disabled @endif 
                                        class="w-full h-10 px-2 rounded-xl bg-slate-100 hover:bg-indigo-50 text-slate-700 hover:text-indigo-600 active:bg-indigo-100 border border-slate-200/90 hover:border-indigo-200 text-[11px] font-bold whitespace-nowrap transition-all flex items-center justify-center gap-1 shadow-2xs hover:shadow-xs cursor-pointer disabled:bg-slate-100 disabled:text-slate-400 disabled:border-slate-200 disabled:cursor-not-allowed group/btn" 
                                        title="Add to Shopping Cart">
                                    <svg class="w-3.5 h-3.5 text-slate-500 group-hover/btn:text-indigo-600 transition shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 00-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.148a.75.75 0 00-.718-.977H5.25m2.25 8.125l-1.05-5.25m0 0l-.383-1.437M7.5 14.25L5.106 5.25m0 0H3.75M16.5 19.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zm-7.5 0a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0z" />
                                    </svg>
                                    <span>Add to Cart</span>
                                </button>
                            </form>

                            <!-- Quick Buy Now -->
                            <form action="{{ route('cart.buy-now') }}" method="POST" class="m-0">
                                @csrf
                                <input type="hidden" name="product_id" value="{{ $product->id }}">
                                <input type="hidden" name="quantity" value="1">
                                <button type="submit" 
                                        @if(!$product->isAvailable()) disabled @endif 
                                        class="w-full h-10 px-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 active:bg-emerald-800 text-white font-extrabold text-[11px] whitespace-nowrap transition-all flex items-center justify-center gap-1 shadow-xs hover:shadow-md shadow-emerald-600/20 cursor-pointer disabled:bg-slate-200 disabled:text-slate-400 disabled:shadow-none disabled:cursor-not-allowed group/btn" 
                                        title="Instant Checkout">
                                    <svg class="w-3.5 h-3.5 text-emerald-200 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M11.3 1.046A1 1 0 0112 2v5h4a1 1 0 01.82 1.573l-7 10A1 1 0 018 18v-5H4a1 1 0 01-.82-1.573l7-10a1 1 0 011.12-.38z" clip-rule="evenodd"/>
                                    </svg>
                                    <span>Buy Now</span>
                                </button>
                            </form>
                        </div>

                        @if(auth()->check() && (auth()->user()->isAdmin() || (auth()->user()->isSeller() && $product->seller_id === auth()->id())))
                            <div class="grid grid-cols-2 gap-2 mt-2 pt-2 border-t border-slate-100">
                                <a href="{{ route('seller.products.edit', $product) }}" class="h-9 px-2.5 rounded-xl bg-amber-50 hover:bg-amber-100 text-amber-800 border border-amber-200 text-xs font-bold transition flex items-center justify-center gap-1.5">
                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10"/></svg>
                                    <span>Edit</span>
                                </a>
                                <form action="{{ route('seller.products.destroy', $product) }}" method="POST" class="m-0" data-confirm-title="Delete Product" data-confirm="Are you sure you want to delete this product?" data-confirm-btn="Delete Product">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="w-full h-9 px-2.5 rounded-xl bg-rose-50 hover:bg-rose-600 text-rose-600 hover:text-white border border-rose-200 hover:border-rose-600 text-xs font-bold transition flex items-center justify-center gap-1.5 cursor-pointer">
                                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/></svg>
                                        <span>Delete</span>
                                    </button>
                                </form>
                            </div>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-10">
            {{ $products->links() }}
        </div>
    @endif
    </div>

</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('catalogFilterForm');
    const resultsContainer = document.getElementById('products-catalog-results');
    const loadingOverlay = document.getElementById('catalog-loading-overlay');
    const searchInput = document.getElementById('catalogSearchInput');
    const scopeInput = document.getElementById('catalogScopeInput');



    // Live Scope (All vs My Products) Switcher
    window.setCatalogScope = function (e, scopeVal) {
        if (e) e.preventDefault();
        if (scopeInput) {
            scopeInput.value = scopeVal;
            fetchFilteredCatalog();
        }
    };

    // Live Filter Reset
    window.resetCatalogFilters = function (e) {
        if (e) e.preventDefault();
        if (searchInput) searchInput.value = '';
        if (scopeInput) scopeInput.value = 'all';

        const catSelect = document.getElementById('catalogCategorySelect');
        if (catSelect) catSelect.value = 'All';

        const sortSelect = document.getElementById('catalogSortSelect');
        if (sortSelect) sortSelect.value = 'latest';

        const inStockCheckbox = document.getElementById('catalogInStockCheckbox');
        if (inStockCheckbox) inStockCheckbox.checked = false;

        fetchFilteredCatalog("{{ route('products.index') }}");
    };

    let debounceTimer = null;
    let isFetching = false;

    function fetchFilteredCatalog(customUrl, updateHistory = true) {
        if (!resultsContainer || isFetching) return;

        let url;
        if (customUrl) {
            url = customUrl;
        } else {
            const formData = new FormData(form);
            const params = new URLSearchParams();
            for (const [key, val] of formData.entries()) {
                if (val && val !== 'All') {
                    params.set(key, val);
                }
            }
            const cleanAction = form.getAttribute('action').split('#')[0];
            const qs = params.toString();
            url = cleanAction + (qs ? '?' + qs : '');
        }

        isFetching = true;
        if (loadingOverlay) loadingOverlay.classList.remove('hidden');

        fetch(url, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => {
            if (!response.ok) throw new Error('Network error: ' + response.status);
            return response.text();
        })
        .then(html => {
            const parser = new DOMParser();
            const doc = parser.parseFromString(html, 'text/html');
            const newResults = doc.getElementById('products-catalog-results');
            const newToolbar = doc.getElementById('catalog-toolbar');

            if (newResults && resultsContainer) {
                resultsContainer.innerHTML = newResults.innerHTML;
            }

            // Sync scope pill active styles if toolbar was returned
            if (newToolbar) {
                const currentScopePills = form.querySelector('.catalog-scope-wrapper');
                const newScopePills = newToolbar.querySelector('.catalog-scope-wrapper');
                if (currentScopePills && newScopePills) {
                    currentScopePills.innerHTML = newScopePills.innerHTML;
                }
            }

            if (updateHistory) {
                window.history.pushState({ path: url }, '', url);
            }

            attachPaginationListeners();
        })
        .catch(err => {
            console.warn('Seamless filter update fallback:', err);
            form.submit();
        })
        .finally(() => {
            isFetching = false;
            const liveOverlay = document.getElementById('catalog-loading-overlay');
            if (liveOverlay) liveOverlay.classList.add('hidden');
        });
    }

    function attachPaginationListeners() {
        if (!resultsContainer) return;
        const paginationLinks = resultsContainer.querySelectorAll('nav a, .pagination a');
        paginationLinks.forEach(link => {
            link.addEventListener('click', function (e) {
                e.preventDefault();
                const pageUrl = this.getAttribute('href');
                if (pageUrl) {
                    fetchFilteredCatalog(pageUrl);
                    // Smoothly scroll to toolbar so new page's items start right below the filter
                    const toolbar = document.getElementById('catalog-toolbar');
                    if (toolbar) {
                        toolbar.scrollIntoView({ behavior: 'smooth', block: 'start' });
                    }
                }
            });
        });
    }

    // Intercept form submit button
    if (form) {
        form.addEventListener('submit', function (e) {
            e.preventDefault();
            fetchFilteredCatalog();
        });

        // Auto filter on Select / Checkbox change without full page reload
        const filterInputs = form.querySelectorAll('.catalog-filter-input');
        filterInputs.forEach(input => {
            input.addEventListener('change', function () {
                fetchFilteredCatalog();
            });
        });

        // Debounced search as user types
        if (searchInput) {
            searchInput.addEventListener('input', function () {
                clearTimeout(debounceTimer);
                debounceTimer = setTimeout(() => {
                    fetchFilteredCatalog();
                }, 380);
            });
        }
    }

    // Support browser Back and Forward navigation
    window.addEventListener('popstate', function () {
        fetchFilteredCatalog(window.location.href, false);
    });

    attachPaginationListeners();
});
</script>
@endpush
