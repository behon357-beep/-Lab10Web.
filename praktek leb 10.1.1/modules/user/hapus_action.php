<?php
/**
 * modules/user/hapus_action.php
 * Proses hapus barang (modular, dengan flash message).
 * File hapus.php lama TIDAK diubah.
 */

if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/../../config/Auth.php';
Auth::requireLogin(defined('BASE_URL') ? BASE_URL . 'page=login' : '../../app.php?page=login');
require_once __DIR__ . '/../../config/Database.php';
require_once __DIR__ . '/../../helpers/function.php';
if (!isset($db) || !($db instanceof Database)) {
    $db = new Database();
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id > 0) {
    $hapus = $db->delete('data_barang', "id_barang = {$id}");
    if ($hapus) {
        set_flash('Barang berhasil dihapus.', 'success');
    } else {
        set_flash('Gagal menghapus barang.', 'danger');
    }
} else {
    set_flash('ID tidak valid.', 'danger');
}

redirect('./app.php?page=list');
