<?php
/**
 * GET api/produk.php            -> semua produk aktif
 * GET api/produk.php?id=3       -> satu produk
 * GET api/produk.php?kategori=Clutch
 */
require_once __DIR__ . '/../includes/koneksi.php';

$db  = db();
$sql = 'SELECT p.id, p.nama, k.nama AS kategori, p.harga, p.stok, p.warna, p.terjual, p.foto, p.deskripsi
        FROM produk p JOIN kategori k ON k.id = p.kategori_id
        WHERE p.aktif = 1';
$par = [];

if (isset($_GET['id'])) {
    $sql .= ' AND p.id = ?'; $par[] = (int)$_GET['id'];
}
if (!empty($_GET['kategori'])) {
    $sql .= ' AND k.nama = ?'; $par[] = $_GET['kategori'];
}
$sql .= ' ORDER BY p.id DESC';

$st = $db->prepare($sql);
$st->execute($par);
$data = $st->fetchAll();

foreach ($data as &$d) {
    $d['id'] = (int)$d['id']; $d['harga'] = (int)$d['harga'];
    $d['stok'] = (int)$d['stok']; $d['terjual'] = (int)$d['terjual'];
    $d['warna'] = $d['warna'] === '' ? [] : explode(',', $d['warna']);
}
unset($d);

json_out(isset($_GET['id']) ? ($data[0] ?? ['error' => 'Produk tidak ditemukan']) : $data,
         (isset($_GET['id']) && !$data) ? 404 : 200);
