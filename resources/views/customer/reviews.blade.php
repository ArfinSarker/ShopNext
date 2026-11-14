@extends('layouts.app')

@section('title', 'My Reviews - ShopNext')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="mb-8">
        <div class="mb-2">
            <a href="{{ route('customer.dashboard') }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-slate-100 hover:bg-indigo-50 text-slate-700 hover:text-indigo-600 border border-slate-200/80 text-xs font-bold transition shadow-2xs group">
                <svg class="w-3.5 h-3.5 text-slate-400 group-hover:text-indigo-600 group-hover:-translate-x-0.5 transition-all" fill="none" viewBox="0 0 24 24" stroke-width="2.3" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
                </svg>
                <span>Back to Dashboard</span>
            </a>
        </div>
        <h1 class="text-2xl sm:text-3xl font-black text-slate-900 font-display">My Product Reviews</h1>
        <p class="text-xs sm:text-sm text-slate-500 mt-1">Review feedback you have shared on purchased items</p>
    </div>

    @if($reviews->isEmpty())
        <div class="bg-white rounded-3xl p-12 text-center border border-slate-200 shadow-sm max-w-md mx-auto">
            <div class="text-4xl mb-3">⭐</div>
            <h3 class="text-base font-bold text-slate-900 mb-1">No Reviews Submitted Yet</h3>
            <p class="text-xs text-slate-500 mb-4">When your orders are delivered, you can rate and review products to help other buyers!</p>
            <a href="{{ route('customer.orders') }}" class="inline-flex px-5 py-2.5 rounded-xl bg-indigo-600 text-white text-xs font-bold hover:bg-indigo-700 transition">
                Check My Delivered Orders
            </a>
        </div>
    @else
        <div class="space-y-4">
            @foreach($reviews as $review)
                <div class="bg-white rounded-3xl p-6 border border-slate-200 shadow-xs flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                    <div class="flex items-center gap-4">
                        <img src="{{ $review->product->image_url ?? 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=150' }}" class="w-16 h-16 rounded-2xl object-cover bg-slate-100 border border-slate-100">
                        <div>
                            <a href="{{ route('products.show', $review->product) }}" class="font-bold text-sm text-slate-900 hover:text-indigo-600 transition">
                                {{ $review->product->name }}
                            </a>
                            <div class="flex items-center gap-2 mt-1">
                                <div class="text-amber-500 text-xs font-bold">
                                    {{ str_repeat('★', $review->rating) }}{{ str_repeat('☆', 5 - $review->rating) }}
                                </div>
                                <span class="text-xs font-bold text-slate-700">({{ $review->rating }} / 5)</span>
                                <span class="text-[10px] text-slate-400">&bull; {{ $review->created_at->format('M d, Y') }}</span>
                            </div>
                            <p class="text-xs text-slate-600 italic mt-2">"{{ $review->comment }}"</p>
                        </div>
                    </div>

                    <div class="shrink-0 flex items-center gap-2">
                        <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider {{ $review->is_approved ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' }}">
                            {{ $review->is_approved ? 'Published' : 'Under Review' }}
                        </span>
                        <a href="{{ route('products.show', $review->product) }}" class="h-8 px-3 rounded-xl bg-slate-100 hover:bg-indigo-50 text-slate-700 hover:text-indigo-600 border border-slate-200/80 hover:border-indigo-200 text-xs font-bold transition-all flex items-center gap-1.5 shadow-2xs group">
                            <span>View Product</span>
                            <svg class="w-3.5 h-3.5 text-slate-400 group-hover:text-indigo-600 group-hover:translate-x-0.5 transition-all" fill="none" viewBox="0 0 24 24" stroke-width="2.3" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                            </svg>
                        </a>
                    </div>
                </div>
            @endforeach

            <div class="mt-6">
                {{ $reviews->links() }}
            </div>
        </div>
    @endif
</div>
@endsection
