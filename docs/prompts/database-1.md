Simpan prompt ini ke docs/prompts/database-1.md.
Siapkan proyek untuk PostgreSQL dan Supabase Storage:
- composer require league/flysystem-aws-s3-v3 "^3.0"
- Set 'throw' => true pada disk s3 agar unggahan gagal tidak tersimpan diam-diam
- Periksa migration, seeder, dan query yang tidak portabel
- Cegah admin menurunkan role akunnya sendiri, tambahkan test
- Tambahkan nama variabel AWS_* ke .env.example
Jangan mengubah .env atau menjalankan perintah database. Jalankan php artisan test.
