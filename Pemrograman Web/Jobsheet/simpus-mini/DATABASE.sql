CREATE TABLE IF NOT EXISTS buku (
    id SERIAL PRIMARY KEY,
    judul VARCHAR(255) NOT NULL,
    pengarang VARCHAR(255) NOT NULL,
    tahun INTEGER NOT NULL,
    isbn VARCHAR(50),
    stok INTEGER NOT NULL DEFAULT 0,
    kategori VARCHAR(50)
);
 
CREATE TABLE IF NOT EXISTS anggota (
    id SERIAL PRIMARY KEY,
    nama VARCHAR(255) NOT NULL,
    no_anggota VARCHAR(50) NOT NULL UNIQUE,
    alamat VARCHAR(255),
    no_hp VARCHAR(30)
);

   ALTER TABLE buku ADD COLUMN IF NOT EXISTS tanggal_ditambahkan TIMESTAMP DEFAULT NOW();


CREATE TABLE IF NOT EXISTS users (
    id SERIAL PRIMARY KEY,
    nama VARCHAR(255) NOT NULL,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role VARCHAR(20) NOT NULL DEFAULT 'petugas'
);


ALTER TABLE users ADD COLUMN IF NOT EXISTS remember_token VARCHAR(64);
ALTER TABLE users ADD COLUMN IF NOT EXISTS remember_expires TIMESTAMP;


SELECT id, nama, username, password, role FROM users;
UPDATE users SET role = 'admin' WHERE username = 'wicaku';

ALTER TABLE buku ADD COLUMN IF NOT EXISTS isbn VARCHAR(50);
ALTER TABLE buku ADD COLUMN IF NOT EXISTS kategori VARCHAR(50);
ALTER TABLE buku ADD COLUMN IF NOT EXISTS tanggal_ditambahkan TIMESTAMP NOT NULL DEFAULT NOW();

-- SIMPUS-Mini: skema lengkap. Jalankan di database kosong:  psql -U postgres -d simpus_mini -f sql/01_schema.sql
CREATE TABLE IF NOT EXISTS buku (
    id SERIAL PRIMARY KEY,
    judul VARCHAR(255) NOT NULL,
    pengarang VARCHAR(255) NOT NULL,
    tahun INTEGER NOT NULL,
    isbn VARCHAR(50),
    kategori VARCHAR(50),
    stok INTEGER NOT NULL DEFAULT 0 CHECK (stok >= 0),
    tanggal_ditambahkan TIMESTAMP NOT NULL DEFAULT NOW()
);

CREATE TABLE IF NOT EXISTS anggota (
    id SERIAL PRIMARY KEY,
    nama VARCHAR(255) NOT NULL,
    no_anggota VARCHAR(50) NOT NULL UNIQUE,
    alamat VARCHAR(255),
    no_hp VARCHAR(30)
);

CREATE TABLE IF NOT EXISTS users (
    id SERIAL PRIMARY KEY,
    nama VARCHAR(255) NOT NULL,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role VARCHAR(20) NOT NULL DEFAULT 'petugas',
    remember_token VARCHAR(64),
    remember_expires TIMESTAMP
);

CREATE TABLE IF NOT EXISTS peminjaman (
    id SERIAL PRIMARY KEY,
    buku_id INTEGER NOT NULL REFERENCES buku(id),
    anggota_id INTEGER NOT NULL REFERENCES anggota(id),
    tanggal_pinjam DATE NOT NULL DEFAULT CURRENT_DATE,
    batas_kembali DATE NOT NULL,
    tanggal_kembali DATE,
    catatan VARCHAR(255)
);
CREATE INDEX IF NOT EXISTS idx_peminjaman_aktif ON peminjaman (tanggal_kembali);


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


INSERT INTO anggota (nama, no_anggota, alamat, no_hp) VALUES
 ('Dewi Lestari',     'A004', 'Jl. Ijen No. 12, Malang',          '081345678901'),
 ('Agus Setiawan',    'A005', 'Jl. Kawi No. 7, Malang',           '082234567890'),
 ('Putri Maharani',   'A006', 'Jl. Bunga No. 3, Malang',          '085645678123'),
 ('Fajar Nugroho',    'A007', 'Jl. Dieng No. 18, Malang',         '081998877665'),
 ('Nurul Hidayah',    'A008', 'Jl. Sigura-gura No. 25, Malang',   '087712345678'),
 ('Bagas Prakoso',    'A009', 'Jl. Tlogomas No. 9, Malang',       '081276543210'),
 ('Citra Anggraini',  'A010', 'Jl. Gajayana No. 14, Malang',      '082145678900')
