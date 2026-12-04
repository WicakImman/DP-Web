# Wireframe & User Flow — SIMPUS-Mini

## Aktor
- **Tamu:** hanya dapat melihat Beranda (statistik ringkasan) dan katalog Daftar Buku tanpa login.
- **Petugas:** login untuk mengakses CRUD Buku, daftar/tambah/edit Anggota, serta transaksi Peminjaman, Pengembalian, dan Riwayat.
- **Admin:** seluruh hak Petugas ditambah penghapusan Anggota dan Zona Admin (Reset Data).

## User Flow — Peminjaman Buku
```text
[Petugas Login] -> [Beranda] -> [Menu "Pinjam Buku"]
  -> [Pilih Anggota] -> [Pilih Buku (stok > 0)] -> [Atur Batas Kembali]
  -> [Simpan] -> [Validasi keterlambatan > 14 hari & batas aktif <= 3]
  -> [Stok buku berkurang 1 secara atomik] -> [Daftar Peminjaman]
```

## User Flow — Pengembalian Buku
```text
[Beranda / Menu "Peminjaman"] -> [Cari transaksi aktif (anggota/buku) / Filter "Belum kembali"]
  -> [Klik "Kembalikan" & Konfirmasi] -> [tanggal_kembali diisi hari ini & Stok bertambah 1]
  -> [Status berubah menjadi "Sudah kembali"]
```

## Ringkasan Wireframe Halaman Utama
- **Login & Registrasi (`auth/login.php`, `auth/register.php`)**: Kartu autentikasi terpusat dengan input Username, Password, opsi Ingat Saya, dan token CSRF.
- **Dashboard Beranda (`index.php`)**: Sidebar navigasi responsif, 4 kartu statistik real-time (`Total Buku`, `Total Anggota`, `Sedang Dipinjam`, `Terlambat`), tabel Peminjaman Aktif, dan Zona Admin.
- **Katalog Buku & Anggota (`buku/list.php`, `anggota/list.php`)**: Pencarian real-time (*live search* Fetch API), filter kategori, badge stok, paginasi, dan tombol aksi Edit/Hapus.
- **Transaksi Peminjaman (`peminjaman/tambah.php`, `peminjaman/list.php`)**: Form peminjaman berfilter `stok > 0`, tabel transaksi dengan filter status (`Semua` / `Belum kembali` / `Terlambat` / `Sudah kembali`), dan tombol `Kembalikan`.
