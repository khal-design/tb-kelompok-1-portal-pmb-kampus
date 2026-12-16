# Arsitektur Portal PMB Kampus

## A. Diagram C4 Context (Level 1)

Diagram ini menunjukkan hubungan pengguna dengan Portal PMB dan sistem eksternal.

```mermaid
flowchart TD
    M[Calon Mahasiswa]
    A[Admin PMB]
    P[Portal PMB]
    G[Payment Gateway]
    N[Sistem Notifikasi]

    M -->|Mengakses portal| P
    A -->|Mengelola pendaftaran| P
    P -->|Pembayaran| G
    P -->|Mengirim notifikasi| N
```

## B. Diagram C4 Container (Level 2)

Diagram ini menunjukkan komponen teknis yang digunakan dalam Portal PMB.

```mermaid
flowchart TD
    B[Browser<br/>HTML, CSS, JavaScript]
    W[Aplikasi Web<br/>PHP]
    D[(Database<br/>MySQL)]
    S[(Object Storage<br/>File Dokumen)]
    G[Payment Gateway<br/>Sistem Eksternal]
    N[Sistem Notifikasi<br/>Sistem Eksternal]

    B -->|HTTPS| W
    W -->|SQL / TCP| D
    W -->|HTTPS| S
    W -->|HTTPS| G
    W -->|HTTPS| N
```

**Keterangan:**
- Browser digunakan calon mahasiswa dan admin untuk mengakses portal.
- Aplikasi web PHP memproses data pendaftaran.
- Database MySQL menyimpan data pendaftaran.
- Object Storage menyimpan ijazah, rapor, dan foto.
- Payment Gateway memproses pembayaran.
- Sistem Notifikasi mengirim informasi kepada pengguna.
