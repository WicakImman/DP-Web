<?php
// Pemisahan kredensial dari kode sumber (includes/koneksi.php).
// Prioritas konfigurasi:
// 1. Environment variable (DB_HOST, DB_PORT, DB_NAME, DB_USER, DB_PASS, DB_SSLMODE)
// 2. File lokal includes/config.local.php (diabaikan oleh .gitignore)
// 3. Nilai cadangan (fallback) untuk pengembangan lokal
// JANGAN menuliskan kredensial produksi asli langsung di file ini.

$lokalFile = __DIR__ . '/config.local.php';
$lokal = is_file($lokalFile) ? require $lokalFile : [];

return [
    'db_host'    => getenv('DB_HOST')    ?: ($lokal['host'] ?? 'localhost'),
    'db_port'    => getenv('DB_PORT')    ?: ($lokal['port'] ?? '5432'),
    'db_name'    => getenv('DB_NAME')    ?: ($lokal['db']   ?? 'simpus_mini'),
    'db_user'    => getenv('DB_USER')    ?: ($lokal['user'] ?? 'postgres'),
    'db_pass'    => getenv('DB_PASS')    ?: ($lokal['pass'] ?? 'postgres'),
    'db_sslmode' => getenv('DB_SSLMODE') ?: 'prefer',
];
