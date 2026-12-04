# Audit & Rencana Redesign UI/UX (Fase 4)

Dokumen ini berisi hasil audit menyeluruh terhadap tampilan, aset frontend, kompatibilitas JavaScript dengan Livewire, serta rencana redesign UI/UX untuk **Website MAN 2 Samarinda** (Landing Page & seluruh halaman publik).

---

## 1. Ringkasan Eksekutif

Secara visual, aplikasi saat ini berdiri di atas template **NiceSchool (BootstrapMade / Bootstrap 5.3)** dengan palet warna dasar hijau madrasah (`#08915e`) dan biru tua (`#2d465e`). Namun dari hasil inspeksi kode view, CSS, JavaScript, dan ukuran aset, ditemukan **4 akar masalah utama** yang menyebabkan website terasa lambat, kurang modern, dan mengalami bug interaksi di sisi pengguna:

1. **Beban Media & Aset Sangat Berat (~67 MB di `public/assets/`)**: video hero berukuran **27.14 MB** di-load otomatis di Beranda tanpa `poster`, ditambah file video duplikat/tak terpakai sebesar **21.38 MB**, dan 9.9 MB library vendor dimuat di setiap halaman.
2. **Ketidaksinkronan `main.js` dengan Livewire `wire:navigate`**: skrip inisialisasi (`AOS`, `GLightbox`, `Isotope`, mobile menu) hanya berjalan saat `window.load` pertama, sehingga setelah berpindah halaman via `wire:navigate`, animasi bisa macet (`opacity: 0`), galeri lightbox tidak aktif, dan menu mobile tidak menutup/ter-reset dengan bersih.
3. **Bug HTML, Path Relatif, & Ketergantungan Eksternal Mati**: terdapat atribut HTML rusak, penggunaan path relatif `assets/...` tanpa `asset()`, navbar `active` yang hardcoded di Beranda, duplikasi berita di halaman Berita, serta placeholder eksternal `via.placeholder.com` yang rawan gagal dimuat.
4. **Hirarki Visual Landing Page & Inkonsistensi Komponen**: belum ada *design system* terpadu (campur bahasa Inggris–Indonesia, halaman detail kurang *breadcrumbs* yang konsisten dan fitur share, pagination berbeda-beda antar halaman, serta `resources/css/app.css` Tailwind yang tidak terpakai).

---

## 2. Audit Teknis UI/UX & Performa Frontend

### 2.1 Audit Aset & Kecepatan Muat (`public/assets/`)

| Aset / Lokasi | Ukuran / Kondisi | Dampak UI/UX & Performa | Rekomendasi Perbaikan |
| :--- | :--- | :--- | :--- |
| `public/assets/img/education/man-2-smd.mp4` | **27.14 MB** (dipanggil di `show-home.blade.php`) | Memakan bandwidth besar di mobile, hero tampak gelap/kosong sebelum buffer selesai | Kompres video ke MP4/WebM `<= 3–5 MB` (720p, tanpa track audio), tambahkan `poster="..."` dan `preload="metadata"`, atau tampilkan gambar hero statis pada koneksi/perangkat mobile (`prefers-reduced-motion`). |
| `public/assets/img/education/video-2.mp4` | **21.38 MB** (tidak direferensikan di view) | Membebani ukuran repositori & deployment | Hapus dari repo atau pindahkan ke luar `public/assets/` jika tidak dipakai. |
| `public/assets/img/blog/blog-hero-1.webp` | **1.07 MB** | Gambar fallback berukuran di atas 1 MB | Kompres ulang ke resolusi maks 1200px (`<= 150 KB`). |
| `public/assets/vendor/` | **9.9 MB** (8 vendor CSS/JS dimuat global di `layouts/app.blade.php`) | Render-blocking & eksekusi JS berlebih (`php-email-form/validate.js`, `purecounter`, `swiper` dimuat walau halaman tidak memakainya) | Audit & muat kondisional (hanya muat `glightbox` di Galeri, `isotope` jika masih dipakai, hapus `php-email-form/validate.js`). |
| `resources/css/app.css` & `tailwind.config.js` | Berisi `@tailwind ...`, **tidak dimuat** di `layouts/app.blade.php` | Konfigurasi build Vite tidak selaras dengan template Bootstrap 5 | Pilih **satu** fondasi desain: tetap menggunakan **Bootstrap 5.3 + custom CSS variables** yang dirapikan & di-bundle via Vite agar ter-minify otomatis. |

