@extends('layouts.app')

@section('title', 'Seller Management - ShopNext Admin')

@section('content')
<div class="w-full">
    <!-- Unified Admin Navigation Hub -->
    @include('partials.admin-nav')

    <!-- Modern Hero Header Card -->
    <div class="relative overflow-hidden rounded-3xl bg-slate-900 border border-slate-800 p-6 sm:p-8 text-white shadow-xl mb-8">
        <!-- Ambient Background Glow -->
        <div class="absolute -right-20 -top-20 w-80 h-80 bg-rose-500/10 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute -left-20 -bottom-20 w-80 h-80 bg-indigo-500/10 rounded-full blur-3xl pointer-events-none"></div>

        <div class="relative z-10 flex flex-col lg:flex-row lg:items-center justify-between gap-6">
            <!-- Left Info -->
            <div class="space-y-2">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-bold uppercase tracking-wider bg-white/10 text-slate-300 border border-white/10 backdrop-blur-sm">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                        Merchant Control Center
                    </span>
                    @if($pendingSellersCount > 0)
                        <a href="{{ route('admin.sellers', ['status' => 'pending']) }}" class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-amber-500/20 hover:bg-amber-500/30 text-amber-300 border border-amber-500/40 transition backdrop-blur-sm">
                            <span class="w-1.5 h-1.5 rounded-full bg-amber-400 animate-pulse"></span>
                            <span>{{ $pendingSellersCount }} Pending {{ $pendingSellersCount === 1 ? 'Approval' : 'Approvals' }}</span>
                        </a>
                    @endif
                </div>

                <h1 class="text-2xl sm:text-3xl font-black font-display tracking-tight text-white">
                    Seller Partner Management
                </h1>
                <p class="text-xs sm:text-sm text-slate-300 max-w-2xl leading-relaxed">
                    Review merchant onboarding applications, configure customized platform commission rates, audit seller stores, and manage account statuses.
                </p>
                <div class="pt-1">
                    <a href="{{ route('admin.sellers.governance') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white text-xs font-extrabold shadow-sm transition">
                        <span>Open KYC &amp; Store Change Approvals</span>
                    </a>
                </div>
            </div>

            <!-- Right KPI Metric Chips -->
            <div class="grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-2 xl:grid-cols-4 gap-2.5 shrink-0">
                <!-- Total Sellers -->
                <div class="bg-white/10 backdrop-blur-md rounded-2xl p-3 border border-white/10 min-w-[110px]">
                    <div class="text-[10px] uppercase font-bold text-slate-300 tracking-wider">All Sellers</div>
                    <div class="text-xl font-black text-white font-display mt-0.5">{{ number_format($totalSellersCount) }}</div>
                </div>

                <!-- Pending Approvals -->
                <div class="bg-white/10 backdrop-blur-md rounded-2xl p-3 border {{ $pendingSellersCount > 0 ? 'border-amber-400/40 bg-amber-500/10' : 'border-white/10' }} min-w-[110px]">
                    <div class="text-[10px] uppercase font-bold {{ $pendingSellersCount > 0 ? 'text-amber-300' : 'text-slate-300' }} tracking-wider">Pending</div>
                    <div class="text-xl font-black {{ $pendingSellersCount > 0 ? 'text-amber-300' : 'text-white' }} font-display mt-0.5">
                        {{ number_format($pendingSellersCount) }}
                    </div>
                </div>

                <!-- Active -->
                <div class="bg-white/10 backdrop-blur-md rounded-2xl p-3 border border-white/10 min-w-[110px]">
                    <div class="text-[10px] uppercase font-bold text-slate-300 tracking-wider">Active</div>
                    <div class="text-xl font-black text-emerald-400 font-display mt-0.5">{{ number_format($activeSellersCount) }}</div>
                </div>

                <!-- Suspended -->
                <div class="bg-white/10 backdrop-blur-md rounded-2xl p-3 border border-white/10 min-w-[110px]">
                    <div class="text-[10px] uppercase font-bold text-slate-300 tracking-wider">Suspended</div>
                    <div class="text-xl font-black text-slate-300 font-display mt-0.5">{{ number_format($suspendedSellersCount) }}</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Sellers Filter & Directory Dynamic Container (Zero-Scroll-Jump AJAX) -->
    <div id="sellers-directory" class="scroll-mt-8"></div>
    <div id="sellers-container" class="transition-opacity duration-150">

        <!-- Filter & Search Toolbar Card -->
        <div class="bg-white rounded-3xl p-5 sm:p-6 border border-slate-200/90 shadow-xs mb-8">
            <form id="seller-search-form" method="GET" action="{{ route('admin.sellers') }}" class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                
                <!-- Quick Filter Tabs -->
                <div class="flex flex-wrap items-center gap-1.5 p-1 bg-slate-100 rounded-2xl w-fit">
                    <a href="{{ route('admin.sellers', array_filter(['search' => request('search')])) }}#sellers-directory" 
                       class="ajax-filter-link px-3.5 py-1.5 rounded-xl text-xs font-bold transition-all {{ empty(request('status')) ? 'bg-white text-slate-900 shadow-2xs' : 'text-slate-600 hover:text-slate-900' }}">
                        All Sellers ({{ $totalSellersCount }})
                    </a>
                    <a href="{{ route('admin.sellers', array_filter(['status' => 'pending', 'search' => request('search')])) }}#sellers-directory" 
                       class="ajax-filter-link px-3.5 py-1.5 rounded-xl text-xs font-bold transition-all flex items-center gap-1.5 {{ request('status') === 'pending' ? 'bg-amber-500 text-white shadow-2xs' : 'text-slate-600 hover:text-slate-900' }}">
                        <span>Pending Approval</span>
                        @if($pendingSellersCount > 0)
                            <span class="px-1.5 py-0.2 rounded-full text-[10px] font-black {{ request('status') === 'pending' ? 'bg-white text-amber-600' : 'bg-amber-200 text-amber-900' }}">
                                {{ $pendingSellersCount }}
                            </span>
                        @endif
                    </a>
                    <a href="{{ route('admin.sellers', array_filter(['status' => 'active', 'search' => request('search')])) }}#sellers-directory" 
                       class="ajax-filter-link px-3.5 py-1.5 rounded-xl text-xs font-bold transition-all {{ request('status') === 'active' ? 'bg-emerald-600 text-white shadow-2xs' : 'text-slate-600 hover:text-slate-900' }}">
                        Active ({{ $activeSellersCount }})
                    </a>
                    <a href="{{ route('admin.sellers', array_filter(['status' => 'suspended', 'search' => request('search')])) }}#sellers-directory" 
                       class="ajax-filter-link px-3.5 py-1.5 rounded-xl text-xs font-bold transition-all {{ request('status') === 'suspended' ? 'bg-slate-800 text-white shadow-2xs' : 'text-slate-600 hover:text-slate-900' }}">
                        Suspended ({{ $suspendedSellersCount }})
                    </a>
                </div>

                <!-- Search Input Box -->
                <div class="flex items-center gap-2.5 w-full lg:w-auto">
                    <div class="relative flex-1 lg:w-80">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                            </svg>
                        </div>
                        <input type="text" 
                               name="search" 
                               value="{{ request('search') }}" 
                               placeholder="Search merchant, store, or email..." 
                               class="w-full pl-10 pr-4 py-2.5 rounded-2xl bg-slate-50 border border-slate-200 text-xs sm:text-sm text-slate-800 placeholder-slate-400 outline-none focus:ring-2 focus:ring-rose-500/20 focus:border-rose-500 transition">
                        @if(request('status'))
                            <input type="hidden" name="status" value="{{ request('status') }}">
                        @endif
                    </div>

                    <button type="submit" class="h-10 px-4 rounded-xl bg-slate-900 hover:bg-slate-800 text-white font-bold text-xs transition shadow-2xs shrink-0">
                        Filter
                    </button>

                    @if(request('search') || request('status'))
                        <a href="{{ route('admin.sellers') }}#sellers-directory" 
                           title="Clear All Filters"
                           class="ajax-filter-link h-10 px-3 rounded-xl bg-slate-100 hover:bg-rose-50 text-slate-600 hover:text-rose-600 font-bold text-xs transition flex items-center justify-center shrink-0">
                            Reset
                        </a>
                    @endif
                </div>

            </form>
        </div>

        <!-- Sellers Directory Card (Perfect Fit & Zero Overflow/Clipping) -->
        <div class="bg-white rounded-3xl border border-slate-200/90 shadow-xs mb-8 w-full overflow-hidden">
            
            <!-- Directory Header -->
            <div class="p-5 sm:p-6 border-b border-slate-100 flex items-center justify-between gap-4">
                <div>
                    <h2 class="text-base font-black text-slate-900 font-display">Merchant Partner Directory</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Showing {{ $sellers->firstItem() ?? 0 }} - {{ $sellers->lastItem() ?? 0 }} of {{ $sellers->total() }} merchant accounts</p>
                </div>
                <span class="inline-flex items-center px-3 py-1 rounded-xl text-xs font-bold text-slate-600 bg-slate-50 border border-slate-200">
                    Page {{ $sellers->currentPage() }} of {{ $sellers->lastPage() ?: 1 }}
                </span>
            </div>

            <!-- 1. Desktop High-Density Table View (5 Pro Columns - 100% Fit, Zero Right Clipping) -->
            <div class="hidden lg:block w-full">
                <table class="w-full text-left text-xs">
                    <thead class="bg-slate-50/80 text-slate-500 uppercase font-black text-[11px] tracking-wider border-b border-slate-100">
                        <tr>
                            <th class="px-5 py-3.5">Merchant &amp; Store</th>
                            <th class="px-4 py-3.5">Contact Details</th>
                            <th class="px-4 py-3.5">Sales &amp; Fee</th>
                            <th class="px-4 py-3.5 text-center">Status</th>
                            <th class="px-5 py-3.5 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 font-medium">
                        @forelse($sellers as $s)
                            <tr class="hover:bg-slate-50/60 transition-colors group">
                                
                                <!-- 1. Merchant & Store Details -->
                                <td class="px-5 py-4">
                                    <div class="flex items-center gap-3">
                                        @if($s->store_logo_url)
                                            <img src="{{ $s->store_logo_url }}" alt="{{ $s->store_name ?: $s->name }}" class="w-10 h-10 rounded-2xl object-cover shrink-0 shadow-2xs border border-slate-200 bg-white">
                                        @else
                                            <div class="w-10 h-10 rounded-2xl bg-slate-900 text-white flex items-center justify-center font-black text-xs shrink-0 shadow-2xs">
                                                {{ strtoupper(substr($s->store_name ?: $s->name, 0, 2)) }}
                                            </div>
                                        @endif
                                        <div class="min-w-0 max-w-[220px]">
                                            <div class="font-extrabold text-sm text-slate-900 truncate">
                                                {{ $s->store_name ?? 'Unnamed Store' }}
                                            </div>
                                            <div class="text-xs text-slate-500 font-medium truncate">
                                                Owner: {{ $s->name }}
                                            </div>
                                            @if($s->store_address)
                                                <div class="text-[11px] text-slate-400 truncate mt-0.5 flex items-center gap-1">
                                                    <svg class="w-3 h-3 text-slate-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z" />
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z" />
                                                    </svg>
                                                    <span class="truncate">{{ $s->store_address }}</span>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </td>

                                <!-- 2. Contact Details -->
                                <td class="px-4 py-4">
                                    <div class="space-y-1 max-w-[200px]">
                                        <a href="mailto:{{ $s->email }}" class="text-slate-800 font-semibold hover:text-indigo-600 transition-colors flex items-center gap-1.5 truncate">
                                            <svg class="w-3.5 h-3.5 text-slate-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75" />
                                            </svg>
                                            <span class="truncate">{{ $s->email }}</span>
                                        </a>
                                        <div class="text-slate-500 text-[11px] flex items-center gap-1.5 truncate">
                                            <svg class="w-3.5 h-3.5 text-slate-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 01-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z" />
                                            </svg>
                                            <span class="truncate">{{ $s->phone ?: ($s->store_phone ?: 'No phone provided') }}</span>
                                        </div>
                                    </div>
                                </td>

                                <!-- 3. Sales Volume & Platform Fee (Combined High-End Metric Cell) -->
                                <td class="px-4 py-4 whitespace-nowrap">
                                    <div class="font-black text-slate-900 font-display text-sm">
                                        ৳{{ number_format($s->total_sales ?? 0, 2) }}
                                    </div>
                                    <div class="text-[11px] text-slate-500 font-medium mt-0.5 flex items-center gap-1.5">
                                        <span>{{ $s->products_count }} {{ $s->products_count === 1 ? 'listing' : 'listings' }}</span>
                                        <span class="text-slate-300">&bull;</span>
                                        <span class="font-bold text-indigo-600">{{ number_format($s->commission_rate, 1) }}% fee</span>
                                    </div>
                                </td>

                                <!-- 4. Single Clean Status Badge -->
                                <td class="px-4 py-4 text-center whitespace-nowrap">
                                    @if(!$s->is_approved)
                                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-amber-50 text-amber-700 border border-amber-200">
                                            <span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse"></span>
                                            Pending
                                        </span>
                                    @elseif($s->status === 'suspended')
                                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-rose-50 text-rose-700 border border-rose-200">
                                            <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                                            Suspended
                                        </span>
                                    @elseif($s->status === 'rejected')
                                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-slate-100 text-slate-600 border border-slate-200">
                                            <span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span>
                                            Rejected
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                            Active
                                        </span>
                                    @endif
                                </td>

                                <!-- 5. Actions (Completely Visible, Generous Right Padding, Zero Clipping) -->
                                <td class="px-5 py-4 text-right whitespace-nowrap">
                                    <div class="inline-flex items-center justify-end gap-1.5">
                                        @if(!$s->is_approved)
                                            <form action="{{ route('admin.sellers.approve', $s) }}" method="POST" class="inline-block m-0">
                                                @csrf
                                                <button type="submit" 
                                                        title="Approve Seller Account"
                                                        class="inline-flex items-center gap-1 px-3 py-1.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold text-xs transition shadow-2xs">
                                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                                                    </svg>
                                                    <span>Approve</span>
                                                </button>
                                            </form>
                                        @endif

                                        <!-- Manage Settings Modal Trigger -->
                                        <button type="button" 
                                                onclick="openSellerModal({{ $s->id }}, '{{ addslashes($s->store_name ?? $s->name) }}', '{{ $s->name }}', '{{ $s->email }}', '{{ $s->commission_rate }}', '{{ $s->status }}', '{{ route('admin.sellers.status', $s) }}')"
                                                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs transition shadow-2xs">
                                            <svg class="w-3.5 h-3.5 text-slate-500" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 6h9.75M10.5 6a1.5 1.5 0 11-3 0m3 0a1.5 1.5 0 10-3 0M3.75 6H7.5m3 12h9.75m-9.75 0a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m-3.75 0H7.5m9-6h3.75m-3.75 0a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m-9.75 0h9.75" />
                                            </svg>
                                            <span>Manage</span>
                                        </button>
                                    </div>
                                </td>

                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-16 text-center">
                                    <div class="max-w-sm mx-auto space-y-3">
                                        <div class="w-12 h-12 rounded-2xl bg-slate-100 text-slate-400 mx-auto flex items-center justify-center">
                                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.75 3.75 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z" />
                                            </svg>
                                        </div>
                                        <div class="font-black text-slate-900 text-base">No merchants found</div>
                                        <p class="text-xs text-slate-500">
                                            No seller partner records matched your search filter criteria.
                                        </p>
                                        @if(request('search') || request('status'))
                                            <a href="{{ route('admin.sellers') }}#sellers-directory" class="ajax-filter-link inline-flex items-center px-4 py-2 rounded-xl bg-slate-900 text-white font-bold text-xs transition">
                                                Clear Filters
                                            </a>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- 2. Mobile & Tablet Card View (Responsive Stacking) -->
            <div class="lg:hidden p-4 sm:p-5 divide-y divide-slate-100">
                @forelse($sellers as $s)
                    <div class="py-4 first:pt-0 last:pb-0 space-y-3">
                        <!-- Top: Avatar + Store Name + Status -->
                        <div class="flex items-start justify-between gap-3">
                            <div class="flex items-center gap-3 min-w-0">
                                @if($s->store_logo_url)
                                    <img src="{{ $s->store_logo_url }}" alt="{{ $s->store_name ?: $s->name }}" class="w-10 h-10 rounded-2xl object-cover shrink-0 shadow-2xs border border-slate-200 bg-white">
                                @else
                                    <div class="w-10 h-10 rounded-2xl bg-slate-900 text-white flex items-center justify-center font-bold text-xs shrink-0 shadow-2xs">
                                        {{ strtoupper(substr($s->store_name ?: $s->name, 0, 2)) }}
                                    </div>
                                @endif
                                <div class="min-w-0">
                                    <div class="font-extrabold text-sm text-slate-900 truncate">
                                        {{ $s->store_name ?? 'Unnamed Store' }}
                                    </div>
                                    <div class="text-xs text-slate-500 font-medium truncate">
                                        Owner: {{ $s->name }}
                                    </div>
                                </div>
                            </div>

                            <!-- Status Badge -->
                            <div class="shrink-0 flex flex-col items-end gap-1">
                                @if(!$s->is_approved)
                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-amber-50 text-amber-700 border border-amber-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse"></span>
                                        Pending Review
                                    </span>
                                @elseif($s->status === 'suspended')
                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-rose-50 text-rose-700 border border-rose-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                                        Suspended
                                    </span>
                                @elseif($s->status === 'rejected')
                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-600 border border-slate-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span>
                                        Rejected
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                        Active
                                    </span>
                                @endif
                            </div>
                        </div>

                        <!-- Middle: Contact & Performance Grid -->
                        <div class="grid grid-cols-2 gap-2 text-xs bg-slate-50 p-3 rounded-2xl border border-slate-100">
                            <div>
                                <div class="text-[10px] uppercase font-bold text-slate-400">Contact</div>
                                <div class="font-semibold text-slate-800 truncate mt-0.5">{{ $s->email }}</div>
                                <div class="text-[11px] text-slate-500 truncate">{{ $s->phone ?: ($s->store_phone ?: 'No phone') }}</div>
                            </div>
                            <div>
                                <div class="text-[10px] uppercase font-bold text-slate-400">Sales &amp; Fee</div>
                                <div class="font-black text-slate-900 font-display mt-0.5">৳{{ number_format($s->total_sales ?? 0, 2) }}</div>
                                <div class="text-[11px] font-bold text-indigo-600">{{ $s->products_count }} listings &bull; {{ number_format($s->commission_rate, 1) }}% fee</div>
                            </div>
                        </div>

                        <!-- Bottom: Actions -->
                        <div class="flex items-center justify-end gap-2 pt-1">
                            @if(!$s->is_approved)
                                <form action="{{ route('admin.sellers.approve', $s) }}" method="POST" class="inline-block m-0">
                                    @csrf
                                    <button type="submit" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-xl bg-emerald-600 text-white font-extrabold text-xs transition">
                                        ✓ Approve
                                    </button>
                                </form>
                            @endif

                            <button type="button" 
                                    onclick="openSellerModal({{ $s->id }}, '{{ addslashes($s->store_name ?? $s->name) }}', '{{ $s->name }}', '{{ $s->email }}', '{{ $s->commission_rate }}', '{{ $s->status }}', '{{ route('admin.sellers.status', $s) }}')"
                                    class="inline-flex items-center gap-1 px-3 py-1.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs transition">
                                Manage Settings
                            </button>
                        </div>
                    </div>
                @empty
                    <div class="py-12 text-center text-slate-400 text-xs">
                        No merchants found matching your filter criteria.
                    </div>
                @endforelse
            </div>

            <!-- Pagination Bar -->
            @if($sellers->hasPages())
                <div class="p-5 border-t border-slate-100 bg-slate-50/50">
                    {{ $sellers->links() }}
                </div>
            @endif

        </div>

    </div>

