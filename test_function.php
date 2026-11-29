
<?php

require_once __DIR__ . '/helpers.php';

// Menguji fungsi konversi suhu
$suhu = 30;
$fahrenheit = konversiCelciusKeFahrenheit($suhu);

echo "<h3>Pengujian Function PHP</h3>";

echo "1. Konversi Suhu<br>";
echo "Celsius: $suhu &deg;C<br>";
echo "Fahrenheit: $fahrenheit &deg;F<br><br>";

// Menguji fungsi status nilai
$nilai = 80;

echo "2. Status Nilai<br>";
echo "Nilai: $nilai<br>";
echo "Predikat: " . tentukanStatusNilai($nilai) . "<br><br>";

// Menguji fungsi total belanja
$harga = 5000;
$jumlah = 4;

echo "3. Total Belanja<br>";
echo "Harga: Rp" . number_format($harga, 0, ',', '.') . "<br>";
echo "Jumlah: $jumlah<br>";
echo "Total: Rp" . number_format(hitungTotal($harga, $jumlah), 0, ',', '.');

?>