### 2.2 Audit Bug JavaScript & Livewire (`public/assets/js/main.js` & `layouts/app.blade.php`)

1. **AOS (`AOS.init()`) Hanya Berjalan Saat `window.load`**:
   - Di `main.js` baris 105: `window.addEventListener('load', aosInit);`.
   - Karena navigasi memakai `wire:navigate`, halaman baru tidak memicu `window.load`. Elemen yang memakai `data-aos="fade-up"` di halaman tujuan berpotensi tetap tersembunyi (`opacity: 0`) atau animasi tidak berjalan.
2. **GLightbox, Isotope, & PureCounter Tidak Ter-reinit Saat Navigasi SPA**:
   - Di `main.js` baris 110–169: inisialisasi dilakukan satu kali di dalam IIFE.
   - Berpindah ke `/galeri` via `wire:navigate` membuat `.glightbox` tidak aktif; kembali ke `/` membuat filter `.isotope-layout` tidak berfungsi.
3. **Listener Menu Mobile & Dropdown**:
   - `mobileNavToggleBtn` dan `.toggle-dropdown` di-bind sekali saat load. Saat `wire:navigate` menukar DOM atau berpindah halaman dari menu mobile, state `.mobile-nav-active` pada `<body>` perlu dipastikan bersih saat event `livewire:navigated`.
4. **Solusi Utama Fase 4**:
   - Bungkus inisialisasi `main.js` dalam `document.addEventListener('livewire:navigated', ...)` dan tambahkan `document.addEventListener('livewire:navigating', ...)` untuk membersihkan state menu mobile sebelum pindah halaman.

### 2.3 Audit Bug View, Markup, & Inkonsistensi Data

