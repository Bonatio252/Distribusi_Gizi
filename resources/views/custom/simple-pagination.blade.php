@if ($paginator->hasPages())
    <nav aria-label="Pagination">
        <ul class="pagination justify-content-center mb-0">
            {{-- First Page Link --}}
            @if ($paginator->onFirstPage())
                <li class="page-item disabled">
                    <span class="page-link">1</span>
                </li>
            @else
                <li class="page-item">
                    <a class="page-link" href="{{ $paginator->url(1) }}">1</a>
                </li>
            @endif

            {{-- Show dots if there are many pages before current --}}
            @if($paginator->currentPage() > 4)
                <li class="page-item disabled">
                    <span class="page-link">...</span>
                </li>
            @endif

            {{-- Show 2 pages before current page --}}
            @for ($i = max(2, $paginator->currentPage() - 2); $i < $paginator->currentPage(); $i++)
                <li class="page-item">
                    <a class="page-link" href="{{ $paginator->url($i) }}">{{ $i }}</a>
                </li>
            @endfor

            {{-- Current Page --}}
            @if ($paginator->currentPage() != 1 && $paginator->currentPage() != $paginator->lastPage())
                <li class="page-item active">
                    <span class="page-link">{{ $paginator->currentPage() }}</span>
                </li>
            @endif

            {{-- Show 2 pages after current page --}}
            @for ($i = $paginator->currentPage() + 1; $i <= min($paginator->lastPage() - 1, $paginator->currentPage() + 2); $i++)
                <li class="page-item">
                    <a class="page-link" href="{{ $paginator->url($i) }}">{{ $i }}</a>
                </li>
            @endfor

            {{-- Show dots if there are many pages after current --}}
            @if($paginator->currentPage() < $paginator->lastPage() - 3)
                <li class="page-item disabled">
                    <span class="page-link">...</span>
                </li>
            @endif

            {{-- Last Page Link --}}
            @if ($paginator->lastPage() > 1)
                @if ($paginator->currentPage() == $paginator->lastPage())
                    <li class="page-item active">
                        <span class="page-link">{{ $paginator->lastPage() }}</span>
                    </li>
                @else
                    <li class="page-item">
                        <a class="page-link" href="{{ $paginator->url($paginator->lastPage()) }}">{{ $paginator->lastPage() }}</a>
                    </li>
                @endif
            @endif
        </ul>
    </nav>

    {{-- Page Info --}}
    <div class="text-center mt-2">
        <small class="text-muted">
            Menampilkan {{ $paginator->firstItem() }} - {{ $paginator->lastItem() }} 
            dari {{ $paginator->total() }} data
        </small>
    </div>
@endif