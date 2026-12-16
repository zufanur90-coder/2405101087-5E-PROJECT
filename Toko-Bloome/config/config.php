<?php
/**
 * Konfigurasi umum aplikasi Bloomé Bags.
 */
define('APP_NAME', 'Bloomé Bags');
define('APP_ENV', 'development');          // ganti ke 'production' saat dipublikasikan

// Folder proyek (sesuaikan jika nama folder di htdocs berbeda)
define('BASE_PATH', dirname(__DIR__));
define('BASE_URL', '/uts/');

// Folder unggahan (bukti transfer, dll.)
define('UPLOAD_PATH', BASE_PATH . '/uploads/');
define('UPLOAD_URL', BASE_URL . 'uploads/');
define('UPLOAD_MAX_BYTES', 2 * 1024 * 1024);   // 2 MB

date_default_timezone_set('Asia/Jakarta');

if (APP_ENV === 'development') {
    ini_set('display_errors', '1');
    error_reporting(E_ALL);
} else {
    ini_set('display_errors', '0');
    error_reporting(E_ALL & ~E_NOTICE & ~E_DEPRECATED);
}
