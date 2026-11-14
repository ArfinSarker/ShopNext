@extends('layouts.app')

@section('title', 'Seller Dashboard - ' . ($seller->store_name ?? 'ShopNext Merchant'))

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    
    <!-- Seller Header -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-6 mb-8 rounded-3xl p-6 sm:p-8 text-white bg-slate-900 border border-slate-800 shadow-xl">
        <div>
            <div class="flex items-center gap-2 mb-2">
                <span class="px-3 py-1 rounded-full text-xs font-black uppercase tracking-wider bg-indigo-950 text-indigo-400 border border-indigo-800">
                    Seller Merchant Center
                </span>
                <span class="px-3 py-1 rounded-full text-xs font-black uppercase tracking-wider bg-emerald-950 text-emerald-400 border border-emerald-800">
                    {{ $seller->status === 'active' ? '● Verified & Active' : ucfirst($seller->status) }}
                </span>
                <span class="px-3 py-1 rounded-full text-xs font-black uppercase tracking-wider bg-purple-950 text-purple-400 border border-purple-800">
                    Platform Fee: {{ number_format($seller->commission_rate, 1) }}%
                </span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-black font-display tracking-tight text-white">
                {{ $seller->store_name ?? $seller->name }}
            </h1>
            <p class="text-xs sm:text-sm text-slate-300 mt-1 max-w-xl">
                {{ $seller->store_description ?? 'Manage store inventory, process orders, track platform fees, and analyze estimated profit/loss.' }}
            </p>
        </div>

        <!-- Action Links -->
        <div class="flex flex-wrap items-center gap-2 shrink-0">
            <a href="{{ route('seller.orders') }}" class="px-4 py-2.5 rounded-2xl bg-indigo-600 hover:bg-indigo-700 text-white font-extrabold text-xs shadow-sm transition">
                📦 Manage Orders
            </a>
            <a href="{{ route('seller.products.create') }}" class="px-4 py-2.5 rounded-2xl bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold text-xs shadow-sm transition">
                + Add Product
            </a>
            <a href="{{ route('seller.commissions') }}" class="px-4 py-2.5 rounded-2xl bg-slate-800 hover:bg-slate-700 text-slate-200 font-bold text-xs border border-slate-700 transition">
                Platform Fees
            </a>
            <a href="{{ route('seller.store') }}" class="px-4 py-2.5 rounded-2xl bg-slate-800 hover:bg-slate-700 text-slate-200 font-bold text-xs border border-slate-700 transition">
                ⚙️ Store Settings
            </a>
        </div>
    </div>

    <!-- Financial & Sales Analytics (Section 4.17 & 4.20) -->
    <div class="mb-8">
        <h2 class="text-sm font-extrabold text-slate-400 uppercase tracking-wider mb-4">
            Sales & Financial Performance (Real-time Analytics)
        </h2>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <!-- Daily Sales -->
            <div class="bg-white rounded-3xl p-5 border border-slate-200 shadow-xs">
                <span class="text-xs font-bold text-slate-500 uppercase tracking-wider">Today's Sales</span>
                <div class="text-2xl font-black text-slate-900 mt-1">৳{{ number_format($dailySales, 2) }}</div>
                <span class="text-[11px] text-emerald-600 font-semibold">Active billing period</span>
            </div>

            <!-- Monthly Sales Revenue -->
            <div class="bg-white rounded-3xl p-5 border border-slate-200 shadow-xs">
                <span class="text-xs font-bold text-slate-500 uppercase tracking-wider">Monthly Sales Revenue</span>
                <div class="text-2xl font-black text-indigo-600 mt-1">৳{{ number_format($monthlySales, 2) }}</div>
                <span class="text-[11px] text-slate-400">Total gross customer orders</span>
            </div>

            <!-- Platform Fees / Commissions (Section 4.3 & 4.17) -->
            <div class="bg-white rounded-3xl p-5 border border-slate-200 shadow-xs">
                <span class="text-xs font-bold text-slate-500 uppercase tracking-wider">Platform Fee ({{ number_format($seller->commission_rate, 0) }}%)</span>
                <div class="text-2xl font-black text-rose-600 mt-1">৳{{ number_format($monthlyPlatformFees, 2) }}</div>
                <span class="text-[11px] text-slate-400">Paid to platform admin</span>
            </div>

            <!-- Estimated Profit / Loss (Section 4.17) -->
            <!-- Profit = Monthly Net Revenue - Total Product Cost -->
            <div class="bg-white rounded-3xl p-5 border border-slate-200 shadow-xs">
                <span class="text-xs font-bold text-slate-500 uppercase tracking-wider">Estimated Profit / Loss</span>
                <div class="text-2xl font-black {{ $monthlyEstimatedProfit >= 0 ? 'text-emerald-600' : 'text-rose-600' }} mt-1">
                    {{ $monthlyEstimatedProfit >= 0 ? '+' : '' }}৳{{ number_format($monthlyEstimatedProfit, 2) }}
                </div>
                <span class="text-[11px] text-slate-500 font-medium">Net after costs & fees</span>
            </div>
        </div>
    </div>

    <!-- Inventory Overview (Section 4.13) -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-8">
        <div class="bg-white rounded-2xl p-4 border border-slate-200 flex items-center justify-between">
            <div>
                <span class="text-xs font-bold text-slate-500">Total Product Listings</span>
                <div class="text-xl font-black text-slate-900">{{ $totalListings }} Items ({{ $activeListings }} Active)</div>
            </div>
            <span class="text-2xl">🏷️</span>
        </div>

        <div class="bg-white rounded-2xl p-4 border border-slate-200 flex items-center justify-between">
            <div>
                <span class="text-xs font-bold text-slate-500">Warehouse Stock</span>
                <div class="text-xl font-black text-slate-900">{{ $totalStock }} Total Units</div>
            </div>
            <span class="text-2xl">📦</span>
        </div>

        <div class="bg-white rounded-2xl p-4 border border-slate-200 flex items-center justify-between">
            <div>
                <span class="text-xs font-bold text-slate-500">Low Stock Alert (< 5 units)</span>
                <div class="text-xl font-black {{ $lowStockCount > 0 ? 'text-amber-600' : 'text-slate-900' }}">{{ $lowStockCount }} Products</div>
            </div>
            <span class="text-2xl">⚠️</span>
        </div>
    </div>

    <!-- Recent Orders Involving Seller -->
    <div class="bg-white rounded-3xl border border-slate-200 shadow-xs overflow-hidden mb-8">
        <div class="p-6 border-b border-slate-100 flex items-center justify-between">
            <div>
                <h3 class="text-base font-extrabold text-slate-900">Recent Customer Orders</h3>
                <p class="text-xs text-slate-500 mt-0.5">Orders containing items from your store</p>
            </div>
            <a href="{{ route('seller.orders') }}" class="h-9 px-3.5 rounded-xl bg-slate-100 hover:bg-indigo-50 text-slate-700 hover:text-indigo-600 border border-slate-200/80 hover:border-indigo-200 text-xs font-bold transition-all flex items-center gap-1.5 shadow-2xs group">
                <span>View All Orders</span>
                <svg class="w-3.5 h-3.5 text-slate-400 group-hover:text-indigo-600 group-hover:translate-x-0.5 transition-all" fill="none" viewBox="0 0 24 24" stroke-width="2.3" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                </svg>
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 text-slate-500 uppercase tracking-wider font-bold">
                    <tr>
                        <th class="px-6 py-3">Order Number</th>
                        <th class="px-6 py-3">Product Ordered</th>
                        <th class="px-6 py-3">Qty &amp; Size</th>
                        <th class="px-6 py-3">Sale Amount</th>
                        <th class="px-6 py-3">Commission ({{ number_format($seller->commission_rate, 0) }}%)</th>
                        <th class="px-6 py-3">Net Earning</th>
                        <th class="px-6 py-3">Status</th>
                        <th class="px-6 py-3 text-right">Update Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium">
                    @forelse($recentOrderItems as $item)
                        <tr class="hover:bg-slate-50/50">
                            <td class="px-6 py-4 font-bold text-slate-900">
                                #{{ $item->order->order_number ?? 'N/A' }}
                                <div class="text-[10px] text-slate-400 font-normal">{{ $item->created_at->format('M d, Y') }}</div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="font-bold text-slate-800">{{ $item->product_name }}</div>
                            </td>
                            <td class="px-6 py-4 text-slate-600">
                                {{ $item->quantity }} @if($item->selected_size) &bull; <span class="bg-slate-100 px-1.5 py-0.5 rounded font-semibold">{{ $item->selected_size }}</span> @endif
                            </td>
                            <td class="px-6 py-4 font-bold text-slate-900">
                                ৳{{ number_format($item->subtotal, 2) }}
                            </td>
                            <td class="px-6 py-4 text-rose-600 font-bold">
                                -৳{{ number_format($item->commission_fee, 2) }}
                            </td>
                            <td class="px-6 py-4 font-black text-emerald-600">
                                ৳{{ number_format($item->seller_earning, 2) }}
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider bg-slate-100 text-slate-700">
                                    {{ $item->order->order_status ?? 'pending' }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right">
                                @if($item->order && $item->order->order_status !== 'delivered' && $item->order->order_status !== 'cancelled')
                                    <form action="{{ route('seller.orders.status', $item->order) }}" method="POST" class="inline-flex items-center gap-1">
                                        @csrf
                                        <select name="order_status" class="text-[11px] rounded-lg border border-slate-300 py-1 px-1 bg-white">
                                            <option value="processing" {{ $item->order->order_status === 'processing' ? 'selected' : '' }}>Processing</option>
                                            <option value="shipped" {{ $item->order->order_status === 'shipped' ? 'selected' : '' }}>Shipped</option>
                                            <option value="delivered" {{ $item->order->order_status === 'delivered' ? 'selected' : '' }}>Delivered</option>
                                        </select>
                                        <button type="submit" class="px-2.5 py-1 rounded-lg bg-indigo-600 text-white font-bold text-[10px] hover:bg-indigo-700">
                                            Update
                                        </button>
                                    </form>
                                @else
                                    <span class="text-[10px] text-slate-400">Completed</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-6 py-8 text-center text-slate-400">
                                No customer orders yet.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Seller Products Inventory Table -->
    <div class="bg-white rounded-3xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="p-6 border-b border-slate-100 flex items-center justify-between">
            <div>
                <h3 class="text-base font-extrabold text-slate-900">Your Product Catalog</h3>
                <p class="text-xs text-slate-500 mt-0.5">Manage stock, specifications, and prices</p>
            </div>
            <a href="{{ route('seller.products.create') }}" class="px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs transition">
                + Add Product
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 text-slate-500 uppercase tracking-wider font-bold">
                    <tr>
                        <th class="px-6 py-3">Product Name</th>
                        <th class="px-6 py-3">Category</th>
                        <th class="px-6 py-3">Price</th>
                        <th class="px-6 py-3">Cost Price</th>
                        <th class="px-6 py-3">Est. Margin / Item</th>
                        <th class="px-6 py-3">Stock Units</th>
                        <th class="px-6 py-3">Status</th>
                        <th class="px-6 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium">
                    @forelse($sellerProducts as $prod)
                        <tr class="hover:bg-slate-50/50">
                            <td class="px-6 py-3.5 flex items-center gap-3">
                                <img src="{{ $prod->image_url ?: 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=100' }}" class="w-10 h-10 rounded-lg object-cover bg-slate-100">
                                <div>
                                    <a href="{{ route('products.show', $prod) }}" class="font-bold text-slate-900 hover:text-indigo-600">{{ $prod->name }}</a>
                                    <div class="text-[10px] text-slate-400">SKU: {{ $prod->sku }}</div>
                                </div>
                            </td>
                            <td class="px-6 py-3.5 text-slate-600 font-semibold">{{ $prod->category }}</td>
                            <td class="px-6 py-3.5 font-bold text-slate-900">৳{{ number_format($prod->price, 2) }}</td>
                            <td class="px-6 py-3.5 text-slate-500">৳{{ number_format($prod->cost_price, 2) }}</td>
                            <td class="px-6 py-3.5 font-bold text-emerald-600">
                                ৳{{ number_format($prod->price - ($prod->price * ($seller->commission_rate/100)) - $prod->cost_price, 2) }}
                            </td>
                            <td class="px-6 py-3.5 font-semibold">
                                @if($prod->stock > 5)
                                    <span class="text-emerald-600">● {{ $prod->stock }}</span>
                                @elseif($prod->stock > 0)
                                    <span class="text-amber-600">⚠️ {{ $prod->stock }}</span>
                                @else
                                    <span class="text-rose-600">Out of Stock</span>
                                @endif
                            </td>
                            <td class="px-6 py-3.5">
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase {{ $prod->status === 'active' ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-600' }}">
                                    {{ $prod->status }}
                                </span>
                            </td>
                            <td class="px-6 py-3.5 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('seller.products.edit', $prod) }}" class="px-2.5 py-1 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold">Edit</a>
                                    <form action="{{ route('seller.products.destroy', $prod) }}" method="POST" onsubmit="return confirm('Delete this product?');" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-2.5 py-1 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-600 font-bold">✕</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-6 py-8 text-center text-slate-400">No products added yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
