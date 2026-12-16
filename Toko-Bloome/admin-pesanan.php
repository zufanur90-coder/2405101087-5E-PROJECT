<?php require_once __DIR__ . '/includes/koneksi.php'; mulai_sesi(); ?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><link rel="preconnect" href="https://fonts.googleapis.com"><link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600;700&family=Work+Sans:wght@400;500;600&display=swap" rel="stylesheet"><link rel="stylesheet" href="css/style.css">
<title>Kelola Pesanan — Bloomé Bags</title>
</head>
<body data-page="adminPesanan">
<?php include __DIR__ . "/includes/navbar.php"; ?>
<main class="wrap admin">
  <aside class="side" id="adminNav"></aside>
  <section>
    <div class="sec-h"><h1 style="margin:0">Kelola pesanan</h1>
      <select id="fStatus" style="width:190px" aria-label="Filter status"><option value="">Semua status</option><option>baru</option><option>diproses</option><option>dikirim</option><option>selesai</option><option>dibatalkan</option></select>
    </div>
    <div class="tbl-wrap"><table style="min-width:820px"><thead><tr><th>Pesanan</th><th>Pelanggan &amp; tas</th><th>Total</th><th>Pembayaran</th><th>Status &amp; resi</th></tr></thead><tbody id="tabelPesanan"></tbody></table></div>
    <p style="margin-top:12px;font-size:.82rem;color:var(--mute)">Status "dikirim" dan "selesai" hanya bisa dipilih setelah pesanan ditandai dibayar dan nomor resi diisi.</p>
  </section>
</main>
<div id="footer"></div>
<script src="js/app.js"></script>
</body>
</html>