| File View | Temuan Masalah | Perbaikan yang Diperlukan |
| :--- | :--- | :--- |
| `resources/views/components/layouts/app.blade.php` | • Link Beranda di navbar hardcoded `class="active"` (tidak mengikuti halaman aktif).<br>• Logo header & footer memakai `href="#"` bukan `route('home')`.<br>• Alamat & nomor WhatsApp di footer hardcoded, tidak sinkron dengan data `Contact` di CMS.<br>• `<meta name="description">` dan Open Graph tags kosong.<br>• Link eksternal & ikon sosmed belum punya `aria-label` dan `rel="noopener noreferrer"`. | • Gunakan `request()->routeIs(...)` untuk status `active` navbar.<br>• Arahkan logo ke `route('home')` dengan `wire:navigate`.<br>• Ambil data kontak footer dari cache `Contact` (View Composer / helper).<br>• Tambahkan meta SEO dinamis (`@stack('meta')` atau slot title/description). |
| `resources/views/livewire/show-home.blade.php` | • Video `<source src="assets/img/education/man-2-smd.mp4">` memakai path relatif tanpa `asset()`.<br>• Card keunggulan berjudul *"Why Choose Us"* (bahasa Inggris di website berbahasa Indonesia).<br>• Jam operasional `07.00 - 16.00` di ticker hero hardcoded.<br>• Section *Berita Terbaru* & *Program Unggulan* belum punya CTA ke halaman penuh (`Lihat Semua Berita`).<br>• Fallback gambar program memakai `https://via.placeholder.com/...` (sering gagal dimuat) dan excerpt kegiatan dipotong terlalu pendek (`Str::limit(..., 30)`). | • Gunakan `asset(...)` dan fallback gambar lokal.<br>• Konsistenkan copywriting Bahasa Indonesia.<br>• Hubungkan jam operasional atau hapus ticker kosong 3 kolom yang hanya terisi 1 kolom tengah.<br>• Perpanjang excerpt kegiatan ke `80–100` karakter dan tambah tombol *Lihat Semua Berita*. |
| `resources/views/livewire/show-about.blade.php` | • Background page-title pakai `url(assets/img/...)` tanpa `asset()`.<br>• Breadcrumb `Beranda` tidak memakai `wire:navigate`.<br>• Foto pimpinan (`$leader->foto`) tidak memiliki fallback jika kosong. | • Gunakan `asset(...)`, tambah `wire:navigate`, dan fallback avatar lokal / UI avatar. |
| `resources/views/livewire/show-news.blade.php` | • `<main class=main>` tanpa tanda kutip.<br>• Duplikasi konten: 5 berita terbaru tampil di Hero **dan** muncul lagi di Grid halaman 1.<br>• Link judul ke `berita.detail` belum menggunakan `wire:navigate`.<br>• Menggunakan `via.placeholder.com` saat gambar kosong.<br>• Belum ada filter kategori berita atau kolom pencarian di halaman Berita. | • Perbaiki markup & tambahkan `wire:navigate`.<br>• Opsional: skip 5 berita hero pada grid halaman 1 atau buat badge *Terbaru / Pilihan*, serta tambahkan filter kategori + search Livewire (`#[Url]`). |
| `resources/views/livewire/news-detail.blade.php` | • `.article-footer` masih kosong (`share`, `tags`, berita terkait belum dibuat).<br>• Regex pemecah `<p>` di Blade rawan memotong format heading/list dari RichEditor. | • Tampilkan konten RichEditor secara utuh dengan styling `.prose` yang rapi + tombol share (WhatsApp, Salin Link) + daftar *Berita Terkait*. |
| `resources/views/livewire/show-event.blade.php` | • Kalender menampilkan hari dalam bahasa Inggris (`Mo, Tu, We, ...`).<br>• Klik tanggal bertanda titik hijau di kalender belum menampilkan detail/popup kegiatan pada tanggal tersebut.<br>• Pagination pakai `pagination::bootstrap-5` (berbeda dengan `.pagination-2` di Berita & Galeri). | • Ubah header hari kalender ke Bahasa Indonesia (`Sen, Sel, Rab, Kam, Jum, Sab, Min`).<br>• Tambahkan interaksi Livewire saat tanggal diklik untuk memfilter / menyorot kegiatan di tanggal tersebut.<br>• Seragamkan komponen pagination. |
| `resources/views/livewire/event-detail.blade.php` | • Link breadcrumb & `latestEvents` belum memakai `wire:navigate`.<br>• Fallback gambar masih `via.placeholder.com`. | • Tambahkan `wire:navigate` & fallback lokal. |
| `resources/views/livewire/show-staff.blade.php` | • Foto `ui-avatars.com` dipanggil eksternal tanpa `loading="lazy"`.<br>• Sidebar kategori masih bertumpuk dengan tampilan pencarian tanpa tombol *Reset Filter*. | • Tambahkan tombol reset pencarian & `loading="lazy"`, serta rapikan card profil guru/staff agar tinggi card seragam. |
| `resources/views/livewire/show-facility.blade.php` | • **Typo atribut HTML** di baris 45: `alt="{{ $mainFacility->name }}"" class=...` (kutip ganda berlebih).<br>• Fallback gambar memakai `via.placeholder.com`.<br>• Card galeri fasilitas hanya menampilkan judul di overlay tanpa deskripsi singkat atau modal detail. | • Perbaiki markup HTML, ganti fallback ke lokal, tambahkan lightbox/modal detail fasilitas + deskripsi. |
| `resources/views/livewire/show-galery.blade.php` | • File & class masih typo `ShowGalery` / `show-galery.blade.php`.<br>• Pagination `gallery-pagination.blade.php` memakai `wire:click.prevent="gotoPage(...)"` sedangkan `news-pagination.blade.php` memakai `wire:navigate` (inkonsisten). | • Seragamkan pagination Livewire (`wire:click.prevent` dengan scroll-to-top halus) + tambah filter kategori galeri (data `category` sudah ada di tabel `galleries` tapi belum ditampilkan!). |
| `resources/views/livewire/show-contact.blade.php` | • Script WhatsApp hardcode nomor `628115817272` padahal database `contacts` sudah punya `no_hp`.<br>• Script inline `<script>function sendMessage()...</script>` tidak memakai validasi form Livewire atau feedback UX modern. | • Ambil nomor tujuan WhatsApp secara dinamis dari `$contact?->no_hp` (diformat ke `62...`), dan pindahkan logic ke Livewire/Alpine agar rapi saat `wire:navigate`. |

