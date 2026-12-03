<?php
// modules/auth/login.php - Halaman login sederhana

if (session_status() === PHP_SESSION_NONE) session_start();

// Jika sudah login, langsung ke dashboard
if (!empty($_SESSION['logged_in'])) {
    header('Location: ./');
    exit;
}

$error = '';

// Proses login
if (isset($_POST['submit_login'])) {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    // Kredensial default (bisa diganti dengan query DB jika ada tabel user)
    $valid_username = 'admin';
    $valid_password = 'admin123';

    if ($username === '' || $password === '') {
        $error = 'Username dan password tidak boleh kosong.';
    } elseif ($username === $valid_username && $password === $valid_password) {
        $_SESSION['logged_in'] = true;
        $_SESSION['username']  = $username;
        $_SESSION['flash_message'] = 'Selamat datang, ' . htmlspecialchars($username) . '!';
        $_SESSION['flash_type']    = 'success';
        header('Location: ./');
        exit;
    } else {
        $error = 'Username atau password salah.';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Toko Barang</title>
    <link href="./assets/style.css" rel="stylesheet" type="text/css">
</head>
<body class="login-page">

<div class="login-wrapper">
    <div class="login-card">
        <div class="login-header">
            <span class="login-icon">🛒</span>
            <h2>Toko Barang</h2>
            <p>Silakan masuk untuk melanjutkan</p>
        </div>

        <?php if ($error): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username"
                       value="<?= htmlspecialchars($_POST['username'] ?? ''); ?>"
                       placeholder="Masukkan username"
                       class="form-control" required autofocus>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password"
                       placeholder="Masukkan password"
                       class="form-control" required>
            </div>
            <div class="form-group">
                <button type="submit" name="submit_login" class="btn btn-primary btn-block">
                    🔐 Login
                </button>
            </div>
        </form>

        <p class="login-hint">Default: <code>admin</code> / <code>admin123</code></p>
    </div>
</div>

</body>
</html>
