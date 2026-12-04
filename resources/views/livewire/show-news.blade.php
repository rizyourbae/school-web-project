<main class="main">
    <x-page-header
        title="Berita"
        subtitle="Berita Terbaru MAN 2 Samarinda."
        :breadcrumbs="[
            ['label' => 'Beranda', 'url' => route('home')],
            ['label' => 'Berita'],
        ]" />

    <!-- News Hero Section -->
    <section id="news-hero" class="news-hero section">
        <div class="container" data-aos="fade-up">
            <div class="row g-4">

                <!-- Left Side Posts -->
                <div class="col-lg-3">
                    <div class="side-posts">
                        @foreach ($heroNews->skip(1)->take(2) as $side)
                        <article class="post-item side-post" data-aos="fade-right"
                            data-aos-delay="{{ 100 * ($loop->index + 1) }}">
                            <div class="post-img">
                                <img src="{{ $side->image ? asset('storage/' . $side->image) : asset('assets/img/blog/blog-post-1.webp') }}"
                                    alt="{{ $side->title }}" class="img-fluid" loading="lazy">
                                <span class="category {{ Str::slug($side->category) }}">{{ $side->category }}</span>
                            </div>
                            <div class="post-content">
                                <h3 class="post-title">
                                    <a wire:navigate href="{{ route('berita.detail', ['id' => $side->id]) }}">{{ $side->title }}</a>
                                </h3>
                                <div class="post-meta">
                                    <span>{{ \Carbon\Carbon::parse($side->date)->translatedFormat('d F Y') }}</span>
                                    <span class="dot">•</span>
                                    <span>{{ $side->author ?? '-' }}</span>
                                </div>
                            </div>
                        </article>
                        @endforeach
                    </div>
                </div>

                <!-- Main Post -->
                <div class="col-lg-6">
                    @if ($heroNews->first())
                    <article class="post-item main-post" data-aos="fade-up">
                        <div class="post-img">
                            <img src="{{ $heroNews->first()->image ? asset('storage/' . $heroNews->first()->image) : asset('assets/img/blog/blog-post-1.webp') }}"
                                alt="{{ $heroNews->first()->title }}" class="img-fluid">
                            <span
                                class="category {{ Str::slug($heroNews->first()->category) }}">{{ $heroNews->first()->category }}</span>
                        </div>
                        <div class="post-content">
                            <h2 class="post-title">
                                <a wire:navigate
                                    href="{{ route('berita.detail', ['id' => $heroNews->first()->id]) }}">{{ $heroNews->first()->title }}</a>
                            </h2>
                            <p class="post-excerpt">
                                {{ Str::limit(strip_tags($heroNews->first()->content), 150, '...') }}
                            </p>
                            <div class="post-meta">
                                <span>{{ \Carbon\Carbon::parse($heroNews->first()->date)->translatedFormat('d F Y') }}</span>
                                <span class="dot">•</span>
                                <span>{{ $heroNews->first()->author ?? '-' }}</span>
                            </div>
                        </div>
                    </article>
                    @endif
                </div>

                <!-- Right Side Posts -->
                <div class="col-lg-3">
                    <div class="side-posts">
                        @foreach ($heroNews->skip(3)->take(2) as $side)
                        <article class="post-item side-post" data-aos="fade-left"
                            data-aos-delay="{{ 100 * ($loop->index + 1) }}">
                            <div class="post-img">
                                <img src="{{ $side->image ? asset('storage/' . $side->image) : asset('assets/img/blog/blog-post-1.webp') }}"
                                    alt="{{ $side->title }}" class="img-fluid" loading="lazy">
                                <span
                                    class="category {{ Str::slug($side->category) }}">{{ $side->category }}</span>
                            </div>
                            <div class="post-content">
                                <h3 class="post-title">
                                    <a wire:navigate href="{{ route('berita.detail', ['id' => $side->id]) }}">{{ $side->title }}</a>
                                </h3>
                                <div class="post-meta">
                                    <span>{{ \Carbon\Carbon::parse($side->date)->translatedFormat('d F Y') }}</span>
                                    <span class="dot">•</span>
                                    <span>{{ $side->author ?? '-' }}</span>
                                </div>
                            </div>
                        </article>
                        @endforeach
                    </div>
                </div>

            </div>
        </div>
    </section>
    <!-- /News Hero Section -->

    <!-- News Posts Section -->
    <section id="news-posts" class="news-posts section">
        <div class="container" data-aos="fade-up" data-aos-delay="100">
            <div class="row gy-4">
                @forelse ($newsGrid as $item)
                <div class="col-lg-4">
                    <article>
                        <div class="post-img position-relative">
                            <img src="{{ $item->image ? asset('storage/' . $item->image) : asset('assets/img/blog/blog-post-1.webp') }}"
                                alt="{{ $item->title }}" class="img-fluid" loading="lazy">
                            <div class="post-content">
                                <p class="post-category">{{ $item->category }}</p>
                                <h2 class="title">
                                    <a wire:navigate
                                        href="{{ route('berita.detail', ['id' => $item->id]) }}">{{ $item->title }}</a>
                                </h2>
                                <div class="post-meta">
                                    <time
                                        datetime="{{ $item->date }}">{{ \Carbon\Carbon::parse($item->date)->translatedFormat('d M Y') }}</time>
                                    <span class="px-2">•</span>
                                    <span>{{ $item->author }}</span>
                                </div>
                            </div>
                        </div>
                    </article>
                </div>
                @empty
                <div class="col-12">
                    <x-empty-state icon="bi-newspaper" title="Belum ada berita"
                        message="Berita dan artikel terbaru madrasah akan tampil di sini." />
                </div>
                @endforelse
            </div>

            <!-- Pagination 2 Section -->
            {!! $newsGrid->links('vendor.pagination.news-pagination') !!}
        </div>
    </section>


</main>