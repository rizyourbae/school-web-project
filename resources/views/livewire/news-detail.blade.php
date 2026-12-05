<main class="main">
    <div id="reading-progress-bar" aria-hidden="true"
        style="position: fixed; top: 0; left: 0; height: 3px; width: 0%; background: #08915e; z-index: 9999; transition: width 0.1s linear;"></div>

    <script type="application/ld+json">{!! $schemaJsonLd !!}</script>

    <x-page-header
        title="Berita Madrasah"
        :breadcrumbs="[
            ['label' => 'Beranda', 'url' => route('home')],
            ['label' => 'Berita', 'url' => route('berita')],
            ['label' => \Illuminate\Support\Str::limit($news->title, 48)],
        ]" />

    <section id="blog-details" class="blog-details section">
        <div class="container" data-aos="fade-up">
            <div class="row g-4 g-lg-5 align-items-start">
                <div class="col-lg-8 min-w-0">
                    <article class="article news-detail-article">
                        <header class="article-header mb-4">
                            @if ($news->category)
                            <div class="mb-3">
                                <a wire:navigate href="{{ route('berita', ['category' => $news->category]) }}"
                                    class="badge bg-success-subtle text-success text-decoration-none px-3 py-2 rounded-pill fw-semibold">
                                    {{ $news->category }}
                                </a>
                            </div>
                            @endif

                            <h1 class="title news-detail-title mb-3">{{ $news->title }}</h1>

                            <div class="d-flex flex-wrap align-items-center gap-3 pt-3 border-top text-muted small">
                                <span class="d-inline-flex align-items-center gap-1">
                                    <i class="bi bi-person-circle text-success"></i>
                                    <strong class="text-dark fw-semibold">{{ $news->author ?? 'Humas MAN 2 Samarinda' }}</strong>
                                </span>
                                <span class="d-inline-flex align-items-center gap-1">
                                    <i class="bi bi-calendar4-week text-success"></i>
                                    <time datetime="{{ $news->date?->toDateString() }}">
                                        {{ $news->date?->translatedFormat('d F Y') }}
                                    </time>
                                </span>
                                <span class="d-inline-flex align-items-center gap-1">
                                    <i class="bi bi-clock text-success"></i>
                                    {{ $readingMinutes }} menit baca
                                </span>
                            </div>
                        </header>

                        <figure class="news-detail-figure mb-4">
                            <img src="{{ $imageUrl }}"
                                alt="{{ $news->title }}"
                                class="w-100 rounded-4 shadow-sm object-fit-cover"
                                style="aspect-ratio: 16 / 9;"
                                onerror="this.onerror=null;this.src='{{ $fallbackImageUrl }}';">
                            <figcaption class="small text-muted mt-2">
                                {{ $news->title }}
                            </figcaption>
                        </figure>

                        <div class="article-prose news-detail-prose">
                            {!! $news->content !!}
                        </div>

                        <div class="article-footer d-flex flex-wrap gap-3 justify-content-between align-items-center pt-4 mt-4 border-top no-print">
                            <div class="d-flex flex-wrap gap-2">
                                <a wire:navigate href="{{ route('berita') }}"
                                    class="btn btn-outline-success rounded-pill px-4 d-inline-flex align-items-center"
                                    style="min-height: 44px;">
                                    <i class="bi bi-arrow-left me-2"></i> Kembali ke Berita
                                </a>
                                <button type="button" onclick="window.print()"
                                    class="btn btn-outline-secondary rounded-pill px-3 d-inline-flex align-items-center"
                                    style="min-height: 44px;">
                                    <i class="bi bi-printer me-2"></i> Cetak
                                </button>
                            </div>

                            <x-share-bar :share-links="$shareLinks" :title="$news->title" subject="berita" />
                        </div>
                    </article>
                </div>

                <aside class="col-lg-4 no-print" aria-label="Sidebar Berita">
                    <div class="news-detail-sidebar d-flex flex-column gap-4">
                        <div class="card border shadow-sm rounded-4 p-4">
                            <h2 class="h6 fw-bold mb-3">Cari Berita</h2>
                            <form action="{{ route('berita') }}" method="GET" class="input-group">
                                <input type="search" name="q" class="form-control" placeholder="Kata kunci berita..."
                                    aria-label="Cari berita" style="min-height: 44px;">
                                <button type="submit" class="btn btn-success px-3" aria-label="Cari" style="min-height: 44px;">
                                    <i class="bi bi-search"></i>
                                </button>
                            </form>
                        </div>

                        @if ($relatedNews->isNotEmpty())
                        <div class="card border shadow-sm rounded-4 p-4">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h2 class="h6 fw-bold mb-0">Berita Lainnya</h2>
                                <a wire:navigate href="{{ route('berita') }}" class="small text-success fw-semibold text-decoration-none">
                                    Semua <i class="bi bi-arrow-right"></i>
                                </a>
                            </div>

                            <div class="d-flex flex-column gap-3">
                                @foreach ($relatedNews as $related)
                                <a wire:navigate href="{{ route('berita.detail', $related) }}"
                                    wire:key="related-news-{{ $related->id }}"
                                    class="d-flex gap-3 align-items-start text-decoration-none text-dark news-sidebar-item">
                                    <img src="{{ $this->resolveImageUrl($related->image) }}"
                                        alt="{{ $related->title }}"
                                        class="rounded-3 object-fit-cover flex-shrink-0"
                                        style="width: 88px; height: 64px;"
                                        loading="lazy"
                                        onerror="this.onerror=null;this.src='{{ $fallbackImageUrl }}';">
                                    <div class="min-w-0">
                                        @if ($related->category)
                                        <span class="d-block text-success fw-semibold" style="font-size: 0.72rem;">
                                            {{ $related->category }}
                                        </span>
                                        @endif
                                        <h3 class="h6 fw-semibold mb-1 text-dark" style="font-size: 0.9rem; line-height: 1.35;">
                                            {{ \Illuminate\Support\Str::limit($related->title, 65) }}
                                        </h3>
                                        <span class="text-muted" style="font-size: 0.75rem;">
                                            {{ $related->date?->translatedFormat('d M Y') }}
                                        </span>
                                    </div>
                                </a>
                                @endforeach
                            </div>
                        </div>
                        @endif

                        @if (! empty($categories))
                        <div class="card border shadow-sm rounded-4 p-4">
                            <h2 class="h6 fw-bold mb-3">Kategori Berita</h2>
                            <div class="d-flex flex-wrap gap-2">
                                @foreach ($categories as $cat)
                                <a wire:navigate href="{{ route('berita', ['category' => $cat]) }}"
                                    class="btn btn-sm btn-outline-secondary rounded-pill px-3 d-inline-flex align-items-center"
                                    style="min-height: 38px;">
                                    {{ $cat }}
                                </a>
                                @endforeach
                            </div>
                        </div>
                        @endif
                    </div>
                </aside>
            </div>
        </div>
    </section>

    <style>
        .news-detail-title {
            font-size: clamp(1.5rem, 1.15rem + 1.5vw, 2.25rem);
            line-height: 1.25;
            color: #111827;
            font-weight: 700;
        }
        .news-detail-prose {
            font-size: clamp(1rem, 0.96rem + 0.25vw, 1.075rem);
            line-height: 1.8;
            color: #1f2937;
            overflow-wrap: anywhere;
        }
        .news-detail-prose p {
            margin-bottom: 1.25rem;
        }
        .news-detail-prose img,
        .news-detail-prose table,
        .news-detail-prose iframe {
            max-width: 100%;
            height: auto;
        }
        .news-detail-prose table {
            display: block;
            overflow-x: auto;
        }
        .news-sidebar-item:hover h3 {
            color: #08915e !important;
        }
        @media (min-width: 992px) {
            .news-detail-sidebar {
                position: sticky;
                top: 96px;
            }
        }
        @media print {
            header, footer, .page-title, .no-print, #reading-progress-bar {
                display: none !important;
            }
            .main, .blog-details {
                padding-top: 0 !important;
            }
        }
    </style>

    <script>
        (function () {
            const bar = document.getElementById('reading-progress-bar');
            const article = document.querySelector('#blog-details .news-detail-article');
            if (!bar || !article) return;

            const updateProgress = () => {
                const rect = article.getBoundingClientRect();
                const total = Math.max(1, article.offsetHeight - window.innerHeight * 0.5);
                const scrolled = Math.min(total, Math.max(0, -rect.top));
                bar.style.width = ((scrolled / total) * 100).toFixed(1) + '%';
            };

            window.addEventListener('scroll', updateProgress, { passive: true });
            updateProgress();
        })();
    </script>
</main>
