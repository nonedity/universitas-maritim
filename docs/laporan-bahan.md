# Laporan Bahan Portal Universitas Maritim Krakoa

Dokumen ini disusun dari pembacaan kode proyek (tanpa mengubah kode aplikasi) dan hasil menjalankan `php artisan test` pada 24 Desember 2026. Tidak ada kredensial yang disalin ke dokumen ini.

## 1. Daftar Fitur

### Fitur publik

- **Beranda:** hero slider aktif, sambutan rektor (halaman `welcome`), 3 berita terbaru, 3 pengumuman terbaru, 3 pelatihan bahari terbit, 3 jadwal kapal aktif mendatang, dan 3 testimoni aktif.
- **Profil:** sambutan serta visi dan misi (halaman `welcome` dan `vision_mission`), jumlah program studi dan fasilitas.
- **Program studi:** daftar program studi.
- **Fasilitas:** daftar fasilitas.
- **Berita:** daftar dengan pencarian dan paginasi, serta halaman detail berdasarkan slug.
- **Pengumuman:** daftar dengan pencarian dan paginasi, serta halaman detail berdasarkan slug.
- **Pelatihan bahari:** daftar pelatihan terbit dengan pencarian nama, filter kategori, paginasi (9 per halaman), dan detail berdasarkan slug beserta jadwal kapal terkait. Pelatihan tidak terbit mengembalikan 404.
- **Jadwal kapal latih:** daftar jadwal mendatang dengan filter bulan dan status, serta paginasi (10 per halaman).
- **Footer:** kontak dan tautan sistem informasi dari tabel `site_links`.
- **Autentikasi:** login admin/editor, logout, dan pembatasan percobaan login (rate limit). Tidak ada registrasi publik.

### Fitur admin

- **Dashboard:** ringkasan jumlah berita terbit, pelatihan terbit, jadwal aktif, dan pengguna; daftar 5 jadwal kapal mendatang.
- **CRUD berita dan pengumuman:** dapat dikelola admin dan editor, mendukung unggah gambar, slug unik, pencarian, dan paginasi.
- **CRUD khusus admin:** hero slider, program studi, fasilitas, testimoni, tautan situs, pelatihan bahari, jadwal kapal latih, dan pengguna.
- **Halaman profil (sambutan, visi-misi):** hanya dapat diubah, tidak dapat ditambah atau dihapus.
- **Manajemen pengguna:** admin membuat, mengubah, dan menghapus akun; admin tidak dapat menurunkan perannya sendiri; gambar post milik pengguna ikut dibersihkan saat pengguna dihapus.
- **Hak akses:** tamu diarahkan ke login; editor mendapat 403 pada modul selain berita/pengumuman dan manajemen pengguna; admin mendapat akses penuh.
- **Unggahan gambar:** JPG/JPEG/PNG/WebP maksimal 2 MB melalui `ImageStorage` berbasis disk konfigurasi (`Storage`), gambar lama dihapus saat diganti atau data dihapus.
- **Validasi modul khusus:** `duration_days` dan `quota` minimal 1; `returns_at` tidak boleh sebelum `departs_at`; menghapus pelatihan mempertahankan jadwal dan mengosongkan relasi (`nullOnDelete`); status jadwal memakai enum `scheduled`, `sailing`, `completed`, `cancelled`.

### Teknologi dan library

- **Backend:** PHP ^8.3, Laravel ^13.0, Laravel Tinker ^3.0, Flysystem AWS S3 ^3.0.
- **Frontend:** Blade, Tailwind CSS ^4.0, Alpine.js ^3.17, Vite ^7.0, `laravel-vite-plugin` ^2.0, Axios ^1.11.
- **Pengujian dan kualitas kode:** PHPUnit ^12.5, Mockery ^1.6, Faker ^1.23, Laravel Pint ^1.27, Collision ^8.6, Laravel Pail ^1.2.
- **Database dan deployment:** MySQL lokal, PostgreSQL Supabase + Supabase Storage (S3), Vercel.

## 2. Diagram Relasi (Mermaid)

