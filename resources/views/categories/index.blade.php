@extends('layouts.app')

@section('title', 'Product Categories - ShopNext')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
        <div>
            <h1 class="text-2xl sm:text-3xl font-black text-slate-900 font-display">Product Categories</h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">Organize and browse products by department</p>
        </div>

        @auth
            @if(auth()->user()->isSeller() || auth()->user()->isAdmin())
                <button type="button" onclick="document.getElementById('add-category-modal').classList.toggle('hidden')" class="px-5 py-2.5 rounded-2xl bg-indigo-600 hover:bg-indigo-700 text-white font-bold text-xs sm:text-sm shadow-sm transition">
                    + Add New Category
                </button>
            @endif
        @endauth
    </div>

    <!-- Category Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
        @foreach($categories as $category)
            <div class="bg-white rounded-3xl border border-slate-200 overflow-hidden shadow-xs hover:shadow-lg transition p-6 flex flex-col justify-between group">
                <div>
                    <div class="w-14 h-14 rounded-2xl bg-indigo-50 border border-indigo-100 flex items-center justify-center text-3xl mb-4 group-hover:scale-110 transition">
                        {{ $category->icon ?? '📦' }}
                    </div>

                    <h3 class="text-base font-extrabold text-slate-900 mb-1">
                        <a href="{{ route('products.index', ['category' => $category->name]) }}" class="hover:text-indigo-600 transition">
                            {{ $category->name }}
                        </a>
                    </h3>

                    <p class="text-xs text-slate-500 mb-4 line-clamp-2 leading-relaxed">
                        {{ $category->description ?? 'Browse the best collection of ' . $category->name . ' on ShopNext.' }}
                    </p>
                </div>

                <div class="pt-4 border-t border-slate-100 flex items-center justify-between">
                    <span class="text-xs font-bold text-indigo-600">
                        {{ $category->products_count }} {{ Str::plural('Product', $category->products_count) }}
                    </span>
                    <a href="{{ route('products.index', ['category' => $category->name]) }}" class="h-8 px-3 rounded-xl bg-slate-100 hover:bg-indigo-50 text-slate-700 hover:text-indigo-600 border border-slate-200/80 hover:border-indigo-200 text-xs font-bold transition-all flex items-center gap-1.5 shadow-2xs group">
                        <span>Explore</span>
                        <svg class="w-3.5 h-3.5 text-slate-400 group-hover:text-indigo-600 group-hover:translate-x-0.5 transition-all" fill="none" viewBox="0 0 24 24" stroke-width="2.3" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                        </svg>
                    </a>
                </div>
            </div>
        @endforeach
    </div>

    <!-- Add Category Modal for Sellers / Admin (Section 4.7) -->
    @auth
        @if(auth()->user()->isSeller() || auth()->user()->isAdmin())
            <div id="add-category-modal" class="hidden fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-xs flex items-center justify-center p-4">
                <div class="bg-white rounded-3xl p-6 sm:p-8 max-w-md w-full shadow-2xl border border-slate-200">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-bold text-slate-900">Add New Category</h3>
                        <button type="button" onclick="document.getElementById('add-category-modal').classList.add('hidden')" class="text-slate-400 hover:text-slate-600 text-xl font-bold">&times;</button>
                    </div>

                    <form action="{{ route('seller.categories.store') }}" method="POST">
                        @csrf
                        <div class="space-y-4 text-xs font-bold text-slate-700">
                            <div>
                                <label class="block mb-1">Category Name *</label>
                                <input type="text" name="name" required placeholder="e.g. Smart Watches & Wearables" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm font-normal outline-none focus:ring-2 focus:ring-indigo-500">
                            </div>

                            <div>
                                <label class="block mb-1">Emoji Icon</label>
                                <input type="text" name="icon" placeholder="e.g. ⌚ or 🎧" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm font-normal outline-none focus:ring-2 focus:ring-indigo-500">
                            </div>

                            <div>
                                <label class="block mb-1">Short Description</label>
                                <textarea name="description" rows="2" placeholder="Brief overview of items in this category..." class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm font-normal outline-none focus:ring-2 focus:ring-indigo-500"></textarea>
                            </div>

                            <div class="pt-2 flex items-center justify-end gap-2">
                                <button type="button" onclick="document.getElementById('add-category-modal').classList.add('hidden')" class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-600 transition">
                                    Cancel
                                </button>
                                <button type="submit" class="px-5 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white transition">
                                    Save Category
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        @endif
    @endauth
</div>
@endsection