---

## 3. Konsep & Arah Redesign UI/UX

### 3.1 Identitas Visual & Design System
- **Palet Warna Madrasah Modern**:
  - Primary Accent: `#08915e` (Emerald Madrasah) dengan hover `#067048` dan tint lembut `#ecfdf5`.
  - Deep Navy / Heading: `#1e3a4c` (sedikit lebih kontras dan modern dari `#2d465e`).
  - Surface & Background: `#f8faf9` (background bersih) & `#ffffff` (elevated cards dengan border halus `1px solid rgba(15, 23, 42, 0.08)` + soft shadow, mengurangi ketergantungan pada drop-shadow tebal).
  - Gold / Highlight Sekunder: `#d97706` atau `#eab308` tipis untuk badge prestasi/unggulan agar sejalan dengan aksen CMS Filament (`Color::Amber`).
- **Tipografi**:
  - Pertahankan `Plus Jakarta Sans` atau `Poppins` untuk heading & UI agar lebih modern, dengan `Roboto`/`Inter` untuk body text (ukuran body minimum `15px–16px`, line-height `1.65`).
- **Konsistensi Komponen Blade (`resources/views/components/`)**:
  - Pecah elemen berulang menjadi Blade components:
    - `<x-page-header title="..." subtitle="..." :breadcrumbs="..." />` (menggantikan markup `.page-title` yang diduplikasi di 7 file Blade!).
    - `<x-media-image :path="$model->image" fallback="..." />` (menghilangkan `via.placeholder.com` dan memastikan `loading="lazy"` + fallback rapi).
    - `<x-empty-state message="..." />` (tampilan kosong yang bersih dengan ikon, menggantikan `.alert` standar).

### 3.2 Redesign Per Halaman (Prioritas Eksekusi)

#### A. Landing Page (`show-home.blade.php`) — Prioritas 1
1. **Hero Section Lebih Cepat & Fokus**:
   - Tambahkan `poster` image yang ringan agar visual langsung muncul instan (LCP cepat), serta CTA ganda yang jelas: **Jelajahi Profil** dan **Layanan / PPDB**.
   - Ubah card *"Why Choose Us"* menjadi *"Keunggulan MAN 2 Samarinda"* dengan layout grid 2x2 yang rapi, ikon seragam, dan kontras tinggi (*glassmorphism* ringan di atas overlay gelap).
   - Rapikan *ticker* bawah hero (atau ganti menjadi *Quick Stats Bar* dinamis yang terhubung dengan jumlah Guru, Fasilitas, Program, dan Layanan).
2. **Visi, Misi, & Nilai**:
   - Tingkatkan *readability* kartu dengan tinggi seragam, ikon ber-badge soft tint hijau, dan CTA link ke halaman Profil lengkap (`/profilmandua`).
3. **Berita Terbaru**:
   - Tambahkan tombol **"Lihat Semua Berita →"** di header section.
   - Beri aspect-ratio seragam (`16:10`, `object-fit: cover`) pada thumbnail berita agar card sejajar meski rasio gambar upload berbeda.
4. **Program Unggulan**:
   - Gabungkan filter tombol dengan **Livewire** (`wire:click="filterPrograms(...)"`) dengan transisi bersih tanpa ketergantungan wajib pada `Isotope.js` (menghilangkan bug re-layout saat `wire:navigate`), atau inisialisasi ulang Isotope secara aman.
