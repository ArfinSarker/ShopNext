<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'ShopNext &bull; Multi-Vendor E-Commerce Marketplace')</title>
    
    <!-- Clear Favicon -->
    <link rel="icon" href="data:,">
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800;900&family=Outfit:wght@400;600;700;800;900&display=swap" rel="stylesheet">

    <!-- FontAwesome 6 Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'system-ui', 'sans-serif'],
                        display: ['"Outfit"', 'system-ui', 'sans-serif'],
                    },
                    colors: {
                        brand: {
                            50: '#eef2ff',
                            100: '#e0e7ff',
                            200: '#c7d2fe',
                            300: '#a5b4fc',
                            400: '#818cf8',
                            500: '#6366f1',
                            600: '#4f46e5',
                            700: '#4338ca',
                            800: '#3730a3',
                            900: '#312e81',
                            950: '#1e1b4b',
                        }
                    }
                }
            }
        }
    </script>
    <style>
        html {
            scrollbar-gutter: stable;
        }
        body {
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            background-color: #f8fafc;
            color: #0f172a;
        }
        .glass-header {
            background-color: #ffffff;
        }
        ::-webkit-scrollbar {
            width: 8px;
        }
        ::-webkit-scrollbar-track {
            background: #f8fafc;
        }
        ::-webkit-scrollbar-thumb {
            background: #94a3b8;
            border-radius: 4px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #64748b;
        }
        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }
        .no-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
        button, select, [type="button"], [type="submit"], [type="checkbox"], [type="radio"] {
            cursor: pointer !important;
        }
    </style>
    @stack('styles')
</head>
<body class="min-h-screen flex flex-col antialiased bg-slate-50 text-slate-900 selection:bg-indigo-600 selection:text-white overflow-x-clip">

    <!-- Global Role-Based Left Sidebar Drawer -->
    @include('partials.sidebar')

    <!-- Unified Top Navigation Header -->
    @include('partials.header')

    <!-- Flash Messages (MVC Session Notifications) -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4 w-full">
        @if (session('success'))
            <div class="flash-banner p-4 mb-4 rounded-2xl bg-emerald-50/90 border border-emerald-200/90 text-emerald-950 flex items-center justify-between shadow-2xs backdrop-blur-sm transition-all duration-300">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-xl bg-emerald-600 text-white flex items-center justify-center shrink-0 shadow-sm shadow-emerald-600/25">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                        </svg>
                    </div>
                    <span class="text-xs sm:text-sm font-bold">{{ session('success') }}</span>
                </div>
                <button type="button" onclick="this.closest('.flash-banner').remove()" class="p-1.5 rounded-xl hover:bg-emerald-100 text-emerald-700 hover:text-emerald-900 transition-colors cursor-pointer" title="Dismiss">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        @endif

        @if (session('info'))
            <div class="flash-banner p-4 mb-4 rounded-2xl bg-blue-50/90 border border-blue-200/90 text-blue-950 flex items-center justify-between shadow-2xs backdrop-blur-sm transition-all duration-300">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-xl bg-blue-600 text-white flex items-center justify-center shrink-0 shadow-sm shadow-blue-600/25">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z" />
                        </svg>
                    </div>
                    <span class="text-xs sm:text-sm font-bold">{{ session('info') }}</span>
                </div>
                <button type="button" onclick="this.closest('.flash-banner').remove()" class="p-1.5 rounded-xl hover:bg-blue-100 text-blue-700 hover:text-blue-900 transition-colors cursor-pointer" title="Dismiss">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        @endif

        @if (session('error'))
            <div class="flash-banner p-4 mb-4 rounded-2xl bg-rose-50/90 border border-rose-200/90 text-rose-950 flex items-center justify-between shadow-2xs backdrop-blur-sm transition-all duration-300">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-xl bg-rose-600 text-white flex items-center justify-center shrink-0 shadow-sm shadow-rose-600/25">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </div>
                    <span class="text-xs sm:text-sm font-bold">{{ session('error') }}</span>
                </div>
                <button type="button" onclick="this.closest('.flash-banner').remove()" class="p-1.5 rounded-xl hover:bg-rose-100 text-rose-700 hover:text-rose-900 transition-colors cursor-pointer" title="Dismiss">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        @endif

        @if ($errors->any())
            <div class="flash-banner p-4 mb-4 rounded-2xl bg-amber-50/90 border border-amber-200/90 text-amber-950 shadow-2xs">
                <div class="flex items-center gap-2 mb-2 font-bold text-xs sm:text-sm text-amber-950">
                    <svg class="w-4 h-4 text-amber-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2.3" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
                    </svg>
                    <span>Please review the following issues:</span>
                </div>
                <ul class="list-disc list-inside text-xs space-y-1 text-amber-900 font-medium ml-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>

    <!-- Main Content Slot -->
    <main class="flex-1 w-full max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        @yield('content')
    </main>

    <!-- Footer (Section 4.23 & 4.24) -->
    <footer class="mt-auto bg-white border-t border-slate-200 py-12 w-full">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8 mb-8">
                <div>
                    <div class="flex items-center text-xl font-black font-display text-slate-900 mb-3">
                        <span>Shop</span><span class="text-indigo-600 ml-0.5">Next</span>
                    </div>
                    <p class="text-xs text-slate-500 leading-relaxed">
                        {{ $siteSettings['site_description'] ?? 'A secure and user-friendly multi-vendor marketplace connecting customers with verified sellers across Bangladesh.' }}
                    </p>
                </div>

                <div>
                    <h4 class="text-xs font-extrabold uppercase tracking-wider text-slate-800 mb-3">Marketplace</h4>
                    <ul class="space-y-2 text-xs text-slate-600 font-medium">
                        <li><a href="{{ route('products.index') }}" class="hover:text-indigo-600 transition">All Products</a></li>
                        <li><a href="{{ route('categories.index') }}" class="hover:text-indigo-600 transition">Browse Categories</a></li>
                        <li><a href="{{ route('cart.index') }}" class="hover:text-indigo-600 transition">Shopping Cart</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="text-xs font-extrabold uppercase tracking-wider text-slate-800 mb-3">Sellers</h4>
                    <ul class="space-y-2 text-xs text-slate-600 font-medium">
                        <li><a href="{{ route('register') }}" class="hover:text-indigo-600 transition">Become a Seller</a></li>
                        <li><a href="{{ route('seller.dashboard') }}" class="hover:text-indigo-600 transition">Seller Dashboard</a></li>
                        <li><a href="{{ route('login') }}" class="hover:text-indigo-600 transition">Seller Login</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="text-xs font-extrabold uppercase tracking-wider text-slate-800 mb-3">Payment Methods</h4>
                    <div class="flex flex-wrap gap-2 text-xs font-bold text-slate-700">
                        <span class="px-3 py-1.5 rounded-xl bg-slate-100 border border-slate-200/80">SSLCommerz</span>
                        <span class="px-3 py-1.5 rounded-xl bg-slate-100 border border-slate-200/80">COD</span>
                    </div>
                </div>
            </div>

            <div class="pt-8 border-t border-slate-100 flex items-center justify-center text-center text-xs text-slate-500">
                <p>&copy; {{ date('Y') }} ShopNext. All rights reserved.</p>
            </div>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>