</div>

<!-- Sleek Manage Seller Settings Modal -->
<div id="sellerModal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
    <!-- Backdrop Blur -->
    <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm transition-opacity" onclick="closeSellerModal()"></div>

    <div class="flex min-h-full items-center justify-center p-4 text-center sm:p-0">
        <div class="relative transform overflow-hidden rounded-3xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-lg border border-slate-100">
            
            <!-- Modal Header -->
            <div class="p-6 border-b border-slate-100 flex items-center justify-between">
                <div>
                    <h3 class="text-base font-black text-slate-900 font-display" id="modalStoreName">Manage Merchant</h3>
                    <p class="text-xs text-slate-500 mt-0.5" id="modalOwnerEmail">Configure commission rate and account status</p>
                </div>
                <button type="button" onclick="closeSellerModal()" class="w-8 h-8 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-500 flex items-center justify-center transition">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <!-- Modal Form -->
            <form id="sellerModalForm" method="POST" action="">
                @csrf
                <div class="p-6 space-y-4">
                    
                    <!-- Commission Rate Field -->
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                            Platform Commission Rate (%)
                        </label>
                        <div class="relative">
                            <input type="number" 
                                   id="modalCommissionRate" 
                                   name="commission_rate" 
                                   step="0.1" 
                                   min="0" 
                                   max="100" 
                                   required 
                                   class="w-full pl-4 pr-10 py-2.5 rounded-2xl bg-slate-50 border border-slate-200 text-sm font-extrabold text-slate-900 outline-none focus:ring-2 focus:ring-rose-500/20 focus:border-rose-500 transition">
                            <span class="absolute inset-y-0 right-0 pr-4 flex items-center pointer-events-none text-slate-400 font-black text-sm">%</span>
                        </div>
                        <p class="text-[11px] text-slate-400 mt-1">Platform fee deducted from this merchant's completed order items.</p>
                    </div>

                    <!-- Account Status Field -->
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                            Account Access Status
                        </label>
                        <select id="modalStatus" 
                                name="status" 
                                class="w-full px-4 py-2.5 rounded-2xl bg-slate-50 border border-slate-200 text-sm font-bold text-slate-800 outline-none focus:ring-2 focus:ring-rose-500/20 focus:border-rose-500 transition">
                            <option value="active">Active (Full access to sell and manage products)</option>
                            <option value="suspended">Suspended (Temporarily restricted from selling)</option>
                            <option value="rejected">Rejected (Merchant onboarding rejected)</option>
                        </select>
                    </div>

                </div>

                <!-- Modal Footer -->
                <div class="p-6 bg-slate-50 border-t border-slate-100 flex items-center justify-end gap-3 rounded-b-3xl">
                    <button type="button" onclick="closeSellerModal()" class="px-4 py-2.5 rounded-xl bg-white hover:bg-slate-100 text-slate-700 font-bold text-xs border border-slate-200 transition">
                        Cancel
                    </button>
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white font-extrabold text-xs transition shadow-sm">
                        Save Changes
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>

