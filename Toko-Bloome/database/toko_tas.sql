SET TIME ZONE 'Asia/Jakarta';
-- Database Bloomé Bags (toko_tas) - versi PostgreSQL
-- Cara pakai: buat database kosong bernama toko_tas di pgAdmin,
-- klik kanan database itu -> Query Tool -> buka file ini -> Execute (F5).

DROP TABLE IF EXISTS pesanan_log, pesanan_item, pesanan, produk, kategori, users CASCADE;

CREATE TABLE users (
  id SERIAL PRIMARY KEY,
  nama VARCHAR(100) NOT NULL,
  email VARCHAR(120) NOT NULL UNIQUE,
  hp VARCHAR(20) DEFAULT '',
  password VARCHAR(255) NOT NULL,
  role VARCHAR(20) NOT NULL DEFAULT 'pelanggan' CHECK (role IN ('admin','pelanggan')),
  aktif SMALLINT NOT NULL DEFAULT 1,
  dibuat TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE kategori (
  id SERIAL PRIMARY KEY,
  nama VARCHAR(60) NOT NULL UNIQUE,
  aktif SMALLINT NOT NULL DEFAULT 1
);

CREATE TABLE produk (
  id SERIAL PRIMARY KEY,
  nama VARCHAR(120) NOT NULL,
  kategori_id INT NOT NULL,
  harga INT NOT NULL,
  stok INT NOT NULL DEFAULT 0,
  warna VARCHAR(255) NOT NULL DEFAULT '',
  terjual INT NOT NULL DEFAULT 0,
  foto VARCHAR(160) DEFAULT '',
  deskripsi TEXT,
  aktif SMALLINT NOT NULL DEFAULT 1,
  FOREIGN KEY (kategori_id) REFERENCES kategori(id)
);

CREATE TABLE pesanan (
  id VARCHAR(20) PRIMARY KEY,
  user_id INT NOT NULL,
  tanggal TIMESTAMP NOT NULL,
  total INT NOT NULL,
  penerima VARCHAR(100) NOT NULL,
  hp VARCHAR(20) NOT NULL,
  alamat TEXT NOT NULL,
  status VARCHAR(20) NOT NULL DEFAULT 'baru' CHECK (status IN ('baru','diproses','dikirim','selesai','dibatalkan')),
  bayar SMALLINT NOT NULL DEFAULT 0,
  resi VARCHAR(40) DEFAULT '',
  bukti TEXT,                      -- bukti transfer (gambar base64)
  bukti_waktu TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id)
);

CREATE TABLE pesanan_item (
  id SERIAL PRIMARY KEY,
  pesanan_id VARCHAR(20) NOT NULL,
  produk_id INT NOT NULL,
  nama VARCHAR(120) NOT NULL,
  warna VARCHAR(40) NOT NULL,
  qty INT NOT NULL,
  harga INT NOT NULL,
  FOREIGN KEY (pesanan_id) REFERENCES pesanan(id) ON DELETE CASCADE,
  FOREIGN KEY (produk_id) REFERENCES produk(id)
);

-- riwayat perubahan status pesanan (dipakai halaman Lacak Pesanan)
CREATE TABLE pesanan_log (
  id SERIAL PRIMARY KEY,
  pesanan_id VARCHAR(20) NOT NULL REFERENCES pesanan(id) ON DELETE CASCADE,
  status VARCHAR(20) NOT NULL,
  waktu TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  ket TEXT DEFAULT ''
);

-- ---------- Data awal ----------
INSERT INTO kategori (id,nama) VALUES (1,'Ransel'),(2,'Tas Selempang'),(3,'Tote Bag'),(4,'Tas Tangan'),(5,'Clutch');

-- Sandi: admin123 dan dewi123 (hash bcrypt, cocok dengan password_verify() PHP)
INSERT INTO users (id,nama,email,hp,password,role) VALUES
(1,'Admin Bloomé','admin@bloome.com','081200000000','$2y$10$qfHaTzfBe9YuY74j5x1Q5Ow1IkUNg/yfe6RY6tIjJMRnSJmRJw7XS','admin'),
(2,'Dewi Lestari','dewi@mail.com','081234567890','$2y$10$fjY6ist7b1XFZTzVCGKJSuepAg30j9sGUzMPsgq1skN5IVedc8kay','pelanggan');

