@extends('layouts.app')

@section('title', 'Platform Fees & Revenue - ShopNext Admin')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="flex items-center justify-between mb-8">
        <div>
            <div class="text-xs font-bold text-slate-500 mb-1">
                <a href="{{ route('admin.dashboard') }}" class="hover:text-indigo-600"><svg class="w-4 h-4 inline-block mr-1 -mt-0.5" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" /></svg>Back to Admin Dashboard</a>
            </div>
            <h1 class="text-2xl sm:text-3xl font-black text-slate-900 font-display">Seller Platform Fees &amp; Revenue</h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">Monitor commissions, verify seller earnings, and settle fee payments</p>
        </div>
    </div>

    <!-- Overview Metrics (Section 4.3) -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-8">
        <div class="bg-white rounded-3xl p-6 border border-slate-200 shadow-xs">
            <span class="text-xs font-bold text-slate-500 uppercase tracking-wider">Total Platform Revenue</span>
            <div class="text-2xl font-black text-indigo-600 mt-1">৳{{ number_format($totalFee, 2) }}</div>
            <span class="text-[11px] text-slate-400">Lifetime 5%-7% commissions</span>
        </div>

        <div class="bg-white rounded-3xl p-6 border border-slate-200 shadow-xs">
            <span class="text-xs font-bold text-slate-500 uppercase tracking-wider">Pending Seller Fees</span>
            <div class="text-2xl font-black text-amber-600 mt-1">৳{{ number_format($pendingFee, 2) }}</div>
            <span class="text-[11px] text-slate-400">Awaiting settlement</span>
        </div>

        <div class="bg-white rounded-3xl p-6 border border-slate-200 shadow-xs">
            <span class="text-xs font-bold text-slate-500 uppercase tracking-wider">Completed Fee Payments</span>
            <div class="text-2xl font-black text-emerald-600 mt-1">৳{{ number_format($settledFee, 2) }}</div>
            <span class="text-[11px] text-slate-400">Settled and collected</span>
        </div>
    </div>

    <!-- Commissions Table -->
    <div class="bg-white rounded-3xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 text-slate-500 uppercase tracking-wider font-bold">
                    <tr>
                        <th class="px-6 py-4">Billing Month</th>
                        <th class="px-6 py-4">Seller Store</th>
                        <th class="px-6 py-4">Order ID</th>
                        <th class="px-6 py-4">Sale Amount</th>
                        <th class="px-6 py-4">Fee Rate</th>
                        <th class="px-6 py-4">Platform Fee</th>
                        <th class="px-6 py-4">Seller Earning</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4 text-right">Settlement</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium">
                    @forelse($commissions as $comm)
                        <tr class="hover:bg-slate-50/50">
                            <td class="px-6 py-4 font-bold text-slate-700">
                                {{ $comm->billing_month }}
                            </td>
                            <td class="px-6 py-4">
                                <div class="font-bold text-slate-800">{{ $comm->seller->store_name ?? $comm->seller->name ?? 'N/A' }}</div>
                                <div class="text-[10px] text-slate-400">{{ $comm->seller->email ?? '' }}</div>
                            </td>
                            <td class="px-6 py-4 font-bold text-indigo-600">
                                #{{ $comm->order->order_number ?? 'N/A' }}
                            </td>
                            <td class="px-6 py-4 font-bold text-slate-900">
                                ৳{{ number_format($comm->sale_amount, 2) }}
                            </td>
                            <td class="px-6 py-4 font-bold text-slate-600">
                                {{ number_format($comm->commission_rate, 1) }}%
                            </td>
                            <td class="px-6 py-4 font-black text-rose-600">
                                ৳{{ number_format($comm->commission_amount, 2) }}
                            </td>
                            <td class="px-6 py-4 font-black text-emerald-600">
                                ৳{{ number_format($comm->seller_net_earning, 2) }}
                            </td>
                            <td class="px-6 py-4">
                                @if($comm->status === 'settled')
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider bg-emerald-100 text-emerald-800">
                                        Settled
                                    </span>
                                @else
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider bg-amber-100 text-amber-800">
                                        Pending
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-right">
                                @if($comm->status === 'pending')
                                    <form action="{{ route('admin.commissions.settle', $comm) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="px-3 py-1 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs transition">
                                            Mark Settled
                                        </button>
                                    </form>
                                @else
                                    <span class="text-slate-400 font-bold text-[10px]">Settled ✓</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="px-6 py-8 text-center text-slate-400">
                                No commission records found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t border-slate-100">
            {{ $commissions->links() }}
        </div>
    </div>
</div>
@endsection
