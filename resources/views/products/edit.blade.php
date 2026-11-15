@extends('layouts.app')

@section('title', 'Edit Product - ' . $product->name)

@section('content')
<div class="w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-8">

    <!-- Unified Seller Navigation Hub -->
    @if(auth()->check() && (auth()->user()->isSeller() || auth()->user()->isAdmin()))
        @include('partials.seller-nav')
    @endif

    <!-- Breadcrumb & Header -->
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <nav class="flex items-center gap-2 text-xs font-semibold text-slate-500 mb-2">
                <a href="{{ route('home') }}" class="hover:text-indigo-600">Home</a>
                <span>&bull;</span>
                <a href="{{ route('products.index') }}" class="hover:text-indigo-600">Products</a>
                <span>&bull;</span>
                <a href="{{ route('products.show', $product) }}" class="hover:text-indigo-600 truncate max-w-xs">{{ $product->name }}</a>
                <span>&bull;</span>
                <span class="text-slate-800 font-bold">Edit</span>
            </nav>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight font-display">
                Edit Product Listing
            </h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1 max-w-2xl">
                Update product information, pricing, stock levels, high-res images, and customizable technical attributes.
            </p>
        </div>

        <div class="flex items-center gap-2">
            <a href="{{ route('products.show', $product) }}" class="h-10 px-4 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-800 font-bold text-xs sm:text-sm transition flex items-center gap-1.5 shadow-xs border border-slate-200">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" /></svg>
                <span>View Product</span>
            </a>
            <a href="{{ route('products.index', ['scope' => 'my']) }}" class="h-10 px-4 rounded-xl bg-indigo-50 hover:bg-indigo-100 text-indigo-700 font-bold text-xs sm:text-sm transition flex items-center gap-1.5 border border-indigo-200">
                <span>My Products</span>
            </a>
        </div>
    </div>

    @if ($errors->any())
        <div class="mb-6 p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-900 text-xs font-semibold shadow-xs">
            <div class="font-bold flex items-center gap-2 text-rose-800 mb-1">
                <svg class="w-4 h-4 text-rose-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                </svg>
                <span>Please correct the errors in the form:</span>
            </div>
            <ul class="list-disc list-inside space-y-0.5 text-rose-700 ml-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-start">
        
        <!-- Left 2 Cols: Comprehensive Edit Form -->
        <div class="lg:col-span-2">
            <form action="{{ route('seller.products.update', $product) }}" method="POST" enctype="multipart/form-data" id="editProductForm" class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-sm">
                @csrf
                @method('PUT')

                <!-- Section 1: Basic Information -->
                <div class="border-b border-slate-100 pb-7 mb-7">
                    <div class="flex items-center gap-2.5 mb-1">
                        <div class="w-8 h-8 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                            </svg>
                        </div>
                        <h2 class="text-base font-black text-slate-900 font-display">
                            Basic Product Information
                        </h2>
                    </div>
                    <p class="text-xs text-slate-500 mb-5 ml-10">Product title, department category, and SKU barcode identifier</p>

                    <!-- Product Name -->
                    <div class="mb-4">
                        <label for="name" class="block text-xs font-bold text-slate-700 mb-1.5">
                            Product Title <span class="text-rose-500">*</span>
                        </label>
                        <input 
                            type="text" 
                            name="name" 
                            id="name" 
                            value="{{ old('name', $product->name) }}" 
                            placeholder="e.g. Sony WH-1000XM5 Wireless Noise Canceling Headphones"
                            required
                            class="w-full px-4 py-3 rounded-2xl bg-slate-50 border @error('name') border-rose-500 @else border-slate-200 @enderror focus:bg-white focus:border-indigo-600 focus:outline-none focus:ring-4 focus:ring-indigo-500/10 text-sm font-semibold text-slate-900 transition"
                        >
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <!-- Category Dropdown + Add Category Modal Trigger -->
                        <div>
                            <div class="flex items-center justify-between mb-1.5">
                                <label for="category" class="block text-xs font-bold text-slate-700">
                                    Product Category <span class="text-rose-500">*</span>
                                </label>
                                <button type="button" onclick="document.getElementById('quick-add-category-modal').classList.remove('hidden')" class="text-[11px] font-bold text-indigo-600 hover:text-indigo-800 flex items-center gap-1 transition cursor-pointer">
                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                                    <span>+ New Category</span>
                                </button>
                            </div>
                            <select 
                                name="category" 
                                id="category" 
                                required
                                class="w-full px-4 py-3 rounded-2xl bg-slate-50 border @error('category') border-rose-500 @else border-slate-200 @enderror focus:bg-white focus:border-indigo-600 focus:outline-none focus:ring-4 focus:ring-indigo-500/10 text-sm font-bold text-slate-800 transition cursor-pointer"
                            >
                                @foreach($categories as $cat)
                                    @php 
                                        $cName = is_object($cat) ? $cat->name : $cat;
                                        $cIcon = is_object($cat) ? ($cat->icon ?? '📦') : '📦';
                                    @endphp
                                    <option value="{{ $cName }}" {{ old('category', $product->category) === $cName ? 'selected' : '' }}>
                                        {{ $cIcon }} {{ $cName }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- SKU -->
                        <div>
                            <label for="sku" class="block text-xs font-bold text-slate-700 mb-1.5">
                                SKU / Barcode Identifier
                            </label>
                            <input 
                                type="text" 
                                name="sku" 
                                id="sku" 
                                value="{{ old('sku', $product->sku) }}" 
                                placeholder="e.g. SN-SONY-XM5-BLK"
                                class="w-full px-4 py-3 rounded-2xl bg-slate-50 border @error('sku') border-rose-500 @else border-slate-200 @enderror focus:bg-white focus:border-indigo-600 focus:outline-none focus:ring-4 focus:ring-indigo-500/10 text-sm font-mono font-medium text-slate-800 transition"
                            >
                        </div>
                    </div>
                </div>

                <!-- Section 2: Pricing & Stock Inventory -->
                <div class="border-b border-slate-100 pb-7 mb-7">
                    <div class="flex items-center gap-2.5 mb-1">
                        <div class="w-8 h-8 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <h2 class="text-base font-black text-slate-900 font-display">
                            Pricing &amp; Stock Inventory
                        </h2>
                    </div>
                    <p class="text-xs text-slate-500 mb-5 ml-10">Selling price, strikethrough discount, unit type, and warehouse stock</p>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-4">
                        <!-- Selling Price -->
                        <div>
                            <label for="price" class="block text-xs font-bold text-slate-700 mb-1.5">
                                Selling Price (৳) <span class="text-rose-500">*</span>
                            </label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400 font-bold text-sm">৳</span>
                                <input 
                                    type="number" 
                                    step="0.01" 
                                    min="0"
                                    name="price" 
                                    id="price" 
                                    value="{{ old('price', $product->price) }}" 
                                    required
                                    placeholder="0.00"
                                    class="w-full pl-8 pr-4 py-3 rounded-2xl bg-slate-50 border @error('price') border-rose-500 @else border-slate-200 @enderror focus:bg-white focus:border-indigo-600 focus:outline-none focus:ring-4 focus:ring-indigo-500/10 text-sm font-extrabold text-slate-900 transition"
                                >
                            </div>
                        </div>

                        <!-- Original Price -->
                        <div>
                            <label for="original_price" class="block text-xs font-bold text-slate-700 mb-1.5">
                                Strikethrough Price (৳)
                            </label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400 font-bold text-sm">৳</span>
                                <input 
                                    type="number" 
                                    step="0.01" 
                                    min="0"
                                    name="original_price" 
                                    id="original_price" 
                                    value="{{ old('original_price', $product->original_price) }}" 
                                    placeholder="Optional"
                                    class="w-full pl-8 pr-4 py-3 rounded-2xl bg-slate-50 border @error('original_price') border-rose-500 @else border-slate-200 @enderror focus:bg-white focus:border-indigo-600 focus:outline-none focus:ring-4 focus:ring-indigo-500/10 text-sm font-medium text-slate-600 transition"
                                >
                            </div>
                        </div>

                        <!-- Cost Price -->
                        <div>
                            <label for="cost_price" class="block text-xs font-bold text-slate-700 mb-1.5">
                                Cost Price (৳)
                            </label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400 font-bold text-sm">৳</span>
                                <input 
                                    type="number" 
                                    step="0.01" 
                                    min="0"
                                    name="cost_price" 
                                    id="cost_price" 
                                    value="{{ old('cost_price', $product->cost_price) }}" 
                                    placeholder="Purchase cost"
                                    class="w-full pl-8 pr-4 py-3 rounded-2xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-indigo-600 focus:outline-none focus:ring-4 focus:ring-indigo-500/10 text-sm font-medium text-slate-700 transition"
                                >
                            </div>
                            <p class="text-[10px] text-slate-400 mt-1">Used to calculate estimated profit/loss</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <!-- Stock -->
                        <div>
                            <label for="stock" class="block text-xs font-bold text-slate-700 mb-1.5">
                                Available Stock Units <span class="text-rose-500">*</span>
                            </label>
                            <input 
                                type="number" 
                                min="0" 
                                name="stock" 
                                id="stock" 
                                value="{{ old('stock', $product->stock) }}" 
                                required
                                placeholder="e.g. 50"
                                class="w-full px-4 py-3 rounded-2xl bg-slate-50 border @error('stock') border-rose-500 @else border-slate-200 @enderror focus:bg-white focus:border-indigo-600 focus:outline-none focus:ring-4 focus:ring-indigo-500/10 text-sm font-extrabold text-slate-900 transition"
                            >
                        </div>

                        <!-- Unit -->
                        <div>
                            <label for="unit" class="block text-xs font-bold text-slate-700 mb-1.5">
                                Inventory Unit <span class="text-rose-500">*</span>
                            </label>
                            <select 
                                name="unit" 
                                id="unit" 
                                class="w-full px-4 py-3 rounded-2xl bg-slate-50 border @error('unit') border-rose-500 @else border-slate-200 @enderror focus:bg-white focus:border-indigo-600 focus:outline-none focus:ring-4 focus:ring-indigo-500/10 text-sm font-bold text-slate-700 transition"
                            >
                                <option value="piece" {{ old('unit', $product->unit) === 'piece' ? 'selected' : '' }}>Piece (pc / item)</option>
                                <option value="kg" {{ old('unit', $product->unit) === 'kg' ? 'selected' : '' }}>Kilogram (kg)</option>
                                <option value="box" {{ old('unit', $product->unit) === 'box' ? 'selected' : '' }}>Box / Pack</option>
                                <option value="pair" {{ old('unit', $product->unit) === 'pair' ? 'selected' : '' }}>Pair</option>
                                <option value="meter" {{ old('unit', $product->unit) === 'meter' ? 'selected' : '' }}>Meter</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Section 3: Media & Gallery Studio -->
                <div class="border-b border-slate-100 pb-7 mb-7">
                    <div class="flex items-center gap-2.5 mb-1">
                        <div class="w-8 h-8 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <h2 class="text-base font-black text-slate-900 font-display">
                            Media &amp; Gallery Images
                        </h2>
                    </div>
                    <p class="text-xs text-slate-500 mb-5 ml-10">Direct image uploads from disk or external high-resolution web image links</p>

                    <!-- Current Images Display -->
                    @if(!empty($product->all_images))
                        <div class="mb-5 p-4 rounded-2xl bg-slate-50 border border-slate-200">
                            <div class="flex items-center justify-between mb-2.5">
                                <span class="text-xs font-bold text-slate-700 flex items-center gap-1.5">
                                    <span>📸</span> Current Gallery Images ({{ count($product->all_images) }})
                                </span>
                                <span class="text-[10px] text-slate-400 font-semibold">Uploading new images below will update this gallery</span>
                            </div>
                            <div class="flex items-center gap-2.5 overflow-x-auto pb-1">
                                @foreach($product->all_images as $cIdx => $cImg)
                                    <div class="relative w-16 h-16 rounded-xl overflow-hidden border-2 {{ $cIdx === 0 ? 'border-indigo-600 ring-2 ring-indigo-500/20' : 'border-slate-200' }} shrink-0 group">
                                        <img src="{{ $cImg }}" class="w-full h-full object-cover">
                                        <span class="absolute bottom-0 inset-x-0 {{ $cIdx === 0 ? 'bg-indigo-600 text-white' : 'bg-slate-900/80 text-white' }} text-[8px] font-bold text-center py-0.5">
                                            {{ $cIdx === 0 ? 'Primary' : '#' . ($cIdx + 1) }}
                                        </span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <!-- Drag & Drop Zone for New Images -->
                    <div class="mb-5">
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">
                            Upload New Images from Device (Single or Multiple)
                        </label>
                        <div 
                            id="dropzone" 
                            class="relative border-2 border-dashed border-slate-200 hover:border-indigo-500 rounded-3xl p-6 sm:p-8 text-center bg-slate-50/50 hover:bg-indigo-50/30 transition-all duration-200 cursor-pointer group"
                            onclick="document.getElementById('imageFilesInput').click()"
                        >
                            <input 
                                type="file" 
                                name="image_files[]" 
                                id="imageFilesInput" 
                                multiple 
                                accept="image/jpeg,image/png,image/jpg,image/webp,image/gif"
                                class="hidden"
                            >
                            <div class="w-12 h-12 rounded-2xl bg-indigo-50 text-indigo-600 mx-auto flex items-center justify-center mb-3 group-hover:scale-110 transition-transform">
                                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                                </svg>
                            </div>
                            <h3 class="text-xs sm:text-sm font-extrabold text-slate-800 mb-1">
                                Drag &amp; drop product photos, or <span class="text-indigo-600 underline">browse device</span>
                            </h3>
                            <p class="text-[11px] text-slate-400">
                                Supports JPEG, PNG, WebP, GIF up to 10MB each.
                            </p>
                        </div>

                        <!-- Live File Preview Container -->
                        <div id="filePreviewContainer" class="hidden mt-4">
                            <div class="flex items-center justify-between mb-2">
                                <span class="text-xs font-bold text-slate-700 flex items-center gap-1.5">
                                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                                    <span>Selected New Files (<span id="selectedFileCount">0</span>)</span>
                                </span>
                                <button type="button" onclick="clearSelectedFiles()" class="text-xs text-rose-500 hover:text-rose-700 font-bold">Clear All</button>
                            </div>
                            <div id="filePreviewGrid" class="grid grid-cols-3 sm:grid-cols-6 gap-3"></div>
                        </div>
                    </div>

                    <!-- Direct Primary Image URL -->
                    <div class="mb-4">
                        <label for="image_url" class="block text-xs font-bold text-slate-700 mb-1.5">
                            Primary Image URL (Optional)
                        </label>
                        <input 
                            type="text" 
                            name="image_url" 
                            id="image_url" 
                            value="{{ old('image_url', $product->image_url) }}" 
                            placeholder="https://example.com/photos/primary.jpg"
                            class="w-full px-4 py-3 rounded-2xl bg-slate-50 border @error('image_url') border-rose-500 @else border-slate-200 @enderror focus:bg-white focus:border-indigo-600 focus:outline-none focus:ring-4 focus:ring-indigo-500/10 text-xs font-mono text-slate-800 transition"
                        >
                    </div>

                    <!-- Additional Gallery URLs -->
                    <div>
                        <label for="gallery_urls" class="block text-xs font-bold text-slate-700 mb-1.5">
                            Additional Gallery URLs (One per line or comma-separated)
                        </label>
                        <textarea 
                            name="gallery_urls" 
                            id="gallery_urls" 
                            rows="2" 
                            placeholder="https://example.com/photos/side-view.jpg&#10;https://example.com/photos/box-content.jpg"
                            class="w-full px-4 py-3 rounded-2xl bg-slate-50 border @error('gallery_urls') border-rose-500 @else border-slate-200 @enderror focus:bg-white focus:border-indigo-600 focus:outline-none focus:ring-4 focus:ring-indigo-500/10 text-xs font-mono text-slate-800 transition"
                        >{{ old('gallery_urls', is_array($product->images) && count($product->images) > 1 ? implode("\n", array_slice($product->images, 1)) : '') }}</textarea>
                    </div>
                </div>

                <!-- Section 4: Customer Variants & Attribute Studio -->
                <div class="border-b border-slate-100 pb-7 mb-7">
                    <div class="flex items-center gap-2.5 mb-1">
                        <div class="w-8 h-8 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01"/>
                            </svg>
                        </div>
                        <h2 class="text-base font-black text-slate-900 font-display">
                            Variants &amp; Options Studio
                        </h2>
                    </div>
                    <p class="text-xs text-slate-500 mb-5 ml-10">Customize color choices, sizes, measurements, and capacity variants</p>

                    <!-- Color Studio -->
                    <div class="mb-6 p-4 rounded-2xl bg-slate-50 border border-slate-200">
                        <div class="flex items-center justify-between mb-2">
                            <label class="block text-xs font-black text-slate-800">
                                🎨 Product Colorways
                            </label>
                            <span id="colorCountBadge" class="text-[11px] font-bold text-slate-400">0 added</span>
                        </div>

                        <!-- Quick Color Swatches -->
                        <div class="flex flex-wrap items-center gap-1.5 mb-3">
                            <span class="text-[11px] font-bold text-slate-400 mr-1">Quick Palette:</span>
                            <button type="button" onclick="addColorChip('Black')" class="px-2.5 py-1 rounded-xl bg-white border border-slate-200 hover:border-slate-400 text-xs font-bold text-slate-800 flex items-center gap-1 shadow-xs cursor-pointer">
                                <span class="w-3 h-3 rounded-full bg-black inline-block"></span> Black
                            </button>
                            <button type="button" onclick="addColorChip('White')" class="px-2.5 py-1 rounded-xl bg-white border border-slate-200 hover:border-slate-400 text-xs font-bold text-slate-800 flex items-center gap-1 shadow-xs cursor-pointer">
                                <span class="w-3 h-3 rounded-full bg-white border border-slate-300 inline-block"></span> White
                            </button>
                            <button type="button" onclick="addColorChip('Midnight Blue')" class="px-2.5 py-1 rounded-xl bg-white border border-slate-200 hover:border-slate-400 text-xs font-bold text-slate-800 flex items-center gap-1 shadow-xs cursor-pointer">
                                <span class="w-3 h-3 rounded-full bg-blue-900 inline-block"></span> Blue
                            </button>
                            <button type="button" onclick="addColorChip('Titanium Gray')" class="px-2.5 py-1 rounded-xl bg-white border border-slate-200 hover:border-slate-400 text-xs font-bold text-slate-800 flex items-center gap-1 shadow-xs cursor-pointer">
                                <span class="w-3 h-3 rounded-full bg-slate-500 inline-block"></span> Titanium
                            </button>
                            <button type="button" onclick="addColorChip('Gold')" class="px-2.5 py-1 rounded-xl bg-white border border-slate-200 hover:border-slate-400 text-xs font-bold text-slate-800 flex items-center gap-1 shadow-xs cursor-pointer">
                                <span class="w-3 h-3 rounded-full bg-amber-400 inline-block"></span> Gold
                            </button>
                            <button type="button" onclick="addColorChip('Silver')" class="px-2.5 py-1 rounded-xl bg-white border border-slate-200 hover:border-slate-400 text-xs font-bold text-slate-800 flex items-center gap-1 shadow-xs cursor-pointer">
                                <span class="w-3 h-3 rounded-full bg-slate-300 inline-block"></span> Silver
                            </button>
                            <button type="button" onclick="addColorChip('Emerald Green')" class="px-2.5 py-1 rounded-xl bg-white border border-slate-200 hover:border-slate-400 text-xs font-bold text-slate-800 flex items-center gap-1 shadow-xs cursor-pointer">
                                <span class="w-3 h-3 rounded-full bg-emerald-600 inline-block"></span> Green
                            </button>
                        </div>

                        <!-- Custom Color Creator -->
                        <div class="flex items-center gap-2 mb-3">
                            <input 
                                type="text" 
                                id="customColorInput" 
                                placeholder="Type ANY custom color (e.g. Matte Olive, Desert Khaki, Crimson Red)" 
                                class="flex-1 px-3.5 py-2 rounded-xl bg-white border border-slate-200 text-xs font-semibold text-slate-800 focus:outline-none focus:border-indigo-600"
                                onkeydown="if(event.key === 'Enter'){ event.preventDefault(); addCustomColorFromInput(); }"
                            >
                            <button 
                                type="button" 
                                onclick="addCustomColorFromInput()" 
                                class="px-3.5 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-bold text-xs shadow-xs transition cursor-pointer"
                            >
                                + Add Color
                            </button>
                        </div>

                        <!-- Active Color Tags -->
                        <div id="activeColorsContainer" class="flex flex-wrap items-center gap-1.5 min-h-[32px] p-2 bg-white rounded-xl border border-slate-200/80">
                            <span id="emptyColorsText" class="text-[11px] text-slate-400 italic">No color selected yet. Click quick palette or type custom color.</span>
                        </div>
                    </div>

                    <!-- Size & Capacity Studio -->
                    <div class="mb-6 p-4 rounded-2xl bg-slate-50 border border-slate-200">
                        <div class="flex items-center justify-between mb-2">
                            <label class="block text-xs font-black text-slate-800">
                                📏 Sizes, Measurements &amp; Specs
                            </label>
                            <span id="variantCountBadge" class="text-[11px] font-bold text-slate-400">0 added</span>
                        </div>

                        <!-- Suggestions Library -->
                        <div class="space-y-2 mb-3 text-[11px]">
                            <div class="flex flex-wrap items-center gap-1">
                                <span class="text-slate-400 font-bold mr-1">Apparel:</span>
                                <button type="button" onclick="addVariantChip('XS')" class="px-2 py-0.5 rounded-lg bg-white border border-slate-200 hover:border-indigo-400 text-slate-700 font-bold cursor-pointer">XS</button>
                                <button type="button" onclick="addVariantChip('S')" class="px-2 py-0.5 rounded-lg bg-white border border-slate-200 hover:border-indigo-400 text-slate-700 font-bold cursor-pointer">S</button>
                                <button type="button" onclick="addVariantChip('M')" class="px-2 py-0.5 rounded-lg bg-white border border-slate-200 hover:border-indigo-400 text-slate-700 font-bold cursor-pointer">M</button>
                                <button type="button" onclick="addVariantChip('L')" class="px-2 py-0.5 rounded-lg bg-white border border-slate-200 hover:border-indigo-400 text-slate-700 font-bold cursor-pointer">L</button>
                                <button type="button" onclick="addVariantChip('XL')" class="px-2 py-0.5 rounded-lg bg-white border border-slate-200 hover:border-indigo-400 text-slate-700 font-bold cursor-pointer">XL</button>
                                <button type="button" onclick="addVariantChip('XXL')" class="px-2 py-0.5 rounded-lg bg-white border border-slate-200 hover:border-indigo-400 text-slate-700 font-bold cursor-pointer">XXL</button>
                                <button type="button" onclick="addVariantChip('3XL')" class="px-2 py-0.5 rounded-lg bg-white border border-slate-200 hover:border-indigo-400 text-slate-700 font-bold cursor-pointer">3XL</button>
                            </div>

                            <div class="flex flex-wrap items-center gap-1">
                                <span class="text-slate-400 font-bold mr-1">Shoes (EU):</span>
                                <button type="button" onclick="addVariantChip('39')" class="px-2 py-0.5 rounded-lg bg-white border border-slate-200 hover:border-indigo-400 text-slate-700 font-bold cursor-pointer">39</button>
                                <button type="button" onclick="addVariantChip('40')" class="px-2 py-0.5 rounded-lg bg-white border border-slate-200 hover:border-indigo-400 text-slate-700 font-bold cursor-pointer">40</button>
                                <button type="button" onclick="addVariantChip('41')" class="px-2 py-0.5 rounded-lg bg-white border border-slate-200 hover:border-indigo-400 text-slate-700 font-bold cursor-pointer">41</button>
                                <button type="button" onclick="addVariantChip('42')" class="px-2 py-0.5 rounded-lg bg-white border border-slate-200 hover:border-indigo-400 text-slate-700 font-bold cursor-pointer">42</button>
                                <button type="button" onclick="addVariantChip('43')" class="px-2 py-0.5 rounded-lg bg-white border border-slate-200 hover:border-indigo-400 text-slate-700 font-bold cursor-pointer">43</button>
                                <button type="button" onclick="addVariantChip('44')" class="px-2 py-0.5 rounded-lg bg-white border border-slate-200 hover:border-indigo-400 text-slate-700 font-bold cursor-pointer">44</button>
                                <button type="button" onclick="addVariantChip('45')" class="px-2 py-0.5 rounded-lg bg-white border border-slate-200 hover:border-indigo-400 text-slate-700 font-bold cursor-pointer">45</button>
                            </div>

                            <div class="flex flex-wrap items-center gap-1">
                                <span class="text-slate-400 font-bold mr-1">Cables &amp; Tech:</span>
                                <button type="button" onclick="addVariantChip('1 Meter')" class="px-2 py-0.5 rounded-lg bg-white border border-slate-200 hover:border-indigo-400 text-slate-700 font-bold cursor-pointer">1 Meter</button>
                                <button type="button" onclick="addVariantChip('2 Meters')" class="px-2 py-0.5 rounded-lg bg-white border border-slate-200 hover:border-indigo-400 text-slate-700 font-bold cursor-pointer">2 Meters</button>
                                <button type="button" onclick="addVariantChip('16 AWG')" class="px-2 py-0.5 rounded-lg bg-white border border-slate-200 hover:border-indigo-400 text-slate-700 font-bold cursor-pointer">16 AWG</button>
                                <button type="button" onclick="addVariantChip('14 AWG')" class="px-2 py-0.5 rounded-lg bg-white border border-slate-200 hover:border-indigo-400 text-slate-700 font-bold cursor-pointer">14 AWG</button>
                                <button type="button" onclick="addVariantChip('128GB')" class="px-2 py-0.5 rounded-lg bg-white border border-slate-200 hover:border-indigo-400 text-slate-700 font-bold cursor-pointer">128GB</button>
                                <button type="button" onclick="addVariantChip('256GB')" class="px-2 py-0.5 rounded-lg bg-white border border-slate-200 hover:border-indigo-400 text-slate-700 font-bold cursor-pointer">256GB</button>
                                <button type="button" onclick="addVariantChip('512GB')" class="px-2 py-0.5 rounded-lg bg-white border border-slate-200 hover:border-indigo-400 text-slate-700 font-bold cursor-pointer">512GB</button>
                                <button type="button" onclick="addVariantChip('1TB')" class="px-2 py-0.5 rounded-lg bg-white border border-slate-200 hover:border-indigo-400 text-slate-700 font-bold cursor-pointer">1TB</button>
                            </div>
                        </div>

                        <!-- Custom Variant Creator -->
                        <div class="flex items-center gap-2 mb-3">
                            <input 
                                type="text" 
                                id="customVariantInput" 
                                placeholder="Type ANY custom measurement / variant (e.g. 3m Braided, 12 AWG Heavy Duty, 64GB)" 
                                class="flex-1 px-3.5 py-2 rounded-xl bg-white border border-slate-200 text-xs font-semibold text-slate-800 focus:outline-none focus:border-indigo-600"
                                onkeydown="if(event.key === 'Enter'){ event.preventDefault(); addCustomVariantFromInput(); }"
                            >
                            <button 
                                type="button" 
                                onclick="addCustomVariantFromInput()" 
                                class="px-3.5 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-bold text-xs shadow-xs transition cursor-pointer"
                            >
                                + Add Option
                            </button>
                        </div>

                        <!-- Active Variant Tags -->
                        <div id="activeVariantsContainer" class="flex flex-wrap items-center gap-1.5 min-h-[32px] p-2 bg-white rounded-xl border border-slate-200/80">
                            <span id="emptyVariantsText" class="text-[11px] text-slate-400 italic">No option selected yet. Click suggestions or type custom size.</span>
                        </div>
                    </div>

                    <!-- Direct Form Input Sync -->
                    <div class="p-3.5 rounded-2xl bg-indigo-50/50 border border-indigo-100">
                        <div class="flex items-center justify-between mb-1.5">
                            <label for="sizes" class="block text-xs font-bold text-indigo-950">
                                Resulting Options List (Saved with product)
                            </label>
                            <button 
                                type="button" 
                                onclick="combineColorsAndVariants()" 
                                class="text-[11px] font-extrabold text-indigo-600 hover:text-indigo-800 flex items-center gap-1 cursor-pointer"
                                title="Generate combinations of selected colors and sizes"
                            >
                                <span>⚡ Cross-Combine Colors &amp; Options</span>
                            </button>
                        </div>
                        <input 
                            type="text" 
                            name="sizes" 
                            id="sizes" 
                            value="{{ old('sizes', $product->sizes) }}" 
                            placeholder="e.g. S, M, L, XL or 256GB Titanium Gray, 512GB Phantom Black"
                            class="w-full px-4 py-2.5 rounded-xl bg-white border border-indigo-200 focus:outline-none focus:ring-2 focus:ring-indigo-500 text-xs font-bold text-slate-800"
                        >
                        <p class="text-[10px] text-indigo-900/60 mt-1">
                            Editable text field. You can also edit or paste comma-separated values directly here.
                        </p>
                    </div>
                </div>

                <!-- Section 5: Technical Specifications Builder -->
                <div class="border-b border-slate-100 pb-7 mb-7">
                    <div class="flex items-center justify-between mb-1">
                        <div class="flex items-center gap-2.5">
                            <div class="w-8 h-8 rounded-xl bg-teal-50 text-teal-600 flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                </svg>
                            </div>
                            <h2 class="text-base font-black text-slate-900 font-display">
                                Technical Specifications
                            </h2>
                        </div>
                        
                        <!-- Quick Blueprint Ideas Dropdown -->
                        <div class="relative">
                            <select onchange="if(this.value){ loadSpecBlueprint(this.value); this.selectedIndex=0; }" class="text-xs font-bold text-indigo-600 bg-indigo-50 hover:bg-indigo-100 border border-indigo-200 rounded-xl px-2.5 py-1.5 outline-none cursor-pointer">
                                <option value="">💡 Quick Template Ideas...</option>
                                <option value="wire">Electrical Cable / Wire</option>
                                <option value="clothing">Apparel / Clothing</option>
                                <option value="phone">Smartphones &amp; Mobile</option>
                                <option value="laptop">Laptops &amp; PCs</option>
                                <option value="footwear">Footwear &amp; Sneakers</option>
                                <option value="audio">Headphones &amp; Audio</option>
                                <option value="clear">&times; Clear Specs Sheet</option>
                            </select>
                        </div>
                    </div>
                    <p class="text-xs text-slate-500 mb-4 ml-10">Add structured key-value specifications for wires, apparel, electronics, or hardware</p>

                    <!-- Spec Rows Container -->
                    <div id="specTableContainer" class="space-y-2 mb-3"></div>

                    <div class="flex items-center justify-between pt-2">
                        <button 
                            type="button" 
                            onclick="addSpecRow()" 
                            class="px-3.5 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition flex items-center gap-1.5 cursor-pointer"
                        >
                            <svg class="w-3.5 h-3.5 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                            <span>+ Add Specification Row</span>
                        </button>
                    </div>

                    <!-- Hidden/Synced Raw Specifications Textarea for Form Submission -->
                    <textarea 
                        name="specifications" 
                        id="specifications" 
                        class="hidden"
                    >{{ old('specifications', $product->specifications) }}</textarea>
                </div>

                <!-- Section 6: Descriptions & Visibility -->
                <div class="mb-8">
                    <div class="flex items-center gap-2.5 mb-1">
                        <div class="w-8 h-8 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"/>
                            </svg>
                        </div>
                        <h2 class="text-base font-black text-slate-900 font-display">
                            Descriptions &amp; Visibility
                        </h2>
                    </div>
                    <p class="text-xs text-slate-500 mb-5 ml-10">Summary for catalog previews, full details, and storefront publishing status</p>

                    <div class="mb-4">
                        <label for="short_description" class="block text-xs font-bold text-slate-700 mb-1.5">
                            Short Summary (Max 255 chars)
                        </label>
                        <input 
                            type="text" 
                            name="short_description" 
                            id="short_description" 
                            value="{{ old('short_description', $product->short_description) }}" 
                            placeholder="Brief one-line summary for product card cards"
                            maxlength="255"
                            class="w-full px-4 py-3 rounded-2xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-indigo-600 focus:outline-none focus:ring-4 focus:ring-indigo-500/10 text-sm font-medium text-slate-800 transition"
                        >
                    </div>

                    <div class="mb-5">
                        <label for="description" class="block text-xs font-bold text-slate-700 mb-1.5">
                            Full Product Description
                        </label>
                        <textarea 
                            name="description" 
                            id="description" 
                            rows="4" 
                            placeholder="Comprehensive product description, key highlights, and warranty details..."
                            class="w-full px-4 py-3 rounded-2xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-indigo-600 focus:outline-none focus:ring-4 focus:ring-indigo-500/10 text-sm font-medium text-slate-800 transition"
                        >{{ old('description', $product->description) }}</textarea>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 items-center">
                        <div>
                            <label for="status" class="block text-xs font-bold text-slate-700 mb-1.5">
                                Publishing Status <span class="text-rose-500">*</span>
                            </label>
                            <select 
                                name="status" 
                                id="status" 
                                class="w-full px-4 py-3 rounded-2xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-indigo-600 focus:outline-none focus:ring-4 focus:ring-indigo-500/10 text-sm font-bold text-slate-800 transition"
                            >
                                <option value="active" {{ old('status', $product->status) === 'active' ? 'selected' : '' }}>Active (Visible on Storefront)</option>
                                <option value="draft" {{ old('status', $product->status) === 'draft' ? 'selected' : '' }}>Draft (Private Warehouse)</option>
                                <option value="out_of_stock" {{ old('status', $product->status) === 'out_of_stock' ? 'selected' : '' }}>Out of Stock</option>
                            </select>
                        </div>

                        <div class="pt-4 sm:pt-6">
                            <label class="flex items-center gap-3 cursor-pointer select-none">
                                <input 
                                    type="checkbox" 
                                    name="is_featured" 
                                    id="is_featured" 
                                    value="1" 
                                    {{ old('is_featured', $product->is_featured) ? 'checked' : '' }}
                                    class="w-5 h-5 rounded-lg text-indigo-600 focus:ring-indigo-500 border-slate-300"
                                >
                                <span class="text-xs font-extrabold text-slate-800">Feature this product on homepage</span>
                            </label>
                        </div>
                    </div>
                </div>

                <!-- Action Toolbar -->
                <div class="flex items-center justify-end gap-3 pt-6 border-t border-slate-100">
                    <a href="{{ route('products.show', $product) }}" class="h-11 px-5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition flex items-center justify-center">
                        Cancel
                    </a>
                    <button 
                        type="submit" 
                        class="h-11 px-7 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-extrabold text-xs shadow-md shadow-indigo-600/25 transition-all duration-200 flex items-center justify-center gap-2 cursor-pointer"
                    >
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/>
                        </svg>
                        <span>Update Product Listing</span>
                    </button>
                </div>
            </form>
        </div>

        <!-- Right 1 Col: Live Storefront Card Preview -->
        <div class="lg:col-span-1 space-y-6">
            
            <div class="bg-white rounded-3xl p-6 border border-slate-200 shadow-sm sticky top-6">
                <div class="flex items-center justify-between pb-3.5 mb-4 border-b border-slate-100">
                    <h3 class="text-xs font-black uppercase tracking-wider text-slate-400 flex items-center gap-2">
                        <span>👁️</span> Live Storefront Preview
                    </h3>
                    <span id="previewStockBadge" class="px-2.5 py-1 rounded-xl bg-emerald-500 text-white text-[10px] font-bold shadow-xs">
                        ● In Stock
                    </span>
                </div>

                <!-- Mock Product Card -->
                <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-xs">
                    
                    <!-- Slider Container -->
                    <div class="relative aspect-square bg-slate-100 overflow-hidden group">
                        <img 
                            id="previewImg" 
                            src="{{ $product->image_url }}" 
                            alt="Product Preview"
                            class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-105"
                        >

                        <!-- Featured Badge -->
                        <div id="previewFeatured" class="{{ $product->is_featured ? '' : 'hidden' }} absolute top-3 left-3 bg-amber-400 text-slate-900 text-[10px] font-black px-2 py-0.5 rounded-md shadow-xs uppercase tracking-wider">
                            Featured
                        </div>

                        <!-- Discount Badge -->
                        <div id="previewDiscount" class="hidden absolute top-3 right-3 bg-rose-500 text-white text-[10px] font-black px-2 py-0.5 rounded-md shadow-xs">
                            -0%
                        </div>

                        <!-- Gallery Dots / Counter -->
                        <div id="previewGalleryNav" class="hidden absolute bottom-3 right-3 bg-slate-900/70 backdrop-blur-xs text-white text-[10px] font-mono font-bold px-2 py-0.5 rounded-md">
                            <span id="previewGalleryCount">1 of 1</span>
                        </div>
                    </div>

                    <!-- Gallery Thumbnails Strip -->
                    <div id="previewThumbnailStrip" class="hidden p-2 bg-slate-50 border-t border-slate-100 flex items-center gap-2 overflow-x-auto"></div>

                    <!-- Product Card Body -->
                    <div class="p-5">
                        <div class="flex items-center justify-between text-xs text-slate-500 mb-2">
                            <span id="previewCat" class="font-bold text-indigo-600 truncate max-w-[150px]">{{ $product->category }}</span>
                            <span id="previewSku" class="font-mono text-[11px] text-slate-400">SKU: {{ $product->sku ?? 'AUTO' }}</span>
                        </div>

                        <h3 id="previewTitle" class="text-base font-extrabold text-slate-900 line-clamp-2 leading-snug mb-2 font-display">
                            {{ $product->name }}
                        </h3>

                        <p id="previewDesc" class="text-xs text-slate-500 line-clamp-2 mb-4">
                            {{ $product->short_description ?? 'Your short description and highlights will appear here.' }}
                        </p>

                        <!-- Price Row -->
                        <div class="flex items-baseline gap-2 pt-3 border-t border-slate-100">
                            <span id="previewPrice" class="text-xl font-black text-slate-900 font-display">৳ {{ number_format($product->price, 2) }}</span>
                            <span id="previewOriginalPrice" class="{{ $product->original_price > $product->price ? '' : 'hidden' }} text-xs text-slate-400 line-through">৳ {{ number_format($product->original_price, 2) }}</span>
                            <span id="previewUnit" class="text-xs text-slate-400 font-semibold">/ {{ $product->unit }}</span>
                        </div>
                    </div>

                </div>

            </div>

        </div>

    </div>

    <!-- Quick Add Category Modal (With Visual Emoji Picker) -->
    <div id="quick-add-category-modal" class="hidden fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
        <div class="bg-white rounded-3xl p-6 sm:p-7 max-w-md w-full shadow-2xl border border-slate-200">
            <div class="flex items-center justify-between mb-4">
                <div class="flex items-center gap-2.5">
                    <span class="w-9 h-9 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center font-bold text-base">📦</span>
                    <div>
                        <h3 class="text-base font-extrabold text-slate-900">Add New Category</h3>
                        <p class="text-[11px] text-slate-400">Register a new catalog department</p>
                    </div>
                </div>
                <button type="button" onclick="document.getElementById('quick-add-category-modal').classList.add('hidden')" class="w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-500 flex items-center justify-center font-bold text-sm transition cursor-pointer">&times;</button>
            </div>

            <form action="{{ route('seller.categories.store') }}" method="POST">
                @csrf
                <div class="space-y-4 text-xs font-bold text-slate-700">
                    <div>
                        <label class="block mb-1">Category Name <span class="text-rose-500">*</span></label>
                        <input type="text" name="name" required placeholder="e.g. Drones &amp; Action Cameras" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm font-medium outline-none focus:ring-2 focus:ring-indigo-500">
                    </div>

                    <div>
                        <label class="block mb-1">Category Icon / Emoji</label>
                        <div class="flex items-center gap-2 mb-2">
                            <span id="categoryEmojiPreview" class="w-10 h-10 rounded-xl bg-slate-100 border border-slate-200 flex items-center justify-center text-xl shrink-0">📦</span>
                            <input type="text" name="icon" id="categoryIconInput" value="📦" placeholder="e.g. 📱 or 🔌" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm font-medium outline-none focus:ring-2 focus:ring-indigo-500">
                        </div>
                        <!-- Emoji Quick Picker Grid -->
                        <div class="p-2 bg-slate-50 rounded-xl border border-slate-200/80">
                            <p class="text-[10px] text-slate-400 font-bold mb-1">Choose from popular icons:</p>
                            <div class="grid grid-cols-8 gap-1 text-base text-center">
                                <button type="button" onclick="selectCategoryEmoji('📱')" class="p-1 hover:bg-white rounded hover:shadow-xs transition cursor-pointer">📱</button>
                                <button type="button" onclick="selectCategoryEmoji('💻')" class="p-1 hover:bg-white rounded hover:shadow-xs transition cursor-pointer">💻</button>
                                <button type="button" onclick="selectCategoryEmoji('🎧')" class="p-1 hover:bg-white rounded hover:shadow-xs transition cursor-pointer">🎧</button>
                                <button type="button" onclick="selectCategoryEmoji('🔌')" class="p-1 hover:bg-white rounded hover:shadow-xs transition cursor-pointer">🔌</button>
                                <button type="button" onclick="selectCategoryEmoji('👕')" class="p-1 hover:bg-white rounded hover:shadow-xs transition cursor-pointer">👕</button>
                                <button type="button" onclick="selectCategoryEmoji('👟')" class="p-1 hover:bg-white rounded hover:shadow-xs transition cursor-pointer">👟</button>
                                <button type="button" onclick="selectCategoryEmoji('🤖')" class="p-1 hover:bg-white rounded hover:shadow-xs transition cursor-pointer">🤖</button>
                                <button type="button" onclick="selectCategoryEmoji('🎮')" class="p-1 hover:bg-white rounded hover:shadow-xs transition cursor-pointer">🎮</button>
                                <button type="button" onclick="selectCategoryEmoji('⌚')" class="p-1 hover:bg-white rounded hover:shadow-xs transition cursor-pointer">⌚</button>
                                <button type="button" onclick="selectCategoryEmoji('📸')" class="p-1 hover:bg-white rounded hover:shadow-xs transition cursor-pointer">📸</button>
                                <button type="button" onclick="selectCategoryEmoji('🏠')" class="p-1 hover:bg-white rounded hover:shadow-xs transition cursor-pointer">🏠</button>
                                <button type="button" onclick="selectCategoryEmoji('⚡')" class="p-1 hover:bg-white rounded hover:shadow-xs transition cursor-pointer">⚡</button>
                                <button type="button" onclick="selectCategoryEmoji('🎒')" class="p-1 hover:bg-white rounded hover:shadow-xs transition cursor-pointer">🎒</button>
                                <button type="button" onclick="selectCategoryEmoji('🚗')" class="p-1 hover:bg-white rounded hover:shadow-xs transition cursor-pointer">🚗</button>
                                <button type="button" onclick="selectCategoryEmoji('🛠️')" class="p-1 hover:bg-white rounded hover:shadow-xs transition cursor-pointer">🛠️</button>
                                <button type="button" onclick="selectCategoryEmoji('📦')" class="p-1 hover:bg-white rounded hover:shadow-xs transition cursor-pointer">📦</button>
                            </div>
                        </div>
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
        const galleryUrlsInput = document.getElementById('gallery_urls');
        const descInput = document.getElementById('short_description');
        const featInput = document.getElementById('is_featured');
        const fileInput = document.getElementById('imageFilesInput');
        const dropzone = document.getElementById('dropzone');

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
        const previewGalleryNav = document.getElementById('previewGalleryNav');
        const previewGalleryCount = document.getElementById('previewGalleryCount');
        const previewThumbnailStrip = document.getElementById('previewThumbnailStrip');
        
        const filePreviewContainer = document.getElementById('filePreviewContainer');
        const filePreviewGrid = document.getElementById('filePreviewGrid');
        const selectedFileCount = document.getElementById('selectedFileCount');

        let previewImagesList = [];
        let currentSlideIndex = 0;
        let slideTimer = null;

        // Selected colors & variants state arrays
        let selectedColors = [];
        let selectedVariants = [];

        // Drag & drop highlight
        if (dropzone) {
            ['dragenter', 'dragover'].forEach(eventName => {
                dropzone.addEventListener(eventName, (e) => {
                    e.preventDefault();
                    e.stopPropagation();
                    dropzone.classList.add('border-indigo-600', 'bg-indigo-50/60');
                }, false);
            });

            ['dragleave', 'drop'].forEach(eventName => {
                dropzone.addEventListener(eventName, (e) => {
                    e.preventDefault();
                    e.stopPropagation();
                    dropzone.classList.remove('border-indigo-600', 'bg-indigo-50/60');
                }, false);
            });

            dropzone.addEventListener('drop', (e) => {
                const dt = e.dataTransfer;
                if (dt && dt.files && dt.files.length) {
                    fileInput.files = dt.files;
                    handleFilesSelected(dt.files);
                }
            });
        }

        if (fileInput) {
            fileInput.addEventListener('change', function() {
                handleFilesSelected(this.files);
            });
        }

        function handleFilesSelected(files) {
            if (!files || files.length === 0) {
                filePreviewContainer.classList.add('hidden');
                refreshPreviewImages();
                return;
            }

            filePreviewContainer.classList.remove('hidden');
            selectedFileCount.textContent = files.length;
            filePreviewGrid.innerHTML = '';

            Array.from(files).forEach((file, index) => {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const card = document.createElement('div');
                    card.className = 'relative aspect-square rounded-xl bg-slate-100 overflow-hidden border border-slate-200 shadow-xs';
                    card.innerHTML = `
                        <img src="${e.target.result}" class="w-full h-full object-cover">
                        <span class="absolute top-1 left-1 px-1.5 py-0.5 rounded-md text-[9px] font-black ${index === 0 ? 'bg-indigo-600 text-white' : 'bg-slate-800/80 text-white'}">
                            ${index === 0 ? 'New Primary' : '#' + (index + 1)}
                        </span>
                    `;
                    filePreviewGrid.appendChild(card);
                    refreshPreviewImages();
                };
                reader.readAsDataURL(file);
            });
        }

        window.clearSelectedFiles = function() {
            if (fileInput) fileInput.value = '';
            filePreviewContainer.classList.add('hidden');
            filePreviewGrid.innerHTML = '';
            selectedFileCount.textContent = '0';
            refreshPreviewImages();
        };

        function refreshPreviewImages() {
            previewImagesList = [];

            // 1. Uploaded files
            if (fileInput && fileInput.files && fileInput.files.length > 0) {
                const loadedImgs = filePreviewGrid.querySelectorAll('img');
                loadedImgs.forEach(img => {
                    if (img.src) previewImagesList.push(img.src);
                });
            }

            // 2. Direct URL input
            if (imgInput && imgInput.value.trim()) {
                const urls = imgInput.value.split(/[\r\n,]+/).map(u => u.trim()).filter(Boolean);
                urls.forEach(u => previewImagesList.push(u));
            }

            // 3. Gallery URLs input
            if (galleryUrlsInput && galleryUrlsInput.value.trim()) {
                const urls = galleryUrlsInput.value.split(/[\r\n,]+/).map(u => u.trim()).filter(Boolean);
                urls.forEach(u => previewImagesList.push(u));
            }

            // 4. Fallback to existing product images
            @if(!empty($product->all_images))
                if (previewImagesList.length === 0) {
                    @json($product->all_images).forEach(img => previewImagesList.push(img));
                }
            @endif

            // Fallback placeholder
            if (previewImagesList.length === 0) {
                previewImagesList = ['{{ $product->image_url }}'];
            }

            // Render thumbnails strip in preview card if > 1 image
            if (previewImagesList.length > 1) {
                previewThumbnailStrip.classList.remove('hidden');
                previewGalleryNav.classList.remove('hidden');
                previewThumbnailStrip.innerHTML = '';
                previewImagesList.forEach((src, idx) => {
                    const thumb = document.createElement('button');
                    thumb.type = 'button';
                    thumb.className = `w-10 h-10 rounded-lg overflow-hidden border-2 transition shrink-0 cursor-pointer ${idx === currentSlideIndex ? 'border-indigo-600 shadow-xs' : 'border-slate-200 opacity-60 hover:opacity-100'}`;
                    thumb.innerHTML = `<img src="${src}" class="w-full h-full object-cover">`;
                    thumb.onclick = () => {
                        goToSlide(idx);
                        resetAutoSlide();
                    };
                    previewThumbnailStrip.appendChild(thumb);
                });
            } else {
                previewThumbnailStrip.classList.add('hidden');
                previewGalleryNav.classList.add('hidden');
            }

            if (currentSlideIndex >= previewImagesList.length) {
                currentSlideIndex = 0;
            }
            goToSlide(currentSlideIndex);
        }

        function goToSlide(index) {
            currentSlideIndex = index;
            if (previewImagesList[index]) {
                previewImg.src = previewImagesList[index];
                if (previewGalleryCount) {
                    previewGalleryCount.textContent = `${index + 1} of ${previewImagesList.length}`;
                }
            }
            const thumbs = previewThumbnailStrip.querySelectorAll('button');
            thumbs.forEach((t, i) => {
                if (i === index) {
                    t.className = 'w-10 h-10 rounded-lg overflow-hidden border-2 transition shrink-0 cursor-pointer border-indigo-600 shadow-xs scale-105';
                } else {
                    t.className = 'w-10 h-10 rounded-lg overflow-hidden border-2 transition shrink-0 cursor-pointer border-slate-200 opacity-60 hover:opacity-100';
                }
            });
        }

        function startAutoSlide() {
            if (slideTimer) clearInterval(slideTimer);
            slideTimer = setInterval(() => {
                if (previewImagesList.length > 1) {
                    currentSlideIndex = (currentSlideIndex + 1) % previewImagesList.length;
                    goToSlide(currentSlideIndex);
                }
            }, 3000);
        }

        function resetAutoSlide() {
            startAutoSlide();
        }

        function updateFormPreview() {
            previewTitle.textContent = nameInput.value.trim() || 'Your Product Title';
            previewCat.textContent = catInput.value.trim() || 'Choose Category';
            previewSku.textContent = skuInput.value.trim() ? 'SKU: ' + skuInput.value.trim().toUpperCase() : 'SKU: AUTO';
            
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
                previewStockBadge.className = 'px-2.5 py-1 rounded-xl bg-emerald-500 text-white text-[10px] font-bold shadow-xs';
                previewStockBadge.textContent = '● In Stock (' + stock + ')';
            } else {
                previewStockBadge.className = 'px-2.5 py-1 rounded-xl bg-slate-900 text-rose-300 text-[10px] font-bold shadow-xs';
                previewStockBadge.textContent = 'Out of Stock';
            }

            previewUnit.textContent = '/ ' + unitInput.value;
            previewDesc.textContent = descInput.value.trim() || 'Your short description and highlights will appear here.';

            if (featInput.checked) {
                previewFeatured.classList.remove('hidden');
            } else {
                previewFeatured.classList.add('hidden');
            }
        }

        [nameInput, catInput, skuInput, priceInput, origPriceInput, stockInput, unitInput, descInput, featInput].forEach(el => {
            if (el) el.addEventListener('input', updateFormPreview);
            if (el) el.addEventListener('change', updateFormPreview);
        });

        [imgInput, galleryUrlsInput].forEach(el => {
            if (el) el.addEventListener('input', () => {
                refreshPreviewImages();
            });
        });

        // ========================================================
        // PART A: COLOR STUDIO (Custom Colors & Palette Selection)
        // ========================================================
        const activeColorsContainer = document.getElementById('activeColorsContainer');
        const emptyColorsText = document.getElementById('emptyColorsText');
        const colorCountBadge = document.getElementById('colorCountBadge');
        const customColorInput = document.getElementById('customColorInput');

        window.addColorChip = function(colorName) {
            colorName = colorName.trim();
            if (!colorName || selectedColors.includes(colorName)) return;
            selectedColors.push(colorName);
            renderSelectedColors();
            syncColorsAndVariantsToSizesInput();
        };

        window.addCustomColorFromInput = function() {
            if (!customColorInput) return;
            const val = customColorInput.value.trim();
            if (val) {
                addColorChip(val);
                customColorInput.value = '';
            }
        };

        window.removeColorChip = function(colorName) {
            selectedColors = selectedColors.filter(c => c !== colorName);
            renderSelectedColors();
            syncColorsAndVariantsToSizesInput();
        };

        function renderSelectedColors() {
            activeColorsContainer.innerHTML = '';
            if (selectedColors.length === 0) {
                activeColorsContainer.appendChild(emptyColorsText);
                colorCountBadge.textContent = '0 added';
                return;
            }

            colorCountBadge.textContent = selectedColors.length + ' added';
            selectedColors.forEach(color => {
                const chip = document.createElement('span');
                chip.className = 'inline-flex items-center gap-1.5 px-3 py-1 rounded-xl bg-white border border-slate-300 text-slate-800 text-xs font-bold shadow-xs';
                chip.innerHTML = `
                    <span>⚫</span>
                    <span>${escapeHtml(color)}</span>
                    <button type="button" onclick="removeColorChip('${escapeJs(color)}')" class="text-slate-400 hover:text-rose-600 transition font-black ml-0.5 cursor-pointer">&times;</button>
                `;
                activeColorsContainer.appendChild(chip);
            });
        }

        // ========================================================
        // PART B: VARIANT STUDIO (Custom Options & Sizes Selection)
        // ========================================================
        const activeVariantsContainer = document.getElementById('activeVariantsContainer');
        const emptyVariantsText = document.getElementById('emptyVariantsText');
        const variantCountBadge = document.getElementById('variantCountBadge');
        const customVariantInput = document.getElementById('customVariantInput');

        window.addVariantChip = function(variantName) {
            variantName = variantName.trim();
            if (!variantName || selectedVariants.includes(variantName)) return;
            selectedVariants.push(variantName);
            renderSelectedVariants();
            syncColorsAndVariantsToSizesInput();
        };

        window.addCustomVariantFromInput = function() {
            if (!customVariantInput) return;
            const val = customVariantInput.value.trim();
            if (val) {
                addVariantChip(val);
                customVariantInput.value = '';
            }
        };

        window.removeVariantChip = function(variantName) {
            selectedVariants = selectedVariants.filter(v => v !== variantName);
            renderSelectedVariants();
            syncColorsAndVariantsToSizesInput();
        };

        function renderSelectedVariants() {
            activeVariantsContainer.innerHTML = '';
            if (selectedVariants.length === 0) {
                activeVariantsContainer.appendChild(emptyVariantsText);
                variantCountBadge.textContent = '0 added';
                return;
            }

            variantCountBadge.textContent = selectedVariants.length + ' added';
            selectedVariants.forEach(variant => {
                const chip = document.createElement('span');
                chip.className = 'inline-flex items-center gap-1.5 px-3 py-1 rounded-xl bg-indigo-50 border border-indigo-200 text-indigo-900 text-xs font-bold shadow-xs';
                chip.innerHTML = `
                    <span>${escapeHtml(variant)}</span>
                    <button type="button" onclick="removeVariantChip('${escapeJs(variant)}')" class="text-indigo-400 hover:text-rose-600 transition font-black ml-0.5 cursor-pointer">&times;</button>
                `;
                activeVariantsContainer.appendChild(chip);
            });
        }

        // ========================================================
        // PART C: SYNC & COMBINE TO #sizes
        // ========================================================
        const sizesInput = document.getElementById('sizes');

        function syncColorsAndVariantsToSizesInput() {
            if (!sizesInput) return;
            if (selectedVariants.length > 0 && selectedColors.length === 0) {
                sizesInput.value = selectedVariants.join(', ');
            } else if (selectedColors.length > 0 && selectedVariants.length === 0) {
                sizesInput.value = selectedColors.join(', ');
            } else if (selectedVariants.length > 0 && selectedColors.length > 0) {
                combineColorsAndVariants();
            }
        }

        window.combineColorsAndVariants = function() {
            if (!sizesInput) return;
            if (selectedVariants.length === 0 && selectedColors.length === 0) return;

            if (selectedVariants.length === 0) {
                sizesInput.value = selectedColors.join(', ');
                return;
            }
            if (selectedColors.length === 0) {
                sizesInput.value = selectedVariants.join(', ');
                return;
            }

            const combinations = [];
            selectedVariants.forEach(v => {
                selectedColors.forEach(c => {
                    combinations.push(`${v} ${c}`);
                });
            });
            sizesInput.value = combinations.join(', ');
        };

        // Populate initial variant chips from existing sizes
        if (sizesInput && sizesInput.value.trim()) {
            const rawParts = sizesInput.value.split(',').map(s => s.trim()).filter(Boolean);
            rawParts.forEach(p => {
                if (!selectedVariants.includes(p)) selectedVariants.push(p);
            });
            renderSelectedVariants();
        }

        // ========================================================
        // PART D: TECHNICAL SPECIFICATIONS BUILDER
        // ========================================================
        const specTableContainer = document.getElementById('specTableContainer');
        const specTextarea = document.getElementById('specifications');

        const specBlueprints = {
            wire: [
                { key: 'Length', value: '2 Meters (6.6 ft)' },
                { key: 'Wire Gauge (Thickness)', value: '16 AWG Heavy-Duty' },
                { key: 'Connector Terminals', value: 'USB Type-C to USB Type-C' },
                { key: 'Max Power Delivery', value: '100W Fast Charging (20V/5A)' },
                { key: 'Conductor Material', value: '99.99% Oxygen-Free Copper (OFC)' },
                { key: 'Jacket Material', value: 'Double-Braided Ballistic Nylon' },
                { key: 'Warranty', value: '1 Year Official Replacement' }
            ],
            clothing: [
                { key: 'Fabric Composition', value: '100% Combed Heavyweight Cotton' },
                { key: 'Fabric Weight', value: '240 GSM Premium Streetwear' },
                { key: 'Fit Style', value: 'Relaxed Oversized Fit' },
                { key: 'Neckline', value: '1-inch Ribbed Spandex Crewneck' },
                { key: 'Care Instructions', value: 'Machine wash cold inside-out' }
            ],
            phone: [
                { key: 'Processor / SoC', value: 'Snapdragon 8 Gen 3 (4nm)' },
                { key: 'Display Screen', value: '6.8-inch Dynamic AMOLED 2X 120Hz LTPO' },
                { key: 'Rear Camera System', value: '200MP Main (OIS) + 50MP + 12MP Ultra-wide' },
                { key: 'Battery & Charging', value: '5,000 mAh with 45W Fast Charging' },
                { key: 'Water Resistance', value: 'IP68 Certified (1.5m submerged 30 mins)' }
            ],
            laptop: [
                { key: 'Processor (CPU)', value: 'Intel Core i7-14700HX (20 Cores)' },
                { key: 'Dedicated Graphics (GPU)', value: 'NVIDIA GeForce RTX 4070 8GB GDDR6' },
                { key: 'Display Screen', value: '16.0-inch QHD+ 240Hz 100% DCI-P3' },
                { key: 'Battery Pack', value: '90Wh High-Capacity' }
            ],
            footwear: [
                { key: 'Upper Material', value: 'Engineered Breathable Tech Mesh' },
                { key: 'Midsole Technology', value: 'Nitrogen-Infused Superfoam + Carbon Plate' },
                { key: 'Outsole', value: 'Continental™ High-Abrasion Wet Traction Rubber' },
                { key: 'Heel-to-Toe Drop', value: '8mm Performance Offset' }
            ],
            audio: [
                { key: 'Form Factor', value: 'Over-Ear Wireless Studio Headphones' },
                { key: 'Active Noise Cancellation', value: 'Hybrid ANC (-42dB)' },
                { key: 'Battery Playtime', value: '45 Hours (ANC On) / 60 Hours (ANC Off)' },
                { key: 'Bluetooth Codecs', value: 'LDAC, AAC, SBC (Bluetooth 5.3)' }
            ]
        };

        window.loadSpecBlueprint = function(type) {
            if (type === 'clear') {
                specTableContainer.innerHTML = '';
                syncSpecsToTextarea();
                return;
            }
            const blueprint = specBlueprints[type];
            if (!blueprint) return;

            specTableContainer.innerHTML = '';
            blueprint.forEach(item => {
                addSpecRow(item.key, item.value, false);
            });
            syncSpecsToTextarea();
        };

        window.addSpecRow = function(key = '', value = '', shouldSync = true) {
            const row = document.createElement('div');
            row.className = 'flex items-center gap-2 spec-row bg-slate-50/80 p-1.5 rounded-xl border border-slate-200/70 hover:border-indigo-300 transition';
            row.innerHTML = `
                <div class="w-2/5">
                    <input type="text" value="${escapeHtml(key)}" placeholder="Attribute (e.g. Wire Gauge)" class="spec-key-input w-full px-3 py-1.5 rounded-lg bg-white border border-slate-200 text-xs font-bold text-slate-700 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                </div>
                <div class="w-3/5 flex items-center gap-1.5">
                    <input type="text" value="${escapeHtml(value)}" placeholder="Value (e.g. 16 AWG)" class="spec-val-input w-full px-3 py-1.5 rounded-lg bg-white border border-slate-200 text-xs font-medium text-slate-800 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                    <button type="button" onclick="removeSpecRow(this)" class="p-1.5 rounded-lg text-slate-400 hover:text-rose-600 hover:bg-rose-50 transition cursor-pointer" title="Remove row">
                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
            `;

            row.querySelectorAll('input').forEach(input => {
                input.addEventListener('input', syncSpecsToTextarea);
            });

            specTableContainer.appendChild(row);

            if (shouldSync) {
                syncSpecsToTextarea();
            }
        };

        window.removeSpecRow = function(btn) {
            const row = btn.closest('.spec-row');
            if (row) {
                row.remove();
                syncSpecsToTextarea();
            }
        };

        window.syncSpecsToTextarea = function() {
            if (!specTextarea) return;
            const rows = specTableContainer.querySelectorAll('.spec-row');
            const lines = [];
            rows.forEach(r => {
                const k = r.querySelector('.spec-key-input').value.trim();
                const v = r.querySelector('.spec-val-input').value.trim();
                if (k && v) {
                    lines.push(`${k}: ${v}`);
                }
            });
            specTextarea.value = lines.join('\n');
        };

        window.parseSpecsFromTextarea = function() {
            if (!specTextarea) return;
            const text = specTextarea.value.trim();
            specTableContainer.innerHTML = '';
            if (text) {
                const lines = text.split('\n');
                lines.forEach(line => {
                    const colonIndex = line.indexOf(':');
                    if (colonIndex !== -1) {
                        const k = line.substring(0, colonIndex).trim();
                        const v = line.substring(colonIndex + 1).trim();
                        addSpecRow(k, v, false);
                    }
                });
            }
        };

        window.selectCategoryEmoji = function(emoji) {
            const iconInput = document.getElementById('categoryIconInput');
            const iconPreview = document.getElementById('categoryEmojiPreview');
            if (iconInput) iconInput.value = emoji;
            if (iconPreview) iconPreview.textContent = emoji;
        };

        function escapeHtml(text) {
            if (!text) return '';
            return text
                .replace(/&/g, "&amp;")
                .replace(/</g, "&lt;")
                .replace(/>/g, "&gt;")
                .replace(/"/g, "&quot;")
                .replace(/'/g, "&#039;");
        }

        function escapeJs(text) {
            if (!text) return '';
            return text.replace(/'/g, "\\'").replace(/"/g, '\\"');
        }

        // Initialize from existing data
        parseSpecsFromTextarea();
        updateFormPreview();
        refreshPreviewImages();
        startAutoSlide();
    });
</script>
@endpush
