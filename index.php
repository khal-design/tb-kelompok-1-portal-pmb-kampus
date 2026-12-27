<?php
// Portal PMB (aplikasi acuan P5 sampai Tugas Besar): PHP + PDO + PostgreSQL.
// Tugas kampus, tidak resmi: pilihan jalur seleksi dibuat jenaka.
const PEMILIK = "24161562019 - Mochammad Khalishah Al Daffa";
const VERSI = "1.4"; // dinaikkan saat rolling update (P8)

// DATABASE_URL = postgresql://user:pass@host:5432/db?sslmode=require
function db(int $timeout = 5): PDO {
    $u = parse_url(getenv("DATABASE_URL"));
    parse_str($u["query"] ?? "", $q);
    $dsn = sprintf("pgsql:host=%s;port=%d;dbname=%s",
        $u["host"], $u["port"] ?? 5432, ltrim($u["path"], "/"));
    if (!empty($q["sslmode"])) $dsn .= ";sslmode=" . $q["sslmode"]; // TLS
    $pdo = new PDO($dsn, urldecode($u["user"]), urldecode($u["pass"] ?? ""), [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, // error jadi exception
        PDO::ATTR_TIMEOUT => $timeout,               // batas waktu koneksi
    ]);
    $pdo->exec("CREATE TABLE IF NOT EXISTS tamu (id serial PRIMARY KEY,
        nama text NOT NULL, waktu timestamptz DEFAULT now())");
    // Kolom tambahan: ditambahkan belakangan, aman dijalankan berulang kali.
    foreach (["jenis_kelamin", "status_immortal", "kota",
              "prodi", "asal_sekolah", "jalur_seleksi"] as $kolom) {
        $pdo->exec("ALTER TABLE tamu ADD COLUMN IF NOT EXISTS $kolom text");
    }
    return $pdo;
}

function json(array $data, int $code = 200): void {
    http_response_code($code);
    header("Content-Type: application/json");
    echo json_encode($data);
}

$path = parse_url($_SERVER["REQUEST_URI"], PHP_URL_PATH);
$method = $_SERVER["REQUEST_METHOD"];

// Pilihan formulir: daftar tetap di satu tempat (lebih mudah dirawat).
$PILIHAN_KELAMIN = ["Laki-laki", "Perempuan"];
$PILIHAN_IMMORTAL = ["Belum", "Sudah"];
$PILIHAN_PRODI = [
    "Teknik Informatika", "Sistem Informasi", "Manajemen",
    "Akuntansi", "Ilmu Komunikasi", "Pendidikan",
];
// Jenaka untuk tugas kampus, tidak resmi: bukan jalur sungguhan.
$PILIHAN_JALUR = [
    "Jalur Reguler (belajar beneran)",
    "Jalur Prestasi (menang lomba)",
    "Jalur Orang Dalam (katanya)",
    "Jalur Langit (wahyu tengah malam)",
    "Jalur Semua Aspek Kehidupan Sosial (serba bisa)",
];