<script>
    function openSellerModal(id, storeName, ownerName, email, commissionRate, status, formAction) {
        document.getElementById('modalStoreName').textContent = storeName || 'Merchant Partner';
        document.getElementById('modalOwnerEmail').textContent = ownerName + ' • ' + email;
        document.getElementById('modalCommissionRate').value = commissionRate || '5.0';
        document.getElementById('modalStatus').value = status || 'active';
        document.getElementById('sellerModalForm').action = formAction;
        document.getElementById('sellerModal').classList.remove('hidden');
    }

    function closeSellerModal() {
        document.getElementById('sellerModal').classList.add('hidden');
    }

    // Close modal on Escape key
    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape') {
            closeSellerModal();
        }
    });

    // Zero-Scroll-Jump Smooth AJAX Filter & Pagination
    async function loadSellers(url) {
        const container = document.getElementById('sellers-container');
        if (!container) return;

        // Save current scroll position
        const currentScrollY = window.scrollY;

        // Smooth subtle loading state
        container.style.opacity = '0.5';
        container.style.pointerEvents = 'none';

        try {
            const response = await fetch(url, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });

            if (!response.ok) throw new Error('Network response error');

            const html = await response.text();
            const parser = new DOMParser();
            const doc = parser.parseFromString(html, 'text/html');

            const newContainer = doc.getElementById('sellers-container');
            if (newContainer) {
                container.innerHTML = newContainer.innerHTML;
                window.history.pushState(null, '', url);
                // Keep the exact scroll position so the user stays in place
                window.scrollTo({ top: currentScrollY, behavior: 'instant' });
            } else {
                window.location.href = url;
            }
        } catch (e) {
            window.location.href = url;
        } finally {
            container.style.opacity = '1';
            container.style.pointerEvents = 'auto';
        }
    }

    document.addEventListener('click', function(e) {
        // Tab links
        const tabLink = e.target.closest('.ajax-filter-link');
        if (tabLink) {
            e.preventDefault();
            loadSellers(tabLink.href);
            return;
        }

        // Pagination links
        const pageLink = e.target.closest('#sellers-container nav a');
        if (pageLink) {
            e.preventDefault();
            loadSellers(pageLink.href);
            return;
        }
    });

    document.addEventListener('submit', function(e) {
        const form = e.target.closest('#seller-search-form');
        if (form) {
            e.preventDefault();
            const url = new URL(form.action, window.location.origin);
            const formData = new FormData(form);
            for (const [key, value] of formData.entries()) {
                if (value) url.searchParams.set(key, value);
            }
            loadSellers(url.toString());
        }
    });

    // Support browser back/forward buttons
    window.addEventListener('popstate', function() {
        loadSellers(window.location.href);
    });
</script>
@endsection
