<main class="main">
    <!-- Page Title -->
    <div class="page-title dark-background position-relative"
        style="background-image: url(assets/img/education/lapangan.webp);">
        <div class="container position-relative">
            <h1>Galeri</h1>
            <p class="subtitle">Galeri foto madrasah menampilkan berbagai kegiatan, fasilitas, dan momen penting di
                lingkungan madrasah kami.</p>
            <nav class="breadcrumbs">
                <ol>
                    <li><a wire:navigate href="{{ route('home') }}">Beranda</a></li>
                    <li class="current">Galeri</li>
                </ol>
            </nav>
        </div>
    </div><!-- End Page Title -->

    <!-- Students Life Section -->
    <section id="students-life" class="students-life section">

        <div class="container" data-aos="fade-up" data-aos-delay="100">

            @if ($hero)
            <!-- Hero Banner -->
            <div class="students-life-banner" data-aos="zoom-in" data-aos-delay="200">
                <div class="banner-content" data-aos="fade-right" data-aos-delay="300">
                    <h2>{{ $hero->title }}</h2>
                    <p>{{ $hero->subtitle }}</p>
                </div>
                @if ($hero->image)
                <img src="{{ asset('storage/' . $hero->image) }}" alt="Campus Life" class="img-fluid">
                @endif
            </div>
            @endif

            <!-- Student Life Gallery -->
            <div class="students-life-gallery mt-5" data-aos="fade-up" data-aos-delay="200">
                <div class="section-header text-center">
                    <h3>Kehidupan Madrasah</h3>
                    <p>Rasakan semangat, kebersamaan, dan inspirasi yang tercipta di setiap sudut madrasah kami melalui
                        galeri foto pilihan.</p>
                </div>

                <div class="row g-3">
                    @foreach ($galleries as $gallery)
                    @php
                    // index pattern: 1,2,3 => col-md-4, 4,5 => col-md-6, repeat
                    $patternIndex = ($loop->iteration - 1) % 5;
                    $colClass = $patternIndex < 3 ? 'col-md-4' : 'col-md-6' ;
                        @endphp
                        <div class="{{ $colClass }}" data-aos="zoom-in"
                        data-aos-delay="{{ 100 + $loop->index * 100 }}">
                        <a href="{{ asset('storage/' . $gallery->image) }}" class="gallery-item glightbox">
                            <img src="{{ asset('storage/' . $gallery->image) }}" class="img-fluid" loading="lazy"
                                alt="{{ $gallery->title }}">
                            <div class="gallery-overlay">
                                <span>{{ $gallery->title }}</span>
                            </div>
                        </a>
                </div>
                @endforeach
            </div>
            <div class="mt-4">
                {!! $galleries->links('vendor.pagination.gallery-pagination') !!}
            </div>

        </div>

        </div>

    </section><!-- /Students Life Section -->
</main>