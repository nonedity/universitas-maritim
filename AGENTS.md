# Instruksi Agen: Portal Universitas Maritim

Proyek UAS individu. Sumber kebenaran fitur: `docs/PRD.md`. Desain acuan: folder `design/`.
Stack: Laravel 13, Blade, Tailwind CSS, Alpine.js, MySQL (lokal), PostgreSQL Supabase + Vercel (online).

## Cara kerja

- Baca bagian PRD dan file terkait sebelum menulis kode. Jangan membaca `vendor/`, `node_modules/`, `public/build/`.
- Kerjakan satu fitur per langkah. Untuk perubahan lebih dari 3 file, beri rencana singkat dulu.
- Ubah hanya yang diperlukan. Jangan menulis ulang file utuh atau merapikan kode di luar tugas.
- Jangan menambah fitur atau paket di luar PRD tanpa persetujuan.
- Jika ambigu dan berdampak pada data atau hak akses, tanyakan. Selain itu, pilih cara paling sederhana dan sebutkan asumsinya.
- Jawab dalam Bahasa Indonesia, ringkas. Jangan mengulang kode yang sudah ditulis ke file.

## Clean code

- Ikuti konvensi Laravel dan PSR-12. Nama kode dalam bahasa Inggris, teks tampilan dalam Bahasa Indonesia.
- Gunakan `php artisan make:*`, resource controller, dan route model binding.
- Controller tipis. Validasi di Form Request. Query yang dipakai ulang menjadi scope di model.
- Jangan membuat repository, service, atau interface jika hanya dipakai satu tempat. Buat service hanya untuk logika yang dipakai ulang (mis. unggah gambar).
- Pembuatan slug unik ditulis satu kali (trait `HasUniqueSlug`).
- Nilai tetap (role, tipe post, status jadwal) memakai PHP enum.
- Model memakai `$fillable` dan `casts`. Gunakan type hint dan return type.
- Komentar hanya untuk menjelaskan alasan, bukan isi kode.
- Hapus kode mati, `dd()`, `dump()`, dan `console.log`.

## Frontend

- Layout publik dan admin terpisah. Elemen berulang (card, input, tombol, alert, tabel) menjadi Blade component.
- Tailwind untuk styling, Alpine hanya untuk interaksi kecil (menu, slider, konfirmasi hapus).
- Tidak ada query di Blade.
- Mobile-first. Cek lebar 360 px dan 1366 px. Gambar punya `alt`.

## Database dan performa

- Harus jalan di MySQL dan PostgreSQL: Eloquent/Query Builder, tanpa raw SQL khusus MySQL.
- Pencarian memakai `whereLike()` (tidak membedakan huruf besar/kecil).
- Cegah N+1 dengan `with()`. Daftar selalu `paginate()`. Indeks pada slug, foreign key, dan kolom filter.
- Jangan mengubah migration yang sudah dijalankan di Supabase. Buat migration baru.

## Keamanan

- Semua route admin memakai middleware `auth` dan role. Editor hanya berita dan pengumuman.
- CSRF di semua form. Output memakai `{{ }}`. `{!! !!}` hanya untuk HTML yang sudah disanitasi.
- Unggahan: `image`, `mimes:jpg,jpeg,png,webp`, `max:2048`. Hapus file lama saat gambar diganti atau data dihapus.
- Jangan commit `.env`, API key, atau password. `.env.example` hanya berisi nama variabel. Kata sandi seeder dibaca dari env.

## Deployment (Vercel + Supabase)

- Gambar melalui facade `Storage` dengan disk dari konfigurasi, agar lokal dan Supabase (S3) memakai kode yang sama.
- Filesystem Vercel tidak permanen: jangan simpan unggahan lokal, session tidak memakai `file`, log ke `stderr`.
- Koneksi database memakai connection pooler Supabase. Data API dinonaktifkan.
- Aset dibangun dengan Vite. Periksa `APP_URL` dan HTTPS di produksi.

## Pengujian (minimal)

1. Editor mendapat 403 pada manajemen pengguna
2. Tamu diarahkan ke login saat membuka admin
3. Admin dapat membuat pelatihan bahari dan tampil di publik
4. Jadwal ditolak jika tanggal kembali sebelum tanggal berangkat
5. Slug tetap unik untuk judul yang sama
6. Editor dapat membuat berita

## Definisi selesai

`php artisan test` lulus, `./vendor/bin/pint` dijalankan, `npm run build` berhasil, sesuai PRD.
Jangan menyatakan lulus jika perintah belum dijalankan.

## Kewajiban UAS

- Setelah tiap fitur, jelaskan dalam 3-5 poin alur dan alasannya agar saya bisa menjawab saat demo.
- Simpan setiap prompt utama ke `docs/prompts/`.
- Perbarui `docs/catatan-perbaikan.md` setiap ada kesalahan agen yang diperbaiki.