INSERT INTO produk (id,nama,kategori_id,harga,stok,warna,terjual,foto,deskripsi) VALUES
(1,'Ransel Mini Bloom',1,189000,14,'Krem',41,'images/ransel-mini-bloom.jpg','Ransel mungil warna krem dengan saku depan dan dua saku samping. Muat tablet 10", botol minum kecil, dan dompet.'),
(2,'Ransel Kampus Daisy',1,249000,9,'Hitam',28,'images/ransel-kampus-daisy.jpg','Ransel hitam bahan parasut ringan anti air, dengan resleting emas dan tali bahu empuk untuk harian kuliah.'),
(11,'Ransel Bunny Blush',1,239000,8,'Krem',17,'images/ransel-bunny-blush.jpg','Ransel flap bertekstur anyaman dengan kancing kelinci emas. Manis untuk kuliah maupun jalan-jalan.'),
(3,'Selempang Rosie',2,165000,20,'Nude',52,'images/selempang-rosie.jpg','Tas selempang model saddle warna nude dengan kunci emas dan tali yang bisa diatur panjangnya.'),
(4,'Selempang Duo Saddle',2,199000,5,'Krem,Cokelat Susu',33,'images/selempang-duo-saddle.jpg','Tas selempang bertekstur kulit croco dengan rantai emas. Tersedia krem dan cokelat susu.'),
(12,'Selempang Noir Classic',2,189000,11,'Hitam',26,'images/selempang-noir-classic.jpg','Tas selempang hitam klasik dengan gesper emas. Tali panjang, simpel, cocok dipadukan dengan outfit apa pun.'),
(5,'Tote Latte Bunny',3,159000,25,'Krem',60,'images/tote-latte-bunny.jpg','Tote krem bertekstur renda lembut dengan gantungan kelinci. Lega untuk buku, laptop, dan keperluan harian.'),
(6,'Tote Bag Peony',3,149000,12,'Krem,Pink Dusty',37,'images/tote-peony.jpg','Tote krem dengan list pink dusty, motif timbul yang cantik, dan gantungan bulu lucu.'),
(13,'Tote Ribbon Cocoa',3,179000,10,'Krem,Cokelat Susu',21,'images/tote-ribbon-cocoa.jpg','Tote bahu berstruktur dengan tali cokelat dan pita satin bermutiara. Tampilan manis tapi tetap rapi.'),
(7,'Tas Tangan Mawar Klasik',4,279000,7,'Putih',24,'images/tangan-mawar-klasik.jpg','Tas tangan putih elegan dengan gantungan pompom dan charm hati. Tali bahu bisa dilepas, cocok ke acara semi formal.'),
(8,'Tas Tangan Petite Cream',4,259000,3,'Krem',19,'images/tangan-petite-cream.jpg','Tas tangan kecil warna krem dengan kunci emas. Muat ponsel, lipstik, dan kartu.'),
(14,'Tas Bahu Bow Pearl',4,239000,9,'Putih',15,'images/tangan-bow-pearl.jpg','Tas bahu putih berbentuk bulan sabit dengan pita emas. Dilengkapi tali panjang yang bisa dilepas.'),
(9,'Clutch Satin Blush',5,119000,16,'Pink Dusty',45,'images/clutch-satin-blush.jpg','Clutch beludru blush dengan list emas dan kancing kristal, pas untuk kondangan.'),
(10,'Clutch Pearl Evening',5,175000,6,'Krem',22,'images/clutch-pearl-evening.jpg','Clutch malam warna krem champagne dengan kancing mutiara dan rantai bahu yang bisa disimpan.'),
(15,'Clutch Glitter Quartet',5,149000,13,'Hitam,Pink Dusty,Emas,Silver',18,'images/clutch-glitter-quartet.jpg','Clutch berkilau dengan pegangan emas dan kancing kristal. Empat pilihan warna untuk pesta.');

INSERT INTO pesanan (id,user_id,tanggal,total,penerima,hp,alamat,status,bayar,resi) VALUES
('TB10020001',2,NOW() - INTERVAL '12 days',427000,'Dewi Lestari','081234567890','Jl. Melati No. 12, Surabaya, Jawa Timur 60111','selesai',1,'JNE88120034'),
('TB10020002',2,NOW() - INTERVAL '5 days',318000,'Dewi Lestari','081234567890','Jl. Melati No. 12, Surabaya, Jawa Timur 60111','dikirim',1,'JNT55102290'),
('TB10020003',2,NOW(),279000,'Dewi Lestari','081234567890','Jl. Melati No. 12, Surabaya, Jawa Timur 60111','baru',0,'');

INSERT INTO pesanan_item (pesanan_id,produk_id,nama,warna,qty,harga) VALUES
('TB10020001',1,'Ransel Mini Bloom','Krem',1,189000),
('TB10020001',9,'Clutch Satin Blush','Pink Dusty',2,119000),
('TB10020002',5,'Tote Latte Bunny','Krem',2,159000),
('TB10020003',7,'Tas Tangan Mawar Klasik','Putih',1,279000);

-- Sesuaikan penghitung SERIAL setelah insert dengan id manual
SELECT setval(pg_get_serial_sequence('users','id'),    (SELECT MAX(id) FROM users));
SELECT setval(pg_get_serial_sequence('kategori','id'), (SELECT MAX(id) FROM kategori));
SELECT setval(pg_get_serial_sequence('produk','id'),   (SELECT MAX(id) FROM produk));
SELECT setval(pg_get_serial_sequence('pesanan_item','id'), (SELECT MAX(id) FROM pesanan_item));
