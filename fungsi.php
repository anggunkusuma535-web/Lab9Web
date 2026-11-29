
<?php

function tampilkanPesan() {
    echo "Selamat belajar PHP Function!";
}

function sapaPengguna($nama) {
    echo "<br>Halo, " . $nama . "! Selamat datang.";
}

function hitungLuasPersegi($sisi) {
    return $sisi * $sisi;
}

tampilkanPesan();
sapaPengguna("Anggun");

$luas = hitungLuasPersegi(5);

echo "<br>Luas persegi adalah: " . $luas;

?>
