# SIMPUS-Mini — Sistem Informasi Perpustakaan Mini (Jobsheet 13)

Snapshot akhir proyek **SIMPUS-Mini** setelah seluruh rangkaian 13 jobsheet (Jobsheet 1–13), siap dideploy ke lingkungan produksi/hosting dan dipresentasikan pada UAS.

## Deskripsi Aplikasi

SIMPUS-Mini adalah aplikasi web untuk mengelola perpustakaan: katalog dan stok buku, data anggota, serta transaksi peminjaman dan pengembalian buku dengan autentikasi petugas, kontrol akses berbasis peran (`petugas` & `admin`), pencarian *live search* AJAX, dan perlindungan keamanan web dasar.

**Stack:** HTML5, CSS3 (Mobile-First Responsive Dark UI), JavaScript (Fetch API / Live Search), PHP 8.3 native, PostgreSQL 18 (`PDO_PGSQL`).

## ERD Final

```text
buku                    anggota                 users                     peminjaman
--------------------    --------------------    ----------------------    --------------------------------
id (PK)                 id (PK)                 id (PK)                   id (PK)
judul                   nama                    nama                      buku_id (FK -> buku.id)
pengarang               no_anggota (UQ)         username (UQ)             anggota_id (FK -> anggota.id)
tahun                   alamat                  password (hash)           tanggal_pinjam (DEFAULT TODAY)
isbn                    no_hp                   role                      batas_kembali
kategori                                        remember_token            tanggal_kembali (NULL = aktif)
stok (CHECK >= 0)                               remember_expires          catatan
tanggal_ditambahkan
```

## Fitur per Role

| Fitur | Tamu (tanpa login) | Petugas (login) | Admin (login) |
|---|---|---|---|
| Lihat Beranda & statistik real-time | Ya | Ya | Ya |
| Lihat & cari Daftar Buku | Ya | Ya | Ya |
| Tambah & Edit Buku | Tidak | Ya | Ya |
| Hapus Buku | Tidak | Ya | Ya |
| Lihat, Tambah, & Edit Anggota | Tidak | Ya | Ya |
| Hapus Anggota | Tidak | Tidak | Ya |
| Pinjam Buku (transaction + `FOR UPDATE`) | Tidak | Ya | Ya |
| Pengembalian & Riwayat / Filter Transaksi | Tidak | Ya | Ya |
| Reset Seluruh Data (Zona Admin) | Tidak | Tidak | Ya |

## Instalasi & Menjalankan

### 1. Salin atau Clone Proyek
```bash
git clone https://github.com/WicakImman/Simpus-Mini_Andreas.git simpus-mini
cd simpus-mini
```

### 2. Buat Database & Impor Skema
Urutan impor skema penting karena tabel `peminjaman` memiliki *Foreign Key* yang merujuk ke tabel `buku(id)` dan `anggota(id)`:

```bash
createdb simpus_mini
psql -d simpus_mini -f sql/01_schema.sql
psql -d simpus_mini -f sql/02_seed.sql
```
*(Alternatif: impor berkas gabungan `DATABASE.sql` pada pgAdmin / `psql`.)*

### 3. Konfigurasi Koneksi Database
Kredensial database dibaca dari [`includes/config.php`](includes/config.php) dengan urutan prioritas:
1. **Environment variable** (`DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER`, `DB_PASS`, `DB_SSLMODE`) — direkomendasikan untuk produksi/hosting.
2. **Konfigurasi lokal** `includes/config.local.php` (salin dari `includes/config.example.php`; diabaikan oleh `.gitignore`).
3. **Nilai cadangan lokal** (`localhost:5432`, `simpus_mini`, `postgres`).

Lihat template variabel lingkungan pada [`.env.example`](.env.example).

Contoh menjalankan server dengan *environment variable* kustom tanpa mengubah kode:
```bash
# Linux / macOS / Git Bash
DB_HOST=127.0.0.1 DB_PORT=5432 DB_NAME=simpus_mini DB_USER=produser DB_PASS=rahasia php -S localhost:8000

# Windows PowerShell
$env:DB_HOST="127.0.0.1"; $env:DB_NAME="simpus_mini"; $env:DB_USER="produser"; $env:DB_PASS="rahasia"; php -S localhost:8000
```

