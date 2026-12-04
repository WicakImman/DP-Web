<?php
require __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/validasi.php';

$page_title = 'Tambah Anggota';
include __DIR__ . '/../includes/header.php';

$nilai  = ambil_old('anggota') ?? ['nama' => '', 'alamat' => '', 'telepon' => ''];
$aksi   = 'proses_tambah.php';
$tombol = 'Simpan Anggota';
$edit   = false;
?>
    <div class="page-head"><div><h2>Tambah Anggota</h2><p class="muted">Nomor anggota dibuat otomatis oleh sistem.</p></div></div>
    <section class="card card-form">
      <?php include __DIR__ . '/../includes/form_anggota.php'; ?>
    </section>
<?php include __DIR__ . '/../includes/footer.php'; ?>
