<main class="main">
    <!-- Page Title -->
    <div class="page-title dark-background" style="background-image: url(assets/img/education/lapangan.webp);">
        <div class="container position-relative">
            <h1>Guru &amp; Staff</h1>
            <p>Daftar Guru dan Staff MAN 2 Samarinda.</p>
            <nav class="breadcrumbs">
                <ol>
                    <li><a wire:navigate href="{{ route('home') }}">Beranda</a></li>
                    <li class="current">Guru &amp; Staff</li>
                </ol>
            </nav>
        </div>
    </div><!-- End Page Title -->

    <!-- Faculty  Staff Section -->
    <section id="faculty--staff" class="faculty--staff section">

        <div class="container" data-aos="fade-up" data-aos-delay="100">

            <div class="row mb-5">
                <div class="col-lg-8 mx-auto">
                    <form wire:submit.prevent="$refresh" class="search-container" data-aos="fade-up" data-aos-delay="200">
                        <div class="input-group">
                            <input type="text" wire:model.live.debounce.300ms="q" class="form-control"
                                placeholder="Kolom Pencarian">
                            <button class="btn search-btn" type="submit"><i class="bi bi-search"></i></button>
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
                <div class="col-lg-3" data-aos="fade-up" data-aos-delay="300">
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

                <div class="col-lg-9" data-aos="fade-up" data-aos-delay="400">
                    <div class="department-info mb-4">
                        <h3>{{ $q ? 'Hasil Pencarian' : 'Bidang ' . $activeCategory }}</h3>
                    </div>
                    <div class="row g-4" wire:loading.class="opacity-50">
                        @forelse ($staffs as $staff)
                        <div class="col-md-6 col-lg-4">
                            <div class="faculty-card">
                                <div class="faculty-image">
                                    <img src="{{ $staff->photo ? asset('storage/' . $staff->photo) : 'https://ui-avatars.com/api/?name=' . urlencode($staff->name) }}"
                                        class="img-fluid" alt="{{ $staff->name }}">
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
                            <div class="alert alert-info">
                                @if ($q)
                                Nama yang anda cari tidak ada.
                                @else
                                Belum ada data untuk kategori <b>{{ $activeCategory }}</b>.
                                @endif
                            </div>
                        </div>
                        @endforelse
                    </div>
                </div>
            </div>


        </div>

    </section>
    <!-- /Faculty  Staff Section -->
</main>