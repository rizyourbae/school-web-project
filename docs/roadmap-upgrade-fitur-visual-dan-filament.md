# Rencana Induk Upgrade Fitur, Perbaikan Visual, Optimalisasi Sistem & Peremajaan Admin Filament

Dokumen ini menjadi peta jalan (*roadmap*) pengembangan lanjutan untuk portal resmi **MAN 2 Samarinda** (`school-web-project`), mencakup empat pilar utama:
1. **Peremajaan Halaman Admin berbasis Filament (`CMS WEB MAN 2`)**
2. **Upgrade Fitur Website Publik & Layanan Sekolah**
3. **Perbaikan Visual & Pengalaman Pengguna (UI/UX)**
4. **Optimalisasi Fitur, Performa, Keamanan, & Kualitas Kode**

---

## 0. Ringkasan Kondisi Saat Ini (Baseline)

Berdasarkan audit kode dan progres terakhir di cabang `refactor/architecture-and-ui`, fondasi aplikasi sudah jauh lebih sehat, namun masih menyimpan beberapa pekerjaan penting:

- **Yang Sudah Beres**:
  - Caching publik via trait [`ClearsPublicCache`](file:///home/rizyourbae/Documents/Web%20Development/Laravel/school-web-project/app/Models/Concerns/ClearsPublicCache.php) dan komponen Livewire terstruktur (`ShowHome`, `ShowNews`, `ShowEvent`, `ShowStaff`, `ShowFacility`, `ShowGalery`, `ShowAbout`, `ShowContact`, `NewsDetail`, `EventDetail`).
  - Konversi gambar otomatis ke WebP saat upload melalui [`ImageUploadOptimizer`](file:///home/rizyourbae/Documents/Web%20Development/Laravel/school-web-project/app/Support/ImageUploadOptimizer.php).
  - Perbaikan bug navigasi `wire:navigate` + `AOS` + filter Livewire di [main.js](file:///home/rizyourbae/Documents/Web%20Development/Laravel/school-web-project/public/assets/js/main.js).
  - Redesign UI/UX Batch 1 & 2, penyeragaman pagination ([livewire-pagination.blade.php](file:///home/rizyourbae/Documents/Web%20Development/Laravel/school-web-project/resources/views/vendor/pagination/livewire-pagination.blade.php)), serta URL berbasis `slug` + redirect `301` dari ID lama + Open Graph / Twitter Card + Share bar pada Berita & Kegiatan.
  - Test suite PHPUnit saat ini **23 passed (87 assertions)**.

- **Temuan Kunci yang Masih Perlu Dibenahi**:
  1. **Panel Admin Filament masih sangat standar**: warna primer `Color::Amber` belum selaras dengan identitas hijau madrasah (`#08915e`), dashboard belum memiliki widget statistik/operasional (`app/Filament/Widgets/` masih kosong), plugin `diogogpinto/filament-auth-ui-enhancer` sudah terpasang di [composer.json](file:///home/rizyourbae/Documents/Web%20Development/Laravel/school-web-project/composer.json) namun belum diaktifkan, serta belum ada manajemen user/peran & status draft berita.
  2. **Aset media statis masih membebani repo (~67 MB di `public/assets/`)**: masih terdapat `man-2-smd.mp4` (`28 MB`), `video-2.mp4` (`22 MB` tak terpakai), `blog-hero-1.webp` (`1.1 MB`), dan script template lama `vendor/php-email-form/validate.js`.
  3. **Konfigurasi lokal & media lifecycle**: `APP_TIMEZONE` masih `UTC` dan `APP_LOCALE` masih `en` di [config/app.php](file:///home/rizyourbae/Documents/Web%20Development/Laravel/school-web-project/config/app.php) (padahal Samarinda berada di zona WITA `Asia/Makassar`), dan file gambar lama di `storage/app/public` belum terhapus otomatis ketika record diperbarui atau dihapus.
  4. **Fitur ekosistem sekolah & SEO teknis**: belum ada `sitemap.xml` dinamis, pencarian global publik, manajemen Ekstrakurikuler/Dokumen Unduhan/SPMB, serta belum ada halaman error kustom (`404`/`500`).

---

## 1. Pilar 1 — Peremajaan Halaman Admin Berbasis Filament

Target utama: mengubah panel admin (`/admin`) dari sekadar *CRUD tabel polos* menjadi **Workspace Redaksi & Operator Madrasah** yang modern, aman, nyaman dipakai setiap hari, dan selaras dengan identitas visual MAN 2 Samarinda.

### 1.1 Identitas Visual, Tema, & Pengalaman Login ([`AdminPanelProvider`](file:///home/rizyourbae/Documents/Web%20Development/Laravel/school-web-project/app/Providers/Filament/AdminPanelProvider.php))
- **Penyelarasan Palet Warna Madrasah**:
  - Ganti `'primary' => Color::Amber` dengan warna utama **Emerald Madrasah** (`Color::Emerald` atau palet custom berbasis `#08915e`) dan jadikan `Amber` sebagai warna sekunder/aksen (`info`/`warning`) agar admin dan publik terasa dalam satu sistem desain.
  - Atur font yang konsisten (`Plus Jakarta Sans` / `Poppins`) via `->font('Plus Jakarta Sans')` serta aktifkan mode terang sebagai default yang bersih dengan toggle `darkMode` yang rapi.
- **Aktifkan Custom Filament Theme & Auth UI Enhancer**:
  - Daftarkan `resources/css/filament/admin/app.css` ke [vite.config.js](file:///home/rizyourbae/Documents/Web%20Development/Laravel/school-web-project/vite.config.js) dan pasang `->viteTheme('resources/css/filament/admin/app.css')` pada panel.
  - Aktifkan plugin `diogogpinto/filament-auth-ui-enhancer` yang sudah terinstal di [composer.json](file:///home/rizyourbae/Documents/Web%20Development/Laravel/school-web-project/composer.json) untuk meremajakan halaman `/admin/login` (tampilan split screen dengan foto kampus MAN 2 Samarinda & sambutan singkat).
- **Navigasi & Utilitas Cepat di Topbar**:
  - Aktifkan `->profile()` agar admin bisa mengubah nama, email, dan password secara mandiri tanpa intervensi developer.
  - Aktifkan **Global Search** lintas resource (`->globalSearchKeyBindings(['command+k', 'ctrl+k'])`) di [`NewsResource`](file:///home/rizyourbae/Documents/Web%20Development/Laravel/school-web-project/app/Filament/Resources/NewsResource.php), [`EventResource`](file:///home/rizyourbae/Documents/Web%20Development/Laravel/school-web-project/app/Filament/Resources/EventResource.php), [`TeacherResource`](file:///home/rizyourbae/Documents/Web%20Development/Laravel/school-web-project/app/Filament/Resources/TeacherResource.php), [`FacilityResource`](file:///home/rizyourbae/Documents/Web%20Development/Laravel/school-web-project/app/Filament/Resources/FacilityResource.php), dan [`GalleryResource`](file:///home/rizyourbae/Documents/Web%20Development/Laravel/school-web-project/app/Filament/Resources/GalleryResource.php).
  - Tambahkan tautan cepat **"Lihat Website Publik"** (`url('/')` di tab baru) dan tombol **"Bersihkan Cache Publik"** di user menu atau halaman Pengaturan.

### 1.2 Dashboard Operasional (`app/Filament/Widgets/`)
Saat ini dashboard hanya menampilkan `Widgets\AccountWidget`. Rencana pembaruan:
1. **`MadrasahStatsOverview` (`StatsOverviewWidget`)**: 4 kartu ringkas dengan sparkline/ikon — *Total Berita Terbit*, *Agenda Bulan Ini / Mendatang*, *Total Guru & Staff*, serta *Foto Galeri & Fasilitas*.
2. **`QuickActionsWidget` (Custom Widget)**: Kartu pintas 1-klik untuk tugas harian operator (*Tulis Berita Baru*, *Buat Agenda Kegiatan*, *Upload Galeri*, *Kelola Kontak & Beranda*).
3. **`UpcomingEventsWidget` (`TableWidget`)**: Daftar 5 agenda kegiatan mendatang lengkap dengan tanggal, waktu, lokasi, dan tombol edit cepat.
4. **`RecentNewsWidget` (`TableWidget`)**: 5 berita terakhir beserta status tayang, kategori, dan indikator apakah gambar sampul/excerpt sudah terisi.

### 1.3 Upgrade UX Resource & Alur Kerja Redaksi
- **Status Publikasi & Penjadwalan (`NewsResource` & `EventResource`)**:
  - Tambah kolom `is_published` / `status` (`draft`, `published`) dan `published_at` agar penulis berita bisa menyimpan konsep (*draft*) dan meninjau sebelum tayang di website publik.
  - Tambah **Table Tabs** di `ListNews` (*Semua*, *Terbit*, *Draft*) dan di `ListEvents` (*Semua*, *Mendatang*, *Sudah Lewat*).
  - Perkuat [`NewsResource`](file:///home/rizyourbae/Documents/Web%20Development/Laravel/school-web-project/app/Filament/Resources/NewsResource.php) & [`EventResource`](file:///home/rizyourbae/Documents/Web%20Development/Laravel/school-web-project/app/Filament/Resources/EventResource.php) dengan *split layout* 2 kolom modern (2/3 untuk Judul, Slug, Konten RichEditor; 1/3 untuk Sidebar Metadata: Status, Tanggal, Kategori, Gambar Sampul, Ringkasan SEO).
  - Aktifkan lampiran gambar di `RichEditor` (`fileAttachmentsDisk('public')`, `fileAttachmentsDirectory('uploads/berita/inline')`) dan tampilkan pratinjau tampilan link share (Google/WhatsApp snippet preview sederhana).
- **Konsistensi Relasi & Pengelolaan Singleton**:
  - Hubungkan [`TimelineResource`](file:///home/rizyourbae/Documents/Web%20Development/Laravel/school-web-project/app/Filament/Resources/TimelineResource.php) sebagai `TimelinesRelationManager` di dalam [`ProfileResource`](file:///home/rizyourbae/Documents/Web%20Development/Laravel/school-web-project/app/Filament/Resources/ProfileResource.php) agar pengelolaan linimasa sejarah menyatu di halaman edit profil madrasah.
  - Untuk resource bersifat tunggal (*singleton*) seperti [`BerandaResource`](file:///home/rizyourbae/Documents/Web%20Development/Laravel/school-web-project/app/Filament/Resources/BerandaResource.php), [`ProfileResource`](file:///home/rizyourbae/Documents/Web%20Development/Laravel/school-web-project/app/Filament/Resources/ProfileResource.php), [`ContactResource`](file:///home/rizyourbae/Documents/Web%20Development/Laravel/school-web-project/app/Filament/Resources/ContactResource.php), dan [`GalleryHeroResource`](file:///home/rizyourbae/Documents/Web%20Development/Laravel/school-web-project/app/Filament/Resources/GalleryHeroResource.php): nonaktifkan pembuatan record baru bila data utama sudah ada (`canCreate()` mengembalikan `false` jika `count() >= 1`) atau arahkan index langsung ke halaman Edit record aktif agar tidak membingungkan operator dengan duplikasi baris.
  - Perbaiki copywriting field admin (hilangkan istilah *"(Why Choose Us)"* di `BerandaResource` dan *"Our Story"* di `ProfileResource` menjadi Bahasa Indonesia yang konsisten).
- **Drag-and-Drop Ordering & Bulk Actions**:
  - Aktifkan `->reorderable('order')` pada [`ProgramResource`](file:///home/rizyourbae/Documents/Web%20Development/Laravel/school-web-project/app/Filament/Resources/ProgramResource.php) dan tambahkan kolom urutan tampil untuk [`LeaderResource`](file:///home/rizyourbae/Documents/Web%20Development/Laravel/school-web-project/app/Filament/Resources/LeaderResource.php) & [`FacilityStatResource`](file:///home/rizyourbae/Documents/Web%20Development/Laravel/school-web-project/app/Filament/Resources/FacilityStatResource.php).
  - Pastikan seluruh upload gambar di form Filament memiliki `helperText` rekomendasi ukuran/rasio gambar yang jelas (misal `16:9` / `16:10` / `3:4`) dan peringatan ukuran maks file.

### 1.4 Manajemen Pengguna, Hak Akses & Audit Aktivitas
- **Implementasi `FilamentUser` di [`User`](file:///home/rizyourbae/Documents/Web%20Development/Laravel/school-web-project/app/Models/User.php)**:
  - Tambahkan kontrak `Filament\Models\Contracts\FilamentUser` dengan method `canAccessPanel()` serta kolom `role` (`super_admin`, `editor_humas`, `operator_data`) dan `is_active`.
- **`UserResource` & Kebijakan Akses (Policy)**:
  - Kelola akun admin/redaksi (Humas, Kesiswaan, TU) secara terpisah tanpa berbagi satu akun bersama.
  - Terapkan pembatasan akses per modul via Laravel Policy (misal *Editor Humas* fokus ke Berita, Kegiatan, Galeri; *Super Admin* mengelola Beranda, Profil, User).
- **Audit Log Sederhana & Pengamanan Data**:
  - Catat aktivitas penting (*siapa membuat/mengubah/menghapus berita atau pengaturan beranda*) pada tabel `activity_logs` ringan agar mudah ditelusuri jika ada kesalahan input konten.

---

## 2. Pilar 2 — Upgrade Fitur Website Publik

Target utama: memperkaya kegunaan portal bagi calon siswa, orang tua, siswa aktif, alumni, dan masyarakat tanpa mengganggu stabilitas modul yang sudah berjalan. *(Catatan: fitur berskala modul baru dieksekusi bertahap setelah fondasi Pilar 1 & 4 mantap).*

### 2.1 Tahap A — Quick Wins Berdampak Tinggi (Tanpa Perubahan Struktur Besar)
1. **Sitemap XML Dinamis (`/sitemap.xml`) & `robots.txt`**:
   - Generate otomatis seluruh halaman statis + seluruh URL `slug` Berita & Kegiatan untuk mempercepat indeksasi Google.
2. **Pencarian Global Lintas Konten (`/cari` atau Modal Pencarian Header)**:
   - Pengunjung dapat mencari sekaligus Berita, Kegiatan, Profil Guru/Staff, dan Fasilitas dari satu kotak pencarian di navbar.
3. **Integrasi Kalender Kegiatan `.ics` (Add to Calendar)**:
   - Tambah tombol **"Simpan ke Kalender (.ics)"** di [`EventDetail`](file:///home/rizyourbae/Documents/Web%20Development/Laravel/school-web-project/app/Livewire/EventDetail.php) agar siswa/wali murid bisa langsung menyimpan jadwal acara ke Google Calendar/Apple Calendar.
4. **Pengayaan Data Beranda & Program Unggulan**:
   - Bersihkan data awal yang memiliki tanda kutip ekstra di `berandas`, lengkapi deskripsi & keunggulan pada [`Program`](file:///home/rizyourbae/Documents/Web%20Development/Laravel/school-web-project/app/Models/Program.php) (Reguler & MAN PK), dan tambahkan halaman/modal detail program agar calon siswa memahami perbedaan jalur pendidikan.

### 2.2 Tahap B — Modul Konten Ekosistem Sekolah (Lanjutan)
1. **Direktori Ekstrakurikuler & Prestasi Siswa**:
   - Model + Resource Filament + halaman publik untuk menampilkan daftar ekskul (Pramuka, Paskibra, PMR, KIR, Rohis, Olahraga, Seni), jadwal latihan, nama pembina, dan capaian prestasi madrasah.
2. **Pusat Unduhan / Dokumen Publik (`downloads`)**:
   - Pengelolaan dokumen resmi (Kalender Akademik PDF, Brosur PPDB/SPMB, Jadwal Ujian, Tata Tertib Madrasah) dengan penghitung jumlah unduhan dan kategori dokumen.
3. **Landing Informasi PPDB / SPMB Terpadu**:
   - Halaman informasi alur pendaftaran, jadwal gelombang, kuota jalur Reguler/MAN PK, syarat berkas, FAQ akordeon interaktif, serta CTA langsung ke portal `ppdb.man2samarinda.sch.id`.
4. **Kotak Aspirasi / Layanan Pengaduan Ringan (Opsional)**:
   - Formulir terstruktur dengan validasi Livewire dan notifikasi ke panel admin (melengkapi tombol WhatsApp langsung di halaman Kontak).

---

## 3. Pilar 3 — Perbaikan Visual & Konsistensi UI/UX Publik

Target utama: menjaga tampilan tetap cepat, bersih, responsif di semua ukuran layar, dan konsisten sebagai satu *design system* terpadu.

### 3.1 Modernisasi Pipeline Aset (`Vite`) & Pembersihan Legacy Asset
- **Pindah ke Vite Bundling untuk CSS & JS Kustom**:
  - Saat ini `main.css`, `modern.css`, dan `main.js` dimuat langsung tanpa hashing sehingga rentan *browser stale cache* saat ada pembaruan tampilan. Bundle via [vite.config.js](file:///home/rizyourbae/Documents/Web%20Development/Laravel/school-web-project/vite.config.js) atau tambahkan cache-busting versioning yang konsisten.
  - Hapus vendor tidak terpakai seperti `public/assets/vendor/php-email-form/validate.js` dan audit apakah `isotope-layout` masih dibutuhkan di halaman publik (karena filter Program sudah ditangani penuh oleh Livewire).
- **Pemangkasan Ukuran Media di `public/assets/` (~67 MB → < 10 MB)**:
  - Kompres `public/assets/img/education/man-2-smd.mp4` (`28 MB`) ke resolusi 720p tanpa audio target `<= 3–5 MB`, serta sediakan fallback gambar WebP otomatis pada mode hemat data / perangkat lambat.
  - Hapus `public/assets/img/education/video-2.mp4` (`22 MB`) yang tidak direferensikan di view manapun.
  - Kompres `public/assets/img/blog/blog-hero-1.webp` (`1.1 MB`) menjadi `< 150 KB`.

### 3.2 Peningkatan Visual per Area Halaman Publik
1. **Beranda ([show-home.blade.php](file:///home/rizyourbae/Documents/Web%20Development/Laravel/school-web-project/resources/views/livewire/show-home.blade.php))**:
   - Tambah section **Portal Layanan Digital Madrasah** (kartu akses cepat ke *PTSP*, *PPDB Online*, *Si-ALUM*, *Si-ADIS*, *RDM*) langsung di halaman depan agar tidak hanya tersembunyi di dropdown menu & footer.
   - Tambah **Banner / Strip Pengumuman Penting** dinamis di atas atau bawah Hero saat ada info mendesak (misal jadwal SPMB/libur/ujian) yang bisa dinyalakan/dimatikan dari Filament.
   - Pastikan fallback hero video muncul instan dengan poster teroptimasi dan `fetchpriority="high"`.
2. **Konsistensi Visual Kartu, Skeleton Loading & Micro-Interaction**:
   - Ganti efek loading sederhana (`wire:loading.class="opacity-50"`) pada filter Berita, Kegiatan, Guru/Staff, dan Galeri dengan **loading pill / skeleton shimmer halus** agar pengguna langsung melihat sistem sedang memproses.
   - Tambahkan **Reading Progress Bar** tipis di bagian atas saat membaca artikel [`news-detail.blade.php`](file:///home/rizyourbae/Documents/Web%20Development/Laravel/school-web-project/resources/views/livewire/news-detail.blade.php) dan tombol **Salin Kutipan / Cetak Artikel** yang rapi (`@media print`).
3. **Halaman Error Kustom & Aksesibilitas (`a11y`)**:
   - Buat halaman kustom `errors/404.blade.php` dan `errors/500.blade.php` memakai gaya visual MAN 2 Samarinda dengan tombol kembali ke Beranda / Daftar Berita.
   - Audit rasio kontras badge kategori di atas gambar berita/galeri, tambahkan `:focus-visible` ring yang jelas untuk navigasi keyboard, dan pastikan seluruh gambar mempunyai `alt` informatif.

---

## 4. Pilar 4 — Optimalisasi Fitur, Performa, & Kualitas Teknis

Target utama: menjaga aplikasi tetap gesit saat trafik PPDB/pengumuman meningkat, aman dari kesalahan operasional, dan mudah dirawat jangka panjang.

### 4.1 Pembersihan File Media Otomatis (`Storage Lifecycle`)
- Buat trait/observer **`HandlesMediaCleanup`** untuk model yang memiliki file gambar (`News`, `Event`, `Gallery`, `GalleryHero`, `Facility`, `Leader`, `Teacher`, `Program`, `Profile`, `Beranda`):
  - Saat gambar diganti lewat edit form, hapus file gambar lama dari disk `public` secara otomatis.
  - Saat record dihapus (satuan maupun bulk delete), hapus file gambar terkait dari disk `public` agar storage server tidak membengkak oleh file yatim (*orphaned files*).

### 4.2 Database Indexing, Query Hygiene, & Lokalisasi
- **Lokalisasi Baku Indonesia / WITA**:
  - Ubah default `APP_TIMEZONE=Asia/Makassar` dan `APP_LOCALE=id` (serta `APP_FALLBACK_LOCALE=id`) di [config/app.php](file:///home/rizyourbae/Documents/Web%20Development/Laravel/school-web-project/config/app.php) & `.env.example` agar penanggalan Carbon, notifikasi, jadwal `upcoming()`, dan log selaras dengan waktu Samarinda (WITA).
- **Indexing Kolom Query Utama**:
  - Tambah database index pada `news(date, category)`, `events(event_date)`, `teachers(category)`, `galleries(category)`, dan `facilities(featured_type)` untuk mempercepat query filter & pagination seiring bertambahnya data bertahun-tahun.
- **Sentralisasi Cache Helper**:
  - Pertahankan pembatasan `->select([...])` tanpa kolom `content` panjang pada seluruh halaman daftar (`ShowHome`, `ShowNews`, `ShowEvent`, `NewsDetail::relatedNews`) dan tambahkan command/aksi `PublicCache::flushAll()` untuk invalidasi manual.

### 4.3 Multi-Ukuran Thumbnail & Core Web Vitals
- Perluas [`ImageUploadOptimizer`](file:///home/rizyourbae/Documents/Web%20Development/Laravel/school-web-project/app/Support/ImageUploadOptimizer.php) agar mendukung opsi preset ukuran sesuai konteks (avatar `400px` untuk thumbnail tabel/guru, `800px` untuk kartu, `1600px` untuk banner/detail) dan tambahkan `decoding="async"` + `aspect-ratio` CSS di setiap kontainer gambar untuk menjaga **CLS mendekati 0**.

### 4.4 Perluasan Automated Testing & Guardrails Kualitas
- Tambah Feature Tests untuk **Admin Filament** (`tests/Feature/FilamentAdminTest.php`):
  - Pengujian akses halaman list/create/edit semua resource utama sebagai user admin terautentikasi.
  - Pengujian pembuatan & perubahan Berita/Kegiatan menghasilkan `slug` valid, membersihkan cache publik, serta menghapus file media lama saat record dihapus.
  - Pengujian hak akses role admin & `canAccessPanel()`.
- Pertahankan standar kode Laravel Pint (`./vendor/bin/pint --test`) dan PHPUnit sebelum setiap merge/deploy.

---

## 5. Rencana Eksekusi Bertahap (Roadmap Implementasi)

| Fase | Fokus Pekerjaan | Lingkup Utama | Output / Kriteria Selesai (*Definition of Done*) |
| :--- | :--- | :--- | :--- |
| **Tahap 1** | **Peremajaan Fondasi Admin & Kebersihan Teknis** | • Theme Emerald & Auth UI Enhancer di `AdminPanelProvider`<br>• Lokalisasi `Asia/Makassar` & `id`<br>• Pembersihan asset video/gambar jumbo (`67 MB -> <10 MB`)<br>• Trait `HandlesMediaCleanup` (hapus gambar yatim) | • `/admin/login` dan `/admin` memakai palet Emerald Madrasah & tema Vite<br>• Ukuran `public/assets/` turun drastis tanpa aset mati<br>• Edit/hapus data di Filament otomatis menghapus file lama |
| **Tahap 2** | **Dashboard & Peningkatan Produktivitas Filament** | • 4 Widget Dashboard (`MadrasahStatsOverview`, `QuickActions`, `UpcomingEvents`, `RecentNews`)<br>• Status `draft/published` + Tabs filter di Berita & Kegiatan<br>• Global Search Filament & `TimelinesRelationManager` di Profil<br>• Proteksi singleton (`Beranda`, `Profile`, `Contact`, `GalleryHero`) | • Operator langsung melihat statistik & agenda terdekat saat login<br>• Berita bisa disimpan sebagai draft sebelum tayang<br>• Tidak ada duplikasi record singleton & linimasa dikelola langsung dari Profil |
| **Tahap 3** | **Optimalisasi Publik, SEO Teknis, & Role User** | • `UserResource` + Policy peran (`Super Admin`, `Editor Humas`) + Audit Log ringan<br>• `/sitemap.xml` dinamis + DB indexing<br>• Halaman error kustom (`404`, `500`)<br>• Pencarian global publik & ekspor `.ics` agenda | • Admin memiliki akun & hak akses masing-masing<br>• Sitemap XML merender seluruh slug Berita & Kegiatan<br>• Error 404/500 tampil dengan layout MAN 2 |
| **Tahap 4** | **Ekspansi Fitur Ekosistem Sekolah & Polish UI** | • Section Layanan Digital & Pengumuman Penting di Beranda<br>• Modul Ekstrakurikuler & Prestasi<br>• Pusat Unduhan Dokumen & Portal Informasi SPMB/PPDB<br>• Test suite lengkap (Publik + Filament + Unit) | • Seluruh halaman publik dan admin terhubung mulus<br>• `php artisan test` & `./vendor/bin/pint --test` lolos 100% tanpa warning |

---

## 6. Prinsip Kerja Saat Eksekusi

1. **Backward-Compatible**: Setiap perubahan rute, database, atau media harus menjaga link lama & data existing tetap bekerja (seperti skema redirect `301` pada URL slug).
2. **Incremental & Teruji**: Kerjakan per tahap kecil, jalankan `./vendor/bin/pint --test` dan `php artisan test` di akhir tiap tahap sebelum lanjut ke tahap berikutnya.
3. **Bahasa & Copywriting Konsisten**: Seluruh label antarmuka publik maupun panel CMS Filament menggunakan Bahasa Indonesia baku yang komunikatif (hindari label template berbahasa Inggris yang tersisa).
