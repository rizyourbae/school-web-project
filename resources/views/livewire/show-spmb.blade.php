<main class="main">
    <x-page-header
        title="Informasi SPMB / PPDB"
        subtitle="Panduan lengkap Seleksi Penerimaan Murid Baru (SPMB) MAN 2 Samarinda jalur Reguler &amp; MAN PK."
        :breadcrumbs="[
            ['label' => 'Beranda', 'url' => route('home')],
            ['label' => 'Informasi SPMB'],
        ]" />

    <section class="section">
        <div class="container" data-aos="fade-up">
            <div class="card border-0 shadow-sm rounded-4 bg-success text-white mb-5 overflow-hidden">
                <div class="card-body p-4 p-lg-5 d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-4">
                    <div>
                        <span class="badge bg-white text-success rounded-pill px-3 py-2 mb-3">Portal Pendaftaran Resmi</span>
                        <h2 class="h3 fw-bold text-white mb-2">Siap Bergabung Bersama MAN 2 Samarinda?</h2>
                        <p class="mb-0 text-white-50">Lakukan pendaftaran akun, unggah berkas, dan pantau hasil seleksi langsung melalui portal resmi PPDB.</p>
                    </div>
                    <div class="d-flex flex-wrap gap-2 flex-shrink-0">
                        <a href="https://ppdb.man2samarinda.sch.id/" target="_blank" rel="noopener noreferrer"
                            class="btn btn-light text-success fw-semibold rounded-pill px-4 py-2">
                            <i class="bi bi-box-arrow-up-right me-1"></i> Daftar di Portal SPMB
                        </a>
                        <a href="https://wa.me/{{ $waPhone }}" target="_blank" rel="noopener noreferrer"
                            class="btn btn-outline-light rounded-pill px-4 py-2">
                            <i class="bi bi-whatsapp me-1"></i> Tanya Panitia
                        </a>
                    </div>
                </div>
            </div>

            <div class="row g-4 mb-5">
                <div class="col-lg-6">
                    <div class="card h-100 border shadow-sm rounded-4 p-4">
                        <span class="badge bg-success-subtle text-success align-self-start mb-2">Jalur Unggulan Nasional</span>
                        <h3 class="h4 fw-bold mb-2">MAN Program Keagamaan (MAN PK)</h3>
                        <p class="text-muted small">Program berasrama dengan pendalaman ilmu keislaman, Bahasa Arab &amp; Inggris aktif, serta pembinaan karakter intensif.</p>
                        <ul class="list-unstyled small mb-0 d-flex flex-column gap-2">
                            <li><i class="bi bi-check-circle-fill text-success me-2"></i>Seleksi Nasional (SNMB) &amp; tes wawancara keagamaan</li>
                            <li><i class="bi bi-check-circle-fill text-success me-2"></i>Wajib tinggal di asrama madrasah</li>
                            <li><i class="bi bi-check-circle-fill text-success me-2"></i>Pembinaan tahfidz, kitab kuning, dan olimpiade</li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="card h-100 border shadow-sm rounded-4 p-4">
                        <span class="badge bg-warning-subtle text-warning-emphasis align-self-start mb-2">Jalur Akademik &amp; Prestasi</span>
                        <h3 class="h4 fw-bold mb-2">Program Reguler</h3>
                        <p class="text-muted small">Kurikulum Merdeka terintegrasi nilai Islami dengan peminatan Sains, Sosial, dan Keagamaan serta puluhan ekstrakurikuler.</p>
                        <ul class="list-unstyled small mb-0 d-flex flex-column gap-2">
                            <li><i class="bi bi-check-circle-fill text-success me-2"></i>Jalur Prestasi (akademik/non-akademik/tahfidz) &amp; Reguler</li>
                            <li><i class="bi bi-check-circle-fill text-success me-2"></i>Tes potensi akademik &amp; baca tulis Al-Qur'an</li>
                            <li><i class="bi bi-check-circle-fill text-success me-2"></i>Pembinaan intensif SNBP, SNBT, dan PTKIN</li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="mb-5">
                <h2 class="h4 fw-bold mb-4 text-center">Alur Pendaftaran SPMB</h2>
                <div class="row g-3">
                    @foreach ([
                        ['step' => '01', 'title' => 'Buat Akun Portal', 'desc' => 'Registrasi akun calon peserta didik di ppdb.man2samarinda.sch.id.'],
                        ['step' => '02', 'title' => 'Lengkapi Berkas', 'desc' => 'Unggah rapor semester 1-5, KK, akta lahir, dan sertifikat prestasi.'],
                        ['step' => '03', 'title' => 'Verifikasi & Tes', 'desc' => 'Ikuti verifikasi berkas serta tes CBT, BTQ, dan wawancara sesuai jadwal.'],
                        ['step' => '04', 'title' => 'Daftar Ulang', 'desc' => 'Cek pengumuman kelulusan dan lakukan daftar ulang resmi di madrasah.'],
                    ] as $item)
                    <div class="col-sm-6 col-lg-3">
                        <div class="card h-100 border-0 shadow-sm rounded-4 p-4">
                            <span class="h3 fw-bold text-success mb-2">{{ $item['step'] }}</span>
                            <h3 class="h6 fw-bold mb-1">{{ $item['title'] }}</h3>
                            <p class="small text-muted mb-0">{{ $item['desc'] }}</p>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            <div class="row g-4">
                <div class="col-lg-7">
                    <h2 class="h4 fw-bold mb-3">Pertanyaan Umum (FAQ)</h2>
                    <div class="accordion" id="spmbFaq">
                        <div class="accordion-item">
                            <h3 class="accordion-header">
                                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                                    Apa perbedaan utama jalur MAN PK dan Reguler?
                                </button>
                            </h3>
                            <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#spmbFaq">
                                <div class="accordion-body small text-muted">
                                    Siswa MAN PK wajib tinggal di asrama dengan kurikulum khusus pendalaman ilmu agama dan bahasa, sedangkan jalur Reguler mengikuti pembelajaran harian dengan pilihan peminatan umum dan keagamaan.
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h3 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                                    Berkas apa saja yang perlu disiapkan sebelum mendaftar?
                                </button>
                            </h3>
                            <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#spmbFaq">
                                <div class="accordion-body small text-muted">
                                    Siapkan scan/foto Kartu Keluarga, Akta Kelahiran, NISN, rapor MTs/SMP semester 1–5, pas foto terbaru, serta sertifikat prestasi atau tahfidz (jika mendaftar jalur prestasi).
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h3 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
                                    Di mana jadwal resmi tiap gelombang diumumkan?
                                </button>
                            </h3>
                            <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#spmbFaq">
                                <div class="accordion-body small text-muted">
                                    Jadwal resmi tiap gelombang diumumkan melalui halaman Berita &amp; Kegiatan pada website ini serta portal <a href="https://ppdb.man2samarinda.sch.id/" target="_blank" rel="noopener noreferrer">ppdb.man2samarinda.sch.id</a>.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-5">
                    <h2 class="h4 fw-bold mb-3">Dokumen &amp; Brosur SPMB</h2>
                    <div class="card border shadow-sm rounded-4 p-4">
                        @forelse ($brochures as $brochure)
                        <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                            <div>
                                <p class="fw-semibold small mb-0">{{ $brochure->title }}</p>
                                <span class="text-muted" style="font-size: 0.75rem;">{{ $brochure->formatted_size }}</span>
                            </div>
                            <a href="{{ route('unduhan.file', $brochure) }}" class="btn btn-sm btn-outline-success rounded-pill">
                                <i class="bi bi-download me-1"></i> Unduh
                            </a>
                        </div>
                        @empty
                        <p class="small text-muted mb-3">Brosur dan panduan PDF terbaru akan tersedia di Pusat Unduhan saat periode pendaftaran dibuka.</p>
                        @endforelse
                        <a wire:navigate href="{{ route('unduhan') }}" class="btn btn-outline-success btn-sm rounded-pill mt-3">
                            Lihat Semua Dokumen <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>
