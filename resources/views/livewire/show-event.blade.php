<main class="main">
    <!-- Page Title -->
    <div class="page-title dark-background" style="background-image: url(assets/img/education/lapangan.webp);">
        <div class="container position-relative">
            <h1>Kegiatan</h1>
            <p>Rincian Kegiatan MAN 2 Samarinda.</p>
            <nav class="breadcrumbs">
                <ol>
                    <li><a wire:navigate href="{{ route('home') }}">Beranda</a></li>
                    <li class="current">Kegiatan</li>
                </ol>
            </nav>
        </div>
    </div><!-- End Page Title -->

    <!-- Events 2 Section -->
    <section id="events-2" class="events-2 section">
        <div class="container" data-aos="fade-up" data-aos-delay="100">
            <div class="row g-4">
                <!-- List Event -->
                <div class="col-lg-8">
                    <div class="events-list">
                        @forelse ($events as $event)
                            @php $tanggal = \Carbon\Carbon::parse($event->event_date); @endphp
                            <div class="event-item" data-aos="fade-up">
                                <div class="event-date">
                                    <span class="day">{{ $tanggal->format('d') }}</span>
                                    <span class="month">{{ $tanggal->translatedFormat('M') }}</span>
                                </div>
                                <div class="event-content">
                                    <h3>{{ $event->title }}</h3>
                                    <div class="event-meta">
                                        @if ($event->event_time)
                                            <p><i class="bi bi-clock"></i> {{ $event->event_time }}</p>
                                        @endif
                                        <p><i class="bi bi-geo-alt"></i> {{ $event->location }}</p>
                                    </div>
                                    <p>{{ \Illuminate\Support\Str::limit(strip_tags($event->content), 120, '...') }}</p>
                                    <a wire:navigate href="{{ route('informasi.detail', $event->id) }}" class="btn-event">
                                        Selengkapnya <i class="bi bi-arrow-right"></i>
                                    </a>
                                </div>
                            </div>
                        @empty
                            <div class="alert alert-warning my-4">Belum ada event.</div>
                        @endforelse
                    </div>

                    <!-- Pagination -->
                    <div class="pagination-wrapper" data-aos="fade-up" data-aos-delay="400">
                        {{ $events->links('pagination::bootstrap-5') }}
                    </div>
                </div>
                <!-- Sidebar -->
                <div class="col-lg-4">
                    <div class="sidebar">
                        <!-- Upcoming Events Calendar -->
                        <div class="sidebar-item" data-aos="fade-up" data-aos-delay="100">
                            <h3 class="sidebar-title">Kegiatan Mendatang</h3>
                            <div class="event-calendar">
                                <div class="calendar-header d-flex justify-content-between align-items-center mb-2">
                                    @php
                                        $prevMonthDate = \Carbon\Carbon::create(
                                            $calendarYear,
                                            $calendarMonth,
                                            1,
                                        )->subMonth();
                                        $nextMonthDate = \Carbon\Carbon::create(
                                            $calendarYear,
                                            $calendarMonth,
                                            1,
                                        )->addMonth();
                                    @endphp
                                    <a wire:navigate href="?calendarYear={{ $prevMonthDate->year }}&calendarMonth={{ $prevMonthDate->month }}"
                                        class="btn btn-link p-0"><i class="bi bi-chevron-left"></i></a>
                                    <h4 class="mb-0">
                                        {{ \Carbon\Carbon::create($calendarYear, $calendarMonth, 1)->translatedFormat('F Y') }}
                                    </h4>
                                    <a wire:navigate href="?calendarYear={{ $nextMonthDate->year }}&calendarMonth={{ $nextMonthDate->month }}"
                                        class="btn btn-link p-0"><i class="bi bi-chevron-right"></i></a>
                                </div>
                                <div class="calendar-body">
                                    <div class="weekdays">
                                        <div>Mo</div>
                                        <div>Tu</div>
                                        <div>We</div>
                                        <div>Th</div>
                                        <div>Fr</div>
                                        <div>Sa</div>
                                        <div>Su</div>
                                    </div>
                                    <div class="days">
                                        @php
                                            $carbon = \Carbon\Carbon::create($calendarYear, $calendarMonth, 1);
                                            $daysInMonth = $carbon->daysInMonth;
                                            $firstWeekday = $carbon->dayOfWeekIso;
                                            $cells = [];
                                            for ($i = 1; $i < $firstWeekday; $i++) {
                                                $cells[] = null;
                                            }
                                            for ($d = 1; $d <= $daysInMonth; $d++) {
                                                $cells[] = $d;
                                            }
                                            while (count($cells) % 7 != 0) {
                                                $cells[] = null;
                                            }
                                        @endphp
                                        @foreach (array_chunk($cells, 7) as $week)
                                            @foreach ($week as $day)
                                                @php $hasEvent = $day && isset($calendarEvents[$day]); @endphp
                                                <div class="day{{ $hasEvent ? ' has-event' : '' }}">
                                                    @if ($day)
                                                        <span>{{ $day }}</span>
                                                        @if ($hasEvent)
                                                            <span class="dot bg-success d-inline-block ms-1"
                                                                style="width:7px;height:7px;border-radius:50%"></span>
                                                        @endif
                                                    @endif
                                                </div>
                                            @endforeach
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Featured Event -->
                        @if ($featuredEvent)
                            <div class="sidebar-item featured-event" data-aos="fade-up" data-aos-delay="200">
                                <h3 class="sidebar-title">Kegiatan Terbaru</h3>
                                <div class="featured-event-content">
                                    <img src="{{ $featuredEvent->image ? asset('storage/' . $featuredEvent->image) : 'https://via.placeholder.com/400x250?text=Event' }}"
                                        alt="Featured Event" class="img-fluid">
                                    <h4>{{ $featuredEvent->title }}</h4>
                                    <p><i class="bi bi-calendar-event"></i>
                                        {{ \Carbon\Carbon::parse($featuredEvent->event_date)->translatedFormat('d F Y') }}
                                    </p>
                                    <p>{{ \Illuminate\Support\Str::limit(strip_tags($featuredEvent->content), 100) }}
                                    </p>
                                    <a wire:navigate href="{{ route('informasi.detail', $featuredEvent->id) }}"
                                        class="btn-register">Lihat</a>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>

</main>
