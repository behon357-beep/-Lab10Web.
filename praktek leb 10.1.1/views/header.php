
<?php
// views/header.php - Bagian atas halaman (modular)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../config/Auth.php';
$authUser    = Auth::user();
$isLoggedIn  = Auth::check();
$authNama    = $authUser['nama'] ?? ($_SESSION['username'] ?? 'User');
$authRole    = $authUser['role'] ?? 'user';
$currentPage = $_GET['page'] ?? 'dashboard';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($page_title) ? htmlspecialchars($page_title, ENT_QUOTES, 'UTF-8') . ' | ' : ''; ?>Toko Barang</title>
    <link href="./assets/style.css" rel="stylesheet" type="text/css">
</head>
<body>

<div class="container">

    <!-- Site Header -->
    <div class="site-header">
        <div>
            <h1>🛒 Toko Barang</h1>
            <p>Sistem Manajemen Data Barang</p>
        </div>
        <?php if ($isLoggedIn): ?>
        <div class="auth-status">
            <span>👤 <?= htmlspecialchars($authNama, ENT_QUOTES, 'UTF-8'); ?>
                <span class="role-badge role-<?= htmlspecialchars($authRole, ENT_QUOTES, 'UTF-8'); ?>"><?= htmlspecialchars($authRole, ENT_QUOTES, 'UTF-8'); ?></span>
            </span>
            <a href="./app.php?page=logout" class="btn btn-danger btn-sm">Logout</a>
        </div>
        <?php endif; ?>
    </div>

    <!-- Main Navigation -->
    <nav class="main-nav">
        <?php if (!$isLoggedIn): ?>
            <a href="./app.php?page=login"
               class="<?= ($currentPage === 'login') ? 'active' : ''; ?>">
                Login
            </a>
            <a href="./app.php?page=register"
               class="<?= ($currentPage === 'register') ? 'active' : ''; ?>">
                Registrasi
            </a>
        <?php else: ?>
            <a href="./app.php?page=dashboard"
               class="<?= ($currentPage === 'dashboard') ? 'active' : ''; ?>">
                Dashboard
            </a>
            <a href="./app.php?page=list"
               class="<?= ($currentPage === 'list') ? 'active' : ''; ?>">
                Daftar Barang
            </a>
            <a href="./app.php?page=tambah"
               class="<?= ($currentPage === 'tambah') ? 'active' : ''; ?>">
                Tambah Barang
            </a>
            <a href="./app.php?page=profil"
               class="<?= ($currentPage === 'profil') ? 'active' : ''; ?>">
                Profil
            </a>
            <?php if ($authRole === 'admin'): ?>
            <a href="./app.php?page=admin"
               class="<?= ($currentPage === 'admin') ? 'active' : ''; ?>">
                Kelola User
            </a>
            <?php endif; ?>
            <a href="./app.php?page=logout">
                Logout
            </a>
        <?php endif; ?>

        <!-- [BARU P12] Menu Demo API, tampil untuk semua pengunjung -->
        <a href="./app.php?page=api-demo"
           class="<?= ($currentPage === 'api-demo') ? 'active' : ''; ?>">
            Demo API
        </a>
    </nav>

    <!-- Flash Message -->
    <?php if (isset($_SESSION['flash_message'])): ?>
    <div class="alert alert-<?= ($_SESSION['flash_type'] ?? '') === 'danger' ? 'error' : htmlspecialchars($_SESSION['flash_type'] ?? 'success', ENT_QUOTES, 'UTF-8'); ?>">
        <?= htmlspecialchars($_SESSION['flash_message'], ENT_QUOTES, 'UTF-8'); ?>
        <?php unset($_SESSION['flash_message'], $_SESSION['flash_type']); ?>
    </div>
    <?php endif; ?>

    <!-- Main Content -->
    <main>