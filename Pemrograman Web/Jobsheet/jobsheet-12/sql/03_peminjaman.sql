-- Jobsheet 12: tabel peminjaman, menghubungkan buku dan anggota
-- Jalankan: psql -d simpus_mini -f sql/03_peminjaman.sql

CREATE TABLE IF NOT EXISTS peminjaman (
    id SERIAL PRIMARY KEY,
    buku_id INTEGER NOT NULL REFERENCES buku(id),
    anggota_id INTEGER NOT NULL REFERENCES anggota(id),
    tanggal_pinjam DATE NOT NULL DEFAULT CURRENT_DATE,
    tanggal_jatuh_tempo DATE NOT NULL DEFAULT (CURRENT_DATE + INTERVAL '14 days')::date,
    tanggal_kembali DATE,
    status VARCHAR(20) NOT NULL DEFAULT 'dipinjam'
);

-- Pastikan kolom Jobsheet 12 + Latihan 2 tersedia meskipun tabel peminjaman sudah dibuat sebelumnya
ALTER TABLE peminjaman
    ADD COLUMN IF NOT EXISTS status VARCHAR(20) NOT NULL DEFAULT 'dipinjam';

ALTER TABLE peminjaman
    ADD COLUMN IF NOT EXISTS tanggal_jatuh_tempo DATE NOT NULL DEFAULT (CURRENT_DATE + INTERVAL '14 days')::date;

-- Sinkronisasi status & jatuh tempo bila ada baris lama sebelum kolom ditambahkan
UPDATE peminjaman
SET status = 'dikembalikan'
WHERE tanggal_kembali IS NOT NULL AND status = 'dipinjam';

UPDATE peminjaman
SET tanggal_jatuh_tempo = (tanggal_pinjam + INTERVAL '14 days')::date
WHERE tanggal_jatuh_tempo <> (tanggal_pinjam + INTERVAL '14 days')::date
  AND status = 'dipinjam';

-- Jika kolom batas_kembali ada dari skema sebelumnya, beri nilai default agar INSERT tidak gagal
DO $$
BEGIN
    IF EXISTS (
        SELECT 1 FROM information_schema.columns
        WHERE table_schema = 'public'
          AND table_name = 'peminjaman'
          AND column_name = 'batas_kembali'
    ) THEN
        ALTER TABLE peminjaman
            ALTER COLUMN batas_kembali SET DEFAULT (CURRENT_DATE + INTERVAL '14 days')::date;
    END IF;
END $$;
