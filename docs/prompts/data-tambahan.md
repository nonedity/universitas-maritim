Baca AGENTS.md dan docs/PRD.md. Simpan prompt ini ke docs/prompts/data-tambahan.md.
Buat database/seeders/DemoContentSeeder.php, terpisah dari DatabaseSeeder.

Tambahkan data realistis dalam bahasa Inggris, bertema universitas maritim:
- 12 berita dan 6 pengumuman, tanggal terbit tersebar 6 bulan terakhir
- 8 pelatihan bahari dari beberapa kategori, 1 di antaranya belum terbit
- 15 jadwal kapal latih (KM Phoenix, KM Storm, KM Cyclops): sebagian
  completed atau cancelled di masa lalu, 1 sailing hari ini, sisanya
  scheduled di masa depan
- 4 program studi, 4 fasilitas, 4 testimoni

Aturan:
- Pakai firstOrCreate dengan kunci unik (slug atau nama) agar tidak ganda
  jika dijalankan ulang. Jangan mengubah atau menghapus data yang ada.
- returns_at tidak boleh sebelum departs_at, dan status sesuai tanggal
- Gunakan relasi dan enum yang ada, jangan hardcode id
- Gambar memakai berkas yang ada di public/images, tanpa URL eksternal
- Tambahkan test: seeder dijalankan dua kali, jumlah data tetap
Jangan jalankan db:seed atau migrate ke database. Jalankan php artisan test.
