
<?php

$pesan = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    // Memeriksa username dan password
    if ($username === 'admin' && $password === '12345') {

        session_regenerate_id(true);

        $_SESSION['logged_in'] = true;
        $_SESSION['username'] = $username;


        setFlashMessage(
            'success',
            'Login berhasil! Selamat datang.'
        );

        header('Location: index.php?page=dashboard');
        exit;

    } else {

        $pesan = 'Username atau password salah!';
    }
}
?>

<h2>Login Pengguna</h2>

<?php if ($pesan !== ''): ?>
    <p style="color:red;">
        <?= htmlspecialchars($pesan); ?>
    </p>
<?php endif; ?>

<form method="POST">

    <label>Username</label><br>
    <input type="text" name="username"
           placeholder="Masukkan username" required>

    <br><br>

    <label>Password</label><br>
    <input type="password" name="password"
           placeholder="Masukkan password" required>

    <br><br>

    <button type="submit">Login</button>

</form>
