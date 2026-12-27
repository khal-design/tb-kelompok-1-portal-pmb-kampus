# Portal PMB Kampus · Kelompok 1

Portal PMB Kampus merupakan sistem informasi untuk membantu proses Penerimaan Mahasiswa Baru (PMB) agar pengelolaan informasi dan data calon mahasiswa dapat dilakukan secara lebih terstruktur, efisien, dan terpusat.

## Akses Aplikasi (Live Demo)

Portal PMB Kampus dapat diakses melalui:

https://tb-kelompok-1-portal-pmb-kampus-production-34113082.up.railway.app

Pemeriksaan kondisi aplikasi dan database:

https://tb-kelompok-1-portal-pmb-kampus-production-34113082.up.railway.app/health

---

## Aplikasi Dasar

Buku tamu dari repository `cc-NIM-app` milik **[khal-design/khalis-studnt](https://github.com/khal-design/khalis-studnt)** dipilih sebagai aplikasi dasar pengembangan Portal PMB Kampus karena dapat digunakan sebagai fondasi pengelolaan data dan pencatatan informasi. Aplikasi tersebut dikembangkan dan disesuaikan dengan kebutuhan sistem Penerimaan Mahasiswa Baru.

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

Aplikasi awalnya direncanakan dideploy menggunakan Render, namun sejak Modul 12 deployment dipindahkan ke Railway (https://railway.com) dengan pertimbangan kemudahan pengelolaan domain dan variabel lingkungan. Database tetap menggunakan Neon PostgreSQL. Informasi rahasia seperti token dan kredensial disimpan melalui GitHub Secrets dan Railway Variables, bukan ditulis langsung di dalam kode sumber.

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

# PRAKTIKUM MODUL 11 – MONITORING, LOGGING, DAN OBSERVABILITAS

## Tentang Praktikum Modul 11

Praktikum Modul 11 membahas penerapan monitoring, logging, dan distributed tracing untuk mengamati kondisi serta kinerja Portal PMB Kampus. Kelompok menggunakan Prometheus untuk pengumpulan metrik, Grafana untuk visualisasi dan alert, Loki untuk pengelolaan log, Tempo untuk penyimpanan dan penelusuran trace, serta OpenTelemetry untuk instrumentasi aplikasi.

Praktikum juga mencakup pengujian performa menggunakan k6, penetapan Service Level Objectives (SLO), perhitungan error budget, pengujian konfigurasi worker, serta simulasi penanganan insiden.

## Teknologi Modul 11

- Docker dan Docker Compose
- PostgreSQL
- Grafana
- Prometheus
- Grafana Loki
- Grafana Tempo
- OpenTelemetry
- Grafana k6
- Grafana Alerting

## Cara Menjalankan Modul 11

Jalankan seluruh layanan menggunakan Docker Compose:

```bash
docker compose up -d --build
```

Periksa status container:

```bash
docker compose ps
```

Periksa kondisi aplikasi:

```bash
curl -i http://localhost:8080/health
```

Untuk melihat log aplikasi:

```bash
docker compose logs app
```

## Monitoring dan Observabilitas

Monitoring Portal PMB Kampus dilakukan melalui beberapa komponen:

| Komponen | Fungsi |
|---|---|
| Prometheus | Mengumpulkan dan menyimpan metrik aplikasi |
| Grafana | Menampilkan dashboard monitoring dan alert |
| Loki | Mengumpulkan serta mencari log aplikasi |
| Tempo | Menyimpan dan menelusuri distributed trace |
| OpenTelemetry | Mengirimkan data observabilitas dari aplikasi |
| k6 | Menguji performa aplikasi dengan beban virtual user |

Dashboard Grafana digunakan untuk memantau metrik seperti jumlah request, throughput, latency, P95, status aplikasi, dan availability berdasarkan metrik yang tersedia.

## Hasil Pengujian Worker

Pengujian dilakukan dengan beban 20 Virtual Users (VU) untuk membandingkan konfigurasi worker bawaan, 1 worker, dan 4 worker.

### Perbandingan hasil pengujian Khalishah

| Konfigurasi | Rata-rata k6 | P95 k6 | Throughput |
|---|---:|---:|---:|
| Worker bawaan | 160,88 ms | 378,85 ms | 17,10 req/s |
| 1 worker | 802,90 ms | 1.520 ms | 10,98 req/s |
| 4 worker | 112,67 ms | 371,01 ms | 17,78 req/s |

Berdasarkan hasil tersebut, konfigurasi 4 worker memberikan hasil terbaik pada pengujian Khalishah karena menghasilkan rata-rata waktu respons dan P95 terendah serta throughput tertinggi.

Dengan perkiraan penggunaan memori sekitar 9 MB untuk setiap proses worker, kebutuhan memori tambahan untuk 4 worker adalah sekitar 36 MB, di luar penggunaan memori proses utama aplikasi.

## Service Level Objectives (SLO)

SLO digunakan sebagai target tingkat layanan Portal PMB Kampus. Target yang digunakan dalam pengujian meliputi:

| SLI | Target SLO | Keterangan |
|---|---|---|
| P95 halaman utama | ≤ 2.000 ms | Waktu respons persentil ke-95 |
| Throughput | ≥ 15 req/s | Pengujian dengan 20 VU |
| Error rate HTTP 5xx | < 0,5% | Pengamatan selama 1 jam |
| Availability | ≥ 99,9% | Periode 30 hari |
| Gangguan hingga alert | ≤ 2 menit | Waktu deteksi gangguan |

## Error Budget

Dengan target availability sebesar 99,9% selama 30 hari atau 43.200 menit, perhitungan error budget adalah:

```text
Error Budget = (1 - 0,999) × 43.200 menit
             = 43,2 menit
```

Dengan demikian, toleransi downtime berdasarkan target availability tersebut adalah 43,2 menit dalam periode 30 hari.

Pengamatan uptime P10 mencatat 584 dari 584 pemeriksaan berhasil. Hasil ini menunjukkan keberhasilan 100% pada periode pengamatan tersebut, tetapi tidak dengan sendirinya membuktikan availability selama 30 hari penuh.

## Alerting dan Simulasi Insiden

Grafana Alerting digunakan untuk mendeteksi gangguan berdasarkan kondisi metrik aplikasi. Pengujian alert mencakup status Pending, Firing, dan Normal.

Pada simulasi E.2, kelompok melakukan pengujian gangguan database dan menjalankan prosedur penanganan insiden.

### Timeline Simulasi Insiden E.2

| Waktu WIB | Aktivitas | Penanggung Jawab | Hasil |
|---|---|---|---|
| 17:23:30 | Database dihentikan | Steven | Aplikasi mengalami gangguan |
| 17:23:40 | Alert Pending | Aldi | Gangguan mulai terdeteksi |
| 17:23:50 | Alert Firing | Aldi | Alert aktif |
| 17:24:10 | Penetapan SEV-3 | Khalishah | Tingkat insiden ditentukan |
| 17:24:25 | Mitigasi sesuai runbook | Andivo | Pemulihan dilakukan |
| 17:24:30 | Pemeriksaan `/health` | Andivo | HTTP 200 |
| 17:24:40 | Alert kembali Normal | Aldi | Status monitoring pulih |

Simulasi menunjukkan bahwa alert berubah menjadi Pending 10 detik setelah database dihentikan dan menjadi Firing 20 detik setelah penghentian database. Endpoint `/health` kembali memberikan HTTP 200 setelah tindakan mitigasi, kemudian alert kembali Normal.

## Dokumen Praktikum Modul 11

Dokumentasi Modul 11 mencakup:

- Hasil pengujian performa k6.
- Hasil perbandingan konfigurasi worker.
- Dashboard monitoring Grafana.
- Pengumpulan metrik Prometheus.
- Pengelolaan log menggunakan Loki.
- Distributed tracing menggunakan Tempo dan OpenTelemetry.
- Dokumentasi SLO dan error budget.
- Riwayat alert Grafana.
- Timeline dan evaluasi simulasi insiden.

## Hasil Praktikum Modul 11

Hasil Praktikum Modul 11 berupa penerapan monitoring, logging, dan distributed tracing pada Portal PMB Kampus. Kelompok juga melakukan pengujian performa, menetapkan target SLO, menghitung error budget, membandingkan konfigurasi worker, serta melaksanakan simulasi penanganan insiden menggunakan sistem alert dan runbook.

---

## Kesimpulan

Praktikum Modul 9, Modul 10, dan Modul 11 merupakan tahapan pengembangan Portal PMB Kampus yang saling berkaitan.

Modul 9 berfokus pada perancangan dan pembangunan aplikasi berbasis cloud. Modul 10 berfokus pada otomatisasi CI/CD, deployment, pengujian performa, serta pemantauan keandalan aplikasi. Sementara itu, Modul 11 berfokus pada monitoring, logging, distributed tracing, penetapan SLO, error budget, dan penanganan insiden.

Melalui ketiga praktikum tersebut, Portal PMB Kampus dikembangkan dengan memperhatikan aspek arsitektur, otomatisasi deployment, performa, ketersediaan, serta observabilitas sistem.
