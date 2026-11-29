
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Lab9Web - PHP Modular</title>

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f4f6f8;
        }

        header {
            background: #344d70;
            color: white;
            padding: 20px;
        }

        nav {
            background: #52749d;
            padding: 15px;
        }

        nav a {
            color: white;
            text-decoration: none;
            padding: 10px 15px;
            margin-right: 5px;
        }

        nav a:hover {
            background: #344d70;
            border-radius: 5px;
        }

        nav a.active {
            background: #1b2c48;
            border-radius: 5px;
            font-weight: bold;
        }

        main {
            padding: 30px;
            min-height: 350px;
        }

        footer {
            background: #344d70;
            color: white;
            padding: 15px;
            text-align: center;
        }
    </style>
</head>

<body>

<header>
    <h1>Aplikasi PHP Modular</h1>
</header>

<nav>

    <a href="index.php?page=dashboard"
       class="<?= $page === 'dashboard' ? 'active' : '' ?>">
        Dashboard
    </a>

    <a href="index.php?page=users"
       class="<?= $page === 'users' ? 'active' : '' ?>">
        Data User
    </a>

    <a href="index.php?page=create"
       class="<?= $page === 'create' ? 'active' : '' ?>">
        Tambah User
    </a>

    <?php if (!empty($_SESSION['logged_in'])): ?>

        <a href="index.php?page=logout">Logout</a>

    <?php else: ?>

        <a href="index.php?page=login"
           class="<?= $page === 'login' ? 'active' : '' ?>">
            Login
        </a>

    <?php endif; ?>

</nav>

<main>

<?php showFlashMessage(); ?>
