# Postmortem Latihan 1 — Gangguan Database

## 1. Informasi Insiden

- Tanggal: 20 Desember 2026
- Petugas operasi: Andivo (24161562016)
- Status: Pulih
- Durasi mitigasi: Sekitar 8 menit
- Tingkat SEV: Menunggu keputusan Incident Commander.

## 2. Ringkasan Insiden

Terjadi gangguan database saat simulasi pengujian.
Petugas operasi melakukan pemulihan database dan
memulai ulang layanan observability LGTM.

Setelah pemulihan, aplikasi kembali memberikan HTTP 200 OK.

## 3. Linimasa

| Waktu WIB | Aktivitas |
|---|---|
| 16:07 | Mitigasi dimulai |
| 16:07–16:15 | Proses pemulihan layanan |
| 16:15 | Database dan aplikasi kembali normal |
| Setelah pulih | Pengujian k6 dilakukan |

## 4. Tindakan Pemulihan

- docker compose start db
- docker compose up -d --wait
- docker compose restart lgtm

Validasi aplikasi menunjukkan HTTP/1.1 200 OK.

## 5. Hasil k6 Setelah Pemulihan

| Metrik | Hasil |
|---|---:|
| Virtual Users | 20 |
| Durasi | 1 menit |
| Total request | 1044 |
| Request sukses | 100% |
| Request gagal | 0% |
| Throughput | 17.05 req/s |
| Average latency | 160.02 ms |
| p(95) | 370.34 ms |

## 6. Dampak dan Penyebab

Gangguan database menyebabkan layanan memerlukan
proses pemulihan. Penyebab teknis utama masih perlu
dikonfirmasi melalui log dan bukti observability.

## 7. Tindak Lanjut

1. Memantau kesehatan database.
2. Memastikan aplikasi memberikan HTTP 200 OK.
3. Memantau metrik dan log melalui Grafana.
4. Melengkapi dokumentasi alert dan keputusan SEV.

## 8. Bukti Pendukung

- [ ] Screenshot terminal mitigasi.
- [ ] Screenshot curl HTTP 200 OK.
- [ ] Screenshot hasil akhir k6.
- [ ] Screenshot alert Pending/Firing/Normal.