if ($path === "/healthz") {            // dangkal: proses hidup
    json(["status" => "ok"]);
} elseif ($path === "/health") {       // dalam: cek database, maks. 3 detik
    try {
        db(3)->query("SELECT 1");
        json(["status" => "ok", "db" => "ok"]);
    } catch (Throwable $e) {
        json(["status" => "error", "db" => "gagal"], 503);
    }
} elseif ($path === "/tamu" && $method === "POST") {
    $nama = $_POST["nama"] ?? "";
    $nama = is_string($nama) ? trim($nama) : "";
    if ($nama === "") { http_response_code(400); echo "nama wajib diisi"; exit; }
    $nama = mb_substr($nama, 0, 80);

    $kelamin = $_POST["jenis_kelamin"] ?? "";
    if (!in_array($kelamin, $PILIHAN_KELAMIN, true)) {
        http_response_code(400); echo "jenis kelamin wajib dipilih"; exit;
    }

    $immortal = $_POST["status_immortal"] ?? "";
    if (!in_array($immortal, $PILIHAN_IMMORTAL, true)) {
        http_response_code(400); echo "status immortal wajib dipilih"; exit;
    }

    $kota = trim((string) ($_POST["kota"] ?? ""));
    if ($kota === "") { http_response_code(400); echo "kota wajib diisi"; exit; }
    $kota = mb_substr($kota, 0, 60);

    $prodi = $_POST["prodi"] ?? "";
    if (!in_array($prodi, $PILIHAN_PRODI, true)) {
        http_response_code(400); echo "program studi wajib dipilih"; exit;
    }

    $sekolah = trim((string) ($_POST["asal_sekolah"] ?? ""));
    if ($sekolah === "") { http_response_code(400); echo "asal sekolah wajib diisi"; exit; }
    $sekolah = mb_substr($sekolah, 0, 80);

    $jalur = $_POST["jalur_seleksi"] ?? "";
    if (!in_array($jalur, $PILIHAN_JALUR, true)) {
        http_response_code(400); echo "jalur seleksi wajib dipilih"; exit;
    }

    $pdo = db();
    $pdo->beginTransaction();
    // kunci per nama: permintaan kembar (klik berkali-kali) diproses bergantian
    $pdo->prepare("SELECT pg_advisory_xact_lock(hashtext(?))")->execute([$nama]);
    $st = $pdo->prepare("INSERT INTO tamu
        (nama, jenis_kelamin, status_immortal, kota, prodi, asal_sekolah, jalur_seleksi)
        SELECT CAST(? AS text), CAST(? AS text), CAST(? AS text), CAST(? AS text),
               CAST(? AS text), CAST(? AS text), CAST(? AS text)
        WHERE NOT EXISTS (SELECT 1 FROM tamu WHERE nama = ?
        AND waktu > now() - interval '1 minute')");
    $st->execute([$nama, $kelamin, $immortal, $kota, $prodi, $sekolah, $jalur, $nama]);
    $pdo->commit();

    // Efek beda untuk yang sudah Immortal dan yang belum.
    $tujuan = "/?daftar=" . ($immortal === "Sudah" ? "immortal" : "belum");
    header("Location: $tujuan", true, 302);
} elseif ($path === "/") {
    $sql = "SELECT nama, jenis_kelamin, status_immortal, kota, prodi,
                   asal_sekolah, jalur_seleksi, waktu
            FROM tamu ORDER BY id DESC LIMIT 20";
    $rows = db()->query($sql)->fetchAll();
    $status = $_GET["daftar"] ?? "";
    $efekImmortal = $status === "immortal";
    $efekBelum = $status === "belum";
    ?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Portal Penerimaan Mahasiswa Baru</title>
<style>
  * { box-sizing: border-box; }
  body { margin: 0; background: #eef1f7; color: #14193a;
         font: 16px/1.6 system-ui, "Segoe UI", sans-serif; }
  header { background: #101a52; color: #fff; padding: 48px 20px 96px;
           border-bottom: 6px solid #f2b21b; position: relative; overflow: hidden; }
  .wrap { max-width: 640px; margin: 0 auto; position: relative; z-index: 1; }
  h1 { font: 700 2.2rem/1.2 Georgia, serif; margin: 0 0 12px; }
  header p { margin: 0; color: #cdd3f0; }
  main { padding: 0 20px 32px; }
  form, section { background: #fff; border: 1px solid #d5dbeb;
                  border-radius: 6px; padding: 24px; }
  form { margin-top: -56px; }
  label { display: block; font-weight: 600; margin: 16px 0 8px; }
  label:first-of-type { margin-top: 0; }
  .baris { display: flex; flex-wrap: wrap; gap: 8px; }
  input, select { width: 100%; font: inherit; padding: 10px 12px;
          border: 1px solid #8b93b8; border-radius: 4px; }
  .baris input { flex: 1 1 220px; width: auto; }
  button { font: inherit; font-weight: 700; padding: 10px 24px; cursor: pointer;
           background: #f2b21b; color: #14193a; border: 0; border-radius: 4px;
           margin-top: 20px; }
  input:focus-visible, select:focus-visible, button:focus-visible {
    outline: 3px solid #3551d1; outline-offset: 2px; }
  summary { cursor: pointer; }
  summary h2 { display: inline; }
  .gulir { max-height: 240px; overflow-y: auto; margin-top: 8px; padding-right: 8px; }
  section { margin-top: 20px; }
  h2 { font: 700 1.25rem Georgia, serif; margin: 0 0 8px; }
  ol { list-style: none; margin: 0; padding: 0; }
  li { display: flex; flex-wrap: wrap; justify-content: space-between; gap: 4px 16px;
       padding: 10px 0; border-top: 1px solid #e3e7f2; }
  li .pokok { font-weight: 600; }
  li .rincian { display: block; font-size: .875rem; color: #555d85; font-weight: 400; }
  .lencana { font-size: .75rem; font-weight: 700; padding: 2px 8px; border-radius: 99px;
             background: #fce8b4; color: #7a5600; }
  time, footer { color: #555d85; font-size: .875rem; }
  time { white-space: nowrap; }
  footer { padding: 0 20px 32px; }

  /* Efek kembang api: beberapa titik melesat dan pudar */
  .kembang { position: absolute; inset: 0; pointer-events: none; overflow: hidden; }
  .percik { position: absolute; top: 60%; width: 6px; height: 6px; border-radius: 50%;
            opacity: 0; animation: meletus 1.1s ease-out forwards; }
  @keyframes meletus {
    0%   { transform: translate(0, 0) scale(0.4); opacity: 1; }
    70%  { opacity: 1; }
    100% { transform: var(--arah) scale(1); opacity: 0; }
  }
  .pesan-immortal { text-align: center; font-weight: 700; color: #ffe08a;
                    margin: 0 0 8px; animation: kedip 1s ease-in-out infinite alternate; }
  @keyframes kedip { from { opacity: .7; } to { opacity: 1; } }

  /* Efek "belum immortal": goyang pelan lalu diam */
  .pesan-belum { text-align: center; font-weight: 700; color: #ffd7d7;
                 margin: 0 0 8px; animation: goyang .5s ease-in-out 3; }
  @keyframes goyang {
    0%, 100% { transform: translateX(0); }
    25% { transform: translateX(-6px); }
    75% { transform: translateX(6px); }
  }
  /* Gambar samping: dekorasi, hanya tampil saat layar cukup lebar */
  .samping { position: fixed; top: 0; width: 220px; height: 100%;
             object-fit: cover; opacity: .55; z-index: 0;
             -webkit-mask-image: linear-gradient(to bottom, transparent, black 15%, black 85%, transparent);
                     mask-image: linear-gradient(to bottom, transparent, black 15%, black 85%, transparent); }
  .samping-kiri  { left: 0; }
  .samping-kanan { right: 0; }
  @media (max-width: 1100px) { .samping { display: none; } }
</style>
</head>
<body>
<img class="samping samping-kiri" alt=""
     src="https://images.pexels.com/photos/36078146/pexels-photo-36078146.jpeg">
<img class="samping samping-kanan" alt=""
     src="https://images.pexels.com/photos/15438555/pexels-photo-15438555.jpeg">
<header>
  <?php if ($efekImmortal): ?>
  <div class="kembang" id="kembang"></div>
  <?php endif; ?>
  <div class="wrap">
    <?php if ($efekImmortal): ?>
    <p class="pesan-immortal">🎉 Selamat, pendaftar Immortal! 🎉</p>
    <?php elseif ($efekBelum): ?>
    <p class="pesan-belum">😤 Belum Immortal? Pulang latihan lagi sana!</p>
    <?php endif; ?>
    <h1>Portal Penerimaan Mahasiswa Baru</h1>
    <p>Daftarkan dirimu sebagai calon mahasiswa baru.</p>
  </div>
</header>
<main class="wrap">
  <form method="post" action="/tamu"
        onsubmit="this.querySelector('button').disabled = true">
    <label for="nama">Nama lengkap</label>
    <div class="baris">
      <input id="nama" name="nama" maxlength="80" autocomplete="off" required>
    </div>

    <label for="jenis_kelamin">Jenis kelamin</label>
    <select id="jenis_kelamin" name="jenis_kelamin" required>
      <option value="" disabled selected>Pilih jenis kelamin</option>
      <?php foreach ($PILIHAN_KELAMIN as $opsi): ?>
        <option value="<?= htmlspecialchars($opsi) ?>"><?= htmlspecialchars($opsi) ?></option>
      <?php endforeach; ?>
    </select>

    <label for="status_immortal">Sudah Immortal?</label>
    <select id="status_immortal" name="status_immortal" required>
      <option value="" disabled selected>Pilih status</option>
      <?php foreach ($PILIHAN_IMMORTAL as $opsi): ?>
        <option value="<?= htmlspecialchars($opsi) ?>"><?= htmlspecialchars($opsi) ?></option>
      <?php endforeach; ?>
    </select>

    <label for="kota">Kota</label>
    <input id="kota" name="kota" maxlength="60" autocomplete="off"
           placeholder="mis. Tulungagung" required>

    <label for="prodi">Program studi</label>
    <select id="prodi" name="prodi" required>
      <option value="" disabled selected>Pilih program studi</option>
      <?php foreach ($PILIHAN_PRODI as $opsi): ?>
        <option value="<?= htmlspecialchars($opsi) ?>"><?= htmlspecialchars($opsi) ?></option>
      <?php endforeach; ?>
    </select>

    <label for="asal_sekolah">Asal sekolah / lulusan</label>
    <input id="asal_sekolah" name="asal_sekolah" maxlength="80" autocomplete="off"
           placeholder="mis. SMA 1 Tulungagung" required>

    <label for="jalur_seleksi">Jalur seleksi</label>
    <select id="jalur_seleksi" name="jalur_seleksi" required>
      <option value="" disabled selected>Pilih jalur seleksi</option>
      <?php foreach ($PILIHAN_JALUR as $opsi): ?>
        <option value="<?= htmlspecialchars($opsi) ?>"><?= htmlspecialchars($opsi) ?></option>
      <?php endforeach; ?>
    </select>

    <button>Daftar</button>
  </form>

  <details open>
    <summary><h2>Pendaftar terbaru</h2></summary>
    <?php if (!$rows): ?>
      <p>Belum ada pendaftar. Isi formulir di atas.</p>
    <?php else: ?>
      <ol class="gulir">
      <?php foreach ($rows as $r): ?>
        <?php $waktu = date("d-m H:i", strtotime($r["waktu"])); ?>
        <li>
          <span>
            <span class="pokok">
              <?= htmlspecialchars($r["nama"]) ?>
              <?php if (($r["status_immortal"] ?? "") === "Sudah"): ?>
                <span class="lencana">Immortal</span>
              <?php endif; ?>
            </span>
            <span class="rincian">
              <?= htmlspecialchars($r["jenis_kelamin"] ?? "-") ?>
              · <?= htmlspecialchars($r["kota"] ?? "-") ?>
              · <?= htmlspecialchars($r["prodi"] ?? "-") ?>
              · asal <?= htmlspecialchars($r["asal_sekolah"] ?? "-") ?>
              · <?= htmlspecialchars($r["jalur_seleksi"] ?? "-") ?>
            </span>
          </span>
          <time><?= $waktu ?></time>
        </li>
      <?php endforeach; ?>
      </ol>
    <?php endif; ?>
  </details>
</main>
<footer class="wrap">
  <section>
    <h2>Kelompok 1: Portal PMB Kampus</h2>
    <ol>
      <li><span>Moch. Khalishah Al Daffa</span><time>24161562019</time></li>
      <li><span>Aldi Yusron Fausi</span><time>24161562013</time></li>
      <li><span>Steven Reydix Natalio Yudianto</span><time>24161562045</time></li>
      <li><span>Andivo Tegar Latuso</span><time>24161562016</time></li>
    </ol>
  </section>
  Dikelola oleh <?= htmlspecialchars(PEMILIK) ?><br>
  Versi <?= VERSI ?>, server <?= htmlspecialchars((string) gethostname()) ?>
</footer>
<?php if ($efekImmortal): ?>
<script>
  // Efek ringan, tanpa library: beberapa titik melesat lalu pudar.
  (function () {
    var kotak = document.getElementById('kembang');
    if (!kotak) return;
    var warna = ['#f2b21b', '#ff6b6b', '#4cd3a0', '#5aa7ff', '#e879f9'];
    for (var i = 0; i < 28; i++) {
      var titik = document.createElement('span');
      titik.className = 'percik';
      var sudut = Math.random() * Math.PI * 2;
      var jarak = 80 + Math.random() * 120;
      var x = Math.cos(sudut) * jarak;
      var y = Math.sin(sudut) * jarak;
      titik.style.left = (45 + Math.random() * 10) + '%';
      titik.style.background = warna[i % warna.length];
      titik.style.setProperty('--arah', 'translate(' + x + 'px, ' + y + 'px)');
      titik.style.animationDelay = (Math.random() * 0.3) + 's';
      kotak.appendChild(titik);
    }
    setTimeout(function () { kotak.remove(); }, 1600);
    bersihkanUrl();
  })();
</script>
<?php elseif ($efekBelum): ?>
<script>bersihkanUrl();</script>
<?php endif; ?>
<?php if ($efekImmortal || $efekBelum): ?>
<script>
  // Hapus ?daftar=... dari address bar, supaya refresh manual tidak memicu ulang efeknya.
  function bersihkanUrl() {
    setTimeout(function () {
      if (window.history && window.history.replaceState) {
        window.history.replaceState(null, '', '/');
      }
    }, 1700);
  }
</script>
<?php endif; ?>
</body>
</html>
<?php
} elseif ($path === "/lambat") {
    $pdo = db();
    // P11: rute latihan, query 0,3 detik
    $pdo->query("SELECT pg_sleep(0.3)");
    $n = $pdo->query("SELECT count(*) FROM tamu")->fetchColumn();
    error_log("laporan lambat dibuat, $n tamu"); // log ikut trace_id
    json(["tamu" => (int) $n]);
} else {
    http_response_code(404);
    echo "Halaman tidak ditemukan";
}