```mermaid
erDiagram
    users {
        bigint id PK
        string name
        string email UK
        string password
        string role "admin/editor"
        timestamp email_verified_at
        string remember_token
        timestamp created_at
        timestamp updated_at
    }

    posts {
        bigint id PK
        bigint user_id FK "cascade delete"
        string type "news/announcement"
        string title
        string slug UK
        text excerpt
        longtext body
        string image_path
        timestamp published_at
        timestamp created_at
        timestamp updated_at
    }

    pages {
        bigint id PK
        string key UK "welcome/vision_mission"
        string title
        longtext body
        string image_path
        timestamp created_at
        timestamp updated_at
    }

    study_programs {
        bigint id PK
        string name
        string slug UK
        string degree
        text description
        string image_path
        timestamp created_at
        timestamp updated_at
    }

    facilities {
        bigint id PK
        string name
        text description
        string image_path
        timestamp created_at
        timestamp updated_at
    }

    hero_slides {
        bigint id PK
        string title
        text subtitle
        string image_path
        string link_url
        int sort_order
        boolean is_active
        timestamp created_at
        timestamp updated_at
    }

    testimonials {
        bigint id PK
        string name
        string role
        text quote
        string photo_path
        boolean is_active
        timestamp created_at
        timestamp updated_at
    }

    site_links {
        bigint id PK
        string label
        string url
        int sort_order
        timestamp created_at
        timestamp updated_at
    }

    maritime_courses {
        bigint id PK
        string name
        string slug UK
        string category
        text description
        int duration_days
        text requirements
        string certificate
        string image_path
        boolean is_published
        timestamp created_at
        timestamp updated_at
    }

    ship_schedules {
        bigint id PK
        bigint maritime_course_id FK "nullable, nullOnDelete"
        string ship_name
        string departure_port
        string route
        datetime departs_at
        datetime returns_at
        int quota
        string status "scheduled/sailing/completed/cancelled"
        timestamp created_at
        timestamp updated_at
    }

    users ||--o{ posts : "menulis"
    maritime_courses ||--o{ ship_schedules : "memiliki jadwal"
```

## 3. Alur Modul Pelatihan: Route sampai View

### 3.1 Halaman publik daftar pelatihan

1. **Route:** `GET /trainings` → `MaritimeTrainingController@index`, nama route `training.index` (`routes/web.php`).
2. **Validasi request:** `IndexTrainingRequest` memvalidasi parameter `q` (string maks. 100) dan `category` (string maks. 100). `authorize()` mengembalikan `true`.
3. **Query model:** `MaritimeCourse::query()->published()` membatasi ke `is_published = true`. Total dan daftar kategori diambil dari query terbit tersebut. Filter `search()` memakai `whereLike('name', ...)` dan `inCategory()` memfilter kolom `category`. Hasil diurutkan `id` dan dipaginasi 9 per halaman dengan `withQueryString()`.
4. **View:** `resources/views/public/training/index.blade.php` (layout `layouts.public`) menampilkan filter, jumlah hasil, grid kartu `<x-ui.course-card>` yang memakai `image_url` dari trait `HasImageUrl`, empty state, dan tautan paginasi.

### 3.2 Halaman publik detail pelatihan

1. **Route:** `GET /trainings/{slug}` → `MaritimeTrainingController@show`, nama route `training.show`.
2. **Query model:** `MaritimeCourse::query()->published()->where('slug', $slug)->firstOrFail()`. Pelatihan tidak terbit atau slug tidak ada menghasilkan 404.
3. **Relasi jadwal:** `$course->shipSchedules()->orderBy('departs_at')->orderBy('id')->get()` mengambil jadwal kapal yang terhubung (relasi `hasMany`).
4. **View:** `resources/views/public/training/show.blade.php` (layout `layouts.public`) menampilkan detail pelatihan, informasi biaya durasi/sertifikat, tombol ke jadwal kapal, serta `<x-ui.schedule-table>` untuk jadwal terkait atau empty state bila belum ada jadwal.

### 3.3 Halaman admin pelatihan

