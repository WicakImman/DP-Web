<?php /* Form tambah/edit buku. Butuh: $nilai (array), $aksi, $tombol, $edit (bool), $idBuku (opsional) */ ?>
<form id="form-buku" class="form-grid<?php echo $edit ? ' form-edit' : ''; ?>" method="post" action="<?php echo e($aksi); ?>" novalidate data-validate
      <?php echo $edit ? 'data-konfirmasi="Simpan perubahan data buku ini?" data-judul="Konfirmasi Perubahan" data-tombol="Ya, Simpan"' : ''; ?>>
  <?php echo csrf_field(); ?>
  <?php if ($edit): ?><input type="hidden" name="id" value="<?php echo (int) $idBuku; ?>"><?php endif; ?>

  <div class="field span-2">
    <label for="judul">Judul</label>
    <input type="text" id="judul" name="judul" maxlength="255" value="<?php echo e($nilai['judul']); ?>" required>
  </div>
  <div class="field">
    <label for="pengarang">Pengarang</label>
    <input type="text" id="pengarang" name="pengarang" maxlength="255" value="<?php echo e($nilai['pengarang']); ?>" required>
  </div>
  <div class="field">
    <label for="isbn">ISBN (opsional)</label>
    <input type="text" id="isbn" name="isbn" maxlength="20" value="<?php echo e($nilai['isbn']); ?>" placeholder="contoh: 978-602-03-1234-5">
  </div>
  <div class="field">
    <label for="tahun">Tahun Terbit</label>
    <input type="number" id="tahun" name="tahun" min="1900" max="<?php echo tahun_ini(); ?>" value="<?php echo e($nilai['tahun']); ?>" required>
  </div>
  <div class="field">
    <label for="kategori">Kategori</label>
    <select id="kategori" name="kategori" required>
      <?php foreach (KATEGORI_BUKU as $val => $label): ?>
        <option value="<?php echo e($val); ?>"<?php echo $nilai['kategori'] === $val ? ' selected' : ''; ?>><?php echo e($label); ?></option>
      <?php endforeach; ?>
    </select>
  </div>
  <div class="field">
    <label for="stok">Stok</label>
    <input type="number" id="stok" name="stok" min="0" value="<?php echo e($nilai['stok']); ?>" required>
  </div>

  <div class="form-actions span-2">
    <button type="submit" class="btn btn-primary"><?php echo e($tombol); ?></button>
    <a href="list.php" class="btn btn-ghost">Batal</a>
  </div>
</form>
