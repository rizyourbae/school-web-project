<main class="main">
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
                <div class="article-header">
                    <div class="meta-categories" data-aos="fade-up">
                        <a wire:navigate href="{{ route('berita', ['category' => $news->category]) }}"
                            class="category {{ Str::slug($news->category) }}">{{ $news->category }}</a>
                    </div>

                    <h1 class="title" data-aos="fade-up" data-aos-delay="100">{{ $news->title }}</h1>

                    <div class="article-meta" data-aos="fade-up" data-aos-delay="200">
                        <div class="author">
                            <div class="author-info">
                                <h4>Penulis: {{ $news->author ?? 'Admin' }}</h4>
                            </div>
                        </div>
                        <div class="post-info">
                            <span>
                                <i class="bi bi-calendar4-week"></i>
                                {{ \Carbon\Carbon::parse($news->date)->translatedFormat('d F Y') }}
                            </span>
                            <span>
                                <i class="bi bi-clock"></i>
                                {{ $readingMinutes }} menit baca
                            </span>
                            <span>
                                <i class="bi bi-tag"></i>
                                {{ $news->category }}
                            </span>
                        </div>
                    </div>
                </div>

                <div class="article-featured-image" data-aos="zoom-in">
                    <img src="{{ $news->image ? asset('storage/' . $news->image) : asset('assets/img/blog/blog-post-1.webp') }}"
                        alt="{{ $news->title }}" class="img-fluid">
                </div>

                <div class="article-wrapper">
                    <div class="article-content">
                        <div class="content-section" id="introduction" data-aos="fade-up">
                            @php
                            preg_match_all('#<p\b[^>]*>(.*?)</p>#is', (string) $news->content, $matches);
                                $paragraphs = $matches[1] ?? [];
                                @endphp

                                @if (count($paragraphs))
                                <p class="lead">{!! $paragraphs[0] !!}</p>
                                @foreach (array_slice($paragraphs, 1) as $p)
                                <p style="text-align:justify">{!! $p !!}</p>
                                @endforeach
                                @else
                                <div style="text-align:justify">{!! $news->content !!}</div>
                                @endif

                        </div>
                    </div>
                </div>

                @php
                $shareUrl = route('berita.detail', ['id' => $news->id]);
                $waShareUrl = 'https://api.whatsapp.com/send?text=' . urlencode($news->title . ' - ' . $shareUrl);
                @endphp

                <div class="article-footer d-flex flex-wrap gap-3 justify-content-between align-items-center pt-4 mt-4 border-top" data-aos="fade-up">
                    <a wire:navigate href="{{ route('berita') }}" class="btn btn-outline-success rounded-pill px-4">
                        <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar Berita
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
            </article>

            @if ($relatedNews->isNotEmpty())
            <section class="related-news-section mt-5 pt-4 border-top" data-aos="fade-up">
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
                                    <a wire:navigate href="{{ route('berita.detail', ['id' => $related->id]) }}"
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
</main>