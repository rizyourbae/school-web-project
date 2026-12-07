# Panduan Mode Maintenance, Deploy Upgrade, & Mitigasi Risiko Production

Dokumen ini menjadi panduan operasional untuk melakukan **upgrade aplikasi Website & CMS MAN 2 Samarinda** dari versi production sebelumnya (2025) ke versi terbaru (2026) **tanpa menghilangkan data lama**, lengkap dengan konfigurasi Mode Maintenance dan langkah mitigasi jika terjadi kendala.

---

## 1. Analisis Perubahan Struktur & Dampak ke Database Lama

Walaupun database utama tetap menggunakan database production yang sudah berjalan, versi terbaru membawa pembaruan kode, route, aset frontend, dan **9 file migrasi baru** (`2026_12_04_*` dan `2026_12_05_*`).

### 1.1 Perubahan Skema Database (Aman untuk Data Lama)
Seluruh migrasi baru bersifat **aditif** (menambah kolom, index, atau tabel baru) tanpa menghapus tabel/data lama:

| Migrasi | Tabel Terdampak | Dampak pada Data Lama |
| :--- | :--- | :--- |
| `2026_12_04_000001_add_slug_to_news_and_events_tables.php` | `news`, `events` | Menambah kolom `slug` (nullable, unique) dan **otomatis mengisi `slug`** untuk seluruh record lama. |
| `2026_12_04_000002_add_publication_status_to_news_and_events_tables.php` | `news`, `events` | Menambah `status` (default `'published'`) & `published_at`. Semua berita/kegiatan lama tetap berstatus terbit. |
| `2026_12_04_000003_add_role_and_is_active_to_users_table.php` | `users` | Menambah `role` (default `'super_admin'`) & `is_active` (default `true`). Akun admin lama tetap aktif dan tidak terkunci. |
| `2026_12_04_000004_create_activity_logs_table.php` | `activity_logs` | Membuat tabel baru untuk log aktivitas admin. |
| `2026_12_04_000005_add_performance_indexes_to_public_tables.php` | `news`, `events`, `teachers`, `galleries`, `facilities` | Menambah index query (`news_date_category_index`, `events_event_date_index`, dll.). |
| `2026_12_04_000006_add_announcement_fields_to_berandas_table.php` | `berandas` | Menambah kolom banner pengumuman (`announcement_*`). |
| `2026_12_04_000007_create_extracurriculars_and_achievements_tables.php` | `extracurriculars`, `achievements` | Membuat tabel baru untuk data ekstrakurikuler & prestasi. |
| `2026_12_04_000008_create_downloads_table.php` | `downloads` | Membuat tabel baru untuk pusat unduhan dokumen. |
| `2026_12_05_000001_create_kkm_tables.php` | `kkm_profiles`, `kkm_timelines`, `kkm_leaders`, `kkm_news`, `kkm_events` | Membuat tabel baru untuk modul portal KKM-MA. |

### 1.2 Perubahan Route, Cache, & Media
- **URL Slug & Redirect Legacy:** Detail berita (`/berita/{slug}`) dan kegiatan (`/informasi/{slug}`) kini menggunakan `slug`. Di `routes/web.php`, URL lama berbasis angka (`/berita/{id}` dan `/informasi/{id}`) sudah memiliki **redirect `301`** ke URL `slug` agar tautan lama yang sudah terindeks Google tetap berjalan.
- **Media Upload:** Upload gambar baru di Filament memakai `OptimizedImageUpload` (konversi ke `.webp`), sedangkan gambar lama (`.jpg`/`.png`) di `storage/app/public/` tetap terbaca normal selama folder `storage/app/public/` tidak terhapus dan symlink `public/storage` aktif.
- **Vite Build:** Asset admin Filament & Vite harus di-compile (`public/build/manifest.json`).

---

## 2. Persiapan Pra-Deploy (Wajib Sebelum Hari-H)

1. **Uji Migrasi pada Copy Database Production (Staging/Lokal):**
   - Export database production lama (`.sql`), lalu import ke database lokal/staging yang terpisah.
   - Jalankan `php artisan migrate` di lingkungan staging tersebut dan pastikan seluruh 9 migrasi baru selesai tanpa error.
   - Verifikasi `news.slug`, `events.slug`, `users.role`, dan `users.is_active` terisi dengan benar.
2. **Verifikasi Kebutuhan Server Production:**
   - PHP `^8.2` dengan ekstensi **GD** atau **Imagick** yang mendukung **WebP** (dibutuhkan oleh `intervention/image` `^3.11`).
   - Node.js & npm tersedia untuk menjalankan `npm run build` (atau build di CI/lokal sebelum upload jika server tidak memiliki Node.js).
3. **Siapkan Halaman Maintenance (`503.blade.php`):**
   - Saat ini `resources/views/errors/` baru memiliki `404.blade.php`, `500.blade.php`, dan `layout.blade.php`.
   - Buat `resources/views/errors/503.blade.php` yang meng-extend `errors.layout` agar halaman maintenance tampil rapi sesuai identitas MAN 2 Samarinda.

---

## 3. Prosedur Mode Maintenance & Deploy Production

### Langkah 1: Backup Total (Mandatory)
Jangan lanjutkan deploy sebelum kedua backup ini selesai dan diverifikasi ukurannya:
```bash
# 1. Backup database production
mysqldump -u DB_USER -p DB_NAME > backup_man2_$(date +%F_%H%M).sql

# 2. Backup file upload publik & .env
tar -czf backup_storage_man2_$(date +%F_%H%M).tar.gz storage/app/public .env
```

