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
            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                Edit Product Listing
            </h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">
                Update product information, stock levels, and technical attributes
            </p>
        </div>

        <div class="flex items-center gap-2">
            <a href="{{ route('products.show', $product) }}" class="px-4 py-2 rounded-xl bg-slate-200 hover:bg-slate-300 text-slate-800 font-bold text-xs sm:text-sm transition flex items-center gap-1.5">
                <svg class="w-4 h-4 inline-block mr-1 -mt-0.5" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" /></svg>View Product
            </a>
        </div>
    </div>

    <!-- Main Form -->
    <div class="max-w-4xl mx-auto bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-sm">
        <form action="{{ route('seller.products.update', $product) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <!-- Basic Information -->
            <div class="border-b border-slate-100 pb-6 mb-6">
                <h2 class="text-base font-extrabold text-slate-900 mb-4 flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-indigo-600"></span>
                    Basic Information
                </h2>

                <div class="mb-4">
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Product Title *</label>
                    <input type="text" name="name" value="{{ old('name', $product->name) }}" required class="w-full px-4 py-3 rounded-2xl bg-slate-50 border border-slate-200 text-sm font-semibold focus:ring-2 focus:ring-indigo-500 outline-none">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Category *</label>
                        <select name="category" required class="w-full px-4 py-3 rounded-2xl bg-slate-50 border border-slate-200 text-sm font-bold text-slate-700 focus:ring-2 focus:ring-indigo-500 outline-none">
                            @foreach($categories as $cat)
                                @php $cName = is_object($cat) ? $cat->name : $cat; @endphp
                                <option value="{{ $cName }}" {{ old('category', $product->category) === $cName ? 'selected' : '' }}>{{ $cName }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">SKU / Product Code</label>
                        <input type="text" name="sku" value="{{ old('sku', $product->sku) }}" class="w-full px-4 py-3 rounded-2xl bg-slate-50 border border-slate-200 text-sm font-mono focus:ring-2 focus:ring-indigo-500 outline-none">
                    </div>
                </div>
            </div>

            <!-- Pricing & Inventory -->
            <div class="border-b border-slate-100 pb-6 mb-6">
                <h2 class="text-base font-extrabold text-slate-900 mb-4 flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-emerald-600"></span>
                    Pricing &amp; Inventory
                </h2>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Selling Price (৳) *</label>
                        <input type="number" step="0.01" name="price" value="{{ old('price', $product->price) }}" required class="w-full px-4 py-3 rounded-2xl bg-slate-50 border border-slate-200 text-sm font-extrabold text-slate-900 focus:ring-2 focus:ring-indigo-500 outline-none">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Original / Strikethrough Price (৳)</label>
                        <input type="number" step="0.01" name="original_price" value="{{ old('original_price', $product->original_price) }}" class="w-full px-4 py-3 rounded-2xl bg-slate-50 border border-slate-200 text-sm focus:ring-2 focus:ring-indigo-500 outline-none">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Cost / Purchase Price (৳)</label>
                        <input type="number" step="0.01" name="cost_price" value="{{ old('cost_price', $product->cost_price) }}" class="w-full px-4 py-3 rounded-2xl bg-slate-50 border border-slate-200 text-sm font-bold text-slate-700 focus:ring-2 focus:ring-indigo-500 outline-none">
                        <p class="text-[10px] text-slate-400 mt-1">Used to calculate seller estimated profit/loss.</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Stock Quantity *</label>
                        <input type="number" min="0" name="stock" value="{{ old('stock', $product->stock) }}" required class="w-full px-4 py-3 rounded-2xl bg-slate-50 border border-slate-200 text-sm font-bold focus:ring-2 focus:ring-indigo-500 outline-none">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Unit *</label>
                        <select name="unit" class="w-full px-4 py-3 rounded-2xl bg-slate-50 border border-slate-200 text-sm font-bold text-slate-700 focus:ring-2 focus:ring-indigo-500 outline-none">
                            <option value="piece" {{ old('unit', $product->unit) == 'piece' ? 'selected' : '' }}>Piece</option>
                            <option value="kg" {{ old('unit', $product->unit) == 'kg' ? 'selected' : '' }}>Kilogram</option>
                            <option value="box" {{ old('unit', $product->unit) == 'box' ? 'selected' : '' }}>Box</option>
                            <option value="pair" {{ old('unit', $product->unit) == 'pair' ? 'selected' : '' }}>Pair</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Media, Sizes & Specs -->
            <div class="border-b border-slate-100 pb-6 mb-6">
                <h2 class="text-base font-extrabold text-slate-900 mb-4 flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-purple-600"></span>
                    Media &amp; Gallery Images
                </h2>

                <!-- Current Images Preview -->
                @if(!empty($product->all_images))
                    <div class="mb-4">
                        <label class="block text-xs font-bold text-slate-700 mb-2">Current Gallery Images</label>
                        <div class="flex items-center gap-2.5 overflow-x-auto pb-2">
                            @foreach($product->all_images as $cIdx => $cImg)
                                <div class="relative w-16 h-16 rounded-xl overflow-hidden border-2 border-slate-200 shrink-0">
                                    <img src="{{ $cImg }}" class="w-full h-full object-cover">
                                    <span class="absolute bottom-0 inset-x-0 bg-slate-900/80 text-white text-[8px] font-bold text-center py-0.5">
                                        {{ $cIdx === 0 ? 'Primary' : '#' . ($cIdx + 1) }}
                                    </span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- Upload New Images -->
                <div class="mb-4">
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Upload New Images (Device)</label>
                    <input type="file" name="image_files[]" multiple accept="image/*" class="w-full px-4 py-2.5 rounded-2xl bg-slate-50 border border-slate-200 text-xs text-slate-600 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 cursor-pointer">
                    <p class="text-[11px] text-slate-400 mt-1">Upload 1 or multiple new images to replace or update the catalog gallery.</p>
                </div>

                <div class="mb-4">
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Primary Image URL</label>
                    <input type="text" name="image_url" value="{{ old('image_url', $product->image_url) }}" class="w-full px-4 py-3 rounded-2xl bg-slate-50 border border-slate-200 text-xs font-mono focus:ring-2 focus:ring-indigo-500 outline-none">
                </div>

                <div class="mb-4">
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Additional Gallery URLs (One per line or comma-separated)</label>
                    <textarea name="gallery_urls" rows="2" placeholder="https://example.com/photo2.jpg&#10;https://example.com/photo3.jpg" class="w-full px-4 py-3 rounded-2xl bg-slate-50 border border-slate-200 text-xs font-mono focus:ring-2 focus:ring-indigo-500 outline-none">{{ old('gallery_urls', is_array($product->images) && count($product->images) > 1 ? implode("\n", array_slice($product->images, 1)) : '') }}</textarea>
                </div>

                <div class="mb-4">
                    <div class="flex items-center justify-between mb-1.5">
                        <label class="block text-xs font-bold text-slate-700">Available Sizes / Variations (Comma separated)</label>
                        <span class="text-[10px] text-slate-400">e.g. 1m Black, 2m Black or S, M, L, XL</span>
                    </div>
                    <div class="flex flex-wrap gap-1 mb-2 text-[11px]">
                        <span class="text-slate-400 font-bold mr-1">Quick Add:</span>
                        <button type="button" onclick="appendEditVariant('Black')" class="px-2 py-0.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold cursor-pointer">⚫ Black</button>
                        <button type="button" onclick="appendEditVariant('White')" class="px-2 py-0.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold cursor-pointer">⚪ White</button>
                        <button type="button" onclick="appendEditVariant('1 Meter')" class="px-2 py-0.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold cursor-pointer">1m</button>
                        <button type="button" onclick="appendEditVariant('2 Meters')" class="px-2 py-0.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold cursor-pointer">2m</button>
                        <button type="button" onclick="appendEditVariant('128GB')" class="px-2 py-0.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold cursor-pointer">128GB</button>
                        <button type="button" onclick="appendEditVariant('256GB')" class="px-2 py-0.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold cursor-pointer">256GB</button>
                    </div>
                    <input type="text" name="sizes" id="edit_sizes" value="{{ old('sizes', $product->sizes) }}" placeholder="e.g. S, M, L, XL" class="w-full px-4 py-3 rounded-2xl bg-slate-50 border border-slate-200 text-sm focus:ring-2 focus:ring-indigo-500 outline-none">
                </div>

                <div class="mb-4">
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Specifications (Key: Value per line)</label>
                    <textarea name="specifications" rows="4" placeholder="Length: 2 Meters&#10;Wire Gauge: 16 AWG&#10;Material: Oxygen-Free Copper" class="w-full px-4 py-3 rounded-2xl bg-slate-50 border border-slate-200 text-xs font-mono focus:ring-2 focus:ring-indigo-500 outline-none">{{ old('specifications', $product->specifications) }}</textarea>
                </div>

                <div class="mb-4">
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Short Summary (Max 255 chars)</label>
                    <input type="text" name="short_description" value="{{ old('short_description', $product->short_description) }}" class="w-full px-4 py-3 rounded-2xl bg-slate-50 border border-slate-200 text-sm focus:ring-2 focus:ring-indigo-500 outline-none">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Full Description</label>
                    <textarea name="description" rows="4" class="w-full px-4 py-3 rounded-2xl bg-slate-50 border border-slate-200 text-sm focus:ring-2 focus:ring-indigo-500 outline-none">{{ old('description', $product->description) }}</textarea>
                </div>
            </div>

            <!-- Publishing Status -->
            <div class="mb-8">
                <h2 class="text-base font-extrabold text-slate-900 mb-4 flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-amber-500"></span>
                    Publishing Status
                </h2>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Status *</label>
                        <select name="status" class="w-full px-4 py-3 rounded-2xl bg-slate-50 border border-slate-200 text-sm font-bold text-slate-700 focus:ring-2 focus:ring-indigo-500 outline-none">
                            <option value="active" {{ old('status', $product->status) == 'active' ? 'selected' : '' }}>Active (Visible on Storefront)</option>
                            <option value="draft" {{ old('status', $product->status) == 'draft' ? 'selected' : '' }}>Draft (Private)</option>
                            <option value="out_of_stock" {{ old('status', $product->status) == 'out_of_stock' ? 'selected' : '' }}>Out of Stock</option>
                        </select>
                    </div>

                    <div class="flex items-center pt-6">
                        <label class="flex items-center gap-3 cursor-pointer">
                            <input type="checkbox" name="is_featured" value="1" {{ old('is_featured', $product->is_featured) ? 'checked' : '' }} class="w-5 h-5 rounded-lg text-indigo-600 focus:ring-indigo-500 border-slate-300">
                            <span class="text-xs font-bold text-slate-800">Feature this product on homepage</span>
                        </label>
                    </div>
                </div>
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                <a href="{{ route('products.show', $product) }}" class="px-5 py-3 rounded-2xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition">
                    Cancel
                </a>
                <button type="submit" class="px-6 py-3 rounded-2xl bg-indigo-600 hover:bg-indigo-700 text-white font-extrabold text-sm shadow-md transition">
                    Save Changes
                </button>
            </div>
        </form>
    </div>

</div>
@endsection

@push('scripts')
<script>
    function appendEditVariant(chip) {
        const input = document.getElementById('edit_sizes');
        if (!input) return;
        let arr = input.value.split(',').map(s => s.trim()).filter(Boolean);
        if (!arr.includes(chip)) {
            arr.push(chip);
            input.value = arr.join(', ');
        }
    }
</script>
@endpush
