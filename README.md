# Portal PMB Kampus · Kelompok 1

Portal PMB Kampus merupakan sistem informasi untuk membantu proses Penerimaan Mahasiswa Baru (PMB) agar pengelolaan informasi dan data calon mahasiswa dapat dilakukan secara lebih terstruktur, efisien, dan terpusat.

## Aplikasi Dasar

Buku tamu dari repository `cc-NIM-app` milik **[khal-design/khalis-studnt]** dipilih sebagai aplikasi dasar pengembangan Portal PMB Kampus karena dapat digunakan sebagai fondasi pengelolaan data dan pencatatan informasi. Aplikasi tersebut dikembangkan dan disesuaikan dengan kebutuhan sistem Penerimaan Mahasiswa Baru.

---

# PRAKTIKUM MODUL 9 – CLOUD COMPUTING

## Tentang Praktikum Modul 9

Praktikum Modul 9 membahas perancangan dan pengembangan aplikasi berbasis Cloud Computing. Pada praktikum ini, kelompok mengembangkan Portal PMB Kampus melalui analisis kebutuhan, pemilihan teknologi cloud, perancangan arsitektur sistem, penggunaan Docker dan Kubernetes, serta dokumentasi keputusan arsitektur menggunakan Architecture Decision Records (ADR).

## Anggota Modul 9

| NIM | Nama | Peran Modul 9 |
|---|---|---|
| 24161562019 | Moch. Khalishah Al Daffa | Dokumentasi dan Penulis ADR |
| 24161562013 | Aldi Yusron Fausi | Analis Solusi dan Biaya |
| 24161562045 | Steven Reydix Natalio Yudianto | Analis Kebutuhan |
| 24161562016 | Andivo Tegar Latuso | Perancang Diagram |

## Teknologi Modul 9

- Docker dan Docker Compose
- Git dan GitHub
- Kubernetes
- PostgreSQL
- Google Cloud Run
- Cloud SQL
- Architecture Decision Records (ADR)

## Cara Menjalankan Modul 9

### Docker Compose (P7)

```bash
docker compose up -d --build
```

Akses aplikasi melalui:

`http://localhost:8080`

### Kubernetes (P8)

Manifest Kubernetes tersedia di:

`k8s/app.yaml`

## Dokumen Praktikum Modul 9

- [Kebutuhan Sistem](docs/kebutuhan.md)
- [Keputusan Arsitektur](docs/keputusan.md)
- [Arsitektur Sistem](docs/arsitektur.md)
- [Dokumen ADR](docs/adr/)

### Dokumen ADR

- [ADR 0001 – Pemilihan Google Cloud Run](docs/adr/0001-pemilihan-google-cloud-run.md)
- [ADR 0002 – Database Terkelola PostgreSQL](docs/adr/0002-database-terkelola-postgresql.md)
- [ADR 0003 – Pemilihan Provider Region Jakarta](docs/adr/0003-provider-region-jakarta.md)

## Hasil Praktikum Modul 9

Hasil Praktikum Modul 9 berupa dokumentasi kebutuhan sistem, analisis solusi dan biaya, diagram arsitektur, konfigurasi aplikasi berbasis container, serta keputusan arsitektur yang dicatat dalam dokumen ADR.

---

# PRAKTIKUM MODUL 10 – CI/CD DAN PENGUJIAN

## Tentang Praktikum Modul 10

Praktikum Modul 10 membahas penerapan Continuous Integration dan Continuous Deployment (CI/CD), deployment aplikasi berbasis cloud, serta pengujian kualitas dan keandalan sistem. Pada praktikum ini, kelompok menerapkan GitHub Actions untuk otomatisasi pipeline, melakukan deployment menggunakan Render dan Neon PostgreSQL, menjalankan pengujian fungsional dan performa menggunakan Grafana k6, serta memantau availability dan waktu pemulihan aplikasi.

## Anggota Modul 10

| NIM | Nama | Peran Modul 10 |
|---|---|---|
| 24161562019 | Moch. Khalishah Al Daffa | Penguji Performa dan Dokumentasi |
| 24161562013 | Aldi Yusron Fausi | Deploy, Secret, dan Availability |
| 24161562045 | Steven Reydix Natalio Yudianto | Penguji Fungsional dan Reliability |
| 24161562016 | Andivo Tegar Latuso | Integrator Pipeline CI/CD |

## Teknologi Modul 10

- Docker dan Docker Compose
- Git dan GitHub
- GitHub Actions untuk CI/CD
- Render untuk deployment aplikasi
- Neon sebagai database PostgreSQL terkelola
- Grafana k6 untuk pengujian performa
- UptimeRobot untuk monitoring availability

## Cara Menjalankan Modul 10

### Docker Compose

```bash
docker compose up -d --build
```

Akses aplikasi melalui:

`http://localhost:8080`

Pemeriksaan kondisi aplikasi dan database:

`http://localhost:8080/health`

### Pengujian Performa dengan k6

Skrip pengujian tersedia di:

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

Hasil pengujian menunjukkan target P95 kurang dari 1 detik terpenuhi hingga 50 VU. Pada 100 VU, P95 mencapai 1.300 ms sehingga belum memenuhi target.

## CI/CD dan Deployment

Pipeline CI/CD menggunakan GitHub Actions untuk menjalankan pengujian otomatis sebelum aplikasi dilanjutkan ke tahap deployment.

Aplikasi dideploy menggunakan Render dan database menggunakan Neon PostgreSQL. Informasi rahasia seperti token dan kredensial disimpan melalui konfigurasi Secrets, bukan ditulis langsung di dalam kode sumber.

## Monitoring dan Reliability

Monitoring dilakukan untuk mengamati ketersediaan aplikasi dan memastikan endpoint `/health` dapat memberikan informasi kondisi aplikasi serta database.

Pengujian reliability mencakup pemeriksaan kondisi aplikasi, pengamatan uptime, dan pengukuran waktu pemulihan ketika terjadi gangguan.

## Dokumen Praktikum Modul 10

- [Hasil Pengujian k6](docs/hasil-k6.md)
- [Dokumentasi Bukti Pengujian](docs/hasil-pengujian/README.md)
- [Skrip Pengujian k6](tests/k6/uji.js)
- [Grafik P95 terhadap VU](docs/hasil-pengujian/grafik-p95-vs-vu.html)

## Hasil Praktikum Modul 10

Hasil Praktikum Modul 10 berupa pipeline CI/CD, aplikasi yang telah dideploy ke cloud, dokumentasi pengujian fungsional dan performa, serta hasil pengamatan availability dan reliability Portal PMB Kampus.

---

## Kesimpulan

Praktikum Modul 9 dan Modul 10 merupakan tahapan pengembangan Portal PMB Kampus yang saling berkaitan. Modul 9 berfokus pada perancangan dan pembangunan aplikasi berbasis cloud, sedangkan Modul 10 berfokus pada otomatisasi CI/CD, deployment, pengujian performa, serta pemantauan keandalan aplikasi.
