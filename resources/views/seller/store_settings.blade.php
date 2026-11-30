@extends('layouts.app')

@section('title', 'Store Settings - ShopNext')

@section('content')
<div class="w-full">
    <!-- Unified Seller Navigation Hub -->
    @include('partials.seller-nav')

    <div class="max-w-4xl mx-auto">
        <div class="mb-8">
            <div class="text-xs font-bold text-slate-500 mb-1">
                <a href="{{ route('seller.dashboard') }}" class="hover:text-indigo-600"><svg class="w-4 h-4 inline-block mr-1 -mt-0.5" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" /></svg>Back to Seller Dashboard</a>
            </div>
            <h1 class="text-2xl sm:text-3xl font-black text-slate-900 font-display">Online Store Profile</h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">Configure your public store details, business address, and contact information</p>
        </div>

        <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-sm">
            <form action="{{ route('seller.store.update') }}" method="POST">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-bold text-slate-700 mb-1">Store / Brand Name *</label>
                        <input type="text" name="store_name" value="{{ old('store_name', $seller->store_name) }}" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-indigo-500 outline-none">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Store Hotline / Phone</label>
                        <input type="text" name="store_phone" value="{{ old('store_phone', $seller->store_phone) }}" placeholder="e.g. 01811223344" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-indigo-500 outline-none">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Public Store Email Address</label>
                        <input type="email" name="store_email" value="{{ old('store_email', $seller->store_email) }}" placeholder="e.g. support@apextech.com" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-indigo-500 outline-none">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Store Physical Address</label>
                        <input type="text" name="store_address" value="{{ old('store_address', $seller->store_address) }}" placeholder="e.g. Multiplan Center, Level 4, Elephant Road, Dhaka" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-indigo-500 outline-none">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Platform Commission Rate</label>
                        <input type="text" value="{{ $seller->commission_rate }}% (Admin configured)" disabled class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-slate-50 text-slate-500 text-sm cursor-not-allowed">
                    </div>

                    <div class="sm:col-span-2">
                        <label class="block text-xs font-bold text-slate-700 mb-1">Store Description / Tagline</label>
                        <textarea name="store_description" rows="3" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-indigo-500 outline-none">{{ old('store_description', $seller->store_description) }}</textarea>
                    </div>
                </div>

                <div class="mt-8 pt-6 border-t border-slate-100 flex items-center justify-end">
                    <button type="submit" class="px-6 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-bold text-sm shadow-sm transition">
                        Save Store Profile
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
