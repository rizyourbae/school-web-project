<main class="main">
    <div id="reading-progress-bar" aria-hidden="true"
        style="position: fixed; top: 0; left: 0; height: 3px; width: 0%; background: #08915e; z-index: 9999; transition: width 0.1s linear;"></div>

    <x-page-header
        title="Detail Berita"
        :breadcrumbs="[
            ['label' => 'Beranda', 'url' => route('home')],
            ['label' => 'Berita', 'url' => route('berita')],
            ['label' => 'Detail Berita'],
        ]" />

    <!-- Blog Details Section -->
    <section id="blog-details" class="blog-details section">
        <div class="container" data-aos="fade-up">

            <article class="article">
                <div class="article-header text-center">
                    <div class="meta-categories justify-content-center mb-3">
                        <a wire:navigate href="{{ route('berita', ['category' => $news->category]) }}"
                            class="category {{ Str::slug($news->category) }}">{{ $news->category }}</a>
                    </div>

                    <h1 class="title">{{ $news->title }}</h1>

                    <div class="article-meta justify-content-center pt-2 border-top">
                        <div class="author">
                            <div class="author-info">
                                <h4>Penulis: {{ $news->author ?? 'Admin' }}</h4>
                            </div>
                        </div>
                        <div class="post-info">
                            <span>
                                <i class="bi bi-calendar4-week text-success"></i>
                                {{ \Carbon\Carbon::parse($news->date)->translatedFormat('d F Y') }}
                            </span>
                            <span>
                                <i class="bi bi-clock text-success"></i>
                                {{ $readingMinutes }} menit baca
                            </span>
                            <span>
                                <i class="bi bi-tag text-success"></i>
                                {{ $news->category }}
                            </span>
                        </div>
                    </div>
                </div>

                <div class="article-featured-image shadow-sm">
                    <img src="{{ $news->image ? asset('storage/' . $news->image) : asset('assets/img/blog/blog-post-1.webp') }}"
                        alt="{{ $news->title }}" class="img-fluid">
                </div>

                <div class="article-wrapper">
                    <div class="article-content">
                        <div class="content-section" id="introduction">
                            <div class="article-prose">
                                {!! $news->content !!}
                            </div>
                        </div>
                    </div>
                </div>

                <div class="article-footer d-flex flex-wrap gap-3 justify-content-between align-items-center pt-4 mt-4 border-top no-print">
                    <div class="d-flex flex-wrap gap-2">
                        <a wire:navigate href="{{ route('berita') }}" class="btn btn-outline-success rounded-pill px-4">
                            <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar Berita
                        </a>
                        <button type="button" onclick="window.print()" class="btn btn-outline-secondary rounded-pill px-3">
                            <i class="bi bi-printer me-1"></i> Cetak Artikel
                        </button>
                    </div>

                    <x-share-bar :share-links="$shareLinks" :title="$news->title" subject="berita" />
                </div>
            </article>

            @if ($relatedNews->isNotEmpty())
            <section class="related-news-section mt-5 pt-4 border-top">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h3 class="h4 fw-bold mb-0">Berita Lainnya</h3>
                    <a wire:navigate href="{{ route('berita') }}" class="text-success fw-semibold text-decoration-none">
                        Semua Berita <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
                <div class="row g-4">
                    @foreach ($relatedNews as $related)
                    <div class="col-md-4" wire:key="related-news-{{ $related->id }}">
                        <div class="card h-100 border shadow-sm rounded-4 overflow-hidden related-news-card">
                            <div class="related-news-thumb">
                                <img src="{{ $related->image ? asset('storage/' . $related->image) : asset('assets/img/blog/blog-post-1.webp') }}"
                                    alt="{{ $related->title }}" class="w-100 h-100 object-fit-cover" loading="lazy">
                            </div>
                            <div class="card-body d-flex flex-column p-3">
                                <span class="badge bg-success-subtle text-success align-self-start mb-2">
                                    {{ $related->category }}
                                </span>
                                <h4 class="h6 fw-bold mb-2">
                                    <a wire:navigate href="{{ route('berita.detail', $related) }}"
                                        class="text-decoration-none text-dark stretched-link">
                                        {{ $related->title }}
                                    </a>
                                </h4>
                                <div class="mt-auto text-muted small">
                                    <i class="bi bi-calendar3 me-1"></i>
                                    {{ \Carbon\Carbon::parse($related->date)->translatedFormat('d M Y') }}
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </section>
            @endif

        </div>
    </section><!-- /Blog Details Section -->

    <style>
        @media print {
            header, footer, .page-title, .no-print, .related-news-section, #reading-progress-bar {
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
            const article = document.querySelector('#blog-details .article');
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