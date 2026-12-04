# Wireframe & User Flow — SIMPUS-Mini

## Aktor
- **Tamu:** hanya bisa melihat katalog buku (Beranda, Daftar Buku) tanpa login.
- **Petugas:** login untuk mengakses seluruh fitur CRUD dan transaksi peminjaman.

## User Flow — Peminjaman Buku
```
[Petugas Login] -> [Dashboard] -> [Pilih menu "Peminjaman Baru"]
  -> [Pilih Anggota] -> [Pilih Buku (stok > 0)]
  -> [Simpan] -> [Stok buku berkurang 1] -> [Kembali ke Dashboard]
```

## User Flow — Pengembalian Buku
```
[Dashboard] -> [Menu "Pengembalian"] -> [Cari transaksi aktif (anggota/buku)]
  -> [Tandai "Dikembalikan"] -> [Stok buku bertambah 1]
  -> [Kembali ke Dashboard]
```
