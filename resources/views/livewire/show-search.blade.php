<main class="main">
    <x-page-header
        title="Pencarian Portal"
        subtitle="Cari berita madrasah, agenda kegiatan, profil guru &amp; staff, serta fasilitas kampus."
        :breadcrumbs="[
            ['label' => 'Beranda', 'url' => route('home')],
            ['label' => 'Pencarian'],
        ]" />

    <section class="section">
        <div class="container" data-aos="fade-up">
            <div class="row justify-content-center mb-4">
                <div class="col-lg-8">
                    <div class="input-group input-group-lg shadow-sm rounded-pill overflow-hidden border">
                        <span class="input-group-text bg-white border-0 ps-4">
                            <i class="bi bi-search text-success"></i>
                        </span>
                        <input type="search"
                            wire:model.live.debounce.300ms="q"
                            class="form-control border-0 shadow-none"
                            placeholder="Ketik kata kunci (min. 2 karakter)..."
                            aria-label="Cari konten portal MAN 2 Samarinda">
                        @if ($q !== '')
                            <button type="button" wire:click="clearQuery" class="btn btn-light border-0 px-3" aria-label="Hapus kata kunci">
                                <i class="bi bi-x-lg"></i>
                            </button>
                        @endif
                    </div>

                    <div class="d-flex flex-wrap gap-2 justify-content-center mt-3">
                        @foreach ([
                            'semua' => 'Semua (' . $totalCount . ')',
                            'berita' => 'Berita (' . $results['news']->count() . ')',
                            'kegiatan' => 'Kegiatan (' . $results['events']->count() . ')',
                            'guru' => 'Guru & Staff (' . $results['teachers']->count() . ')',
                            'fasilitas' => 'Fasilitas (' . $results['facilities']->count() . ')',
                        ] as $key => $label)
                            <button type="button"
                                wire:click="setType('{{ $key }}')"
                                class="btn btn-sm rounded-pill px-3 {{ $type === $key ? 'btn-success' : 'btn-outline-secondary' }}">
                                {{ $label }}
                            </button>
                        @endforeach
                    </div>
                </div>
            </div>

            <div wire:loading.class="opacity-50" wire:target="q, setType">
                @if (! $hasQuery)
                    <x-empty-state icon="bi-search"
                        title="Mulai Pencarian"
                        message="Masukkan minimal 2 karakter untuk mencari berita, kegiatan, guru, atau fasilitas madrasah." />
                @elseif ($totalCount === 0)
                    <x-empty-state icon="bi-inbox"
                        title="Hasil tidak ditemukan"
                        message="Tidak ada konten yang cocok dengan kata kunci tersebut. Coba kata kunci lain." />
                @else
                    <div class="row gy-4">
                        @if (($type === 'semua' || $type === 'berita') && $results['news']->isNotEmpty())
                            <div class="col-12">
                                <h3 class="h5 fw-bold mb-3"><i class="bi bi-newspaper text-success me-2"></i>Berita</h3>
                                <div class="row g-3">
                                    @foreach ($results['news'] as $item)
                                        <div class="col-md-6 col-lg-4" wire:key="search-news-{{ $item->id }}">
                                            <a wire:navigate href="{{ route('berita.detail', $item) }}" class="card h-100 border shadow-sm text-decoration-none text-dark">
                                                <div class="card-body">
                                                    <span class="badge bg-success-subtle text-success mb-2">{{ $item->category ?? 'Berita' }}</span>
                                                    <h4 class="h6 fw-semibold mb-1">{{ $item->title }}</h4>
                                                    <p class="small text-muted mb-0">{{ $item->date?->translatedFormat('d M Y') }}</p>
                                                </div>
                                            </a>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        @if (($type === 'semua' || $type === 'kegiatan') && $results['events']->isNotEmpty())
                            <div class="col-12">
                                <h3 class="h5 fw-bold mb-3"><i class="bi bi-calendar-event text-success me-2"></i>Kegiatan</h3>
                                <div class="row g-3">
                                    @foreach ($results['events'] as $event)
                                        <div class="col-md-6 col-lg-4" wire:key="search-event-{{ $event->id }}">
                                            <a wire:navigate href="{{ route('informasi.detail', $event) }}" class="card h-100 border shadow-sm text-decoration-none text-dark">
                                                <div class="card-body">
                                                    <span class="badge bg-warning-subtle text-warning-emphasis mb-2">{{ $event->event_date?->translatedFormat('d M Y') }}</span>
                                                    <h4 class="h6 fw-semibold mb-1">{{ $event->title }}</h4>
                                                    <p class="small text-muted mb-0"><i class="bi bi-geo-alt me-1"></i>{{ $event->location }}</p>
                                                </div>
                                            </a>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        @if (($type === 'semua' || $type === 'guru') && $results['teachers']->isNotEmpty())
                            <div class="col-12">
                                <h3 class="h5 fw-bold mb-3"><i class="bi bi-people text-success me-2"></i>Guru &amp; Staff</h3>
                                <div class="row g-3">
                                    @foreach ($results['teachers'] as $teacher)
                                        <div class="col-md-6 col-lg-4" wire:key="search-teacher-{{ $teacher->id }}">
                                            <a wire:navigate href="{{ route('staff') }}" class="card h-100 border shadow-sm text-decoration-none text-dark">
                                                <div class="card-body">
                                                    <span class="badge bg-info-subtle text-info-emphasis mb-2">{{ $teacher->category ?? 'SDM' }}</span>
                                                    <h4 class="h6 fw-semibold mb-1">{{ $teacher->name }}</h4>
                                                    <p class="small text-muted mb-0">{{ $teacher->position }}{{ $teacher->subject ? ' • ' . $teacher->subject : '' }}</p>
                                                </div>
                                            </a>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        @if (($type === 'semua' || $type === 'fasilitas') && $results['facilities']->isNotEmpty())
                            <div class="col-12">
                                <h3 class="h5 fw-bold mb-3"><i class="bi bi-building text-success me-2"></i>Fasilitas</h3>
                                <div class="row g-3">
                                    @foreach ($results['facilities'] as $facility)
                                        <div class="col-md-6 col-lg-4" wire:key="search-facility-{{ $facility->id }}">
                                            <a wire:navigate href="{{ route('fasilitas') }}" class="card h-100 border shadow-sm text-decoration-none text-dark">
                                                <div class="card-body">
                                                    <span class="badge bg-secondary-subtle text-secondary-emphasis mb-2">{{ $facility->category ?? 'Fasilitas' }}</span>
                                                    <h4 class="h6 fw-semibold mb-1">{{ $facility->name }}</h4>
                                                    <p class="small text-muted mb-0">{{ \Illuminate\Support\Str::limit($facility->description, 80) }}</p>
                                                </div>
                                            </a>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>
                @endif
            </div>
        </div>
    </section>
</main>
