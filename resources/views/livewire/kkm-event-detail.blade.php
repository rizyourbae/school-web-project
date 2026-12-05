<main class="main">
    <x-page-header
        title="Kegiatan KKM-MA"
        :breadcrumbs="[
            ['label' => 'Beranda', 'url' => route('home')],
            ['label' => 'KKM-MA', 'url' => route('kkm.index')],
            ['label' => \Illuminate\Support\Str::limit($event->title, 42)],
        ]" />

    <section class="event-details section">
        <div class="container" data-aos="fade-up">
            <div class="row justify-content-center">
                <div class="col-lg-9">
                    <div class="card border-0 shadow-sm rounded-4 p-4 p-lg-5">
                        <h1 class="h2 fw-bold mb-3">{{ $event->title }}</h1>

                        <div class="d-flex flex-wrap gap-3 text-muted small mb-4 pb-3 border-bottom">
                            <span><i class="bi bi-calendar-event text-success me-1"></i>{{ $event->event_date?->translatedFormat('d F Y') }}</span>
                            @if ($event->event_time)
                            <span><i class="bi bi-clock text-success me-1"></i>{{ $event->event_time }}</span>
                            @endif
                            @if ($event->location)
                            <span><i class="bi bi-geo-alt text-success me-1"></i>{{ $event->location }}</span>
                            @endif
                        </div>

                        <img src="{{ $imageUrl }}" alt="{{ $event->title }}"
                            class="w-100 rounded-4 object-fit-cover mb-4"
                            style="aspect-ratio: 16 / 9;"
                            onerror="this.onerror=null;this.src='{{ $fallbackImageUrl }}';">

                        <div class="article-prose mb-4" style="line-height: 1.8; color: #1f2937;">
                            {!! $event->content !!}
                        </div>

                        @if ($schedules->isNotEmpty())
                        <div class="bg-light rounded-4 p-4 mb-4">
                            <h2 class="h5 fw-bold mb-3">Jadwal &amp; Rundown</h2>
                            <div class="d-flex flex-column gap-3">
                                @foreach ($schedules as $item)
                                <div class="border-start border-3 border-success ps-3">
                                    @if (! empty($item['time']))
                                    <span class="badge bg-success-subtle text-success mb-1">{{ $item['time'] }}</span>
                                    @endif
                                    @if (! empty($item['title_schedule']))
                                    <h3 class="h6 fw-bold mb-1">{{ $item['title_schedule'] }}</h3>
                                    @endif
                                    @if (! empty($item['description']))
                                    <p class="small text-muted mb-0">{{ $item['description'] }}</p>
                                    @endif
                                </div>
                                @endforeach
                            </div>
                        </div>
                        @endif

                        <div class="d-flex flex-wrap gap-3 justify-content-between align-items-center pt-4 border-top">
                            <a wire:navigate href="{{ route('kkm.index') }}" class="btn btn-outline-success rounded-pill px-4">
                                <i class="bi bi-arrow-left me-1"></i> Kembali ke Portal KKM-MA
                            </a>
                            <x-share-bar :share-links="$shareLinks" :title="$event->title" subject="kegiatan KKM-MA" />
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>
