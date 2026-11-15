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
                                Dedicated Product Attributes &amp; Specifications
                            </h2>
                        </div>
                        <span class="text-[11px] font-bold text-indigo-700 bg-indigo-50 px-2.5 py-0.5 rounded-full border border-indigo-200">
                            Smart Multi-Product Engine
                        </span>
                    </div>
                    <p class="text-xs text-slate-500 mb-4 ml-9">
                        Select your product type to reveal dedicated input fields (e.g. Wire length &amp; thickness for cables, Size &amp; color for garments, RAM &amp; storage for phones).
                    </p>

                    <!-- Product Type Quick Selector Tabs -->
                    <div class="p-3 sm:p-3.5 rounded-2xl bg-slate-100/80 border border-slate-200/90 mb-5">
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-xs font-black text-slate-700 uppercase tracking-wider flex items-center gap-1.5">
                                <span>🏷️</span> Select Product Department / Type:
                            </span>
                            <span class="text-[10px] text-slate-400 font-medium">Reveals custom-tailored fields</span>
                        </div>
                        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-6 gap-2" id="productTypeTabContainer">
                            <button type="button" onclick="switchProductType('wire')" id="tab-wire" class="type-tab-btn py-2.5 px-2 rounded-xl bg-white border border-slate-200 hover:border-indigo-500 text-xs font-bold text-slate-700 transition flex flex-col items-center gap-1 shadow-2xs cursor-pointer">
                                <span class="text-base">🔌</span>
                                <span class="truncate">Wires &amp; Cables</span>
                            </button>
                            <button type="button" onclick="switchProductType('clothing')" id="tab-clothing" class="type-tab-btn py-2.5 px-2 rounded-xl bg-white border border-slate-200 hover:border-indigo-500 text-xs font-bold text-slate-700 transition flex flex-col items-center gap-1 shadow-2xs cursor-pointer">
                                <span class="text-base">👕</span>
                                <span class="truncate">Clothes &amp; Apparel</span>
                            </button>
                            <button type="button" onclick="switchProductType('phone')" id="tab-phone" class="type-tab-btn py-2.5 px-2 rounded-xl bg-indigo-600 text-white border border-indigo-600 text-xs font-bold transition flex flex-col items-center gap-1 shadow-xs cursor-pointer">
                                <span class="text-base">📱</span>
                                <span class="truncate">Phones &amp; Gadgets</span>
                            </button>
                            <button type="button" onclick="switchProductType('laptop')" id="tab-laptop" class="type-tab-btn py-2.5 px-2 rounded-xl bg-white border border-slate-200 hover:border-indigo-500 text-xs font-bold text-slate-700 transition flex flex-col items-center gap-1 shadow-2xs cursor-pointer">
                                <span class="text-base">💻</span>
                                <span class="truncate">Laptops &amp; PC</span>
                            </button>
                            <button type="button" onclick="switchProductType('footwear')" id="tab-footwear" class="type-tab-btn py-2.5 px-2 rounded-xl bg-white border border-slate-200 hover:border-indigo-500 text-xs font-bold text-slate-700 transition flex flex-col items-center gap-1 shadow-2xs cursor-pointer">
                                <span class="text-base">👟</span>
                                <span class="truncate">Footwear &amp; Shoes</span>
                            </button>
                            <button type="button" onclick="switchProductType('audio')" id="tab-audio" class="type-tab-btn py-2.5 px-2 rounded-xl bg-white border border-slate-200 hover:border-indigo-500 text-xs font-bold text-slate-700 transition flex flex-col items-center gap-1 shadow-2xs cursor-pointer">
                                <span class="text-base">🎧</span>
                                <span class="truncate">Audio &amp; Studio</span>
                            </button>
                        </div>
                    </div>

                    <!-- DEDICATED FIELDSET PANELS (Dynamically Swapped) -->
                    <div id="dedicatedFieldsContainer" class="mb-6 p-4 sm:p-5 rounded-2xl bg-indigo-50/30 border border-indigo-100 shadow-2xs">

                        <!-- ============================================== -->
                        <!-- 1. WIRES & CABLES DEDICATED PANEL -->
                        <!-- ============================================== -->
                        <div id="panel-wire" class="product-type-panel hidden space-y-4">
                            <div class="flex items-center justify-between pb-2 border-b border-indigo-100">
                                <div class="flex items-center gap-2">
                                    <span class="text-lg">🔌</span>
                                    <div>
                                        <h4 class="text-xs font-extrabold text-slate-900 uppercase tracking-wide">Wire, Cable &amp; Charging Attributes</h4>
                                        <p class="text-[11px] text-slate-500">Configure cable thickness, length, wattage, and connector terminals</p>
                                    </div>
                                </div>
                                <span class="text-[10px] font-bold text-indigo-700 bg-indigo-100 px-2 py-0.5 rounded-full">Cable Mode</span>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <!-- Cable Length -->
                                <div>
                                    <label class="block text-xs font-bold text-slate-700 mb-1">
                                        Cable Length (দৈর্ঘ্য) <span class="text-rose-500">*</span>
                                    </label>
                                    <input type="text" id="wire_length" value="2 Meters (6.6 ft)" placeholder="e.g. 1 Meter, 2 Meters, 3 Meters" class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-slate-200 text-xs font-semibold focus:border-indigo-600 outline-none">
                                    <div class="flex flex-wrap gap-1 mt-1.5 text-[10px]">
                                        <span class="text-slate-400 font-bold self-center">Quick:</span>
                                        <button type="button" onclick="setWireLength('0.5 Meter (1.6 ft)')" class="px-2 py-0.5 rounded-md bg-white border border-slate-200 hover:border-indigo-500 font-semibold cursor-pointer">0.5m</button>
                                        <button type="button" onclick="setWireLength('1.0 Meter (3.3 ft)')" class="px-2 py-0.5 rounded-md bg-white border border-slate-200 hover:border-indigo-500 font-semibold cursor-pointer">1.0m</button>
                                        <button type="button" onclick="setWireLength('2.0 Meters (6.6 ft)')" class="px-2 py-0.5 rounded-md bg-white border border-slate-200 hover:border-indigo-500 font-semibold cursor-pointer">2.0m</button>
                                        <button type="button" onclick="setWireLength('3.0 Meters (10 ft)')" class="px-2 py-0.5 rounded-md bg-white border border-slate-200 hover:border-indigo-500 font-semibold cursor-pointer">3.0m</button>
                                        <button type="button" onclick="setWireLength('5.0 Meters (16.4 ft)')" class="px-2 py-0.5 rounded-md bg-white border border-slate-200 hover:border-indigo-500 font-semibold cursor-pointer">5.0m</button>
                                    </div>
                                </div>

                                <!-- Thickness / Wire Gauge -->
                                <div>
                                    <label class="block text-xs font-bold text-slate-700 mb-1">
                                        Thickness / Wire Gauge (পুরুত্ব / AWG) <span class="text-rose-500">*</span>
                                    </label>
                                    <select id="wire_gauge" class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-slate-200 text-xs font-bold text-slate-800 focus:border-indigo-600 outline-none cursor-pointer">
                                        <option value="16 AWG (Extra Heavy-Duty Power Conductors)" selected>16 AWG (Extra Thick / Heavy-Duty Fast Charge)</option>
                                        <option value="20 AWG (High-Speed Power Delivery)">20 AWG (Standard Fast Charging)</option>
                                        <option value="24 AWG (Balanced Flexible Wire)">24 AWG (Standard Slim Profile)</option>
                                        <option value="28 AWG (Ultra-Thin Flexible)">28 AWG (Ultra-Thin / Portable)</option>
                                    </select>
                                    <p class="text-[10px] text-slate-400 mt-1">16 AWG has lower electrical resistance for maximum 100W/240W throughput.</p>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <!-- Connector Type -->
                                <div>
                                    <label class="block text-xs font-bold text-slate-700 mb-1">Connector Terminal (উভয় প্রান্তের পোর্ট)</label>
                                    <select id="wire_connector" class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-slate-200 text-xs font-semibold text-slate-800 focus:border-indigo-600 outline-none cursor-pointer">
                                        <option value="USB Type-C to USB Type-C (Gold Plated)" selected>USB Type-C to USB Type-C</option>
                                        <option value="USB Type-A to USB Type-C">USB Type-A to USB Type-C</option>
                                        <option value="USB Type-C to Lightning (Apple MFi)">USB Type-C to Lightning (Apple)</option>
                                        <option value="HDMI 2.1 Ultra High Speed (8K 60Hz)">HDMI 2.1 Ultra High Speed</option>
                                        <option value="DisplayPort 1.4 to DisplayPort">DisplayPort 1.4 to DisplayPort</option>
                                    </select>
                                </div>

                                <!-- Max Wattage / Power -->
                                <div>
                                    <label class="block text-xs font-bold text-slate-700 mb-1">Max Power Rating / Wattage (পাওয়ার)</label>
                                    <select id="wire_wattage" class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-slate-200 text-xs font-bold text-slate-800 focus:border-indigo-600 outline-none cursor-pointer">
                                        <option value="100W Power Delivery (20V/5A E-Marker)" selected>100W PD (20V/5A E-Marker Chip)</option>
                                        <option value="240W EPR Ultra Fast Charge (48V/5A)">240W EPR (48V/5A Next-Gen)</option>
                                        <option value="140W Fast Charge (28V/5A PD 3.1)">140W PD 3.1 (MacBook Pro)</option>
                                        <option value="60W Standard Fast Charge (20V/3A)">60W Standard (20V/3A)</option>
                                    </select>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <!-- Conductor Material -->
                                <div>
                                    <label class="block text-xs font-bold text-slate-700 mb-1">Conductor Material (কন্ডাক্টর উপাদান)</label>
                                    <input type="text" id="wire_conductor" value="99.99% Oxygen-Free Pure Copper (OFC)" placeholder="e.g. 99.99% Oxygen-Free Copper" class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-slate-200 text-xs font-semibold focus:border-indigo-600 outline-none">
                                </div>

                                <!-- Jacket & Shielding -->
                                <div>
                                    <label class="block text-xs font-bold text-slate-700 mb-1">Jacket Braiding (বাইরের আবরণ)</label>
                                    <input type="text" id="wire_jacket" value="Double-Braided Ballistic Nylon (25,000+ Bends)" placeholder="e.g. Double-Braided Ballistic Nylon" class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-slate-200 text-xs font-semibold focus:border-indigo-600 outline-none">
                                </div>
                            </div>

                            <!-- Color Options for Cable -->
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1.5">Selectable Cable Colors (ভ্যারিয়েন্ট কালার):</label>
                                <div class="flex flex-wrap gap-1.5" id="wireColorsContainer">
                                    <button type="button" onclick="toggleMultiOptionChip(this, 'wire_colors', 'Matte Black')" class="opt-chip px-3 py-1 rounded-xl bg-indigo-600 text-white border border-indigo-600 text-xs font-bold cursor-pointer">⚫ Matte Black</button>
                                    <button type="button" onclick="toggleMultiOptionChip(this, 'wire_colors', 'Titanium Gray')" class="opt-chip px-3 py-1 rounded-xl bg-indigo-600 text-white border border-indigo-600 text-xs font-bold cursor-pointer">🔘 Titanium Gray</button>
                                    <button type="button" onclick="toggleMultiOptionChip(this, 'wire_colors', 'Snow White')" class="opt-chip px-3 py-1 rounded-xl bg-white text-slate-700 border border-slate-200 hover:border-indigo-500 text-xs font-bold cursor-pointer">⚪ Snow White</button>
                                    <button type="button" onclick="toggleMultiOptionChip(this, 'wire_colors', 'Crimson Red')" class="opt-chip px-3 py-1 rounded-xl bg-white text-slate-700 border border-slate-200 hover:border-indigo-500 text-xs font-bold cursor-pointer">🔴 Crimson Red</button>
                                    <button type="button" onclick="toggleMultiOptionChip(this, 'wire_colors', 'Navy Blue')" class="opt-chip px-3 py-1 rounded-xl bg-white text-slate-700 border border-slate-200 hover:border-indigo-500 text-xs font-bold cursor-pointer">🔵 Navy Blue</button>
                                </div>
                            </div>
                        </div>

                        <!-- ============================================== -->
                        <!-- 2. CLOTHING & APPAREL DEDICATED PANEL -->
                        <!-- ============================================== -->
                        <div id="panel-clothing" class="product-type-panel hidden space-y-4">
                            <div class="flex items-center justify-between pb-2 border-b border-indigo-100">
                                <div class="flex items-center gap-2">
                                    <span class="text-lg">👕</span>
                                    <div>
                                        <h4 class="text-xs font-extrabold text-slate-900 uppercase tracking-wide">Apparel, Garment &amp; Fashion Attributes</h4>
                                        <p class="text-[11px] text-slate-500">Select sizes, colorways, fabric composition, GSM, and streetwear fit</p>
                                    </div>
                                </div>
                                <span class="text-[10px] font-bold text-amber-700 bg-amber-100 px-2 py-0.5 rounded-full">Fashion Mode</span>
                            </div>

                            <!-- Sizes Checkbox Chips -->
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1.5">
                                    Available Garment Sizes (সাইজ সমূহ - Click to toggle) <span class="text-rose-500">*</span>
                                </label>
                                <div class="flex flex-wrap gap-1.5" id="clothingSizesContainer">
                                    <button type="button" onclick="toggleMultiOptionChip(this, 'clothing_sizes', 'S')" class="opt-chip px-3 py-1.5 rounded-xl bg-indigo-600 text-white border border-indigo-600 text-xs font-bold cursor-pointer">S</button>
                                    <button type="button" onclick="toggleMultiOptionChip(this, 'clothing_sizes', 'M')" class="opt-chip px-3 py-1.5 rounded-xl bg-indigo-600 text-white border border-indigo-600 text-xs font-bold cursor-pointer">M</button>
                                    <button type="button" onclick="toggleMultiOptionChip(this, 'clothing_sizes', 'L')" class="opt-chip px-3 py-1.5 rounded-xl bg-indigo-600 text-white border border-indigo-600 text-xs font-bold cursor-pointer">L</button>
                                    <button type="button" onclick="toggleMultiOptionChip(this, 'clothing_sizes', 'XL')" class="opt-chip px-3 py-1.5 rounded-xl bg-indigo-600 text-white border border-indigo-600 text-xs font-bold cursor-pointer">XL</button>
                                    <button type="button" onclick="toggleMultiOptionChip(this, 'clothing_sizes', '2XL')" class="opt-chip px-3 py-1.5 rounded-xl bg-white text-slate-700 border border-slate-200 hover:border-indigo-500 text-xs font-bold cursor-pointer">2XL</button>
                                    <button type="button" onclick="toggleMultiOptionChip(this, 'clothing_sizes', '3XL')" class="opt-chip px-3 py-1.5 rounded-xl bg-white text-slate-700 border border-slate-200 hover:border-indigo-500 text-xs font-bold cursor-pointer">3XL</button>
                                </div>
                            </div>

                            <!-- Available Colors Swatches -->
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1.5">
                                    Available Colors (রঙ সমূহ - Click to toggle) <span class="text-rose-500">*</span>
                                </label>
                                <div class="flex flex-wrap gap-1.5" id="clothingColorsContainer">
                                    <button type="button" onclick="toggleMultiOptionChip(this, 'clothing_colors', 'Pitch Black')" class="opt-chip px-3 py-1 rounded-xl bg-indigo-600 text-white border border-indigo-600 text-xs font-bold cursor-pointer">⚫ Pitch Black</button>
                                    <button type="button" onclick="toggleMultiOptionChip(this, 'clothing_colors', 'Heather Gray')" class="opt-chip px-3 py-1 rounded-xl bg-indigo-600 text-white border border-indigo-600 text-xs font-bold cursor-pointer">🔘 Heather Gray</button>
                                    <button type="button" onclick="toggleMultiOptionChip(this, 'clothing_colors', 'Navy Blue')" class="opt-chip px-3 py-1 rounded-xl bg-white text-slate-700 border border-slate-200 hover:border-indigo-500 text-xs font-bold cursor-pointer">🔵 Navy Blue</button>
                                    <button type="button" onclick="toggleMultiOptionChip(this, 'clothing_colors', 'Olive Green')" class="opt-chip px-3 py-1 rounded-xl bg-white text-slate-700 border border-slate-200 hover:border-indigo-500 text-xs font-bold cursor-pointer">🟢 Olive Green</button>
                                    <button type="button" onclick="toggleMultiOptionChip(this, 'clothing_colors', 'Pure White')" class="opt-chip px-3 py-1 rounded-xl bg-white text-slate-700 border border-slate-200 hover:border-indigo-500 text-xs font-bold cursor-pointer">⚪ Pure White</button>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                                <!-- Fabric Material -->
                                <div>
                                    <label class="block text-xs font-bold text-slate-700 mb-1">Fabric Material (কাপড়)</label>
                                    <input type="text" id="clothing_fabric" value="100% Combed Ring-spun Cotton" placeholder="e.g. 100% Cotton" class="w-full px-3 py-2 rounded-xl bg-white border border-slate-200 text-xs font-semibold focus:border-indigo-600 outline-none">
                                </div>

                                <!-- GSM / Weight -->
                                <div>
                                    <label class="block text-xs font-bold text-slate-700 mb-1">Fabric Weight / GSM (পুরুত্ব)</label>
                                    <select id="clothing_gsm" class="w-full px-3 py-2 rounded-xl bg-white border border-slate-200 text-xs font-bold text-slate-800 focus:border-indigo-600 outline-none cursor-pointer">
                                        <option value="240 GSM (Heavyweight Streetwear)" selected>240 GSM (Heavyweight)</option>
                                        <option value="180 GSM (Lightweight Summer)">180 GSM (Lightweight)</option>
                                        <option value="220 GSM (Premium Regular)">220 GSM (Standard)</option>
                                        <option value="320 GSM (French Terry Fleece)">320 GSM (Warm Fleece)</option>
                                    </select>
                                </div>

                                <!-- Fit Type -->
                                <div>
                                    <label class="block text-xs font-bold text-slate-700 mb-1">Fit Style (ফিটিং)</label>
                                    <select id="clothing_fit" class="w-full px-3 py-2 rounded-xl bg-white border border-slate-200 text-xs font-bold text-slate-800 focus:border-indigo-600 outline-none cursor-pointer">
                                        <option value="Relaxed Oversized Fit" selected>Relaxed Oversized Fit</option>
                                        <option value="Regular Standard Fit">Regular Fit</option>
                                        <option value="Slim Modern Fit">Slim Fit</option>
                                        <option value="Boxy Drop-Shoulder">Boxy Drop-Shoulder</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <!-- ============================================== -->
                        <!-- 3. PHONES & GADGETS DEDICATED PANEL -->
                        <!-- ============================================== -->
                        <div id="panel-phone" class="product-type-panel space-y-4">
                            <div class="flex items-center justify-between pb-2 border-b border-indigo-100">
                                <div class="flex items-center gap-2">
                                    <span class="text-lg">📱</span>
                                    <div>
                                        <h4 class="text-xs font-extrabold text-slate-900 uppercase tracking-wide">Smartphone &amp; Gadget Attributes</h4>
                                        <p class="text-[11px] text-slate-500">Configure storage/RAM variants, processor, display, cameras, and battery</p>
                                    </div>
                                </div>
                                <span class="text-[10px] font-bold text-indigo-700 bg-indigo-100 px-2 py-0.5 rounded-full">Phone Mode</span>
                            </div>

                            <!-- Storage & RAM Variants -->
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1.5">
                                    Storage &amp; RAM Variants (ভেরিয়েন্ট সমূহ - Click to toggle) <span class="text-rose-500">*</span>
                                </label>
                                <div class="flex flex-wrap gap-1.5" id="phoneVariantsContainer">
                                    <button type="button" onclick="toggleMultiOptionChip(this, 'phone_variants', '12GB/256GB')" class="opt-chip px-3 py-1.5 rounded-xl bg-indigo-600 text-white border border-indigo-600 text-xs font-bold cursor-pointer">12GB / 256GB</button>
                                    <button type="button" onclick="toggleMultiOptionChip(this, 'phone_variants', '12GB/512GB')" class="opt-chip px-3 py-1.5 rounded-xl bg-indigo-600 text-white border border-indigo-600 text-xs font-bold cursor-pointer">12GB / 512GB</button>
                                    <button type="button" onclick="toggleMultiOptionChip(this, 'phone_variants', '16GB/1TB')" class="opt-chip px-3 py-1.5 rounded-xl bg-white text-slate-700 border border-slate-200 hover:border-indigo-500 text-xs font-bold cursor-pointer">16GB / 1TB</button>
                                    <button type="button" onclick="toggleMultiOptionChip(this, 'phone_variants', '8GB/128GB')" class="opt-chip px-3 py-1.5 rounded-xl bg-white text-slate-700 border border-slate-200 hover:border-indigo-500 text-xs font-bold cursor-pointer">8GB / 128GB</button>
                                </div>
                            </div>

                            <!-- Colorways -->
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1.5">Available Colorways (ফোনের রঙ):</label>
                                <div class="flex flex-wrap gap-1.5" id="phoneColorsContainer">
                                    <button type="button" onclick="toggleMultiOptionChip(this, 'phone_colors', 'Titanium Black')" class="opt-chip px-3 py-1 rounded-xl bg-indigo-600 text-white border border-indigo-600 text-xs font-bold cursor-pointer">⚫ Titanium Black</button>
                                    <button type="button" onclick="toggleMultiOptionChip(this, 'phone_colors', 'Natural Titanium')" class="opt-chip px-3 py-1 rounded-xl bg-indigo-600 text-white border border-indigo-600 text-xs font-bold cursor-pointer">🔘 Natural Titanium</button>
                                    <button type="button" onclick="toggleMultiOptionChip(this, 'phone_colors', 'Phantom White')" class="opt-chip px-3 py-1 rounded-xl bg-white text-slate-700 border border-slate-200 hover:border-indigo-500 text-xs font-bold cursor-pointer">⚪ Phantom White</button>
                                    <button type="button" onclick="toggleMultiOptionChip(this, 'phone_colors', 'Emerald Green')" class="opt-chip px-3 py-1 rounded-xl bg-white text-slate-700 border border-slate-200 hover:border-indigo-500 text-xs font-bold cursor-pointer">🟢 Emerald Green</button>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-xs font-bold text-slate-700 mb-1">Processor / SoC (প্রসেসর)</label>
                                    <input type="text" id="phone_cpu" value="Qualcomm Snapdragon 8 Gen 3 (4nm)" placeholder="e.g. Snapdragon 8 Gen 3" class="w-full px-3.5 py-2 rounded-xl bg-white border border-slate-200 text-xs font-semibold focus:border-indigo-600 outline-none">
                                </div>

                                <div>
                                    <label class="block text-xs font-bold text-slate-700 mb-1">Display Screen (ডিসপ্লে)</label>
                                    <input type="text" id="phone_display" value="6.8-inch Dynamic AMOLED 2X 120Hz LTPO (2600 nits)" placeholder="e.g. 6.8 inch 120Hz AMOLED" class="w-full px-3.5 py-2 rounded-xl bg-white border border-slate-200 text-xs font-semibold focus:border-indigo-600 outline-none">
                                </div>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-xs font-bold text-slate-700 mb-1">Battery &amp; Charging (ব্যাটারি)</label>
                                    <input type="text" id="phone_battery" value="5,000 mAh with 45W Fast Charging & 15W Qi" placeholder="e.g. 5000 mAh 45W" class="w-full px-3.5 py-2 rounded-xl bg-white border border-slate-200 text-xs font-semibold focus:border-indigo-600 outline-none">
                                </div>

                                <div>
                                    <label class="block text-xs font-bold text-slate-700 mb-1">Rear Camera Setup (ক্যামেরা)</label>
                                    <input type="text" id="phone_camera" value="200MP Main (OIS) + 50MP 5x Periscope + 12MP Ultra-wide" placeholder="e.g. 200MP + 50MP + 12MP" class="w-full px-3.5 py-2 rounded-xl bg-white border border-slate-200 text-xs font-semibold focus:border-indigo-600 outline-none">
                                </div>
                            </div>
                        </div>

                        <!-- ============================================== -->
                        <!-- 4. LAPTOPS & PC DEDICATED PANEL -->
                        <!-- ============================================== -->
                        <div id="panel-laptop" class="product-type-panel hidden space-y-4">
                            <div class="flex items-center justify-between pb-2 border-b border-indigo-100">
                                <div class="flex items-center gap-2">
                                    <span class="text-lg">💻</span>
                                    <div>
                                        <h4 class="text-xs font-extrabold text-slate-900 uppercase tracking-wide">Laptop &amp; Computer Attributes</h4>
                                        <p class="text-[11px] text-slate-500">Configure CPU, Dedicated GPU, RAM, NVMe SSD, and high refresh display</p>
                                    </div>
                                </div>
                                <span class="text-[10px] font-bold text-cyan-700 bg-cyan-100 px-2 py-0.5 rounded-full">PC Mode</span>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-xs font-bold text-slate-700 mb-1">Processor (CPU)</label>
                                    <input type="text" id="laptop_cpu" value="Intel Core i7-14700HX (20 Cores, 5.5GHz)" class="w-full px-3.5 py-2 rounded-xl bg-white border border-slate-200 text-xs font-semibold focus:border-indigo-600 outline-none">
                                </div>

                                <div>
                                    <label class="block text-xs font-bold text-slate-700 mb-1">Dedicated Graphics (GPU)</label>
                                    <input type="text" id="laptop_gpu" value="NVIDIA GeForce RTX 4070 8GB GDDR6 (140W TGP)" class="w-full px-3.5 py-2 rounded-xl bg-white border border-slate-200 text-xs font-semibold focus:border-indigo-600 outline-none">
                                </div>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-xs font-bold text-slate-700 mb-1">RAM &amp; Storage Options (Click to toggle):</label>
                                    <div class="flex flex-wrap gap-1.5" id="laptopVariantsContainer">
                                        <button type="button" onclick="toggleMultiOptionChip(this, 'laptop_variants', '16GB RAM / 1TB SSD')" class="opt-chip px-3 py-1.5 rounded-xl bg-indigo-600 text-white border border-indigo-600 text-xs font-bold cursor-pointer">16GB / 1TB</button>
                                        <button type="button" onclick="toggleMultiOptionChip(this, 'laptop_variants', '32GB RAM / 1TB SSD')" class="opt-chip px-3 py-1.5 rounded-xl bg-indigo-600 text-white border border-indigo-600 text-xs font-bold cursor-pointer">32GB / 1TB</button>
                                        <button type="button" onclick="toggleMultiOptionChip(this, 'laptop_variants', '64GB RAM / 2TB SSD')" class="opt-chip px-3 py-1.5 rounded-xl bg-white text-slate-700 border border-slate-200 hover:border-indigo-500 text-xs font-bold cursor-pointer">64GB / 2TB</button>
                                    </div>
                                </div>

                                <div>
                                    <label class="block text-xs font-bold text-slate-700 mb-1">Display Screen</label>
                                    <input type="text" id="laptop_display" value="16.0-inch QHD+ 240Hz 100% DCI-P3 Anti-Glare" class="w-full px-3.5 py-2 rounded-xl bg-white border border-slate-200 text-xs font-semibold focus:border-indigo-600 outline-none">
                                </div>
                            </div>
                        </div>

                        <!-- ============================================== -->
                        <!-- 5. FOOTWEAR DEDICATED PANEL -->
                        <!-- ============================================== -->
                        <div id="panel-footwear" class="product-type-panel hidden space-y-4">
                            <div class="flex items-center justify-between pb-2 border-b border-indigo-100">
                                <div class="flex items-center gap-2">
                                    <span class="text-lg">👟</span>
                                    <div>
                                        <h4 class="text-xs font-extrabold text-slate-900 uppercase tracking-wide">Footwear &amp; Sneaker Attributes</h4>
                                        <p class="text-[11px] text-slate-500">Configure shoe sizes, midsole cushioning, carbon plates, and upper mesh</p>
                                    </div>
                                </div>
                                <span class="text-[10px] font-bold text-rose-700 bg-rose-100 px-2 py-0.5 rounded-full">Footwear Mode</span>
                            </div>

                            <!-- Shoe Sizes -->
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1.5">
                                    Available Shoe Sizes (সাইজ সমূহ - Click to toggle) <span class="text-rose-500">*</span>
                                </label>
                                <div class="flex flex-wrap gap-1.5" id="shoeSizesContainer">
                                    <button type="button" onclick="toggleMultiOptionChip(this, 'shoe_sizes', 'EU 40')" class="opt-chip px-3 py-1.5 rounded-xl bg-indigo-600 text-white border border-indigo-600 text-xs font-bold cursor-pointer">EU 40</button>
                                    <button type="button" onclick="toggleMultiOptionChip(this, 'shoe_sizes', 'EU 41')" class="opt-chip px-3 py-1.5 rounded-xl bg-indigo-600 text-white border border-indigo-600 text-xs font-bold cursor-pointer">EU 41</button>
                                    <button type="button" onclick="toggleMultiOptionChip(this, 'shoe_sizes', 'EU 42')" class="opt-chip px-3 py-1.5 rounded-xl bg-indigo-600 text-white border border-indigo-600 text-xs font-bold cursor-pointer">EU 42</button>
                                    <button type="button" onclick="toggleMultiOptionChip(this, 'shoe_sizes', 'EU 43')" class="opt-chip px-3 py-1.5 rounded-xl bg-indigo-600 text-white border border-indigo-600 text-xs font-bold cursor-pointer">EU 43</button>
                                    <button type="button" onclick="toggleMultiOptionChip(this, 'shoe_sizes', 'EU 44')" class="opt-chip px-3 py-1.5 rounded-xl bg-white text-slate-700 border border-slate-200 hover:border-indigo-500 text-xs font-bold cursor-pointer">EU 44</button>
                                    <button type="button" onclick="toggleMultiOptionChip(this, 'shoe_sizes', 'EU 45')" class="opt-chip px-3 py-1.5 rounded-xl bg-white text-slate-700 border border-slate-200 hover:border-indigo-500 text-xs font-bold cursor-pointer">EU 45</button>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-xs font-bold text-slate-700 mb-1">Upper Mesh Material</label>
                                    <input type="text" id="shoe_upper" value="Engineered Breathable Monofilament Tech Mesh" class="w-full px-3.5 py-2 rounded-xl bg-white border border-slate-200 text-xs font-semibold focus:border-indigo-600 outline-none">
                                </div>

                                <div>
                                    <label class="block text-xs font-bold text-slate-700 mb-1">Midsole &amp; Cushioning Technology</label>
                                    <input type="text" id="shoe_sole" value="Nitrogen-Infused Superfoam + Full-length Carbon Plate" class="w-full px-3.5 py-2 rounded-xl bg-white border border-slate-200 text-xs font-semibold focus:border-indigo-600 outline-none">
                                </div>
                            </div>
                        </div>

                        <!-- ============================================== -->
                        <!-- 6. AUDIO & SOUND DEDICATED PANEL -->
                        <!-- ============================================== -->
                        <div id="panel-audio" class="product-type-panel hidden space-y-4">
                            <div class="flex items-center justify-between pb-2 border-b border-indigo-100">
                                <div class="flex items-center gap-2">
                                    <span class="text-lg">🎧</span>
                                    <div>
                                        <h4 class="text-xs font-extrabold text-slate-900 uppercase tracking-wide">Audio, Headphone &amp; Studio Attributes</h4>
                                        <p class="text-[11px] text-slate-500">Configure acoustic drivers, Active Noise Canceling (ANC), and battery life</p>
                                    </div>
                                </div>
                                <span class="text-[10px] font-bold text-purple-700 bg-purple-100 px-2 py-0.5 rounded-full">Audio Mode</span>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                                <div>
                                    <label class="block text-xs font-bold text-slate-700 mb-1">Form Factor</label>
                                    <select id="audio_type" class="w-full px-3 py-2 rounded-xl bg-white border border-slate-200 text-xs font-bold text-slate-800 focus:border-indigo-600 outline-none cursor-pointer">
                                        <option value="Over-Ear Wireless Studio Headphones" selected>Over-Ear Wireless</option>
                                        <option value="In-Ear TWS True Wireless Earbuds">In-Ear TWS Earbuds</option>
                                        <option value="Open-Back Audiophile Studio Monitors">Open-Back Studio</option>
                                        <option value="Portable Bluetooth Soundbar">Bluetooth Speaker</option>
                                    </select>
                                </div>

                                <div>
                                    <label class="block text-xs font-bold text-slate-700 mb-1">ANC Cancellation</label>
                                    <select id="audio_anc" class="w-full px-3 py-2 rounded-xl bg-white border border-slate-200 text-xs font-bold text-slate-800 focus:border-indigo-600 outline-none cursor-pointer">
                                        <option value="Hybrid Active Noise Cancellation (-42dB)" selected>Hybrid ANC (-42dB)</option>
                                        <option value="Dual-Mic Feedback ANC (-35dB)">Dual-Mic ANC (-35dB)</option>
                                        <option value="Passive Noise Isolation">Passive Isolation</option>
                                    </select>
                                </div>

                                <div>
                                    <label class="block text-xs font-bold text-slate-700 mb-1">Battery Playtime</label>
                                    <input type="text" id="audio_battery" value="45 Hours (ANC On) / 60 Hours (ANC Off)" class="w-full px-3 py-2 rounded-xl bg-white border border-slate-200 text-xs font-semibold focus:border-indigo-600 outline-none">
                                </div>
                            </div>
                        </div>

                    </div>

                    <!-- COMPILED CUSTOMER VARIATIONS INPUT -->
                    <div class="mb-5 p-4 rounded-2xl bg-slate-50 border border-slate-200/90">
                        <div class="flex items-center justify-between mb-1.5">
                            <label for="sizes" class="block text-xs font-bold text-slate-800 flex items-center gap-1.5">
                                <span>🛒</span>
                                <span>Customer Selectable Variations / Options (Auto-Compiled)</span>
                            </label>
                            <span class="text-[11px] font-bold text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded-full border border-emerald-200">
                                Live In Store
                            </span>
                        </div>
                        <input 
                            type="text" 
                            name="sizes" 
                            id="sizes" 
                            value="{{ old('sizes', '12GB/256GB Titanium Black, 12GB/512GB Natural Titanium') }}" 
                            placeholder="e.g. 1m Matte Black, 2m Matte Black OR S, M, L, XL OR 12GB/256GB Titanium Black"
                            class="w-full px-4 py-2.5 rounded-xl bg-white border border-slate-200 focus:bg-white focus:border-indigo-600 focus:outline-none focus:ring-2 focus:ring-indigo-600/20 text-xs font-semibold transition"
                        >
                        <p class="text-[11px] text-slate-400 mt-1">This text is compiled automatically from your selected options above and generates interactive buyer buttons.</p>
                    </div>

                    <!-- Interactive Key-Value Technical Specification Sheet -->
                    <div class="mb-5">
                        <div class="flex items-center justify-between mb-2">
                            <div>
                                <label class="block text-xs font-bold text-slate-800">
                                    Technical Specifications Sheet (Compiled)
                                </label>
                                <p class="text-[11px] text-slate-400">Review compiled specs or add custom rows</p>
                            </div>
                            <div class="flex items-center gap-2">
                                <button type="button" onclick="toggleSpecRawMode()" id="specRawToggleBtn" class="text-[11px] font-bold text-slate-500 hover:text-slate-800 transition cursor-pointer">
                                    Raw Text View
                                </button>
                                <button type="button" onclick="addSpecRow()" class="px-2.5 py-1 rounded-lg bg-indigo-50 hover:bg-indigo-100 text-indigo-700 text-xs font-bold transition flex items-center gap-1 cursor-pointer">
                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                                    <span>Add Custom Row</span>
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
                                rows="5" 
                                class="w-full px-4 py-3 rounded-2xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-indigo-600 focus:outline-none focus:ring-2 focus:ring-indigo-600/20 text-xs font-mono transition"
                            >{{ old('specifications') }}</textarea>
                            <p class="text-[10px] text-slate-400 mt-1">Format: One attribute per line as `Attribute Name: Value`</p>
                        </div>
                    </div>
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
        // Dynamic Multi-Product Dedicated Engine
        // ==========================================
        let currentProductType = 'phone';
        const dedicatedInputs = document.querySelectorAll('#dedicatedFieldsContainer input, #dedicatedFieldsContainer select');

        window.switchProductType = function(type) {
            currentProductType = type;

            // 1. Update tab buttons visual state
            document.querySelectorAll('.type-tab-btn').forEach(btn => {
                btn.className = 'type-tab-btn py-2.5 px-2 rounded-xl bg-white border border-slate-200 hover:border-indigo-500 text-xs font-bold text-slate-700 transition flex flex-col items-center gap-1 shadow-2xs cursor-pointer';
            });
            const activeTab = document.getElementById('tab-' + type);
            if (activeTab) {
                activeTab.className = 'type-tab-btn py-2.5 px-2 rounded-xl bg-indigo-600 text-white border border-indigo-600 text-xs font-bold transition flex flex-col items-center gap-1 shadow-xs cursor-pointer';
            }

            // 2. Toggle active panel
            document.querySelectorAll('.product-type-panel').forEach(panel => {
                panel.classList.add('hidden');
            });
            const activePanel = document.getElementById('panel-' + type);
            if (activePanel) {
                activePanel.classList.remove('hidden');
            }

            // 3. Update category input if matching
            const catMap = {
                wire: 'Cables & Charging Gear',
                clothing: 'Fashion & Techwear',
                phone: 'Smartphones & Gadgets',
                laptop: 'Laptops & Computers',
                footwear: 'Footwear & Sneakers',
                audio: 'Audio & Studio Sound'
            };
            if (catInput && catMap[type]) {
                catInput.value = catMap[type];
            }

            compileDedicatedAttributes();
            updateFormPreview();
        };

        window.toggleMultiOptionChip = function(btn, groupName, value) {
            const isActive = btn.classList.contains('bg-indigo-600');
            if (isActive) {
                btn.classList.remove('bg-indigo-600', 'text-white', 'border-indigo-600');
                btn.classList.add('bg-white', 'text-slate-700', 'border-slate-200');
            } else {
                btn.classList.remove('bg-white', 'text-slate-700', 'border-slate-200');
                btn.classList.add('bg-indigo-600', 'text-white', 'border-indigo-600');
            }
            compileDedicatedAttributes();
        };

        window.setWireLength = function(len) {
            const input = document.getElementById('wire_length');
            if (input) {
                input.value = len;
                compileDedicatedAttributes();
            }
        };

        function getActiveChipsInContainer(containerId) {
            const container = document.getElementById(containerId);
            if (!container) return [];
            const activeBtns = container.querySelectorAll('button.bg-indigo-600');
            return Array.from(activeBtns).map(b => b.textContent.replace(/[⚫⚪🔵🔘🔴🟢🟤]/g, '').trim());
        }

        function compileDedicatedAttributes() {
            const sizesInput = document.getElementById('sizes');
            const specTextarea = document.getElementById('specifications');
            if (!sizesInput || !specTextarea) return;

            let compiledSizes = [];
            let compiledSpecs = [];

            if (currentProductType === 'wire') {
                const len = document.getElementById('wire_length')?.value.trim() || '2 Meters';
                const gauge = document.getElementById('wire_gauge')?.value || '16 AWG';
                const conn = document.getElementById('wire_connector')?.value || 'USB Type-C to USB Type-C';
                const watt = document.getElementById('wire_wattage')?.value || '100W PD';
                const cond = document.getElementById('wire_conductor')?.value.trim() || 'Oxygen-Free Copper';
                const jack = document.getElementById('wire_jacket')?.value.trim() || 'Double-Braided Nylon';
                const colors = getActiveChipsInContainer('wireColorsContainer');

                // Compile variants: e.g. "2m Matte Black, 2m Titanium Gray"
                if (colors.length > 0) {
                    colors.forEach(c => compiledSizes.push(`${len} ${c}`));
                } else {
                    compiledSizes = [len];
                }

                compiledSpecs = [
                    `Length: ${len}`,
                    `Wire Gauge (Thickness): ${gauge}`,
                    `Connector Terminals: ${conn}`,
                    `Max Power Delivery: ${watt}`,
                    `Conductor Material: ${cond}`,
                    `Jacket & Shielding: ${jack}`,
                    `Bend Durability: 25,000+ Tested 90° Bends`,
                    `Warranty: 1 Year Replacement Warranty`
                ];

            } else if (currentProductType === 'clothing') {
                const sizes = getActiveChipsInContainer('clothingSizesContainer');
                const colors = getActiveChipsInContainer('clothingColorsContainer');
                const fabric = document.getElementById('clothing_fabric')?.value.trim() || '100% Combed Cotton';
                const gsm = document.getElementById('clothing_gsm')?.value || '240 GSM';
                const fit = document.getElementById('clothing_fit')?.value || 'Relaxed Fit';

                compiledSizes = sizes.length > 0 ? sizes : ['S', 'M', 'L', 'XL'];
                compiledSpecs = [
                    `Fabric Composition: ${fabric}`,
                    `Fabric Weight (Thickness): ${gsm}`,
                    `Fit Style: ${fit}`,
                    `Available Colors: ${colors.join(', ') || 'Pitch Black, Heather Gray'}`,
                    `Pre-Shrunk: Yes (Less than 2% shrinkage)`,
                    `Care Instructions: Machine wash cold inside-out, tumble dry low`
                ];

            } else if (currentProductType === 'phone') {
                const variants = getActiveChipsInContainer('phoneVariantsContainer');
                const colors = getActiveChipsInContainer('phoneColorsContainer');
                const cpu = document.getElementById('phone_cpu')?.value.trim() || 'Snapdragon 8 Gen 3 (4nm)';
                const display = document.getElementById('phone_display')?.value.trim() || '6.8" 120Hz LTPO AMOLED';
                const battery = document.getElementById('phone_battery')?.value.trim() || '5,000 mAh 45W';
                const camera = document.getElementById('phone_camera')?.value.trim() || '200MP Main + 50MP + 12MP';

                // Combine first variant and colors or variants directly
                if (variants.length > 0 && colors.length > 0) {
                    variants.forEach(v => {
                        colors.forEach(c => compiledSizes.push(`${v} ${c}`));
                    });
                } else if (variants.length > 0) {
                    compiledSizes = variants;
                } else {
                    compiledSizes = ['12GB/256GB Titanium Black', '12GB/512GB Natural Titanium'];
                }

                compiledSpecs = [
                    `Processor / SoC: ${cpu}`,
                    `Display Screen: ${display}`,
                    `Battery & Charging: ${battery}`,
                    `Rear Camera System: ${camera}`,
                    `Water & Dust Resistance: IP68 Certified (1.5m submerged 30 mins)`,
                    `Operating System: Android 15 with Generative AI Suite`
                ];

            } else if (currentProductType === 'laptop') {
                const cpu = document.getElementById('laptop_cpu')?.value.trim() || 'Intel Core i7-14700HX';
                const gpu = document.getElementById('laptop_gpu')?.value.trim() || 'NVIDIA RTX 4070 8GB';
                const variants = getActiveChipsInContainer('laptopVariantsContainer');
                const display = document.getElementById('laptop_display')?.value.trim() || '16" QHD+ 240Hz';

                compiledSizes = variants.length > 0 ? variants : ['16GB / 1TB', '32GB / 1TB'];
                compiledSpecs = [
                    `Processor (CPU): ${cpu}`,
                    `Dedicated Graphics (GPU): ${gpu}`,
                    `Display Screen: ${display}`,
                    `Battery Pack: 90Wh High-Capacity Lithium-Polymer`,
                    `Wireless Connectivity: Wi-Fi 7 + Bluetooth 5.4`,
                    `Operating System: Windows 11 Home 64-bit Genuine`
                ];

            } else if (currentProductType === 'footwear') {
                const shoeSizes = getActiveChipsInContainer('shoeSizesContainer');
                const upper = document.getElementById('shoe_upper')?.value.trim() || 'Engineered Mesh';
                const sole = document.getElementById('shoe_sole')?.value.trim() || 'Nitrogen Superfoam + Carbon Plate';

                compiledSizes = shoeSizes.length > 0 ? shoeSizes : ['EU 40', 'EU 41', 'EU 42', 'EU 43'];
                compiledSpecs = [
                    `Upper Mesh Material: ${upper}`,
                    `Midsole Technology: ${sole}`,
                    `Outsole: Continental™ High-Abrasion Wet Traction Rubber`,
                    `Heel-to-Toe Drop: 8mm Performance Offset`,
                    `Shoe Weight: 245g (Per shoe, Size 42)`
                ];

            } else if (currentProductType === 'audio') {
                const type = document.getElementById('audio_type')?.value || 'Over-Ear Wireless';
                const anc = document.getElementById('audio_anc')?.value || 'Hybrid ANC (-42dB)';
                const batt = document.getElementById('audio_battery')?.value.trim() || '45 Hours';

                compiledSizes = ['Standard Wireless Edition', 'Pro Studio ANC Edition'];
                compiledSpecs = [
                    `Form Factor: ${type}`,
                    `Active Noise Cancellation: ${anc}`,
                    `Battery Playtime: ${batt}`,
                    `Acoustic Driver: 40mm Custom High-Res Neodymium Driver`,
                    `Codecs Supported: LDAC, AAC, SBC (Bluetooth 5.3 + 3.5mm Aux)`,
                    `Microphone Array: 4-Mic Beamforming with Clear Voice AI`
                ];
            }

            sizesInput.value = compiledSizes.join(', ');
            specTextarea.value = compiledSpecs.join('\n');
            parseSpecsFromTextarea();
        }

        // Attach change listeners to all dedicated inputs
        dedicatedInputs.forEach(input => {
            input.addEventListener('input', compileDedicatedAttributes);
            input.addEventListener('change', compileDedicatedAttributes);
        });

        // Category input changes can also auto-switch type
        if (catInput) {
            catInput.addEventListener('input', function() {
                const v = this.value.toLowerCase();
                if (v.includes('cable') || v.includes('wire') || v.includes('charg')) switchProductType('wire');
                else if (v.includes('cloth') || v.includes('fashion') || v.includes('apparel') || v.includes('shirt')) switchProductType('clothing');
                else if (v.includes('phone') || v.includes('smart') || v.includes('gadget') || v.includes('mobile')) switchProductType('phone');
                else if (v.includes('laptop') || v.includes('computer') || v.includes('pc')) switchProductType('laptop');
                else if (v.includes('shoe') || v.includes('footwear') || v.includes('sneaker')) switchProductType('footwear');
                else if (v.includes('audio') || v.includes('headphone') || v.includes('sound')) switchProductType('audio');
            });
        }

        const specTableContainer = document.getElementById('specTableContainer');
        const specTextarea = document.getElementById('specifications');
        const specRawContainer = document.getElementById('specRawContainer');
        const specRawToggleBtn = document.getElementById('specRawToggleBtn');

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

        // Initialize dedicated fields and spec table on load
        compileDedicatedAttributes();
    });
</script>
@endpush
