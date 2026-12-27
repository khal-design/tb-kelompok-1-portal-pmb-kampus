# Dokumentasi Keamanan Praktikum 12

## 1. Ringkasan
Pemeriksaan keamanan dilakukan terhadap aplikasi Portal PMB kelompok.
Pengujian mencakup konfigurasi aplikasi, kerentanan image,
dependency, secret, infrastruktur, dan keamanan akun.

## 2. Temuan Keamanan

| No. | Temuan | Tingkat | Tindak Lanjut |
|---|---|---|---|
| 1 | File internal dapat diakses melalui HTTP | Tinggi | Batasi akses file internal |
| 2 | Header menampilkan versi Apache dan PHP | Rendah | Sembunyikan informasi versi |
| 3 | Image memiliki kerentanan CRITICAL dan HIGH | Tinggi | Evaluasi dan perbarui image |
| 4 | Konfigurasi Kubernetes belum sepenuhnya aman | Tinggi | Tambahkan securityContext |
| 5 | Proses Apache memiliki parent root | Sedang | Evaluasi konfigurasi non-root |
| 6 | Bucket memiliki temuan logging, versioning, dan KMS | Tinggi | Perbaiki konfigurasi bucket |
| 7 | Password pelatihan terdeteksi dalam konfigurasi | Tinggi | Hapus dan kelola secret dengan aman |

## 3. Hasil Pemeriksaan

- Composer audit normal: tidak ditemukan advisory.
- PHPStan level 5: tidak ditemukan error pada pemeriksaan normal.
- Trivy secret scan dasar: tidak ditemukan secret.
- Trivy config db-dev: 0 temuan.
- Trivy config bucket-p4: 3 temuan.
- Trivy image: masih ditemukan kerentanan CRITICAL dan HIGH.
- MFA: beberapa akun anggota telah menggunakan autentikasi multifaktor.

## 4. Kepatuhan Keamanan

Berdasarkan rekap sementara 20 checklist:
- Lulus: 7 item.
- Gagal: 4 item.
- Belum terverifikasi: 9 item.
- Kepatuhan sementara: 35%.

Target kepatuhan dalam modul adalah minimal 90%.
Hasil ini masih bersifat sementara karena beberapa bukti anggota belum lengkap.

## 5. Target Keamanan

1. Tidak ada kerentanan CRITICAL pada image.
2. Kerentanan HIGH memiliki rencana perbaikan.
3. Kepatuhan konfigurasi minimal 90%.
4. Tidak ada port database yang terbuka ke internet.
5. MFA aktif pada seluruh akun.
6. Tidak ada secret yang tersimpan di repository.
7. Tidak ada advisory dependency yang belum ditangani.
8. Kerentanan CRITICAL ditangani maksimal 3 hari.
9. Kerentanan HIGH ditangani maksimal 14 hari.

## 6. Risiko yang Diterima

Risiko yang belum dapat diperbaiki harus memiliki alasan penerimaan,
dampak yang dipahami, alternatif yang ditolak, dan waktu evaluasi ulang.
Penerimaan risiko harus disetujui oleh kelompok dan didokumentasikan.

## 7. Kesimpulan

Hasil pemeriksaan menunjukkan bahwa aplikasi masih memiliki beberapa
temuan keamanan yang perlu ditindaklanjuti. Kelompok memprioritaskan
pembatasan akses file internal, pengelolaan secret, perbaikan image,
dan penguatan konfigurasi infrastruktur. Dokumentasi ini menjadi
dasar pemantauan serta perbaikan keamanan berikutnya.
