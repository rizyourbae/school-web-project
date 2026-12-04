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
                    <div class="about-content">
                        <span class="section-eyebrow">
                            <i class="bi bi-clock-history"></i> Sejarah &amp; Identitas
                        </span>
                        <h3>{{ $profile?->subjudul ?? 'Sejarah Singkat Madrasah' }}</h3>
                        <h2>{{ $profile?->judul_besar ?? 'MAN 2 Samarinda' }}</h2>
                        <p class="text-muted lh-lg">{{ $profile?->deskripsi ?? '-' }}</p>

                        <div class="timeline">
                            @forelse ($timelines as $timeline)
                            <div class="timeline-item">
                                <div class="timeline-dot"></div>
                                <div class="timeline-content">
                                    <span class="timeline-year-badge">{{ $timeline->tahun }}</span>
                                    <p>{{ $timeline->keterangan }}</p>
                                </div>
                            </div>
                            @empty
                            <div class="timeline-item">
                                <div class="timeline-dot"></div>
                                <div class="timeline-content">
                                    <span class="timeline-year-badge">-</span>
                                    <p>Belum ada data sejarah/timeline.</p>
                                </div>
                            </div>
                            @endforelse
                        </div>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="about-image">
                        <img src="{{ $profile?->gambar ? asset('storage/' . $profile->gambar) : asset('assets/img/education/lapangan.webp') }}"
                            alt="{{ $profile?->judul_besar ?? 'Kampus MAN 2 Samarinda' }}"
                            class="img-fluid w-100" loading="lazy">
                    </div>
                </div>
            </div>

            <!-- Visi & Misi Grid -->
            <div class="mission-vision-grid row g-4 mt-4">
                <div class="col-md-6">
                    <div class="mission-card">
                        <div class="mission-vision-icon">
                            <i class="bi bi-rocket-takeoff"></i>
                        </div>
                        <h3 class="h4 fw-bold mb-3">Misi Kami</h3>
                        <p class="text-muted lh-lg mb-0">{{ $profile?->misi ?? '-' }}</p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="vision-card">
                        <div class="mission-vision-icon">
                            <i class="bi bi-eye"></i>
                        </div>
                        <h3 class="h4 fw-bold mb-3">Visi Kami</h3>
                        <p class="text-muted lh-lg mb-0">{{ $profile?->visi ?? '-' }}</p>
                    </div>
                </div>
            </div>
        </div>
    </section><!-- /History Section -->

    <!-- Leadership Section -->
    <section id="leadership" class="leadership section light-background">
        <div class="container" data-aos="fade-up" data-aos-delay="100">
            <!-- Sambutan Kepala Madrasah Spotlight -->
            <div class="leadership-spotlight mb-5">
                <div class="row align-items-center g-4 g-lg-5">
                    <div class="col-lg-5">
                        <div class="about-image">
                            <img src="{{ $profile?->foto_kepala ? asset('storage/' . $profile->foto_kepala) : asset('assets/img/education/teacher-1.webp') }}"
                                alt="Kepala MAN 2 Samarinda" class="img-fluid" loading="lazy">
                        </div>
                    </div>
                    <div class="col-lg-7">
                        <span class="section-eyebrow">
                            <i class="bi bi-chat-quote"></i> Sambutan Pimpinan
                        </span>
                        <h3 class="section-subtitle">{{ $profile?->subjudul_sambutan ?? 'Kepala Madrasah' }}</h3>
                        <h2 class="section-heading">{{ $profile?->judul_sambutan ?? 'Sambutan Kepala MAN 2 Samarinda' }}</h2>
                        <div class="leadership-quote mb-0">
                            {{ $profile?->isi_sambutan ?? '-' }}
                        </div>
                    </div>
                </div>
            </div>

            <!-- Pimpinan & Pejabat Madrasah -->
            <div class="section-title pb-4">
                <h2>Pimpinan dan Pejabat Madrasah</h2>
                <p>Jajaran pimpinan yang berdedikasi dalam memajukan pendidikan dan tata kelola MAN 2 Samarinda.</p>
            </div>

            <div class="leadership-team mt-2">
                <div class="row g-4">
                    @forelse ($leaders as $leader)
                    <div class="col-lg-3 col-md-6" wire:key="leader-{{ $leader->id }}">
                        <div class="leader-card">
                            <div class="leader-image">
                                <img src="{{ $leader->foto ? asset('storage/' . $leader->foto) : asset('assets/img/education/teacher-1.webp') }}"
                                    alt="{{ $leader->nama }}" class="img-fluid" loading="lazy">
                            </div>
                            <div class="leader-info">
                                <h4>{{ $leader->nama }}</h4>
                                <p class="position">{{ $leader->jenis_guru }}</p>
                                <p class="bio text-muted">{{ $leader->jabatan }}</p>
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
        </div>
    </section><!-- /Leadership Section -->
</main>