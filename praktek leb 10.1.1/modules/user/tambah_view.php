<?php
/**
 * modules/user/tambah_view.php
 * Wrapper modular untuk form tambah barang.
 * Logika bisnis TETAP di tambah.php (tidak diubah).
 * File ini hanya membungkus dengan header/footer modular.
 */

if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/../../config/Auth.php';
Auth::requireLogin(defined('BASE_URL') ? BASE_URL . 'page=login' : '../../app.php?page=login');
require_once __DIR__ . '/../../config/Database.php';
require_once __DIR__ . '/../../helpers/function.php';
if (!isset($db) || !($db instanceof Database)) {
    $db = new Database();
}

// Proses POST — jalankan logika dari tambah.php tapi tanpa render HTML-nya
if (isset($_POST['submit'])) {
    $nama       = $_POST['nama'];
    $kategori   = $_POST['kategori'];
    $harga_jual = $_POST['harga_jual'];
    $harga_beli = $_POST['harga_beli'];
    $stok       = $_POST['stok'];
    $file_gambar = $_FILES['file_gambar'];
    $gambar     = null;

    if ($file_gambar['error'] == 0) {
        $filename    = str_replace(' ', '_', $file_gambar['name']);
        $dir_gambar  = __DIR__ . '/gambar/';
        if (!is_dir($dir_gambar)) mkdir($dir_gambar, 0755, true);
        $destination = $dir_gambar . $filename;
        if (move_uploaded_file($file_gambar['tmp_name'], $destination)) {
            $gambar = 'gambar/' . $filename;
        }
    }

    $simpan = $db->insert('data_barang', [
        'nama'       => $nama,
        'kategori'   => $kategori,
        'harga_jual' => $harga_jual,
        'harga_beli' => $harga_beli,
        'stok'       => $stok,
        'gambar'     => $gambar,
    ]);

    if ($simpan) {
        set_flash('Barang berhasil ditambahkan!', 'success');
    } else {
        set_flash('Gagal menambahkan barang.', 'danger');
    }
    redirect('./app.php?page=list');
}

// Render form dengan class Form (OOP) + header/footer modular
require_once __DIR__ . '/../../config/Form.php';

$form = new Form('', '💾 Simpan', 'submit', 'btn btn-primary', './app.php?page=list');
$form->addField('nama', 'Nama Barang', 'text', [], [
    'required'    => true,
    'placeholder' => 'Masukkan nama barang',
]);
$form->addField('kategori', 'Kategori', 'select', [
    'Komputer'   => 'Komputer',
    'Elektronik' => 'Elektronik',
    'Hand Phone' => 'Hand Phone',
]);
$form->addField('harga_jual', 'Harga Jual', 'number', [], [
    'required'    => true,
    'min'         => '0',
    'placeholder' => '0',
]);
$form->addField('harga_beli', 'Harga Beli', 'number', [], [
    'required'    => true,
    'min'         => '0',
    'placeholder' => '0',
]);
$form->addField('stok', 'Stok', 'number', [], [
    'required'    => true,
    'min'         => '0',
    'placeholder' => '0',
]);
$form->addField('file_gambar', 'Foto Barang', 'file', [], [
    'accept' => 'image/*',
]);

include_once __DIR__ . '/../../views/header.php';
?>

<h2 class="page-title">➕ Tambah Barang</h2>

<div class="form-card">
    <?php $form->displayForm(); ?>
</div>

<?php include_once __DIR__ . '/../../views/footer.php'; ?>
