<?php
/**
 * latihan_oop/mobil.php
 * Latihan Praktikum 10: Pengenalan Class, Object, Property, Constructor, dan Method.
 */

class Mobil
{
    private $warna;
    private $merk;
    private $harga;

    public function __construct($warna = "Biru", $merk = "BMW", $harga = 10000000)
    {
        $this->warna = $warna;
        $this->merk  = $merk;
        $this->harga = $harga;
    }

    public function gantiWarna($warnaBaru)
    {
        $this->warna = $warnaBaru;
    }

    public function tampilkanInfo()
    {
        echo "Merk: " . htmlspecialchars($this->merk) . "<br>";
        echo "Warna: " . htmlspecialchars($this->warna) . "<br>";
        echo "Harga: Rp " . number_format($this->harga, 0, ',', '.');
    }
}

$mobilA = new Mobil();
$mobilB = new Mobil("Hijau", "Toyota", 250000000);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Praktikum 10 - Class Mobil (OOP)</title>
    <link href="../assets/style.css" rel="stylesheet" type="text/css">
</head>
<body>
<div class="container">
    <h2>Praktikum 10 — Class &amp; Object (Mobil)</h2>

    <div class="card-grid">
        <div class="card">
            <h3>Mobil pertama</h3>
            <?php $mobilA->tampilkanInfo(); ?>
        </div>

        <div class="card">
            <h3>Mobil pertama setelah ganti warna</h3>
            <?php
            $mobilA->gantiWarna("Merah");
            $mobilA->tampilkanInfo();
            ?>
        </div>

        <div class="card">
            <h3>Mobil kedua</h3>
            <?php $mobilB->tampilkanInfo(); ?>
        </div>
    </div>
</div>
</body>
</html>
