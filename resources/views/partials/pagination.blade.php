@if ($paginator->hasPages())
    @php
        $current = $paginator->currentPage();
        $last = $paginator->lastPage();
        $pages = [];

        if ($last <= 5) {
            $pages = range(1, $last);
        } elseif ($current <= 2) {
            $pages = [1, 2, 3, '...', $last];
        } elseif ($current >= $last - 1) {
            $pages = [1, '...', $last - 2, $last - 1, $last];
        } else {
            $pages = [1];
            if ($current - 1 > 2) {
                $pages[] = '...';
            }
            for ($i = max(2, $current - 1); $i <= min($last - 1, $current + 1); $i++) {
                $pages[] = $i;
            }
            if ($current + 1 < $last - 1) {
                $pages[] = '...';
            }
            $pages[] = $last;
        }
    @endphp

    <nav role="navigation" aria-label="Pagination Navigation" class="flex flex-col sm:flex-row items-center justify-between gap-3 bg-white rounded-2xl px-4 py-3 border border-slate-200/90 shadow-2xs">
        <div class="text-xs font-medium text-slate-500">
            Showing <span class="font-bold text-slate-800">{{ $paginator->firstItem() }}</span>
            &ndash;
            <span class="font-bold text-slate-800">{{ $paginator->lastItem() }}</span>
            of <span class="font-bold text-slate-800">{{ $paginator->total() }}</span> results
        </div>

        <div class="flex items-center gap-1.5">
            {{-- Previous Page Link --}}
            @if ($paginator->onFirstPage())
                <span class="w-9 h-9 rounded-xl bg-slate-50 border border-slate-200/80 text-slate-300 flex items-center justify-center cursor-not-allowed" aria-disabled="true">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2.3" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5" /></svg>
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="w-9 h-9 rounded-xl bg-white hover:bg-indigo-50 border border-slate-200 hover:border-indigo-300 text-slate-600 hover:text-indigo-600 flex items-center justify-center transition shadow-2xs" aria-label="Previous">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2.3" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5" /></svg>
                </a>
            @endif

            {{-- Compact Page Numbers --}}
            @foreach ($pages as $page)
                @if ($page === '...')
                    <span class="px-1.5 text-xs font-extrabold text-slate-400 select-none">...</span>
                @elseif ($page == $current)
                    <span aria-current="page" class="min-w-[36px] h-9 px-2.5 rounded-xl bg-indigo-600 border border-indigo-600 text-white text-xs font-extrabold flex items-center justify-center shadow-sm shadow-indigo-600/25">
                        {{ $page }}
                    </span>
                @else
                    <a href="{{ $paginator->url($page) }}" class="min-w-[36px] h-9 px-2.5 rounded-xl bg-white hover:bg-indigo-50 border border-slate-200 hover:border-indigo-300 text-slate-700 hover:text-indigo-600 text-xs font-bold flex items-center justify-center transition shadow-2xs">
                        {{ $page }}
                    </a>
                @endif
            @endforeach

            {{-- Next Page Link --}}
            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="w-9 h-9 rounded-xl bg-white hover:bg-indigo-50 border border-slate-200 hover:border-indigo-300 text-slate-600 hover:text-indigo-600 flex items-center justify-center transition shadow-2xs" aria-label="Next">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2.3" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" /></svg>
                </a>
            @else
                <span class="w-9 h-9 rounded-xl bg-slate-50 border border-slate-200/80 text-slate-300 flex items-center justify-center cursor-not-allowed" aria-disabled="true">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2.3" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" /></svg>
                </span>
            @endif
        </div>
    </nav>
@endif
