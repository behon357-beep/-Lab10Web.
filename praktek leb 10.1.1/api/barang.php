<?php
/**
 * api/barang.php - Endpoint REST untuk tabel data_barang (Praktikum 12)
 *
 * GET    api/barang.php        -> daftar barang            (publik)
 * POST   api/barang.php        -> tambah barang            (wajib login)
 * PUT    api/barang.php?id=5   -> ubah barang              (admin)
 * DELETE api/barang.php?id=5   -> hapus barang             (admin)
 *
 * Body POST/PUT (JSON):
 *   {"nama":"Pulpen","kategori":"ATK","harga_beli":2000,"harga_jual":3000,"stok":10}
 * Request POST/PUT/DELETE wajib mengirim header X-CSRF-Token.
 */

// Jangan tampilkan error PHP ke client agar respons tetap JSON murni
ini_set('display_errors', '0');

if (session_status() === PHP_SESSION_NONE) session_start();

require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../config/Auth.php';

header('Content-Type: application/json; charset=utf-8');

/* ---------- Fungsi bantu ---------- */

function json_response($status, array $body)
{
    http_response_code($status);
    echo json_encode($body, JSON_UNESCAPED_UNICODE);
    exit;
}

function cek_csrf()
{
    $kirim = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
    $token = $_SESSION['csrf_token'] ?? '';
    if ($token === '' || !hash_equals($token, $kirim)) {
        json_response(403, ['success' => false, 'message' => 'Token CSRF tidak valid']);
    }
}

function baca_input_json()
{
    $input = json_decode(file_get_contents('php://input'), true);
    if (!is_array($input)) {
        json_response(400, ['success' => false, 'message' => 'Body harus berupa JSON yang valid']);
    }
    return $input;
}

function ambil_teks(array $input, $kunci)
{
    return (isset($input[$kunci]) && is_string($input[$kunci])) ? trim($input[$kunci]) : '';
}

function ambil_angka(array $input, $kunci, $maks)
{
    $nilai = $input[$kunci] ?? null;
    if (!(is_int($nilai) || (is_string($nilai) && trim($nilai) !== ''))) {
        return null;
    }
    $hasil = filter_var($nilai, FILTER_VALIDATE_INT, ['options' => ['min_range' => 0, 'max_range' => $maks]]);
    return $hasil === false ? null : $hasil;
}

// Validasi data barang; jika salah langsung kirim 400
function validasi_barang(array $input)
{
    $nama       = ambil_teks($input, 'nama');
    $kategori   = ambil_teks($input, 'kategori');
    $harga_beli = ambil_angka($input, 'harga_beli', 9999999999);
    $harga_jual = ambil_angka($input, 'harga_jual', 9999999999);
    $stok       = ambil_angka($input, 'stok', 2147483647);

    if ($nama === '' || $kategori === '') {
        json_response(400, ['success' => false, 'message' => 'Nama dan kategori wajib diisi']);
    }
    if (mb_strlen($nama) > 30 || mb_strlen($kategori) > 30) {
        json_response(400, ['success' => false, 'message' => 'Nama dan kategori maksimal 30 karakter']);
    }
    if ($harga_beli === null || $harga_jual === null || $stok === null) {
        json_response(400, ['success' => false, 'message' => 'Harga beli, harga jual, dan stok harus berupa angka bulat 0 atau lebih']);
    }

    return [
        'nama'       => $nama,
        'kategori'   => $kategori,
        'harga_beli' => $harga_beli,
        'harga_jual' => $harga_jual,
        'stok'       => $stok,
    ];
}

/* ---------- 1. Method ---------- */

$method = $_SERVER['REQUEST_METHOD'];

if (!in_array($method, ['GET', 'POST', 'PUT', 'DELETE'], true)) {
    header('Allow: GET, POST, PUT, DELETE');
    json_response(405, ['success' => false, 'message' => 'Method tidak diizinkan']);
}

/* ---------- 2. Autentikasi, otorisasi, CSRF (hanya untuk operasi tulis) ---------- */

