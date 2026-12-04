-- Latihan 2 (Ingat Saya): kolom untuk menyimpan hash token cookie
-- Jalankan di Query Tool pgAdmin (database simpus_mini)

ALTER TABLE users ADD COLUMN IF NOT EXISTS remember_token VARCHAR(64);
ALTER TABLE users ADD COLUMN IF NOT EXISTS remember_expires TIMESTAMP;
