@extends('layouts.app')

@section('title', 'Seller Orders - ShopNext')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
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
                <table class="w-full text-left text-xs">
                    <thead class="bg-slate-50 text-slate-500 uppercase tracking-wider font-bold">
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
                    <tbody class="divide-y divide-slate-100 font-medium">
                        @foreach($orderItems as $item)
                            <tr class="hover:bg-slate-50/50">
                                <td class="px-6 py-4 font-bold text-slate-900">
                                    #{{ $item->order->order_number ?? 'N/A' }}
                                    <div class="text-[10px] text-slate-400 font-normal">{{ $item->created_at->format('M d, Y h:i A') }}</div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="font-bold text-slate-800">{{ $item->order->customer_name ?? 'Customer' }}</div>
                                    <div class="text-[10px] text-slate-500">{{ $item->order->shipping_city ?? '' }} &bull; {{ $item->order->customer_phone ?? '' }}</div>
                                    <div class="text-[10px] text-slate-400 max-w-xs truncate">{{ $item->order->shipping_address ?? '' }}</div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="font-bold text-slate-800">{{ $item->product_name }}</div>
                                    @if($item->selected_size)
                                        <span class="bg-slate-100 px-1.5 py-0.5 rounded text-[10px] font-semibold text-slate-600">Size: {{ $item->selected_size }}</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 font-bold text-slate-700">
                                    {{ $item->quantity }}
                                </td>
                                <td class="px-6 py-4 font-black text-slate-900">
                                    ৳{{ number_format($item->subtotal, 2) }}
                                </td>
                                <td class="px-6 py-4 text-rose-600 font-bold">
                                    -৳{{ number_format($item->commission_fee, 2) }} ({{ number_format($item->commission_rate, 0) }}%)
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
                                        <form action="{{ route('seller.orders.status', $item->order) }}" method="POST" class="inline-flex items-center gap-1.5">
                                            @csrf
                                            <select name="order_status" class="text-xs rounded-xl border border-slate-300 py-1 px-2 bg-white">
                                                <option value="processing" {{ $item->order->order_status === 'processing' ? 'selected' : '' }}>Processing</option>
                                                <option value="shipped" {{ $item->order->order_status === 'shipped' ? 'selected' : '' }}>Shipped</option>
                                                <option value="delivered" {{ $item->order->order_status === 'delivered' ? 'selected' : '' }}>Delivered</option>
                                            </select>
                                            <button type="submit" class="px-3 py-1 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-bold text-xs transition">
                                                Save
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-slate-400 font-bold text-xs">Completed</span>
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
