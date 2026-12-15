<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'ShopNext &bull; Multi-Vendor E-Commerce Marketplace')</title>
    
    <!-- Clear Favicon -->
    <link rel="icon" href="data:,">
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800;900&family=Outfit:wght@400;600;700;800;900&display=swap" rel="stylesheet">

    <!-- FontAwesome 6 Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <!-- Anti-FOUC Night Mode Initializer -->
    <script>
        (function () {
            try {
                if (localStorage.getItem('shopnext_theme') === 'dark') {
                    document.documentElement.classList.add('dark');
                }
            } catch (e) {}
        })();
    </script>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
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
        html {
            scrollbar-gutter: stable;
        }
        body {
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            background-color: #f8fafc;
            color: #0f172a;
        }
        .glass-header {
            background-color: #ffffff;
        }
        ::-webkit-scrollbar {
            width: 8px;
        }
        ::-webkit-scrollbar-track {
            background: #f8fafc;
        }
        ::-webkit-scrollbar-thumb {
            background: #94a3b8;
            border-radius: 4px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #64748b;
        }
        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }
        .no-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
        button, select, [type="button"], [type="submit"], [type="checkbox"], [type="radio"] {
            cursor: pointer !important;
        }

        /* =====================================================================
         * ShopNext Modern Night Mode Design System (High-Contrast Midnight Slate)
         * ===================================================================== */
        html.dark {
            color-scheme: dark;
        }
        html.dark body {
            background-color: #090d16 !important;
            color: #f1f5f9 !important;
        }
        html.dark ::-webkit-scrollbar-track {
            background: #090d16;
        }
        html.dark ::-webkit-scrollbar-thumb {
            background: #334155;
        }
        html.dark ::-webkit-scrollbar-thumb:hover {
            background: #475569;
        }

        /* Header & Footer Surfaces */
        html.dark header {
            background-color: rgba(15, 23, 42, 0.90) !important;
            border-color: #1e293b !important;
        }
        html.dark footer {
            background-color: #0d1322 !important;
            border-color: #1e293b !important;
        }

        /* Primary & Secondary Card Surfaces (explicit opacity variants so hover:bg-* never triggers at rest) */
        html.dark .bg-white,
        html.dark .bg-white\/80,
        html.dark .bg-white\/90,
        html.dark .bg-white\/95 {
            background-color: #111827 !important;
        }
        html.dark .bg-slate-50,
        html.dark .bg-slate-50\/40,
        html.dark .bg-slate-50\/50,
        html.dark .bg-slate-50\/60,
        html.dark .bg-slate-50\/70,
        html.dark .bg-slate-50\/80,
        html.dark .bg-slate-50\/90 {
            background-color: #161f33 !important;
        }
        html.dark .bg-slate-100,
        html.dark .bg-slate-100\/70,
        html.dark .bg-slate-100\/80,
        html.dark .bg-slate-100\/90 {
            background-color: #1a243b !important;
        }
        html.dark .bg-slate-200,
        html.dark .bg-slate-200\/70,
        html.dark .bg-slate-200\/80 {
            background-color: #243047 !important;
        }

        /* Light Gradients in Dark Mode */
        html.dark [class*="from-white"],
        html.dark [class*="from-slate-50"],
        html.dark [class*="from-slate-100"],
        html.dark [class*="to-white"],
        html.dark [class*="to-slate-50"] {
            background-image: none !important;
            background-color: #161f33 !important;
        }
        html.dark [class*="from-indigo-50"],
        html.dark [class*="from-purple-50"],
        html.dark [class*="from-emerald-50"],
        html.dark [class*="from-amber-50"],
        html.dark [class*="from-rose-50"] {
            background-image: linear-gradient(to right, rgba(99, 102, 241, 0.15), #111827) !important;
        }

        /* Borders & Dividers */
        html.dark .border-slate-100,
        html.dark .border-slate-200,
        html.dark .border-slate-200\/90,
        html.dark .border-slate-200\/80,
        html.dark .border-slate-200\/70,
        html.dark .border-slate-300 {
            border-color: #243047 !important;
        }
        html.dark .divide-slate-100 > :not([hidden]) ~ :not([hidden]),
        html.dark .divide-slate-200 > :not([hidden]) ~ :not([hidden]) {
            border-color: #1e293b !important;
        }

        /* High-Contrast Typography */
        html.dark .text-slate-900,
        html.dark .text-slate-950,
        html.dark .text-indigo-950 {
            color: #f8fafc !important;
        }
        html.dark .text-slate-800 {
            color: #e2e8f0 !important;
        }
        html.dark .text-slate-700 {
            color: #cbd5e1 !important;
        }
        html.dark .text-slate-600 {
            color: #94a3b8 !important;
        }
        html.dark .text-slate-500 {
            color: #94a3b8 !important;
        }
        html.dark .text-slate-400 {
            color: #64748b !important;
        }

        /* Keep dark text on bright amber buttons */
        html.dark .bg-amber-500.text-slate-900,
        html.dark .bg-amber-400.text-slate-900 {
            color: #0f172a !important;
        }

        /* Form Inputs, Selects & Textareas */
        html.dark input:not([type="checkbox"]):not([type="radio"]):not([type="color"]),
        html.dark select,
        html.dark textarea {
            background-color: #0b1120 !important;
            border-color: #2c3a54 !important;
            color: #f1f5f9 !important;
        }
        html.dark input::placeholder,
        html.dark textarea::placeholder {
            color: #64748b !important;
        }
        html.dark input:focus,
        html.dark select:focus,
        html.dark textarea:focus {
            border-color: #6366f1 !important;
        }

        /* Jewel-Toned Translucent Badges & Soft Containers */
        html.dark .bg-indigo-50,
        html.dark .bg-indigo-50\/40,
        html.dark .bg-indigo-50\/60,
        html.dark .bg-indigo-50\/70,
        html.dark .bg-indigo-50\/80,
        html.dark .bg-indigo-100,
        html.dark .bg-indigo-100\/80,
        html.dark .bg-indigo-200,
        html.dark .bg-indigo-200\/70 {
            background-color: rgba(99, 102, 241, 0.16) !important;
        }
        html.dark .border-indigo-100,
        html.dark .border-indigo-200,
        html.dark .border-indigo-200\/80,
        html.dark .border-indigo-200\/90 {
            border-color: rgba(99, 102, 241, 0.35) !important;
        }
        html.dark .text-indigo-700,
        html.dark .text-indigo-600,
        html.dark .text-indigo-800,
        html.dark .text-indigo-900\/80,
        html.dark .text-indigo-900\/60 {
            color: #a5b4fc !important;
        }

        html.dark .bg-emerald-50,
        html.dark .bg-emerald-50\/70,
        html.dark .bg-emerald-50\/90,
        html.dark .bg-emerald-100,
        html.dark .bg-emerald-100\/80,
        html.dark .bg-emerald-200,
        html.dark .bg-emerald-200\/70 {
            background-color: rgba(16, 185, 129, 0.16) !important;
        }
        html.dark .border-emerald-100,
        html.dark .border-emerald-200,
        html.dark .border-emerald-200\/90 {
            border-color: rgba(16, 185, 129, 0.35) !important;
        }
        html.dark .text-emerald-600,
        html.dark .text-emerald-700,
        html.dark .text-emerald-800,
        html.dark .text-emerald-950 {
            color: #6ee7b7 !important;
        }

        html.dark .bg-amber-50,
        html.dark .bg-amber-50\/70,
        html.dark .bg-amber-50\/90,
        html.dark .bg-amber-100,
        html.dark .bg-amber-100\/80,
        html.dark .bg-amber-200,
        html.dark .bg-amber-200\/70 {
            background-color: rgba(245, 158, 11, 0.16) !important;
        }
        html.dark .border-amber-100,
        html.dark .border-amber-200,
        html.dark .border-amber-200\/90 {
            border-color: rgba(245, 158, 11, 0.35) !important;
        }
        html.dark .text-amber-600,
        html.dark .text-amber-700,
        html.dark .text-amber-800,
        html.dark .text-amber-900,
        html.dark .text-amber-950 {
            color: #fcd34d !important;
        }

        html.dark .bg-rose-50,
        html.dark .bg-rose-50\/70,
        html.dark .bg-rose-50\/90,
        html.dark .bg-rose-100,
        html.dark .bg-rose-100\/80,
        html.dark .bg-rose-200,
        html.dark .bg-rose-200\/70 {
            background-color: rgba(244, 63, 94, 0.16) !important;
        }
        html.dark .border-rose-100,
        html.dark .border-rose-200,
        html.dark .border-rose-200\/90 {
            border-color: rgba(244, 63, 94, 0.35) !important;
        }
        html.dark .text-rose-600,
        html.dark .text-rose-700,
        html.dark .text-rose-800,
        html.dark .text-rose-950 {
            color: #fda4af !important;
        }

        html.dark .bg-purple-50,
        html.dark .bg-purple-50\/70,
        html.dark .bg-purple-100,
        html.dark .bg-purple-100\/80,
        html.dark .bg-purple-200,
        html.dark .bg-purple-200\/70 {
            background-color: rgba(168, 85, 247, 0.16) !important;
        }
        html.dark .border-purple-100,
        html.dark .border-purple-200 {
            border-color: rgba(168, 85, 247, 0.35) !important;
        }
        html.dark .text-purple-600,
        html.dark .text-purple-700,
        html.dark .text-purple-800 {
            color: #d8b4fe !important;
        }

        html.dark .bg-blue-50,
        html.dark .bg-blue-50\/70,
        html.dark .bg-blue-50\/90,
        html.dark .bg-blue-100,
        html.dark .bg-blue-100\/80,
        html.dark .bg-blue-200,
        html.dark .bg-blue-200\/70 {
            background-color: rgba(59, 130, 246, 0.16) !important;
        }
        html.dark .border-blue-100,
        html.dark .border-blue-200,
        html.dark .border-blue-200\/90 {
            border-color: rgba(59, 130, 246, 0.35) !important;
        }
        html.dark .text-blue-600,
        html.dark .text-blue-700,
        html.dark .text-blue-800,
        html.dark .text-blue-950 {
            color: #93c5fd !important;
        }

        /* Hover states in Dark Mode (including opacity variants like /50, /70, /80) */
        html.dark [class*="hover:bg-slate-50"]:hover,
        html.dark [class*="hover:bg-slate-100"]:hover {
            background-color: #1e293b !important;
        }
        html.dark [class*="hover:bg-indigo-50"]:hover {
            background-color: rgba(99, 102, 241, 0.22) !important;
        }
        html.dark [class*="hover:bg-purple-50"]:hover {
            background-color: rgba(168, 85, 247, 0.22) !important;
        }
        html.dark [class*="hover:bg-emerald-50"]:hover {
            background-color: rgba(16, 185, 129, 0.22) !important;
        }
        html.dark [class*="hover:bg-rose-50"]:hover {
            background-color: rgba(244, 63, 94, 0.22) !important;
        }
    </style>
    @stack('styles')
</head>
<body class="min-h-screen flex flex-col antialiased bg-slate-50 text-slate-900 selection:bg-indigo-600 selection:text-white overflow-x-clip">

    <!-- Global Role-Based Left Sidebar Drawer -->
    @include('partials.sidebar')

    <!-- Unified Top Navigation Header -->
    @include('partials.header')

    <!-- Flash Messages (MVC Session Notifications) -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4 w-full">
        @if (session('success'))
            <div class="flash-banner p-4 mb-4 rounded-2xl bg-emerald-50/90 border border-emerald-200/90 text-emerald-950 flex items-center justify-between shadow-2xs backdrop-blur-sm transition-all duration-300">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-xl bg-emerald-600 text-white flex items-center justify-center shrink-0 shadow-sm shadow-emerald-600/25">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                        </svg>
                    </div>
                    <span class="text-xs sm:text-sm font-bold">{{ session('success') }}</span>
                </div>
                <button type="button" onclick="this.closest('.flash-banner').remove()" class="p-1.5 rounded-xl hover:bg-emerald-100 text-emerald-700 hover:text-emerald-900 transition-colors cursor-pointer" title="Dismiss">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        @endif

        @if (session('info'))
            <div class="flash-banner p-4 mb-4 rounded-2xl bg-blue-50/90 border border-blue-200/90 text-blue-950 flex items-center justify-between shadow-2xs backdrop-blur-sm transition-all duration-300">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-xl bg-blue-600 text-white flex items-center justify-center shrink-0 shadow-sm shadow-blue-600/25">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z" />
                        </svg>
                    </div>
                    <span class="text-xs sm:text-sm font-bold">{{ session('info') }}</span>
                </div>
                <button type="button" onclick="this.closest('.flash-banner').remove()" class="p-1.5 rounded-xl hover:bg-blue-100 text-blue-700 hover:text-blue-900 transition-colors cursor-pointer" title="Dismiss">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        @endif

        @if (session('error'))
            <div class="flash-banner p-4 mb-4 rounded-2xl bg-rose-50/90 border border-rose-200/90 text-rose-950 flex items-center justify-between shadow-2xs backdrop-blur-sm transition-all duration-300">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-xl bg-rose-600 text-white flex items-center justify-center shrink-0 shadow-sm shadow-rose-600/25">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </div>
                    <span class="text-xs sm:text-sm font-bold">{{ session('error') }}</span>
                </div>
                <button type="button" onclick="this.closest('.flash-banner').remove()" class="p-1.5 rounded-xl hover:bg-rose-100 text-rose-700 hover:text-rose-900 transition-colors cursor-pointer" title="Dismiss">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        @endif

        @if ($errors->any())
            <div class="flash-banner p-4 mb-4 rounded-2xl bg-amber-50/90 border border-amber-200/90 text-amber-950 shadow-2xs">
                <div class="flex items-center gap-2 mb-2 font-bold text-xs sm:text-sm text-amber-950">
                    <svg class="w-4 h-4 text-amber-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2.3" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
                    </svg>
                    <span>Please review the following issues:</span>
                </div>
                <ul class="list-disc list-inside text-xs space-y-1 text-amber-900 font-medium ml-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>

    <!-- Main Content Slot -->
    <main class="flex-1 w-full max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        @yield('content')
    </main>

    <!-- Footer (Section 4.23 & 4.24) -->
    <footer class="mt-auto bg-white border-t border-slate-200 py-12 w-full">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8 mb-8">
                <div>
                    <div class="flex items-center text-xl font-black font-display text-slate-900 mb-3">
                        <span>Shop</span><span class="text-indigo-600 ml-0.5">Next</span>
                    </div>
                    <p class="text-xs text-slate-500 leading-relaxed">
                        {{ $siteSettings['site_description'] ?? 'A secure and user-friendly multi-vendor marketplace connecting customers with verified sellers across Bangladesh.' }}
                    </p>
                </div>

                <div>
                    <h4 class="text-xs font-extrabold uppercase tracking-wider text-slate-800 mb-3">Marketplace</h4>
                    <ul class="space-y-2 text-xs text-slate-600 font-medium">
                        <li><a href="{{ route('products.index') }}" class="hover:text-indigo-600 transition">All Products</a></li>
                        <li><a href="{{ route('categories.index') }}" class="hover:text-indigo-600 transition">Browse Categories</a></li>
                        <li><a href="{{ route('cart.index') }}" class="hover:text-indigo-600 transition">Shopping Cart</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="text-xs font-extrabold uppercase tracking-wider text-slate-800 mb-3">Sellers</h4>
                    <ul class="space-y-2 text-xs text-slate-600 font-medium">
                        <li><a href="{{ route('register') }}" class="hover:text-indigo-600 transition">Become a Seller</a></li>
                        <li><a href="{{ route('seller.dashboard') }}" class="hover:text-indigo-600 transition">Seller Dashboard</a></li>
                        <li><a href="{{ route('login') }}" class="hover:text-indigo-600 transition">Seller Login</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="text-xs font-extrabold uppercase tracking-wider text-slate-800 mb-3">Payment Methods</h4>
                    <div class="flex flex-wrap gap-2 text-xs font-bold text-slate-700">
                        <span class="px-3 py-1.5 rounded-xl bg-slate-100 border border-slate-200/80">SSLCommerz</span>
                        <span class="px-3 py-1.5 rounded-xl bg-slate-100 border border-slate-200/80">COD</span>
                    </div>
                </div>
            </div>

            <div class="pt-8 border-t border-slate-100 flex items-center justify-center text-center text-xs text-slate-500">
                <p>&copy; {{ date('Y') }} ShopNext. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- Global Night Mode Toggle Script -->
    <script>
        function syncThemeToggleIcons() {
            const isDark = document.documentElement.classList.contains('dark');
            const sun = document.getElementById('themeIconSun');
            const moon = document.getElementById('themeIconMoon');
            if (sun && moon) {
                sun.classList.toggle('hidden', !isDark);
                moon.classList.toggle('hidden', isDark);
            }
        }

        function toggleShopNextTheme() {
            const html = document.documentElement;
            const willBeDark = !html.classList.contains('dark');
            html.classList.toggle('dark', willBeDark);
            try {
                localStorage.setItem('shopnext_theme', willBeDark ? 'dark' : 'light');
            } catch (e) {}
            syncThemeToggleIcons();
        }

        document.addEventListener('DOMContentLoaded', syncThemeToggleIcons);
    </script>

    @include('partials.ui-dialogs')
    @stack('scripts')
</body>
</html>
