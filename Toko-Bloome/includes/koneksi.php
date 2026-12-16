<?php
/**
 * Koneksi database (PDO PostgreSQL) + fungsi bantu sesi/login dan data halaman.
 * Pemakaian:
 *   require_once __DIR__ . '/koneksi.php';
 *   $db = db();                                  // objek PDO
 *   $hasil = $db->query('SELECT * FROM produk')->fetchAll();
 */
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';

const ZONA_OFFSET = '+07:00';   // Asia/Jakarta (tanpa DST)
const FMT_ISO_SQL = "YYYY-MM-DD\"T\"HH24:MI:SS";

function db(): PDO
{
    static $koneksi = null;
    if ($koneksi instanceof PDO) {
        return $koneksi;
    }

    try {
        $dsn = 'pgsql:host=' . DB_HOST . ';port=' . DB_PORT . ';dbname=' . DB_NAME;
        $koneksi = new PDO($dsn, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
        $koneksi->exec("SET client_encoding TO 'UTF8'");
        $koneksi->exec("SET TIME ZONE 'Asia/Jakarta'");
    } catch (PDOException $e) {
        $pesan = (APP_ENV === 'development')
            ? 'Koneksi database gagal: ' . $e->getMessage()
            : 'Koneksi database gagal.';
        if (defined('API_MODE')) {
            json_out(['error' => $pesan], 500);
        }
        http_response_code(500);
        die($pesan);
    }
    pastikan_skema($koneksi);
    return $koneksi;
}

/**
 * Menambah kolom/tabel baru (bukti transfer & riwayat status pesanan) bila belum ada,
 * sehingga database lama tidak perlu dibuat ulang. Isinya sama dengan database/migrasi.sql.
 */
function pastikan_skema(PDO $k): void
{
    try {
        $kolom = (int)$k->query("SELECT COUNT(*) FROM information_schema.columns
                                 WHERE table_name = 'pesanan' AND column_name = 'bukti'")->fetchColumn();
        $log = $k->query("SELECT to_regclass('public.pesanan_log')")->fetchColumn();
        if ($kolom === 0 || !$log) {
            $k->exec("ALTER TABLE pesanan ADD COLUMN IF NOT EXISTS bukti TEXT");
            $k->exec("ALTER TABLE pesanan ADD COLUMN IF NOT EXISTS bukti_waktu TIMESTAMP");
            $k->exec("CREATE TABLE IF NOT EXISTS pesanan_log (
                        id SERIAL PRIMARY KEY,
                        pesanan_id VARCHAR(20) NOT NULL REFERENCES pesanan(id) ON DELETE CASCADE,
                        status VARCHAR(20) NOT NULL,
                        waktu TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
                        ket TEXT DEFAULT ''
                      )");
        }
    } catch (PDOException $e) {
        // tabel dasar belum dibuat: biarkan, pesan error muncul di query berikutnya
    }
}

/** Kirim respons JSON (dipakai oleh folder api/). */
function json_out($data, int $kode = 200): void
{
    http_response_code($kode);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

/* ================= sesi & login ================= */

function mulai_sesi(): void
{
    if (session_status() === PHP_SESSION_NONE && !headers_sent()) {
        session_name('bloome_sid');
        session_set_cookie_params([
            'lifetime' => 0,
            'path'     => '/',
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
        session_start();
    }
}

/** Pengguna yang sedang login (null jika belum / akun dinonaktifkan). */
function user_login(): ?array
{
    mulai_sesi();
    if (empty($_SESSION['uid'])) {
        return null;
    }
    $st = db()->prepare('SELECT id, nama, email, hp, role, aktif FROM users WHERE id = ? AND aktif = 1');
    $st->execute([(int)$_SESSION['uid']]);
    $u = $st->fetch();
    return $u ? format_user($u) : null;
}

function format_user(array $u): array
{
    return [
        'id'    => (int)$u['id'],
        'nama'  => $u['nama'],
        'email' => $u['email'],
        'hp'    => $u['hp'] ?? '',
        'role'  => $u['role'],
        'aktif' => (int)$u['aktif'] === 1,
    ];
}

/* ================= bantuan untuk endpoint api/ ================= */

function api_mulai(bool $hanyaPost = true): void
{
    define('API_MODE', true);
    ini_set('display_errors', '0');
    header('Cache-Control: no-store');
    set_exception_handler(function (Throwable $e) {
        error_log($e);
        json_out(['error' => APP_ENV === 'development'
            ? 'Kesalahan server: ' . $e->getMessage()
            : 'Terjadi kesalahan di server'], 500);
    });
    mulai_sesi();
    if ($hanyaPost && ($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
        json_out(['error' => 'Metode tidak diizinkan'], 405);
    }
}

function input_json(): array
{
    $d = json_decode((string)file_get_contents('php://input'), true);
    return is_array($d) ? $d : [];
}

function wajib_login(bool $admin = false): array
{
    $u = user_login();
    if (!$u) {
        json_out(['error' => 'Silakan masuk dulu'], 401);
    }
    if ($admin && $u['role'] !== 'admin') {
        json_out(['error' => 'Fitur ini khusus admin'], 403);
    }
    return $u;
}

/** Jumlah karakter (UTF-8), tanpa bergantung pada ekstensi mbstring. */
function panjang_teks(string $t): int
{
    return function_exists('mb_strlen') ? mb_strlen($t, 'UTF-8') : (int)preg_match_all('/./su', $t);
}

function sekarang(): string
{
    return date('Y-m-d H:i:s');
}

function catat_log(PDO $db, string $pesananId, string $status, string $ket = ''): void
{
    $db->prepare('INSERT INTO pesanan_log (pesanan_id, status, waktu, ket) VALUES (?,?,?,?)')
       ->execute([$pesananId, $status, sekarang(), $ket]);
}

/* ================= data untuk halaman (menggantikan localStorage) ================= */

function data_boot(?array $u): array
{
    $db    = db();
    $admin = $u && $u['role'] === 'admin';

    // kategori
    $kategori = [];
    foreach ($db->query('SELECT id, nama, aktif FROM kategori ORDER BY id')->fetchAll() as $k) {
        $kategori[] = ['id' => (int)$k['id'], 'nama' => $k['nama'], 'ikon' => '', 'aktif' => (int)$k['aktif'] === 1];
    }

    // produk (pelanggan hanya menerima yang aktif)
    $sql = 'SELECT p.id, p.nama, k.nama AS kat, p.harga, p.stok, p.warna, p.terjual, p.foto, p.deskripsi, p.aktif
            FROM produk p JOIN kategori k ON k.id = p.kategori_id'
         . ($admin ? '' : ' WHERE p.aktif = 1') . ' ORDER BY p.id';
    $produk = [];
    foreach ($db->query($sql)->fetchAll() as $p) {
        $produk[] = [
            'id'      => (int)$p['id'],
            'nama'    => $p['nama'],
            'kat'     => $p['kat'],
            'harga'   => (int)$p['harga'],
            'stok'    => (int)$p['stok'],
            'warna'   => $p['warna'] === '' ? [] : array_map('trim', explode(',', $p['warna'])),
            'terjual' => (int)$p['terjual'],
            'foto'    => $p['foto'] ?? '',
            'desk'    => $p['deskripsi'] ?? '',
            'aktif'   => (int)$p['aktif'] === 1,
        ];
    }

    // pengguna (admin: semua; pelanggan: diri sendiri; tamu: kosong)
    $users = [];
    if ($admin) {
        foreach ($db->query('SELECT id, nama, email, hp, role, aktif FROM users ORDER BY id')->fetchAll() as $r) {
            $users[] = format_user($r);
        }
    } elseif ($u) {
        $users[] = $u;
    }

    return [
        'users'    => $users,
        'produk'   => $produk,
        'kategori' => $kategori,
        'pesanan'  => $u ? ambil_pesanan($db, $u) : [],
        'sesi'     => $u,
    ];
}

function ambil_pesanan(PDO $db, array $u): array
{
    $admin = $u['role'] === 'admin';
    $sql = 'SELECT id, user_id, to_char(tanggal, \'' . FMT_ISO_SQL . '\') AS tgl, total, penerima, hp, alamat,
                   status, bayar, resi,
                   (CASE WHEN bukti IS NOT NULL AND bukti <> \'\' THEN 1 ELSE 0 END) AS ada_bukti,
                   to_char(bukti_waktu, \'' . FMT_ISO_SQL . '\') AS bukti_tgl
            FROM pesanan' . ($admin ? '' : ' WHERE user_id = ?') . ' ORDER BY tanggal DESC, id DESC';
    $st = $db->prepare($sql);
    $st->execute($admin ? [] : [$u['id']]);
    $rows = $st->fetchAll();
    if (!$rows) {
        return [];
    }

    $ids = array_column($rows, 'id');
    $in  = implode(',', array_fill(0, count($ids), '?'));

    $items = [];
    $st = $db->prepare("SELECT pesanan_id, produk_id, nama, warna, qty, harga FROM pesanan_item
                        WHERE pesanan_id IN ($in) ORDER BY id");
    $st->execute($ids);
    foreach ($st->fetchAll() as $i) {
        $items[$i['pesanan_id']][] = [
            'pid' => (int)$i['produk_id'], 'nama' => $i['nama'], 'warna' => $i['warna'],
            'qty' => (int)$i['qty'], 'harga' => (int)$i['harga'],
        ];
    }

    $logs = [];
    $st = $db->prepare("SELECT pesanan_id, status, ket, to_char(waktu, '" . FMT_ISO_SQL . "') AS t
                        FROM pesanan_log WHERE pesanan_id IN ($in) ORDER BY id");
    $st->execute($ids);
    foreach ($st->fetchAll() as $l) {
        $logs[$l['pesanan_id']][] = ['s' => $l['status'], 't' => $l['t'] . ZONA_OFFSET, 'k' => $l['ket'] ?? ''];
    }

    $hasil = [];
    foreach ($rows as $r) {
        $o = [
            'id'       => $r['id'],
            'userId'   => (int)$r['user_id'],
            'tanggal'  => $r['tgl'] . ZONA_OFFSET,
            'items'    => $items[$r['id']] ?? [],
            'total'    => (int)$r['total'],
            'penerima' => $r['penerima'],
            'hp'       => $r['hp'],
            'alamat'   => $r['alamat'],
            'status'   => $r['status'],
            'bayar'    => (int)$r['bayar'] === 1,
            'resi'     => $r['resi'] ?? '',
            'log'      => $logs[$r['id']] ?? [],
        ];
        if ((int)$r['ada_bukti'] === 1) {
            $t = $r['bukti_tgl'] ?: $r['tgl'];
            $o['bukti'] = [
                'img' => 'api/bukti.php?id=' . rawurlencode($r['id']) . '&v=' . preg_replace('/\D/', '', $t),
                't'   => $t . ZONA_OFFSET,
            ];
        }
        $hasil[] = $o;
    }
    return $hasil;
}
