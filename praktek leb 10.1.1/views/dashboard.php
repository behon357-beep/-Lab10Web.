<?php
// views/dashboard.php - Halaman dashboard statistik
if (session_status() === PHP_SESSION_NONE) session_start();

require_once __DIR__ . '/../config/Auth.php';
Auth::requireLogin(defined('BASE_URL') ? BASE_URL . 'page=login' : '../app.php?page=login');

$page_title = 'Dashboard';
require_once __DIR__ . '/../config/Database.php';
include_once __DIR__ . '/../helpers/function.php';

if (!isset($db) || !($db instanceof Database)) {
    $db = new Database();
}

$currentUser = Auth::user();
$userNama    = $currentUser['nama'] ?? ($_SESSION['username'] ?? '-');
$userEmail   = $currentUser['email'] ?? '-';
$userRole    = $currentUser['role'] ?? 'user';

// Hitung statistik menggunakan objek Database OOP
$total_barang   = db_count($db, 'data_barang');
$total_stok     = db_sum($db, 'data_barang', 'stok');
$total_nilai    = db_sum($db, 'data_barang', 'harga_jual * stok');

// Barang per kategori
$sql_kat = "SELECT kategori, COUNT(*) as jumlah, SUM(stok) as stok_total
            FROM data_barang GROUP BY kategori ORDER BY jumlah DESC";
$kategori_list = $db->fetchAll($sql_kat);

// 5 barang stok terendah
$sql_low = "SELECT nama, stok, kategori FROM data_barang ORDER BY stok ASC LIMIT 5";
$stok_terendah = $db->fetchAll($sql_low);

// BASE_URL sudah didefinisikan di app.php; jika dashboard diakses langsung, set fallback
if (!defined('BASE_URL')) define('BASE_URL', './app.php?');
include_once __DIR__ . '/header.php';
?>

<h2>📊 Dashboard</h2>

<div class="card" style="margin-bottom:16px;">
    <h3>👤 Informasi Pengguna Login</h3>
    <p style="margin:4px 0;">
        <strong>Nama:</strong> <?= htmlspecialchars($userNama, ENT_QUOTES, 'UTF-8'); ?>
        &nbsp;|&nbsp;
        <strong>Email:</strong> <?= htmlspecialchars($userEmail, ENT_QUOTES, 'UTF-8'); ?>
        &nbsp;|&nbsp;
        <strong>Role:</strong> <span class="role-badge role-<?= htmlspecialchars($userRole, ENT_QUOTES, 'UTF-8'); ?>"><?= htmlspecialchars($userRole, ENT_QUOTES, 'UTF-8'); ?></span>
    </p>
</div>

<!-- Ringkasan Statistik -->
<div class="card-grid">
    <div class="card">
        <h3>📦 Total Jenis Barang</h3>
        <p style="font-size:2rem;font-weight:700;margin:0;color:#145a86"><?= number_format($total_barang); ?></p>
        <p class="muted">jenis barang tersedia</p>
    </div>
    <div class="card">
        <h3>🏪 Total Stok</h3>
        <p style="font-size:2rem;font-weight:700;margin:0;color:#2e7d32"><?= number_format($total_stok); ?></p>
        <p class="muted">unit di gudang</p>
    </div>
    <div class="card">
        <h3>💰 Nilai Inventori</h3>
        <p style="font-size:1.3rem;font-weight:700;margin:0;color:#e65100">Rp <?= number_format($total_nilai, 0, ',', '.'); ?></p>
        <p class="muted">total nilai barang</p>
    </div>
</div>

<!-- Tabel Barang per Kategori & Stok Terendah -->
<div class="card-grid">
    <div class="card">
        <h3>📂 Barang per Kategori</h3>
        <table class="data-table">
            <thead>
                <tr>
                    <th>Kategori</th>
                    <th>Jenis</th>
                    <th>Stok</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($kategori_list)): ?>
                    <?php foreach ($kategori_list as $row): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['kategori']); ?></td>
                        <td><?= (int)$row['jumlah']; ?></td>
                        <td><?= number_format((int)$row['stok_total']); ?></td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="3" class="muted">Belum ada data</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div class="card">
        <h3>⚠️ Stok Terendah</h3>
        <table class="data-table">
            <thead>
                <tr>
                    <th>Nama Barang</th>
                    <th>Kategori</th>
                    <th>Stok</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($stok_terendah)): ?>
                    <?php foreach ($stok_terendah as $row): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['nama']); ?></td>
                        <td><?= htmlspecialchars($row['kategori']); ?></td>
                        <td style="<?= (int)$row['stok'] <= 5 ? 'color:#c62828;font-weight:600' : ''; ?>">
                            <?= (int)$row['stok']; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="3" class="muted">Belum ada data</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="quick-links">
    <a href="./app.php?page=list" class="btn btn-primary">📋 Lihat Semua Barang</a>
    <a href="./app.php?page=tambah" class="btn btn-outline">➕ Tambah Barang Baru</a>
</div>

<?php include_once __DIR__ . '/footer.php'; ?>
