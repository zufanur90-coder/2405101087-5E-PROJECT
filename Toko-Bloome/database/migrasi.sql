-- Migrasi untuk database toko_tas yang SUDAH berisi data (tidak menghapus apa pun).
-- Jalankan di pgAdmin: klik kanan database toko_tas -> Query Tool -> buka file ini -> Execute (F5).
-- Catatan: aplikasi juga menjalankan langkah ini otomatis saat pertama kali dibuka.

ALTER TABLE pesanan ADD COLUMN IF NOT EXISTS bukti TEXT;
ALTER TABLE pesanan ADD COLUMN IF NOT EXISTS bukti_waktu TIMESTAMP;

CREATE TABLE IF NOT EXISTS pesanan_log (
  id SERIAL PRIMARY KEY,
  pesanan_id VARCHAR(20) NOT NULL REFERENCES pesanan(id) ON DELETE CASCADE,
  status VARCHAR(20) NOT NULL,
  waktu TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  ket TEXT DEFAULT ''
);
