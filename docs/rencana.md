# Rencana Pengerjaan Portal Universitas Maritim Sucky

Rencana bertahap mengacu pada `docs/PRD.md` dan `AGENTS.md`. Seluruh kode aplikasi dan teks antarmuka menggunakan Bahasa Inggris; dokumentasi dan laporan tetap dalam Bahasa Indonesia.

## 1. Desain

### Tugas

- Menyiapkan prompt desain di `docs/prompt-desain.md` dengan palet warna (`#C2500F`, `#1F6F54`, `#FFF8F2`, `#1F2933`).
- Merancang wireframe/mockup untuk 8 halaman desktop (Beranda, Profil & Program Studi/Fasilitas, Berita, Pelatihan Bahari, Jadwal Kapal Latih, Login Admin, Dashboard Admin, CRUD Admin) serta versi responsif 360 px.
- Menetapkan tipografi, komponen berulang (navbar, footer, card, button, input, alert, tabel), dan hierarki visual yang konsisten.
- Menyimpan hasil desain acuan di folder `design/`.

### Bukti yang dikumpulkan

- File `docs/prompt-desain.md`.
- Ekspor gambar/tangkapan layar mockup desktop (1366 px) dan mobile (360 px) di folder `design/`.
- Catatan palet warna, tipografi, dan daftar komponen yang disepakati.

### Cara menguji

- Periksa kelengkapan 8 halaman terhadap daftar fitur publik dan admin di `docs/PRD.md`.
- Pastikan teks antarmuka pada mockup seluruhnya berbahasa Inggris.
- Cek keterbacaan kontras warna teks `#1F2933` di atas `#FFF8F2` dan tombol `#C2500F` / `#1F6F54`.
- Simulasikan tampilan lebar 360 px untuk memastikan tidak ada elemen terpotong atau meluber.

## 2. Database

### Tugas

- Menyusun skema tabel sesuai `docs/PRD.md`: `users`, `posts`, `pages`, `study_programs`, `facilities`, `hero_slides`, `testimonials`, `site_links`, `maritime_courses`, `ship_schedules`.
- Menambahkan migration Laravel dengan indeks pada kolom `slug`, foreign key, dan kolom filter (`type`, `status`, `category`, `is_published`, `is_active`, `departs_at`).
- Menetapkan relasi `user -> posts` dan `maritime_course -> ship_schedules` (`nullOnDelete` agar menghapus pelatihan tidak menghapus jadwal).
- Membuat PHP enum untuk nilai tetap (role, post type, schedule status), trait `HasUniqueSlug`, model dengan `$fillable` dan `casts`, factory, serta seeder awal (kata sandi dibaca dari `.env`).
- Menyiapkan query portabel MySQL & PostgreSQL (tanpa raw SQL khusus MySQL, pencarian memakai `whereLike()`).

### Bukti yang dikumpulkan

- File migration, model, enum, trait, factory, dan seeder di folder `database/` dan `app/`.
- Diagram ERD singkat atau tangkapan layar struktur tabel MySQL lokal.
- Log hasil `php artisan migrate:fresh --seed` tanpa error.

### Cara menguji

- Jalankan `php artisan migrate:fresh --seed` di MySQL lokal.
- Verifikasi constraint `nullOnDelete` saat menghapus `maritime_course` yang memiliki jadwal.
- Verifikasi pembuatan slug unik ketika dua record memiliki judul sama.
- Uji migrasi ulang pada database bersih untuk memastikan tidak ada ketergantungan urutan atau raw SQL khusus MySQL.

## 3. Backend

### Tugas

- Membangun autentikasi admin (login, logout, proteksi middleware `auth` dan middleware role) tanpa registrasi publik.
- Membuat route publik dan admin (resource controller + route model binding) sesuai hak akses di `docs/PRD.md`.
- Membuat Form Request untuk validasi semua modul, termasuk aturan khusus: `duration_days >= 1`, `quota >= 1`, `returns_at >= departs_at`, dan validasi unggahan (`image`, `mimes:jpg,jpeg,png,webp`, `max:2048`).
- Membuat service unggah gambar memakai facade `Storage` berbasis disk dari konfigurasi agar mendukung lokal dan Supabase S3; hapus file lama saat gambar diganti atau record dihapus.
- Menyediakan scope query yang dipakai ulang, eager loading (`with()`) untuk mencegah N+1, dan paginasi (`paginate()`) di seluruh daftar.
- Memastikan pelatihan `is_published = false` mengembalikan 404 di halaman publik, dan halaman `welcome` serta `vision_mission` hanya bisa diubah.
- Menulis minimal 6 feature test sesuai `AGENTS.md`.

