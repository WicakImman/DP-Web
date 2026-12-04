# Manual Pengguna — SIMPUS-Mini

Panduan ini ditujukan bagi **Petugas Perpustakaan** yang mengoperasikan aplikasi SIMPUS-Mini sehari-hari.
URL contoh di bawah menggunakan Laragon (`http://simpus-mini.test/...` atau `http://localhost/simpus-mini/...`). Jika dijalankan lewat PHP built-in server (`php -S localhost:8000`), cukup ganti bagian domainnya menjadi `http://localhost:8000/...`.

---

## 1. Registrasi & Login Petugas

1. Buka halaman `auth/register.php`.
2. Isi **Nama**, **Username**, dan **Password** (minimal 6 karakter), lalu klik **Daftar**.

![Form Registrasi Petugas](screenshots/01_register.png)

3. Setelah registrasi berhasil, aplikasi mengarahkan ke halaman **Login** (`auth/login.php`). Masukkan username dan password yang baru dibuat (centang *Ingat saya selama 30 hari* bila diperlukan), lalu klik **Masuk**.

![Form Login Petugas](screenshots/02_login.png)

4. Setelah berhasil login, sidebar navigasi menampilkan nama petugas, peran (`petugas`/`admin`), tombol **Logout**, serta menu tambahan (**Peminjaman**, **Pinjam Buku**, **Tambah Buku**, **Daftar Anggota**, **Tambah Anggota**) yang tidak muncul untuk Tamu.

![Beranda dan Sidebar Setelah Login](screenshots/03_beranda_login.png)

---

## 2. Mengelola Data Buku

1. Klik menu **Tambah Buku** pada sidebar, lalu isi **Judul**, **Pengarang**, **Tahun Terbit**, **ISBN** (opsional), **Kategori**, dan **Stok**, kemudian klik **Simpan**.

![Form Tambah Buku](screenshots/04_tambah_buku.png)

2. Buku baru langsung tampil di halaman **Daftar Buku** (`buku/list.php`). Gunakan kotak pencarian dan dropdown **Kategori** untuk menyaring buku secara langsung tanpa memuat ulang halaman.

![Daftar Buku dan Pencarian](screenshots/05_daftar_buku.png)

3. Klik **Edit** pada baris buku untuk memperbarui informasi, atau klik **Hapus** (dialog konfirmasi akan muncul terlebih dahulu sebelum data benar-benar dihapus).

---

## 3. Mengelola Data Anggota

Alur pengelolaan anggota sama dengan Buku: buka menu **Tambah Anggota** → isi Nama, Alamat, dan No. HP → simpan → data tampil otomatis di **Daftar Anggota** (`anggota/list.php`) dengan nomor anggota unik (mis. `A041`). Tombol **Edit** tersedia untuk Petugas, sedangkan tombol **Hapus** khusus untuk peran **Admin**.

---

## 4. Meminjamkan Buku

1. Klik menu **Pinjam Buku** (`peminjaman/tambah.php`).
2. Pilih **Anggota** dan **Buku** (hanya buku dengan stok tersedia yang dapat dipilih), atur **Batas Kembali** (maksimal 30 hari dari hari ini), tambahkan **Catatan** jika perlu, lalu klik **Catat Peminjaman**.
   - Sistem secara otomatis menolak peminjaman jika stok habis, anggota sudah memiliki 3 pinjaman aktif, sedang meminjam judul buku yang sama, atau masih memiliki pinjaman terlambat lebih dari 14 hari.

![Form Peminjaman Buku](screenshots/06_form_peminjaman.png)

3. Setelah tersimpan, aplikasi mengarahkan ke halaman **Peminjaman** (`peminjaman/list.php`), kartu **Sedang Dipinjam** di Beranda bertambah 1, dan stok buku terkait di **Daftar Buku** berkurang 1.

---

## 5. Mengembalikan Buku

1. Klik menu **Peminjaman** (`peminjaman/list.php`).
2. Gunakan kolom pencarian (nama anggota, nomor anggota, atau judul buku) dan/atau filter status **Belum kembali** / **Terlambat** untuk menemukan transaksi aktif.
3. Klik tombol **Kembalikan** pada baris transaksi terkait dan konfirmasi pada dialog yang muncul.

![Daftar Peminjaman Aktif dan Tombol Kembalikan](screenshots/07_daftar_pengembalian.png)

4. Stok buku otomatis bertambah kembali 1, tanggal pengembalian tercatat sebagai hari ini, dan status transaksi berubah menjadi **Sudah kembali**.

---

## 6. Melihat Riwayat Peminjaman

1. Buka menu **Peminjaman** (`peminjaman/list.php`).
2. Ketik nama atau nomor anggota pada kolom pencarian dan pilih filter status **Semua** atau **Sudah kembali**, lalu klik **Cari**.
3. Tabel menampilkan seluruh riwayat peminjaman anggota tersebut lengkap dengan **Tgl Pinjam**, **Batas Kembali**, **Status** (`Dipinjam` / `Terlambat` / `Sudah kembali`), dan **Catatan**.

![Riwayat Peminjaman Berstatus Sudah Kembali](screenshots/08_riwayat.png)

---

## 7. Logout

Klik tombol **Logout** di bagian bawah sidebar untuk mengakhiri sesi. Setelah logout, menu khusus petugas (Peminjaman, Pinjam Buku, Tambah Buku, Daftar/Tambah Anggota) disembunyikan dan seluruh halaman terproteksi otomatis mengalihkan kembali ke halaman Login bila diakses langsung.
