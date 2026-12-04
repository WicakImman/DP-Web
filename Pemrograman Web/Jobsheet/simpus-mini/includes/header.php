<?php
require_once __DIR__ . '/helpers.php';
mulai_sesi();
$sudahLogin  = isset($_SESSION['user_id']);
$adalahAdmin = ($_SESSION['role'] ?? '') === 'admin';

$__jobsheetRoot = dirname(__DIR__);
$__scriptDir = dirname($_SERVER['SCRIPT_FILENAME']);
$__rel = ltrim(str_replace('\\', '/', substr($__scriptDir, strlen($__jobsheetRoot))), '/');
$base = $__rel === '' ? '' : str_repeat('../', substr_count($__rel, '/') + 1);
$judul = $page_title ?? '';
$aktif = $nav_active ?? $judul;

// [label, tujuan, perlu login, ikon]
$menu = [
    ['Beranda',        'index.php',                false, 'home'],
    ['Daftar Buku',    'buku/list.php',            false, 'book'],
    ['Peminjaman',     'peminjaman/list.php',      true,  'swap'],
    ['Pinjam Buku',    'peminjaman/tambah.php',    true,  'plus'],
    ['Tambah Buku',    'buku/tambah.php',          true,  'bookplus'],
    ['Daftar Anggota', 'anggota/list.php',         true,  'users'],
    ['Tambah Anggota', 'anggota/tambah.php',       true,  'userplus'],
];

// Ikon garis 24x24 (inline SVG, mengikuti warna teks lewat currentColor)
function ikon(string $nama): string
{
    $path = [
        'home'     => '<path d="M3 11.5 12 4l9 7.5"/><path d="M5.5 10v10h13V10"/><path d="M10 20v-6h4v6"/>',
        'book'     => '<path d="M5 4h11a3 3 0 0 1 3 3v13H8a3 3 0 0 1-3-3z"/><path d="M5 17a3 3 0 0 1 3-3h11"/>',
        'swap'     => '<path d="M4 8h14l-3-3"/><path d="M20 16H6l3 3"/>',
        'plus'     => '<circle cx="12" cy="12" r="8.5"/><path d="M12 8v8M8 12h8"/>',
        'bookplus' => '<path d="M5 4h9a3 3 0 0 1 3 3v6"/><path d="M5 4v13a3 3 0 0 0 3 3h5"/><path d="M18 16v6M15 19h6"/>',
        'users'    => '<circle cx="9" cy="8" r="3.2"/><path d="M3 20c0-3.5 2.7-6 6-6s6 2.5 6 6"/><path d="M16 5a3 3 0 0 1 0 6M18.5 14.5c1.6.8 2.5 2.7 2.5 5.5"/>',
        'userplus' => '<circle cx="10" cy="8" r="3.2"/><path d="M4 20c0-3.5 2.7-6 6-6s6 2.5 6 6"/><path d="M19 8v6M16 11h6"/>',
        'login'    => '<path d="M14 4h5v16h-5"/><path d="M4 12h10M10 8l4 4-4 4"/>',
        'chevron'  => '<path d="m9 6 6 6-6 6"/>',
    ][$nama] ?? '';
    return '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false">' . $path . '</svg>';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="color-scheme" content="dark">
  <title>SIMPUS-Mini<?php echo $judul !== '' ? ' - ' . e($judul) : ''; ?></title>
  <link rel="stylesheet" href="<?php echo $base; ?>assets/css/style-mobile-first.css">
</head>
<body>
<a class="skip-link" href="#konten">Lewati ke konten</a>

<header class="site-header" id="sidebar">
    <div class="brand">
        <span class="brand-mini" aria-hidden="true">S</span>
        <h1>
            <a class="brand-link" href="<?php echo $base; ?>index.php" aria-label="SIMPUS-Mini, ke beranda">
                <span class="brand-kicker" aria-hidden="true">Library Terminal</span>
                <span class="brand-line" aria-hidden="true">SIMPUS</span>
                <span class="brand-line brand-outline" aria-hidden="true">M<span class="brand-notch">I</span>NI</span>
                                <span class="brand-line" aria-hidden="true">Andreas</span>
            </a>
        </h1>
    </div>
    <button type="button" id="nav-toggle-btn" class="nav-toggle-label" aria-label="Buka menu" aria-expanded="false" aria-controls="menu-utama">&#9776;</button>
    <nav id="menu-utama" aria-label="Menu utama">
        <ul>
            <?php foreach ($menu as [$label, $tujuan, $perluLogin, $namaIkon]): ?>
                <?php if ($perluLogin && !$sudahLogin) { continue; } ?>
                <li>
                    <a href="<?php echo $base . $tujuan; ?>" title="<?php echo e($label); ?>"<?php echo $aktif === $label ? ' class="active" aria-current="page"' : ''; ?>>
                        <span class="nav-ikon" aria-hidden="true"><?php echo ikon($namaIkon); ?></span>
                        <span class="nav-label"><?php echo e($label); ?></span>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
    </nav>
    <div class="auth-status">
        <?php if ($sudahLogin): ?>
            <span class="user-avatar" aria-hidden="true"><?php echo e(strtoupper(substr($_SESSION['nama'], 0, 1))); ?></span>
            <span class="user-chip"><span class="user-nama"><?php echo e($_SESSION['nama']); ?></span><small><?php echo e($_SESSION['role']); ?></small></span>
            <a class="btn btn-sm btn-ghost-light" href="<?php echo $base; ?>auth/logout.php">Logout</a>
        <?php else: ?>
            <a class="user-avatar" href="<?php echo $base; ?>auth/login.php" tabindex="-1" aria-hidden="true"><?php echo ikon('login'); ?></a>
            <a class="btn btn-sm btn-light" href="<?php echo $base; ?>auth/login.php">Login</a>
        <?php endif; ?>
    </div>
    <button type="button" id="sidebar-toggle" class="sidebar-toggle" aria-label="Lebarkan sidebar" aria-expanded="false" aria-controls="menu-utama"><?php echo ikon('chevron'); ?></button>
</header>

<main id="konten">
<?php tampil_flash(ambil_flash()); ?>