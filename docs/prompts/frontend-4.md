Baca AGENTS.md dan file view yang menampilkan hero slider di halaman beranda.

Ubah hero slider agar berpindah slide secara otomatis (auto-slide) setiap 5 detik menggunakan Alpine.js (tanpa menambah paket baru).

Ketentuan:
- Hanya jalankan auto-slide jika jumlah slide lebih dari 1.
- Jeda (pause) auto-slide saat kursor diarahkan ke slider (mouseenter) atau saat fokus berada di dalam slider, dan lanjutkan lagi saat mouseleave/focusout.
- Saat pengguna klik tombol prev/next atau indikator dot, reset timer interval agar perpindahan tidak bertabrakan.
- Hormati preferensi aksesibilitas `prefers-reduced-motion: reduce` (jangan auto-slide jika pengguna mengaktifkannya).
- Bersihkan interval saat komponen dihancurkan (`destroy()`).
- Pastikan tampilan dan transisi tetap rapi pada lebar 360 px dan 1366 px.
- Jangan mengubah controller, model, atau migration yang tidak terkait.

Setelah selesai, jalankan `npm run build` dan `php artisan test`, lalu jelaskan singkat perubahan yang dibuat.
