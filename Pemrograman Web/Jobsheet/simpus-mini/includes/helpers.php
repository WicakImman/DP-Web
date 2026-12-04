<?php
// Fungsi bantu umum: sesi, escape output, flash message, CSRF, JSON.

function mulai_sesi(): void
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    require_once __DIR__ . '/remember.php';
    coba_login_cookie();
}

function e($nilai): string
{
    return htmlspecialchars((string) $nilai, ENT_QUOTES, 'UTF-8');
}

function tahun_ini(): int
{
    return (int) date('Y');
}

// ---- Flash message (satu kali tampil, lalu diubah JS menjadi toast) ----
function set_flash(string $type, string $pesan): void
{
    $_SESSION['flash'] = ['type' => $type, 'pesan' => $pesan];
}

function ambil_flash(): ?array
{
    $flash = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $flash;
}

function tampil_flash(?array $flash): void
{
    if (!$flash) {
        return;
    }
    $type = $flash['type'] === 'success' ? 'success' : 'error';
    echo '<p class="flash flash-' . $type . '" role="status" data-toast="' . $type . '">' . e($flash['pesan']) . "</p>\n";
}

// ---- Menyimpan input lama supaya form tidak kosong lagi saat validasi server gagal ----
function simpan_old(string $kunci, array $data): void
{
    $_SESSION['old'][$kunci] = $data;
}

function ambil_old(string $kunci): ?array
{
    $data = $_SESSION['old'][$kunci] ?? null;
    unset($_SESSION['old'][$kunci]);
    return $data;
}

// ---- CSRF: setiap form POST membawa token yang dicek di server ----
function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">';
}

// Dipanggil di awal skrip proses: hanya terima POST + token CSRF valid.
function wajib_post(string $kembali): void
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        header('Location: ' . $kembali);
        exit;
    }
    $token = $_POST['csrf'] ?? '';
    if (!is_string($token) || !hash_equals($_SESSION['csrf'] ?? '', $token)) {
        set_flash('error', 'Sesi formulir kedaluwarsa. Silakan coba lagi.');
        header('Location: ' . $kembali);
        exit;
    }
}

function kirim_json(array $data, int $status = 200): void
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-store');
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

// Panjang teks dalam karakter (bukan byte). Tidak bergantung pada ekstensi mbstring.
function panjang_teks(string $teks): int
{
    return function_exists('mb_strlen') ? mb_strlen($teks) : (int) preg_match_all('/./us', $teks);
}
