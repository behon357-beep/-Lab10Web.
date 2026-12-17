<?php
/**
 * app.php — Router utama modular (Praktikum PHP Modular)
 * -------------------------------------------------------
 * Semua halaman diakses via ?page=xxx
 * File index.php (lab8 lama) TIDAK diubah, tetap bisa diakses langsung.
 *
 * URL contoh:
 *   app.php              → dashboard
 *   app.php?page=list    → daftar barang
 *   app.php?page=tambah  → form tambah
 *   app.php?page=ubah&id=1 → form ubah
 *   app.php?page=hapus&id=1 → proses hapus
 *   app.php?page=login   → halaman login
 *   app.php?page=logout  → proses logout
 *   app.php?page=api-demo → demo REST API dengan Fetch (Praktikum 12)
 */

// --- Inisialisasi ---
if (session_status() === PHP_SESSION_NONE) session_start();

// Base URL (tanpa trailing slash akan ditambah '/')
if (!defined('BASE_URL')) define('BASE_URL', './app.php?');

// Koneksi DB, Form Library, & Auth (OOP)
require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/config/Form.php';
require_once __DIR__ . '/config/Auth.php';
$db = new Database();

// Helper functions
require_once __DIR__ . '/helpers/function.php';

// Halaman yang diminta
$page = (isset($_GET['page']) && trim($_GET['page']) !== '') ? trim($_GET['page']) : 'dashboard';

// Whitelist halaman berdasarkan tingkat akses
$public_pages    = ['login', 'register', 'logout', 'api-demo']; // [DIUBAH P12] tambah 'api-demo'
$protected_pages = ['dashboard', 'list', 'tambah', 'ubah', 'hapus', 'profil'];
$admin_pages     = ['admin'];
$allowed_pages   = array_merge($public_pages, $protected_pages, $admin_pages);

// Cek halaman tidak terdaftar -> 404
if (!in_array($page, $allowed_pages, true)) {
    http_response_code(404);
    $page_title = 'Halaman Tidak Ditemukan';
    include __DIR__ . '/views/header.php';
    echo '<div class="alert alert-error alert-danger"><h2>404 — Halaman tidak ditemukan.</h2><p>Halaman yang Anda minta tidak tersedia.</p><a href="./app.php?page=dashboard" class="btn btn-outline">Kembali ke Dashboard</a></div>';
    include __DIR__ . '/views/footer.php';
    exit;
}

// Proteksi autentikasi & otorisasi di sisi server
if (in_array($page, $admin_pages, true)) {
    Auth::requireRole('admin');
} elseif (in_array($page, $protected_pages, true)) {
    Auth::requireLogin();
}

// --- Routing ---
switch ($page) {

    // ── Auth ─────────────────────────────────────────────
    case 'login':
        include __DIR__ . '/modules/auth/login.php';
        break;

    case 'register':
        include __DIR__ . '/modules/auth/register.php';
        break;

    case 'logout':
        include __DIR__ . '/modules/auth/logout.php';
        break;

    case 'profil':
        include __DIR__ . '/modules/auth/profil.php';
        break;

    // ── Admin ────────────────────────────────────────────
    case 'admin':
        include __DIR__ . '/modules/admin/kelola.php';
        break;

    // ── Dashboard ─────────────────────────────────────────
    case 'dashboard':
        include __DIR__ . '/views/dashboard.php';
        break;

    // ── Modul User/Barang ─────────────────────────────────
    case 'list':
        $page_title = 'Data Barang';
        include __DIR__ . '/views/header.php';
        include __DIR__ . '/modules/user/list.php';
        include __DIR__ . '/views/footer.php';
        break;

    case 'tambah':
        $page_title = 'Tambah Barang';
        include __DIR__ . '/modules/user/tambah_view.php';
        break;

    case 'ubah':
        $page_title = 'Ubah Barang';
        include __DIR__ . '/modules/user/ubah_view.php';
        break;

    case 'hapus':
        include __DIR__ . '/modules/user/hapus_action.php';
        break;

    // ── Demo API (Praktikum 12) ───────────────────────────  [BARU P12]
    case 'api-demo':
        $page_title = 'Demo API';
        include __DIR__ . '/views/header.php';
        include __DIR__ . '/modules/user/api-demo.php';
        include __DIR__ . '/views/footer.php';
        break;
}