<!-- ShopNext Unified Admin Navigation Hub -->
@php
    $navPendingSellers = \App\Models\User::where('role', 'seller')->where('is_approved', false)->count();
    $navPendingOrders = \App\Models\Order::where('order_status', 'pending')->count();
    $navPendingReviews = \App\Models\Review::where('is_approved', false)->count();
@endphp

<nav class="w-full mb-6 sm:mb-8" aria-label="Admin Control Hub Navigation">
    <div class="bg-white rounded-2xl sm:rounded-3xl p-1.5 sm:p-2 border border-slate-200 shadow-sm w-full">
        <!-- Responsive Nav Container: Clean 2-tier on mobile (<lg), Seamless Single Row on desktop (>=lg) -->
        <div class="flex flex-col lg:flex-row lg:items-center gap-1.5 w-full">
            
            <!-- Tier 1: Core Operations (Overview, Sellers, Orders, Commissions) -->
            <div class="grid grid-cols-4 lg:contents gap-1 sm:gap-1.5 min-w-0">
                <!-- 1. Overview -->
                <a href="{{ route('admin.dashboard') }}" 
                   title="Platform Analytics & KPIs"
                   class="h-10 sm:h-11 px-2 sm:px-3 rounded-xl sm:rounded-2xl text-xs flex items-center justify-center gap-1.5 transition-all duration-200 lg:flex-1 min-w-0 {{ request()->routeIs('admin.dashboard') ? 'bg-rose-600 text-white font-extrabold shadow-sm shadow-rose-600/25 border border-rose-600' : 'bg-slate-50 hover:bg-rose-50/70 text-slate-700 hover:text-rose-700 font-bold border border-slate-200/80 hover:border-rose-300' }}">
                    <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('admin.dashboard') ? 'text-white' : 'text-slate-500' }}" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 6a7.5 7.5 0 107.5 7.5h-7.5V6z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 10.5H21A7.5 7.5 0 0013.5 3v7.5z" />
                    </svg>
                    <span class="truncate">Overview</span>
                </a>

                <!-- 2. Sellers & Approvals -->
                <a href="{{ route('admin.sellers') }}" 
                   title="Manage Seller Accounts & Approvals"
                   class="h-10 sm:h-11 px-2 sm:px-3 rounded-xl sm:rounded-2xl text-xs flex items-center justify-center gap-1.5 transition-all duration-200 lg:flex-1 min-w-0 {{ request()->routeIs('admin.sellers*') ? 'bg-rose-600 text-white font-extrabold shadow-sm shadow-rose-600/25 border border-rose-600' : 'bg-slate-50 hover:bg-rose-50/70 text-slate-700 hover:text-rose-700 font-bold border border-slate-200/80 hover:border-rose-300' }}">
                    <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('admin.sellers*') ? 'text-white' : 'text-slate-500' }}" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 21v-7.5a.75.75 0 01.75-.75h3a.75.75 0 01.75.75V21m-4.5 0H2.36m11.14 0H18m0 0h3.64m-1.39 0V9.349m-16.5 11.651V9.35m0 0a3.001 3.001 0 003.75-.614A2.993 2.993 0 009 9.35c.75 0 1.453-.277 2-.741a2.993 2.993 0 002 .741 2.993 2.993 0 002-.741 3.001 3.001 0 003.75.614z" />
                    </svg>
                    <span class="truncate">Sellers</span>
                    @if($navPendingSellers > 0)
                        <span class="px-1.5 py-0.2 rounded-full text-[10px] font-black shrink-0 {{ request()->routeIs('admin.sellers*') ? 'bg-white text-rose-700' : 'bg-amber-500 text-white animate-pulse' }}">{{ $navPendingSellers }}</span>
                    @endif
                </a>

                <!-- 3. Platform Orders -->
                <a href="{{ route('admin.orders') }}" 
                   title="Manage Customer Orders Lifecycle"
                   class="h-10 sm:h-11 px-2 sm:px-3 rounded-xl sm:rounded-2xl text-xs flex items-center justify-center gap-1.5 transition-all duration-200 lg:flex-1 min-w-0 {{ request()->routeIs('admin.orders*') ? 'bg-rose-600 text-white font-extrabold shadow-sm shadow-rose-600/25 border border-rose-600' : 'bg-slate-50 hover:bg-rose-50/70 text-slate-700 hover:text-rose-700 font-bold border border-slate-200/80 hover:border-rose-300' }}">
                    <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('admin.orders*') ? 'text-white' : 'text-slate-500' }}" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z" />
                    </svg>
                    <span class="truncate">Orders</span>
                    @if($navPendingOrders > 0)
                        <span class="px-1.5 py-0.2 rounded-full text-[10px] font-black shrink-0 {{ request()->routeIs('admin.orders*') ? 'bg-white text-rose-700' : 'bg-amber-500 text-white' }}">{{ $navPendingOrders }}</span>
                    @endif
                </a>

                <!-- 4. Platform Commissions -->
                <a href="{{ route('admin.commissions') }}" 
                   title="Platform Commission Fees & Settlements"
                   class="h-10 sm:h-11 px-2 sm:px-3 rounded-xl sm:rounded-2xl text-xs flex items-center justify-center gap-1.5 transition-all duration-200 lg:flex-1 min-w-0 {{ request()->routeIs('admin.commissions*') ? 'bg-rose-600 text-white font-extrabold shadow-sm shadow-rose-600/25 border border-rose-600' : 'bg-slate-50 hover:bg-rose-50/70 text-slate-700 hover:text-rose-700 font-bold border border-slate-200/80 hover:border-rose-300' }}">
                    <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('admin.commissions*') ? 'text-white' : 'text-slate-500' }}" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818l.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span class="truncate">Commissions</span>
                </a>
            </div>

            <!-- Tier 2: Governance & Settings (Users, Reviews, Settings, Profile) -->
            <div class="grid grid-cols-4 lg:contents gap-1 sm:gap-1.5 min-w-0">
                <!-- 5. Users Directory -->
                <a href="{{ route('admin.users') }}" 
                   title="User Directory & Role Management"
                   class="h-10 sm:h-11 px-2 sm:px-3 rounded-xl sm:rounded-2xl text-xs flex items-center justify-center gap-1.5 transition-all duration-200 lg:flex-1 min-w-0 {{ request()->routeIs('admin.users*') ? 'bg-rose-600 text-white font-extrabold shadow-sm shadow-rose-600/25 border border-rose-600' : 'bg-slate-50 hover:bg-rose-50/70 text-slate-700 hover:text-rose-700 font-bold border border-slate-200/80 hover:border-rose-300' }}">
                    <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('admin.users*') ? 'text-white' : 'text-slate-500' }}" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.75 3.75 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z" />
                    </svg>
                    <span class="truncate">Users</span>
                </a>

                <!-- 6. Review Moderation -->
                <a href="{{ route('admin.reviews') }}" 
                   title="Moderate Customer Product Feedback"
                   class="h-10 sm:h-11 px-2 sm:px-3 rounded-xl sm:rounded-2xl text-xs flex items-center justify-center gap-1.5 transition-all duration-200 lg:flex-1 min-w-0 {{ request()->routeIs('admin.reviews*') ? 'bg-rose-600 text-white font-extrabold shadow-sm shadow-rose-600/25 border border-rose-600' : 'bg-slate-50 hover:bg-rose-50/70 text-slate-700 hover:text-rose-700 font-bold border border-slate-200/80 hover:border-rose-300' }}">
                    <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('admin.reviews*') ? 'text-white' : 'text-slate-500' }}" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M11.48 3.499a.562.562 0 011.04 0l2.125 5.111a.563.563 0 00.475.345l5.518.442c.499.04.701.663.321.988l-4.204 3.602a.563.563 0 00-.182.557l1.285 5.385a.562.562 0 01-.84.61l-4.725-2.885a.563.563 0 00-.586 0L6.982 20.54a.562.562 0 01-.84-.61l1.285-5.386a.562.562 0 00-.182-.557l-4.204-3.602a.563.563 0 01.321-.988l5.518-.442a.563.563 0 00.475-.345L11.48 3.5z" />
                    </svg>
                    <span class="truncate">Reviews</span>
                    @if($navPendingReviews > 0)
                        <span class="px-1.5 py-0.2 rounded-full text-[10px] font-black shrink-0 {{ request()->routeIs('admin.reviews*') ? 'bg-white text-rose-700' : 'bg-amber-500 text-white' }}">{{ $navPendingReviews }}</span>
                    @endif
                </a>

                <!-- 7. Platform Settings -->
                <a href="{{ route('admin.settings') }}" 
                   title="Database-Driven Platform Settings"
                   class="h-10 sm:h-11 px-2 sm:px-3 rounded-xl sm:rounded-2xl text-xs flex items-center justify-center gap-1.5 transition-all duration-200 lg:flex-1 min-w-0 {{ request()->routeIs('admin.settings*') ? 'bg-rose-600 text-white font-extrabold shadow-sm shadow-rose-600/25 border border-rose-600' : 'bg-slate-50 hover:bg-rose-50/70 text-slate-700 hover:text-rose-700 font-bold border border-slate-200/80 hover:border-rose-300' }}">
                    <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('admin.settings*') ? 'text-white' : 'text-slate-500' }}" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9.594 3.94c.09-.542.56-.94 1.11-.94h2.593c.55 0 1.02.398 1.11.94l.213 1.281c.063.374.313.686.645.87.074.04.147.083.22.127.324.196.72.257 1.075.124l1.217-.456a1.125 1.125 0 011.37.49l1.296 2.247a1.125 1.125 0 01-.26 1.431l-1.003.827c-.293.24-.438.613-.431.992a6.759 6.759 0 010 .255c-.007.378.138.75.43.99l1.005.828c.424.35.534.954.26 1.43l-1.298 2.247a1.125 1.125 0 01-1.369.491l-1.217-.456c-.355-.133-.75-.072-1.076.124a6.57 6.57 0 01-.22.128c-.331.183-.581.495-.644.869l-.213 1.28c-.09.543-.56.941-1.11.941h-2.594c-.55 0-1.02-.398-1.11-.94l-.213-1.281c-.062-.374-.312-.686-.644-.87a6.52 6.52 0 01-.22-.127c-.325-.196-.72-.257-1.076-.124l-1.217.456a1.125 1.125 0 01-1.369-.49l-1.297-2.247a1.125 1.125 0 01.26-1.431l1.004-.827c.292-.24.437-.613.43-.992a6.932 6.932 0 010-.255c.007-.378-.138-.75-.43-.99l-1.004-.828a1.125 1.125 0 01-.26-1.43l1.297-2.247a1.125 1.125 0 011.37-.491l1.216.456c.356.133.751.072 1.076-.124.072-.044.146-.087.22-.128.332-.183.582-.495.644-.869l.214-1.281z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                    <span class="truncate">Settings</span>
                </a>

                <!-- 8. Admin Profile -->
                <a href="{{ route('admin.profile') }}" 
                   title="Admin Account & Master Password"
                   class="h-10 sm:h-11 px-2 sm:px-3 rounded-xl sm:rounded-2xl text-xs flex items-center justify-center gap-1.5 transition-all duration-200 lg:flex-1 min-w-0 {{ request()->routeIs('admin.profile*') ? 'bg-rose-600 text-white font-extrabold shadow-sm shadow-rose-600/25 border border-rose-600' : 'bg-slate-50 hover:bg-rose-50/70 text-slate-700 hover:text-rose-700 font-bold border border-slate-200/80 hover:border-rose-300' }}">
                    <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('admin.profile*') ? 'text-white' : 'text-slate-500' }}" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                    </svg>
                    <span class="truncate">Profile</span>
                </a>
            </div>

        </div>
    </div>
</nav>
