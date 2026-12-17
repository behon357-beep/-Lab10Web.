<?php
// modules/user/api-demo.php - Halaman demo REST API dengan Fetch (Praktikum 12)
// Dipanggil dari app.php (case 'api-demo'); header dan footer di-include oleh app.php.

// Token CSRF untuk request tulis (POST/DELETE) ke api/barang.php
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
?>

<h2 class="page-title">🔌 Demo API Barang (Fetch)</h2>

<div class="card">
    <p class="muted">
        Data di halaman ini diambil lewat Fetch dari <code>api/barang.php</code> tanpa memuat ulang halaman.
        <?php if ($isLoggedIn): ?>
            Anda login sebagai <strong><?= htmlspecialchars($authNama, ENT_QUOTES, 'UTF-8'); ?></strong>,
            jadi menyimpan data diizinkan.
        <?php else: ?>
            Anda belum login: daftar tetap tampil, tetapi menyimpan data akan ditolak (status 401).
        <?php endif; ?>
    </p>
</div>

<div class="card">
    <h3>➕ Tambah Barang (POST)</h3>
    <form id="form-barang" data-csrf="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8'); ?>">
        <div class="form-group">
            <label for="api-nama">Nama Barang</label>
            <input type="text" id="api-nama" maxlength="30" class="form-control" required>
        </div>
        <div class="form-group">
            <label for="api-kategori">Kategori</label>
            <input type="text" id="api-kategori" maxlength="30" class="form-control" required>
        </div>
        <div class="form-group">
            <label for="api-harga-beli">Harga Beli</label>
            <input type="number" id="api-harga-beli" min="0" class="form-control" required>
        </div>
        <div class="form-group">
            <label for="api-harga-jual">Harga Jual</label>
            <input type="number" id="api-harga-jual" min="0" class="form-control" required>
        </div>
        <div class="form-group">
            <label for="api-stok">Stok</label>
            <input type="number" id="api-stok" min="0" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary">💾 Simpan via API</button>
    </form>
    <p id="pesan-api" aria-live="polite"></p>
</div>

<div class="card">
    <h3>📋 Daftar Barang (GET)</h3>
    <p><button type="button" id="btn-muat" class="btn btn-outline btn-sm">🔄 Muat Ulang</button></p>
    <div id="daftar-barang" aria-live="polite">Data akan dimuat...</div>
</div>

<script src="./assets/js/barang-api.js" defer></script>