<?php
// Query pencarian + pembuat HTML baris tabel. Dipakai oleh halaman list (render awal)
// dan oleh endpoint AJAX (?ajax=1) yang dipanggil fetch() dari assets/js/app.js.
require_once __DIR__ . '/validasi.php';

const PER_HALAMAN = 5;

function hitung_halaman(int $total, int $page): array
{
    $totalHal = max(1, (int) ceil($total / PER_HALAMAN));
    $page     = min(max(1, $page), $totalHal);
    return [$page, $totalHal, ($page - 1) * PER_HALAMAN];
}

function pola_like(string $kata): string
{
    return '%' . addcslashes($kata, '%_\\') . '%';
}

function jalankan_halaman(PDO $pdo, string $dari, string $where, array $param, string $kolom, string $urut, int $page): array
{
    $hitung = $pdo->prepare("SELECT COUNT(*) FROM $dari $where");
    $hitung->execute($param);
    $total = (int) $hitung->fetchColumn();

    [$page, $totalHal, $offset] = hitung_halaman($total, $page);

    $stmt = $pdo->prepare("SELECT $kolom FROM $dari $where ORDER BY $urut LIMIT :limit OFFSET :offset");
    foreach ($param as $k => $v) {
        $stmt->bindValue(':' . $k, $v);
    }
    $stmt->bindValue(':limit', PER_HALAMAN, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();

    return ['rows' => $stmt->fetchAll(), 'total' => $total, 'page' => $page, 'pages' => $totalHal];
}

function cari_buku(PDO $pdo, string $kw, string $kategori, int $page): array
{
    $where = [];
    $p = [];
    if ($kw !== '') {
        $where[] = "(judul ILIKE :k1 OR pengarang ILIKE :k2 OR COALESCE(isbn, '') ILIKE :k3)";
        $p += ['k1' => pola_like($kw), 'k2' => pola_like($kw), 'k3' => pola_like($kw)];
    }
    if (array_key_exists($kategori, KATEGORI_BUKU)) {
        $where[] = 'kategori = :kat';
        $p['kat'] = $kategori;
    }
    $w = $where ? 'WHERE ' . implode(' AND ', $where) : '';
    return jalankan_halaman($pdo, 'buku', $w, $p, '*', 'id DESC', $page);
}

function cari_anggota(PDO $pdo, string $kw, int $page): array
{
    $w = '';
    $p = [];
    if ($kw !== '') {
        $w = 'WHERE nama ILIKE :k1 OR no_anggota ILIKE :k2 OR COALESCE(alamat, \'\') ILIKE :k3';
        $p = ['k1' => pola_like($kw), 'k2' => pola_like($kw), 'k3' => pola_like($kw)];
    }
    return jalankan_halaman($pdo, 'anggota', $w, $p, '*', 'id DESC', $page);
}

const SQL_STATUS_PINJAM = "CASE WHEN p.tanggal_kembali IS NOT NULL THEN 'kembali'
                                WHEN p.batas_kembali < CURRENT_DATE THEN 'terlambat'
                                ELSE 'dipinjam' END";

function cari_peminjaman(PDO $pdo, string $kw, string $status, int $page): array
{
    $dari  = 'peminjaman p JOIN anggota a ON a.id = p.anggota_id JOIN buku b ON b.id = p.buku_id';
    $where = [];
    $p = [];
    if ($kw !== '') {
        $where[] = '(a.nama ILIKE :k1 OR b.judul ILIKE :k2 OR a.no_anggota ILIKE :k3)';
        $p += ['k1' => pola_like($kw), 'k2' => pola_like($kw), 'k3' => pola_like($kw)];
    }
    if ($status === 'aktif') {
        $where[] = 'p.tanggal_kembali IS NULL';
    } elseif ($status === 'terlambat') {
        $where[] = 'p.tanggal_kembali IS NULL AND p.batas_kembali < CURRENT_DATE';
    } elseif ($status === 'kembali') {
        $where[] = 'p.tanggal_kembali IS NOT NULL';
    }
    $w = $where ? 'WHERE ' . implode(' AND ', $where) : '';
    $kolom = 'p.*, a.nama, a.no_anggota, b.judul, ' . SQL_STATUS_PINJAM . ' AS status';
    return jalankan_halaman($pdo, $dari, $w, $p, $kolom, '(p.tanggal_kembali IS NULL) DESC, p.batas_kembali ASC, p.id DESC', $page);
}

// ---------- HTML ----------
function baris_kosong(int $kolom, string $pesan): string
{
    return '<tr class="kosong"><td colspan="' . $kolom . '">' . e($pesan) . '</td></tr>';
}

function badge(string $teks, string $jenis): string
{
    return '<span class="badge badge-' . e($jenis) . '">' . e($teks) . '</span>';
}

function form_hapus(string $aksi, int $id, string $pesan): string
{
    return '<form class="form-hapus" method="post" action="' . e($aksi) . '"'
         . ' data-konfirmasi="' . e($pesan) . '" data-judul="Konfirmasi Hapus" data-tombol="Ya, Hapus" data-bahaya>'
         . csrf_field() . '<input type="hidden" name="id" value="' . $id . '">'
         . '<button type="submit" class="btn btn-sm btn-danger">Hapus</button></form>';
}

function baris_buku(array $rows, bool $login, bool $admin, bool $adaFilter): string
{
    $kolom = $login ? 8 : 7;
    if (!$rows) {
        return baris_kosong($kolom, $adaFilter ? 'Tidak ada buku yang cocok dengan pencarian.' : 'Belum ada data buku. Silakan tambah lewat menu "Tambah Buku".');
    }
    $html = '';
    foreach ($rows as $b) {
        $stok = (int) $b['stok'];
        $badgeStok = $stok === 0 ? badge('Habis', 'bahaya') : ($stok <= 1 ? badge($stok . ' (menipis)', 'peringatan') : badge((string) $stok, 'sukses'));
        $html .= '<tr><td data-label="Judul"><strong>' . e($b['judul']) . '</strong></td>'
              . '<td data-label="Pengarang">' . e($b['pengarang']) . '</td>'
              . '<td data-label="ISBN">' . ($b['isbn'] ? e($b['isbn']) : '<span class="muted">-</span>') . '</td>'
              . '<td data-label="Kategori">' . ($b['kategori'] ? badge(KATEGORI_BUKU[$b['kategori']] ?? $b['kategori'], 'info') : '-') . '</td>'
              . '<td data-label="Tahun">' . (int) $b['tahun'] . '</td>'
              . '<td data-label="Stok">' . $badgeStok . '</td>'
              . '<td data-label="Ditambahkan" class="hide-sm">' . ($b['tanggal_ditambahkan'] ? e(date('d/m/Y', strtotime($b['tanggal_ditambahkan']))) : '-') . '</td>';
        if ($login) {
            $html .= '<td data-label="Aksi" class="aksi"><a class="btn btn-sm btn-warning" href="edit.php?id=' . (int) $b['id'] . '">Edit</a>'
                  . ($admin ? form_hapus('hapus.php', (int) $b['id'], 'Hapus buku "' . $b['judul'] . '"? Tindakan ini tidak dapat dibatalkan.') : '')
                  . '</td>';
        }
        $html .= "</tr>\n";
    }
    return $html;
}

function baris_anggota(array $rows, bool $admin, bool $adaFilter): string
{
    if (!$rows) {
        return baris_kosong(5, $adaFilter ? 'Tidak ada anggota yang cocok dengan pencarian.' : 'Belum ada data anggota. Silakan tambah lewat menu "Tambah Anggota".');
    }
    $html = '';
    foreach ($rows as $a) {
        $html .= '<tr><td data-label="No. Anggota">' . badge($a['no_anggota'], 'info') . '</td>'
              . '<td data-label="Nama"><strong>' . e($a['nama']) . '</strong></td>'
              . '<td data-label="Alamat">' . e($a['alamat']) . '</td>'
              . '<td data-label="No. Telepon">' . e($a['no_hp']) . '</td>'
              . '<td data-label="Aksi" class="aksi"><a class="btn btn-sm btn-warning" href="edit.php?id=' . (int) $a['id'] . '">Edit</a>'
              . ($admin ? form_hapus('hapus.php', (int) $a['id'], 'Hapus anggota "' . $a['nama'] . '"? Tindakan ini tidak dapat dibatalkan.') : '')
              . "</td></tr>\n";
    }
    return $html;
}

function label_status(string $status): string
{
    return match ($status) {
        'terlambat' => badge('Terlambat', 'bahaya'),
        'kembali'   => badge('Dikembalikan', 'sukses'),
        default     => badge('Dipinjam', 'info'),
    };
}

function fmt_tgl(?string $tgl): string
{
    return $tgl ? date('d/m/Y', strtotime($tgl)) : '-';
}

function baris_peminjaman(array $rows, bool $adaFilter): string
{
    if (!$rows) {
        return baris_kosong(7, $adaFilter ? 'Tidak ada peminjaman yang cocok.' : 'Belum ada transaksi peminjaman. Mulai lewat menu "Pinjam Buku".');
    }
    $html = '';
    foreach ($rows as $r) {
        $aksi = $r['tanggal_kembali'] === null
            ? '<form class="form-kembali" method="post" action="kembali.php"'
              . ' data-konfirmasi="' . e('Tandai buku "' . $r['judul'] . '" dari ' . $r['nama'] . ' sudah dikembalikan?') . '"'
              . ' data-judul="Konfirmasi Pengembalian" data-tombol="Ya, Kembalikan">'
              . csrf_field() . '<input type="hidden" name="id" value="' . (int) $r['id'] . '">'
              . '<button type="submit" class="btn btn-sm btn-primary">Kembalikan</button></form>'
            : '<span class="muted">Selesai ' . e(fmt_tgl($r['tanggal_kembali'])) . '</span>';
        $html .= '<tr><td data-label="Anggota"><strong>' . e($r['nama']) . '</strong><br><small class="muted">' . e($r['no_anggota']) . '</small></td>'
              . '<td data-label="Buku">' . e($r['judul']) . '</td>'
              . '<td data-label="Tgl Pinjam">' . e(fmt_tgl($r['tanggal_pinjam'])) . '</td>'
              . '<td data-label="Batas Kembali">' . e(fmt_tgl($r['batas_kembali'])) . '</td>'
              . '<td data-label="Status">' . label_status($r['status']) . '</td>'
              . '<td data-label="Catatan" class="hide-sm">' . ($r['catatan'] ? e($r['catatan']) : '<span class="muted">-</span>') . '</td>'
              . '<td data-label="Aksi" class="aksi">' . $aksi . "</td></tr>\n";
    }
    return $html;
}

function html_pagination(int $page, int $pages, array $param): string
{
    if ($pages <= 1) {
        return '';
    }
    $param = array_filter($param, fn($v) => $v !== '' && $v !== null);
    $html = '';
    for ($i = 1; $i <= $pages; $i++) {
        $url = 'list.php?' . http_build_query($param + ['page' => $i]);
        $html .= '<a href="' . e($url) . '"' . ($i === $page ? ' class="active" aria-current="page"' : '') . '>' . $i . '</a>';
    }
    return $html;
}

function teks_info(array $hasil, string $satuan): string
{
    if ($hasil['total'] === 0) {
        return 'Tidak ada ' . $satuan . ' ditemukan.';
    }
    $awal  = ($hasil['page'] - 1) * PER_HALAMAN + 1;
    $akhir = $awal + count($hasil['rows']) - 1;
    return "Menampilkan $awal-$akhir dari {$hasil['total']} $satuan";
}
