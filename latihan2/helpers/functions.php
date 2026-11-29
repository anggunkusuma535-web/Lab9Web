
<?php

// 1. Mengubah angka menjadi format Rupiah
function formatRupiah($angka) {
    return "Rp " . number_format(
        $angka,
        0,
        ',',
        '.'
    );
}

// 2. Menghitung harga setelah diskon
function hitungDiskon($harga, $persen) {
    $diskon = $harga * $persen / 100;

    return $harga - $diskon;
}

// 3. Memeriksa format email
function validasiEmail($email) {
    return filter_var(
        $email,
        FILTER_VALIDATE_EMAIL
    ) !== false;
}

// 4. Membatasi panjang teks
function ringkasTeks($teks, $panjang = 30) {
    if (strlen($teks) > $panjang) {
        return substr($teks, 0, $panjang) . "...";
    }

    return $teks;
}