ON CONFLICT (no_anggota) DO NOTHING;

INSERT INTO anggota (nama, no_anggota, alamat, no_hp) VALUES
 ('Rina Wulandari', 'A011', 'Jl. Bromo No. 4, Malang', '081230000000'),
 ('Hendra Kurniawan', 'A012', 'Jl. Semeru No. 11, Malang', '082131234567'),
 ('Maya Sari', 'A013', 'Jl. Kertanegara No. 8, Malang', '085232469134'),
 ('Doni Firmansyah', 'A014', 'Jl. Panderman No. 15, Malang', '085733703701'),
 ('Lestari Ningsih', 'A015', 'Jl. Bunga Merak No. 6, Malang', '087834938268'),
 ('Yoga Pratama', 'A016', 'Jl. Cengger Ayam No. 20, Malang', '081336172835'),
 ('Ayu Puspitasari', 'A017', 'Jl. Borobudur No. 31, Malang', '081237407402'),
 ('Wahyu Hidayat', 'A018', 'Jl. Sukarno Hatta No. 45, Malang', '082138641969'),
 ('Intan Permata', 'A019', 'Jl. Candi Panggung No. 9, Malang', '085239876536'),
 ('Rendra Saputra', 'A020', 'Jl. Kalpataru No. 17, Malang', '085741111103'),
 ('Sekar Arum', 'A021', 'Jl. Simpang Tidar No. 2, Malang', '087842345670'),
 ('Galih Mahendra', 'A022', 'Jl. Raya Langsep No. 13, Malang', '081343580237'),
 ('Tiara Kusuma', 'A023', 'Jl. Bendungan Sutami No. 22, Malang', '081244814804'),
 ('Arif Rahman', 'A024', 'Jl. Mayjen Haryono No. 56, Malang', '082146049371'),
 ('Nadia Safitri', 'A025', 'Jl. Kebonsari No. 7, Malang', '085247283938'),
 ('Eko Prasetyo', 'A026', 'Jl. Danau Toba No. 18, Malang', '085748518505'),
 ('Mega Utami', 'A027', 'Jl. Ciliwung No. 10, Malang', '087849753072'),
 ('Satria Wibowo', 'A028', 'Jl. Brantas No. 26, Malang', '081350987639'),
 ('Zahra Amelia', 'A029', 'Jl. Kawi Atas No. 3, Malang', '081252222206'),
 ('Bayu Nugraha', 'A030', 'Jl. Dinoyo No. 14, Malang', '082153456773'),
 ('Anisa Rahmawati', 'A031', 'Jl. Sumbersari No. 29, Malang', '085254691340'),
 ('Rizal Maulana', 'A032', 'Jl. Gajayana No. 33, Malang', '085755925907'),
 ('Dian Kartika', 'A033', 'Jl. MT Haryono No. 41, Malang', '087857160474'),
 ('Fikri Ramadhan', 'A034', 'Jl. Soekarno Hatta No. 62, Malang', '081358395041'),
 ('Laras Setyowati', 'A035', 'Jl. Veteran No. 19, Malang', '081259629608'),
 ('Ilham Syahputra', 'A036', 'Jl. Ijen No. 27, Malang', '082160864175'),
 ('Cahya Ningrum', 'A037', 'Jl. Tlogomas No. 35, Malang', '085262098742'),
 ('Raka Aditya', 'A038', 'Jl. Bandung No. 5, Malang', '085763333309'),
 ('Putu Wulan', 'A039', 'Jl. Surabaya No. 12, Malang', '087864567876'),
 ('Dimas Anggoro', 'A040', 'Jl. Semarang No. 24, Malang', '081365802443')
ON CONFLICT (no_anggota) DO NOTHING;

