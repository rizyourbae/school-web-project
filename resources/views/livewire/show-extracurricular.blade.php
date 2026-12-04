<main class="main">
    <x-page-header
        title="Ekstrakurikuler &amp; Prestasi"
        subtitle="Wadah pengembangan minat, bakat, kepemimpinan, dan capaian prestasi siswa MAN 2 Samarinda."
        :breadcrumbs="[
            ['label' => 'Beranda', 'url' => route('home')],
            ['label' => 'Ekstrakurikuler & Prestasi'],
        ]" />

    <section class="section">
        <div class="container" data-aos="fade-up">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3 mb-4">
                <div>
                    <h2 class="h3 fw-bold mb-1">Direktori Ekstrakurikuler</h2>
                    <p class="text-muted mb-0">Pilih kategori untuk melihat jadwal latihan dan pembina kegiatan.</p>
                </div>
                @if ($categories->isNotEmpty())
                <div class="d-flex flex-wrap gap-2">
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
                @endif
            </div>

            <div class="row g-4" wire:loading.class="opacity-50" wire:target="selectCategory">
                @forelse ($clubs as $club)
                <div class="col-md-6 col-lg-4" wire:key="club-{{ $club->id }}">
                    <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden">
                        @if ($club->image)
                        <img src="{{ asset('storage/' . $club->image) }}" alt="{{ $club->name }}"
                            class="card-img-top object-fit-cover" style="height: 200px;" loading="lazy">
                        @endif
                        <div class="card-body d-flex flex-column p-4">
                            <span class="badge bg-success-subtle text-success align-self-start mb-2">{{ $club->category }}</span>
                            <h3 class="h5 fw-bold mb-2">{{ $club->name }}</h3>
                            @if ($club->description)
                            <p class="text-muted small mb-3">{{ $club->description }}</p>
                            @endif
                            <div class="mt-auto pt-3 border-top small text-muted d-flex flex-column gap-1">
                                @if ($club->coach)
                                <span><i class="bi bi-person-check text-success me-2"></i>Pembina: {{ $club->coach }}</span>
                                @endif
                                @if ($club->schedule)
                                <span><i class="bi bi-clock text-success me-2"></i>{{ $club->schedule }}</span>
                                @endif
                                @if ($club->location)
                                <span><i class="bi bi-geo-alt text-success me-2"></i>{{ $club->location }}</span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-12">
                    <x-empty-state icon="bi-stars" title="Belum ada data ekstrakurikuler"
                        message="Informasi ekstrakurikuler madrasah akan segera ditampilkan di halaman ini." />
                </div>
                @endforelse
            </div>
        </div>
    </section>

    <section class="section light-background">
        <div class="container" data-aos="fade-up">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3 mb-4">
                <div>
                    <h2 class="h3 fw-bold mb-1">Capaian Prestasi Siswa</h2>
                    <p class="text-muted mb-0">Jejak prestasi akademik dan non-akademik siswa MAN 2 Samarinda.</p>
                </div>
                @if ($levels->isNotEmpty())
                <div class="d-flex flex-wrap gap-2">
                    <button type="button" wire:click="selectLevel('')"
                        class="btn btn-sm rounded-pill px-3 {{ $level === '' ? 'btn-success' : 'btn-outline-secondary' }}">
                        Semua Tingkat
                    </button>
                    @foreach ($levels as $lvl)
                    <button type="button" wire:click="selectLevel('{{ $lvl }}')"
                        class="btn btn-sm rounded-pill px-3 {{ $level === $lvl ? 'btn-success' : 'btn-outline-secondary' }}">
                        {{ $lvl }}
                    </button>
                    @endforeach
                </div>
                @endif
            </div>

            <div class="row g-4" wire:loading.class="opacity-50" wire:target="selectLevel">
                @forelse ($achievements as $achievement)
                <div class="col-md-6 col-lg-4" wire:key="achievement-{{ $achievement->id }}">
                    <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden">
                        @if ($achievement->image)
                        <img src="{{ asset('storage/' . $achievement->image) }}" alt="{{ $achievement->title }}"
                            class="card-img-top object-fit-cover" style="height: 190px;" loading="lazy">
                        @endif
                        <div class="card-body d-flex flex-column p-4">
                            <div class="d-flex justify-content-between align-items-center mb-2 gap-2">
                                <span class="badge bg-warning-subtle text-warning-emphasis">{{ $achievement->level }}</span>
                                <span class="small fw-semibold text-muted">{{ $achievement->year }}</span>
                            </div>
                            <h3 class="h6 fw-bold mb-2">{{ $achievement->title }}</h3>
                            @if ($achievement->rank)
                            <p class="small fw-semibold text-success mb-1"><i class="bi bi-trophy me-1"></i>{{ $achievement->rank }}</p>
                            @endif
                            <p class="small text-muted mb-0 mt-auto">
                                {{ $achievement->student_name ?? 'Tim MAN 2 Samarinda' }}
                                @if ($achievement->organizer)
                                    • {{ $achievement->organizer }}
                                @endif
                            </p>
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-12">
                    <x-empty-state icon="bi-trophy" title="Belum ada data prestasi"
                        message="Catatan prestasi siswa madrasah akan tampil di sini." />
                </div>
                @endforelse
            </div>
        </div>
    </section>
</main>
