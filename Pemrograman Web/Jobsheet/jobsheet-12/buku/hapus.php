<?php
require __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/csrf.php';
require __DIR__ . '/../includes/koneksi.php';

// Sengaja hanya menerima POST (bukan GET) agar penghapusan tidak bisa
// dipicu tanpa sengaja lewat link/preview crawler.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: list.php');
    exit;
}

csrf_verify();

$id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);

if ($id) {
    try {
        $stmt = $pdo->prepare("DELETE FROM buku WHERE id = :id");
        $stmt->execute(['id' => $id]);

        if ($stmt->rowCount() > 0) {
            $_SESSION['flash'] = ['type' => 'success', 'pesan' => 'Buku berhasil dihapus.'];
        } else {
            $_SESSION['flash'] = ['type' => 'error', 'pesan' => 'Buku tidak ditemukan.'];
        }
    } catch (PDOException $e) {
        error_log('[SIMPUS] Gagal hapus buku: ' . $e->getMessage());
        $_SESSION['flash'] = [
            'type'  => 'error',
            'pesan' => 'Buku tidak dapat dihapus karena masih memiliki catatan peminjaman.',
        ];
    }
}

header('Location: list.php');
exit;
