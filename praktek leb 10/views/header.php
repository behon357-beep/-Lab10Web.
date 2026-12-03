<?php
// views/header.php - Bagian atas halaman (modular)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($page_title) ? htmlspecialchars($page_title) . ' | ' : ''; ?>Toko Barang</title>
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
        <?php if (isset($_SESSION['logged_in']) && $_SESSION['logged_in']): ?>
        <div class="auth-status">
            <span>👤 <?= htmlspecialchars($_SESSION['username'] ?? 'User'); ?></span>
            <a href="./app.php?page=logout" class="btn btn-danger btn-sm">Logout</a>
        </div>
        <?php endif; ?>
    </div>

    <!-- Main Navigation -->
    <nav class="main-nav">
        <a href="./app.php?page=dashboard"
           class="<?= (!isset($_GET['page']) || $_GET['page'] === 'dashboard') ? 'active' : ''; ?>">
            Dashboard
        </a>
        <a href="./app.php?page=list"
           class="<?= (isset($_GET['page']) && $_GET['page'] === 'list') ? 'active' : ''; ?>">
            Data Barang
        </a>
        <a href="./app.php?page=tambah"
           class="<?= (isset($_GET['page']) && $_GET['page'] === 'tambah') ? 'active' : ''; ?>">
            Tambah Barang
        </a>
        <?php if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in']): ?>
        <a href="./app.php?page=login"
           class="<?= (isset($_GET['page']) && $_GET['page'] === 'login') ? 'active' : ''; ?>">
            Login
        </a>
        <?php endif; ?>
    </nav>

    <!-- Flash Message -->
    <?php if (isset($_SESSION['flash_message'])): ?>
    <div class="alert alert-<?= $_SESSION['flash_type'] === 'danger' ? 'error' : ($_SESSION['flash_type'] ?? 'success'); ?>">
        <?= htmlspecialchars($_SESSION['flash_message']); ?>
        <?php unset($_SESSION['flash_message'], $_SESSION['flash_type']); ?>
    </div>
    <?php endif; ?>

    <!-- Main Content -->
    <main>
