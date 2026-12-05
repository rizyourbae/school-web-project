<main class="main">
    <x-page-header
        title="KKM-MA Kota Samarinda"
        subtitle="Kelompok Kerja Madrasah Aliyah Kota Samarinda — Wadah koordinasi, sinergi mutu pendidikan, dan kolaborasi antar-madrasah."
        :breadcrumbs="[
            ['label' => 'Beranda', 'url' => route('home')],
            ['label' => 'KKM-MA Kota Samarinda'],
        ]" />

    <!-- Quick Jump & Summary Strip -->
    <section class="py-3 bg-light border-bottom">
        <div class="container">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
                <div class="d-flex flex-wrap gap-2">
                    <a href="#tentang-kkm" class="btn btn-sm btn-outline-success rounded-pill px-3">
                        <i class="bi bi-info-circle me-1"></i> Tentang &amp; Visi Misi
                    </a>
                    <a href="#pengurus-jejaring" class="btn btn-sm btn-outline-success rounded-pill px-3">
                        <i class="bi bi-diagram-3 me-1"></i> Pengurus &amp; Jejaring
                    </a>
                    <a href="#publikasi-kkm" class="btn btn-sm btn-success rounded-pill px-3">
                        <i class="bi bi-calendar2-week me-1"></i> Agenda &amp; Berita
                    </a>
                </div>
                <div class="d-flex flex-wrap gap-3 small text-muted">
                    <span><strong class="text-success">{{ $leaders->count() }}</strong> Pengurus</span>
                    <span><strong class="text-success">{{ $totalEvents }}</strong> Agenda</span>
                    <span><strong class="text-success">{{ $totalNews }}</strong> Berita</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Tentang, Visi & Misi KKM-MA -->
    @if ($profile && ($profile->show_sambutan || $profile->show_visi_misi))
    <section id="tentang-kkm" class="section">
        <div class="container" data-aos="fade-up">
            <div class="row g-4 align-items-stretch">
                @if ($profile->show_sambutan && filled($profile->sambutan))
                <div class="col-lg-{{ $profile->show_visi_misi ? '5' : '12' }}">
                    <div class="card h-100 border-0 shadow-sm rounded-4 p-4">
                        <span class="badge bg-success-subtle text-success align-self-start mb-3 px-3 py-2 rounded-pill">
                            Tentang KKM-MA
                        </span>
                        <h2 class="h4 fw-bold mb-3">Sinergi Madrasah Aliyah Kota Samarinda</h2>
                        <div class="text-muted lh-lg kkm-rich-text">
                            {!! $profile->sambutan !!}
                        </div>
                    </div>
                </div>
                @endif

                @if ($profile->show_visi_misi && (filled($profile->visi) || filled($profile->misi)))
                <div class="col-lg-{{ $profile->show_sambutan && filled($profile->sambutan) ? '7' : '12' }}">
                    <div class="d-flex flex-column gap-4 h-100">
                        @if (filled($profile->visi))
                        <div class="card border-0 shadow-sm rounded-4 p-4 border-start border-4 border-success">
                            <h3 class="h5 fw-bold text-success mb-2">
                                <i class="bi bi-compass me-2"></i>Visi KKM-MA
                            </h3>
                            <div class="text-dark fw-medium lh-base kkm-rich-text">
                                {!! $profile->visi !!}
                            </div>
                        </div>
                        @endif

                        @if (filled($profile->misi))
                        <div class="card border-0 shadow-sm rounded-4 p-4 flex-grow-1">
                            <h3 class="h5 fw-bold text-success mb-3">
                                <i class="bi bi-list-check me-2"></i>Misi Strategis
                            </h3>
                            <div class="text-muted lh-base small kkm-rich-text">
                                {!! $profile->misi !!}
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
                @endif
            </div>
        </div>
    </section>
    @endif

    <!-- Pengurus & Infografis Anggota KKM-MA -->
    @if (($profile?->show_pimpinan && $leaders->isNotEmpty()) || ($profile?->show_sejarah && filled($profile?->gambar_sejarah)))
    <section id="pengurus-jejaring" class="section light-background">
        <div class="container" data-aos="fade-up">
            <div class="row g-4 align-items-start">
                @if ($profile?->show_pimpinan && $leaders->isNotEmpty())
                <div class="col-lg-{{ $profile?->show_sejarah && filled($profile?->gambar_sejarah) ? '5' : '12' }}">
                    <h2 class="h4 fw-bold mb-1">Pengurus Inti KKM-MA</h2>
                    <p class="text-muted small mb-4">Pimpinan dan koordinator Kelompok Kerja Madrasah Aliyah Kota Samarinda.</p>
                    <div class="row g-3">
                        @foreach ($leaders as $leader)
                        <div class="col-sm-6 col-lg-12" wire:key="kkm-leader-{{ $leader->id }}">
                            <div class="card border-0 shadow-sm rounded-4 p-3">
                                <div class="d-flex align-items-center gap-3">
                                    <img src="{{ $this->resolveImageUrl($leader->foto, 'assets/img/person/person-m-1.webp') }}"
                                        alt="{{ $leader->nama }}"
                                        class="rounded-3 object-fit-cover flex-shrink-0"
                                        style="width: 76px; height: 92px;"
                                        loading="lazy"
                                        onerror="this.onerror=null;this.src='{{ asset('assets/img/person/person-m-1.webp') }}';">
                                    <div class="min-w-0">
                                        <span class="badge bg-success-subtle text-success mb-1">{{ $leader->jabatan }}</span>
                                        <h3 class="h6 fw-bold mb-0">{{ $leader->nama }}</h3>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>

                    @if ($profile?->timelines->isNotEmpty())
                    <div class="card border-0 shadow-sm rounded-4 p-4 mt-4">
                        <h3 class="h6 fw-bold mb-3"><i class="bi bi-clock-history text-success me-2"></i>Linimasa KKM-MA</h3>
                        <div class="d-flex flex-column gap-2">
                            @foreach ($profile->timelines as $timeline)
                            <div class="d-flex gap-3 align-items-baseline small" wire:key="kkm-timeline-{{ $timeline->id }}">
                                <span class="badge bg-success rounded-pill px-2 py-1 flex-shrink-0">{{ $timeline->tahun }}</span>
                                <span class="text-muted">{{ $timeline->deskripsi }}</span>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @endif
                </div>
                @endif

                @if ($profile?->show_sejarah && filled($profile?->gambar_sejarah))
                <div class="col-lg-{{ $profile?->show_pimpinan && $leaders->isNotEmpty() ? '7' : '12' }}">
                    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                        <div class="card-body p-4">
                            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                                <div>
                                    <h2 class="h4 fw-bold mb-1">Jejaring Anggota KKM-MA se-Kota Samarinda</h2>
                                    <p class="text-muted small mb-0">Klik poster infografis di bawah untuk memperbesar daftar madrasah anggota.</p>
                                </div>
                                <a href="{{ $this->resolveImageUrl($profile->gambar_sejarah, 'assets/img/education/campus-1.webp') }}"
                                    class="btn btn-sm btn-outline-success rounded-pill glightbox"
                                    data-gallery="kkm-infographic"
                                    data-title="Daftar Anggota KKM-MA se-Kota Samarinda">
                                    <i class="bi bi-arrows-fullscreen me-1"></i> Perbesar
                                </a>
                            </div>
                            <a href="{{ $this->resolveImageUrl($profile->gambar_sejarah, 'assets/img/education/campus-1.webp') }}"
                                class="d-block glightbox"
                                data-gallery="kkm-infographic"
                                data-title="Daftar Anggota KKM-MA se-Kota Samarinda">
                                <img src="{{ $this->resolveImageUrl($profile->gambar_sejarah, 'assets/img/education/campus-1.webp') }}"
                                    alt="Infografis Anggota KKM-MA se-Kota Samarinda"
                                    class="w-100 rounded-3 border"
                                    loading="lazy"
                                    onerror="this.onerror=null;this.src='{{ asset('assets/img/education/campus-1.webp') }}';">
                            </a>
                        </div>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </section>
    @endif

    <!-- Agenda & Berita KKM-MA (Livewire Interactive) -->
    <section id="publikasi-kkm" class="section">
        <div class="container" data-aos="fade-up">
            <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-end gap-3 mb-4">
                <div>
                    <h2 class="h3 fw-bold mb-1">Agenda &amp; Berita KKM-MA</h2>
                    <p class="text-muted mb-0">Publikasi kegiatan, rapat koordinasi, dan berita terbaru antar-madrasah.</p>
                </div>

                <div class="d-flex flex-column flex-sm-row gap-2 align-items-stretch align-items-sm-center">
                    <div class="input-group input-group-sm rounded-pill overflow-hidden border">
                        <span class="input-group-text bg-white border-0 ps-3">
                            <i class="bi bi-search text-success"></i>
                        </span>
                        <input type="search" wire:model.live.debounce.300ms="q"
                            class="form-control border-0 shadow-none"
                            placeholder="Cari agenda atau berita..."
                            aria-label="Cari agenda atau berita KKM-MA">
                        @if ($q !== '')
                        <button type="button" wire:click="clearSearch" class="btn btn-light border-0" aria-label="Reset pencarian">
                            <i class="bi bi-x"></i>
                        </button>
                        @endif
                    </div>

                    <div class="d-flex gap-1 flex-shrink-0">
                        @foreach ([
                            'semua' => 'Semua',
                            'kegiatan' => 'Agenda (' . $events->count() . ')',
                            'berita' => 'Berita (' . $newsList->count() . ')',
                        ] as $key => $label)
                        <button type="button" wire:click="setTab('{{ $key }}')"
                            class="btn btn-sm rounded-pill px-3 {{ $activeTab === $key ? 'btn-success' : 'btn-outline-secondary' }}">
                            {{ $label }}
                        </button>
                        @endforeach
                    </div>
                </div>
            </div>

            <div wire:loading.class="opacity-50" wire:target="activeTab, q, setTab, clearSearch">
                @if ($events->isEmpty() && $newsList->isEmpty())
                    <x-empty-state icon="bi-journal-text"
                        title="Belum ada agenda atau berita KKM-MA"
                        message="Informasi agenda pertemuan dan berita KKM-MA Kota Samarinda akan tampil di sini." />
                @else
                    <div class="row g-4">
                        @if (($activeTab === 'semua' || $activeTab === 'kegiatan') && $events->isNotEmpty())
                        <div class="col-12">
                            <h3 class="h5 fw-bold mb-3"><i class="bi bi-calendar-event text-success me-2"></i>Agenda Kegiatan KKM-MA</h3>
                            <div class="row g-3">
                                @foreach ($events as $event)
                                <div class="col-md-6 col-lg-4" wire:key="kkm-event-{{ $event->id }}">
                                    <div class="card h-100 border shadow-sm rounded-4 overflow-hidden">
                                        <img src="{{ $this->resolveImageUrl($event->image, 'assets/img/education/events-1.webp') }}"
                                            alt="{{ $event->title }}"
                                            class="card-img-top object-fit-cover"
                                            style="height: 190px;"
                                            loading="lazy"
                                            onerror="this.onerror=null;this.src='{{ asset('assets/img/education/events-1.webp') }}';">
                                        <div class="card-body d-flex flex-column p-4">
                                            <div class="d-flex flex-wrap gap-2 mb-2 small text-muted">
                                                <span class="badge bg-success-subtle text-success">{{ $event->event_date?->translatedFormat('d M Y') }}</span>
                                                @if ($event->event_time)
                                                <span><i class="bi bi-clock me-1"></i>{{ $event->event_time }}</span>
                                                @endif
                                            </div>
                                            <h4 class="h6 fw-bold mb-2">{{ $event->title }}</h4>
                                            @if ($event->location)
                                            <p class="small text-muted mb-3"><i class="bi bi-geo-alt text-success me-1"></i>{{ $event->location }}</p>
                                            @endif
                                            <a wire:navigate href="{{ route('kkm.kegiatan.detail', $event) }}"
                                                class="btn btn-sm btn-outline-success rounded-pill mt-auto align-self-start px-3">
                                                Detail Kegiatan <i class="bi bi-arrow-right ms-1"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>
                        @elseif ($activeTab === 'kegiatan')
                        <div class="col-12">
                            <x-empty-state icon="bi-calendar-x" title="Tidak ada agenda cocok" message="Belum ada agenda kegiatan KKM-MA yang sesuai pencarian." />
                        </div>
                        @endif

                        @if (($activeTab === 'semua' || $activeTab === 'berita') && $newsList->isNotEmpty())
                        <div class="col-12">
                            <h3 class="h5 fw-bold mb-3"><i class="bi bi-newspaper text-success me-2"></i>Berita KKM-MA</h3>
                            <div class="row g-3">
                                @foreach ($newsList as $item)
                                <div class="col-md-6 col-lg-4" wire:key="kkm-news-{{ $item->id }}">
                                    <div class="card h-100 border shadow-sm rounded-4 overflow-hidden">
                                        <img src="{{ $this->resolveImageUrl($item->image, 'assets/img/blog/blog-post-1.webp') }}"
                                            alt="{{ $item->title }}"
                                            class="card-img-top object-fit-cover"
                                            style="height: 190px;"
                                            loading="lazy"
                                            onerror="this.onerror=null;this.src='{{ asset('assets/img/blog/blog-post-1.webp') }}';">
                                        <div class="card-body d-flex flex-column p-4">
                                            <div class="d-flex justify-content-between align-items-center mb-2 small">
                                                <span class="badge bg-success-subtle text-success">{{ $item->category ?? 'KKM-MA' }}</span>
                                                <span class="text-muted">{{ $item->date?->translatedFormat('d M Y') }}</span>
                                            </div>
                                            <h4 class="h6 fw-bold mb-3">{{ $item->title }}</h4>
                                            <a wire:navigate href="{{ route('kkm.berita.detail', $item) }}"
                                                class="btn btn-sm btn-outline-success rounded-pill mt-auto align-self-start px-3">
                                                Baca Selengkapnya <i class="bi bi-arrow-right ms-1"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>
                        @elseif ($activeTab === 'berita')
                        <div class="col-12">
                            <x-empty-state icon="bi-newspaper" title="Belum ada berita KKM-MA" message="Publikasi berita terbaru KKM-MA Kota Samarinda akan tampil di sini." />
                        </div>
                        @endif
                    </div>
                @endif
            </div>
        </div>
    </section>

    <style>
        .kkm-rich-text p:last-child {
            margin-bottom: 0;
        }
    </style>
</main>
