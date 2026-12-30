@if ($paginator->hasPages())
    <nav class="wb-pagination" role="navigation" aria-label="Pagination Navigation">
        <div class="wb-page-links">
            @if ($paginator->onFirstPage())
                <span class="wb-page-btn disabled" aria-disabled="true">&lsaquo; Prev</span>
            @else
                <a class="wb-page-btn" href="{{ $paginator->previousPageUrl() }}" rel="prev">&lsaquo; Prev</a>
            @endif

            @if ($paginator->hasMorePages())
                <a class="wb-page-btn" href="{{ $paginator->nextPageUrl() }}" rel="next">Next &rsaquo;</a>
            @else
                <span class="wb-page-btn disabled" aria-disabled="true">Next &rsaquo;</span>
            @endif
        </div>
    </nav>
@endif
