<main class="main">
    <x-page-header
        title="Fasilitas Madrasah"
        subtitle="Fasilitas madrasah kami mendukung proses belajar mengajar yang nyaman, modern, dan lengkap untuk menunjang prestasi siswa."
        :breadcrumbs="[
            ['label' => 'Beranda', 'url' => route('home')],
            ['label' => 'Fasilitas Madrasah'],
        ]" />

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
                                <img src="{{ $mainFacility->image ? asset('storage/' . $mainFacility->image) : asset('assets/img/education/campus-1.webp') }}"
                                    alt="{{ $mainFacility->name }}" class="img-fluid rounded" loading="lazy">
                            </div>
                            @endif
                            @if ($accentFacility && $mainFacility && $accentFacility->id !== $mainFacility->id)
                            <div class="intro-image accent-image">
                                <img src="{{ $accentFacility->image ? asset('storage/' . $accentFacility->image) : asset('assets/img/education/campus-2.webp') }}"
                                    alt="{{ $accentFacility->name }}" class="img-fluid rounded" loading="lazy">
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
                    @forelse ($galleryFacilities as $facility)
                    <div class="gallery-item{{ $loop->first ? ' large' : '' }}" data-aos="zoom-in"
                        data-aos-delay="{{ 100 + $loop->index * 100 }}">
                        <img src="{{ $facility->image ? asset('storage/' . $facility->image) : asset('assets/img/education/campus-1.webp') }}"
                            alt="{{ $facility->name }}" class="img-fluid" loading="lazy">
                        <div class="gallery-overlay">
                            <h4>{{ $facility->name }}</h4>
                        </div>
                    </div>
                    @empty
                    <div class="col-12">
                        <x-empty-state icon="bi-building" title="Belum ada galeri fasilitas"
                            message="Foto fasilitas madrasah akan tampil di sini." />
                    </div>
                    @endforelse
                </div>
            </div> <!-- End Campus Gallery -->

            <div class="pagination-wrapper" data-aos="fade-up" data-aos-delay="400">
                {{ $galleryFacilities->links('pagination::bootstrap-5') }}
            </div>

        </div>

    </section><!-- /Campus Facilities Section -->
</main>