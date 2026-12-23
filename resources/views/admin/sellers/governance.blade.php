@extends('layouts.app')

@section('title', 'Seller KYC & Change Requests - ShopNext Admin')

@section('content')
<div class="w-full">
    @include('partials.admin-nav')

    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl sm:text-3xl font-black text-slate-900 font-display">Seller KYC &amp; Store Change Governance</h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">Review restricted brand/contact change requests, verify seller KYC legal records, and monitor merchant audit trails.</p>
        </div>
        <a href="{{ route('admin.sellers') }}" class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs transition">
            Back to Sellers Directory
        </a>
    </div>

    <!-- 1. Pending & Recent Store Change Requests -->
    <div class="bg-white rounded-3xl border border-slate-200 shadow-2xs p-6 mb-8">
        <h2 class="text-base font-extrabold text-slate-900 mb-4">Protected Store Change Requests (Brand Name / Support / Re-KYC)</h2>
        <div class="space-y-4">
            @forelse($changeRequests as $cr)
                <div class="p-4 rounded-2xl border border-slate-200 bg-slate-50/70 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                    <div class="space-y-1.5 text-xs">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="font-black text-slate-900">{{ $cr->seller->store_name ?? $cr->seller->name }}</span>
                            <span class="px-2 py-0.5 rounded bg-indigo-50 text-indigo-700 border border-indigo-200 font-bold uppercase text-[10px]">
                                {{ str_replace('_', ' ', $cr->request_type) }}
                            </span>
                            <span class="px-2 py-0.5 rounded font-black uppercase text-[10px] {{ $cr->status === 'approved' ? 'bg-emerald-100 text-emerald-700' : ($cr->status === 'rejected' ? 'bg-rose-100 text-rose-700' : 'bg-amber-100 text-amber-700') }}">
                                {{ $cr->status }}
                            </span>
                        </div>
                        <div class="text-slate-600">
                            <strong>Previous:</strong> {{ json_encode($cr->previous_values) }}
                        </div>
                        <div class="text-slate-800">
                            <strong>Requested:</strong> {{ json_encode($cr->payload) }}
                        </div>
                        <div class="text-[11px] text-slate-400">Submitted {{ $cr->created_at->diffForHumans() }}</div>
                    </div>

                    @if($cr->status === 'pending')
                        <div class="flex flex-wrap items-center gap-2 shrink-0">
                            <form action="{{ route('admin.change-requests.review', $cr) }}" method="POST" class="flex items-center gap-2">
                                @csrf
                                <input type="hidden" name="decision" value="approved">
                                <input type="text" name="admin_notes" placeholder="Optional note" class="px-3 py-2 rounded-xl border border-slate-200 bg-white text-xs w-40">
                                <button type="submit" class="px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold text-xs cursor-pointer">
                                    Approve
                                </button>
                            </form>
                            <form action="{{ route('admin.change-requests.review', $cr) }}" method="POST">
                                @csrf
                                <input type="hidden" name="decision" value="rejected">
                                <button type="submit" class="px-4 py-2 rounded-xl bg-rose-600 hover:bg-rose-700 text-white font-extrabold text-xs cursor-pointer">
                                    Reject
                                </button>
                            </form>
                        </div>
                    @endif
                </div>
            @empty
                <p class="text-xs text-slate-400">No store change requests submitted yet.</p>
            @endforelse
        </div>
        <div class="mt-4">{{ $changeRequests->links() }}</div>
    </div>

    <!-- 2. Seller KYC Verification Queue -->
    <div class="bg-white rounded-3xl border border-slate-200 shadow-2xs p-6 mb-8">
        <h2 class="text-base font-extrabold text-slate-900 mb-4">Seller Legal &amp; KYC Verification Queue</h2>
        <div class="space-y-4">
            @forelse($kycSubmissions as $seller)
                <div class="p-4 rounded-2xl border border-slate-200 bg-slate-50/70 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                    <div class="flex items-start gap-3.5">
                        @if($seller->store_logo_url)
                            <img src="{{ $seller->store_logo_url }}" alt="{{ $seller->store_name ?? $seller->name }}" class="w-11 h-11 rounded-2xl object-cover shrink-0 border border-slate-200 bg-white">
                        @else
                            <div class="w-11 h-11 rounded-2xl bg-slate-900 text-white flex items-center justify-center font-black text-xs shrink-0">
                                {{ strtoupper(substr($seller->store_name ?: $seller->name, 0, 2)) }}
                            </div>
                        @endif
                        <div class="space-y-1 text-xs">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="font-black text-slate-900">{{ $seller->store_name ?? $seller->name }}</span>
                            <span class="px-2 py-0.5 rounded font-black uppercase text-[10px] {{ $seller->kyc_status === 'verified' ? 'bg-emerald-100 text-emerald-700' : ($seller->kyc_status === 'rejected' ? 'bg-rose-100 text-rose-700' : 'bg-amber-100 text-amber-700') }}">
                                {{ $seller->kyc_status }}
                            </span>
                            <span class="text-slate-500">Type: {{ ucfirst($seller->business_type ?? 'individual') }}</span>
                        </div>
                        <div class="text-slate-700">
                            Legal Name: <strong>{{ $seller->owner_legal_name }}</strong> &bull;
                            NID/Passport: <strong>{{ $seller->nid_or_passport }}</strong> &bull;
                            Trade License: <strong>{{ $seller->trade_license ?: 'N/A' }}</strong> &bull;
                            TIN/BIN: <strong>{{ $seller->tin_bin_vat ?: 'N/A' }}</strong>
                        </div>
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center gap-2 shrink-0">
                        <form action="{{ route('admin.sellers.kyc', $seller) }}" method="POST" class="flex items-center gap-2">
                            @csrf
                            <input type="hidden" name="decision" value="verified">
                            <select name="verification_badge" class="px-3 py-2 rounded-xl border border-slate-200 bg-white text-xs font-bold">
                                <option value="verified" {{ $seller->verification_badge === 'verified' ? 'selected' : '' }}>Verified Seller</option>
                                <option value="flagship" {{ $seller->verification_badge === 'flagship' ? 'selected' : '' }}>Flagship Mall</option>
                                <option value="standard" {{ $seller->verification_badge === 'standard' ? 'selected' : '' }}>Standard</option>
                            </select>
                            <button type="submit" class="px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold text-xs cursor-pointer">
                                Verify &amp; Lock KYC
                            </button>
                        </form>
                        <form action="{{ route('admin.sellers.kyc', $seller) }}" method="POST">
                            @csrf
                            <input type="hidden" name="decision" value="rejected">
                            <button type="submit" class="px-4 py-2 rounded-xl bg-rose-600 hover:bg-rose-700 text-white font-extrabold text-xs cursor-pointer">
                                Reject
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <p class="text-xs text-slate-400">No KYC submissions yet.</p>
            @endforelse
        </div>
        <div class="mt-4">{{ $kycSubmissions->links() }}</div>
    </div>

    <!-- 3. Recent Seller Audit Logs -->
    <div class="bg-white rounded-3xl border border-slate-200 shadow-2xs p-6">
        <h2 class="text-base font-extrabold text-slate-900 mb-4">Merchant Governance Audit Log</h2>
        <div class="space-y-2">
            @forelse($sellerAuditLogs as $log)
                <div class="p-3 rounded-xl bg-slate-50 border border-slate-200 text-xs flex items-center justify-between gap-3">
                    <div>
                        <strong class="text-slate-900">{{ $log->seller->store_name ?? $log->seller->name ?? 'Seller' }}</strong>
                        <span class="text-indigo-600 font-bold mx-1">{{ $log->action }}</span>
                        <span class="text-slate-500">by {{ $log->actor->name ?? 'System' }} (IP: {{ $log->ip_address ?? '-' }})</span>
                    </div>
                    <span class="text-[11px] text-slate-400 shrink-0">{{ $log->created_at?->diffForHumans() }}</span>
                </div>
            @empty
                <p class="text-xs text-slate-400">No seller audit events recorded yet.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
