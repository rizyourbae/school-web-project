@if ($paginator->hasPages())
<div class="pagination-2 pt-3">
    <nav class="d-flex justify-content-center" aria-label="Navigasi halaman">
        <ul>
            {{-- Previous Page Link --}}
            <li>
                @if ($paginator->onFirstPage())
                <span class="pagination-btn disabled" aria-disabled="true" aria-label="Halaman sebelumnya">
                    <i class="bi bi-arrow-left"></i>
                    <span class="d-none d-sm-inline">Sebelumnya</span>
                </span>
                @else
                <a href="#"
                    wire:click.prevent="previousPage('{{ $paginator->getPageName() }}')"
                    onclick="window.scrollToPaginationTop?.(this)"
                    aria-label="Halaman sebelumnya">
                    <i class="bi bi-arrow-left"></i>
                    <span class="d-none d-sm-inline">Sebelumnya</span>
                </a>
                @endif
            </li>

            {{-- Pagination Elements --}}
            @foreach ($elements as $element)
            {{-- "Three Dots" Separator --}}
            @if (is_string($element))
            <li class="ellipsis"><span>{{ $element }}</span></li>
            @endif

            {{-- Array Of Links --}}
            @if (is_array($element))
            @foreach ($element as $page => $url)
            <li>
                @if ($page == $paginator->currentPage())
                <a href="#" class="active" aria-current="page" onclick="return false;">{{ $page }}</a>
                @else
                <a href="#"
                    wire:click.prevent="gotoPage({{ $page }}, '{{ $paginator->getPageName() }}')"
                    onclick="window.scrollToPaginationTop?.(this)">{{ $page }}</a>
                @endif
            </li>
            @endforeach
            @endif
            @endforeach

            {{-- Next Page Link --}}
            <li>
                @if ($paginator->hasMorePages())
                <a href="#"
                    wire:click.prevent="nextPage('{{ $paginator->getPageName() }}')"
                    onclick="window.scrollToPaginationTop?.(this)"
                    aria-label="Halaman selanjutnya">
                    <span class="d-none d-sm-inline">Selanjutnya</span>
                    <i class="bi bi-arrow-right"></i>
                </a>
                @else
                <span class="pagination-btn disabled" aria-disabled="true" aria-label="Halaman selanjutnya">
                    <span class="d-none d-sm-inline">Selanjutnya</span>
                    <i class="bi bi-arrow-right"></i>
                </span>
                @endif
            </li>
        </ul>
    </nav>
</div>
@endif