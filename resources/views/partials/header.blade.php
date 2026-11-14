<!-- Unified Application Navigation Header -->
<header class="sticky top-0 z-40 bg-white/95 backdrop-blur-md border-b border-slate-200/80 shadow-xs transition-all duration-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between gap-3 lg:gap-6">
        
        <!-- Left: Sidebar Toggle & Brand Logo -->
        <div class="flex items-center gap-2.5 sm:gap-3.5 shrink-0">
            <button type="button" 
                    onclick="toggleShopNextSidebar()" 
                    class="p-2.5 rounded-xl bg-slate-100 hover:bg-indigo-50 text-slate-700 hover:text-indigo-600 border border-slate-200 transition flex items-center justify-center shrink-0 cursor-pointer shadow-xs group" 
                    title="Open Navigation Menu">
                <svg class="w-5 h-5 text-slate-700 group-hover:text-indigo-600 transition" fill="none" viewBox="0 0 24 24" stroke-width="2.3" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5M3.75 17.25h16.5" />
                </svg>
            </button>

            <a href="{{ route('home') }}" class="flex items-center gap-3 shrink-0 group">
                <div class="relative w-10 h-10 sm:w-11 sm:h-11 rounded-2xl flex items-center justify-center bg-indigo-600 border border-indigo-700 shadow-sm group-hover:scale-105 transition-all duration-300">
                    <svg class="w-5 h-5 sm:w-6 sm:h-6 text-white" fill="none" viewBox="0 0 24 24" stroke-width="2.3" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 10-7.5 0v4.5m11.356-1.993l1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 01-1.12-1.243l1.264-12A1.125 1.125 0 015.513 7.5h12.974c.576 0 1.059.435 1.119 1.007zM8.625 10.5a.375.375 0 11-.75 0 .375.375 0 01.75 0zm7.5 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" />
                    </svg>
                    <span class="absolute -top-1 -right-1 flex h-3 w-3">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-3 w-3 bg-emerald-500 border-2 border-white"></span>
                    </span>
                </div>
                <div class="flex flex-col">
                    <div class="flex items-center text-xl sm:text-2xl font-black font-display tracking-tight leading-none text-slate-900">
                        <span>Shop</span><span class="text-indigo-600 ml-0.5">Next</span>
                    </div>
                    <span class="text-[10px] uppercase font-bold tracking-wider text-slate-500 mt-1 flex items-center gap-1">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                        Multi-Vendor Marketplace
                    </span>
                </div>
            </a>
        </div>

        <!-- Center-Left: Search Bar (Desktop) -->
        <form action="{{ route('products.index') }}" method="GET" class="hidden md:flex items-center flex-1 max-w-xs xl:max-w-sm">
            <div class="relative w-full">
                <input 
                    type="text" 
                    name="search" 
                    value="{{ request('search') }}"
                    placeholder="Search products, brands..." 
                    class="w-full pl-9 pr-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-100/80 border border-slate-200 focus:border-indigo-500 focus:bg-white text-slate-800 placeholder:text-slate-400 text-xs focus:outline-none focus:ring-2 focus:ring-indigo-500/20 transition shadow-inner"
                >
                <svg class="w-4 h-4 text-slate-400 absolute left-3 top-2.5 pointer-events-none" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                </svg>
            </div>
        </form>

        <!-- Center Navigation Links -->
        <nav class="hidden lg:flex items-center gap-1 xl:gap-2">
            <a href="{{ route('home') }}" class="px-3 py-2 rounded-xl text-xs xl:text-sm font-semibold transition whitespace-nowrap {{ request()->routeIs('home') ? 'bg-indigo-50 text-indigo-700 font-bold border border-indigo-200/60' : 'text-slate-700 hover:bg-slate-100 hover:text-indigo-600' }}">
                Home
            </a>
            <a href="{{ route('products.index') }}" class="px-3 py-2 rounded-xl text-xs xl:text-sm font-semibold transition whitespace-nowrap {{ request()->routeIs('products.*') ? 'bg-indigo-50 text-indigo-700 font-bold border border-indigo-200/60' : 'text-slate-700 hover:bg-slate-100 hover:text-indigo-600' }}">
                Products
            </a>
            <a href="{{ route('categories.index') }}" class="px-3 py-2 rounded-xl text-xs xl:text-sm font-semibold transition whitespace-nowrap {{ request()->routeIs('categories.*') ? 'bg-indigo-50 text-indigo-700 font-bold border border-indigo-200/60' : 'text-slate-700 hover:bg-slate-100 hover:text-indigo-600' }}">
                Categories
            </a>
            <a href="{{ url('/#track-order') }}" class="px-3 py-2 rounded-xl text-xs xl:text-sm font-semibold text-slate-700 hover:text-indigo-600 hover:bg-slate-100 transition flex items-center gap-1.5 whitespace-nowrap">
                <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                Track Order
            </a>
            <a href="{{ url('/#roles') }}" class="px-3 py-2 rounded-xl text-xs xl:text-sm font-semibold text-slate-700 hover:text-indigo-600 hover:bg-slate-100 transition whitespace-nowrap">
                How It Works
            </a>
            <a href="{{ url('/#payments') }}" class="px-3 py-2 rounded-xl text-xs xl:text-sm font-semibold text-slate-700 hover:text-indigo-600 hover:bg-slate-100 transition whitespace-nowrap">
                Payments
            </a>
        </nav>

        <!-- Right: Cart & Authentication Actions -->
        <div class="flex items-center gap-2 sm:gap-2.5 shrink-0">
            @php
                $globalCartCount = 0;
                if (auth()->check()) {
                    $globalCartCount = \App\Models\CartItem::where('user_id', auth()->id())->sum('quantity');
                } elseif (request()->hasSession()) {
                    $globalCartCount = \App\Models\CartItem::where('session_id', request()->session()->getId())->sum('quantity');
                }
            @endphp

            <!-- Cart Button -->
            <a href="{{ route('cart.index') }}" 
               id="quickCartBtn"
               class="relative h-10 w-10 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 hover:text-indigo-600 transition flex items-center justify-center shrink-0 border border-slate-200/70" 
               title="View Shopping Cart">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 00-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.148a.75.75 0 00-.718-.977H5.25m2.25 8.125l-1.05-5.25m0 0l-.383-1.437M7.5 14.25L5.106 5.25m0 0H3.75M16.5 19.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zm-7.5 0a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0z" />
                </svg>
                @if($globalCartCount > 0)
                    <span class="absolute -top-1 -right-1 bg-indigo-600 text-white text-[10px] font-black min-w-[18px] h-[18px] px-1 rounded-full flex items-center justify-center shadow-xs">
                        {{ $globalCartCount }}
                    </span>
                @endif
            </a>

            @auth
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}" class="h-10 px-3.5 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold shadow-sm transition flex items-center gap-1.5 whitespace-nowrap shrink-0">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 6a7.5 7.5 0 107.5 7.5h-7.5V6z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 10.5H21A7.5 7.5 0 0013.5 3v7.5z" />
                        </svg>
                        <span>Admin Panel</span>
                    </a>
                @elseif(auth()->user()->isSeller())
                    <a href="{{ route('seller.dashboard') }}" class="h-10 px-3.5 rounded-xl bg-purple-600 hover:bg-purple-700 text-white text-xs font-bold shadow-sm transition flex items-center gap-1.5 whitespace-nowrap shrink-0">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 21v-7.5a.75.75 0 01.75-.75h3a.75.75 0 01.75.75V21m-4.5 0H2.36m11.14 0H18m0 0h3.64m-1.39 0V9.349m-16.5 11.651V9.35m0 0a3.001 3.001 0 003.75-.614A2.993 2.993 0 009 9.35c.75 0 1.453-.277 2-.741a2.993 2.993 0 002 .741 2.993 2.993 0 002-.741 3.001 3.001 0 003.75.614z" />
                        </svg>
                        <span>Seller Hub</span>
                    </a>
                @else
                    <a href="{{ route('customer.dashboard') }}" class="h-10 px-3.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold shadow-sm transition flex items-center gap-1.5 whitespace-nowrap shrink-0">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                        </svg>
                        <span>My Dashboard</span>
                    </a>
                @endif

                <!-- User Name Chip -->
                <a href="{{ route('customer.profile') }}" class="hidden sm:inline-flex items-center gap-2 h-10 px-3 rounded-xl bg-slate-100 hover:bg-slate-200/80 border border-slate-200/60 transition shrink-0 group" title="View Profile">
                    <div class="w-6 h-6 rounded-full font-bold text-[10px] text-white flex items-center justify-center shrink-0 {{ auth()->user()->isAdmin() ? 'bg-rose-600' : (auth()->user()->isSeller() ? 'bg-purple-600' : 'bg-indigo-600') }}">
                        {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                    </div>
                    <span class="text-xs font-bold text-slate-800 whitespace-nowrap group-hover:text-indigo-600 transition">{{ auth()->user()->name }}</span>
                </a>

                <!-- Logout Button -->
                <form action="{{ route('logout') }}" method="POST" class="inline m-0">
                    @csrf
                    <button type="submit" class="h-10 px-3 rounded-xl bg-slate-100 hover:bg-rose-50 text-slate-700 hover:text-rose-600 border border-slate-200/70 hover:border-rose-200 text-xs font-bold transition flex items-center gap-1.5 whitespace-nowrap shrink-0 cursor-pointer" title="Log Out">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15M12 9l-3 3m0 0l3 3m-3-3h12.75" />
                        </svg>
                        <span class="hidden xl:inline">Logout</span>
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
    </div>
</header>
