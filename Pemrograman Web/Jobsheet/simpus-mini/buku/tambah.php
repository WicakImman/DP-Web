<?php
require __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/validasi.php';

$page_title = 'Tambah Buku';
$nav_active = 'Tambah Buku';
include __DIR__ . '/../includes/header.php';

$nilai  = ambil_old('buku') ?? ['judul' => '', 'pengarang' => '', 'isbn' => '', 'tahun' => '', 'kategori' => 'fiksi', 'stok' => '1'];
$aksi   = 'proses_tambah.php';
$tombol = 'Simpan Buku';
$edit   = false;
?>
    <div class="page-head"><div><h2>Tambah Buku</h2><p class="muted">Isi data buku baru, termasuk ISBN dan kategori.</p></div></div>
    <section class="card card-form">
      <?php include __DIR__ . '/../includes/form_buku.php'; ?>
    </section>
<?php include __DIR__ . '/../includes/footer.php'; ?>
