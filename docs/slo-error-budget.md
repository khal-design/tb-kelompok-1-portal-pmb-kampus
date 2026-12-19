# SLO, SLI, dan Error Budget
## Portal PMB Kampus - Kelompok 1

## 1. Tujuan
Dokumen ini menjelaskan target tingkat layanan (SLO), indikator tingkat layanan (SLI), dan Error Budget Portal PMB Kampus.

## 2. Service Level Indicators (SLI)

Berdasarkan pengujian k6 dan Prometheus:

| Indikator | Hasil Pengukuran |
|---|---:|
| Average latency k6 | 160,88 ms |
| P95 latency k6 | 378,85 ms |
| Throughput | 17,10 req/s |
| HTTP error rate | 0% |
| Rata-rata latency GET / | 26,51 ms |
| Rata-rata latency GET /lambat | 332,36 ms |

## 3. Service Level Objectives (SLO)

| No. | Indikator | Target | Periode |
|---|---|---|---|
| 1 | Availability | >= 99,9% | Bulanan |
| 2 | P95 halaman utama | < 2 detik | Saat menerima beban |
| 3 | P95 formulir pendaftaran | < 2 detik | Saat menerima beban |
| 4 | P95 halaman pengumuman | < 2 detik | Saat menerima beban |

Target mengacu pada dokumen kebutuhan sistem Portal PMB Kampus.

## 4. Error Budget

Target availability sebesar 99,9% menghasilkan Error Budget sebesar 0,1%.

Perhitungan periode 30 hari:

- Total waktu: 30 x 24 x 60 = 43.200 menit.
- Error Budget: 100% - 99,9% = 0,1%.
- Downtime yang diizinkan: 43.200 x 0,001 = 43,2 menit.
- Batas downtime: 43 menit 12 detik.

Downtime aktual belum diukur sehingga burn rate availability aktual belum dapat ditentukan.

## 5. Hasil Pengujian Performa

| VU | Throughput | P95 | Error Rate |
|---:|---:|---:|---:|
| 1 | 2,83 req/s | 42,32 ms | 0% |
| 25 | 62,29 req/s | 250,2 ms | 0% |
| 50 | 116,53 req/s | 256,7 ms | 0% |
| 100 | 130,45 req/s | 1.300 ms | 0% |

Kapasitas aman berdasarkan threshold P95 1.000 ms adalah hingga 50 VU. Namun, hasil 100 VU masih memenuhi target kebutuhan awal P95 di bawah 2 detik.

## 6. Perbandingan Worker Apache

| Metrik | 1 Worker | 4 Worker |
|---|---:|---:|
| Average k6 | 802,90 ms | 112,67 ms |
| P95 k6 | 1.520 ms | 371,01 ms |
| Throughput | 10,98 req/s | 17,78 req/s |
| HTTP error rate | 0% | 0% |

Pengujian menunjukkan konfigurasi 4 worker menghasilkan waktu respons lebih rendah dan throughput lebih tinggi dibandingkan 1 worker.

## 7. Kesimpulan

Portal PMB Kampus menunjukkan hasil pengujian tanpa HTTP request gagal pada skenario yang dilakukan. Target availability ditetapkan sebesar 99,9% per bulan dengan Error Budget 43 menit 12 detik.

Pengukuran uptime aktual dan burn rate availability masih perlu dilakukan secara berkelanjutan. Pengujian performa menunjukkan peningkatan latency ketika beban mencapai 100 VU.

### Catatan Cakupan Pengujian

Pengujian performa yang dilakukan belum mencakup pengukuran
langsung pada halaman formulir pendaftaran dan halaman
pengumuman. Kedua target tersebut masih menjadi sasaran SLO
yang perlu divalidasi melalui pengujian lanjutan.