### Langkah 2: Aktifkan Mode Maintenance
Gunakan `--secret` agar admin/developer tetap bisa mengakses web & `/admin` saat maintenance berlangsung, dan `--render="errors::503"` agar halaman 503 langsung di-pre-render:
```bash
php artisan down --secret="man2-upgrade-2026" --render="errors::503" --retry=60
```
- **Pengunjung umum:** Melihat halaman 503 Maintenance.
- **Tim developer/admin:** Buka `https://domain-madrasah.sch.id/man2-upgrade-2026` sekali di browser untuk mendapatkan cookie bypass.

### Langkah 3: Update Kode & Build Asset
```bash
git pull origin main   # atau mandelsa main
composer install --no-dev --optimize-autoloader
npm ci && npm run build
```

### Langkah 4: Jalankan Migrasi Database
> **PERINGATAN:** **DILARANG** menjalankan `php artisan migrate:fresh` atau `php artisan migrate:refresh` di production karena akan menghapus seluruh data lama.

```bash
php artisan migrate --force
```

### Langkah 5: Symlink Storage, Permission, & Cache
```bash
php artisan storage:link
php artisan optimize:clear
php artisan optimize
```
Pastikan permission folder `storage/` dan `bootstrap/cache/` dapat ditulis oleh user web server (misalnya `www-data`).

### Langkah 6: Verifikasi via URL Secret Bypass
Buka browser yang sudah mengakses URL secret (`https://domain-madrasah.sch.id/man2-upgrade-2026`) dan cek:
- [ ] Halaman Beranda (`/`) tampil normal tanpa error Vite/Livewire.
- [ ] Gambar lama (berita, guru, fasilitas, galeri) tampil normal.
- [ ] Daftar Berita (`/berita`) & detail artikel lama terbuka dengan URL `{slug}`.
- [ ] URL lama `/berita/{id}` dan `/informasi/{id}` melakukan redirect `301` ke URL `{slug}`.
- [ ] Login ke `/admin` berhasil menggunakan akun lama dan data tampil di panel Filament.
- [ ] Tes upload 1 gambar di Filament (pastikan konversi `.webp` berjalan tanpa error GD/Imagick).

### Langkah 7: Matikan Mode Maintenance
Jika seluruh verifikasi di atas lulus:
```bash
php artisan up
```

---

## 4. Matriks Risiko & Langkah Mitigasi

| Skenario Masalah | Penyebab Umum | Mitigasi Cepat |
| :--- | :--- | :--- |
| **`Vite manifest not found`** | `public/build/manifest.json` belum ada setelah pull. | Jalankan `npm run build` di server (atau build di lokal lalu upload folder `public/build/`). |
| **`Livewire encountered a missing root tag`** atau error view aneh | Cache Blade/Filament/Livewire stale setelah update kode. | Jalankan `php artisan optimize:clear`, lalu `php artisan optimize`. |
| **Gambar lama 404 / tidak muncul** | Symlink `public/storage` putus atau folder `storage/app/public/` tertimpa/kurang permission. | Jalankan `php artisan storage:link`; cek permission `storage/app/public/`; restore dari `backup_storage_*.tar.gz` bila file hilang. |
| **Upload gambar di `/admin` error 500** | Ekstensi PHP `gd`/`imagick` belum aktif atau tidak support WebP. | Cek `php -m` dan `php -i \| grep -i webp`; aktifkan dukungan WebP pada PHP GD/Imagick. |
| **Akun admin lama tidak bisa login `/admin`** | Kolom `users.role` atau `users.is_active` bernilai tidak valid/false. | Cek via `php artisan tinker`: pastikan `role = 'super_admin'` dan `is_active = true`. |
| **Migrasi gagal di tengah jalan** (misal nama index/kolom bentrok) | Skema database production lama pernah diubah manual di luar migrasi. | **Jangan paksa lanjut.** Catat error-nya, jalankan **Prosedur Rollback** di bawah, lalu perbaiki migrasi di staging memakai dump DB production. |

---

## 5. Prosedur Rollback Penuh (Emergency Recovery)

Jika terjadi error kritis yang tidak bisa diselesaikan cepat saat jendela maintenance:

1. **Pastikan website tetap dalam Mode Maintenance** (`php artisan down` jika sempat dibuka).
2. **Kembalikan kode ke versi/commit sebelumnya:**
   ```bash
   git checkout <commit-hash-sebelumnya>
   composer install --no-dev --optimize-autoloader
   ```
3. **Restore database dari backup sebelum deploy:**
   ```bash
   mysql -u DB_USER -p DB_NAME < backup_man2_YYYY-MM-DD_HHMM.sql
   ```
4. **Restore `storage/app/public` & `.env`** jika ada perubahan file:
   ```bash
   tar -xzf backup_storage_man2_YYYY-MM-DD_HHMM.tar.gz
   ```
5. **Bersihkan cache & hidupkan kembali website versi lama:**
   ```bash
   php artisan optimize:clear
   php artisan up
   ```

---

## 6. Checklist Ringkas Eksekusi

- **Pra-Deploy:**
  - [ ] Simulasi `migrate` berhasil pada copy database production di lokal/staging.
  - [ ] `resources/views/errors/503.blade.php` sudah tersedia.
  - [ ] Backup `.sql` & `storage/app/public/` sudah tersimpan aman di luar folder deploy.
- **Saat Deploy:**
  - [ ] `php artisan down --secret="..." --render="errors::503"` aktif.
  - [ ] `git pull`, `composer install --no-dev`, `npm run build` selesai.
  - [ ] `php artisan migrate --force` selesai tanpa error.
  - [ ] `php artisan storage:link` & `php artisan optimize:clear` selesai.
- **Pasca-Deploy:**
  - [ ] Verifikasi halaman publik, redirect legacy ID, gambar lama, dan login `/admin` via secret URL lulus.
  - [ ] `php artisan up` dijalankan & halaman publik dicek kembali dari mode incognito.
