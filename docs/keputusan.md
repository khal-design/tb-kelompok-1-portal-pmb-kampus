
# KEPUTUSAN ANALISIS SOLUSI DAN BIAYA PORTAL PMB

## 1. Pendahuluan

Portal Penerimaan Mahasiswa Baru (PMB) merupakan aplikasi berbasis web yang digunakan oleh calon mahasiswa untuk melakukan pendaftaran kuliah secara online. Sistem ini mengelola data pribadi calon mahasiswa, seperti NIK, nama, alamat, nilai akademik, serta dokumen persyaratan pendaftaran.

Berdasarkan kebutuhan tersebut, diperlukan pemilihan teknologi cloud yang mampu memberikan keamanan data, ketersediaan layanan, kemudahan pengelolaan, serta kemampuan menangani lonjakan pengguna pada masa pendaftaran dan pengumuman hasil seleksi.

Dokumen ini membandingkan beberapa alternatif layanan cloud dari dua penyedia, yaitu Google Cloud Platform (GCP) dan Amazon Web Services (AWS).

## 2. Analisis Regulasi dan Kepatuhan

### 2.1 Undang-Undang Perlindungan Data Pribadi

Portal PMB mengelola informasi pribadi calon mahasiswa sehingga pengelolaannya perlu memperhatikan Undang-Undang Nomor 27 Tahun 2022 tentang Perlindungan Data Pribadi (UU PDP).

Beberapa hal yang perlu diperhatikan:

1. Pengelola sistem harus memiliki dasar pemrosesan data pribadi yang sah.
2. Data pribadi hanya digunakan sesuai tujuan pendaftaran mahasiswa.
3. Pengelola wajib menjaga keamanan dan kerahasiaan data.
4. Akses terhadap data harus dibatasi sesuai kewenangan pengguna.
5. Data pribadi tidak boleh digunakan secara sembarangan atau disebarkan tanpa dasar yang sah.
6. Pengelola harus memiliki prosedur penanganan apabila terjadi kebocoran data.

Penerapan pada Portal PMB dilakukan melalui penggunaan HTTPS, enkripsi data, pengaturan hak akses, pencadangan data, serta pemantauan keamanan sistem.

### 2.2 Kewajiban Pendaftaran PSE

Penyelenggaraan Portal PMB juga perlu memperhatikan Peraturan Pemerintah Nomor 71 Tahun 2019 tentang Penyelenggaraan Sistem dan Transaksi Elektronik serta Permenkominfo Nomor 5 Tahun 2020 sebagaimana diubah dengan Permenkominfo Nomor 10 Tahun 2021.

Kewajiban pendaftaran PSE bergantung pada klasifikasi penyelenggaranya. Apabila portal dioperasikan oleh badan hukum atau pihak swasta dan termasuk dalam kategori PSE Lingkup Privat, kewajiban pendaftaran perlu dipenuhi sebelum sistem digunakan oleh pengguna.

Pendaftaran dilakukan melalui sistem OSS sesuai ketentuan yang berlaku.

Status kelembagaan perguruan tinggi perlu diperiksa terlebih dahulu untuk menentukan apakah Portal PMB termasuk PSE Lingkup Publik atau PSE Lingkup Privat.

### 2.3 Kesimpulan Regulasi

Pemilihan penyedia cloud harus memperhatikan keamanan data, lokasi penyimpanan, pengaturan akses, pencadangan, dan pengelolaan informasi pribadi.

Penggunaan layanan cloud tidak secara otomatis membuat sistem memenuhi seluruh ketentuan UU PDP. Tanggung jawab pengelolaan dan perlindungan data tetap harus diperhatikan oleh pihak pengelola Portal PMB.

## 3. Alternatif Solusi Cloud

Dalam analisis ini digunakan empat model layanan cloud dengan masing-masing dua alternatif provider.

### 3.1 Virtual Machine (VM)

Virtual Machine merupakan layanan komputasi yang menyediakan server virtual dengan sumber daya CPU, RAM, dan penyimpanan yang dapat diatur sesuai kebutuhan.

Alternatif layanan:
- AWS EC2.
- Google Compute Engine.

Kelebihan:
- Memiliki kontrol penuh terhadap sistem operasi dan konfigurasi server.
- Fleksibel untuk berbagai jenis aplikasi.
- Dapat disesuaikan dengan kebutuhan sumber daya.

Kekurangan:
- Membutuhkan pengelolaan server secara mandiri.
- Perlu konfigurasi keamanan dan pemeliharaan.
- Kapasitas perlu direncanakan agar mampu menghadapi lonjakan pengguna.

### 3.2 Platform as a Service (PaaS)

PaaS merupakan model layanan yang menyediakan platform untuk menjalankan aplikasi tanpa harus mengelola seluruh infrastruktur server.

Alternatif layanan:
- Google App Engine.
- AWS Elastic Beanstalk.

Kelebihan:
- Proses deployment aplikasi lebih sederhana.
- Pengelolaan infrastruktur lebih praktis.
- Mendukung pengembangan dan pembaruan aplikasi.

