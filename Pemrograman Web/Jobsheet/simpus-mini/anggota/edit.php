<?php
require __DIR__ . '/../includes/auth.php';
require __DIR__ . '/../includes/koneksi.php';
require_once __DIR__ . '/../includes/validasi.php';

$id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);
if (!$id) {
    header('Location: list.php');
    exit;
}

$stmt = $pdo->prepare('SELECT * FROM anggota WHERE id = :id');
$stmt->execute(['id' => $id]);
$anggota = $stmt->fetch();
if (!$anggota) {
    set_flash('error', 'Anggota tidak ditemukan.');
    header('Location: list.php');
    exit;
}

$page_title = 'Edit Anggota';
$nav_active = 'Daftar Anggota';
include __DIR__ . '/../includes/header.php';

$nilai = ambil_old('anggota') ?? [
    'nama' => $anggota['nama'], 'alamat' => (string) $anggota['alamat'], 'telepon' => (string) $anggota['no_hp'],
];
$aksi      = 'proses_edit.php';
$tombol    = 'Simpan Perubahan';
$edit      = true;
$idAnggota = (int) $anggota['id'];
$noAnggota = $anggota['no_anggota'];
?>
    <div class="page-head"><div><h2>Edit Anggota</h2><p class="muted">Nomor anggota tidak dapat diubah.</p></div></div>
    <section class="card card-form">
      <?php include __DIR__ . '/../includes/form_anggota.php'; ?>
    </section>
<?php include __DIR__ . '/../includes/footer.php'; ?>
