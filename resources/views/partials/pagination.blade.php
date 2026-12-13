{{-- Uso: $lista->links('partials.pagination') --}}
@if ($paginator->hasPages())
    <div class="pagination">
        <span>
            Mostrando {{ $paginator->firstItem() }}–{{ $paginator->lastItem() }}
            de {{ $paginator->total() }}
        </span>

        <nav>
            @if ($paginator->onFirstPage())
                <span class="page disabled">‹</span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}">‹</a>
            @endif

            @foreach (range(max(1, $paginator->currentPage() - 2), min($paginator->lastPage(), $paginator->currentPage() + 2)) as $page)
                @if ($page === $paginator->currentPage())
                    <span class="page current">{{ $page }}</span>
                @else
                    <a href="{{ $paginator->url($page) }}">{{ $page }}</a>
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}">›</a>
            @else
                <span class="page disabled">›</span>
            @endif
        </nav>
    </div>
@endif
