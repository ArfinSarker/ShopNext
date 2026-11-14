@extends('layouts.app')

@section('title', 'Browse Products - ShopNext')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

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
    <div class="bg-white rounded-3xl p-6 border border-slate-200 shadow-xs mb-8">
        <form method="GET" action="{{ route('products.index') }}" class="flex flex-col lg:flex-row items-stretch lg:items-center justify-between gap-4">
            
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
                    value="{{ request('search') }}"
                    placeholder="Search products by name, description, brand..."
                    class="w-full pl-11 pr-4 py-2.5 rounded-2xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-indigo-600 focus:outline-none focus:ring-2 focus:ring-indigo-600/20 text-xs sm:text-sm font-normal transition"
                >
            </div>

            <!-- Category Filter (Section 4.4 Item 2) -->
            <div class="flex flex-wrap items-center gap-3">
                <select 
                    name="category" 
                    onchange="this.form.submit()"
                    class="px-4 py-2.5 rounded-2xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-indigo-600 text-xs sm:text-sm font-bold text-slate-700 transition"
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
                    onchange="this.form.submit()"
                    class="px-4 py-2.5 rounded-2xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-indigo-600 text-xs sm:text-sm font-bold text-slate-700 transition"
                >
                    <option value="latest" {{ request('sort') === 'latest' ? 'selected' : '' }}>Sort: Newest First</option>
                    <option value="price_low" {{ request('sort') === 'price_low' ? 'selected' : '' }}>Price: Low to High</option>
                    <option value="price_high" {{ request('sort') === 'price_high' ? 'selected' : '' }}>Price: High to Low</option>
                    <option value="rating" {{ request('sort') === 'rating' ? 'selected' : '' }}>Rating: High to Low</option>
                </select>

                <!-- In Stock Checkbox (Section 4.4 Item 6) -->
                <label class="flex items-center gap-2 text-xs font-bold text-slate-700 cursor-pointer px-3 py-2.5 rounded-2xl bg-slate-50 border border-slate-200">
                    <input type="checkbox" name="in_stock" value="1" onchange="this.form.submit()" {{ request('in_stock') == '1' ? 'checked' : '' }} class="rounded text-indigo-600">
                    <span>In Stock Only</span>
                </label>

                <!-- Seller Scope -->
                @auth
                    @if(auth()->user()->isSeller() || auth()->user()->isAdmin())
                        <div class="flex items-center bg-slate-100 p-1 rounded-2xl border border-slate-200">
                            <a href="{{ route('products.index', array_merge(request()->except('scope'), ['scope' => 'all'])) }}" class="px-3 py-1.5 rounded-xl text-xs font-bold transition {{ request('scope') !== 'my' ? 'bg-white text-indigo-700 shadow-xs' : 'text-slate-600' }}">
                                All
                            </a>
                            <a href="{{ route('products.index', array_merge(request()->except('scope'), ['scope' => 'my'])) }}" class="px-3 py-1.5 rounded-xl text-xs font-bold transition {{ request('scope') === 'my' ? 'bg-indigo-600 text-white shadow-xs' : 'text-slate-600' }}">
                                My Products
                            </a>
                        </div>
                    @endif
                @endauth

                <button type="submit" class="px-5 py-2.5 rounded-2xl bg-indigo-600 hover:bg-indigo-700 text-white font-bold text-xs sm:text-sm transition">
                    Filter
                </button>

                @if(request('search') || (request('category') && request('category') !== 'All') || request('sort') || request('in_stock') || request('scope'))
                    <a href="{{ route('products.index') }}" class="px-3 py-2.5 rounded-2xl bg-slate-100 hover:bg-slate-200 text-slate-600 font-bold text-xs transition">
                        ✕ Reset
                    </a>
                @endif
            </div>

        </form>
    </div>

    <!-- Products Grid (Section 4.4) -->
    @if($products->isEmpty())
        <div class="bg-white rounded-3xl p-12 text-center border border-slate-200 shadow-sm max-w-md mx-auto">
            <div class="text-4xl mb-3">🔍</div>
            <h3 class="text-base font-bold text-slate-900 mb-1">No Products Found</h3>
            <p class="text-xs text-slate-500 mb-4">Try adjusting your search keywords or category filters.</p>
            <a href="{{ route('products.index') }}" class="inline-flex px-5 py-2.5 rounded-xl bg-indigo-600 text-white text-xs font-bold hover:bg-indigo-700 transition">
                Clear Filters
            </a>
        </div>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            @foreach($products as $product)
                <div class="bg-white rounded-3xl border border-slate-200 overflow-hidden shadow-xs hover:shadow-xl hover:-translate-y-1 transition duration-300 flex flex-col justify-between group">
                    <div>
                        <!-- Product Image & Badges -->
                        <div class="relative h-48 bg-slate-100 overflow-hidden">
                            <img 
                                src="{{ $product->image_url ?: 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=500' }}" 
                                alt="{{ $product->name }}" 
                                class="w-full h-full object-cover group-hover:scale-105 transition duration-500"
                            >
                            <div class="absolute top-3 left-3 flex flex-col gap-1">
                                @if($product->hasDiscount())
                                    <span class="px-2.5 py-0.5 rounded-lg bg-rose-600 text-white text-[10px] font-black shadow-sm">
                                        {{ $product->discount_percent }}% OFF
                                    </span>
                                @endif
                            </div>

                            <div class="absolute top-3 right-3">
                                @if($product->isAvailable())
                                    <span class="px-2 py-0.5 rounded-md bg-emerald-600/90 text-white text-[10px] font-bold">
                                        ● In Stock
                                    </span>
                                @else
                                    <span class="px-2 py-0.5 rounded-md bg-slate-900/90 text-rose-300 text-[10px] font-bold">
                                        Out of Stock
                                    </span>
                                @endif
                            </div>
                        </div>

                        <!-- Product Content -->
                        <div class="p-5">
                            <div class="flex items-center justify-between text-[11px] mb-1.5">
                                <span class="font-bold text-indigo-600 uppercase">{{ $product->category }}</span>
                                <span class="text-slate-400">By {{ $product->seller->store_name ?? 'ShopNext' }}</span>
                            </div>

                            <h3 class="text-sm font-bold text-slate-900 group-hover:text-indigo-600 transition line-clamp-2">
                                <a href="{{ route('products.show', $product) }}">
                                    {{ $product->name }}
                                </a>
                            </h3>

                            <!-- Rating stars -->
                            <div class="flex items-center gap-1.5 mt-2 text-xs">
                                <span class="text-amber-500 font-bold">★ {{ number_format($product->rating_avg, 1) }}</span>
                                <span class="text-slate-400 text-[11px]">({{ $product->reviews_count }})</span>
                            </div>

                            <!-- Pricing -->
                            <div class="mt-3 flex items-baseline gap-2">
                                <span class="text-lg font-black text-slate-900 font-display">
                                    ৳{{ number_format($product->price, 2) }}
                                </span>
                                @if($product->hasDiscount())
                                    <span class="text-xs text-slate-400 line-through font-semibold">
                                        ৳{{ number_format($product->original_price, 2) }}
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Card Actions -->
                    <div class="p-5 pt-0 space-y-2">
                        <div class="flex items-center gap-2">
                            <!-- Quick Add to Cart -->
                            <form action="{{ route('cart.add') }}" method="POST" class="flex-1">
                                @csrf
                                <input type="hidden" name="product_id" value="{{ $product->id }}">
                                <input type="hidden" name="quantity" value="1">
                                <button type="submit" @if(!$product->isAvailable()) disabled @endif class="w-full py-2 px-3 rounded-xl bg-slate-100 hover:bg-indigo-600 text-slate-800 hover:text-white disabled:bg-slate-200 text-xs font-bold transition flex items-center justify-center gap-1">
                                    <span>Add to Cart</span>
                                </button>
                            </form>

                            <!-- Quick Buy Now -->
                            <form action="{{ route('cart.buy-now') }}" method="POST" class="flex-1">
                                @csrf
                                <input type="hidden" name="product_id" value="{{ $product->id }}">
                                <input type="hidden" name="quantity" value="1">
                                <button type="submit" @if(!$product->isAvailable()) disabled @endif class="w-full py-2 px-3 rounded-xl bg-emerald-600 hover:bg-emerald-700 disabled:bg-slate-200 text-white text-xs font-bold transition flex items-center justify-center gap-1">
                                    <span>⚡ Buy Now</span>
                                </button>
                            </form>
                        </div>

                        <a href="{{ route('products.show', $product) }}" class="flex items-center justify-center gap-1.5 py-1 text-[11px] font-bold text-slate-500 hover:text-indigo-600 transition group">
                            <span>View Product Details</span>
                            <svg class="w-3 h-3 text-slate-400 group-hover:text-indigo-600 group-hover:translate-x-0.5 transition-all" fill="none" viewBox="0 0 24 24" stroke-width="2.3" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                            </svg>
                        </a>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-10">
            {{ $products->links() }}
        </div>
    @endif

</div>
@endsection
