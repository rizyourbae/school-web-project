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

                        @php
                        $shareUrl = route('informasi.detail', ['id' => $event->id]);
                        $waShareUrl = 'https://api.whatsapp.com/send?text=' . urlencode($event->title . ' - ' . $shareUrl);
                        @endphp

                        <div class="d-flex flex-wrap gap-3 justify-content-between align-items-center pt-4 mt-4 border-top">
                            <a wire:navigate href="{{ route('informasi') }}" class="btn btn-outline-success rounded-pill px-4">
                                <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar Kegiatan
                            </a>

                            <div class="d-flex flex-wrap align-items-center gap-2">
                                <span class="text-muted small me-1">Bagikan:</span>
                                <a href="{{ $waShareUrl }}" target="_blank" rel="noopener noreferrer"
                                    class="btn btn-success btn-sm rounded-pill px-3">
                                    <i class="bi bi-whatsapp me-1"></i> WhatsApp
                                </a>
                                <button type="button"
                                    onclick="navigator.clipboard?.writeText('{{ $shareUrl }}').then(() => { const el = this.querySelector('.copy-label'); if (el) { el.textContent = 'Tersalin!'; setTimeout(() => el.textContent = 'Salin Link', 2000); } })"
                                    class="btn btn-outline-secondary btn-sm rounded-pill px-3">
                                    <i class="bi bi-link-45deg me-1"></i> <span class="copy-label">Salin Link</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Sidebar -->
                <div class="col-lg-4">
                    <div class="event-sidebar">
                        <div class="sidebar-widget related-events">
                            <h3>Kegiatan Lainnya</h3>
                            @forelse ($latestEvents as $latest)
                            @php $tgl = \Carbon\Carbon::parse($latest->event_date); @endphp
                            <div class="related-event-item mb-3">
                                <div class="related-event-date">
                                    <span class="day">{{ $tgl->format('d') }}</span>
                                    <span class="month">{{ $tgl->translatedFormat('M') }}</span>
                                </div>
                                <div class="related-event-info">
                                    <h4 class="mb-1">
                                        <a wire:navigate href="{{ route('informasi.detail', $latest->id) }}">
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