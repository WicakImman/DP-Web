# Checklist Keamanan — SIMPUS-Mini (Final Deployment)

Audit menyeluruh terhadap seluruh modul pada `simpus-mini` (PHP 8.3.30 + PostgreSQL 18.6).

| # | Aspek / Kerentanan | Lokasi | Status & Implementasi |
|---|---|---|---|
| 1 | SQL Injection | Semua query di `includes/render.php`, `buku/`, `anggota/`, `auth/`, `peminjaman/` | **Aman** — Seluruh query memakai prepared statement PDO (`:parameter`), karakter wildcard `LIKE` di-escape lewat `pola_like()`. |
| 2 | XSS (Cross-Site Scripting) | `includes/helpers.php`, `includes/header.php`, `includes/render.php`, semua view | **Aman** — Seluruh output data dari database, `$_GET`, dan `$_SESSION` dibungkus fungsi `e()` (`htmlspecialchars(..., ENT_QUOTES, 'UTF-8')`). |
| 3 | CSRF (Cross-Site Request Forgery) | Seluruh form POST (Buku, Anggota, Peminjaman, Pengembalian, Login, Register, Reset Data) | **Aman** — Setiap form menyertakan `csrf_field()` (token acak 32 byte `random_bytes`), diverifikasi di server menggunakan `wajib_post()` dengan `hash_equals()`. |
| 4 | Validasi & Sanitasi Input | `includes/validasi.php`, `peminjaman/proses_tambah.php` | **Aman** — Validasi tipe (`FILTER_VALIDATE_INT`), panjang teks, rentang tanggal, batas maksimal 3 pinjaman aktif, larangan buku ganda, dan penolakan anggota terlambat > 14 hari. |
| 5 | Session Fixation & Brute Force | `auth/proses_login.php`, `includes/remember.php` | **Aman** — `session_regenerate_id(true)` dipanggil tepat setelah `password_verify()` berhasil; pembatasan 5 kali percobaan gagal selama 60 detik; token cookie "Ingat Saya" di-hash SHA-256 dan dirotasi setiap pemakaian. |
| 6 | Race Condition Stok | `peminjaman/proses_tambah.php`, `peminjaman/kembali.php` | **Aman** — Operasi stok dibungkus `beginTransaction()` / `commit()` / `rollBack()` dengan `SELECT ... FOR UPDATE`, constraint `CHECK (stok >= 0)`, dan `WHERE id = :id AND tanggal_kembali IS NULL RETURNING buku_id`. |
| 7 | Pemisahan Kredensial (Deployment) | `includes/config.php`, `includes/koneksi.php`, `.env.example`, `.gitignore` | **Aman** — Kredensial dibaca dari environment variable (`getenv()` + operator Elvis `?:`) dengan fallback lokal; file rahasia (`config.local.php`, `.env`) dikecualikan di `.gitignore`. |
| 8 | Kebocoran Detail Error | `includes/koneksi.php`, `peminjaman/proses_tambah.php` | **Aman** — Detail `PDOException` hanya dicatat ke log server via `error_log()`, sedangkan pengunjung menerima pesan umum dengan status HTTP 500. |
