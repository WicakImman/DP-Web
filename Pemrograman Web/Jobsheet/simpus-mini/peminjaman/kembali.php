<?php
require __DIR__ . '/../includes/auth.php';
require __DIR__ . '/../includes/koneksi.php';

wajib_post('list.php');

$id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);

if ($id) {
    try {
        $pdo->beginTransaction();

        // "AND tanggal_kembali IS NULL" mencegah stok bertambah dua kali kalau tombol ditekan ulang
        $stmt = $pdo->prepare(
            'UPDATE peminjaman SET tanggal_kembali = CURRENT_DATE
             WHERE id = :id AND tanggal_kembali IS NULL RETURNING buku_id'
        );
        $stmt->execute(['id' => $id]);
        $bukuId = $stmt->fetchColumn();

        if ($bukuId === false) {
            $pdo->rollBack();
            set_flash('error', 'Transaksi tidak ditemukan atau sudah dikembalikan.');
        } else {
            $pdo->prepare('UPDATE buku SET stok = stok + 1 WHERE id = :id')->execute(['id' => $bukuId]);
            $pdo->commit();
            set_flash('success', 'Buku berhasil dikembalikan, stok bertambah 1.');
        }
    } catch (PDOException $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        set_flash('error', 'Gagal memproses pengembalian.');
    }
}

header('Location: list.php');
exit;
