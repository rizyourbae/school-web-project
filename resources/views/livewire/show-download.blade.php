<main class="main">
    <x-page-header
        title="Pusat Unduhan Dokumen"
        subtitle="Unduh kalender akademik, brosur SPMB, jadwal ujian, tata tertib, dan dokumen resmi madrasah."
        :breadcrumbs="[
            ['label' => 'Beranda', 'url' => route('home')],
            ['label' => 'Pusat Unduhan'],
        ]" />

    <section class="section">
        <div class="container" data-aos="fade-up">
            <div class="row g-3 align-items-center justify-content-between mb-4">
                <div class="col-lg-5">
                    <div class="input-group rounded-pill overflow-hidden border">
                        <span class="input-group-text bg-white border-0 ps-3">
                            <i class="bi bi-search text-success"></i>
                        </span>
                        <input type="search" wire:model.live.debounce.300ms="q"
                            class="form-control border-0 shadow-none"
                            placeholder="Cari nama dokumen..." aria-label="Cari dokumen">
                    </div>
                </div>
                <div class="col-lg-7 d-flex flex-wrap gap-2 justify-content-lg-end">
                    <button type="button" wire:click="selectCategory('')"
                        class="btn btn-sm rounded-pill px-3 {{ $category === '' ? 'btn-success' : 'btn-outline-secondary' }}">
                        Semua
                    </button>
                    @foreach ($categories as $cat)
                    <button type="button" wire:click="selectCategory('{{ $cat }}')"
                        class="btn btn-sm rounded-pill px-3 {{ $category === $cat ? 'btn-success' : 'btn-outline-secondary' }}">
                        {{ $cat }}
                    </button>
                    @endforeach
                </div>
            </div>

            <div class="row g-3" wire:loading.class="opacity-50" wire:target="q, selectCategory">
                @forelse ($downloads as $doc)
                <div class="col-12" wire:key="download-{{ $doc->id }}">
                    <div class="card border shadow-sm rounded-4">
                        <div class="card-body d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 p-4">
                            <div>
                                <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                                    <span class="badge bg-success-subtle text-success">{{ $doc->category }}</span>
                                    <span class="small text-muted"><i class="bi bi-hdd me-1"></i>{{ $doc->formatted_size }}</span>
                                    <span class="small text-muted"><i class="bi bi-download me-1"></i>{{ number_format($doc->download_count) }}x diunduh</span>
                                </div>
                                <h2 class="h5 fw-bold mb-1">{{ $doc->title }}</h2>
                                @if ($doc->description)
                                <p class="text-muted small mb-0">{{ $doc->description }}</p>
                                @endif
                            </div>
                            <a href="{{ route('unduhan.file', $doc) }}"
                                class="btn btn-success rounded-pill px-4 flex-shrink-0">
                                <i class="bi bi-file-earmark-arrow-down me-1"></i> Unduh Berkas
                            </a>
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-12">
                    <x-empty-state icon="bi-folder2-open" title="Belum ada dokumen tersedia"
                        message="Dokumen resmi madrasah yang dipublikasikan akan tampil di halaman ini." />
                </div>
                @endforelse
            </div>

            <div class="mt-4">
                {!! $downloads->links('vendor.pagination.livewire-pagination') !!}
            </div>
        </div>
    </section>
</main>
