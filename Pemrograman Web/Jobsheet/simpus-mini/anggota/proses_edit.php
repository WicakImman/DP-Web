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

[$errors, $d] = validasi_anggota($_POST);
if ($errors) {
    simpan_old('anggota', $d);
    set_flash('error', implode(' ', $errors));
    header('Location: edit.php?id=' . $id);
    exit;
}

$stmt = $pdo->prepare('UPDATE anggota SET nama = :nama, alamat = :alamat, no_hp = :no_hp WHERE id = :id');
$stmt->execute(['nama' => $d['nama'], 'alamat' => $d['alamat'], 'no_hp' => $d['telepon'], 'id' => $id]);

set_flash($stmt->rowCount() ? 'success' : 'error', $stmt->rowCount() ? 'Data anggota berhasil diperbarui.' : 'Anggota tidak ditemukan.');
header('Location: list.php');
exit;
