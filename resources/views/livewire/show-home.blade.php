<main class="main">
    <!-- Hero Section -->
    <section id="hero" class="hero section dark-background">
        <div class="hero-container">
            <video autoplay muted loop playsinline preload="metadata"
                poster="{{ asset('assets/img/education/lapangan.webp') }}" class="video-background">
                <source src="{{ asset('assets/img/education/man-2-smd.mp4') }}" type="video/mp4">
            </video>
            <div class="overlay"></div>
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-7" data-aos="zoom-out" data-aos-delay="100">
                        <div class="hero-content">
                            <h1>{{ $beranda?->judul_1 ?? 'Judul 1' }}</h1>
                            <p>{{ $beranda?->judul_2 ?? 'Judul 2' }}</p>
                            <div class="cta-buttons">
                                <a href="#about" class="btn-primary">Mulai</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-5" data-aos="zoom-out" data-aos-delay="200">
                        <div class="stats-card">
                            <div class="stats-header">
                                <h3>Why Choose Us</h3>
                                <div class="decoration-line"></div>
                            </div>
                            <div class="stats-grid">
                                <div class="stat-item">
                                    <div class="stat-icon">
                                        <i class="bi bi-trophy-fill"></i>
                                    </div>
                                    <div class="stat-content">
                                        <h4>{{ $beranda?->keterangan_1 ?? '-' }}</h4>
                                    </div>
                                </div>
                                <div class="stat-item">
                                    <div class="stat-icon">
                                        <i class="bi bi-globe"></i>
                                    </div>
                                    <div class="stat-content">
                                        <h4>{{ $beranda?->keterangan_2 ?? '-' }}</h4>
                                    </div>
                                </div>
                                <div class="stat-item">
                                    <div class="stat-icon">
                                        <i class="bi bi-mortarboard"></i>
                                    </div>
                                    <div class="stat-content">
                                        <h4>{{ $beranda?->keterangan_3 ?? '-' }}</h4>
                                    </div>
                                </div>
                                <div class="stat-item">
                                    <div class="stat-icon">
                                        <i class="bi bi-building"></i>
                                    </div>
                                    <div class="stat-content">
                                        <h4>{{ $beranda?->keterangan_4 ?? '-' }}</h4>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="event-ticker">
            <div class="container">
                <div class="row gy-4">
                    <div class="col-md-6 col-xl-4 col-12 ticker-item">
                    </div>
                    <div class="col-md-6 col-12 col-xl-4  ticker-item">
                        <span class="date">07.00 - 16.00</span>
                        <span class="title">Jam Operasional</span>
                    </div>
                    <div class="col-md-6 col-12 col-xl-4 ticker-item">
                    </div>
                </div>
            </div>
        </div>

    </section>
    <!-- /Hero Section -->

    <!-- About Section -->
    <section id="about" class="about section">

        <div class="container" data-aos="fade-up" data-aos-delay="100">

            <div class="row mission-vision-row g-4">
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
                    <div class="value-card h-100">
                        <div class="card-icon">
                            <i class="bi bi-rocket-takeoff"></i>
                        </div>
                        <h3>Misi Kami</h3>
                        <p>{{ $beranda?->misi_depan ?? '-' }}</p>
                    </div>
                </div>
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
                    <div class="value-card h-100">
                        <div class="card-icon">
                            <i class="bi bi-eye"></i>
                        </div>
                        <h3>Visi Kami</h3>
                        <p>{{ $beranda?->visi_depan ?? '-' }}</p>
                    </div>
                </div>
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="300">
                    <div class="value-card h-100">
                        <div class="card-icon">
                            <i class="bi bi-star"></i>
                        </div>
                        <h3>Nilai-Nilai Kami</h3>
                        <p>{{ $beranda?->nilai_depan ?? '-' }}</p>
                    </div>
                </div>
            </div>

        </div>

    </section>
    <!-- /About Section -->

    <!-- Recent News Section -->
    <section id="recent-news" class="recent-news section">

        <!-- Section Title -->
        <div class="container section-title" data-aos="fade-up">
            <h2>Berita Terbaru</h2>
            <p>Berita Terbaru Madrasah</p>
        </div><!-- End Section Title -->

        <div class="container">

            <div class="row gy-4">
                @foreach ($recentNews as $news)
                <div class="col-xl-4 col-md-6" data-aos="fade-up" data-aos-delay="{{ 100 + $loop->index * 100 }}">
                    <article>
                        <div class="post-img">
                            <img src="{{ $news->image ? asset('storage/' . $news->image) : asset('assets/img/blog/blog-post-1.webp') }}"
                                alt="{{ $news->title }}" class="img-fluid" loading="lazy">
                        </div>
                        <p class="post-category">{{ $news->category }}</p>
                        <h2 class="title">
                            <a href="{{ route('berita.detail', ['id' => $news->id]) }}"
                                wire:navigate>{{ $news->title }}</a>
                        </h2>
                        <div class="d-flex align-items-center">
                            <div class="post-meta">
                                <p class="post-author">Penulis: {{ $news->author }}</p>
                                <p class="post-date">
                                    <time
                                        datetime="{{ $news->date }}">{{ \Carbon\Carbon::parse($news->date)->translatedFormat('d F Y') }}</time>
                                </p>
                            </div>
                        </div>
                    </article>
                </div>
                @endforeach
            </div><!-- End recent posts list -->

        </div>

    </section>
    <!-- /Recent News Section -->

    <!-- Featured Programs Section -->
    <section id="featured-programs" class="featured-programs section">

        <!-- Section Title -->
        <div class="container section-title" data-aos="fade-up">
            <h2>Program Unggulan</h2>
            <p>Program unggulan kami terdiri dari Program Reguler yang memberikan pendidikan umum berkualitas, serta
                Program MANPK (Madrasah Aliyah Negeri Program Keagamaan) yang fokus pada penguatan pendidikan agama dan
                karakter.</p>
        </div><!-- End Section Title -->

        <div class="container" data-aos="fade-up" data-aos-delay="100">

            <div class="isotope-layout" data-default-filter="*" data-layout="masonry" data-sort="original-order">
                <ul class="program-filters isotope-filters" data-aos="fade-up" data-aos-delay="100">
                    <li data-filter="*" class="filter-active">Semua Program</li>
                    <li data-filter=".filter-reguler">Reguler</li>
                    <li data-filter=".filter-manpk">MAN PK</li>
                </ul>

                <div class="row g-4 isotope-container">
                    @foreach ($programs as $program)
                    <div class="col-lg-6 isotope-item filter-{{ $program->type }}" data-aos="zoom-in"
                        data-aos-delay="100">
                        <div class="program-item">
                            <div class="program-badge">{{ $program->badge }}</div>
                            <div class="row g-0">
                                <div class="col-md-4">
                                    <div class="program-image-wrapper">
                                        <img src="{{ $program->image ? asset('storage/' . $program->image) : asset('assets/img/education/education-1.webp') }}"
                                            class="img-fluid" alt="{{ $program->name }}" loading="lazy">
                                    </div>
                                </div>
                                <div class="col-md-8">
                                    <div class="program-content">
                                        <h3>{{ $program->name }}</h3>
                                        <p>{{ $program->description }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div><!-- End Program Item -->
                    @endforeach
                </div>
            </div>
        </div>

    </section>
    <!-- /Featured Programs Section -->

    <!-- Events Section -->
    <section id="events" class="events section">

        <!-- Section Title -->
        <div class="container section-title" data-aos="fade-up">
            <h2>Timeline Kegiatan</h2>
            <p>Informasi Kegiatan MAN 2 Dapat Dipantau di Halaman Berikut</p>
        </div><!-- End Section Title -->

        <div class="container" data-aos="fade-up" data-aos-delay="100">
            <div class="event-filters mb-4">
                <div class="row justify-content-center g-3">
                    <div class="col-md-8">
                        <select class="form-select" wire:model.live="selectedMonth">
                            <option value="all">Semua Bulan</option>
                            @foreach ($months as $num => $name)
                            <option value="{{ $num }}">{{ $name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

            <div class="row g-4" wire:loading.class="opacity-50" wire:target="selectedMonth">
                @forelse ($events as $event)
                @php
                $tanggal = \Carbon\Carbon::parse($event->event_date);
                @endphp
                <div class="col-lg-6">
                    <div class="event-card">
                        <div class="event-date">
                            <span class="month">{{ $tanggal->translatedFormat('M') }}</span>
                            <span class="day">{{ $tanggal->format('d') }}</span>
                            <span class="year">{{ $tanggal->format('Y') }}</span>
                        </div>
                        <div class="event-content">
                            <h3>{{ $event->title }}</h3>
                            <p>{{ \Illuminate\Support\Str::limit(strip_tags($event->content), 30) }}</p>
                            <div class="event-meta">
                                @if ($event->event_time)
                                <div class="meta-item">
                                    <i class="bi bi-clock"></i>
                                    <span>{{ $event->event_time }}</span>
                                </div>
                                @endif
                                <div class="meta-item">
                                    <i class="bi bi-geo-alt"></i>
                                    <span>{{ $event->location }}</span>
                                </div>
                            </div>
                            <div class="event-actions">
                                <a wire:navigate href="{{ route('informasi.detail', $event->id) }}"
                                    class="btn-learn-more">Selengkapnya</a>
                            </div>
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-12">
                    <x-empty-state icon="bi-calendar-x" title="Belum ada kegiatan pada bulan ini"
                        message="Silakan pilih bulan lain atau lihat seluruh daftar kegiatan madrasah." />
                </div>
                @endforelse
            </div>

            <div class="text-center mt-5">
                <a wire:navigate href="{{ route('informasi') }}" class="btn-view-all">Lihat Semua Kegiatan</a>
            </div>
        </div>
    </section>

    <!-- /Events Section -->

</main>