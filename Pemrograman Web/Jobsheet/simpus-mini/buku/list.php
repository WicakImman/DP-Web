<?php
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../includes/koneksi.php';
require_once __DIR__ . '/../includes/render.php';
mulai_sesi();

$sudahLogin  = isset($_SESSION['user_id']);
$adalahAdmin = ($_SESSION['role'] ?? '') === 'admin';

$kw       = trim((string) ($_GET['q'] ?? ''));
$kategori = (string) ($_GET['kategori'] ?? '');
$hasil    = cari_buku($pdo, $kw, $kategori, (int) ($_GET['page'] ?? 1));
$adaFilter = $kw !== '' || $kategori !== '';
$param    = ['q' => $kw, 'kategori' => $kategori];

// Endpoint AJAX: dipanggil fetch() dari app.js, mengembalikan potongan HTML dalam JSON
if (isset($_GET['ajax'])) {
    kirim_json([
        'rows'       => baris_buku($hasil['rows'], $sudahLogin, $adalahAdmin, $adaFilter),
        'pagination' => html_pagination($hasil['page'], $hasil['pages'], $param),
        'info'       => teks_info($hasil, 'buku'),
    ]);
}

$page_title = 'Daftar Buku';
include __DIR__ . '/../includes/header.php';
?>

    <div class="page-head">
      <div>
        <h2>Daftar Buku</h2>
        <p class="muted">Katalog koleksi pustaka beserta stok fisiknya.</p>
      </div>
      <?php if ($sudahLogin): ?><a class="btn btn-primary" href="tambah.php">+ Tambah Buku</a><?php endif; ?>
    </div>

    <section class="card">
      <form class="search-form" method="get" action="list.php" role="search" data-live-search>
        <div class="field grow">
          <label for="search-input">Cari buku</label>
          <input type="search" id="search-input" name="q" value="<?php echo e($kw); ?>" placeholder="Judul, pengarang, atau ISBN..." autocomplete="off">
        </div>
        <div class="field">
          <label for="filter-kategori">Kategori</label>
          <select id="filter-kategori" name="kategori">
            <option value="">Semua</option>
            <?php foreach (KATEGORI_BUKU as $val => $label): ?>
              <option value="<?php echo e($val); ?>"<?php echo $kategori === $val ? ' selected' : ''; ?>><?php echo e($label); ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <button type="submit" class="btn btn-primary">Cari</button>
        <?php if ($adaFilter): ?><a class="btn btn-ghost" href="list.php">Reset</a><?php endif; ?>
      </form>

      <p id="info-jumlah" class="info-jumlah" aria-live="polite"><?php echo e(teks_info($hasil, 'buku')); ?></p>

      <div class="table-responsive" data-live-target>
        <table class="tabel-data">
          <thead>
            <tr>
              <th>Judul</th><th>Pengarang</th><th>ISBN</th><th>Kategori</th><th>Tahun</th><th>Stok</th>
              <th class="hide-sm">Ditambahkan</th>
              <?php if ($sudahLogin): ?><th>Aksi</th><?php endif; ?>
            </tr>
          </thead>
          <tbody id="tabel-body">
            <?php echo baris_buku($hasil['rows'], $sudahLogin, $adalahAdmin, $adaFilter); ?>
          </tbody>
        </table>
      </div>

      <nav class="pagination" id="pagination" aria-label="Halaman"><?php echo html_pagination($hasil['page'], $hasil['pages'], $param); ?></nav>
    </section>

<?php include __DIR__ . '/../includes/footer.php'; ?>
