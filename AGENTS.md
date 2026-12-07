# AGENTS.md — Pedoman Pengembangan Website & CMS MAN 2 Samarinda

Dokumen ini menjadi panduan standar kode, arsitektur, dan konvensi proyek bagi developer maupun AI coding agent yang bekerja di repositori ini.

---

## 1. Gambaran Umum & Tech Stack

Website resmi dan CMS **MAN 2 Samarinda** (termasuk portal **KKM-MA**).

- **Backend:** PHP `^8.2`, Laravel `^11.31`, Livewire `^3.6`, Filament `^3.3` (`diogogpinto/filament-auth-ui-enhancer`)
- **Media:** `intervention/image` `^3.11` (otomatis resize & konversi gambar ke WebP)
- **Frontend Publik:** Bootstrap 5.3 (`public/assets/vendor/bootstrap/`) + custom CSS (`public/assets/css/main.css`, `public/assets/css/modern.css`) dengan navigasi `wire:navigate`
- **Frontend Admin & Build:** Vite 6 + Tailwind CSS v3 (`resources/css/filament/admin/app.css` sebagai tema Filament; `resources/css/app.css` dan `resources/js/app.js` sebagai entry Vite default)
- **Bahasa & Lokalisasi:** Locale `id` (`Carbon::setLocale('id')`). Seluruh teks UI publik, label Filament, notifikasi, dan nama route menggunakan **Bahasa Indonesia**.

---

## 2. Perintah Penting & Verifikasi

Jalankan perintah berikut dari root proyek:

- **Development server:** `composer dev` (atau jalankan `php artisan serve` dan `npm run dev` secara terpisah)
- **Build asset Vite:** `npm run build` *(wajib dijalankan jika `public/build/manifest.json` belum ada atau setelah mengubah CSS/JS Vite)*
- **Cek code style (Laravel Pint):**
  - Cek perubahan file tertentu: `./vendor/bin/pint --test <path-file>`
  - Format file yang diubah: `./vendor/bin/pint <path-file>`
  - *Catatan:* Jangan memformat ulang file migrasi lama yang tidak kamu ubah.
- **Menjalankan test:**
  - Unit test: `php artisan test --testsuite=Unit`
  - Seluruh test: `php artisan test` *(perhatikan konfigurasi database pada `phpunit.xml` dan `.env`)*
- **Bersihkan cache:** `php artisan optimize:clear` (berguna saat mengubah Blade, route, config, atau komponen Filament/Livewire)

Sebelum menyelesaikan perubahan kode, pastikan unit/feature test yang relevan lulus dan file yang diubah rapi sesuai Pint.

---

## 3. Arsitektur & Konvensi Model (`app/Models/`)

Gunakan trait di `app/Models/Concerns/` secara konsisten sesuai kebutuhan model:

1. **`ClearsPublicCache`**
   - Setiap model yang datanya di-cache di halaman publik harus menggunakan trait ini.
   - Definisikan `protected static function publicCacheKeys(Model $model): array` (atau `protected static array $cacheKeys`) agar cache terkait otomatis terhapus saat `saved` dan `deleted`.
   - Jika menambah cache key statis baru, daftarkan juga di `App\Support\PublicCache::STATIC_KEYS` agar tombol *"Bersihkan Cache Publik"* di admin membersihkan semuanya.
2. **`HandlesMediaCleanup`**
   - Gunakan pada model yang menyimpan file upload di disk `public`.
   - Default field adalah `['image']`. Jika nama kolom berbeda atau ada beberapa kolom file, definisikan `protected static array $mediaFields = ['...'];`.
3. **`HasPublicationStatus`**
   - Gunakan untuk konten yang memiliki status terbit (`News`, `Event`, `KkmNews`, `KkmEvent`, dll.).
   - Gunakan konstanta `STATUS_PUBLISHED` / `STATUS_DRAFT`, scope `->published()` pada query publik, dan default `$attributes = ['status' => self::STATUS_PUBLISHED]`.
