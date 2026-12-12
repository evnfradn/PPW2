@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Pagination Navigation" class="pagination">
        <p class="pagination-summary tabular-nums">
            Menampilkan {{ $paginator->firstItem() }} sampai {{ $paginator->lastItem() }} dari {{ $paginator->total() }} hasil
        </p>

        <ul class="pagination-list">
            {{-- Tombol halaman sebelumnya --}}
            @if ($paginator->onFirstPage())
                <li><span class="page-link is-disabled" aria-disabled="true">Sebelumnya</span></li>
            @else
                <li><a class="page-link" href="{{ $paginator->previousPageUrl() }}" rel="prev">Sebelumnya</a></li>
            @endif

            {{-- Nomor halaman --}}
            @foreach ($elements as $element)
                @if (is_string($element))
                    <li><span class="page-link is-gap" aria-hidden="true">{{ $element }}</span></li>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <li><span class="page-link is-current tabular-nums" aria-current="page">{{ $page }}</span></li>
                        @else
                            <li><a class="page-link tabular-nums" href="{{ $url }}" aria-label="Ke halaman {{ $page }}">{{ $page }}</a></li>
                        @endif
                    @endforeach
                @endif
            @endforeach

            {{-- Tombol halaman berikutnya --}}
            @if ($paginator->hasMorePages())
                <li><a class="page-link" href="{{ $paginator->nextPageUrl() }}" rel="next">Berikutnya</a></li>
            @else
                <li><span class="page-link is-disabled" aria-disabled="true">Berikutnya</span></li>
            @endif
        </ul>
    </nav>
@endif
