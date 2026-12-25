# Catatan Perbaikan

## 25 Desember 2026 - Ekspektasi jumlah status jadwal pada test demo

- **Masalah:** `DemoContentSeederTest` awalnya mengharapkan 7 jadwal `scheduled` dan 5 `completed`, padahal data seeder berisi 8 `scheduled` dan 4 `completed`.
- **Perbaikan:** Ekspektasi test disesuaikan menjadi 8 `scheduled`, 4 `completed`, 2 `cancelled`, dan 1 `sailing`.
- **Alasan:** Total 15 jadwal tetap terpenuhi dan test memverifikasi status sesuai tanggal.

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
