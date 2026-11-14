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

    <!-- Global Left Sidebar Navigation Drawer -->
    @include('partials.sidebar')

    <!-- Top Navigation Header -->
    <header class="sticky top-0 z-40 glass-header border-b border-slate-200 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between gap-4">
            
            <!-- Left Sidebar Toggle & Logo -->
            <div class="flex items-center gap-2.5 sm:gap-3.5 shrink-0">
                <button type="button" 
                        onclick="toggleShopNextSidebar()" 
                        class="p-2.5 rounded-xl bg-slate-100 hover:bg-indigo-50 text-slate-700 hover:text-indigo-600 border border-slate-200 transition flex items-center justify-center shrink-0 cursor-pointer shadow-xs group" 
                        title="Open Left Navigation Menu">
                    <svg class="w-5 h-5 text-slate-700 group-hover:text-indigo-600 transition" fill="none" viewBox="0 0 24 24" stroke-width="2.3" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5M3.75 17.25h16.5" />
                    </svg>
                </button>

                <a href="{{ route('home') }}" class="flex items-center gap-3 shrink-0 group">
                    <div class="relative w-11 h-11 rounded-2xl flex items-center justify-center border-2 group-hover:scale-105 transition-all duration-300" style="background-color: #4f46e5; border-color: #4338ca;">
                        <svg class="w-6 h-6 text-white" fill="none" viewBox="0 0 24 24" stroke-width="2.3" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 10-7.5 0v4.5m11.356-1.993l1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 01-1.12-1.243l1.264-12A1.125 1.125 0 015.513 7.5h12.974c.576 0 1.059.435 1.119 1.007zM8.625 10.5a.375.375 0 11-.75 0 .375.375 0 01.75 0zm7.5 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" />
                        </svg>
                        <span class="absolute -top-1 -right-1 flex h-3 w-3">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-3 w-3 bg-emerald-500 border-2 border-white"></span>
                        </span>
                    </div>
                    <div class="flex flex-col">
                        <div class="flex items-center text-2xl font-black font-display tracking-tight leading-none text-slate-900">
                            <span>Shop</span><span class="text-indigo-600 ml-0.5">Next</span>
                        </div>
                        <span class="text-[10px] uppercase font-extrabold tracking-widest text-slate-500 mt-1 flex items-center gap-1">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                            Multi-Vendor Marketplace
                        </span>
                    </div>
                </a>
            </div>

            <!-- Search Bar -->
            <form action="{{ route('products.index') }}" method="GET" class="hidden md:flex items-center flex-1 min-w-[180px] max-w-xs xl:max-w-sm mx-3">
                <div class="relative w-full">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search products, brands..." class="w-full bg-slate-100 border border-slate-200 rounded-xl px-4 py-2 pl-9 text-xs text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:bg-white transition shadow-inner">
                    <svg class="w-4 h-4 text-slate-400 absolute left-3 top-2.5 pointer-events-none" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </div>
            </form>

            <!-- Navigation Links -->
            <nav class="hidden lg:flex items-center gap-1 xl:gap-2 shrink-0">
                <a href="{{ route('home') }}" class="px-3 py-2 rounded-xl text-xs xl:text-sm font-semibold transition whitespace-nowrap {{ request()->routeIs('home') ? 'bg-indigo-50 text-indigo-700 font-bold' : 'text-slate-700 hover:bg-slate-100 hover:text-indigo-600' }}">
                    Home
                </a>
                <a href="{{ route('products.index') }}" class="px-3 py-2 rounded-xl text-xs xl:text-sm font-semibold transition whitespace-nowrap {{ request()->routeIs('products.*') ? 'bg-indigo-50 text-indigo-700 font-bold' : 'text-slate-700 hover:bg-slate-100 hover:text-indigo-600' }}">
                    Products
                </a>
                <a href="{{ route('categories.index') }}" class="px-3 py-2 rounded-xl text-xs xl:text-sm font-semibold transition whitespace-nowrap {{ request()->routeIs('categories.*') ? 'bg-indigo-50 text-indigo-700 font-bold' : 'text-slate-700 hover:bg-slate-100 hover:text-indigo-600' }}">
                    Categories
                </a>
                
                @auth
                    @if(auth()->user()->isCustomer())
                        <a href="{{ route('customer.orders') }}" class="px-3 py-2 rounded-xl text-xs xl:text-sm font-semibold transition whitespace-nowrap {{ request()->routeIs('customer.orders*') ? 'bg-indigo-50 text-indigo-700 font-bold' : 'text-slate-700 hover:bg-slate-100 hover:text-indigo-600' }}">
                            My Orders
                        </a>
                    @endif
                @endauth
            </nav>

            <!-- Cart & Auth Bar -->
            <div class="flex items-center gap-3">
                @php
                    $cartCount = 0;
                    if (auth()->check()) {
                        $cartCount = \App\Models\CartItem::where('user_id', auth()->id())->sum('quantity');
                    } elseif (request()->hasSession()) {
                        $cartCount = \App\Models\CartItem::where('session_id', request()->session()->getId())->sum('quantity');
                    }
                @endphp

                <!-- Cart Button (Section 4.8) -->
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
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="h-10 px-3.5 rounded-xl text-white text-xs font-bold shadow-sm transition flex items-center gap-1.5 bg-rose-600 hover:bg-rose-700 whitespace-nowrap shrink-0">
                            <span>Admin Hub</span>
                        </a>
                    @elseif(auth()->user()->isSeller())
                        <a href="{{ route('seller.dashboard') }}" class="h-10 px-3.5 rounded-xl text-white text-xs font-bold shadow-sm transition flex items-center gap-1.5 bg-purple-600 hover:bg-purple-700 whitespace-nowrap shrink-0">
                            <span>Seller Hub</span>
                        </a>
                    @else
                        <a href="{{ route('customer.dashboard') }}" class="h-10 px-3.5 rounded-xl text-white text-xs font-bold shadow-sm transition flex items-center gap-1.5 bg-indigo-600 hover:bg-indigo-700 whitespace-nowrap shrink-0">
                            <span>My Dashboard</span>
                        </a>
                    @endif

                    <a href="{{ route('customer.profile') }}" class="hidden sm:inline-flex items-center gap-2 h-10 px-3 rounded-xl bg-slate-100 hover:bg-slate-200/80 border border-slate-200/60 transition shrink-0 group" title="View Profile">
                        <div class="w-6 h-6 rounded-full text-white font-bold text-[10px] flex items-center justify-center bg-indigo-600 shrink-0">
                            {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                        </div>
                        <span class="text-xs font-bold text-slate-800 whitespace-nowrap group-hover:text-indigo-600 transition">{{ auth()->user()->name }}</span>
                    </a>

                    <form action="{{ route('logout') }}" method="POST" class="inline m-0">
                        @csrf
                        <button type="submit" class="h-10 px-3 rounded-xl bg-slate-100 hover:bg-rose-50 text-slate-700 hover:text-rose-600 border border-slate-200/70 hover:border-rose-200 text-xs font-bold transition flex items-center gap-1.5 whitespace-nowrap shrink-0">
                            Logout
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

    @stack('scripts')
</body>
</html>
