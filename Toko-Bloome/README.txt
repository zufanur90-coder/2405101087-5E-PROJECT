BLOOME BAGS — PROYEK UTS (PHP + XAMPP + PostgreSQL)

CARA PAKAI
1. Salin folder "uts" ke C:\xampp\htdocs\
2. Start Apache di XAMPP. Pastikan PostgreSQL berjalan dan ekstensi pdo_pgsql aktif di php.ini.
3. Di pgAdmin: buat database kosong "toko_tas", buka Query Tool, load database/toko_tas.sql, Execute.
   Isi DB_PASS di config/database.php.
4. Cek koneksi: http://localhost/uts/cek-koneksi.php
5. Buka situs: http://localhost/uts/

SUDAH PUNYA DATABASE toko_tas YANG BERISI DATA?
  Tidak perlu dibuat ulang. Cukup ganti file proyek dengan versi ini. Kolom/tabel baru
  (pesanan.bukti, pesanan.bukti_waktu, pesanan_log) dibuat otomatis saat situs pertama dibuka.
  Kalau mau manual: jalankan database/migrasi.sql di pgAdmin.
  (Menjalankan toko_tas.sql lagi akan MENGHAPUS semua data lalu mengisi ulang data contoh.)

AKUN CONTOH
  Admin     : admin@bloome.com / admin123   (login lewat admin-login.php)
  Pelanggan : dewi@mail.com    / dewi123

YANG SUDAH TERSAMBUNG KE POSTGRESQL (lewat folder api/)
  - Daftar, masuk, keluar, ubah profil, ganti kata sandi  -> tabel users (sandi di-hash bcrypt)
  - Katalog, detail, stok                                  -> tabel produk, kategori
  - Checkout / pesanan                                     -> tabel pesanan, pesanan_item, pesanan_log
  - Riwayat, detail, lacak, batalkan, konfirmasi diterima, unggah bukti transfer
  - Admin: kelola tas & kategori, pesanan (bayar/status/resi), pengguna, laporan
  Hanya isi keranjang yang masih disimpan di browser (localStorage), sebelum pesanan dikirim.
  Data lama di localStorage (versi sebelumnya) tidak dipakai lagi.

CATATAN
- Cara mengecek di pgAdmin: klik kanan tabel "pesanan" -> View/Edit Data -> All Rows
  (tekan tombol refresh bila baru checkout).
- Jika terjadi error saat checkout, pesannya tampil di notifikasi halaman; detail teknis ada di
  log Apache (C:\xampp\apache\logs\error.log).
- Jika folder diberi nama selain "uts", ubah BASE_URL di config/config.php.
- Password PostgreSQL diisi di config/database.php.

STRUKTUR
  alat-uji/    alat pemeriksaan struktur proyek
  api/         endpoint JSON: produk, kategori, data, auth, pesanan, admin, bukti
  config/      config.php (umum) dan database.php (kredensial PostgreSQL)
  css/ js/ images/    aset
  database/    toko_tas.sql (struktur + data awal), migrasi.sql (untuk database lama)
  includes/    koneksi.php (koneksi, sesi, data halaman) dan navbar.php
  screenshots/ tangkapan layar untuk laporan
  uploads/     file unggahan
