Baca AGENTS.md dan docs/PRD.md. Simpan prompt ini ke docs/prompts/backend-N.md.
Beri rencana singkat, kerjakan hanya tahap ini, lalu jalankan php artisan test.

Buat CRUD admin untuk hero slider, program studi, fasilitas, testimoni, dan tautan. Sambutan dan visi-misi hanya bisa diedit. Gunakan ulang component dan logika unggah gambar yang ada.

- View memakai asset($image_path), sehingga gambar unggahan tidak akan tampil.
  Buat satu accessor image_url (trait): path "images/..." memakai asset(),
  selain itu Storage::url(). Pakai di semua view.
