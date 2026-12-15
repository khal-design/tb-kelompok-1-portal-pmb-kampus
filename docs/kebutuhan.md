# KEBUTUHAN
Kebutuhan Sistem – Portal PMB Kampus (Kasus No. 1)
1. Workload
- Jenis: Web dan penyimpanan data, karena calon mahasiswa menggunakan portal melalui browser untuk membuat akun, mengisi formulir, mengunggah berkas, melakukan pembayaran melalui virtual account, dan melihat pengumuman.
- Pola beban: Musiman dengan lonjakan. Periode ramai berlangsung sekitar 3 bulan dalam setahun, dengan puncak pada hari terakhir pendaftaran dan saat pengumuman.
- Puncak beban: Diperkirakan terjadi pada hari terakhir pendaftaran dan saat pengumuman. Untuk perencanaan awal, digunakan asumsi kapasitas puncak 10 kali beban normal. Rasio 10× ini adalah asumsi perencanaan, bukan angka yang diberikan langsung dalam studi kasus.
- Sumber daya yang paling perlu diperhatikan: CPU dan jaringan saat banyak pengguna mengakses formulir atau pengumuman secara bersamaan; disk dan object storage untuk menyimpan berkas pendaftar.
- Strategi kapasitas: Auto scaling untuk menambah kapasitas aplikasi ketika permintaan meningkat, ditambah antrean untuk memproses pekerjaan unggahan atau pekerjaan latar belakang agar lonjakan tidak langsung membebani aplikasi utama.
2. Asumsi
Asumsi	Nilai	Sumber / alasan
Pengguna bersamaan saat puncak	10%	Asumsi perencanaan awal; perlu divalidasi dengan pola akses PMB
Jeda antar-request	5 detik	Asumsi aktivitas pengguna sesuai contoh perhitungan modul
Waktu CPU per-request	50 ms (0,05 detik)	Asumsi alternatif yang diizinkan modul bila data P8 tidak lengkap
RAM aplikasi saat dibebani	600 MB	Asumsi sementara mengikuti angka contoh perhitungan RAM pada modul; ganti dengan hasil docker stats P8 jika tersedia
Data per pengguna	3 MB per pendaftar per tahun	Berdasarkan perkiraan ukuran berkas unggahan pada studi kasus
Ukuran halaman untuk bandwidth	200 KB	Asumsi sementara mengikuti contoh modul; ganti dengan ukuran halaman dari tab Network DevTools
Headroom	30%	Cadangan kapasitas untuk mengantisipasi kenaikan beban
Catatan: Angka CPU, RAM, dan ukuran halaman di atas bukan hasil benchmark aplikasi kelompok. Angka tersebut merupakan asumsi sementara karena hasil pengukuran P8 belum tersedia. Perhitungan ini perlu diperbarui jika kelompok memiliki hasil docker stats, ab, dan DevTools Network.
3. Tabel kebutuhan
Kebutuhan	1.000 pengguna	10.000 pengguna
Bersamaan saat puncak (10%)	100 pengguna	1.000 pengguna
Request per detik (bersamaan ÷ 5 detik)	20 RPS	200 RPS
vCPU kerja (RPS × 0,05 detik)	1 vCPU	10 vCPU
vCPU setelah headroom 30%	1,3 → 2 vCPU	13 → 4 mesin × 4 vCPU
RAM per mesin	2 GB	2 GB
Total RAM	2 GB	8 GB (4 mesin × 2 GB)
Disk 1 tahun termasuk backup	6 GB	60 GB
Bandwidth puncak	32 Mbps	320 Mbps
Langkah hitungan
A. Skenario 1.000 pengguna
1. Pengguna bersamaan = 1.000 × 10% = 100 pengguna.
2. RPS = 100 ÷ 5 detik = 20 RPS.
3. vCPU kerja = 20 × 0,05 detik = 1 vCPU.
4. Dengan headroom 30%: 1 × 1,3 = 1,3 vCPU, dibulatkan menjadi 2 vCPU.
5. RAM = (600 MB + 500 MB RAM OS) × 1,3 = 1.430 MB, dibulatkan menjadi 2 GB.
6. Disk = 1.000 × 3 MB = 3.000 MB (3 GB) per tahun. Dengan backup dua kali kebutuhan: 3 GB × 2 = 6 GB.
7. Bandwidth = 20 RPS × 200 KB × 8 bit/byte = 32 Mbps.
B. Skenario 10.000 pengguna
1. Pengguna bersamaan = 10.000 × 10% = 1.000 pengguna.
2. RPS = 1.000 ÷ 5 detik = 200 RPS.
3. vCPU kerja = 200 × 0,05 detik = 10 vCPU.
4. Dengan headroom 30%: 10 × 1,3 = 13 vCPU. Karena lebih dari 8 vCPU, kapasitas dibagi menjadi 4 mesin × 4 vCPU (total 16 vCPU).
5. RAM per mesin = (600 MB + 500 MB RAM OS) × 1,3 = 1.430 MB, dibulatkan menjadi 2 GB per mesin. Total untuk 4 mesin = 8 GB.
6. Disk = 10.000 × 3 MB = 30.000 MB (30 GB) per tahun. Dengan backup dua kali kebutuhan: 30 GB × 2 = 60 GB.
7. Bandwidth = 200 RPS × 200 KB × 8 bit/byte = 320 Mbps.
Catatan perhitungan disk: Perhitungan ini memakai 3 MB sebagai total berkas yang disimpan per pendaftar selama satu siklus pendaftaran/tahun. Belum termasuk pertumbuhan database, log, file sementara, dan retensi arsip tambahan.

Catatan perhitungan bandwidth: Ukuran halaman 200 KB adalah asumsi. Angka bandwidth merupakan estimasi berdasarkan ukuran halaman tersebut, bukan hasil pengukuran aktual. Unggahan berkas 3 MB dapat menambah kebutuhan jaringan saat puncak.
4. Target layanan
- Uptime: 99,9% per bulan.
- Latency: p95 halaman utama, formulir pendaftaran, dan halaman pengumuman di bawah 2 detik.
- Target tersebut merupakan sasaran desain awal dan perlu diuji kembali pada tahap pengujian.
5. Kebutuhan fungsional
1. Calon mahasiswa dapat membuat akun dan login ke portal PMB.
2. Calon mahasiswa dapat mengisi dan memperbarui formulir pendaftaran.
3. Calon mahasiswa dapat mengunggah berkas persyaratan, seperti ijazah, rapor, dan foto.
4. Calon mahasiswa dapat memperoleh informasi pembayaran melalui virtual account dan melihat status pembayaran.
5. Calon mahasiswa dapat melihat status pendaftaran dan pengumuman hasil seleksi.
Catatan revisi sebelum dokumen dianggap final: ganti asumsi CPU 50 ms, RAM 600 MB, dan ukuran halaman 200 KB dengan hasil pengukuran P8 kelompok jika tersedia. Pastikan juga asumsi persentase pengguna bersamaan dan rasio puncak disepakati kelompok.
