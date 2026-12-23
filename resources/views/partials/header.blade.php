<!-- ShopNext Premium Unified Application Navigation Header -->
<header class="sticky top-0 z-40 bg-white/95 backdrop-blur-md border-b border-slate-200/80 shadow-xs transition-all duration-200 w-full">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between gap-3">
        
        <!-- Left Section: 3-Line Hamburger Drawer Toggle & Brand Logo -->
        <div class="flex items-center gap-2 sm:gap-2.5 shrink-0">
            <!-- 3-Line Icon Button (Always visible on all screens: desktop, tablet, and mobile) -->
            <button type="button" 
                    onclick="toggleShopNextSidebar()" 
                    class="h-9 w-9 sm:h-10 sm:w-10 rounded-xl bg-slate-100 hover:bg-indigo-50 text-slate-700 hover:text-indigo-600 border border-slate-200/80 hover:border-indigo-200 transition-all flex items-center justify-center shrink-0 cursor-pointer shadow-2xs group" 
                    title="Open Navigation Menu"
                    aria-label="Open Navigation Menu">
                <svg width="20" height="20" class="w-5 h-5 text-slate-700 group-hover:text-indigo-600 transition" fill="none" viewBox="0 0 24 24" stroke-width="2.3" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                </svg>
            </button>

            <!-- Brand Logo -->
            <a href="{{ route('home') }}" class="flex items-center gap-2 sm:gap-2.5 shrink-0 group">
                <div class="relative w-9 h-9 sm:w-10 sm:h-10 rounded-2xl flex items-center justify-center bg-gradient-to-tr from-indigo-700 to-indigo-500 border border-indigo-600 shadow-xs group-hover:scale-105 transition-all duration-300 shrink-0">
                    <svg width="20" height="20" class="w-4 h-4 sm:w-5 sm:h-5 text-white" fill="none" viewBox="0 0 24 24" stroke-width="2.3" stroke="currentColor">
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

        <!-- Center Section: Primary Navigation Tabs (Strictly centered, balanced gaps) -->
        <nav class="hidden lg:flex items-center gap-1 sm:gap-1.5 shrink-0">
            <a href="{{ route('home') }}" class="h-9 sm:h-10 px-3 rounded-xl font-bold text-xs flex items-center gap-1.5 transition-all shadow-2xs whitespace-nowrap {{ (request()->routeIs('home') || request()->is('/')) ? 'bg-indigo-50 text-indigo-700 border border-indigo-400 ring-2 ring-indigo-400/25 shadow-xs' : 'bg-slate-100 hover:bg-indigo-50 text-slate-700 hover:text-indigo-600 border border-slate-200/80 hover:border-indigo-200' }}">
                <svg class="w-4 h-4 text-indigo-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12l8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" />
                </svg>
                <span>Home</span>
            </a>

            <a href="{{ route('products.index') }}" class="h-9 sm:h-10 px-3 rounded-xl font-bold text-xs flex items-center gap-1.5 transition-all shadow-2xs whitespace-nowrap {{ request()->routeIs('products.*') ? 'bg-indigo-50 text-indigo-700 border border-indigo-400 ring-2 ring-indigo-400/25 shadow-xs' : 'bg-slate-100 hover:bg-indigo-50 text-slate-700 hover:text-indigo-600 border border-slate-200/80 hover:border-indigo-200' }}">
                <svg class="w-4 h-4 text-indigo-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 7.5l-9-5.25L3 7.5m18 0l-9 5.25m9-5.25v9l-9 5.25M3 7.5l9 5.25M3 7.5v9l9 5.25m0-9v9" />
                </svg>
                <span>Products</span>
            </a>

            <a href="{{ route('categories.index') }}" class="h-9 sm:h-10 px-3 rounded-xl font-bold text-xs flex items-center gap-1.5 transition-all shadow-2xs whitespace-nowrap {{ request()->routeIs('categories.*') ? 'bg-indigo-50 text-indigo-700 border border-indigo-400 ring-2 ring-indigo-400/25 shadow-xs' : 'bg-slate-100 hover:bg-indigo-50 text-slate-700 hover:text-indigo-600 border border-slate-200/80 hover:border-indigo-200' }}">
                <svg class="w-4 h-4 text-indigo-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9.568 3H5.25A2.25 2.25 0 003 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 005.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 009.568 3z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 6h.008v.008H6V6z" />
                </svg>
                <span>Categories</span>
            </a>

            @auth
                <a href="{{ route('orders.track') }}" class="h-9 sm:h-10 px-3 rounded-xl font-bold text-xs flex items-center gap-1.5 transition-all shadow-2xs whitespace-nowrap {{ request()->routeIs('orders.track') ? 'bg-indigo-50 text-indigo-700 border border-indigo-400 ring-2 ring-indigo-400/25 shadow-xs' : 'bg-slate-100 hover:bg-indigo-50 text-slate-700 hover:text-indigo-600 border border-slate-200/80 hover:border-indigo-200' }}">
                    <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z" />
                    </svg>
                    <span>Track Order</span>
                </a>
            @else
                <a href="{{ url('/#track-order') }}" class="h-9 sm:h-10 px-3 rounded-xl font-bold text-xs flex items-center gap-1.5 bg-slate-100 hover:bg-indigo-50 text-slate-700 hover:text-indigo-600 border border-slate-200/80 hover:border-indigo-200 transition-all shadow-2xs whitespace-nowrap">
                    <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z" />
                    </svg>
                    <span>Track Order</span>
                </a>
            @endauth
        </nav>

        <!-- Right Section: Search, Cart & Authentication Actions -->
        <div class="flex items-center gap-2 sm:gap-2.5 shrink-0">
            @php
                $globalCartCount = \App\Services\CartService::getCount(
                    auth()->user(), 
                    request()->hasSession() ? request()->session()->getId() : null
                );
            @endphp

            <!-- Night Mode Toggle Button -->
            <button type="button"
                    id="themeToggleBtn"
                    onclick="toggleShopNextTheme()"
                    class="h-9 w-9 sm:h-10 sm:w-10 rounded-xl bg-slate-100 hover:bg-indigo-50 text-slate-700 hover:text-indigo-600 border border-slate-200/80 hover:border-indigo-200 transition-all flex items-center justify-center shrink-0 shadow-2xs group cursor-pointer"
                    title="Toggle Night Mode"
                    aria-label="Toggle Night Mode">
                <svg id="themeIconMoon" class="w-4 h-4 text-slate-600 group-hover:text-indigo-600 transition" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21.752 15.002A9.718 9.718 0 0118 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 003 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 009.002-5.998z" />
                </svg>
                <svg id="themeIconSun" class="hidden w-4 h-4 text-amber-400 group-hover:text-amber-300 transition" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2.25m6.364.386l-1.591 1.591M21 12h-2.25m-.386 6.364l-1.591-1.591M12 18.75V21m-4.773-4.227l-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0z" />
                </svg>
            </button>

            <!-- Compact Search Button (Never overflows or displaces nav items) -->
            <a href="{{ route('products.index') }}" 
               class="h-9 w-9 sm:h-10 sm:w-10 rounded-xl bg-slate-100 hover:bg-indigo-50 text-slate-700 hover:text-indigo-600 border border-slate-200/80 hover:border-indigo-200 transition-all flex items-center justify-center shrink-0 shadow-2xs group" 
               title="Search Products Catalog">
                <svg width="16" height="16" class="w-4 h-4 text-slate-600 group-hover:text-indigo-600 transition" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                </svg>
            </a>

            <!-- Shopping Cart Button -->
            <a href="{{ route('cart.index') }}" 
               id="quickCartBtn"
               class="relative h-9 w-9 sm:h-10 sm:w-10 rounded-xl bg-slate-100 hover:bg-indigo-50 text-slate-700 hover:text-indigo-600 border border-slate-200/80 hover:border-indigo-200 transition-all flex items-center justify-center shrink-0 shadow-2xs group" 
               title="View Shopping Cart">
                <svg width="20" height="20" class="w-4 h-4 sm:w-5 sm:h-5 text-slate-700 group-hover:text-indigo-600 transition" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 00-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.148a.75.75 0 00-.718-.977H5.25m2.25 8.125l-1.05-5.25m0 0l-.383-1.437M7.5 14.25L5.106 5.25m0 0H3.75M16.5 19.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zm-7.5 0a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0z" />
                </svg>
                @if($globalCartCount > 0)
                    <span class="absolute -top-1.5 -right-1.5 bg-indigo-600 text-white text-[10px] font-black min-w-[20px] h-5 px-1 rounded-full flex items-center justify-center shadow-md border-2 border-white">
                        {{ $globalCartCount }}
                    </span>
                @endif
            </a>

            @auth
                <!-- In-App Notification Bell -->
                @php
                    $unreadNotifCount = auth()->user()->unreadNotifications()->count();
                @endphp
                <div class="relative shrink-0" id="headerNotifWrapper">
                    <button type="button"
                            id="notifBellBtn"
                            onclick="toggleNotifDropdown()"
                            class="relative h-9 w-9 sm:h-10 sm:w-10 rounded-xl bg-slate-100 hover:bg-indigo-50 text-slate-700 hover:text-indigo-600 border border-slate-200/80 hover:border-indigo-200 transition-all flex items-center justify-center shrink-0 shadow-2xs cursor-pointer group"
                            title="Notifications">
                        <svg width="20" height="20" class="w-4 h-4 sm:w-5 sm:h-5 text-slate-700 group-hover:text-indigo-600 transition" fill="none" viewBox="0 0 24 24" stroke-width="2.1" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75v-.7V9A6 6 0 006 9v.75a8.967 8.967 0 01-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 01-5.714 0m5.714 0a3 3 0 11-5.714 0" />
                        </svg>
                        <span id="notifUnreadBadge"
                              class="{{ $unreadNotifCount > 0 ? '' : 'hidden' }} absolute -top-1.5 -right-1.5 bg-rose-600 text-white text-[10px] font-black min-w-[20px] h-5 px-1 rounded-full flex items-center justify-center shadow-md border-2 border-white">
                            {{ $unreadNotifCount > 99 ? '99+' : $unreadNotifCount }}
                        </span>
                    </button>

                    <!-- Notification Dropdown -->
                    <div id="notifDropdown"
                         class="hidden absolute right-0 mt-2 w-80 sm:w-96 rounded-2xl bg-white border border-slate-200 shadow-2xl overflow-hidden z-50">
                        <div class="px-4 py-3 border-b border-slate-200/80 flex items-center justify-between gap-2">
                            <span class="text-xs font-black text-slate-900 uppercase tracking-wider">Notifications</span>
                            <button type="button" onclick="markAllNotifsRead()"
                                    class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-indigo-50 hover:bg-indigo-100 text-indigo-600 border border-indigo-200 text-[11px] font-extrabold transition cursor-pointer">
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                                </svg>
                                <span>Mark all as read</span>
                            </button>
                        </div>
                        <div id="notifListContainer" class="max-h-80 overflow-y-auto">
                            <div class="p-6 text-center text-xs text-slate-400">Loading notifications...</div>
                        </div>
                    </div>
                </div>

                <!-- Role-Based Dashboard Button -->
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}" class="h-9 sm:h-10 px-3 rounded-xl font-bold text-xs flex items-center gap-1.5 whitespace-nowrap shrink-0 transition-all shadow-2xs {{ request()->routeIs('admin.*') ? 'bg-rose-50 text-rose-700 border border-rose-400 ring-2 ring-rose-400/25 shadow-xs' : 'bg-slate-100 hover:bg-rose-50 text-slate-700 hover:text-rose-600 border border-slate-200/80 hover:border-rose-200' }}" title="Admin Panel">
                        <svg class="w-4 h-4 text-rose-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 6a7.5 7.5 0 107.5 7.5h-7.5V6z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 10.5H21A7.5 7.5 0 0013.5 3v7.5z" />
                        </svg>
                        <span>Dashboard</span>
                    </a>
                @elseif(auth()->user()->isSeller())
                    <a href="{{ route('seller.dashboard') }}" class="h-9 sm:h-10 px-3 rounded-xl font-bold text-xs flex items-center gap-1.5 whitespace-nowrap shrink-0 transition-all shadow-2xs {{ request()->routeIs('seller.*') ? 'bg-purple-50 text-purple-700 border border-purple-400 ring-2 ring-purple-400/25 shadow-xs' : 'bg-slate-100 hover:bg-purple-50 text-slate-700 hover:text-purple-600 border border-slate-200/80 hover:border-purple-200' }}" title="Seller Hub">
                        <svg class="w-4 h-4 text-purple-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 21v-7.5a.75.75 0 01.75-.75h3a.75.75 0 01.75.75V21m-4.5 0H2.36m11.14 0H18m0 0h3.64m-1.39 0V9.349m-16.5 11.651V9.35m0 0a3.001 3.001 0 003.75-.614A2.993 2.993 0 009 9.35c.75 0 1.453-.277 2-.741a2.993 2.993 0 002 .741 2.993 2.993 0 002-.741 3.001 3.001 0 003.75.614z" />
                        </svg>
                        <span>Dashboard</span>
                    </a>
                @else
                    <a href="{{ route('customer.dashboard') }}" class="h-9 sm:h-10 px-3 rounded-xl font-bold text-xs flex items-center gap-1.5 whitespace-nowrap shrink-0 transition-all shadow-2xs {{ request()->routeIs('customer.*') ? 'bg-indigo-50 text-indigo-700 border border-indigo-400 ring-2 ring-indigo-400/25 shadow-xs' : 'bg-slate-100 hover:bg-indigo-50 text-slate-700 hover:text-indigo-600 border border-slate-200/80 hover:border-indigo-200' }}" title="My Dashboard">
                        <svg class="w-4 h-4 text-indigo-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                        </svg>
                        <span>Dashboard</span>
                    </a>
                @endif

                <!-- User Profile Avatar Pill (Role-Aware) -->
                @php
                    $navProfileRoute = auth()->user()->isAdmin() 
                        ? route('admin.profile') 
                        : (auth()->user()->isSeller() ? route('seller.profile') : route('customer.profile'));
                @endphp
                <a href="{{ $navProfileRoute }}" class="inline-flex items-center justify-center h-9 w-9 sm:h-10 sm:w-10 rounded-xl bg-slate-100 hover:bg-slate-200/80 border border-slate-200/80 transition-all shrink-0 group shadow-2xs overflow-hidden" title="{{ auth()->user()->name }} (View Profile)">
                    @if(auth()->user()->store_logo_url)
                        <img src="{{ auth()->user()->store_logo_url }}" alt="{{ auth()->user()->name }}" class="w-6 h-6 rounded-lg object-cover bg-white">
                    @else
                        <div class="w-6 h-6 rounded-lg font-black text-[10px] text-white flex items-center justify-center {{ auth()->user()->isAdmin() ? 'bg-rose-600' : (auth()->user()->isSeller() ? 'bg-purple-600' : 'bg-indigo-600') }}">
                            {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                        </div>
                    @endif
                </a>

                <!-- Logout Button -->
                <form action="{{ route('logout') }}" method="POST" class="inline m-0 shrink-0">
                    @csrf
                    <button type="submit" class="h-9 sm:h-10 px-3 rounded-xl bg-slate-100 hover:bg-rose-50 text-slate-700 hover:text-rose-600 border border-slate-200/80 hover:border-rose-200 text-xs font-bold transition-all flex items-center gap-1.5 whitespace-nowrap shrink-0 cursor-pointer shadow-2xs" title="Log Out">
                        <svg class="w-4 h-4 text-slate-500 hover:text-rose-600 transition shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15M12 9l-3 3m0 0l3 3m-3-3h12.75" />
                        </svg>
                        <span>Logout</span>
                    </button>
                </form>
            @else
                <!-- Guest Sign In Button -->
                <a href="{{ route('login') }}" class="h-9 sm:h-10 px-3.5 rounded-xl font-bold text-xs bg-slate-100 hover:bg-indigo-50 text-slate-700 hover:text-indigo-600 border border-slate-200/80 hover:border-indigo-200 transition-all flex items-center gap-1.5 whitespace-nowrap shrink-0 shadow-2xs group" title="Sign In">
                    <svg class="w-4 h-4 text-slate-500 group-hover:text-indigo-600 transition shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15M12 9l-3 3m0 0l3 3m-3-3h12.75" />
                    </svg>
                    <span>Sign In</span>
                </a>

                <!-- Guest Register Button -->
                <a href="{{ route('register') }}" class="h-9 sm:h-10 px-3.5 rounded-xl font-extrabold text-xs bg-indigo-600 hover:bg-indigo-700 text-white shadow-md shadow-indigo-600/25 transition-all flex items-center gap-1.5 whitespace-nowrap shrink-0 group" title="Create Free Account">
                    <svg class="w-4 h-4 text-indigo-200 group-hover:text-white transition shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M18 7.5v3m0 0v3m0-3h3m-3 0h-3m-2.25-4.125a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zM3 19.235v-.11a6.375 6.375 0 0112.75 0v.109A12.318 12.318 0 019.374 21c-2.331 0-4.512-.645-6.374-1.765z" />
                    </svg>
                    <span>Register</span>
                </a>
            @endauth
        </div>
    </div>
</header>

@auth
<script>
    let notifLoaded = false;

    function toggleNotifDropdown() {
        const dd = document.getElementById('notifDropdown');
        if (!dd) return;
        const willOpen = dd.classList.contains('hidden');
        dd.classList.toggle('hidden');
        if (willOpen) {
            fetchNotifications();
        }
    }

    async function fetchNotifications() {
        const container = document.getElementById('notifListContainer');
        if (!container) return;
        try {
            const res = await fetch("{{ route('notifications.index') }}", {
                headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
            });
            const data = await res.json();
            updateNotifBadge(data.unread_count || 0);

            if (!data.notifications || data.notifications.length === 0) {
                container.innerHTML = '<div class="p-6 text-center text-xs text-slate-400 font-medium">No notifications yet.</div>';
                return;
            }

            container.innerHTML = '';
            data.notifications.forEach(function (n, idx) {
                const isUnread = !n.read_at;
                const row = document.createElement('div');
                row.className = 'w-full px-4 py-3.5 hover:bg-slate-50 transition flex items-start justify-between gap-2.5 ' + (isUnread ? 'bg-indigo-50/40' : '');
                if (idx < data.notifications.length - 1) {
                    row.style.borderBottom = '1px solid rgba(148, 163, 184, 0.22)';
                }
                row.setAttribute('data-notif-id', n.id);

                const mainBtn = document.createElement('button');
                mainBtn.type = 'button';
                mainBtn.className = 'flex-1 text-left flex items-start gap-2.5 min-w-0 cursor-pointer';
                mainBtn.onclick = function () { openNotification(n.id, n.data && n.data.url ? n.data.url : '/'); };

                const dot = document.createElement('span');
                dot.className = 'w-2 h-2 rounded-full mt-1.5 shrink-0 ' + (isUnread ? 'bg-indigo-600' : 'bg-slate-300/60');

                const body = document.createElement('div');
                body.className = 'min-w-0 flex-1';

                const msg = document.createElement('div');
                msg.className = 'text-xs font-bold text-slate-800 leading-snug';
                msg.textContent = (n.data && n.data.message) ? n.data.message : 'New notification';

                const time = document.createElement('div');
                time.className = 'text-[10px] text-slate-400 font-medium mt-1';
                time.textContent = n.created_at_human || '';

                body.append(msg, time);
                mainBtn.append(dot, body);

                const delBtn = document.createElement('button');
                delBtn.type = 'button';
                delBtn.title = 'Delete notification';
                delBtn.className = 'w-7 h-7 rounded-lg text-slate-400 hover:text-rose-500 hover:bg-rose-50 flex items-center justify-center shrink-0 transition cursor-pointer';
                delBtn.innerHTML = '<svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>';
                delBtn.onclick = function (e) {
                    e.stopPropagation();
                    deleteNotification(n.id, row);
                };

                row.append(mainBtn, delBtn);
                container.appendChild(row);
            });
            notifLoaded = true;
        } catch (err) {
            container.innerHTML = '<div class="p-6 text-center text-xs text-rose-500">Failed to load notifications.</div>';
        }
    }

    async function openNotification(id, fallbackUrl) {
        try {
            const res = await fetch('/notifications/' + encodeURIComponent(id) + '/read', {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });
            const data = await res.json();
            window.location.href = (data && data.url) ? data.url : fallbackUrl;
        } catch (err) {
            window.location.href = fallbackUrl;
        }
    }

    async function markAllNotifsRead() {
        try {
            await fetch("{{ route('notifications.read-all') }}", {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });
            updateNotifBadge(0);
            fetchNotifications();
        } catch (err) {}
    }

    async function deleteNotification(id, rowEl) {
        try {
            const res = await fetch('/notifications/' + encodeURIComponent(id), {
                method: 'DELETE',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });
            const data = await res.json();
            if (res.ok && data.success) {
                if (rowEl) rowEl.remove();
                updateNotifBadge(data.unread_count || 0);
                const container = document.getElementById('notifListContainer');
                if (container && container.children.length === 0) {
                    container.innerHTML = '<div class="p-6 text-center text-xs text-slate-400 font-medium">No notifications yet.</div>';
                }
            }
        } catch (err) {}
    }

    function updateNotifBadge(count) {
        const badge = document.getElementById('notifUnreadBadge');
        if (!badge) return;
        if (count > 0) {
            badge.textContent = count > 99 ? '99+' : count;
            badge.classList.remove('hidden');
        } else {
            badge.classList.add('hidden');
        }
    }

    document.addEventListener('click', function (e) {
        const wrapper = document.getElementById('headerNotifWrapper');
        const dd = document.getElementById('notifDropdown');
        if (wrapper && dd && !wrapper.contains(e.target)) {
            dd.classList.add('hidden');
        }
    });
</script>
@endauth