4. **`HasUniqueSlug`**
   - Menghasilkan slug unik non-numerik dan mengatur `getRouteKeyName()` menjadi `'slug'`.
   - Override `slugSourceColumn()` (default `'title'`) dan `slugFallbackPrefix()` (default `'item'`) jika kolom sumbernya bukan `title`.
5. **`LogsActivity`**
   - Mencatat perubahan `created`, `updated`, dan `deleted` ke `ActivityLog` (kolom sensitif seperti `password` dan `remember_token` otomatis dikecualikan).

---

## 4. Konvensi Panel Admin Filament (`app/Filament/` & `app/Policies/`)

Konfigurasi panel berada di `app/Providers/Filament/AdminPanelProvider.php` (`/admin`, SPA mode `->spa()`, light mode `->darkMode(false)`, warna primer `#08915e`).

- **Navigation Groups:** Gunakan group yang sudah terdaftar:
  - `Beranda & Profil`
  - `Publikasi & Media`
  - `SDM & Fasilitas`
  - `KKM-MA`
  - `Informasi Kontak`
  - `Sistem & Keamanan`
- **Upload Gambar:** Wajib gunakan `App\Support\Filament\OptimizedImageUpload::make(...)` agar upload otomatis tervalidasi, ter-resize, dan tersimpan dalam format `.webp`. Jangan gunakan `FileUpload` mentah untuk gambar konten kecuali ada alasan khusus.
- **Singleton Resource** (data tunggal seperti `BerandaResource`, `ProfileResource`, `ContactResource`, `KkmProfileResource`):
  - Pasang trait `App\Filament\Resources\Concerns\InteractsWithSingletonResource` pada Resource.
  - Extend `App\Filament\Resources\Pages\SingletonListRecords` pada halaman `List*` agar otomatis redirect ke halaman edit jika data sudah ada.
- **Metadata & Global Search:**
  - Definisikan `getPluralLabel()`, `getNavigationBadge()`, serta (untuk resource konten utama) `getGloballySearchableAttributes()` dan `getGlobalSearchResultDetails()`.
- **Otorisasi (RBAC):**
  - Role user didefinisikan di `App\Models\User`: `super_admin`, `editor_humas`, `operator_data`.
  - Setiap model baru wajib didaftarkan Policy-nya di `App\Providers\AppServiceProvider::boot()` menggunakan `Gate::policy(...)`:
    - Konten publikasi/media → `EditorialContentPolicy` (`super_admin`, `editor_humas`)
    - Data operasional (SDM, fasilitas, program, prestasi, dll.) → `OperationalDataPolicy` (`super_admin`, `operator_data`)
    - Pengaturan profil/beranda/kontak → `AdminSettingsPolicy` (`super_admin`)

---

## 5. Konvensi Livewire & Halaman Publik (`app/Livewire/` & `resources/views/`)

- **Root HTML Tag Wajib:** Setiap view Livewire di `resources/views/livewire/*.blade.php` **wajib** memiliki tepat satu root HTML tag (standar proyek: `<main class="main">...</main>`). Jangan letakkan komentar HTML, teks, atau Blade directive (`@if`, `@push`, dll.) di luar root tag tersebut agar tidak memicu `RootTagMissingFromViewException`.
- **Navigasi SPA (`wire:navigate`):**
  - Tautan antar halaman publik di `resources/views/components/layouts/app.blade.php` dan view Livewire menggunakan `wire:navigate`.
  - Jika menambah skrip UI di `public/assets/js/main.js`, pastikan inisialisasi ulang berjalan pada event `livewire:navigated` dan state (seperti menu mobile) dibersihkan pada `livewire:navigating`.
- **Query, Cache & Filter:**
  - Gunakan `->select([...])` secara eksplisit pada query daftar maupun detail.
  - Gunakan `#[Computed]` + `Cache::remember(...)` untuk data berulang yang jarang berubah.
  - Gunakan `#[Url(except: '')]` dan `WithPagination` (dengan `resetPage()` pada `updated*`) untuk filter/pencarian.
- **Aset, Media & Fallback:**
  - Selalu gunakan helper `asset(...)` atau `Storage::url(...)` — jangan pakai path relatif mentah (`assets/...`).
  - Jangan gunakan layanan placeholder eksternal (seperti `via.placeholder.com`); gunakan fallback gambar lokal di `public/assets/img/`.