if ($method !== 'GET') {
    if (!Auth::check()) {
        json_response(401, ['success' => false, 'message' => 'Silakan login terlebih dahulu']);
    }
    // PUT dan DELETE hanya untuk admin
    if ($method !== 'POST') {
        $user = Auth::user();
        if (($user['role'] ?? '') !== 'admin') {
            json_response(403, ['success' => false, 'message' => 'Hanya admin yang boleh mengubah atau menghapus data']);
        }
    }
    cek_csrf();
}

/* ---------- 3. Validasi input (sebelum menyentuh database) ---------- */

$id   = null;
$data = null;

if ($method === 'PUT' || $method === 'DELETE') {
    $id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    if ($id === false) {
        json_response(400, ['success' => false, 'message' => 'ID tidak valid']);
    }
}

if ($method === 'POST' || $method === 'PUT') {
    $data = validasi_barang(baca_input_json());
}

/* ---------- 4. Proses ke database ---------- */

try {
    $db   = new Database();
    $conn = $db->getConnection();

    if ($method === 'GET') {
        $result = $conn->query(
            'SELECT id_barang, nama, kategori, harga_beli, harga_jual, stok
             FROM data_barang ORDER BY id_barang DESC'
        );
        $rows = [];
        while ($row = $result->fetch_assoc()) {
            $rows[] = [
                'id_barang'  => (int) $row['id_barang'],
                'nama'       => $row['nama'],
                'kategori'   => $row['kategori'],
                'harga_beli' => (int) $row['harga_beli'],
                'harga_jual' => (int) $row['harga_jual'],
                'stok'       => (int) $row['stok'],
            ];
        }
        json_response(200, ['success' => true, 'data' => $rows]);
    }

    if ($method === 'POST') {
        $stmt = $conn->prepare(
            'INSERT INTO data_barang (nama, kategori, harga_beli, harga_jual, stok)
             VALUES (?, ?, ?, ?, ?)'
        );
        $stmt->bind_param('ssiii', $data['nama'], $data['kategori'], $data['harga_beli'], $data['harga_jual'], $data['stok']);
        if (!$stmt->execute()) {
            throw new RuntimeException($stmt->error);
        }
        json_response(201, [
            'success' => true,
            'message' => 'Barang berhasil ditambahkan',
            'id'      => $stmt->insert_id,
        ]);
    }

    if ($method === 'PUT') {
        $cek = $conn->prepare('SELECT id_barang FROM data_barang WHERE id_barang = ?');
        $cek->bind_param('i', $id);
        $cek->execute();
        $cek->store_result();
        if ($cek->num_rows === 0) {
            json_response(404, ['success' => false, 'message' => 'Barang tidak ditemukan']);
        }

        $stmt = $conn->prepare(
            'UPDATE data_barang SET nama = ?, kategori = ?, harga_beli = ?, harga_jual = ?, stok = ?
             WHERE id_barang = ?'
        );
        $stmt->bind_param('ssiiii', $data['nama'], $data['kategori'], $data['harga_beli'], $data['harga_jual'], $data['stok'], $id);
        if (!$stmt->execute()) {
            throw new RuntimeException($stmt->error);
        }
        json_response(200, ['success' => true, 'message' => 'Barang berhasil diubah']);
    }

    if ($method === 'DELETE') {
        $stmt = $conn->prepare('DELETE FROM data_barang WHERE id_barang = ?');
        $stmt->bind_param('i', $id);
        if (!$stmt->execute()) {
            throw new RuntimeException($stmt->error);
        }
        if ($stmt->affected_rows === 0) {
            json_response(404, ['success' => false, 'message' => 'Barang tidak ditemukan']);
        }
        json_response(200, ['success' => true, 'message' => 'Barang berhasil dihapus']);
    }
} catch (Throwable $e) {
    // Detail error hanya masuk log server, client menerima pesan umum
    error_log($e->getMessage());
    json_response(500, ['success' => false, 'message' => 'Terjadi kesalahan pada server']);
}