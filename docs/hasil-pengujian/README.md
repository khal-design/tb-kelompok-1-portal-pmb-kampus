# Bukti Hasil Pengujian

Folder ini digunakan untuk menyimpan bukti pelaksanaan pengujian aplikasi Portal PMB Kampus.

Bukti yang akan disimpan:
- Screenshot hasil pengujian fungsional.
- Screenshot hasil pengujian performa k6.
- Screenshot hasil pengujian reliabilitas.
- Bukti pendukung lainnya sesuai Modul 10.

Setiap bukti harus berasal dari pengujian yang benar-benar dilakukan.
## E.4 Membaca Hasil dan Titik Lutut

Berdasarkan hasil pengujian menggunakan k6, aplikasi Portal PMB Kampus mampu melayani peningkatan beban dari 1 hingga 50 VU dengan persentase kegagalan HTTP sebesar 0%. Pada 100 VU, persentase kegagalan tetap 0%, tetapi nilai P95 meningkat menjadi 1.300 ms sehingga melewati batas target 1.000 ms.

Throughput meningkat dari 116,53 req/s pada 50 VU menjadi 130,45 req/s pada 100 VU. Namun, P95 meningkat tajam dari 256,7 ms menjadi 1.300 ms. Hal ini menunjukkan indikasi titik lutut berada pada rentang 50–100 VU.

Nilai maksimum juga jauh lebih tinggi daripada P95, yaitu mencapai 8,34 detik pada 100 VU. Hal ini menunjukkan adanya beberapa request yang mengalami waktu tunggu lebih lama.

**Kesimpulan:** Aplikasi memenuhi target P95 hingga pengujian 50 VU. Pada 100 VU, target waktu respons tidak terpenuhi. Oleh karena itu, kapasitas aman berdasarkan pengujian ini berada pada tingkat 50 VU, sedangkan titik lutut diperkirakan berada di antara 50 dan 100 VU.