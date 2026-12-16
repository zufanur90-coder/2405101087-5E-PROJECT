<?php
$navPage = basename($_SERVER['PHP_SELF']);
require_once __DIR__ . '/koneksi.php';
// Data toko, akun, dan pesanan dibaca dari PostgreSQL lalu diberikan ke js/app.js
$dataAwal = data_boot(user_login());
?>
<script>window.__BOOT = <?php echo json_encode($dataAwal, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>;</script>
<header id="navbar" data-php-nav="1">
  <div class="wrap nav-in">
    <a class="logo" href="index.php">Bloomé<span>Bags</span></a>
    <button class="burger" id="burger" aria-label="Menu"><svg class="ik" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16"/></svg></button>
    <nav class="menu" id="menu">
      <a href="index.php" class="<?php echo $navPage === 'index.php' ? 'on' : ''; ?>">Beranda</a>
      <a href="katalog.php" class="<?php echo $navPage === 'katalog.php' ? 'on' : ''; ?>">Katalog</a>
      <a href="login.php" class="<?php echo $navPage === 'login.php' ? 'on' : ''; ?>">Masuk</a>
      <a href="register.php" class="daftar">Daftar</a>
    </nav>
  </div>
</header>
<script>
document.addEventListener('DOMContentLoaded', function () {
  var burger = document.getElementById('burger');
  var menu = document.getElementById('menu');
  if (burger && menu) burger.addEventListener('click', function () {
    menu.classList.toggle('open');
  });
});
</script>