Kekurangan:
- Pengaturan infrastruktur lebih terbatas dibandingkan VM.
- Beberapa konfigurasi bergantung pada platform penyedia.
- Biaya bergantung pada penggunaan sumber daya.

### 3.3 Kubernetes

Kubernetes merupakan teknologi orkestrasi container yang digunakan untuk mengelola, menjalankan, dan melakukan penskalaan aplikasi berbasis container.

Alternatif layanan:
- Google Kubernetes Engine (GKE).
- Amazon Elastic Kubernetes Service (EKS).

Kelebihan:
- Mendukung pengelolaan aplikasi dalam jumlah banyak.
- Memiliki kemampuan scaling.
- Cocok untuk sistem dengan arsitektur microservices.

Kekurangan:
- Konfigurasi relatif kompleks.
- Membutuhkan pengetahuan teknis lebih tinggi.
- Biaya pengelolaan dapat meningkat karena komponen infrastruktur tambahan.

### 3.4 Serverless

Serverless merupakan model komputasi cloud yang memungkinkan aplikasi berjalan tanpa pengelolaan server secara langsung oleh pengembang.

Alternatif layanan:
- Google Cloud Run.
- AWS Lambda.

Kelebihan:
- Kapasitas dapat menyesuaikan permintaan pengguna.
- Mengurangi kebutuhan pengelolaan server.
- Pembayaran dapat disesuaikan dengan penggunaan layanan.
- Cocok untuk aplikasi dengan pola penggunaan yang berubah-ubah.

Kekurangan:
- Memiliki batasan konfigurasi dan waktu eksekusi tertentu.
- Perlu memperhatikan kemungkinan cold start.
- Ketergantungan terhadap layanan provider perlu diperhitungkan.

## 4. Kriteria Penilaian

Penilaian dilakukan menggunakan enam kriteria dengan total bobot sebesar 100.

| Kriteria | Bobot |
|---|---:|
| Biaya | 25 |
| Keamanan | 20 |
| Kemudahan Pengelolaan | 15 |
| Skalabilitas | 15 |
| Kemampuan Menghadapi Lonjakan Pengguna | 15 |
| Kepatuhan Regulasi | 10 |
| **Total** | **100** |

### 4.1 Skala Penilaian

Setiap alternatif diberikan skor antara 1 sampai 5.

| Skor | Keterangan |
|---|---|
| 1 | Sangat Kurang |
| 2 | Kurang |
| 3 | Cukup |
| 4 | Baik |
| 5 | Sangat Baik |

Semakin tinggi skor, semakin baik alternatif tersebut berdasarkan kriteria yang dinilai.

### 4.2 Rumus Perhitungan

Nilai akhir dihitung menggunakan rumus:

Nilai Akhir = Σ (Bobot × Skor) / 100

Alternatif dengan nilai akhir tertinggi menjadi kandidat solusi terbaik.

## 5. Matriks Keputusan Cloud

Penilaian berikut merupakan penilaian awal berdasarkan karakteristik layanan dan asumsi kebutuhan Portal PMB. Skor bukan hasil benchmark langsung atau pengukuran performa aplikasi.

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

### 5.1 Alasan Penilaian

**AWS EC2 dan Google Compute Engine**

Kedua layanan memberikan fleksibilitas tinggi dalam pengaturan server. Namun, pengelolaan dan pemeliharaan server masih membutuhkan tenaga teknis sehingga biaya operasional dan kemudahan pengelolaan mendapatkan skor sedang.

**Google App Engine**

Menyediakan platform untuk menjalankan aplikasi tanpa harus mengelola server secara penuh. Layanan ini cukup mudah digunakan dan mendukung penskalaan aplikasi.

**AWS Elastic Beanstalk**

Mempermudah proses deployment dan pengelolaan aplikasi. Namun, beberapa komponen infrastruktur masih perlu diperhatikan dan dikelola.

**Google Kubernetes Engine dan Amazon EKS**

Memiliki kemampuan skalabilitas dan pengelolaan container yang baik. Namun, kompleksitas konfigurasi serta kebutuhan sumber daya teknis membuat biaya dan kemudahan pengelolaan mendapatkan skor lebih rendah.

**Google Cloud Run**

Mendukung deployment aplikasi berbasis container, penskalaan otomatis, serta pembayaran berdasarkan penggunaan. Hal tersebut sesuai dengan pola penggunaan Portal PMB yang mengalami lonjakan pada periode tertentu.

**AWS Lambda**

Mendukung komputasi berdasarkan permintaan dan penskalaan otomatis. Namun, terdapat batasan eksekusi fungsi sehingga arsitektur aplikasi perlu disesuaikan.

### 5.2 Hasil Penilaian Awal

Berdasarkan bobot dan skor di atas, Google Cloud Run memperoleh nilai tertinggi, yaitu 4,70 dari 5.

Dengan demikian, Google Cloud Run menjadi kandidat utama untuk implementasi Portal PMB.

## 6. Uji Kepekaan

