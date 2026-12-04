<?php
require __DIR__ . '/../includes/auth.php';
require __DIR__ . '/../includes/koneksi.php';
require_once __DIR__ . '/../includes/validasi.php';

wajib_post('list.php');

$id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);
if (!$id) {
    header('Location: list.php');
    exit;
}

[$errors, $d] = validasi_buku($_POST);
if ($errors) {
    simpan_old('buku', $d);
    set_flash('error', implode(' ', $errors));
    header('Location: edit.php?id=' . $id);
    exit;
}

$stmt = $pdo->prepare(
    'UPDATE buku SET judul = :judul, pengarang = :pengarang, tahun = :tahun,
                     isbn = :isbn, kategori = :kategori, stok = :stok
     WHERE id = :id'
);
$stmt->execute([
    'judul'     => $d['judul'],
    'pengarang' => $d['pengarang'],
    'tahun'     => (int) $d['tahun'],
    'isbn'      => $d['isbn'] === '' ? null : $d['isbn'],
    'kategori'  => $d['kategori'],
    'stok'      => (int) $d['stok'],
    'id'        => $id,
]);

set_flash($stmt->rowCount() ? 'success' : 'error', $stmt->rowCount() ? 'Buku berhasil diperbarui.' : 'Buku tidak ditemukan.');
header('Location: list.php');
exit;
