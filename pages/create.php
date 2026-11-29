
<?php

require_once __DIR__ . '/../config/database.php';

$pesan = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nama = trim($_POST['nama'] ?? '');
    $email = trim($_POST['email'] ?? '');

    if ($nama === '' || $email === '') {

        $pesan = "Nama dan email wajib diisi!";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $pesan = "Format email tidak valid!";

    } else {

        try {

            $sql = "INSERT INTO users (nama, email)
                    VALUES (:nama, :email)";

            $stmt = $pdo->prepare($sql);

            $stmt->execute([
                ':nama' => $nama,
                ':email' => $email
            ]);

            // Menampilkan pesan berhasil
            setFlashMessage(
                'success',
                'Data user berhasil ditambahkan!'
            );

            header('Location: index.php?page=users');
            exit;

        } catch (PDOException $e) {

            // Menampilkan pesan gagal
            setFlashMessage(
                'error',
                'Data user gagal ditambahkan!'
            );

            header('Location: index.php?page=create');
            exit;
        }
    }
}
?>

<h2>Tambah Data User</h2>

<?php if ($pesan !== ''): ?>
    <p style="color:red;">
        <?= htmlspecialchars($pesan); ?>
    </p>
<?php endif; ?>

<form method="POST">

    <label>Nama Lengkap</label><br>
    <input type="text" name="nama"
           placeholder="Masukkan nama" required>

    <br><br>

    <label>Email</label><br>
    <input type="email" name="email"
           placeholder="Masukkan email" required>

    <br><br>

    <button type="submit">Simpan Data</button>

    <a href="index.php?page=users">Batal</a>

</form>
