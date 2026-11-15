@extends('layouts.app')

@section('title', 'Add New Product &bull; ShopNext Merchant Center')

@section('content')
<div class="w-full">

    <!-- Breadcrumb & Header -->
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <nav class="flex items-center gap-2 text-xs font-semibold text-slate-500 mb-2">
                <a href="{{ route('home') }}" class="hover:text-indigo-600">Home</a>
                <span>&bull;</span>
                <a href="{{ route('products.index') }}" class="hover:text-indigo-600">Products</a>
                <span>&bull;</span>
                <span class="text-slate-800 font-bold">Create Listing</span>
            </nav>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                Add New Product Listing
            </h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">
                RESTful Action: <code class="bg-indigo-50 text-indigo-700 px-2 py-0.5 rounded font-mono font-bold">ProductController@store</code> &bull; Eloquent Active Record: <code class="bg-indigo-50 text-indigo-700 px-2 py-0.5 rounded font-mono font-bold">Product::create()</code>
            </p>
        </div>

        <a href="{{ route('products.index') }}" class="px-4 py-2 rounded-xl bg-slate-200 hover:bg-slate-300 text-slate-800 font-bold text-xs sm:text-sm transition flex items-center gap-1.5 self-start">
            <svg class="w-4 h-4 inline-block mr-1 -mt-0.5" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" /></svg>Back to Catalog
        </a>
    </div>

    <!-- Main Layout: Form + Live Card Preview -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        
        <!-- Form Column (7 cols) -->
        <div class="lg:col-span-7 bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/90 shadow-sm">
            <form action="{{ route('seller.products.store') }}" method="POST" id="productForm">
                @csrf

                <!-- Basic Information -->
                <div class="border-b border-slate-100 pb-6 mb-6">
                    <h2 class="text-base font-extrabold text-slate-900 mb-1 flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-indigo-600"></span>
                        Basic Information
                    </h2>
                    <p class="text-xs text-slate-500 mb-4">Core identification for your catalog listing</p>

                    <!-- Product Name -->
                    <div class="mb-4">
                        <label for="name" class="block text-xs font-bold text-slate-700 mb-1.5">
                            Product Title <span class="text-rose-500">*</span>
                        </label>
                        <input 
                            type="text" 
                            name="name" 
                            id="name" 
                            value="{{ old('name') }}" 
                            placeholder="e.g. Sony WH-1000XM5 Wireless Headphones"
                            required
                            class="w-full px-4 py-3 rounded-2xl bg-slate-50 border @error('name') border-rose-500 bg-rose-50/50 @else border-slate-200 @enderror focus:bg-white focus:border-indigo-600 focus:outline-none focus:ring-2 focus:ring-indigo-600/20 text-sm font-semibold transition"
                        >
                        @error('name')
                            <p class="text-xs text-rose-600 mt-1 font-semibold">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <!-- Category -->
                        <div>
                            <div class="flex items-center justify-between mb-1.5">
                                <label for="category" class="block text-xs font-bold text-slate-700">
                                    Category <span class="text-rose-500">*</span>
                                </label>
                                <button type="button" onclick="document.getElementById('quick-add-category-modal').classList.remove('hidden')" class="text-[11px] font-bold text-indigo-600 hover:text-indigo-800 flex items-center gap-1 transition cursor-pointer">
                                    <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                                    <span>New Category</span>
                                </button>
                            </div>
                            <input 
                                list="categoryList"
                                name="category" 
                                id="category" 
                                value="{{ old('category', 'Smartphones & Gadgets') }}" 
                                placeholder="Choose or type new category"
                                required
                                class="w-full px-4 py-3 rounded-2xl bg-slate-50 border @error('category') border-rose-500 @else border-slate-200 @enderror focus:bg-white focus:border-indigo-600 focus:outline-none focus:ring-2 focus:ring-indigo-600/20 text-sm font-semibold transition"
                            >
                            <datalist id="categoryList">
                                @foreach($categories as $cat)
                                    @php $cName = is_object($cat) ? $cat->name : $cat; @endphp
                                    <option value="{{ $cName }}">
                                @endforeach
                            </datalist>
                            <p class="text-[11px] text-slate-400 mt-1">Select an existing category or type any new name &mdash; it will be auto-saved.</p>
                            @error('category')
                                <p class="text-xs text-rose-600 mt-1 font-semibold">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- SKU -->
                        <div>
                            <label for="sku" class="block text-xs font-bold text-slate-700 mb-1.5">
                                SKU / Product Code
                            </label>
                            <input 
                                type="text" 
                                name="sku" 
                                id="sku" 
                                value="{{ old('sku') }}" 
                                placeholder="e.g. SN-SNY-002"
                                class="w-full px-4 py-3 rounded-2xl bg-slate-50 border @error('sku') border-rose-500 @else border-slate-200 @enderror focus:bg-white focus:border-indigo-600 focus:outline-none focus:ring-2 focus:ring-indigo-600/20 text-sm font-semibold transition uppercase font-mono"
                            >
                            @error('sku')
                                <p class="text-xs text-rose-600 mt-1 font-semibold">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Pricing & Inventory -->
                <div class="border-b border-slate-100 pb-6 mb-6">
                    <h2 class="text-base font-extrabold text-slate-900 mb-1 flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-emerald-600"></span>
                        Pricing &amp; Stock Inventory
                    </h2>
                    <p class="text-xs text-slate-500 mb-4">Set selling price, original MSRP discount, and unit quantity</p>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
                        <!-- Selling Price -->
                        <div>
                            <label for="price" class="block text-xs font-bold text-slate-700 mb-1.5">
                                Selling Price (৳ BDT) <span class="text-rose-500">*</span>
                            </label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center font-bold text-slate-400 text-sm pointer-events-none">৳</span>
                                <input 
                                    type="number" 
                                    step="0.01"
                                    min="0"
                                    name="price" 
                                    id="price" 
                                    value="{{ old('price') }}" 
                                    placeholder="2450.00"
                                    required
                                    class="w-full pl-8 pr-4 py-3 rounded-2xl bg-slate-50 border @error('price') border-rose-500 @else border-slate-200 @enderror focus:bg-white focus:border-indigo-600 focus:outline-none focus:ring-2 focus:ring-indigo-600/20 text-sm font-extrabold text-slate-900 transition"
                                >
                            </div>
                            @error('price')
                                <p class="text-xs text-rose-600 mt-1 font-semibold">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Original Price -->
                        <div>
                            <label for="original_price" class="block text-xs font-bold text-slate-700 mb-1.5">
                                Original / Strikethrough Price (৳ BDT)
                            </label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center font-bold text-slate-400 text-sm pointer-events-none">৳</span>
                                <input 
                                    type="number" 
                                    step="0.01"
                                    min="0"
                                    name="original_price" 
                                    id="original_price" 
                                    value="{{ old('original_price') }}" 
                                    placeholder="2950.00"
                                    class="w-full pl-8 pr-4 py-3 rounded-2xl bg-slate-50 border @error('original_price') border-rose-500 @else border-slate-200 @enderror focus:bg-white focus:border-indigo-600 focus:outline-none focus:ring-2 focus:ring-indigo-600/20 text-sm font-semibold text-slate-600 transition"
                                >
                            </div>
                            @error('original_price')
                                <p class="text-xs text-rose-600 mt-1 font-semibold">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Product Cost Price (Section 4.17 Estimated Profit/Loss) -->
                        <div>
                            <label for="cost_price" class="block text-xs font-bold text-slate-700 mb-1.5">
                                Product Cost / Purchase Price (৳ BDT)
                            </label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center font-bold text-slate-400 text-sm pointer-events-none">৳</span>
                                <input 
                                    type="number" 
                                    step="0.01"
                                    min="0"
                                    name="cost_price" 
                                    id="cost_price" 
                                    value="{{ old('cost_price') }}" 
                                    placeholder="1800.00 (Used to calculate your profit/loss)"
                                    class="w-full pl-8 pr-4 py-3 rounded-2xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-indigo-600 focus:outline-none focus:ring-2 focus:ring-indigo-600/20 text-sm font-bold text-slate-700 transition"
                                >
                            </div>
                            <p class="text-[11px] text-slate-400 mt-1">Used internally to calculate your estimated net profit/loss on sales.</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <!-- Stock Count -->
                        <div>
                            <label for="stock" class="block text-xs font-bold text-slate-700 mb-1.5">
                                Available Stock <span class="text-rose-500">*</span>
                            </label>
                            <input 
                                type="number" 
                                min="0"
                                name="stock" 
                                id="stock" 
                                value="{{ old('stock', 10) }}" 
                                required
                                class="w-full px-4 py-3 rounded-2xl bg-slate-50 border @error('stock') border-rose-500 @else border-slate-200 @enderror focus:bg-white focus:border-indigo-600 focus:outline-none focus:ring-2 focus:ring-indigo-600/20 text-sm font-bold transition"
                            >
                            @error('stock')
                                <p class="text-xs text-rose-600 mt-1 font-semibold">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Unit -->
                        <div>
                            <label for="unit" class="block text-xs font-bold text-slate-700 mb-1.5">
                                Unit Measurement <span class="text-rose-500">*</span>
                            </label>
                            <select 
                                name="unit" 
                                id="unit"
                                class="w-full px-4 py-3 rounded-2xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-indigo-600 focus:outline-none focus:ring-2 focus:ring-indigo-600/20 text-sm font-bold text-slate-700 transition cursor-pointer"
                            >
                                <option value="piece" {{ old('unit') == 'piece' ? 'selected' : '' }}>Piece (pc)</option>
                                <option value="kg" {{ old('unit') == 'kg' ? 'selected' : '' }}>Kilogram (kg)</option>
                                <option value="box" {{ old('unit') == 'box' ? 'selected' : '' }}>Box / Pack</option>
                                <option value="jar" {{ old('unit') == 'jar' ? 'selected' : '' }}>Jar / Bottle</option>
                                <option value="pair" {{ old('unit') == 'pair' ? 'selected' : '' }}>Pair</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Media & Descriptions -->
                <div class="border-b border-slate-100 pb-6 mb-6">
                    <h2 class="text-base font-extrabold text-slate-900 mb-1 flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-purple-600"></span>
                        Media &amp; Description
                    </h2>
                    <p class="text-xs text-slate-500 mb-4">Provide a high-resolution image URL and clear details</p>

                    <!-- Image URL -->
                    <div class="mb-4">
                        <label for="image_url" class="block text-xs font-bold text-slate-700 mb-1.5">
                            Product Image URL (Unsplash or Direct Link)
                        </label>
                        <input 
                            type="url" 
                            name="image_url" 
                            id="image_url" 
                            value="{{ old('image_url') }}" 
                            placeholder="https://images.unsplash.com/photo-..."
                            class="w-full px-4 py-3 rounded-2xl bg-slate-50 border @error('image_url') border-rose-500 @else border-slate-200 @enderror focus:bg-white focus:border-indigo-600 focus:outline-none focus:ring-2 focus:ring-indigo-600/20 text-sm font-mono text-xs transition"
                        >
                        <p class="text-[11px] text-slate-400 mt-1">Leave blank to use a curated high-res placeholder automatically.</p>
                        @error('image_url')
                            <p class="text-xs text-rose-600 mt-1 font-semibold">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Short Description -->
                    <div class="mb-4">
                        <label for="short_description" class="block text-xs font-bold text-slate-700 mb-1.5">
                            Short Summary / Highlights (Max 255 chars)
                        </label>
                        <input 
                            type="text" 
                            name="short_description" 
                            id="short_description" 
                            value="{{ old('short_description') }}" 
                            placeholder="e.g. Industry-leading wireless noise cancellation with 30-hour battery life."
                            maxlength="255"
                            class="w-full px-4 py-3 rounded-2xl bg-slate-50 border @error('short_description') border-rose-500 @else border-slate-200 @enderror focus:bg-white focus:border-indigo-600 focus:outline-none focus:ring-2 focus:ring-indigo-600/20 text-sm font-semibold transition"
                        >
                    </div>

                    <!-- Sizes / Variations (Section 4.8 Item 6) -->
                    <div class="mb-4">
                        <label for="sizes" class="block text-xs font-bold text-slate-700 mb-1.5">
                            Available Sizes / Variations (Comma separated)
                        </label>
                        <input 
                            type="text" 
                            name="sizes" 
                            id="sizes" 
                            value="{{ old('sizes') }}" 
                            placeholder="e.g. S, M, L, XL or 256GB Black, 512GB Silver"
                            class="w-full px-4 py-3 rounded-2xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-indigo-600 focus:outline-none focus:ring-2 focus:ring-indigo-600/20 text-sm font-semibold transition"
                        >
                        <p class="text-[11px] text-slate-400 mt-1">Customers will be able to select their preferred size or variant in the cart.</p>
                    </div>

                    <!-- Specifications (Section 4.5 Item 6) -->
                    <div class="mb-4">
                        <label for="specifications" class="block text-xs font-bold text-slate-700 mb-1.5">
                            Product Specifications (One per line as Key: Value)
                        </label>
                        <textarea 
                            name="specifications" 
                            id="specifications" 
                            rows="3" 
                            placeholder="Brand: Sony&#10;Battery Life: 30 Hours&#10;Connectivity: Bluetooth 5.2&#10;Warranty: 1 Year"
                            class="w-full px-4 py-3 rounded-2xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-indigo-600 focus:outline-none focus:ring-2 focus:ring-indigo-600/20 text-sm font-mono text-xs transition"
                        >{{ old('specifications') }}</textarea>
                    </div>

                    <!-- Full Description -->
                    <div>
                        <label for="description" class="block text-xs font-bold text-slate-700 mb-1.5">
                            Detailed Description &amp; Specifications
                        </label>
                        <textarea 
                            name="description" 
                            id="description" 
                            rows="4" 
                            placeholder="Describe materials, key features, warranty, box contents, etc..."
                            class="w-full px-4 py-3 rounded-2xl bg-slate-50 border @error('description') border-rose-500 @else border-slate-200 @enderror focus:bg-white focus:border-indigo-600 focus:outline-none focus:ring-2 focus:ring-indigo-600/20 text-sm transition"
                        >{{ old('description') }}</textarea>
                    </div>
                </div>

                <!-- Status & Featured -->
                <div class="mb-8">
                    <h2 class="text-base font-extrabold text-slate-900 mb-1 flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-amber-500"></span>
                        Publishing Status
                    </h2>
                    <p class="text-xs text-slate-500 mb-4">Control whether the product is live or in draft</p>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="status" class="block text-xs font-bold text-slate-700 mb-1.5">
                                Status <span class="text-rose-500">*</span>
                            </label>
                            <select 
                                name="status" 
                                id="status"
                                class="w-full px-4 py-3 rounded-2xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-indigo-600 focus:outline-none focus:ring-2 focus:ring-indigo-600/20 text-sm font-bold text-slate-700 transition cursor-pointer"
                            >
                                <option value="active" {{ old('status', 'active') == 'active' ? 'selected' : '' }}>Active (Visible on Storefront)</option>
                                <option value="draft" {{ old('status') == 'draft' ? 'selected' : '' }}>Draft (Private)</option>
                                <option value="out_of_stock" {{ old('status') == 'out_of_stock' ? 'selected' : '' }}>Out of Stock</option>
                            </select>
                        </div>

                        <div class="flex items-center pt-6">
                            <label class="flex items-center gap-3 cursor-pointer select-none">
                                <input 
                                    type="checkbox" 
                                    name="is_featured" 
                                    id="is_featured" 
                                    value="1" 
                                    {{ old('is_featured') ? 'checked' : '' }}
                                    class="w-5 h-5 rounded-lg text-indigo-600 focus:ring-indigo-500 border-slate-300"
                                >
                                <span class="text-xs font-bold text-slate-800">
                                    Feature on Home Page Banner &amp; Recommendations
                                </span>
                            </label>
                        </div>
                    </div>
                </div>

                <!-- Actions -->
                <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                    <a href="{{ route('products.index') }}" class="px-5 py-3 rounded-2xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-sm transition">
                        Cancel
                    </a>
                    <button type="submit" class="px-6 py-3 rounded-2xl bg-indigo-600 hover:bg-indigo-700 text-white font-extrabold text-sm shadow-lg shadow-indigo-600/30 transition hover:scale-105 flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                        </svg>
                        <span>Publish Product Listing</span>
                    </button>
                </div>

            </form>
        </div>

        <!-- Live Preview Column (5 cols) -->
        <div class="lg:col-span-5 sticky top-28">
            <div class="bg-white rounded-3xl p-6 border border-slate-200/90 shadow-sm">
                <div class="flex items-center justify-between pb-4 mb-4 border-b border-slate-100">
                    <div class="flex items-center gap-2">
                        <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 animate-pulse"></span>
                        <span class="text-xs font-extrabold uppercase tracking-wider text-slate-600">Live Card Preview</span>
                    </div>
                    <span class="text-[11px] font-bold text-indigo-600">Client-Side Reactive</span>
                </div>

                <!-- Mockup Card -->
                <div class="bg-slate-50 rounded-2xl border border-slate-200 overflow-hidden shadow-xs">
                    <div class="relative w-full h-48 bg-slate-200 overflow-hidden">
                        <img 
                            id="previewImg" 
                            src="https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=800&auto=format&fit=crop&q=80" 
                            alt="Preview" 
                            class="w-full h-full object-cover transition duration-300"
                        >
                        <div class="absolute top-3 left-3 flex flex-col gap-1 items-start">
                            <span id="previewFeatured" class="hidden px-2 py-0.5 rounded-lg bg-amber-500 text-white text-[10px] font-black uppercase tracking-wider shadow-xs">
                                ★ Featured
                            </span>
                            <span id="previewDiscount" class="hidden px-2 py-0.5 rounded-lg bg-rose-600 text-white text-[10px] font-black shadow-xs">
                                -0%
                            </span>
                        </div>
                        <div class="absolute top-3 right-3">
                            <span id="previewStockBadge" class="px-2 py-0.5 rounded-lg bg-emerald-500 text-white text-[10px] font-bold shadow-xs">
                                ● In Stock (10)
                            </span>
                        </div>
                    </div>

                    <div class="p-5">
                        <div class="flex items-center justify-between text-xs mb-2">
                            <span id="previewCat" class="px-2 py-0.5 rounded-md bg-indigo-100 text-indigo-700 font-bold text-[11px]">
                                Smartphones & Gadgets
                            </span>
                            <span id="previewSku" class="font-mono text-[10px] text-slate-400">SKU: ---</span>
                        </div>

                        <h3 id="previewTitle" class="text-base font-extrabold text-slate-900 leading-snug">
                            Your Product Title
                        </h3>

                        <p id="previewDesc" class="text-xs text-slate-500 mt-2 line-clamp-2">
                            Your short description will appear here as you type.
                        </p>

                        <div class="mt-4 flex items-baseline gap-2">
                            <span id="previewPrice" class="text-xl font-black text-slate-900 font-display">
                                ৳ 0.00
                            </span>
                            <span id="previewOriginalPrice" class="hidden text-xs text-slate-400 line-through font-semibold">
                                ৳ 0.00
                            </span>
                            <span id="previewUnit" class="text-[11px] text-slate-400">/ piece</span>
                        </div>
                    </div>
                </div>

                <div class="mt-4 p-4 rounded-2xl bg-indigo-50 border border-indigo-100 text-xs text-indigo-900">
                    <p class="font-bold mb-1">💡 Architecture Note:</p>
                    <p class="text-indigo-800 text-[11px] leading-relaxed">
                        Submitting this form dispatches to <code class="font-mono bg-indigo-100 px-1 rounded">Route::resource('products', ProductController::class)</code> targeting <code class="font-mono bg-indigo-100 px-1 rounded">store(Request $request)</code> which invokes <code class="font-mono bg-indigo-100 px-1 rounded">Product::create(...)</code> via Eloquent ORM.
                    </p>
                </div>

            </div>
        </div>

    </div>

    <!-- Quick Add Category Modal -->
    <div id="quick-add-category-modal" class="hidden fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
        <div class="bg-white rounded-3xl p-6 sm:p-7 max-w-md w-full shadow-2xl border border-slate-200">
            <div class="flex items-center justify-between mb-4">
                <div class="flex items-center gap-2.5">
                    <span class="w-9 h-9 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center font-bold text-base">📦</span>
                    <div>
                        <h3 class="text-base font-extrabold text-slate-900">Add New Category</h3>
                        <p class="text-[11px] text-slate-400">Instantly register a new department</p>
                    </div>
                </div>
                <button type="button" onclick="document.getElementById('quick-add-category-modal').classList.add('hidden')" class="w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-500 flex items-center justify-center font-bold text-sm transition cursor-pointer">&times;</button>
            </div>

            <form action="{{ route('seller.categories.store') }}" method="POST">
                @csrf
                <div class="space-y-4 text-xs font-bold text-slate-700">
                    <div>
                        <label class="block mb-1">Category Name <span class="text-rose-500">*</span></label>
                        <input type="text" name="name" required placeholder="e.g. Drones & Action Cameras" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm font-medium outline-none focus:ring-2 focus:ring-indigo-500">
                    </div>

                    <div>
                        <label class="block mb-1">Emoji Icon</label>
                        <input type="text" name="icon" placeholder="e.g. 🛸 or 📷" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm font-medium outline-none focus:ring-2 focus:ring-indigo-500">
                    </div>

                    <div>
                        <label class="block mb-1">Short Description</label>
                        <textarea name="description" rows="2" placeholder="Brief summary of items in this category..." class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm font-medium outline-none focus:ring-2 focus:ring-indigo-500"></textarea>
                    </div>

                    <div class="pt-2 flex items-center justify-end gap-2">
                        <button type="button" onclick="document.getElementById('quick-add-category-modal').classList.add('hidden')" class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-600 transition font-bold cursor-pointer">
                            Cancel
                        </button>
                        <button type="submit" class="px-5 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white transition font-bold shadow-sm cursor-pointer">
                            Save Category
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const nameInput = document.getElementById('name');
        const catInput = document.getElementById('category');
        const skuInput = document.getElementById('sku');
        const priceInput = document.getElementById('price');
        const origPriceInput = document.getElementById('original_price');
        const stockInput = document.getElementById('stock');
        const unitInput = document.getElementById('unit');
        const imgInput = document.getElementById('image_url');
        const descInput = document.getElementById('short_description');
        const featInput = document.getElementById('is_featured');

        const previewTitle = document.getElementById('previewTitle');
        const previewCat = document.getElementById('previewCat');
        const previewSku = document.getElementById('previewSku');
        const previewPrice = document.getElementById('previewPrice');
        const previewOriginalPrice = document.getElementById('previewOriginalPrice');
        const previewDiscount = document.getElementById('previewDiscount');
        const previewStockBadge = document.getElementById('previewStockBadge');
        const previewUnit = document.getElementById('previewUnit');
        const previewImg = document.getElementById('previewImg');
        const previewDesc = document.getElementById('previewDesc');
        const previewFeatured = document.getElementById('previewFeatured');

        function updatePreview() {
            previewTitle.textContent = nameInput.value.trim() || 'Your Product Title';
            previewCat.textContent = catInput.value.trim() || 'Category';
            previewSku.textContent = skuInput.value.trim() ? 'SKU: ' + skuInput.value.trim().toUpperCase() : 'SKU: ---';
            
            const price = parseFloat(priceInput.value) || 0;
            previewPrice.textContent = '৳ ' + price.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });

            const origPrice = parseFloat(origPriceInput.value) || 0;
            if (origPrice > price && price > 0) {
                previewOriginalPrice.classList.remove('hidden');
                previewOriginalPrice.textContent = '৳ ' + origPrice.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
                const discount = Math.round(((origPrice - price) / origPrice) * 100);
                previewDiscount.classList.remove('hidden');
                previewDiscount.textContent = '-' + discount + '%';
            } else {
                previewOriginalPrice.classList.add('hidden');
                previewDiscount.classList.add('hidden');
            }

            const stock = parseInt(stockInput.value) || 0;
            if (stock > 0) {
                previewStockBadge.className = 'px-2 py-0.5 rounded-lg bg-emerald-500 text-white text-[10px] font-bold shadow-xs';
                previewStockBadge.textContent = '● In Stock (' + stock + ')';
            } else {
                previewStockBadge.className = 'px-2 py-0.5 rounded-lg bg-slate-800 text-rose-300 text-[10px] font-bold shadow-xs';
                previewStockBadge.textContent = 'Out of Stock';
            }

            previewUnit.textContent = '/ ' + unitInput.value;

            if (imgInput.value.trim()) {
                previewImg.src = imgInput.value.trim();
            } else {
                previewImg.src = 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=800&auto=format&fit=crop&q=80';
            }

            previewDesc.textContent = descInput.value.trim() || 'Your short description will appear here as you type.';

            if (featInput.checked) {
                previewFeatured.classList.remove('hidden');
            } else {
                previewFeatured.classList.add('hidden');
            }
        }

        [nameInput, catInput, skuInput, priceInput, origPriceInput, stockInput, unitInput, imgInput, descInput, featInput].forEach(el => {
            if (el) el.addEventListener('input', updatePreview);
        });

        updatePreview();
    });
</script>
@endpush
