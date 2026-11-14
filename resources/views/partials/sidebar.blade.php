<!-- ShopNext Mobile Slide-Over Left Sidebar Navigation Drawer -->
<div id="shopnextSidebarBackdrop" 
     onclick="toggleShopNextSidebar()" 
     class="fixed inset-0 bg-slate-950/60 backdrop-blur-xs z-50 transition-opacity duration-300 opacity-0 pointer-events-none lg:hidden"
     aria-hidden="true">
</div>

<aside id="shopnextSidebar" 
       class="fixed top-0 left-0 bottom-0 w-80 max-w-[85vw] bg-slate-900 text-slate-100 z-50 shadow-2xl flex flex-col transform -translate-x-full transition-transform duration-300 ease-in-out border-r border-slate-800 lg:hidden"
       aria-label="Mobile Sidebar Navigation">
    
    <!-- Sidebar Header -->
    <div class="p-5 border-b border-slate-800 flex items-center justify-between gap-3 bg-slate-950/80 shrink-0">
        <a href="{{ url('/') }}" class="flex items-center gap-3 group">
            <div class="relative w-10 h-10 rounded-2xl flex items-center justify-center bg-indigo-600 border border-indigo-500 shadow-md group-hover:scale-105 transition-transform">
                <svg class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke-width="2.3" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 10-7.5 0v4.5m11.356-1.993l1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 01-1.12-1.243l1.264-12A1.125 1.125 0 015.513 7.5h12.974c.576 0 1.059.435 1.119 1.007zM8.625 10.5a.375.375 0 11-.75 0 .375.375 0 01.75 0zm7.5 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" />
                </svg>
                <span class="absolute -top-1 -right-1 flex h-2.5 w-2.5">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-emerald-500"></span>
                </span>
            </div>
            <div class="flex flex-col">
                <div class="flex items-center text-xl font-black font-display tracking-tight text-white">
                    <span>Shop</span><span class="text-indigo-400 ml-0.5">Next</span>
                </div>
                <span class="text-[10px] uppercase font-bold tracking-widest text-slate-400">
                    Marketplace Menu
                </span>
            </div>
        </a>

        <!-- Close Drawer Button -->
        <button type="button" 
                onclick="toggleShopNextSidebar()" 
                class="w-9 h-9 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-400 hover:text-white flex items-center justify-center transition border border-slate-700 cursor-pointer" 
                aria-label="Close navigation">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
    </div>

    <!-- Scrollable Navigation Content -->
    <div class="flex-1 overflow-y-auto p-4">
        @include('partials.sidebar-nav')
    </div>

</aside>

<!-- Global Script to Toggle Sidebar on Mobile -->
<script>
    function toggleShopNextSidebar() {
        const sidebar = document.getElementById('shopnextSidebar');
        const backdrop = document.getElementById('shopnextSidebarBackdrop');
        if (!sidebar || !backdrop) return;

        const isClosed = sidebar.classList.contains('-translate-x-full');
        if (isClosed) {
            sidebar.classList.remove('-translate-x-full');
            sidebar.classList.add('translate-x-0');
            backdrop.classList.remove('opacity-0', 'pointer-events-none');
            backdrop.classList.add('opacity-100', 'pointer-events-auto');
            document.body.style.overflow = 'hidden';
        } else {
            sidebar.classList.remove('translate-x-0');
            sidebar.classList.add('-translate-x-full');
            backdrop.classList.remove('opacity-100', 'pointer-events-auto');
            backdrop.classList.add('opacity-0', 'pointer-events-none');
            document.body.style.overflow = '';
        }
    }

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            const sidebar = document.getElementById('shopnextSidebar');
            if (sidebar && !sidebar.classList.contains('-translate-x-full')) {
                toggleShopNextSidebar();
            }
        }
    });
</script>
