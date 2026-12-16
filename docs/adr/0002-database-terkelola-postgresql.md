# ADR 0002: Pemilihan Database PostgreSQL Terkelola

- **Status:** Proposed
- **Tanggal:** 16 Desember 2026

## Konteks

Portal PMB Kampus membutuhkan database untuk menyimpan data calon mahasiswa, informasi pendaftaran, dokumen, serta status pembayaran.

Database harus dapat dikelola dengan baik, memiliki dukungan pencadangan, dan terintegrasi dengan layanan aplikasi yang digunakan.

## Keputusan

Memilih **PostgreSQL pada Google Cloud SQL** sebagai layanan database terkelola.

PostgreSQL dipilih karena mendukung pengelolaan data relasional, transaksi, serta penggunaan standar SQL. Google Cloud SQL digunakan untuk mengurangi kebutuhan pengelolaan database secara mandiri.

## Alternatif yang Dipertimbangkan

1. MySQL: database relasional yang juga dapat digunakan untuk aplikasi.
2. PostgreSQL yang dikelola sendiri: membutuhkan pengelolaan server, keamanan, dan pencadangan secara mandiri.
3. Database NoSQL: tidak menjadi pilihan utama karena kebutuhan utama sistem menggunakan data relasional.

## Konsekuensi

**Positif:**
- Pengelolaan database lebih terstruktur.
- Mendukung transaksi dan relasi antartabel.
- Mendapat dukungan layanan terkelola dari Cloud SQL.
- Mendukung pencadangan dan pemulihan data.

**Negatif:**
- Menimbulkan biaya penggunaan layanan database.
- Bergantung pada layanan Google Cloud SQL.
- Memerlukan konfigurasi keamanan dan hak akses yang tepat.