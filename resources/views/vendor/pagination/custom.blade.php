@if ($paginator->hasPages())
    <nav class="wb-pagination" role="navigation" aria-label="Pagination Navigation">
        <div class="wb-page-meta">
            Showing <strong>{{ $paginator->firstItem() ?? 0 }}</strong>–<strong>{{ $paginator->lastItem() ?? 0 }}</strong>
            of <strong>{{ $paginator->total() }}</strong>
        </div>
        <div class="wb-page-links">
            @if ($paginator->onFirstPage())
                <span class="wb-page-btn disabled" aria-disabled="true">&lsaquo; Prev</span>
            @else
                <a class="wb-page-btn" href="{{ $paginator->previousPageUrl() }}" rel="prev">&lsaquo; Prev</a>
            @endif

            @foreach ($elements as $element)
                @if (is_string($element))
                    <span class="wb-page-btn disabled">{{ $element }}</span>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span class="wb-page-btn active" aria-current="page">{{ $page }}</span>
                        @else
                            <a class="wb-page-btn" href="{{ $url }}">{{ $page }}</a>
                        @endif
                    @endforeach
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <a class="wb-page-btn" href="{{ $paginator->nextPageUrl() }}" rel="next">Next &rsaquo;</a>
            @else
                <span class="wb-page-btn disabled" aria-disabled="true">Next &rsaquo;</span>
            @endif
        </div>
    </nav>
@endif
