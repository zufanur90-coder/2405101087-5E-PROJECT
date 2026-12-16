<?php
/**
 * POST api/pesanan.php  (JSON)
 * Pelanggan : buat, batal, terima, bukti
 * Admin     : bayar, status
 */
require_once __DIR__ . '/../includes/koneksi.php';
api_mulai();
$d  = input_json();
$db = db();

/** Ambil pesanan (dikunci untuk diubah). Pelanggan hanya boleh miliknya sendiri. */
function pesanan_terkunci(PDO $db, array $u, string $id): array
{
    $st = $db->prepare('SELECT * FROM pesanan WHERE id = ? FOR UPDATE');
    $st->execute([$id]);
    $o = $st->fetch();
    if (!$o || ($u['role'] !== 'admin' && (int)$o['user_id'] !== $u['id'])) {
        throw new RuntimeException('Pesanan tidak ditemukan');
    }
    return $o;
}

$aksi = $d['aksi'] ?? '';
$u    = wajib_login();
$db->beginTransaction();
try {
    switch ($aksi) {

        /* ---------- pelanggan membuat pesanan (checkout) ---------- */
        case 'buat':
            if ($u['role'] !== 'pelanggan') {
                throw new RuntimeException('Hanya akun pelanggan yang bisa memesan');
            }
            $nama   = trim((string)($d['penerima'] ?? ''));
            $hp     = trim((string)($d['hp'] ?? ''));
            $alamat = trim((string)($d['alamat'] ?? ''));
            if (panjang_teks($nama) < 3)                 throw new RuntimeException('Nama penerima minimal 3 huruf');
            if (!preg_match('/^[0-9+]{9,15}$/', $hp)) throw new RuntimeException('Nomor HP tidak valid');
            if (panjang_teks($alamat) < 15)              throw new RuntimeException('Alamat pengiriman belum lengkap');

            $keranjang = is_array($d['items'] ?? null) ? $d['items'] : [];
            if (!$keranjang) throw new RuntimeException('Keranjang masih kosong');

            // jumlah per produk (satu produk bisa dipesan di beberapa warna)
            $perProduk = [];
            $baris     = [];
            foreach ($keranjang as $it) {
                $pid = (int)($it['pid'] ?? 0);
                $qty = (int)($it['qty'] ?? 0);
                if ($pid <= 0 || $qty <= 0 || $qty > 99) throw new RuntimeException('Data keranjang tidak valid');
                $perProduk[$pid] = ($perProduk[$pid] ?? 0) + $qty;
                $baris[] = ['pid' => $pid, 'warna' => trim((string)($it['warna'] ?? '')), 'qty' => $qty];
            }
            ksort($perProduk);   // urutan tetap supaya tidak saling kunci

            $produk = [];
            foreach ($perProduk as $pid => $jml) {
                $st = $db->prepare('SELECT p.id, p.nama, p.harga, p.stok, p.warna, p.aktif, k.aktif AS kat_aktif
                                    FROM produk p JOIN kategori k ON k.id = p.kategori_id
                                    WHERE p.id = ? FOR UPDATE OF p');
                $st->execute([$pid]);
                $p = $st->fetch();
                if (!$p || (int)$p['aktif'] !== 1 || (int)$p['kat_aktif'] !== 1) {
                    throw new RuntimeException('Ada tas di keranjang yang sudah tidak tersedia');
                }
                if ($jml > (int)$p['stok']) {
                    throw new RuntimeException('Stok "' . $p['nama'] . '" berubah, cek keranjang lagi');
                }
                $produk[$pid] = $p;
            }

            $total = 0;
            foreach ($baris as &$b) {
                $p = $produk[$b['pid']];
                $warnaOk = array_map('trim', explode(',', $p['warna']));
                if (!in_array($b['warna'], $warnaOk, true)) {
                    throw new RuntimeException('Warna untuk "' . $p['nama'] . '" tidak tersedia');
                }
                $b['nama']  = $p['nama'];
                $b['harga'] = (int)$p['harga'];     // harga selalu dari database
                $total += $b['harga'] * $b['qty'];
            }
            unset($b);

            // nomor pesanan unik: TB + 8 digit
            $id = '';
            for ($i = 0; $i < 10; $i++) {
                $id = 'TB' . substr((string)(int)(microtime(true) * 1000), -8);
                $st = $db->prepare('SELECT 1 FROM pesanan WHERE id = ?');
                $st->execute([$id]);
                if (!$st->fetch()) break;
                usleep(2000);
            }

            $db->prepare("INSERT INTO pesanan (id, user_id, tanggal, total, penerima, hp, alamat, status, bayar, resi)
                          VALUES (?,?,?,?,?,?,?, 'baru', 0, '')")
               ->execute([$id, $u['id'], sekarang(), $total, $nama, $hp, $alamat]);

            $ins = $db->prepare('INSERT INTO pesanan_item (pesanan_id, produk_id, nama, warna, qty, harga) VALUES (?,?,?,?,?,?)');
            foreach ($baris as $b) {
                $ins->execute([$id, $b['pid'], $b['nama'], $b['warna'], $b['qty'], $b['harga']]);
            }
            $upd = $db->prepare('UPDATE produk SET stok = stok - ?, terjual = terjual + ? WHERE id = ?');
            foreach ($perProduk as $pid => $jml) {
                $upd->execute([$jml, $jml, $pid]);
            }
            catat_log($db, $id, 'baru', 'Pesanan dibuat');
            $db->commit();
            json_out(['ok' => true, 'id' => $id]);

        /* ---------- pelanggan membatalkan pesanan ---------- */
        case 'batal':
            $o = pesanan_terkunci($db, $u, (string)($d['id'] ?? ''));
            if ((int)$o['user_id'] !== $u['id']) throw new RuntimeException('Pesanan tidak ditemukan');
            if ((int)$o['bayar'] === 1 || !in_array($o['status'], ['baru', 'diproses'], true)) {
                throw new RuntimeException('Pesanan ini tidak bisa dibatalkan');
            }
            $st = $db->prepare('SELECT produk_id, qty FROM pesanan_item WHERE pesanan_id = ?');
            $st->execute([$o['id']]);
            $balik = $db->prepare('UPDATE produk SET stok = stok + ?, terjual = GREATEST(0, terjual - ?) WHERE id = ?');
            foreach ($st->fetchAll() as $i) {
                $balik->execute([$i['qty'], $i['qty'], $i['produk_id']]);
            }
            $db->prepare("UPDATE pesanan SET status = 'dibatalkan' WHERE id = ?")->execute([$o['id']]);
            catat_log($db, $o['id'], 'dibatalkan', 'Dibatalkan pelanggan');
            $db->commit();
            json_out(['ok' => true]);

        /* ---------- pelanggan konfirmasi paket diterima ---------- */
        case 'terima':
            $o = pesanan_terkunci($db, $u, (string)($d['id'] ?? ''));
            if ((int)$o['user_id'] !== $u['id'] || $o['status'] !== 'dikirim') {
                throw new RuntimeException('Pesanan ini belum bisa dikonfirmasi diterima');
            }
            $db->prepare("UPDATE pesanan SET status = 'selesai' WHERE id = ?")->execute([$o['id']]);
            catat_log($db, $o['id'], 'selesai', 'Dikonfirmasi diterima pelanggan');
            $db->commit();
            json_out(['ok' => true]);

        /* ---------- pelanggan unggah bukti transfer ---------- */
        case 'bukti':
            $o = pesanan_terkunci($db, $u, (string)($d['id'] ?? ''));
            if ((int)$o['user_id'] !== $u['id'] || (int)$o['bayar'] === 1 || $o['status'] === 'dibatalkan') {
                throw new RuntimeException('Bukti transfer tidak bisa diunggah untuk pesanan ini');
            }
            $img = (string)($d['img'] ?? '');
            if (!preg_match('#^data:image/(?:jpeg|png);base64,([A-Za-z0-9+/=]+)$#', $img, $m)
                || base64_decode($m[1], true) === false) {
                throw new RuntimeException('Gambar bukti tidak valid');
            }
            if (strlen($img) > 3 * 1024 * 1024) {
                throw new RuntimeException('Gambar terlalu besar, coba file yang lebih kecil');
            }
            $db->prepare('UPDATE pesanan SET bukti = ?, bukti_waktu = ? WHERE id = ?')
               ->execute([$img, sekarang(), $o['id']]);
            catat_log($db, $o['id'], 'bukti', 'Bukti transfer diunggah pelanggan');
            $db->commit();
            json_out(['ok' => true]);

        /* ---------- admin: tandai sudah dibayar ---------- */
        case 'bayar':
            wajib_login(true);
            $o = pesanan_terkunci($db, $u, (string)($d['id'] ?? ''));
            if ($o['status'] === 'dibatalkan') throw new RuntimeException('Pesanan sudah dibatalkan');
            $db->prepare('UPDATE pesanan SET bayar = 1 WHERE id = ?')->execute([$o['id']]);
            catat_log($db, $o['id'], 'bayar', 'Pembayaran dikonfirmasi admin');
            $db->commit();
            json_out(['ok' => true]);

        /* ---------- admin: ubah status + nomor resi ---------- */
        case 'status':
            wajib_login(true);
            $o      = pesanan_terkunci($db, $u, (string)($d['id'] ?? ''));
            $status = (string)($d['status'] ?? '');
            $resi   = trim((string)($d['resi'] ?? ''));
            if ($o['status'] === 'dibatalkan') throw new RuntimeException('Pesanan sudah dibatalkan');
            if (!in_array($status, ['baru', 'diproses', 'dikirim', 'selesai'], true)) {
                throw new RuntimeException('Status tidak valid');
            }
            if (panjang_teks($resi) > 40) throw new RuntimeException('Nomor resi terlalu panjang');
            if (in_array($status, ['dikirim', 'selesai'], true)) {
                if ((int)$o['bayar'] !== 1) throw new RuntimeException('Tandai dibayar dulu sebelum dikirim');
                if ($resi === '')           throw new RuntimeException('Isi nomor resi untuk status ' . $status);
            }
            $db->prepare('UPDATE pesanan SET status = ?, resi = ? WHERE id = ?')->execute([$status, $resi, $o['id']]);
            if ($status !== $o['status']) {
                catat_log($db, $o['id'], $status, $status === 'dikirim' ? 'Resi ' . $resi : '');
            }
            $db->commit();
            json_out(['ok' => true]);

        default:
            throw new RuntimeException('Aksi tidak dikenal');
    }
} catch (RuntimeException $e) {
    if ($db->inTransaction()) $db->rollBack();
    json_out(['error' => $e->getMessage()], 409);
} catch (Throwable $e) {
    if ($db->inTransaction()) $db->rollBack();
    throw $e;
}
