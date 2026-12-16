<?php require_once __DIR__ . '/includes/koneksi.php'; mulai_sesi(); ?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><link rel="preconnect" href="https://fonts.googleapis.com"><link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600;700&family=Work+Sans:wght@400;500;600&display=swap" rel="stylesheet"><link rel="stylesheet" href="css/style.css">
<title>Daftar Akun — Bloomé Bags</title>
</head>
<body data-page="register">
<?php include __DIR__ . "/includes/navbar.php"; ?>
<main class="auth">
  <div class="auth-card" style="grid-template-columns:1.1fr .9fr">
    <form class="auth-form" id="formDaftar" novalidate>
      <h1>Buat akun baru</h1>
      <p class="sub">Gratis dan cuma semenit.</p>
      <div class="fg"><label for="nama">Nama lengkap</label><input id="nama" type="text" placeholder="Nama kamu"></div>
      <div class="row2">
        <div class="fg"><label for="email">Email</label><input id="email" type="email" placeholder="nama@email.com"></div>
        <div class="fg"><label for="hp">Nomor HP</label><input id="hp" type="tel" placeholder="08xxxxxxxxxx"></div>
      </div>
      <div class="row2">
        <div class="fg"><label for="pass">Kata sandi</label><input id="pass" type="password" placeholder="Min. 6 karakter" autocomplete="new-password"></div>
        <div class="fg"><label for="pass2">Ulangi sandi</label><input id="pass2" type="password" placeholder="Ketik ulang" autocomplete="new-password"></div>
      </div>
      <button class="btn block" type="submit">Daftar sekarang</button>
      <p class="alt">Sudah punya akun? <a href="login.php">Masuk</a></p>
    </form>
    <div class="auth-side" style="background:linear-gradient(160deg,#8c1c2c,#4a0f19)">
      <h2>Kenapa daftar?</h2>
      <p class="cek-list"><span><svg class="ik" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg>Simpan keranjang belanja</span><span><svg class="ik" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg>Pantau status &amp; nomor resi</span><span><svg class="ik" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg>Batalkan pesanan yang belum dibayar</span><span><svg class="ik" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg>Riwayat belanja tersimpan</span></p>
    </div>
  </div>
</main>
<div id="footer"></div>
<script src="js/app.js"></script>
</body>
</html>
