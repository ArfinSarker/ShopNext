<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">
    <title>ShopNext &bull; E-Commerce Platform for Digitalizing an Offline Retail Shop</title>
    <meta name="description" content="ShopNext - Transforming traditional physical retail into a 24/7 online shopping experience with live in-store stock, Buy Now, SSLCommerz instant payments (bKash/Nagad/Cards), and real-time order tracking.">
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Outfit:wght@400;600;700;800;900&display=swap" rel="stylesheet">
    
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif

    <!-- Tailwind CSS with Custom Config -->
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
            background-color: #eef2f6;
            color: #0f172a;
            overflow-x: hidden;
            -webkit-font-smoothing: antialiased;
        }

        /* Clean Solid Ambient Canvas (No radial light blooms, no washed out gradients) */
        .ambient-light-bg {
            background-color: #eef2f6;
        }

        /* Solid Crisp Navigation (No blur halo through background) */
        .glass-nav {
            background-color: #eef2f8;
            border-bottom: 2px solid #cbd5e1;
            box-shadow: 0 4px 6px -1px rgba(15, 23, 42, 0.05);
        }

        /* Universal High-Visibility Natural Black I-Beam Text Cursor for all inputs */
        input, textarea, .search-input-field {
            cursor: url("data:image/svg+xml,%3Csvg%20xmlns%3D'http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg'%20width%3D'16'%20height%3D'16'%20viewBox%3D'0%200%2016%2016'%20fill%3D'none'%20shape-rendering%3D'crispEdges'%3E%3Cline%20x1%3D'5'%20y1%3D'1.5'%20x2%3D'11'%20y2%3D'1.5'%20stroke%3D'%23000000'%20stroke-width%3D'1'%2F%3E%3Cline%20x1%3D'8'%20y1%3D'1.5'%20x2%3D'8'%20y2%3D'14.5'%20stroke%3D'%23000000'%20stroke-width%3D'1'%2F%3E%3Cline%20x1%3D'5'%20y1%3D'14.5'%20x2%3D'11'%20y2%3D'14.5'%20stroke%3D'%23000000'%20stroke-width%3D'1'%2F%3E%3C%2Fsvg%3E") 8 8, text !important;
            caret-color: #000000 !important;
            font-weight: 400 !important;
        }

        /* High-Contrast Clean White Cards */
        .clean-card {
            background: #ffffff;
            border: 2px solid #e2e8f0;
            box-shadow: 0 4px 6px -1px rgba(15, 23, 42, 0.05), 0 2px 4px -2px rgba(15, 23, 42, 0.04);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .clean-card:hover {
            transform: translateY(-4px);
            border-color: #6366f1;
            box-shadow: 0 20px 25px -5px rgba(99, 102, 241, 0.15), 0 8px 10px -6px rgba(99, 102, 241, 0.08);
        }

        /* Custom scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
        }
        ::-webkit-scrollbar-track {
            background: #eef2f6;
        }
        ::-webkit-scrollbar-thumb {
            background: #94a3b8;
            border-radius: 4px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #64748b;
        }

        /* In-Store Product Card Cart Button Hover Style */
        button.group\/cart:hover {
            background-color: #dbeafe !important;
            border-color: #6366f1 !important;
            color: #1e1b4b !important;
        }
        .group\/cart:hover svg {
            color: #1e1b4b !important;
        }

        /* Customer Sign In CTA Button Hover Style */
        a.group\/signin:hover {
            background-color: #dbeafe !important;
            border-color: #6366f1 !important;
            color: #1e1b4b !important;
        }
        .group\/signin:hover svg {
            color: #1e1b4b !important;
        }
    </style>
</head>
<body class="min-h-screen flex flex-col selection:bg-indigo-600 selection:text-white antialiased text-slate-900">

    <!-- Main Navigation Header -->
    <header class="sticky top-0 z-40 glass-nav transition-all duration-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between gap-4">
            
            <!-- Brand Logo -->
            <a href="{{ url('/') }}" class="flex items-center gap-3 shrink-0 group">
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
                        Live Retail Store
                    </span>
                </div>
            </a>

            <!-- Quick In-Store Search Bar (Desktop) -->
            <div class="hidden lg:flex items-center relative flex-1 max-w-xs xl:max-w-sm mx-4">
                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                    <svg class="w-4 h-4 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke-width="2.3" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                    </svg>
                </div>
                <input 
                    type="text" 
                    placeholder="Search in-store products..." 
                    class="search-input-field w-full pl-9 pr-10 py-2 rounded-xl bg-indigo-100/90 hover:bg-indigo-100 border-2 border-indigo-300/90 focus:border-indigo-600 focus:bg-white text-indigo-950 placeholder:text-indigo-900/60 text-xs font-normal focus:outline-none focus:ring-2 focus:ring-indigo-600/20 transition shadow-xs"
                    onkeydown="if(event.key === 'Enter') { window.location.href='#products'; }"
                >
                <span class="absolute right-2.5 px-1.5 py-0.5 rounded text-[10px] font-extrabold text-indigo-900 bg-indigo-200/90 border border-indigo-300 shadow-xs pointer-events-none">
                    ↵
                </span>
            </div>

            <!-- Center Navigation Links: Styled as Distinct Button Capsules with Light Border and Soft Tinted Background -->
            <nav class="hidden md:flex items-center gap-2 text-sm font-bold">
                <!-- 1. Products Button -->
                <a href="{{ route('products.index') }}" class="group/nav px-3.5 py-2 rounded-xl bg-indigo-100/90 hover:bg-indigo-600 text-indigo-950 hover:text-white border border-indigo-300/90 hover:border-indigo-600 shadow-xs hover:shadow-md hover:shadow-indigo-600/25 transition-all duration-200 hover:-translate-y-0.5 flex items-center gap-1.5 font-extrabold text-xs sm:text-sm cursor-pointer">
                    <svg class="w-4 h-4 text-indigo-600 group-hover/nav:text-white transition-colors" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z" />
                    </svg>
                    <span>Products</span>
                </a>

                <!-- 2. Track Order Button -->
                <a href="#track-order" class="group/nav px-3.5 py-2 rounded-xl bg-indigo-100/90 hover:bg-indigo-600 text-indigo-950 hover:text-white border border-indigo-300/90 hover:border-indigo-600 shadow-xs hover:shadow-md hover:shadow-indigo-600/25 transition-all duration-200 hover:-translate-y-0.5 flex items-center gap-1.5 font-extrabold text-xs sm:text-sm cursor-pointer">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                    <span>Track Order</span>
                </a>

                <!-- 3. How It Works Button -->
                <a href="#roles" class="group/nav px-3.5 py-2 rounded-xl bg-indigo-100/90 hover:bg-indigo-600 text-indigo-950 hover:text-white border border-indigo-300/90 hover:border-indigo-600 shadow-xs hover:shadow-md hover:shadow-indigo-600/25 transition-all duration-200 hover:-translate-y-0.5 flex items-center gap-1.5 font-extrabold text-xs sm:text-sm cursor-pointer">
                    <svg class="w-4 h-4 text-indigo-600 group-hover/nav:text-white transition-colors" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6.429 9.75L2.25 12l4.179 2.25m0-4.5l5.571 3 5.571-3m-11.142 0L2.25 7.5 12 2.25l9.75 5.25-4.179 2.25m0 0L21.75 12l-4.179 2.25m0 0l4.179 2.25L12 21.75 2.25 16.5l4.179-2.25m11.142 0l-5.571 3-5.571-3" />
                    </svg>
                    <span>How It Works</span>
                </a>

                <!-- 4. Payments Button -->
                <a href="#payments" class="group/nav px-3.5 py-2 rounded-xl bg-indigo-100/90 hover:bg-indigo-600 text-indigo-950 hover:text-white border border-indigo-300/90 hover:border-indigo-600 shadow-xs hover:shadow-md hover:shadow-indigo-600/25 transition-all duration-200 hover:-translate-y-0.5 flex items-center gap-1.5 font-extrabold text-xs sm:text-sm cursor-pointer">
                    <svg class="w-4 h-4 text-indigo-600 group-hover/nav:text-white transition-colors" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-6-9.75h19.5a1.5 1.5 0 011.5 1.5v10.5a1.5 1.5 0 01-1.5 1.5H2.25a1.5 1.5 0 01-1.5-1.5V6a1.5 1.5 0 011.5-1.5z" />
                    </svg>
                    <span>Payments</span>
                </a>
            </nav>

            <!-- Authentication & Quick Cart Actions -->
            <div class="flex items-center gap-2.5 sm:gap-3">
                
                <!-- In-Store Quick Cart Trigger (Section 4.8) -->
                <a href="{{ route('cart.index') }}" 
                   id="quickCartBtn"
                   class="group/cartbtn relative p-2.5 rounded-xl bg-indigo-100/90 hover:bg-indigo-600 text-indigo-950 hover:text-white border-2 border-indigo-300/90 hover:border-indigo-600 transition-all duration-200 flex items-center justify-center cursor-pointer shadow-xs hover:shadow-md hover:shadow-indigo-600/25 hover:-translate-y-0.5" 
                   title="View Shopping Cart">
                    <svg class="w-5 h-5 text-indigo-600 group-hover/cartbtn:text-white transition-colors" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 00-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 00-16.536-1.84M7.5 14.25L5.106 5.272M6 20.25a.75.75 0 11-1.5 0 .75.75 0 011.5 0zm12.75 0a.75.75 0 11-1.5 0 .75.75 0 011.5 0z" />
                    </svg>
                    
                    @php
                        $userCartCount = 0;
                        if (auth()->check()) {
                            $userCartCount = \App\Models\CartItem::where('user_id', auth()->id())->sum('quantity');
                        } elseif (request()->hasSession()) {
                            $userCartCount = \App\Models\CartItem::where('session_id', request()->session()->getId())->sum('quantity');
                        }
                    @endphp
                    @if($userCartCount > 0)
                        <span class="absolute -top-1.5 -right-1.5 min-w-[20px] h-5 px-1 rounded-full text-[10px] font-black bg-rose-600 text-white flex items-center justify-center shadow-sm">
                            {{ $userCartCount }}
                        </span>
                    @endif
                </a>

                @auth
                    @if(auth()->user()->role === 'admin')
                        <a href="{{ url('/admin/dashboard') }}" class="px-4 py-2 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs sm:text-sm font-extrabold border-2 border-rose-500 hover:border-rose-400 shadow-md shadow-rose-600/30 hover:shadow-lg hover:shadow-rose-600/50 hover:scale-105 transition-all duration-200 flex items-center gap-1.5" style="background-color: #e11d48; color: #ffffff;">
                            <svg class="w-4 h-4 text-white" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 6a7.5 7.5 0 107.5 7.5h-7.5V6z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 10.5H21A7.5 7.5 0 0013.5 3v7.5z" />
                            </svg>
                            <span>Admin Panel</span>
                        </a>
                    @elseif(auth()->user()->role === 'seller')
                        <span class="px-3 py-1 rounded-full text-xs font-bold bg-purple-100 text-purple-800 border border-purple-300 flex items-center gap-1.5">
                            <span class="w-2 h-2 rounded-full bg-purple-600 animate-pulse"></span>
                            Seller
                        </span>
                        <a href="{{ url('/seller/dashboard') }}" class="px-4 py-2 rounded-xl bg-purple-600 hover:bg-purple-700 text-white text-xs sm:text-sm font-extrabold border-2 border-purple-500 hover:border-purple-400 shadow-md shadow-purple-600/30 hover:scale-105 transition-all duration-200" style="background-color: #7c3aed; color: #ffffff;">
                            Seller Dashboard
                        </a>
                    @else
                        <a href="{{ route('customer.dashboard') }}" class="px-3.5 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs sm:text-sm font-extrabold shadow-md shadow-indigo-600/30 hover:scale-105 transition-all duration-200 flex items-center gap-1.5" style="background-color: #4f46e5; color: #ffffff;">
                            <svg class="w-4 h-4 text-white" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                            </svg>
                            <span>My Dashboard</span>
                        </a>
                    @endif

                    <!-- User Name & Logout -->
                    <div class="flex items-center gap-2 pl-3 border-l-2 border-slate-300">
                        <span class="hidden sm:inline text-xs font-black text-slate-900">{{ auth()->user()->name }}</span>
                        <form action="{{ route('logout') }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="p-2 sm:px-3 sm:py-2 rounded-xl bg-indigo-100/90 hover:bg-rose-600 hover:text-white text-indigo-950 border-2 border-indigo-300/90 hover:border-rose-600 transition-all duration-200 text-xs font-bold flex items-center gap-1.5 cursor-pointer shadow-xs hover:shadow-md" title="Log Out">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15M12 9l-3 3m0 0l3 3m-3-3h12.75" />
                                </svg>
                                <span class="hidden md:inline">Logout</span>
                            </button>
                        </form>
                    </div>

                @else
                    <!-- Guest Authentication Actions: Matching Indigo Capsule & Solid Emerald -->
                    <a href="{{ route('login') }}" class="px-5 py-2.5 rounded-xl text-xs sm:text-sm font-extrabold text-indigo-950 bg-indigo-100/90 hover:bg-indigo-600 hover:text-white border-2 border-indigo-300/90 hover:border-indigo-600 shadow-xs hover:shadow-md hover:shadow-indigo-600/25 hover:-translate-y-0.5 hover:scale-105 active:scale-95 transition-all duration-200 cursor-pointer">
                        Sign In
                    </a>
                    <a href="{{ route('register') }}" class="group inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs sm:text-sm font-black border-2 border-emerald-500 hover:border-emerald-600 shadow-md shadow-emerald-600/25 hover:shadow-xl hover:shadow-emerald-600/40 hover:scale-105 active:scale-95 transition-all duration-200 hover:-translate-y-0.5 cursor-pointer" style="background-color: #059669; color: #ffffff;">
                        <span>Get Started</span>
                        <svg class="w-3.5 h-3.5 group-hover:translate-x-1.5 transition-transform duration-200" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                        </svg>
                    </a>
                @endauth

                <!-- Mobile Menu Button -->
                <button type="button" onclick="toggleMobileMenu()" class="md:hidden p-2.5 rounded-xl bg-indigo-100/90 hover:bg-indigo-600 text-indigo-950 hover:text-white border-2 border-indigo-300/90 hover:border-indigo-600 cursor-pointer shadow-xs transition" aria-label="Toggle Navigation">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2.3" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                    </svg>
                </button>

            </div>

        </div>

        <!-- Mobile Navigation Menu Dropdown -->
        <div id="mobileNavMenu" class="hidden md:hidden border-t-2 border-slate-300 bg-slate-100 px-4 py-4 space-y-3 shadow-xl">
            <div class="relative w-full mb-3">
                <input 
                    type="text" 
                    placeholder="Search in-store products..." 
                    class="search-input-field w-full pl-9 pr-4 py-2.5 rounded-xl bg-white border-2 border-slate-300 text-xs font-normal text-slate-900 placeholder:text-slate-500 focus:outline-none focus:border-indigo-600 focus:ring-2 focus:ring-indigo-600/15"
                    onkeydown="if(event.key === 'Enter') { window.location.href='#products'; toggleMobileMenu(); }"
                >
                <svg class="w-4 h-4 text-slate-400 absolute left-3 top-3" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                </svg>
            </div>
            <nav class="flex flex-col space-y-2 text-sm font-extrabold text-indigo-950">
                <a href="#products" onclick="toggleMobileMenu()" class="px-3.5 py-2.5 rounded-xl bg-indigo-100/90 hover:bg-indigo-600 hover:text-white border border-indigo-300/90 hover:border-indigo-600 shadow-xs transition flex items-center gap-2">
                    <svg class="w-4 h-4 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z" />
                    </svg>
                    <span>Browse Products</span>
                </a>
                <a href="#track-order" onclick="toggleMobileMenu()" class="px-3.5 py-2.5 rounded-xl bg-indigo-100/90 hover:bg-indigo-600 hover:text-white border border-indigo-300/90 hover:border-indigo-600 shadow-xs transition flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                        <span>Track Live Order</span>
                    </div>
                    <span class="text-[10px] font-bold px-2 py-0.5 rounded-md bg-emerald-100 text-emerald-800 border border-emerald-300">Live</span>
                </a>
                <a href="#roles" onclick="toggleMobileMenu()" class="px-3.5 py-2.5 rounded-xl bg-indigo-100/90 hover:bg-indigo-600 hover:text-white border border-indigo-300/90 hover:border-indigo-600 shadow-xs transition flex items-center gap-2">
                    <svg class="w-4 h-4 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6.429 9.75L2.25 12l4.179 2.25m0-4.5l5.571 3 5.571-3m-11.142 0L2.25 7.5 12 2.25l9.75 5.25-4.179 2.25m0 0L21.75 12l-4.179 2.25m0 0l4.179 2.25L12 21.75 2.25 16.5l4.179-2.25m11.142 0l-5.571 3-5.571-3" />
                    </svg>
                    <span>How It Works</span>
                </a>
                <a href="#payments" onclick="toggleMobileMenu()" class="px-3.5 py-2.5 rounded-xl bg-indigo-100/90 hover:bg-indigo-600 hover:text-white border border-indigo-300/90 hover:border-indigo-600 shadow-xs transition flex items-center gap-2">
                    <svg class="w-4 h-4 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-6-9.75h19.5a1.5 1.5 0 011.5 1.5v10.5a1.5 1.5 0 01-1.5 1.5H2.25a1.5 1.5 0 01-1.5-1.5V6a1.5 1.5 0 011.5-1.5z" />
                    </svg>
                    <span>Payment Methods</span>
                </a>
            </nav>
            <div class="pt-3 border-t border-slate-200 flex items-center gap-2">
                <a href="{{ route('login') }}" class="flex-1 py-2.5 text-center rounded-xl bg-white hover:bg-slate-100 text-slate-800 text-xs font-bold border-2 border-slate-300">Sign In</a>
                <a href="{{ route('register') }}" class="flex-1 py-2.5 text-center rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-extrabold border-2 border-emerald-500" style="background-color: #059669; color: #ffffff;">Get Started</a>
            </div>
        </div>

        <script>
            function toggleMobileMenu() {
                const menu = document.getElementById('mobileNavMenu');
                if (menu) {
                    menu.classList.toggle('hidden');
                }
            }
        </script>
    </header>

    <!-- Main Content Body -->
    <main class="flex-1 ambient-light-bg relative overflow-hidden">
        
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-5 sm:pt-8 pb-8 sm:pb-10 relative z-10">

            @if(session('success'))
                <div class="mb-6 p-4 rounded-2xl bg-emerald-50 border-2 border-emerald-300 text-emerald-900 text-sm font-bold flex items-center justify-between shadow-sm">
                    <div class="flex items-center gap-3">
                        <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span>{{ session('success') }}</span>
                    </div>
                    <button type="button" onclick="this.parentElement.remove()" class="text-emerald-700 hover:text-emerald-900">&times;</button>
                </div>
            @endif

            @if(session('info'))
                <div class="mb-6 p-4 rounded-2xl bg-blue-50 border-2 border-blue-300 text-blue-900 text-sm font-bold flex items-center justify-between shadow-sm">
                    <div class="flex items-center gap-3">
                        <svg class="w-5 h-5 text-blue-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z" />
                        </svg>
                        <span>{{ session('info') }}</span>
                    </div>
                    <button type="button" onclick="this.parentElement.remove()" class="text-blue-700 hover:text-blue-900">&times;</button>
                </div>
            @endif
            
            <!-- Hero Header Section: High-Contrast Clean Apple Style -->
            <div class="text-center max-w-4xl mx-auto mb-16 sm:mb-20">
                
                <!-- Academic / Proposal Badge -->
                <div class="inline-flex items-center gap-2.5 px-4 py-1.5 rounded-full bg-white border-2 border-indigo-200 text-xs font-bold text-indigo-900 mb-6 shadow-sm hover:border-indigo-400 transition-colors">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                    <span class="text-indigo-700">Digitalizing an Offline Retail Shop</span>
                    <span class="text-indigo-400">&bull;</span>
                    <span class="text-emerald-700 font-extrabold">24/7 Live Catalog</span>
                </div>

                <!-- Main Tagline -->
                <h1 class="text-4xl sm:text-6xl lg:text-7xl font-black font-display text-slate-900 tracking-tight leading-[1.1] mb-6">
                    Your Favorite Retail Shop, <br>
                    <span class="text-indigo-600">
                        Now Online 24/7
                    </span>
                </h1>

                <!-- Sub-tagline with High-Contrast Text -->
                <p class="text-base sm:text-xl text-slate-700 leading-relaxed max-w-2xl mx-auto font-medium">
                    Browse real-time in-store physical inventory, buy instantly with <strong class="text-slate-950 font-bold">1-Click 'Buy Now'</strong> or Cart, and pay securely via <strong class="text-indigo-700 font-bold">SSLCommerz (bKash, Nagad, Cards) or Cash on Delivery</strong>.
                </p>

                <!-- Hero Action Buttons: High-Contrast, Colored Borders, Vivid Hover Effects -->
                <div class="mt-10 flex flex-wrap items-center justify-center gap-4">
                    @auth
                        @if(auth()->user()->role === 'admin')
                            <a href="{{ url('/admin/dashboard') }}" class="group px-7 py-4 rounded-2xl bg-rose-600 hover:bg-rose-700 text-white font-bold text-sm sm:text-base border-2 border-rose-500 hover:border-rose-400 shadow-lg shadow-rose-600/30 hover:shadow-xl hover:shadow-rose-600/40 hover:-translate-y-1 transition-all duration-300 flex items-center gap-2.5" style="background-color: #e11d48; color: #ffffff;">
                                <span>Open Admin Dashboard</span>
                                <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                                </svg>
                            </a>
                        @elseif(auth()->user()->role === 'seller')
                            <a href="{{ url('/seller/dashboard') }}" class="group px-7 py-4 rounded-2xl bg-purple-600 hover:bg-purple-700 text-white font-bold text-sm sm:text-base border-2 border-purple-500 hover:border-purple-400 shadow-lg shadow-purple-600/30 hover:shadow-xl hover:shadow-purple-600/40 hover:-translate-y-1 transition-all duration-300 flex items-center gap-2.5" style="background-color: #7c3aed; color: #ffffff;">
                                <span>Open Seller Dashboard</span>
                                <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                                </svg>
                            </a>
                        @else
                            <a href="{{ route('customer.dashboard') }}" class="group px-7 py-4 rounded-2xl bg-indigo-600 hover:bg-indigo-700 text-white font-bold text-sm sm:text-base border-2 border-indigo-500 hover:border-indigo-400 shadow-lg shadow-indigo-600/30 hover:shadow-xl hover:shadow-indigo-600/40 hover:-translate-y-1 transition-all duration-300 flex items-center gap-2.5" style="background-color: #4f46e5; color: #ffffff;">
                                <span>Go to My Dashboard</span>
                                <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                                </svg>
                            </a>
                            <a href="#products" class="group px-8 py-4 rounded-2xl bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold text-sm sm:text-base border-2 border-emerald-500 hover:border-emerald-600 shadow-lg shadow-emerald-600/25 hover:shadow-xl hover:shadow-emerald-600/40 hover:-translate-y-1 transition-all duration-300 flex items-center gap-2.5" style="background-color: #059669; color: #ffffff;">
                                <span>Browse Store Inventory</span>
                                <svg class="w-4 h-4 group-hover:translate-y-0.5 transition-transform" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 13.5L12 21m0 0l-7.5-7.5M12 21V3" />
                                </svg>
                            </a>
                        @endif
                    @else
                        <!-- 1. Primary Button: Browse Products Online (Pure Solid Emerald, 2px Solid Border, Lift & Shadow) -->
                        <a href="#products" class="group relative inline-flex items-center justify-center gap-3 px-8 py-4 rounded-2xl bg-emerald-600 hover:bg-emerald-700 text-white font-black text-sm sm:text-base border-2 border-emerald-500 hover:border-emerald-600 shadow-xl shadow-emerald-600/30 hover:shadow-2xl hover:shadow-emerald-600/50 hover:-translate-y-1.5 hover:scale-[1.03] active:scale-[0.98] transition-all duration-300 cursor-pointer" style="background-color: #059669; color: #ffffff;" title="Browse In-Store Products">
                            <span class="tracking-tight">Browse Products Online</span>
                            <div class="w-7 h-7 rounded-xl bg-white/20 group-hover:bg-white/30 flex items-center justify-center group-hover:translate-x-1.5 transition-all duration-300">
                                <svg class="w-4 h-4 text-white" fill="none" viewBox="0 0 24 24" stroke-width="2.8" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                                </svg>
                            </div>
                        </a>

                        <!-- 2. Secondary Button: Track Order Status (Slate/Indigo Tint, 2px Border, Flips to Solid Indigo on Hover) -->
                        <a href="#track-order" class="group inline-flex items-center justify-center gap-3 px-8 py-4 rounded-2xl bg-slate-100 hover:bg-indigo-600 text-slate-800 hover:text-white font-black text-sm sm:text-base border-2 border-slate-300 hover:border-indigo-600 shadow-md hover:shadow-2xl hover:shadow-indigo-600/40 hover:-translate-y-1.5 hover:scale-[1.03] active:scale-[0.98] transition-all duration-300 cursor-pointer">
                            <div class="w-7 h-7 rounded-xl bg-white group-hover:bg-white/20 text-indigo-600 group-hover:text-white border border-slate-300 group-hover:border-white/30 flex items-center justify-center transition-all duration-300 shadow-xs shrink-0">
                                <svg class="w-4 h-4 text-indigo-600 group-hover:text-white transition-colors duration-300 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 01-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h1.125c.621 0 1.125-.504 1.125-1.125V14.25m-18 0h18" />
                                </svg>
                            </div>
                            <span class="tracking-tight">Track Order Status</span>
                        </a>
                    @endauth
                </div>

                <!-- Core Proposal Highlights: 4 Floating High-Contrast Feature Cards Directly on Main Section -->
                <div class="mt-16 grid grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6 text-center">
                    
                    <!-- 1. 24/7 Access -->
                    <div class="group p-6 sm:p-8 rounded-3xl bg-indigo-50 border-2 border-indigo-200 hover:border-indigo-600 shadow-lg shadow-indigo-950/5 hover:shadow-2xl hover:shadow-indigo-500/25 transition-all duration-300 hover:-translate-y-2.5 flex flex-col items-center justify-between min-h-[240px] sm:min-h-[260px]">
                        <div class="w-14 h-14 rounded-2xl bg-indigo-600 text-white flex items-center justify-center mb-4 shadow-lg shadow-indigo-600/35 group-hover:scale-110 group-hover:rotate-3 transition-transform duration-300" style="background-color: #4f46e5; color: #ffffff;">
                            <svg class="w-7 h-7 text-white" fill="none" viewBox="0 0 24 24" stroke-width="2.3" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <div class="flex-1 flex flex-col justify-center">
                            <h4 class="text-2xl sm:text-3xl font-black font-display text-indigo-950 group-hover:text-indigo-600 transition-colors tracking-tight">24/7 Access</h4>
                            <p class="text-xs sm:text-sm font-bold text-slate-700 mt-2 leading-snug">Shop Outside Store Hours</p>
                        </div>
                        <span class="inline-flex items-center gap-1.5 mt-4 px-3.5 py-1 rounded-full text-xs font-black bg-indigo-200/90 text-indigo-950 border border-indigo-300/90 shadow-xs">
                            Always Open
                        </span>
                    </div>

                    <!-- 2. Live Stock -->
                    <div class="group p-6 sm:p-8 rounded-3xl bg-emerald-50 border-2 border-emerald-200 hover:border-emerald-600 shadow-lg shadow-emerald-950/5 hover:shadow-2xl hover:shadow-emerald-500/25 transition-all duration-300 hover:-translate-y-2.5 flex flex-col items-center justify-between min-h-[240px] sm:min-h-[260px]">
                        <div class="w-14 h-14 rounded-2xl bg-emerald-600 text-white flex items-center justify-center mb-4 shadow-lg shadow-emerald-600/35 group-hover:scale-110 group-hover:rotate-3 transition-transform duration-300" style="background-color: #059669; color: #ffffff;">
                            <svg class="w-7 h-7 text-white" fill="none" viewBox="0 0 24 24" stroke-width="2.3" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z" />
                            </svg>
                        </div>
                        <div class="flex-1 flex flex-col justify-center">
                            <h4 class="text-2xl sm:text-3xl font-black font-display text-emerald-900 group-hover:text-emerald-700 transition-colors tracking-tight">Live Stock</h4>
                            <p class="text-xs sm:text-sm font-bold text-slate-700 mt-2 leading-snug">Real-Time In-Store Inventory</p>
                        </div>
                        <span class="inline-flex items-center gap-1.5 mt-4 px-3.5 py-1 rounded-full text-xs font-black bg-emerald-200/90 text-emerald-950 border border-emerald-300/90 shadow-xs">
                            <span class="w-2 h-2 rounded-full bg-emerald-600 animate-pulse"></span>
                            Live Sync
                        </span>
                    </div>

                    <!-- 3. SSLCommerz -->
                    <div class="group p-6 sm:p-8 rounded-3xl bg-sky-50 border-2 border-sky-200 hover:border-blue-600 shadow-lg shadow-blue-950/5 hover:shadow-2xl hover:shadow-blue-500/25 transition-all duration-300 hover:-translate-y-2.5 flex flex-col items-center justify-between min-h-[240px] sm:min-h-[260px]">
                        <div class="w-14 h-14 rounded-2xl bg-blue-600 text-white flex items-center justify-center mb-4 shadow-lg shadow-blue-600/35 group-hover:scale-110 group-hover:rotate-3 transition-transform duration-300" style="background-color: #2563eb; color: #ffffff;">
                            <svg class="w-7 h-7 text-white" fill="none" viewBox="0 0 24 24" stroke-width="2.3" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z" />
                            </svg>
                        </div>
                        <div class="flex-1 flex flex-col justify-center">
                            <h4 class="text-2xl sm:text-3xl font-black font-display text-blue-900 group-hover:text-blue-700 transition-colors tracking-tight">SSLCommerz</h4>
                            <p class="text-xs sm:text-sm font-bold text-slate-700 mt-2 leading-snug">Automated bKash &amp; Nagad</p>
                        </div>
                        <span class="inline-flex items-center gap-1.5 mt-4 px-3.5 py-1 rounded-full text-xs font-black bg-sky-200/90 text-blue-950 border border-sky-300/90 shadow-xs">
                            100% Secure
                        </span>
                    </div>

                    <!-- 4. Buy Now -->
                    <div class="group p-6 sm:p-8 rounded-3xl bg-amber-50 border-2 border-amber-200 hover:border-amber-600 shadow-lg shadow-amber-950/5 hover:shadow-2xl hover:shadow-amber-500/25 transition-all duration-300 hover:-translate-y-2.5 flex flex-col items-center justify-between min-h-[240px] sm:min-h-[260px]">
                        <div class="w-14 h-14 rounded-2xl bg-amber-500 text-white flex items-center justify-center mb-4 shadow-lg shadow-amber-500/35 group-hover:scale-110 group-hover:rotate-3 transition-transform duration-300" style="background-color: #d97706; color: #ffffff;">
                            <svg class="w-7 h-7 text-white" fill="none" viewBox="0 0 24 24" stroke-width="2.3" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 13.5l10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75z" />
                            </svg>
                        </div>
                        <div class="flex-1 flex flex-col justify-center">
                            <h4 class="text-2xl sm:text-3xl font-black font-display text-amber-950 group-hover:text-amber-700 transition-colors tracking-tight">Buy Now</h4>
                            <p class="text-xs sm:text-sm font-bold text-slate-700 mt-2 leading-snug">1-Click Direct Checkout</p>
                        </div>
                        <span class="inline-flex items-center gap-1.5 mt-4 px-3.5 py-1 rounded-full text-xs font-black bg-amber-200/90 text-amber-950 border border-amber-300/90 shadow-xs">
                            Instant Order
                        </span>
                    </div>

                </div>

            </div>

            <!-- Quick Order Tracking Bar (Section 4.14 of Proposal) -->
            <div id="track-order" class="scroll-mt-24 max-w-4xl mx-auto mb-10 sm:mb-12">
                <div class="rounded-3xl p-6 sm:p-9 bg-white border-2 border-indigo-200 shadow-md relative overflow-hidden transition-all duration-300">

                    <!-- Header -->
                    <div class="mb-7 relative z-10">
                        <div class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full text-[11px] font-extrabold uppercase tracking-wider bg-indigo-200/90 text-indigo-950 border border-indigo-300 shadow-xs mb-2.5">
                            <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                            Live Order Telemetry
                        </div>
                        <h3 class="text-2xl sm:text-3xl font-black font-display text-indigo-950 tracking-tight">
                            Track Your Order Status
                        </h3>
                        <p class="text-xs sm:text-sm text-slate-700 font-semibold mt-1">
                            Enter your Order ID to track real-time delivery progress from SSLCommerz payment verification to courier doorstep.
                        </p>
                    </div>

                    <!-- Search Input Form -->
                    <div class="relative z-10 mb-6">
                        <form onsubmit="handleTrackOrder(event)" class="flex flex-col sm:flex-row items-stretch gap-3">
                            <div class="relative flex-1">
                                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                    <svg class="w-5 h-5 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke-width="2.3" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5.25 8.25h13.5m-13.5 7.5h13.5m-1.5-12l-1.5 16.5m-7.5-16.5l-1.5 16.5" />
                                    </svg>
                                </div>
                                <input 
                                    id="orderIdInput"
                                    type="text" 
                                    placeholder="Enter your Order ID (e.g. SN-2849, SN-1042)..." 
                                    value=""
                                    class="search-input-field w-full pl-12 pr-4 py-3.5 rounded-2xl bg-white/95 hover:bg-white border-2 border-indigo-300/90 focus:border-indigo-600 focus:bg-white text-indigo-950 placeholder:text-indigo-900/50 text-sm font-normal focus:outline-none focus:ring-2 focus:ring-indigo-600/20 transition shadow-inner"
                                    required
                                >
                            </div>
                            
                            <!-- Track Button -->
                            <button 
                                type="submit" 
                                id="trackSubmitBtn"
                                class="group relative inline-flex items-center justify-center gap-2.5 px-8 py-3.5 rounded-2xl bg-indigo-600 hover:bg-indigo-700 text-white font-extrabold text-sm border-2 border-indigo-500 hover:border-indigo-400 shadow-lg shadow-indigo-600/30 hover:shadow-xl hover:shadow-indigo-600/50 hover:-translate-y-0.5 active:scale-95 transition-all duration-200 cursor-pointer shrink-0"
                                style="background-color: #4f46e5; color: #ffffff;"
                            >
                                <div class="w-6 h-6 rounded-lg bg-white/20 flex items-center justify-center group-hover:rotate-45 transition-transform duration-300">
                                    <svg class="w-3.5 h-3.5 text-white" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 12L3.269 3.126A59.768 59.768 0 0121.485 12 59.77 59.77 0 013.27 20.876L5.999 12zm0 0h7.5" />
                                    </svg>
                                </div>
                                <span class="tracking-tight">Track Live Order</span>
                            </button>
                        </form>
                    </div>

                    <!-- Idle Initial Prompt State (Visible before user searches) -->
                    <div id="trackingIdleState" class="relative z-10 pt-6 border-t-2 border-indigo-200/70 text-center py-6">
                        <div class="w-12 h-12 mx-auto rounded-2xl bg-indigo-200/90 text-indigo-700 flex items-center justify-center mb-3 border border-indigo-300 shadow-xs">
                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                            </svg>
                        </div>
                        <h4 class="text-sm sm:text-base font-black text-indigo-950">Enter an Order ID to track real-time status</h4>
                        <p class="text-xs font-semibold text-slate-600 mt-1 max-w-md mx-auto">
                            Track payment confirmation, retail store packing, and real-time courier dispatch for any live in-store order.
                        </p>
                    </div>

                    <!-- Tracking Result Section (Hidden until user searches) -->
                    <div id="trackingResultSection" class="hidden relative z-10 pt-6 border-t-2 border-indigo-200/70 transition-all duration-300">
                        <div class="relative">
                            
                            <!-- Stepper Connecting Line Background -->
                            <div class="absolute top-4 left-[10%] right-[10%] h-[3px] bg-slate-300/80 hidden sm:block rounded-full"></div>
                            <!-- Active Line Fill -->
                            <div id="stepperActiveLine" class="absolute top-4 left-[10%] w-[60%] h-[3px] bg-indigo-600 hidden sm:block rounded-full shadow-sm transition-all duration-500"></div>

                            <div class="grid grid-cols-2 sm:grid-cols-5 gap-4 relative z-10">
                                
                                <!-- Step 1: Order Placed -->
                                <div class="flex flex-col items-center text-center">
                                    <div class="w-8 h-8 rounded-full bg-emerald-600 text-white flex items-center justify-center font-extrabold text-xs mb-2 shadow-sm border-2 border-white" style="background-color: #059669; color: #ffffff;">
                                        ✓
                                    </div>
                                    <span class="text-xs font-bold text-slate-900">Order Placed</span>
                                    <span class="text-[10px] text-emerald-700 font-bold mt-0.5">Recorded</span>
                                </div>

                                <!-- Step 2: SSLCommerz Paid -->
                                <div class="flex flex-col items-center text-center">
                                    <div class="w-8 h-8 rounded-full bg-emerald-600 text-white flex items-center justify-center font-extrabold text-xs mb-2 shadow-sm border-2 border-white" style="background-color: #059669; color: #ffffff;">
                                        ✓
                                    </div>
                                    <span class="text-xs font-bold text-slate-900">Payment Verified</span>
                                    <span class="text-[10px] text-emerald-700 font-bold mt-0.5">SSLCommerz Auto</span>
                                </div>

                                <!-- Step 3: Confirmed & Packed -->
                                <div class="flex flex-col items-center text-center">
                                    <div class="w-8 h-8 rounded-full bg-emerald-600 text-white flex items-center justify-center font-extrabold text-xs mb-2 shadow-sm border-2 border-white" style="background-color: #059669; color: #ffffff;">
                                        ✓
                                    </div>
                                    <span class="text-xs font-bold text-slate-900">Confirmed &amp; Packed</span>
                                    <span class="text-[10px] text-emerald-700 font-bold mt-0.5">In Retail Store</span>
                                </div>

                                <!-- Step 4: Shipped / In Transit (ACTIVE) -->
                                <div id="step4Container" class="flex flex-col items-center text-center">
                                    <div id="step4Badge" class="relative w-8 h-8 rounded-full bg-indigo-600 text-white flex items-center justify-center font-black text-xs mb-2 shadow-md shadow-indigo-600/30 border-2 border-white" style="background-color: #4f46e5; color: #ffffff;">
                                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-indigo-400 opacity-60"></span>
                                        <svg class="w-4 h-4 text-white relative z-10" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 01-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h1.125c.621 0 1.125-.504 1.125-1.125V14.25m-18 0h18" />
                                        </svg>
                                    </div>
                                    <span class="text-xs font-extrabold text-indigo-700">In Transit</span>
                                    <span class="text-[10px] text-indigo-700 font-extrabold mt-0.5 flex items-center gap-1">
                                        <span class="w-1.5 h-1.5 rounded-full bg-indigo-600 animate-pulse"></span>
                                        Out for Delivery
                                    </span>
                                </div>

                                <!-- Step 5: Delivered -->
                                <div id="step5Container" class="flex flex-col items-center text-center col-span-2 sm:col-span-1">
                                    <div id="step5Badge" class="w-8 h-8 rounded-full bg-slate-200 text-slate-700 flex items-center justify-center font-black text-xs mb-2 border-2 border-slate-300">
                                        5
                                    </div>
                                    <span class="text-xs font-bold text-slate-700">Delivered</span>
                                    <span class="text-[10px] text-slate-600 font-semibold mt-0.5">Est. Today, 5:30 PM</span>
                                </div>

                            </div>
                        </div>

                        <!-- Live Details Card -->
                        <div id="trackingResultBox" class="mt-6 p-4 sm:p-5 rounded-2xl bg-white/90 border-2 border-indigo-200/90 shadow-sm flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 text-xs transition duration-300">
                            <div class="space-y-1">
                                <div class="flex items-center gap-2">
                                    <span class="font-black text-slate-900 text-sm" id="resultOrderId">Order #SN-2849</span>
                                    <span class="px-2 py-0.5 rounded-md bg-emerald-100 text-emerald-800 border border-emerald-300 text-[10px] font-bold">
                                        Payment Verified
                                    </span>
                                </div>
                                <p class="text-slate-700 font-medium">
                                    Item: <strong class="text-slate-950 font-bold" id="resultItemName">Studio Pro ANC Headphones</strong> &bull; Total: <strong class="text-indigo-700 font-black" id="resultItemTotal">৳ 3,450</strong>
                                </p>
                                <p class="text-slate-600 text-[11px] font-medium">
                                    Destination: Saidpur, Nilphamari &bull; Courier: <span class="text-slate-900 font-bold">Steadfast Logistics</span>
                                </p>
                            </div>
                            <div class="sm:text-right shrink-0">
                                <span class="text-[10px] uppercase font-bold text-slate-600">Current Status</span>
                                <p class="text-sm font-black text-indigo-700 flex items-center sm:justify-end gap-1.5 mt-0.5">
                                    <span class="w-2 h-2 rounded-full bg-indigo-600 animate-pulse"></span>
                                    Out for Delivery
                                </p>
                                <span class="text-[11px] text-slate-600 font-semibold">Expected Delivery by 6:00 PM</span>
                            </div>
                        </div>

                    </div>

                </div>
            </div>

            <!-- Client Script for Interactive Order Tracking Demo -->
            <script>
                function handleTrackOrder(e) {
                    if (e) e.preventDefault();
                    const input = document.getElementById('orderIdInput');
                    const rawVal = input.value.trim();
                    if (!rawVal) return;

                    const formattedId = rawVal.startsWith('#') ? rawVal : '#' + rawVal;
                    const idleState = document.getElementById('trackingIdleState');
                    const resultSection = document.getElementById('trackingResultSection');
                    const resultId = document.getElementById('resultOrderId');
                    const resultBox = document.getElementById('trackingResultBox');

                    // Reveal result section and hide idle prompt
                    if (idleState) idleState.classList.add('hidden');
                    if (resultSection) resultSection.classList.remove('hidden');

                    resultId.innerText = 'Order ' + formattedId;

                    // Dynamic item assignment based on search query
                    const lower = rawVal.toLowerCase();
                    const itemName = document.getElementById('resultItemName');
                    const itemTotal = document.getElementById('resultItemTotal');

                    if (lower.includes('1042') || lower.includes('apex') || lower.includes('watch')) {
                        if (itemName) itemName.innerText = 'Apex Titanium Smartwatch';
                        if (itemTotal) itemTotal.innerText = '৳ 4,890';
                    } else if (lower.includes('keyboard') || lower.includes('rgb') || lower.includes('990')) {
                        if (itemName) itemName.innerText = 'RGB Tenkeyless Mechanical Keyboard';
                        if (itemTotal) itemTotal.innerText = '৳ 2,990';
                    } else if (lower.includes('backpack') || lower.includes('bag') || lower.includes('1850')) {
                        if (itemName) itemName.innerText = 'Waterproof Tech Backpack (15.6")';
                        if (itemTotal) itemTotal.innerText = '৳ 1,850';
                    } else {
                        if (itemName) itemName.innerText = 'Studio Pro ANC Headphones';
                        if (itemTotal) itemTotal.innerText = '৳ 3,450';
                    }

                    // Highlight feedback ring
                    if (resultBox) {
                        resultBox.classList.add('ring-2', 'ring-indigo-600');
                        setTimeout(() => {
                            resultBox.classList.remove('ring-2', 'ring-indigo-600');
                        }, 1200);
                    }
                }
            </script>

            <!-- Three Primary User Roles (Admin, Customer, Seller) -->
            <div id="roles" class="scroll-mt-24 mb-10 sm:mb-12">
                <div class="text-center max-w-xl mx-auto mb-7 sm:mb-8">
                    <span class="text-xs font-black tracking-wider uppercase text-indigo-600">Role-Based System</span>
                    <h2 class="text-2xl sm:text-3xl font-extrabold font-display text-slate-900 mt-1">Platform Architecture &amp; Roles</h2>
                    <p class="text-xs text-slate-600 font-medium mt-1">Designed for seamless collaboration between Admin, Sellers, and Customers</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 lg:gap-8">
                    
                    <!-- Role 1: Admin / Shop Owner -->
                    <div class="rounded-3xl p-7 sm:p-8 bg-rose-50 border-2 border-rose-200 hover:border-rose-500 shadow-md transition-all duration-300 hover:-translate-y-2 flex flex-col justify-between relative overflow-hidden group">
                        
                        <div>
                            <div class="w-14 h-14 rounded-2xl bg-rose-600 text-white flex items-center justify-center mb-6 shadow-md shadow-rose-600/35 group-hover:scale-110 group-hover:rotate-3 transition-transform duration-300" style="background-color: #e11d48; color: #ffffff;">
                                <svg class="w-7 h-7 text-white" fill="none" viewBox="0 0 24 24" stroke-width="2.3" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z" />
                                </svg>
                            </div>
                            <span class="inline-flex items-center gap-1.5 px-3.5 py-1 rounded-full text-xs font-black uppercase tracking-wider bg-rose-200/90 border border-rose-300 text-rose-950 shadow-xs">
                                <span class="w-1.5 h-1.5 rounded-full bg-rose-600"></span>
                                Admin / Shop Owner
                            </span>
                            <h3 class="text-2xl sm:text-3xl font-black font-display text-rose-950 group-hover:text-rose-700 transition-colors tracking-tight mt-3 mb-2">
                                Admin Dashboard
                            </h3>
                            <p class="text-sm text-slate-700 leading-relaxed font-semibold mb-6">
                                Central control over product catalog CRUD, category organization, daily/monthly sales statistics, low-stock alerts, and user management.
                            </p>
                            <div class="space-y-2.5 mb-8 text-xs font-bold text-slate-800">
                                <div class="flex items-center gap-2.5">
                                    <span class="w-2 h-2 rounded-full bg-rose-600 shrink-0"></span>
                                    <span>Product CRUD &amp; Category management</span>
                                </div>
                                <div class="flex items-center gap-2.5">
                                    <span class="w-2 h-2 rounded-full bg-rose-600 shrink-0"></span>
                                    <span>Daily &amp; monthly sales analytics</span>
                                </div>
                            </div>
                        </div>

                        <div>
                            <a href="{{ auth()->check() && auth()->user()->role === 'admin' ? url('/admin/dashboard') : route('login') }}" class="w-full inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-rose-600 hover:bg-rose-700 text-white font-extrabold text-xs sm:text-sm border-2 border-rose-500 hover:border-rose-400 shadow-md shadow-rose-600/30 hover:shadow-xl hover:shadow-rose-600/40 hover:-translate-y-0.5 active:scale-95 transition-all duration-200 cursor-pointer" style="background-color: #e11d48; color: #ffffff;">
                                <span>{{ auth()->check() && auth()->user()->role === 'admin' ? 'Open Admin Dashboard' : 'Admin Login' }}</span>
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                                </svg>
                            </a>
                        </div>
                    </div>

                    <!-- Role 2: Customer / Shopper -->
                    <div class="rounded-3xl p-7 sm:p-8 bg-indigo-50 border-2 border-indigo-200 hover:border-indigo-500 shadow-md transition-all duration-300 hover:-translate-y-2 flex flex-col justify-between relative overflow-hidden group">

                        <div>
                            <div class="w-14 h-14 rounded-2xl bg-indigo-600 text-white flex items-center justify-center mb-6 shadow-md shadow-indigo-600/35 group-hover:scale-110 group-hover:rotate-3 transition-transform duration-300" style="background-color: #4f46e5; color: #ffffff;">
                                <svg class="w-7 h-7 text-white" fill="none" viewBox="0 0 24 24" stroke-width="2.3" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 10-7.5 0v4.5m11.356-1.993l1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 01-1.12-1.243l1.264-12A1.125 1.125 0 015.513 7.5h12.974c.576 0 1.059.435 1.119 1.007zM8.625 10.5a.375.375 0 11-.75 0 .375.375 0 01.75 0zm7.5 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" />
                                </svg>
                            </div>
                            <span class="inline-flex items-center gap-1.5 px-3.5 py-1 rounded-full text-xs font-black uppercase tracking-wider bg-indigo-200/90 border border-indigo-300 text-indigo-950 shadow-xs">
                                <span class="w-1.5 h-1.5 rounded-full bg-indigo-600"></span>
                                Customer Portal
                            </span>
                            <h3 class="text-2xl sm:text-3xl font-black font-display text-indigo-950 group-hover:text-indigo-700 transition-colors tracking-tight mt-3 mb-2">
                                Customer Shopping
                            </h3>
                            <p class="text-sm text-slate-700 leading-relaxed font-semibold mb-6">
                                Browse physical shop items remotely, check stock status in real-time, purchase via Buy Now or Cart, and write verified customer reviews.
                            </p>
                            <div class="space-y-2.5 mb-8 text-xs font-bold text-slate-800">
                                <div class="flex items-center gap-2.5">
                                    <span class="w-2 h-2 rounded-full bg-indigo-600 shrink-0"></span>
                                    <span>Instant 1-click 'Buy Now' &amp; Cart checkout</span>
                                </div>
                                <div class="flex items-center gap-2.5">
                                    <span class="w-2 h-2 rounded-full bg-indigo-600 shrink-0"></span>
                                    <span>Order history &amp; real-time tracking</span>
                                </div>
                            </div>
                        </div>

                        <div>
                            <a href="{{ route('register') }}" class="w-full inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-indigo-600 hover:bg-indigo-700 text-white font-extrabold text-xs sm:text-sm border-2 border-indigo-500 hover:border-indigo-400 shadow-md shadow-indigo-600/30 hover:shadow-xl hover:shadow-indigo-600/40 hover:-translate-y-0.5 active:scale-95 transition-all duration-200 cursor-pointer" style="background-color: #4f46e5; color: #ffffff;">
                                <span>Register Customer Account</span>
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                                </svg>
                            </a>
                        </div>
                    </div>

                    <!-- Role 3: Seller / Merchant -->
                    <div class="rounded-3xl p-7 sm:p-8 bg-purple-50 border-2 border-purple-200 hover:border-purple-500 shadow-md transition-all duration-300 hover:-translate-y-2 flex flex-col justify-between relative overflow-hidden group">

                        <div>
                            <div class="w-14 h-14 rounded-2xl bg-purple-600 text-white flex items-center justify-center mb-6 shadow-md shadow-purple-600/35 group-hover:scale-110 group-hover:rotate-3 transition-transform duration-300" style="background-color: #7c3aed; color: #ffffff;">
                                <svg class="w-7 h-7 text-white" fill="none" viewBox="0 0 24 24" stroke-width="2.3" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 21v-7.5a.75.75 0 01.75-.75h3a.75.75 0 01.75.75V21m-4.5 0H2.36m11.14 0H18m0 0h3.64m-1.39 0V9.349m-16.5 11.65V9.35m0 0a3.001 3.001 0 003.75-.615A2.993 2.993 0 009 9.35c.664-.476 1.157-1.18 1.406-1.99a3 3 0 005.188 0c.25.81.742 1.514 1.406 1.99a2.993 2.993 0 003.75.615zM3.75 6.75h16.5" />
                                </svg>
                            </div>
                            <span class="inline-flex items-center gap-1.5 px-3.5 py-1 rounded-full text-xs font-black uppercase tracking-wider bg-purple-200/90 border border-purple-300 text-purple-950 shadow-xs">
                                <span class="w-1.5 h-1.5 rounded-full bg-purple-600"></span>
                                Seller / Merchant
                            </span>
                            <h3 class="text-2xl sm:text-3xl font-black font-display text-purple-950 group-hover:text-purple-700 transition-colors tracking-tight mt-3 mb-2">
                                Seller Dashboard
                            </h3>
                            <p class="text-sm text-slate-700 leading-relaxed font-semibold mb-6">
                                Dedicated merchant hub to manage retail products, update stock quantities in real-time, process incoming store orders, and view sales revenue.
                            </p>
                            <div class="space-y-2.5 mb-8 text-xs font-bold text-slate-800">
                                <div class="flex items-center gap-2.5">
                                    <span class="w-2 h-2 rounded-full bg-purple-600 shrink-0"></span>
                                    <span>Product listing &amp; live inventory stock control</span>
                                </div>
                                <div class="flex items-center gap-2.5">
                                    <span class="w-2 h-2 rounded-full bg-purple-600 shrink-0"></span>
                                    <span>Order fulfillment &amp; sales revenue tracking</span>
                                </div>
                            </div>
                        </div>

                        <div>
                            <a href="{{ auth()->check() && (auth()->user()->role === 'seller' || auth()->user()->role === 'admin') ? url('/seller/dashboard') : route('login') }}" class="w-full inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-purple-600 hover:bg-purple-700 text-white font-extrabold text-xs sm:text-sm border-2 border-purple-500 hover:border-purple-400 shadow-md shadow-purple-600/30 hover:shadow-xl hover:shadow-purple-600/40 hover:-translate-y-0.5 active:scale-95 transition-all duration-200 cursor-pointer" style="background-color: #7c3aed; color: #ffffff;">
                                <span>{{ auth()->check() && auth()->user()->role === 'seller' ? 'Open Seller Dashboard' : 'Seller Access' }}</span>
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                                </svg>
                            </a>
                        </div>
                    </div>

                </div>
            </div>

            <!-- Featured In-Store Products Section (Proposal Section 4.3 & 4.7) -->
            <div id="products" class="scroll-mt-24 pt-2 mb-10 sm:mb-12">
                
                <div class="flex flex-col md:flex-row items-start md:items-end justify-between mb-6 gap-4">
                    <div>
                        <div class="inline-flex items-center gap-2 text-xs font-black text-indigo-700 uppercase tracking-wider mb-1">
                            <span class="w-2 h-2 rounded-full bg-indigo-600"></span>
                            In-Store Catalog
                        </div>
                        <h2 class="text-3xl sm:text-4xl font-extrabold font-display text-slate-900">Browse In-Store Retail Products</h2>
                        <p class="text-sm text-slate-600 font-medium mt-1">Available in our physical retail store &bull; Order online with 1-Click Buy Now</p>
                    </div>

                    <!-- Category Filter Tabs (Section 4.2): Non-White, 2px Borders & Flip Hover -->
                    <div class="flex flex-wrap items-center gap-2">
                        <button class="px-5 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-black border-2 border-indigo-500 shadow-md shadow-indigo-600/30 hover:scale-105 transition-all duration-200 cursor-pointer" style="background-color: #4f46e5; color: #ffffff;">All Items</button>
                        <button class="px-5 py-2.5 rounded-xl bg-indigo-100/90 hover:bg-indigo-600 text-indigo-950 hover:text-white text-xs font-extrabold border-2 border-indigo-300/90 hover:border-indigo-600 shadow-xs hover:shadow-md hover:shadow-indigo-600/25 transition-all duration-200 hover:-translate-y-0.5 cursor-pointer">Smart Electronics</button>
                        <button class="px-5 py-2.5 rounded-xl bg-indigo-100/90 hover:bg-indigo-600 text-indigo-950 hover:text-white text-xs font-extrabold border-2 border-indigo-300/90 hover:border-indigo-600 shadow-xs hover:shadow-md hover:shadow-indigo-600/25 transition-all duration-200 hover:-translate-y-0.5 cursor-pointer">Audio &amp; Sound</button>
                        <button class="px-5 py-2.5 rounded-xl bg-indigo-100/90 hover:bg-indigo-600 text-indigo-950 hover:text-white text-xs font-extrabold border-2 border-indigo-300/90 hover:border-indigo-600 shadow-xs hover:shadow-md hover:shadow-indigo-600/25 transition-all duration-200 hover:-translate-y-0.5 cursor-pointer">Accessories</button>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    @php
                        $displayProducts = (isset($featuredProducts) && $featuredProducts->isNotEmpty()) 
                            ? $featuredProducts 
                            : ((isset($latestProducts) && $latestProducts->isNotEmpty()) ? $latestProducts : \App\Models\Product::with('seller')->active()->take(8)->get());
                    @endphp

                    @forelse($displayProducts as $prod)
                        <div class="rounded-3xl p-5 bg-white border-2 border-slate-200 hover:border-indigo-600 shadow-sm hover:shadow-xl transition-all duration-300 hover:-translate-y-2 flex flex-col justify-between relative overflow-hidden group">
                            <div>
                                <div class="relative w-full aspect-square rounded-2xl overflow-hidden bg-slate-100 mb-4 border border-slate-200">
                                    <img 
                                        src="{{ $prod->image_url ?: 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=600' }}" 
                                        alt="{{ $prod->name }}" 
                                        class="w-full h-full object-cover group-hover:scale-105 transition duration-500"
                                        loading="lazy"
                                    >
                                    @if($prod->hasDiscount())
                                        <span class="absolute top-2.5 left-2.5 px-2.5 py-1 rounded-lg bg-rose-600 text-white text-[10px] font-black tracking-wide shadow-sm">
                                            SAVE {{ $prod->discount_percent }}%
                                        </span>
                                    @endif

                                    <!-- Stock indicator -->
                                    <span class="absolute bottom-2.5 right-2.5 px-2.5 py-1 rounded-lg {{ $prod->isAvailable() ? 'bg-emerald-100 text-emerald-950 border-emerald-300' : 'bg-slate-900 text-rose-300 border-slate-700' }} text-[10px] font-black flex items-center gap-1 shadow-sm border">
                                        <span class="w-1.5 h-1.5 rounded-full {{ $prod->isAvailable() ? 'bg-emerald-600 animate-pulse' : 'bg-rose-500' }}"></span>
                                        {{ $prod->isAvailable() ? 'In Stock (' . $prod->stock . ')' : 'Out of Stock' }}
                                    </span>
                                </div>

                                <div class="flex items-center justify-between text-xs mb-1.5">
                                    <span class="text-indigo-700 font-extrabold uppercase text-[10px]">{{ $prod->category }}</span>
                                    <span class="text-amber-600 font-extrabold flex items-center gap-1 text-[11px]">
                                        ★ {{ number_format($prod->rating_avg, 1) }} ({{ $prod->reviews_count }})
                                    </span>
                                </div>

                                <h3 class="font-extrabold text-slate-900 text-base leading-snug line-clamp-1 group-hover:text-indigo-600 transition">
                                    <a href="{{ route('products.show', $prod) }}">
                                        {{ $prod->name }}
                                    </a>
                                </h3>
                                <p class="text-xs text-slate-500 font-medium line-clamp-2 mt-1">
                                    {{ $prod->short_description ?? 'Available for immediate dispatch from verified seller store.' }}
                                </p>
                            </div>

                            <!-- Price & Dynamic Customer Action Buttons (Section 4.8 & 4.9) -->
                            <div class="pt-4 mt-4 border-t border-slate-100">
                                <div class="flex items-baseline justify-between mb-3">
                                    <div>
                                        <span class="text-xl font-extrabold text-slate-900 font-display">৳ {{ number_format($prod->price, 2) }}</span>
                                        @if($prod->hasDiscount())
                                            <span class="text-xs text-slate-400 font-semibold line-through ml-1.5">৳ {{ number_format($prod->original_price, 2) }}</span>
                                        @endif
                                    </div>
                                    <span class="text-[10px] text-slate-400 font-semibold">By {{ $prod->seller->store_name ?? 'ShopNext' }}</span>
                                </div>
                                
                                <div class="grid grid-cols-2 gap-2">
                                    <!-- Buy Now Form (Section 4.9) -->
                                    <form action="{{ route('cart.buy-now') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="product_id" value="{{ $prod->id }}">
                                        <input type="hidden" name="quantity" value="1">
                                        <button type="submit" @if(!$prod->isAvailable()) disabled @endif class="w-full py-2.5 px-3 rounded-xl bg-emerald-600 hover:bg-emerald-700 disabled:bg-slate-200 text-white font-black text-xs text-center shadow-sm transition flex items-center justify-center gap-1">
                                            <span>⚡ Buy Now</span>
                                        </button>
                                    </form>

                                    <!-- Add to Cart Form (Section 4.8) -->
                                    <form action="{{ route('cart.add') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="product_id" value="{{ $prod->id }}">
                                        <input type="hidden" name="quantity" value="1">
                                        <button type="submit" @if(!$prod->isAvailable()) disabled @endif class="w-full py-2.5 px-3 rounded-xl bg-indigo-50 hover:bg-indigo-600 text-indigo-900 hover:text-white disabled:bg-slate-200 font-bold text-xs text-center border border-indigo-200 hover:border-indigo-600 transition flex items-center justify-center gap-1">
                                            <span>Cart</span>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-span-4 p-8 text-center text-slate-400">
                            No products currently listed.
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- Supported Payment Methods Section (Proposal Section 4.9 & 4.10) -->
            <div id="payments" class="scroll-mt-24 mb-10 pt-2">
                <div class="text-center max-w-2xl mx-auto mb-14">
                    <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-indigo-100 border-2 border-indigo-300 text-indigo-950 text-xs font-black tracking-wider uppercase mb-3.5 shadow-xs">
                        <span class="w-2.5 h-2.5 rounded-full bg-indigo-600 animate-pulse"></span>
                        <span>Official Payment System</span>
                    </div>
                    <h2 class="text-3xl sm:text-4xl lg:text-5xl font-black font-display text-slate-900 tracking-tight leading-tight">
                        Convenient Local Payment Options
                    </h2>
                    <p class="text-sm sm:text-base text-slate-600 font-semibold mt-3 max-w-xl mx-auto leading-relaxed">
                        Multiple fast, reliable, and 100% secure payment channels designed specifically for Bangladeshi retail customers.
                    </p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    
                    <!-- 1. SSLCommerz Payment Gateway -->
                    <div class="rounded-3xl p-6 bg-indigo-50 border-2 border-indigo-200 hover:border-indigo-600 shadow-xl shadow-indigo-950/5 hover:shadow-2xl hover:shadow-indigo-500/25 transition-all duration-300 hover:-translate-y-2 flex flex-col justify-between relative overflow-hidden group">

                        <div>
                            <!-- Header Row with High-Contrast Icon & Brand Pills -->
                            <div class="flex items-center justify-between mb-5">
                                <div class="w-14 h-14 rounded-2xl flex items-center justify-center border-2 border-indigo-400 shadow-lg shadow-indigo-600/35 group-hover:scale-110 transition-transform shrink-0" style="background-color: #4338ca; color: #ffffff;">
                                    <svg class="w-7 h-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" style="color: #ffffff; stroke: #ffffff;">
                                        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z" fill="rgba(255, 255, 255, 0.25)" />
                                        <path d="m9 12 2 2 4-4" stroke-width="2.8" />
                                    </svg>
                                </div>
                                <div class="flex items-center gap-1.5">
                                    <span class="px-2.5 py-1 rounded-lg border text-[10px] font-black tracking-wider shadow-2xs" style="background-color: #e0e7ff; color: #312e81; border-color: #a5b4fc;">
                                        GATEWAY
                                    </span>
                                </div>
                            </div>

                            <h3 class="text-xl font-black text-slate-900 mb-1 group-hover:text-indigo-600 transition">
                                SSLCommerz Gateway
                            </h3>
                            <span class="inline-block text-[11px] font-extrabold uppercase tracking-wider text-indigo-700 mb-2.5">
                                Automated IPN Callback
                            </span>
                            <p class="text-xs text-slate-600 font-medium leading-relaxed mb-4">
                                Bangladesh's pioneer licensed payment gateway. Direct instant automated IPN order confirmation with zero manual delay.
                            </p>

                            <!-- Key Benefit Bullets -->
                            <div class="space-y-2 pt-2 border-t border-indigo-200/60 mb-4 text-xs font-bold text-slate-700">
                                <div class="flex items-center gap-2">
                                    <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                                    </svg>
                                    <span>30+ Connected BD Bank Portals</span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                                    </svg>
                                    <span>Instant Automated Verification</span>
                                </div>
                            </div>
                        </div>

                        <!-- Card Footer -->
                        <div class="pt-4 mt-2 border-t-2 border-indigo-200/80 flex items-center justify-between text-[11px] font-black text-indigo-950">
                            <span class="flex items-center gap-1.5">
                                <span class="w-2 h-2 rounded-full bg-emerald-600 animate-pulse"></span>
                                Instant Verified
                            </span>
                            <span class="px-2 py-0.5 rounded-md bg-indigo-200/80 text-indigo-900 border border-indigo-300 text-[10px]">PCI-DSS</span>
                        </div>
                    </div>

                    <!-- 2. bKash & Nagad (Via SSLCommerz) -->
                    <div class="rounded-3xl p-6 bg-pink-50 border-2 border-pink-200 hover:border-pink-600 shadow-xl shadow-pink-950/5 hover:shadow-2xl hover:shadow-pink-500/25 transition-all duration-300 hover:-translate-y-2 flex flex-col justify-between relative overflow-hidden group">

                        <div>
                            <!-- Header Row with High-Contrast Icon & Brand Pills -->
                            <div class="flex items-center justify-between mb-5">
                                <div class="w-14 h-14 rounded-2xl flex items-center justify-center border-2 border-pink-400 shadow-lg shadow-pink-600/35 group-hover:scale-110 transition-transform shrink-0" style="background-color: #e11d48; color: #ffffff;">
                                    <svg class="w-7 h-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" style="color: #ffffff; stroke: #ffffff;">
                                        <rect x="5" y="2" width="14" height="20" rx="3" fill="rgba(255, 255, 255, 0.25)" />
                                        <circle cx="12" cy="18" r="1.3" fill="#ffffff" stroke="none" />
                                        <path d="M9 7h6M9 10.5h4" stroke-width="2.5" />
                                    </svg>
                                </div>
                                <div class="flex items-center gap-1">
                                    <span class="px-2 py-0.5 rounded-md text-[10px] font-black tracking-wide border shadow-2xs" style="background-color: #fdf2f8; color: #be185d; border-color: #fbcfe8;">
                                        bKash
                                    </span>
                                    <span class="px-2 py-0.5 rounded-md text-[10px] font-black tracking-wide border shadow-2xs" style="background-color: #fff7ed; color: #c2410c; border-color: #fed7aa;">
                                        Nagad
                                    </span>
                                </div>
                            </div>

                            <h3 class="text-xl font-black text-slate-900 mb-1 group-hover:text-pink-600 transition">
                                bKash &amp; Nagad
                            </h3>
                            <span class="inline-block text-[11px] font-extrabold uppercase tracking-wider text-pink-700 mb-2.5">
                                Seamless OTP/PIN Checkout
                            </span>
                            <p class="text-xs text-slate-600 font-medium leading-relaxed mb-4">
                                Fast mobile wallet checkout. Automated pop-up with your official OTP and PIN; no manual TrxID entry required.
                            </p>

                            <!-- Key Benefit Bullets -->
                            <div class="space-y-2 pt-2 border-t border-pink-200/60 mb-4 text-xs font-bold text-slate-700">
                                <div class="flex items-center gap-2">
                                    <svg class="w-4 h-4 text-pink-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                                    </svg>
                                    <span>Direct Mobile Wallet Flow</span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <svg class="w-4 h-4 text-pink-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                                    </svg>
                                    <span>0% Extra Payment Fee</span>
                                </div>
                            </div>
                        </div>

                        <!-- Card Footer -->
                        <div class="pt-4 mt-2 border-t-2 border-pink-200/80 flex items-center justify-between text-[11px] font-black text-pink-950">
                            <span class="flex items-center gap-1.5">
                                <span class="w-2 h-2 rounded-full bg-pink-600 animate-pulse"></span>
                                OTP / PIN Flow
                            </span>
                            <span class="px-2 py-0.5 rounded-md bg-pink-200/80 text-pink-900 border border-pink-300 text-[10px]">MFS Instant</span>
                        </div>
                    </div>

                    <!-- 3. Visa, Mastercard & Internet Banking -->
                    <div class="rounded-3xl p-6 bg-sky-50 border-2 border-sky-200 hover:border-sky-600 shadow-xl shadow-sky-950/5 hover:shadow-2xl hover:shadow-sky-500/25 transition-all duration-300 hover:-translate-y-2 flex flex-col justify-between relative overflow-hidden group">

                        <div>
                            <!-- Header Row with High-Contrast Icon & Brand Pills -->
                            <div class="flex items-center justify-between mb-5">
                                <div class="w-14 h-14 rounded-2xl flex items-center justify-center border-2 border-sky-400 shadow-lg shadow-sky-600/35 group-hover:scale-110 transition-transform shrink-0" style="background-color: #0284c7; color: #ffffff;">
                                    <svg class="w-7 h-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" style="color: #ffffff; stroke: #ffffff;">
                                        <rect x="2" y="5" width="20" height="14" rx="3" fill="rgba(255, 255, 255, 0.25)" />
                                        <line x1="2" y1="10" x2="22" y2="10" stroke-width="2.8" />
                                        <rect x="5" y="14" width="4" height="2.5" rx="0.5" fill="#ffffff" stroke="none" />
                                        <circle cx="15" cy="15.25" r="1.5" fill="#ffffff" stroke="none" />
                                        <circle cx="17.5" cy="15.25" r="1.5" fill="rgba(255, 255, 255, 0.7)" stroke="none" />
                                    </svg>
                                </div>
                                <div class="flex items-center gap-1">
                                    <span class="px-2 py-0.5 rounded-md text-[10px] font-black tracking-wide border shadow-2xs" style="background-color: #eff6ff; color: #1d4ed8; border-color: #bfdbfe;">
                                        VISA
                                    </span>
                                    <span class="px-2 py-0.5 rounded-md text-[10px] font-black tracking-wide border shadow-2xs" style="background-color: #fff1f2; color: #be123c; border-color: #fecdd3;">
                                        MC
                                    </span>
                                </div>
                            </div>

                            <h3 class="text-xl font-black text-slate-900 mb-1 group-hover:text-sky-600 transition">
                                Cards &amp; NetBanking
                            </h3>
                            <span class="inline-block text-[11px] font-extrabold uppercase tracking-wider text-sky-700 mb-2.5">
                                Debit, Credit &amp; Banking
                            </span>
                            <p class="text-xs text-slate-600 font-medium leading-relaxed mb-4">
                                Supports all Bangladeshi local and international bank cards, with 3D-Secure two-factor SMS OTP authentication.
                            </p>

                            <!-- Key Benefit Bullets -->
                            <div class="space-y-2 pt-2 border-t border-sky-200/60 mb-4 text-xs font-bold text-slate-700">
                                <div class="flex items-center gap-2">
                                    <svg class="w-4 h-4 text-sky-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                                    </svg>
                                    <span>Visa, Mastercard &amp; AMEX</span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <svg class="w-4 h-4 text-sky-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                                    </svg>
                                    <span>Bank-Grade 3D-Secure 2.0</span>
                                </div>
                            </div>
                        </div>

                        <!-- Card Footer -->
                        <div class="pt-4 mt-2 border-t-2 border-sky-200/80 flex items-center justify-between text-[11px] font-black text-sky-950">
                            <span class="flex items-center gap-1.5">
                                <span class="w-2 h-2 rounded-full bg-sky-600 animate-pulse"></span>
                                3D-Secure 2.0
                            </span>
                            <span class="px-2 py-0.5 rounded-md bg-sky-200/80 text-sky-900 border border-sky-300 text-[10px]">All BD Banks</span>
                        </div>
                    </div>

                    <!-- 4. Cash on Delivery (COD) -->
                    <div class="rounded-3xl p-6 bg-emerald-50 border-2 border-emerald-200 hover:border-emerald-600 shadow-xl shadow-emerald-950/5 hover:shadow-2xl hover:shadow-emerald-500/25 transition-all duration-300 hover:-translate-y-2 flex flex-col justify-between relative overflow-hidden group">

                        <div>
                            <!-- Header Row with High-Contrast Icon & Brand Pills -->
                            <div class="flex items-center justify-between mb-5">
                                <div class="w-14 h-14 rounded-2xl flex items-center justify-center border-2 border-emerald-400 shadow-lg shadow-emerald-600/35 group-hover:scale-110 transition-transform shrink-0" style="background-color: #059669; color: #ffffff;">
                                    <svg class="w-7 h-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" style="color: #ffffff; stroke: #ffffff;">
                                        <rect x="2" y="6" width="20" height="12" rx="2.5" fill="rgba(255, 255, 255, 0.25)" />
                                        <circle cx="12" cy="12" r="3" fill="rgba(255, 255, 255, 0.4)" stroke-width="2.2" />
                                        <line x1="6" y1="9.5" x2="6" y2="14.5" stroke-width="2.5" />
                                        <line x1="18" y1="9.5" x2="18" y2="14.5" stroke-width="2.5" />
                                    </svg>
                                </div>
                                <div class="flex items-center gap-1.5">
                                    <span class="px-2.5 py-1 rounded-lg border text-[10px] font-black tracking-wider shadow-2xs" style="background-color: #d1fae5; color: #065f46; border-color: #a7f3d0;">
                                        DOORSTEP PAY
                                    </span>
                                </div>
                            </div>

                            <h3 class="text-xl font-black text-slate-900 mb-1 group-hover:text-emerald-600 transition">
                                Cash on Delivery
                            </h3>
                            <span class="inline-block text-[11px] font-extrabold uppercase tracking-wider text-emerald-700 mb-2.5">
                                Pay Upon Delivery
                            </span>
                            <p class="text-xs text-slate-600 font-medium leading-relaxed mb-4">
                                Inspect your parcel first upon rider arrival, verify your products, and pay in cash directly. Zero advance risk.
                            </p>

                            <!-- Key Benefit Bullets -->
                            <div class="space-y-2 pt-2 border-t border-emerald-200/60 mb-4 text-xs font-bold text-slate-700">
                                <div class="flex items-center gap-2">
                                    <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                                    </svg>
                                    <span>0% Advance Payment Required</span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                                    </svg>
                                    <span>Available in all 64 Districts</span>
                                </div>
                            </div>
                        </div>

                        <!-- Card Footer -->
                        <div class="pt-4 mt-2 border-t-2 border-emerald-200/80 flex items-center justify-between text-[11px] font-black text-emerald-950">
                            <span class="flex items-center gap-1.5">
                                <span class="w-2 h-2 rounded-full bg-emerald-600 animate-pulse"></span>
                                Zero Advance
                            </span>
                            <span class="px-2 py-0.5 rounded-md bg-emerald-200/80 text-emerald-900 border border-emerald-300 text-[10px]">Nationwide</span>
                        </div>
                    </div>

                </div>

                <!-- Bottom Security & Trust Ribbon -->
                <div class="mt-8 rounded-3xl p-5 sm:p-6 bg-indigo-50 border-2 border-indigo-200 shadow-lg shadow-indigo-950/5 flex flex-wrap items-center justify-between gap-5 relative overflow-hidden">

                    <div class="flex items-center gap-4 relative z-10">
                        <div class="w-13 h-13 rounded-2xl flex items-center justify-center border-2 border-emerald-400 shadow-md shadow-emerald-600/30 shrink-0" style="background-color: #059669; color: #ffffff; width: 52px; height: 52px;">
                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke-width="2.4" stroke="currentColor" style="color: #ffffff;">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z" />
                            </svg>
                        </div>
                        <div>
                            <h4 class="text-sm sm:text-base font-black text-slate-900 flex items-center gap-2 flex-wrap">
                                <span>100% Bank-Grade Encrypted &amp; Secured Transactions</span>
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black border tracking-wide" style="background-color: #d1fae5; color: #065f46; border-color: #a7f3d0;">
                                    VERIFIED
                                </span>
                            </h4>
                            <p class="text-xs text-slate-600 font-semibold mt-0.5">
                                All digital payments are processed through SSLCommerz with 256-bit SSL encryption. We never store customer card PIN or CVV.
                            </p>
                        </div>
                    </div>

                    <div class="flex items-center gap-2.5 text-xs font-black relative z-10 flex-wrap">
                        <span class="px-3.5 py-2 rounded-xl border shadow-2xs flex items-center gap-2" style="background-color: #e0e7ff; color: #312e81; border-color: #a5b4fc;">
                            <span class="w-2 h-2 rounded-full bg-indigo-600 animate-pulse"></span>
                            PCI-DSS Compliant
                        </span>
                        <span class="px-3.5 py-2 rounded-xl border shadow-2xs flex items-center gap-2" style="background-color: #d1fae5; color: #065f46; border-color: #a7f3d0;">
                            <span class="w-2 h-2 rounded-full bg-emerald-600"></span>
                            Bangladesh Bank Regulated
                        </span>
                    </div>
                </div>
            </div>

            <!-- Call to Action Banner: Clean High-Contrast Light Theme -->
            <div class="relative rounded-3xl overflow-hidden p-6 sm:p-10 lg:p-12 mb-6 sm:mb-8 bg-indigo-50 border-2 border-indigo-200 shadow-2xl shadow-indigo-950/10">
                
                <div class="relative z-10 max-w-2xl">
                    <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full text-xs font-black tracking-wide bg-indigo-200/90 text-indigo-950 border border-indigo-300 shadow-xs mb-4">
                        <span class="w-2 h-2 rounded-full bg-indigo-600 animate-pulse"></span>
                        <span>Digitalizing Offline Retail &bull; Seamless E-Commerce</span>
                    </div>

                    <h2 class="text-3xl sm:text-5xl font-black font-display text-slate-900 mb-4 leading-tight tracking-tight">
                        Experience hassle-free retail shopping today
                    </h2>

                    <p class="text-sm sm:text-base text-slate-600 font-semibold mb-6 leading-relaxed">
                        Say goodbye to store visit queues and unavailable items. Check live stock, place orders from home, and enjoy fast home delivery.
                    </p>
                    
                    <div class="flex flex-wrap items-center gap-4">
                        <a href="{{ route('register') }}" class="group inline-flex items-center gap-3 px-8 py-4 rounded-2xl bg-emerald-600 hover:bg-emerald-700 text-white font-black text-sm sm:text-base border-2 border-emerald-500 hover:border-emerald-400 shadow-xl shadow-emerald-600/35 hover:shadow-2xl hover:shadow-emerald-600/50 hover:-translate-y-1 hover:scale-105 active:scale-95 transition-all duration-300 cursor-pointer" style="background-color: #059669; color: #ffffff;" title="Create Free Account">
                            <span class="tracking-tight">Create Free Account</span>
                            <div class="w-6 h-6 rounded-lg bg-white/20 flex items-center justify-center group-hover:translate-x-1.5 transition-all duration-300">
                                <svg class="w-3.5 h-3.5 text-white" fill="none" viewBox="0 0 24 24" stroke-width="2.8" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                                </svg>
                            </div>
                        </a>
                        <a href="{{ route('login') }}" class="inline-flex items-center gap-2.5 px-8 py-4 rounded-2xl bg-indigo-100/90 hover:bg-indigo-200 text-indigo-950 font-black text-sm sm:text-base border-2 border-indigo-300/90 hover:border-indigo-400 shadow-md hover:shadow-xl hover:shadow-indigo-600/30 transition-all duration-300 hover:-translate-y-1 hover:scale-105 active:scale-95 cursor-pointer group/signin" style="background-color: #e0e7ff; color: #1e1b4b;" title="Customer Sign In">
                            <svg class="w-4 h-4 text-indigo-600 group-hover/signin:text-indigo-950 transition-colors" fill="none" viewBox="0 0 24 24" stroke-width="2.3" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15M12 9l-3 3m0 0l3 3m-3-3h12.75" />
                            </svg>
                            <span>Customer Sign In</span>
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </main>

    <!-- Footer: Premium High-Contrast Light Theme Footer (BAUST CSE 3200) -->
    <footer class="border-t-2 py-14 sm:py-16 text-xs text-slate-800 relative overflow-hidden" style="background-color: #e8edf3; border-color: #cbd5e1;">

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8 lg:gap-10 mb-12">
                
                <!-- Column 1: Brand & Offline Retail Mission -->
                <div class="md:col-span-1">
                    <a href="{{ url('/') }}" class="flex items-center gap-2.5 mb-4 group inline-flex">
                        <div class="w-10 h-10 rounded-2xl flex items-center justify-center font-black text-white text-base border-2 shadow-md shrink-0" style="background-color: #4338ca; color: #ffffff; border-color: #6366f1;">
                            SN
                        </div>
                        <span class="text-2xl font-black font-display text-slate-900 tracking-tight">
                            Shop<span class="text-indigo-600">Next</span>
                        </span>
                    </a>
                    <p class="text-xs text-slate-700 font-semibold leading-relaxed mb-4">
                        A Web-Based E-Commerce Platform for Digitalizing an Offline Retail Shop. Bridging physical retail store presence with 24/7 online shopping.
                    </p>
                    <div class="flex flex-wrap gap-1.5 mt-3">
                        <span class="px-2.5 py-1 rounded-lg border text-[10px] font-black shadow-2xs" style="background-color: #e0e7ff; color: #1e1b4b; border-color: #818cf8;">Live In-Store Stock</span>
                        <span class="px-2.5 py-1 rounded-lg border text-[10px] font-black shadow-2xs" style="background-color: #e0e7ff; color: #1e1b4b; border-color: #818cf8;">1-Click Buy Now</span>
                    </div>
                </div>

                <!-- Column 2: Customer Services -->
                <div>
                    <div class="flex items-center gap-2 mb-4">
                        <span class="w-1.5 h-4 rounded-full bg-indigo-600"></span>
                        <h4 class="font-black text-slate-900 uppercase tracking-wider text-xs">Customer Services</h4>
                    </div>
                    <ul class="space-y-3">
                        <li>
                            <a href="#products" class="hover:text-indigo-600 text-slate-800 font-extrabold transition flex items-center gap-2 group">
                                <span class="w-2 h-2 rounded-full bg-indigo-600 group-hover:scale-125 transition-transform"></span>
                                <span>Browse In-Store Products</span>
                            </a>
                        </li>
                        <li>
                            <a href="#track-order" class="hover:text-indigo-600 text-slate-800 font-extrabold transition flex items-center justify-between group">
                                <span class="flex items-center gap-2">
                                    <span class="w-2 h-2 rounded-full bg-emerald-600 group-hover:scale-125 transition-transform"></span>
                                    <span>Track Order by ID</span>
                                </span>
                                <span class="text-[10px] font-black px-2.5 py-0.5 rounded-md border shadow-2xs" style="background-color: #059669; color: #ffffff; border-color: #10b981;">LIVE</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('register') }}" class="hover:text-indigo-600 text-slate-800 font-extrabold transition flex items-center gap-2 group">
                                <span class="w-2 h-2 rounded-full bg-indigo-600 group-hover:scale-125 transition-transform"></span>
                                <span>Customer Sign Up (Free)</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('login') }}" class="hover:text-indigo-600 text-slate-800 font-extrabold transition flex items-center gap-2 group">
                                <span class="w-2 h-2 rounded-full bg-indigo-600 group-hover:scale-125 transition-transform"></span>
                                <span>Customer Sign In</span>
                            </a>
                        </li>
                    </ul>
                </div>

                <!-- Column 3: Payment Methods -->
                <div>
                    <div class="flex items-center gap-2 mb-4">
                        <span class="w-1.5 h-4 rounded-full bg-indigo-600"></span>
                        <h4 class="font-black text-slate-900 uppercase tracking-wider text-xs">Payment Channels</h4>
                    </div>
                    <ul class="space-y-3">
                        <li>
                            <a href="#payments" class="hover:text-indigo-600 text-slate-800 font-extrabold transition flex items-center justify-between group">
                                <span class="flex items-center gap-2">
                                    <span class="w-2 h-2 rounded-full bg-indigo-600"></span>
                                    <span>SSLCommerz Gateway</span>
                                </span>
                                <span class="text-[10px] font-black px-2 py-0.5 rounded-md border shadow-2xs" style="background-color: #e0e7ff; color: #1e1b4b; border-color: #6366f1;">IPN Auto</span>
                            </a>
                        </li>
                        <li>
                            <a href="#payments" class="hover:text-pink-600 text-slate-800 font-extrabold transition flex items-center justify-between group">
                                <span class="flex items-center gap-2">
                                    <span class="w-2 h-2 rounded-full bg-pink-600"></span>
                                    <span>bKash &amp; Nagad (MFS)</span>
                                </span>
                                <span class="text-[10px] font-black px-2 py-0.5 rounded-md border shadow-2xs" style="background-color: #ffe4e6; color: #881337; border-color: #f43f5e;">OTP / PIN</span>
                            </a>
                        </li>
                        <li>
                            <a href="#payments" class="hover:text-sky-600 text-slate-800 font-extrabold transition flex items-center justify-between group">
                                <span class="flex items-center gap-2">
                                    <span class="w-2 h-2 rounded-full bg-sky-600"></span>
                                    <span>Visa / Mastercard / AMEX</span>
                                </span>
                                <span class="text-[10px] font-black px-2 py-0.5 rounded-md border shadow-2xs" style="background-color: #e0f2fe; color: #082f49; border-color: #0284c7;">3D-Secure</span>
                            </a>
                        </li>
                        <li>
                            <a href="#payments" class="hover:text-emerald-600 text-slate-800 font-extrabold transition flex items-center justify-between group">
                                <span class="flex items-center gap-2">
                                    <span class="w-2 h-2 rounded-full bg-emerald-600"></span>
                                    <span>Cash on Delivery (COD)</span>
                                </span>
                                <span class="text-[10px] font-black px-2 py-0.5 rounded-md border shadow-2xs" style="background-color: #d1fae5; color: #022c22; border-color: #059669;">0% Advance</span>
                            </a>
                        </li>
                    </ul>
                </div>

                <!-- Column 4: Academic Project Information -->
                <div>
                    <div class="flex items-center gap-2 mb-4">
                        <span class="w-1.5 h-4 rounded-full bg-rose-600"></span>
                        <h4 class="font-black text-slate-900 uppercase tracking-wider text-xs">Project Information</h4>
                    </div>
                    <div class="rounded-2xl p-4 border-2 shadow-sm" style="background-color: #e0e7ff; border-color: #818cf8;">
                        <p class="text-xs text-indigo-950 font-bold mb-1.5">
                            <strong class="text-indigo-950 font-black">Course:</strong> CSE 3200 (Web Engineering)
                        </p>
                        <p class="text-xs text-indigo-950 font-bold mb-1.5">
                            <strong class="text-indigo-950 font-black">Institution:</strong> BAUST, Saidpur
                        </p>
                        <p class="text-xs text-indigo-950 font-bold mb-3">
                            <strong class="text-indigo-950 font-black">Group:</strong> 03 (Section A, Level 3, Term II)
                        </p>
                        <div class="pt-2.5 border-t border-indigo-300">
                            <a href="{{ url('/admin/dashboard') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-white font-black text-xs border-2 shadow-md hover:scale-105 active:scale-95 transition-all" style="background-color: #e11d48; color: #ffffff; border-color: #f43f5e;" title="Admin Access Panel">
                                <span>Admin Access Panel</span>
                                <svg class="w-4 h-4 text-white" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Bottom Sub-Footer Bar -->
            <div class="pt-8 border-t-2 flex flex-col sm:flex-row items-center justify-between gap-4" style="border-color: #cbd5e1;">
                <p class="text-slate-800 font-bold text-xs text-center sm:text-left">
                    &copy; {{ date('Y') }} <span class="text-indigo-950 font-black">ShopNext</span>
                </p>
            </div>
        </div>
    </footer>

    <!-- Global Toast Notification Container -->
    <div id="cartToast" class="fixed bottom-6 right-6 z-50 transform translate-y-28 opacity-0 transition-all duration-300 pointer-events-none flex items-center gap-3 px-5 py-3.5 rounded-2xl shadow-2xl border-2 text-xs font-bold">
        <span id="cartToastMsg"></span>
    </div>

    <!-- Client-Side Cart Management & State Script -->
    <script>
        let cartItems = [];
        const isUserAuthenticated = {{ auth()->check() ? 'true' : 'false' }};

        function showCartToast(msg, type = 'success') {
            const toast = document.getElementById('cartToast');
            const msgEl = document.getElementById('cartToastMsg');
            if (!toast || !msgEl) return;

            msgEl.innerText = msg;
            if (type === 'warning') {
                toast.className = 'fixed bottom-6 right-6 z-50 transform translate-y-0 opacity-100 transition-all duration-300 bg-amber-50 text-amber-950 border-2 border-amber-300 shadow-2xl flex items-center gap-2.5 px-5 py-3.5 rounded-2xl text-xs font-bold pointer-events-auto';
            } else {
                toast.className = 'fixed bottom-6 right-6 z-50 transform translate-y-0 opacity-100 transition-all duration-300 bg-emerald-50 text-emerald-950 border-2 border-emerald-300 shadow-2xl flex items-center gap-2.5 px-5 py-3.5 rounded-2xl text-xs font-bold pointer-events-auto';
            }

            setTimeout(() => {
                toast.classList.remove('translate-y-0', 'opacity-100');
                toast.classList.add('translate-y-28', 'opacity-0');
            }, 3000);
        }

        function updateCartBadge() {
            const badge = document.getElementById('cartBadge');
            if (!badge) return;

            if (!isUserAuthenticated) {
                badge.classList.add('hidden');
                badge.innerText = '0';
                return;
            }

            const count = cartItems.length;
            if (count > 0) {
                badge.innerText = count;
                badge.classList.remove('hidden');
                badge.classList.add('scale-125');
                setTimeout(() => badge.classList.remove('scale-125'), 200);
            } else {
                badge.classList.add('hidden');
                badge.innerText = '0';
            }
        }

        function promptLoginCart(e) {
            if (e) e.preventDefault();
            showCartToast('⚠️ Please Sign In first to access your Cart.', 'warning');
            setTimeout(() => {
                window.location.href = "{{ route('login') }}";
            }, 1200);
        }

        function handleAddToCart(e, productName) {
            if (e) e.preventDefault();
            
            // If user is not logged in:
            if (!isUserAuthenticated) {
                showCartToast('⚠️ Please Sign In first to add products to your cart!', 'warning');
                setTimeout(() => {
                    window.location.href = "{{ route('login') }}";
                }, 1400);
                return;
            }

            // User is logged in:
            cartItems.push(productName);
            try {
                localStorage.setItem('shopnext_cart_items', JSON.stringify(cartItems));
            } catch (err) {}

            updateCartBadge();
            showCartToast('✓ Added "' + productName + '" to cart! Total: ' + cartItems.length + ' item(s)', 'success');
        }

        // Initialize state on page load
        document.addEventListener('DOMContentLoaded', function () {
            if (isUserAuthenticated) {
                try {
                    const saved = localStorage.getItem('shopnext_cart_items');
                    if (saved) {
                        cartItems = JSON.parse(saved);
                    }
                } catch (e) {}
                updateCartBadge();
            } else {
                const badge = document.getElementById('cartBadge');
                if (badge) badge.classList.add('hidden');
            }
        });
    </script>

</body>
</html>