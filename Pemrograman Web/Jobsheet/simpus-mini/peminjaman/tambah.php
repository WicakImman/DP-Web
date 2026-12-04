<?php
require __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/koneksi.php';
require_once __DIR__ . '/../includes/render.php';

$page_title = 'Pinjam Buku';
include __DIR__ . '/../includes/header.php';

$daftarAnggota = $pdo->query('SELECT id, nama, no_anggota FROM anggota ORDER BY nama')->fetchAll();
$daftarBuku    = $pdo->query('SELECT id, judul, stok FROM buku WHERE stok > 0 ORDER BY judul')->fetchAll();

$nilai = ambil_old('peminjaman') ?? [
    'anggota_id' => '', 'buku_id' => '', 'batas_kembali' => date('Y-m-d', strtotime('+7 days')), 'catatan' => '',
];
$minTgl = date('Y-m-d', strtotime('+1 day'));
$maxTgl = date('Y-m-d', strtotime('+30 days'));
?>
    <div class="page-head"><div><h2>Pinjam Buku</h2><p class="muted">Stok buku otomatis berkurang saat transaksi disimpan.</p></div></div>
    <section class="card card-form">
      <?php if (!$daftarAnggota || !$daftarBuku): ?>
        <p class="flash flash-error">
          <?php echo !$daftarAnggota ? 'Belum ada anggota terdaftar. ' : ''; ?>
          <?php echo !$daftarBuku ? 'Tidak ada buku dengan stok tersedia.' : ''; ?>
        </p>
      <?php else: ?>
      <form id="form-pinjam" class="form-grid" method="post" action="proses_tambah.php" novalidate data-validate>
        <?php echo csrf_field(); ?>
        <div class="field">
          <div class="label-row">
            <label for="anggota_id">Anggota</label>
            <!-- kontrol di bawah ini tanpa atribut name: tidak ikut dikirim dan tidak ikut divalidasi (lihat initSelectPintar di app.js) -->
            <select id="urut-anggota" class="urut-mini" data-urut-target="anggota_id" aria-label="Urutkan daftar anggota">
              <option value="nama">Urut: Nama (A-Z)</option>
              <option value="no">Urut: No. Anggota</option>
            </select>
          </div>
          <input type="search" id="cari-anggota" class="cari-input" data-cari-target="anggota_id" placeholder="Ketik nama atau no. anggota..." autocomplete="off" aria-label="Cari anggota">
          <select id="anggota_id" name="anggota_id" required>
            <option value="">-- Pilih anggota --</option>
            <?php foreach ($daftarAnggota as $a): ?>
              <option value="<?php echo (int) $a['id']; ?>" data-nama="<?php echo e($a['nama']); ?>" data-no="<?php echo e($a['no_anggota']); ?>"<?php echo (string) $nilai['anggota_id'] === (string) $a['id'] ? ' selected' : ''; ?>><?php echo e($a['no_anggota'] . ' - ' . $a['nama']); ?></option>
            <?php endforeach; ?>
          </select>
          <small class="hint cari-info" data-cari-info="anggota_id" aria-live="polite"></small>
        </div>
        <div class="field">
          <div class="label-row"><label for="buku_id">Buku</label></div>
          <input type="search" id="cari-buku" class="cari-input" data-cari-target="buku_id" placeholder="Ketik judul buku..." autocomplete="off" aria-label="Cari buku">
          <select id="buku_id" name="buku_id" required>
            <option value="">-- Pilih buku --</option>
            <?php foreach ($daftarBuku as $b): ?>
              <option value="<?php echo (int) $b['id']; ?>"<?php echo (string) $nilai['buku_id'] === (string) $b['id'] ? ' selected' : ''; ?>><?php echo e($b['judul'] . ' (stok ' . $b['stok'] . ')'); ?></option>
            <?php endforeach; ?>
          </select>
          <small class="hint cari-info" data-cari-info="buku_id" aria-live="polite"></small>
        </div>
        <div class="field">
          <label for="batas_kembali">Batas Pengembalian</label>
          <input type="date" id="batas_kembali" name="batas_kembali" min="<?php echo $minTgl; ?>" max="<?php echo $maxTgl; ?>" value="<?php echo e($nilai['batas_kembali']); ?>" required>
          <small class="hint">Maksimal 30 hari dari hari ini.</small>
        </div>
        <div class="field">
          <label for="catatan">Catatan (opsional)</label>
          <input type="text" id="catatan" name="catatan" maxlength="255" value="<?php echo e($nilai['catatan']); ?>">
        </div>
        <div class="form-actions span-2">
          <button type="submit" class="btn btn-primary">Simpan Peminjaman</button>
          <a href="list.php" class="btn btn-ghost">Batal</a>
        </div>
      </form>
      <?php endif; ?>
    </section>
<?php include __DIR__ . '/../includes/footer.php'; ?>