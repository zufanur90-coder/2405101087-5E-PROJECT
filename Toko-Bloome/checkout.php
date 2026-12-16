<?php require_once __DIR__ . '/includes/koneksi.php'; mulai_sesi(); ?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><link rel="preconnect" href="https://fonts.googleapis.com"><link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600;700&family=Work+Sans:wght@400;500;600&display=swap" rel="stylesheet"><link rel="stylesheet" href="css/style.css">
<title>Pemesanan — Bloomé Bags</title>
</head>
<body data-page="checkout">
<?php include __DIR__ . "/includes/navbar.php"; ?>
<main>
  <div class="wrap">
    <p class="crumb"><a href="keranjang.php">Keranjang</a> / Pemesanan</p>
    <div class="two">
      <form class="box" id="formPesan" novalidate>
        <h2>Data penerima</h2>
        <div class="row2">
          <div class="fg"><label for="nama">Nama penerima</label><input id="nama" type="text" placeholder="Nama lengkap"></div>
          <div class="fg"><label for="hp">Nomor HP</label><input id="hp" type="tel" placeholder="08xxxxxxxxxx"></div>
        </div>
        <div class="fg"><label for="alamat">Alamat pengiriman</label><textarea id="alamat" placeholder="Jalan, nomor rumah, kecamatan, kota, provinsi, kode pos"></textarea></div>
        <button class="btn block" type="submit">Tinjau pesanan</button>
      </form>
      <aside class="box">
        <h2>Ringkasan</h2>
        <div id="ringkasan"></div>
        <div class="sum-total"><span>Total bayar</span><span id="totalBayar"></span></div>
      </aside>
    </div>
  </div>
</main>

<div class="modal" id="modal">
  <div class="modal-c">
    <h3>Konfirmasi pesananmu</h3>
    <div id="isiModal"></div>
    <div class="btns">
      <button class="btn out" id="batalModal" type="button">Periksa lagi</button>
      <button class="btn" id="kirimModal" type="button">Ya, kirim pesanan</button>
    </div>
  </div>
</div>
<div id="footer"></div>
<script src="js/app.js"></script>
</body>
</html>
