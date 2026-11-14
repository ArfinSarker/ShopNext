@extends('layouts.app')

@section('title', 'Seller Management - ShopNext Admin')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
        <div>
            <div class="text-xs font-bold text-slate-500 mb-1">
                <a href="{{ route('admin.dashboard') }}" class="hover:text-indigo-600"><svg class="w-4 h-4 inline-block mr-1 -mt-0.5" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" /></svg>Back to Admin Dashboard</a>
            </div>
            <h1 class="text-2xl sm:text-3xl font-black text-slate-900 font-display">Seller Partner Management</h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">Approve registrations, configure commission rates, and monitor seller status</p>
        </div>
    </div>

    <!-- Filter & Search Toolbar (Section 4.19) -->
    <div class="bg-white rounded-3xl p-6 border border-slate-200 shadow-xs mb-8">
        <form method="GET" action="{{ route('admin.sellers') }}" class="flex flex-col sm:flex-row items-center gap-4">
            <div class="relative flex-1 w-full">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by seller name, email, or store name..." class="w-full px-4 py-2.5 rounded-2xl bg-slate-50 border border-slate-200 text-sm outline-none focus:ring-2 focus:ring-indigo-500">
            </div>

            <select name="status" onchange="this.form.submit()" class="px-4 py-2.5 rounded-2xl bg-slate-50 border border-slate-200 text-sm font-bold text-slate-700">
                <option value="">All Statuses</option>
                <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending Approval</option>
                <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active / Approved</option>
                <option value="suspended" {{ request('status') === 'suspended' ? 'selected' : '' }}>Suspended</option>
            </select>

            <button type="submit" class="px-5 py-2.5 rounded-2xl bg-indigo-600 hover:bg-indigo-700 text-white font-bold text-xs sm:text-sm transition">
                Search
            </button>
        </form>
    </div>

    <!-- Sellers Table -->
    <div class="bg-white rounded-3xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 text-slate-500 uppercase tracking-wider font-bold">
                    <tr>
                        <th class="px-6 py-4">Seller &amp; Store Name</th>
                        <th class="px-6 py-4">Contact Info</th>
                        <th class="px-6 py-4">Commission Rate</th>
                        <th class="px-6 py-4">Approval Status</th>
                        <th class="px-6 py-4">Account Status</th>
                        <th class="px-6 py-4 text-right">Actions (Section 4.19)</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium">
                    @forelse($sellers as $s)
                        <tr class="hover:bg-slate-50/50">
                            <td class="px-6 py-4">
                                <div class="font-bold text-sm text-slate-900">{{ $s->store_name ?? 'No Store Name' }}</div>
                                <div class="text-xs text-slate-600">{{ $s->name }}</div>
                                <div class="text-[10px] text-slate-400 max-w-xs truncate">{{ $s->store_address ?? 'No address provided' }}</div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-slate-800 font-semibold">{{ $s->email }}</div>
                                <div class="text-slate-500">{{ $s->phone ?? 'N/A' }}</div>
                            </td>
                            <td class="px-6 py-4 font-black text-indigo-600">
                                {{ number_format($s->commission_rate, 1) }}%
                            </td>
                            <td class="px-6 py-4">
                                @if($s->is_approved)
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider bg-emerald-100 text-emerald-800">
                                        Approved
                                    </span>
                                @else
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase tracking-wider bg-amber-100 text-amber-800 animate-pulse">
                                        Pending Approval
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase {{ $s->status === 'active' ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700' }}">
                                    {{ $s->status }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    @if(!$s->is_approved)
                                        <form action="{{ route('admin.sellers.approve', $s) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="px-3 py-1.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs transition">
                                                ✓ Approve
                                            </button>
                                        </form>
                                    @endif

                                    <!-- Status & Commission toggle -->
                                    <form action="{{ route('admin.sellers.status', $s) }}" method="POST" class="inline-flex items-center gap-1.5">
                                        @csrf
                                        <select name="status" class="text-xs rounded-xl border border-slate-300 py-1 px-2 bg-white">
                                            <option value="active" {{ $s->status === 'active' ? 'selected' : '' }}>Active</option>
                                            <option value="suspended" {{ $s->status === 'suspended' ? 'selected' : '' }}>Suspend</option>
                                            <option value="rejected" {{ $s->status === 'rejected' ? 'selected' : '' }}>Reject</option>
                                        </select>
                                        <button type="submit" class="px-2.5 py-1 rounded-xl bg-slate-800 hover:bg-slate-900 text-white font-bold text-xs">
                                            Update
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-8 text-center text-slate-400">
                                No sellers found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t border-slate-100">
            {{ $sellers->links() }}
        </div>
    </div>
</div>
@endsection
