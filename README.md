# Portal PMB Kampus · Kelompok 1

Portal PMB Kampus merupakan sistem informasi untuk membantu proses Penerimaan Mahasiswa Baru (PMB) agar pengelolaan informasi dan data calon mahasiswa dapat dilakukan secara lebih terstruktur, efisien, dan terpusat.

## Anggota

| NIM | Nama | Peran Modul 9 |
|---|---|---|
| 24161562019 | Moch. Khalishah Al Daffa | Dokumentasi dan Penulis ADR |
| 24161562013 | Aldi Yusron Fausi | Analis Solusi dan Biaya |
| 24161562045 | Steven Reydix Natalio Yudianto | Analis Kebutuhan |
| 24161562016 | Andivo Tegar | Perancang Diagram |

## Aplikasi dasar

Buku tamu dari repository `cc-NIM-app` milik **[khal-design/khalis-studnt]** dipilih sebagai aplikasi dasar pengembangan Portal PMB Kampus karena dapat digunakan sebagai fondasi pengelolaan data dan pencatatan informasi. Aplikasi tersebut akan dikembangkan dan disesuaikan dengan kebutuhan sistem Penerimaan Mahasiswa Baru.

## Cara Menjalankan

### Docker Compose (P7)

```bash
docker compose up -d --build
```

Akses aplikasi melalui:

`http://localhost:8080`

### Kubernetes (P8)

Manifest Kubernetes tersedia di:

`k8s/app.yaml`

## Dokumen Desain

- [Kebutuhan](docs/kebutuhan.md)
- [Keputusan](docs/keputusan.md)
- [Arsitektur](docs/arsitektur.md)
- [ADR](docs/adr/)

# Portal PMB Kampus · Kelompok 1

Portal PMB Kampus merupakan sistem informasi untuk membantu proses Penerimaan Mahasiswa Baru (PMB) agar pengelolaan informasi dan data calon mahasiswa dapat dilakukan secara lebih terstruktur, efisien, dan terpusat.

## Anggota

| NIM | Nama | Peran Modul 10 |
|---|---|---|
| 24161562019 | Moch. Khalishah Al Daffa | Penguji Performa dan Dokumentasi |
| 24161562013 | Aldi Yusron Fausi | Deploy, Secret, dan Availability |
| 24161562045 | Steven Reydix Natalio Yudianto | Penguji Fungsional dan Reliability |
| 24161562016 | Andivo Tegar Latuso | Integrator Pipeline CI/CD |

## Aplikasi Dasar

Buku tamu dari repository `cc-NIM-app` milik **[khal-design/khalis-studnt]** dipilih sebagai aplikasi dasar pengembangan Portal PMB Kampus karena dapat digunakan sebagai fondasi pengelolaan data dan pencatatan informasi. Aplikasi tersebut dikembangkan dan disesuaikan dengan kebutuhan sistem Penerimaan Mahasiswa Baru.

## Teknologi yang Digunakan

- Docker dan Docker Compose
- Git dan GitHub
- GitHub Actions untuk CI/CD
- Render untuk deployment aplikasi
- Neon sebagai database PostgreSQL terkelola
- Grafana k6 untuk pengujian performa
- UptimeRobot untuk monitoring availability

## Cara Menjalankan

### Docker Compose

Jalankan aplikasi menggunakan perintah:

```bash
docker compose up -d --build
```

Akses aplikasi melalui:

`http://localhost:8080`

Untuk memeriksa kondisi aplikasi dan database:

`http://localhost:8080/health`

### Pengujian Performa dengan k6

Pengujian dilakukan menggunakan skrip:

`tests/k6/uji.js`

Contoh menjalankan pengujian:

```bash
k6 run --vus 25 --duration 1m -e URL=http://localhost:8080 tests/k6/uji.js
```

Pengujian dilakukan pada beberapa tingkat beban, yaitu 25, 50, dan 100 Virtual Users (VU).

## Hasil Pengujian Performa

| VU | Throughput (req/s) | Rata-rata | P95 | Error Rate |
|---|---:|---:|---:|---:|
| 1 | 2,83 | 18,81 ms | 42,32 ms | 0% |
| 25 | 62,29 | 63 ms | 250,2 ms | 0% |
| 50 | 116,53 | 91,09 ms | 256,7 ms | 0% |
| 100 | 130,45 | 425,01 ms | 1.300 ms | 0% |

Hasil pengujian menunjukkan bahwa target P95 kurang dari 1 detik terpenuhi hingga 50 VU. Pada 100 VU, P95 mencapai 1.300 ms sehingga belum memenuhi target.

## Dokumen Pengujian

- [Hasil Pengujian k6](docs/hasil-k6.md)
- [Dokumentasi Bukti Pengujian](docs/hasil-pengujian/README.md)
- [Skrip Pengujian k6](tests/k6/uji.js)
- [Grafik P95 terhadap VU](docs/hasil-pengujian/grafik-p95-vs-vu.html)

## CI/CD dan Deployment

Pipeline CI/CD menggunakan GitHub Actions untuk menjalankan proses pengujian otomatis sebelum aplikasi dilanjutkan ke tahap deployment.

Aplikasi dideploy menggunakan Render dan database menggunakan Neon PostgreSQL. Informasi rahasia seperti token dan kredensial disimpan melalui konfigurasi Secrets, bukan ditulis langsung di dalam kode sumber.

## Monitoring dan Reliability

Monitoring dilakukan untuk mengamati ketersediaan aplikasi dan memastikan endpoint `/health` dapat memberikan informasi kondisi aplikasi serta database.

Pengujian reliability mencakup pemeriksaan kondisi aplikasi, pengamatan uptime, dan pengukuran waktu pemulihan ketika terjadi gangguan.

## Tujuan Praktikum

Praktikum Modul 10 bertujuan memahami penerapan CI/CD, deployment aplikasi berbasis cloud, pengujian fungsional, pengujian performa, serta monitoring availability dan reliability pada Portal PMB Kampus.
