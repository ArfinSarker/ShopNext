@extends('layouts.app')

@section('title', 'Product Categories & Departments - ShopNext')

@section('content')
<div class="w-full">

    <!-- Unified Seller Navigation Hub -->
    @if(auth()->check() && (auth()->user()->isSeller() || auth()->user()->isAdmin()))
        @include('partials.seller-nav')
    @endif

    <!-- Modern Sleek Categories Hero Header -->
    @php
        $totalCatsCount = method_exists($categories, 'total') ? $categories->total() : count($categories);
        $totalCatItems = \App\Models\Product::count();
        $activePopulatedCats = \App\Models\Category::has('products')->count();
    @endphp
    <div class="rounded-3xl p-5 sm:p-7 text-white shadow-xl bg-gradient-to-br from-slate-900 via-slate-900 to-indigo-950 border border-slate-800/90 mb-8 relative overflow-hidden">
        <div class="absolute -right-20 -top-20 w-72 h-72 bg-indigo-500/15 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute -left-20 -bottom-20 w-64 h-64 bg-emerald-500/10 rounded-full blur-3xl pointer-events-none"></div>

        <div class="relative z-10 flex flex-col lg:flex-row lg:items-center justify-between gap-6">
            <div class="min-w-0 space-y-2.5">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold uppercase tracking-wider bg-indigo-500/20 text-indigo-300 border border-indigo-500/30">
                        Product Taxonomy &amp; Departments
                    </span>
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[10px] font-extrabold uppercase tracking-wider bg-emerald-500/20 text-emerald-300 border border-emerald-500/30">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                        <span>{{ $totalCatsCount }} Active Categories</span>
                    </span>
                </div>

                <h1 class="text-xl sm:text-3xl font-black font-display tracking-tight text-white">
                    Explore Product Categories
                </h1>

                <div class="flex flex-wrap items-center gap-2 pt-0.5">
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-xl bg-white/5 border border-white/10 text-[11px] font-semibold text-slate-200">
                        <svg class="w-3.5 h-3.5 text-indigo-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9.568 3H5.25A2.25 2.25 0 003 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 005.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 009.568 3z"/><path stroke-linecap="round" stroke-linejoin="round" d="M6 6h.008v.008H6V6z"/></svg>
                        <span>Curated Departments</span>
                    </span>
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-xl bg-white/5 border border-white/10 text-[11px] font-semibold text-slate-200">
                        <svg class="w-3.5 h-3.5 text-emerald-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 13.5l10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75z"/></svg>
                        <span>Instant Catalog Filter</span>
                    </span>
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-xl bg-white/5 border border-white/10 text-[11px] font-semibold text-slate-200">
                        <svg class="w-3.5 h-3.5 text-amber-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M21 7.5l-9-5.25L3 7.5m18 0l-9 5.25m9-5.25v9l-9 5.25M3 7.5l9 5.25M3 7.5v9l9 5.25m0-9v9"/></svg>
                        <span>Live Item Counts</span>
                    </span>
                </div>
            </div>

            <!-- Right Quick-Stats & Actions -->
            <div class="flex flex-col sm:items-end gap-3 shrink-0 pt-3 lg:pt-0 border-t lg:border-t-0 border-white/10">
                <div class="grid grid-cols-3 gap-2.5 w-full sm:w-auto">
                    <div class="px-3.5 py-2.5 rounded-2xl bg-white/5 border border-white/10 text-center min-w-[90px]">
                        <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block">Depts</span>
                        <span class="text-lg sm:text-xl font-black font-display text-white">{{ $totalCatsCount }}</span>
                    </div>
                    <div class="px-3.5 py-2.5 rounded-2xl bg-white/5 border border-white/10 text-center min-w-[90px]">
                        <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block">Products</span>
                        <span class="text-lg sm:text-xl font-black font-display text-indigo-300">{{ $totalCatItems }}</span>
                    </div>
                    <div class="px-3.5 py-2.5 rounded-2xl bg-white/5 border border-white/10 text-center min-w-[90px]">
                        <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block">Populated</span>
                        <span class="text-lg sm:text-xl font-black font-display text-emerald-300">{{ $activePopulatedCats }}</span>
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-2 w-full sm:w-auto justify-end">
                    @auth
                        @if(auth()->user()->isSeller() || auth()->user()->isAdmin())
                            <button type="button" onclick="openAddCategoryModal()" class="h-9 px-4 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white font-bold text-xs shadow-sm transition-all flex items-center gap-1.5 cursor-pointer">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                                </svg>
                                <span>Add Category</span>
                            </button>
                        @endif
                    @endauth

                    <a href="{{ route('products.index') }}" class="h-9 px-4 rounded-xl bg-white/10 hover:bg-white/20 text-white font-bold text-xs border border-white/10 transition-all flex items-center gap-1.5 group">
                        <span>Browse Products</span>
                        <svg class="w-3.5 h-3.5 text-slate-300 group-hover:translate-x-0.5 transition-transform" fill="none" viewBox="0 0 24 24" stroke-width="2.3" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                        </svg>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Category Cards Grid (100% Database-Driven Icons, Colors & Metadata) -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5">
        @foreach($categories as $category)
            @php
                $catColor = $category->color ?: '#4F46E5';
                $catIcon = $category->icon ?: 'fa-tag';
                $isFaIcon = str_starts_with($catIcon, 'fa-');
            @endphp

            <div class="relative bg-white rounded-3xl border border-slate-200/90 hover:border-slate-300 overflow-hidden shadow-2xs hover:shadow-xl hover:-translate-y-1 transition-all duration-300 p-5 sm:p-6 flex flex-col justify-between group" style="border-top: 3px solid {{ $catColor }};">
                <!-- Top Header: DB Icon & Product Count Badge -->
                <div>
                    <div class="flex items-center justify-between gap-2 mb-4">
                        <div class="w-12 h-12 rounded-2xl border flex items-center justify-center text-xl shadow-xs group-hover:scale-110 transition-transform duration-300 shrink-0"
                             style="background-color: {{ $catColor }}15; border-color: {{ $catColor }}35; color: {{ $catColor }};">
                            @if($isFaIcon)
                                <i class="fa-solid {{ $catIcon }}"></i>
                            @else
                                <span>{{ $catIcon }}</span>
                            @endif
                        </div>

                        <span class="px-2.5 py-1 rounded-xl text-[11px] font-extrabold border flex items-center gap-1.5 shadow-2xs whitespace-nowrap"
                              style="background-color: {{ $catColor }}12; border-color: {{ $catColor }}30; color: {{ $catColor }};">
                            <span class="w-1.5 h-1.5 rounded-full" style="background-color: {{ $catColor }};"></span>
                            <span>{{ $category->products_count }} {{ Str::plural('Item', $category->products_count) }}</span>
                        </span>
                    </div>

                    <!-- Category Title -->
                    <h2 class="text-lg font-black text-slate-900 group-hover:text-indigo-600 transition-colors tracking-tight font-display mb-2">
                        <a href="{{ route('products.index', ['category' => $category->name]) }}" class="hover:underline">
                            {{ $category->name }}
                        </a>
                    </h2>

                    <!-- Category Description -->
                    <p class="text-xs text-slate-500 font-medium leading-relaxed line-clamp-2 mb-6">
                        {{ $category->description ?: 'Browse the curated department collection of ' . $category->name . ' on ShopNext.' }}
                    </p>
                </div>

                <!-- Footer Actions -->
                <div class="pt-4 border-t border-slate-100 flex items-center justify-between gap-2">
                    <a href="{{ route('products.index', ['category' => $category->name]) }}" class="h-9 px-3.5 rounded-xl bg-slate-100 hover:bg-indigo-50 text-slate-700 hover:text-indigo-600 border border-slate-200/90 hover:border-indigo-200 text-xs font-extrabold transition-all flex items-center gap-1.5 shadow-2xs group/btn">
                        <span>Explore</span>
                        <svg class="w-3.5 h-3.5 text-slate-400 group-hover/btn:text-indigo-600 group-hover/btn:translate-x-0.5 transition-all" fill="none" viewBox="0 0 24 24" stroke-width="2.3" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                        </svg>
                    </a>

                    <!-- Admin / Seller Management Tools -->
                    @auth
                        @if(auth()->user()->isSeller() || auth()->user()->isAdmin())
                            <div class="flex items-center gap-1">
                                <button type="button" 
                                        onclick="openEditCategoryModal({{ $category->id }}, '{{ addslashes($category->name) }}', '{{ addslashes($category->icon ?? 'fa-tag') }}', '{{ addslashes($category->color ?? '#4F46E5') }}', '{{ addslashes($category->description ?? '') }}')"
                                        class="h-8 px-2.5 rounded-lg bg-slate-50 hover:bg-indigo-50 text-slate-600 hover:text-indigo-600 text-xs font-bold border border-slate-200/80 transition cursor-pointer" 
                                        title="Edit Category">
                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10"/></svg>
                                </button>

                                @if($category->products_count === 0)
                                    <form action="{{ route('seller.categories.destroy', $category) }}" method="POST" data-confirm-title="Delete Category" data-confirm="Are you sure you want to delete category '{{ $category->name }}'?" data-confirm-btn="Delete Category" class="inline m-0">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="h-8 w-8 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-600 border border-rose-200 flex items-center justify-center transition cursor-pointer" title="Delete Empty Category">
                                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/></svg>
                                        </button>
                                    </form>
                                @endif
                            </div>
                        @endif
                    @endauth
                </div>
            </div>
        @endforeach
    </div>

    <!-- Pagination -->
    <div class="mt-8">
        {{ $categories->links() }}
    </div>

    <!-- Modal: Add New Category -->
    <div id="addCategoryModal" class="hidden fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
        <div class="bg-white rounded-3xl p-6 sm:p-7 max-w-md w-full shadow-2xl border border-slate-200 animate-in fade-in zoom-in-95 duration-150">
            <div class="flex items-center justify-between mb-4 pb-3 border-b border-slate-100">
                <div class="flex items-center gap-2.5">
                    <span class="w-9 h-9 rounded-xl bg-indigo-100 text-indigo-700 flex items-center justify-center font-bold text-base">📦</span>
                    <div>
                        <h3 class="text-base font-extrabold text-slate-900">Add New Category</h3>
                        <p class="text-[11px] text-slate-400">Register a new store department</p>
                    </div>
                </div>
                <button type="button" onclick="closeAddCategoryModal()" class="w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-500 flex items-center justify-center font-bold text-sm transition cursor-pointer">&times;</button>
            </div>

            <form action="{{ route('seller.categories.store') }}" method="POST">
                @csrf
                <div class="space-y-4 text-xs font-bold text-slate-700">
                    <div>
                        <label class="block mb-1.5">Category Name <span class="text-rose-500">*</span></label>
                        <input type="text" name="name" id="addCategoryNameInput" required placeholder="e.g. Smart Watches & Wearables" class="w-full px-4 py-2.5 rounded-2xl bg-slate-50 border border-slate-200 text-sm font-semibold outline-none focus:bg-white focus:border-indigo-600 focus:ring-2 focus:ring-indigo-600/20">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <div class="sm:col-span-2">
                            <label class="block mb-1.5">FontAwesome Icon Class</label>
                            <input type="text" name="icon" id="addCategoryIconInput" value="fa-tag" placeholder="e.g. fa-laptop, fa-shirt" class="w-full px-4 py-2.5 rounded-2xl bg-slate-50 border border-slate-200 text-sm font-mono font-semibold outline-none focus:bg-white focus:border-indigo-600 focus:ring-2 focus:ring-indigo-600/20">
                        </div>
                        <div>
                            <label class="block mb-1.5">Theme Color</label>
                            <input type="color" name="color" id="addCategoryColorInput" value="#4F46E5" class="w-full h-[42px] p-1 rounded-2xl bg-slate-50 border border-slate-200 cursor-pointer">
                        </div>
                    </div>
                    <!-- Quick Icon Presets -->
                    <div class="flex flex-wrap items-center gap-1.5">
                        <span class="text-[10px] text-slate-400 font-semibold mr-1">Icons:</span>
                        @foreach(['fa-laptop', 'fa-shirt', 'fa-basket-shopping', 'fa-couch', 'fa-utensils', 'fa-dumbbell', 'fa-book-open', 'fa-gem', 'fa-gamepad', 'fa-gift'] as $preset)
                            <button type="button" onclick="document.getElementById('addCategoryIconInput').value='{{ $preset }}'" class="w-7 h-7 rounded-lg bg-slate-100 hover:bg-indigo-100 border border-slate-200 text-xs text-slate-700 flex items-center justify-center transition cursor-pointer" title="{{ $preset }}">
                                <i class="fa-solid {{ $preset }}"></i>
                            </button>
                        @endforeach
                    </div>

                    <div>
                        <label class="block mb-1.5">Short Description</label>
                        <textarea name="description" rows="2" placeholder="Brief summary of products in this department..." class="w-full px-4 py-2.5 rounded-2xl bg-slate-50 border border-slate-200 text-sm font-medium outline-none focus:bg-white focus:border-indigo-600 focus:ring-2 focus:ring-indigo-600/20"></textarea>
                    </div>

                    <div class="pt-2 flex items-center justify-end gap-2 border-t border-slate-100">
                        <button type="button" onclick="closeAddCategoryModal()" class="px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-600 transition font-bold cursor-pointer">
                            Cancel
                        </button>
                        <button type="submit" class="px-5 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white transition font-extrabold shadow-sm cursor-pointer">
                            Save Category
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal: Edit Category -->
    <div id="editCategoryModal" class="hidden fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
        <div class="bg-white rounded-3xl p-6 sm:p-7 max-w-md w-full shadow-2xl border border-slate-200 animate-in fade-in zoom-in-95 duration-150">
            <div class="flex items-center justify-between mb-4 pb-3 border-b border-slate-100">
                <div class="flex items-center gap-2.5">
                    <span class="w-9 h-9 rounded-xl bg-purple-100 text-purple-700 flex items-center justify-center font-bold text-base">✏️</span>
                    <div>
                        <h3 class="text-base font-extrabold text-slate-900">Edit Category</h3>
                        <p class="text-[11px] text-slate-400">Update department details &amp; icon</p>
                    </div>
                </div>
                <button type="button" onclick="closeEditCategoryModal()" class="w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-500 flex items-center justify-center font-bold text-sm transition cursor-pointer">&times;</button>
            </div>

            <form id="editCategoryForm" method="POST">
                @csrf
                @method('PUT')
                <div class="space-y-4 text-xs font-bold text-slate-700">
                    <div>
                        <label class="block mb-1.5">Category Name <span class="text-rose-500">*</span></label>
                        <input type="text" name="name" id="editCategoryNameInput" required class="w-full px-4 py-2.5 rounded-2xl bg-slate-50 border border-slate-200 text-sm font-semibold outline-none focus:bg-white focus:border-purple-600 focus:ring-2 focus:ring-purple-600/20">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <div class="sm:col-span-2">
                            <label class="block mb-1.5">FontAwesome Icon Class</label>
                            <input type="text" name="icon" id="editCategoryIconInput" class="w-full px-4 py-2.5 rounded-2xl bg-slate-50 border border-slate-200 text-sm font-mono font-semibold outline-none focus:bg-white focus:border-purple-600 focus:ring-2 focus:ring-purple-600/20">
                        </div>
                        <div>
                            <label class="block mb-1.5">Theme Color</label>
                            <input type="color" name="color" id="editCategoryColorInput" value="#4F46E5" class="w-full h-[42px] p-1 rounded-2xl bg-slate-50 border border-slate-200 cursor-pointer">
                        </div>
                    </div>
                    <!-- Quick Icon Presets -->
                    <div class="flex flex-wrap items-center gap-1.5">
                        <span class="text-[10px] text-slate-400 font-semibold mr-1">Icons:</span>
                        @foreach(['fa-laptop', 'fa-shirt', 'fa-basket-shopping', 'fa-couch', 'fa-utensils', 'fa-dumbbell', 'fa-book-open', 'fa-gem', 'fa-gamepad', 'fa-gift'] as $preset)
                            <button type="button" onclick="document.getElementById('editCategoryIconInput').value='{{ $preset }}'" class="w-7 h-7 rounded-lg bg-slate-100 hover:bg-purple-100 border border-slate-200 text-xs text-slate-700 flex items-center justify-center transition cursor-pointer" title="{{ $preset }}">
                                <i class="fa-solid {{ $preset }}"></i>
                            </button>
                        @endforeach
                    </div>

                    <div>
                        <label class="block mb-1.5">Short Description</label>
                        <textarea name="description" id="editCategoryDescInput" rows="2" class="w-full px-4 py-2.5 rounded-2xl bg-slate-50 border border-slate-200 text-sm font-medium outline-none focus:bg-white focus:border-purple-600 focus:ring-2 focus:ring-purple-600/20"></textarea>
                    </div>

                    <div class="pt-2 flex items-center justify-end gap-2 border-t border-slate-100">
                        <button type="button" onclick="closeEditCategoryModal()" class="px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-600 transition font-bold cursor-pointer">
                            Cancel
                        </button>
                        <button type="submit" class="px-5 py-2.5 rounded-xl bg-purple-600 hover:bg-purple-700 text-white transition font-extrabold shadow-sm cursor-pointer">
                            Update Category
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

</div>

<script>
    function openAddCategoryModal() {
        document.getElementById('addCategoryModal').classList.remove('hidden');
        setTimeout(() => document.getElementById('addCategoryNameInput').focus(), 50);
    }

    function closeAddCategoryModal() {
        document.getElementById('addCategoryModal').classList.add('hidden');
    }

    function openEditCategoryModal(id, name, icon, color, desc) {
        const form = document.getElementById('editCategoryForm');
        form.action = `/seller/categories/${id}`;
        document.getElementById('editCategoryNameInput').value = name;
        document.getElementById('editCategoryIconInput').value = icon || 'fa-tag';
        document.getElementById('editCategoryColorInput').value = color || '#4F46E5';
        document.getElementById('editCategoryDescInput').value = desc;
        document.getElementById('editCategoryModal').classList.remove('hidden');
        setTimeout(() => document.getElementById('editCategoryNameInput').focus(), 50);
    }

    function closeEditCategoryModal() {
        document.getElementById('editCategoryModal').classList.add('hidden');
    }
</script>
@endsection
