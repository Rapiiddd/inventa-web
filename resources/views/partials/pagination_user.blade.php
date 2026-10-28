@if ($paginator->hasPages())
    <nav class="pagination" aria-label="Paginasi">
        {{-- Previous Page Link --}}
        @if ($paginator->onFirstPage())
            <span class="pagination__btn is-disabled" aria-disabled="true">
                <svg class="icon"><use href="#i-chevron-left"/></svg>
            </span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" class="pagination__btn" aria-label="Halaman sebelumnya">
                <svg class="icon"><use href="#i-chevron-left"/></svg>
            </a>
        @endif

        {{-- Pagination Elements --}}
        @foreach ($elements as $element)
            {{-- "Three Dots" Separator --}}
            @if (is_string($element))
                <span class="pagination__dots">&hellip;</span>
            @endif

            {{-- Array Of Links --}}
            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <span class="pagination__btn is-current" aria-current="page">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}" class="pagination__btn">{{ $page }}</a>
                    @endif
                @endforeach
            @endif
        @endforeach

        {{-- Next Page Link --}}
        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" class="pagination__btn" aria-label="Halaman berikutnya">
                <svg class="icon"><use href="#i-chevron-right"/></svg>
            </a>
        @else
            <span class="pagination__btn is-disabled" aria-disabled="true">
                <svg class="icon"><use href="#i-chevron-right"/></svg>
            </span>
        @endif
    </nav>
@endif

