<?php
require __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/csrf.php';
require __DIR__ . '/../includes/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: tambah.php');
    exit;
}

csrf_verify();

$anggotaId = filter_var($_POST['anggota_id'] ?? null, FILTER_VALIDATE_INT);
$bukuId    = filter_var($_POST['buku_id'] ?? null, FILTER_VALIDATE_INT);

if (!$anggotaId || !$bukuId) {
    $_SESSION['flash'] = ['type' => 'error', 'pesan' => 'Anggota dan buku wajib dipilih.'];
    header('Location: tambah.php');
    exit;
}

try {
    $pdo->beginTransaction();

    // Pastikan anggota benar-benar ada di database
    $cekAnggota = $pdo->prepare("SELECT id FROM anggota WHERE id = :id");
    $cekAnggota->execute(['id' => $anggotaId]);
    if (!$cekAnggota->fetch()) {
        throw new RuntimeException('Data anggota tidak ditemukan.');
    }

    // Latihan 1: tolak peminjaman baru jika anggota masih punya transaksi aktif terlambat > 14 hari
    $cekTerlambat = $pdo->prepare(
        "SELECT COUNT(*) FROM peminjaman
         WHERE anggota_id = :anggota_id
           AND status = 'dipinjam'
           AND (CURRENT_DATE - tanggal_pinjam) > 14"
    );
    $cekTerlambat->execute(['anggota_id' => $anggotaId]);
    if ((int) $cekTerlambat->fetchColumn() > 0) {
        throw new RuntimeException(
            'Anggota masih memiliki peminjaman terlambat lebih dari 14 hari dan tidak boleh meminjam buku baru.'
        );
    }

    // Kunci baris buku dengan FOR UPDATE untuk mencegah race condition stok
    $cekBuku = $pdo->prepare("SELECT stok FROM buku WHERE id = :id FOR UPDATE");
    $cekBuku->execute(['id' => $bukuId]);
    $buku = $cekBuku->fetch(PDO::FETCH_ASSOC);

    if (!$buku || (int) $buku['stok'] < 1) {
        throw new RuntimeException('Stok buku tidak tersedia.');
    }

    // Catat transaksi peminjaman baru (termasuk jatuh tempo +14 hari — Latihan 2)
    $insert = $pdo->prepare(
        "INSERT INTO peminjaman (buku_id, anggota_id, tanggal_pinjam, tanggal_jatuh_tempo, status)
         VALUES (:buku_id, :anggota_id, CURRENT_DATE, (CURRENT_DATE + INTERVAL '14 days')::date, 'dipinjam')"
    );
    $insert->execute(['buku_id' => $bukuId, 'anggota_id' => $anggotaId]);

    // Kurangi stok buku sebanyak 1
    $update = $pdo->prepare("UPDATE buku SET stok = stok - 1 WHERE id = :id");
    $update->execute(['id' => $bukuId]);

    $pdo->commit();

    $_SESSION['flash'] = ['type' => 'success', 'pesan' => 'Peminjaman berhasil dicatat.'];
    header('Location: ../index.php');
    exit;
} catch (RuntimeException $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    $_SESSION['flash'] = ['type' => 'error', 'pesan' => 'Gagal mencatat peminjaman: ' . $e->getMessage()];
    header('Location: tambah.php');
    exit;
} catch (Exception $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    error_log('[SIMPUS] Gagal mencatat peminjaman: ' . $e->getMessage());
    $_SESSION['flash'] = ['type' => 'error', 'pesan' => 'Terjadi kesalahan sistem saat mencatat peminjaman.'];
    header('Location: tambah.php');
    exit;
}
