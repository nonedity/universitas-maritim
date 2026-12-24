Baca AGENTS.md dan docs/PRD.md. Simpan prompt ini ke docs/prompts/backend-N.md.
Beri rencana singkat, kerjakan hanya tahap ini, lalu jalankan php artisan test.

Ganti semua data contoh dengan data database, tambahkan paginasi, pencarian, dan filter, lalu hapus SampleData. Pelatihan yang belum terbit harus 404. Jangan ubah desain. Test: pelatihan terbit tampil di publik, yang belum terbit 404.

- Status jadwal menjadi enum: sesuaikan schedule-table.blade.php dan
  IndexShipScheduleRequest.
- Hapus Carbon::parse di view, gunakan cast datetime di model.
- PublicPagesTest memakai RefreshDatabase dan seeder.
