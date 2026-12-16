<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/database.php';

$ok = false; $pesan = ''; $tabel = [];

if (!extension_loaded('pdo_pgsql')) {
    $pesan = 'Ekstensi pdo_pgsql belum aktif. Buka C:\\xampp\\php\\php.ini, hapus tanda ; pada baris extension=pdo_pgsql dan extension=pgsql, lalu restart Apache.';
} else {
    try {
        $k = new PDO('pgsql:host=' . DB_HOST . ';port=' . DB_PORT . ';dbname=' . DB_NAME, DB_USER, DB_PASS,
                     [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
        $ok = true;
        $pesan = 'Koneksi ke database "' . DB_NAME . '" berhasil.';
        $r = $k->query("SELECT tablename FROM pg_tables WHERE schemaname = 'public' ORDER BY tablename");
        foreach ($r->fetchAll(PDO::FETCH_COLUMN) as $t) {
            $tabel[$t] = $k->query('SELECT COUNT(*) FROM "' . str_replace('"', '""', $t) . '"')->fetchColumn();
        }
    } catch (PDOException $e) {
        $pesan = 'Tidak bisa terhubung ke PostgreSQL: ' . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Cek Koneksi — <?php echo APP_NAME; ?></title>
<style>
body{font-family:system-ui,sans-serif;background:#faf5f2;color:#3b3333;margin:0;padding:40px 16px}
.box{max-width:560px;margin:auto;background:#fff;border-radius:14px;padding:28px;box-shadow:0 4px 18px rgba(0,0,0,.07)}
.s{padding:12px 16px;border-radius:10px;font-weight:600}
.ok{background:#e4f4e6;color:#1d6b2a}.gagal{background:#fde6e6;color:#a12626}
table{width:100%;border-collapse:collapse;margin-top:18px}td,th{padding:8px 10px;border-bottom:1px solid #eee;text-align:left}
small{color:#8a7d7d}
</style>
</head>
<body>
<div class="box">
  <h1 style="margin-top:0">Cek Koneksi Database</h1>
  <div class="s <?php echo $ok ? 'ok' : 'gagal'; ?>"><?php echo htmlspecialchars($pesan); ?></div>
  <p><small>Host: <?php echo DB_HOST; ?> · User: <?php echo DB_USER; ?> · DB: <?php echo DB_NAME; ?></small></p>
  <?php if ($tabel): ?>
  <table><tr><th>Tabel</th><th>Jumlah baris</th></tr>
  <?php foreach ($tabel as $n => $j): ?>
    <tr><td><?php echo htmlspecialchars($n); ?></td><td><?php echo (int)$j; ?></td></tr>
  <?php endforeach; ?></table>
  <?php endif; ?>
</div>
</body>
</html>
