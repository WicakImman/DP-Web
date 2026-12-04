<?php
require __DIR__ . '/../includes/auth.php';
$page_title = "Peminjaman Baru";
include __DIR__ . '/../includes/header.php';
require __DIR__ . '/../includes/koneksi.php';

$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);

$daftarAnggota = $pdo->query(
    "SELECT id, nama, no_anggota FROM anggota ORDER BY nama"
)->fetchAll(PDO::FETCH_ASSOC);

$daftarBukuTersedia = $pdo->query(
    "SELECT id, judul, pengarang, stok FROM buku WHERE stok > 0 ORDER BY judul"
)->fetchAll(PDO::FETCH_ASSOC);
?>

    <section>
      <h2>Form Peminjaman Buku</h2>

      <?php if ($flash): ?>
        <p class="flash flash-<?php echo e($flash['type']); ?>"><?php echo e($flash['pesan']); ?></p>
      <?php endif; ?>

      <?php if (empty($daftarAnggota)): ?>
        <p class="flash flash-error">Belum ada data anggota. Tambahkan anggota terlebih dahulu.</p>
      <?php elseif (empty($daftarBukuTersedia)): ?>
        <p class="flash flash-error">Tidak ada buku dengan stok tersedia saat ini.</p>
      <?php else: ?>
        <form id="form-peminjaman" method="post" action="proses_tambah.php">
          <?php echo csrf_field(); ?>

          <label for="anggota_id">Anggota</label>
          <select id="anggota_id" name="anggota_id" required>
            <option value="">-- Pilih Anggota --</option>
            <?php foreach ($daftarAnggota as $anggota): ?>
              <option value="<?php echo (int) $anggota['id']; ?>">
                <?php echo e($anggota['nama']); ?> (<?php echo e($anggota['no_anggota']); ?>)
              </option>
            <?php endforeach; ?>
          </select>

          <label for="buku_id">Buku (hanya stok tersedia)</label>
          <select id="buku_id" name="buku_id" required>
            <option value="">-- Pilih Buku --</option>
            <?php foreach ($daftarBukuTersedia as $buku): ?>
              <option value="<?php echo (int) $buku['id']; ?>">
                <?php echo e($buku['judul']); ?> &mdash; <?php echo e($buku['pengarang']); ?> (Stok: <?php echo (int) $buku['stok']; ?>)
              </option>
            <?php endforeach; ?>
          </select>

          <label for="tanggal_pinjam">Tanggal Pinjam</label>
          <input type="text" id="tanggal_pinjam" value="<?php echo e(date('d/m/Y')); ?> (otomatis hari ini)" disabled>

          <label for="tanggal_jatuh_tempo">Tanggal Jatuh Tempo</label>
          <input type="text" id="tanggal_jatuh_tempo" value="<?php echo e(date('d/m/Y', strtotime('+14 days'))); ?> (+14 hari)" disabled>

          <button type="submit">Simpan Peminjaman</button>
        </form>
      <?php endif; ?>
    </section>

<?php include __DIR__ . '/../includes/footer.php'; ?>
