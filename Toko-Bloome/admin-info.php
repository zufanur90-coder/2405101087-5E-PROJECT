<?php require_once __DIR__ . '/includes/koneksi.php'; mulai_sesi(); ?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><link rel="preconnect" href="https://fonts.googleapis.com"><link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600;700&family=Work+Sans:wght@400;500;600&display=swap" rel="stylesheet"><link rel="stylesheet" href="css/style.css">
<title>Kelola Pengguna — Bloomé Bags</title>
</head>
<body data-page="adminPengguna">
<?php include __DIR__ . "/includes/navbar.php"; ?>
<main class="wrap admin">
  <aside class="side" id="adminNav"></aside>
  <section>
    <h1>Kelola pengguna</h1>
    <div class="tbl-wrap"><table><thead><tr><th>Pengguna</th><th>No. HP</th><th>Peran</th><th>Pesanan</th><th>Status</th><th>Aksi</th></tr></thead><tbody id="tabelUser"></tbody></table></div>
  </section>
</main>
<div id="footer"></div>
<script src="js/app.js"></script>
</body>
</html>
