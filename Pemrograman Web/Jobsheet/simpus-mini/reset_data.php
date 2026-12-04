<?php
require __DIR__ . '/includes/auth.php';
require __DIR__ . '/includes/koneksi.php';

wajib_post('index.php');
wajib_admin('index.php');

$pdo->exec('TRUNCATE TABLE peminjaman, buku, anggota RESTART IDENTITY');

set_flash('success', 'Seluruh data buku, anggota, dan peminjaman telah direset.');
header('Location: index.php');
exit;
