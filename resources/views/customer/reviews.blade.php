@extends('layouts.app')

@section('title', 'My Product Reviews - ShopNext')

@section('content')
<div class="w-full max-w-6xl mx-auto">

    <!-- Top Navigation Hub (Synchronized with Customer Dashboard) -->
    <div class="flex flex-wrap items-center gap-1.5 sm:gap-2 mb-6 sm:mb-8 bg-white/80 backdrop-blur-md p-2 rounded-2xl border border-slate-200/80 shadow-2xs">
        <a href="{{ route('customer.dashboard') }}" class="h-10 px-4 rounded-xl text-xs font-bold text-slate-600 hover:text-indigo-600 hover:bg-slate-100/80 transition-all duration-200 flex items-center gap-2 group">
            <svg class="w-4 h-4 text-slate-400 group-hover:text-indigo-600 transition-colors" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25a2.25 2.25 0 0113.5 18v-2.25z" />
            </svg>
            <span>Overview</span>
        </a>

        <a href="{{ route('customer.orders') }}" class="h-10 px-4 rounded-xl text-xs font-bold text-slate-600 hover:text-indigo-600 hover:bg-slate-100/80 transition-all duration-200 flex items-center gap-2 group">
            <svg class="w-4 h-4 text-slate-400 group-hover:text-indigo-600 transition-colors" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z" />
            </svg>
            <span>My Orders {{ isset($counts['all']) ? '(' . $counts['all'] . ')' : '' }}</span>
        </a>

        <a href="{{ route('cart.index') }}" class="h-10 px-4 rounded-xl text-xs font-bold text-slate-600 hover:text-indigo-600 hover:bg-slate-100/80 transition-all duration-200 flex items-center gap-2 group">
            <svg class="w-4 h-4 text-slate-400 group-hover:text-indigo-600 transition-colors" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 00-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.148a.75.75 0 00-.718-.977H5.25m2.25 8.125l-1.05-5.25m0 0l-.383-1.437M7.5 14.25L5.106 5.25m0 0H3.75M16.5 19.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zm-7.5 0a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0z" />
            </svg>
            <span>Shopping Cart {{ isset($counts['cart']) ? '(' . $counts['cart'] . ')' : '' }}</span>
        </a>

        <a href="{{ route('customer.reviews') }}" class="h-10 px-4 rounded-xl text-xs font-extrabold bg-indigo-50 text-indigo-700 border-2 border-indigo-400 shadow-xs flex items-center gap-2">
            <svg class="w-4 h-4 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M11.48 3.499a.562.562 0 011.04 0l2.125 5.111a.563.563 0 00.475.345l5.518.442c.499.04.701.663.321.988l-4.204 3.602a.563.563 0 00-.182.557l1.285 5.385a.562.562 0 01-.84.61l-4.725-2.885a.563.563 0 00-.586 0L6.982 20.54a.562.562 0 01-.84-.61l1.285-5.386a.562.562 0 00-.182-.557l-4.204-3.602a.563.563 0 01.321-.988l5.518-.442a.563.563 0 00.475-.345L11.48 3.5z" />
            </svg>
            <span>My Product Reviews {{ isset($counts['reviews']) ? '(' . $counts['reviews'] . ')' : '' }}</span>
        </a>

        <a href="{{ route('customer.profile') }}" class="h-10 px-4 rounded-xl text-xs font-bold text-slate-600 hover:text-indigo-600 hover:bg-slate-100/80 transition-all duration-200 flex items-center gap-2 group">
            <svg class="w-4 h-4 text-slate-400 group-hover:text-indigo-600 transition-colors" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
            </svg>
            <span>Profile &amp; Settings</span>
        </a>
    </div>

    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
        <div>
            <div class="flex items-center gap-3">
                <h1 class="text-2xl sm:text-3xl font-black text-slate-900 font-display tracking-tight">My Product Reviews</h1>
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-extrabold bg-indigo-50 text-indigo-700 border border-indigo-200">
                    <span class="w-1.5 h-1.5 rounded-full bg-indigo-500"></span>
                    <span>{{ $reviews->total() }} {{ \Illuminate\Support\Str::plural('Review', $reviews->total()) }}</span>
                </span>
            </div>
            <p class="text-xs sm:text-sm text-slate-500 mt-1 font-medium">Ratings, customer feedback, and purchase testimonials you've published across ShopNext</p>
        </div>

        <a href="{{ route('customer.dashboard') }}" class="h-10 px-4 rounded-xl bg-white hover:bg-slate-50 text-slate-700 hover:text-indigo-600 border border-slate-200/90 text-xs font-bold transition-all duration-200 flex items-center gap-2 shadow-2xs hover:shadow-xs active:scale-[0.98] group self-start sm:self-auto">
            <svg class="w-4 h-4 text-slate-400 group-hover:text-indigo-600 group-hover:-translate-x-0.5 transition-all" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
            </svg>
            <span>Back to Dashboard</span>
        </a>
    </div>

    <!-- Flash Notification Banners -->
    @if(session('success'))
        <div class="mb-6 p-4 rounded-2xl bg-emerald-50/90 border border-emerald-200 text-emerald-950 text-xs sm:text-sm font-bold flex items-center justify-between shadow-2xs backdrop-blur-sm animate-fade-in">
            <div class="flex items-center gap-3">
                <div class="w-7 h-7 rounded-xl bg-emerald-600 text-white flex items-center justify-center shrink-0 shadow-sm shadow-emerald-600/30">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                    </svg>
                </div>
                <span>{{ session('success') }}</span>
            </div>
            <button type="button" onclick="this.parentElement.remove()" class="text-emerald-700 hover:text-emerald-900 p-1.5 rounded-lg hover:bg-emerald-100/60 transition cursor-pointer">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
    @endif

    @if(session('error'))
        <div class="mb-6 p-4 rounded-2xl bg-rose-50/90 border border-rose-200 text-rose-950 text-xs sm:text-sm font-bold flex items-center justify-between shadow-2xs backdrop-blur-sm animate-fade-in">
            <div class="flex items-center gap-3">
                <div class="w-7 h-7 rounded-xl bg-rose-600 text-white flex items-center justify-center shrink-0 shadow-sm shadow-rose-600/30">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </div>
                <span>{{ session('error') }}</span>
            </div>
            <button type="button" onclick="this.parentElement.remove()" class="text-rose-700 hover:text-rose-900 p-1.5 rounded-lg hover:bg-rose-100/60 transition cursor-pointer">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
    @endif

    <!-- Mini KPI Stat Bar -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-8">
        <div class="bg-white rounded-2xl p-4 sm:p-5 border border-slate-200/90 shadow-2xs flex items-center justify-between">
            <div>
                <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block mb-1">Total Reviews</span>
                <span class="text-2xl font-black font-display text-slate-900">{{ $reviews->total() }}</span>
            </div>
            <div class="w-10 h-10 rounded-xl bg-indigo-50 border border-indigo-100 text-indigo-600 flex items-center justify-center shadow-2xs">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 8.25h9m-9 3H12m-9.75 1.51c0 1.6 1.123 2.994 2.707 3.227 1.129.166 2.27.293 3.423.379.35.026.67.21.865.501L12 21l2.755-4.133a1.14 1.14 0 01.865-.501 48.172 48.172 0 003.423-.379c1.584-.233 2.707-1.626 2.707-3.228V6.741c0-1.602-1.123-2.995-2.707-3.228A48.394 48.394 0 0012 3c-2.392 0-4.744.175-7.043.513C3.373 3.746 2.25 5.14 2.25 6.741v6.018z" />
                </svg>
            </div>
        </div>

        <div class="bg-white rounded-2xl p-4 sm:p-5 border border-slate-200/90 shadow-2xs flex items-center justify-between">
            <div>
                <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block mb-1">Average Rating</span>
                <div class="flex items-center gap-1.5">
                    <span class="text-2xl font-black font-display text-amber-500">{{ number_format($avgRating, 1) }}</span>
                    <span class="text-xs text-slate-400 font-bold">/ 5.0</span>
                </div>
            </div>
            <div class="w-10 h-10 rounded-xl bg-amber-50 border border-amber-100 text-amber-500 flex items-center justify-center shadow-2xs">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                </svg>
            </div>
        </div>

        <div class="bg-white rounded-2xl p-4 sm:p-5 border border-slate-200/90 shadow-2xs flex items-center justify-between">
            <div>
                <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block mb-1">Verified Purchases</span>
                <span class="text-2xl font-black font-display text-emerald-600">100%</span>
            </div>
            <div class="w-10 h-10 rounded-xl bg-emerald-50 border border-emerald-100 text-emerald-600 flex items-center justify-center shadow-2xs">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12c0 1.268-.63 2.39-1.593 3.068a3.745 3.745 0 01-1.043 3.296 3.745 3.745 0 01-3.296 1.043A3.745 3.745 0 0112 21c-1.268 0-2.39-.63-3.068-1.593a3.746 3.746 0 01-3.296-1.043 3.745 3.745 0 01-1.043-3.296A3.745 3.745 0 013 12c0-1.268.63-2.39 1.593-3.068a3.745 3.745 0 011.043-3.296 3.746 3.746 0 013.296-1.043A3.746 3.746 0 0112 3c1.268 0 2.39.63 3.068 1.593a3.746 3.746 0 013.296 1.043 3.746 3.746 0 011.043 3.296A3.745 3.745 0 0121 12z" />
                </svg>
            </div>
        </div>
    </div>

    <!-- Reviews Content Section -->
    @if($reviews->isEmpty())
        <div class="bg-white rounded-3xl p-10 sm:p-14 text-center border border-slate-200/90 shadow-2xs max-w-lg mx-auto">
            <div class="w-16 h-16 rounded-2xl bg-amber-50 border border-amber-100 text-amber-500 flex items-center justify-center mx-auto mb-4 shadow-sm">
                <svg class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M11.48 3.499a.562.562 0 011.04 0l2.125 5.111a.563.563 0 00.475.345l5.518.442c.499.04.701.663.321.988l-4.204 3.602a.563.563 0 00-.182.557l1.285 5.385a.562.562 0 01-.84.61l-4.725-2.885a.563.563 0 00-.586 0L6.982 20.54a.562.562 0 01-.84-.61l1.285-5.386a.562.562 0 00-.182-.557l-4.204-3.602a.563.563 0 01.321-.988l5.518-.442a.563.563 0 00.475-.345L11.48 3.5z" />
                </svg>
            </div>
            <h3 class="text-lg font-black text-slate-900 font-display mb-1.5">No Product Reviews Yet</h3>
            <p class="text-xs sm:text-sm text-slate-500 font-medium mb-6 max-w-sm mx-auto leading-relaxed">
                Once your orders arrive, you can rate products and write genuine reviews to help fellow shoppers across Bangladesh!
            </p>
            <a href="{{ route('customer.orders', ['status' => 'delivered']) }}" class="inline-flex items-center gap-2 px-6 h-11 rounded-xl bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-500 hover:to-purple-500 text-white font-extrabold text-xs sm:text-sm shadow-md shadow-indigo-600/25 transition-all duration-200 active:scale-[0.98]">
                <span>Review Delivered Orders</span>
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2.3" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                </svg>
            </a>
        </div>
    @else
        <div class="space-y-5">
            @foreach($reviews as $review)
                <div class="bg-white rounded-3xl p-6 sm:p-7 border border-slate-200/90 shadow-2xs hover:shadow-xs transition-shadow duration-200 flex flex-col justify-between gap-5">
                    
                    <!-- Header with Product Details & Rating -->
                    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 pb-4 border-b border-slate-100">
                        <div class="flex items-center gap-4">
                            <a href="{{ route('products.show', $review->product) }}" class="shrink-0 group">
                                <img src="{{ $review->product->image_url ?? 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=150' }}" 
                                     alt="{{ $review->product->name }}"
                                     class="w-16 h-16 sm:w-18 sm:h-18 rounded-2xl object-cover bg-slate-100 border border-slate-100 shadow-2xs group-hover:scale-105 transition-transform duration-200">
                            </a>
                            <div>
                                <div class="flex items-center gap-2 flex-wrap">
                                    <a href="{{ route('products.show', $review->product) }}" class="font-extrabold text-sm sm:text-base text-slate-900 hover:text-indigo-600 transition-colors">
                                        {{ $review->product->name }}
                                    </a>
                                    @if($review->product->categoryModel || $review->product->category)
                                        <span class="px-2 py-0.5 rounded-md text-[10px] font-bold bg-slate-100 text-slate-600">
                                            {{ $review->product->categoryModel->name ?? $review->product->category }}
                                        </span>
                                    @endif
                                </div>

                                <div class="flex items-center gap-2.5 mt-1.5 flex-wrap">
                                    <!-- Star Rating with SVG -->
                                    <div class="flex items-center gap-0.5">
                                        @for($i = 1; $i <= 5; $i++)
                                            @if($i <= $review->rating)
                                                <svg class="w-4 h-4 text-amber-400 fill-current" viewBox="0 0 20 20">
                                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                                </svg>
                                            @else
                                                <svg class="w-4 h-4 text-slate-200 fill-current" viewBox="0 0 20 20">
                                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                                </svg>
                                            @endif
                                        @endfor
                                    </div>
                                    <span class="text-xs font-black text-slate-800">{{ number_format($review->rating, 1) }}</span>
                                    <span class="text-slate-300">&bull;</span>
                                    <span class="text-xs font-medium text-slate-400">{{ $review->created_at->format('M d, Y') }}</span>
                                    <span class="text-slate-300">&bull;</span>
                                    <span class="inline-flex items-center gap-1 text-[11px] font-bold text-emerald-600">
                                        <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                        </svg>
                                        <span>Verified Purchase</span>
                                    </span>
                                </div>
                            </div>
                        </div>

                        <!-- Status Badge -->
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-extrabold uppercase tracking-wider {{ $review->is_approved ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-amber-50 text-amber-700 border border-amber-200' }} shrink-0">
                            <span class="w-1.5 h-1.5 rounded-full {{ $review->is_approved ? 'bg-emerald-500' : 'bg-amber-500' }}"></span>
                            <span>{{ $review->is_approved ? 'Published' : 'Under Review' }}</span>
                        </span>
                    </div>

                    <!-- Comment Body Block -->
                    <div class="relative bg-slate-50/80 rounded-2xl p-4 sm:p-5 border border-slate-100">
                        <div class="text-slate-400 absolute top-3 left-3 text-lg leading-none opacity-40 select-none">“</div>
                        <p class="text-xs sm:text-sm text-slate-700 font-medium leading-relaxed italic pl-3">
                            {{ $review->comment }}
                        </p>
                    </div>

                    <!-- Card Action Footer -->
                    <div class="flex items-center justify-between pt-1">
                        <span class="text-[11px] text-slate-400 font-medium">
                            @if($review->order)
                                Purchased under Order #{{ $review->order->order_number }}
                            @else
                                Verified Customer Review
                            @endif
                        </span>

                        <div class="flex items-center gap-2">
                            <!-- View Product Button -->
                            <a href="{{ route('products.show', $review->product) }}" 
                               class="h-9 px-3.5 rounded-xl bg-white hover:bg-indigo-50 text-slate-700 hover:text-indigo-600 border border-slate-200/90 hover:border-indigo-200 text-xs font-bold transition-all duration-200 flex items-center gap-1.5 shadow-2xs hover:shadow-xs active:scale-[0.98] group">
                                <span>View Product</span>
                                <svg class="w-3.5 h-3.5 text-slate-400 group-hover:text-indigo-600 group-hover:translate-x-0.5 transition-all" fill="none" viewBox="0 0 24 24" stroke-width="2.3" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                                </svg>
                            </a>

                            <!-- Delete Review Button (Direct User Empowerment) -->
                            <form action="{{ route('customer.reviews.delete', $review) }}" 
                                  method="POST" 
                                  onsubmit="return confirm('Are you sure you want to delete this review? This action cannot be undone.');" 
                                  class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" 
                                        title="Delete this review"
                                        class="h-9 px-3 rounded-xl bg-white hover:bg-rose-50 text-slate-500 hover:text-rose-600 border border-slate-200/90 hover:border-rose-200 text-xs font-bold transition-all duration-200 flex items-center gap-1.5 shadow-2xs hover:shadow-xs active:scale-[0.98] cursor-pointer group">
                                    <svg class="w-3.5 h-3.5 text-slate-400 group-hover:text-rose-600 transition-colors" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                                    </svg>
                                    <span class="hidden sm:inline">Delete</span>
                                </button>
                            </form>
                        </div>
                    </div>

                </div>
            @endforeach

            <!-- Pagination Links -->
            <div class="mt-8 flex justify-center">
                {{ $reviews->links() }}
            </div>
        </div>
    @endif

</div>
@endsection
