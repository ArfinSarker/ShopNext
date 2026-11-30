@extends('layouts.app')

@section('title', 'Platform Settings - ShopNext Admin')

@section('content')
<div class="w-full">
    <!-- Unified Admin Navigation Hub -->
    @include('partials.admin-nav')

    @php
        $fieldMeta = [
            'site_name' => [
                'title' => 'Marketplace Platform Name',
                'desc' => 'The brand name displayed across the website header, emails, and customer invoices.',
                'placeholder' => 'ShopNext',
            ],
            'site_tagline' => [
                'title' => 'Main Brand Tagline',
                'desc' => 'Primary catchphrase displayed on homepage and search engine snippets.',
                'placeholder' => 'Your Favorite Retail Shop, Now Online 24/7',
            ],
            'site_sub_tagline' => [
                'title' => 'Homepage Hero Subtitle Description',
                'desc' => 'Detailed introduction explaining your marketplace services below the hero title.',
                'placeholder' => 'Browse real-time in-store physical inventory, buy instantly...',
            ],
            'site_badge' => [
                'title' => 'Hero Announcement Pill',
                'desc' => 'Promotional highlight badge text displayed at the very top of the homepage hero banner.',
                'placeholder' => 'Digitalizing an Offline Retail Shop • 24/7 Live Catalog',
            ],
            'site_description' => [
                'title' => 'Platform Overview & Search Meta Summary',
                'desc' => 'Comprehensive marketplace summary displayed in the footer and used for SEO meta tags.',
                'placeholder' => 'A secure and user-friendly multi-vendor marketplace connecting customers...',
            ],
            'delivery_fee_inside' => [
                'title' => 'Delivery Fee (Inside Dhaka)',
                'desc' => 'Standard flat courier shipping charge applied for deliveries inside Dhaka city.',
                'prefix' => '৳',
            ],
            'delivery_fee_outside' => [
                'title' => 'Delivery Fee (Outside Dhaka)',
                'desc' => 'Standard flat courier shipping charge applied for nationwide deliveries outside Dhaka.',
                'prefix' => '৳',
            ],
            'free_delivery_threshold' => [
                'title' => 'Free Delivery Cart Minimum',
                'desc' => 'Minimum order subtotal required to automatically waive customer delivery charges.',
                'prefix' => '৳',
            ],
            'contact_email' => [
                'title' => 'Official Customer Support Email',
                'desc' => 'Primary customer service email where buyers and merchants can request assistance.',
                'placeholder' => 'support@shopnext.com',
            ],
            'contact_phone' => [
                'title' => 'Customer Care Helpline Phone',
                'desc' => 'Direct phone hotline displayed on website header, support pages, and order receipts.',
                'placeholder' => '01700000000',
            ],
            'contact_address' => [
                'title' => 'Headquarters Physical Address',
                'desc' => 'Official corporate location displayed in website footer and seller agreements.',
                'placeholder' => 'Saidpur, Nilphamari, Bangladesh',
            ],
            'products_header_title' => [
                'title' => 'Product Catalog Page Heading',
                'desc' => 'Main banner title displayed at the top of the marketplace product directory.',
                'placeholder' => 'Explore Marketplace Products',
            ],
            'products_header_desc' => [
                'title' => 'Product Catalog Subheading Description',
                'desc' => 'Introduction text guiding buyers on the marketplace product exploration page.',
                'placeholder' => 'Discover genuine products from verified sellers with fast delivery...',
            ],
            'products_badge' => [
                'title' => 'Product Catalog Header Badge',
                'desc' => 'Highlight pill badge displayed at the top of the product exploration banner.',
                'placeholder' => 'Multi-Vendor Catalog',
            ],
            'course_code' => [
                'title' => 'Academic Course Title',
                'desc' => 'Official university course number and curriculum subject name.',
                'placeholder' => 'CSE 3200 (Web Engineering)',
            ],
            'institution' => [
                'title' => 'University / Institution',
                'desc' => 'Official name of the academic institution or university campus.',
                'placeholder' => 'BAUST, Saidpur',
            ],
            'academic_group' => [
                'title' => 'Project Group & Section',
                'desc' => 'Engineering team designation and academic section.',
                'placeholder' => 'Group 03 (Section A, Level 3, Term II)',
            ],
        ];

        $featureLabels = [
            1 => [
                'name' => '24/7 Store Access',
                'sub' => 'Slot 1: Outside store hours shopping capability',
            ],
            2 => [
                'name' => 'Real-Time Inventory',
                'sub' => 'Slot 2: In-store live stock verification',
            ],
            3 => [
                'name' => 'SSLCommerz Gateways',
                'sub' => 'Slot 3: Automated digital payments & mobile banking',
            ],
            4 => [
                'name' => 'Instant Buy Now',
                'sub' => 'Slot 4: Direct 1-click customer purchasing',
            ],
        ];
    @endphp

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
                        Platform Control Center
                    </span>
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-bold bg-indigo-500/20 text-indigo-300 border border-indigo-500/30 backdrop-blur-sm">
                        Live Database Driven
                    </span>
                </div>

                <h1 class="text-2xl sm:text-3xl font-black font-display tracking-tight text-white">
                    Platform &amp; Store Configuration
                </h1>
                <p class="text-xs sm:text-sm text-slate-300 max-w-2xl leading-relaxed">
                    Customize your marketplace branding, delivery shipping charges, contact channels, storefront banners, and customer value propositions.
                </p>
            </div>

            <!-- Right KPI Metric Chips -->
            <div class="grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-2 xl:grid-cols-4 gap-2.5 shrink-0">
                <div class="bg-white/10 backdrop-blur-md rounded-2xl p-3 border border-white/10 min-w-[110px]">
                    <div class="text-[10px] uppercase font-bold text-slate-300 tracking-wider">Parameters</div>
                    <div class="text-xl font-black text-white font-display mt-0.5">{{ $totalParameters ?? 29 }}</div>
                </div>

                <div class="bg-white/10 backdrop-blur-md rounded-2xl p-3 border border-white/10 min-w-[110px]">
                    <div class="text-[10px] uppercase font-bold text-slate-300 tracking-wider">Categories</div>
                    <div class="text-xl font-black text-indigo-300 font-display mt-0.5">{{ $groupsCount ?? 6 }} Groups</div>
                </div>

                <div class="bg-white/10 backdrop-blur-md rounded-2xl p-3 border border-white/10 min-w-[110px]">
                    <div class="text-[10px] uppercase font-bold text-slate-300 tracking-wider">Storage</div>
                    <div class="text-xl font-black text-emerald-400 font-display mt-0.5">MySQL</div>
                </div>

                <div class="bg-white/10 backdrop-blur-md rounded-2xl p-3 border border-white/10 min-w-[110px]">
                    <div class="text-[10px] uppercase font-bold text-slate-300 tracking-wider">Sync State</div>
                    <div class="text-xl font-black text-white font-display mt-0.5 flex items-center gap-1.5">
                        <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                        Active
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Master Settings Form -->
    <form action="{{ route('admin.settings.update') }}" method="POST">
        @csrf

        <!-- Quick Jump Navigation Bar -->
        <div class="sticky top-20 z-20 mb-8 bg-white/95 backdrop-blur-md rounded-2xl p-2 border border-slate-200/90 shadow-sm flex items-center gap-1.5 overflow-x-auto no-scrollbar">
            <a href="#section-branding" class="px-3.5 py-2 rounded-xl text-xs font-bold text-slate-700 hover:text-slate-900 hover:bg-slate-100 transition shrink-0 flex items-center gap-1.5">
                <svg class="w-4 h-4 text-rose-500" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9.53 16.122a3 3 0 00-5.78 1.128 2.25 2.25 0 01-2.4 2.245 4.5 4.5 0 008.4-2.245c0-.399-.078-.78-.22-1.128zm0 0a15.998 15.998 0 003.388-1.62m-5.043-.025a15.994 15.994 0 011.622-3.395m3.42 3.42a15.995 15.995 0 004.764-4.648l3.876-5.814a1.151 1.151 0 00-1.597-1.597L14.146 6.32a15.996 15.996 0 00-4.649 4.763m3.42 3.42a6.776 6.776 0 00-3.42-3.42" />
                </svg>
                <span>Branding</span>
            </a>
            <a href="#section-logistics" class="px-3.5 py-2 rounded-xl text-xs font-bold text-slate-700 hover:text-slate-900 hover:bg-slate-100 transition shrink-0 flex items-center gap-1.5">
                <svg class="w-4 h-4 text-emerald-500" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 01-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 00-3.213-9.193 2.056 2.056 0 00-1.58-.86H14.25M16.5 18.75h-2.25m0-11.25V4.5a1.125 1.125 0 00-1.125-1.125H3.375A1.125 1.125 0 002.25 4.5v10.5M16.5 7.5H21" />
                </svg>
                <span>Logistics &amp; Delivery</span>
            </a>
            <a href="#section-contact" class="px-3.5 py-2 rounded-xl text-xs font-bold text-slate-700 hover:text-slate-900 hover:bg-slate-100 transition shrink-0 flex items-center gap-1.5">
                <svg class="w-4 h-4 text-indigo-500" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 01-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z" />
                </svg>
                <span>Support &amp; Contact</span>
            </a>
            <a href="#section-catalog" class="px-3.5 py-2 rounded-xl text-xs font-bold text-slate-700 hover:text-slate-900 hover:bg-slate-100 transition shrink-0 flex items-center gap-1.5">
                <svg class="w-4 h-4 text-purple-500" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 21v-7.5a.75.75 0 01.75-.75h3a.75.75 0 01.75.75V21m-4.5 0H2.36m11.14 0H18m0 0h3.64m-1.39 0V9.349m-16.5 11.651V9.35m0 0a3.001 3.001 0 003.75-.614A2.993 2.993 0 009 9.35c.75 0 1.453-.277 2-.741a2.993 2.993 0 002 .741 2.993 2.993 0 002-.741 3.001 3.001 0 003.75.614z" />
                </svg>
                <span>Storefront Catalog</span>
            </a>
            <a href="#section-features" class="px-3.5 py-2 rounded-xl text-xs font-bold text-slate-700 hover:text-slate-900 hover:bg-slate-100 transition shrink-0 flex items-center gap-1.5">
                <svg class="w-4 h-4 text-amber-500" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904L9 18.75l-.813-2.846a4.5 4.5 0 00-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 003.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 003.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 00-3.09 3.09zM18.259 8.715L18 9.75l-.259-1.035a3.375 3.375 0 00-2.455-2.456L14.25 6l1.036-.259a3.375 3.375 0 002.455-2.456L18 2.25l.259 1.035a3.375 3.375 0 002.456 2.456L21.75 6l-1.035.259a3.375 3.375 0 00-2.456 2.456z" />
                </svg>
                <span>Value Propositions</span>
            </a>
            <a href="#section-academic" class="px-3.5 py-2 rounded-xl text-xs font-bold text-slate-700 hover:text-slate-900 hover:bg-slate-100 transition shrink-0 flex items-center gap-1.5">
                <svg class="w-4 h-4 text-blue-500" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.436 60.436 0 00-.491 6.347A48.627 48.627 0 0112 20.904a48.627 48.627 0 018.232-4.41 60.46 60.46 0 00-.491-6.347m-15.482 0a50.57 50.57 0 00-2.658-.813A59.905 59.905 0 0112 3.493a59.902 59.902 0 0110.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.697 50.697 0 0112 13.489a50.702 50.702 0 017.74-3.342" />
                </svg>
                <span>Academic Project</span>
            </a>
        </div>

        <div class="space-y-8 pb-36 sm:pb-44">
            
            <!-- 1. Branding & Identity -->
            <div id="section-branding" class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/90 shadow-xs scroll-mt-36">
                <div class="flex items-center justify-between pb-4 mb-6 border-b border-slate-100">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-2xl bg-rose-50 text-rose-600 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9.53 16.122a3 3 0 00-5.78 1.128 2.25 2.25 0 01-2.4 2.245 4.5 4.5 0 008.4-2.245c0-.399-.078-.78-.22-1.128zm0 0a15.998 15.998 0 003.388-1.62m-5.043-.025a15.994 15.994 0 011.622-3.395m3.42 3.42a15.995 15.995 0 004.764-4.648l3.876-5.814a1.151 1.151 0 00-1.597-1.597L14.146 6.32a15.996 15.996 0 00-4.649 4.763m3.42 3.42a6.776 6.776 0 00-3.42-3.42" />
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-base font-black text-slate-900 font-display">Branding &amp; Platform Identity</h2>
                            <p class="text-xs text-slate-500 mt-0.5">Control the marketplace brand name, hero headlines, announcement badges, and SEO metadata</p>
                        </div>
                    </div>
                    <span class="px-2.5 py-1 rounded-full text-[10px] font-extrabold uppercase bg-rose-50 text-rose-700 border border-rose-200">
                        Brand Core
                    </span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    @foreach($settings->get('branding', collect())->merge($settings->get('general', collect())->where('key', 'site_tagline')) as $s)
                        @php
                            $meta = $fieldMeta[$s->key] ?? [
                                'title' => ucwords(str_replace('_', ' ', $s->key)),
                                'desc' => '',
                            ];
                            $isLong = in_array($s->key, ['site_sub_tagline', 'site_description']);
                        @endphp
                        <div class="{{ $isLong ? 'sm:col-span-2' : '' }}">
                            <div class="mb-1.5">
                                <label class="text-xs font-bold text-slate-800">
                                    {{ $meta['title'] }}
                                </label>
                                @if(!empty($meta['desc']))
                                    <p class="text-[11px] text-slate-400 mt-0.5">{{ $meta['desc'] }}</p>
                                @endif
                            </div>

                            @if($isLong)
                                <textarea name="{{ $s->key }}" 
                                          rows="3" 
                                          placeholder="{{ $meta['placeholder'] ?? '' }}"
                                          class="w-full px-4 py-2.5 rounded-2xl border border-slate-200 bg-slate-50/50 focus:bg-white text-slate-900 text-xs sm:text-sm font-semibold focus:ring-2 focus:ring-rose-500/20 focus:border-rose-500 outline-none transition">{{ $s->value }}</textarea>
                            @else
                                <input type="text" 
                                       name="{{ $s->key }}" 
                                       value="{{ $s->value }}" 
                                       placeholder="{{ $meta['placeholder'] ?? '' }}"
                                       class="w-full px-4 py-2.5 rounded-2xl border border-slate-200 bg-slate-50/50 focus:bg-white text-slate-900 text-xs sm:text-sm font-semibold focus:ring-2 focus:ring-rose-500/20 focus:border-rose-500 outline-none transition">
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- 2. Logistics & Delivery Rates -->
            <div id="section-logistics" class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/90 shadow-xs scroll-mt-36">
                <div class="flex items-center justify-between pb-4 mb-6 border-b border-slate-100">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 01-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 00-3.213-9.193 2.056 2.056 0 00-1.58-.86H14.25M16.5 18.75h-2.25m0-11.25V4.5a1.125 1.125 0 00-1.125-1.125H3.375A1.125 1.125 0 002.25 4.5v10.5M16.5 7.5H21" />
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-base font-black text-slate-900 font-display">Logistics &amp; Delivery Rates</h2>
                            <p class="text-xs text-slate-500 mt-0.5">Automated delivery shipping charges and free shipping minimum threshold applied at checkout</p>
                        </div>
                    </div>
                    <span class="px-2.5 py-1 rounded-full text-[10px] font-extrabold uppercase bg-emerald-50 text-emerald-700 border border-emerald-200">
                        Shipping Rules
                    </span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                    @foreach($settings->get('logistics', collect()) as $s)
                        @php
                            $meta = $fieldMeta[$s->key] ?? [
                                'title' => ucwords(str_replace('_', ' ', $s->key)),
                                'desc' => '',
                            ];
                        @endphp
                        <div>
                            <div class="mb-1.5">
                                <label class="text-xs font-bold text-slate-800">
                                    {{ $meta['title'] }}
                                </label>
                                @if(!empty($meta['desc']))
                                    <p class="text-[11px] text-slate-400 mt-0.5">{{ $meta['desc'] }}</p>
                                @endif
                            </div>
                            <div class="relative mt-2">
                                <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-500 font-bold text-sm">৳</span>
                                <input type="number" 
                                       step="1"
                                       name="{{ $s->key }}" 
                                       value="{{ $s->value }}" 
                                       class="w-full pl-8 pr-4 py-2.5 rounded-2xl border border-slate-200 bg-slate-50/50 focus:bg-white text-slate-900 font-black text-sm focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 outline-none transition">
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- 3. Customer Support & Contact Channels -->
            <div id="section-contact" class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/90 shadow-xs scroll-mt-36">
                <div class="flex items-center justify-between pb-4 mb-6 border-b border-slate-100">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 01-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z" />
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-base font-black text-slate-900 font-display">Customer Support &amp; Contact</h2>
                            <p class="text-xs text-slate-500 mt-0.5">Official customer helpline number, service email, and headquarters corporate address</p>
                        </div>
                    </div>
                    <span class="px-2.5 py-1 rounded-full text-[10px] font-extrabold uppercase bg-indigo-50 text-indigo-700 border border-indigo-200">
                        Channels
                    </span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    @foreach($settings->get('contact', collect())->merge($settings->get('general', collect())->where('key', 'contact_phone')) as $s)
                        @php
                            $meta = $fieldMeta[$s->key] ?? [
                                'title' => ucwords(str_replace('_', ' ', $s->key)),
                                'desc' => '',
                            ];
                            $isAddress = $s->key === 'contact_address';
                        @endphp
                        <div class="{{ $isAddress ? 'sm:col-span-2' : '' }}">
                            <div class="mb-1.5">
                                <label class="text-xs font-bold text-slate-800">
                                    {{ $meta['title'] }}
                                </label>
                                @if(!empty($meta['desc']))
                                    <p class="text-[11px] text-slate-400 mt-0.5">{{ $meta['desc'] }}</p>
                                @endif
                            </div>
                            <input type="text" 
                                   name="{{ $s->key }}" 
                                   value="{{ $s->value }}" 
                                   placeholder="{{ $meta['placeholder'] ?? '' }}"
                                   class="w-full px-4 py-2.5 rounded-2xl border border-slate-200 bg-slate-50/50 focus:bg-white text-slate-900 text-xs sm:text-sm font-semibold focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 outline-none transition">
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- 4. Catalog & Storefront Presentation -->
            <div id="section-catalog" class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/90 shadow-xs scroll-mt-36">
                <div class="flex items-center justify-between pb-4 mb-6 border-b border-slate-100">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-2xl bg-purple-50 text-purple-600 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 21v-7.5a.75.75 0 01.75-.75h3a.75.75 0 01.75.75V21m-4.5 0H2.36m11.14 0H18m0 0h3.64m-1.39 0V9.349m-16.5 11.651V9.35m0 0a3.001 3.001 0 003.75-.614A2.993 2.993 0 009 9.35c.75 0 1.453-.277 2-.741a2.993 2.993 0 002 .741 2.993 2.993 0 002-.741 3.001 3.001 0 003.75.614z" />
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-base font-black text-slate-900 font-display">Catalog &amp; Storefront Presentation</h2>
                            <p class="text-xs text-slate-500 mt-0.5">Headlines and introductory descriptions displayed on the customer product browsing directory</p>
                        </div>
                    </div>
                    <span class="px-2.5 py-1 rounded-full text-[10px] font-extrabold uppercase bg-purple-50 text-purple-700 border border-purple-200">
                        Storefront
                    </span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    @foreach($settings->get('catalog', collect()) as $s)
                        @php
                            $meta = $fieldMeta[$s->key] ?? [
                                'title' => ucwords(str_replace('_', ' ', $s->key)),
                                'desc' => '',
                            ];
                            $isDesc = $s->key === 'products_header_desc';
                        @endphp
                        <div class="{{ $isDesc ? 'sm:col-span-2' : '' }}">
                            <div class="mb-1.5">
                                <label class="text-xs font-bold text-slate-800">
                                    {{ $meta['title'] }}
                                </label>
                                @if(!empty($meta['desc']))
                                    <p class="text-[11px] text-slate-400 mt-0.5">{{ $meta['desc'] }}</p>
                                @endif
                            </div>

                            @if($isDesc)
                                <textarea name="{{ $s->key }}" 
                                          rows="2" 
                                          placeholder="{{ $meta['placeholder'] ?? '' }}"
                                          class="w-full px-4 py-2.5 rounded-2xl border border-slate-200 bg-slate-50/50 focus:bg-white text-slate-900 text-xs sm:text-sm font-semibold focus:ring-2 focus:ring-purple-500/20 focus:border-purple-500 outline-none transition">{{ $s->value }}</textarea>
                            @else
                                <input type="text" 
                                       name="{{ $s->key }}" 
                                       value="{{ $s->value }}" 
                                       placeholder="{{ $meta['placeholder'] ?? '' }}"
                                       class="w-full px-4 py-2.5 rounded-2xl border border-slate-200 bg-slate-50/50 focus:bg-white text-slate-900 text-xs sm:text-sm font-semibold focus:ring-2 focus:ring-purple-500/20 focus:border-purple-500 outline-none transition">
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- 5. Value Proposition Highlights (Features 1 - 4) -->
            <div id="section-features" class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/90 shadow-xs scroll-mt-36">
                <div class="flex items-center justify-between pb-4 mb-6 border-b border-slate-100">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904L9 18.75l-.813-2.846a4.5 4.5 0 00-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 003.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 003.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 00-3.09 3.09zM18.259 8.715L18 9.75l-.259-1.035a3.375 3.375 0 00-2.455-2.456L14.25 6l1.036-.259a3.375 3.375 0 002.455-2.456L18 2.25l.259 1.035a3.375 3.375 0 002.456 2.456L21.75 6l-1.035.259a3.375 3.375 0 00-2.456 2.456z" />
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-base font-black text-slate-900 font-display">Homepage Value Proposition Cards</h2>
                            <p class="text-xs text-slate-500 mt-0.5">The 4 key customer features showcased on the homepage (24/7 Access, Live Stock, SSLCommerz, Buy Now)</p>
                        </div>
                    </div>
                    <span class="px-2.5 py-1 rounded-full text-[10px] font-extrabold uppercase bg-amber-50 text-amber-700 border border-amber-200">
                        Value Props
                    </span>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    @for($i = 1; $i <= 4; $i++)
                        @php
                            $featureItems = $settings->get('features', collect())->filter(fn($item) => str_starts_with($item->key, "feature_{$i}_"));
                            $fTitle = $featureItems->firstWhere('key', "feature_{$i}_title");
                            $fDesc = $featureItems->firstWhere('key', "feature_{$i}_desc");
                            $fBadge = $featureItems->firstWhere('key', "feature_{$i}_badge");
                            $fCardMeta = $featureLabels[$i] ?? [
                                'name' => "Marketplace Highlight #{$i}",
                                'sub' => "Feature Card #{$i}",
                            ];
                        @endphp
                        <div class="p-5 rounded-2xl bg-slate-50/70 border border-slate-200/80 space-y-4">
                            <div class="flex items-center justify-between pb-2 border-b border-slate-200/60">
                                <div>
                                    <span class="font-extrabold text-xs text-slate-900">{{ $fCardMeta['name'] }}</span>
                                    <p class="text-[10px] text-slate-400 mt-0.5">{{ $fCardMeta['sub'] }}</p>
                                </div>
                                <span class="text-[10px] font-bold px-2.5 py-0.5 rounded-full bg-white text-slate-600 border border-slate-200 shadow-2xs">Card {{ $i }}</span>
                            </div>

                            @if($fTitle)
                                <div>
                                    <label class="block text-xs font-bold text-slate-700 mb-1">Headline Title</label>
                                    <input type="text" name="{{ $fTitle->key }}" value="{{ $fTitle->value }}" class="w-full px-3.5 py-2 rounded-xl border border-slate-200 bg-white text-slate-900 text-xs font-bold outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500">
                                </div>
                            @endif

                            @if($fBadge)
                                <div>
                                    <label class="block text-xs font-bold text-slate-700 mb-1">Pill Badge Text</label>
                                    <input type="text" name="{{ $fBadge->key }}" value="{{ $fBadge->value }}" class="w-full px-3.5 py-2 rounded-xl border border-slate-200 bg-white text-slate-900 text-xs font-semibold outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500">
                                </div>
                            @endif

                            @if($fDesc)
                                <div>
                                    <label class="block text-xs font-bold text-slate-700 mb-1">Description</label>
                                    <input type="text" name="{{ $fDesc->key }}" value="{{ $fDesc->value }}" class="w-full px-3.5 py-2 rounded-xl border border-slate-200 bg-white text-slate-900 text-xs outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500">
                                </div>
                            @endif
                        </div>
                    @endfor
                </div>
            </div>

            <!-- 6. Academic Project Credentials -->
            <div id="section-academic" class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/90 shadow-xs scroll-mt-36">
                <div class="flex items-center justify-between pb-4 mb-6 border-b border-slate-100">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.436 60.436 0 00-.491 6.347A48.627 48.627 0 0112 20.904a48.627 48.627 0 018.232-4.41 60.46 60.46 0 00-.491-6.347m-15.482 0a50.57 50.57 0 00-2.658-.813A59.905 59.905 0 0112 3.493a59.902 59.902 0 0110.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.697 50.697 0 0112 13.489a50.702 50.702 0 017.74-3.342" />
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-base font-black text-slate-900 font-display">Academic Project Credentials</h2>
                            <p class="text-xs text-slate-500 mt-0.5">Course title, engineering department, institution details, and academic group assignment</p>
                        </div>
                    </div>
                    <span class="px-2.5 py-1 rounded-full text-[10px] font-extrabold uppercase bg-blue-50 text-blue-700 border border-blue-200">
                        Academic
                    </span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                    @foreach($settings->get('academic', collect()) as $s)
                        @php
                            $meta = $fieldMeta[$s->key] ?? [
                                'title' => ucwords(str_replace('_', ' ', $s->key)),
                                'desc' => '',
                            ];
                        @endphp
                        <div>
                            <div class="mb-1.5">
                                <label class="text-xs font-bold text-slate-800">
                                    {{ $meta['title'] }}
                                </label>
                                @if(!empty($meta['desc']))
                                    <p class="text-[11px] text-slate-400 mt-0.5">{{ $meta['desc'] }}</p>
                                @endif
                            </div>
                            <input type="text" 
                                   name="{{ $s->key }}" 
                                   value="{{ $s->value }}" 
                                   placeholder="{{ $meta['placeholder'] ?? '' }}"
                                   class="w-full px-4 py-2.5 rounded-2xl border border-slate-200 bg-slate-50/50 focus:bg-white text-slate-900 text-xs sm:text-sm font-semibold focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 outline-none transition">
                        </div>
                    @endforeach
                </div>
            </div>

        </div>

        <!-- Sleek Floating Action Dock (High-End SaaS Floating Save Bar with Live Status Beacon & Icons) -->
        <div class="fixed bottom-6 left-1/2 -translate-x-1/2 z-50 w-[95%] max-w-2xl pointer-events-none">
            <div class="relative overflow-hidden bg-slate-900/95 backdrop-blur-2xl text-white px-4 py-3 sm:px-6 sm:py-3.5 rounded-2xl sm:rounded-full border border-slate-700/60 shadow-[0_25px_60px_-15px_rgba(0,0,0,0.55),0_0_0_1px_rgba(255,255,255,0.08),0_10px_25px_rgba(99,102,241,0.18)] flex items-center justify-between gap-3 sm:gap-4 pointer-events-auto transition-all">
                
                <!-- Ambient Top Highlight Accent Line -->
                <div class="absolute inset-x-0 top-0 h-[1.5px] bg-gradient-to-r from-transparent via-indigo-400 via-rose-400 to-transparent opacity-80 pointer-events-none"></div>

                <!-- Left: Live Database Indicator & Metadata -->
                <div class="flex items-center gap-3.5 min-w-0">
                    <div class="relative w-10 h-10 rounded-xl sm:rounded-full bg-gradient-to-br from-slate-800 to-slate-800/90 border border-slate-700/80 flex items-center justify-center shrink-0 shadow-inner group">
                        <!-- Multi-layer Database Stack Icon -->
                        <svg class="w-5 h-5 text-indigo-400 group-hover:text-indigo-300 transition-colors" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 6.375c0 2.278-3.694 4.125-8.25 4.125S3.75 8.653 3.75 6.375m16.5 0c0-2.278-3.694-4.125-8.25-4.125S3.75 4.097 3.75 6.375m16.5 0v11.25c0 2.278-3.694 4.125-8.25 4.125s-8.25-1.847-8.25-4.125V6.375m16.5 5.625c0 2.278-3.694 4.125-8.25 4.125s-8.25-1.847-8.25-4.125" />
                        </svg>
                        <!-- Pulsing Status Beacon -->
                        <span class="absolute -top-0.5 -right-0.5 flex h-3 w-3">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-3 w-3 bg-emerald-500 border-2 border-slate-900"></span>
                        </span>
                    </div>

                    <div class="min-w-0">
                        <div class="flex items-center gap-2">
                            <span class="text-xs sm:text-sm font-black text-white font-display tracking-tight truncate">Live Settings Engine</span>
                            <span class="hidden sm:inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[9px] font-black uppercase tracking-wider bg-emerald-500/15 text-emerald-400 border border-emerald-500/30">
                                Realtime Sync
                            </span>
                        </div>
                        <p class="text-[11px] text-slate-400 truncate">
                            Changes apply immediately across the entire marketplace
                        </p>
                    </div>
                </div>

                <!-- Right: Action Buttons -->
                <div class="flex items-center gap-2 sm:gap-3 shrink-0">
                    <!-- Reset / Discard Button -->
                    <button type="reset" 
                            title="Revert form back to current database values"
                            class="px-3 py-2 sm:px-3.5 sm:py-2.5 rounded-xl sm:rounded-full text-xs font-bold text-slate-400 hover:text-white hover:bg-slate-800/90 border border-slate-700/60 transition-all flex items-center gap-1.5 active:scale-95 cursor-pointer">
                        <svg class="w-3.5 h-3.5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0l3.181 3.183a8.25 8.25 0 0013.803-3.7M4.031 9.865a8.25 8.25 0 0113.803-3.7l3.181 3.182m0-4.991v4.99" />
                        </svg>
                        <span class="hidden md:inline">Discard</span>
                    </button>

                    <!-- Save All Settings Primary Button -->
                    <button type="submit" 
                            class="relative inline-flex items-center gap-2 px-5 py-2.5 rounded-xl sm:rounded-full bg-gradient-to-r from-indigo-500 via-indigo-600 to-indigo-700 hover:from-indigo-600 hover:to-indigo-800 text-white font-black text-xs sm:text-xs tracking-wide shadow-lg shadow-indigo-600/35 hover:shadow-indigo-600/55 hover:brightness-110 active:scale-95 transition-all group cursor-pointer border border-indigo-400/30">
                        <svg class="w-4 h-4 text-white group-hover:scale-110 group-hover:rotate-6 transition-transform" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                        </svg>
                        <span>Save All Settings</span>
                    </button>
                </div>

            </div>
        </div>

    </form>
</div>
@endsection
