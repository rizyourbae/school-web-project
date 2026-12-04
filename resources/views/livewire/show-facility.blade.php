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

        <div class="container">
            <!-- Introduction -->
            <div class="intro-row">
                <div class="row align-items-center">
                    <div class="col-lg-6">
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
                    <div class="col-lg-6">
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
            <div class="campus-gallery-section">
                <div class="section-header text-center">
                    <h3>Kolase Fasilitas Madrasah</h3>
                    <p>Beragam fasilitas modern dan lengkap tersedia di madrasah kami untuk mendukung pembelajaran,
                        pengembangan bakat, serta kenyamanan seluruh warga madrasah.</p>
                </div>
                <div class="gallery-grid" wire:loading.class="opacity-50">
                    @forelse ($galleryFacilities as $facility)
                    @php
                    $facilityImg = $facility->image ? asset('storage/' . $facility->image) : asset('assets/img/education/campus-1.webp');
                    @endphp
                    <a href="{{ $facilityImg }}"
                        wire:key="facility-{{ $facility->id }}"
                        class="gallery-item{{ $loop->first ? ' large' : '' }} glightbox text-decoration-none"
                        data-gallery="facility-gallery"
                        data-title="{{ $facility->name }}"
                        @if ($facility->description) data-description="{{ $facility->description }}" @endif>
                        <img src="{{ $facilityImg }}"
                            alt="{{ $facility->name }}" class="img-fluid" loading="lazy">
                        <div class="gallery-overlay">
                            <h4>{{ $facility->name }}</h4>
                            @if ($facility->description)
                            <p class="small text-white-50 mb-0 mt-1">{{ \Illuminate\Support\Str::limit($facility->description, 75) }}</p>
                            @endif
                        </div>
                    </a>
                    @empty
                    <div class="col-12">
                        <x-empty-state icon="bi-building" title="Belum ada galeri fasilitas"
                            message="Foto fasilitas madrasah akan tampil di sini." />
                    </div>
                    @endforelse
                </div>
            </div> <!-- End Campus Gallery -->

            <div class="pagination-wrapper mt-4">
                {{ $galleryFacilities->links('pagination::bootstrap-5') }}
            </div>

        </div>

    </section><!-- /Campus Facilities Section -->
</main>