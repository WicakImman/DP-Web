<?php
require __DIR__ . '/../includes/auth.php';
$page_title = "Riwayat Peminjaman";
include __DIR__ . '/../includes/header.php';
require __DIR__ . '/../includes/koneksi.php';

$daftarAnggota = $pdo->query(
    "SELECT id, nama, no_anggota, no_hp FROM anggota ORDER BY nama"
)->fetchAll(PDO::FETCH_ASSOC);

$anggotaId      = $_GET['anggota_id'] ?? '';
$anggotaTerpilih = null;
$riwayat        = [];

if ($anggotaId !== '' && filter_var($anggotaId, FILTER_VALIDATE_INT)) {
    $stmtAnggota = $pdo->prepare("SELECT id, nama, no_anggota, no_hp FROM anggota WHERE id = :id");
    $stmtAnggota->execute(['id' => (int) $anggotaId]);
    $anggotaTerpilih = $stmtAnggota->fetch(PDO::FETCH_ASSOC);

    if ($anggotaTerpilih) {
        $stmt = $pdo->prepare(
            "SELECT b.judul, p.tanggal_pinjam, p.tanggal_jatuh_tempo, p.tanggal_kembali, p.status
             FROM peminjaman p
             JOIN buku b ON b.id = p.buku_id
             WHERE p.anggota_id = :id
             ORDER BY p.tanggal_pinjam DESC, p.id DESC"
        );
        $stmt->execute(['id' => (int) $anggotaId]);
        $riwayat = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>

    <section>
      <h2>Riwayat Peminjaman per Anggota</h2>

      <div class="search-box">
        <form method="get" action="riwayat.php">
          <span>
            <label for="anggota_id">Pilih Anggota</label>
            <select id="anggota_id" name="anggota_id">
              <option value="">-- Pilih Anggota --</option>
              <?php foreach ($daftarAnggota as $anggota): ?>
                <option value="<?php echo (int) $anggota['id']; ?>"
                        <?php echo (string) $anggotaId === (string) $anggota['id'] ? 'selected' : ''; ?>>
                  <?php echo e($anggota['nama']); ?> (<?php echo e($anggota['no_anggota']); ?>)
                </option>
              <?php endforeach; ?>
            </select>
          </span>
          <button type="submit">Tampilkan</button>
        </form>
      </div>

      <?php if ($anggotaTerpilih): ?>
        <div class="info-anggota">
          <strong>Riwayat Peminjaman &mdash; <?php echo e($anggotaTerpilih['nama']); ?></strong>
          <span>No. Anggota: <?php echo e($anggotaTerpilih['no_anggota']); ?></span>
          <span>No. HP: <?php echo e($anggotaTerpilih['no_hp']); ?></span>
        </div>

        <div class="table-responsive">
          <table>
            <thead>
              <tr>
                <th>Buku</th>
                <th>Tgl Pinjam</th>
                <th>Jatuh Tempo</th>
                <th>Tgl Kembali</th>
                <th>Status</th>
              </tr>
            </thead>
            <tbody>
              <?php if (empty($riwayat)): ?>
                <tr>
                  <td colspan="5">Anggota ini belum memiliki riwayat peminjaman.</td>
                </tr>
              <?php else: ?>
                <?php foreach ($riwayat as $r): ?>
                  <?php
                    $terlambat = $r['status'] === 'dipinjam'
                        && strtotime($r['tanggal_jatuh_tempo']) < strtotime(date('Y-m-d'));
                  ?>
                  <tr>
                    <td><?php echo e($r['judul']); ?></td>
                    <td><?php echo e(date('d/m/Y', strtotime($r['tanggal_pinjam']))); ?></td>
                    <td><?php echo e(date('d/m/Y', strtotime($r['tanggal_jatuh_tempo']))); ?></td>
                    <td><?php echo $r['tanggal_kembali'] ? e(date('d/m/Y', strtotime($r['tanggal_kembali']))) : '-'; ?></td>
                    <td>
                      <?php if ($terlambat): ?>
                        <span class="badge badge-terlambat">Terlambat</span>
                      <?php elseif ($r['status'] === 'dipinjam'): ?>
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
      <?php elseif ($anggotaId !== ''): ?>
        <p class="flash flash-error">Anggota tidak ditemukan.</p>
      <?php endif; ?>
    </section>

<?php include __DIR__ . '/../includes/footer.php'; ?>
