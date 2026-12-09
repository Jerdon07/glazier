@props([
    'paginator',
])

@if ($paginator->hasPages())
    <nav class="flex items-center justify-between gap-4 text-sm" aria-label="Pagination">
        <p class="text-base-content/60 tabular-nums">
            Page {{ $paginator->currentPage() }} of {{ $paginator->lastPage() }}
        </p>

        <div class="join">
            @if ($paginator->onFirstPage())
                <span class="join-item btn btn-sm btn-disabled" aria-disabled="true">
                    <x-lucide-chevron-left class="size-4" /> Prev
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="join-item btn btn-sm">
                    <x-lucide-chevron-left class="size-4" /> Prev
                </a>
            @endif

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="join-item btn btn-sm">
                    Next <x-lucide-chevron-right class="size-4" />
                </a>
            @else
                <span class="join-item btn btn-sm btn-disabled" aria-disabled="true">
                    Next <x-lucide-chevron-right class="size-4" />
                </span>
            @endif
        </div>
    </nav>
@endif
