<?php
// modules/auth/profil.php - Halaman profil pengguna (terproteksi)

if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/../../config/Auth.php';

$loginUrl = defined('BASE_URL') ? BASE_URL . 'page=login' : '../../app.php?page=login';
Auth::requireLogin($loginUrl);

$user = Auth::user();
$nama  = $user['nama'] ?? ($_SESSION['username'] ?? '-');
$email = $user['email'] ?? '-';
$role  = $user['role'] ?? 'user';

$page_title = 'Profil Pengguna';
include_once __DIR__ . '/../../views/header.php';
?>

<h2 class="page-title">👤 Profil Pengguna</h2>

<div class="card">
    <h3>Informasi Akun</h3>
    <table class="data-table">
        <tbody>
            <tr>
                <th style="width:180px;">Nama</th>
                <td><?= htmlspecialchars($nama, ENT_QUOTES, 'UTF-8'); ?></td>
            </tr>
            <tr>
                <th>Email</th>
                <td><?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8'); ?></td>
            </tr>
            <tr>
                <th>Role</th>
                <td><span class="role-badge role-<?= htmlspecialchars($role, ENT_QUOTES, 'UTF-8'); ?>"><?= htmlspecialchars($role, ENT_QUOTES, 'UTF-8'); ?></span></td>
            </tr>
        </tbody>
    </table>

    <div class="quick-links" style="margin-top:16px;">
        <a href="./app.php?page=dashboard" class="btn btn-outline">↩ Kembali ke Dashboard</a>
        <?php if ($role === 'admin'): ?>
            <a href="./app.php?page=admin" class="btn btn-primary">🛡️ Kelola User</a>
        <?php endif; ?>
        <a href="./app.php?page=logout" class="btn btn-danger">🚪 Logout</a>
    </div>
</div>

<?php include_once __DIR__ . '/../../views/footer.php'; ?>
