<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">
    <title>Create Free Account &bull; ShopNext &bull; Digitalizing Offline Retail</title>
    <meta name="description" content="Register for a free ShopNext account as a customer or seller to start buying or selling products online with live store inventory.">
    
    <!-- Clear Favicon -->
    <link rel="icon" href="data:,">
    
    <!-- Google Fonts: Plus Jakarta Sans & Outfit (Matches Home) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&family=Outfit:wght@500;600;700;800;900&display=swap" rel="stylesheet">
    
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif

    <!-- Tailwind CSS with Custom Config -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'system-ui', 'sans-serif'],
                        display: ['"Outfit"', 'system-ui', 'sans-serif'],
                    },
                    colors: {
                        brand: {
                            50: '#eef2ff',
                            100: '#e0e7ff',
                            200: '#c7d2fe',
                            300: '#a5b4fc',
                            400: '#818cf8',
                            500: '#6366f1',
                            600: '#4f46e5',
                            700: '#4338ca',
                            800: '#3730a3',
                            900: '#312e81',
                            950: '#1e1b4b',
                        }
                    }
                }
            }
        }
    </script>

    <style>
        body {
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            background-color: #0b0f19;
            color: #0f172a;
            -webkit-font-smoothing: antialiased;
        }

        /* Pure Dark Slate Background: Clean, Solid, NO White Glares, NO Whitewash */
        .solid-dark-canvas {
            background-color: #0b0f19;
        }

        /* Showcase Left Panel: Clean Solid Midnight Navy (NO WHITE FOG, NO WHITE LIGHT BLEED) */
        .showcase-panel {
            background-color: #0f172a;
        }

        /* Showcase Feature Cards: Solid Dark Slate with Crisp Muted Border (NO WHITE INSET SHADOWS) */
        .feature-card-dark {
            background-color: #1e293b;
            border: 1px solid #334155;
            transition: all 0.2s ease-in-out;
        }
        .feature-card-dark:hover {
            background-color: #243247;
            border-color: #4f46e5;
            transform: translateY(-2px);
        }

        /* High Visibility Input Field:
           - Solid Crisp Slate Border
           - Natural Standard Black Caret (Normal size, normal weight)
           - Standard OS text cursor */
        .auth-input {
            background-color: #ffffff !important;
            border: 2px solid #cbd5e1 !important;
            color: #0f172a !important;
            font-weight: 400 !important;
            font-size: 14px !important;
            cursor: url("data:image/svg+xml,%3Csvg%20xmlns%3D'http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg'%20width%3D'16'%20height%3D'16'%20viewBox%3D'0%200%2016%2016'%20fill%3D'none'%20shape-rendering%3D'crispEdges'%3E%3Cline%20x1%3D'5'%20y1%3D'1.5'%20x2%3D'11'%20y2%3D'1.5'%20stroke%3D'%23000000'%20stroke-width%3D'1'%2F%3E%3Cline%20x1%3D'8'%20y1%3D'1.5'%20x2%3D'8'%20y2%3D'14.5'%20stroke%3D'%23000000'%20stroke-width%3D'1'%2F%3E%3Cline%20x1%3D'5'%20y1%3D'14.5'%20x2%3D'11'%20y2%3D'14.5'%20stroke%3D'%23000000'%20stroke-width%3D'1'%2F%3E%3C%2Fsvg%3E") 8 8, text !important;
            caret-color: #000000 !important;
            transition: all 0.2s ease-in-out !important;
        }

        .auth-input:hover {
            border-color: #4f46e5 !important;
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.12) !important;
        }

        .auth-input:focus {
            border-color: #4338ca !important;
            background-color: #ffffff !important;
            box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.20) !important;
            outline: none !important;
            caret-color: #000000 !important;
        }

        .auth-input::placeholder {
            color: #64748b !important;
            font-weight: 400 !important;
        }

        /* Role Selector Active States */
        .role-customer-active {
            border-color: #4f46e5 !important;
            background-color: #eef2ff !important;
            box-shadow: 0 4px 14px -2px rgba(79, 70, 229, 0.18) !important;
        }
        .role-seller-active {
            border-color: #7c3aed !important;
            background-color: #faf5ff !important;
            box-shadow: 0 4px 14px -2px rgba(124, 58, 237, 0.18) !important;
        }

        /* Solid High-Contrast Primary Button:
           - Solid Indigo Color (NO GRADIENT CONFUSION, NO WHITE ON SIDES)
           - Pure Even Color from edge to edge */
        .auth-solid-btn {
            background-color: #4f46e5 !important;
            color: #ffffff !important;
            border: 2px solid #4338ca !important;
            box-shadow: 0 4px 14px -2px rgba(79, 70, 229, 0.35) !important;
            transition: all 0.2s ease-in-out !important;
        }
        .auth-solid-btn:hover {
            background-color: #4338ca !important;
            border-color: #3730a3 !important;
            box-shadow: 0 6px 20px -2px rgba(79, 70, 229, 0.5) !important;
            transform: translateY(-1px);
        }
        .auth-solid-btn:active {
            transform: scale(0.99);
        }

        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
        }
        ::-webkit-scrollbar-track {
            background: #0b0f19;
        }
        ::-webkit-scrollbar-thumb {
            background: #334155;
            border-radius: 4px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #475569;
        }
    </style>
    @include('partials.night-mode')
