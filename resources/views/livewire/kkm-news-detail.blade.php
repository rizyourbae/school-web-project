<main class="main">
    <x-page-header
        title="Berita KKM-MA"
        :breadcrumbs="[
            ['label' => 'Beranda', 'url' => route('home')],
            ['label' => 'KKM-MA', 'url' => route('kkm.index')],
            ['label' => \Illuminate\Support\Str::limit($news->title, 42)],
        ]" />

    <section class="blog-details section">
        <div class="container" data-aos="fade-up">
            <div class="row justify-content-center">
                <div class="col-lg-9">
                    <article class="article">
                        @if ($news->category)
                        <span class="badge bg-success-subtle text-success rounded-pill px-3 py-2 mb-3">{{ $news->category }}</span>
                        @endif
                        <h1 class="h2 fw-bold mb-3">{{ $news->title }}</h1>
                        <div class="d-flex flex-wrap gap-3 text-muted small mb-4 pb-3 border-bottom">
                            <span><i class="bi bi-person text-success me-1"></i>{{ $news->author ?? 'Humas KKM-MA' }}</span>
                            <span><i class="bi bi-calendar4-week text-success me-1"></i>{{ $news->date?->translatedFormat('d F Y') }}</span>
                        </div>

                        <img src="{{ $imageUrl }}" alt="{{ $news->title }}"
                            class="w-100 rounded-4 shadow-sm object-fit-cover mb-4"
                            style="aspect-ratio: 16 / 9;"
                            onerror="this.onerror=null;this.src='{{ $fallbackImageUrl }}';">

                        <div class="article-prose" style="line-height: 1.8; color: #1f2937;">
                            {!! $news->content !!}
                        </div>

                        <div class="d-flex flex-wrap gap-3 justify-content-between align-items-center pt-4 mt-4 border-top">
                            <a wire:navigate href="{{ route('kkm.index') }}" class="btn btn-outline-success rounded-pill px-4">
                                <i class="bi bi-arrow-left me-1"></i> Kembali ke Portal KKM-MA
                            </a>
                            <x-share-bar :share-links="$shareLinks" :title="$news->title" subject="berita KKM-MA" />
                        </div>
                    </article>
                </div>
            </div>
        </div>
    </section>
</main>
