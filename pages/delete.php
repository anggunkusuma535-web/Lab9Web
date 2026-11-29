
<?php
require_once __DIR__ . '/../config/database.php';

// Memastikan data dikirim melalui POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Mengambil ID user
    $id = $_POST['id'] ?? '';

    try {
        if (!filter_var($id, FILTER_VALIDATE_INT) || $id <= 0) {
            throw new Exception("ID user tidak valid!");
        }

        // Menghapus data berdasarkan ID
        $sql = "DELETE FROM users WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':id' => $id]);

        // Kembali ke halaman users
        header("Location: index.php?page=users");
        exit;

    } catch (Exception $e) {
        echo "Gagal menghapus data: " . htmlspecialchars($e->getMessage());
    }

} else {
    header("Location: index.php?page=users");
    exit;
}
?>
