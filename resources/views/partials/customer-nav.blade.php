<!-- ShopNext Unified Buyer / Customer Navigation Hub -->
@php
    $navCustomerId = auth()->id();
    $navActiveOrders = $navCustomerId
        ? \App\Models\Order::where('customer_id', $navCustomerId)->whereIn('order_status', ['pending', 'confirmed', 'processing', 'shipped'])->count()
        : 0;
    $navCartCount = \App\Services\CartService::getCount(
        auth()->user(),
        request()->hasSession() ? request()->session()->getId() : null
    );
    $navReviewsCount = $navCustomerId
        ? \App\Models\Review::where('user_id', $navCustomerId)->count()
        : 0;
@endphp

<nav class="w-full mb-6 sm:mb-8" aria-label="Buyer Account Hub Navigation">
    <div class="bg-white rounded-2xl sm:rounded-3xl p-1.5 sm:p-2 border border-slate-200 shadow-sm w-full">
        <!-- Responsive Nav Container: Clean 2-tier on mobile (<md), Seamless Single Row on desktop (>=md) -->
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-1.5 w-full">

            <!-- Tier 1 (Core Shopping & Orders: Overview, Orders, Cart, Shop) -->
            <div class="grid grid-cols-4 md:contents gap-1 sm:gap-1.5 min-w-0">
                <!-- 1. Overview / Dashboard -->
                <a href="{{ route('customer.dashboard') }}"
                   title="Account Overview & Dashboard"
                   class="h-10 sm:h-11 px-2 sm:px-3 rounded-xl sm:rounded-2xl text-xs flex items-center justify-center gap-1.5 transition-all duration-200 md:flex-1 min-w-0 {{ request()->routeIs('customer.dashboard') ? 'bg-indigo-600 text-white font-extrabold shadow-sm shadow-indigo-600/25 border border-indigo-600' : 'bg-slate-50 hover:bg-indigo-50/70 text-slate-700 hover:text-indigo-700 font-bold border border-slate-200/80 hover:border-indigo-300' }}">
                    <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('customer.dashboard') ? 'text-white' : 'text-slate-500' }}" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25a2.25 2.25 0 01-2.25-2.25V18z" />
                    </svg>
                    <span class="truncate">Overview</span>
                </a>

                <!-- 2. My Orders -->
                <a href="{{ route('customer.orders') }}"
                   title="My Orders & Purchase History"
                   class="h-10 sm:h-11 px-2 sm:px-3 rounded-xl sm:rounded-2xl text-xs flex items-center justify-center gap-1.5 transition-all duration-200 md:flex-1 min-w-0 {{ request()->routeIs('customer.orders*') ? 'bg-indigo-600 text-white font-extrabold shadow-sm shadow-indigo-600/25 border border-indigo-600' : 'bg-slate-50 hover:bg-indigo-50/70 text-slate-700 hover:text-indigo-700 font-bold border border-slate-200/80 hover:border-indigo-300' }}">
                    <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('customer.orders*') ? 'text-white' : 'text-slate-500' }}" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z" />
                    </svg>
                    <span class="truncate">Orders</span>
                    @if($navActiveOrders > 0)
                        <span class="px-1.5 py-0.2 rounded-full text-[10px] font-black shrink-0 {{ request()->routeIs('customer.orders*') ? 'bg-white text-indigo-700' : 'bg-amber-500 text-white' }}">{{ $navActiveOrders }}</span>
                    @endif
                </a>

                <!-- 3. Shopping Cart -->
                <a href="{{ route('cart.index') }}"
                   title="Shopping Cart & Checkout"
                   class="h-10 sm:h-11 px-2 sm:px-3 rounded-xl sm:rounded-2xl text-xs flex items-center justify-center gap-1.5 transition-all duration-200 md:flex-1 min-w-0 {{ request()->routeIs('cart.*') ? 'bg-indigo-600 text-white font-extrabold shadow-sm shadow-indigo-600/25 border border-indigo-600' : 'bg-slate-50 hover:bg-indigo-50/70 text-slate-700 hover:text-indigo-700 font-bold border border-slate-200/80 hover:border-indigo-300' }}">
                    <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('cart.*') ? 'text-white' : 'text-slate-500' }}" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 00-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.148a.75.75 0 00-.718-.977H5.25m2.25 8.125l-1.05-5.25m0 0l-.383-1.437M7.5 14.25L5.106 5.25m0 0H3.75M16.5 19.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zm-7.5 0a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0z" />
                    </svg>
                    <span class="truncate">Cart</span>
                    @if($navCartCount > 0)
                        <span class="px-1.5 py-0.2 rounded-full text-[10px] font-black shrink-0 {{ request()->routeIs('cart.*') ? 'bg-white text-indigo-700' : 'bg-indigo-600 text-white' }}">{{ $navCartCount }}</span>
                    @endif
                </a>

                <!-- 4. Shop Products (Distinct Action) -->
                <a href="{{ route('products.index') }}"
                   title="Browse Marketplace Products"
                   class="h-10 sm:h-11 px-2 sm:px-3 rounded-xl sm:rounded-2xl text-xs flex items-center justify-center gap-1 sm:gap-1.5 transition-all duration-200 md:flex-1 min-w-0 {{ request()->routeIs('products.*') ? 'bg-emerald-600 text-white font-extrabold shadow-sm shadow-emerald-600/25 border border-emerald-600' : 'bg-emerald-50 hover:bg-emerald-100 text-emerald-800 hover:text-emerald-900 font-bold border border-emerald-200 hover:border-emerald-300' }}">
                    <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('products.*') ? 'text-white' : 'text-emerald-600' }}" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 10-7.5 0v4.5m11.356-1.993l1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 01-1.12-1.243l1.264-12A1.125 1.125 0 015.513 7.5h12.974c.576 0 1.059.435 1.119 1.007zM8.625 10.5a.375.375 0 11-.75 0 .375.375 0 01.75 0zm7.5 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" />
                    </svg>
                    <span class="truncate">Shop<span class="hidden lg:inline">&nbsp;Now</span></span>
                </a>
            </div>

            <!-- Tier 2 (Tracking, Feedback & Account: Track Order, Reviews, Profile) -->
            <div class="grid grid-cols-3 md:contents gap-1 sm:gap-1.5 min-w-0">
                <!-- 5. Track Order -->
                <a href="{{ route('orders.track') }}"
                   title="Live Order Tracking Radar"
                   class="h-10 sm:h-11 px-2 sm:px-3 rounded-xl sm:rounded-2xl text-xs flex items-center justify-center gap-1.5 transition-all duration-200 md:flex-1 min-w-0 {{ request()->routeIs('orders.track') ? 'bg-indigo-600 text-white font-extrabold shadow-sm shadow-indigo-600/25 border border-indigo-600' : 'bg-slate-50 hover:bg-indigo-50/70 text-slate-700 hover:text-indigo-700 font-bold border border-slate-200/80 hover:border-indigo-300' }}">
                    <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('orders.track') ? 'text-white' : 'text-slate-500' }}" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z" />
                    </svg>
                    <span class="truncate">Track Order</span>
                </a>

                <!-- 6. My Reviews -->
                <a href="{{ route('customer.reviews') }}"
                   title="My Product Reviews & Ratings"
                   class="h-10 sm:h-11 px-2 sm:px-3 rounded-xl sm:rounded-2xl text-xs flex items-center justify-center gap-1.5 transition-all duration-200 md:flex-1 min-w-0 {{ request()->routeIs('customer.reviews*') ? 'bg-indigo-600 text-white font-extrabold shadow-sm shadow-indigo-600/25 border border-indigo-600' : 'bg-slate-50 hover:bg-indigo-50/70 text-slate-700 hover:text-indigo-700 font-bold border border-slate-200/80 hover:border-indigo-300' }}">
                    <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('customer.reviews*') ? 'text-white' : 'text-slate-500' }}" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M11.48 3.499a.562.562 0 011.04 0l2.125 5.111a.563.563 0 00.475.345l5.518.442c.499.04.701.663.321.988l-4.204 3.602a.563.563 0 00-.182.557l1.285 5.385a.562.562 0 01-.84.61l-4.725-2.885a.563.563 0 00-.586 0L6.982 20.54a.562.562 0 01-.84-.61l1.285-5.386a.562.562 0 00-.182-.557l-4.204-3.602a.563.563 0 01.321-.988l5.518-.442a.563.563 0 00.475-.345L11.48 3.5z" />
                    </svg>
                    <span class="truncate">Reviews</span>
                    @if($navReviewsCount > 0)
                        <span class="px-1.5 py-0.2 rounded-full text-[10px] font-black shrink-0 {{ request()->routeIs('customer.reviews*') ? 'bg-white text-indigo-700' : 'bg-slate-200 text-slate-700' }}">{{ $navReviewsCount }}</span>
                    @endif
                </a>

                <!-- 7. Account Profile & Settings -->
                <a href="{{ route('customer.profile') }}"
                   title="Profile, Delivery Address & Password"
                   class="h-10 sm:h-11 px-2 sm:px-3 rounded-xl sm:rounded-2xl text-xs flex items-center justify-center gap-1.5 transition-all duration-200 md:flex-1 min-w-0 {{ request()->routeIs('customer.profile*') ? 'bg-indigo-600 text-white font-extrabold shadow-sm shadow-indigo-600/25 border border-indigo-600' : 'bg-slate-50 hover:bg-indigo-50/70 text-slate-700 hover:text-indigo-700 font-bold border border-slate-200/80 hover:border-indigo-300' }}">
                    <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('customer.profile*') ? 'text-white' : 'text-slate-500' }}" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                    </svg>
                    <span class="truncate">Profile</span>
                </a>
            </div>

        </div>
    </div>
</nav>
