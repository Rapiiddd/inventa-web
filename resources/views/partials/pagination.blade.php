@if ($paginator->hasPages())
    <nav class="pager" aria-label="Paginasi">
        {{-- Previous Page Link --}}
        @if ($paginator->onFirstPage())
            <button type="button" class="pager__btn" disabled aria-label="Halaman sebelumnya">
                <svg class="icon" width="6" height="9" viewBox="0 0 6 9" fill="currentColor" aria-hidden="true" focusable="false"><path d="M4.5 9L0 4.5L4.5 0L5.55 1.05L2.1 4.5L5.55 7.95L4.5 9V9"/></svg>
            </button>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" class="pager__btn" aria-label="Halaman sebelumnya">
                <svg class="icon" width="6" height="9" viewBox="0 0 6 9" fill="currentColor" aria-hidden="true" focusable="false"><path d="M4.5 9L0 4.5L4.5 0L5.55 1.05L2.1 4.5L5.55 7.95L4.5 9V9"/></svg>
            </a>
        @endif

        {{-- Pagination Elements --}}
        @foreach ($elements as $element)
            {{-- "Three Dots" Separator --}}
            @if (is_string($element))
                <span class="pager__gap" aria-hidden="true">{{ $element }}</span>
            @endif

            {{-- Array Of Links --}}
            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <button type="button" class="pager__btn is-current" aria-current="page">{{ $page }}</button>
                    @else
                        <a href="{{ $url }}" class="pager__btn">{{ $page }}</a>
                    @endif
                @endforeach
            @endif
        @endforeach

        {{-- Next Page Link --}}
        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" class="pager__btn" aria-label="Halaman berikutnya">
                <svg class="icon" width="6" height="9" viewBox="0 0 6 9" fill="currentColor" aria-hidden="true" focusable="false"><path d="M3.45 4.5L0 1.05L1.05 0L5.55 4.5L1.05 9L0 7.95L3.45 4.5V4.5"/></svg>
            </a>
        @else
            <button type="button" class="pager__btn" disabled aria-label="Halaman berikutnya">
                <svg class="icon" width="6" height="9" viewBox="0 0 6 9" fill="currentColor" aria-hidden="true" focusable="false"><path d="M3.45 4.5L0 1.05L1.05 0L5.55 4.5L1.05 9L0 7.95L3.45 4.5V4.5"/></svg>
            </button>
        @endif
    </nav>
@endif

