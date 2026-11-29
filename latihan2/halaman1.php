
<?php

// Memanggil library function
require_once __DIR__ . '/helpers/functions.php';

$harga = 100000;
$persenDiskon = 20;

$hargaSetelahDiskon = hitungDiskon(
    $harga,
    $persenDiskon
);

$namaProduk = "Produk Elektronik Terbaru dengan Kualitas Terbaik";

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Halaman 1 - Informasi Produk</title>
</head>
<body>

    <h2>Informasi Produk</h2>

    <p>Nama Produk:
        <?= htmlspecialchars($namaProduk); ?>
    </p>

    <p>Nama Produk Setelah Diringkas:
        <?= htmlspecialchars(ringkasTeks($namaProduk, 20)); ?>
    </p>

    <p>Harga Awal:
        <?= formatRupiah($harga); ?>
    </p>

    <p>Diskon:
        <?= $persenDiskon; ?>%
    </p>

    <p>Harga Setelah Diskon:
        <?= formatRupiah($hargaSetelahDiskon); ?>
    </p>

</body>
</html>
