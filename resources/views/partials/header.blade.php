<!-- ShopNext Premium Unified Application Navigation Header -->
<header class="sticky top-0 z-40 bg-white/95 backdrop-blur-md border-b border-slate-200/80 shadow-xs transition-all duration-200 w-full">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between gap-4">
        
        <!-- Left Section: 3-Line Hamburger Drawer Toggle & Brand Logo -->
        <div class="flex items-center gap-2.5 sm:gap-3 shrink-0">
            <!-- 3-Line Icon Button (Always visible on all screens: desktop, tablet, and mobile) -->
            <button type="button" 
                    onclick="toggleShopNextSidebar()" 
                    class="h-10 w-10 rounded-xl bg-slate-100 hover:bg-indigo-50 text-slate-700 hover:text-indigo-600 border border-slate-200/80 hover:border-indigo-200 transition-all flex items-center justify-center shrink-0 cursor-pointer shadow-2xs group" 
                    title="Open Navigation Menu"
                    aria-label="Open Navigation Menu">
                <svg class="w-5 h-5 text-slate-700 group-hover:text-indigo-600 transition" fill="none" viewBox="0 0 24 24" stroke-width="2.3" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                </svg>
            </button>

            <!-- Brand Logo -->
            <a href="{{ route('home') }}" class="flex items-center gap-2 sm:gap-2.5 shrink-0 group">
                <div class="relative w-10 h-10 rounded-2xl flex items-center justify-center bg-gradient-to-tr from-indigo-700 to-indigo-500 border border-indigo-600 shadow-xs group-hover:scale-105 transition-all duration-300 shrink-0">
                    <svg class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke-width="2.3" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 10-7.5 0v4.5m11.356-1.993l1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 01-1.12-1.243l1.264-12A1.125 1.125 0 015.513 7.5h12.974c.576 0 1.059.435 1.119 1.007zM8.625 10.5a.375.375 0 11-.75 0 .375.375 0 01.75 0zm7.5 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" />
                    </svg>
                    <span class="absolute -top-1 -right-1 flex h-2.5 w-2.5">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-emerald-500 border-2 border-white"></span>
                    </span>
                </div>
                <div class="flex flex-col">
                    <div class="flex items-center text-lg sm:text-xl font-black font-display tracking-tight leading-none text-slate-900">
                        <span>Shop</span><span class="text-indigo-600 ml-0.5">Next</span>
                    </div>
                    <span class="text-[9px] sm:text-[10px] uppercase font-bold tracking-wider text-slate-500 mt-0.5 sm:mt-1 flex items-center gap-1">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                        Live Retail Store
                    </span>
                </div>
            </a>
        </div>

        <!-- Center Section: Primary Navigation Tabs (Evenly spaced, clean modern pills) -->
        <nav class="hidden lg:flex items-center gap-1.5 sm:gap-2 shrink-0">
            <a href="{{ route('home') }}" class="h-10 px-3.5 rounded-xl font-bold text-xs flex items-center gap-1.5 transition-all shadow-2xs whitespace-nowrap {{ (request()->routeIs('home') || request()->is('/')) ? 'bg-indigo-50 text-indigo-700 border-2 border-indigo-400 shadow-xs' : 'bg-slate-100 hover:bg-indigo-50 text-slate-700 hover:text-indigo-600 border border-slate-200/80 hover:border-indigo-200' }}">
                <svg class="w-4 h-4 text-indigo-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12l8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" />
                </svg>
                <span>Home</span>
            </a>

            <a href="{{ route('products.index') }}" class="h-10 px-3.5 rounded-xl font-bold text-xs flex items-center gap-1.5 transition-all shadow-2xs whitespace-nowrap {{ request()->routeIs('products.*') ? 'bg-indigo-50 text-indigo-700 border-2 border-indigo-400 shadow-xs' : 'bg-slate-100 hover:bg-indigo-50 text-slate-700 hover:text-indigo-600 border border-slate-200/80 hover:border-indigo-200' }}">
                <svg class="w-4 h-4 text-indigo-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z" />
                </svg>
                <span>Products</span>
            </a>

            <a href="{{ route('categories.index') }}" class="h-10 px-3.5 rounded-xl font-bold text-xs flex items-center gap-1.5 transition-all shadow-2xs whitespace-nowrap {{ request()->routeIs('categories.*') ? 'bg-indigo-50 text-indigo-700 border-2 border-indigo-400 shadow-xs' : 'bg-slate-100 hover:bg-indigo-50 text-slate-700 hover:text-indigo-600 border border-slate-200/80 hover:border-indigo-200' }}">
                <svg class="w-4 h-4 text-indigo-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9.568 3H5.25A2.25 2.25 0 003 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 005.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 009.568 3z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 6h.008v.008H6V6z" />
                </svg>
                <span>Categories</span>
            </a>

            @auth
                <a href="{{ route('orders.track') }}" class="h-10 px-3.5 rounded-xl font-bold text-xs flex items-center gap-1.5 transition-all shadow-2xs whitespace-nowrap {{ request()->routeIs('orders.track') ? 'bg-indigo-50 text-indigo-700 border-2 border-indigo-400 shadow-xs' : 'bg-slate-100 hover:bg-indigo-50 text-slate-700 hover:text-indigo-600 border border-slate-200/80 hover:border-indigo-200' }}">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse shrink-0"></span>
                    <span>Track Order</span>
                </a>
            @else
                <a href="{{ url('/#track-order') }}" class="h-10 px-3.5 rounded-xl font-bold text-xs flex items-center gap-1.5 bg-slate-100 hover:bg-indigo-50 text-slate-700 hover:text-indigo-600 border border-slate-200/80 hover:border-indigo-200 transition-all shadow-2xs whitespace-nowrap">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse shrink-0"></span>
                    <span>Track Order</span>
                </a>
            @endauth
        </nav>

        <!-- Right Section: Search Bar/Icon, Cart & Authentication Actions -->
        <div class="flex items-center gap-2 sm:gap-2.5 shrink-0">
            @php
                $globalCartCount = 0;
                if (auth()->check()) {
                    $globalCartCount = \App\Models\CartItem::where('user_id', auth()->id())->sum('quantity');
                } elseif (request()->hasSession()) {
                    $globalCartCount = \App\Models\CartItem::where('session_id', request()->session()->getId())->sum('quantity');
                }
            @endphp

            <!-- Compact Search Bar (Desktop Input / Compact Button for Tablet) -->
            <form action="{{ route('products.index') }}" method="GET" class="hidden xl:flex items-center">
                <div class="relative w-36 2xl:w-44">
                    <input 
                        type="text" 
                        name="search" 
                        value="{{ request('search') }}"
                        placeholder="Search products..." 
                        class="w-full pl-8 pr-2.5 py-2 rounded-xl bg-slate-100 hover:bg-slate-200/70 border border-slate-200 focus:border-indigo-500 focus:bg-white text-slate-800 placeholder:text-slate-400 text-xs focus:outline-none focus:ring-2 focus:ring-indigo-500/20 transition shadow-inner font-medium"
                    >
                    <svg class="w-3.5 h-3.5 text-slate-400 absolute left-2.5 top-3 pointer-events-none" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                    </svg>
                </div>
            </form>

            <!-- Search Icon Button for screens under xl -->
            <a href="{{ route('products.index') }}" 
               class="xl:hidden h-10 w-10 rounded-xl bg-slate-100 hover:bg-indigo-50 text-slate-700 hover:text-indigo-600 border border-slate-200/80 hover:border-indigo-200 transition-all flex items-center justify-center shrink-0 shadow-2xs group" 
               title="Search Catalog">
                <svg class="w-4 h-4 text-slate-700 group-hover:text-indigo-600 transition" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                </svg>
            </a>

            <!-- Shopping Cart Button -->
            <a href="{{ route('cart.index') }}" 
               id="quickCartBtn"
               class="relative h-10 w-10 rounded-xl bg-slate-100 hover:bg-indigo-50 text-slate-700 hover:text-indigo-600 border border-slate-200/80 hover:border-indigo-200 transition-all flex items-center justify-center shrink-0 shadow-2xs group" 
               title="View Shopping Cart">
                <svg class="w-5 h-5 text-slate-700 group-hover:text-indigo-600 transition" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 00-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.148a.75.75 0 00-.718-.977H5.25m2.25 8.125l-1.05-5.25m0 0l-.383-1.437M7.5 14.25L5.106 5.25m0 0H3.75M16.5 19.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zm-7.5 0a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0z" />
                </svg>
                @if($globalCartCount > 0)
                    <span class="absolute -top-1.5 -right-1.5 bg-indigo-600 text-white text-[10px] font-black min-w-[20px] h-5 px-1 rounded-full flex items-center justify-center shadow-md border-2 border-white">
                        {{ $globalCartCount }}
                    </span>
                @endif
            </a>

            @auth
                <!-- Role-Based Dashboard Button -->
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}" class="h-10 px-3 sm:px-3.5 rounded-xl font-bold text-xs flex items-center gap-1.5 whitespace-nowrap shrink-0 transition-all shadow-2xs {{ request()->routeIs('admin.*') ? 'bg-rose-50 text-rose-700 border-2 border-rose-400 shadow-xs' : 'bg-slate-100 hover:bg-rose-50 text-slate-700 hover:text-rose-600 border border-slate-200/80 hover:border-rose-200' }}" title="Admin Panel">
                        <svg class="w-4 h-4 text-rose-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 6a7.5 7.5 0 107.5 7.5h-7.5V6z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 10.5H21A7.5 7.5 0 0013.5 3v7.5z" />
                        </svg>
                        <span>Admin Panel</span>
                    </a>
                @elseif(auth()->user()->isSeller())
                    <a href="{{ route('seller.dashboard') }}" class="h-10 px-3 sm:px-3.5 rounded-xl font-bold text-xs flex items-center gap-1.5 whitespace-nowrap shrink-0 transition-all shadow-2xs {{ request()->routeIs('seller.*') ? 'bg-purple-50 text-purple-700 border-2 border-purple-400 shadow-xs' : 'bg-slate-100 hover:bg-purple-50 text-slate-700 hover:text-purple-600 border border-slate-200/80 hover:border-purple-200' }}" title="Seller Hub">
                        <svg class="w-4 h-4 text-purple-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 21v-7.5a.75.75 0 01.75-.75h3a.75.75 0 01.75.75V21m-4.5 0H2.36m11.14 0H18m0 0h3.64m-1.39 0V9.349m-16.5 11.651V9.35m0 0a3.001 3.001 0 003.75-.614A2.993 2.993 0 009 9.35c.75 0 1.453-.277 2-.741a2.993 2.993 0 002 .741 2.993 2.993 0 002-.741 3.001 3.001 0 003.75.614z" />
                        </svg>
                        <span>Seller Hub</span>
                    </a>
                @else
                    <a href="{{ route('customer.dashboard') }}" class="h-10 px-3 sm:px-3.5 rounded-xl font-bold text-xs flex items-center gap-1.5 whitespace-nowrap shrink-0 transition-all shadow-2xs {{ request()->routeIs('customer.*') ? 'bg-indigo-50 text-indigo-700 border-2 border-indigo-400 shadow-xs' : 'bg-slate-100 hover:bg-indigo-50 text-slate-700 hover:text-indigo-600 border border-slate-200/80 hover:border-indigo-200' }}" title="My Dashboard">
                        <svg class="w-4 h-4 text-indigo-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                        </svg>
                        <span>My Dashboard</span>
                    </a>
                @endif

                <!-- User Profile Pill -->
                <a href="{{ route('customer.profile') }}" class="inline-flex items-center gap-2 h-10 px-2.5 sm:px-3 rounded-xl bg-slate-100 hover:bg-slate-200/80 border border-slate-200/80 transition-all shrink-0 group shadow-2xs" title="{{ auth()->user()->name }} (View Profile)">
                    <div class="w-6 h-6 rounded-lg font-black text-[10px] text-white flex items-center justify-center shrink-0 {{ auth()->user()->isAdmin() ? 'bg-rose-600' : (auth()->user()->isSeller() ? 'bg-purple-600' : 'bg-indigo-600') }}">
                        {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                    </div>
                    <span class="text-xs font-bold text-slate-800 whitespace-nowrap group-hover:text-indigo-600 transition max-w-[65px] truncate hidden sm:inline" title="{{ auth()->user()->name }}">{{ Str::limit(auth()->user()->name, 8, '..') }}</span>
                </a>

                <!-- Logout Button -->
                <form action="{{ route('logout') }}" method="POST" class="inline m-0 shrink-0">
                    @csrf
                    <button type="submit" class="h-10 px-3 sm:px-3.5 rounded-xl bg-slate-100 hover:bg-rose-50 text-slate-700 hover:text-rose-600 border border-slate-200/80 hover:border-rose-200 text-xs font-bold transition-all flex items-center gap-1.5 whitespace-nowrap shrink-0 cursor-pointer shadow-2xs" title="Log Out">
                        <svg class="w-4 h-4 text-slate-500 hover:text-rose-600 transition shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15M12 9l-3 3m0 0l3 3m-3-3h12.75" />
                        </svg>
                        <span class="hidden sm:inline">Logout</span>
                    </button>
                </form>
            @else
                <!-- Guest Sign In Button -->
                <a href="{{ route('login') }}" class="h-10 px-4 rounded-xl font-bold text-xs bg-slate-100 hover:bg-indigo-50 text-slate-700 hover:text-indigo-600 border border-slate-200/80 hover:border-indigo-200 transition-all flex items-center gap-2 whitespace-nowrap shrink-0 shadow-2xs group" title="Sign In">
                    <svg class="w-4 h-4 text-slate-500 group-hover:text-indigo-600 transition shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15M12 9l-3 3m0 0l3 3m-3-3h12.75" />
                    </svg>
                    <span>Sign In</span>
                </a>

                <!-- Guest Register Button -->
                <a href="{{ route('register') }}" class="h-10 px-4 rounded-xl font-extrabold text-xs bg-indigo-600 hover:bg-indigo-700 text-white shadow-md shadow-indigo-600/25 transition-all flex items-center gap-2 whitespace-nowrap shrink-0 group" title="Create Free Account">
                    <svg class="w-4 h-4 text-indigo-200 group-hover:text-white transition shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M18 7.5v3m0 0v3m0-3h3m-3 0h-3m-2.25-4.125a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zM3 19.235v-.11a6.375 6.375 0 0112.75 0v.109A12.318 12.318 0 019.374 21c-2.331 0-4.512-.645-6.374-1.765z" />
                    </svg>
                    <span>Register</span>
                </a>
            @endauth
        </div>
    </div>
</header>
