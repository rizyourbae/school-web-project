<main class="main">
    <x-page-header
        title="Guru & Staff"
        subtitle="Daftar Guru dan Staff MAN 2 Samarinda."
        :breadcrumbs="[
            ['label' => 'Beranda', 'url' => route('home')],
            ['label' => 'Guru & Staff'],
        ]" />

    <!-- Faculty  Staff Section -->
    <section id="faculty--staff" class="faculty--staff section">

        <div class="container">

            <div class="row mb-5">
                <div class="col-lg-8 mx-auto">
                    <form wire:submit.prevent="$refresh" class="search-container">
                        <div class="input-group">
                            <input type="text" wire:model.live.debounce.300ms="q" class="form-control"
                                placeholder="Kolom Pencarian">
                            @if ($q !== '')
                            <button class="btn btn-outline-secondary" type="button" wire:click="resetSearch"
                                aria-label="Reset pencarian" title="Reset pencarian">
                                <i class="bi bi-x-lg"></i>
                            </button>
                            @endif
                            <button class="btn search-btn" type="submit" aria-label="Cari"><i class="bi bi-search"></i></button>
                        </div>
                        <div class="filters mt-3">
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" id="filterNama" wire:model.live="search_by"
                                    value="nama">
                                <label class="form-check-label" for="filterNama">Nama Guru/Staf</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" id="filterBidang" wire:model.live="search_by"
                                    value="bidang">
                                <label class="form-check-label" for="filterBidang">Mata Pelajaran</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" id="filterJabatan" wire:model.live="search_by"
                                    value="jabatan">
                                <label class="form-check-label" for="filterJabatan">Jabatan</label>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <div class="row">
                <div class="col-lg-3">
                    <div class="departments-nav">
                        <h4 class="departments-title">Bidang</h4>
                        <ul class="nav nav-tabs flex-column">
                            @foreach ($categories as $category)
                            <li class="nav-item">
                                <a href="?activeCategory={{ urlencode($category) }}"
                                    wire:click.prevent="selectCategory('{{ $category }}')"
                                    class="nav-link @if ($activeCategory === $category) active bg-success text-white @endif">
                                    {{ $category }}
                                </a>
                            </li>
                            @endforeach
                        </ul>
                    </div>
                </div>

                <div class="col-lg-9">
                    <div class="department-info d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
                        <h3 class="mb-0">{{ $q ? 'Hasil Pencarian' : 'Bidang ' . $activeCategory }}</h3>
                        @if ($q !== '')
                        <button type="button" wire:click="resetSearch" class="btn btn-sm btn-outline-success rounded-pill px-3">
                            <i class="bi bi-arrow-counterclockwise me-1"></i> Reset Pencarian
                        </button>
                        @endif
                    </div>
                    <div class="row g-4" wire:loading.class="opacity-50">
                        @forelse ($staffs as $staff)
                        <div class="col-md-6 col-lg-4" wire:key="staff-{{ $staff->id }}">
                            <div class="faculty-card h-100">
                                <div class="faculty-image">
                                    <img src="{{ $staff->photo ? asset('storage/' . $staff->photo) : asset('assets/img/education/teacher-1.webp') }}"
                                        class="img-fluid" alt="{{ $staff->name }}" loading="lazy">
                                </div>
                                <div class="faculty-info">
                                    <h4>{{ $staff->name }}</h4>
                                    <p class="faculty-title">{{ $staff->position }}</p>
                                    <div class="faculty-specialties">
                                        @if ($staff->subject)
                                        <span>{{ $staff->subject }}</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                        @empty
                        <div class="col-12">
                            <x-empty-state icon="bi-person-x"
                                :title="$q ? 'Data tidak ditemukan' : 'Belum ada data'"
                                :message="$q ? 'Tidak ada guru atau staf yang cocok dengan pencarian Anda.' : 'Belum ada data untuk kategori ' . $activeCategory . '.'">
                                @if ($q !== '')
                                <button type="button" wire:click="resetSearch" class="btn btn-outline-success rounded-pill px-4">
                                    Reset Pencarian
                                </button>
                                @endif
                            </x-empty-state>
                        </div>
                        @endforelse
                    </div>
                </div>
            </div>


        </div>

    </section>
    <!-- /Faculty  Staff Section -->
</main>