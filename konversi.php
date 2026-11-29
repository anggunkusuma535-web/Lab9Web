
<?php

require_once __DIR__ . '/helpers.php';

$suhu = 30;

$hasil = konversiCelciusKeFahrenheit($suhu);

echo "Suhu Celsius: " . $suhu . " &deg;C<br>";
echo "Suhu Fahrenheit: " . $hasil . " &deg;F";

?>