- **SEO & Metadata:**
  - Detail berita/kegiatan menggunakan parameter `{slug}` (pertahankan redirect `301` untuk URL legacy berbasis `{id}` jika ada).
  - Gunakan `App\Support\SeoSchema` (JSON-LD), `App\Support\ShareLinks`, dan `resources/views/components/share-bar.blade.php` pada halaman detail.
  - Layout utama (`components/layouts/app.blade.php`) mendukung slot/variable SEO (`$title`, `$description`, `$canonical`, `$ogType`, `$ogImage`, `$ogImageAlt`, `$publishedTime`, `$articleSection`).

---

## 6. Standar Kualitas Kode & Prinsip Desain

Seluruh kode baru maupun hasil refactor harus bersih, terstruktur, dan mudah dirawat:

- **DRY (Don't Repeat Yourself):**
  - Jangan menduplikasi logika bisnis, query berulang, konfigurasi form/tabel Filament, atau markup Blade.
  - Ekstrak perilaku model yang berulang ke trait di `app/Models/Concerns/`, utilitas umum ke `app/Support/`, dan markup UI berulang ke komponen Blade di `resources/views/components/`.
- **SOLID:**
  - **Single Responsibility:** Setiap class, Livewire component, service, dan method memiliki satu tanggung jawab yang jelas. Pecah method panjang menjadi helper kecil yang fokus.
  - **Open/Closed & Liskov Substitution:** Manfaatkan abstraksi dan pewarisan yang sudah ada (seperti `RoleBasedPolicy` untuk otorisasi dan `SingletonListRecords` untuk resource tunggal) daripada membuat percabangan `if/else` berulang per peran atau tipe.
  - **Interface Segregation & Dependency Inversion:** Gunakan kontrak/interface Laravel (seperti `FilamentUser`) dan inject/panggil service melalui abstraksi yang jelas, bukan mengikat langsung logika domain ke detail HTTP atau UI.
- **Thin Controller & Livewire Component, Fat Model & Service:**
  - **Controller (`app/Http/Controllers/`) & Livewire (`app/Livewire/`):** Jaga tetap tipis (*thin*). Tugasnya hanya menerima input/request, memvalidasi, memanggil Model/Service, dan mengembalikan response atau view.
  - **Model (`app/Models/`):** Simpan relasi, *accessor/mutator*, *casts*, konstanta domain, dan query *scope* yang dapat dipakai ulang (misalnya `scopePublished()`, `scopeLatestPublished()`).
  - **Service & Support (`app/Services/`, `app/Support/`):** Pindahkan logika bisnis kompleks, agregasi lintas-model, generator dokumen/kalender, atau integrasi eksternal ke class Service/Support tersendiri (contoh: `GlobalSearchService`, `IcsCalendarGenerator`, `ImageUploadOptimizer`, `SeoSchema`).
- **Keterbacaan & Konsistensi:**
  - Gunakan *early return* untuk menjaga *nesting* tetap dangkal (hindari `if/else` bertingkat dalam).
  - Selalu sertakan *type hint* parameter dan *return type* yang eksplisit (PHP 8.2+), serta PHPDoc ringkas untuk struktur array/collection yang kompleks (`@return array<string, string>`).
  - Berikan komentar hanya untuk menjelaskan **alasan non-obvious (*why*)**, bukan mengulang apa yang sudah jelas dari kode (*what*).

---

## 7. Batasan & Hal yang Harus Dihindari

- **Jangan ubah migrasi lama** yang sudah pernah dijalankan; buat file migrasi baru untuk perubahan struktur tabel.
- **Jangan commit file sensitif** (`.env`, token/PAT, file dump `.sql` baru, atau credential lainnya).
- **Jangan menghapus library di `public/assets/vendor/`** sebelum memverifikasi tidak ada layout atau view publik yang masih memuatnya.
- **Pertahankan konsistensi komponen bersama** (`resources/views/components/page-header.blade.php`, `empty-state.blade.php`, `share-bar.blade.php`) alih-alih menduplikasi markup baru di tiap halaman.
