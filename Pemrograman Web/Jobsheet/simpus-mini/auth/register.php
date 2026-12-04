<?php
require_once __DIR__ . '/../includes/helpers.php';
mulai_sesi();

if (isset($_SESSION['user_id'])) {
    header('Location: ../index.php');
    exit;
}

$page_title = 'Registrasi Petugas';
include __DIR__ . '/../includes/header.php';
?>
    <section class="card card-auth">
      <h2>Registrasi Petugas</h2>
      <p class="muted">Akun baru otomatis berperan sebagai petugas.</p>

      <form id="form-register" class="form-stack" method="post" action="proses_register.php" novalidate data-validate>
        <?php echo csrf_field(); ?>
        <div class="field">
          <label for="nama">Nama</label>
          <input type="text" id="nama" name="nama" maxlength="255" required>
        </div>
        <div class="field">
          <label for="username">Username</label>
          <input type="text" id="username" name="username" maxlength="50" autocomplete="username" required>
        </div>
        <div class="field">
          <label for="password">Password</label>
          <input type="password" id="password" name="password" minlength="6" autocomplete="new-password" required>
          <small class="hint">Minimal 6 karakter.</small>
        </div>
        <button type="submit" class="btn btn-primary btn-block">Daftar</button>
      </form>

      <p class="muted center">Sudah punya akun? <a href="login.php">Login di sini</a></p>
    </section>
<?php include __DIR__ . '/../includes/footer.php'; ?>
