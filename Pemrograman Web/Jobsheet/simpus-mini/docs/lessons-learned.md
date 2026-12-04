# Lessons Learned — Perjalanan 13 Jobsheet SIMPUS-Mini

**Nama:** Andreas Immanuel Wicaksono  
**Kelas / NIM:** TI-2H / 254107020143  
**Proyek:** SIMPUS-Mini (Sistem Informasi Perpustakaan Mini)

---

## 1. Evolusi Arsitektur (Jobsheet 1–13)

Membangun SIMPUS-Mini secara bertahap dari Jobsheet 1 hingga Jobsheet 13 memperlihatkan bahwa aplikasi web yang rapi tidak dibangun sekali jadi, melainkan melalui lapisan fondasi yang saling menopang:

- **Fondasi Antarmuka (JS 1–4):** HTML5 semantik, CSS3 *mobile-first* dengan Flexbox/Grid, serta perancangan *wireframe* dan *user flow* membuat tata letak tetap konsisten meskipun fitur bertambah drastis hingga tahap akhir.
- **Interaktivitas Klien (JS 5–6):** Manipulasi DOM, validasi formulir, dialog konfirmasi modal, dan Fetch API (*live search* JSON) meningkatkan kenyamanan pengguna tanpa harus memuat ulang seluruh halaman.
- **Backend & Persistensi Data (JS 7–9):** Pemrosesan PHP server-side, koneksi PDO PostgreSQL, *prepared statement*, paginasi, dan operasi CRUD penuh mengubah aplikasi dari halaman statis menjadi sistem informasi yang benar-benar persisten.
- **Autentikasi, Keamanan, & Integrasi (JS 10–12):** Sesi login, hashing password, kontrol peran, escaping `e()`, token CSRF, regenerasi ID sesi, relasi *Foreign Key*, *Database Transaction*, dan `SELECT ... FOR UPDATE` memastikan data bukan hanya tersimpan, melainkan juga aman dan konsisten.
- **Deployment & Dokumentasi (JS 13):** Memisahkan konfigurasi ke `includes/config.php` berbasis *environment variable* (`getenv()` + `?:`), menyediakan `.env.example`, dan menulis dokumentasi terpisah untuk developer (`README.md`, `security-checklist.md`) serta pengguna akhir (`manual-pengguna.md`) menjadikan proyek siap dijalankan di lingkungan mana pun.

## 2. Konsep yang Paling Menantang & Pelajaran Utama

1. **Integritas Konkurensi dengan `beginTransaction()` dan `SELECT ... FOR UPDATE` (JS 12):**  
   Awalnya mengurangi stok buku terlihat cukup dengan satu query `UPDATE buku SET stok = stok - 1`. Namun pengujian dua permintaan bersamaan menunjukkan potensi *race condition* yang bisa membuat stok negatif atau tercatat ganda. Membungkus validasi + `INSERT` + `UPDATE` dalam satu *transaction* dan mengunci baris terkait dengan `FOR UPDATE` (serta menambahkan `CHECK (stok >= 0)` di level skema PostgreSQL) menjadi pelajaran paling penting tentang keandalan sistem transaksi.
2. **Pertahanan Berlapis / *Defense in Depth* (JS 11–13):**  
   Keamanan web tidak pernah cukup dari satu lapisan saja. Validasi JavaScript di browser harus tetap didampingi validasi server-side; pemeriksaan metode `POST` harus didampingi token CSRF (`hash_equals`); *guard* login (`auth.php`) harus selalu berjalan sebelum logika proses; dan kredensial produksi tidak boleh pernah masuk ke repositori Git.
3. **Berpikir dari Dua Sudut Pandang Saat Menulis Dokumentasi (JS 13):**  
   Menulis `README.md` menuntut ketelitian teknis (urutan skrip SQL berelasi FK, ERD, variabel lingkungan), sedangkan menulis `manual-pengguna.md` memaksa kita melepas istilah teknis (`PDO`, `CSRF`, `FOR UPDATE`) dan menjelaskan langkah klik-per-klik yang jelas bagi petugas perpustakaan lengkap dengan tangkapan layar nyata.

## 3. Kesiapan Presentasi UAS

Melalui proses integrasi dan pengujian *deployment* pada `simpus-mini` (lolos `php -l`, uji *override* `DB_NAME` ke database terpisah tanpa mengubah kode, dan uji *end-to-end* penuh), aplikasi siap didemokan dengan alasan desain teknis yang terukur pada setiap lapisan.
