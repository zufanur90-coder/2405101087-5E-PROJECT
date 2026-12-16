<?php require_once __DIR__ . '/includes/koneksi.php'; mulai_sesi(); ?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><link rel="preconnect" href="https://fonts.googleapis.com"><link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600;700&family=Work+Sans:wght@400;500;600&display=swap" rel="stylesheet"><link rel="stylesheet" href="css/style.css">
<title>Katalog Tas — Bloomé Bags</title>
</head>
<body data-page="katalog">
<?php include __DIR__ . "/includes/navbar.php"; ?>
<main>
  <div class="page-h">
    <h1>Katalog Tas</h1>
    <p>Pilih kategori favoritmu atau cari langsung berdasarkan nama.</p>
  </div>
  <div class="wrap">
    <div class="filter-bar" id="barFilter">
      <input type="search" id="cari" placeholder="Cari nama tas atau kategori..." aria-label="Cari">
      <select id="filterKat" aria-label="Filter kategori"></select>
      <select id="urut" aria-label="Urutkan">
        <option value="">Terbaru</option>
        <option value="laris">Terlaris</option>
        <option value="murah">Harga terendah</option>
        <option value="mahal">Harga tertinggi</option>
      </select>
    </div>
    <p class="info-jml" id="jumlah"></p>
    <div class="grid" id="daftar" style="margin-bottom:64px"></div>
  </div>
</main>
<div id="footer"></div>
<script src="js/app.js"></script>
</body>
</html>
