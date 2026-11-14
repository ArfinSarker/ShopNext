@extends('layouts.app')

@section('title', 'Admin Centralized Control Hub - ShopNext')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

    <!-- Top Admin Header -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-6 mb-8 rounded-3xl p-6 sm:p-8 text-white bg-slate-900 border border-slate-800 shadow-xl">
        <div>
            <div class="flex items-center gap-2 mb-2">
                <span class="px-3 py-1 rounded-full text-xs font-black uppercase tracking-wider bg-rose-950 text-rose-400 border border-rose-800">
                    Main Admin Control Hub
                </span>
                @if($pendingSellersCount > 0)
                    <a href="{{ route('admin.sellers', ['status' => 'pending']) }}" class="px-3 py-1 rounded-full text-xs font-black uppercase tracking-wider bg-amber-950 text-amber-300 border border-amber-700 animate-pulse">
                        ⚠️ {{ $pendingSellersCount }} Pending Seller Approvals
                    </a>
                @endif
            </div>
            <h1 class="text-2xl sm:text-3xl font-black font-display tracking-tight text-white">
                ShopNext Platform Overview
            </h1>
            <p class="text-xs sm:text-sm text-slate-300 mt-1 max-w-xl">
                Monitor marketplace sales, sellers, orders, customer accounts, platform commissions, and product performance.
            </p>
        </div>

        <!-- Navigation Buttons -->
        <div class="flex flex-wrap items-center gap-2 shrink-0">
            <a href="{{ route('admin.sellers') }}" class="px-4 py-2.5 rounded-2xl bg-indigo-600 hover:bg-indigo-700 text-white font-extrabold text-xs shadow-sm transition">
                🏪 Sellers ({{ $totalSellers }})
            </a>
            <a href="{{ route('admin.orders') }}" class="px-4 py-2.5 rounded-2xl bg-indigo-600 hover:bg-indigo-700 text-white font-extrabold text-xs shadow-sm transition">
                📦 Orders ({{ $totalOrders }})
            </a>
            <a href="{{ route('admin.commissions') }}" class="px-4 py-2.5 rounded-2xl bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold text-xs shadow-sm transition">
                💰 Platform Fees
            </a>
            <a href="{{ route('admin.users') }}" class="px-4 py-2.5 rounded-2xl bg-slate-800 hover:bg-slate-700 text-slate-200 font-bold text-xs border border-slate-700 transition">
                👥 Users
            </a>
            <a href="{{ route('admin.reviews') }}" class="px-4 py-2.5 rounded-2xl bg-slate-800 hover:bg-slate-700 text-slate-200 font-bold text-xs border border-slate-700 transition">
                ⭐ Reviews
            </a>
            <a href="{{ route('admin.settings') }}" class="px-4 py-2.5 rounded-2xl bg-indigo-500/20 hover:bg-indigo-500/30 text-indigo-300 font-bold text-xs border border-indigo-500/30 transition">
                ⚙️ Site Settings
            </a>
        </div>
    </div>

    <!-- 14 Key Metrics Grid (Section 4.18) -->
    <div class="mb-8">
        <h2 class="text-xs font-extrabold uppercase tracking-wider text-slate-400 mb-4">
            Marketplace Analytics &amp; KPIs (Section 4.18 Items 1 - 12)
        </h2>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <!-- 1. Total Sellers -->
            <div class="bg-white rounded-3xl p-5 border border-slate-200 shadow-xs">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold text-slate-500 uppercase tracking-wider">1. Total Sellers</span>
                    <span class="text-xl">🏪</span>
                </div>
                <div class="text-2xl font-black text-slate-900 mt-2">{{ $totalSellers }} Sellers</div>
                <div class="text-[11px] text-amber-600 font-semibold mt-1">
                    {{ $pendingSellersCount }} awaiting approval
                </div>
            </div>

            <!-- 2. Total Customers -->
            <div class="bg-white rounded-3xl p-5 border border-slate-200 shadow-xs">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold text-slate-500 uppercase tracking-wider">2. Total Customers</span>
                    <span class="text-xl">👥</span>
                </div>
                <div class="text-2xl font-black text-slate-900 mt-2">{{ $totalCustomers }} Buyers</div>
                <div class="text-[11px] text-emerald-600 font-semibold mt-1">Registered accounts</div>
            </div>

            <!-- 3. Total Products -->
            <div class="bg-white rounded-3xl p-5 border border-slate-200 shadow-xs">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold text-slate-500 uppercase tracking-wider">3. Total Products</span>
                    <span class="text-xl">🏷️</span>
                </div>
                <div class="text-2xl font-black text-slate-900 mt-2">{{ $totalProducts }} Listings</div>
                <div class="text-[11px] text-slate-400 mt-1">Across all categories</div>
            </div>

            <!-- 4. Total Orders -->
            <div class="bg-white rounded-3xl p-5 border border-slate-200 shadow-xs">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold text-slate-500 uppercase tracking-wider">4. Total Orders</span>
                    <span class="text-xl">📦</span>
                </div>
                <div class="text-2xl font-black text-slate-900 mt-2">{{ $totalOrders }} Orders</div>
                <div class="text-[11px] text-indigo-600 font-semibold mt-1">Processed on platform</div>
            </div>

            <!-- 5. Daily Sales -->
            <div class="bg-white rounded-3xl p-5 border border-slate-200 shadow-xs">
                <span class="text-xs font-bold text-slate-500 uppercase tracking-wider">5a. Today's Sales</span>
                <div class="text-2xl font-black text-slate-900 mt-1">৳{{ number_format($dailySales, 2) }}</div>
                <span class="text-[11px] text-slate-400">Past 24 hours</span>
            </div>

            <!-- 5b. Monthly Sales -->
            <div class="bg-white rounded-3xl p-5 border border-slate-200 shadow-xs">
                <span class="text-xs font-bold text-slate-500 uppercase tracking-wider">5b. Monthly Sales</span>
                <div class="text-2xl font-black text-indigo-600 mt-1">৳{{ number_format($monthlySales, 2) }}</div>
                <span class="text-[11px] text-indigo-500 font-semibold">Current month volume</span>
            </div>

            <!-- 6. Total Platform Sales -->
            <div class="bg-white rounded-3xl p-5 border border-slate-200 shadow-xs">
                <span class="text-xs font-bold text-slate-500 uppercase tracking-wider">6. Total Platform Sales</span>
                <div class="text-2xl font-black text-emerald-600 mt-1">৳{{ number_format($totalPlatformSales, 2) }}</div>
                <span class="text-[11px] text-emerald-600 font-semibold">Lifetime gross marketplace GMV</span>
            </div>

            <!-- 7 & 8: Pending Orders & Payments -->
            <div class="bg-white rounded-3xl p-5 border border-slate-200 shadow-xs">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold text-slate-500 uppercase tracking-wider">7 &amp; 8. Pending Actions</span>
                    <span class="text-xl">⏳</span>
                </div>
                <div class="text-lg font-black text-amber-600 mt-2">
                    {{ $pendingOrders }} Orders &bull; {{ $pendingPayments }} Payments
                </div>
                <span class="text-[11px] text-slate-400">Requiring verification/dispatch</span>
            </div>

            <!-- 10. Total Seller Platform Fees -->
            <div class="bg-white rounded-3xl p-5 border border-slate-200 shadow-xs">
                <span class="text-xs font-bold text-slate-500 uppercase tracking-wider">10. Platform Fee Revenue</span>
                <div class="text-2xl font-black text-indigo-600 mt-1">৳{{ number_format($totalPlatformFees, 2) }}</div>
                <span class="text-[11px] text-slate-400">Total admin commissions generated</span>
            </div>

            <!-- 11. Pending Seller Fees -->
            <div class="bg-white rounded-3xl p-5 border border-slate-200 shadow-xs">
                <span class="text-xs font-bold text-slate-500 uppercase tracking-wider">11. Pending Seller Fees</span>
                <div class="text-2xl font-black text-amber-600 mt-1">৳{{ number_format($pendingSellerFees, 2) }}</div>
                <span class="text-[11px] text-slate-400">Unsettled fees due from sellers</span>
            </div>

            <!-- 12. Completed Seller Fee Payments -->
            <div class="bg-white rounded-3xl p-5 border border-slate-200 shadow-xs sm:col-span-2">
                <span class="text-xs font-bold text-slate-500 uppercase tracking-wider">12. Completed Fee Settlements</span>
                <div class="text-2xl font-black text-emerald-600 mt-1">৳{{ number_format($completedSellerFees, 2) }}</div>
                <span class="text-[11px] text-slate-400">Settled and collected platform commission payments</span>
            </div>
        </div>
    </div>

    <!-- Section 4.18 Item 9 & 13: Seller-Wise Sales & Top-Performing Sellers -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
        <!-- Top Performing Sellers Table -->
        <div class="bg-white rounded-3xl border border-slate-200 shadow-xs overflow-hidden">
            <div class="p-6 border-b border-slate-100 flex items-center justify-between">
                <div>
                    <h3 class="text-base font-extrabold text-slate-900">9 &amp; 13. Top-Performing Sellers</h3>
                    <p class="text-xs text-slate-500">Ranked by gross sales volume and platform fee generation</p>
                </div>
                <a href="{{ route('admin.sellers') }}" class="h-9 px-3.5 rounded-xl bg-slate-100 hover:bg-indigo-50 text-slate-700 hover:text-indigo-600 border border-slate-200/80 hover:border-indigo-200 text-xs font-bold transition-all flex items-center gap-1.5 shadow-2xs group">
                    <span>All Sellers</span>
                    <svg class="w-3.5 h-3.5 text-slate-400 group-hover:text-indigo-600 group-hover:translate-x-0.5 transition-all" fill="none" viewBox="0 0 24 24" stroke-width="2.3" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                    </svg>
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-slate-50 text-slate-500 uppercase font-bold">
                        <tr>
                            <th class="px-6 py-3">Seller Store</th>
                            <th class="px-6 py-3">Listings</th>
                            <th class="px-6 py-3">Total Sales</th>
                            <th class="px-6 py-3">Platform Fees Generated</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 font-medium">
                        @forelse($sellerSales as $s)
                            <tr class="hover:bg-slate-50/50">
                                <td class="px-6 py-3.5">
                                    <div class="font-bold text-slate-900">{{ $s->store_name ?? $s->name }}</div>
                                    <div class="text-[10px] text-slate-400">{{ $s->email }} &bull; {{ number_format($s->commission_rate, 1) }}% fee</div>
                                </td>
                                <td class="px-6 py-3.5 font-bold text-slate-700">{{ $s->products_count }}</td>
                                <td class="px-6 py-3.5 font-black text-indigo-600">৳{{ number_format($s->total_sales ?? 0, 2) }}</td>
                                <td class="px-6 py-3.5 font-bold text-emerald-600">৳{{ number_format($s->total_fees ?? 0, 2) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-6 text-center text-slate-400">No seller activity yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Section 4.18 Item 14: Best-Selling Products -->
        <div class="bg-white rounded-3xl border border-slate-200 shadow-xs overflow-hidden">
            <div class="p-6 border-b border-slate-100 flex items-center justify-between">
                <div>
                    <h3 class="text-base font-extrabold text-slate-900">14. Best-Selling Products</h3>
                    <p class="text-xs text-slate-500">Highest unit volume products sold on the platform</p>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-slate-50 text-slate-500 uppercase font-bold">
                        <tr>
                            <th class="px-6 py-3">Product Name</th>
                            <th class="px-6 py-3 text-center">Units Sold</th>
                            <th class="px-6 py-3 text-right">Gross Revenue</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 font-medium">
                        @forelse($bestSellingProducts as $bp)
                            <tr class="hover:bg-slate-50/50">
                                <td class="px-6 py-3.5 font-bold text-slate-800">
                                    {{ $bp->product_name }}
                                </td>
                                <td class="px-6 py-3.5 text-center font-black text-slate-900">
                                    {{ $bp->total_qty }} units
                                </td>
                                <td class="px-6 py-3.5 text-right font-black text-indigo-600">
                                    ৳{{ number_format($bp->total_revenue, 2) }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="px-6 py-6 text-center text-slate-400">No product sales yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Recent Platform Orders -->
    <div class="bg-white rounded-3xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="p-6 border-b border-slate-100 flex items-center justify-between">
            <h3 class="text-base font-extrabold text-slate-900">Recent Platform Orders</h3>
            <a href="{{ route('admin.orders') }}" class="h-9 px-3.5 rounded-xl bg-slate-100 hover:bg-indigo-50 text-slate-700 hover:text-indigo-600 border border-slate-200/80 hover:border-indigo-200 text-xs font-bold transition-all flex items-center gap-1.5 shadow-2xs group">
                <span>View All Orders</span>
                <svg class="w-3.5 h-3.5 text-slate-400 group-hover:text-indigo-600 group-hover:translate-x-0.5 transition-all" fill="none" viewBox="0 0 24 24" stroke-width="2.3" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                </svg>
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 text-slate-500 uppercase font-bold">
                    <tr>
                        <th class="px-6 py-3">Order Number</th>
                        <th class="px-6 py-3">Customer</th>
                        <th class="px-6 py-3">Date</th>
                        <th class="px-6 py-3">Total Amount</th>
                        <th class="px-6 py-3">Payment Method</th>
                        <th class="px-6 py-3">Order Status</th>
                        <th class="px-6 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium">
                    @forelse($recentOrders as $ro)
                        <tr class="hover:bg-slate-50/50">
                            <td class="px-6 py-3.5 font-bold text-slate-900">#{{ $ro->order_number }}</td>
                            <td class="px-6 py-3.5 text-slate-700">{{ $ro->customer_name }}</td>
                            <td class="px-6 py-3.5 text-slate-500">{{ $ro->created_at->format('M d, Y') }}</td>
                            <td class="px-6 py-3.5 font-black text-indigo-600">৳{{ number_format($ro->total_amount, 2) }}</td>
                            <td class="px-6 py-3.5 uppercase font-bold text-slate-700">{{ $ro->payment_method }}</td>
                            <td class="px-6 py-3.5">
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase bg-slate-100 text-slate-700">
                                    {{ $ro->order_status }}
                                </span>
                            </td>
                            <td class="px-6 py-3.5 text-right">
                                <a href="{{ route('admin.orders.show', $ro) }}" class="px-3 py-1 rounded-lg bg-indigo-50 hover:bg-indigo-100 text-indigo-700 font-bold">
                                    Manage
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-6 text-center text-slate-400">No orders placed yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
