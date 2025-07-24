<main class="main">

    <!-- Page Title -->
    <div class="page-title dark-background"
        style="background-image: url({{ asset('assets') }}/img/education/lapangan.webp);">
        <div class="container position-relative">
            <h1>Detail Informasi</h1>
            <p>Halaman ini menampilkan detail lengkap mengenai acara yang akan diselenggarakan, termasuk jadwal, lokasi,
                narasumber, serta informasi pendaftaran dan galeri acara.</p>
            <nav class="breadcrumbs">
                <ol>
                    <li><a href="{{ route('home') }}">Beranda</a></li>
                    <li class="current">Detail Informasi</li>
                </ol>
            </nav>
        </div>
    </div><!-- End Page Title -->

    <!-- Event Section -->
    <section id="event" class="event section">
        <div class="container" data-aos="fade-up" data-aos-delay="100">
            <div class="row">
                <div class="col-lg-8">
                    <!-- Event Image -->
                    <div class="event-image mb-4" data-aos="fade-up">
                        <img src="{{ $event->image ? asset('storage/' . $event->image) : 'https://via.placeholder.com/600x350?text=Event' }}"
                            alt="{{ $event->title }}" class="img-fluid rounded">
                    </div>

                    <!-- Event Meta -->
                    <div class="event-meta mb-4" data-aos="fade-up" data-aos-delay="100">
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
                    <div class="event-content" data-aos="fade-up" data-aos-delay="200">
                        <h2>{{ $event->title }}</h2>
                        <div>{!! $event->content !!}</div>

                        @if ($event->schedule && is_array($event->schedule) && count($event->schedule))
                            <h3 class="mt-4">{{ $event->title_schedule ?: 'Detail Kegiatan' }}</h3>
                            <div class="schedule-table">
                                @foreach ($event->schedule as $item)
                                    <div class="schedule-row mb-2">
                                        <div class="schedule-time">
                                            {{ $item['time'] ?? '' }}
                                        </div>
                                        <div class="schedule-activity">
                                            <h4 class="mb-1">{{ $item['title_schedule'] ?? '' }}</h4>
                                            <p>{{ $item['description'] ?? '' }}</p>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Sidebar -->
                <div class="col-lg-4">
                    <div class="event-sidebar">
                        <div class="sidebar-widget related-events" data-aos="fade-left" data-aos-delay="400">
                            <h3>Event Terkait</h3>
                            @foreach ($latestEvents as $latest)
                                @php $tgl = \Carbon\Carbon::parse($latest->event_date); @endphp
                                <div class="related-event-item mb-3">
                                    <div class="related-event-date">
                                        <span class="day">{{ $tgl->format('d') }}</span>
                                        <span class="month">{{ $tgl->translatedFormat('M') }}</span>
                                    </div>
                                    <div class="related-event-info">
                                        <h4 class="mb-1">
                                            <a href="{{ route('informasi.detail', $latest->id) }}">
                                                {{ $latest->title }}
                                            </a>
                                        </h4>
                                        <p class="mb-0"><i class="bi bi-geo-alt"></i> {{ $latest->location }}</p>
                                    </div>
                                </div>
                            @endforeach
                            @if ($latestEvents->isEmpty())
                                <p>Tidak ada event terbaru.</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- /Event Section -->

</main>
