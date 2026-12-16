<?php require_once __DIR__ . '/includes/koneksi.php'; mulai_sesi(); ?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><link rel="preconnect" href="https://fonts.googleapis.com"><link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600;700&family=Work+Sans:wght@400;500;600&display=swap" rel="stylesheet"><link rel="stylesheet" href="css/style.css">
<title>Detail Pesanan — Bloomé Bags</title>
</head>
<body data-page="pesanan">
<?php include __DIR__ . "/includes/navbar.php"; ?>
<main>
  <div class="wrap" style="max-width:780px;margin-bottom:60px">
    <p class="crumb"><a href="riwayat.php">← Kembali ke riwayat</a></p>
    <div id="detailPesanan" style="margin-top:20px"></div>
  </div>
</main>
<div id="footer"></div>
<script src="js/app.js"></script>
</body>
</html>
