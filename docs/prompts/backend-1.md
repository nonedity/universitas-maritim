Baca AGENTS.md dan docs/PRD.md. Simpan prompt ini ke docs/prompts/backend-1.md.
Beri rencana singkat, kerjakan hanya tahap ini, lalu jalankan php artisan test.

Buat migration, enum, model, relasi, factory, dan seeder untuk semua tabel di PRD, termasuk maritime_courses dan ship_schedules. Isi seeder dari SampleData. Akun admin dan editor dibaca dari env lewat config, nama variabelnya ditambahkan ke .env.example. Jalankan migrate:fresh --seed.

- Ganti user "Test User" di DatabaseSeeder dengan admin dan editor dari env.
- .env.example: DB_CONNECTION=mysql, FILESYSTEM_DISK=public, tambah ADMIN_* dan EDITOR_*.
- Jangan hardcode user_id atau maritime_course_id saat seeding, pakai relasi.
- Data jadwal berstatus "sailing" padahal berangkat di masa depan, ubah menjadi "scheduled".