</head>
<body class="min-h-[100dvh] solid-dark-canvas text-slate-100 flex flex-col justify-between selection:bg-indigo-600 selection:text-white antialiased relative overflow-x-hidden">

    <!-- Top Navigation Header -->
    <header class="w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-6 pb-2 flex items-center justify-between relative z-20">
        
        <!-- Brand Logo with Live Pulse -->
        <a href="{{ url('/') }}" class="group flex items-center gap-3 transition duration-200">
            <div class="relative w-11 h-11 rounded-2xl bg-indigo-600 flex items-center justify-center shadow-lg shadow-indigo-600/30 border border-indigo-500 group-hover:scale-105 transition-all duration-300">
                <svg class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke-width="2.3" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 10-7.5 0v4.5m11.356-1.993l1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 01-1.12-1.243l1.264-12A1.125 1.125 0 015.513 7.5h12.974c.576 0 1.059.435 1.119 1.007zM8.625 10.5a.375.375 0 11-.75 0 .375.375 0 01.75 0zm7.5 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" />
                </svg>
                <span class="absolute -top-1 -right-1 flex h-3 w-3">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-3 w-3 bg-emerald-500 border-2 border-slate-900"></span>
                </span>
            </div>
            <div class="flex flex-col">
                <div class="flex items-center gap-1.5 leading-none">
                    <span class="text-2xl font-black font-display tracking-tight text-white">
                        Shop<span class="text-indigo-400">Next</span>
                    </span>
                    <span class="px-2 py-0.5 rounded-full text-[10px] font-black uppercase bg-emerald-500/20 text-emerald-400 border border-emerald-500/30">Live 24/7</span>
                </div>
                <span class="text-[10px] font-extrabold text-slate-400 uppercase tracking-widest mt-1">Digitalizing Offline Retail</span>
            </div>
        </a>

        <!-- Right Quick Action Links -->
        <div class="flex items-center gap-2.5 sm:gap-3">
            <button type="button"
                    id="themeToggleBtn"
                    onclick="toggleShopNextTheme()"
                    class="h-9 w-9 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-200 border border-slate-700 transition-all flex items-center justify-center shrink-0 cursor-pointer"
                    title="Toggle Night Mode"
                    aria-label="Toggle Night Mode">
                <svg id="themeIconMoon" class="w-4 h-4 text-slate-300" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21.752 15.002A9.718 9.718 0 0118 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 003 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 009.002-5.998z" />
                </svg>
                <svg id="themeIconSun" class="hidden w-4 h-4 text-amber-400" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2.25m6.364.386l-1.591 1.591M21 12h-2.25m-.386 6.364l-1.591-1.591M12 18.75V21m-4.773-4.227l-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0z" />
                </svg>
            </button>
            <a href="{{ url('/') }}" class="px-4 py-2 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-200 hover:text-white border border-slate-700 text-xs sm:text-sm font-bold flex items-center gap-2 transition duration-200">
                <svg class="w-4 h-4 text-indigo-400" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12l8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" />
                </svg>
                <span>Storefront</span>
            </a>
            <a href="{{ route('login') }}" class="px-4 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-extrabold text-xs sm:text-sm border border-indigo-500 shadow-md transition-all duration-200 flex items-center gap-1.5 hover:scale-105 active:scale-95 group">
                <span>Sign In</span>
                <svg class="w-3.5 h-3.5 text-indigo-200 group-hover:text-white group-hover:translate-x-0.5 transition-all" fill="none" viewBox="0 0 24 24" stroke-width="2.3" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                </svg>
            </a>
        </div>
    </header>

    <!-- Main Content Area: Solid Creative Split-Column Layout -->
    <main class="flex-1 flex items-center justify-center px-4 sm:px-6 lg:px-8 py-6 sm:py-10 relative z-10">
        <div class="w-full max-w-5xl lg:max-w-6xl mx-auto">
            
            <!-- Master Dual-Card Container (Clean Crisp Dark Border, NO White Highlights, NO Fog) -->
            <div class="rounded-3xl overflow-hidden border border-slate-800 shadow-2xl bg-slate-900 grid grid-cols-1 lg:grid-cols-12">
                
                <!-- LEFT COLUMN: The Creative Showcase (Pure Clean Slate-900, Zero White Light Bleed) -->
                <div class="showcase-panel lg:col-span-5 p-8 sm:p-10 xl:p-12 flex flex-col justify-between border-b lg:border-b-0 lg:border-r border-slate-800">
                    
                    <!-- Top Platform Pill & Headline -->
                    <div>
                        <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-slate-800 border border-slate-700 text-xs font-black uppercase tracking-wider text-indigo-400 mb-6">
                            <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                            <span>Join the Commerce Network</span>
                        </div>
                        <h1 class="text-3xl sm:text-4xl font-black font-display text-white tracking-tight leading-tight">
                            Digitalize your physical store in <br>
                            <span class="text-indigo-400">5 minutes.</span>
                        </h1>
                        <p class="mt-3 text-xs sm:text-sm text-slate-300 leading-relaxed font-medium">
                            Whether you're an offline retailer wanting 24/7 online sales or a buyer seeking live neighborhood store stock, ShopNext connects you instantly.
                        </p>
                    </div>

                    <!-- Middle: Solid Feature Cards (No White Inset Shadows, No Glare) -->
                    <div class="my-8 space-y-4">
                        
                        <!-- Feature 1: Retailer Merchant Hub -->
                        <div class="feature-card-dark p-4 rounded-2xl flex items-center gap-4">
                            <div class="w-12 h-12 rounded-xl bg-purple-600 flex items-center justify-center text-white shrink-0 shadow-md">
                                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 21v-7.5a.75.75 0 01.75-.75h3a.75.75 0 01.75.75V21m-4.5 0H2.25A2.25 2.25 0 010 18.75V10.5m18 10.5h3.75A2.25 2.25 0 0024 18.75V10.5M12 3l10.5 7.5H1.5L12 3z" />
                                </svg>
                            </div>
                            <div class="flex-1 min-w-0">
                                <div class="flex items-center gap-2">
                                    <h3 class="text-xs sm:text-sm font-black text-white uppercase tracking-wider">Merchant Seller Hub</h3>
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-extrabold bg-purple-950 text-purple-400 border border-purple-600/40">100% Free</span>
                                </div>
                                <p class="text-[11px] sm:text-xs text-slate-300 font-medium mt-0.5">Automated stock sync, order dispatch &amp; revenue</p>
                            </div>
                        </div>

                        <!-- Feature 2: Buyer Protection & Instant bKash/Nagad -->
                        <div class="feature-card-dark p-4 rounded-2xl flex items-center gap-4">
                            <div class="w-12 h-12 rounded-xl bg-emerald-600 flex items-center justify-center text-white shrink-0 shadow-md">
                                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <div class="flex-1 min-w-0">
                                <div class="flex items-center gap-2">
                                    <h3 class="text-xs sm:text-sm font-black text-white uppercase tracking-wider">Buyer Protection</h3>
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-extrabold bg-emerald-950 text-emerald-400 border border-emerald-600/40">Verified</span>
                                </div>
                                <p class="text-[11px] sm:text-xs text-slate-300 font-medium mt-0.5">SSLCommerz secure escrow &amp; instant refund support</p>
                            </div>
                        </div>

                    </div>

                    <!-- Bottom Trust Strip -->
                    <div class="pt-4 border-t border-slate-800 flex items-center justify-between text-xs text-slate-400">
                        <span class="flex items-center gap-2 font-bold text-slate-300">
                            <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                            256-Bit SSL Encrypted Platform
                        </span>
                        <span class="px-2 py-0.5 rounded bg-slate-800 border border-slate-700 font-black text-[10px] text-slate-300">
                            Zero Fees
                        </span>
                    </div>

                </div>

                <!-- RIGHT COLUMN: The High-Visibility Register Form -->
                <div class="lg:col-span-7 bg-white p-7 sm:p-10 xl:p-12 flex flex-col justify-between text-slate-900">
                    
                    <div>
                        <!-- Form Header -->
                        <div class="mb-5">
                            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-black uppercase tracking-wider bg-indigo-50 text-indigo-700 border border-indigo-200 mb-2">
                                <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                                <span>Free Instant Registration</span>
                            </div>
                            <h2 class="text-2xl sm:text-3xl font-black font-display text-slate-900 tracking-tight">
                                Create Your Free Account
                            </h2>
                            <p class="text-xs sm:text-sm text-slate-600 font-semibold mt-1">
                                Choose your account type and get started in under 1 minute
                            </p>
                        </div>

                        <!-- Flash & Error alerts -->
                        @if (isset($errors) && $errors->any())
                            <div class="mb-4 p-3.5 rounded-2xl bg-rose-50 border-2 border-rose-300 text-rose-900 text-sm flex items-start gap-2.5 shadow-xs">
                                <svg class="w-5 h-5 text-rose-600 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
                                </svg>
                                <div class="flex-1">
                                    <p class="font-black text-rose-950">Please correct the following:</p>
                                    <ul class="mt-1 list-disc list-inside text-xs text-rose-800 font-bold space-y-0.5">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        @endif

                        <!-- Register Form -->
                        <form action="{{ route('register') }}" method="POST" class="space-y-3.5" novalidate id="registerForm">
                            @csrf

                            <!-- Role Selection (Visual Interactive Cards) -->
                            <div>
                                <label class="block text-xs font-black uppercase tracking-wider text-slate-800 mb-1.5">
                                    I want to register as <span class="text-rose-600">*</span>
                                </label>
                                
                                <!-- Hidden radio inputs -->
                                <input type="radio" name="role" id="role_customer" value="customer" class="sr-only" {{ old('role', 'customer') === 'customer' ? 'checked' : '' }}>
                                <input type="radio" name="role" id="role_seller" value="seller" class="sr-only" {{ old('role') === 'seller' ? 'checked' : '' }}>

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3" role="radiogroup" aria-label="Account Role">
                                    
                                    <!-- Customer Card -->
                                    <div 
                                        id="cardCustomer" 
                                        onclick="selectRole('customer')" 
                                        tabindex="0"
                                        onkeydown="if(event.key === ' ' || event.key === 'Enter') { selectRole('customer'); event.preventDefault(); }"
                                        class="relative p-3 rounded-2xl border-2 cursor-pointer transition-all duration-200 select-none flex items-start gap-3 bg-white border-slate-300 hover:border-indigo-500 {{ old('role', 'customer') === 'customer' ? 'role-customer-active' : '' }}"
                                    >
                                        <div class="w-8 h-8 rounded-xl bg-indigo-100 text-indigo-700 flex items-center justify-center shrink-0">
                                            <svg class="w-4 h-4 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke-width="2.3" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 10-7.5 0v4.5m11.356-1.993l1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 01-1.12-1.243l1.264-12A1.125 1.125 0 015.513 7.5h12.974c.576 0 1.059.435 1.119 1.007zM8.625 10.5a.375.375 0 11-.75 0 .375.375 0 01.75 0zm7.5 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" />
                                            </svg>
                                        </div>
                                        <div class="flex-1 pr-4">
                                            <div class="flex items-center gap-1.5">
                                                <span class="text-xs font-black text-slate-950">Customer</span>
                                                <span class="text-[9px] uppercase font-black px-1.5 py-0.5 rounded-md bg-indigo-100 text-indigo-800 border border-indigo-200">Buyer</span>
                                            </div>
                                            <p class="text-[11px] text-slate-600 font-bold mt-0.5 leading-snug">Shop items &amp; track orders</p>
                                        </div>
                                        <div class="check-icon-customer absolute top-3 right-3 {{ old('role', 'customer') === 'customer' ? 'text-indigo-600' : 'text-slate-300' }}">
                                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                            </svg>
                                        </div>
                                    </div>

                                    <!-- Seller Card -->
                                    <div 
                                        id="cardSeller" 
                                        onclick="selectRole('seller')" 
                                        tabindex="0"
                                        onkeydown="if(event.key === ' ' || event.key === 'Enter') { selectRole('seller'); event.preventDefault(); }"
                                        class="relative p-3 rounded-2xl border-2 cursor-pointer transition-all duration-200 select-none flex items-start gap-3 bg-white border-slate-300 hover:border-purple-500 {{ old('role') === 'seller' ? 'role-seller-active' : '' }}"
                                    >
                                        <div class="w-8 h-8 rounded-xl bg-purple-100 text-purple-700 flex items-center justify-center shrink-0">
                                            <svg class="w-4 h-4 text-purple-600" fill="none" viewBox="0 0 24 24" stroke-width="2.3" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 21v-7.5a.75.75 0 01.75-.75h3a.75.75 0 01.75.75V21m-4.5 0H2.25A2.25 2.25 0 010 18.75V10.5m18 10.5h3.75A2.25 2.25 0 0024 18.75V10.5M12 3l10.5 7.5H1.5L12 3z" />
                                            </svg>
                                        </div>
                                        <div class="flex-1 pr-4">
                                            <div class="flex items-center gap-1.5">
                                                <span class="text-xs font-black text-slate-950">Seller</span>
                                                <span class="text-[9px] uppercase font-black px-1.5 py-0.5 rounded-md bg-purple-100 text-purple-800 border border-purple-200">Merchant</span>
                                            </div>
                                            <p class="text-[11px] text-slate-600 font-bold mt-0.5 leading-snug">Sell products &amp; manage store</p>
                                        </div>
                                        <div class="check-icon-seller absolute top-3 right-3 {{ old('role') === 'seller' ? 'text-purple-600' : 'text-slate-300' }}">
                                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                            </svg>
                                        </div>
                                    </div>

                                </div>
                                @error('role')
                                    <p class="text-xs text-rose-600 mt-1 font-bold">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Name and Phone Row -->
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                
                                <!-- Full Name -->
                                <div>
                                    <label for="name" class="block text-xs font-black uppercase tracking-wider text-slate-800 mb-1">
                                        Full Name <span class="text-rose-600">*</span>
                                    </label>
                                    <div class="relative">
                                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-indigo-600">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2.3" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                                            </svg>
                                        </div>
                                        <input 
                                            type="text" 
                                            name="name" 
                                            id="name" 
                                            value="{{ old('name') }}" 
                                            required 
                                            autocomplete="name"
                                            placeholder="e.g. John Doe"
                                            class="w-full pl-9 pr-3.5 py-2.5 rounded-2xl auth-input"
                                        >
                                    </div>
                                    @error('name')
                                        <p class="text-xs text-rose-600 mt-1 font-bold">{{ $message }}</p>
                                    @enderror
                                </div>

                                <!-- Phone Number -->
                                <div>
                                    <label for="phone" class="block text-xs font-black uppercase tracking-wider text-slate-800 mb-1">
                                        Phone Number <span class="text-slate-500 font-semibold lowercase">(optional)</span>
                                    </label>
                                    <div class="relative">
                                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-indigo-600">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2.3" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 01-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z" />
                                            </svg>
                                        </div>
                                        <input 
                                            type="tel" 
                                            name="phone" 
                                            id="phone" 
                                            value="{{ old('phone') }}" 
                                            autocomplete="tel"
                                            placeholder="e.g. +880 1712-345678"
                                            class="w-full pl-9 pr-3.5 py-2.5 rounded-2xl auth-input"
                                        >
                                    </div>
                                    @error('phone')
                                        <p class="text-xs text-rose-600 mt-1 font-bold">{{ $message }}</p>
                                    @enderror
                                </div>

                            </div>

                            <!-- Email Address -->
                            <div>
                                <label for="email" class="block text-xs font-black uppercase tracking-wider text-slate-800 mb-1">
                                    Email Address <span class="text-rose-600">*</span>
                                </label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-indigo-600">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75" />
                                        </svg>
                                    </div>
                                    <input 
                                        type="email" 
                                        name="email" 
                                        id="email" 
                                        value="{{ old('email') }}" 
                                        required 
                                        autocomplete="email"
                                        placeholder="e.g. name@shopnext.com"
                                        class="w-full pl-9 pr-3.5 py-2.5 rounded-2xl auth-input"
                                    >
                                </div>
                                @error('email')
                                    <p class="text-xs text-rose-600 mt-1 font-bold">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Passwords Grid (2 columns) -->
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                
                                <!-- Password -->
                                <div>
                                    <label for="password" class="block text-xs font-black uppercase tracking-wider text-slate-800 mb-1">
                                        Password <span class="text-rose-600">*</span>
                                    </label>
                                    <div class="relative">
                                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-indigo-600">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2.3" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z" />
                                            </svg>
                                        </div>
                                        <input 
                                            type="password" 
                                            name="password" 
                                            id="password" 
                                            required 
                                            autocomplete="new-password"
                                            placeholder="Min. 6 chars"
                                            class="w-full pl-9 pr-9 py-2.5 rounded-2xl auth-input"
                                        >
                                        <button 
                                            type="button" 
                                            id="togglePassword" 
                                            aria-label="Toggle password"
                                            class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-500 hover:text-indigo-600 transition focus:outline-none cursor-pointer"
                                        >
                                            <svg id="eyeIcon" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2.3" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            </svg>
                                            <svg id="eyeOffIcon" class="w-4 h-4 hidden" fill="none" viewBox="0 0 24 24" stroke-width="2.3" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88" />
                                            </svg>
                                        </button>
                                    </div>
                                    @error('password')
                                        <p class="text-xs text-rose-600 mt-1 font-bold">{{ $message }}</p>
                                    @enderror
                                </div>

                                <!-- Confirm Password -->
                                <div>
                                    <label for="password_confirmation" class="block text-xs font-black uppercase tracking-wider text-slate-800 mb-1">
                                        Confirm Password <span class="text-rose-600">*</span>
                                    </label>
                                    <div class="relative">
                                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-indigo-600">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2.3" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z" />
                                            </svg>
                                        </div>
                                        <input 
                                            type="password" 
                                            name="password_confirmation" 
                                            id="password_confirmation" 
                                            required 
                                            autocomplete="new-password"
                                            placeholder="Repeat password"
                                            class="w-full pl-9 pr-9 py-2.5 rounded-2xl auth-input"
                                        >
                                        <button 
                                            type="button" 
                                            id="toggleConfirmPassword" 
                                            aria-label="Toggle confirm password"
                                            class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-500 hover:text-indigo-600 transition focus:outline-none cursor-pointer"
                                        >
                                            <svg id="confirmEyeIcon" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2.3" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            </svg>
                                            <svg id="confirmEyeOffIcon" class="w-4 h-4 hidden" fill="none" viewBox="0 0 24 24" stroke-width="2.3" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88" />
                                            </svg>
                                        </button>
                                    </div>
                                </div>

                            </div>

                            <!-- Password strength & match feedback -->
                            <div class="space-y-1 pt-0.5">
                                <div class="flex items-center justify-between text-xs font-bold text-slate-700">
                                    <span>Strength: <strong id="strengthLabel" class="text-slate-800">None</strong></span>
                                    <span id="matchFeedback" class="hidden font-black text-emerald-600">✓ Passwords match</span>
                                </div>
                                <div class="w-full bg-slate-200 rounded-full h-1.5 overflow-hidden border border-slate-300">
                                    <div id="strengthBar" class="h-full w-0 bg-slate-400 transition-all duration-300"></div>
                                </div>
                            </div>

                            <!-- Agreement Checkbox -->
                            <div class="pt-1">
                                <label class="flex items-start gap-2.5 cursor-pointer select-none group">
                                    <input 
                                        type="checkbox" 
                                        required 
                                        name="terms" 
                                        id="terms" 
                                        checked
                                        class="w-4 h-4 mt-0.5 rounded border-2 border-slate-400 text-indigo-600 focus:ring-indigo-500 cursor-pointer accent-indigo-600 shrink-0"
                                    >
                                    <span class="text-xs text-slate-800 font-bold leading-snug">
                                        I agree to the <a href="#" class="text-indigo-600 hover:text-indigo-800 hover:underline font-black" onclick="showShopNextAlert('Terms of Service', 'You are agreeing to our fair commerce, privacy, and retail fulfillment policies.', 'info'); return false;">Terms of Service</a> &amp; <a href="#" class="text-indigo-600 hover:text-indigo-800 hover:underline font-black" onclick="showShopNextAlert('Privacy Policy', 'Your personal and payment data is secured with 256-bit encryption.', 'info'); return false;">Privacy Policy</a>.
                                    </span>
                                </label>
                            </div>

                            <!-- Submit Button: Pure Solid Indigo (Zero Gradient, Zero White Light Bleed) -->
                            <div class="pt-2">
                                <button 
                                    type="submit" 
                                    id="registerSubmitBtn"
                                    class="w-full group inline-flex items-center justify-center gap-2.5 px-6 py-3.5 rounded-2xl auth-solid-btn font-black text-sm sm:text-base cursor-pointer"
                                >
                                    <span>Create Free Account</span>
                                    <svg class="w-4 h-4 group-hover:translate-x-1.5 transition-transform" fill="none" viewBox="0 0 24 24" stroke-width="2.8" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                                    </svg>
                                </button>
                            </div>

                        </form>
                    </div>

                    <!-- Bottom Sign In Callout -->
                    <div class="pt-4 mt-4 border-t-2 border-slate-100 text-center">
                        <p class="text-xs sm:text-sm text-slate-600 font-bold">
                            Already have an account? 
                            <a href="{{ route('login') }}" class="inline-flex items-center gap-1 font-black text-indigo-600 hover:text-indigo-800 transition underline underline-offset-4 decoration-indigo-300 hover:decoration-indigo-600 ml-1 group">
                                <span>Sign in here</span>
                                <svg class="w-3.5 h-3.5 text-indigo-500 group-hover:translate-x-0.5 transition-transform" fill="none" viewBox="0 0 24 24" stroke-width="2.3" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                                </svg>
                            </a>
                        </p>
                    </div>

                </div>

            </div>

        </div>
    </main>

    <!-- Footer -->
    <footer class="py-4 text-center text-xs font-semibold text-slate-400">
        &copy; {{ date('Y') }} ShopNext &bull; Digitalizing Offline Retail Platform &bull; All Rights Reserved.
    </footer>

    <!-- Interactive Scripts -->
    <script>
        function selectRole(role) {
            const customerRadio = document.getElementById('role_customer');
            const sellerRadio = document.getElementById('role_seller');
            const cardCustomer = document.getElementById('cardCustomer');
            const cardSeller = document.getElementById('cardSeller');
            const customerIcon = document.querySelector('.check-icon-customer');
            const sellerIcon = document.querySelector('.check-icon-seller');

            if (role === 'customer') {
                customerRadio.checked = true;
                sellerRadio.checked = false;
                cardCustomer.classList.add('role-customer-active');
                cardCustomer.classList.remove('border-slate-300');
                cardSeller.classList.remove('role-seller-active');
                cardSeller.classList.add('border-slate-300');
                if (customerIcon) {
                    customerIcon.classList.add('text-indigo-600');
                    customerIcon.classList.remove('text-slate-300');
                }
                if (sellerIcon) {
                    sellerIcon.classList.remove('text-purple-600');
                    sellerIcon.classList.add('text-slate-300');
                }
            } else {
                customerRadio.checked = false;
                sellerRadio.checked = true;
                cardSeller.classList.add('role-seller-active');
                cardSeller.classList.remove('border-slate-300');
                cardCustomer.classList.remove('role-customer-active');
                cardCustomer.classList.add('border-slate-300');
                if (sellerIcon) {
                    sellerIcon.classList.add('text-purple-600');
                    sellerIcon.classList.remove('text-slate-300');
                }
                if (customerIcon) {
                    customerIcon.classList.remove('text-indigo-600');
                    customerIcon.classList.add('text-slate-300');
                }
            }
        }

        // Password visibility toggles
        const togglePassword = document.getElementById('togglePassword');
        const passwordInput = document.getElementById('password');
        const eyeIcon = document.getElementById('eyeIcon');
        const eyeOffIcon = document.getElementById('eyeOffIcon');

        if (togglePassword && passwordInput) {
            togglePassword.addEventListener('click', function() {
                const isPassword = passwordInput.type === 'password';
                passwordInput.type = isPassword ? 'text' : 'password';
                eyeIcon.classList.toggle('hidden', isPassword);
                eyeOffIcon.classList.toggle('hidden', !isPassword);
            });
        }

        const toggleConfirmPassword = document.getElementById('toggleConfirmPassword');
        const confirmPasswordInput = document.getElementById('password_confirmation');
        const confirmEyeIcon = document.getElementById('confirmEyeIcon');
        const confirmEyeOffIcon = document.getElementById('confirmEyeOffIcon');

        if (toggleConfirmPassword && confirmPasswordInput) {
            toggleConfirmPassword.addEventListener('click', function() {
                const isPassword = confirmPasswordInput.type === 'password';
                confirmPasswordInput.type = isPassword ? 'text' : 'password';
                confirmEyeIcon.classList.toggle('hidden', isPassword);
                confirmEyeOffIcon.classList.toggle('hidden', !isPassword);
            });
        }

        // Live Password Strength & Match Feedback
        const strengthBar = document.getElementById('strengthBar');
        const strengthLabel = document.getElementById('strengthLabel');
        const matchFeedback = document.getElementById('matchFeedback');

        function checkPasswords() {
            const pass = passwordInput ? passwordInput.value : '';
            const confirm = confirmPasswordInput ? confirmPasswordInput.value : '';

            // Strength calculation
            let strength = 0;
            if (pass.length >= 6) strength += 25;
            if (pass.length >= 8) strength += 25;
            if (/[0-9]/.test(pass)) strength += 25;
            if (/[^A-Za-z0-9]/.test(pass)) strength += 25;

            if (strengthBar && strengthLabel) {
                strengthBar.style.width = strength + '%';
                if (strength === 0) {
                    strengthLabel.innerText = 'None';
                    strengthLabel.className = 'text-slate-800';
                    strengthBar.className = 'h-full bg-slate-300 transition-all duration-300';
                } else if (strength <= 25) {
                    strengthLabel.innerText = 'Weak';
                    strengthLabel.className = 'text-rose-600';
                    strengthBar.className = 'h-full bg-rose-500 transition-all duration-300';
                } else if (strength <= 50) {
                    strengthLabel.innerText = 'Fair';
                    strengthLabel.className = 'text-amber-600';
                    strengthBar.className = 'h-full bg-amber-500 transition-all duration-300';
                } else if (strength <= 75) {
                    strengthLabel.innerText = 'Good';
                    strengthLabel.className = 'text-indigo-600';
                    strengthBar.className = 'h-full bg-indigo-500 transition-all duration-300';
                } else {
                    strengthLabel.innerText = 'Strong';
                    strengthLabel.className = 'text-emerald-600';
                    strengthBar.className = 'h-full bg-emerald-500 transition-all duration-300';
                }
            }

            // Match feedback
            if (matchFeedback) {
                if (confirm && pass === confirm) {
                    matchFeedback.classList.remove('hidden');
                } else {
                    matchFeedback.classList.add('hidden');
                }
            }
        }

        if (passwordInput) passwordInput.addEventListener('input', checkPasswords);
        if (confirmPasswordInput) confirmPasswordInput.addEventListener('input', checkPasswords);
    </script>
    @include('partials.ui-dialogs')
</body>
</html>