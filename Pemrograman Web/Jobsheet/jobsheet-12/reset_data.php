<?php
require __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/csrf.php';
require __DIR__ . '/includes/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

csrf_verify();

$pdo->exec("TRUNCATE TABLE peminjaman, buku, anggota RESTART IDENTITY");

$_SESSION['flash'] = ['type' => 'success', 'pesan' => 'Seluruh data peminjaman, buku, dan anggota telah direset.'];
header('Location: index.php');
exit;
