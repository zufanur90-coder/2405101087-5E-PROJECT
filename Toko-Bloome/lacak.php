<?php require_once __DIR__ . '/includes/koneksi.php'; mulai_sesi(); ?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><link rel="preconnect" href="https://fonts.googleapis.com"><link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600;700&family=Work+Sans:wght@400;500;600&display=swap" rel="stylesheet"><link rel="stylesheet" href="css/style.css">
<title>Lacak Pesanan — Bloomé Bags</title>
</head>
<body data-page="lacak">
<?php include __DIR__ . "/includes/navbar.php"; ?>
<main>
  <div class="page-h">
    <h1>Lacak Pesanan</h1>
    <p>Pantau pesananmu dari diproses, dikirim, sampai diterima.</p>
    <form class="lacak-cari" id="formLacak">
      <input type="text" id="noPesanan" placeholder="Masukkan nomor pesanan, mis. TB10020002" aria-label="Nomor pesanan">
      <button class="btn" type="submit">Lacak</button>
    </form>
  </div>
  <div class="wrap" style="max-width:780px;margin:32px auto 64px">
    <div id="hasilLacak"></div>
  </div>
</main>
<div id="footer"></div>
<script src="js/app.js"></script>
</body>
</html>
