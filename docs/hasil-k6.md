# Dokumentasi Hasil Pengujian Performa (k6)

## 1. Tujuan Pengujian

Pengujian dilakukan untuk mengetahui kemampuan aplikasi Portal PMB Kampus dalam menangani permintaan pengguna secara bersamaan serta mengukur waktu respons aplikasi.

## 2. Alat Pengujian

- Tools: k6 versi 2.4.0
- Script: `tests/k6/uji.js`
- Target: aplikasi Portal PMB Kampus yang dijalankan secara lokal.
- Endpoint: `GET /`, `GET /healthz`, dan `GET /health`.
- Parameter utama: jumlah Virtual Users (VU), durasi, RPS, waktu respons, dan HTTP Error Rate.

## 3. Skenario Pengujian

Pengujian dilakukan dalam dua tahap:

1. Smoke Test: 1 VU selama 30 detik.
2. Load Test: 25 VU, 50 VU, dan 100 VU, masing-masing selama 1 menit.

Pengujian menggunakan tiga HTTP request dalam setiap iterasi.

## 4. Hasil Pengujian

| VU | RPS | Average | P95 | Maximum | Error Rate |
|---:|---:|---:|---:|---:|---:|
| 1 | 2,83 | 18,81 ms | 42,32 ms | 141,76 ms | 0% |
| 25 | 62,29 | 63 ms | 250,2 ms | 3,84 s | 0% |
| 50 | 116,53 | 91,09 ms | 256,7 ms | 6,53 s | 0% |
| 100 | 130,45 | 425,01 ms | 1.300 ms | 8,34 s | 0% |

## 5. Analisis Hasil

Berdasarkan hasil pengujian, aplikasi mampu menangani peningkatan beban dari 1 hingga 50 VU dengan HTTP Error Rate sebesar 0%.

Pada 100 VU, HTTP Error Rate tetap 0%, tetapi P95 mencapai 1.300 ms sehingga melewati batas target 1.000 ms.

Throughput meningkat dari 116,53 req/s pada 50 VU menjadi 130,45 req/s pada 100 VU. Namun, P95 meningkat tajam dari 256,7 ms menjadi 1.300 ms.

Hal tersebut menunjukkan indikasi titik lutut (knee point) berada pada rentang 50–100 VU.

Nilai Maximum juga jauh lebih tinggi dibandingkan P95. Pada 100 VU, Maximum mencapai 8,34 detik. Artinya, terdapat beberapa request yang membutuhkan waktu respons jauh lebih lama.

## 6. Pemeriksaan Threshold

Threshold yang digunakan:
- `http_req_duration`: P95 di bawah 1.000 ms.
- `http_req_failed`: tingkat kegagalan di bawah 1%.

Hasil:
- Pengujian 1 VU: memenuhi threshold.
- Pengujian 25 VU: memenuhi threshold.
- Pengujian 50 VU: memenuhi threshold.
- Pengujian 100 VU: P95 tidak memenuhi threshold, sedangkan HTTP Error Rate tetap memenuhi threshold.

## 7. Kesimpulan

Berdasarkan pengujian ini, aplikasi Portal PMB Kampus memenuhi target waktu respons hingga 50 VU. Pada 100 VU, waktu respons P95 melewati batas yang ditentukan meskipun tidak ditemukan HTTP request yang gagal.

Kapasitas yang memenuhi target P95 dalam pengujian ini adalah hingga 50 VU. Indikasi titik lutut diperkirakan berada antara 50 dan 100 VU.

## 8. Bukti Pengujian

Bukti pengujian disimpan pada folder `docs/hasil-pengujian/`:

- `k6-smoke-1-vu.png.jpg`
- `k6-25-vu.png.jpg`
- `k6-50-vu.png.jpg`
- `k6-100-vu.png.jpg`
- `grafik-p95-vs-vu.png.jpg`
- `grafik-p95-vs-vu.html`