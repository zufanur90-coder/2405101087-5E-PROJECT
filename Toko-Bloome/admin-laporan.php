<?php require_once __DIR__ . '/includes/koneksi.php'; mulai_sesi(); ?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><link rel="preconnect" href="https://fonts.googleapis.com"><link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600;700&family=Work+Sans:wght@400;500;600&display=swap" rel="stylesheet"><link rel="stylesheet" href="css/style.css">
<title>Laporan Penjualan — Bloomé Bags</title>
</head>
<body data-page="adminLaporan">
<?php include __DIR__ . "/includes/navbar.php"; ?>
<main class="wrap admin">
  <aside class="side" id="adminNav"></aside>
  <section>
    <h1>Laporan penjualan</h1>
    <div class="box no-print" style="padding:18px 22px">
      <div class="mini" style="flex-wrap:wrap">
        <label for="dari"><b>Dari</b></label><input type="date" id="dari" style="width:170px">
        <label for="sampai"><b>Sampai</b></label><input type="date" id="sampai" style="width:170px">
        <button class="btn sm" id="btnCetak" type="button"><svg class="ik" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 9V3.5h10V9"/><rect x="3.5" y="9" width="17" height="8" rx="1.5"/><path d="M7 14h10v6.5H7z"/></svg>Cetak</button>
      </div>
    </div>
    <div class="stats" id="ringkas"></div>
    <h2>5 tas terlaris</h2>
    <div class="tbl-wrap"><table><thead><tr><th>#</th><th>Tas</th><th>Terjual</th><th>Pendapatan</th></tr></thead><tbody id="terlaris"></tbody></table></div>
    <h2>Rincian pesanan</h2>
    <div class="tbl-wrap"><table><thead><tr><th>No.</th><th>Tanggal</th><th>Pelanggan</th><th>Status</th><th>Bayar</th><th>Total</th></tr></thead><tbody id="tabelLaporan"></tbody></table></div>
  </section>
</main>
<div id="footer"></div>
<script src="js/app.js"></script>
</body>
</html>
