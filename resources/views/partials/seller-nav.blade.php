<!-- ShopNext Unified Seller Navigation Hub -->
<nav class="w-full mb-6 sm:mb-8" aria-label="Seller Merchant Hub Navigation">
    <div class="bg-white rounded-2xl sm:rounded-3xl p-1.5 sm:p-2 border border-slate-200 shadow-sm w-full">
        <!-- Responsive Nav Container: Clean 2-tier on mobile (<md), Seamless Single Row on desktop (>=md) -->
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-1.5 w-full">
            
            <!-- Tier 1 (Daily Operations: Overview, Orders, Products, Add Product) -->
            <div class="grid grid-cols-4 md:flex md:flex-1 md:items-center gap-1 sm:gap-1.5 min-w-0">
                <!-- 1. Store Overview / Dashboard -->
                <a href="{{ route('seller.dashboard') }}" 
                   title="Store Overview & Dashboard"
                   class="h-10 sm:h-11 px-2 sm:px-3 rounded-xl sm:rounded-2xl text-xs flex items-center justify-center gap-1.5 transition-all duration-200 md:flex-1 min-w-0 {{ request()->routeIs('seller.dashboard') ? 'bg-indigo-600 text-white font-extrabold shadow-sm shadow-indigo-600/25 border border-indigo-600' : 'bg-slate-50 hover:bg-indigo-50/70 text-slate-700 hover:text-indigo-700 font-bold border border-slate-200/80 hover:border-indigo-300' }}">
                    <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('seller.dashboard') ? 'text-white' : 'text-slate-500' }}" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25a2.25 2.25 0 0113.5 18v-2.25z" />
                    </svg>
                    <span class="truncate">Overview</span>
                </a>

                <!-- 2. Customer Orders -->
                <a href="{{ route('seller.orders') }}" 
                   title="Customer Orders & Fulfillment"
                   class="h-10 sm:h-11 px-2 sm:px-3 rounded-xl sm:rounded-2xl text-xs flex items-center justify-center gap-1.5 transition-all duration-200 md:flex-1 min-w-0 {{ request()->routeIs('seller.orders*') ? 'bg-indigo-600 text-white font-extrabold shadow-sm shadow-indigo-600/25 border border-indigo-600' : 'bg-slate-50 hover:bg-indigo-50/70 text-slate-700 hover:text-indigo-700 font-bold border border-slate-200/80 hover:border-indigo-300' }}">
                    <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('seller.orders*') ? 'text-white' : 'text-slate-500' }}" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z" />
                    </svg>
                    <span class="truncate">Orders</span>
                </a>

                <!-- 3. My Products & Inventory -->
                <a href="{{ route('products.index', ['scope' => 'my']) }}" 
                   title="Store Products & Inventory Stock"
                   class="h-10 sm:h-11 px-2 sm:px-3 rounded-xl sm:rounded-2xl text-xs flex items-center justify-center gap-1.5 transition-all duration-200 md:flex-1 min-w-0 {{ ((request()->routeIs('products.index') && request('scope') === 'my') || request()->routeIs('products.edit')) ? 'bg-indigo-600 text-white font-extrabold shadow-sm shadow-indigo-600/25 border border-indigo-600' : 'bg-slate-50 hover:bg-indigo-50/70 text-slate-700 hover:text-indigo-700 font-bold border border-slate-200/80 hover:border-indigo-300' }}">
                    <svg class="w-4 h-4 shrink-0 {{ ((request()->routeIs('products.index') && request('scope') === 'my') || request()->routeIs('products.edit')) ? 'text-white' : 'text-slate-500' }}" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 7.5l-9-5.25L3 7.5m18 0l-9 5.25m9-5.25v9l-9 5.25M3 7.5l9 5.25M3 7.5v9l9 5.25m0-9v9" />
                    </svg>
                    <span class="truncate">Products</span>
                </a>

                <!-- 4. Add New Product (Distinct Action) -->
                <a href="{{ route('seller.products.create') }}" 
                   title="Add New Product Listing"
                   class="h-10 sm:h-11 px-2 sm:px-3 rounded-xl sm:rounded-2xl text-xs flex items-center justify-center gap-1 sm:gap-1.5 transition-all duration-200 md:flex-1 min-w-0 {{ request()->routeIs('seller.products.create') ? 'bg-emerald-600 text-white font-extrabold shadow-sm shadow-emerald-600/25 border border-emerald-600' : 'bg-emerald-50 hover:bg-emerald-100 text-emerald-800 hover:text-emerald-900 font-bold border border-emerald-200 hover:border-emerald-300' }}">
                    <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('seller.products.create') ? 'text-white' : 'text-emerald-600' }}" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                    </svg>
                    <span class="truncate">+ Add<span class="hidden lg:inline">&nbsp;Product</span></span>
                </a>
            </div>

            <!-- Tier 2 (Management & Settings: Categories, Commissions, Store Profile) -->
            <div class="grid grid-cols-3 md:flex md:flex-1 md:items-center gap-1 sm:gap-1.5 min-w-0">
                <!-- 5. Categories -->
                <a href="{{ route('categories.index') }}" 
                   title="Department Categories & Icons"
                   class="h-10 sm:h-11 px-2 sm:px-3 rounded-xl sm:rounded-2xl text-xs flex items-center justify-center gap-1.5 transition-all duration-200 md:flex-1 min-w-0 {{ request()->routeIs('categories.*') ? 'bg-indigo-600 text-white font-extrabold shadow-sm shadow-indigo-600/25 border border-indigo-600' : 'bg-slate-50 hover:bg-indigo-50/70 text-slate-700 hover:text-indigo-700 font-bold border border-slate-200/80 hover:border-indigo-300' }}">
                    <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('categories.*') ? 'text-white' : 'text-slate-500' }}" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9.568 3H5.25A2.25 2.25 0 003 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 005.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 009.568 3z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 6h.008v.008H6V6z" />
                    </svg>
                    <span class="truncate">Categories</span>
                </a>

                <!-- 6. Commission Ledger -->
                <a href="{{ route('seller.commissions') }}" 
                   title="Seller Commission Ledger & Earnings"
                   class="h-10 sm:h-11 px-2 sm:px-3 rounded-xl sm:rounded-2xl text-xs flex items-center justify-center gap-1.5 transition-all duration-200 md:flex-1 min-w-0 {{ request()->routeIs('seller.commissions*') ? 'bg-indigo-600 text-white font-extrabold shadow-sm shadow-indigo-600/25 border border-indigo-600' : 'bg-slate-50 hover:bg-indigo-50/70 text-slate-700 hover:text-indigo-700 font-bold border border-slate-200/80 hover:border-indigo-300' }}">
                    <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('seller.commissions*') ? 'text-white' : 'text-slate-500' }}" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m0 0v-.375c0-.621-.504-1.125-1.125-1.125H3.75M20.25 6v9m0 0H2.25m18 0v3.75c0 .621-.504 1.125-1.125 1.125H3.75A1.125 1.125 0 012.625 18.75V15" />
                    </svg>
                    <span class="truncate">Commissions</span>
                </a>

                <!-- 7. Store Profile & Settings -->
                <a href="{{ route('seller.profile') }}" 
                   title="Store Public Profile & Settings"
                   class="h-10 sm:h-11 px-2 sm:px-3 rounded-xl sm:rounded-2xl text-xs flex items-center justify-center gap-1.5 transition-all duration-200 md:flex-1 min-w-0 {{ (request()->routeIs('seller.profile*') || request()->routeIs('seller.store*')) ? 'bg-indigo-600 text-white font-extrabold shadow-sm shadow-indigo-600/25 border border-indigo-600' : 'bg-slate-50 hover:bg-indigo-50/70 text-slate-700 hover:text-indigo-700 font-bold border border-slate-200/80 hover:border-indigo-300' }}">
                    <svg class="w-4 h-4 shrink-0 {{ (request()->routeIs('seller.profile*') || request()->routeIs('seller.store*')) ? 'text-white' : 'text-slate-500' }}" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 21v-7.5a.75.75 0 01.75-.75h3a.75.75 0 01.75.75V21m-4.5 0H2.36m11.14 0H18m0 0h3.64m-1.39 0V9.349m-16.5 11.651V9.35m0 0a3.001 3.001 0 003.75-.614A2.993 2.993 0 009 9.35c.75 0 1.453-.277 2-.741a2.993 2.993 0 002 .741 2.993 2.993 0 002-.741 3.001 3.001 0 003.75.614z" />
                    </svg>
                    <span class="truncate">Store Profile</span>
                </a>
            </div>

        </div>
    </div>
</nav>
