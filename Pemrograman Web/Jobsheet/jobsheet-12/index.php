<?php
$page_title = "Beranda";
include __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/koneksi.php';

$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);

$totalBuku      = (int) $pdo->query("SELECT COUNT(*) FROM buku")->fetchColumn();
$totalAnggota   = (int) $pdo->query("SELECT COUNT(*) FROM anggota")->fetchColumn();
$sedangDipinjam = (int) $pdo->query("SELECT COUNT(*) FROM peminjaman WHERE status = 'dipinjam'")->fetchColumn();

$transaksiTerbaru = [];
if ($sudahLogin) {
    $transaksiTerbaru = $pdo->query(
        "SELECT p.id, a.nama, b.judul, p.tanggal_pinjam, p.tanggal_jatuh_tempo, p.status
         FROM peminjaman p
         JOIN buku b ON b.id = p.buku_id
         JOIN anggota a ON a.id = p.anggota_id
         ORDER BY p.id DESC
         LIMIT 5"
    )->fetchAll(PDO::FETCH_ASSOC);
}
?>

    <?php if ($flash): ?>
      <p class="flash flash-<?php echo e($flash['type']); ?>"><?php echo e($flash['pesan']); ?></p>
    <?php endif; ?>

    <section>
      <h2>Selamat Datang</h2>
      <p>SIMPUS-Mini adalah sistem informasi sederhana untuk mengelola data buku, anggota, dan transaksi peminjaman perpustakaan.</p>
      <?php if ($sudahLogin): ?>
      <div class="aksi-cepat">
        <a href="peminjaman/tambah.php" class="btn-aksi">+ Peminjaman Baru</a>
        <a href="peminjaman/kembali.php" class="btn-aksi btn-aksi-sekunder">Pengembalian</a>
        <a href="peminjaman/riwayat.php" class="btn-aksi btn-aksi-sekunder">Riwayat Anggota</a>
      </div>
      <?php endif; ?>
    </section>

    <section>
      <h2>Ringkasan</h2>
      <article>
        <h3>Total Buku</h3>
        <p><?php echo $totalBuku; ?></p>
      </article>
      <article>
        <h3>Total Anggota</h3>
        <p><?php echo $totalAnggota; ?></p>
      </article>
      <article>
        <h3>Sedang Dipinjam</h3>
        <p><?php echo $sedangDipinjam; ?></p>
      </article>
    </section>

    <?php if ($sudahLogin): ?>
    <section>
      <h2>Transaksi Terbaru</h2>
      <div class="table-responsive">
        <table>
          <thead>
            <tr>
              <th>Anggota</th>
              <th>Buku</th>
              <th>Tgl Pinjam</th>
              <th>Jatuh Tempo</th>
              <th>Status</th>
            </tr>
          </thead>
          <tbody>
            <?php if (empty($transaksiTerbaru)): ?>
              <tr>
                <td colspan="5">Belum ada transaksi peminjaman.</td>
              </tr>
            <?php else: ?>
              <?php foreach ($transaksiTerbaru as $trx): ?>
                <?php
                  $terlambat = $trx['status'] === 'dipinjam'
                      && strtotime($trx['tanggal_jatuh_tempo']) < strtotime(date('Y-m-d'));
                ?>
                <tr>
                  <td><?php echo e($trx['nama']); ?></td>
                  <td><?php echo e($trx['judul']); ?></td>
                  <td><?php echo e(date('d/m/Y', strtotime($trx['tanggal_pinjam']))); ?></td>
                  <td><?php echo e(date('d/m/Y', strtotime($trx['tanggal_jatuh_tempo']))); ?></td>
                  <td>
                    <?php if ($terlambat): ?>
                      <span class="badge badge-terlambat">Terlambat</span>
                    <?php elseif ($trx['status'] === 'dipinjam'): ?>
                      <span class="badge badge-dipinjam">Dipinjam</span>
                    <?php else: ?>
                      <span class="badge badge-selesai">Selesai</span>
                    <?php endif; ?>
                  </td>
                </tr>
              <?php endforeach; ?>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </section>

    <section>
      <h2>Reset Data</h2>
      <form method="post" action="reset_data.php"
            data-konfirmasi="Hapus semua data peminjaman, buku, dan anggota? Tindakan ini tidak dapat dibatalkan.">
        <?php echo csrf_field(); ?>
        <button type="submit">Reset Data</button>
      </form>
    </section>
    <?php endif; ?>

<?php include __DIR__ . '/includes/footer.php'; ?>
