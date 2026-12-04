<?php
require __DIR__ . '/../includes/auth.php';
require __DIR__ . '/../includes/koneksi.php';

// Sengaja hanya menerima POST + token CSRF, dan hanya untuk admin.
wajib_post('list.php');
wajib_admin('list.php');

$id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);

if ($id) {
    try {
        $stmt = $pdo->prepare('DELETE FROM buku WHERE id = :id');
        $stmt->execute(['id' => $id]);
        set_flash($stmt->rowCount() ? 'success' : 'error', $stmt->rowCount() ? 'Buku berhasil dihapus.' : 'Buku tidak ditemukan.');
    } catch (PDOException $e) {
        // 23503 = foreign_key_violation (buku masih punya riwayat peminjaman)
        set_flash('error', $e->getCode() === '23503'
            ? 'Buku tidak dapat dihapus karena sudah memiliki riwayat peminjaman.'
            : 'Gagal menghapus buku.');
    }
}

header('Location: list.php');
exit;
