<?php require_once __DIR__ . '/includes/koneksi.php'; mulai_sesi(); ?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><link rel="preconnect" href="https://fonts.googleapis.com"><link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600;700&family=Work+Sans:wght@400;500;600&display=swap" rel="stylesheet"><link rel="stylesheet" href="css/style.css">
<title>Bloomé Bags — Tas Cantik untuk Cewek</title>
<meta name="description" content="Toko tas cewek: ransel, selempang, tote bag, tas tangan, dan clutch dengan pilihan warna elegan yang mudah dipadukan.">
</head>
<body data-page="index">
<?php include __DIR__ . "/includes/navbar.php"; ?>
<main>
  <section class="hero">
    <div class="wrap hero-in">
      <div>
        <span class="eyebrow">Katalog terbaru</span>
        <h1>Tas cewek buat kuliah, kerja, sampai kondangan</h1>
        <p>Ada ransel, selempang, tote bag, tas tangan, dan clutch. Foto dan stok di sini sesuai barang yang ada, tinggal pilih lalu pesan.</p>
        <form class="search" id="formCari">
          <input type="text" id="kataKunci" placeholder="Cari tote bag, ransel, clutch..." aria-label="Cari tas">
          <button class="btn" type="submit">Cari</button>
        </form>
      </div>
      <div class="hero-img"><img src="images/tangan-petite-cream.jpg" alt="Koleksi tas Bloomé Bags"></div>
    </div>
  </section>

  <section class="strip">
    <div class="wrap strip-in">
      <span>Kirim ke seluruh Indonesia</span>
      <span>Resi dikirim setelah pesanan dikemas</span>
      <span>Bayar lewat transfer bank</span>
      <span>Stok sesuai sisa barang</span>
    </div>
  </section>

  <section class="sec">
    <div class="wrap">
      <div class="sec-h"><h2>Belanja per kategori</h2><a href="katalog.php">Lihat semua</a></div>
      <div class="kat-grid" id="kategoriList"></div>
    </div>
  </section>

  <section class="sec" style="background:var(--white)">
    <div class="wrap">
      <div class="sec-h"><h2>Tas terbaru</h2><a href="katalog.php">Lihat katalog</a></div>
      <div class="grid" id="terbaruList"></div>
    </div>
  </section>

  <section class="sec">
    <div class="wrap">
      <div class="sec-h"><h2>Paling banyak dicari</h2><a href="katalog.php?urut=laris">Lihat semua</a></div>
      <div class="grid" id="populerList"></div>
    </div>
  </section>
</main>
<div id="footer"></div>
<script src="js/app.js"></script>
</body>
</html>
