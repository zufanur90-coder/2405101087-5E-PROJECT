<?php require_once __DIR__ . '/includes/koneksi.php'; mulai_sesi(); ?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><link rel="preconnect" href="https://fonts.googleapis.com"><link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600;700&family=Work+Sans:wght@400;500;600&display=swap" rel="stylesheet"><link rel="stylesheet" href="css/style.css">
<title>Profil Saya — Bloomé Bags</title>
</head>
<body data-page="profil">
<?php include __DIR__ . "/includes/navbar.php"; ?>
<main>
  <div class="page-h"><h1>Profil Saya</h1><p>Kelola data diri dan keamanan akunmu.</p></div>
  <div class="wrap" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(300px,1fr));gap:26px;margin:36px auto 64px">
    <form class="box" id="formProfil" novalidate>
      <h2>Data diri</h2>
      <div class="fg"><label for="pNama">Nama lengkap</label><input id="pNama" type="text"></div>
      <div class="fg"><label for="pEmail">Email</label><input id="pEmail" type="email" readonly></div>
      <div class="fg"><label for="pHp">Nomor HP</label><input id="pHp" type="tel"></div>
      <button class="btn" type="submit">Simpan perubahan</button>
    </form>
    <form class="box" id="formSandi" novalidate>
      <h2>Ganti kata sandi</h2>
      <div class="fg"><label for="sLama">Kata sandi lama</label><input id="sLama" type="password" autocomplete="current-password"></div>
      <div class="fg"><label for="sBaru">Kata sandi baru</label><input id="sBaru" type="password" autocomplete="new-password"></div>
      <div class="fg"><label for="sUlang">Ulangi kata sandi baru</label><input id="sUlang" type="password" autocomplete="new-password"></div>
      <button class="btn out" type="submit">Ganti kata sandi</button>
    </form>
  </div>
</main>
<div id="footer"></div>
<script src="js/app.js"></script>
</body>
</html>
