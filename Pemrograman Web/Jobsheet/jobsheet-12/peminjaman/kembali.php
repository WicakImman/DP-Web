<?php
require __DIR__ . '/../includes/auth.php';
$page_title = "Pengembalian Buku";
include __DIR__ . '/../includes/header.php';
require __DIR__ . '/../includes/koneksi.php';

$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);

$keyword = trim($_GET['q'] ?? '');

// JOIN 3 tabel: peminjaman + buku + anggota (termasuk jatuh tempo — Latihan 2 & no_hp — Latihan 4)
$sqlDasar = "SELECT p.id, b.judul, a.nama, a.no_anggota, a.no_hp,
                    p.tanggal_pinjam, p.tanggal_jatuh_tempo,
                    (CURRENT_DATE - p.tanggal_jatuh_tempo) AS hari_terlambat
             FROM peminjaman p
             JOIN buku b ON b.id = p.buku_id
             JOIN anggota a ON a.id = p.anggota_id
             WHERE p.status = 'dipinjam'";

if ($keyword !== '') {
    $stmt = $pdo->prepare(
        $sqlDasar . " AND (b.judul ILIKE :kw1 OR a.nama ILIKE :kw2 OR a.no_anggota ILIKE :kw3)
         ORDER BY p.tanggal_pinjam ASC, p.id ASC"
    );
    $pola = '%' . $keyword . '%';
    $stmt->execute(['kw1' => $pola, 'kw2' => $pola, 'kw3' => $pola]);
} else {
    $stmt = $pdo->query($sqlDasar . " ORDER BY p.tanggal_pinjam ASC, p.id ASC");
}

$daftarAktif = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

    <section>
      <h2>Pengembalian Buku</h2>

      <?php if ($flash): ?>
        <p class="flash flash-<?php echo e($flash['type']); ?>"><?php echo e($flash['pesan']); ?></p>
      <?php endif; ?>

      <div class="search-box">
        <form method="get" action="kembali.php">
          <span>
            <label for="search-input">Cari Transaksi Aktif (Nama Anggota / Judul Buku)</label>
            <input type="text" id="search-input" name="q" data-kolom="0"
                   value="<?php echo e($keyword); ?>" placeholder="Ketik nama anggota atau judul buku...">
          </span>
          <button type="submit">Cari</button>
          <?php if ($keyword !== ''): ?>
            <a href="kembali.php">Tampilkan semua</a>
          <?php endif; ?>
        </form>
      </div>
      <p id="info-jumlah" data-satuan="transaksi aktif"></p>

      <div class="table-responsive">
        <table>
          <thead>
            <tr>
              <th>Anggota</th>
              <th>No. HP</th>
              <th>Buku</th>
              <th>Tgl Pinjam</th>
              <th>Jatuh Tempo</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php if (empty($daftarAktif)): ?>
              <tr>
                <?php if ($keyword !== ''): ?>
                  <td colspan="6">Tidak ada transaksi aktif yang cocok dengan "<?php echo e($keyword); ?>".</td>
                <?php else: ?>
                  <td colspan="6">Tidak ada buku yang sedang dipinjam saat ini.</td>
                <?php endif; ?>
              </tr>
            <?php else: ?>
              <?php foreach ($daftarAktif as $trx): ?>
                <?php $hariTerlambat = (int) $trx['hari_terlambat']; ?>
                <tr>
                  <td>
                    <?php echo e($trx['nama']); ?>
                    <small class="meta-sub">(<?php echo e($trx['no_anggota']); ?>)</small>
                  </td>
                  <td><?php echo e($trx['no_hp']); ?></td>
                  <td><?php echo e($trx['judul']); ?></td>
                  <td><?php echo e(date('d/m/Y', strtotime($trx['tanggal_pinjam']))); ?></td>
                  <td>
                    <?php echo e(date('d/m/Y', strtotime($trx['tanggal_jatuh_tempo']))); ?>
                    <?php if ($hariTerlambat > 0): ?>
                      <span class="badge badge-terlambat">Terlambat <?php echo $hariTerlambat; ?> hari</span>
                    <?php else: ?>
                      <span class="badge badge-dipinjam">Aktif</span>
                    <?php endif; ?>
                  </td>
                  <td>
                    <form class="form-kembali" method="post" action="proses_kembali.php"
                          data-konfirmasi="Tandai buku &quot;<?php echo e($trx['judul']); ?>&quot; yang dipinjam <?php echo e($trx['nama']); ?> sudah dikembalikan?">
                      <?php echo csrf_field(); ?>
                      <input type="hidden" name="id" value="<?php echo (int) $trx['id']; ?>">
                      <button type="submit" class="btn-kembalikan">Kembalikan</button>
                    </form>
                  </td>
                </tr>
              <?php endforeach; ?>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </section>

<?php include __DIR__ . '/../includes/footer.php'; ?>
