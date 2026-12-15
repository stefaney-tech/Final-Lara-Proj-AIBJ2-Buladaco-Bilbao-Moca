@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Pagination Navigation" class="flex items-center justify-end gap-1">
        @if ($paginator->onFirstPage())
            <span aria-disabled="true" aria-label="Previous"
                class="inline-flex h-6 w-6 items-center justify-center rounded-lg border border-[#1B1613]/10 text-[#5A6352]">
                <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m15 18-6-6 6-6" />
                </svg>
            </span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="Previous"
                class="inline-flex h-6 w-6 items-center justify-center rounded-lg border border-[#1B1613]/15 text-[#1B1613] transition hover:bg-white/70">
                <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m15 18-6-6 6-6" />
                </svg>
            </a>
        @endif

        @foreach ($elements as $element)
            @if (is_string($element))
                <span aria-disabled="true" class="inline-flex h-6 min-w-6 items-center justify-center px-1 text-[10px] text-[#5A6352]">
                    {{ $element }}
                </span>
            @endif

            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <span aria-current="page"
                            class="inline-flex h-6 min-w-6 items-center justify-center rounded-lg bg-[#1B1613] px-1.5 text-[10px] font-semibold text-white">
                            {{ $page }}
                        </span>
                    @else
                        <a href="{{ $url }}" aria-label="Go to page {{ $page }}"
                            class="inline-flex h-6 min-w-6 items-center justify-center rounded-lg border border-[#1B1613]/10 bg-white/50 px-1.5 text-[10px] text-[#1B1613] transition hover:bg-white">
                            {{ $page }}
                        </a>
                    @endif
                @endforeach
            @endif
        @endforeach

        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="Next"
                class="inline-flex h-6 w-6 items-center justify-center rounded-lg border border-[#1B1613]/15 text-[#1B1613] transition hover:bg-white/70">
                <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m9 18 6-6-6-6" />
                </svg>
            </a>
        @else
            <span aria-disabled="true" aria-label="Next"
                class="inline-flex h-6 w-6 items-center justify-center rounded-lg border border-[#1B1613]/10 text-[#5A6352]">
                <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m9 18 6-6-6-6" />
                </svg>
            </span>
        @endif
    </nav>
@endif
