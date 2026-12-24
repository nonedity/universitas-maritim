# Catatan Perbaikan

## 24 Desember 2026 — Status jadwal kapal di masa depan

- **Masalah:** `SampleData::shipSchedules()` menandai jadwal KM Samudra Pratama yang berangkat 22 Januari 2027 dengan status `sailing`, padahal keberangkatannya masih di masa depan.
- **Perbaikan:** Status diubah menjadi `scheduled` di `app/Support/SampleData.php`.
- **Alasan:** Status `sailing` hanya untuk kapal yang sedang berlayar; jadwal mendatang harus berstatus `scheduled` agar konsisten dengan aturan data dan filter publik.
