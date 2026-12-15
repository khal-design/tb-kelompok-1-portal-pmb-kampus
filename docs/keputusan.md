
# KEPUTUSAN ANALISIS SOLUSI DAN BIAYA PORTAL PMB

## 1. Pendahuluan

Portal PMB merupakan aplikasi berbasis web yang digunakan calon mahasiswa untuk melakukan pendaftaran kuliah secara online.

Sistem ini membutuhkan layanan cloud yang aman, mudah dikelola, dan mampu menangani banyak pengguna ketika pendaftaran berlangsung.

## 2. Analisis Regulasi

Portal PMB menyimpan data pribadi calon mahasiswa, seperti NIK, nama, alamat, dan nilai. Oleh karena itu, sistem harus memperhatikan:

1. UU No. 27 Tahun 2022 tentang Perlindungan Data Pribadi (UU PDP).
2. PP No. 71 Tahun 2019 tentang Penyelenggaraan Sistem dan Transaksi Elektronik.
3. Permenkominfo No. 5 Tahun 2020 tentang Penyelenggara Sistem Elektronik Lingkup Privat beserta perubahannya.

Pengelola juga perlu memeriksa kewajiban pendaftaran PSE sesuai jenis penyelenggaranya.

## 3. Alternatif Layanan Cloud

Terdapat empat model cloud yang dibandingkan:

| Model | Provider 1 | Provider 2 |
|---|---|---|
| VM | AWS EC2 | Google Compute Engine |
| PaaS | Google App Engine | AWS Elastic Beanstalk |
| Kubernetes | Google Kubernetes Engine | Amazon EKS |
| Serverless | Google Cloud Run | AWS Lambda |

Penjelasan singkat:

- **VM:** Menyediakan server virtual yang dapat diatur sendiri.
- **PaaS:** Memudahkan menjalankan aplikasi tanpa mengelola seluruh server.
- **Kubernetes:** Mengelola aplikasi menggunakan container.
- **Serverless:** Menjalankan aplikasi tanpa mengelola server secara langsung.

## 4. Kriteria Penilaian

Penilaian menggunakan enam kriteria:

| Kriteria | Bobot |
|---|---:|
| Biaya | 25 |
| Keamanan | 20 |
| Kemudahan pengelolaan | 15 |
| Skalabilitas | 15 |
| Kemampuan menghadapi lonjakan pengguna | 15 |
| Kepatuhan regulasi | 10 |
| **Total** | **100** |

Skor penilaian menggunakan angka 1 sampai 5, dengan 1 berarti sangat kurang dan 5 berarti sangat baik.

Rumus perhitungan:

**Nilai Akhir = Σ (Bobot × Skor) / 100**

## 5. Hasil Matriks Keputusan

Penilaian berikut merupakan perkiraan berdasarkan karakteristik masing-masing layanan cloud.

| Alternatif | Biaya | Keamanan | Kemudahan | Skalabilitas | Lonjakan | Regulasi |
|---|---:|---:|---:|---:|---:|---:|
| AWS EC2 | 3 | 4 | 3 | 3 | 3 | 4 |
| Google Compute Engine | 3 | 4 | 3 | 3 | 3 | 4 |
| Google App Engine | 4 | 4 | 4 | 4 | 4 | 4 |
| AWS Elastic Beanstalk | 3 | 4 | 3 | 4 | 4 | 4 |
| Google Kubernetes Engine | 2 | 5 | 2 | 5 | 5 | 4 |
| Amazon EKS | 2 | 5 | 2 | 5 | 5 | 4 |
| Google Cloud Run | 5 | 4 | 5 | 5 | 5 | 4 |
| AWS Lambda | 4 | 4 | 4 | 5 | 5 | 4 |

Hasil perhitungan awal menunjukkan Google Cloud Run memperoleh nilai tertinggi, yaitu 4,70 dari 5.

Google Cloud Run dipilih sebagai kandidat utama karena mudah digunakan, dapat menyesuaikan kapasitas secara otomatis, dan cocok untuk aplikasi yang mengalami lonjakan pengguna.

Penilaian ini merupakan asumsi awal, bukan hasil pengujian langsung.

## 6. Uji Kepekaan

Uji kepekaan dilakukan dengan menaikkan bobot biaya sebesar 10 poin dan menurunkan bobot keamanan sebesar 10 poin.

| Kriteria | Bobot Awal | Bobot Baru |
|---|---:|---:|
| Biaya | 25 | 35 |
| Keamanan | 20 | 10 |
| Kemudahan pengelolaan | 15 | 15 |
| Skalabilitas | 15 | 15 |
| Kemampuan menghadapi lonjakan | 15 | 15 |
| Kepatuhan regulasi | 10 | 10 |
| **Total** | **100** | **100** |

Hasil pengujian menunjukkan Google Cloud Run tetap menjadi alternatif dengan nilai tertinggi. Artinya, perubahan bobot tersebut tidak mengubah keputusan awal.

## 7. Keputusan Akhir

Berdasarkan hasil perbandingan, solusi yang direkomendasikan adalah:

- Provider: Google Cloud Platform.
- Layanan: Google Cloud Run.
- Model: Serverless.
- Deployment: Public Cloud.
- Region: Jakarta (asia-southeast2).

Layanan pendukung yang direncanakan:

1. Cloud SQL untuk database.
2. Cloud Storage untuk menyimpan dokumen pendaftaran.
3. Cloud Monitoring untuk memantau aplikasi.

### Risiko Vendor Lock-in

Risiko vendor lock-in adalah ketergantungan terhadap satu penyedia cloud.

Cara menguranginya:

1. Menggunakan Docker agar aplikasi mudah dipindahkan.
2. Melakukan backup database secara rutin.
3. Menyimpan kode program di GitHub.
4. Menggunakan database yang mendukung standar umum seperti PostgreSQL.

## 8. Kesimpulan

Google Cloud Run direkomendasikan untuk Portal PMB karena mudah dikelola, mendukung penskalaan otomatis, dan sesuai untuk aplikasi dengan jumlah pengguna yang berubah-ubah.

Penggunaan layanan ini tetap harus memperhatikan biaya, keamanan data pribadi, dan pencadangan data.

## 9. Referensi

1. UU No. 27 Tahun 2022 tentang Perlindungan Data Pribadi.
2. PP No. 71 Tahun 2019 tentang Penyelenggaraan Sistem dan Transaksi Elektronik.
3. Permenkominfo No. 5 Tahun 2020 tentang PSE Lingkup Privat.
4. Dokumentasi Google Cloud: https://cloud.google.com/run/docs
5. Dokumentasi AWS: https://docs.aws.amazon.com/