> **Peringatan Keamanan:** Jangan pernah mengganti nilai default di `includes/config.php` dengan kredensial produksi asli lalu meng-commit-nya ke repository publik.

### 4. Jalankan Aplikasi
Path CSS, JS, tautan navigasi, dan redirect login dihitung relatif secara otomatis di `includes/header.php` dan `includes/auth.php`, sehingga aplikasi berjalan baik dari root maupun subfolder:

- **Opsi 1 — PHP built-in server:**
  ```bash
  php -S localhost:8000
  ```
  Buka `http://localhost:8000/index.php`.
- **Opsi 2 — Laragon (Apache):**
  Buka `http://simpus-mini.test/` atau `http://localhost/simpus-mini/`.
- Registrasi akun petugas pertama melalui halaman `auth/register.php`.

## Struktur Folder

```text
simpus-mini/
├── index.php                      # Beranda (statistik real-time & peminjaman aktif)
├── includes/
│   ├── config.php                 # Konfigurasi koneksi dari environment variable / fallback
│   ├── config.example.php         # Contoh konfigurasi lokal
│   ├── koneksi.php                # Inisialisasi PDO PostgreSQL membaca config.php
│   ├── header.php, footer.php     # Tata letak sidebar responsif & navigasi
│   ├── auth.php                   # Guard login & otorisasi role admin
│   ├── helpers.php                # Sesi, escape e(), flash, CSRF, JSON
│   ├── remember.php               # Cookie "Ingat Saya" berbasis hash token
│   ├── validasi.php               # Validasi server-side terpusat
│   ├── render.php                 # Query paginasi/JOIN & render HTML/AJAX
│   └── form_buku.php, form_anggota.php
├── assets/css/, assets/js/        # Styling dark UI responsif & live search/modal
├── auth/                          # Register, Login, Logout (CSRF + rate limit + session regenerate)
├── buku/                          # CRUD Buku + live search & filter kategori
├── anggota/                       # CRUD Anggota + live search
├── peminjaman/                    # Pinjam Buku (FOR UPDATE + cek terlambat >14 hari), Daftar/Riwayat & Kembali
├── sql/                           # 01_schema.sql, 02_seed.sql
├── docs/
│   ├── wireframe.md               # Rancangan UX & User Flow
│   ├── security-checklist.md      # Audit keamanan menyeluruh
│   ├── manual-pengguna.md         # Panduan pengguna akhir lengkap dengan screenshot nyata
│   ├── lessons-learned.md         # Refleksi pembelajaran 13 jobsheet (persiapan UAS)
│   └── screenshots/               # Tangkapan layar nyata aplikasi
├── .env.example                   # Template environment variable deployment
├── .gitignore                     # Mengecualikan .env, config.local.php, log, dll.
├── composer.json                  # Deklarasi kebutuhan PHP >= 8.2 & ext-pdo_pgsql
└── README.md                      # Snapshot akhir proyek ini
```

## Dokumen Pendukung

- [`docs/wireframe.md`](docs/wireframe.md) — Rancangan UI/UX dan *User Flow*
- [`docs/security-checklist.md`](docs/security-checklist.md) — Audit keamanan web dasar & deployment
- [`docs/manual-pengguna.md`](docs/manual-pengguna.md) — Manual pengguna akhir lengkap dengan tangkapan layar
- [`docs/lessons-learned.md`](docs/lessons-learned.md) — Ringkasan refleksi pembelajaran 13 jobsheet

## Verifikasi Deployment

- Seluruh berkas PHP telah lolos uji sintaks `php -l` tanpa error.
- Koneksi `includes/config.php` telah diuji menggunakan *environment variable* `DB_NAME` ke database terpisah tanpa mengubah satu baris kode pun.
- Seluruh alur *end-to-end* (Registrasi → Login → CRUD Buku/Anggota → Peminjaman → Validasi Keterlambatan > 14 hari → Pengembalian → Riwayat → Logout) telah diverifikasi pada Apache 2.4.66 + PHP 8.3.30 + PostgreSQL 18.6.
