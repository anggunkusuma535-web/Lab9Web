
<?php

// Menghapus seluruh data session
$_SESSION = [];

// Mengakhiri session
session_destroy();

// Kembali ke halaman Login
header('Location: index.php?page=login');
exit;
