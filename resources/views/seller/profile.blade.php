@extends('layouts.app')

@section('title', 'Merchant Profile & Store Governance - ' . ($seller->store_name ?? 'ShopNext'))

@section('content')
<div class="w-full">
    @include('partials.seller-nav')

    @if(session('password_success'))
        <div class="mb-6 p-4 rounded-2xl bg-purple-50 border border-purple-200 text-purple-900 text-xs sm:text-sm font-semibold flex items-center gap-3 shadow-2xs">
            <div class="w-7 h-7 rounded-lg bg-purple-600 text-white flex items-center justify-center shrink-0">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
            <span>{{ session('password_success') }}</span>
        </div>
    @endif

    @if($errors->any())
        <div class="mb-6 p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-900 text-xs font-semibold shadow-2xs">
            <div class="font-extrabold flex items-center gap-2 text-rose-800 mb-1">
                <svg class="w-4 h-4 text-rose-600" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
                </svg>
                <span>Please correct the errors below:</span>
            </div>
            <ul class="list-disc list-inside space-y-0.5 text-rose-700 ml-5">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Seller Identity & Completeness Hero Card -->
    <div class="rounded-3xl bg-gradient-to-r from-slate-900 via-slate-800 to-purple-950 text-white p-6 sm:p-8 shadow-sm border border-slate-800 mb-6 relative overflow-hidden">
        <div class="relative z-10 flex flex-col lg:flex-row lg:items-center justify-between gap-6">
            <div class="flex items-start sm:items-center gap-4">
                @if($seller->store_logo)
                    <img src="{{ asset('storage/' . $seller->store_logo) }}" alt="{{ $seller->store_name }}" class="w-16 h-16 sm:w-20 sm:h-20 rounded-2xl object-cover shrink-0 border-2 border-purple-400 shadow-lg bg-white">
                @else
                    <div class="w-16 h-16 sm:w-20 sm:h-20 rounded-2xl bg-purple-600 text-white font-black text-xl sm:text-2xl flex items-center justify-center shrink-0 shadow-lg border-2 border-purple-400">
                        {{ strtoupper(substr($seller->store_name ?? $seller->name, 0, 2)) }}
                    </div>
                @endif
                <div>
                    <div class="flex flex-wrap items-center gap-2 mb-1.5">
                        @php
                            $badgeLabel = match($seller->verification_badge) {
                                'flagship' => 'Flagship Mall',
                                'verified' => 'Verified Seller',
                                default => 'Standard Store',
                            };
                            $kycPill = match($seller->kyc_status) {
                                'verified' => 'bg-emerald-500/20 text-emerald-300 border-emerald-500/30',
                                'pending' => 'bg-amber-500/20 text-amber-300 border-amber-500/30',
                                'rejected' => 'bg-rose-500/20 text-rose-300 border-rose-500/30',
                                default => 'bg-slate-500/20 text-slate-300 border-slate-500/30',
                            };
                        @endphp
                        <span class="px-2.5 py-0.5 rounded-lg text-[10px] font-black uppercase tracking-wider bg-purple-500/20 text-purple-300 border border-purple-500/30">
                            {{ $badgeLabel }}
                        </span>
                        <span class="px-2.5 py-0.5 rounded-lg text-[10px] font-black uppercase tracking-wider border {{ $kycPill }}">
                            KYC: {{ ucfirst($seller->kyc_status ?? 'unverified') }}
                        </span>
                        @if($seller->is_vacation_mode)
                            <span class="px-2.5 py-0.5 rounded-lg text-[10px] font-black uppercase tracking-wider bg-amber-500/25 text-amber-200 border border-amber-400/40">
                                Vacation Mode ON
                            </span>
                        @endif
                    </div>

                    <h1 class="text-2xl sm:text-3xl font-black text-white font-display tracking-tight">
                        {{ $seller->store_name ?? 'My Retail Store' }}
                    </h1>
                    <p class="text-xs text-slate-300 mt-1">
                        Slug: <span class="font-mono text-indigo-300">/stores/{{ $seller->store_slug ?? 'pending' }}</span> &bull; Commission Tier: <strong class="text-white">{{ $commissionRate }}%</strong>
                    </p>
                </div>
            </div>

            <!-- Profile Completeness & KPI Summary -->
            <div class="w-full lg:w-80 bg-white/10 backdrop-blur-md rounded-2xl p-4 border border-white/15">
                <div class="flex items-center justify-between text-xs font-bold mb-1.5">
                    <span class="text-slate-200">Store Completeness</span>
                    <span class="{{ $completeness['score'] >= 80 ? 'text-emerald-300' : 'text-amber-300' }} font-black">{{ $completeness['score'] }}%</span>
                </div>
                <div class="w-full h-2 rounded-full bg-slate-900/60 overflow-hidden mb-2">
                    <div class="h-full rounded-full {{ $completeness['score'] >= 80 ? 'bg-emerald-400' : 'bg-amber-400' }}" style="width: {{ $completeness['score'] }}%"></div>
                </div>
                @if(!empty($completeness['missing']))
                    <p class="text-[11px] text-slate-300 leading-snug">
                        Missing: {{ implode(', ', array_slice($completeness['missing'], 0, 3)) }}@if(count($completeness['missing']) > 3) +{{ count($completeness['missing']) - 3 }} more @endif
                    </p>
                @else
                    <p class="text-[11px] text-emerald-300 font-bold">All merchant compliance &amp; store fields complete.</p>
                @endif
            </div>
        </div>
    </div>

    <!-- 5-Tab Section Switcher (Full-Width Segmented Bar) -->
    <div class="bg-white rounded-2xl sm:rounded-3xl p-1.5 border border-slate-200 shadow-2xs mb-6 w-full" id="sellerProfileTabs">
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-1.5 w-full">
            <button type="button" onclick="switchSellerTab('branding')" data-tab="branding" class="seller-tab-btn h-10 px-3 rounded-xl sm:rounded-2xl text-xs font-extrabold border flex items-center justify-center gap-1.5 bg-indigo-600 text-white border-indigo-600 shadow-xs cursor-pointer transition focus:outline-none">
                <span>1. Store &amp; Brand</span>
            </button>
            <button type="button" onclick="switchSellerTab('kyc')" data-tab="kyc" class="seller-tab-btn h-10 px-3 rounded-xl sm:rounded-2xl text-xs font-bold border flex items-center justify-center gap-1.5 bg-slate-50 text-slate-700 border-slate-200/80 hover:border-indigo-300 cursor-pointer transition focus:outline-none">
                <span>2. Business &amp; KYC</span>
            </button>
            <button type="button" onclick="switchSellerTab('fulfillment')" data-tab="fulfillment" class="seller-tab-btn h-10 px-3 rounded-xl sm:rounded-2xl text-xs font-bold border flex items-center justify-center gap-1.5 bg-slate-50 text-slate-700 border-slate-200/80 hover:border-indigo-300 cursor-pointer transition focus:outline-none">
                <span>3. Warehouse &amp; Delivery</span>
            </button>
            <button type="button" onclick="switchSellerTab('payout')" data-tab="payout" class="seller-tab-btn h-10 px-3 rounded-xl sm:rounded-2xl text-xs font-bold border flex items-center justify-center gap-1.5 bg-slate-50 text-slate-700 border-slate-200/80 hover:border-indigo-300 cursor-pointer transition focus:outline-none">
                <span>4. Payout &amp; Bank</span>
            </button>
            <button type="button" onclick="switchSellerTab('security')" data-tab="security" class="seller-tab-btn h-10 px-3 rounded-xl sm:rounded-2xl text-xs font-bold border flex items-center justify-center gap-1.5 bg-slate-50 text-slate-700 border-slate-200/80 hover:border-indigo-300 cursor-pointer transition focus:outline-none col-span-2 sm:col-span-1">
                <span>5. Security &amp; Audit Log</span>
            </button>
        </div>
    </div>

    <!-- TAB 1: STORE & BRAND PROFILE (Editable + Approval-Required + Read-Only) -->
    <div id="tab-panel-branding" class="seller-tab-panel space-y-6">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Editable Branding Form -->
            <div class="lg:col-span-2 bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-2xs">
                <div class="flex items-center justify-between gap-2 pb-4 mb-5 border-b border-slate-100">
                    <div>
                        <h2 class="text-base font-extrabold text-slate-900">Editable Storefront &amp; Branding</h2>
                        <p class="text-xs text-slate-500">Changes here apply immediately to your customer-facing store.</p>
                    </div>
                    <span class="px-2.5 py-1 rounded-lg text-[10px] font-black uppercase bg-emerald-50 text-emerald-700 border border-emerald-200">Editable</span>
                </div>

                <form action="{{ route('seller.profile.branding') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1.5">Store Logo (PNG/JPG/WEBP, max 2MB)</label>
                            <input type="file" name="store_logo" accept="image/*" class="block w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 cursor-pointer">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1.5">Store Banner / Cover (max 4MB)</label>
                            <input type="file" name="store_banner" accept="image/*" class="block w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 cursor-pointer">
                        </div>
                        <div class="sm:col-span-2">
                            <label class="block text-xs font-bold text-slate-700 mb-1.5">Short Bio / Tagline</label>
                            <input type="text" name="store_tagline" value="{{ old('store_tagline', $seller->store_tagline) }}" placeholder="e.g. Official Authentic Tech & Warranty Hub" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm outline-none focus:ring-2 focus:ring-indigo-500">
                        </div>
                        <div class="sm:col-span-2">
                            <label class="block text-xs font-bold text-slate-700 mb-1.5">About Us / Store Description</label>
                            <textarea name="store_description" rows="3" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm outline-none focus:ring-2 focus:ring-indigo-500">{{ old('store_description', $seller->store_description) }}</textarea>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1.5">Operating Hours</label>
                            <input type="text" name="operating_hours" value="{{ old('operating_hours', $seller->operating_hours) }}" placeholder="e.g. Sat - Thu, 10:00 AM - 9:00 PM" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm outline-none focus:ring-2 focus:ring-indigo-500">
                        </div>
                        <div class="flex items-center pt-5">
                            <label class="inline-flex items-center gap-2.5 cursor-pointer">
                                <input type="checkbox" name="is_vacation_mode" value="1" {{ old('is_vacation_mode', $seller->is_vacation_mode) ? 'checked' : '' }} class="w-4 h-4 rounded text-indigo-600">
                                <span class="text-xs font-bold text-slate-700">Enable Vacation / Holiday Mode</span>
                            </label>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1.5">Facebook Page URL</label>
                            <input type="url" name="social_facebook" value="{{ old('social_facebook', $seller->social_links['facebook'] ?? '') }}" placeholder="https://facebook.com/yourstore" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm outline-none focus:ring-2 focus:ring-indigo-500">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1.5">Instagram URL</label>
                            <input type="url" name="social_instagram" value="{{ old('social_instagram', $seller->social_links['instagram'] ?? '') }}" placeholder="https://instagram.com/yourstore" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm outline-none focus:ring-2 focus:ring-indigo-500">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1.5">YouTube Channel URL</label>
                            <input type="url" name="social_youtube" value="{{ old('social_youtube', $seller->social_links['youtube'] ?? '') }}" placeholder="https://youtube.com/@yourstore" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm outline-none focus:ring-2 focus:ring-indigo-500">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1.5">Official Website URL</label>
                            <input type="url" name="social_website" value="{{ old('social_website', $seller->social_links['website'] ?? '') }}" placeholder="https://yourstore.com" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm outline-none focus:ring-2 focus:ring-indigo-500">
                        </div>
                        <div class="sm:col-span-2">
                            <label class="block text-xs font-bold text-slate-700 mb-1.5">Store Return &amp; Packaging Policy</label>
                            <textarea name="store_policies" rows="2" placeholder="7-day replacement warranty for sealed defects..." class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm outline-none focus:ring-2 focus:ring-indigo-500">{{ old('store_policies', $seller->store_policies) }}</textarea>
                        </div>
                    </div>
                    <div class="pt-3 flex justify-end">
                        <button type="submit" class="px-6 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-extrabold text-xs shadow-sm cursor-pointer transition">
                            Save Branding &amp; Policies
                        </button>
                    </div>
                </form>
            </div>

            <!-- Approval-Required + Read-Only Column -->
            <div class="space-y-6">
                <!-- Read-Only Identity Card -->
                <div class="bg-white rounded-3xl p-6 border border-slate-200 shadow-2xs space-y-3">
                    <div class="flex items-center justify-between">
                        <h3 class="text-sm font-extrabold text-slate-900">Read-Only Store Identity</h3>
                        <span class="px-2 py-0.5 rounded text-[10px] font-black uppercase bg-slate-100 text-slate-600 border border-slate-200">Read-Only</span>
                    </div>
                    <div class="text-xs space-y-2.5 pt-2">
                        <div>
                            <span class="text-slate-400 block font-semibold">Permanent Store URL / Slug</span>
                            <span class="font-mono font-bold text-slate-800">/stores/{{ $seller->store_slug ?? 'pending' }}</span>
                        </div>
                        <div>
                            <span class="text-slate-400 block font-semibold">Verification Status</span>
                            <span class="font-bold text-indigo-600 uppercase">{{ $seller->verification_badge }}</span>
                        </div>
                        <div>
                            <span class="text-slate-400 block font-semibold">Platform Commission / Metrics</span>
                            <span class="font-bold text-slate-800">{{ $commissionRate }}% Fee &bull; {{ $totalOrders }} Orders &bull; ৳{{ number_format($totalEarnings, 2) }}</span>
                        </div>
                    </div>
                </div>

                <!-- Approval-Required Change Request Form -->
                <div class="bg-white rounded-3xl p-6 border border-slate-200 shadow-2xs">
                    <div class="flex items-center justify-between mb-3">
                        <h3 class="text-sm font-extrabold text-slate-900">Request Protected Change</h3>
                        <span class="px-2 py-0.5 rounded text-[10px] font-black uppercase bg-amber-50 text-amber-700 border border-amber-200">Admin Approval</span>
                    </div>
                    <p class="text-[11px] text-slate-500 mb-3">Brand Name or Support Hotline/Email changes require Admin review to prevent impersonation &amp; broken URLs.</p>

                    <form action="{{ route('seller.profile.change-request') }}" method="POST" class="space-y-3">
                        @csrf
                        <div>
                            <label class="block text-[11px] font-bold text-slate-700 mb-1">Change Type</label>
                            <select name="request_type" id="crTypeSelect" onchange="toggleCrFields()" class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs font-bold bg-white outline-none">
                                <option value="brand_identity">Shop / Brand Name</option>
                                <option value="support_contact">Support Hotline / Email</option>
                                <option value="kyc_reverification">Re-KYC / Ownership Transfer</option>
                            </select>
                        </div>
                        <div id="crBrandField">
                            <label class="block text-[11px] font-bold text-slate-700 mb-1">Requested New Brand Name</label>
                            <input type="text" name="store_name" value="{{ $seller->store_name }}" class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs outline-none">
                        </div>
                        <div id="crContactFields" class="hidden space-y-2">
                            <div>
                                <label class="block text-[11px] font-bold text-slate-700 mb-1">New Support Hotline</label>
                                <input type="text" name="store_phone" value="{{ $seller->store_phone }}" class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs outline-none">
                            </div>
                            <div>
                                <label class="block text-[11px] font-bold text-slate-700 mb-1">New Support Email</label>
                                <input type="email" name="store_email" value="{{ $seller->store_email }}" class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs outline-none">
                            </div>
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-slate-700 mb-1">Reason for Change *</label>
                            <textarea name="reason" rows="2" required placeholder="Explain why this change is needed..." class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs outline-none"></textarea>
                        </div>
                        <button type="submit" class="w-full py-2.5 rounded-xl bg-amber-600 hover:bg-amber-700 text-white font-extrabold text-xs cursor-pointer transition">
                            Submit for Admin Approval
                        </button>
                    </form>

                    @if($pendingRequests->isNotEmpty())
                        <div class="mt-4 pt-3 border-t border-slate-100 space-y-2">
                            <span class="text-[10px] font-black uppercase text-slate-400">Recent Requests</span>
                            @foreach($pendingRequests as $cr)
                                <div class="p-2.5 rounded-xl bg-slate-50 border border-slate-200 text-[11px] flex items-center justify-between gap-2">
                                    <span class="font-bold text-slate-700 truncate">{{ str_replace('_', ' ', ucfirst($cr->request_type)) }}</span>
                                    <span class="px-2 py-0.5 rounded font-black uppercase text-[9px] {{ $cr->status === 'approved' ? 'bg-emerald-100 text-emerald-700' : ($cr->status === 'rejected' ? 'bg-rose-100 text-rose-700' : 'bg-amber-100 text-amber-700') }}">
                                        {{ $cr->status }}
                                    </span>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- TAB 2: BUSINESS, OWNER & KYC / LEGAL INFO -->
    <div id="tab-panel-kyc" class="seller-tab-panel hidden">
        <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-2xs w-full">
            <div class="flex flex-wrap items-center justify-between gap-3 pb-4 mb-5 border-b border-slate-100">
                <div>
                    <h2 class="text-base font-extrabold text-slate-900">Business, Owner &amp; Legal / KYC Verification</h2>
                    <p class="text-xs text-slate-500">Legal records are strictly locked once verified by Admin.</p>
                </div>
                <span class="px-3 py-1 rounded-full text-xs font-black uppercase {{ $seller->kyc_status === 'verified' ? 'bg-emerald-100 text-emerald-800' : ($seller->kyc_status === 'pending' ? 'bg-amber-100 text-amber-800' : ($seller->kyc_status === 'rejected' ? 'bg-rose-100 text-rose-800' : 'bg-slate-100 text-slate-700')) }}">
                    {{ $seller->kyc_status === 'verified' ? 'Locked & Verified' : ucfirst($seller->kyc_status ?? 'unverified') }}
                </span>
            </div>

            @if($seller->kyc_status === 'rejected' && $seller->kyc_rejection_reason)
                <div class="mb-4 p-3.5 rounded-xl bg-rose-50 border border-rose-200 text-xs text-rose-800 font-semibold">
                    Rejection Reason: {{ $seller->kyc_rejection_reason }}
                </div>
            @endif

            @php $kycLocked = ($seller->kyc_status === 'verified'); @endphp
            <form action="{{ route('seller.profile.kyc') }}" method="POST" class="space-y-4">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Owner Legal Name (As per NID/Passport) *</label>
                        <input type="text" name="owner_legal_name" value="{{ old('owner_legal_name', $seller->owner_legal_name) }}" {{ $kycLocked ? 'disabled' : 'required' }} class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm {{ $kycLocked ? 'bg-slate-50 text-slate-500 cursor-not-allowed' : '' }}">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Account / Business Type *</label>
                        <select name="business_type" {{ $kycLocked ? 'disabled' : 'required' }} class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm bg-white {{ $kycLocked ? 'bg-slate-50 text-slate-500 cursor-not-allowed' : '' }}">
                            <option value="individual" {{ old('business_type', $seller->business_type) === 'individual' ? 'selected' : '' }}>Individual Proprietor</option>
                            <option value="business" {{ old('business_type', $seller->business_type) === 'business' ? 'selected' : '' }}>Registered Business / Company</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">NID / Passport Number *</label>
                        <input type="text" name="nid_or_passport" value="{{ old('nid_or_passport', $seller->nid_or_passport) }}" {{ $kycLocked ? 'disabled' : 'required' }} class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm {{ $kycLocked ? 'bg-slate-50 text-slate-500 cursor-not-allowed' : '' }}">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Trade License Number</label>
                        <input type="text" name="trade_license" value="{{ old('trade_license', $seller->trade_license) }}" {{ $kycLocked ? 'disabled' : '' }} class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm {{ $kycLocked ? 'bg-slate-50 text-slate-500 cursor-not-allowed' : '' }}">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">TIN / BIN / VAT Registration Number</label>
                        <input type="text" name="tin_bin_vat" value="{{ old('tin_bin_vat', $seller->tin_bin_vat) }}" {{ $kycLocked ? 'disabled' : '' }} class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm {{ $kycLocked ? 'bg-slate-50 text-slate-500 cursor-not-allowed' : '' }}">
                    </div>
                </div>
                @if(!$kycLocked)
                    <div class="pt-3 flex justify-end">
                        <button type="submit" class="px-6 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-extrabold text-xs cursor-pointer transition">
                            Submit KYC for Verification
                        </button>
                    </div>
                @else
                    <p class="text-xs text-slate-500 pt-2">Verified on {{ $seller->kyc_verified_at?->format('M d, Y') }}. Need to transfer ownership? Use <strong>Re-KYC / Ownership Transfer</strong> under Store &amp; Brand.</p>
                @endif
            </form>
        </div>
    </div>

    <!-- TAB 3: ADDRESS, WAREHOUSE & DELIVERY SETTINGS -->
    <div id="tab-panel-fulfillment" class="seller-tab-panel hidden">
        <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-2xs w-full">
            <div class="pb-4 mb-5 border-b border-slate-100 flex items-center justify-between">
                <div>
                    <h2 class="text-base font-extrabold text-slate-900">Warehouse, Return Address &amp; Delivery Zones</h2>
                    <p class="text-xs text-slate-500">Configure pickup hubs, return address, handling time, and store delivery preferences.</p>
                </div>
                <span class="px-2.5 py-1 rounded-lg text-[10px] font-black uppercase bg-emerald-50 text-emerald-700 border border-emerald-200">Editable</span>
            </div>
            <form action="{{ route('seller.profile.fulfillment') }}" method="POST" class="space-y-4">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Pickup / Warehouse Address *</label>
                        <input type="text" name="warehouse_address" value="{{ old('warehouse_address', $seller->warehouse_address ?: $seller->store_address) }}" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Return Parcel Address *</label>
                        <input type="text" name="return_address" value="{{ old('return_address', $seller->return_address ?: $seller->store_address) }}" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Inside Dhaka Preferred Fee (৳)</label>
                        <input type="number" step="0.01" name="delivery_fee_inside" value="{{ old('delivery_fee_inside', $seller->delivery_fee_inside) }}" placeholder="Platform DB: ৳{{ $siteSettings['delivery_fee_inside'] ?? 60 }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Outside Dhaka Preferred Fee (৳)</label>
                        <input type="number" step="0.01" name="delivery_fee_outside" value="{{ old('delivery_fee_outside', $seller->delivery_fee_outside) }}" placeholder="Platform DB: ৳{{ $siteSettings['delivery_fee_outside'] ?? 120 }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Free Shipping Threshold (৳)</label>
                        <input type="number" step="0.01" name="free_shipping_threshold" value="{{ old('free_shipping_threshold', $seller->free_shipping_threshold) }}" placeholder="Platform DB: ৳{{ $siteSettings['free_delivery_threshold'] ?? 5000 }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Order Handling Time (Business Days) *</label>
                        <input type="number" min="1" max="30" name="handling_time_days" value="{{ old('handling_time_days', $seller->handling_time_days ?? 2) }}" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
                    </div>
                </div>
                <div class="pt-3 flex justify-end">
                    <button type="submit" class="px-6 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-extrabold text-xs cursor-pointer transition">
                        Save Fulfillment Settings
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- TAB 4: PAYOUT & SETTLEMENT (STEP-UP SECURITY) -->
    <div id="tab-panel-payout" class="seller-tab-panel hidden">
        <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-2xs w-full">
            <div class="pb-4 mb-5 border-b border-slate-100 flex items-center justify-between">
                <div>
                    <h2 class="text-base font-extrabold text-slate-900">Payout &amp; Bank / MFS Settlement</h2>
                    <p class="text-xs text-slate-500">Protected by Step-Up Password Confirmation and a 48-hour payout cooling-off hold.</p>
                </div>
                <span class="px-2.5 py-1 rounded-lg text-[10px] font-black uppercase bg-amber-50 text-amber-700 border border-amber-200">Step-Up Protected</span>
            </div>

            @if($seller->payout_hold_until && $seller->payout_hold_until->isFuture())
                <div class="mb-4 p-3.5 rounded-xl bg-amber-50 border border-amber-200 text-xs text-amber-900 font-semibold">
                    Security Cooling-Off Active: Payout withdrawals are temporarily held until <strong>{{ $seller->payout_hold_until->format('M d, Y h:i A') }}</strong> following your recent account change.
                </div>
            @endif

            <form action="{{ route('seller.profile.payout') }}" method="POST" class="space-y-4">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Payout Method *</label>
                        <select name="payout_method" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm bg-white">
                            <option value="bank" {{ old('payout_method', $seller->payout_method) === 'bank' ? 'selected' : '' }}>Bank Transfer (BEFTN / NPSB)</option>
                            <option value="bkash" {{ old('payout_method', $seller->payout_method) === 'bkash' ? 'selected' : '' }}>bKash Merchant / Personal</option>
                            <option value="nagad" {{ old('payout_method', $seller->payout_method) === 'nagad' ? 'selected' : '' }}>Nagad Wallet</option>
                            <option value="rocket" {{ old('payout_method', $seller->payout_method) === 'rocket' ? 'selected' : '' }}>Rocket (DBBL)</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Account / Wallet Number *</label>
                        <input type="text" name="payout_account_number" value="{{ old('payout_account_number', $seller->payout_account_number) }}" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Account Holder Name {{ $seller->kyc_status === 'verified' ? '(KYC Locked)' : '' }}</label>
                        <input type="text" name="payout_account_holder" value="{{ $seller->kyc_status === 'verified' ? ($seller->owner_legal_name ?: $seller->payout_account_holder) : old('payout_account_holder', $seller->payout_account_holder) }}" {{ $seller->kyc_status === 'verified' ? 'readonly' : '' }} class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm {{ $seller->kyc_status === 'verified' ? 'bg-slate-50 text-slate-500' : '' }}">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Bank Name (For Bank Transfer)</label>
                        <input type="text" name="payout_bank_name" value="{{ old('payout_bank_name', $seller->payout_bank_name) }}" placeholder="e.g. BRAC Bank / City Bank" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Branch Name</label>
                        <input type="text" name="payout_branch_name" value="{{ old('payout_branch_name', $seller->payout_branch_name) }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Routing Number</label>
                        <input type="text" name="payout_routing_number" value="{{ old('payout_routing_number', $seller->payout_routing_number) }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
                    </div>
                    <div class="sm:col-span-2 pt-2 border-t border-slate-100">
                        <label class="block text-xs font-bold text-rose-700 mb-1.5">Confirm Current Password (Step-Up Verification) *</label>
                        <input type="password" name="current_password" required placeholder="Enter your current password to authorize payout change" class="w-full px-4 py-2.5 rounded-xl border border-rose-200 text-sm">
                    </div>
                </div>
                <div class="pt-2 flex justify-end">
                    <button type="submit" class="px-6 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-extrabold text-xs cursor-pointer transition">
                        Verify &amp; Save Payout Account
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- TAB 5: MERCHANT SECURITY, ACTIVE SESSIONS & AUDIT LOG -->
    <div id="tab-panel-security" class="seller-tab-panel hidden space-y-6">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Change Password & 2FA -->
            <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-2xs space-y-6">
                <div>
                    <h2 class="text-base font-extrabold text-slate-900">Change Merchant Password</h2>
                    <p class="text-xs text-slate-500">Minimum 8 characters with optional session revocation.</p>
                </div>
                <form action="{{ route('seller.password.update') }}" method="POST" class="space-y-3.5">
                    @csrf
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Current Password *</label>
                        <input type="password" name="current_password" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">New Password (min 8 chars) *</label>
                        <input type="password" name="password" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Confirm New Password *</label>
                        <input type="password" name="password_confirmation" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
                    </div>
                    <label class="inline-flex items-center gap-2 text-xs font-bold text-slate-700 cursor-pointer">
                        <input type="checkbox" name="logout_other_sessions" value="1" class="rounded text-indigo-600">
                        <span>Log out all other active devices</span>
                    </label>
                    <div>
                        <button type="submit" class="px-5 py-2.5 rounded-xl bg-purple-600 hover:bg-purple-700 text-white font-extrabold text-xs cursor-pointer transition">
                            Update Password
                        </button>
                    </div>
                </form>

                <div class="pt-5 border-t border-slate-100">
                    <div class="flex items-center justify-between mb-3">
                        <div>
                            <h3 class="text-sm font-extrabold text-slate-900">Two-Factor Authentication (2FA)</h3>
                            <p class="text-[11px] text-slate-500">Status: <strong class="{{ $seller->two_factor_enabled ? 'text-emerald-600' : 'text-slate-600' }}">{{ $seller->two_factor_enabled ? 'Enabled' : 'Disabled' }}</strong></p>
                        </div>
                    </div>
                    <form action="{{ route('seller.security.2fa') }}" method="POST" class="flex items-center gap-2">
                        @csrf
                        <input type="password" name="current_password" required placeholder="Current password" class="flex-1 px-3 py-2 rounded-xl border border-slate-200 text-xs">
                        <button type="submit" class="px-4 py-2 rounded-xl {{ $seller->two_factor_enabled ? 'bg-rose-600 hover:bg-rose-700' : 'bg-emerald-600 hover:bg-emerald-700' }} text-white font-extrabold text-xs cursor-pointer">
                            {{ $seller->two_factor_enabled ? 'Disable 2FA' : 'Enable 2FA' }}
                        </button>
                    </form>
                </div>
            </div>

            <!-- Active Sessions & Audit Log -->
            <div class="space-y-6">
                <div class="bg-white rounded-3xl p-6 border border-slate-200 shadow-2xs">
                    <h3 class="text-sm font-extrabold text-slate-900 mb-3">Active Sessions</h3>
                    <div class="space-y-2 max-h-48 overflow-y-auto">
                        @forelse($activeSessions as $sess)
                            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200 flex items-center justify-between gap-2 text-xs">
                                <div class="min-w-0">
                                    <div class="font-bold text-slate-800 truncate">{{ $sess->ip_address ?? 'Unknown IP' }} @if($sess->id === session()->getId()) <span class="text-emerald-600">(Current)</span> @endif</div>
                                    <div class="text-[10px] text-slate-500 truncate">{{ $sess->user_agent }}</div>
                                </div>
                                @if($sess->id !== session()->getId())
                                    <form action="{{ route('seller.security.sessions.revoke', $sess->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-[11px] font-bold text-rose-600 hover:underline cursor-pointer">Revoke</button>
                                    </form>
                                @endif
                            </div>
                        @empty
                            <p class="text-xs text-slate-400">No tracked active sessions.</p>
                        @endforelse
                    </div>
                </div>

                <div class="bg-white rounded-3xl p-6 border border-slate-200 shadow-2xs">
                    <h3 class="text-sm font-extrabold text-slate-900 mb-3">Merchant Security &amp; Profile Audit Log</h3>
                    <div class="space-y-2 max-h-60 overflow-y-auto">
                        @forelse($auditLogs as $log)
                            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200 text-[11px] flex items-center justify-between gap-2">
                                <div class="min-w-0">
                                    <span class="font-extrabold text-slate-800">{{ $log->action }}</span>
                                    <span class="text-slate-500 block truncate">By {{ $log->actor->name ?? 'System' }} &bull; IP: {{ $log->ip_address ?? '-' }}</span>
                                </div>
                                <span class="text-[10px] text-slate-400 shrink-0">{{ $log->created_at?->diffForHumans() }}</span>
                            </div>
                        @empty
                            <p class="text-xs text-slate-400">No audit events recorded yet.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function switchSellerTab(tab) {
        document.querySelectorAll('.seller-tab-panel').forEach(p => p.classList.add('hidden'));
        const panel = document.getElementById('tab-panel-' + tab);
        if (panel) panel.classList.remove('hidden');

        document.querySelectorAll('.seller-tab-btn').forEach(btn => {
            const active = btn.getAttribute('data-tab') === tab;
            btn.classList.toggle('bg-indigo-600', active);
            btn.classList.toggle('text-white', active);
            btn.classList.toggle('border-indigo-600', active);
            btn.classList.toggle('font-extrabold', active);
            btn.classList.toggle('shadow-xs', active);
            btn.classList.toggle('bg-slate-50', !active);
            btn.classList.toggle('text-slate-700', !active);
            btn.classList.toggle('border-slate-200/80', !active);
            btn.classList.toggle('font-bold', !active);
        });
    }

    function toggleCrFields() {
        const val = document.getElementById('crTypeSelect').value;
        document.getElementById('crBrandField').classList.toggle('hidden', val !== 'brand_identity');
        document.getElementById('crContactFields').classList.toggle('hidden', val !== 'support_contact');
    }
</script>
@endsection
