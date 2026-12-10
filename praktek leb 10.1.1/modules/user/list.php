<?php
// modules/user/list.php - Daftar semua barang dengan fitur search & pagination

if (session_status() === PHP_SESSION_NONE) session_start();

$page_title = 'Data Barang';

// Search
$keyword = isset($_GET['q']) ? trim($_GET['q']) : '';
$where   = '';
if ($keyword !== '') {
    $kw    = $db->escape($keyword);
    $where = "WHERE nama LIKE '%$kw%' OR kategori LIKE '%$kw%'";
}

// Pagination
$limit        = 10;
$current_page = isset($_GET['p']) ? max(1, (int)$_GET['p']) : 1;
$offset       = ($current_page - 1) * $limit;

$total_rows   = $db->count('data_barang', $where);
$total_pages  = $total_rows > 0 ? ceil($total_rows / $limit) : 1;

$sql  = "SELECT * FROM data_barang $where ORDER BY id_barang DESC LIMIT $limit OFFSET $offset";
$rows = $db->fetchAll($sql);
?>

<h2 class="page-title">📋 Data Barang</h2>

<!-- Toolbar: Search + Tambah -->
<div class="toolbar">
    <form method="GET" action="" class="search-form">
        <input type="hidden" name="page" value="list">
        <input type="text" name="q" value="<?= htmlspecialchars($keyword); ?>" placeholder="Cari nama / kategori..." class="input-search">
        <button type="submit" class="btn btn-primary">🔍 Cari</button>
        <?php if ($keyword): ?>
            <a href="?page=list" class="btn btn-secondary">✕ Reset</a>
        <?php endif; ?>
    </form>
    <a href="?page=tambah" class="btn btn-success">➕ Tambah Barang</a>
</div>

<?php if ($keyword): ?>
<p class="search-info">Menampilkan hasil untuk: <strong><?= htmlspecialchars($keyword); ?></strong> (<?= $total_rows; ?> data ditemukan)</p>
<?php endif; ?>

<!-- Tabel Data Barang -->
<div class="card">
    <table class="data-table">
        <thead>
            <tr>
                <th>#</th>
                <th>Gambar</th>
                <th>Nama Barang</th>
                <th>Kategori</th>
                <th>Harga Jual</th>
                <th>Harga Beli</th>
                <th>Stok</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($rows)): ?>
                <?php $no = $offset + 1; foreach ($rows as $row): ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td>
                        <?php if (!empty($row['gambar'])): ?>
                            <img src="<?= BASE_URL . htmlspecialchars($row['gambar']); ?>"
                                 alt="<?= htmlspecialchars($row['nama']); ?>"
                                 style="width:50px;height:50px;object-fit:cover;border-radius:4px;">
                        <?php else: ?>
                            <span>📷</span>
                        <?php endif; ?>
                    </td>
                    <td><?= htmlspecialchars($row['nama']); ?></td>
                    <td><?= htmlspecialchars($row['kategori']); ?></td>
                    <td><?= rupiah($row['harga_jual']); ?></td>
                    <td><?= rupiah($row['harga_beli']); ?></td>
                    <td style="<?= (int)$row['stok'] <= 5 ? 'color:#c62828;font-weight:600' : ''; ?>">
                        <?= (int)$row['stok']; ?>
                    </td>
                    <td>
                        <div class="action-cell">
                            <a href="?page=ubah&id=<?= (int)$row['id_barang']; ?>" class="btn btn-outline btn-sm">✏️ Ubah</a>
                            <a href="?page=hapus&id=<?= (int)$row['id_barang']; ?>"
                               class="btn btn-danger btn-sm"
                               onclick="return confirm('Yakin ingin menghapus barang ini?')">🗑️ Hapus</a>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="8" class="muted" style="text-align:center;padding:20px">
                        <?= $keyword ? 'Barang tidak ditemukan.' : 'Belum ada data barang.'; ?>
                    </td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<!-- Pagination -->
<?php
$base_query = 'page=list' . ($keyword ? '&q=' . urlencode($keyword) : '');
echo pagination_links($current_page, $total_pages, $base_query);
?>
