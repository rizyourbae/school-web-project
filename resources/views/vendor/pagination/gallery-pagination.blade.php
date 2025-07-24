@if ($paginator->hasPages())
    <section id="pagination-2" class="pagination-2 section">
        <div class="container">
            <nav class="d-flex justify-content-center" aria-label="Page navigation">
                <ul>
                    {{-- Previous Page Link --}}
                    <li>
                        @if ($paginator->onFirstPage())
                            <span class="disabled" aria-disabled="true" aria-label="Previous page">
                                <i class="bi bi-arrow-left"></i>
                                <span class="d-none d-sm-inline">Sebelumnya</span>
                            </span>
                        @else
                            <a href="#" wire:click.prevent="previousPage" aria-label="Previous page">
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
                                        <a href="#" class="active">{{ $page }}</a>
                                    @else
                                        <a href="#"
                                            wire:click.prevent="gotoPage({{ $page }})">{{ $page }}</a>
                                    @endif
                                </li>
                            @endforeach
                        @endif
                    @endforeach

                    {{-- Next Page Link --}}
                    <li>
                        @if ($paginator->hasMorePages())
                            <a href="#" wire:click.prevent="nextPage" aria-label="Next page">
                                <span class="d-none d-sm-inline">Selanjutnya</span>
                                <i class="bi bi-arrow-right"></i>
                            </a>
                        @else
                            <span class="disabled" aria-disabled="true" aria-label="Next page">
                                <span class="d-none d-sm-inline">Selanjutnya</span>
                                <i class="bi bi-arrow-right"></i>
                            </span>
                        @endif
                    </li>
                </ul>
            </nav>
        </div>
    </section>
@endif
