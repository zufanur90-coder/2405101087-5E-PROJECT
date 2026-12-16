<?php require_once __DIR__ . '/includes/koneksi.php'; mulai_sesi(); ?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><link rel="preconnect" href="https://fonts.googleapis.com"><link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600;700&family=Work+Sans:wght@400;500;600&display=swap" rel="stylesheet"><link rel="stylesheet" href="css/style.css">
<title>Login Admin — Bloomé Bags</title>
</head>
<body data-page="login">
<?php include __DIR__ . "/includes/navbar.php"; ?>
<main class="auth">
  <div class="auth-card">
    <div class="auth-side">
      <h2>Area Admin</h2>
      <p>Masuk untuk mengelola tas, pesanan, pengguna, dan laporan penjualan.</p>
      <p style="margin-top:22px;font-size:.8rem;opacity:.9">Akun admin contoh:<br>admin@bloome.com / admin123</p>
    </div>
    <form class="auth-form" id="formLogin" novalidate>
      <h1>Masuk Admin</h1>
      <p class="sub">Gunakan email dan kata sandi akunmu.</p>
      <div class="fg"><label for="email">Email</label><input id="email" type="email" placeholder="nama@email.com" autocomplete="username"></div>
      <div class="fg"><label for="pass">Kata sandi</label><input id="pass" type="password" placeholder="Kata sandi" autocomplete="current-password"></div>
      <button class="btn block" type="submit">Masuk</button>
      <p class="alt"><a href="login.php">← Login pelanggan</a></p>
    </form>
  </div>
</main>
<div id="footer"></div>
<script src="js/app.js"></script>
</body>
</html>
