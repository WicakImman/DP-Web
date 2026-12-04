<?php
require __DIR__ . '/../includes/auth.php';
require __DIR__ . '/../includes/koneksi.php';
require_once __DIR__ . '/../includes/validasi.php';

$id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);
if (!$id) {
    header('Location: list.php');
    exit;
}

$stmt = $pdo->prepare('SELECT * FROM buku WHERE id = :id');
$stmt->execute(['id' => $id]);
$buku = $stmt->fetch();
if (!$buku) {
    set_flash('error', 'Buku tidak ditemukan.');
    header('Location: list.php');
    exit;
}

$page_title = 'Edit Buku';
$nav_active = 'Daftar Buku';
include __DIR__ . '/../includes/header.php';

$nilai  = ambil_old('buku') ?? [
    'judul' => $buku['judul'], 'pengarang' => $buku['pengarang'], 'isbn' => (string) $buku['isbn'],
    'tahun' => $buku['tahun'], 'kategori' => (string) $buku['kategori'], 'stok' => $buku['stok'],
];
$aksi   = 'proses_edit.php';
$tombol = 'Simpan Perubahan';
$edit   = true;
$idBuku = (int) $buku['id'];
?>
    <div class="page-head"><div><h2>Edit Buku</h2><p class="muted">Perbarui data buku lalu simpan.</p></div></div>
    <section class="card card-form">
      <?php include __DIR__ . '/../includes/form_buku.php'; ?>
    </section>
<?php include __DIR__ . '/../includes/footer.php'; ?>
