@extends('layouts.app')

@section('title', 'Product Categories & Departments - ShopNext')

@section('content')
<div class="w-full">

    <!-- Unified Seller Navigation Hub -->
    @if(auth()->check() && (auth()->user()->isSeller() || auth()->user()->isAdmin()))
        @include('partials.seller-nav')
    @endif

    <!-- Flash Notifications -->
    @if(session('success'))
        <div class="mb-6 p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs sm:text-sm font-bold flex items-center justify-between shadow-2xs animate-in fade-in duration-200">
            <div class="flex items-center gap-2.5">
                <span class="w-7 h-7 rounded-xl bg-emerald-600 text-white flex items-center justify-center text-xs shrink-0">✓</span>
                <span>{{ session('success') }}</span>
            </div>
            <button type="button" onclick="this.parentElement.remove()" class="text-emerald-500 hover:text-emerald-800 text-lg font-bold cursor-pointer">&times;</button>
        </div>
    @endif

    @if(session('error'))
        <div class="mb-6 p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-xs sm:text-sm font-bold flex items-center justify-between shadow-2xs animate-in fade-in duration-200">
            <div class="flex items-center gap-2.5">
                <span class="w-7 h-7 rounded-xl bg-rose-600 text-white flex items-center justify-center text-xs shrink-0">&times;</span>
                <span>{{ session('error') }}</span>
            </div>
            <button type="button" onclick="this.parentElement.remove()" class="text-rose-500 hover:text-rose-800 text-lg font-bold cursor-pointer">&times;</button>
        </div>
    @endif

    <!-- Modern Hero Header (Dark Slate / Indigo Gradient) -->
    <div class="rounded-3xl p-6 sm:p-8 text-white shadow-xl bg-gradient-to-r from-slate-900 via-slate-800 to-indigo-950 border border-slate-800 mb-8 relative overflow-hidden">
        <div class="absolute -right-16 -top-16 w-80 h-80 bg-indigo-500/10 rounded-full blur-3xl pointer-events-none"></div>

        <div class="relative z-10 flex flex-col lg:flex-row lg:items-center justify-between gap-6">
            <div>
                <div class="flex flex-wrap items-center gap-2 mb-2.5">
                    <span class="px-3 py-1 rounded-full text-xs font-black uppercase tracking-wider bg-indigo-950/80 text-indigo-300 border border-indigo-700/50">
                        Product Taxonomy &amp; Departments
                    </span>
                    <span class="px-3 py-1 rounded-full text-xs font-black uppercase tracking-wider bg-emerald-950/80 text-emerald-300 border border-emerald-700/50">
                        {{ $categories->total() ?? count($categories) }} Active Categories
                    </span>
                </div>
                <h1 class="text-2xl sm:text-4xl font-black font-display tracking-tight text-white">
                    Explore Product Categories
                </h1>
                <p class="text-xs sm:text-sm font-medium text-slate-300 mt-2 max-w-2xl leading-relaxed">
                    Organize and discover authentic retail merchandise by department. Filter through flagship smartphones, studio audio, precision laptops, apparel, and home essentials.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-3 shrink-0">
                @auth
                    @if(auth()->user()->isSeller() || auth()->user()->isAdmin())
                        <button type="button" onclick="openAddCategoryModal()" class="h-11 px-5 rounded-2xl bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-500 hover:to-teal-500 text-white font-extrabold text-xs sm:text-sm shadow-md shadow-emerald-600/20 transition-all flex items-center gap-2 active:scale-[0.98] cursor-pointer">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                            </svg>
                            <span>Add New Category</span>
                        </button>
                    @endif
                @endauth

                <a href="{{ route('products.index') }}" class="h-11 px-5 rounded-2xl bg-white/10 hover:bg-white/20 text-white font-bold text-xs sm:text-sm border border-white/10 transition-all flex items-center gap-2 shadow-2xs">
                    <span>Browse All Products</span>
                    <svg class="w-4 h-4 text-slate-300" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                    </svg>
                </a>
            </div>
        </div>
    </div>

    <!-- Category Cards Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
        @foreach($categories as $category)
            @php
                // Distinct thematic styling based on category slug or id
                $slug = $category->slug ?? Str::slug($category->name);
                $theme = match(true) {
                    str_contains($slug, 'smart') || str_contains($slug, 'gadget') || str_contains($slug, 'phone') => [
                        'bg' => 'from-indigo-500/10 to-purple-500/10',
                        'border' => 'border-indigo-100',
                        'iconBg' => 'bg-indigo-50 border-indigo-200/80 text-indigo-700',
                        'accent' => 'text-indigo-600',
                        'badge' => 'bg-indigo-50 text-indigo-700 border-indigo-200',
                    ],
                    str_contains($slug, 'laptop') || str_contains($slug, 'computer') => [
                        'bg' => 'from-blue-500/10 to-cyan-500/10',
                        'border' => 'border-blue-100',
                        'iconBg' => 'bg-blue-50 border-blue-200/80 text-blue-700',
                        'accent' => 'text-blue-600',
                        'badge' => 'bg-blue-50 text-blue-700 border-blue-200',
                    ],
                    str_contains($slug, 'audio') || str_contains($slug, 'headphone') || str_contains($slug, 'sound') => [
                        'bg' => 'from-amber-500/10 to-orange-500/10',
                        'border' => 'border-amber-100',
                        'iconBg' => 'bg-amber-50 border-amber-200/80 text-amber-700',
                        'accent' => 'text-amber-600',
                        'badge' => 'bg-amber-50 text-amber-700 border-amber-200',
                    ],
                    str_contains($slug, 'fashion') || str_contains($slug, 'apparel') || str_contains($slug, 'cloth') => [
                        'bg' => 'from-rose-500/10 to-pink-500/10',
                        'border' => 'border-rose-100',
                        'iconBg' => 'bg-rose-50 border-rose-200/80 text-rose-700',
                        'accent' => 'text-rose-600',
                        'badge' => 'bg-rose-50 text-rose-700 border-rose-200',
                    ],
                    str_contains($slug, 'home') || str_contains($slug, 'living') => [
                        'bg' => 'from-emerald-500/10 to-teal-500/10',
                        'border' => 'border-emerald-100',
                        'iconBg' => 'bg-emerald-50 border-emerald-200/80 text-emerald-700',
                        'accent' => 'text-emerald-600',
                        'badge' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                    ],
                    str_contains($slug, 'game') || str_contains($slug, 'console') => [
                        'bg' => 'from-purple-500/10 to-fuchsia-500/10',
                        'border' => 'border-purple-100',
                        'iconBg' => 'bg-purple-50 border-purple-200/80 text-purple-700',
                        'accent' => 'text-purple-600',
                        'badge' => 'bg-purple-50 text-purple-700 border-purple-200',
                    ],
                    default => [
                        'bg' => 'from-slate-500/10 to-indigo-500/10',
                        'border' => 'border-slate-200',
                        'iconBg' => 'bg-slate-50 border-slate-200 text-slate-700',
                        'accent' => 'text-indigo-600',
                        'badge' => 'bg-slate-100 text-slate-700 border-slate-200',
                    ],
                };
            @endphp

            <div class="relative bg-white rounded-3xl border border-slate-200/90 hover:border-indigo-400 overflow-hidden shadow-2xs hover:shadow-xl hover:-translate-y-1.5 transition-all duration-300 p-6 flex flex-col justify-between group">
                <!-- Top Header: Icon & Product Count Badge -->
                <div>
                    <div class="flex items-center justify-between mb-5">
                        <div class="w-14 h-14 rounded-2xl {{ $theme['iconBg'] }} border flex items-center justify-center text-3xl shadow-xs group-hover:scale-110 transition-transform duration-300 select-none">
                            {{ $category->icon ?: '📦' }}
                        </div>

                        <span class="px-2.5 py-1 rounded-xl text-[11px] font-extrabold border {{ $theme['badge'] }} flex items-center gap-1.5 shadow-2xs">
                            <span class="w-1.5 h-1.5 rounded-full bg-current opacity-80"></span>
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
                                        onclick="openEditCategoryModal({{ $category->id }}, '{{ addslashes($category->name) }}', '{{ addslashes($category->icon ?? '📦') }}', '{{ addslashes($category->description ?? '') }}')"
                                        class="h-8 px-2.5 rounded-lg bg-slate-50 hover:bg-indigo-50 text-slate-600 hover:text-indigo-600 text-xs font-bold border border-slate-200/80 transition cursor-pointer" 
                                        title="Edit Category">
                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10"/></svg>
                                </button>

                                @if($category->products_count === 0)
                                    <form action="{{ route('seller.categories.destroy', $category) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete category \'{{ $category->name }}\'?');" class="inline m-0">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="h-8 w-8 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-600 text-xs font-bold border border-rose-200 flex items-center justify-center transition cursor-pointer" title="Delete Empty Category">
                                            &times;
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

                    <div>
                        <label class="block mb-1.5">Emoji Icon</label>
                        <input type="text" name="icon" id="addCategoryIconInput" value="📦" placeholder="e.g. 📱, 🎧, ⌚" class="w-full px-4 py-2.5 rounded-2xl bg-slate-50 border border-slate-200 text-sm font-semibold outline-none focus:bg-white focus:border-indigo-600 focus:ring-2 focus:ring-indigo-600/20">
                        <!-- Quick Emoji Presets -->
                        <div class="flex flex-wrap items-center gap-1.5 mt-2">
                            <span class="text-[10px] text-slate-400 font-semibold mr-1">Quick Presets:</span>
                            @foreach(['📱', '💻', '🎧', '👕', '🏠', '🎮', '⌚', '📷', '⚡', '👟', '🎒', '📦'] as $preset)
                                <button type="button" onclick="document.getElementById('addCategoryIconInput').value='{{ $preset }}'" class="w-7 h-7 rounded-lg bg-slate-100 hover:bg-indigo-100 border border-slate-200 text-xs flex items-center justify-center transition cursor-pointer">
                                    {{ $preset }}
                                </button>
                            @endforeach
                        </div>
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

                    <div>
                        <label class="block mb-1.5">Emoji Icon</label>
                        <input type="text" name="icon" id="editCategoryIconInput" class="w-full px-4 py-2.5 rounded-2xl bg-slate-50 border border-slate-200 text-sm font-semibold outline-none focus:bg-white focus:border-purple-600 focus:ring-2 focus:ring-purple-600/20">
                        <!-- Quick Emoji Presets -->
                        <div class="flex flex-wrap items-center gap-1.5 mt-2">
                            <span class="text-[10px] text-slate-400 font-semibold mr-1">Quick Presets:</span>
                            @foreach(['📱', '💻', '🎧', '👕', '🏠', '🎮', '⌚', '📷', '⚡', '👟', '🎒', '📦'] as $preset)
                                <button type="button" onclick="document.getElementById('editCategoryIconInput').value='{{ $preset }}'" class="w-7 h-7 rounded-lg bg-slate-100 hover:bg-purple-100 border border-slate-200 text-xs flex items-center justify-center transition cursor-pointer">
                                    {{ $preset }}
                                </button>
                            @endforeach
                        </div>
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

    function openEditCategoryModal(id, name, icon, desc) {
        const form = document.getElementById('editCategoryForm');
        form.action = `/seller/categories/${id}`;
        document.getElementById('editCategoryNameInput').value = name;
        document.getElementById('editCategoryIconInput').value = icon;
        document.getElementById('editCategoryDescInput').value = desc;
        document.getElementById('editCategoryModal').classList.remove('hidden');
        setTimeout(() => document.getElementById('editCategoryNameInput').focus(), 50);
    }

    function closeEditCategoryModal() {
        document.getElementById('editCategoryModal').classList.add('hidden');
    }
</script>
@endsection
