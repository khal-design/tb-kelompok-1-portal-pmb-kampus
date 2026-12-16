# ADR 0003: Pemilihan Provider dan Region Jakarta

- **Status:** Proposed
- **Tanggal:** 16 Desember 2026

## Konteks

Portal PMB Kampus merupakan aplikasi yang ditujukan untuk pengguna di Indonesia. Oleh karena itu, pemilihan penyedia cloud dan lokasi pusat data perlu mempertimbangkan performa akses, kemudahan pengelolaan, keamanan, dan kebutuhan kepatuhan terhadap peraturan yang berlaku.

## Keputusan

Memilih **Google Cloud Platform (GCP)** sebagai penyedia layanan cloud dengan region Jakarta, yaitu **asia-southeast2**.

Pemilihan ini dilakukan untuk mendukung akses pengguna di Indonesia dan mengurangi jarak geografis antara pengguna dengan layanan aplikasi.

Layanan pendukung yang direncanakan:
- Google Cloud Run untuk aplikasi.
- Google Cloud SQL untuk database PostgreSQL.
- Google Cloud Storage untuk penyimpanan dokumen.
- Cloud Monitoring untuk pemantauan layanan.

## Alternatif yang Dipertimbangkan

1. Amazon Web Services (AWS).
2. Google Cloud Platform (GCP) dengan region selain Jakarta.
3. Infrastruktur server yang dikelola secara mandiri.

GCP dipilih berdasarkan hasil penilaian kelompok dan kesesuaian dengan rancangan layanan yang telah ditentukan.

## Konsekuensi

**Positif:**
- Lokasi layanan lebih dekat dengan mayoritas pengguna di Indonesia.
- Layanan aplikasi dan database dapat diintegrasikan dalam satu ekosistem cloud.
- Mendukung pengelolaan dan pemantauan infrastruktur secara terpusat.

**Negatif:**
- Menimbulkan ketergantungan terhadap penyedia GCP.
- Penggunaan layanan cloud memerlukan biaya operasional.
- Perlu memperhatikan kepatuhan terhadap peraturan perlindungan data dan penyelenggaraan sistem elektronik.