### Bukti yang dikumpulkan

- Controller, Form Request, Middleware, Service unggah gambar, dan file `routes/web.php`.
- Hasil eksekusi `php artisan test` (lulus) dan `./vendor/bin/pint`.
- Tangkapan layar atau log respons HTTP untuk skenario 403 (Editor ke manajemen pengguna), 302 (tamu ke login), dan 404 (pelatihan belum terbit).

### Cara menguji

- Jalankan `php artisan test` untuk memverifikasi:
  1. Editor mendapat 403 pada manajemen pengguna (dan modul selain berita/pengumuman).
  2. Tamu diarahkan ke login saat membuka route admin.
  3. Admin dapat membuat pelatihan bahari dan tampil di publik.
  4. Jadwal ditolak jika `returns_at` sebelum `departs_at`.
  5. Slug tetap unik untuk judul yang sama.
  6. Editor dapat membuat berita.
- Jalankan `./vendor/bin/pint --test` untuk memastikan standar kode PSR-12.
- Uji manual unggah, ganti, dan hapus gambar agar tidak meninggalkan file yatim.

## 4. Frontend

### Tugas

- Memisahkan layout publik dan layout admin (dengan sidebar responsif).
- Membangun Blade component yang dapat dipakai ulang (navbar, footer, card, button, input, alert, tabel, badge status).
- Mengimplementasikan seluruh halaman publik (Beranda, Profil visi-misi, Program studi, Fasilitas, Berita & pengumuman dengan pencarian + paginasi + detail, Pelatihan bahari dengan pencarian + filter kategori + detail + jadwal terkait, Jadwal kapal latih dengan filter bulan dan status).
- Mengimplementasikan seluruh halaman admin (Login, Dashboard ringkasan, CRUD seluruh modul, edit-only untuk sambutan dan visi-misi).
- Menggunakan Tailwind CSS untuk styling dan Alpine.js untuk interaksi kecil (menu mobile, hero slider, modal/konfirmasi hapus), tanpa query di Blade.
- Memastikan seluruh teks tampilan dalam Bahasa Inggris, CSRF ada di semua form, output memakai `{{ }}`, dan setiap gambar memiliki `alt`.

### Bukti yang dikumpulkan

- File Blade layout, component, dan view di `resources/views/`.
- Output `npm run build` yang berhasil tanpa error.
- Tangkapan layar halaman publik dan admin pada lebar 1366 px dan 360 px.

### Cara menguji

- Jalankan `npm run build` untuk memverifikasi aset Vite terkompilasi bersih.
- Uji setiap alur di browser (pencarian, filter, paginasi, slider, menu mobile, konfirmasi hapus).
- Periksa responsivitas pada viewport 360 px dan 1366 px (tanpa horizontal scroll).
- Periksa DevTools console bebas error dan tidak ada teks Bahasa Indonesia tersisa pada antarmuka.

## 5. Deployment

### Tugas

- Menyiapkan project Supabase: PostgreSQL via connection pooler, nonaktifkan Data API, dan buat bucket Storage untuk unggahan gambar.
- Menyiapkan konfigurasi produksi untuk Vercel: `APP_URL`, HTTPS, session non-file (mis. `cookie` atau `database`), log ke `stderr`, serta disk Storage mengarah ke Supabase S3.
- Memastikan `.env` dan kredensial tidak ter-commit; `.env.example` hanya berisi nama variabel.
- Menjalankan migration dan seeder di database PostgreSQL Supabase (tanpa mengubah migration yang sudah dijalankan).
- Deploy aplikasi dan aset hasil Vite build ke Vercel.

### Bukti yang dikumpulkan

- URL Vercel yang dapat diakses publik.
- Daftar variabel environment (tanpa nilai rahasia) di `.env.example`.
- Log build/deploy Vercel sukses dan tangkapan layar aplikasi live (beranda, pelatihan bahari, jadwal kapal, login & dashboard admin).
- Tangkapan layar bukti file gambar tersimpan dan dimuat dari Supabase Storage.

### Cara menguji

- Akses URL produksi Vercel via HTTPS pada desktop (1366 px) dan mobile (360 px).
- Login sebagai admin, buat/ubah satu data dengan gambar, lalu pastikan tampil di halaman publik setelah refresh (memverifikasi penyimpanan persisten di Supabase Storage dan PostgreSQL).
- Login sebagai editor, pastikan dapat mengelola berita tetapi mendapat 403 saat membuka manajemen pengguna atau modul non-berita.
- Periksa tidak ada error 500 pada halaman publik, detail 404 untuk pelatihan yang belum terbit, dan aset CSS/JS termuat normal.
