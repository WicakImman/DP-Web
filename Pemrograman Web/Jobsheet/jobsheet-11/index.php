<?php
$page_title = "Beranda";
include __DIR__ . '/includes/header.php';
require __DIR__ . '/includes/koneksi.php';

$totalBuku = $pdo->query("SELECT COUNT(*) FROM buku")->fetchColumn();
$totalAnggota = $pdo->query("SELECT COUNT(*) FROM anggota")->fetchColumn();
?>

    <section>
      <h2>Selamat Datang</h2>
      <p>SIMPUS-Mini adalah sistem informasi sederhana untuk mengelola data buku dan anggota perpustakaan.</p>
    </section>

    <section>
      <h2>Ringkasan</h2>
      <article>
        <h3>Total Buku</h3>
        <p><?php echo $totalBuku; ?></p>
      </article>
      <article>
        <h3>Total Anggota</h3>
        <p><?php echo $totalAnggota; ?></p>
      </article>
      <article>
        <h3>Sedang Dipinjam</h3>
        <p>0</p>
      </article>
    </section>

    <?php if ($sudahLogin): ?>
    <section>
      <h2>Reset Data</h2>
      <form method="post" action="reset_data.php"
            data-konfirmasi="Hapus semua data buku dan anggota? Tindakan ini tidak dapat dibatalkan.">
        <?php echo csrf_field(); ?>
        <button type="submit">Reset Data</button>
      </form>
    </section>
    <?php endif; ?>

<?php include __DIR__ . '/includes/footer.php'; ?>
