<?php
// Koneksi PDO PostgreSQL membaca konfigurasi dari includes/config.php
// (environment variable > config.local.php > fallback lokal).
$config = require __DIR__ . '/config.php';

try {
    $pdo = new PDO(
        "pgsql:host={$config['db_host']};port={$config['db_port']};dbname={$config['db_name']};sslmode={$config['db_sslmode']}",
        $config['db_user'],
        $config['db_pass'],
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );
} catch (PDOException $e) {
    if (!empty($koneksi_lunak)) {
        $pdo = null;
        return;
    }
    error_log('[SIMPUS] Koneksi database gagal: ' . $e->getMessage());
    http_response_code(500);
    die('Koneksi database tidak tersedia. Silakan coba kembali.');
}
