<?php /* Form tambah/edit anggota. Butuh: $nilai (array), $aksi, $tombol, $edit (bool), $idAnggota, $noAnggota (opsional) */ ?>
<form id="form-anggota" class="form-grid<?php echo $edit ? ' form-edit' : ''; ?>" method="post" action="<?php echo e($aksi); ?>" novalidate data-validate
      <?php echo $edit ? 'data-konfirmasi="Simpan perubahan data anggota ini?" data-judul="Konfirmasi Perubahan" data-tombol="Ya, Simpan"' : ''; ?>>
  <?php echo csrf_field(); ?>
  <?php if ($edit): ?>
    <input type="hidden" name="id" value="<?php echo (int) $idAnggota; ?>">
    <div class="field span-2">
      <label for="no_anggota">No. Anggota</label>
      <input type="text" id="no_anggota" value="<?php echo e($noAnggota); ?>" disabled>
    </div>
  <?php endif; ?>

  <div class="field span-2">
    <label for="nama">Nama</label>
    <input type="text" id="nama" name="nama" maxlength="255" value="<?php echo e($nilai['nama']); ?>" required>
  </div>
  <div class="field">
    <label for="alamat">Alamat</label>
    <input type="text" id="alamat" name="alamat" maxlength="255" value="<?php echo e($nilai['alamat']); ?>" required>
  </div>
  <div class="field">
    <label for="telepon">No. Telepon</label>
    <input type="tel" id="telepon" name="telepon" maxlength="15" value="<?php echo e($nilai['telepon']); ?>" placeholder="contoh: 081234567890" required>
  </div>

  <div class="form-actions span-2">
    <button type="submit" class="btn btn-primary"><?php echo e($tombol); ?></button>
    <a href="list.php" class="btn btn-ghost">Batal</a>
  </div>
</form>
