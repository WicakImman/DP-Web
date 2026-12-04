<?php
require __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/koneksi.php';
require_once __DIR__ . '/../includes/render.php';

$adalahAdmin = ($_SESSION['role'] ?? '') === 'admin';
$kw     = trim((string) ($_GET['q'] ?? ''));
$hasil  = cari_anggota($pdo, $kw, (int) ($_GET['page'] ?? 1));
$param  = ['q' => $kw];

if (isset($_GET['ajax'])) {
    kirim_json([
        'rows'       => baris_anggota($hasil['rows'], $adalahAdmin, $kw !== ''),
        'pagination' => html_pagination($hasil['page'], $hasil['pages'], $param),
        'info'       => teks_info($hasil, 'anggota'),
    ]);
}

$page_title = 'Daftar Anggota';
include __DIR__ . '/../includes/header.php';
?>
    <div class="page-head">
      <div><h2>Daftar Anggota</h2><p class="muted">Profil identitas peminjam aktif.</p></div>
      <a class="btn btn-primary" href="tambah.php">+ Tambah Anggota</a>
    </div>

    <section class="card">
      <form class="search-form" method="get" action="list.php" role="search" data-live-search>
        <div class="field grow">
          <label for="search-input">Cari anggota</label>
          <input type="search" id="search-input" name="q" value="<?php echo e($kw); ?>" placeholder="Nama, no. anggota, atau alamat..." autocomplete="off">
        </div>
        <button type="submit" class="btn btn-primary">Cari</button>
        <?php if ($kw !== ''): ?><a class="btn btn-ghost" href="list.php">Reset</a><?php endif; ?>
      </form>

      <p id="info-jumlah" class="info-jumlah" aria-live="polite"><?php echo e(teks_info($hasil, 'anggota')); ?></p>

      <div class="table-responsive" data-live-target>
        <table class="tabel-data">
          <thead><tr><th>No. Anggota</th><th>Nama</th><th>Alamat</th><th>No. Telepon</th><th>Aksi</th></tr></thead>
          <tbody id="tabel-body"><?php echo baris_anggota($hasil['rows'], $adalahAdmin, $kw !== ''); ?></tbody>
        </table>
      </div>

      <nav class="pagination" id="pagination" aria-label="Halaman"><?php echo html_pagination($hasil['page'], $hasil['pages'], $param); ?></nav>
    </section>
<?php include __DIR__ . '/../includes/footer.php'; ?>
