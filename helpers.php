
<?php

// Fungsi konversi Celsius ke Fahrenheit
if (!function_exists('konversiCelciusKeFahrenheit')) {
    function konversiCelciusKeFahrenheit(float $c): float {
        return ($c * 9 / 5) + 32;
    }
}

// Fungsi menentukan status nilai
if (!function_exists('tentukanStatusNilai')) {
    function tentukanStatusNilai(float $nilai): string {
        if ($nilai >= 80) {
            return "Lulus";
        } else {
            return "Tidak Lulus";
        }
    }
}

// Fungsi menghitung total belanja
if (!function_exists('hitungTotal')) {
    function hitungTotal(float $harga, int $jumlah): float {
        return $harga * $jumlah;
    }
}

// Fungsi menyimpan pesan sementara
if (!function_exists('setFlashMessage')) {
    function setFlashMessage($type, $message) {
        $_SESSION['flash'][$type] = $message;
    }
}

// Fungsi menampilkan pesan sementara
if (!function_exists('showFlashMessage')) {
    function showFlashMessage() {

        if (!empty($_SESSION['flash'])) {

            foreach ($_SESSION['flash'] as $type => $message) {

                $color = ($type === 'success') ? 'green' : 'red';

                echo '<div style="
                    padding: 12px;
                    margin: 10px 0;
                    background-color: #f1f1f1;
                    color: ' . $color . ';
                    border-radius: 5px;
                ">';

                echo htmlspecialchars($message);

                echo '</div>';
            }

            unset($_SESSION['flash']);
        }
    }
}