Uji kepekaan dilakukan untuk mengetahui apakah perubahan bobot kriteria dapat memengaruhi hasil keputusan.

Pada pengujian ini, bobot biaya yang semula 25 dinaikkan menjadi 35. Bobot keamanan diturunkan dari 20 menjadi 10 sehingga total bobot tetap 100.

| Kriteria | Bobot Awal | Bobot Pengujian |
|---|---:|---:|
| Biaya | 25 | 35 |
| Keamanan | 20 | 10 |
| Kemudahan Pengelolaan | 15 | 15 |
| Skalabilitas | 15 | 15 |
| Kemampuan Menghadapi Lonjakan | 15 | 15 |
| Kepatuhan Regulasi | 10 | 10 |
| **Total** | **100** | **100** |

Setelah dilakukan perubahan bobot, Google Cloud Run tetap memperoleh nilai tertinggi.

Hal ini menunjukkan bahwa keputusan awal masih stabil ketika bobot biaya ditingkatkan sebesar 10 poin dan bobot keamanan dikurangi sebesar 10 poin.

## 7. Keputusan Akhir

Berdasarkan hasil analisis alternatif, kriteria penilaian, dan uji kepekaan, solusi yang direkomendasikan untuk Portal PMB adalah Google Cloud Run.

### 7.1 Teknologi yang Dipilih

- Model layanan: Serverless Container.
- Provider: Google Cloud Platform.
- Layanan utama: Google Cloud Run.
- Model deployment: Public Cloud.
- Region: Jakarta (asia-southeast2).

Google Cloud Run dipilih karena mendukung penskalaan otomatis, pengelolaan aplikasi berbasis container, dan penggunaan sumber daya yang fleksibel.

Region Jakarta dipilih untuk mendekatkan lokasi layanan dengan mayoritas pengguna Portal PMB di Indonesia.

### 7.2 Gambaran Arsitektur

Komponen yang direncanakan:

1. Cloud Run untuk menjalankan aplikasi Portal PMB.
2. Cloud SQL untuk menyimpan data calon mahasiswa.
3. Cloud Storage untuk menyimpan dokumen pendaftaran.
4. Cloud Monitoring untuk memantau performa dan penggunaan layanan.
5. IAM untuk mengatur hak akses pengguna dan administrator.

Seluruh komponen perlu dikonfigurasi dengan memperhatikan keamanan dan lokasi penyimpanan data.

### 7.3 Risiko Vendor Lock-in

Penggunaan layanan dari satu provider dapat menimbulkan ketergantungan terhadap teknologi dan fasilitas yang disediakan provider tersebut.

Beberapa risiko yang mungkin terjadi:
- Kesulitan memindahkan aplikasi ke provider lain.
- Perbedaan konfigurasi layanan.
- Ketergantungan terhadap layanan database dan penyimpanan tertentu.
- Biaya migrasi apabila ingin berpindah provider.

### 7.4 Strategi Mengurangi Vendor Lock-in

Untuk mengurangi risiko tersebut, beberapa langkah yang dapat dilakukan adalah:

1. Menggunakan Docker container agar aplikasi lebih mudah dipindahkan.
2. Menggunakan database PostgreSQL yang dapat dijalankan pada berbagai penyedia layanan.
3. Melakukan backup data secara berkala.
4. Menyimpan source code dan konfigurasi aplikasi di repository GitHub.
5. Menggunakan teknologi yang mendukung standar terbuka.

## 8. Kesimpulan

Berdasarkan analisis yang telah dilakukan, Google Cloud Run merupakan alternatif yang direkomendasikan untuk Portal PMB.

Layanan ini dinilai sesuai dengan pola penggunaan sistem yang mengalami perubahan jumlah pengguna selama masa pendaftaran. Kemampuan penskalaan otomatis dan pengelolaan aplikasi berbasis container dapat membantu pengelola dalam menjalankan sistem secara lebih praktis.

Meskipun demikian, implementasi tetap perlu memperhatikan estimasi biaya berdasarkan beban aktual, pengamanan data pribadi, kepatuhan regulasi, serta strategi pencadangan dan pemulihan sistem.

## 9. Referensi

1. Undang-Undang Republik Indonesia Nomor 27 Tahun 2022 tentang Perlindungan Data Pribadi.
   https://jdih.komdigi.go.id/produk_hukum/view/id/832

2. Peraturan Pemerintah Nomor 71 Tahun 2019 tentang Penyelenggaraan Sistem dan Transaksi Elektronik.

3. Permenkominfo Nomor 5 Tahun 2020 tentang Penyelenggara Sistem Elektronik Lingkup Privat.
   https://jdih.komdigi.go.id/produk_hukum/view/id/759

4. Google Cloud Run Documentation.
   https://cloud.google.com/run/docs

5. AWS Lambda Documentation.
   https://docs.aws.amazon.com/lambda/

6. AWS EC2 Documentation.
   https://docs.aws.amazon.com/ec2/

7. Google Cloud Locations.
   https://cloud.google.com/about/locations/
