<?php
// views/laporan.php — Halaman Laporan Praktikum PHP Modular
if (session_status() === PHP_SESSION_NONE) session_start();
if (!defined('BASE_URL')) define('BASE_URL', './app.php?');
$page_title = 'Laporan Praktikum';
include_once __DIR__ . '/header.php';
?>

<style>
/* Tambahan style khusus halaman laporan */
.lap-section {
    margin-bottom: 36px;
    border: 1px solid #dce4ec;
    border-radius: 6px;
    overflow: hidden;
}
.lap-section-title {
    background: #eaf2f8;
    color: #145a86;
    font-size: 1rem;
    font-weight: 700;
    padding: 12px 18px;
    margin: 0;
    border-bottom: 1px solid #dce4ec;
    display: flex;
    align-items: center;
    gap: 8px;
}
.lap-body {
    padding: 18px;
    background: #fff;
}
.lap-body p {
    margin: 0 0 12px;
    font-size: 14px;
    color: #37474f;
    line-height: 1.7;
}
.lap-body ul {
    margin: 0 0 12px 20px;
    font-size: 14px;
    color: #37474f;
    line-height: 1.8;
}
.lap-img {
    display: block;
    max-width: 100%;
    border: 1px solid #dce4ec;
    border-radius: 4px;
    margin: 12px 0;
    box-shadow: 0 2px 6px rgba(0,0,0,0.07);
}
.lap-img-caption {
    font-size: 12px;
    color: #78909c;
    text-align: center;
    margin-top: -8px;
    margin-bottom: 12px;
    font-style: italic;
}
.lap-cover {
    background: linear-gradient(135deg, #145a86 0%, #1e88c8 100%);
    color: #fff;
    padding: 32px 24px;
    border-radius: 6px;
    margin-bottom: 28px;
    text-align: center;
}
.lap-cover h1 { margin: 0 0 8px; font-size: 1.6rem; }
.lap-cover p  { margin: 0; font-size: 14px; opacity: .85; }
.lap-cover .lap-meta { margin-top: 16px; font-size: 13px; opacity: .8; }
.badge-topic {
    display: inline-block;
    background: #145a86;
    color: #fff;
    font-size: 11px;
    padding: 2px 8px;
    border-radius: 3px;
    margin-right: 4px;
}
.two-col {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 16px;
}
@media(max-width:680px){ .two-col { grid-template-columns: 1fr; } }
</style>

<!-- Cover Laporan -->
<div class="lap-cover">
    <h1>📋 Laporan Praktikum 9</h1>
    <p>PHP Modular — Arsitektur MVC Sederhana dengan Include & Router</p>
    <div class="lap-meta">
        Mata Kuliah: Pemrograman Web &nbsp;|&nbsp;
        Tahun: <?= date('Y'); ?>
    </div>
</div>

<!-- ══════════════════════════════════════════════════════
     1. PENDAHULUAN
══════════════════════════════════════════════════════ -->
<div class="lap-section">
    <h2 class="lap-section-title">📌 1. Pendahuluan</h2>
    <div class="lap-body">
        <p>
            Praktikum ini membahas konsep <strong>PHP Modular</strong>, yaitu teknik memisahkan kode PHP
            menjadi beberapa file/modul yang masing-masing memiliki tanggung jawab tersendiri.
            Pendekatan ini membuat kode lebih terorganisir, mudah dirawat, dan dapat digunakan ulang
            (<em>reusable</em>).
        </p>
        <p>Konsep utama yang dipelajari:</p>
        <ul>
            <li><strong>Pemisahan layout</strong> — header dan footer dipisah ke file tersendiri</li>
            <li><strong>Modul fitur</strong> — setiap fitur (auth, user/barang) ada di folder modul masing-masing</li>
            <li><strong>Router sederhana</strong> — satu file <code>app.php</code> menangani semua navigasi via <code>?page=xxx</code></li>
            <li><strong>Helper function</strong> — fungsi-fungsi umum dikumpulkan di <code>helpers/function.php</code></li>
            <li><strong>Koneksi terpusat</strong> — koneksi database hanya di satu tempat (<code>config/koneksi.php</code>)</li>
        </ul>
    </div>
</div>

<!-- ══════════════════════════════════════════════════════
     2. STRUKTUR FOLDER
══════════════════════════════════════════════════════ -->
<div class="lap-section">
    <h2 class="lap-section-title">📁 2. Struktur Folder Proyek</h2>
    <div class="lap-body">
        <p>
            Berikut adalah perbandingan struktur folder antara proyek <strong>TaskFlow</strong>
            (referensi/contoh) dan proyek <strong>lab8_php_database</strong> (proyek yang dikerjakan).
            Keduanya menggunakan pola modular yang serupa dengan pemisahan folder
            <code>assets/</code>, <code>config/</code>, <code>helpers/</code>, <code>modules/</code>, dan <code>views/</code>.
        </p>

        <div class="two-col">
            <div>
                <img src="./assets/img/08_struktur_taskflow.png" class="lap-img"
                     alt="Struktur Folder TaskFlow">
                <p class="lap-img-caption">Gambar 1a — Struktur folder proyek TaskFlow (referensi)</p>
            </div>
            <div>
                <img src="./assets/img/07_struktur_lab8.png" class="lap-img"
                     alt="Struktur Folder lab8_php_database">
                <p class="lap-img-caption">Gambar 1b — Struktur folder proyek lab8_php_database</p>
            </div>
        </div>

        <p>
            Perbedaan utama: proyek lab8 memiliki modul <code>user/</code> yang menangani
            data barang (tambah, ubah, hapus, list), sedangkan TaskFlow memiliki modul untuk
            manajemen tugas.
        </p>
    </div>
</div>

<!-- ══════════════════════════════════════════════════════
     3. KONEKSI DATABASE
══════════════════════════════════════════════════════ -->
<div class="lap-section">
    <h2 class="lap-section-title">🗄️ 3. Database &amp; Koneksi</h2>
    <div class="lap-body">
        <p>
            Database yang digunakan adalah <strong>MySQL</strong> melalui <strong>phpMyAdmin</strong>.
            File koneksi disimpan di <code>config/koneksi.php</code> dan di-<em>include</em>
            oleh semua modul yang membutuhkan akses database, sehingga konfigurasi hanya
            perlu diubah di satu tempat.
        </p>
        <img src="./assets/img/10_phpmyadmin.jpg" class="lap-img"
             alt="phpMyAdmin - Database taskflow">
        <p class="lap-img-caption">Gambar 2 — phpMyAdmin menampilkan struktur database (tabel <code>users</code> pada database taskflow)</p>
        <p>
            Koneksi menggunakan fungsi <code>mysqli_connect()</code> dengan parameter host, username,
            password, dan nama database. Variabel <code>$conn</code> yang dihasilkan kemudian
            digunakan di seluruh file modul untuk melakukan query ke database.
        </p>
        <ul>
            <li>Host: <code>localhost</code></li>
            <li>User: <code>root</code></li>
            <li>Database: <code>latihan1</code> (lab8) / <code>taskflow</code> (referensi)</li>
        </ul>
    </div>
</div>

<!-- ══════════════════════════════════════════════════════
     4. VIEWS — HEADER
══════════════════════════════════════════════════════ -->
<div class="lap-section">
    <h2 class="lap-section-title">🧩 4. Views — Header &amp; Navbar</h2>
    <div class="lap-body">
        <p>
            File <code>views/header.php</code> berisi bagian atas halaman yang digunakan
            bersama oleh semua halaman (modular). Header memuat tag <code>&lt;html&gt;</code>,
            <code>&lt;head&gt;</code>, link ke CSS, dan elemen navigasi (<em>navbar</em>).
            Dengan memisahkan header ke file tersendiri, setiap perubahan pada tampilan atas
            cukup dilakukan sekali dan langsung berlaku di semua halaman.
        </p>

        <img src="./assets/img/04_header_code.png" class="lap-img"
             alt="Kode header.php">
        <p class="lap-img-caption">Gambar 3a — Kode sumber <code>views/header.php</code></p>

        <img src="./assets/img/03_navbar_tampilan.png" class="lap-img"
             alt="Tampilan Navbar">
        <p class="lap-img-caption">Gambar 3b — Tampilan navbar di browser (menu Dashboard, Data Barang, Tambah Barang)</p>

        <p>
            Navbar menggunakan class <code>.main-nav</code> dari CSS, dengan link yang
            otomatis mendapat class <code>active</code> sesuai halaman yang sedang dibuka,
            menggunakan kondisi <code>$_GET['page']</code>.
        </p>
    </div>
</div>

<!-- ══════════════════════════════════════════════════════
     5. VIEWS — FOOTER
══════════════════════════════════════════════════════ -->
<div class="lap-section">
    <h2 class="lap-section-title">🧩 5. Views — Footer</h2>
    <div class="lap-body">
        <p>
            File <code>views/footer.php</code> berisi bagian penutup halaman, yaitu tag
            penutup <code>&lt;/main&gt;</code>, informasi copyright, dan tag penutup
            <code>&lt;/body&gt;</code> serta <code>&lt;/html&gt;</code>.
            Seperti header, footer juga di-<em>include</em> di akhir setiap halaman agar
            tampilan konsisten.
        </p>

        <img src="./assets/img/05_footer_code.png" class="lap-img"
             alt="Kode footer.php">
        <p class="lap-img-caption">Gambar 4a — Kode sumber <code>views/footer.php</code></p>

        <img src="./assets/img/01_footer_tampilan.png" class="lap-img"
             alt="Tampilan Footer">
        <p class="lap-img-caption">Gambar 4b — Tampilan footer di browser</p>

        <p>
            Footer menampilkan teks <em>"© [Tahun] Toko Barang — Praktikum PHP Modular"</em>
            dengan tahun yang dihasilkan otomatis menggunakan fungsi PHP <code>date('Y')</code>.
        </p>
    </div>
</div>

<!-- ══════════════════════════════════════════════════════
     6. VIEWS — DASHBOARD
══════════════════════════════════════════════════════ -->
<div class="lap-section">
    <h2 class="lap-section-title">📊 6. Views — Dashboard</h2>
    <div class="lap-body">
        <p>
            Halaman <code>views/dashboard.php</code> adalah halaman utama yang menampilkan
            statistik ringkasan data barang, yaitu total jenis barang, total stok, dan total
            nilai inventori. Dashboard juga menampilkan tabel barang per kategori dan 5 barang
            dengan stok terendah.
        </p>
        <p>
            Dashboard mengambil data dari database menggunakan fungsi helper <code>db_count()</code>
            dan <code>db_sum()</code> yang didefinisikan di <code>helpers/function.php</code>,
            sehingga kode lebih bersih dan mudah dibaca.
        </p>

        <img src="./assets/img/06_dashboard_code.png" class="lap-img"
             alt="Kode dashboard.php">
        <p class="lap-img-caption">Gambar 5a — Kode sumber <code>views/dashboard.php</code></p>

        <img src="./assets/img/02_dashboard_tampilan.png" class="lap-img"
             alt="Tampilan Dashboard">
        <p class="lap-img-caption">Gambar 5b — Tampilan dashboard di browser (statistik barang)</p>
    </div>
</div>

<!-- ══════════════════════════════════════════════════════
     7. REFERENSI TASKFLOW
══════════════════════════════════════════════════════ -->
<div class="lap-section">
    <h2 class="lap-section-title">🔗 7. Referensi — Proyek TaskFlow</h2>
    <div class="lap-body">
        <p>
            Proyek <strong>TaskFlow</strong> digunakan sebagai referensi implementasi PHP Modular
            untuk manajemen tugas pribadi. Pola yang sama diterapkan: router utama, modul auth
            (login/logout), modul user (CRUD tugas), serta views header dan footer.
        </p>

        <div class="two-col">
            <div>
                <img src="./assets/img/09_taskflow_tampilan.png" class="lap-img"
                     alt="Tampilan TaskFlow">
                <p class="lap-img-caption">Gambar 6a — Tampilan dashboard TaskFlow di browser</p>
            </div>
            <div>
                <img src="./assets/img/11_dashboard_index_code.png" class="lap-img"
                     alt="Kode index.php TaskFlow">
                <p class="lap-img-caption">Gambar 6b — Kode index/dashboard TaskFlow dengan <code>require_once</code> header & footer</p>
            </div>
        </div>

        <p>
            Perbedaan utama antara TaskFlow dan lab8: TaskFlow menggunakan
            <code>require_once __DIR__ . '/views/header.php'</code> (path absolut),
            sedangkan lab8 menggunakan sistem router <code>app.php</code> yang lebih
            terpusat untuk mengelola semua halaman.
        </p>

        <img src="./assets/img/12_dashboard_code2.png" class="lap-img"
             alt="Kode dashboard lengkap">
        <p class="lap-img-caption">Gambar 7 — Kode dashboard lengkap dengan fungsi statistik modular</p>
    </div>
</div>

<!-- ══════════════════════════════════════════════════════
     8. KESIMPULAN
══════════════════════════════════════════════════════ -->
<div class="lap-section">
    <h2 class="lap-section-title">✅ 8. Kesimpulan</h2>
    <div class="lap-body">
        <p>
            Dari praktikum ini dapat disimpulkan bahwa pendekatan <strong>PHP Modular</strong>
            memberikan banyak keuntungan dibanding PHP konvensional (semua kode dalam satu file):
        </p>
        <ul>
            <li>✅ <strong>Maintainability</strong> — kode mudah diperbaiki karena setiap bagian terpisah</li>
            <li>✅ <strong>Reusability</strong> — header, footer, dan helper dapat digunakan ulang</li>
            <li>✅ <strong>Readability</strong> — kode lebih mudah dibaca karena setiap file fokus pada satu tugas</li>
            <li>✅ <strong>Scalability</strong> — fitur baru mudah ditambahkan dengan membuat modul baru</li>
            <li>✅ <strong>Separation of Concerns</strong> — logika, tampilan, dan konfigurasi terpisah</li>
        </ul>
        <p>
            Pola modular ini merupakan dasar dari framework PHP modern seperti
            Laravel, CodeIgniter, dan Symfony yang mengimplementasikan arsitektur MVC
            (Model–View–Controller) secara lebih penuh.
        </p>
    </div>
</div>

<?php include_once __DIR__ . '/footer.php'; ?>
