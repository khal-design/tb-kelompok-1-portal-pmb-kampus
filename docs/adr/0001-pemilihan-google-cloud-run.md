# ADR 0001: Pemilihan Google Cloud Run

- **Status:** Proposed
- **Tanggal:** 16 Desember 2026

## Konteks

Portal PMB Kampus membutuhkan layanan aplikasi web yang mampu menangani peningkatan jumlah pengguna pada masa pendaftaran. Beban penggunaan diperkirakan meningkat pada periode tertentu, terutama menjelang penutupan pendaftaran dan pengumuman hasil seleksi.

Oleh karena itu, diperlukan layanan komputasi yang fleksibel, mudah dikelola, dapat melakukan penskalaan otomatis, dan efisien dari sisi biaya.

## Keputusan

Memilih **Google Cloud Run** sebagai layanan untuk menjalankan aplikasi Portal PMB Kampus.

Cloud Run dipilih karena mendukung pendekatan serverless, penskalaan otomatis, dan penggunaan sumber daya sesuai kebutuhan aplikasi.

Berdasarkan matriks penilaian kelompok, Cloud Run memperoleh nilai tertimbang **4,70 dari 5**.

## Alternatif yang Dipertimbangkan

1. Google Compute Engine: membutuhkan pengelolaan mesin virtual secara mandiri.
2. AWS EC2: membutuhkan pengelolaan server dan konfigurasi infrastruktur.
3. Google App Engine: alternatif platform aplikasi terkelola.
4. AWS Elastic Beanstalk: alternatif deployment aplikasi terkelola.
5. Google Kubernetes Engine dan Amazon EKS: menawarkan fleksibilitas tinggi, tetapi menambah kompleksitas pengelolaan.
6. AWS Lambda: alternatif komputasi serverless.

## Konsekuensi

**Positif:**
- Penskalaan aplikasi dapat dilakukan secara otomatis.
- Pengelolaan server menjadi lebih sederhana.
- Sumber daya dapat menyesuaikan kebutuhan aplikasi.
- Cocok untuk menghadapi lonjakan pengguna.

**Negatif:**
- Bergantung pada layanan Google Cloud.
- Perlu memperhatikan konfigurasi dan batas penggunaan layanan.
- Perlu penyesuaian aplikasi agar sesuai dengan lingkungan Cloud Run.