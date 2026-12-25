# Prompt - Perbaikan Screenshot Desain Stitch

```text
Baca AGENTS.md. Simpan prompt ini ke docs/prompts/fix-design-screenshots.md.

Masalah: semua file di design/screenshots/ berekstensi .png, tetapi isinya
HTML halaman login Google.

1. Ambil ulang setiap layar proyek Stitch portal-institusi lewat Stitch MCP.
2. Unduh gambar dari URL unduhan screenshot yang diberikan MCP, bukan dari
   URL halaman Stitch. Ikuti redirect.
3. Verifikasi setiap file adalah PNG atau JPEG asli (cek byte awal file,
   bukan ekstensinya) dan tampilkan ukuran pikselnya.
4. Periksa juga file HTML di design/: laporkan yang ternyata halaman login.
5. Jika unduhan tetap menghasilkan halaman login, hentikan dan laporkan.
   Jangan membuat gambar pengganti atau screenshot dari aplikasi Laravel.

Jangan mengubah kode aplikasi, jangan menampilkan atau menyimpan API key.
```
