
<?php

session_start();

require_once __DIR__ . '/helpers/functions.php';

// Daftar halaman
$routes = [

    'dashboard' => 'views/dashboard.php',

    'users' => 'modules/user/list.php',
    'create' => 'modules/user/add.php',
    'edit' => 'modules/user/edit.php',
    'delete' => 'modules/user/delete.php',

    'login' => 'modules/auth/login.php',
    'logout' => 'modules/auth/logout.php',

    '404' => 'views/404.php'
];

// Mengambil halaman dari URL
$page = $_GET['page'] ?? 'dashboard';

// Memeriksa apakah halaman tersedia
if (
    !is_string($page) ||
    !array_key_exists($page, $routes)
) {
    http_response_code(404);
    $page = '404';
}

// Halaman yang harus login
$protectedPages = [
    'users',
    'create',
    'edit',
    'delete'
];

// Memeriksa status login
if (
    in_array($page, $protectedPages, true) &&
    empty($_SESSION['logged_in'])
) {
    header('Location: index.php?page=login');
    exit;
}

// Mencegah pengguna yang sudah login
// membuka halaman login kembali
if (
    $page === 'login' &&
    !empty($_SESSION['logged_in'])
) {
    header('Location: index.php?page=dashboard');
    exit;
}

// Memanggil template header
require_once __DIR__ . '/views/header.php';

// Memanggil halaman
require __DIR__ . '/' . $routes[$page];

// Memanggil template footer
require_once __DIR__ . '/views/footer.php';

