@extends('layouts.app')

@section('title', 'Seller Orders - ShopNext')

@section('content')
<div class="w-full">
    <div class="flex items-center justify-between mb-8">
        <div>
            <div class="text-xs font-bold text-slate-500 mb-1">
                <a href="{{ route('seller.dashboard') }}" class="hover:text-indigo-600"><svg class="w-4 h-4 inline-block mr-1 -mt-0.5" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" /></svg>Back to Seller Dashboard</a>
            </div>
            <h1 class="text-2xl sm:text-3xl font-black text-slate-900 font-display">Manage Customer Orders</h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">Review orders containing your items and update delivery stages</p>
        </div>
    </div>

    @if($orderItems->isEmpty())
        <div class="bg-white rounded-3xl p-12 text-center border border-slate-200 shadow-sm max-w-md mx-auto">
            <div class="text-4xl mb-3">📦</div>
            <h3 class="text-base font-bold text-slate-900 mb-1">No Orders Yet</h3>
            <p class="text-xs text-slate-500">Orders placed by customers for your store will appear here.</p>
        </div>
    @else
        <div class="bg-white rounded-3xl border border-slate-200 shadow-xs overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs min-w-[950px]">
                    <thead class="bg-slate-50/80 text-slate-500 uppercase tracking-wider font-extrabold text-[11px] border-b border-slate-100">
                        <tr>
                            <th class="px-6 py-4">Order ID &amp; Date</th>
                            <th class="px-6 py-4">Customer Details</th>
                            <th class="px-6 py-4">Product &amp; Size</th>
                            <th class="px-6 py-4">Quantity</th>
                            <th class="px-6 py-4">Item Subtotal</th>
                            <th class="px-6 py-4">Commission Fee</th>
                            <th class="px-6 py-4">Your Earning</th>
                            <th class="px-6 py-4">Order Status</th>
                            <th class="px-6 py-4 text-right">Update Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 font-medium text-slate-700">
                        @foreach($orderItems as $item)
                            <tr class="hover:bg-slate-50/60 transition-colors">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="font-extrabold text-slate-900 block font-mono text-xs">#{{ $item->order->order_number ?? 'N/A' }}</span>
                                    <div class="text-[11px] text-slate-400 font-medium flex items-center gap-1 mt-0.5">
                                        <span>{{ $item->created_at->format('M d, Y') }}</span>
                                        <span>&bull;</span>
                                        <span>{{ $item->created_at->format('h:i A') }}</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 min-w-[180px]">
                                    <div class="font-bold text-slate-900">{{ $item->order->customer_name ?? 'Customer' }}</div>
                                    <div class="text-[11px] text-slate-500 mt-0.5">{{ $item->order->shipping_city ?? '' }} &bull; {{ $item->order->customer_phone ?? '' }}</div>
                                    <div class="text-[10px] text-slate-400 max-w-xs truncate mt-0.5">{{ $item->order->shipping_address ?? '' }}</div>
                                </td>
                                <td class="px-6 py-4 min-w-[180px]">
                                    <div class="font-bold text-slate-900 line-clamp-1">{{ $item->product_name }}</div>
                                    @if($item->selected_size)
                                        <span class="inline-block mt-1 px-2 py-0.5 rounded-md bg-purple-50 text-purple-700 border border-purple-200 text-[10px] font-bold">Size: {{ $item->selected_size }}</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="font-extrabold text-slate-900 bg-slate-100 px-2.5 py-1 rounded-lg border border-slate-200/70">{{ $item->quantity }} pcs</span>
                                </td>
                                <td class="px-6 py-4 font-black text-slate-900 tracking-tight tabular-nums whitespace-nowrap">
                                    <span class="text-xs font-bold text-slate-400 select-none mr-0.5">৳</span>{{ number_format($item->subtotal, 2) }}
                                </td>
                                <td class="px-6 py-4 text-rose-600 font-bold tracking-tight tabular-nums whitespace-nowrap">
                                    -<span class="text-xs font-bold select-none mr-0.5">৳</span>{{ number_format($item->commission_fee, 2) }} <span class="text-[10px] text-slate-400 font-medium">({{ number_format($item->commission_rate, 0) }}%)</span>
                                </td>
                                <td class="px-6 py-4 font-black text-emerald-600 tracking-tight tabular-nums whitespace-nowrap">
                                    <span class="text-xs font-bold select-none mr-0.5">৳</span>{{ number_format($item->seller_earning, 2) }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @php
                                        $orderStatus = $item->order->order_status ?? 'pending';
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
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-wider {{ $statusPill }}">
                                        <span>{{ str_replace('_', ' ', $orderStatus) }}</span>
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-right whitespace-nowrap">
                                    @if($item->order && $item->order->order_status !== 'delivered' && $item->order->order_status !== 'cancelled')
                                        <form action="{{ route('seller.orders.status', $item->order) }}" method="POST" class="inline-flex items-center justify-end gap-1.5">
                                            @csrf
                                            <select name="order_status" class="text-xs rounded-xl border border-slate-200 py-1.5 px-2.5 bg-white font-semibold text-slate-700 focus:border-purple-600 outline-none shadow-2xs">
                                                <option value="processing" {{ $item->order->order_status === 'processing' ? 'selected' : '' }}>Processing</option>
                                                <option value="shipped" {{ $item->order->order_status === 'shipped' ? 'selected' : '' }}>Shipped</option>
                                                <option value="delivered" {{ $item->order->order_status === 'delivered' ? 'selected' : '' }}>Delivered</option>
                                            </select>
                                            <button type="submit" class="h-8 px-3 rounded-xl bg-purple-600 hover:bg-purple-700 text-white font-bold text-[11px] shadow-2xs transition active:scale-95 cursor-pointer">
                                                Update
                                            </button>
                                        </form>
                                    @else
                                        <span class="inline-flex items-center gap-1 text-[11px] text-slate-400 font-bold">
                                            <svg class="w-3.5 h-3.5 text-emerald-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                                            <span>Completed</span>
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="p-4 border-t border-slate-100">
                {{ $orderItems->links() }}
            </div>
        </div>
    @endif
</div>
@endsection
