# Checklist Keamanan: Jobsheet 11

Audit menyeluruh terhadap kode Jobsheet 7-10, dengan bukti sebelum/sesudah.
Semua pengujian di bawah dijalankan pada PHP 8.3 dan PostgreSQL 16.

| # | Kerentanan | Ditemukan di | Sebelum | Sesudah (perbaikan) |
|---|---|---|---|---|
| 1 | SQL Injection | Semua query di `buku/`, `anggota/`, `auth/` | Sejak Jobsheet 8 sudah memakai prepared statement PDO (`:parameter`) | Diaudit ulang, sudah aman. Tidak ada query yang menyisipkan `$_POST`/`$_GET` langsung ke string SQL. Diuji login dengan username `' OR '1'='1`: tidak bypass, muncul "Username atau password salah." |
| 2 | XSS | `buku/list.php`, `buku/edit.php`, `anggota/list.php`, `anggota/edit.php`, `includes/header.php` (nama petugas) | Judul, pengarang, nama, alamat, no_hp, nilai pencarian (`q`) dicetak tanpa escaping | Dibungkus `e()` (`includes/helpers.php`, `htmlspecialchars` dengan `ENT_QUOTES`). Diuji simpan judul `<script>alert(1)</script>`: tersimpan apa adanya di database, tampil sebagai teks (`&lt;script&gt;`), tidak dieksekusi. Atribut `value` di form edit dan nama petugas di navbar juga ter-escape |
| 3 | CSRF | Form Tambah/Edit/Hapus Buku dan Anggota, Login, Register, Reset Data | Form POST tidak punya token, bisa dipicu dari situs lain | `includes/csrf.php` (`csrf_field()` dan `csrf_verify()`), token di `$_SESSION['csrf_token']`, diverifikasi di setiap `proses_*.php`, `hapus.php`, dan `reset_data.php` sebelum query. Diuji `curl -X POST ... -d "judul=x"` tanpa token: HTTP 403. Token salah: 403. Sesi login yang belum pernah punya token: 403 |
| 4 | Validasi dan sanitasi input | `proses_tambah.php`, `proses_edit.php` (buku dan anggota) | Sudah ada validasi tipe (`is_numeric`) dan wajib-isi sejak Jobsheet 7-9 | Diaudit ulang dan dipertahankan. `id` di form edit dan hapus di-cast `(int)`, dan `id` di proses edit/hapus divalidasi `FILTER_VALIDATE_INT` |
| 5 | Session Fixation | `auth/proses_login.php` | ID sesi tidak diperbarui saat login | `session_regenerate_id(true)` dipanggil tepat setelah `password_verify()` berhasil. Diuji: `PHPSESSID` sebelum dan sesudah login berbeda, dan ID sesi lama tidak bisa dipakai membuka halaman terkunci |

## Latihan tambahan

| # | Audit | Ditemukan di | Sebelum | Sesudah |
|---|---|---|---|---|
| 6 | Kebocoran pesan error | `includes/koneksi.php`, `migrasi_buku.php` | `die("Koneksi database gagal: " . $e->getMessage())` menampilkan detail server (host, port, nama user, driver) ke pengunjung | Pengunjung hanya melihat pesan umum, detail dicatat lewat `error_log()`. Diuji dengan PostgreSQL dimatikan: respons tidak mengandung `FATAL`, `postgres`, `5432`, atau `password`, sedangkan detail tercatat di log server |
| 7 | Output belum ter-escape | `includes/header.php` (`<title>`), kelas pada pesan flash | `$judul` dan `$flash['type']` dicetak mentah (nilainya dari kode sendiri, tapi tidak konsisten) | Keduanya dibungkus `e()`. Pencarian `grep` untuk `echo $` tanpa `e()`/`(int)` tidak menemukan sisa |
| 8 | Content-Security-Policy | `includes/helpers.php` (`kirim_header_keamanan()`), dipanggil dari `header.php` | Tidak ada lapisan pertahanan tambahan bila ada satu tempat lolos dari `e()` | Header CSP: skrip dan gaya hanya dari situs sendiri (`default-src 'self'`), `form-action 'self'`, `frame-ancestors 'none'`. Ditambah `X-Content-Type-Options: nosniff` dan `Referrer-Policy: same-origin`. Atribut inline `onsubmit` pada form Reset diganti `data-konfirmasi` (ditangani `app.js`) karena akan diblokir CSP |

## Latihan 1: kenapa form pencarian (GET) tidak diberi token CSRF?

CSRF berbahaya karena situs lain memaksa browser korban mengirim permintaan yang **mengubah data** atas nama korban. Form pencarian memakai `method="get"` dan hanya **membaca** data, jadi permintaan palsu dari situs lain tidak mengubah apa pun, dan penyerang tidak bisa membaca hasilnya karena kebijakan same-origin browser. Token pada GET juga akan ikut terlihat di URL, riwayat browser, dan header Referer, sehingga justru bocor. Itulah alasan operasi yang mengubah data wajib memakai POST dan diberi token.

## Catatan implementasi

- `includes/auth.php` dijalankan **sebelum** `includes/csrf.php` di halaman proses. Pengunjung yang belum login langsung di-redirect ke Login tanpa sempat memicu pengecekan CSRF (diuji: POST ke `proses_tambah.php` tanpa login mendapat 302 ke Login, bukan 403).
- `csrf_verify()` menolak token kosong lebih dulu, dan menolak juga bila sesi belum punya token. Tanpa pemeriksaan ini, perbandingan string kosong dengan string kosong bisa lolos pada sesi yang belum pernah membuka halaman berform.
- `csrf_verify()` mengembalikan HTTP 403 dan menghentikan eksekusi (`die()`) sebelum query dijalankan.

## Batasan yang masih ada (tidak dikerjakan di jobsheet ini)

- `auth/logout.php` masih lewat tautan GET, sehingga situs lain bisa memaksa logout (dampak kecil, tidak mengubah data).
- Cookie sesi belum diberi flag `Secure` (masih HTTP di localhost), dan `HttpOnly`/`SameSite` untuk cookie sesi masih mengikuti pengaturan `php.ini`.
- Pembatasan login gagal disimpan di `$_SESSION`, sehingga bisa dilewati dengan menghapus cookie sesi.
- Header CSP baru diverifikasi keberadaannya lewat respons HTTP. Efek pemblokirannya perlu dicek langsung di browser (tab Console dan Network).
