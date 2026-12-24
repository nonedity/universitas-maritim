Baca AGENTS.md. Simpan prompt ini ke docs/prompts/database-2.md.
php artisan db:seed di PostgreSQL gagal: null value in column "email"
of relation "users" (akun Administrator).

1. Cek kesesuaian nama variabel antara config/portal.php, .env.example,
   dan DatabaseSeeder.
2. Di DatabaseSeeder, hentikan dengan pesan error yang jelas jika email
   atau password akun kosong. Jangan beri password bawaan di kode.
3. Tambahkan test untuk kondisi tersebut.
4. Jangan membaca atau mengubah .env, dan jangan menjalankan migrate
   atau db:seed. Jalankan php artisan test.
