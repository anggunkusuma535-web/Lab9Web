
<?php

function hitungTotal($harga, $jumlah) {
    return $harga * $jumlah;
}

$harga = 5000;
$jumlah = 4;

$total = hitungTotal($harga, $jumlah);

echo "Harga barang: Rp" . number_format($harga, 0, ',', '.') . "<br>";
echo "Jumlah barang: " . $jumlah . "<br>";
echo "Total belanja: Rp" . number_format($total, 0, ',', '.');

?>
    