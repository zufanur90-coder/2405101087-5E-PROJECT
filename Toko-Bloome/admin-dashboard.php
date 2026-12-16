<?php require_once __DIR__ . '/includes/koneksi.php'; mulai_sesi(); ?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><link rel="preconnect" href="https://fonts.googleapis.com"><link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600;700&family=Work+Sans:wght@400;500;600&display=swap" rel="stylesheet"><link rel="stylesheet" href="css/style.css">
<title>Dashboard Admin — Bloomé Bags</title>
</head>
<body data-page="adminDashboard">
<?php include __DIR__ . "/includes/navbar.php"; ?>
<main class="wrap admin">
  <aside class="side" id="adminNav"></aside>
  <section>
    <h1>Dashboard</h1>
    <div class="stats" id="stats"></div>
    <h2>Pesanan baru belum diproses</h2>
    <div class="tbl-wrap"><table><thead><tr><th>No.</th><th>Pelanggan</th><th>Tanggal</th><th>Total</th><th></th></tr></thead><tbody id="barisBaru"></tbody></table></div>
    <h2>Stok menipis (≤ 5)</h2>
    <div class="tbl-wrap"><table><thead><tr><th>Tas</th><th>Kategori</th><th>Stok</th><th></th></tr></thead><tbody id="barisTipis"></tbody></table></div>
  </section>
</main>
<div id="footer"></div>
<script src="js/app.js"></script>
</body>
</html>
