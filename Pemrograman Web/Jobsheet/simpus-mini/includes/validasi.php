<?php
// Validasi sisi server (aturannya sama dengan validasi client-side di assets/js/app.js).
require_once __DIR__ . '/helpers.php';

const KATEGORI_BUKU = ['fiksi' => 'Fiksi', 'non-fiksi' => 'Non-Fiksi', 'sains' => 'Sains'];

function validasi_buku(array $in): array
{
    $d = [
        'judul'     => trim((string) ($in['judul'] ?? '')),
        'pengarang' => trim((string) ($in['pengarang'] ?? '')),
        'isbn'      => trim((string) ($in['isbn'] ?? '')),
        'tahun'     => trim((string) ($in['tahun'] ?? '')),
        'kategori'  => trim((string) ($in['kategori'] ?? '')),
        'stok'      => trim((string) ($in['stok'] ?? '')),
    ];
    $err = [];

    if ($d['judul'] === '') {
        $err[] = 'Judul wajib diisi.';
    } elseif (panjang_teks($d['judul']) > 255) {
        $err[] = 'Judul maksimal 255 karakter.';
    }
    if ($d['pengarang'] === '') {
        $err[] = 'Pengarang wajib diisi.';
    } elseif (panjang_teks($d['pengarang']) > 255) {
        $err[] = 'Pengarang maksimal 255 karakter.';
    }
    if ($d['isbn'] !== '') {
        if (!preg_match('/^[0-9-]+$/', $d['isbn'])) {
            $err[] = 'ISBN hanya boleh berisi angka dan tanda hubung (-).';
        } elseif (!in_array(strlen(str_replace('-', '', $d['isbn'])), [10, 13], true)) {
            $err[] = 'ISBN harus terdiri dari 10 atau 13 digit.';
        }
    }
    $tahun = filter_var($d['tahun'], FILTER_VALIDATE_INT);
    if ($tahun === false || $tahun < 1900 || $tahun > tahun_ini()) {
        $err[] = 'Tahun harus di antara 1900-' . tahun_ini() . '.';
    }
    if (!array_key_exists($d['kategori'], KATEGORI_BUKU)) {
        $err[] = 'Kategori tidak valid.';
    }
    $stok = filter_var($d['stok'], FILTER_VALIDATE_INT);
    if ($stok === false || $stok < 0 || $stok > 100000) {
        $err[] = 'Stok harus berupa angka 0 atau lebih.';
    }

    return [$err, $d];
}

function validasi_anggota(array $in): array
{
    $d = [
        'nama'    => trim((string) ($in['nama'] ?? '')),
        'alamat'  => trim((string) ($in['alamat'] ?? '')),
        'telepon' => trim((string) ($in['telepon'] ?? '')),
    ];
    $err = [];

    if ($d['nama'] === '') {
        $err[] = 'Nama wajib diisi.';
    } elseif (panjang_teks($d['nama']) > 255) {
        $err[] = 'Nama maksimal 255 karakter.';
    }
    if ($d['alamat'] === '') {
        $err[] = 'Alamat wajib diisi.';
    } elseif (panjang_teks($d['alamat']) > 255) {
        $err[] = 'Alamat maksimal 255 karakter.';
    }
    if ($d['telepon'] === '') {
        $err[] = 'No. telepon wajib diisi.';
    } elseif (!preg_match('/^[0-9+\- ]{8,15}$/', $d['telepon'])) {
        $err[] = 'No. telepon hanya boleh berisi angka, +, - dan spasi (8-15 karakter).';
    }

    return [$err, $d];
}
