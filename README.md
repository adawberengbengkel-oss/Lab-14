# Pertemuan 14 — Design Pattern Dasar (PBO)

- **Nama:** Rabiatul Adawiyah
- **NIM:** 24.24.032999
- **Program Studi:** Pendidikan Teknologi Informasi
- **Fakultas:** Bahasa Ilmu Pengetahuan dan Teknologi
- **Universitas:** Universitas Muhammadiyah Palangkaraya

## Analisis Singkat
- **Masalah 1 (Pembuatan objek notifikasi):** Pemilihan kanal kirim (`email` / `wa`) tersebar di kode pemanggil. **Pattern:** Factory Method (`NotifikasiFactory`). **Dampak:** Menambah kanal baru cukup di satu titik tanpa mengubah pemanggil.
- **Masalah 2 (Perhitungan nilai akhir):** Rumus nilai (`RataRata` vs `Berbobot` 30%/30%/40%) rawan percabangan `if/else`. **Pattern:** Strategy (`StrategiNilai` + `Rapor`). **Dampak:** Algoritma penilaian mudah diganti saat runtime.
