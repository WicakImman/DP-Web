<?php
require_once __DIR__ . '/../includes/helpers.php';
mulai_sesi();
require __DIR__ . '/../includes/koneksi.php';

wajib_post('register.php');

$nama     = trim($_POST['nama'] ?? '');
$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';

$errors = [];

if ($nama === '') {
    $errors[] = "Nama wajib diisi.";
} elseif (panjang_teks($nama) > 255) {
    $errors[] = "Nama maksimal 255 karakter.";
}
if ($username === '') {
    $errors[] = "Username wajib diisi.";
} elseif (panjang_teks($username) > 50) {
    $errors[] = "Username maksimal 50 karakter.";
}
if (strlen($password) < 6) {
    $errors[] = "Password minimal 6 karakter.";
}

if (!empty($errors)) {
    set_flash('error', implode(' ', $errors));
    header('Location: register.php');
    exit;
}

$cek = $pdo->prepare("SELECT id FROM users WHERE username = :username");
$cek->execute(['username' => $username]);
if ($cek->fetch()) {
    set_flash('error', 'Username sudah digunakan.');
    header('Location: register.php');
    exit;
}

try {
    $stmt = $pdo->prepare(
        "INSERT INTO users (nama, username, password, role) VALUES (:nama, :username, :password, 'petugas')"
    );
    $stmt->execute([
        'nama'     => $nama,
        'username' => $username,
        'password' => password_hash($password, PASSWORD_DEFAULT),
    ]);
} catch (PDOException $e) {
    set_flash('error', 'Username sudah digunakan.');
    header('Location: register.php');
    exit;
}

set_flash('success', 'Registrasi berhasil. Silakan login.');
header('Location: login.php');
exit;
