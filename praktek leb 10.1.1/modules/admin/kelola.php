<?php
// modules/admin/kelola.php - Halaman manajemen user khusus admin (Praktikum 11)

if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/../../config/Database.php';
require_once __DIR__ . '/../../config/Auth.php';

$loginUrl = defined('BASE_URL') ? BASE_URL . 'page=login' : '../../app.php?page=login';
Auth::requireRole('admin', $loginUrl);

if (!isset($db) || !($db instanceof Database)) {
    $db = new Database();
}

$users = $db->getAllUsers();

$page_title = 'Kelola User (Admin)';
include_once __DIR__ . '/../../views/header.php';
?>

<h2 class="page-title">🛡️ Kelola User (Halaman Admin)</h2>

<div class="card">
    <p class="muted" style="margin-top:0;">
        Halaman ini hanya dapat diakses oleh pengguna dengan role <strong>admin</strong>.
    </p>
    <table class="data-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama</th>
                <th>Email</th>
                <th>Role</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($users)): ?>
                <?php foreach ($users as $u): ?>
                <tr>
                    <td><?= (int) $u['id']; ?></td>
                    <td><?= htmlspecialchars($u['nama'], ENT_QUOTES, 'UTF-8'); ?></td>
                    <td><?= htmlspecialchars($u['email'], ENT_QUOTES, 'UTF-8'); ?></td>
                    <td>
                        <span class="role-badge role-<?= htmlspecialchars($u['role'], ENT_QUOTES, 'UTF-8'); ?>">
                            <?= htmlspecialchars($u['role'], ENT_QUOTES, 'UTF-8'); ?>
                        </span>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="4" class="muted" style="text-align:center;">Belum ada data user.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<div class="quick-links">
    <a href="./app.php?page=dashboard" class="btn btn-outline">↩ Kembali ke Dashboard</a>
</div>

<?php include_once __DIR__ . '/../../views/footer.php'; ?>
