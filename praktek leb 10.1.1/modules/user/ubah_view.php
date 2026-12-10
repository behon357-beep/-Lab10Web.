<?php
/**
 * modules/user/ubah_view.php
 * Wrapper modular untuk form ubah barang.
 * Logika bisnis TETAP di ubah.php (tidak diubah).
 */

if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/../../config/Auth.php';
Auth::requireLogin(defined('BASE_URL') ? BASE_URL . 'page=login' : '../../app.php?page=login');
require_once __DIR__ . '/../../config/Database.php';
require_once __DIR__ . '/../../helpers/function.php';
if (!isset($db) || !($db instanceof Database)) {
    $db = new Database();
}

// Proses POST — update data menggunakan OOP Database
if (isset($_POST['submit'])) {
    $id         = (int)$_POST['id'];
    $nama       = $_POST['nama'];
    $kategori   = $_POST['kategori'];
    $harga_jual = $_POST['harga_jual'];
    $harga_beli = $_POST['harga_beli'];
    $stok       = $_POST['stok'];

    $update = $db->update('data_barang', [
        'nama'       => $nama,
        'kategori'   => $kategori,
        'harga_jual' => $harga_jual,
        'harga_beli' => $harga_beli,
        'stok'       => $stok,
    ], "id_barang = {$id}");

    if ($update) {
        set_flash('Data barang berhasil diubah!', 'success');
    } else {
        set_flash('Gagal mengubah data barang.', 'danger');
    }
    redirect('./app.php?page=list');
}

// Ambil data barang berdasarkan ID menggunakan OOP Database
if (!isset($_GET['id'])) {
    set_flash('ID barang tidak ditemukan.', 'danger');
    redirect('./app.php?page=list');
}

$id   = (int)$_GET['id'];
$data = $db->get('data_barang', "id_barang = {$id}");

if (!$data) {
    set_flash('Data barang tidak ditemukan.', 'danger');
    redirect('./app.php?page=list');
}

// Render form dengan class Form (OOP) + header/footer modular
require_once __DIR__ . '/../../config/Form.php';

$form = new Form('', '💾 Simpan Perubahan', 'submit', 'btn btn-primary', './app.php?page=list');
$form->addField('id', '', 'hidden', [], ['value' => (int)$data['id_barang']]);
$form->addField('nama', 'Nama Barang', 'text', [], [
    'value'    => $data['nama'],
    'required' => true,
]);
$form->addField('kategori', 'Kategori', 'select', [
    'Komputer'   => 'Komputer',
    'Elektronik' => 'Elektronik',
    'Hand Phone' => 'Hand Phone',
], [
    'value' => $data['kategori'],
]);
$form->addField('harga_jual', 'Harga Jual', 'number', [], [
    'value'    => (int)$data['harga_jual'],
    'required' => true,
    'min'      => '0',
]);
$form->addField('harga_beli', 'Harga Beli', 'number', [], [
    'value'    => (int)$data['harga_beli'],
    'required' => true,
    'min'      => '0',
]);
$form->addField('stok', 'Stok', 'number', [], [
    'value'    => (int)$data['stok'],
    'required' => true,
    'min'      => '0',
]);

if (!empty($data['gambar'])) {
    $imgSrc = './modules/user/' . htmlspecialchars($data['gambar'], ENT_QUOTES, 'UTF-8');
    $imgAlt = htmlspecialchars($data['nama'], ENT_QUOTES, 'UTF-8');
    $form->addField('preview', 'Gambar Saat Ini', 'html', [], [
        'html' => '<img src="' . $imgSrc . '" alt="' . $imgAlt . '" style="max-width:120px;border-radius:4px;border:1px solid #dce4ec;">',
    ]);
}

include_once __DIR__ . '/../../views/header.php';
?>

<h2 class="page-title">✏️ Ubah Barang</h2>

<div class="form-card">
    <?php $form->displayForm(); ?>
</div>

<?php include_once __DIR__ . '/../../views/footer.php'; ?>
