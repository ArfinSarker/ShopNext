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
<body class="min-h-screen bg-slate-50 text-slate-900 flex antialiased selection:bg-indigo-600 selection:text-white">

    <!-- Global Left Sidebar Navigation Drawer (Permanently docked on lg+, slide-over on <lg) -->
    @include('partials.sidebar')

    <!-- Main Content Area Wrapper -->
    <div class="flex-1 flex flex-col min-w-0 min-h-screen bg-slate-50">

        <!-- Top Navigation Header -->
        <header class="sticky top-0 z-30 bg-white/95 backdrop-blur-md border-b border-slate-200 shadow-xs h-16 flex items-center justify-between px-4 sm:px-6 lg:px-8">
            
            <!-- Left: Mobile Toggle (only on <lg) + Search Bar -->
            <div class="flex items-center gap-3 flex-1 max-w-xl">
                <!-- Mobile Sidebar Trigger -->
                <button type="button" 
                        onclick="toggleShopNextSidebar()" 
                        class="lg:hidden p-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 transition flex items-center justify-center shrink-0 border border-slate-200 cursor-pointer shadow-xs" 
                        title="Open Navigation Menu">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2.3" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5M3.75 17.25h16.5" />
                    </svg>
                </button>

                <!-- Search Input Form -->
                <form action="{{ route('products.index') }}" method="GET" class="w-full relative">
                    <input type="text" 
                           name="search" 
                           value="{{ request('search') }}" 
                           placeholder="Search products, categories, stores..." 
                           class="w-full bg-slate-100 hover:bg-slate-100/80 border border-slate-200 rounded-xl px-4 py-2 pl-9 text-xs sm:text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:bg-white transition shadow-inner">
                    <svg class="w-4 h-4 text-slate-400 absolute left-3 top-2.5 pointer-events-none" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </form>
            </div>

            <!-- Right: Cart & User Actions -->
            <div class="flex items-center gap-2.5 sm:gap-3 shrink-0 ml-4">
                @php
                    $cartCount = 0;
                    if (auth()->check()) {
                        $cartCount = \App\Models\CartItem::where('user_id', auth()->id())->sum('quantity');
                    } elseif (request()->hasSession()) {
                        $cartCount = \App\Models\CartItem::where('session_id', request()->session()->getId())->sum('quantity');
                    }
                @endphp

                <!-- Cart Button -->
                <a href="{{ route('cart.index') }}" class="relative h-10 w-10 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 hover:text-indigo-600 transition flex items-center justify-center shrink-0 border border-slate-200/70" title="Shopping Cart">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 00-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.148a.75.75 0 00-.718-.977H5.25m2.25 8.125l-1.05-5.25m0 0l-.383-1.437M7.5 14.25L5.106 5.25m0 0H3.75M16.5 19.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zm-7.5 0a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0z" />
                    </svg>
                    @if($cartCount > 0)
                        <span class="absolute -top-1 -right-1 bg-indigo-600 text-white text-[10px] font-black min-w-[18px] h-[18px] px-1 rounded-full flex items-center justify-center shadow-xs">
                            {{ $cartCount }}
                        </span>
                    @endif
                </a>

                @auth
                    <!-- User Profile Chip -->
                    <a href="{{ route('customer.profile') }}" class="hidden sm:inline-flex items-center gap-2 h-10 px-3 rounded-xl bg-slate-100 hover:bg-slate-200/80 border border-slate-200/60 transition shrink-0 group" title="View Profile">
                        <div class="w-6 h-6 rounded-full font-bold text-[10px] text-white flex items-center justify-center shrink-0 {{ auth()->user()->isAdmin() ? 'bg-rose-600' : (auth()->user()->isSeller() ? 'bg-purple-600' : 'bg-indigo-600') }}">
                            {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                        </div>
                        <span class="text-xs font-bold text-slate-800 whitespace-nowrap group-hover:text-indigo-600 transition">{{ auth()->user()->name }}</span>
                    </a>

                    <!-- Logout Button -->
                    <form action="{{ route('logout') }}" method="POST" class="inline m-0">
                        @csrf
                        <button type="submit" class="h-10 px-3 rounded-xl bg-slate-100 hover:bg-rose-50 text-slate-700 hover:text-rose-600 border border-slate-200/70 hover:border-rose-200 text-xs font-bold transition flex items-center gap-1.5 whitespace-nowrap shrink-0" title="Log Out">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15M12 9l-3 3m0 0l3 3m-3-3h12.75" />
                            </svg>
                            <span class="hidden md:inline">Logout</span>
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="h-10 px-3.5 rounded-xl text-xs sm:text-sm font-bold text-slate-700 hover:text-indigo-600 hover:bg-slate-100 transition whitespace-nowrap shrink-0 flex items-center">
                        Sign In
                    </a>
                    <a href="{{ route('register') }}" class="h-10 px-4 rounded-xl text-xs sm:text-sm font-bold text-white shadow-sm transition hover:bg-indigo-700 bg-indigo-600 whitespace-nowrap shrink-0 flex items-center">
                        Register
                    </a>
                @endauth
            </div>
        </header>

                <!-- Mobile Menu Button -->
                <button type="button" onclick="toggleAppMobileMenu()" class="lg:hidden h-10 w-10 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 transition flex items-center justify-center shrink-0 border border-slate-200/70" aria-label="Toggle Navigation">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                    </svg>
                </button>
            </div>
        </div>

        <!-- Mobile Navigation Menu Dropdown -->
        <div id="appMobileNavMenu" class="hidden lg:hidden border-t border-slate-200 bg-white px-4 py-4 space-y-3 shadow-lg">
            <form action="{{ route('products.index') }}" method="GET" class="relative w-full mb-3">
                <input 
                    type="text" 
                    name="search"
                    placeholder="Search products..." 
                    class="w-full pl-9 pr-4 py-2.5 rounded-xl bg-slate-100 border border-slate-200 text-xs font-medium text-slate-900 placeholder:text-slate-400 focus:outline-none focus:border-indigo-600 focus:bg-white"
                >
                <svg class="w-4 h-4 text-slate-400 absolute left-3 top-3 pointer-events-none" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                </svg>
            </form>
            <nav class="flex flex-col space-y-1 text-sm font-bold text-slate-700">
                <a href="{{ route('home') }}" class="px-3.5 py-2.5 rounded-xl hover:bg-slate-100 transition flex items-center gap-2">Home</a>
                <a href="{{ route('products.index') }}" class="px-3.5 py-2.5 rounded-xl hover:bg-slate-100 transition flex items-center gap-2">Products</a>
                <a href="{{ route('categories.index') }}" class="px-3.5 py-2.5 rounded-xl hover:bg-slate-100 transition flex items-center gap-2">Categories</a>
                @auth
                    @if(auth()->user()->isCustomer())
                        <a href="{{ route('customer.orders') }}" class="px-3.5 py-2.5 rounded-xl hover:bg-slate-100 transition flex items-center gap-2">My Orders</a>
                    @endif
                @endauth
            </nav>
        </div>

        <script>
            function toggleAppMobileMenu() {
                const menu = document.getElementById('appMobileNavMenu');
                if (menu) {
                    menu.classList.toggle('hidden');
                }
            }
        </script>
    </header>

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

    <!-- Main Content Slot -->
    <main class="flex-1 w-full">
        @yield('content')
    </main>

    <!-- Footer (Section 4.23 & 4.24) -->
    <footer class="mt-20 bg-white border-t border-slate-200 py-12">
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

    </div> <!-- End Main Content Area Wrapper -->

    @stack('scripts')
</body>
</html>
