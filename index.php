<?php
// Portal PMB (aplikasi acuan P5 sampai Tugas Besar): PHP + PDO + PostgreSQL.
// Konfigurasi dari environment variable DATABASE_URL (P5 slide 24).
const PEMILIK = "kangmas adipati aldy";
const VERSI = "1.1"; // dinaikkan saat rolling update (P8)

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
    return $pdo;
}

function json(array $data, int $code = 200): void {
    http_response_code($code);
    header("Content-Type: application/json");
    echo json_encode($data);
}

$path = parse_url($_SERVER["REQUEST_URI"], PHP_URL_PATH);
$method = $_SERVER["REQUEST_METHOD"];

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
    $pdo = db();
    $pdo->beginTransaction();
    // kunci per nama: permintaan kembar diproses bergantian
    $pdo->prepare("SELECT pg_advisory_xact_lock(hashtext(?))")->execute([$nama]);
    $st = $pdo->prepare("INSERT INTO tamu (nama) SELECT CAST(? AS text)
        WHERE NOT EXISTS (SELECT 1 FROM tamu WHERE nama = ?
        AND waktu > now() - interval '1 minute')");
    $st->execute([$nama, $nama]);
    $pdo->commit();
    header("Location: /", true, 302);
} elseif ($path === "/") {
    $sql = "SELECT nama, waktu FROM tamu ORDER BY id DESC LIMIT 20";
    $rows = db()->query($sql)->fetchAll();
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
           border-bottom: 6px solid #f2b21b; }
  .wrap { max-width: 640px; margin: 0 auto; }
  h1 { font: 700 2.2rem/1.2 Georgia, serif; margin: 0 0 12px; }
  header p { margin: 0; color: #cdd3f0; }
  main { padding: 0 20px 32px; }
  form, section { background: #fff; border: 1px solid #d5dbeb;
                  border-radius: 6px; padding: 24px; }
  form { margin-top: -56px; }
  label { display: block; font-weight: 600; margin-bottom: 8px; }
  .baris { display: flex; flex-wrap: wrap; gap: 8px; }
  input { flex: 1 1 220px; font: inherit; padding: 10px 12px;
          border: 1px solid #8b93b8; border-radius: 4px; }
  button { font: inherit; font-weight: 700; padding: 10px 24px; cursor: pointer;
           background: #f2b21b; color: #14193a; border: 0; border-radius: 4px; }
  input:focus-visible, button:focus-visible { outline: 3px solid #3551d1; outline-offset: 2px; }
  section { margin-top: 20px; }
  h2 { font: 700 1.25rem Georgia, serif; margin: 0 0 8px; }
  ol { list-style: none; margin: 0; padding: 0; }
  li { display: flex; justify-content: space-between; gap: 16px;
       padding: 10px 0; border-top: 1px solid #e3e7f2; }
  li span { overflow-wrap: anywhere; }
  time, footer { color: #555d85; font-size: .875rem; }
  time { white-space: nowrap; }
  footer { padding: 0 20px 32px; }
  summary { cursor: pointer; }
  summary h2 { display: inline; }
  .gulir { max-height: 220px; overflow-y: auto; margin-top: 8px; padding-right: 8px; }
</style>
</head>
<body onpageshow="document.querySelector('button').disabled = false">
<header>
  <div class="wrap">
    <h1>Portal Penerimaan Mahasiswa Baru</h1>
    <p>Daftarkan namamu sebagai calon mahasiswa baru.</p>
  </div>
</header>
<main class="wrap">
  <form method="post" action="/tamu" onsubmit="this.querySelector('button').disabled = true">
    <label for="nama">Nama lengkap</label>
    <div class="baris">
      <input id="nama" name="nama" maxlength="80" autocomplete="off" required>
      <button>Daftar</button>
    </div>
  </form>
  <section>
    <details open>
    <summary><h2>Pendaftar terbaru</h2></summary>
    <?php if (!$rows): ?>
      <p>Belum ada pendaftar. Isi namamu di atas.</p>
    <?php else: ?>
      <ol class="gulir">
      <?php foreach ($rows as $r): ?>
        <li><span><?= htmlspecialchars($r["nama"]) ?></span>
            <time><?= date("d-m H:i", strtotime($r["waktu"])) ?></time></li>
      <?php endforeach; ?>
      </ol>
    <?php endif; ?>
    </details>
  </section>
  <section>
    <h2>Kelompok 1: Portal PMB Kampus</h2>
    <ol>
      <li><span>Moch. Khalishah Al Daffa</span><time>24161562019</time></li>
      <li><span>Aldi Yusron Fausi</span><time>24161562013</time></li>
      <li><span>Steven Reydix Natalio Yudianto</span><time>24161562045</time></li>
      <li><span>Andivo Tegar Latuso</span><time>24161562016</time></li>
    </ol>
  </section>
</main>
<footer class="wrap">
  Dikelola oleh <?= htmlspecialchars(PEMILIK) ?><br>
  Versi <?= VERSI ?>, server <?= htmlspecialchars((string) gethostname()) ?>
</footer>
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