<?php require_once __DIR__ . '/includes/koneksi.php'; mulai_sesi(); ?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><link rel="preconnect" href="https://fonts.googleapis.com"><link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600;700&family=Work+Sans:wght@400;500;600&display=swap" rel="stylesheet"><link rel="stylesheet" href="css/style.css">
<title>Kelola Tas & Kategori — Bloomé Bags</title>
</head>
<body data-page="adminTas">
<?php include __DIR__ . "/includes/navbar.php"; ?>
<main class="wrap admin">
  <aside class="side" id="adminNav"></aside>
  <section>
    <h1>Kelola tas &amp; kategori</h1>

    <div class="box">
      <h2>Kategori</h2>
      <div id="listKat"></div>
      <form class="mini" id="formKat" style="margin-top:10px">
        <input id="kNama" placeholder="Nama kategori baru" style="max-width:240px">
        <button class="btn sm" type="submit">Tambah</button>
      </form>
    </div>

    <div class="box">
      <h2 id="judulForm">Tambah tas baru</h2>
      <form id="formTas" novalidate>
        <input type="hidden" id="tId">
        <div class="row2">
          <div class="fg"><label for="tNama">Nama tas</label><input id="tNama" type="text"></div>
          <div class="fg"><label for="tKat">Kategori</label><select id="tKat"></select></div>
        </div>
        <div class="row2">
          <div class="fg"><label for="tHarga">Harga (Rp)</label><input id="tHarga" type="number" min="1"></div>
          <div class="fg"><label for="tStok">Stok</label><input id="tStok" type="number" min="0" step="1"></div>
        </div>
        <div class="fg"><label>Warna tersedia</label><div class="chk-wrap" id="boxWarna"></div></div>
        <div class="fg"><label for="tDesk">Deskripsi</label><textarea id="tDesk"></textarea></div>
        <button class="btn" type="submit">Simpan</button>
        <button class="btn out" type="button" id="batalEdit">Kosongkan form</button>
      </form>
    </div>

    <h2>Daftar tas</h2>
    <div class="tbl-wrap"><table><thead><tr><th></th><th>Tas</th><th>Harga</th><th>Stok</th><th>Status</th><th>Aksi</th></tr></thead><tbody id="tabelTas"></tbody></table></div>
  </section>
</main>
<div id="footer"></div>
<script src="js/app.js"></script>
</body>
</html>
