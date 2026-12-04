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
                <div class="row align-items-center g-4">
                    <div class="col-lg-7" data-aos="zoom-out" data-aos-delay="100">
                        <div class="hero-content">
                            <span class="hero-eyebrow">
                                <i class="bi bi-patch-check-fill me-1"></i> Madrasah Aliyah Negeri 2 Samarinda
                            </span>
                            <h1>{{ $beranda?->judul_1 ?? 'Madrasah Unggulan Berprestasi & Berkarakter Islami' }}</h1>
                            <p>{{ $beranda?->judul_2 ?? 'Membentuk generasi berilmu, berakhlak mulia, dan siap bersaing di tingkat nasional maupun global.' }}</p>
                            <div class="cta-buttons">
                                <a href="#about" class="btn-primary">
                                    Jelajahi Madrasah <i class="bi bi-arrow-down-short ms-1"></i>
                                </a>
                                <a wire:navigate href="{{ route('tentang') }}" class="btn-secondary">
                                    Profil Lengkap
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-5" data-aos="zoom-out" data-aos-delay="200">
                        <div class="stats-card">
                            <div class="stats-header">
                                <h3>Keunggulan Kami</h3>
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
                <div class="row gy-3 align-items-center">
                    <div class="col-md-4 col-12 ticker-item">
                        <span class="date"><i class="bi bi-clock me-1"></i> Jam Layanan</span>
                        <span class="title">{{ $contact?->ket_1 ?? '07.00 - 16.00 WITA' }}</span>
                    </div>
                    <div class="col-md-4 col-12 ticker-item">
                        <span class="date"><i class="bi bi-geo-alt me-1"></i> Lokasi</span>
                        <span class="title text-truncate">{{ $contact?->alamat ?? 'Jl. Harmonika No. 98, Samarinda' }}</span>
                    </div>
                    <div class="col-md-4 col-12 ticker-item justify-content-md-end">
                        <a href="https://ppdb.man2samarinda.sch.id/" target="_blank" rel="noopener noreferrer" class="btn-register">
                            <i class="bi bi-box-arrow-up-right me-1"></i> Portal PPDB Online
                        </a>
                    </div>
                </div>
            </div>
        </div>

    </section>
    <!-- /Hero Section -->

    <!-- About Section -->
    <section id="about" class="about section">

        <div class="container" data-aos="fade-up" data-aos-delay="100">
            <div class="section-title pb-4">
                <h2>Visi, Misi &amp; Nilai</h2>
                <p>Landasan pendidikan MAN 2 Samarinda dalam mencetak insan berprestasi dan berakhlakul karimah.</p>
            </div>

            <div class="row mission-vision-row g-4 mt-0">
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
    <section id="recent-news" class="recent-news section light-background">

        <!-- Section Title -->
        <div class="container section-title" data-aos="fade-up">
            <h2>Berita Terbaru</h2>
            <p>Kabar terkini, prestasi siswa, dan informasi terbaru dari MAN 2 Samarinda.</p>
        </div><!-- End Section Title -->

        <div class="container">

            <div class="row gy-4">
                @forelse ($recentNews as $news)
                <div class="col-xl-4 col-md-6" data-aos="fade-up" data-aos-delay="{{ 100 + $loop->index * 100 }}">
                    <article class="d-flex flex-column">
                        <div class="post-img position-relative">
                            <img src="{{ $news->image ? asset('storage/' . $news->image) : asset('assets/img/blog/blog-post-1.webp') }}"
                                alt="{{ $news->title }}" class="img-fluid" loading="lazy">
                            <span class="post-category-badge">{{ $news->category }}</span>
                        </div>
                        <h2 class="title">
                            <a href="{{ route('berita.detail', ['id' => $news->id]) }}"
                                wire:navigate>{{ $news->title }}</a>
                        </h2>
                        <div class="d-flex align-items-center mt-auto pt-3 border-top">
                            <div class="post-meta d-flex justify-content-between align-items-center w-100">
                                <p class="post-author mb-0">
                                    <i class="bi bi-person me-1 text-success"></i>{{ $news->author ?? 'Admin' }}
                                </p>
                                <p class="post-date mb-0">
                                    <i class="bi bi-calendar3 me-1"></i>
                                    <time datetime="{{ $news->date }}">
                                        {{ \Carbon\Carbon::parse($news->date)->translatedFormat('d M Y') }}
                                    </time>
                                </p>
                            </div>
                        </div>
                    </article>
                </div>
                @empty
                <div class="col-12">
                    <x-empty-state icon="bi-newspaper" title="Belum ada berita terbaru"
                        message="Berita dan artikel terbaru madrasah akan segera tampil di sini." />
                </div>
                @endforelse
            </div><!-- End recent posts list -->

            @if ($recentNews->isNotEmpty())
            <div class="text-center mt-5">
                <a wire:navigate href="{{ route('berita') }}" class="btn btn-outline-success rounded-pill px-4 py-2 fw-semibold">
                    Lihat Semua Berita <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>
            @endif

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

        <div class="container">
            <ul class="program-filters isotope-filters" role="tablist" aria-label="Filter Program Unggulan">
                <li wire:click="filterPrograms('*')"
                    class="{{ $filter === '*' ? 'filter-active' : '' }}" role="button" tabindex="0">
                    Semua Program
                </li>
                <li wire:click="filterPrograms('reguler')"
                    class="{{ $filter === 'reguler' ? 'filter-active' : '' }}" role="button" tabindex="0">
                    Reguler
                </li>
                <li wire:click="filterPrograms('manpk')"
                    class="{{ $filter === 'manpk' ? 'filter-active' : '' }}" role="button" tabindex="0">
                    MAN PK
                </li>
            </ul>

            <div class="row g-4" wire:loading.class="opacity-50" wire:target="filterPrograms">
                @forelse ($programs as $program)
                <div class="col-lg-6" wire:key="program-{{ $program->id }}">
                    <div class="program-item">
                        @if ($program->badge)
                        <div class="program-badge">{{ $program->badge }}</div>
                        @endif
                        <div class="row g-0 h-100">
                            <div class="col-md-4">
                                <div class="program-image-wrapper">
                                    <img src="{{ $program->image ? asset('storage/' . $program->image) : asset('assets/img/education/education-1.webp') }}"
                                        class="img-fluid" alt="{{ $program->name }}" loading="lazy">
                                </div>
                            </div>
                            <div class="col-md-8">
                                <div class="program-content">
                                    <h3>{{ $program->name }}</h3>
                                    <p class="mb-0">{{ $program->description }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-12">
                    <x-empty-state icon="bi-mortarboard" title="Belum ada program untuk kategori ini"
                        message="Pilih kategori lain atau tampilkan semua program madrasah." />
                </div>
                @endforelse
            </div>
        </div>

    </section>
    <!-- /Featured Programs Section -->

    <!-- Events Section -->
    <section id="events" class="events section light-background">

        <!-- Section Title -->
        <div class="container section-title" data-aos="fade-up">
            <h2>Timeline Kegiatan</h2>
            <p>Informasi agenda dan kegiatan MAN 2 Samarinda dapat dipantau di bawah ini.</p>
        </div><!-- End Section Title -->

        <div class="container">
            <div class="event-filters mb-4">
                <div class="row justify-content-center g-3">
                    <div class="col-md-6">
                        <label for="home-month-filter" class="visually-hidden">Filter Bulan Kegiatan</label>
                        <select id="home-month-filter" class="form-select" wire:model.live="selectedMonth">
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
                <div class="col-lg-6" wire:key="home-event-{{ $event->id }}">
                    <div class="event-card">
                        <div class="event-date">
                            <span class="month">{{ $tanggal->translatedFormat('M') }}</span>
                            <span class="day">{{ $tanggal->format('d') }}</span>
                            <span class="year">{{ $tanggal->format('Y') }}</span>
                        </div>
                        <div class="event-content d-flex flex-column">
                            <h3>{{ $event->title }}</h3>
                            <p>{{ \Illuminate\Support\Str::limit(strip_tags($event->content), 95) }}</p>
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
                            <div class="event-actions mt-auto">
                                <a wire:navigate href="{{ route('informasi.detail', $event->id) }}"
                                    class="btn-learn-more">Selengkapnya <i class="bi bi-arrow-right ms-1"></i></a>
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