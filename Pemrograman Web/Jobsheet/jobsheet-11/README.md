# SIMPUS-Mini: Jobsheet 11 (Keamanan Web Dasar)

Perubahan dari Jobsheet 10:

- Tambah `includes/helpers.php` (`e()` untuk XSS, dan `kirim_header_keamanan()` untuk CSP) dan `includes/csrf.php` (`csrf_token()`, `csrf_field()`, `csrf_verify()`). Keduanya di-`require_once` dari `includes/header.php`.
- **XSS:** semua output data (judul, pengarang, nama, alamat, no_hp, nilai pencarian, nama petugas, judul halaman) dibungkus `e()`.
- **CSRF:** token tersembunyi di semua form POST (Tambah/Edit/Hapus Buku dan Anggota, Login, Register, Reset Data). Setiap `proses_*.php`, `hapus.php`, dan `reset_data.php` memanggil `csrf_verify()` sebelum menyentuh database.
- **Session fixation:** `session_regenerate_id(true)` di `auth/proses_login.php` setelah login berhasil.
- **SQL injection:** diaudit ulang, tanpa perubahan kode (semua query sudah prepared statement sejak Jobsheet 8).
- **Latihan:** pesan error database tidak lagi dibocorkan ke pengunjung, header CSP, dan audit `e()` pada `<title>`.
- Tambah `docs/security-checklist.md` (audit lengkap dengan bukti sebelum/sesudah).

## Persiapan
Tidak ada perubahan database. Pastikan `sql/01` sampai `03` sudah dijalankan (Jobsheet 8-10).

## Cara menjalankan
`php -S localhost:8000` lalu buka `http://localhost:8000/index.php`, atau lewat Laragon.

## Cara menguji
1. **CSRF:** login lewat browser, lalu di terminal `curl -X POST http://localhost:8000/buku/proses_tambah.php -d "judul=x"`. Karena curl tidak membawa cookie sesi, hasilnya redirect ke Login. Untuk melihat penolakan 403, kirim permintaan dengan cookie sesi yang valid tetapi tanpa `csrf_token` (salin `PHPSESSID` dari DevTools):
   `curl -i -X POST http://localhost:8000/buku/proses_tambah.php -H "Cookie: PHPSESSID=..." -d "judul=x"`
2. **XSS:** tambah buku berjudul `<script>alert(1)</script>`. Di Daftar Buku harus tampil sebagai teks, tanpa pop-up.
3. **Urutan guard:** POST ke `buku/proses_tambah.php` tanpa login tetap diarahkan ke Login (guard `auth.php` jalan sebelum `csrf_verify()`).
4. **SQL injection:** login dengan username `' OR '1'='1` tetap gagal.
5. **Session fixation:** bandingkan nilai cookie `PHPSESSID` sebelum dan sesudah login (DevTools, tab Application). Nilainya harus berbeda.
