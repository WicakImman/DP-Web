<?php
require __DIR__ . '/../includes/auth.php';
require __DIR__ . '/../includes/koneksi.php';

const MAKS_PINJAM_AKTIF = 3;

wajib_post('tambah.php');

$anggotaId = filter_var($_POST['anggota_id'] ?? null, FILTER_VALIDATE_INT);
$bukuId    = filter_var($_POST['buku_id'] ?? null, FILTER_VALIDATE_INT);
$batas     = trim((string) ($_POST['batas_kembali'] ?? ''));
$catatan   = trim((string) ($_POST['catatan'] ?? ''));

$errors = [];
if (!$anggotaId) {
    $errors[] = 'Anggota wajib dipilih.';
}
if (!$bukuId) {
    $errors[] = 'Buku wajib dipilih.';
}
$tgl = DateTime::createFromFormat('!Y-m-d', $batas);
if (!$tgl || $tgl->format('Y-m-d') !== $batas) {
    $errors[] = 'Batas pengembalian tidak valid.';
} else {
    $hariIni = new DateTime('today');
    if ($tgl <= $hariIni) {
        $errors[] = 'Batas pengembalian harus setelah hari ini.';
    } elseif ($tgl > (clone $hariIni)->modify('+30 days')) {
        $errors[] = 'Batas pengembalian maksimal 30 hari dari hari ini.';
    }
}
if (panjang_teks($catatan) > 255) {
    $errors[] = 'Catatan maksimal 255 karakter.';
}

$old = ['anggota_id' => (string) $anggotaId, 'buku_id' => (string) $bukuId, 'batas_kembali' => $batas, 'catatan' => $catatan];
if ($errors) {
    simpan_old('peminjaman', $old);
    set_flash('error', implode(' ', $errors));
    header('Location: tambah.php');
    exit;
}

try {
    // Satu transaksi: baris buku dikunci (FOR UPDATE) supaya stok tidak bisa dipinjam dua orang sekaligus.
    $pdo->beginTransaction();

    $b = $pdo->prepare('SELECT judul, stok FROM buku WHERE id = :id FOR UPDATE');
    $b->execute(['id' => $bukuId]);
    $buku = $b->fetch();
    if (!$buku) {
        throw new RuntimeException('Buku tidak ditemukan.');
    }
    if ((int) $buku['stok'] < 1) {
        throw new RuntimeException('Stok buku "' . $buku['judul'] . '" sedang habis.');
    }

    $a = $pdo->prepare('SELECT nama FROM anggota WHERE id = :id FOR UPDATE');
    $a->execute(['id' => $anggotaId]);
    $anggota = $a->fetch();
    if (!$anggota) {
        throw new RuntimeException('Anggota tidak ditemukan.');
    }

    // Latihan 2 (Jobsheet 13): tolak peminjaman baru jika anggota masih punya keterlambatan > 14 hari
    $terlambat = $pdo->prepare(
        'SELECT COUNT(*) FROM peminjaman
         WHERE anggota_id = :a
           AND tanggal_kembali IS NULL
           AND (CURRENT_DATE - tanggal_pinjam) > 14'
    );
    $terlambat->execute(['a' => $anggotaId]);
    if ((int) $terlambat->fetchColumn() > 0) {
        throw new RuntimeException($anggota['nama'] . ' masih memiliki peminjaman terlambat lebih dari 14 hari dan tidak boleh meminjam buku baru.');
    }

    $aktif = $pdo->prepare('SELECT COUNT(*) FROM peminjaman WHERE anggota_id = :a AND tanggal_kembali IS NULL');
    $aktif->execute(['a' => $anggotaId]);
    if ((int) $aktif->fetchColumn() >= MAKS_PINJAM_AKTIF) {
        throw new RuntimeException($anggota['nama'] . ' sudah meminjam ' . MAKS_PINJAM_AKTIF . ' buku dan belum mengembalikan.');
    }

    $dobel = $pdo->prepare('SELECT 1 FROM peminjaman WHERE anggota_id = :a AND buku_id = :b AND tanggal_kembali IS NULL');
    $dobel->execute(['a' => $anggotaId, 'b' => $bukuId]);
    if ($dobel->fetchColumn()) {
        throw new RuntimeException($anggota['nama'] . ' masih meminjam buku yang sama.');
    }

    $pdo->prepare(
        'INSERT INTO peminjaman (buku_id, anggota_id, batas_kembali, catatan) VALUES (:b, :a, :batas, :catatan)'
    )->execute(['b' => $bukuId, 'a' => $anggotaId, 'batas' => $batas, 'catatan' => $catatan === '' ? null : $catatan]);

    $pdo->prepare('UPDATE buku SET stok = stok - 1 WHERE id = :id')->execute(['id' => $bukuId]);

    $pdo->commit();
    set_flash('success', 'Peminjaman "' . $buku['judul'] . '" oleh ' . $anggota['nama'] . ' berhasil dicatat.');
    header('Location: list.php');
    exit;
} catch (RuntimeException $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    simpan_old('peminjaman', $old);
    set_flash('error', $e->getMessage());
} catch (PDOException $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    error_log('[SIMPUS] Gagal mencatat peminjaman: ' . $e->getMessage());
    simpan_old('peminjaman', $old);
    set_flash('error', 'Terjadi kesalahan database, peminjaman dibatalkan.');
}

header('Location: tambah.php');
exit;