1. **Route:** grup `auth` + prefix `admin` + middleware `role:admin` (`EnsureUserHasRole`) mendaftarkan resource `maritime-courses` tanpa `show`: `index`, `create`, `store`, `edit`, `update`, `destroy`. Editor mendapat 403.
2. **Request:** `IndexTrainingRequest` untuk daftar; `StoreMaritimeCourseRequest` / `UpdateMaritimeCourseRequest` (turunan `AdminRequest`, `authorize()` hanya admin) memvalidasi nama, kategori, deskripsi, durasi minimal 1, requirements, certificate, gambar (`image`, `mimes:jpg,jpeg,png,webp`, `max:2048`), dan `is_published`.
3. **Controller:** `App\Http\Controllers\Admin\MaritimeCourseController`. `store`/`update` membuang field `image` dari data tervalidasi, mengonversi checkbox `is_published` dengan `boolean()`, menyimpan gambar baru lewat `ImageStorage` ke folder `courses`, dan menghapus gambar lama saat diganti. `destroy` menghapus pelatihan lalu file gambarnya; database mengatur `maritime_course_id` pada jadwal menjadi `NULL` (`nullOnDelete`).
4. **View:** `admin.courses.index`, `admin.courses.create`, `admin.courses.edit` (layout `layouts.admin`) memakai komponen form `admin/courses/_form.blade.php`, tabel daftar dengan pencarian/filter kategori, badge status, paginasi, serta konfirmasi hapus Alpine.js.

### 3.4 Alur jadwal kapal terkait pelatihan

1. **Route publik:** `GET /ship-schedules` → `ShipScheduleController@index`; **route admin:** resource `admin/ship-schedules` (khusus admin).
2. **Validasi:** `IndexShipScheduleRequest` memvalidasi `month` (`Y-m`) dan `status` (enum). `StoreShipScheduleRequest`/`UpdateShipScheduleRequest` memvalidasi `maritime_course_id` opsional `exists:maritime_courses,id`, data kapal, `departs_at`, `returns_at` dengan `after_or_equal:departs_at`, `quota` minimal 1, dan status enum.
3. **Model dan scope:** `ShipSchedule` memiliki `maritimeCourse()` (`belongsTo`) dan scope `upcoming()`, `active()`, `withStatus()`, `inMonth()`. Halaman publik hanya menampilkan jadwal mendatang; halaman admin menampilkan semua jadwal dengan filter bulan/status.
4. **View:** `resources/views/public/schedules/index.blade.php` dan `resources/views/admin/schedules/{index,create,edit}.blade.php`.

## 4. Hasil `php artisan test`

Perintah dijalankan di direktori proyek pada 24 Desember 2026.

```text
Tests:    37 passed (303 assertions)
Duration: 4.42s
```

Rincian suite:

- `Tests\Unit\ExampleTest` — 1 lulus
- `Tests\Feature\AdminContentModuleTest` — 9 lulus
- `Tests\Feature\AdminMaritimeModuleTest` — 6 lulus
- `Tests\Feature\AdminPostTest` — 3 lulus
- `Tests\Feature\AuthenticationTest` — 3 lulus
- `Tests\Feature\DatabaseSeederTest` — 2 lulus
- `Tests\Feature\ExampleTest` — 1 lulus
- `Tests\Feature\PublicPagesTest` — 8 lulus
- `Tests\Feature\UserManagementTest` — 4 lulus

## 5. Isi `docs/catatan-perbaikan.md`

<!-- Disalin apa adanya dari docs/catatan-perbaikan.md -->

# Catatan Perbaikan

## 24 Desember 2026 - Konfigurasi deploy: artefak lokal ikut masuk image

- **Masalah:** `.dockerignore` belum mengecualikan `database/database.sqlite`, log lokal, cache view/bootstrap, dan hasil test, sehingga `COPY . .` di `Dockerfile.vercel` menyalin data lokal ke image.
- **Perbaikan:** Menambahkan pola pengecualian untuk artefak tersebut di `.dockerignore`. `Dockerfile.vercel`, `Caddyfile`, dan `vercel.json` sudah sesuai (port 80/`PORT`, multi-stage build, rewrite ke service container).
- **Alasan:** Image produksi tetap bersih dan tidak membawa data atau cache pengembangan lokal.

## 24 Desember 2026 - Seeder gagal di PostgreSQL karena email akun kosong

- **Masalah:** `php artisan db:seed` gagal dengan `null value in column "email" of relation "users"` saat `ADMIN_EMAIL`/`EDITOR_EMAIL` atau kata sandi tidak diisi di environment deployment.
- **Perbaikan:** `DatabaseSeeder::seedAccount` memeriksa email dan password dari `config/portal.php` dan melempar `RuntimeException` berisi nama variabel yang belum diisi (`ADMIN_EMAIL`, `ADMIN_PASSWORD`, dst.) sebelum menyentuh database. Ditambahkan `DatabaseSeederTest`.
- **Alasan:** Kegagalan konfigurasi diberi pesan yang jelas tanpa menanam password bawaan di kode. Nama variabel di `config/portal.php`, `.env.example`, dan `DatabaseSeeder` sudah sesuai (`ADMIN_*`/`EDITOR_*`).

