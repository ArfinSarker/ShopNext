<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'ShopNext &bull; Multi-Vendor E-Commerce Marketplace')</title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800;900&family=Outfit:wght@400;600;700;800;900&display=swap" rel="stylesheet">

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
        body {
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            background-color: #f8fafc;
            color: #0f172a;
        }
        .glass-header {
            background-color: #ffffff;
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
<body class="min-h-screen flex flex-col antialiased bg-slate-50 text-slate-900 selection:bg-indigo-600 selection:text-white">

    <!-- Global Role-Based Left Sidebar Drawer -->
    @include('partials.sidebar')

    <!-- Unified Top Navigation Header -->
    @include('partials.header')

    <!-- Flash Messages (MVC Session Notifications) -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4 w-full">
        @if (session('success'))
            <div class="p-4 mb-4 rounded-2xl bg-emerald-50 border border-emerald-300 text-emerald-900 flex items-center justify-between shadow-sm">
                <div class="flex items-center gap-3">
                    <span class="w-8 h-8 rounded-xl bg-emerald-500 text-white flex items-center justify-center font-bold text-sm">✓</span>
                    <span class="text-sm font-bold">{{ session('success') }}</span>
                </div>
                <button type="button" onclick="this.parentElement.remove()" class="text-emerald-700 hover:text-emerald-900 font-bold text-lg leading-none">&times;</button>
            </div>
        @endif

        @if (session('info'))
            <div class="p-4 mb-4 rounded-2xl bg-blue-50 border border-blue-300 text-blue-900 flex items-center justify-between shadow-sm">
                <div class="flex items-center gap-3">
                    <span class="w-8 h-8 rounded-xl bg-blue-500 text-white flex items-center justify-center font-bold text-sm">ℹ</span>
                    <span class="text-sm font-bold">{{ session('info') }}</span>
                </div>
                <button type="button" onclick="this.parentElement.remove()" class="text-blue-700 hover:text-blue-900 font-bold text-lg leading-none">&times;</button>
            </div>
        @endif

        @if (session('error'))
            <div class="p-4 mb-4 rounded-2xl bg-rose-50 border border-rose-300 text-rose-900 flex items-center justify-between shadow-sm">
                <div class="flex items-center gap-3">
                    <span class="w-8 h-8 rounded-xl bg-rose-500 text-white flex items-center justify-center font-bold text-sm">✕</span>
                    <span class="text-sm font-bold">{{ session('error') }}</span>
                </div>
                <button type="button" onclick="this.parentElement.remove()" class="text-rose-700 hover:text-rose-900 font-bold text-lg leading-none">&times;</button>
            </div>
        @endif

        @if ($errors->any())
            <div class="p-4 mb-4 rounded-2xl bg-amber-50 border border-amber-300 text-amber-900 shadow-sm">
                <div class="flex items-center gap-2 mb-2 font-bold text-sm text-amber-950">
                    <span>⚠️ Please check the following:</span>
                </div>
                <ul class="list-disc list-inside text-xs space-y-1 text-amber-800 font-medium">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>

    <!-- Two-Column Application Layout: Left Sidebar + Main Content -->
    <div class="flex-1 w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 flex flex-col lg:flex-row gap-6 lg:gap-8 items-start">
        
        <!-- Permanent Left Sidebar Navigation (Desktop) -->
        <aside class="hidden lg:block w-72 shrink-0">
            <div class="sticky top-24 bg-slate-900 text-slate-100 rounded-3xl p-5 shadow-sm border border-slate-800">
                @include('partials.sidebar-nav')
            </div>
        </aside>

        <!-- Dynamic Main Content Area -->
        <main class="flex-1 min-w-0 w-full">
            @yield('content')
        </main>

    </div>

    <!-- Footer (Section 4.23 & 4.24) -->
    <footer class="mt-auto bg-white border-t border-slate-200 py-12 w-full">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8 mb-8">
                <div>
                    <div class="flex items-center text-xl font-black font-display text-slate-900 mb-3">
                        <span>Shop</span><span class="text-indigo-600 ml-0.5">Next</span>
                    </div>
                    <p class="text-xs text-slate-500 leading-relaxed">
                        A secure and user-friendly multi-vendor marketplace connecting customers with verified sellers across Bangladesh.
                    </p>
                    <div class="mt-4 flex items-center gap-2 text-xs font-bold text-emerald-600">
                        <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                        SSLCommerz & COD Protected
                    </div>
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
                    <h4 class="text-xs font-extrabold uppercase tracking-wider text-slate-800 mb-3">Payments Supported</h4>
                    <div class="flex flex-wrap gap-2 text-xs font-bold text-slate-700">
                        <span class="px-2.5 py-1 rounded-lg bg-slate-100 border border-slate-200">bKash</span>
                        <span class="px-2.5 py-1 rounded-lg bg-slate-100 border border-slate-200">Nagad</span>
                        <span class="px-2.5 py-1 rounded-lg bg-slate-100 border border-slate-200">VISA / Card</span>
                        <span class="px-2.5 py-1 rounded-lg bg-slate-100 border border-slate-200">Cash on Delivery</span>
                    </div>
                    <p class="text-[11px] text-slate-400 mt-2">
                        Advance delivery charge applies for COD orders.
                    </p>
                </div>
            </div>

            <div class="pt-8 border-t border-slate-100 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-slate-500">
                <p>&copy; {{ date('Y') }} ShopNext. All rights reserved. Database: <strong class="text-slate-700">Shop_Next</strong></p>
                <div class="flex items-center gap-4">
                    <span>Laravel 11</span>
                    <span>&bull;</span>
                    <span>MySQL</span>
                    <span>&bull;</span>
                    <span>SSLCommerz</span>
                </div>
            </div>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>
