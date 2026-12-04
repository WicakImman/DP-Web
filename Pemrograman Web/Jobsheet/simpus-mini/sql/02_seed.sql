-- Data contoh untuk demo (aman dijalankan berulang: data hanya dimasukkan jika tabel masih kosong). Login: admin / admin123 (role admin)
INSERT INTO users (nama, username, password, role) VALUES
 ('Administrator', 'admin', '$2y$10$5lEHJzxFNoWHaMl4oYeKGeCo0ngYfKjFuGtr4Y5Hp14ZApD/1QDJK', 'admin')
ON CONFLICT (username) DO NOTHING;

DO $$
BEGIN
  IF NOT EXISTS (SELECT 1 FROM buku) THEN
    INSERT INTO buku (judul, pengarang, tahun, isbn, kategori, stok) VALUES
     ('Laskar Pelangi', 'Andrea Hirata', 2005, '978-979-3062-79-2', 'fiksi', 4),
     ('Bumi Manusia', 'Pramoedya Ananta Toer', 1980, '978-979-97312-3-4', 'fiksi', 2),
     ('Negeri 5 Menara', 'Ahmad Fuadi', 2009, '978-979-22-4861-6', 'fiksi', 0),
     ('Filosofi Teras', 'Henry Manampiring', 2018, '978-602-412-518-9', 'non-fiksi', 5),
     ('Sapiens', 'Yuval Noah Harari', 2011, '978-602-03-1275-3', 'non-fiksi', 3),
     ('Cosmos', 'Carl Sagan', 1980, '978-0-345-53943-4', 'sains', 2),
     ('Sang Pemimpi', 'Andrea Hirata', 2006, '978-979-3062-92-1', 'fiksi', 6),
     ('Brief Answers to the Big Questions', 'Stephen Hawking', 2018, '978-1-984-81919-2', 'sains', 1);
  END IF;
END $$;

DO $$
BEGIN
  IF NOT EXISTS (SELECT 1 FROM anggota) THEN
    INSERT INTO anggota (nama, no_anggota, alamat, no_hp) VALUES
     ('Budi Santoso', 'A001', 'Jl. Merdeka No. 10, Malang', '081234567890'),
     ('Siti Aminah', 'A002', 'Jl. Veteran No. 5, Malang', '082198765432'),
     ('Rizky Pratama', 'A003', 'Jl. Soekarno Hatta No. 21, Malang', '085712345678');
  END IF;
END $$;