5. **Timeline Kegiatan**:
   - Tampilkan **bulan aktif & tahun** dengan jelas di dropdown filter, tambah indikator jumlah/empty state yang menarik, serta perbaiki panjang ringkasan konten agar informatif.

#### B. Halaman Informasi & Konten (`show-news`, `news-detail`, `show-event`, `event-detail`) — Prioritas 2
- **Berita (`/berita`)**: Tambah search bar + pill filter kategori (`Prestasi`, `Akademik`, `Pengumuman`, dll.) berbasis Livewire `#[Url]`, serta hilangkan duplikasi antara Hero dan Grid.
- **Detail Berita (`/berita/{id}`)**: Tambah *reading time*, tombol bagikan (WhatsApp & Copy Link), dan sidebar/section **Berita Lainnya**.
- **Kegiatan (`/informasi`)**: Buat kalender mini interaktif—klik tanggal yang memiliki titik kegiatan akan menampilkan daftar kegiatan pada hari itu (atau menyorot agenda), serta terjemahkan label hari ke Bahasa Indonesia.

#### C. Halaman Profil, SDM, Fasilitas, Galeri, & Kontak — Prioritas 3
- **Galeri (`/galeri`)**: Tampilkan filter kategori (`Semua`, `Kegiatan`, `Prestasi`, `Ekstrakurikuler`, `Fasilitas`) memanfaatkan kolom `category` yang sudah ada di database `galleries`.
- **Fasilitas (`/fasilitas-madrasah`)**: Tampilkan deskripsi singkat fasilitas pada card/modal lightbox dan perbaiki typo HTML.
- **Guru & Staff (`/guru-staff`)**: Seragamkan rasio foto portrait (`3:4` atau `1:1`), tambahkan badge kategori yang jelas, serta tombol reset filter.
- **Kontak (`/kontak`)**: Sinkronkan nomor WhatsApp form langsung dengan data `$contact->no_hp` di CMS, tambahkan validasi client/Livewire yang ramah, dan tampilkan tautan cepat ke Google Maps.

---

## 4. Checklist Implementasi Teknis Fase 4

1. **Fondasi & Optimasi Aset**:
   - [ ] Kompres `man-2-smd.mp4` + buat `poster` WebP, hapus `video-2.mp4` yang tak terpakai, kompres `blog-hero-1.webp`.
   - [ ] Refactor `public/assets/js/main.js` agar kompatibel penuh dengan `livewire:navigating` dan `livewire:navigated`.
   - [ ] Hapus script/style vendor yang tidak terpakai di `layouts/app.blade.php`.
2. **Komponen Layout & Reusable Blade**:
   - [ ] Perbaiki active state navbar, link logo, footer dinamis dari `Contact`, dan meta SEO/OG di `layouts/app.blade.php`.
   - [ ] Buat komponen `<x-page-header />`, `<x-empty-state />`, dan fallback gambar lokal (hapus seluruh referensi `via.placeholder.com`).
3. **Eksekusi Redesign per Halaman**:
   - [ ] Redesign **Landing Page** (`show-home.blade.php`) & token styling (`main.css`).
   - [ ] Upgrade **Berita & Detail Berita** (filter kategori + search + related news + share button).
   - [ ] Upgrade **Kegiatan & Kalender Interaktif** (label Indonesia + filter klik tanggal).
   - [ ] Upgrade **Galeri, Fasilitas, Guru/Staff, Profil, & Kontak** (filter kategori galeri, perbaikan markup, WhatsApp dinamis).
4. **Pengujian Akhir**:
   - [ ] Uji responsivitas mobile (`375px`), tablet (`768px`), dan desktop (`1280px+`).
   - [ ] Uji alur `wire:navigate` antar seluruh 10 halaman tanpa error console JS atau animasi AOS macet.
   - [ ] Jalankan `php artisan test` untuk memastikan seluruh fitur & rute tetap lolos `200 OK`.
