<main class="main">
    <x-page-header
        title="Galeri"
        subtitle="Galeri foto madrasah menampilkan berbagai kegiatan, fasilitas, dan momen penting di lingkungan madrasah kami."
        :breadcrumbs="[
            ['label' => 'Beranda', 'url' => route('home')],
            ['label' => 'Galeri'],
        ]" />

    <!-- Students Life Section -->
    <section id="students-life" class="students-life section">

        <div class="container">

            @if ($hero)
            <!-- Hero Banner -->
            <div class="students-life-banner">
                <div class="banner-content">
                    <h2>{{ $hero->title }}</h2>
                    <p>{{ $hero->subtitle }}</p>
                </div>
                @if ($hero->image)
                <img src="{{ asset('storage/' . $hero->image) }}" alt="{{ $hero->title }}" class="img-fluid" loading="lazy">
                @endif
            </div>
            @endif

            <!-- Student Life Gallery -->
            <div class="students-life-gallery mt-5">
                <div class="section-header text-center">
                    <h3>Kehidupan Madrasah</h3>
                    <p>Rasakan semangat, kebersamaan, dan inspirasi yang tercipta di setiap sudut madrasah kami melalui
                        galeri foto pilihan.</p>
                </div>

                @if (count($categories))
                <div class="d-flex flex-wrap justify-content-center gap-2 mb-4">
                    <button type="button" wire:click="selectCategory('')"
                        class="filter-pill {{ $category === '' ? 'active' : '' }}">
                        Semua
                    </button>
                    @foreach ($categories as $cat)
                    <button type="button" wire:click="selectCategory('{{ $cat }}')"
                        class="filter-pill {{ $category === $cat ? 'active' : '' }}">
                        {{ $cat }}
                    </button>
                    @endforeach
                </div>
                @endif

                <div class="row g-3" wire:loading.class="opacity-50" wire:target="selectCategory">
                    @forelse ($galleries as $gallery)
                    @php
                    $patternIndex = ($loop->iteration - 1) % 5;
                    $colClass = $patternIndex < 3 ? 'col-md-4' : 'col-md-6' ;
                        @endphp
                        <div class="{{ $colClass }}" wire:key="gallery-{{ $gallery->id }}">
                        <a href="{{ asset('storage/' . $gallery->image) }}" class="gallery-item glightbox"
                            data-gallery="madrasah-gallery"
                            data-title="{{ $gallery->title }}"
                            @if ($gallery->description) data-description="{{ $gallery->description }}" @endif>
                            <img src="{{ asset('storage/' . $gallery->image) }}" class="img-fluid" loading="lazy"
                                alt="{{ $gallery->title }}">
                            <span class="gallery-zoom-badge" aria-hidden="true">
                                <i class="bi bi-arrows-fullscreen"></i>
                            </span>
                            <div class="gallery-overlay">
                                @if ($gallery->category)
                                <span class="gallery-category-pill">{{ $gallery->category }}</span>
                                @endif
                                <span>{{ $gallery->title }}</span>
                            </div>
                        </a>
                </div>
                @empty
                <div class="col-12">
                    <x-empty-state icon="bi-images"
                        :title="$category !== '' ? 'Belum ada foto di kategori ' . $category : 'Belum ada foto galeri'"
                        message="Dokumentasi foto kegiatan dan kehidupan madrasah akan tampil di sini.">
                        @if ($category !== '')
                        <button type="button" wire:click="selectCategory('')" class="btn btn-outline-success rounded-pill px-4">
                            Tampilkan Semua
                        </button>
                        @endif
                    </x-empty-state>
                </div>
                @endforelse
            </div>
            <div class="mt-4">
                {!! $galleries->links('vendor.pagination.livewire-pagination') !!}
            </div>

        </div>

        </div>

    </section><!-- /Students Life Section -->
</main>