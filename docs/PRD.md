# PRD Portal Institusi Universitas Maritim Krakoa

## 1. Latar belakang dan tujuan

Portal profil resmi universitas maritim sebagai pusat informasi akademik, pelatihan bahari, dan jadwal kapal latih. Seluruh konten dikelola melalui panel admin.

## 2. Pengguna

- Pengunjung: calon mahasiswa, mahasiswa/taruna, orang tua, mitra industri pelayaran
- Editor: mengelola berita dan pengumuman
- Admin: mengelola seluruh konten dan pengguna

## 3. Fitur publik

- Beranda: hero slider, sambutan rektor, berita terbaru, pengumuman, pelatihan unggulan, jadwal kapal terdekat, testimoni
- Profil: visi dan misi
- Program studi dan fasilitas
- Berita dan pengumuman: daftar (paginasi), pencarian, detail
- **Pelatihan bahari (modul khusus):** daftar (paginasi), pencarian nama, filter kategori, detail beserta jadwal kapal terkait
- **Jadwal kapal latih (modul khusus):** daftar jadwal mendatang, filter bulan dan status
- Footer: kontak dan tautan sistem informasi

## 4. Fitur admin

Login, logout, dashboard ringkasan, dan CRUD: hero slider, sambutan, visi-misi, berita, pengumuman, program studi, fasilitas, testimoni, tautan, pelatihan bahari, jadwal kapal latih, pengguna.

Sambutan dan visi-misi hanya dapat diubah (tidak ditambah atau dihapus).

## 5. Hak akses

| Modul                                           | Admin | Editor      |
| ----------------------------------------------- | ----- | ----------- |
| Dashboard                                       | Ya    | Ya          |
| Berita dan pengumuman                           | Ya    | Ya          |
| Modul lain, termasuk pelatihan dan jadwal kapal | Ya    | Tidak (403) |
| Manajemen pengguna                              | Ya    | Tidak (403) |

Tidak ada registrasi publik. Akun dibuat oleh admin.

## 6. Data

| Tabel                | Kolom utama                                                                                                                                    |
| -------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------- |
| users                | name, email, password, role (admin/editor)                                                                                                     |
| posts                | user_id, type (news/announcement), title, slug (unik), excerpt, body, image_path, published_at                                                 |
| pages                | key (unik: welcome, vision_mission), title, body, image_path                                                                                   |
| study_programs       | name, slug (unik), degree, description, image_path                                                                                             |
| facilities           | name, description, image_path                                                                                                                  |
| hero_slides          | title, subtitle, image_path, link_url, sort_order, is_active                                                                                   |
| testimonials         | name, role, quote, photo_path, is_active                                                                                                       |
| site_links           | label, url, sort_order                                                                                                                         |
| **maritime_courses** | name, slug (unik), category, description, duration_days, requirements, certificate, image_path, is_published                                   |
| **ship_schedules**   | maritime_course_id (opsional), ship_name, departure_port, route, departs_at, returns_at, quota, status (scheduled/sailing/completed/cancelled) |

Relasi: satu `user` memiliki banyak `posts`; satu `maritime_course` memiliki banyak `ship_schedules`.

## 7. Aturan validasi modul khusus

- `duration_days` dan `quota` berupa bilangan bulat minimal 1
- `returns_at` tidak boleh sebelum `departs_at`
- Menghapus pelatihan tidak menghapus jadwal; relasinya dikosongkan
- Pelatihan yang belum terbit tidak tampil di halaman publik (404)

## 8. Kebutuhan non-fungsional

Responsif, seluruh teks antarmuka dalam Bahasa Inggris, validasi di server, CSRF, hash password, paginasi, slug unik, unggahan gambar JPG/PNG/WebP maksimal 2 MB.

## 9. Teknologi

- Lokal: Laravel 13, Blade, Tailwind CSS, Alpine.js, MySQL
- Online: Vercel, PostgreSQL Supabase, Supabase Storage (Data API nonaktif)
- Kode harus portabel: pakai Eloquent, hindari SQL khusus MySQL

## 10. Di luar lingkup

PMB online, SIAKAD, pembayaran, pendaftaran peserta pelatihan, pelacakan posisi kapal.

## 11. Kriteria selesai

- Konten yang disimpan admin tampil di halaman publik
- Pelatihan dan jadwal kapal berfungsi di halaman publik dan CRUD admin
- Editor ditolak (403) saat membuka manajemen pengguna
- Minimal 5 feature test lulus
- Tampilan rapi pada lebar 360 px dan 1366 px
- URL Vercel dapat diakses, halaman publik dan admin berfungsi
