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

<style>
    /* =====================================================================
     * ShopNext Modern Night Mode Design System (High-Contrast Midnight Slate)
     * ===================================================================== */
    html.dark {
        color-scheme: dark;
    }
    html.dark body,
    html.dark .ambient-light-bg {
        background-color: #090d16 !important;
        color: #f1f5f9 !important;
    }
    html.dark .glass-nav {
        background-color: rgba(15, 23, 42, 0.92) !important;
        border-color: #1e293b !important;
    }
    html.dark .clean-card {
        background: #111827 !important;
        border-color: #243047 !important;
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
        caret-color: #818cf8 !important;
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
    html.dark .bg-indigo-50\/50,
    html.dark .bg-indigo-50\/60,
    html.dark .bg-indigo-50\/70,
    html.dark .bg-indigo-50\/80,
    html.dark .bg-indigo-50\/90,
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
    html.dark .bg-emerald-50\/50,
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
    html.dark .bg-amber-50\/50,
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
    html.dark .bg-rose-50\/50,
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
    html.dark .bg-purple-50\/50,
    html.dark .bg-purple-50\/70,
    html.dark .bg-purple-100,
    html.dark .bg-purple-100\/80,
    html.dark .bg-purple-200,
    html.dark .bg-purple-200\/70,
    html.dark .bg-violet-50,
    html.dark .bg-violet-50\/50,
    html.dark .bg-violet-100,
    html.dark .bg-violet-200 {
        background-color: rgba(168, 85, 247, 0.16) !important;
    }
    html.dark .border-purple-100,
    html.dark .border-purple-200,
    html.dark .border-violet-100,
    html.dark .border-violet-200 {
        border-color: rgba(168, 85, 247, 0.35) !important;
    }
    html.dark .text-purple-600,
    html.dark .text-purple-700,
    html.dark .text-purple-800,
    html.dark .text-violet-600,
    html.dark .text-violet-700 {
        color: #d8b4fe !important;
    }

    html.dark .bg-blue-50,
    html.dark .bg-blue-50\/50,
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

    html.dark .bg-sky-50,
    html.dark .bg-sky-50\/50,
    html.dark .bg-sky-50\/70,
    html.dark .bg-sky-100 {
        background-color: rgba(14, 165, 233, 0.16) !important;
    }
    html.dark .border-sky-100,
    html.dark .border-sky-200 {
        border-color: rgba(14, 165, 233, 0.35) !important;
    }
    html.dark .text-sky-600,
    html.dark .text-sky-700 {
        color: #7dd3fc !important;
    }

    /* Auth Role Selector Active States in Dark Mode */
    html.dark .role-customer-active {
        background-color: rgba(99, 102, 241, 0.18) !important;
        border-color: #6366f1 !important;
    }
    html.dark .role-seller-active {
        background-color: rgba(168, 85, 247, 0.18) !important;
        border-color: #a855f7 !important;
    }

    /* Hover states in Dark Mode */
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
