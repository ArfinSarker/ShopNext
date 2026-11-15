@extends('layouts.app')

@section('title', 'Add New Product Listing - ShopNext Merchant Center')

@section('content')
<div class="w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-8">

    <!-- Unified Seller Navigation Hub -->
    @if(auth()->check() && (auth()->user()->isSeller() || auth()->user()->isAdmin()))
        @include('partials.seller-nav')
    @endif

    <!-- Header Section -->
    <div class="mb-8 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <nav class="flex items-center gap-2 text-xs font-semibold text-slate-500 mb-2">
                <a href="{{ route('home') }}" class="hover:text-indigo-600">Home</a>
                <span>&bull;</span>
                <a href="{{ route('seller.dashboard') }}" class="hover:text-indigo-600">Merchant Center</a>
                <span>&bull;</span>
                <a href="{{ route('products.index', ['scope' => 'my']) }}" class="hover:text-indigo-600">Products &amp; Inventory</a>
                <span>&bull;</span>
                <span class="text-slate-800 font-bold">Add Product</span>
            </nav>
            <h1 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight font-display">
                Add New Product Listing
            </h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1 max-w-2xl">
                Configure your retail product listing with pricing, multiple high-res gallery images, real-time inventory, and fully customizable colors, sizes, and technical attributes.
            </p>
        </div>

        <a href="{{ route('products.index', ['scope' => 'my']) }}" class="px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs sm:text-sm transition flex items-center gap-1.5 self-start shadow-2xs">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
            </svg>
            <span>Back to Inventory</span>
        </a>
    </div>

    <!-- Main Form & Live Preview Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        
        <!-- Form Column (7 cols) -->
        <div class="lg:col-span-7 bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/90 shadow-2xs">
            <form action="{{ route('seller.products.store') }}" method="POST" id="productForm" enctype="multipart/form-data">
                @csrf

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
                            value="{{ old('name') }}" 
                            placeholder="e.g. Sony WH-1000XM5 Wireless Noise-Canceling Headphones"
                            required
                            class="w-full px-4 py-3 rounded-2xl bg-slate-50 border @error('name') border-rose-500 bg-rose-50/50 @else border-slate-200 @enderror focus:bg-white focus:border-indigo-600 focus:outline-none focus:ring-2 focus:ring-indigo-600/20 text-sm font-semibold transition"
                        >
                        @error('name')
                            <p class="text-xs text-rose-600 mt-1 font-semibold">{{ $message }}</p>
                        @enderror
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
                            <div class="relative">
                                <select 
                                    name="category" 
                                    id="category" 
                                    required
                                    class="w-full px-4 py-3 rounded-2xl bg-slate-50 border @error('category') border-rose-500 @else border-slate-200 @enderror focus:bg-white focus:border-indigo-600 focus:outline-none focus:ring-2 focus:ring-indigo-600/20 text-sm font-bold text-slate-800 transition cursor-pointer appearance-none"
                                >
                                    <option value="" disabled {{ old('category') ? '' : 'selected' }}>-- Choose Product Category --</option>
                                    @foreach($categories as $cat)
                                        @php 
                                            $cName = is_object($cat) ? $cat->name : $cat;
                                            $cIcon = is_object($cat) && !empty($cat->icon) ? $cat->icon : '📦';
                                        @endphp
                                        <option value="{{ $cName }}" {{ old('category') === $cName ? 'selected' : '' }}>
                                            {{ $cIcon }} {{ $cName }}
                                        </option>
                                    @endforeach
                                </select>
                                <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-slate-400">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                                </div>
                            </div>
                            <p class="text-[11px] text-slate-400 mt-1">Select from existing departments or click "+ New Category".</p>
                            @error('category')
                                <p class="text-xs text-rose-600 mt-1 font-semibold">{{ $message }}</p>
                            @enderror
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
                                value="{{ old('sku') }}" 
                                placeholder="e.g. SN-SNY-002 (Optional)"
                                class="w-full px-4 py-3 rounded-2xl bg-slate-50 border @error('sku') border-rose-500 @else border-slate-200 @enderror focus:bg-white focus:border-indigo-600 focus:outline-none focus:ring-2 focus:ring-indigo-600/20 text-sm font-semibold transition uppercase font-mono"
                            >
                            <p class="text-[11px] text-slate-400 mt-1">Leave blank to auto-generate a unique inventory code.</p>
                            @error('sku')
                                <p class="text-xs text-rose-600 mt-1 font-semibold">{{ $message }}</p>
                            @enderror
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
                            Pricing, Cost &amp; Warehouse Inventory
                        </h2>
                    </div>
                    <p class="text-xs text-slate-500 mb-5 ml-10">Set retail price, promotional discounts, and physical stock count</p>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-4">
                        <!-- Selling Price -->
                        <div>
                            <label for="price" class="block text-xs font-bold text-slate-700 mb-1.5">
                                Selling Price (৳) <span class="text-rose-500">*</span>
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
                                Original Price (৳)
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
                            <p class="text-[10px] text-slate-400 mt-1">Shows discount % badge</p>
                        </div>

                        <!-- Product Cost Price -->
                        <div>
                            <label for="cost_price" class="block text-xs font-bold text-slate-700 mb-1.5">
                                Purchase Cost (৳)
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
                                    placeholder="1800.00"
                                    class="w-full pl-8 pr-4 py-3 rounded-2xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-indigo-600 focus:outline-none focus:ring-2 focus:ring-indigo-600/20 text-sm font-bold text-slate-700 transition"
                                >
                            </div>
                            <p class="text-[10px] text-slate-400 mt-1">For profit calculations</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <!-- Stock Count -->
                        <div>
                            <label for="stock" class="block text-xs font-bold text-slate-700 mb-1.5">
                                Available Warehouse Stock <span class="text-rose-500">*</span>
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
                                <option value="box" {{ old('unit') == 'box' ? 'selected' : '' }}>Box / Pack</option>
                                <option value="pair" {{ old('unit') == 'pair' ? 'selected' : '' }}>Pair</option>
                                <option value="kg" {{ old('unit') == 'kg' ? 'selected' : '' }}>Kilogram (kg)</option>
                                <option value="jar" {{ old('unit') == 'jar' ? 'selected' : '' }}>Jar / Bottle</option>
                                <option value="set" {{ old('unit') == 'set' ? 'selected' : '' }}>Set</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Section 3: Product Images & Media (File Upload + URL Support) -->
                <div class="border-b border-slate-100 pb-7 mb-7">
                    <div class="flex items-center justify-between mb-1">
                        <div class="flex items-center gap-2.5">
                            <div class="w-8 h-8 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                            </div>
                            <h2 class="text-base font-black text-slate-900 font-display">
                                Product Images &amp; Gallery
                            </h2>
                        </div>
                        <span class="text-[11px] font-bold text-purple-700 bg-purple-50 px-2.5 py-0.5 rounded-full border border-purple-200">
                            Single or Multiple Images
                        </span>
                    </div>
                    <p class="text-xs text-slate-500 mb-5 ml-10">
                        Upload direct images from your device OR enter image URLs. Multiple images will automatically form an interactive slideshow gallery with zoom capability!
                    </p>

                    <!-- Direct File Upload Dropzone -->
                    <div class="mb-5">
                        <label class="block text-xs font-bold text-slate-700 mb-2">
                            Upload Images from Device (Multiple Allowed)
                        </label>
                        <div 
                            id="dropzone"
                            onclick="document.getElementById('imageFilesInput').click()"
                            class="relative border-2 border-dashed border-slate-300 hover:border-indigo-500 rounded-3xl p-6 sm:p-8 text-center cursor-pointer transition-all duration-200 bg-slate-50/70 hover:bg-indigo-50/40 group"
                        >
                            <input 
                                type="file" 
                                name="image_files[]" 
                                id="imageFilesInput" 
                                multiple 
                                accept="image/jpeg,image/png,image/jpg,image/webp,image/gif" 
                                class="hidden"
                            >
                            <div class="w-14 h-14 mx-auto rounded-2xl bg-indigo-100 text-indigo-600 flex items-center justify-center mb-3 group-hover:scale-110 transition-transform shadow-xs">
                                <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 16.5V9.75m0 0l3 3m-3-3l-3 3M6.75 19.5a4.5 4.5 0 01-1.41-8.775 5.25 5.25 0 0110.233-2.33 3 3 0 013.758 3.848A3.752 3.752 0 0118 19.5H6.75z" />
                                </svg>
                            </div>
                            <h3 class="text-sm font-bold text-slate-800">
                                Click to browse or drag &amp; drop product images
                            </h3>
                            <p class="text-xs text-slate-400 mt-1">
                                PNG, JPG, WebP, GIF &bull; Upload 1 or multiple images &bull; Max 10MB per file
                            </p>
                        </div>

                        <!-- Selected File Previews Grid -->
                        <div id="filePreviewContainer" class="hidden mt-4">
                            <div class="flex items-center justify-between mb-2">
                                <span class="text-xs font-bold text-slate-700">Selected Uploads (<span id="selectedFileCount">0</span> images)</span>
                                <button type="button" onclick="clearSelectedFiles()" class="text-[11px] font-bold text-rose-600 hover:text-rose-800 transition cursor-pointer">
                                    Clear all files
                                </button>
                            </div>
                            <div id="filePreviewGrid" class="grid grid-cols-3 sm:grid-cols-4 md:grid-cols-5 gap-3"></div>
                        </div>
                        @error('image_files.*')
                            <p class="text-xs text-rose-600 mt-1 font-semibold">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Alternate: Image URLs (Collapsible or Direct) -->
                    <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/90">
                        <div class="flex items-center justify-between mb-2">
                            <label for="image_url" class="text-xs font-bold text-slate-700 flex items-center gap-1.5">
                                <svg class="w-4 h-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.19 8.688a4.5 4.5 0 011.242 7.244l-4.5 4.5a4.5 4.5 0 01-6.364-6.364l1.757-1.757m13.35-.622l1.757-1.757a4.5 4.5 0 00-6.364-6.364l-4.5 4.5a4.5 4.5 0 001.242 7.244" />
                                </svg>
                                <span>Or Enter Direct Image URLs (Optional)</span>
                            </label>
                            <span class="text-[10px] text-slate-400 font-medium">Local / CDN URL</span>
                        </div>
                        <input 
                            type="text" 
                            name="image_url" 
                            id="image_url" 
                            value="{{ old('image_url') }}" 
                            placeholder="e.g. /storage/products/my-item.jpg or https://..."
                            class="w-full px-4 py-2.5 rounded-xl bg-white border @error('image_url') border-rose-500 @else border-slate-200 @enderror focus:border-indigo-600 focus:outline-none focus:ring-2 focus:ring-indigo-600/20 text-xs font-mono transition"
                        >
                        <div class="mt-2.5">
                            <label for="gallery_urls" class="text-[11px] font-bold text-slate-600 block mb-1">
                                Additional Gallery URLs (One per line or comma-separated)
                            </label>
                            <textarea 
                                name="gallery_urls" 
                                id="gallery_urls" 
                                rows="2" 
                                placeholder="/storage/products/view-angle2.jpg&#10;/storage/products/view-angle3.jpg"
                                class="w-full px-4 py-2 rounded-xl bg-white border border-slate-200 focus:border-indigo-600 focus:outline-none focus:ring-2 focus:ring-indigo-600/20 text-xs font-mono transition"
                            >{{ old('gallery_urls') }}</textarea>
                        </div>
                    </div>
                </div>

                <!-- Section 4: Variations, Colors & Technical Specifications (Fully Customizable Studio) -->
                <div class="border-b border-slate-100 pb-7 mb-7">
                    <div class="flex items-center justify-between mb-1">
                        <div class="flex items-center gap-2.5">
                            <div class="w-8 h-8 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01"/>
                                </svg>
                            </div>
                            <h2 class="text-base font-black text-slate-900 font-display">
                                Product Colors, Variations &amp; Specifications
                            </h2>
                        </div>
                        <span class="text-[11px] font-bold text-slate-600 bg-slate-100 px-2.5 py-0.5 rounded-full border border-slate-200">
                            Customizable Studio
                        </span>
                    </div>
                    <p class="text-xs text-slate-500 mb-5 ml-10">
                        Choose or create any custom colors, sizes, and technical attributes for your product. Nothing is forced or locked.
                    </p>

                    <!-- PART A: Color Studio (Pick or Create Any Color) -->
                    <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/90 mb-5">
                        <div class="flex items-center justify-between mb-2">
                            <label class="text-xs font-extrabold text-slate-800 flex items-center gap-1.5">
                                <span>🎨</span> Product Colors (Select or Create Custom Colors)
                            </label>
                            <button type="button" onclick="clearSelectedColors()" class="text-[11px] font-bold text-rose-500 hover:text-rose-700 transition cursor-pointer">
                                Clear Colors
                            </button>
                        </div>

                        <!-- Popular Swatches Palette -->
                        <div class="mb-3">
                            <p class="text-[10px] text-slate-400 font-bold uppercase tracking-wider mb-1.5">Quick Palette (Click to add):</p>
                            <div class="flex flex-wrap gap-1.5 text-xs">
                                <button type="button" onclick="addColorChip('Black')" class="px-2.5 py-1 rounded-xl bg-white border border-slate-200 hover:border-indigo-500 text-slate-700 font-bold flex items-center gap-1 cursor-pointer"><span>⚫</span> Black</button>
                                <button type="button" onclick="addColorChip('White')" class="px-2.5 py-1 rounded-xl bg-white border border-slate-200 hover:border-indigo-500 text-slate-700 font-bold flex items-center gap-1 cursor-pointer"><span>⚪</span> White</button>
                                <button type="button" onclick="addColorChip('Gray')" class="px-2.5 py-1 rounded-xl bg-white border border-slate-200 hover:border-indigo-500 text-slate-700 font-bold flex items-center gap-1 cursor-pointer"><span>🔘</span> Gray</button>
                                <button type="button" onclick="addColorChip('Navy Blue')" class="px-2.5 py-1 rounded-xl bg-white border border-slate-200 hover:border-indigo-500 text-slate-700 font-bold flex items-center gap-1 cursor-pointer"><span>🔵</span> Navy</button>
                                <button type="button" onclick="addColorChip('Crimson Red')" class="px-2.5 py-1 rounded-xl bg-white border border-slate-200 hover:border-indigo-500 text-slate-700 font-bold flex items-center gap-1 cursor-pointer"><span>🔴</span> Red</button>
                                <button type="button" onclick="addColorChip('Olive Green')" class="px-2.5 py-1 rounded-xl bg-white border border-slate-200 hover:border-indigo-500 text-slate-700 font-bold flex items-center gap-1 cursor-pointer"><span>🟢</span> Olive</button>
                                <button type="button" onclick="addColorChip('Yellow')" class="px-2.5 py-1 rounded-xl bg-white border border-slate-200 hover:border-indigo-500 text-slate-700 font-bold flex items-center gap-1 cursor-pointer"><span>🟡</span> Yellow</button>
                                <button type="button" onclick="addColorChip('Purple')" class="px-2.5 py-1 rounded-xl bg-white border border-slate-200 hover:border-indigo-500 text-slate-700 font-bold flex items-center gap-1 cursor-pointer"><span>🟣</span> Purple</button>
                                <button type="button" onclick="addColorChip('Brown')" class="px-2.5 py-1 rounded-xl bg-white border border-slate-200 hover:border-indigo-500 text-slate-700 font-bold flex items-center gap-1 cursor-pointer"><span>🟤</span> Brown</button>
                                <button type="button" onclick="addColorChip('Titanium Gold')" class="px-2.5 py-1 rounded-xl bg-white border border-slate-200 hover:border-indigo-500 text-slate-700 font-bold flex items-center gap-1 cursor-pointer"><span>🪙</span> Gold</button>
                                <button type="button" onclick="addColorChip('Silver')" class="px-2.5 py-1 rounded-xl bg-white border border-slate-200 hover:border-indigo-500 text-slate-700 font-bold flex items-center gap-1 cursor-pointer"><span>🥈</span> Silver</button>
                            </div>
                        </div>

                        <!-- Custom Color Input Creator -->
                        <div class="flex items-center gap-2 mb-2.5">
                            <input 
                                type="text" 
                                id="customColorInput" 
                                placeholder="Type any custom color name (e.g. Titanium Gray, Desert Sand, Rose Gold)..." 
                                class="flex-1 px-3.5 py-2 rounded-xl bg-white border border-slate-200 text-xs font-semibold focus:border-indigo-600 outline-none"
                                onkeydown="if(event.key === 'Enter'){ event.preventDefault(); addCustomColorFromInput(); }"
                            >
                            <button 
                                type="button" 
                                onclick="addCustomColorFromInput()" 
                                class="px-4 py-2 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold transition flex items-center gap-1 shrink-0 cursor-pointer shadow-xs"
                            >
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                                <span>+ Add Color</span>
                            </button>
                        </div>

                        <!-- Active Selected Colors Tags -->
                        <div class="pt-2 border-t border-slate-200/60">
                            <div class="flex items-center justify-between mb-1.5">
                                <span class="text-[11px] font-bold text-slate-600">Active Selected Colors:</span>
                                <span id="colorCountBadge" class="text-[10px] text-slate-400 font-bold">0 added</span>
                            </div>
                            <div id="activeColorsContainer" class="flex flex-wrap gap-1.5 min-h-7 items-center">
                                <span class="text-xs text-slate-400 italic" id="emptyColorsText">No colors added yet. Click above or type to create.</span>
                            </div>
                        </div>
                    </div>

                    <!-- PART B: Sizes, Capacities & Variations Studio (Pick or Create Any Variant) -->
                    <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/90 mb-5">
                        <div class="flex items-center justify-between mb-2">
                            <label class="text-xs font-extrabold text-slate-800 flex items-center gap-1.5">
                                <span>📏</span> Sizes, Capacities &amp; Options (Select or Create Custom Variations)
                            </label>
                            <button type="button" onclick="clearSelectedVariants()" class="text-[11px] font-bold text-rose-500 hover:text-rose-700 transition cursor-pointer">
                                Clear Options
                            </button>
                        </div>

                        <!-- Suggestion Category Presets (Click to load chips into library) -->
                        <div class="mb-3">
                            <div class="flex items-center gap-1 mb-1.5">
                                <span class="text-[10px] text-slate-400 font-bold uppercase tracking-wider">Suggested Library:</span>
                                <span class="text-[10px] text-slate-400">(Click any chip to add to your product)</span>
                            </div>

                            <div class="flex flex-wrap gap-1 text-xs" id="suggestionPillsStrip">
                                <!-- Clothes -->
                                <button type="button" onclick="addVariantChip('XS')" class="px-2 py-0.5 rounded-lg bg-white border border-slate-200 hover:border-indigo-500 font-bold text-slate-700 cursor-pointer">XS</button>
                                <button type="button" onclick="addVariantChip('S')" class="px-2 py-0.5 rounded-lg bg-white border border-slate-200 hover:border-indigo-500 font-bold text-slate-700 cursor-pointer">S</button>
                                <button type="button" onclick="addVariantChip('M')" class="px-2 py-0.5 rounded-lg bg-white border border-slate-200 hover:border-indigo-500 font-bold text-slate-700 cursor-pointer">M</button>
                                <button type="button" onclick="addVariantChip('L')" class="px-2 py-0.5 rounded-lg bg-white border border-slate-200 hover:border-indigo-500 font-bold text-slate-700 cursor-pointer">L</button>
                                <button type="button" onclick="addVariantChip('XL')" class="px-2 py-0.5 rounded-lg bg-white border border-slate-200 hover:border-indigo-500 font-bold text-slate-700 cursor-pointer">XL</button>
                                <button type="button" onclick="addVariantChip('2XL')" class="px-2 py-0.5 rounded-lg bg-white border border-slate-200 hover:border-indigo-500 font-bold text-slate-700 cursor-pointer">2XL</button>
                                <!-- Cables / Lengths / Gauges -->
                                <button type="button" onclick="addVariantChip('1 Meter')" class="px-2 py-0.5 rounded-lg bg-white border border-slate-200 hover:border-indigo-500 font-bold text-slate-700 cursor-pointer">1 Meter</button>
                                <button type="button" onclick="addVariantChip('2 Meters')" class="px-2 py-0.5 rounded-lg bg-white border border-slate-200 hover:border-indigo-500 font-bold text-slate-700 cursor-pointer">2 Meters</button>
                                <button type="button" onclick="addVariantChip('3 Meters')" class="px-2 py-0.5 rounded-lg bg-white border border-slate-200 hover:border-indigo-500 font-bold text-slate-700 cursor-pointer">3 Meters</button>
                                <button type="button" onclick="addVariantChip('16 AWG Heavy Duty')" class="px-2 py-0.5 rounded-lg bg-white border border-slate-200 hover:border-indigo-500 font-bold text-slate-700 cursor-pointer">16 AWG</button>
                                <button type="button" onclick="addVariantChip('20 AWG')" class="px-2 py-0.5 rounded-lg bg-white border border-slate-200 hover:border-indigo-500 font-bold text-slate-700 cursor-pointer">20 AWG</button>
                                <!-- Storage / Tech -->
                                <button type="button" onclick="addVariantChip('128GB')" class="px-2 py-0.5 rounded-lg bg-white border border-slate-200 hover:border-indigo-500 font-bold text-slate-700 cursor-pointer">128GB</button>
                                <button type="button" onclick="addVariantChip('256GB')" class="px-2 py-0.5 rounded-lg bg-white border border-slate-200 hover:border-indigo-500 font-bold text-slate-700 cursor-pointer">256GB</button>
                                <button type="button" onclick="addVariantChip('512GB')" class="px-2 py-0.5 rounded-lg bg-white border border-slate-200 hover:border-indigo-500 font-bold text-slate-700 cursor-pointer">512GB</button>
                                <button type="button" onclick="addVariantChip('1TB')" class="px-2 py-0.5 rounded-lg bg-white border border-slate-200 hover:border-indigo-500 font-bold text-slate-700 cursor-pointer">1TB</button>
                                <!-- Shoes -->
                                <button type="button" onclick="addVariantChip('EU 40')" class="px-2 py-0.5 rounded-lg bg-white border border-slate-200 hover:border-indigo-500 font-bold text-slate-700 cursor-pointer">EU 40</button>
                                <button type="button" onclick="addVariantChip('EU 41')" class="px-2 py-0.5 rounded-lg bg-white border border-slate-200 hover:border-indigo-500 font-bold text-slate-700 cursor-pointer">EU 41</button>
                                <button type="button" onclick="addVariantChip('EU 42')" class="px-2 py-0.5 rounded-lg bg-white border border-slate-200 hover:border-indigo-500 font-bold text-slate-700 cursor-pointer">EU 42</button>
                                <button type="button" onclick="addVariantChip('EU 43')" class="px-2 py-0.5 rounded-lg bg-white border border-slate-200 hover:border-indigo-500 font-bold text-slate-700 cursor-pointer">EU 43</button>
                            </div>
                        </div>

                        <!-- Custom Variant Input Creator -->
                        <div class="flex items-center gap-2 mb-2.5">
                            <input 
                                type="text" 
                                id="customVariantInput" 
                                placeholder="Type any custom size / variant (e.g. 2m Ultra Thick, 500ml Pack, 16GB/1TB, Size 43.5)..." 
                                class="flex-1 px-3.5 py-2 rounded-xl bg-white border border-slate-200 text-xs font-semibold focus:border-indigo-600 outline-none"
                                onkeydown="if(event.key === 'Enter'){ event.preventDefault(); addCustomVariantFromInput(); }"
                            >
                            <button 
                                type="button" 
                                onclick="addCustomVariantFromInput()" 
                                class="px-4 py-2 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold transition flex items-center gap-1 shrink-0 cursor-pointer shadow-xs"
                            >
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                                <span>+ Add Option</span>
                            </button>
                        </div>

                        <!-- Active Selected Variants Tags -->
                        <div class="pt-2 border-t border-slate-200/60">
                            <div class="flex items-center justify-between mb-1.5">
                                <span class="text-[11px] font-bold text-slate-600">Active Selected Sizes / Options:</span>
                                <span id="variantCountBadge" class="text-[10px] text-slate-400 font-bold">0 added</span>
                            </div>
                            <div id="activeVariantsContainer" class="flex flex-wrap gap-1.5 min-h-7 items-center">
                                <span class="text-xs text-slate-400 italic" id="emptyVariantsText">No options added yet. Click above or type to create.</span>
                            </div>
                        </div>
                    </div>

                    <!-- PART C: Final Customer Selectable Options Field -->
                    <div class="mb-5 p-4 rounded-2xl bg-white border border-slate-200 shadow-2xs">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-2">
                            <div>
                                <label for="sizes" class="block text-xs font-extrabold text-slate-900">
                                    Customer Selectable Variations (Direct / Comma Separated)
                                </label>
                                <p class="text-[11px] text-slate-400">Buyers choose from these buttons on your product page.</p>
                            </div>
                            <button 
                                type="button" 
                                onclick="combineColorsAndVariants()" 
                                id="combineBtn"
                                class="px-3 py-1.5 rounded-xl bg-indigo-50 hover:bg-indigo-100 text-indigo-700 text-xs font-bold transition flex items-center gap-1 self-start cursor-pointer border border-indigo-200"
                            >
                                <span>⚡</span> <span>Cross-Combine Colors &amp; Options</span>
                            </button>
                        </div>
                        <input 
                            type="text" 
                            name="sizes" 
                            id="sizes" 
                            value="{{ old('sizes') }}" 
                            placeholder="e.g. S, M, L, XL or 2 Meters Black, 3 Meters White or 256GB Titanium"
                            class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-indigo-600 focus:outline-none focus:ring-2 focus:ring-indigo-600/20 text-xs font-semibold text-slate-800 transition"
                        >
                    </div>

                    <!-- PART D: Interactive Technical Specification Sheet -->
                    <div class="mb-5">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-2">
                            <div>
                                <label class="block text-xs font-bold text-slate-800">
                                    Technical Specifications Sheet
                                </label>
                                <p class="text-[11px] text-slate-400">Add custom attribute rows (Key: Value) or load starting blueprint</p>
                            </div>
                            <div class="flex items-center gap-2">
                                <!-- Blueprint Suggestions Menu -->
                                <select onchange="loadSpecBlueprint(this.value); this.value='';" class="text-[11px] font-bold text-slate-700 bg-slate-50 border border-slate-200 rounded-lg px-2.5 py-1 outline-none cursor-pointer hover:border-indigo-400">
                                    <option value="" selected>💡 Quick Template Ideas...</option>
                                    <option value="wire">🔌 Wire / Cable Specs (Length, Gauge, Conductor, Wattage)</option>
                                    <option value="clothing">👕 Apparel Specs (Fabric, GSM, Fit, Care)</option>
                                    <option value="phone">📱 Phone Specs (Processor, Display, Battery, Camera)</option>
                                    <option value="laptop">💻 Laptop Specs (CPU, GPU, RAM, Storage)</option>
                                    <option value="footwear">👟 Footwear Specs (Upper, Midsole, Outsole, Drop)</option>
                                    <option value="audio">🎧 Audio Specs (Driver, ANC, Battery, Bluetooth)</option>
                                    <option value="clear">🗑️ Clear All Specification Rows</option>
                                </select>

                                <button type="button" onclick="addSpecRow('', '', true)" class="px-2.5 py-1 rounded-lg bg-indigo-50 hover:bg-indigo-100 text-indigo-700 text-xs font-bold transition flex items-center gap-1 cursor-pointer">
                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                                    <span>+ Add Row</span>
                                </button>
                            </div>
                        </div>

                        <!-- Visual Interactive Spec Table Builder -->
                        <div id="specTableContainer" class="space-y-2 mb-2">
                            <!-- Rows populated dynamically -->
                        </div>

                        <!-- Hidden / Raw Textarea Sync Target -->
                        <div id="specRawContainer" class="hidden mt-2">
                            <textarea 
                                name="specifications" 
                                id="specifications" 
                                rows="4" 
                                placeholder="Attribute Name: Value (e.g. Length: 2 Meters)"
                                class="w-full px-4 py-3 rounded-2xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-indigo-600 focus:outline-none focus:ring-2 focus:ring-indigo-600/20 text-xs font-mono transition"
                            >{{ old('specifications') }}</textarea>
                            <p class="text-[10px] text-slate-400 mt-1">One attribute per line as `Attribute Name: Value`</p>
                        </div>
                    </div>

                    <!-- Short Summary -->
                    <div class="mb-4">
                        <label for="short_description" class="block text-xs font-bold text-slate-700 mb-1.5">
                            Short Summary / Highlights (Max 255 chars)
                        </label>
                        <input 
                            type="text" 
                            name="short_description" 
                            id="short_description" 
                            value="{{ old('short_description') }}" 
                            placeholder="e.g. Industry-leading wireless noise cancellation with 30-hour battery life and touch sensor controls."
                            maxlength="255"
                            class="w-full px-4 py-3 rounded-2xl bg-slate-50 border @error('short_description') border-rose-500 @else border-slate-200 @enderror focus:bg-white focus:border-indigo-600 focus:outline-none focus:ring-2 focus:ring-indigo-600/20 text-sm font-semibold transition"
                        >
                    </div>

                    <!-- Detailed Description -->
                    <div>
                        <label for="description" class="block text-xs font-bold text-slate-700 mb-1.5">
                            Full Detailed Description
                        </label>
                        <textarea 
                            name="description" 
                            id="description" 
                            rows="4" 
                            placeholder="Describe build materials, package box contents, manufacturer certifications, usage instructions, etc..."
                            class="w-full px-4 py-3 rounded-2xl bg-slate-50 border @error('description') border-rose-500 @else border-slate-200 @enderror focus:bg-white focus:border-indigo-600 focus:outline-none focus:ring-2 focus:ring-indigo-600/20 text-sm transition"
                        >{{ old('description') }}</textarea>
                    </div>
                </div>

                <!-- Section 5: Publishing Status & Promotion -->
                <div class="mb-8">
                    <div class="flex items-center gap-2.5 mb-1">
                        <div class="w-8 h-8 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                        </div>
                        <h2 class="text-base font-black text-slate-900 font-display">
                            Visibility &amp; Storefront Status
                        </h2>
                    </div>
                    <p class="text-xs text-slate-500 mb-5 ml-10">Control whether the listing is immediately visible to buyers</p>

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
                                <option value="active" {{ old('status', 'active') == 'active' ? 'selected' : '' }}>Active (Live on Storefront)</option>
                                <option value="draft" {{ old('status') == 'draft' ? 'selected' : '' }}>Draft (Private Merchant Work)</option>
                                <option value="out_of_stock" {{ old('status') == 'out_of_stock' ? 'selected' : '' }}>Out of Stock</option>
                            </select>
                        </div>

                        <div class="flex items-center pt-6">
                            <label class="flex items-center gap-3 cursor-pointer select-none bg-slate-50 px-4 py-3 rounded-2xl border border-slate-200/90 w-full hover:bg-indigo-50/40 transition">
                                <input 
                                    type="checkbox" 
                                    name="is_featured" 
                                    id="is_featured" 
                                    value="1" 
                                    {{ old('is_featured') ? 'checked' : '' }}
                                    class="w-5 h-5 rounded-lg text-indigo-600 focus:ring-indigo-500 border-slate-300"
                                >
                                <span class="text-xs font-bold text-slate-800">
                                    Promote as Featured Product on Home Page
                                </span>
                            </label>
                        </div>
                    </div>
                </div>

                <!-- Form Action Buttons -->
                <div class="flex items-center justify-end gap-3 pt-5 border-t border-slate-100">
                    <a href="{{ route('products.index', ['scope' => 'my']) }}" class="px-5 py-3 rounded-2xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs sm:text-sm transition cursor-pointer">
                        Cancel
                    </a>
                    <button type="submit" class="px-6 py-3 rounded-2xl bg-indigo-600 hover:bg-indigo-700 active:scale-98 text-white font-extrabold text-xs sm:text-sm shadow-md shadow-indigo-600/25 transition-all flex items-center gap-2 cursor-pointer">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                        </svg>
                        <span>Publish Product Listing</span>
                    </button>
                </div>

            </form>
        </div>

        <!-- Live Preview Column (5 cols) -->
        <div class="lg:col-span-5 sticky top-28 space-y-6">
            
            <!-- Live Card Preview -->
            <div class="bg-white rounded-3xl p-6 border border-slate-200/90 shadow-2xs">
                <div class="flex items-center justify-between pb-4 mb-4 border-b border-slate-100">
                    <div class="flex items-center gap-2">
                        <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 animate-pulse"></span>
                        <span class="text-xs font-extrabold uppercase tracking-wider text-slate-700 font-display">Live Storefront Preview</span>
                    </div>
                    <span class="text-[11px] font-bold text-indigo-600 bg-indigo-50 px-2 py-0.5 rounded-lg border border-indigo-200/60">
                        Interactive
                    </span>
                </div>

                <!-- Interactive Preview Card -->
                <div class="bg-white rounded-3xl border border-slate-200/80 overflow-hidden shadow-2xs">
                    
                    <!-- Media Carousel Container -->
                    <div class="relative w-full aspect-square bg-slate-100 overflow-hidden">
                        <img 
                            id="previewImg" 
                            src="https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=800&auto=format&fit=crop&q=80" 
                            alt="Preview" 
                            class="w-full h-full object-cover transition-opacity duration-300"
                        >

                        <!-- Floating Badges -->
                        <div class="absolute top-3 left-3 flex flex-col gap-1 items-start">
                            <span id="previewFeatured" class="hidden px-2.5 py-1 rounded-xl bg-amber-500 text-white text-[10px] font-black uppercase tracking-wider shadow-sm">
                                ★ Featured
                            </span>
                            <span id="previewDiscount" class="hidden px-2.5 py-1 rounded-xl bg-rose-600 text-white text-[10px] font-black shadow-sm">
                                -0%
                            </span>
                        </div>
                        <div class="absolute top-3 right-3">
                            <span id="previewStockBadge" class="px-2.5 py-1 rounded-xl bg-emerald-500 text-white text-[10px] font-bold shadow-sm">
                                ● In Stock (10)
                            </span>
                        </div>

                        <!-- Gallery Nav Indicators -->
                        <div id="previewGalleryNav" class="hidden absolute bottom-3 inset-x-3 flex items-center justify-between pointer-events-none">
                            <span id="previewGalleryCount" class="px-2 py-1 rounded-lg bg-slate-900/70 text-white text-[10px] font-bold backdrop-blur-xs">
                                1 of 1
                            </span>
                        </div>
                    </div>

                    <!-- Thumbnails Strip -->
                    <div id="previewThumbnailStrip" class="hidden p-3 bg-slate-50 border-t border-slate-100 flex items-center gap-2 overflow-x-auto scrollbar-none"></div>

                    <!-- Card Body -->
                    <div class="p-5">
                        <div class="flex items-center justify-between text-xs text-slate-500 mb-2">
                            <span id="previewCat" class="font-bold text-indigo-600 truncate max-w-[150px]">Choose Category</span>
                            <span id="previewSku" class="font-mono text-[11px] text-slate-400">SKU: AUTO</span>
                        </div>

                        <h3 id="previewTitle" class="text-base font-extrabold text-slate-900 line-clamp-2 leading-snug mb-2 font-display">
                            Your Product Title
                        </h3>

                        <p id="previewDesc" class="text-xs text-slate-500 line-clamp-2 mb-4">
                            Your short description and highlights will appear here.
                        </p>

                        <!-- Price Row -->
                        <div class="flex items-baseline gap-2 pt-3 border-t border-slate-100">
                            <span id="previewPrice" class="text-xl font-black text-slate-900 font-display">৳ 0.00</span>
                            <span id="previewOriginalPrice" class="hidden text-xs text-slate-400 line-through">৳ 0.00</span>
                            <span id="previewUnit" class="text-xs text-slate-400 font-semibold">/ piece</span>
                        </div>
                    </div>

                </div>

            </div>

            <!-- Pro Tips Card -->
            <div class="bg-indigo-50/60 rounded-3xl p-5 border border-indigo-100/80 space-y-2">
                <h4 class="text-xs font-bold text-indigo-900 flex items-center gap-1.5 uppercase tracking-wider">
                    <span>💡</span> Pro Merchant Tips
                </h4>
                <p class="text-slate-600 leading-relaxed text-[11px]">
                    &bull; <strong>Custom Colors &amp; Sizes:</strong> Add your exact product colorways and measurements without restriction.
                </p>
                <p class="text-slate-600 leading-relaxed text-[11px]">
                    &bull; <strong>Technical Specifications:</strong> Detailed specs help shoppers trust your products and increase checkout conversions.
                </p>
                <p class="text-slate-600 leading-relaxed text-[11px]">
                    &bull; <strong>Multiple Images:</strong> Direct photos allow shoppers to click and inspect fine product details with the interactive lightbox.
                </p>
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
                        <input type="text" name="name" required placeholder="e.g. Drones & Action Cameras" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm font-medium outline-none focus:ring-2 focus:ring-indigo-500">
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
                    card.className = 'relative aspect-square rounded-xl bg-slate-100 overflow-hidden border border-slate-200 group/thumb shadow-2xs';
                    card.innerHTML = `
                        <img src="${e.target.result}" class="w-full h-full object-cover">
                        <span class="absolute top-1 left-1 px-1.5 py-0.5 rounded-md text-[9px] font-black ${index === 0 ? 'bg-indigo-600 text-white' : 'bg-slate-800/80 text-white'}">
                            ${index === 0 ? 'Primary' : '#' + (index + 1)}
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

            // Fallback placeholder
            if (previewImagesList.length === 0) {
                previewImagesList = ['https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=800&auto=format&fit=crop&q=80'];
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
                previewStockBadge.className = 'px-2.5 py-1 rounded-xl bg-emerald-500 text-white text-[10px] font-bold shadow-sm';
                previewStockBadge.textContent = '● In Stock (' + stock + ')';
            } else {
                previewStockBadge.className = 'px-2.5 py-1 rounded-xl bg-slate-900 text-rose-300 text-[10px] font-bold shadow-sm';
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

        window.clearSelectedColors = function() {
            selectedColors = [];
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
                chip.className = 'inline-flex items-center gap-1.5 px-3 py-1 rounded-xl bg-white border border-slate-300 text-slate-800 text-xs font-bold shadow-2xs';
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

        window.clearSelectedVariants = function() {
            selectedVariants = [];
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
                chip.className = 'inline-flex items-center gap-1.5 px-3 py-1 rounded-xl bg-indigo-50 border border-indigo-200 text-indigo-900 text-xs font-bold shadow-2xs';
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
            
            // If user only has variants
            if (selectedVariants.length > 0 && selectedColors.length === 0) {
                sizesInput.value = selectedVariants.join(', ');
            }
            // If user only has colors
            else if (selectedColors.length > 0 && selectedVariants.length === 0) {
                sizesInput.value = selectedColors.join(', ');
            }
            // If user has both, combine with space
            else if (selectedVariants.length > 0 && selectedColors.length > 0) {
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

        // If sizes input is pre-populated from old()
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
        const specRawContainer = document.getElementById('specRawContainer');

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
                { key: 'Pre-Shrunk', value: 'Yes (Less than 2% wash shrinkage)' },
                { key: 'Care Instructions', value: 'Machine wash cold inside-out' }
            ],
            phone: [
                { key: 'Processor / SoC', value: 'Snapdragon 8 Gen 3 (4nm)' },
                { key: 'Display Screen', value: '6.8-inch Dynamic AMOLED 2X 120Hz LTPO' },
                { key: 'Rear Camera System', value: '200MP Main (OIS) + 50MP + 12MP Ultra-wide' },
                { key: 'Battery & Charging', value: '5,000 mAh with 45W Fast Charging' },
                { key: 'Water Resistance', value: 'IP68 Certified (1.5m submerged 30 mins)' },
                { key: 'Operating System', value: 'Android 15' }
            ],
            laptop: [
                { key: 'Processor (CPU)', value: 'Intel Core i7-14700HX (20 Cores)' },
                { key: 'Dedicated Graphics (GPU)', value: 'NVIDIA GeForce RTX 4070 8GB GDDR6' },
                { key: 'Display Screen', value: '16.0-inch QHD+ 240Hz 100% DCI-P3' },
                { key: 'Battery Pack', value: '90Wh High-Capacity' },
                { key: 'Operating System', value: 'Windows 11 Home 64-bit' }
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

        // Initialize Spec Table from existing text (if any)
        parseSpecsFromTextarea();
        updateFormPreview();
        refreshPreviewImages();
        startAutoSlide();
    });
</script>
@endpush
