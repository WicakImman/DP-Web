<?php
require __DIR__ . '/../includes/auth.php';
require __DIR__ . '/../includes/koneksi.php';

wajib_post('list.php');
wajib_admin('list.php');

$id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);

if ($id) {
    try {
        $stmt = $pdo->prepare('DELETE FROM anggota WHERE id = :id');
        $stmt->execute(['id' => $id]);
        set_flash($stmt->rowCount() ? 'success' : 'error', $stmt->rowCount() ? 'Anggota berhasil dihapus.' : 'Anggota tidak ditemukan.');
    } catch (PDOException $e) {
        set_flash('error', $e->getCode() === '23503'
            ? 'Anggota tidak dapat dihapus karena sudah memiliki riwayat peminjaman.'
            : 'Gagal menghapus anggota.');
    }
}

header('Location: list.php');
exit;
