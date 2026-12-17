@if ($paginator->hasPages())
    <div class="pagination-wrap">
        <div class="pagination-info">
            Menampilkan {{ $paginator->firstItem() }}–{{ $paginator->lastItem() }} dari {{ $paginator->total() }} data
        </div>
        <div class="pagination-links">
            @if ($paginator->onFirstPage())
                <span class="page-link disabled">&laquo; Prev</span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" class="page-link">&laquo; Prev</a>
            @endif

            @foreach ($elements as $element)
                @if (is_string($element))
                    <span class="page-link disabled">{{ $element }}</span>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span class="page-link active">{{ $page }}</span>
                        @else
                            <a href="{{ $url }}" class="page-link">{{ $page }}</a>
                        @endif
                    @endforeach
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" class="page-link">Next &raquo;</a>
            @else
                <span class="page-link disabled">Next &raquo;</span>
            @endif
        </div>
    </div>
@endif
