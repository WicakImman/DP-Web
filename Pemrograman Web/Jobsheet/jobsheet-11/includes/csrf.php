<?php
// Perlindungan CSRF: setiap form POST membawa token rahasia per-sesi yang diperiksa di server.

function csrf_token(): string
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . csrf_token() . '">';
}

// Dipanggil di awal setiap proses_*.php dan hapus.php, sebelum menyentuh database.
// Token kosong ditolak lebih dulu, supaya sesi yang belum punya token tidak lolos hanya karena
// "kosong sama dengan kosong".
function csrf_verify(): void
{
    $token = $_POST['csrf_token'] ?? '';
    $sesi  = $_SESSION['csrf_token'] ?? '';

    if (!is_string($token) || $token === '' || $sesi === '' || !hash_equals($sesi, $token)) {
        http_response_code(403);
        die('Permintaan ditolak: token CSRF tidak valid atau kedaluwarsa.');
    }
}
