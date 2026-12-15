# Portal PMB Kampus · Kelompok 1

Portal PMB Kampus merupakan sistem informasi untuk membantu proses Penerimaan Mahasiswa Baru (PMB) agar pengelolaan informasi dan data calon mahasiswa dapat dilakukan secara lebih terstruktur, efisien, dan terpusat.

## Anggota

| NIM | Nama | Peran (Tabel 0) |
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
