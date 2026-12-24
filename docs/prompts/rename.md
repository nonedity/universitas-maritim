Baca AGENTS.md. Simpan prompt ini ke docs/prompts/rename.md.
Ganti identitas di app, resources, database, tests, config, docs/PRD.md,
README.md, dan .env.example:
- Sucky Maritime University -> Krakoa Maritime University
- Sucky Maritime -> Krakoa Maritime
- KM Sucky Nusantara -> KM Phoenix
- KM Samudra Pratama -> KM Storm
- KM Bahari Mandiri -> KM Cyclops
- *.suckymaritime.ac.id -> *.krakoa.example
Sesuaikan slug dan test yang terkait. Jangan ubah desain atau logika.
Jalankan php artisan test, lalu git grep -i sucky (selain docs/prompts).
