@if ($paginator->hasPages())
    <section id="pagination-2" class="pagination-2 section">
        <div class="container">
            <nav class="d-flex justify-content-center" aria-label="Page navigation">
                <ul>
                    {{-- Previous Page Link --}}
                    <li>
                        @if ($paginator->onFirstPage())
                            <span aria-label="Previous page" class="disabled" style="pointer-events:none;">
                                <i class="bi bi-arrow-left"></i>
                                <span class="d-none d-sm-inline">Sebelumnya</span>
                            </span>
                        @else
                            <a href="{{ $paginator->previousPageUrl() }}" aria-label="Previous page" wire:navigate>
                                <i class="bi bi-arrow-left"></i>
                                <span class="d-none d-sm-inline">Sebelumnya</span>
                            </a>
                        @endif
                    </li>
                    {{-- ... dst ... --}}
                    @foreach ($elements as $element)
                        @if (is_string($element))
                            <li class="ellipsis">{{ $element }}</li>
                        @endif
                        @if (is_array($element))
                            @foreach ($element as $page => $url)
                                <li>
                                    @if ($page == $paginator->currentPage())
                                        <a href="#" class="active">{{ $page }}</a>
                                    @else
                                        <a href="{{ $url }}" wire:navigate>{{ $page }}</a>
                                    @endif
                                </li>
                            @endforeach
                        @endif
                    @endforeach
                    {{-- Next Page Link --}}
                    <li>
                        @if ($paginator->hasMorePages())
                            <a href="{{ $paginator->nextPageUrl() }}" aria-label="Next page" wire:navigate>
                                <span class="d-none d-sm-inline">Selanjutnya</span>
                                <i class="bi bi-arrow-right"></i>
                            </a>
                        @else
                            <span aria-label="Next page" class="disabled" style="pointer-events:none;">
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
