<?php
// modules/auth/register.php - Registrasi pengguna (Praktikum 11)

if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/../../config/Database.php';
require_once __DIR__ . '/../../config/Auth.php';

if (Auth::check()) {
    header('Location: ./app.php?page=dashboard');
    exit;
}

$pesan = '';
$sukses = false;

if (isset($_POST['submit_register'])) {
    $nama       = trim($_POST['nama'] ?? '');
    $email      = trim($_POST['email'] ?? '');
    $password   = $_POST['password'] ?? '';
    $konfirmasi = $_POST['konfirmasi'] ?? '';

    if ($nama === '') {
        $pesan = 'Nama wajib diisi.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $pesan = 'Format email tidak valid.';
    } elseif (strlen($password) < 8) {
        $pesan = 'Password minimal 8 karakter.';
    } elseif ($password !== $konfirmasi) {
        $pesan = 'Konfirmasi password tidak sama.';
    } else {
        $db = new Database();
        if ($db->findUserByEmail($email)) {
            $pesan = 'Email sudah terdaftar.';
        } else {
            $hash   = password_hash($password, PASSWORD_DEFAULT);
            $sukses = $db->registerUser($nama, $email, $hash);
            $pesan  = $sukses ? 'Registrasi berhasil. Silakan login.' : 'Registrasi gagal.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi | Toko Barang</title>
    <link href="./assets/style.css" rel="stylesheet" type="text/css">
</head>
<body class="login-page">
<div class="login-wrapper">
    <div class="login-card">
        <div class="login-header">
            <span class="login-icon">🛒</span>
            <h2>Registrasi</h2>
        </div>

        <?php if ($pesan): ?>
        <div class="alert <?= $sukses ? 'alert-success' : 'alert-error alert-danger'; ?>">
            <?= htmlspecialchars($pesan, ENT_QUOTES, 'UTF-8'); ?>
        </div>
        <?php endif; ?>

        <form method="POST" action="./app.php?page=register">
            <div class="form-group">
                <label>Nama</label>
                <input type="text" name="nama" class="form-control"
                       value="<?= htmlspecialchars($_POST['nama'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" required>
            </div>
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" class="form-control"
                       value="<?= htmlspecialchars($_POST['email'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" required>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" class="form-control" minlength="8" required>
            </div>
            <div class="form-group">
                <label>Konfirmasi Password</label>
                <input type="password" name="konfirmasi" class="form-control" minlength="8" required>
            </div>
            <div class="form-group">
                <button type="submit" name="submit_register" class="btn btn-primary btn-block">Daftar</button>
            </div>
        </form>

        <p class="login-hint"><a href="./app.php?page=login">Sudah punya akun? Login</a></p>
    </div>
</div>
</body>
</html>