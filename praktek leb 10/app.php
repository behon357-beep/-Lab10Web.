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
 */

// --- Inisialisasi ---
if (session_status() === PHP_SESSION_NONE) session_start();

// Base URL (tanpa trailing slash akan ditambah '/')
if (!defined('BASE_URL')) define('BASE_URL', './app.php?');

// Koneksi DB & Form Library (OOP)
require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/config/Form.php';
$db = new Database();

// Helper functions
require_once __DIR__ . '/helpers/function.php';

// Halaman yang diminta
$page = isset($_GET['page']) ? trim($_GET['page']) : 'dashboard';

// Halaman publik (tidak butuh login)
$public_pages = ['login'];

// Cek autentikasi (kecuali halaman publik)
if (!in_array($page, $public_pages) && empty($_SESSION['logged_in'])) {
    // Izinkan akses tanpa login untuk lihat-lihat (opsional: uncomment baris berikut untuk wajib login)
    // redirect('./app.php?page=login');
}

// --- Routing ---
switch ($page) {

    // ── Auth ─────────────────────────────────────────────
    case 'login':
        // login.php memiliki layout sendiri (halaman penuh)
        include __DIR__ . '/modules/auth/login.php';
        break;

    case 'logout':
        include __DIR__ . '/modules/auth/logout.php';
        break;

    // ── Dashboard ─────────────────────────────────────────
    case 'dashboard':
    default:
        // dashboard.php punya header/footer sendiri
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
        // modules/user/tambah.php memiliki layout sendiri;
        // agar tetap berjalan tanpa diubah, kita hanya include saja
        // (file lama menggunakan include 'koneksi.php' relatif, kita salin koneksi ke sana)
        // Versi modular: gunakan wrapper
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

    // ── 404 ───────────────────────────────────────────────
    case '404':
        $page_title = 'Halaman Tidak Ditemukan';
        include __DIR__ . '/views/header.php';
        echo '<div class="alert alert-danger"><h2>404 — Halaman tidak ditemukan.</h2><a href="./app.php">Kembali ke Dashboard</a></div>';
        include __DIR__ . '/views/footer.php';
        break;
}
