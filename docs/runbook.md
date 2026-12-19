# Runbook Operasional Aplikasi PMB

## 1. Gejala dan Dashboard

Pantau kondisi aplikasi melalui:
- Health check: http://localhost:8080/health
- Grafana: dashboard aplikasi dan OpenTelemetry.
- Log aplikasi: docker compose logs app

Gejala gangguan:
- Health check tidak menghasilkan HTTP 200.
- Database berstatus gagal.
- Permintaan aplikasi mengalami peningkatan error atau latency.

## 2. Pemeriksaan Cepat

Jalankan pemeriksaan berikut:

docker compose ps
curl -i http://localhost:8080/health
docker compose logs --tail=100 app
docker compose logs --tail=100 db

Jika health check tidak menghasilkan HTTP 200, periksa status container dan log aplikasi serta database.

## 3. Mitigasi

### Jika database mati

1. Periksa status container database.
2. Jalankan:

docker compose up -d db
docker compose ps

3. Tunggu sampai database berstatus healthy.
4. Periksa kembali /health hingga menghasilkan HTTP 200 dan database berstatus ok.

### Jika aplikasi bermasalah setelah deployment

1. Periksa log aplikasi.
2. Identifikasi perubahan atau deployment terakhir.
3. Jika gangguan disebabkan deployment, koordinasikan rollback ke versi stabil sebelumnya.
4. Periksa kembali health check setelah rollback.

## 4. Eskalasi

Jika gangguan belum teratasi:
- Laporkan kepada Incident Commander.
- Sertakan waktu kejadian, gejala, dan hasil pemeriksaan.
- Simpan log dan bukti dashboard.
- Koordinasikan tindakan lanjutan dengan anggota tim terkait.
- Jangan membagikan password atau connection string.

## 5. Kriteria Pemulihan

Insiden dinyatakan pulih apabila:
- Container aplikasi dan database berjalan normal.
- Health check menghasilkan HTTP 200.
- Database berstatus ok.
- Error dan latency kembali terkendali.
- Alert Grafana kembali Normal.

Setelah seluruh kriteria terpenuhi, Incident Commander dapat menyatakan insiden selesai.
