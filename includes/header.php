
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aplikasi PHP Modular</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 5px;
            background-color: #f4f6f9;
        }

        header {
            background-color: #263b5e;
            color: white;
            padding: 35px 27px;
        }

        nav {
            background-color: #344d73;
            padding: 17px 27px;
        }

        nav a {
            color: white;
            text-decoration: none;
            margin-right: 30px;
            font-size: 18px;
        }

        nav a:hover {
            text-decoration: underline;
        }

        main {
            padding: 25px 35px;
            min-height: 350px;
        }

        footer {
            background-color: #263b5e;
            color: white;
            text-align: center;
            padding: 25px;
            font-size: 18px;
        }


nav a {
    color: white;
    text-decoration: none;
    margin-right: 30px;
    font-size: 18px;
    padding: 10px;
}

nav a:hover {
    background-color: #49658f;
    border-radius: 5px;
}

nav a.active {
    background-color: #1b2c48;
    border-radius: 5px;
    font-weight: bold;
}

    </style>
</head>
<body>

<header>
    <h1>Aplikasi PHP Modular</h1>
    <p>Praktikum Pemrograman Web</p>
</header>


<
<nav>
    <a href="index.php?page=dashboard">Dashboard</a>
    <a href="index.php?page=users">Data User</a>
    <a href="index.php?page=create">Tambah User</a>

    <?php if (!empty($_SESSION['logged_in'])): ?>

        <a href="index.php?page=logout">Logout</a>

    <?php else: ?>

        <a href="index.php?page=login">Login</a>

    <?php endif; ?>
    <a href="edit?id=<?= $user['id'] ?>">Edit</a>
    
</nav>



<main>
