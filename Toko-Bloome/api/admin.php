<?php
/**
 * POST api/admin.php  (JSON, khusus admin)
 *   produk_simpan {id?, nama, kat, harga, stok, desk, warna[]}
 *   produk_toggle {id}     kat_toggle {nama}     kat_tambah {nama}     user_toggle {id}
 */
require_once __DIR__ . '/../includes/koneksi.php';
api_mulai();
wajib_login(true);
$d  = input_json();
$db = db();

const WARNA_SAH = ['Pink Dusty', 'Krem', 'Putih', 'Cokelat Susu', 'Sage', 'Hitam', 'Nude', 'Emas', 'Silver'];

switch ($d['aksi'] ?? '') {

    case 'produk_simpan':
        $nama  = trim((string)($d['nama'] ?? ''));
        $harga = (int)($d['harga'] ?? 0);
        $stok  = $d['stok'] ?? null;
        $desk  = trim((string)($d['desk'] ?? ''));
        $warna = array_values(array_unique(array_filter((array)($d['warna'] ?? []), fn($w) => in_array($w, WARNA_SAH, true))));
        if (panjang_teks($nama) < 3)                    json_out(['error' => 'Nama tas minimal 3 huruf'], 422);
        if ($harga <= 0)                             json_out(['error' => 'Harga harus lebih dari 0'], 422);
        if (!is_int($stok) || $stok < 0)             json_out(['error' => 'Stok harus bilangan bulat ≥ 0'], 422);
        if (!$warna)                                 json_out(['error' => 'Pilih minimal satu warna'], 422);
        $st = $db->prepare('SELECT id FROM kategori WHERE nama = ? AND aktif = 1');
        $st->execute([(string)($d['kat'] ?? '')]);
        $katId = $st->fetchColumn();
        if (!$katId)                                 json_out(['error' => 'Kategori tidak valid'], 422);

        $id = (int)($d['id'] ?? 0);
        if ($id > 0) {
            $st = $db->prepare('UPDATE produk SET nama=?, kategori_id=?, harga=?, stok=?, warna=?, deskripsi=? WHERE id=?');
            $st->execute([$nama, $katId, $harga, $stok, implode(',', $warna), $desk, $id]);
            if (!$st->rowCount()) json_out(['error' => 'Tas tidak ditemukan'], 404);
        } else {
            $db->prepare("INSERT INTO produk (nama, kategori_id, harga, stok, warna, terjual, foto, deskripsi, aktif)
                          VALUES (?,?,?,?,?,0,'',?,1)")
               ->execute([$nama, $katId, $harga, $stok, implode(',', $warna), $desk]);
        }
        json_out(['ok' => true]);

    case 'produk_toggle':
        $st = $db->prepare('UPDATE produk SET aktif = 1 - aktif WHERE id = ?');
        $st->execute([(int)($d['id'] ?? 0)]);
        if (!$st->rowCount()) json_out(['error' => 'Tas tidak ditemukan'], 404);
        json_out(['ok' => true]);

    case 'kat_toggle':
        $st = $db->prepare('UPDATE kategori SET aktif = 1 - aktif WHERE nama = ?');
        $st->execute([(string)($d['nama'] ?? '')]);
        if (!$st->rowCount()) json_out(['error' => 'Kategori tidak ditemukan'], 404);
        json_out(['ok' => true]);

    case 'kat_tambah':
        $nama = trim((string)($d['nama'] ?? ''));
        if (panjang_teks($nama) < 3) json_out(['error' => 'Nama kategori minimal 3 huruf'], 422);
        $st = $db->prepare('SELECT 1 FROM kategori WHERE lower(nama) = lower(?)');
        $st->execute([$nama]);
        if ($st->fetch()) json_out(['error' => 'Kategori sudah ada'], 409);
        $db->prepare('INSERT INTO kategori (nama, aktif) VALUES (?, 1)')->execute([$nama]);
        json_out(['ok' => true]);

    case 'user_toggle':
        $st = $db->prepare("UPDATE users SET aktif = 1 - aktif WHERE id = ? AND role = 'pelanggan'");
        $st->execute([(int)($d['id'] ?? 0)]);
        if (!$st->rowCount()) json_out(['error' => 'Akun tidak ditemukan'], 404);
        json_out(['ok' => true]);

    default:
        json_out(['error' => 'Aksi tidak dikenal'], 400);
}
