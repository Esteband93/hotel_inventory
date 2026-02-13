<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Iniciar sesión</title>
    <link rel="stylesheet" href="/hotel_inventory/public/css/login.css">

</head>
<body>

<div class="login-page">

    <div class="login-box">

        <h2>Iniciar sesión</h2>

        <?php if (isset($error)): ?>
            <div class="error"><?= $error ?></div>
        <?php endif; ?>

        <form method="POST">
            <input type="email" name="email" placeholder="Correo" required>
            <input type="password" name="password" placeholder="Contraseña" required>

            <button type="submit">Iniciar sesión</button>
        </form>

    </div>

</div>

</body>
</html>
