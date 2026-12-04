<?php
$page_title = 'Beranda';
include __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/koneksi.php';
require_once __DIR__ . '/includes/render.php';

$stat = $pdo->query(
    "SELECT (SELECT COUNT(*) FROM buku) AS buku,
            (SELECT COUNT(*) FROM anggota) AS anggota,
            (SELECT COUNT(*) FROM peminjaman WHERE tanggal_kembali IS NULL) AS dipinjam,
            (SELECT COUNT(*) FROM peminjaman WHERE tanggal_kembali IS NULL AND batas_kembali < CURRENT_DATE) AS terlambat"
)->fetch();

$aktif = [];
if ($sudahLogin) {
    $aktif = cari_peminjaman($pdo, '', 'aktif', 1)['rows'];
}
?>
    <div class="page-head">
      <div>
        <h2>Selamat Datang di SIMPUS-Mini</h2>
        <p class="muted">Sistem informasi sederhana untuk mengelola buku, anggota, dan peminjaman perpustakaan.</p>
      </div>
    </div>

    <section class="stat-grid" aria-label="Ringkasan">
      <article class="stat stat-biru"><h3>Total Buku</h3><p><?php echo (int) $stat['buku']; ?></p></article>
      <article class="stat stat-hijau"><h3>Total Anggota</h3><p><?php echo (int) $stat['anggota']; ?></p></article>
      <article class="stat stat-ungu"><h3>Sedang Dipinjam</h3><p><?php echo (int) $stat['dipinjam']; ?></p></article>
      <article class="stat stat-merah"><h3>Terlambat</h3><p><?php echo (int) $stat['terlambat']; ?></p></article>
    </section>

    <?php if ($sudahLogin): ?>
    <section class="card">
      <div class="card-head">
        <h3>Peminjaman Aktif</h3>
        <a class="btn btn-sm btn-ghost" href="peminjaman/list.php">Lihat semua</a>
      </div>
      <div class="table-responsive">
        <table class="tabel-data">
          <thead><tr><th>Anggota</th><th>Buku</th><th>Tgl Pinjam</th><th>Batas Kembali</th><th>Status</th><th class="hide-sm">Catatan</th><th>Aksi</th></tr></thead>
          <tbody><?php echo baris_peminjaman($aktif, false); ?></tbody>
        </table>
      </div>
    </section>
    <?php else: ?>
    <section class="card">
      <h3>Masuk sebagai petugas</h3>
      <p class="muted">Login untuk mengelola buku, anggota, dan transaksi peminjaman.</p>
      <a class="btn btn-primary" href="auth/login.php">Login</a>
    </section>
    <?php endif; ?>

    <?php if ($adalahAdmin): ?>
    <section class="card card-bahaya">
      <h3>Zona Admin</h3>
      <p class="muted">Menghapus seluruh data buku, anggota, dan peminjaman. Akun petugas tidak ikut terhapus.</p>
      <form method="post" action="reset_data.php"
            data-konfirmasi="Hapus SEMUA data buku, anggota, dan peminjaman? Tindakan ini tidak dapat dibatalkan."
            data-judul="Reset Seluruh Data" data-tombol="Ya, Reset Data" data-bahaya>
        <?php echo csrf_field(); ?>
        <button type="submit" class="btn btn-danger">Reset Data</button>
      </form>
    </section>
    <?php endif; ?>

<?php include __DIR__ . '/includes/footer.php'; ?>
