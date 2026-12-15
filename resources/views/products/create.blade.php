@extends('layouts.app')

@section('title', 'Add New Product Listing - ShopNext Merchant Center')

@section('content')
<div class="w-full pb-16">

    @if(auth()->check() && (auth()->user()->isSeller() || auth()->user()->isAdmin()))
        @include('partials.seller-nav')
    @endif

    {{-- ── Page Header ── --}}
    <div class="mb-8 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <nav class="flex items-center gap-1.5 text-xs font-medium text-slate-400 mb-2.5">
                <a href="{{ route('home') }}" class="hover:text-indigo-600 transition-colors">Home</a>
                <svg class="w-3 h-3 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/></svg>
                <a href="{{ route('seller.dashboard') }}" class="hover:text-indigo-600 transition-colors">Merchant Center</a>
                <svg class="w-3 h-3 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/></svg>
                <a href="{{ route('products.index', ['scope' => 'my']) }}" class="hover:text-indigo-600 transition-colors">Inventory</a>
                <svg class="w-3 h-3 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/></svg>
                <span class="text-slate-700 font-semibold">Add Product</span>
            </nav>
            <div class="flex items-center gap-3">
                <div class="w-11 h-11 rounded-2xl bg-indigo-600 text-white flex items-center justify-center shadow-lg shadow-indigo-600/25 shrink-0">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                    </svg>
                </div>
                <div>
                    <h1 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight leading-tight">Add New Product Listing</h1>
                    <p class="text-xs text-slate-500 mt-0.5">Configure pricing, media gallery, inventory stock, and technical specs.</p>
                </div>
            </div>
        </div>
        <a href="{{ route('products.index', ['scope' => 'my']) }}" class="inline-flex items-center gap-2 h-10 px-4 rounded-xl bg-white hover:bg-slate-50 text-slate-700 font-semibold text-sm transition border border-slate-200 shadow-sm self-start sm:self-center">
            <svg class="w-4 h-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
            </svg>
            Back to Inventory
        </a>
    </div>

    {{-- ── Validation Errors ── --}}
    @if(isset($errors) && $errors->any())
        <div class="mb-6 p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-sm shadow-sm">
            <div class="flex items-center gap-2 font-bold mb-2">
                <svg class="w-4 h-4 text-rose-500 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
                </svg>
                Please fix the following issues:
            </div>
            <ul class="list-disc list-inside space-y-1 text-rose-700 text-xs font-medium ml-1">
                @foreach($errors->all() as $err)<li>{{ $err }}</li>@endforeach
            </ul>
        </div>
    @endif

    {{-- ── Main 8+4 Grid ── --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-7 items-start">

        {{-- LEFT: 8-col form --}}
        <div class="lg:col-span-8 space-y-5">
        <form action="{{ route('seller.products.store') }}" method="POST" id="productForm" enctype="multipart/form-data">
            @csrf

            {{-- Card 1: General Information --}}
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm">
                <div class="flex items-center gap-3 px-6 py-4 border-b border-slate-100">
                    <div class="w-9 h-9 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z" />
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-sm font-bold text-slate-900">General Information</h2>
                        <p class="text-[11px] text-slate-400">Title, category and barcode identifier</p>
                    </div>
                </div>
                <div class="p-6 space-y-5">
                    <div>
                        <label for="name" class="block text-xs font-semibold text-slate-700 mb-1.5">Product Title <span class="text-rose-500">*</span></label>
                        <input type="text" name="name" id="name" value="{{ old('name') }}"
                            placeholder="e.g. Sony WH-1000XM5 Wireless Noise-Canceling Headphones"
                            required
                            class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border @error('name') border-rose-400 @else border-slate-200 @enderror focus:bg-white focus:border-indigo-500 focus:outline-none focus:ring-3 focus:ring-indigo-500/15 text-sm font-medium transition placeholder:text-slate-400 placeholder:font-normal">
                        @error('name')<p class="text-xs text-rose-600 mt-1 font-medium">{{ $message }}</p>@enderror
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <div class="flex items-center justify-between min-h-6 mb-1.5">
                                <label for="category" class="text-xs font-semibold text-slate-700">Category <span class="text-rose-500">*</span></label>
                                <button type="button" onclick="document.getElementById('quick-add-category-modal').classList.remove('hidden')"
                                    class="inline-flex items-center gap-1 h-6 px-2.5 rounded-lg bg-indigo-50 hover:bg-indigo-100 text-[11px] font-bold text-indigo-600 transition cursor-pointer">
                                    <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                                    New Category
                                </button>
                            </div>
                            <div class="relative">
                                <select name="category" id="category" required
                                    class="w-full h-[42px] pl-4 pr-10 rounded-xl bg-slate-50 border @error('category') border-rose-400 @else border-slate-200 @enderror focus:bg-white focus:border-indigo-500 focus:outline-none focus:ring-3 focus:ring-indigo-500/15 text-sm font-medium text-slate-800 cursor-pointer appearance-none transition">
                                    <option value="" disabled {{ old('category') ? '' : 'selected' }}>Select Department...</option>
                                    @foreach($categories as $cat)
                                        @php $cName = is_object($cat) ? $cat->name : $cat; $cIcon = is_object($cat) && !empty($cat->icon) ? $cat->icon : '📦'; @endphp
                                        <option value="{{ $cName }}" {{ old('category') === $cName ? 'selected' : '' }}>{{ $cIcon }} {{ $cName }}</option>
                                    @endforeach
                                </select>
                                <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3.5 text-slate-400">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"/></svg>
                                </div>
                            </div>
                            @error('category')<p class="text-xs text-rose-600 mt-1 font-medium">{{ $message }}</p>@enderror
                        </div>

                        <div>
                            <div class="flex items-center justify-between min-h-6 mb-1.5">
                                <label for="sku" class="text-xs font-semibold text-slate-700">SKU / Barcode</label>
                                <span class="text-[10px] text-slate-400">Leave blank for auto-SKU</span>
                            </div>
                            <input type="text" name="sku" id="sku" value="{{ old('sku') }}" placeholder="e.g. SN-SNY-002"
                                class="w-full h-[42px] px-4 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-indigo-500 focus:outline-none focus:ring-3 focus:ring-indigo-500/15 text-sm font-mono font-bold uppercase tracking-wider transition placeholder:normal-case placeholder:font-sans placeholder:text-slate-400">
                            @error('sku')<p class="text-xs text-rose-600 mt-1 font-medium">{{ $message }}</p>@enderror
                        </div>
                    </div>
                </div>
            </div>

            {{-- Card 2: Product Media & Gallery --}}
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="flex items-center justify-between px-6 py-4 border-b border-slate-100">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-violet-500 to-purple-600 text-white flex items-center justify-center shrink-0 shadow-sm shadow-purple-500/30">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" />
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-sm font-bold text-slate-900">Product Media &amp; Gallery</h2>
                            <p class="text-[11px] text-slate-400">Upload high-resolution photos. First photo is the cover.</p>
                        </div>
                    </div>
                    <span class="text-[11px] font-semibold text-violet-600 bg-violet-50 px-2.5 py-1 rounded-full border border-violet-200/60">Up to 50MB / photo</span>
                </div>

                <div class="p-6">
                    <input type="file" name="image_files[]" id="imageFilesInput" multiple accept="image/*" class="hidden">
                    <input type="file" id="imageFilesInputAdd" multiple accept="image/*" class="hidden">

                    <div id="dropzone" class="relative border-2 border-dashed border-slate-200 hover:border-violet-400 rounded-xl transition-all duration-200 bg-slate-50 hover:bg-violet-50/30 group">
                        <label for="imageFilesInput" id="dropzoneEmptyState"
                            class="flex flex-col items-center justify-center py-12 text-center cursor-pointer select-none px-4">
                            <div class="w-16 h-16 mx-auto rounded-2xl bg-violet-100 text-violet-500 flex items-center justify-center mb-4 group-hover:scale-105 group-hover:bg-violet-600 group-hover:text-white transition-all duration-200">
                                <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 16.5V9.75m0 0l3 3m-3-3l-3 3M6.75 19.5a4.5 4.5 0 01-1.41-8.775 5.25 5.25 0 0110.233-2.33 3 3 0 013.758 3.848A3.752 3.752 0 0118 19.5H6.75z" />
                                </svg>
                            </div>
                            <p class="text-sm font-semibold text-slate-700 mb-1">
                                Drag &amp; drop product photos, or <span class="text-violet-600 underline underline-offset-2 cursor-pointer">browse files</span>
                            </p>
                            <p class="text-xs text-slate-400">Supports JPG, PNG, WebP, GIF, AVIF &bull; Select one or multiple images</p>
                        </label>

                        <div id="filePreviewContainer" class="hidden p-4">
                            <div class="flex items-center justify-between gap-2 mb-3">
                                <div class="flex items-center gap-2">
                                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse flex-shrink-0"></span>
                                    <span class="text-xs font-bold text-slate-800">Selected (<span id="selectedFileCount">0</span>)</span>
                                    <span class="text-[11px] text-slate-400 hidden sm:inline">&bull; 1st photo is Cover</span>
                                </div>
                                <div class="flex items-center gap-1.5">
                                    <button type="button" onclick="scrollUploadCarousel(-1)" title="Scroll Left"
                                        class="w-7 h-7 rounded-lg bg-white border border-slate-200 hover:bg-slate-50 active:scale-95 text-slate-500 flex items-center justify-center transition shadow-sm cursor-pointer">
                                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5"/></svg>
                                    </button>
                                    <button type="button" onclick="scrollUploadCarousel(1)" title="Scroll Right"
                                        class="w-7 h-7 rounded-lg bg-white border border-slate-200 hover:bg-slate-50 active:scale-95 text-slate-500 flex items-center justify-center transition shadow-sm cursor-pointer">
                                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/></svg>
                                    </button>
                                    <label for="imageFilesInputAdd"
                                        class="inline-flex items-center gap-1 h-7 px-2.5 text-xs font-semibold text-violet-600 bg-violet-50 hover:bg-violet-100 border border-violet-200 rounded-lg transition cursor-pointer">
                                        <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                                        Add More
                                    </label>
                                    <button type="button" onclick="clearSelectedFiles()"
                                        class="h-7 px-2.5 text-xs font-semibold text-rose-500 hover:bg-rose-50 rounded-lg transition cursor-pointer border border-transparent hover:border-rose-100">
                                        Remove all
                                    </button>
                                </div>
                            </div>

                            <div id="filePreviewCarousel" class="flex items-center gap-3 overflow-x-auto py-1 px-0.5 scroll-smooth" style="scroll-snap-type: x mandatory;">
                                <div id="filePreviewGrid" class="flex items-center gap-3"></div>
                                <label for="imageFilesInputAdd"
                                    class="w-28 h-28 sm:w-32 sm:h-32 shrink-0 rounded-xl border-2 border-dashed border-violet-300 hover:border-violet-500 bg-white hover:bg-violet-50/50 flex flex-col items-center justify-center cursor-pointer transition group/add"
                                    title="Add more photos" style="scroll-snap-align: start;">
                                    <div class="w-9 h-9 rounded-full bg-violet-100 flex items-center justify-center group-hover/add:scale-110 group-hover/add:bg-violet-600 group-hover/add:text-white text-violet-500 transition">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                                    </div>
                                    <span class="text-[11px] font-semibold mt-1.5 text-slate-400 group-hover/add:text-violet-600">Add Photos</span>
                                </label>
                            </div>

                            <p class="mt-3 pt-3 border-t border-slate-100 text-[11px] text-slate-400">
                                💡 Click <strong>Set Cover</strong> on any photo to make it primary &bull; Click <strong class="text-rose-500">✕</strong> to remove
                            </p>
                        </div>
                    </div>

                    @error('image_files')<p class="text-xs text-rose-600 mt-2 font-medium">{{ $message }}</p>@enderror
                    @error('image_files.*')<p class="text-xs text-rose-600 mt-2 font-medium">{{ $message }}</p>@enderror

                    <div class="mt-4 rounded-xl border border-slate-200 overflow-hidden">
                        <button type="button" onclick="toggleUrlSection()"
                            class="w-full flex items-center justify-between px-4 py-3 text-xs font-medium text-slate-500 hover:text-slate-800 hover:bg-slate-50 transition cursor-pointer text-left">
                            <span class="flex items-center gap-2">
                                <svg class="w-3.5 h-3.5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M13.19 8.688a4.5 4.5 0 011.242 7.244l-4.5 4.5a4.5 4.5 0 01-6.364-6.364l1.757-1.757m13.35-.622l1.757-1.757a4.5 4.5 0 00-6.364-6.364l-4.5 4.5a4.5 4.5 0 001.242 7.244"/></svg>
                                Paste image web links or CDN URLs instead
                            </span>
                            <span id="urlChevron" class="text-slate-400 text-xs">▼</span>
                        </button>
                        <div id="urlSectionBody" class="hidden p-4 border-t border-slate-100 bg-slate-50 space-y-3">
                            <div>
                                <label for="image_url" class="block text-[11px] font-semibold text-slate-600 mb-1">Primary Image URL</label>
                                <input type="text" name="image_url" id="image_url" value="{{ old('image_url') }}"
                                    placeholder="https://example.com/images/product.jpg"
                                    class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-slate-200 text-xs font-mono focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/10 transition">
                            </div>
                            <div>
                                <label for="gallery_urls" class="block text-[11px] font-semibold text-slate-600 mb-1">Additional Gallery URLs (One per line)</label>
                                <textarea name="gallery_urls" id="gallery_urls" rows="2"
                                    placeholder="https://example.com/images/angle-2.jpg&#10;https://example.com/images/angle-3.jpg"
                                    class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-slate-200 text-xs font-mono focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/10 transition">{{ old('gallery_urls') }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Card 3: Pricing & Inventory --}}
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm">
                <div class="flex items-center gap-3 px-6 py-4 border-b border-slate-100">
                    <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-emerald-400 to-teal-500 text-white flex items-center justify-center shrink-0 shadow-sm shadow-emerald-500/25">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818l.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-sm font-bold text-slate-900">Pricing &amp; Warehouse Stock</h2>
                        <p class="text-[11px] text-slate-400">Retail price, compare-at price, cost, and inventory</p>
                    </div>
                </div>
                <div class="p-6 space-y-5">
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 items-start">
                        <div>
                            <div class="h-6 flex items-center justify-between gap-2 mb-1.5">
                                <label for="price" class="text-xs font-semibold text-slate-700 whitespace-nowrap">Selling Price (&#2547;) <span class="text-rose-500">*</span></label>
                            </div>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center font-black text-slate-400 text-sm pointer-events-none">&#2547;</span>
                                <input type="number" step="0.01" min="0" name="price" id="price" value="{{ old('price') }}" placeholder="2450.00" required
                                    class="w-full h-11 pl-8 pr-4 rounded-xl bg-slate-50 border @error('price') border-rose-400 @else border-slate-200 @enderror focus:bg-white focus:border-indigo-500 focus:outline-none focus:ring-3 focus:ring-indigo-500/15 text-base font-black text-slate-900 transition">
                            </div>
                            @error('price')<p class="text-xs text-rose-600 mt-1 font-medium">{{ $message }}</p>@enderror
                        </div>

                        <div>
                            <div class="h-6 flex items-center justify-between gap-2 mb-1.5">
                                <label for="original_price" class="text-xs font-semibold text-slate-700 whitespace-nowrap">Compare-at (&#2547;)</label>
                            </div>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center font-bold text-slate-400 text-sm pointer-events-none">&#2547;</span>
                                <input type="number" step="0.01" min="0" name="original_price" id="original_price" value="{{ old('original_price') }}" placeholder="2950.00"
                                    class="w-full h-11 pl-8 pr-4 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-indigo-500 focus:outline-none focus:ring-3 focus:ring-indigo-500/15 text-sm font-semibold text-slate-600 transition">
                            </div>
                            <div class="flex items-center justify-between gap-2 mt-1.5 min-h-[20px]">
                                <p class="text-[10px] text-slate-400 truncate">Strikethrough discount</p>
                                <span id="discountTagBadge" class="hidden text-[10px] font-bold text-rose-600 bg-rose-50 px-2 py-0.5 rounded-full border border-rose-200 whitespace-nowrap shrink-0">0% off</span>
                            </div>
                        </div>

                        <div>
                            <div class="h-6 flex items-center justify-between gap-2 mb-1.5">
                                <label for="cost_price" class="text-xs font-semibold text-slate-700 whitespace-nowrap">Cost per Item (&#2547;)</label>
                            </div>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center font-bold text-slate-400 text-sm pointer-events-none">&#2547;</span>
                                <input type="number" step="0.01" min="0" name="cost_price" id="cost_price" value="{{ old('cost_price') }}" placeholder="1800.00"
                                    class="w-full h-11 pl-8 pr-4 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-indigo-500 focus:outline-none focus:ring-3 focus:ring-indigo-500/15 text-sm font-semibold text-slate-700 transition">
                            </div>
                            <div class="flex items-center justify-between gap-2 mt-1.5 min-h-[20px]">
                                <p class="text-[10px] text-slate-400 truncate">Analytics only</p>
                                <span id="marginBadge" class="hidden text-[10px] font-bold text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded-full border border-emerald-200 whitespace-nowrap shrink-0">Margin: 0%</span>
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-4 border-t border-slate-100">
                        <div>
                            <label for="stock" class="block text-xs font-semibold text-slate-700 mb-1.5">Initial Stock <span class="text-rose-500">*</span></label>
                            <input type="number" min="0" name="stock" id="stock" value="{{ old('stock', 10) }}" required
                                class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border @error('stock') border-rose-400 @else border-slate-200 @enderror focus:bg-white focus:border-indigo-500 focus:outline-none focus:ring-3 focus:ring-indigo-500/15 text-sm font-black transition">
                            @error('stock')<p class="text-xs text-rose-600 mt-1 font-medium">{{ $message }}</p>@enderror
                        </div>

                        <div>
                            <label for="unit" class="block text-xs font-semibold text-slate-700 mb-1.5">Unit of Measure <span class="text-rose-500">*</span></label>
                            <div class="relative">
                                <select name="unit" id="unit"
                                    class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-indigo-500 focus:outline-none focus:ring-3 focus:ring-indigo-500/15 text-sm font-semibold text-slate-800 cursor-pointer appearance-none transition">
                                    <option value="piece" {{ old('unit') == 'piece' ? 'selected' : '' }}>Piece (pc)</option>
                                    <option value="box" {{ old('unit') == 'box' ? 'selected' : '' }}>Box / Pack</option>
                                    <option value="pair" {{ old('unit') == 'pair' ? 'selected' : '' }}>Pair</option>
                                    <option value="kg" {{ old('unit') == 'kg' ? 'selected' : '' }}>Kilogram (kg)</option>
                                    <option value="jar" {{ old('unit') == 'jar' ? 'selected' : '' }}>Jar / Bottle</option>
                                    <option value="set" {{ old('unit') == 'set' ? 'selected' : '' }}>Set</option>
                                </select>
                                <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3.5 text-slate-400">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"/></svg>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Card 4: Colors & Variants --}}
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm">
                <div class="flex items-center gap-3 px-6 py-4 border-b border-slate-100">
                    <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-amber-400 to-orange-500 text-white flex items-center justify-center shrink-0 shadow-sm shadow-amber-500/25">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9.53 16.122a3 3 0 00-5.78 1.128 2.25 2.25 0 01-2.4 2.245 4.5 4.5 0 008.4-2.245c0-.399-.078-.78-.22-1.128zm0 0a15.998 15.998 0 003.388-1.62m-5.043-.025a15.994 15.994 0 011.622-3.395m3.42 3.42a15.995 15.995 0 004.764-4.648l3.876-5.814a1.151 1.151 0 00-1.597-1.597L14.146 6.32a15.996 15.996 0 00-4.649 4.763m3.42 3.42a6.776 6.776 0 00-3.42-3.42" />
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-sm font-bold text-slate-900">Colors &amp; Option Variants</h2>
                        <p class="text-[11px] text-slate-400">Add colorways, sizes, and buyer-selectable options</p>
                    </div>
                </div>
                <div class="p-6 space-y-4">
                    <div class="p-4 rounded-xl bg-slate-50 border border-slate-200">
                        <div class="flex items-center justify-between mb-3">
                            <span class="text-xs font-semibold text-slate-700 flex items-center gap-1.5">
                                <span class="w-2 h-2 rounded-full bg-indigo-500"></span> Product Colorways
                            </span>
                            <button type="button" onclick="clearSelectedColors()" class="text-[11px] font-semibold text-slate-400 hover:text-rose-600 transition cursor-pointer">Clear</button>
                        </div>
                        <div class="flex flex-wrap gap-1.5 mb-3">
                            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider self-center mr-0.5">Quick:</span>
                            <button type="button" onclick="addColorChip('Black', '#0f172a')" class="h-7 px-2.5 rounded-lg bg-white border border-slate-200 hover:border-slate-700 text-slate-800 text-xs font-semibold flex items-center gap-1.5 transition cursor-pointer shadow-sm"><span class="w-2.5 h-2.5 rounded-full bg-slate-900"></span>Black</button>
                            <button type="button" onclick="addColorChip('White', '#ffffff')" class="h-7 px-2.5 rounded-lg bg-white border border-slate-200 hover:border-slate-700 text-slate-800 text-xs font-semibold flex items-center gap-1.5 transition cursor-pointer shadow-sm"><span class="w-2.5 h-2.5 rounded-full bg-white border border-slate-300"></span>White</button>
                            <button type="button" onclick="addColorChip('Gray', '#64748b')" class="h-7 px-2.5 rounded-lg bg-white border border-slate-200 hover:border-slate-700 text-slate-800 text-xs font-semibold flex items-center gap-1.5 transition cursor-pointer shadow-sm"><span class="w-2.5 h-2.5 rounded-full bg-slate-500"></span>Gray</button>
                            <button type="button" onclick="addColorChip('Navy Blue', '#1e3a8a')" class="h-7 px-2.5 rounded-lg bg-white border border-slate-200 hover:border-slate-700 text-slate-800 text-xs font-semibold flex items-center gap-1.5 transition cursor-pointer shadow-sm"><span class="w-2.5 h-2.5 rounded-full bg-blue-900"></span>Navy</button>
                            <button type="button" onclick="addColorChip('Crimson Red', '#dc2626')" class="h-7 px-2.5 rounded-lg bg-white border border-slate-200 hover:border-slate-700 text-slate-800 text-xs font-semibold flex items-center gap-1.5 transition cursor-pointer shadow-sm"><span class="w-2.5 h-2.5 rounded-full bg-red-600"></span>Red</button>
                            <button type="button" onclick="addColorChip('Olive Green', '#16a34a')" class="h-7 px-2.5 rounded-lg bg-white border border-slate-200 hover:border-slate-700 text-slate-800 text-xs font-semibold flex items-center gap-1.5 transition cursor-pointer shadow-sm"><span class="w-2.5 h-2.5 rounded-full bg-green-600"></span>Green</button>
                            <button type="button" onclick="addColorChip('Gold', '#eab308')" class="h-7 px-2.5 rounded-lg bg-white border border-slate-200 hover:border-slate-700 text-slate-800 text-xs font-semibold flex items-center gap-1.5 transition cursor-pointer shadow-sm"><span class="w-2.5 h-2.5 rounded-full bg-amber-400"></span>Gold</button>
                        </div>
                        <div class="flex items-center gap-2 mb-3">
                            <input type="text" id="customColorInput" placeholder="Custom color (e.g. Midnight Blue, Rose Gold)..."
                                class="h-9 flex-1 px-3 rounded-xl bg-white border border-slate-200 text-xs font-medium focus:border-indigo-500 outline-none transition placeholder:text-slate-400"
                                onkeydown="if(event.key==='Enter'){event.preventDefault();addCustomColorFromInput();}">
                            <button type="button" onclick="addCustomColorFromInput()" class="h-9 px-3 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold transition flex items-center gap-1 shrink-0 cursor-pointer">
                                <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg> Add
                            </button>
                        </div>
                        <div class="pt-3 border-t border-slate-200/60">
                            <div class="flex items-center justify-between mb-1.5">
                                <span class="text-[11px] font-semibold text-slate-500">Active Colors:</span>
                                <span id="colorCountBadge" class="text-[10px] text-slate-400 font-semibold">0 added</span>
                            </div>
                            <div id="activeColorsContainer" class="flex flex-wrap gap-1.5 min-h-6 items-center">
                                <span class="text-xs text-slate-400 italic" id="emptyColorsText">No colors added yet. Select above or type custom.</span>
                            </div>
                        </div>
                    </div>

                    <div class="p-4 rounded-xl bg-slate-50 border border-slate-200">
                        <div class="flex items-center justify-between mb-3">
                            <span class="text-xs font-semibold text-slate-700 flex items-center gap-1.5">
                                <span class="w-2 h-2 rounded-full bg-emerald-500"></span> Sizes &amp; Capacities
                            </span>
                            <button type="button" onclick="clearSelectedVariants()" class="text-[11px] font-semibold text-slate-400 hover:text-rose-600 transition cursor-pointer">Clear</button>
                        </div>
                        <div class="flex flex-wrap gap-1.5 mb-3">
                            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider self-center mr-0.5">Presets:</span>
                            <button type="button" onclick="loadVariantPreset('clothing')" class="h-7 px-2.5 rounded-lg bg-white border border-slate-200 hover:border-indigo-400 text-slate-700 text-xs font-semibold transition cursor-pointer shadow-sm">👕 S, M, L, XL, 2XL</button>
                            <button type="button" onclick="loadVariantPreset('tech')" class="h-7 px-2.5 rounded-lg bg-white border border-slate-200 hover:border-indigo-400 text-slate-700 text-xs font-semibold transition cursor-pointer shadow-sm">💾 128/256/512GB</button>
                            <button type="button" onclick="loadVariantPreset('shoes')" class="h-7 px-2.5 rounded-lg bg-white border border-slate-200 hover:border-indigo-400 text-slate-700 text-xs font-semibold transition cursor-pointer shadow-sm">👟 EU 40–44</button>
                        </div>
                        <div class="flex items-center gap-2 mb-3">
                            <input type="text" id="customVariantInput" placeholder="Custom option (e.g. 2 Meters, 500ml, XL)..."
                                class="h-9 flex-1 px-3 rounded-xl bg-white border border-slate-200 text-xs font-medium focus:border-indigo-500 outline-none transition placeholder:text-slate-400"
                                onkeydown="if(event.key==='Enter'){event.preventDefault();addCustomVariantFromInput();}">
                            <button type="button" onclick="addCustomVariantFromInput()" class="h-9 px-3 rounded-xl bg-slate-800 hover:bg-slate-900 text-white text-xs font-bold transition flex items-center gap-1 shrink-0 cursor-pointer">
                                <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg> Add
                            </button>
                        </div>
                        <div class="pt-3 border-t border-slate-200/60">
                            <div class="flex items-center justify-between mb-1.5">
                                <span class="text-[11px] font-semibold text-slate-500">Active Options:</span>
                                <span id="variantCountBadge" class="text-[10px] text-slate-400 font-semibold">0 added</span>
                            </div>
                            <div id="activeVariantsContainer" class="flex flex-wrap gap-1.5 min-h-6 items-center">
                                <span class="text-xs text-slate-400 italic" id="emptyVariantsText">No sizes or options added yet.</span>
                            </div>
                        </div>
                    </div>

                    <div>
                        <div class="flex items-center justify-between mb-1.5">
                            <label for="sizes" class="text-xs font-semibold text-slate-700">Customer-Selectable Buttons</label>
                            <span class="text-[10px] text-slate-400">Auto-synced or edit directly</span>
                        </div>
                        <input type="text" name="sizes" id="sizes" value="{{ old('sizes') }}"
                            placeholder="e.g. S, M, L, XL or 256GB Black, 512GB Silver"
                            class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-indigo-500 focus:outline-none focus:ring-3 focus:ring-indigo-500/15 text-xs font-medium text-slate-800 transition">
                    </div>
                </div>
            </div>

            {{-- Card 5: Description & Specs --}}
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm">
                <div class="flex items-center gap-3 px-6 py-4 border-b border-slate-100">
                    <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-sky-400 to-blue-500 text-white flex items-center justify-center shrink-0 shadow-sm shadow-sky-500/25">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-sm font-bold text-slate-900">Product Story &amp; Technical Specs</h2>
                        <p class="text-[11px] text-slate-400">Rich details and key specs boost buyer confidence</p>
                    </div>
                </div>
                <div class="p-6 space-y-5">
                    <div>
                        <label for="short_description" class="block text-xs font-semibold text-slate-700 mb-1.5">Short Highlights <span class="text-slate-400 font-normal">(max 255 chars)</span></label>
                        <input type="text" name="short_description" id="short_description" value="{{ old('short_description') }}"
                            placeholder="e.g. Industry-leading noise cancellation with 30-hour battery life."
                            maxlength="255"
                            class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-indigo-500 focus:outline-none focus:ring-3 focus:ring-indigo-500/15 text-sm font-medium transition placeholder:text-slate-400 placeholder:font-normal">
                    </div>

                    <div>
                        <label for="description" class="block text-xs font-semibold text-slate-700 mb-1.5">Full Product Description</label>
                        <textarea name="description" id="description" rows="4"
                            placeholder="Describe build materials, package contents, certifications, usage instructions..."
                            class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-indigo-500 focus:outline-none focus:ring-3 focus:ring-indigo-500/15 text-sm transition placeholder:text-slate-400 placeholder:font-normal">{{ old('description') }}</textarea>
                    </div>

                    <div class="pt-4 border-t border-slate-100">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-4">
                            <div>
                                <p class="text-xs font-bold text-slate-800">Technical Specifications</p>
                                <p class="text-[11px] text-slate-400">Add key parameters (Brand, Material, Warranty, etc.)</p>
                            </div>
                            <div class="flex items-center gap-2 self-start">
                                <div class="relative">
                                    <select onchange="loadSpecPreset(this.value); this.value='';"
                                        class="h-8 pl-3 pr-7 rounded-lg bg-slate-50 border border-slate-200 text-xs font-semibold text-slate-700 outline-none cursor-pointer hover:border-indigo-400 hover:bg-white transition appearance-none">
                                        <option value="" selected>💡 Presets…</option>
                                        <option value="electronics">📱 Electronics</option>
                                        <option value="apparel">👕 Apparel</option>
                                        <option value="general">📦 General</option>
                                        <option value="clear">🗑️ Clear All</option>
                                    </select>
                                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-2 text-slate-400">
                                        <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"/></svg>
                                    </div>
                                </div>
                                <button type="button" onclick="addSpecRow('', '', true)"
                                    class="h-8 px-3 rounded-lg bg-indigo-600 hover:bg-indigo-700 active:scale-95 text-white text-xs font-bold transition flex items-center gap-1 cursor-pointer">
                                    <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                                    Add Row
                                </button>
                            </div>
                        </div>
                        <div class="grid grid-cols-12 gap-2 px-3 py-2 bg-slate-100 rounded-lg text-[10px] font-bold text-slate-500 uppercase tracking-wider mb-2">
                            <span class="col-span-5 sm:col-span-4">Attribute / Feature</span>
                            <span class="col-span-6 sm:col-span-7">Value / Specification</span>
                            <span class="col-span-1 text-center">Del</span>
                        </div>
                        <div id="specTableContainer" class="space-y-2 mb-3"></div>
                        <textarea name="specifications" id="specifications" class="hidden">{{ old('specifications') }}</textarea>
                    </div>
                </div>
            </div>

            {{-- Card 6: Storefront Visibility --}}
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm">
                <div class="flex items-center gap-3 px-6 py-4 border-b border-slate-100">
                    <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-blue-500 to-indigo-600 text-white flex items-center justify-center shrink-0 shadow-sm shadow-blue-500/25">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-sm font-bold text-slate-900">Storefront Visibility</h2>
                        <p class="text-[11px] text-slate-400">Control buyer visibility and featured promotional status</p>
                    </div>
                </div>
                <div class="p-6">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="status" class="block text-xs font-semibold text-slate-700 mb-1.5">Publishing Status <span class="text-rose-500">*</span></label>
                            <div class="relative">
                                <select name="status" id="status"
                                    class="w-full h-[58px] pl-4 pr-10 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-indigo-500 focus:outline-none focus:ring-3 focus:ring-indigo-500/15 text-sm font-semibold text-slate-800 cursor-pointer appearance-none transition">
                                    <option value="active" {{ old('status', 'active') == 'active' ? 'selected' : '' }}>🟢 Active (Live on Storefront)</option>
                                    <option value="draft" {{ old('status') == 'draft' ? 'selected' : '' }}>⚪ Draft (Hidden from Public)</option>
                                    <option value="out_of_stock" {{ old('status') == 'out_of_stock' ? 'selected' : '' }}>🔴 Out of Stock</option>
                                </select>
                                <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3.5 text-slate-400">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"/></svg>
                                </div>
                            </div>
                        </div>
                        <div>
                            <span class="block text-xs font-semibold text-slate-700 mb-1.5">Storefront Highlights</span>
                            <label class="flex items-center justify-between h-[58px] px-4 rounded-xl border border-slate-200 bg-slate-50 hover:bg-amber-50/60 hover:border-amber-300 transition cursor-pointer group select-none">
                                <div class="flex items-center gap-2.5">
                                    <div class="w-7 h-7 rounded-lg bg-amber-100 text-amber-600 flex items-center justify-center shrink-0 group-hover:scale-110 transition-transform text-sm font-bold">★</div>
                                    <div>
                                        <span class="text-xs font-bold text-slate-900 block">Promote as Featured</span>
                                        <span class="text-[10px] text-slate-400 block">Highlight on homepage banners</span>
                                    </div>
                                </div>
                                <div class="relative inline-flex items-center">
                                    <input type="checkbox" name="is_featured" id="is_featured" value="1" {{ old('is_featured') ? 'checked' : '' }} class="sr-only peer">
                                    <div class="w-10 h-5 bg-slate-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-amber-500"></div>
                                </div>
                            </label>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Form Actions --}}
            <div class="flex items-center justify-between gap-3 pt-1 pb-6">
                <a href="{{ route('products.index', ['scope' => 'my']) }}"
                    class="inline-flex items-center gap-2 h-11 px-5 rounded-xl bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 font-semibold text-sm transition shadow-sm cursor-pointer">
                    <svg class="w-4 h-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                    Discard
                </a>
                <button type="submit"
                    class="inline-flex items-center gap-2 h-11 px-8 rounded-xl bg-indigo-600 hover:bg-indigo-700 active:scale-[0.98] text-white font-bold text-sm shadow-lg shadow-indigo-600/25 transition-all cursor-pointer">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                    Publish Listing
                </button>
            </div>

        </form>
        </div>

        {{-- RIGHT: 4-col sticky sidebar --}}
        <div class="lg:col-span-4 sticky top-6 space-y-4">

            {{-- Live Storefront Preview --}}
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="flex items-center justify-between px-5 py-3.5 border-b border-slate-100 bg-slate-50/60">
                    <div class="flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                        <span class="text-xs font-bold uppercase tracking-wider text-slate-700">Storefront Preview</span>
                    </div>
                    <span class="text-[10px] font-semibold text-indigo-600 bg-indigo-50 px-2 py-0.5 rounded-full border border-indigo-100">Live Sync</span>
                </div>

                <div>
                    <div class="relative w-full aspect-square bg-slate-100 overflow-hidden flex items-center justify-center">
                        <img id="previewImgBlur"
                            src="https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=800&auto=format&fit=crop&q=80"
                            class="absolute inset-0 w-full h-full object-cover blur-xl opacity-35 scale-125 pointer-events-none select-none transition-all duration-300" aria-hidden="true">
                        <img id="previewImg"
                            src="https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=800&auto=format&fit=crop&q=80"
                            alt="Product Preview"
                            class="relative z-10 max-w-full max-h-full object-contain p-2 transition-all duration-300 drop-shadow-sm select-none">
                        <div class="absolute top-2.5 left-2.5 flex flex-col gap-1 items-start z-10 pointer-events-none">
                            <span id="previewFeatured" class="hidden px-2 py-0.5 rounded-lg bg-amber-500 text-white text-[10px] font-black uppercase tracking-wider shadow-sm">★ Featured</span>
                            <span id="previewDiscount" class="hidden px-2 py-0.5 rounded-lg bg-rose-600 text-white text-[10px] font-black shadow-sm">-0%</span>
                        </div>
                        <div class="absolute top-2.5 right-2.5 z-10 pointer-events-none">
                            <span id="previewStockBadge" class="px-2 py-0.5 rounded-lg bg-emerald-600 text-white text-[10px] font-bold shadow-sm whitespace-nowrap shrink-0">● In Stock (10)</span>
                        </div>
                        <div id="previewGalleryNav" class="absolute bottom-2.5 inset-x-2.5 flex items-center justify-between z-10 pointer-events-none">
                            <span id="previewGalleryCount" class="hidden px-2 py-0.5 rounded-md bg-slate-900/80 text-white text-[10px] font-bold backdrop-blur-sm shadow-sm">1 of 1</span>
                            <button type="button" id="previewFitBtn" onclick="togglePreviewFit()"
                                class="pointer-events-auto px-2 py-0.5 rounded-md bg-slate-900/80 hover:bg-slate-900 text-white text-[10px] font-bold backdrop-blur-sm transition shadow-sm flex items-center gap-1 cursor-pointer ml-auto">
                                <svg class="w-3 h-3 text-indigo-400" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 3.75v4.5m0-4.5h4.5m-4.5 0L9 9M3.75 20.25v-4.5m0 4.5h4.5m-4.5 0L9 15M20.25 3.75h-4.5m4.5 0v4.5m0-4.5L15 9m5.25 11.25h-4.5m4.5 0v-4.5m0 4.5L15 15"/></svg>
                                <span id="previewFitText">Full View</span>
                            </button>
                        </div>
                    </div>

                    <div id="previewThumbnailStrip" class="hidden px-3 py-2 bg-slate-50 border-t border-slate-100 flex items-center gap-1.5 overflow-x-auto scrollbar-none"></div>

                    <div class="p-4">
                        <div class="flex items-center justify-between text-xs mb-1.5">
                            <span id="previewCat" class="font-bold text-indigo-600 truncate max-w-[140px]">Choose Category</span>
                            <span id="previewSku" class="font-mono text-[10px] text-slate-400">SKU: AUTO</span>
                        </div>
                        <h3 id="previewTitle" class="text-sm font-extrabold text-slate-900 line-clamp-2 leading-snug mb-1">Your Product Title</h3>
                        <p id="previewDesc" class="text-[11px] text-slate-500 line-clamp-2 mb-3">Your short description highlights will appear here.</p>
                        <div class="flex items-baseline gap-2 pt-3 border-t border-slate-100">
                            <span id="previewPrice" class="text-lg font-black text-slate-900">&#2547; 0.00</span>
                            <span id="previewOriginalPrice" class="hidden text-xs text-slate-400 line-through">&#2547; 0.00</span>
                            <span id="previewUnit" class="text-[11px] text-slate-400 font-medium">/ piece</span>
                        </div>
                    </div>
                </div>

                <div class="px-5 py-3 border-t border-slate-100 bg-slate-50/40 flex items-center justify-between text-[11px] text-slate-500">
                    <span class="flex items-center gap-1.5">
                        <svg class="w-3.5 h-3.5 text-emerald-500" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                        </svg>
                        Verified Storefront
                    </span>
                    <span class="font-semibold text-slate-700 truncate max-w-[120px]">{{ auth()->user()->store_name ?? auth()->user()->name }}</span>
                </div>
            </div>

            {{-- Quick Launch Checklist --}}
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="px-5 py-3.5 border-b border-slate-100 bg-gradient-to-r from-indigo-50/80 to-white">
                    <h4 class="text-xs font-bold text-slate-800 uppercase tracking-wider flex items-center gap-1.5">
                        <span>🚀</span> Quick Launch Checklist
                    </h4>
                </div>
                <div class="p-5 space-y-2.5">
                    <div class="flex items-center gap-2 text-xs text-slate-600" id="chkTitle">
                        <span class="w-5 h-5 rounded-full bg-slate-100 text-slate-500 flex items-center justify-center text-[10px] font-bold shrink-0">1</span>
                        <span>Title &amp; Category provided</span>
                    </div>
                    <div class="flex items-center gap-2 text-xs text-slate-600" id="chkPrice">
                        <span class="w-5 h-5 rounded-full bg-slate-100 text-slate-500 flex items-center justify-center text-[10px] font-bold shrink-0">2</span>
                        <span>Selling price set</span>
                    </div>
                    <div class="flex items-center gap-2 text-xs text-slate-600" id="chkMedia">
                        <span class="w-5 h-5 rounded-full bg-slate-100 text-slate-500 flex items-center justify-center text-[10px] font-bold shrink-0">3</span>
                        <span>Product photo uploaded</span>
                    </div>
                </div>
                <div class="px-5 pb-5">
                    <button type="button" onclick="document.getElementById('productForm').submit()"
                        class="w-full h-11 rounded-xl bg-indigo-600 hover:bg-indigo-700 active:scale-[0.98] text-white font-bold text-sm shadow-md shadow-indigo-600/20 transition-all flex items-center justify-center gap-2 cursor-pointer">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                        Publish Now
                    </button>
                </div>
            </div>

        </div>

    </div>

    {{-- Quick Add Category Modal --}}
    <div id="quick-add-category-modal" class="hidden fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-sm flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl p-6 max-w-md w-full shadow-2xl border border-slate-200">
            <div class="flex items-center justify-between mb-5">
                <div class="flex items-center gap-2.5">
                    <span class="w-9 h-9 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center text-lg">📦</span>
                    <div>
                        <h3 class="text-sm font-bold text-slate-900">Add New Category</h3>
                        <p class="text-[11px] text-slate-400">Register a new catalog department</p>
                    </div>
                </div>
                <button type="button" onclick="document.getElementById('quick-add-category-modal').classList.add('hidden')"
                    class="w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-500 flex items-center justify-center transition cursor-pointer text-base font-bold">&times;</button>
            </div>

            <form action="{{ route('seller.categories.store') }}" method="POST">
                @csrf
                <div class="space-y-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Category Name <span class="text-rose-500">*</span></label>
                        <input type="text" name="name" required placeholder="e.g. Drones &amp; Action Cameras"
                            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm font-medium outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1.5">Icon / Emoji</label>
                        <div class="flex items-center gap-2 mb-2">
                            <span id="categoryEmojiPreview" class="w-10 h-10 rounded-xl bg-slate-100 border border-slate-200 flex items-center justify-center text-xl shrink-0">📦</span>
                            <input type="text" name="icon" id="categoryIconInput" value="📦" placeholder="📱 or 🔌"
                                class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm font-medium outline-none focus:ring-2 focus:ring-indigo-500 transition">
                        </div>
                        <div class="p-2 bg-slate-50 rounded-xl border border-slate-200">
                            <p class="text-[10px] text-slate-400 font-semibold mb-1.5">Quick pick:</p>
                            <div class="grid grid-cols-8 gap-1 text-base text-center">
                                <button type="button" onclick="selectCategoryEmoji('📱')" class="p-1 hover:bg-white rounded hover:shadow-sm transition cursor-pointer">📱</button>
                                <button type="button" onclick="selectCategoryEmoji('💻')" class="p-1 hover:bg-white rounded hover:shadow-sm transition cursor-pointer">💻</button>
                                <button type="button" onclick="selectCategoryEmoji('🎧')" class="p-1 hover:bg-white rounded hover:shadow-sm transition cursor-pointer">🎧</button>
                                <button type="button" onclick="selectCategoryEmoji('🔌')" class="p-1 hover:bg-white rounded hover:shadow-sm transition cursor-pointer">🔌</button>
                                <button type="button" onclick="selectCategoryEmoji('👕')" class="p-1 hover:bg-white rounded hover:shadow-sm transition cursor-pointer">👕</button>
                                <button type="button" onclick="selectCategoryEmoji('👟')" class="p-1 hover:bg-white rounded hover:shadow-sm transition cursor-pointer">👟</button>
                                <button type="button" onclick="selectCategoryEmoji('🤖')" class="p-1 hover:bg-white rounded hover:shadow-sm transition cursor-pointer">🤖</button>
                                <button type="button" onclick="selectCategoryEmoji('🎮')" class="p-1 hover:bg-white rounded hover:shadow-sm transition cursor-pointer">🎮</button>
                                <button type="button" onclick="selectCategoryEmoji('⌚')" class="p-1 hover:bg-white rounded hover:shadow-sm transition cursor-pointer">⌚</button>
                                <button type="button" onclick="selectCategoryEmoji('📸')" class="p-1 hover:bg-white rounded hover:shadow-sm transition cursor-pointer">📸</button>
                                <button type="button" onclick="selectCategoryEmoji('🏠')" class="p-1 hover:bg-white rounded hover:shadow-sm transition cursor-pointer">🏠</button>
                                <button type="button" onclick="selectCategoryEmoji('⚡')" class="p-1 hover:bg-white rounded hover:shadow-sm transition cursor-pointer">⚡</button>
                                <button type="button" onclick="selectCategoryEmoji('🎒')" class="p-1 hover:bg-white rounded hover:shadow-sm transition cursor-pointer">🎒</button>
                                <button type="button" onclick="selectCategoryEmoji('🚗')" class="p-1 hover:bg-white rounded hover:shadow-sm transition cursor-pointer">🚗</button>
                                <button type="button" onclick="selectCategoryEmoji('🛠️')" class="p-1 hover:bg-white rounded hover:shadow-sm transition cursor-pointer">🛠️</button>
                                <button type="button" onclick="selectCategoryEmoji('📦')" class="p-1 hover:bg-white rounded hover:shadow-sm transition cursor-pointer">📦</button>
                            </div>
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Short Description</label>
                        <textarea name="description" rows="2" placeholder="Brief summary of this category..."
                            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm font-medium outline-none focus:ring-2 focus:ring-indigo-500 transition"></textarea>
                    </div>
                    <div class="flex items-center justify-end gap-2 pt-1">
                        <button type="button" onclick="document.getElementById('quick-add-category-modal').classList.add('hidden')"
                            class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-semibold transition cursor-pointer">Cancel</button>
                        <button type="submit"
                            class="px-5 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-bold shadow-sm transition cursor-pointer">Save Category</button>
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
        const costPriceInput = document.getElementById('cost_price');
        const stockInput = document.getElementById('stock');
        const unitInput = document.getElementById('unit');
        const imgInput = document.getElementById('image_url');
        const galleryUrlsInput = document.getElementById('gallery_urls');
        const descInput = document.getElementById('short_description');
        const featInput = document.getElementById('is_featured');
        const fileInput = document.getElementById('imageFilesInput');
        const fileInputAdd = document.getElementById('imageFilesInputAdd');
        const dropzone = document.getElementById('dropzone');
        const dropzoneEmptyState = document.getElementById('dropzoneEmptyState');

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
        const filePreviewCarousel = document.getElementById('filePreviewCarousel');
        const filePreviewGrid = document.getElementById('filePreviewGrid');
        const selectedFileCount = document.getElementById('selectedFileCount');
        const discountTagBadge = document.getElementById('discountTagBadge');
        const marginBadge = document.getElementById('marginBadge');

        // Checklist elements
        const chkTitle = document.getElementById('chkTitle');
        const chkPrice = document.getElementById('chkPrice');
        const chkMedia = document.getElementById('chkMedia');

        let selectedFiles = []; // Array of { file: File, previewUrl: string }
        let previewImagesList = [];
        let currentSlideIndex = 0;
        let slideTimer = null;

        // Selected colors & variants state arrays
        let selectedColors = [];
        let selectedVariants = [];

        // Toggle URL section accordion
        window.toggleUrlSection = function() {
            const body = document.getElementById('urlSectionBody');
            const chevron = document.getElementById('urlChevron');
            if (body.classList.contains('hidden')) {
                body.classList.remove('hidden');
                chevron.textContent = '▲';
            } else {
                body.classList.add('hidden');
                chevron.textContent = '▼';
            }
        };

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
                    handleFilesSelected(dt.files, true);
                }
            });
        }

        if (fileInput) {
            fileInput.addEventListener('change', function() {
                handleFilesSelected(this.files, true);
            });
        }

        if (fileInputAdd) {
            fileInputAdd.addEventListener('change', function() {
                handleFilesSelected(this.files, true);
                this.value = '';
            });
        }

        function handleFilesSelected(newFiles, append = true) {
            if (!newFiles || newFiles.length === 0) return;

            if (!append) {
                selectedFiles.forEach(item => {
                    if (item.previewUrl) URL.revokeObjectURL(item.previewUrl);
                });
                selectedFiles = [];
            }

            Array.from(newFiles).forEach(file => {
                if (file.type && !file.type.startsWith('image/')) return;
                const previewUrl = URL.createObjectURL(file);
                selectedFiles.push({ file, previewUrl });
            });

            syncFilesAndRender();
        }

        function syncFilesAndRender() {
            // Update hidden file input using modern DataTransfer
            try {
                const dt = new DataTransfer();
                selectedFiles.forEach(item => {
                    dt.items.add(item.file);
                });
                if (fileInput) {
                    fileInput.files = dt.files;
                }
            } catch (err) {
                console.warn('DataTransfer sync warning:', err);
            }

            if (selectedFiles.length === 0) {
                if (dropzoneEmptyState) dropzoneEmptyState.classList.remove('hidden');
                if (filePreviewContainer) filePreviewContainer.classList.add('hidden');
                if (filePreviewGrid) filePreviewGrid.innerHTML = '';
                if (selectedFileCount) selectedFileCount.textContent = '0';
                refreshPreviewImages();
                updateChecklist();
                return;
            }

            if (dropzoneEmptyState) dropzoneEmptyState.classList.add('hidden');
            if (filePreviewContainer) filePreviewContainer.classList.remove('hidden');
            if (selectedFileCount) selectedFileCount.textContent = selectedFiles.length;

            if (filePreviewGrid) {
                filePreviewGrid.innerHTML = '';
                selectedFiles.forEach((item, index) => {
                    const isCover = (index === 0);
                    const card = document.createElement('div');
                    card.className = `w-28 h-28 sm:w-32 sm:h-32 shrink-0 relative rounded-2xl overflow-hidden border-2 transition-all shadow-xs group/card bg-slate-100 ${
                        isCover ? 'border-indigo-600 ring-2 ring-indigo-500/20 shadow-md' : 'border-slate-200 hover:border-slate-300'
                    }`;
                    card.style.scrollSnapAlign = 'start';

                    card.innerHTML = `
                        <img src="${item.previewUrl}" class="w-full h-full object-cover select-none">

                        <!-- Top-Right Red Cross Delete Button -->
                        <button 
                            type="button" 
                            onclick="removeUploadedFile(${index}, event)" 
                            title="Remove this photo" 
                            class="absolute top-1.5 right-1.5 w-6 h-6 rounded-full bg-rose-500 hover:bg-rose-600 active:scale-90 text-white flex items-center justify-center shadow-md transition-all cursor-pointer z-20"
                        >
                            <svg class="w-3.5 h-3.5 pointer-events-none" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>

                        <!-- Top-Left Cover Badge or Set as Cover Button -->
                        <div class="absolute top-1.5 left-1.5 z-20">
                            ${isCover ? `
                                <span class="px-2 py-0.5 rounded-lg text-[10px] font-black bg-indigo-600 text-white shadow flex items-center gap-1 select-none">
                                    <svg class="w-3 h-3 text-amber-300" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                    </svg>
                                    Cover
                                </span>
                            ` : `
                                <button 
                                    type="button" 
                                    onclick="makeCoverUploadedFile(${index}, event)" 
                                    title="Set as Cover image" 
                                    class="px-2 py-0.5 rounded-lg text-[10px] font-bold bg-slate-900/80 hover:bg-indigo-600 text-white backdrop-blur-xs transition shadow flex items-center gap-1 opacity-90 hover:opacity-100 cursor-pointer"
                                >
                                    Set Cover
                                </button>
                            `}
                        </div>

                        <!-- Bottom Index Label -->
                        <div class="absolute bottom-1.5 left-1.5 right-1.5 flex items-center justify-between pointer-events-none z-10">
                            <span class="px-1.5 py-0.5 rounded-md text-[9px] font-bold bg-black/60 text-white backdrop-blur-xs">
                                #${index + 1}
                            </span>
                        </div>
                    `;
                    filePreviewGrid.appendChild(card);
                });
            }

            refreshPreviewImages();
            updateChecklist();
        }

        window.removeUploadedFile = function(index, e) {
            if (e) {
                e.preventDefault();
                e.stopPropagation();
            }
            if (index >= 0 && index < selectedFiles.length) {
                const removed = selectedFiles.splice(index, 1);
                if (removed[0] && removed[0].previewUrl) {
                    URL.revokeObjectURL(removed[0].previewUrl);
                }
                syncFilesAndRender();
            }
        };

        window.makeCoverUploadedFile = function(index, e) {
            if (e) {
                e.preventDefault();
                e.stopPropagation();
            }
            if (index > 0 && index < selectedFiles.length) {
                const [item] = selectedFiles.splice(index, 1);
                selectedFiles.unshift(item);
                syncFilesAndRender();
                if (filePreviewCarousel) {
                    filePreviewCarousel.scrollTo({ left: 0, behavior: 'smooth' });
                }
            }
        };

        window.scrollUploadCarousel = function(direction) {
            if (filePreviewCarousel) {
                filePreviewCarousel.scrollBy({ left: direction * 240, behavior: 'smooth' });
            }
        };

        window.clearSelectedFiles = function() {
            selectedFiles.forEach(item => {
                if (item.previewUrl) URL.revokeObjectURL(item.previewUrl);
            });
            selectedFiles = [];
            if (fileInput) fileInput.value = '';
            if (fileInputAdd) fileInputAdd.value = '';
            syncFilesAndRender();
        };

        function refreshPreviewImages() {
            previewImagesList = [];

            // 1. Uploaded files from memory
            if (selectedFiles.length > 0) {
                selectedFiles.forEach(item => {
                    if (item.previewUrl) previewImagesList.push(item.previewUrl);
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
                if (previewThumbnailStrip) {
                    previewThumbnailStrip.classList.remove('hidden');
                    previewThumbnailStrip.innerHTML = '';
                    previewImagesList.forEach((src, idx) => {
                        const thumb = document.createElement('button');
                        thumb.type = 'button';
                        thumb.className = `w-9 h-9 rounded-xl overflow-hidden border-2 transition shrink-0 cursor-pointer ${idx === currentSlideIndex ? 'border-indigo-600 shadow-xs scale-105' : 'border-slate-200 opacity-60 hover:opacity-100'}`;
                        thumb.innerHTML = `<img src="${src}" class="w-full h-full object-cover">`;
                        thumb.onclick = () => {
                            goToSlide(idx);
                            resetAutoSlide();
                        };
                        previewThumbnailStrip.appendChild(thumb);
                    });
                }
                if (previewGalleryCount) previewGalleryCount.classList.remove('hidden');
            } else {
                if (previewThumbnailStrip) previewThumbnailStrip.classList.add('hidden');
                if (previewGalleryCount) previewGalleryCount.classList.add('hidden');
            }

            if (currentSlideIndex >= previewImagesList.length) {
                currentSlideIndex = 0;
            }
            goToSlide(currentSlideIndex);
        }

        let previewFitMode = 'contain';

        window.togglePreviewFit = function() {
            previewFitMode = (previewFitMode === 'contain') ? 'cover' : 'contain';
            applyPreviewFit();
        };

        function applyPreviewFit() {
            const img = document.getElementById('previewImg');
            const blurImg = document.getElementById('previewImgBlur');
            const fitText = document.getElementById('previewFitText');
            if (!img) return;

            if (previewFitMode === 'contain') {
                img.className = 'relative z-1 max-w-full max-h-full object-contain p-2 transition-all duration-300 drop-shadow-sm select-none';
                if (blurImg) blurImg.classList.remove('hidden');
                if (fitText) fitText.textContent = 'Full View';
            } else {
                img.className = 'relative z-1 w-full h-full object-cover transition-all duration-300 select-none';
                if (blurImg) blurImg.classList.add('hidden');
                if (fitText) fitText.textContent = 'Fill View';
            }
        }

        function goToSlide(index) {
            currentSlideIndex = index;
            if (previewImagesList && previewImagesList[index]) {
                const previewImg = document.getElementById('previewImg');
                const previewImgBlur = document.getElementById('previewImgBlur');
                if (previewImg) previewImg.src = previewImagesList[index];
                if (previewImgBlur) previewImgBlur.src = previewImagesList[index];
                if (previewGalleryCount) {
                    previewGalleryCount.textContent = `${index + 1} of ${previewImagesList.length}`;
                }
            }
            if (previewThumbnailStrip) {
                const thumbs = previewThumbnailStrip.querySelectorAll('button');
                thumbs.forEach((t, i) => {
                    if (i === index) {
                        t.className = 'w-9 h-9 rounded-xl overflow-hidden border-2 transition shrink-0 cursor-pointer border-indigo-600 shadow-xs scale-105';
                    } else {
                        t.className = 'w-9 h-9 rounded-xl overflow-hidden border-2 transition shrink-0 cursor-pointer border-slate-200 opacity-60 hover:opacity-100';
                    }
                });
            }
        }

        function startAutoSlide() {
            if (slideTimer) clearInterval(slideTimer);
            slideTimer = setInterval(() => {
                if (previewImagesList.length > 1) {
                    currentSlideIndex = (currentSlideIndex + 1) % previewImagesList.length;
                    goToSlide(currentSlideIndex);
                }
            }, 3500);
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
                
                discountTagBadge.classList.remove('hidden');
                discountTagBadge.textContent = discount + '% off';
            } else {
                previewOriginalPrice.classList.add('hidden');
                previewDiscount.classList.add('hidden');
                discountTagBadge.classList.add('hidden');
            }

            // Profit margin calculation
            const costPrice = parseFloat(costPriceInput.value) || 0;
            if (costPrice > 0 && price > 0) {
                const profit = price - costPrice;
                const margin = Math.round((profit / price) * 100);
                marginBadge.classList.remove('hidden');
                if (profit >= 0) {
                    marginBadge.className = 'text-[10px] font-bold text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded-full border border-emerald-200 whitespace-nowrap shrink-0';
                    marginBadge.textContent = 'Margin: ' + margin + '% (৳' + profit.toFixed(0) + ')';
                } else {
                    marginBadge.className = 'text-[10px] font-bold text-rose-700 bg-rose-50 px-2 py-0.5 rounded-full border border-rose-200 whitespace-nowrap shrink-0';
                    marginBadge.textContent = 'Loss: ৳' + Math.abs(profit).toFixed(0);
                }
            } else {
                marginBadge.classList.add('hidden');
            }

            const stock = parseInt(stockInput.value) || 0;
            if (stock > 0) {
                previewStockBadge.className = 'px-2 py-0.5 rounded-lg bg-emerald-600 text-white text-[10px] font-bold shadow-xs whitespace-nowrap shrink-0';
                previewStockBadge.textContent = '● In Stock (' + stock + ')';
            } else {
                previewStockBadge.className = 'px-2 py-0.5 rounded-lg bg-slate-900 text-rose-300 text-[10px] font-bold shadow-xs whitespace-nowrap shrink-0';
                previewStockBadge.textContent = 'Out of Stock';
            }

            previewUnit.textContent = '/ ' + unitInput.value;
            previewDesc.textContent = descInput.value.trim() || 'Your short description highlights will appear here.';

            if (featInput.checked) {
                previewFeatured.classList.remove('hidden');
            } else {
                previewFeatured.classList.add('hidden');
            }

            updateChecklist();
        }

        function updateChecklist() {
            // Check 1: Title & Cat
            if (nameInput.value.trim() && catInput.value.trim()) {
                chkTitle.innerHTML = `<span class="w-4 h-4 rounded-full bg-emerald-500 text-white flex items-center justify-center text-[10px] font-black">✓</span> <span class="text-slate-900 font-bold">Title &amp; Category provided</span>`;
            } else {
                chkTitle.innerHTML = `<span class="w-4 h-4 rounded-full bg-slate-200 text-slate-500 flex items-center justify-center text-[10px] font-bold">1</span> <span>Title &amp; Category provided</span>`;
            }

            // Check 2: Price
            const price = parseFloat(priceInput.value) || 0;
            if (price > 0) {
                chkPrice.innerHTML = `<span class="w-4 h-4 rounded-full bg-emerald-500 text-white flex items-center justify-center text-[10px] font-black">✓</span> <span class="text-slate-900 font-bold">Selling price set</span>`;
            } else {
                chkPrice.innerHTML = `<span class="w-4 h-4 rounded-full bg-slate-200 text-slate-500 flex items-center justify-center text-[10px] font-bold">2</span> <span>Selling price set</span>`;
            }

            // Check 3: Media
            const hasFiles = (typeof selectedFiles !== 'undefined' && selectedFiles.length > 0) || (fileInput && fileInput.files && fileInput.files.length > 0);
            const hasUrls = (imgInput && imgInput.value.trim()) || (galleryUrlsInput && galleryUrlsInput.value.trim());
            if (hasFiles || hasUrls) {
                chkMedia.innerHTML = `<span class="w-4 h-4 rounded-full bg-emerald-500 text-white flex items-center justify-center text-[10px] font-black">✓</span> <span class="text-slate-900 font-bold">Product photo uploaded</span>`;
            } else {
                chkMedia.innerHTML = `<span class="w-4 h-4 rounded-full bg-slate-200 text-slate-500 flex items-center justify-center text-[10px] font-bold">3</span> <span>Product photo uploaded</span>`;
            }
        }

        [nameInput, catInput, skuInput, priceInput, origPriceInput, costPriceInput, stockInput, unitInput, descInput, featInput].forEach(el => {
            if (el) el.addEventListener('input', updateFormPreview);
            if (el) el.addEventListener('change', updateFormPreview);
        });

        [imgInput, galleryUrlsInput].forEach(el => {
            if (el) el.addEventListener('input', () => {
                refreshPreviewImages();
                updateChecklist();
            });
        });

        // ========================================================
        // COLOR STUDIO (Custom Colors & Palette Selection)
        // ========================================================
        const activeColorsContainer = document.getElementById('activeColorsContainer');
        const emptyColorsText = document.getElementById('emptyColorsText');
        const colorCountBadge = document.getElementById('colorCountBadge');
        const customColorInput = document.getElementById('customColorInput');

        window.addColorChip = function(colorName, hex = '') {
            colorName = colorName.trim();
            if (!colorName || selectedColors.some(c => c.name.toLowerCase() === colorName.toLowerCase())) return;
            selectedColors.push({ name: colorName, hex: hex });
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
            selectedColors = selectedColors.filter(c => c.name !== colorName);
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
                    <span class="w-2.5 h-2.5 rounded-full ${color.hex ? '' : 'bg-indigo-500'}" style="${color.hex ? 'background-color:' + color.hex : ''}"></span>
                    <span>${escapeHtml(color.name)}</span>
                    <button type="button" onclick="removeColorChip('${escapeJs(color.name)}')" class="text-slate-400 hover:text-rose-600 transition font-black ml-1 cursor-pointer">&times;</button>
                `;
                activeColorsContainer.appendChild(chip);
            });
        }

        // ========================================================
        // VARIANT STUDIO (Custom Options & Sizes Selection)
        // ========================================================
        const activeVariantsContainer = document.getElementById('activeVariantsContainer');
        const emptyVariantsText = document.getElementById('emptyVariantsText');
        const variantCountBadge = document.getElementById('variantCountBadge');
        const customVariantInput = document.getElementById('customVariantInput');

        const variantPresets = {
            clothing: ['S', 'M', 'L', 'XL', '2XL'],
            tech: ['128GB', '256GB', '512GB'],
            shoes: ['EU 40', 'EU 41', 'EU 42', 'EU 43', 'EU 44']
        };

        window.loadVariantPreset = function(type) {
            const list = variantPresets[type];
            if (!list) return;
            list.forEach(v => {
                if (!selectedVariants.includes(v)) selectedVariants.push(v);
            });
            renderSelectedVariants();
            syncColorsAndVariantsToSizesInput();
        };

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
                    <button type="button" onclick="removeVariantChip('${escapeJs(variant)}')" class="text-indigo-400 hover:text-rose-600 transition font-black ml-1 cursor-pointer">&times;</button>
                `;
                activeVariantsContainer.appendChild(chip);
            });
        }

        // ========================================================
        // SYNC TO #sizes
        // ========================================================
        const sizesInput = document.getElementById('sizes');

        function syncColorsAndVariantsToSizesInput() {
            if (!sizesInput) return;
            
            const colorNames = selectedColors.map(c => c.name);

            // If user only has variants
            if (selectedVariants.length > 0 && colorNames.length === 0) {
                sizesInput.value = selectedVariants.join(', ');
            }
            // If user only has colors
            else if (colorNames.length > 0 && selectedVariants.length === 0) {
                sizesInput.value = colorNames.join(', ');
            }
            // If user has both, combine
            else if (selectedVariants.length > 0 && colorNames.length > 0) {
                const combinations = [];
                selectedVariants.forEach(v => {
                    colorNames.forEach(c => {
                        combinations.push(`${v} ${c}`);
                    });
                });
                sizesInput.value = combinations.join(', ');
            }
        }

        // If sizes input is pre-populated from old()
        if (sizesInput && sizesInput.value.trim()) {
            const rawParts = sizesInput.value.split(',').map(s => s.trim()).filter(Boolean);
            rawParts.forEach(p => {
                if (!selectedVariants.includes(p)) selectedVariants.push(p);
            });
            renderSelectedVariants();
        }

        // ========================================================
        // TECHNICAL SPECIFICATIONS BUILDER (Clean Modern Table)
        // ========================================================
        const specTableContainer = document.getElementById('specTableContainer');
        const specTextarea = document.getElementById('specifications');

        const specPresets = {
            electronics: [
                { key: 'Brand', value: 'Sony' },
                { key: 'Model / Series', value: 'WH-1000XM5' },
                { key: 'Battery Life', value: '30 Hours (ANC On)' },
                { key: 'Connectivity', value: 'Bluetooth 5.2 / 3.5mm Aux' },
                { key: 'Official Warranty', value: '1 Year Manufacturer Warranty' }
            ],
            apparel: [
                { key: 'Material Composition', value: '100% Combed Cotton' },
                { key: 'Fabric Weight', value: '220 GSM' },
                { key: 'Fit Type', value: 'Regular / Relaxed Fit' },
                { key: 'Washing Care', value: 'Machine wash cold' }
            ],
            general: [
                { key: 'Brand / Manufacturer', value: 'Original Brand' },
                { key: 'Country of Origin', value: 'Bangladesh' },
                { key: 'Warranty Period', value: '7 Days Replacement' }
            ]
        };

        window.loadSpecPreset = function(type) {
            if (type === 'clear') {
                specTableContainer.innerHTML = '';
                syncSpecsToTextarea();
                return;
            }
            const preset = specPresets[type];
            if (!preset) return;

            specTableContainer.innerHTML = '';
            preset.forEach(item => {
                addSpecRow(item.key, item.value, false);
            });
            syncSpecsToTextarea();
        };

        window.addSpecRow = function(key = '', value = '', shouldSync = true) {
            const row = document.createElement('div');
            row.className = 'grid grid-cols-12 gap-2 sm:gap-3 items-center spec-row bg-white p-2 rounded-2xl border border-slate-200/90 shadow-2xs hover:border-indigo-300 transition-colors';
            
            // Contextual placeholder based on key
            let valPlaceholder = 'Specification value';
            if (key.toLowerCase().includes('brand')) valPlaceholder = 'e.g. Sony, Apple, Nike';
            else if (key.toLowerCase().includes('warranty')) valPlaceholder = 'e.g. 1 Year Official';
            else if (key.toLowerCase().includes('material')) valPlaceholder = 'e.g. 100% Cotton, Aluminum';
            else valPlaceholder = 'e.g. Value / Details';

            row.innerHTML = `
                <div class="col-span-5 sm:col-span-4">
                    <input 
                        type="text" 
                        value="${escapeHtml(key)}" 
                        placeholder="Feature (e.g. Brand)" 
                        class="spec-key-input w-full h-10 px-3.5 rounded-xl bg-slate-50 border border-slate-200 text-xs font-bold text-slate-800 placeholder:text-slate-400 focus:bg-white focus:border-indigo-600 focus:outline-none focus:ring-2 focus:ring-indigo-600/10 transition"
                    >
                </div>
                <div class="col-span-6 sm:col-span-7">
                    <input 
                        type="text" 
                        value="${escapeHtml(value)}" 
                        placeholder="${valPlaceholder}" 
                        class="spec-val-input w-full h-10 px-3.5 rounded-xl bg-slate-50 border border-slate-200 text-xs font-medium text-slate-800 placeholder:text-slate-400 focus:bg-white focus:border-indigo-600 focus:outline-none focus:ring-2 focus:ring-indigo-600/10 transition"
                    >
                </div>
                <div class="col-span-1 flex items-center justify-center">
                    <button 
                        type="button" 
                        onclick="removeSpecRow(this)" 
                        class="w-9 h-9 rounded-xl text-slate-400 hover:text-rose-600 hover:bg-rose-50 flex items-center justify-center transition cursor-pointer" 
                        title="Delete parameter row"
                    >
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                        </svg>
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
                // Clean default rows
                addSpecRow('Brand', '', false);
                addSpecRow('Warranty', '', false);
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
