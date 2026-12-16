<?php
/**
 * POST api/auth.php  (JSON)
 *   {aksi:'login', email, pass}          -> masuk
 *   {aksi:'daftar', nama, email, hp, pass} -> daftar akun pelanggan
 *   {aksi:'keluar'}                      -> keluar
 *   {aksi:'profil', nama, hp}            -> ubah profil
 *   {aksi:'sandi', lama, baru}           -> ganti kata sandi
 */
require_once __DIR__ . '/../includes/koneksi.php';
api_mulai();
$d  = input_json();
$db = db();

switch ($d['aksi'] ?? '') {

    case 'login':
        $email = strtolower(trim((string)($d['email'] ?? '')));
        $pass  = (string)($d['pass'] ?? '');
        $st = $db->prepare('SELECT id, password, role, aktif FROM users WHERE lower(email) = ?');
        $st->execute([$email]);
        $u = $st->fetch();
        if (!$u || !password_verify($pass, $u['password'])) {
            json_out(['error' => 'Email atau kata sandi salah'], 401);
        }
        if ((int)$u['aktif'] !== 1) {
            json_out(['error' => 'Akun ini sudah dinonaktifkan admin'], 403);
        }
        session_regenerate_id(true);
        $_SESSION['uid'] = (int)$u['id'];
        json_out(['ok' => true, 'role' => $u['role']]);

    case 'daftar':
        $nama  = trim((string)($d['nama'] ?? ''));
        $email = strtolower(trim((string)($d['email'] ?? '')));
        $hp    = trim((string)($d['hp'] ?? ''));
        $pass  = (string)($d['pass'] ?? '');
        if (panjang_teks($nama) < 3)                          json_out(['error' => 'Nama minimal 3 huruf'], 422);
        if (!filter_var($email, FILTER_VALIDATE_EMAIL))    json_out(['error' => 'Format email tidak valid'], 422);
        if (!preg_match('/^[0-9+]{9,15}$/', $hp))          json_out(['error' => 'Nomor HP tidak valid'], 422);
        if (strlen($pass) < 6)                             json_out(['error' => 'Kata sandi minimal 6 karakter'], 422);
        $st = $db->prepare('SELECT 1 FROM users WHERE lower(email) = ?');
        $st->execute([$email]);
        if ($st->fetch()) {
            json_out(['error' => 'Email sudah terdaftar'], 409);
        }
        $db->prepare("INSERT INTO users (nama, email, hp, password, role, aktif) VALUES (?,?,?,?, 'pelanggan', 1)")
           ->execute([$nama, $email, $hp, password_hash($pass, PASSWORD_DEFAULT)]);
        json_out(['ok' => true]);

    case 'keluar':
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $c = session_get_cookie_params();
            setcookie(session_name(), '', time() - 3600, $c['path'], $c['domain'], $c['secure'], $c['httponly']);
        }
        session_destroy();
        json_out(['ok' => true]);

    case 'profil':
        $u    = wajib_login();
        $nama = trim((string)($d['nama'] ?? ''));
        $hp   = trim((string)($d['hp'] ?? ''));
        if (panjang_teks($nama) < 3)                 json_out(['error' => 'Nama minimal 3 huruf'], 422);
        if (!preg_match('/^[0-9+]{9,15}$/', $hp)) json_out(['error' => 'Nomor HP tidak valid'], 422);
        $db->prepare('UPDATE users SET nama = ?, hp = ? WHERE id = ?')->execute([$nama, $hp, $u['id']]);
        json_out(['ok' => true]);

    case 'sandi':
        $u    = wajib_login();
        $lama = (string)($d['lama'] ?? '');
        $baru = (string)($d['baru'] ?? '');
        $st = $db->prepare('SELECT password FROM users WHERE id = ?');
        $st->execute([$u['id']]);
        $hash = (string)$st->fetchColumn();
        if (!password_verify($lama, $hash)) json_out(['error' => 'Kata sandi lama salah'], 422);
        if (strlen($baru) < 6)              json_out(['error' => 'Kata sandi baru minimal 6 karakter'], 422);
        $db->prepare('UPDATE users SET password = ? WHERE id = ?')
           ->execute([password_hash($baru, PASSWORD_DEFAULT), $u['id']]);
        json_out(['ok' => true]);

    default:
        json_out(['error' => 'Aksi tidak dikenal'], 400);
}
