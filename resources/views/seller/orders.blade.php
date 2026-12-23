@extends('layouts.app')

@section('title', 'Seller Orders - ShopNext')

@section('content')
<div class="w-full">

    <!-- Unified Seller Navigation Hub -->
    @include('partials.seller-nav')

    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-2xl sm:text-3xl font-black text-slate-900 font-display">Manage Customer Orders</h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">Review orders containing your items and update delivery stages</p>
        </div>
    </div>

    @if($orders->isEmpty())
        <div class="bg-white rounded-3xl p-12 text-center border border-slate-200 shadow-sm max-w-md mx-auto">
            <div class="text-4xl mb-3">📦</div>
            <h3 class="text-base font-bold text-slate-900 mb-1">No Orders Yet</h3>
            <p class="text-xs text-slate-500">Orders placed by customers for your store will appear here.</p>
        </div>
    @else
        <div class="bg-white rounded-3xl border border-slate-200 shadow-xs overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-slate-50/80 text-slate-500 uppercase tracking-wider font-extrabold text-[11px] border-b border-slate-100">
                        <tr>
                            <th class="px-5 py-3.5">Order &amp; Customer</th>
                            <th class="px-5 py-3.5">Package Items</th>
                            <th class="px-5 py-3.5">Shipping Destination</th>
                            <th class="px-5 py-3.5">Net Payout</th>
                            <th class="px-5 py-3.5">Status</th>
                            <th class="px-5 py-3.5 text-right">Update Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 font-medium text-slate-700">
                        @foreach($orders as $order)
                            @php
                                $sellerItems = $order->items->where('seller_id', $seller->id);
                                $orderGross = $sellerItems->sum('subtotal');
                                $orderFee = $sellerItems->sum('commission_fee');
                                $orderEarning = $sellerItems->sum('seller_earning');
                            @endphp
                            <tr class="hover:bg-slate-50/60 transition-colors">
                                <td class="px-5 py-3.5 align-top whitespace-nowrap">
                                    <span class="font-extrabold text-slate-900 block font-mono text-xs">#{{ $order->order_number }}</span>
                                    <div class="font-bold text-slate-700 mt-0.5">{{ $order->customer_name }}</div>
                                    <div class="text-[10px] text-slate-400 font-medium flex items-center gap-1 mt-0.5">
                                        <span>{{ $order->created_at->format('M d, Y') }}</span>
                                        <span>&bull;</span>
                                        <span>{{ $order->created_at->format('h:i A') }}</span>
                                    </div>
                                </td>
                                <td class="px-5 py-3.5 align-top">
                                    <div class="space-y-1.5">
                                        @foreach($sellerItems as $item)
                                            @php
                                                $productUrl = $item->product ? route('products.show', $item->product) : '#';
                                            @endphp
                                            <div class="flex items-start gap-2">
                                                <span class="font-extrabold text-slate-900 bg-slate-100 px-1.5 py-0.5 rounded text-[10px] border border-slate-200/70 shrink-0">{{ $item->quantity }}x</span>
                                                <div class="min-w-0">
                                                    <a href="{{ $productUrl }}" class="font-bold text-slate-900 hover:text-purple-600 transition leading-snug line-clamp-1 block text-xs">
                                                        {{ $item->product_name }}
                                                    </a>
                                                    <div class="text-[10px] text-slate-400 font-medium flex items-center gap-1">
                                                        @if($item->selected_size)
                                                            <span class="text-purple-700 font-bold bg-purple-50 px-1 rounded border border-purple-200/60 text-[9px]">{{ $item->selected_size }}</span>
                                                        @endif
                                                        <span class="font-mono">SKU: {{ $item->product_sku ?? 'N/A' }}</span>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </td>
                                <td class="px-5 py-3.5 align-top">
                                    <div class="font-bold text-slate-800 text-[11px]">{{ $order->shipping_city ?? '' }} &bull; {{ $order->customer_phone ?? '' }}</div>
                                    <div class="text-[10px] text-slate-400 line-clamp-1 max-w-xs mt-0.5">{{ $order->shipping_address ?? '' }}</div>
                                </td>
                                <td class="px-5 py-3.5 align-top whitespace-nowrap">
                                    <div class="font-black text-emerald-600 tracking-tight tabular-nums text-sm flex items-baseline gap-0.5">
                                        <span class="text-xs font-bold text-emerald-500 select-none">৳</span>
                                        <span>{{ number_format($orderEarning, 2) }}</span>
                                    </div>
                                    <div class="text-[10px] text-slate-400 font-medium mt-0.5">
                                        Sale: ৳{{ number_format($orderGross, 2) }} &bull; Fee: -৳{{ number_format($orderFee, 2) }}
                                    </div>
                                </td>
                                <td class="px-5 py-3.5 align-top whitespace-nowrap">
                                    @php
                                        $orderStatus = $order->order_status ?? 'pending';
                                        $statusPill = match($orderStatus) {
                                            'pending' => 'bg-amber-50 text-amber-700 border border-amber-200',
                                            'confirmed' => 'bg-blue-50 text-blue-700 border border-blue-200',
                                            'processing' => 'bg-indigo-50 text-indigo-700 border border-indigo-200',
                                            'shipped' => 'bg-purple-50 text-purple-700 border border-purple-200',
                                            'delivered' => 'bg-emerald-50 text-emerald-700 border border-emerald-200',
                                            'cancelled' => 'bg-rose-50 text-rose-700 border border-rose-200',
                                            default => 'bg-slate-100 text-slate-700 border border-slate-200',
                                        };
                                    @endphp
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-black uppercase tracking-wider {{ $statusPill }}">
                                        <span>{{ str_replace('_', ' ', $orderStatus) }}</span>
                                    </span>
                                </td>
                                <td class="px-5 py-3.5 text-right align-top whitespace-nowrap">
                                    @if($order->order_status !== 'delivered' && $order->order_status !== 'cancelled')
                                        <form action="{{ route('seller.orders.status', $order) }}" method="POST" class="inline-flex items-center justify-end gap-1.5">
                                            @csrf
                                            <select name="order_status" class="text-xs rounded-xl border border-slate-200 py-1 px-2 bg-white font-semibold text-slate-700 focus:border-purple-600 outline-none shadow-2xs">
                                                <option value="processing" {{ $order->order_status === 'processing' ? 'selected' : '' }}>Processing</option>
                                                <option value="shipped" {{ $order->order_status === 'shipped' ? 'selected' : '' }}>Shipped</option>
                                                <option value="delivered" {{ $order->order_status === 'delivered' ? 'selected' : '' }}>Delivered</option>
                                            </select>
                                            <button type="submit" class="h-7 px-2.5 rounded-lg bg-purple-600 hover:bg-purple-700 text-white font-bold text-[11px] shadow-2xs transition active:scale-95 cursor-pointer">
                                                Update
                                            </button>
                                        </form>
                                    @elseif(in_array($order->order_status, ['cancelled', 'returned_refunded']))
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-rose-50 text-rose-700 border border-rose-200/80 text-[11px] font-bold">
                                            <svg class="w-3.5 h-3.5 text-rose-500 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2.4" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                            </svg>
                                            <span>{{ $order->order_status === 'returned_refunded' ? 'Returned' : 'Cancelled' }}</span>
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-emerald-50 text-emerald-700 border border-emerald-200/80 text-[11px] font-bold">
                                            <svg class="w-3.5 h-3.5 text-emerald-500 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                                            <span>Delivered</span>
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="p-4 border-t border-slate-100">
                {{ $orders->links() }}
            </div>
        </div>
    @endif
</div>
@endsection
