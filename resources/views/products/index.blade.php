@extends('layouts.app')

@section('title', 'Browse Products - ShopNext')

@section('content')
<div class="w-full">

    <!-- Unified Seller Navigation Hub for Authenticated Sellers -->
    @if(auth()->check() && (auth()->user()->isSeller() || auth()->user()->isAdmin()))
        @include('partials.seller-nav')
    @endif

    <!-- Header Section -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-6 mb-8 rounded-3xl p-6 sm:p-8 text-white shadow-xl bg-slate-900 border border-slate-800">
        <div>
            <div class="flex items-center gap-2 mb-2">
                <span class="px-3 py-1 rounded-full text-xs font-black uppercase tracking-wider bg-indigo-950 text-indigo-400 border border-indigo-800">
                    {{ $siteSettings['products_badge'] ?? 'Multi-Vendor Catalog' }}
                </span>
                <span class="px-3 py-1 rounded-full text-xs font-black uppercase tracking-wider bg-emerald-950 text-emerald-400 border border-emerald-800">
                    {{ $totalCount }} Listed Products
                </span>
            </div>
            <h1 class="text-2xl sm:text-4xl font-black font-display tracking-tight text-white">
                {{ $siteSettings['products_header_title'] ?? 'Explore Marketplace Products' }}
            </h1>
            <p class="text-xs sm:text-sm font-semibold text-slate-300 mt-2 max-w-2xl leading-relaxed">
                {{ $siteSettings['products_header_desc'] ?? 'Discover genuine products from verified sellers with fast delivery, advance delivery charge Cash on Delivery, and SSLCommerz online payments.' }}
            </p>
        </div>

        <div class="flex items-center gap-3 shrink-0">
            @auth
                @if(auth()->user()->isSeller() || auth()->user()->isAdmin())
                    <a href="{{ route('seller.products.create') }}" class="px-5 py-3 rounded-2xl bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold text-xs sm:text-sm shadow-md transition flex items-center gap-2">
                        <span>+ Add New Product</span>
                    </a>
                @endif
            @endauth
        </div>
    </div>

    <!-- Filters, Search & Sort Toolbar (Section 4.4) -->
    <div id="catalog-toolbar" class="bg-white rounded-3xl p-6 border border-slate-200 shadow-xs mb-8 scroll-mt-24">
        <form id="catalogFilterForm" method="GET" action="{{ route('products.index') }}#catalog-toolbar" class="flex flex-col lg:flex-row items-stretch lg:items-center justify-between gap-4">
            <input type="hidden" name="scope" id="catalogScopeInput" value="{{ request('scope', 'all') }}">

            <!-- Search Input (Section 4.4 Item 3) -->
            <div class="relative flex-1">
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
                                        class="w-full h-10 px-2.5 rounded-xl bg-slate-100 hover:bg-indigo-50 text-slate-700 hover:text-indigo-600 active:bg-indigo-100 border border-slate-200/90 hover:border-indigo-200 text-xs font-bold transition-all flex items-center justify-center gap-1.5 shadow-2xs hover:shadow-xs cursor-pointer disabled:bg-slate-100 disabled:text-slate-400 disabled:border-slate-200 disabled:cursor-not-allowed group/btn" 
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
                                        class="w-full h-10 px-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 active:bg-emerald-800 text-white font-extrabold text-xs transition-all flex items-center justify-center gap-1.5 shadow-xs hover:shadow-md shadow-emerald-600/20 cursor-pointer disabled:bg-slate-200 disabled:text-slate-400 disabled:shadow-none disabled:cursor-not-allowed group/btn" 
                                        title="Instant Checkout">
                                    <svg class="w-3.5 h-3.5 text-emerald-200 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M11.3 1.046A1 1 0 0112 2v5h4a1 1 0 01.82 1.573l-7 10A1 1 0 018 18v-5H4a1 1 0 01-.82-1.573l7-10a1 1 0 011.12-.38z" clip-rule="evenodd"/>
                                    </svg>
                                    <span>Buy Now</span>
                                </button>
                            </form>
                        </div>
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

    // On page load with filter parameters, smoothly align with the catalog toolbar
    if (window.location.hash === '#catalog-toolbar' || (window.location.search && !sessionStorage.getItem('suppressCatalogScroll'))) {
        const toolbar = document.getElementById('catalog-toolbar');
        if (toolbar) {
            setTimeout(() => {
                toolbar.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }, 120);
        }
    }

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
