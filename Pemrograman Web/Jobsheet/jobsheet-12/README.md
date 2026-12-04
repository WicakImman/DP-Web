# SIMPUS-Mini: Jobsheet 12 (Integrasi Modul Peminjaman)

Perubahan dari Jobsheet 11:

- Tambah `sql/03_peminjaman.sql` — tabel `peminjaman` dengan foreign key ke `buku(id)` dan `anggota(id)`, kolom `tanggal_pinjam` (`DEFAULT CURRENT_DATE`), `tanggal_jatuh_tempo` (`+14 hari`), `tanggal_kembali`, dan `status`.
- Tambah modul `peminjaman/`:
  - `peminjaman/tambah.php` + `proses_tambah.php`: form peminjaman baru (dropdown buku hanya `stok > 0`), menyimpan transaksi dan mengurangi stok dalam satu transaction (`beginTransaction` / `commit` / `rollBack`) dengan `SELECT ... FOR UPDATE` untuk mencegah race condition stok, serta validasi bisnis menolak anggota dengan keterlambatan > 14 hari (Latihan 1).
  - `peminjaman/kembali.php` + `proses_kembali.php`: daftar transaksi aktif (`JOIN` 3 tabel: `peminjaman`, `buku`, `anggota`) beserta kolom `no_hp` (Latihan 4) dan indikator jatuh tempo/keterlambatan (Latihan 2), tombol Kembalikan memperbarui status, mengisi `tanggal_kembali`, dan menambah stok kembali dalam transaction dengan `FOR UPDATE`.
  - `peminjaman/riwayat.php`: histori peminjaman per anggota (`JOIN peminjaman + buku`), mempertahankan pilihan dropdown dengan perbandingan `(string) === (string)` dan menampilkan status ramah baca (`Dipinjam` / `Terlambat` / `Selesai`).
- `includes/header.php`: menambah 3 menu baru (`Peminjaman Baru`, `Pengembalian`, `Riwayat`) khusus saat login.
- `index.php`: kartu `"Sedang Dipinjam"` dihitung langsung dari `COUNT(*) FROM peminjaman WHERE status = 'dipinjam'`, ditambah flash message, tombol Aksi Cepat, dan tabel Transaksi Terbaru.
- `reset_data.php`, `buku/hapus.php`, `anggota/hapus.php`: penanganan foreign key agar `TRUNCATE` mencakup `peminjaman` dan penghapusan buku/anggota yang masih berelasi menampilkan pesan error yang ramah.

## Persiapan
Jalankan skema tabel peminjaman pada database `simpus_mini`:
```bash
psql -d simpus_mini -f sql/03_peminjaman.sql
```

## Cara menjalankan
- **Opsi 1 — PHP built-in server:** `php -S localhost:8000` lalu buka `http://localhost:8000/index.php`.
- **Opsi 2 — Laragon (Apache):** `http://jobsheet-12.test/` atau `http://localhost/jobsheet-12/`.

## Pengujian End-to-End
1. Registrasi/Login petugas → Tambah Buku & Anggota → buka **Peminjaman Baru** (pastikan buku berstok 0 tidak muncul).
2. Simpan peminjaman → cek stok buku di Daftar Buku berkurang 1 dan kartu `"Sedang Dipinjam"` di Beranda bertambah 1.
3. Buka **Pengembalian**, cari transaksi aktif, klik **Kembalikan** → stok buku bertambah kembali 1 dan transaksi hilang dari daftar aktif.
4. Buka **Riwayat**, pilih anggota → transaksi muncul berstatus `"Selesai"` dengan tanggal kembali terisi.
5. Logout lalu akses `/peminjaman/tambah.php` langsung → diarahkan ke halaman Login.
6. Uji **Latihan 1** (anggota dengan transaksi terlambat > 14 hari ditolak meminjam) dan **Latihan 3** (2 permintaan pinjam bersamaan pada buku stok 1 → hanya 1 berhasil, stok akhir 0).
