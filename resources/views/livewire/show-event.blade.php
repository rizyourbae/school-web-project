<main class="main">
    <x-page-header
        title="Kegiatan"
        subtitle="Rincian Kegiatan MAN 2 Samarinda."
        :breadcrumbs="[
            ['label' => 'Beranda', 'url' => route('home')],
            ['label' => 'Kegiatan'],
        ]" />

    <!-- Events 2 Section -->
    <section id="events-2" class="events-2 section">
        <div class="container">
            <div class="row g-4">
                <!-- List Event -->
                <div class="col-lg-8">
                    @if ($selectedDay !== null)
                    <div class="alert alert-success d-flex flex-wrap justify-content-between align-items-center gap-2 rounded-3 mb-4">
                        <span>
                            <i class="bi bi-calendar-check me-1"></i>
                            Menampilkan kegiatan pada tanggal
                            <strong>{{ \Carbon\Carbon::create($calendarYear, $calendarMonth, $selectedDay)->translatedFormat('d F Y') }}</strong>
                        </span>
                        <button type="button" wire:click="clearSelectedDate" class="btn btn-sm btn-outline-success rounded-pill px-3">
                            Tampilkan Semua
                        </button>
                    </div>
                    @endif

                    <div class="events-list" wire:loading.class="opacity-50" wire:target="selectDate, clearSelectedDate, previousMonth, nextMonth">
                        @forelse ($events as $event)
                        <div class="event-item" wire:key="event-item-{{ $event->id }}">
                            <div class="event-date">
                                <span class="day">{{ $event->event_date?->format('d') }}</span>
                                <span class="month">{{ $event->event_date?->translatedFormat('M') }}</span>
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
                                <a wire:navigate href="{{ route('informasi.detail', $event) }}" class="btn-event">
                                    Selengkapnya <i class="bi bi-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                        @empty
                        <x-empty-state icon="bi-calendar-event"
                            :title="$selectedDay !== null ? 'Tidak ada kegiatan pada tanggal ini' : 'Belum ada kegiatan'"
                            :message="$selectedDay !== null ? 'Pilih tanggal lain yang bertanda titik hijau atau tampilkan seluruh daftar kegiatan.' : 'Informasi agenda dan kegiatan madrasah akan tampil di sini.'">
                            @if ($selectedDay !== null)
                            <button type="button" wire:click="clearSelectedDate" class="btn btn-outline-success rounded-pill px-4">
                                Tampilkan Semua Kegiatan
                            </button>
                            @endif
                        </x-empty-state>
                        @endforelse
                    </div>

                    <!-- Pagination -->
                    <div class="mt-4">
                        {!! $events->links('vendor.pagination.livewire-pagination') !!}
                    </div>
                </div>
                <!-- Sidebar -->
                <div class="col-lg-4">
                    <div class="sidebar">
                        <!-- Upcoming Events Calendar -->
                        <div class="sidebar-item">
                            <h3 class="sidebar-title">Kalender Kegiatan</h3>
                            <div class="event-calendar">
                                <div class="calendar-header d-flex justify-content-between align-items-center mb-2">
                                    <button type="button" wire:click="previousMonth"
                                        class="btn btn-link p-1 text-dark" aria-label="Bulan sebelumnya">
                                        <i class="bi bi-chevron-left"></i>
                                    </button>
                                    <h4 class="mb-0">{{ $calendarTitle }}</h4>
                                    <button type="button" wire:click="nextMonth"
                                        class="btn btn-link p-1 text-dark" aria-label="Bulan berikutnya">
                                        <i class="bi bi-chevron-right"></i>
                                    </button>
                                </div>
                                <div class="calendar-body">
                                    <div class="weekdays">
                                        <div>Sen</div>
                                        <div>Sel</div>
                                        <div>Rab</div>
                                        <div>Kam</div>
                                        <div>Jum</div>
                                        <div>Sab</div>
                                        <div>Min</div>
                                    </div>
                                    <div class="days">
                                        @foreach ($calendarCells as $cell)
                                        <div class="day{{ $cell['hasEvent'] ? ' has-event' : '' }}{{ $cell['isSelected'] ? ' is-selected' : '' }}">
                                            @if ($cell['day'])
                                            <button type="button"
                                                wire:click="selectDate({{ $cell['day'] }})"
                                                class="calendar-day-btn"
                                                title="{{ $cell['hasEvent'] ? $cell['eventCount'] . ' kegiatan pada tanggal ' . $cell['day'] : 'Tanggal ' . $cell['day'] }}">
                                                <span>{{ $cell['day'] }}</span>
                                                @if ($cell['hasEvent'])
                                                <span class="dot"></span>
                                                @endif
                                            </button>
                                            @endif
                                        </div>
                                        @endforeach
                                    </div>
                            </div>
                            <p class="text-muted small mt-2 mb-0 text-center">
                                Klik tanggal bertanda titik hijau untuk memfilter kegiatan.
                            </p>
                        </div>
                    </div>
                    <!-- Featured Event -->
                    @if ($featuredEvent)
                    <div class="sidebar-item featured-event">
                        <h3 class="sidebar-title">Kegiatan Mendatang</h3>
                        <div class="featured-event-content">
                            <img src="{{ $featuredEvent->image ? asset('storage/' . $featuredEvent->image) : asset('assets/img/education/events-1.webp') }}"
                                alt="{{ $featuredEvent->title }}" class="img-fluid" loading="lazy">
                            <h4>{{ $featuredEvent->title }}</h4>
                            <p><i class="bi bi-calendar-event"></i>
                                {{ \Carbon\Carbon::parse($featuredEvent->event_date)->translatedFormat('d F Y') }}
                            </p>
                            <p>{{ \Illuminate\Support\Str::limit(strip_tags($featuredEvent->content), 100) }}
                            </p>
                            <a wire:navigate href="{{ route('informasi.detail', $featuredEvent) }}"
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