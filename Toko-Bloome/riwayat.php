<?php require_once __DIR__ . '/includes/koneksi.php'; mulai_sesi(); ?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><link rel="preconnect" href="https://fonts.googleapis.com"><link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600;700&family=Work+Sans:wght@400;500;600&display=swap" rel="stylesheet"><link rel="stylesheet" href="css/style.css">
<title>Riwayat Pesanan — Bloomé Bags</title>
</head>
<body data-page="riwayat">
<?php include __DIR__ . "/includes/navbar.php"; ?>
<main>
  <div class="wrap sec">
    <div class="sec-h">
      <h2>Riwayat pesanan</h2>
      <select id="fStatus" style="width:200px" aria-label="Filter status">
        <option value="">Semua status</option>
        <option>baru</option><option>diproses</option><option>dikirim</option><option>selesai</option><option>dibatalkan</option>
      </select>
    </div>
    <div id="listOrder"></div>
  </div>
</main>
<div id="footer"></div>
<script src="js/app.js"></script>
</body>
</html>
