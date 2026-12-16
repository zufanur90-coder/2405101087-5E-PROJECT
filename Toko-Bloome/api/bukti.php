<?php
/** GET api/bukti.php?id=TB... -> gambar bukti transfer (hanya pemilik pesanan atau admin). */
require_once __DIR__ . '/../includes/koneksi.php';
api_mulai(false);
$u = wajib_login();
$st = db()->prepare('SELECT user_id, bukti FROM pesanan WHERE id = ?');
$st->execute([(string)($_GET['id'] ?? '')]);
$r = $st->fetch();
if (!$r || $r['bukti'] === null || $r['bukti'] === '' || ($u['role'] !== 'admin' && (int)$r['user_id'] !== $u['id'])) {
    json_out(['error' => 'Bukti tidak ditemukan'], 404);
}
if (!preg_match('#^data:(image/(?:jpeg|png));base64,(.+)$#s', $r['bukti'], $m)) {
    json_out(['error' => 'Bukti tidak valid'], 404);
}
header('Content-Type: ' . $m[1]);
header('Cache-Control: private, max-age=3600');
header('X-Content-Type-Options: nosniff');
echo base64_decode($m[2]);