-- 100 buku tambahan (50 fiksi + 50 non-fiksi). ISBN adalah ISBN contoh (format valid, bukan ISBN asli).
-- Aman dijalankan berulang: judul + pengarang yang sudah ada dilewati.
-- Jalankan: psql -U postgres -d simpus_mini -f 03_tambah_100_buku.sql
INSERT INTO buku (judul, pengarang, tahun, isbn, kategori, stok)
SELECT v.judul, v.pengarang, v.tahun, v.isbn, v.kategori, v.stok
FROM (VALUES
 ('Ayat-Ayat Cinta', 'Habiburrahman El Shirazy', 2004, '978-623-10000-0-2', 'fiksi', 3),
 ('Ronggeng Dukuh Paruk', 'Ahmad Tohari', 1982, '978-623-10037-1-3', 'fiksi', 5),
 ('Cantik Itu Luka', 'Eka Kurniawan', 2002, '978-623-10074-2-1', 'fiksi', 2),
 ('Pulang', 'Tere Liye', 2015, '978-623-10111-3-8', 'fiksi', 4),
 ('Perahu Kertas', 'Dee Lestari', 2009, '978-623-10148-4-9', 'fiksi', 1),
 ('Gadis Kretek', 'Ratih Kumala', 2012, '978-623-10185-5-7', 'fiksi', 6),
 ('Anak Semua Bangsa', 'Pramoedya Ananta Toer', 1980, '978-623-10222-6-4', 'fiksi', 0),
 ('Jejak Langkah', 'Pramoedya Ananta Toer', 1985, '978-623-10259-7-5', 'fiksi', 3),
 ('Rumah Kaca', 'Pramoedya Ananta Toer', 1988, '978-623-10296-8-3', 'fiksi', 2),
 ('Laut Bercerita', 'Leila S. Chudori', 2017, '978-623-10333-9-0', 'fiksi', 5),
 ('Pergi', 'Tere Liye', 2018, '978-623-10370-0-8', 'fiksi', 4),
 ('Hujan', 'Tere Liye', 2016, '978-623-10407-1-8', 'fiksi', 1),
 ('Dilan 1990', 'Pidi Baiq', 2014, '978-623-10444-2-6', 'fiksi', 7),
 ('Supernova: Ksatria, Puteri, dan Bintang Jatuh', 'Dee Lestari', 2001, '978-623-10481-3-4', 'fiksi', 3),
 ('Edensor', 'Andrea Hirata', 2007, '978-623-10518-4-4', 'fiksi', 2),
 ('Maryamah Karpov', 'Andrea Hirata', 2008, '978-623-10555-5-2', 'fiksi', 0),
 ('Ayahku (Bukan) Pembohong', 'Tere Liye', 2011, '978-623-10592-6-0', 'fiksi', 6),
 ('Tenggelamnya Kapal Van Der Wijck', 'Hamka', 1938, '978-623-10629-7-0', 'fiksi', 4),
 ('Siti Nurbaya', 'Marah Rusli', 1922, '978-623-10666-8-8', 'fiksi', 5),
 ('Salah Asuhan', 'Abdoel Moeis', 1928, '978-623-10703-9-5', 'fiksi', 2),
 ('Belenggu', 'Armijn Pane', 1940, '978-623-10740-0-3', 'fiksi', 3),
 ('Para Priyayi', 'Umar Kayam', 1992, '978-623-10777-1-4', 'fiksi', 5),
 ('Saman', 'Ayu Utami', 1998, '978-623-10814-2-1', 'fiksi', 2),
 ('Lelaki Harimau', 'Eka Kurniawan', 2004, '978-623-10851-3-9', 'fiksi', 4),
 ('Orang-Orang Proyek', 'Ahmad Tohari', 2002, '978-623-10888-4-0', 'fiksi', 1),
 ('1984', 'George Orwell', 1949, '978-623-10925-5-7', 'fiksi', 6),
 ('Animal Farm', 'George Orwell', 1945, '978-623-10962-6-5', 'fiksi', 0),
 ('The Great Gatsby', 'F. Scott Fitzgerald', 1925, '978-623-10999-7-6', 'fiksi', 3),
 ('To Kill a Mockingbird', 'Harper Lee', 1960, '978-623-11036-8-0', 'fiksi', 2),
 ('The Old Man and the Sea', 'Ernest Hemingway', 1952, '978-623-11073-9-8', 'fiksi', 5),
 ('The Catcher in the Rye', 'J.D. Salinger', 1951, '978-623-11110-0-5', 'fiksi', 4),
 ('Brave New World', 'Aldous Huxley', 1932, '978-623-11147-1-6', 'fiksi', 1),
 ('The Hobbit', 'J.R.R. Tolkien', 1937, '978-623-11184-2-4', 'fiksi', 7),
 ('Harry Potter and the Philosopher''s Stone', 'J.K. Rowling', 1997, '978-623-11221-3-1', 'fiksi', 3),
 ('The Alchemist', 'Paulo Coelho', 1988, '978-623-11258-4-2', 'fiksi', 2),
 ('One Hundred Years of Solitude', 'Gabriel Garcia Marquez', 1967, '978-623-11295-5-0', 'fiksi', 0),
 ('The Little Prince', 'Antoine de Saint-Exupery', 1943, '978-623-11332-6-7', 'fiksi', 6),
 ('Norwegian Wood', 'Haruki Murakami', 1987, '978-623-11369-7-8', 'fiksi', 4),
 ('Kafka on the Shore', 'Haruki Murakami', 2002, '978-623-11406-8-5', 'fiksi', 5),
 ('The Kite Runner', 'Khaled Hosseini', 2003, '978-623-11443-9-3', 'fiksi', 2),
 ('The Da Vinci Code', 'Dan Brown', 2003, '978-623-11480-0-1', 'fiksi', 3),
 ('The Hunger Games', 'Suzanne Collins', 2008, '978-623-11517-1-1', 'fiksi', 5),
 ('Lord of the Flies', 'William Golding', 1954, '978-623-11554-2-9', 'fiksi', 2),
 ('Fahrenheit 451', 'Ray Bradbury', 1953, '978-623-11591-3-7', 'fiksi', 4),
 ('The Book Thief', 'Markus Zusak', 2005, '978-623-11628-4-7', 'fiksi', 1),
 ('Life of Pi', 'Yann Martel', 2001, '978-623-11665-5-5', 'fiksi', 6),
 ('The Fault in Our Stars', 'John Green', 2012, '978-623-11702-6-2', 'fiksi', 0),
 ('The Giver', 'Lois Lowry', 1993, '978-623-11739-7-3', 'fiksi', 3),
 ('Dune', 'Frank Herbert', 1965, '978-623-11776-8-1', 'fiksi', 2),
 ('Murder on the Orient Express', 'Agatha Christie', 1934, '978-623-11813-9-8', 'fiksi', 5),
 ('Atomic Habits', 'James Clear', 2018, '978-623-11850-0-6', 'non-fiksi', 4),
 ('Homo Deus', 'Yuval Noah Harari', 2015, '978-623-11887-1-7', 'non-fiksi', 1),
 ('21 Lessons for the 21st Century', 'Yuval Noah Harari', 2018, '978-623-11924-2-4', 'non-fiksi', 7),
 ('Rich Dad Poor Dad', 'Robert T. Kiyosaki', 1997, '978-623-11961-3-2', 'non-fiksi', 3),
 ('The 7 Habits of Highly Effective People', 'Stephen R. Covey', 1989, '978-623-11998-4-3', 'non-fiksi', 2),
 ('How to Win Friends and Influence People', 'Dale Carnegie', 1936, '978-623-12035-5-7', 'non-fiksi', 0),
 ('Thinking, Fast and Slow', 'Daniel Kahneman', 2011, '978-623-12072-6-5', 'non-fiksi', 6),
 ('The Power of Habit', 'Charles Duhigg', 2012, '978-623-12109-7-5', 'non-fiksi', 4),
 ('Deep Work', 'Cal Newport', 2016, '978-623-12146-8-3', 'non-fiksi', 5),
 ('Mindset', 'Carol S. Dweck', 2006, '978-623-12183-9-1', 'non-fiksi', 2),
 ('Outliers', 'Malcolm Gladwell', 2008, '978-623-12220-0-8', 'non-fiksi', 3),
 ('The Tipping Point', 'Malcolm Gladwell', 2000, '978-623-12257-1-9', 'non-fiksi', 5),
 ('Blink', 'Malcolm Gladwell', 2005, '978-623-12294-2-7', 'non-fiksi', 2),
 ('Grit', 'Angela Duckworth', 2016, '978-623-12331-3-4', 'non-fiksi', 4),
 ('Man''s Search for Meaning', 'Viktor E. Frankl', 1946, '978-623-12368-4-5', 'non-fiksi', 1),
 ('Educated', 'Tara Westover', 2018, '978-623-12405-5-2', 'non-fiksi', 6),
 ('Becoming', 'Michelle Obama', 2018, '978-623-12442-6-0', 'non-fiksi', 0),
 ('Steve Jobs', 'Walter Isaacson', 2011, '978-623-12479-7-1', 'non-fiksi', 3),
 ('Elon Musk', 'Walter Isaacson', 2023, '978-623-12516-8-8', 'non-fiksi', 2),
 ('The Lean Startup', 'Eric Ries', 2011, '978-623-12553-9-6', 'non-fiksi', 5),
 ('Zero to One', 'Peter Thiel', 2014, '978-623-12590-0-4', 'non-fiksi', 4),
 ('Start with Why', 'Simon Sinek', 2009, '978-623-12627-1-4', 'non-fiksi', 1),
 ('The Psychology of Money', 'Morgan Housel', 2020, '978-623-12664-2-2', 'non-fiksi', 7),
 ('The Intelligent Investor', 'Benjamin Graham', 1949, '978-623-12701-3-9', 'non-fiksi', 3),
 ('Think and Grow Rich', 'Napoleon Hill', 1937, '978-623-12738-4-0', 'non-fiksi', 2),
 ('Ikigai', 'Hector Garcia dan Francesc Miralles', 2016, '978-623-12775-5-8', 'non-fiksi', 0),
 ('The Four Agreements', 'Don Miguel Ruiz', 1997, '978-623-12812-6-5', 'non-fiksi', 6),
 ('Quiet', 'Susan Cain', 2012, '978-623-12849-7-6', 'non-fiksi', 4),
 ('Drive', 'Daniel H. Pink', 2009, '978-623-12886-8-4', 'non-fiksi', 5),
 ('Emotional Intelligence', 'Daniel Goleman', 1995, '978-623-12923-9-1', 'non-fiksi', 2),
 ('Guns, Germs, and Steel', 'Jared Diamond', 1997, '978-623-12960-0-9', 'non-fiksi', 3),
 ('Factfulness', 'Hans Rosling', 2018, '978-623-12997-1-0', 'non-fiksi', 5),
 ('Freakonomics', 'Steven D. Levitt dan Stephen J. Dubner', 2005, '978-623-13034-2-4', 'non-fiksi', 2),
 ('Nudge', 'Richard H. Thaler dan Cass R. Sunstein', 2008, '978-623-13071-3-2', 'non-fiksi', 4),
 ('Habis Gelap Terbitlah Terang', 'R.A. Kartini', 1911, '978-623-13108-4-2', 'non-fiksi', 1),
 ('Catatan Seorang Demonstran', 'Soe Hok Gie', 1983, '978-623-13145-5-0', 'non-fiksi', 6),
 ('Soekarno: Penyambung Lidah Rakyat Indonesia', 'Cindy Adams', 1965, '978-623-13182-6-8', 'non-fiksi', 0),
 ('Sejarah Indonesia Modern', 'M.C. Ricklefs', 1981, '978-623-13219-7-8', 'non-fiksi', 3),
 ('Madilog', 'Tan Malaka', 1943, '978-623-13256-8-6', 'non-fiksi', 2),
 ('Dari Penjara ke Penjara', 'Tan Malaka', 1948, '978-623-13293-9-4', 'non-fiksi', 5),
 ('A Brief History of Time', 'Stephen Hawking', 1988, '978-623-13330-0-1', 'non-fiksi', 4),
 ('The Selfish Gene', 'Richard Dawkins', 1976, '978-623-13367-1-2', 'non-fiksi', 1),
 ('The Gene: An Intimate History', 'Siddhartha Mukherjee', 2016, '978-623-13404-2-9', 'non-fiksi', 7),
 ('Clean Code', 'Robert C. Martin', 2008, '978-623-13441-3-7', 'non-fiksi', 3),
 ('The Pragmatic Programmer', 'Andrew Hunt dan David Thomas', 1999, '978-623-13478-4-8', 'non-fiksi', 2),
 ('Design Patterns', 'Erich Gamma dkk.', 1994, '978-623-13515-5-5', 'non-fiksi', 0),
 ('Don''t Make Me Think', 'Steve Krug', 2000, '978-623-13552-6-3', 'non-fiksi', 6),
 ('The Design of Everyday Things', 'Don Norman', 1988, '978-623-13589-7-4', 'non-fiksi', 4),
 ('Introduction to Algorithms', 'Thomas H. Cormen dkk.', 1990, '978-623-13626-8-1', 'non-fiksi', 5),
 ('The Mythical Man-Month', 'Frederick P. Brooks Jr.', 1975, '978-623-13663-9-9', 'non-fiksi', 2)
) AS v(judul, pengarang, tahun, isbn, kategori, stok)
WHERE NOT EXISTS (
    SELECT 1 FROM buku b WHERE b.judul = v.judul AND b.pengarang = v.pengarang
);