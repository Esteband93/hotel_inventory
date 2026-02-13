<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title><?= $title ?? 'Dashboard' ?></title>

    <link rel="stylesheet" href="/hotel_inventory/public/css/dashboard.css">
</head>
<body>

<div class="app">

    <!-- Sidebar -->
    <aside class="sidebar">
        <h2 class="logo">HotelSys</h2>

        <nav>
           <a href="index.php?c=dashboard&m=index">Dashboard</a>
           <a href="index.php?c=inventory&m=index">Inventario</a>

             <?php if (isAdmin()): ?>
             <a href="index.php?c=user&m=index">Usuarios</a>
             <?php endif; ?>
        </nav>

        <a class="logout" href="index.php?c=auth&m=logout">Cerrar sesión</a>
    </aside>

    <!-- Contenido -->
    <main class="content">
        <header class="topbar">
            <span>Bienvenido, <?= $_SESSION['user']['name'] ?></span>
        </header>

        <section class="page-content">
            <?php if ($flash = getFlash()): ?>
            <div class="alert <?= $flash['type'] ?>">
            <?= $flash['message'] ?>
        </div>
<?php endif; ?>
            <?= $content ?>
        </section>
    </main>

</div>

</body>
</html>
