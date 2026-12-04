<main class="main">
    <x-page-header
        title="Detail Informasi"
        subtitle="Informasi lengkap mengenai agenda dan kegiatan MAN 2 Samarinda."
        :breadcrumbs="[
            ['label' => 'Beranda', 'url' => route('home')],
            ['label' => 'Kegiatan', 'url' => route('informasi')],
            ['label' => 'Detail Informasi'],
        ]" />

    <!-- Event Section -->
    <section id="event" class="event section">
        <div class="container" data-aos="fade-up" data-aos-delay="100">
            <div class="row g-4">
                <div class="col-lg-8">
                    <!-- Event Image -->
                    <div class="event-image mb-4">
                        <img src="{{ $event->image ? asset('storage/' . $event->image) : asset('assets/img/education/events-1.webp') }}"
                            alt="{{ $event->title }}" class="img-fluid">
                    </div>

                    <!-- Event Meta -->
                    <div class="event-meta mb-4">
                        <div class="row g-3">
                            <div class="col-md-4">
                                <div class="meta-item">
                                    <i class="bi bi-calendar-date"></i>
                                    <span>{{ \Carbon\Carbon::parse($event->event_date)->translatedFormat('d F Y') }}</span>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="meta-item">
                                    <i class="bi bi-clock"></i>
                                    <span>{{ $event->event_time ?: '-' }}</span>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="meta-item">
                                    <i class="bi bi-geo-alt"></i>
                                    <span>{{ $event->location }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Event Content -->
                    <div class="event-content">
                        <h2 class="fw-bold mb-3">{{ $event->title }}</h2>
                        <div class="article-prose event-prose">{!! $event->content !!}</div>

                        @if ($event->schedule && is_array($event->schedule) && count($event->schedule))
                        <h3 class="mt-4">{{ $event->title_schedule ?: 'Susunan Acara' }}</h3>
                        <div class="schedule-table">
                            @foreach ($event->schedule as $item)
                            <div class="schedule-row">
                                <div class="schedule-time">
                                    <i class="bi bi-clock me-2 text-success"></i>
                                    {{ $item['time'] ?? '-' }}
                                </div>
                                <div class="schedule-activity">
                                    <h4 class="mb-1 fw-bold">{{ $item['title_schedule'] ?? '' }}</h4>
                                    @if (! empty($item['description']))
                                    <p class="text-muted">{{ $item['description'] }}</p>
                                    @endif
                                </div>
                            </div>
                            @endforeach
                        </div>
                        @endif

                        <div class="d-flex flex-wrap gap-3 justify-content-between align-items-center pt-4 mt-4 border-top">
                            <div class="d-flex flex-wrap gap-2">
                                <a wire:navigate href="{{ route('informasi') }}" class="btn btn-outline-success rounded-pill px-4">
                                    <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar Kegiatan
                                </a>
                                <a href="{{ route('informasi.ics', $event->slug) }}" class="btn btn-success rounded-pill px-4">
                                    <i class="bi bi-calendar-plus me-1"></i> Simpan ke Kalender (.ics)
                                </a>
                            </div>

                            <x-share-bar :share-links="$shareLinks" :title="$event->title" subject="kegiatan" />
                        </div>
                    </div>
                </div>

                <!-- Sidebar -->
                <div class="col-lg-4">
                    <div class="event-sidebar">
                        <div class="sidebar-widget related-events">
                            <h3>Kegiatan Lainnya</h3>
                            @forelse ($latestEvents as $latest)
                            <div class="related-event-item mb-3">
                                <div class="related-event-date">
                                    <span class="day">{{ $latest->event_date?->format('d') }}</span>
                                    <span class="month">{{ $latest->event_date?->translatedFormat('M') }}</span>
                                </div>
                                <div class="related-event-info">
                                    <h4 class="mb-1">
                                        <a wire:navigate href="{{ route('informasi.detail', $latest) }}">
                                            {{ $latest->title }}
                                        </a>
                                    </h4>
                                    <p class="mb-0"><i class="bi bi-geo-alt"></i> {{ $latest->location }}</p>
                                </div>
                            </div>
                            @empty
                            <p class="text-muted mb-0">Tidak ada kegiatan terbaru lainnya.</p>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- /Event Section -->
</main>