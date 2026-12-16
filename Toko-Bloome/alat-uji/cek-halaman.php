<?php
/**
 * Alat uji: memeriksa bahwa semua halaman, file config, dan folder penting ada.
 * Buka: http://localhost/uts/alat-uji/cek-halaman.php
 */
$root = dirname(__DIR__);
$cek = [
  'file' => [
    'index.php','katalog.php','detail.php','keranjang.php','checkout.php','login.php','register.php',
    'profil.php','riwayat.php','pesanan.php','lacak.php','cek-koneksi.php',
    'admin-login.php','admin-dashboard.php','admin-menu.php','admin-pesanan.php','admin-laporan.php','admin-info.php',
    'config/config.php','config/database.php','includes/koneksi.php','includes/navbar.php',
    'css/style.css','js/app.js','database/toko_tas.sql','api/produk.php','api/kategori.php','api/auth.php','api/pesanan.php','api/admin.php','api/data.php','api/bukti.php','database/migrasi.sql','.htaccess',
  ],
  'folder' => ['images','uploads','screenshots','alat-uji'],
];
?>
<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><title>Alat Uji</title>
<style>body{font-family:system-ui,sans-serif;max-width:560px;margin:30px auto;padding:0 16px}
.ok{color:#1d6b2a}.x{color:#a12626;font-weight:700}li{padding:2px 0}</style></head><body>
<h1>Pemeriksaan struktur proyek</h1><ul>
<?php foreach ($cek as $jenis => $daftar): foreach ($daftar as $p):
  $ada = $jenis === 'file' ? is_file("$root/$p") : is_dir("$root/$p"); ?>
  <li class="<?php echo $ada ? 'ok' : 'x'; ?>"><?php echo $ada ? '✔' : '✘'; ?> <?php echo htmlspecialchars($p); ?></li>
<?php endforeach; endforeach; ?>
</ul>
<p><a href="../cek-koneksi.php">Cek koneksi database →</a></p>
</body></html>
