<?php
// helpers/function.php - Fungsi pembantu global (helper functions)
// Digunakan oleh seluruh modul

/**
 * Hitung total baris tabel (mendukung objek Database OOP maupun mysqli prosedural)
 */
function db_count($conn, $table) {
    if ($conn instanceof Database) {
        return $conn->count($table);
    }
    $table = mysqli_real_escape_string($conn, $table);
    $result = mysqli_query($conn, "SELECT COUNT(*) as total FROM `$table`");
    if (!$result) return 0;
    $row = mysqli_fetch_assoc($result);
    return (int)($row['total'] ?? 0);
}

/**
 * Hitung SUM kolom dalam tabel (mendukung objek Database OOP maupun mysqli prosedural)
 */
function db_sum($conn, $table, $column) {
    if ($conn instanceof Database) {
        return $conn->sum($table, $column);
    }
    $table = mysqli_real_escape_string($conn, $table);
    // $column bisa berupa ekspresi seperti "harga_jual * stok"
    $result = mysqli_query($conn, "SELECT SUM($column) as total FROM `$table`");
    if (!$result) return 0;
    $row = mysqli_fetch_assoc($result);
    return (float)($row['total'] ?? 0);
}

/**
 * Set pesan flash untuk ditampilkan sekali di halaman berikutnya
 */
function set_flash($message, $type = 'success') {
    if (session_status() === PHP_SESSION_NONE) session_start();
    $_SESSION['flash_message'] = $message;
    $_SESSION['flash_type']    = $type;
}

/**
 * Redirect ke URL tertentu
 */
function redirect($url) {
    header('Location: ' . $url);
    exit;
}

/**
 * Sanitasi input dari pengguna (mencegah XSS)
 */
function clean($input) {
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}

/**
 * Format angka ke format Rupiah
 */
function rupiah($angka) {
    return 'Rp ' . number_format((float)$angka, 0, ',', '.');
}

/**
 * Cek apakah user sudah login; jika belum redirect ke login
 */
function require_login($base_url = './') {
    if (session_status() === PHP_SESSION_NONE) session_start();
    if (empty($_SESSION['logged_in'])) {
        redirect($base_url . '?page=login');
    }
}

/**
 * Validasi apakah nilai adalah angka positif
 */
function is_positive_number($val) {
    return is_numeric($val) && $val >= 0;
}

/**
 * Paginasi: hitung offset dari page & limit
 */
function get_offset($page, $limit) {
    $page = max(1, (int)$page);
    return ($page - 1) * $limit;
}

/**
 * Buat link paginasi HTML
 */
function pagination_links($current_page, $total_pages, $base_query = '') {
    if ($total_pages <= 1) return '';
    $html = '<div class="pagination">';
    for ($i = 1; $i <= $total_pages; $i++) {
        $active = ($i === $current_page) ? ' active' : '';
        $html .= "<a href=\"?{$base_query}&p={$i}\" class=\"page-link{$active}\">{$i}</a>";
    }
    $html .= '</div>';
    return $html;
}
