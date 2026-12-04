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
                        <a wire:navigate href="{{ route('berita') }}" class="category {{ Str::slug($news->category) }}">{{ $news->category }}</a>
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
                                <i class="bi bi-chat-square-text"></i>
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

                <div class="article-footer" data-aos="fade-up">
                    <a wire:navigate href="{{ route('berita') }}" class="btn btn-outline-success">
                        <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar Berita
                    </a>
                </div>
            </article>

        </div>
    </section><!-- /Blog Details Section -->
</main>