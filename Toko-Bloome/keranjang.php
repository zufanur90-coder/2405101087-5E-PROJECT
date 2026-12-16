<?php require_once __DIR__ . '/includes/koneksi.php'; mulai_sesi(); ?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><link rel="preconnect" href="https://fonts.googleapis.com"><link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600;700&family=Work+Sans:wght@400;500;600&display=swap" rel="stylesheet"><link rel="stylesheet" href="css/style.css">
<title>Keranjang — Bloomé Bags</title>
</head>
<body data-page="keranjang">
<?php include __DIR__ . "/includes/navbar.php"; ?>
<main>
  <div class="page-h"><h1>Keranjang Belanja</h1><p>Cek lagi tas pilihanmu sebelum dipesan.</p></div>
  <div class="wrap" style="margin:32px auto 64px">
    <div id="isiKeranjang"></div>
  </div>
</main>
<div id="footer"></div>
<script src="js/app.js"></script>
</body>
</html>
