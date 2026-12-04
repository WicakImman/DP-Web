<?php
require __DIR__ . '/../includes/auth.php';
require __DIR__ . '/../includes/koneksi.php';
require_once __DIR__ . '/../includes/validasi.php';

wajib_post('tambah.php');

[$errors, $d] = validasi_anggota($_POST);
if ($errors) {
    simpan_old('anggota', $d);
    set_flash('error', implode(' ', $errors));
    header('Location: tambah.php');
    exit;
}

// Nomor terbesar + 1 (bukan COUNT) supaya tidak bentrok setelah ada anggota yang dihapus.
// Kalau dua orang menyimpan bersamaan, UNIQUE(no_anggota) menolak salah satunya -> dicoba ulang.
for ($coba = 1; $coba <= 3; $coba++) {
    $terakhir = (int) $pdo->query(
        "SELECT COALESCE(MAX(CAST(SUBSTRING(no_anggota FROM 2) AS INTEGER)), 0)
         FROM anggota WHERE no_anggota ~ '^A[0-9]+$'"
    )->fetchColumn();
    $noAnggota = 'A' . str_pad((string) ($terakhir + 1), 3, '0', STR_PAD_LEFT);

    try {
        $stmt = $pdo->prepare(
            'INSERT INTO anggota (nama, no_anggota, alamat, no_hp) VALUES (:nama, :no_anggota, :alamat, :no_hp)'
        );
        $stmt->execute(['nama' => $d['nama'], 'no_anggota' => $noAnggota, 'alamat' => $d['alamat'], 'no_hp' => $d['telepon']]);
        set_flash('success', 'Anggota ' . $d['nama'] . ' berhasil ditambahkan dengan nomor ' . $noAnggota . '.');
        header('Location: list.php');
        exit;
    } catch (PDOException $e) {
        if ($e->getCode() !== '23505') { // bukan bentrok UNIQUE
            throw $e;
        }
    }
}

simpan_old('anggota', $d);
set_flash('error', 'Gagal membuat nomor anggota, silakan coba lagi.');
header('Location: tambah.php');
exit;
