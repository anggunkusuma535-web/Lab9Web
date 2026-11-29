
<?php

require_once __DIR__ . '/../config/database.php';

$id = $_GET['id'] ?? null;

if (!$id || !ctype_digit((string)$id)) {
    die("ID user tidak valid!");
}

// Mengambil data user berdasarkan ID
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$id]);

$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    die("Data user tidak ditemukan!");
}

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

            $sql = "UPDATE users
                    SET nama = ?, email = ?
                    WHERE id = ?";

            $stmt = $pdo->prepare($sql);
            $stmt->execute([$nama, $email, $id]);

            setFlashMessage(
                'success',
                'Data user berhasil diperbarui!'
            );

            header('Location: users');
            exit;

        } catch (PDOException $e) {

            setFlashMessage(
                'error',
                'Data user gagal diperbarui!'
            );

            header('Location: edit?id=' . urlencode($id));
            exit;
        }
    }
}
?>

<h2>Edit Data User</h2>

<?php if ($pesan !== ''): ?>
    <p style="color:red;">
        <?= htmlspecialchars($pesan); ?>
    </p>
<?php endif; ?>

<form method="POST">

    <label>Nama Lengkap</label><br>
    <input type="text" name="nama"
        value="<?= htmlspecialchars($nama ?? $user['nama']); ?>"
        required>

    <br><br>

    <label>Email</label><br>
    <input type="email" name="email"
        value="<?= htmlspecialchars($email ?? $user['email']); ?>"
        required>

    <br><br>

    <button type="submit">Update Data</button>

    <a href="users">Batal</a>

</form>
