<main class="main">
    <!-- Page Title -->
    <div class="page-title dark-background" style="background-image: url(assets/img/education/lapangan.webp);">
        <div class="container position-relative">
            <h1>Fasilitas Madrasah</h1>
            <p class="subtitle mt-2">Fasilitas madrasah kami mendukung proses belajar mengajar yang nyaman, modern, dan
                lengkap untuk menunjang prestasi siswa.</p>
            <nav class="breadcrumbs">
                <ol>
                    <li><a wire:navigate href="{{ route('home') }}">Beranda</a></li>
                    <li class="current">Fasilitas Madrasah</li>
                </ol>
            </nav>
        </div>
    </div><!-- End Page Title -->

    <!-- Campus Facilities Section -->
    <section id="campus-facilities" class="campus-facilities section">

        <div class="container" data-aos="fade-up" data-aos-delay="100">
            <!-- Introduction -->
            <div class="intro-row">
                <div class="row align-items-center">
                    <div class="col-lg-6" data-aos="fade-right" data-aos-delay="200">
                        <div class="intro-content">
                            <h2 class="fw-bold">Jelajahi Fasilitas Madrasah Kami</h2>
                            <p>Madrasah kami menyediakan fasilitas terbaik yang mendukung aktivitas belajar,
                                pengembangan minat, serta kenyamanan seluruh civitas. Berikut statistik dan fasilitas
                                unggulan kami:</p>
                            <div class="stats-container">
                                @foreach ($stats as $stat)
                                    <div class="stat-item">
                                        <span class="stat-number">{{ $stat->value }}{{ $stat->suffix }}</span>
                                        <span class="stat-label">{{ $stat->title }}</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6" data-aos="fade-left" data-aos-delay="300">
                        <div class="intro-image-container">
                            @if ($mainFacility)
                                <div class="intro-image main-image">
                                    <img src="{{ $mainFacility->image ? asset('storage/' . $mainFacility->image) : 'https://via.placeholder.com/400x300?text=Fasilitas+Utama' }}"
                                        alt="{{ $mainFacility->name }}"" class="img-fluid rounded">
                                </div>
                            @endif
                            @if ($accentFacility && $mainFacility && $accentFacility->id !== $mainFacility->id)
                                <div class="intro-image accent-image">
                                    <img src="{{ $accentFacility->image ? asset('storage/' . $accentFacility->image) : 'https://via.placeholder.com/350x220?text=Fasilitas' }}"
                                        alt="{{ $accentFacility->name }}" class="img-fluid rounded">
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Campus Gallery -->
            <div class="campus-gallery-section" data-aos="fade-up" data-aos-delay="300">
                <div class="section-header text-center">
                    <h3>Kolase Fasilitas Madrasah</h3>
                    <p>Beragam fasilitas modern dan lengkap tersedia di madrasah kami untuk mendukung pembelajaran,
                        pengembangan bakat, serta kenyamanan seluruh warga madrasah.</p>
                </div>
                <div class="gallery-grid">
                    @foreach ($galleryFacilities as $facility)
                        <div class="gallery-item{{ $loop->first ? ' large' : '' }}" data-aos="zoom-in"
                            data-aos-delay="{{ 100 + $loop->index * 100 }}">
                            <img src="{{ $facility->image ? asset('storage/' . $facility->image) : 'https://via.placeholder.com/400x250?text=Fasilitas' }}"
                                alt="{{ $facility->name }}" class="img-fluid" loading="lazy">
                            <div class="gallery-overlay">
                                <h4>{{ $facility->name }}</h4>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div> <!-- End Campus Gallery -->

            <div class="pagination-wrapper" data-aos="fade-up" data-aos-delay="400">
                {{ $galleryFacilities->links('pagination::bootstrap-5') }}
            </div>

        </div>

    </section><!-- /Campus Facilities Section -->
</main>
