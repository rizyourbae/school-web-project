<main class="main">
    <x-page-header
        title="Profil MAN 2"
        subtitle="MAN 2 Samarinda, madrasah unggulan berprestasi dan berkarakter Islami."
        :breadcrumbs="[
            ['label' => 'Beranda', 'url' => route('home')],
            ['label' => 'Profil MAN 2'],
        ]" />

    <!-- History Section -->
    <section id="history" class="history section">

        <div class="container" data-aos="fade-up" data-aos-delay="100">

            <div class="row align-items-center g-5">
                <div class="col-lg-6">
                    <div class="about-content" data-aos="fade-up" data-aos-delay="200">
                        <h3>{{ $profile?->subjudul ?? 'Judul 1' }}</h3>
                        <h2>{{ $profile?->judul_besar ?? 'Judul 2' }}</h2>
                        <p>{{ $profile?->deskripsi ?? '-' }}</p>

                        <div class="timeline">
                            @forelse ($timelines as $timeline)
                            <div class="timeline-item">
                                <div class="timeline-dot"></div>
                                <div class="timeline-content">
                                    <h4>{{ $timeline->tahun }}</h4>
                                    <p>{{ $timeline->keterangan }}</p>
                                </div>
                            </div>
                            @empty
                            <div class="timeline-item">
                                <div class="timeline-dot"></div>
                                <div class="timeline-content">
                                    <h4>-</h4>
                                    <p>Belum ada data sejarah/timeline.</p>
                                </div>
                            </div>
                            @endforelse
                        </div>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="about-image" data-aos="zoom-in" data-aos-delay="300">
                        @if ($profile?->gambar)
                        <img src="{{ asset('storage/' . $profile->gambar) }}" alt="Campus" class="img-fluid rounded" loading="lazy">
                        @endif

                        <div class="mission-vision" data-aos="fade-up" data-aos-delay="400">
                            <div class="mission">
                                <h3>Misi Kami</h3>
                                <p>{{ $profile?->misi ?? '-' }}</p>
                            </div>

                            <div class="vision">
                                <h3>Visi Kami</h3>
                                <p>{{ $profile?->visi ?? '-' }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>

    </section><!-- /History Section -->

    <!-- Leadership Section -->
    <section id="leadership" class="leadership section">

        <div class="container" data-aos="fade-up" data-aos-delay="100">

            <div class="row mb-5">
                <div class="col-lg-6" data-aos="fade-right" data-aos-delay="200">
                    <h3 class="section-subtitle">{{ $profile?->subjudul_sambutan ?? '-' }}</h3>
                    <h2 class="section-heading">{{ $profile?->judul_sambutan ?? '-' }}</h2>
                    <p class="section-description">{{ $profile?->isi_sambutan ?? '-' }}</p>
                </div>
                <div class="col-lg-6" data-aos="fade-left" data-aos-delay="300">
                    <div class="about-image">
                        @if ($profile?->foto_kepala)
                        <img src="{{ asset('storage/' . $profile->foto_kepala) }}" alt="Kepala MAN 2 Samarinda"
                            class="img-fluid rounded" loading="lazy">
                        @endif
                    </div>
                </div>
            </div>

            <!-- Starter Section Section -->
            <section id="starter-section" class="starter-section section">

                <!-- Section Title -->
                <div class="container section-title" data-aos="fade-up">
                    <h2>Pimpinan dan Pejabat Madrasah</h2>
                </div><!-- End Section Title -->

                <div class="leadership-team">
                    <div class="row">
                        @forelse ($leaders as $leader)
                        <div class="col-lg-3 col-md-6 mb-4" data-aos="fade-up" data-aos-delay="100">
                            <div class="leader-card">
                                <div class="leader-image">
                                    <img src="{{ $leader->foto ? asset('storage/' . $leader->foto) : asset('assets/img/education/teacher-1.webp') }}"
                                        alt="{{ $leader->nama }}" class="img-fluid" loading="lazy">
                                </div>
                                <div class="leader-info">
                                    <h4>{{ $leader->nama }}</h4>
                                    <p class="position">{{ $leader->jenis_guru }}</p>
                                    <p class="bio">{{ $leader->jabatan }}</p>
                                </div>
                            </div>
                        </div>
                        @empty
                        <div class="col-12">
                            <x-empty-state icon="bi-people" title="Belum ada data pimpinan"
                                message="Data pimpinan dan pejabat madrasah akan tampil di sini." />
                        </div>
                        @endforelse
                    </div>

                </div>

            </section><!-- /Starter Section Section -->

        </div>

    </section><!-- /Leadership Section -->
</main>