<?php
require_once __DIR__ . '/../includes/helpers.php';
mulai_sesi();

if (isset($_SESSION['user_id'])) {
    header('Location: ../index.php');
    exit;
}

$page_title = 'Login';
include __DIR__ . '/../includes/header.php';
?>
    <section class="card card-auth">
      <h2>Login Petugas</h2>
      <p class="muted">Masuk untuk mengelola buku, anggota, dan peminjaman.</p>

      <form id="form-login" class="form-stack" method="post" action="proses_login.php" novalidate data-validate>
        <?php echo csrf_field(); ?>
        <div class="field">
          <label for="username">Username</label>
          <input type="text" id="username" name="username" autocomplete="username" required>
        </div>
        <div class="field">
          <label for="password">Password</label>
          <input type="password" id="password" name="password" autocomplete="current-password" required>
        </div>
        <div class="ingat-saya">
          <input type="checkbox" id="ingat" name="ingat" value="1">
          <label for="ingat">Ingat saya selama 30 hari</label>
        </div>
        <button type="submit" class="btn btn-primary btn-block">Masuk</button>
      </form>

      <p class="muted center">Belum punya akun? <a href="register.php">Daftar di sini</a></p>
    </section>
<?php include __DIR__ . '/../includes/footer.php'; ?>
