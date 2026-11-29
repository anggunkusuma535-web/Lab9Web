
<?php

require_once __DIR__ . '/../config/database.php';

$stmt = $pdo->query("SELECT * FROM users ORDER BY id DESC");
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<h2>Data User</h2>

<a href="create">+ Tambah User</a>

<br><br>

<p>Berikut adalah daftar pengguna yang tersimpan
di dalam database.</p>

<a href="dashboard">Kembali ke Dashboard</a>

<br><br>

<table border="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>Nama</th>
        <th>Email</th>
        <th>Tanggal Dibuat</th>
        <th>Aksi</th>
    </tr>

    <?php foreach ($users as $user): ?>
    <tr>
        <td><?= htmlspecialchars($user['id']) ?></td>
        <td><?= htmlspecialchars($user['nama']) ?></td>
        <td><?= htmlspecialchars($user['email']) ?></td>
        <td><?= htmlspecialchars($user['created_at']) ?></td>

        <td>
            <a href="edit?id=<?= urlencode($user['id']) ?>">
                Edit
            </a>

            <form method="POST"
                  action="delete"
                  style="display:inline;"
                  onsubmit="return confirm('Yakin ingin menghapus data ini?');">

                <input type="hidden"
                       name="id"
                       value="<?= htmlspecialchars($user['id']) ?>">

                <button type="submit">Delete</button>
            </form>
        </td>
    </tr>
    <?php endforeach; ?>
</table>
