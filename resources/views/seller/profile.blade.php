@extends('layouts.app')

@section('title', 'Merchant Profile & Store Settings - ' . ($seller->store_name ?? 'ShopNext'))

@section('content')
<div class="w-full max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-8">

    <!-- Unified Seller Navigation Hub -->
    @include('partials.seller-nav')

    @if(session('password_success'))
        <div class="mb-6 p-4 rounded-2xl bg-purple-50 border border-purple-200 text-purple-900 text-xs sm:text-sm font-semibold flex items-center gap-3 shadow-2xs">
            <div class="w-7 h-7 rounded-lg bg-purple-600 text-white flex items-center justify-center shrink-0">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
            <span>{{ session('password_success') }}</span>
        </div>
    @endif

    @if($errors->any())
        <div class="mb-6 p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-900 text-xs font-semibold shadow-2xs">
            <div class="font-extrabold flex items-center gap-2 text-rose-800 mb-1">
                <svg class="w-4 h-4 text-rose-600" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
                </svg>
                <span>Please correct the errors below:</span>
            </div>
            <ul class="list-disc list-inside space-y-0.5 text-rose-700 ml-5">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Seller Identity & Store Header Card (Dark Purple/Slate gradient) -->
    <div class="rounded-3xl bg-gradient-to-r from-slate-900 via-slate-800 to-purple-950 text-white p-6 sm:p-8 shadow-sm border border-slate-800 mb-8 relative overflow-hidden">
        <div class="absolute -right-16 -top-16 w-64 h-64 bg-purple-500/10 rounded-full blur-3xl pointer-events-none"></div>

        <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div class="flex items-start sm:items-center gap-4">
                <div class="w-16 h-16 sm:w-20 sm:h-20 rounded-2xl bg-purple-600 text-white font-black text-xl sm:text-2xl flex items-center justify-center shrink-0 shadow-lg shadow-purple-600/30 border-2 border-purple-400">
                    {{ strtoupper(substr($seller->store_name ?? $seller->name, 0, 2)) }}
                </div>
                <div>
                    <div class="flex flex-wrap items-center gap-2 mb-1.5">
                        <span class="px-2.5 py-0.5 rounded-lg text-[10px] font-black uppercase tracking-wider bg-purple-500/20 text-purple-300 border border-purple-500/30">
                            Merchant Partner
                        </span>
                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-lg text-[10px] font-black uppercase tracking-wider bg-emerald-500/20 text-emerald-300 border border-emerald-500/30">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                            <span>{{ $seller->status === 'active' ? 'Verified & Active' : ucfirst($seller->status) }}</span>
                        </span>
                    </div>

                    <h1 class="text-2xl sm:text-3xl font-black text-white font-display tracking-tight">
                        {{ $seller->store_name ?? 'My Retail Store' }}
                    </h1>
                    <p class="text-xs sm:text-sm text-slate-300 mt-1 font-medium flex items-center gap-2">
                        <span>Owner: <strong class="text-white">{{ $seller->name }}</strong></span>
                        <span>&bull;</span>
                        <span class="font-mono text-purple-300">{{ $seller->email }}</span>
                    </p>
                </div>
            </div>

            <!-- Store Quick Stats -->
            <div class="grid grid-cols-3 gap-3 pt-4 md:pt-0 border-t md:border-t-0 border-slate-700/60 text-center">
                <div class="px-3 py-2 rounded-2xl bg-white/5 border border-white/10">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block">Products</span>
                    <span class="text-lg sm:text-xl font-black text-white font-mono">{{ $totalProducts }}</span>
                </div>
                <div class="px-3 py-2 rounded-2xl bg-white/5 border border-white/10">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block">Orders</span>
                    <span class="text-lg sm:text-xl font-black text-white font-mono">{{ $totalOrders }}</span>
                </div>
                <div class="px-3 py-2 rounded-2xl bg-white/5 border border-white/10">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block">Fee Rate</span>
                    <span class="text-lg sm:text-xl font-black text-purple-300 font-mono">{{ number_format($commissionRate, 1) }}%</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 sm:gap-8 items-start">
        
        <!-- Left Column: Store Profile & Merchant Details (2 Cols) -->
        <div class="lg:col-span-2 space-y-6">
            
            <form action="{{ route('seller.profile.update') }}" method="POST">
                @csrf

                <!-- 1. Store & Brand Profile -->
                <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/90 shadow-2xs mb-6">
                    <div class="flex items-center gap-3 pb-4 border-b border-slate-100 mb-6">
                        <div class="w-8 h-8 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 21v-7.5a.75.75 0 01.75-.75h3a.75.75 0 01.75.75V21m-4.5 0H2.36m11.14 0H18m0 0h3.64m-1.39 0V9.349m-16.5 11.651V9.35m0 0a3.001 3.001 0 003.75-.614A2.993 2.993 0 009 9.35c.75 0 1.453-.277 2-.741a2.993 2.993 0 002 .741 2.993 2.993 0 002-.741 3.001 3.001 0 003.75.614z" />
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-base font-black text-slate-900 font-display">Store &amp; Brand Profile</h2>
                            <p class="text-xs text-slate-500 font-medium">Public store identity displayed to customers on product pages and receipts</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div class="sm:col-span-2">
                            <label class="block text-xs font-bold text-slate-700 mb-1.5">Store / Brand Name *</label>
                            <input 
                                type="text" 
                                name="store_name" 
                                value="{{ old('store_name', $seller->store_name) }}" 
                                required 
                                placeholder="e.g. Apex Tech &amp; Gadgets"
                                class="w-full h-11 px-4 rounded-xl border border-slate-200 focus:border-purple-600 focus:ring-4 focus:ring-purple-500/10 text-sm font-semibold outline-none transition"
                            >
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1.5">Public Store Hotline / Phone</label>
                            <input 
                                type="text" 
                                name="store_phone" 
                                value="{{ old('store_phone', $seller->store_phone) }}" 
                                placeholder="e.g. 01811223344"
                                class="w-full h-11 px-4 rounded-xl border border-slate-200 focus:border-purple-600 focus:ring-4 focus:ring-purple-500/10 text-sm font-semibold outline-none transition"
                            >
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1.5">Public Store Email Address</label>
                            <input 
                                type="email" 
                                name="store_email" 
                                value="{{ old('store_email', $seller->store_email) }}" 
                                placeholder="e.g. support@apextech.com"
                                class="w-full h-11 px-4 rounded-xl border border-slate-200 focus:border-purple-600 focus:ring-4 focus:ring-purple-500/10 text-sm font-semibold outline-none transition"
                            >
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1.5">Physical Shop / Showroom Address</label>
                            <input 
                                type="text" 
                                name="store_address" 
                                value="{{ old('store_address', $seller->store_address) }}" 
                                placeholder="e.g. Multiplan Center, Level 4, Elephant Road, Dhaka"
                                class="w-full h-11 px-4 rounded-xl border border-slate-200 focus:border-purple-600 focus:ring-4 focus:ring-purple-500/10 text-sm font-semibold outline-none transition"
                            >
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1.5">Platform Commission Rate</label>
                            <div class="w-full h-11 px-4 rounded-xl border border-slate-200 bg-slate-50 text-slate-600 text-xs font-bold flex items-center justify-between">
                                <span>{{ number_format($commissionRate, 2) }}% Standard Fee</span>
                                <span class="text-[10px] text-slate-400 uppercase">Fixed by Admin</span>
                            </div>
                        </div>

                        <div class="sm:col-span-2">
                            <label class="block text-xs font-bold text-slate-700 mb-1.5">Store Tagline / Bio</label>
                            <textarea 
                                name="store_description" 
                                rows="3" 
                                placeholder="Describe what authentic products your physical store specializes in..."
                                class="w-full p-4 rounded-xl border border-slate-200 focus:border-purple-600 focus:ring-4 focus:ring-purple-500/10 text-xs sm:text-sm font-medium outline-none transition"
                            >{{ old('store_description', $seller->store_description) }}</textarea>
                        </div>
                    </div>
                </div>

                <!-- 2. Merchant Owner Personal Contact -->
                <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/90 shadow-2xs mb-6">
                    <div class="flex items-center gap-3 pb-4 border-b border-slate-100 mb-6">
                        <div class="w-8 h-8 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-base font-black text-slate-900 font-display">Merchant Owner Information</h2>
                            <p class="text-xs text-slate-500 font-medium">Personal contact for store verification, payouts, and platform notices</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1.5">Owner Full Name *</label>
                            <input 
                                type="text" 
                                name="name" 
                                value="{{ old('name', $seller->name) }}" 
                                required
                                class="w-full h-11 px-4 rounded-xl border border-slate-200 focus:border-purple-600 focus:ring-4 focus:ring-purple-500/10 text-sm font-semibold outline-none transition"
                            >
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1.5">Owner Direct Mobile *</label>
                            <input 
                                type="text" 
                                name="phone" 
                                value="{{ old('phone', $seller->phone) }}" 
                                required
                                class="w-full h-11 px-4 rounded-xl border border-slate-200 focus:border-purple-600 focus:ring-4 focus:ring-purple-500/10 text-sm font-semibold outline-none transition"
                            >
                        </div>

                        <div class="sm:col-span-2">
                            <label class="block text-xs font-bold text-slate-700 mb-1.5">Registered Login Email</label>
                            <div class="relative">
                                <input 
                                    type="email" 
                                    value="{{ $seller->email }}" 
                                    disabled 
                                    class="w-full h-11 px-4 rounded-xl border border-slate-200 bg-slate-50 text-slate-500 text-sm font-semibold cursor-not-allowed"
                                >
                                <span class="absolute right-3.5 top-3 text-[10px] font-bold text-slate-400 bg-white px-2 py-0.5 rounded border border-slate-200">
                                    Primary ID
                                </span>
                            </div>
                            <p class="text-[11px] text-slate-400 mt-1">To change your registered business email, please submit a request to the main platform administrator.</p>
                        </div>
                    </div>

                    <div class="mt-8 pt-5 border-t border-slate-100 flex items-center justify-end">
                        <button 
                            type="submit" 
                            class="h-11 px-8 rounded-xl bg-gradient-to-r from-purple-600 to-indigo-600 hover:from-purple-500 hover:to-indigo-500 text-white font-black text-xs shadow-md shadow-purple-600/25 transition-all duration-200 cursor-pointer active:scale-[0.98] flex items-center gap-2"
                        >
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                            </svg>
                            <span>Save Merchant Profile</span>
                        </button>
                    </div>
                </div>
            </form>

        </div>

        <!-- Right Column: Password & Account Security (1 Col) -->
        <div class="lg:col-span-1 space-y-6">
            
            <!-- Security & Password Card -->
            <div class="bg-white rounded-3xl p-6 border border-slate-200/90 shadow-2xs">
                <div class="flex items-center gap-3 pb-4 border-b border-slate-100 mb-5">
                    <div class="w-8 h-8 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-base font-black text-slate-900 font-display">Merchant Security</h3>
                        <p class="text-[11px] text-slate-500 font-medium">Update your login credentials</p>
                    </div>
                </div>

                <form action="{{ route('seller.password.update') }}" method="POST" class="space-y-4">
                    @csrf

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Current Password *</label>
                        <input 
                            type="password" 
                            name="current_password" 
                            required 
                            placeholder="Enter current password"
                            class="w-full h-10 px-3.5 rounded-xl border border-slate-200 focus:border-purple-600 focus:ring-4 focus:ring-purple-500/10 text-xs font-semibold outline-none transition"
                        >
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">New Password *</label>
                        <input 
                            type="password" 
                            name="password" 
                            required 
                            placeholder="Min. 6 characters"
                            class="w-full h-10 px-3.5 rounded-xl border border-slate-200 focus:border-purple-600 focus:ring-4 focus:ring-purple-500/10 text-xs font-semibold outline-none transition"
                        >
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Confirm New Password *</label>
                        <input 
                            type="password" 
                            name="password_confirmation" 
                            required 
                            placeholder="Repeat new password"
                            class="w-full h-10 px-3.5 rounded-xl border border-slate-200 focus:border-purple-600 focus:ring-4 focus:ring-purple-500/10 text-xs font-semibold outline-none transition"
                        >
                    </div>

                    <button 
                        type="submit" 
                        class="w-full h-10 mt-2 rounded-xl bg-slate-900 hover:bg-slate-800 text-white font-bold text-xs shadow-sm transition active:scale-[0.98] cursor-pointer flex items-center justify-center gap-2"
                    >
                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z" />
                        </svg>
                        <span>Change Password</span>
                    </button>
                </form>
            </div>

            <!-- Store Public Info Card -->
            <div class="bg-white rounded-3xl p-6 border border-slate-200/90 shadow-2xs group">
                <div class="flex items-center justify-between pb-3.5 mb-3.5 border-b border-slate-100">
                    <h3 class="text-xs font-black uppercase tracking-wider text-slate-500 flex items-center gap-2">
                        <div class="w-6 h-6 rounded-lg bg-indigo-50 text-indigo-600 flex items-center justify-center shrink-0">
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/></svg>
                        </div>
                        <span>Storefront Public Presence</span>
                    </h3>
                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200 shrink-0">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                        <span>Live</span>
                    </span>
                </div>

                <div class="space-y-3.5 text-xs text-slate-600">
                    <div>
                        <span class="text-slate-400 block text-[10px] uppercase font-bold tracking-wider">Public Store Slug</span>
                        <div class="flex items-center gap-2 mt-1">
                            <code class="px-2.5 py-1 rounded-lg bg-slate-50 border border-slate-200 text-indigo-600 font-mono font-bold text-xs">
                                {{ $seller->store_slug ?? Str::slug($seller->store_name ?? $seller->name) }}
                            </code>
                            <button 
                                type="button" 
                                onclick="copyStoreUrl('{{ route('products.index', ['seller' => $seller->id]) }}', this)" 
                                class="text-[11px] font-bold text-slate-500 hover:text-indigo-600 transition-colors duration-200 cursor-pointer flex items-center gap-1"
                                title="Copy Storefront URL"
                            >
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15.666 3.849A2.25 2.25 0 0118 6v12a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18V6A2.25 2.25 0 016 3.75h1.5m9 0.099h-9m9 0A2.25 2.25 0 0015 3h-6a2.25 2.25 0 00-2.25.849M9 9h6m-6 3h6m-6 3h3"/></svg>
                                <span class="copy-text">Copy Link</span>
                            </button>
                        </div>
                    </div>

                    <div>
                        <span class="text-slate-400 block text-[10px] uppercase font-bold tracking-wider">Total Platform Net Earnings</span>
                        <div class="text-slate-900 font-mono font-black text-base mt-0.5 text-emerald-600 flex items-baseline gap-0.5">
                            <span class="text-xs text-emerald-500 font-bold select-none">৳</span>
                            <span>{{ number_format($totalEarnings, 2) }}</span>
                        </div>
                    </div>

                    <div class="pt-3 border-t border-slate-100 space-y-2">
                        <!-- Primary Live Storefront Link with Smooth Transition -->
                        <a 
                            href="{{ route('products.index', ['seller' => $seller->id]) }}" 
                            class="group/btn w-full py-2.5 px-4 rounded-xl bg-indigo-50 hover:bg-indigo-600 text-indigo-700 hover:text-white text-xs font-bold text-center flex items-center justify-center gap-2 border border-indigo-200/80 hover:border-indigo-600 shadow-2xs hover:shadow-md transition-all duration-300 ease-out hover:scale-[1.02] active:scale-[0.98]"
                        >
                            <span>View Live Marketplace</span>
                            <svg class="w-4 h-4 transform group-hover/btn:translate-x-1 transition-transform duration-300 ease-out" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                            </svg>
                        </a>

                        <p class="text-[10px] text-slate-400 text-center">
                            Opens your live catalog as seen by marketplace customers
                        </p>
                    </div>
                </div>
            </div>

            <script>
                function copyStoreUrl(url, btn) {
                    navigator.clipboard.writeText(url).then(() => {
                        const textSpan = btn.querySelector('.copy-text');
                        if (textSpan) {
                            textSpan.textContent = 'Copied!';
                            setTimeout(() => { textSpan.textContent = 'Copy Link'; }, 2000);
                        }
                    });
                }
            </script>

        </div>
    </div>
</div>
@endsection
