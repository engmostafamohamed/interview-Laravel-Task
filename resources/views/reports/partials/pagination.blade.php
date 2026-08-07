<nav class="pagination" aria-label="{{ $label ?? 'Pages' }}">
    @if ($paginator->onFirstPage())
        <span class="wide">Previous</span>
    @else
        <a class="wide" href="{{ $paginator->previousPageUrl() }}">Previous</a>
    @endif

    @for ($page = 1; $page <= $paginator->lastPage(); $page++)
        @if ($page === $paginator->currentPage())
            <span>{{ $page }}</span>
        @else
            <a href="{{ $paginator->url($page) }}">{{ $page }}</a>
        @endif
    @endfor

    @if ($paginator->hasMorePages())
        <a class="wide" href="{{ $paginator->nextPageUrl() }}">Next</a>
    @else
        <span class="wide">Next</span>
    @endif
</nav>
