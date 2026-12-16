<?php
/** GET api/data.php -> seluruh data yang dibutuhkan halaman (sesuai hak akses pengguna). */
require_once __DIR__ . '/../includes/koneksi.php';
api_mulai(false);
json_out(data_boot(user_login()));
