<?php
require __DIR__ . '/../includes/auth.php';
require __DIR__ . '/../includes/koneksi.php';
require_once __DIR__ . '/../includes/validasi.php';

wajib_post('tambah.php');

[$errors, $d] = validasi_buku($_POST);
if ($errors) {
    simpan_old('buku', $d);
    set_flash('error', implode(' ', $errors));
    header('Location: tambah.php');
    exit;
}

$stmt = $pdo->prepare(
    'INSERT INTO buku (judul, pengarang, tahun, isbn, kategori, stok)
     VALUES (:judul, :pengarang, :tahun, :isbn, :kategori, :stok)'
);
$stmt->execute([
    'judul'     => $d['judul'],
    'pengarang' => $d['pengarang'],
    'tahun'     => (int) $d['tahun'],
    'isbn'      => $d['isbn'] === '' ? null : $d['isbn'],
    'kategori'  => $d['kategori'],
    'stok'      => (int) $d['stok'],
]);

set_flash('success', 'Buku "' . $d['judul'] . '" berhasil ditambahkan.');
header('Location: list.php');
exit;
