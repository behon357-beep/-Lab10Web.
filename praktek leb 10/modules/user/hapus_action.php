<?php
/**
 * modules/user/hapus_action.php
 * Proses hapus barang (modular, dengan flash message).
 * File hapus.php lama TIDAK diubah.
 */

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
