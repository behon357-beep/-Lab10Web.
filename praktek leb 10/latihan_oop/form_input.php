<?php
/**
 * latihan_oop/form_input.php
 * Latihan Praktikum 10: Penggunaan Class Form Dinamis (text, password, radio, select, checkbox, textarea).
 */

require_once __DIR__ . '/../config/Form.php';

$form = new Form('', 'Simpan Data', 'submit', 'btn btn-primary');
$form->addField('nama', 'Nama Lengkap', 'text', [], ['placeholder' => 'Masukkan nama lengkap', 'required' => true]);
$form->addField('email', 'Email', 'email', [], ['placeholder' => 'nama@contoh.com', 'required' => true]);
$form->addField('pass', 'Password', 'password', [], ['placeholder' => 'Masukkan password', 'required' => true]);
$form->addField('jenis_kelamin', 'Jenis Kelamin', 'radio', [
    'L' => 'Laki-laki',
    'P' => 'Perempuan',
]);
$form->addField('agama', 'Agama', 'select', [
    'Islam'   => 'Islam',
    'Kristen' => 'Kristen',
    'Katolik' => 'Katolik',
    'Hindu'   => 'Hindu',
    'Budha'   => 'Budha',
]);
$form->addField('hobi', 'Hobi', 'checkbox', [
    'Membaca'   => 'Membaca',
    'Coding'    => 'Coding',
    'Traveling' => 'Traveling',
]);
$form->addField('alamat', 'Alamat Lengkap', 'textarea', [], ['placeholder' => 'Masukkan alamat lengkap']);

$hasil = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit'])) {
    $hobi = isset($_POST['hobi']) && is_array($_POST['hobi'])
        ? implode(', ', $_POST['hobi'])
        : '-';
    $hasil = [
        'Nama Lengkap'  => $_POST['nama'] ?? '',
        'Email'         => $_POST['email'] ?? '',
        'Jenis Kelamin' => $_POST['jenis_kelamin'] ?? '-',
        'Agama'         => $_POST['agama'] ?? '-',
        'Hobi'          => $hobi,
        'Alamat'        => $_POST['alamat'] ?? '',
    ];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Praktikum 10 - Form Input Mahasiswa (OOP)</title>
    <link href="../assets/style.css" rel="stylesheet" type="text/css">
</head>
<body>
<div class="container">
    <h2>Form Input Mahasiswa (Class Form OOP)</h2>

    <?php if ($hasil !== null): ?>
    <div class="alert alert-success">
        <strong>Data Diterima:</strong><br>
        <?php foreach ($hasil as $k => $v): ?>
            <?= htmlspecialchars($k); ?>: <?= htmlspecialchars($v); ?><br>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>

    <div class="form-card">
        <?php $form->displayForm(); ?>
    </div>
</div>
</body>
</html>
