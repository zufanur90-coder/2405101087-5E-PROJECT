<?php require_once __DIR__ . '/includes/koneksi.php'; mulai_sesi(); ?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><link rel="preconnect" href="https://fonts.googleapis.com"><link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600;700&family=Work+Sans:wght@400;500;600&display=swap" rel="stylesheet"><link rel="stylesheet" href="css/style.css">
<title>Detail Tas — Bloomé Bags</title>
</head>
<body data-page="detail">
<?php include __DIR__ . "/includes/navbar.php"; ?>
<main>
  <div class="wrap">
    <p class="crumb"><a href="index.php">Beranda</a> / <a href="katalog.php">Katalog</a> / <span id="cr">Detail</span></p>
    <div class="detail" id="detailBox"></div>
  </div>
  <section class="sec" id="rekom" hidden>
    <div class="wrap">
      <div class="sec-h"><h2>Kamu mungkin suka</h2><a href="katalog.php">Lihat semua</a></div>
      <div class="grid" id="rekomList"></div>
    </div>
  </section>
</main>
<div id="footer"></div>
<script src="js/app.js"></script>
</body>
</html>
