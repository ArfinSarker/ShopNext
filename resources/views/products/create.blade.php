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

                <!-- Section 4: Specifications, Variations & Descriptions -->
                <div class="border-b border-slate-100 pb-7 mb-7">
                    <div class="flex items-center gap-2 mb-1">
                        <span class="w-7 h-7 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center font-bold text-xs">04</span>
                        <h2 class="text-base font-black text-slate-900 font-display">
                            Descriptions &amp; Customer Variants
                        </h2>
                    </div>
                    <p class="text-xs text-slate-500 mb-5 ml-9">Highlights, size variations, and technical specification sheet</p>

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

                    <!-- Available Sizes / Variations -->
                    <div class="mb-4">
                        <label for="sizes" class="block text-xs font-bold text-slate-700 mb-1.5">
                            Available Sizes / Variations (Comma separated)
                        </label>
                        <input 
                            type="text" 
                            name="sizes" 
                            id="sizes" 
                            value="{{ old('sizes') }}" 
                            placeholder="e.g. S, M, L, XL or 256GB Titanium, 512GB Black"
                            class="w-full px-4 py-3 rounded-2xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-indigo-600 focus:outline-none focus:ring-2 focus:ring-indigo-600/20 text-sm font-semibold transition"
                        >
                        <p class="text-[11px] text-slate-400 mt-1">Customers will be able to select their preferred variant before adding to cart.</p>
                    </div>

                    <!-- Specifications (Key: Value) -->
                    <div class="mb-4">
                        <label for="specifications" class="block text-xs font-bold text-slate-700 mb-1.5">
                            Technical Specifications (One per line as Key: Value)
                        </label>
                        <textarea 
                            name="specifications" 
                            id="specifications" 
                            rows="3" 
                            placeholder="Brand: Sony&#10;Battery Life: 30 Hours&#10;Connectivity: Bluetooth 5.2, 3.5mm Jack&#10;Warranty: 1 Year Official Replacement"
                            class="w-full px-4 py-3 rounded-2xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-indigo-600 focus:outline-none focus:ring-2 focus:ring-indigo-600/20 text-sm font-mono text-xs transition"
                        >{{ old('specifications') }}</textarea>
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
    });
</script>
@endpush
