
<?php

// Memanggil library function
require_once __DIR__ . '/helpers/functions.php';

$email1 = "pengguna@gmail.com";
$email2 = "pengguna123";

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Halaman 2 - Validasi Pengguna</title>
</head>
<body>

    <h2>Validasi Email Pengguna</h2>

    <p>Email pertama:
        <?= htmlspecialchars($email1); ?>
    </p>

    <?php if (validasiEmail($email1)): ?>
        <p style="color: green;">
            Email pertama valid.
        </p>
    <?php else: ?>
        <p style="color: red;">
            Email pertama tidak valid.
        </p>
    <?php endif; ?>

    <hr>

    <p>Email kedua:
        <?= htmlspecialchars($email2); ?>
    </p>

    <?php if (validasiEmail($email2)): ?>
        <p style="color: green;">
            Email kedua valid.
        </p>
    <?php else: ?>
        <p style="color: red;">
            Email kedua tidak valid.
        </p>
    <?php endif; ?>

    <hr>

    <h3>Contoh Format Rupiah</h3>

    <p>
        <?= formatRupiah(250000); ?>
    </p>

</body>
</html>
