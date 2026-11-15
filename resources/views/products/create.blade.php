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
                Configure your retail product listing with pricing, multiple high-res gallery images, real-time warehouse inventory, and customer variant options.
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
                    <div class="flex items-center gap-2 mb-1">
                        <span class="w-7 h-7 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center font-bold text-xs">01</span>
                        <h2 class="text-base font-black text-slate-900 font-display">
                            Basic Product Information
                        </h2>
                    </div>
                    <p class="text-xs text-slate-500 mb-5 ml-9">Core naming, categorization, and unique SKU code</p>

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
                            <p class="text-[11px] text-slate-400 mt-1">Select an existing department or type any new name.</p>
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
                    <div class="flex items-center gap-2 mb-1">
                        <span class="w-7 h-7 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center font-bold text-xs">02</span>
                        <h2 class="text-base font-black text-slate-900 font-display">
                            Pricing, Cost &amp; Warehouse Inventory
                        </h2>
                    </div>
                    <p class="text-xs text-slate-500 mb-5 ml-9">Set retail price, promotional discounts, and physical stock count</p>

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
                        <div class="flex items-center gap-2">
                            <span class="w-7 h-7 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center font-bold text-xs">03</span>
                            <h2 class="text-base font-black text-slate-900 font-display">
                                Product Images &amp; Gallery
                            </h2>
                        </div>
                        <span class="text-[11px] font-bold text-purple-600 bg-purple-50 px-2.5 py-0.5 rounded-full border border-purple-200">
                            Single or Multiple Images
                        </span>
                    </div>
                    <p class="text-xs text-slate-500 mb-5 ml-9">
                        Upload direct image files from your computer/device OR provide direct image URLs. Multiple images will automatically form an interactive slideshow gallery with zoom capability!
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
                                PNG, JPG, WebP, GIF &bull; Upload 1 or up to 8 images &bull; Max 10MB per file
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
                                <span>Or Enter Image URLs (Direct Web Links)</span>
                            </label>
                            <span class="text-[10px] text-slate-400 font-medium">Unsplash / CDN</span>
                        </div>
                        <input 
                            type="text" 
                            name="image_url" 
                            id="image_url" 
                            value="{{ old('image_url') }}" 
                            placeholder="https://images.unsplash.com/photo-... (Main or comma-separated URLs)"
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
                                placeholder="https://example.com/photo-side-view.jpg&#10;https://example.com/photo-back-view.jpg"
                                class="w-full px-4 py-2 rounded-xl bg-white border border-slate-200 focus:border-indigo-600 focus:outline-none focus:ring-2 focus:ring-indigo-600/20 text-xs font-mono transition"
                            >{{ old('gallery_urls') }}</textarea>
                        </div>
                        <p class="text-[11px] text-slate-400 mt-1.5">
                            Tip: You can both upload files and add URLs &mdash; all images will be combined into your product's interactive gallery.
                        </p>
                    </div>
                </div>

                <!-- Section 4: Specifications, Variations & Descriptions (Dynamic Multi-Product Engine) -->
                <div class="border-b border-slate-100 pb-7 mb-7">
                    <div class="flex items-center justify-between mb-1">
                        <div class="flex items-center gap-2">
                            <span class="w-7 h-7 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center font-bold text-xs">04</span>
                            <h2 class="text-base font-black text-slate-900 font-display">
                                Dynamic Specifications &amp; Variants
                            </h2>
                        </div>
                        <span class="text-[11px] font-bold text-amber-700 bg-amber-50 px-2.5 py-0.5 rounded-full border border-amber-200">
                            Multi-Category Ready
                        </span>
                    </div>
                    <p class="text-xs text-slate-500 mb-4 ml-9">
                        Configure attributes specific to your product type (e.g., Cable length/gauge, Garment sizes/colors, Phone storage/RAM).
                    </p>

                    <!-- Product Type Quick Presets -->
                    <div class="p-3.5 sm:p-4 rounded-2xl bg-gradient-to-r from-slate-50 via-indigo-50/30 to-purple-50/30 border border-slate-200/80 mb-5">
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-xs font-black text-slate-700 uppercase tracking-wider flex items-center gap-1.5">
                                <span>⚡</span> Quick Category Attributes Preset
                            </span>
                            <span class="text-[10px] text-slate-400">Click to auto-load recommended fields</span>
                        </div>
                        <div class="flex flex-wrap gap-1.5" id="presetPillsContainer">
                            <button type="button" onclick="applyProductTypePreset('wire')" class="preset-pill px-3 py-1.5 rounded-xl bg-white hover:bg-indigo-600 hover:text-white border border-slate-200 hover:border-indigo-600 text-xs font-bold text-slate-700 transition flex items-center gap-1 shadow-2xs cursor-pointer">
                                <span>🔌</span> <span>Wires &amp; Cables</span>
                            </button>
                            <button type="button" onclick="applyProductTypePreset('clothing')" class="preset-pill px-3 py-1.5 rounded-xl bg-white hover:bg-indigo-600 hover:text-white border border-slate-200 hover:border-indigo-600 text-xs font-bold text-slate-700 transition flex items-center gap-1 shadow-2xs cursor-pointer">
                                <span>👕</span> <span>Clothing &amp; Fashion</span>
                            </button>
                            <button type="button" onclick="applyProductTypePreset('phone')" class="preset-pill px-3 py-1.5 rounded-xl bg-white hover:bg-indigo-600 hover:text-white border border-slate-200 hover:border-indigo-600 text-xs font-bold text-slate-700 transition flex items-center gap-1 shadow-2xs cursor-pointer">
                                <span>📱</span> <span>Phones &amp; Gadgets</span>
                            </button>
                            <button type="button" onclick="applyProductTypePreset('laptop')" class="preset-pill px-3 py-1.5 rounded-xl bg-white hover:bg-indigo-600 hover:text-white border border-slate-200 hover:border-indigo-600 text-xs font-bold text-slate-700 transition flex items-center gap-1 shadow-2xs cursor-pointer">
                                <span>💻</span> <span>Laptops &amp; PC</span>
                            </button>
                            <button type="button" onclick="applyProductTypePreset('footwear')" class="preset-pill px-3 py-1.5 rounded-xl bg-white hover:bg-indigo-600 hover:text-white border border-slate-200 hover:border-indigo-600 text-xs font-bold text-slate-700 transition flex items-center gap-1 shadow-2xs cursor-pointer">
                                <span>👟</span> <span>Footwear &amp; Shoes</span>
                            </button>
                            <button type="button" onclick="applyProductTypePreset('audio')" class="preset-pill px-3 py-1.5 rounded-xl bg-white hover:bg-indigo-600 hover:text-white border border-slate-200 hover:border-indigo-600 text-xs font-bold text-slate-700 transition flex items-center gap-1 shadow-2xs cursor-pointer">
                                <span>🎧</span> <span>Audio &amp; Sound</span>
                            </button>
                        </div>
                    </div>

                    <!-- Available Sizes / Variations & Quick Chips Helper -->
                    <div class="mb-5 p-4 rounded-2xl bg-slate-50 border border-slate-200/90">
                        <div class="flex items-center justify-between mb-1.5">
                            <label for="sizes" class="block text-xs font-bold text-slate-700">
                                Available Sizes / Colors / Options (Customer Selectable)
                            </label>
                            <button type="button" onclick="clearSizesInput()" class="text-[11px] font-bold text-rose-500 hover:text-rose-700 transition cursor-pointer">
                                Clear options
                            </button>
                        </div>

                        <!-- 1-Click Variant Chips -->
                        <div class="mb-2.5">
                            <p class="text-[11px] font-bold text-slate-500 mb-1.5">Quick-Add Chips (Click to append):</p>
                            
                            <!-- Dynamic chip group container -->
                            <div class="space-y-1.5">
                                <!-- Colors Row -->
                                <div class="flex flex-wrap items-center gap-1 text-[11px]">
                                    <span class="text-slate-400 font-bold mr-1">Colors:</span>
                                    <button type="button" onclick="appendVariantChip('Black')" class="px-2 py-0.5 rounded-lg bg-white border border-slate-200 hover:border-indigo-500 text-slate-700 font-semibold cursor-pointer">⚫ Black</button>
                                    <button type="button" onclick="appendVariantChip('White')" class="px-2 py-0.5 rounded-lg bg-white border border-slate-200 hover:border-indigo-500 text-slate-700 font-semibold cursor-pointer">⚪ White</button>
                                    <button type="button" onclick="appendVariantChip('Navy Blue')" class="px-2 py-0.5 rounded-lg bg-white border border-slate-200 hover:border-indigo-500 text-slate-700 font-semibold cursor-pointer">🔵 Navy</button>
                                    <button type="button" onclick="appendVariantChip('Space Gray')" class="px-2 py-0.5 rounded-lg bg-white border border-slate-200 hover:border-indigo-500 text-slate-700 font-semibold cursor-pointer">🔘 Gray</button>
                                    <button type="button" onclick="appendVariantChip('Crimson Red')" class="px-2 py-0.5 rounded-lg bg-white border border-slate-200 hover:border-indigo-500 text-slate-700 font-semibold cursor-pointer">🔴 Red</button>
                                    <button type="button" onclick="appendVariantChip('Olive Green')" class="px-2 py-0.5 rounded-lg bg-white border border-slate-200 hover:border-indigo-500 text-slate-700 font-semibold cursor-pointer">🟢 Olive</button>
                                </div>

                                <!-- Sizes / Capacities Row (Dynamic) -->
                                <div class="flex flex-wrap items-center gap-1 text-[11px]" id="dynamicVariantChips">
                                    <span class="text-slate-400 font-bold mr-1">Sizes / Specs:</span>
                                    <button type="button" onclick="appendVariantChip('1 Meter')" class="px-2 py-0.5 rounded-lg bg-white border border-slate-200 hover:border-indigo-500 text-slate-700 font-semibold cursor-pointer">1m</button>
                                    <button type="button" onclick="appendVariantChip('2 Meters')" class="px-2 py-0.5 rounded-lg bg-white border border-slate-200 hover:border-indigo-500 text-slate-700 font-semibold cursor-pointer">2m</button>
                                    <button type="button" onclick="appendVariantChip('3 Meters')" class="px-2 py-0.5 rounded-lg bg-white border border-slate-200 hover:border-indigo-500 text-slate-700 font-semibold cursor-pointer">3m</button>
                                    <button type="button" onclick="appendVariantChip('S')" class="px-2 py-0.5 rounded-lg bg-white border border-slate-200 hover:border-indigo-500 text-slate-700 font-semibold cursor-pointer">S</button>
                                    <button type="button" onclick="appendVariantChip('M')" class="px-2 py-0.5 rounded-lg bg-white border border-slate-200 hover:border-indigo-500 text-slate-700 font-semibold cursor-pointer">M</button>
                                    <button type="button" onclick="appendVariantChip('L')" class="px-2 py-0.5 rounded-lg bg-white border border-slate-200 hover:border-indigo-500 text-slate-700 font-semibold cursor-pointer">L</button>
                                    <button type="button" onclick="appendVariantChip('XL')" class="px-2 py-0.5 rounded-lg bg-white border border-slate-200 hover:border-indigo-500 text-slate-700 font-semibold cursor-pointer">XL</button>
                                    <button type="button" onclick="appendVariantChip('256GB')" class="px-2 py-0.5 rounded-lg bg-white border border-slate-200 hover:border-indigo-500 text-slate-700 font-semibold cursor-pointer">256GB</button>
                                    <button type="button" onclick="appendVariantChip('512GB')" class="px-2 py-0.5 rounded-lg bg-white border border-slate-200 hover:border-indigo-500 text-slate-700 font-semibold cursor-pointer">512GB</button>
                                </div>
                            </div>
                        </div>

                        <input 
                            type="text" 
                            name="sizes" 
                            id="sizes" 
                            value="{{ old('sizes') }}" 
                            placeholder="e.g. 1m Black, 2m Black, 3m White OR S, M, L, XL OR 256GB Gray, 512GB Black"
                            class="w-full px-4 py-2.5 rounded-xl bg-white border border-slate-200 focus:bg-white focus:border-indigo-600 focus:outline-none focus:ring-2 focus:ring-indigo-600/20 text-xs font-semibold transition"
                        >
                        <p class="text-[11px] text-slate-400 mt-1">Comma-separated options rendered as interactive buttons on the product page.</p>
                    </div>

                    <!-- Interactive Key-Value Technical Specification Sheet -->
                    <div class="mb-5">
                        <div class="flex items-center justify-between mb-2">
                            <div>
                                <label class="block text-xs font-bold text-slate-800">
                                    Product Specifications Sheet
                                </label>
                                <p class="text-[11px] text-slate-400">Add detailed specs (Length, Thickness, Material, Battery, etc.)</p>
                            </div>
                            <div class="flex items-center gap-2">
                                <button type="button" onclick="toggleSpecRawMode()" id="specRawToggleBtn" class="text-[11px] font-bold text-slate-500 hover:text-slate-800 transition cursor-pointer">
                                    Raw Text View
                                </button>
                                <button type="button" onclick="addSpecRow()" class="px-2.5 py-1 rounded-lg bg-indigo-50 hover:bg-indigo-100 text-indigo-700 text-xs font-bold transition flex items-center gap-1 cursor-pointer">
                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                                    <span>Add Spec Row</span>
                                </button>
                            </div>
                        </div>

                        <!-- Visual Interactive Spec Table Builder -->
                        <div id="specTableContainer" class="space-y-2 mb-2">
                            <!-- Rows dynamically populated by JS -->
                        </div>

                        <!-- Hidden / Raw Textarea Sync Target -->
                        <div id="specRawContainer" class="hidden mt-2">
                            <textarea 
                                name="specifications" 
                                id="specifications" 
                                rows="4" 
                                placeholder="Brand: Apple&#10;Length: 2 Meters&#10;Wire Gauge: 16 AWG&#10;Color: Matte Black"
                                class="w-full px-4 py-3 rounded-2xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-indigo-600 focus:outline-none focus:ring-2 focus:ring-indigo-600/20 text-xs font-mono transition"
                            >{{ old('specifications') }}</textarea>
                            <p class="text-[10px] text-slate-400 mt-1">Format: One attribute per line as `Attribute Name: Value`</p>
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
                            placeholder="e.g. Heavy-duty 100W braided USB-C cable with reinforced strain relief and 16 AWG power conductors."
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
                    <div class="flex items-center gap-2 mb-1">
                        <span class="w-7 h-7 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center font-bold text-xs">05</span>
                        <h2 class="text-base font-black text-slate-900 font-display">
                            Visibility &amp; Storefront Status
                        </h2>
                    </div>
                    <p class="text-xs text-slate-500 mb-5 ml-9">Control whether the listing is immediately visible to buyers</p>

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
                    <a href="{{ route('products.index', ['scope' => 'my']) }}" class="px-5 py-3 rounded-2xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs sm:text-sm transition">
                        Cancel
                    </a>
                    <button type="submit" class="px-6 py-3 rounded-2xl bg-indigo-600 hover:bg-indigo-700 text-white font-extrabold text-xs sm:text-sm shadow-md shadow-indigo-600/20 transition-all hover:scale-[1.02] flex items-center gap-2 cursor-pointer active:scale-[0.98]">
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

                        <!-- Gallery Dots / Counter for Multiple Images -->
                        <div id="previewGalleryNav" class="hidden absolute bottom-3 inset-x-0 flex items-center justify-center gap-1.5 px-4 pointer-events-none">
                            <div class="bg-slate-900/70 backdrop-blur-md px-2.5 py-1 rounded-full text-white text-[10px] font-bold flex items-center gap-1">
                                <svg class="w-3 h-3 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                <span id="previewGalleryCount">1 of 1</span>
                            </div>
                        </div>
                    </div>

                    <!-- Mini Gallery Thumbnails Strip -->
                    <div id="previewThumbnailStrip" class="hidden p-2.5 bg-slate-50 border-t border-slate-100 flex items-center gap-2 overflow-x-auto"></div>

                    <!-- Card Body -->
                    <div class="p-5 flex flex-col">
                        <div class="flex items-center justify-between text-xs mb-2">
                            <span id="previewCat" class="px-2.5 py-1 rounded-lg bg-indigo-50 text-indigo-700 font-extrabold text-[10px] border border-indigo-200/60 uppercase tracking-wider">
                                Smartphones &amp; Gadgets
                            </span>
                            <span id="previewSku" class="font-mono text-[10px] text-slate-400">SKU: AUTO</span>
                        </div>

                        <div class="h-11 line-clamp-2">
                            <h3 id="previewTitle" class="text-sm sm:text-base font-black text-slate-900 leading-snug">
                                Your Product Title
                            </h3>
                        </div>

                        <p id="previewDesc" class="text-xs text-slate-500 mt-2 line-clamp-2">
                            Your short description and highlights will appear here.
                        </p>

                        <!-- Pricing Row Locked to Bottom -->
                        <div class="mt-4 pt-3 border-t border-slate-100 flex items-baseline gap-2">
                            <span id="previewPrice" class="text-xl font-black text-slate-900 font-display">
                                ৳ 0.00
                            </span>
                            <span id="previewOriginalPrice" class="hidden text-xs text-slate-400 line-through font-semibold">
                                ৳ 0.00
                            </span>
                            <span id="previewUnit" class="text-[11px] text-slate-400 font-medium">/ piece</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Merchant Tips Card -->
            <div class="bg-gradient-to-br from-indigo-50 to-purple-50 rounded-3xl p-5 border border-indigo-100 text-xs text-slate-700 space-y-2.5 shadow-2xs">
                <div class="flex items-center gap-2 font-black text-indigo-950 font-display text-sm">
                    <span class="text-base">📸</span>
                    <span>Pro Merchant Photography Tips</span>
                </div>
                <p class="text-slate-600 leading-relaxed text-[11px]">
                    &bull; <strong>Multiple Angles:</strong> Upload 3-5 images showing front, back, packaging, and scale next to common objects.
                </p>
                <p class="text-slate-600 leading-relaxed text-[11px]">
                    &bull; <strong>Square 1:1 Format:</strong> 1000&times;1000px or 1200&times;1200px images render best on both mobile and desktop screens.
                </p>
                <p class="text-slate-600 leading-relaxed text-[11px]">
                    &bull; <strong>Zoom Capability:</strong> High-resolution photos allow shoppers to click and inspect fine product details with the interactive lightbox.
                </p>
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

        // Drag & drop highlight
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

        fileInput.addEventListener('change', function() {
            handleFilesSelected(this.files);
        });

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
            fileInput.value = '';
            filePreviewContainer.classList.add('hidden');
            filePreviewGrid.innerHTML = '';
            selectedFileCount.textContent = '0';
            refreshPreviewImages();
        };

        function refreshPreviewImages() {
            previewImagesList = [];

            // 1. Check uploaded files
            if (fileInput.files && fileInput.files.length > 0) {
                const loadedImgs = filePreviewGrid.querySelectorAll('img');
                loadedImgs.forEach(img => {
                    if (img.src) previewImagesList.push(img.src);
                });
            }

            // 2. Check direct URL input
            if (imgInput.value.trim()) {
                const urls = imgInput.value.split(/[\r\n,]+/).map(u => u.trim()).filter(Boolean);
                urls.forEach(u => previewImagesList.push(u));
            }

            // 3. Check gallery URLs input
            if (galleryUrlsInput.value.trim()) {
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
            previewCat.textContent = catInput.value.trim() || 'Smartphones & Gadgets';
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
        });

        [imgInput, galleryUrlsInput].forEach(el => {
            if (el) el.addEventListener('input', () => {
                refreshPreviewImages();
            });
        });

        updateFormPreview();
        refreshPreviewImages();
        startAutoSlide();

        // ==========================================
        // Dynamic Multi-Product Specifications & Variants
        // ==========================================
        const specTableContainer = document.getElementById('specTableContainer');
        const specTextarea = document.getElementById('specifications');
        const specRawContainer = document.getElementById('specRawContainer');
        const specRawToggleBtn = document.getElementById('specRawToggleBtn');
        const dynamicVariantChips = document.getElementById('dynamicVariantChips');

        const productPresets = {
            wire: {
                category: 'Cables & Charging Gear',
                chips: ['0.5 Meter', '1 Meter', '2 Meters', '3 Meters', '5 Meters', '10 Meters', '16 AWG', '20 AWG', '24 AWG', '60W', '100W', '240W'],
                specs: [
                    { key: 'Length', value: '2 Meters (6.6 ft)' },
                    { key: 'Wire Gauge', value: '16 AWG Power / 28 AWG Data' },
                    { key: 'Conductor Material', value: '99.99% Oxygen-Free Pure Copper' },
                    { key: 'Connector A', value: 'USB Type-C (Nickel/Gold Plated)' },
                    { key: 'Connector B', value: 'USB Type-C (Nickel/Gold Plated)' },
                    { key: 'Max Power Delivery', value: '100W Fast Charging (20V/5A)' },
                    { key: 'Data Sync Speed', value: '480 Mbps' },
                    { key: 'Jacket Material', value: 'Double-Braided High-Tensile Nylon' },
                    { key: 'Bend Lifespan', value: '25,000+ Verified 90° Bends' }
                ]
            },
            clothing: {
                category: 'Fashion & Techwear',
                chips: ['XS', 'S', 'M', 'L', 'XL', '2XL', '3XL', 'Slim Fit', 'Regular Fit', 'Oversized'],
                specs: [
                    { key: 'Fabric Composition', value: '100% Combed Heavyweight Ring-spun Cotton' },
                    { key: 'Fabric Weight', value: '240 GSM Premium Heavy Duty' },
                    { key: 'Fit Type', value: 'Modern Relaxed Oversized Fit' },
                    { key: 'Neckline', value: '1-inch Ribbed Spandex Crewneck' },
                    { key: 'Pre-Shrunk', value: 'Yes (Less than 2% wash shrinkage)' },
                    { key: 'Care Instructions', value: 'Machine wash cold inside-out, tumble dry low' }
                ]
            },
            phone: {
                category: 'Smartphones & Gadgets',
                chips: ['8GB/128GB', '12GB/256GB', '12GB/512GB', '16GB/1TB'],
                specs: [
                    { key: 'Display', value: '6.8-inch Dynamic AMOLED 2X, 120Hz LTPO, 2600 nits' },
                    { key: 'Processor', value: 'Qualcomm Snapdragon 8 Gen 3 (4nm)' },
                    { key: 'RAM & Storage', value: '12GB LPDDR5X / 256GB UFS 4.0' },
                    { key: 'Rear Camera System', value: '200MP Main (OIS) + 50MP Periscope + 12MP Ultra-wide' },
                    { key: 'Front Selfie Camera', value: '12MP Dual Pixel AF (4K 60fps)' },
                    { key: 'Battery Capacity', value: '5,000 mAh Li-ion' },
                    { key: 'Charging Support', value: '45W Wired Super Fast, 15W Wireless Qi' },
                    { key: 'Water & Dust Resistance', value: 'IP68 Certified (1.5m submerged 30 mins)' },
                    { key: 'Operating System', value: 'Android 14 with One UI' }
                ]
            },
            laptop: {
                category: 'Laptops & Computers',
                chips: ['16GB RAM / 512GB SSD', '16GB RAM / 1TB SSD', '32GB RAM / 1TB SSD', '64GB RAM / 2TB SSD'],
                specs: [
                    { key: 'Processor (CPU)', value: 'Intel Core i7-14700HX / AMD Ryzen 9' },
                    { key: 'Dedicated Graphics (GPU)', value: 'NVIDIA GeForce RTX 4070 8GB GDDR6' },
                    { key: 'Memory (RAM)', value: '32GB Dual-Channel DDR5 5600MHz' },
                    { key: 'Storage (SSD)', value: '1TB M.2 NVMe PCIe Gen 4 SSD' },
                    { key: 'Display Screen', value: '16.0-inch QHD+ 240Hz 100% DCI-P3 Anti-Glare' },
                    { key: 'Battery Pack', value: '90Wh High Capacity (Up to 9.5 Hours)' },
                    { key: 'Weight', value: '2.1 kg (4.6 lbs)' },
                    { key: 'Operating System', value: 'Windows 11 Home 64-bit Genuine' }
                ]
            },
            footwear: {
                category: 'Footwear & Sneakers',
                chips: ['EU 39', 'EU 40', 'EU 41', 'EU 42', 'EU 43', 'EU 44', 'EU 45'],
                specs: [
                    { key: 'Upper Material', value: 'Breathable Monofilament Tech Mesh' },
                    { key: 'Midsole Technology', value: 'Full-length Carbon Plate + Superfoam Cushion' },
                    { key: 'Outsole', value: 'High-Abrasion Continental™ Wet Traction Rubber' },
                    { key: 'Heel Drop', value: '8mm Neutral Heel-to-Toe Offset' },
                    { key: 'Shoe Weight', value: '240g per shoe (Standard Size 42)' },
                    { key: 'Closure', value: 'Lace-up with Gusseted Tongue' }
                ]
            },
            audio: {
                category: 'Audio & Studio Sound',
                chips: ['Wireless Bluetooth', 'Wired Studio Edition', 'ANC Active Edition'],
                specs: [
                    { key: 'Acoustic Driver', value: '40mm Custom High-Res Neodymium Driver' },
                    { key: 'Active Noise Cancellation', value: 'Dual-mic Hybrid Active Noise Canceling (-42dB)' },
                    { key: 'Battery Playtime', value: 'Up to 45 Hours (ANC On) / 60 Hours (ANC Off)' },
                    { key: 'Bluetooth Codecs', value: 'LDAC, AAC, SBC (Bluetooth 5.3)' },
                    { key: 'Microphone Array', value: '4-Mic Beamforming with AI Clear Voice Call' },
                    { key: 'Charging Time', value: '10-minute Quick Charge gives 5 hours playtime' }
                ]
            }
        };

        window.applyProductTypePreset = function(type) {
            const preset = productPresets[type];
            if (!preset) return;

            // Update category input if current is default
            if (catInput && (!catInput.value || catInput.value === 'Smartphones & Gadgets' || catInput.value === '')) {
                catInput.value = preset.category;
            }

            // Update dynamic variant chips container
            if (dynamicVariantChips && preset.chips) {
                let chipsHtml = `<span class="text-slate-400 font-bold mr-1">${type.toUpperCase()} Options:</span>`;
                preset.chips.forEach(chip => {
                    chipsHtml += `<button type="button" onclick="appendVariantChip('${chip}')" class="px-2 py-0.5 rounded-lg bg-white border border-slate-200 hover:border-indigo-500 text-slate-700 font-semibold cursor-pointer">${chip}</button>`;
                });
                dynamicVariantChips.innerHTML = chipsHtml;
            }

            // Populate spec table
            if (preset.specs) {
                specTableContainer.innerHTML = '';
                preset.specs.forEach(s => {
                    addSpecRow(s.key, s.value, false);
                });
                syncSpecsToTextarea();
            }

            updateFormPreview();
        };

        window.appendVariantChip = function(chipText) {
            const sizesInput = document.getElementById('sizes');
            if (!sizesInput) return;

            let currentValues = sizesInput.value.split(',').map(v => v.trim()).filter(Boolean);
            if (!currentValues.includes(chipText)) {
                currentValues.push(chipText);
                sizesInput.value = currentValues.join(', ');
            }
        };

        window.clearSizesInput = function() {
            const sizesInput = document.getElementById('sizes');
            if (sizesInput) sizesInput.value = '';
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
            } else {
                // Default starter specs for cables or generic
                addSpecRow('Brand', 'Apex Mega Tech', false);
                addSpecRow('Warranty', '1 Year Replacement Warranty', false);
            }
            syncSpecsToTextarea();
        };

        window.toggleSpecRawMode = function() {
            if (specRawContainer.classList.contains('hidden')) {
                syncSpecsToTextarea();
                specRawContainer.classList.remove('hidden');
                specTableContainer.classList.add('hidden');
                specRawToggleBtn.textContent = 'Visual Table View';
            } else {
                parseSpecsFromTextarea();
                specRawContainer.classList.add('hidden');
                specTableContainer.classList.remove('hidden');
                specRawToggleBtn.textContent = 'Raw Text View';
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

        // Initialize Spec Table on Load
        parseSpecsFromTextarea();
    });
</script>
@endpush
