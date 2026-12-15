<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">
    <title>Sign In &bull; ShopNext &bull; Digitalizing Offline Retail</title>
    <meta name="description" content="Sign in to your ShopNext account to access live store inventory, track customer orders, or manage your retail merchant store.">
    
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
            <a href="{{ route('register') }}" class="px-4 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-extrabold text-xs sm:text-sm border border-indigo-500 shadow-md transition-all duration-200 flex items-center gap-1.5 hover:scale-105 active:scale-95 group">
                <svg class="w-4 h-4 text-indigo-200 group-hover:text-white transition-all shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M18 7.5v3m0 0v3m0-3h3m-3 0h-3m-2.25-4.125a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zM3 19.235v-.11a6.375 6.375 0 0112.75 0v.109A12.318 12.318 0 019.374 21c-2.331 0-4.512-.645-6.374-1.765z" />
                </svg>
                <span>Create Account</span>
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
                            <span>Secure Commerce Hub</span>
                        </div>
                        <h1 class="text-3xl sm:text-4xl font-black font-display text-white tracking-tight leading-tight">
                            Welcome back to <br>
                            <span class="text-indigo-400">ShopNext.</span>
                        </h1>
                        <p class="mt-3 text-xs sm:text-sm text-slate-300 leading-relaxed font-medium">
                            Access live retail store inventory, instant bKash/Nagad payments, and complete order management.
                        </p>
                    </div>

                    <!-- Middle: Solid Feature Cards (No White Inset Shadows, No Glare) -->
                    <div class="my-8 space-y-4">
                        
                        <!-- Feature 1: Live Retail Stock -->
                        <div class="feature-card-dark p-4 rounded-2xl flex items-center gap-4">
                            <div class="w-12 h-12 rounded-xl bg-blue-600 flex items-center justify-center text-white shrink-0 shadow-md">
                                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 10-7.5 0v4.5m11.356-1.993l1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 01-1.12-1.243l1.264-12A1.125 1.125 0 015.513 7.5h12.974c.576 0 1.059.435 1.119 1.007zM8.625 10.5a.375.375 0 11-.75 0 .375.375 0 01.75 0zm7.5 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" />
                                </svg>
                            </div>
                            <div class="flex-1 min-w-0">
                                <div class="flex items-center gap-2">
                                    <h3 class="text-xs sm:text-sm font-black text-white uppercase tracking-wider">Live Retail Stock</h3>
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-extrabold bg-emerald-950 text-emerald-400 border border-emerald-600/40">Real-Time</span>
                                </div>
                                <p class="text-[11px] sm:text-xs text-slate-300 font-medium mt-0.5">Physical shop inventory synchronized 24/7</p>
                            </div>
                        </div>

                        <!-- Feature 2: Verified Merchants & SSLCommerz -->
                        <div class="feature-card-dark p-4 rounded-2xl flex items-center gap-4">
                            <div class="w-12 h-12 rounded-xl bg-purple-600 flex items-center justify-center text-white shrink-0 shadow-md">
                                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z" />
                                </svg>
                            </div>
                            <div class="flex-1 min-w-0">
                                <div class="flex items-center gap-2">
                                    <h3 class="text-xs sm:text-sm font-black text-white uppercase tracking-wider">Verified Merchants</h3>
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-extrabold bg-purple-950 text-purple-400 border border-purple-600/40">Protected</span>
                                </div>
                                <p class="text-[11px] sm:text-xs text-slate-300 font-medium mt-0.5">SSLCommerz instant payments (bKash/Nagad/Cards)</p>
                            </div>
                        </div>

                    </div>

                    <!-- Bottom Trust Strip -->
                    <div class="pt-4 border-t border-slate-800 flex items-center justify-between text-xs text-slate-400">
                        <span class="flex items-center gap-2 font-bold text-slate-300">
                            <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                            256-Bit SSL Encrypted Session
                        </span>
                        <span class="px-2 py-0.5 rounded bg-slate-800 border border-slate-700 font-black text-[10px] text-slate-300">
                            v2.0 Live
                        </span>
                    </div>

                </div>

                <!-- RIGHT COLUMN: The High-Visibility Form -->
                <div class="lg:col-span-7 bg-white p-7 sm:p-10 xl:p-12 flex flex-col justify-between text-slate-900">
                    
                    <div>
                        <!-- Form Header -->
                        <div class="mb-6">
                            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-black uppercase tracking-wider bg-indigo-50 text-indigo-700 border border-indigo-200 mb-2.5">
                                <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                                <span>ShopNext Authentication</span>
                            </div>
                            <h2 class="text-2xl sm:text-3xl font-black font-display text-slate-900 tracking-tight">
                                Sign In to Your Account
                            </h2>
                            <p class="text-xs sm:text-sm text-slate-600 font-semibold mt-1">
                                Access live in-store stock, track orders, or manage your shop
                            </p>
                        </div>

                        <!-- 1-Click Demo Accounts Bar -->
                        <div class="mb-5 p-3.5 rounded-2xl bg-slate-50 border-2 border-slate-200 flex flex-col gap-2">
                            <div class="flex items-center justify-between">
                                <span class="text-xs font-black uppercase tracking-wider text-slate-900 flex items-center gap-1.5">
                                    <svg class="w-4 h-4 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 13.5l10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75z" />
                                    </svg>
                                    1-Click Demo Logins:
                                </span>
                                <span class="text-[11px] font-bold text-indigo-700">Tap to auto-fill</span>
                            </div>
                            <div class="grid grid-cols-3 gap-2">
                                <button 
                                    type="button" 
                                    onclick="fillDemo('admin@shopnext.com', 'admin12345')"
                                    class="px-2.5 py-2 rounded-xl bg-white hover:bg-rose-600 text-slate-900 hover:text-white font-bold text-xs border border-slate-300 hover:border-rose-600 transition shadow-xs flex flex-col items-center gap-0.5 cursor-pointer group"
                                    title="Auto-fill Super Admin credentials"
                                >
                                    <span class="text-[10px] uppercase font-black text-rose-600 group-hover:text-white tracking-wider">Admin</span>
                                    <span class="text-xs font-extrabold truncate w-full text-slate-800 group-hover:text-white">admin@...</span>
                                </button>
                                <button 
                                    type="button" 
                                    onclick="fillDemo('seller@shopnext.com', 'seller12345')"
                                    class="px-2.5 py-2 rounded-xl bg-white hover:bg-purple-600 text-slate-900 hover:text-white font-bold text-xs border border-slate-300 hover:border-purple-600 transition shadow-xs flex flex-col items-center gap-0.5 cursor-pointer group"
                                    title="Auto-fill Merchant Seller credentials"
                                >
                                    <span class="text-[10px] uppercase font-black text-purple-600 group-hover:text-white tracking-wider">Seller</span>
                                    <span class="text-xs font-extrabold truncate w-full text-slate-800 group-hover:text-white">seller@...</span>
                                </button>
                                <button 
                                    type="button" 
                                    onclick="fillDemo('customer@shopnext.com', 'customer12345')"
                                    class="px-2.5 py-2 rounded-xl bg-white hover:bg-emerald-600 text-slate-900 hover:text-white font-bold text-xs border border-slate-300 hover:border-emerald-600 transition shadow-xs flex flex-col items-center gap-0.5 cursor-pointer group"
                                    title="Auto-fill Customer/Buyer credentials"
                                >
                                    <span class="text-[10px] uppercase font-black text-emerald-600 group-hover:text-white tracking-wider">Buyer</span>
                                    <span class="text-xs font-extrabold truncate w-full text-slate-800 group-hover:text-white">customer@...</span>
                                </button>
                            </div>
                        </div>

                        <!-- Flash & Error alerts -->
                        @if (session('success'))
                            <div class="mb-4 p-3.5 rounded-2xl bg-emerald-50 border-2 border-emerald-300 text-emerald-900 text-sm flex items-start gap-2.5 shadow-xs">
                                <svg class="w-5 h-5 text-emerald-600 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                <div>
                                    <p class="font-bold text-emerald-950">Success</p>
                                    <p class="text-xs text-emerald-800 font-semibold mt-0.5">{{ session('success') }}</p>
                                </div>
                            </div>
                        @endif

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

                        <!-- Login Form -->
                        <form action="{{ route('login') }}" method="POST" class="space-y-4" novalidate id="loginForm">
                            @csrf

                            <!-- Email Address Input -->
                            <div>
                                <label for="email" class="block text-xs font-black uppercase tracking-wider text-slate-800 mb-1.5">
                                    Email Address <span class="text-rose-600">*</span>
                                </label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-indigo-600">
                                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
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
                                        placeholder="name@shopnext.com"
                                        class="w-full pl-11 pr-4 py-3 rounded-2xl auth-input"
                                    >
                                </div>
                                @error('email')
                                    <p class="text-xs text-rose-600 mt-1 font-bold">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Password Input -->
                            <div>
                                <div class="flex items-center justify-between mb-1.5">
                                    <label for="password" class="block text-xs font-black uppercase tracking-wider text-slate-800">
                                        Password <span class="text-rose-600">*</span>
                                    </label>
                                    <a href="#" onclick="showShopNextAlert('Password Reset', 'Password reset link will be sent to your registered email.', 'info'); return false;" class="text-xs font-bold text-indigo-600 hover:text-indigo-800 transition">
                                        Forgot password?
                                    </a>
                                </div>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-indigo-600">
                                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z" />
                                        </svg>
                                    </div>
                                    <input 
                                        type="password" 
                                        name="password" 
                                        id="password" 
                                        required 
                                        autocomplete="current-password"
                                        placeholder="Enter your password"
                                        class="w-full pl-11 pr-11 py-3 rounded-2xl auth-input"
                                    >
                                    <button 
                                        type="button" 
                                        id="togglePassword" 
                                        aria-label="Toggle password visibility"
                                        class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-500 hover:text-indigo-600 transition focus:outline-none cursor-pointer"
                                    >
                                        <svg id="eyeIcon" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        </svg>
                                        <svg id="eyeOffIcon" class="w-5 h-5 hidden" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88" />
                                        </svg>
                                    </button>
                                </div>
                                @error('password')
                                    <p class="text-xs text-rose-600 mt-1 font-bold">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Remember Me Checkbox -->
                            <div class="flex items-center justify-between pt-1">
                                <label class="flex items-center gap-2.5 cursor-pointer select-none group">
                                    <input 
                                        type="checkbox" 
                                        name="remember" 
                                        id="remember"
                                        class="w-4 h-4 rounded border-2 border-slate-300 text-indigo-600 focus:ring-indigo-500 cursor-pointer accent-indigo-600"
                                    >
                                    <span class="text-xs sm:text-sm font-bold text-slate-700 group-hover:text-indigo-600 transition-colors">
                                        Remember me on this device
                                    </span>
                                </label>
                            </div>

                            <!-- Submit Button: Pure Solid Indigo (Zero Gradient, Zero White Light Bleed) -->
                            <div class="pt-2">
                                <button 
                                    type="submit" 
                                    id="loginSubmitBtn"
                                    class="w-full group inline-flex items-center justify-center gap-2.5 px-6 py-3.5 rounded-2xl auth-solid-btn font-black text-sm sm:text-base cursor-pointer"
                                >
                                    <span>Sign In to ShopNext</span>
                                    <svg class="w-4 h-4 group-hover:translate-x-1.5 transition-transform" fill="none" viewBox="0 0 24 24" stroke-width="2.8" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                                    </svg>
                                </button>
                            </div>
                        </form>
                    </div>

                    <!-- Switch to Register -->
                    <div class="pt-5 mt-5 border-t-2 border-slate-100 text-center">
                        <p class="text-xs sm:text-sm text-slate-600 font-bold">
                            Don't have an account yet? 
                            <a href="{{ route('register') }}" class="inline-flex items-center gap-1 font-black text-indigo-600 hover:text-indigo-800 transition underline underline-offset-4 decoration-indigo-300 hover:decoration-indigo-600 ml-1 group">
                                <span>Create free account</span>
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
        // Password visibility toggle
        const toggleBtn = document.getElementById('togglePassword');
        const passwordInput = document.getElementById('password');
        const eyeIcon = document.getElementById('eyeIcon');
        const eyeOffIcon = document.getElementById('eyeOffIcon');

        if (toggleBtn && passwordInput) {
            toggleBtn.addEventListener('click', function() {
                const isPassword = passwordInput.type === 'password';
                passwordInput.type = isPassword ? 'text' : 'password';
                eyeIcon.classList.toggle('hidden', isPassword);
                eyeOffIcon.classList.toggle('hidden', !isPassword);
            });
        }

        // Quick demo filler
        function fillDemo(email, pass) {
            const emailInput = document.getElementById('email');
            const passInput = document.getElementById('password');
            if (emailInput && passInput) {
                emailInput.value = email;
                passInput.value = pass;
                emailInput.focus();
            }
        }
    </script>
    @include('partials.ui-dialogs')
</body>
</html>