## 24 Desember 2026 - Test publik gagal tanpa variabel akun seeder di `.env`

- **Masalah:** `php artisan test` gagal pada test yang menjalankan `DatabaseSeeder` karena `ADMIN_EMAIL`/`EDITOR_EMAIL` dan kata sandi akun tidak tersedia di `.env` lokal, sehingga insert user melanggar `NOT NULL`.
- **Perbaikan:** Menambahkan nilai uji `ADMIN_*` dan `EDITOR_*` di `phpunit.xml` (tanpa mengubah `.env`).
- **Alasan:** Test seeder menjadi deterministik dan tidak bergantung pada isi `.env` pengembang.

## 24 Desember 2026 - Constraint Composer kehilangan karakter `^`

- **Masalah:** Perintah Composer di shell Windows menulis constraint menjadi `"3.0"` alih-alih `"^3.0"`.
- **Perbaikan:** `composer.json` dikoreksi menjadi `"^3.0"`, lalu `composer.lock` disinkronkan dengan `composer update --lock`.
- **Alasan:** Constraint harus mengikuti instruksi dan mengizinkan patch/minor rilis Flysystem S3.

## 24 Desember 2026 - Audit backend: kebersihan gambar dan duplikasi

- **Masalah:** Menghapus user ikut menghapus post lewat cascade database, tetapi file gambar post tertinggal di storage. Aturan validasi unggahan, `authorize()`, filter pencarian, dan opsi status jadwal juga ditulis berulang di banyak file.
- **Perbaikan:** `UserController@destroy` menghapus gambar post user saat user dihapus, `ImageStorage` melewati aset bawaan `images/...`, aturan unggahan dan otorisasi admin dipusatkan di `AdminRequest`, query berulang dipindah ke scope model, dan opsi status memakai `ShipScheduleStatus::options()`.
- **Alasan:** Mencegah file yatim di storage, menjaga validasi unggahan tetap konsisten, dan mengurangi risiko aturan/filter yang berbeda antar halaman publik dan admin.

## 24 Desember 2026 — Status jadwal kapal di masa depan

- **Masalah:** `SampleData::shipSchedules()` menandai jadwal KM Samudra Pratama yang berangkat 22 Januari 2027 dengan status `sailing`, padahal keberangkatannya masih di masa depan.
- **Perbaikan:** Status diubah menjadi `scheduled` di `app/Support/SampleData.php`.
- **Alasan:** Status `sailing` hanya untuk kapal yang sedang berlayar; jadwal mendatang harus berstatus `scheduled` agar konsisten dengan aturan data dan filter publik.

## 24 Desember 2026 — Bentrok nama controller di routes

- **Masalah:** `routes/web.php` mengimpor `App\Http\Controllers\PostController` (publik) dan `App\Http\Controllers\Admin\PostController` dengan nama pendek yang sama sehingga terjadi fatal error.
- **Perbaikan:** Controller admin diberi alias impor `AdminPostController` pada `routes/web.php`.
- **Alasan:** Menghindari bentrok namespace sekaligus tetap membedakan controller publik dan admin.

## 24 Desember 2026 - URL gambar unggahan memakai `asset()`

- **Masalah:** View memakai `asset($image_path)` sehingga gambar yang diunggah ke disk (path di luar `images/`) tidak tampil dengan URL yang benar.
- **Perbaikan:** Dibuat trait `HasImageUrl` dengan accessor `image_url` yang memakai `asset()` untuk path `images/...` dan `Storage::url()` untuk path lainnya, lalu dipakai di view.
- **Alasan:** Logika URL gambar terpusat dan konsisten antara aset bawaan dan unggahan lokal/Supabase Storage.

## 24 Desember 2026 - Test beranda gagal setelah data publik memakai database

- **Masalah:** `tests/Feature/ExampleTest.php` memanggil `GET /` tanpa menyiapkan database sehingga terjadi error `no such table: posts`.
- **Perbaikan:** `ExampleTest` memakai `RefreshDatabase` dan menjalankan seeder sebelum memanggil beranda.
- **Alasan:** Beranda kini membaca konten dari database, sehingga test harus menyiapkan skema dan data seed terlebih dahulu.
