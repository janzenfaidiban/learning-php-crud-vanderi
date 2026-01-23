<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Admin Panel - My Website</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <style>
        nav a { margin-right: 15px; text-decoration: none; color: blue; }
        footer { margin-top: 50px; border-top: 1px solid #ccc; padding-top: 10px; }
    </style>
</head>
<body>
    <header>
        <h1>Admin Area</h1>
        <?php if (isset($_GET['page'])) { ?>
        <nav>
            <a href="index.php?page=dashboard">Dashboard</a>
            <a href="index.php?page=user_manage">Kelola User</a>
            <a href="index.php?page=gallery_manage">Kelola Galeri</a>
            <a href="index.php?page=contact">Kontak</a>
            
            <a href="../index.php" class="logout">Logout</a>
        </nav>
        <?php } ?>
    </header>
    <hr>