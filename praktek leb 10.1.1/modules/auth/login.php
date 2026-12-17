<?php
// modules/auth/login.php - Login berbasis database (Praktikum 11)

if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/../../config/Database.php';
require_once __DIR__ . '/../../config/Auth.php';

if (Auth::check()) {
    header('Location: ./app.php?page=dashboard');
    exit;
}

$error = '';

if (isset($_POST['submit_login'])) {
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email === '' || $password === '') {
        $error = 'Email dan password tidak boleh kosong.';
    } else {
        $db   = new Database();
        $user = $db->findUserByEmail($email);

        if ($user && password_verify($password, $user['password_hash'])) {
            session_regenerate_id(true);

            // Kunci lama tetap dipakai agar kode lama tidak rusak
            $_SESSION['logged_in'] = true;
            $_SESSION['username']  = $user['nama'];

            // Data tambahan Praktikum 11 (tanpa password atau password_hash)
            $_SESSION['user'] = [
                'id'    => (int) $user['id'],
                'nama'  => $user['nama'],
                'email' => $user['email'],
                'role'  => $user['role'],
            ];

            $_SESSION['flash_message'] = 'Selamat datang, ' . $user['nama'] . '!';
            $_SESSION['flash_type']    = 'success';
            header('Location: ./app.php?page=dashboard');
            exit;
        } else {
            $error = 'Email atau password tidak sesuai.';
        }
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
        <div class="alert alert-error alert-danger"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></div>
        <?php endif; ?>

        <form method="POST" action="./app.php?page=login">
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email"
                       value="<?= htmlspecialchars($_POST['email'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                       placeholder="Masukkan email"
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

        <p class="login-hint">Belum punya akun? <a href="./app.php?page=register">Registrasi</a></p>
    </div>
</div>

</body>
</html>
