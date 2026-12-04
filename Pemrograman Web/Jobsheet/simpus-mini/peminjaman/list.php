<?php
require __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/koneksi.php';
require_once __DIR__ . '/../includes/render.php';

$kw     = trim((string) ($_GET['q'] ?? ''));
$status = (string) ($_GET['status'] ?? '');
if (!in_array($status, ['aktif', 'terlambat', 'kembali'], true)) {
    $status = '';
}
$hasil     = cari_peminjaman($pdo, $kw, $status, (int) ($_GET['page'] ?? 1));
$adaFilter = $kw !== '' || $status !== '';
$param     = ['q' => $kw, 'status' => $status];

if (isset($_GET['ajax'])) {
    kirim_json([
        'rows'       => baris_peminjaman($hasil['rows'], $adaFilter),
        'pagination' => html_pagination($hasil['page'], $hasil['pages'], $param),
        'info'       => teks_info($hasil, 'transaksi'),
    ]);
}

$page_title = 'Peminjaman';
include __DIR__ . '/../includes/header.php';
?>
    <div class="page-head">
      <div><h2>Transaksi Peminjaman</h2><p class="muted">Pantau buku yang sedang dipinjam dan riwayat pengembalian.</p></div>
      <a class="btn btn-primary" href="tambah.php">+ Pinjam Buku</a>
    </div>

    <section class="card">
      <form class="search-form" method="get" action="list.php" role="search" data-live-search>
        <div class="field grow">
          <label for="search-input">Cari transaksi</label>
          <input type="search" id="search-input" name="q" value="<?php echo e($kw); ?>" placeholder="Nama anggota, no. anggota, atau judul buku..." autocomplete="off">
        </div>
        <div class="field">
          <label for="filter-status">Status</label>
          <select id="filter-status" name="status">
            <option value="">Semua</option>
            <option value="aktif"<?php echo $status === 'aktif' ? ' selected' : ''; ?>>Belum kembali</option>
            <option value="terlambat"<?php echo $status === 'terlambat' ? ' selected' : ''; ?>>Terlambat</option>
            <option value="kembali"<?php echo $status === 'kembali' ? ' selected' : ''; ?>>Sudah kembali</option>
          </select>
        </div>
        <button type="submit" class="btn btn-primary">Cari</button>
        <?php if ($adaFilter): ?><a class="btn btn-ghost" href="list.php">Reset</a><?php endif; ?>
      </form>

      <p id="info-jumlah" class="info-jumlah" aria-live="polite"><?php echo e(teks_info($hasil, 'transaksi')); ?></p>

      <div class="table-responsive" data-live-target>
        <table class="tabel-data">
          <thead><tr><th>Anggota</th><th>Buku</th><th>Tgl Pinjam</th><th>Batas Kembali</th><th>Status</th><th class="hide-sm">Catatan</th><th>Aksi</th></tr></thead>
          <tbody id="tabel-body"><?php echo baris_peminjaman($hasil['rows'], $adaFilter); ?></tbody>
        </table>
      </div>

      <nav class="pagination" id="pagination" aria-label="Halaman"><?php echo html_pagination($hasil['page'], $hasil['pages'], $param); ?></nav>
    </section>
<?php include __DIR__ . '/../includes/footer.php'; ?>
