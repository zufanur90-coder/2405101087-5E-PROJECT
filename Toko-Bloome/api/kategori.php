<?php
/** GET api/kategori.php -> daftar kategori aktif */
require_once __DIR__ . '/../includes/koneksi.php';

$r = db()->query('SELECT id, nama FROM kategori WHERE aktif = 1 ORDER BY id');
json_out($r->fetchAll());
