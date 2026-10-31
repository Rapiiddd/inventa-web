@if ($paginator->hasPages())
    <nav class="pagination" aria-label="Navigasi halaman">
        {{-- Previous Page Link --}}
        @if ($paginator->onFirstPage())
            <span class="page page--nav is-disabled" aria-label="Sebelumnya" aria-disabled="true"><svg class="icon icon--sm"><use href="#i-prev"/></svg></span>
        @else
            <a class="page page--nav" href="{{ $paginator->previousPageUrl() }}" aria-label="Sebelumnya"><svg class="icon icon--sm"><use href="#i-prev"/></svg></a>
        @endif

        {{-- Pagination Elements --}}
        @foreach ($elements as $element)
            {{-- "Three Dots" Separator --}}
            @if (is_string($element))
                <span class="page is-disabled" aria-hidden="true">{{ $element }}</span>
            @endif

            {{-- Array Of Links --}}
            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <span class="page is-current" aria-current="page">{{ $page }}</span>
                    @else
                        <a class="page" href="{{ $url }}">{{ $page }}</a>
                    @endif
                @endforeach
            @endif
        @endforeach

        {{-- Next Page Link --}}
        @if ($paginator->hasMorePages())
            <a class="page page--nav" href="{{ $paginator->nextPageUrl() }}" aria-label="Berikutnya"><svg class="icon icon--sm"><use href="#i-next"/></svg></a>
        @else
            <span class="page page--nav is-disabled" aria-label="Berikutnya" aria-disabled="true"><svg class="icon icon--sm"><use href="#i-next"/></svg></span>
        @endif
    </nav>
@endif

