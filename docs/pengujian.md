# Laporan Pengujian Fungsional

## 1. Tujuan
Pengujian dilakukan untuk memeriksa fungsi aplikasi Buku Tamu PHP dan PostgreSQL serta penanganan input tidak valid.

## 2. Kriteria Pengujian

| ID | Skenario | Kriteria |
|---|---|---|
| F-01 | Membuka halaman utama | HTTP 200 |
| F-02 | Menyimpan nama tamu | HTTP 302 |
| F-03 | Mengirim nama kosong | HTTP 400 |
| F-04 | Mengirim nama berbentuk array | HTTP 400 |
| F-05 | Membuka halaman tidak tersedia | HTTP 404 |
| F-06 | Memeriksa kesehatan aplikasi dan database | HTTP 200 |
| F-07 | Memeriksa kesehatan saat database mati | HTTP 503 |

## 3. Hasil Pengujian

| ID | Hasil aktual | Status |
|---|---|---|
| F-01 | HTTP 200 | PASS |
| F-02 | HTTP 302 | PASS |
| F-03 | HTTP 400 | PASS |
| F-04 sebelum perbaikan | HTTP 500 | FAIL |
| F-04 setelah perbaikan | HTTP 400 | PASS |
| F-05 | HTTP 404 | PASS |
| F-06 | HTTP 200, db ok | PASS |
| F-07 | HTTP 503 saat database mati | PASS |
| F-07 pemulihan | HTTP 200 setelah database hidup | PASS |

## 4. Perbaikan Bug F-04

Kode sebelum perbaikan:

    $nama = trim($_POST["nama"] ?? "");

Kode setelah perbaikan:

    $nama = $_POST["nama"] ?? "";
    $nama = is_string($nama) ? trim($nama) : "";

Perbaikan mencegah input berbentuk array diproses oleh trim() dan menyebabkan HTTP 500. Input tidak valid sekarang ditolak dengan HTTP 400.

## 5. Kesimpulan

Pengujian menunjukkan bahwa fungsi aplikasi yang diuji berjalan sesuai kriteria. Bug F-04 berhasil ditemukan dan diperbaiki. Pengujian kondisi database mati dan pemulihan database juga berhasil dilakukan.
