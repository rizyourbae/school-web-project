<main class="main">
    <x-page-header
        title="Berita"
        subtitle="Berita Terbaru MAN 2 Samarinda."
        :breadcrumbs="[
            ['label' => 'Beranda', 'url' => route('home')],
            ['label' => 'Berita'],
        ]" />

    @if (! $hasActiveFilter && $heroNews->isNotEmpty())
    <!-- News Hero Section -->
    <section id="news-hero" class="news-hero section">
        <div class="container">
            <div class="row g-4">

                <!-- Left Side Posts -->
                <div class="col-lg-3">
                    <div class="side-posts">
                        @foreach ($heroNews->skip(1)->take(2) as $side)
                        <article class="post-item side-post">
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
                    <article class="post-item main-post">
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
                        <article class="post-item side-post">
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
    @endif

    <!-- News Posts Section -->
    <section id="news-posts" class="news-posts section">
        <div class="container">
            <!-- Search & Category Filter Bar -->
            <div class="filter-toolbar mb-4 p-3 p-md-4 rounded-4 bg-white border shadow-sm">
                <div class="row g-3 align-items-center">
                    <div class="col-lg-5">
                        <div class="input-group">
                            <span class="input-group-text bg-white border-end-0 text-muted">
                                <i class="bi bi-search"></i>
                            </span>
                            <input type="search" wire:model.live.debounce.300ms="q"
                                class="form-control border-start-0"
                                placeholder="Cari judul berita atau penulis..."
                                aria-label="Cari berita">
                        </div>
                    </div>
                    <div class="col-lg-7">
                        <div class="d-flex flex-wrap gap-2 justify-content-lg-end align-items-center">
                            <button type="button" wire:click="resetFilters"
                                class="filter-pill {{ $category === '' ? 'active' : '' }}">
                                Semua
                            </button>
                            @foreach ($categories as $cat)
                            <button type="button" wire:click="selectCategory('{{ $cat }}')"
                                class="filter-pill {{ $category === $cat ? 'active' : '' }}">
                                {{ $cat }}
                            </button>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            <div class="row gy-4" wire:loading.class="opacity-50" wire:target="q, category, selectCategory, resetFilters">
                @forelse ($newsGrid as $item)
                <div class="col-lg-4 col-md-6" wire:key="news-grid-{{ $item->id }}">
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
                                    <span>{{ $item->author ?? 'Admin' }}</span>
                                </div>
                            </div>
                        </div>
                    </article>
                </div>
                @empty
                <div class="col-12">
                    <x-empty-state icon="bi-newspaper"
                        :title="$hasActiveFilter ? 'Berita tidak ditemukan' : 'Belum ada berita'"
                        :message="$hasActiveFilter ? 'Coba kata kunci lain atau tampilkan semua kategori berita.' : 'Berita dan artikel terbaru madrasah akan tampil di sini.'">
                        @if ($hasActiveFilter)
                        <button type="button" wire:click="resetFilters" class="btn btn-outline-success rounded-pill px-4">
                            Reset Filter
                        </button>
                        @endif
                    </x-empty-state>
                </div>
                @endforelse
            </div>

            <!-- Pagination Section -->
            <div class="mt-4">
                {!! $newsGrid->links('vendor.pagination.livewire-pagination') !!}
            </div>
        </div>
    </section>


</main>