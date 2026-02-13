<?php
$title = "Crear usuario";
ob_start();
?>

<h1>Crear usuario</h1>

<?php if (!empty($errors)): ?>
    <div style="color:red; margin-bottom:15px;">
        <ul>
            <?php foreach ($errors as $error): ?>
                <li><?= $error ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<form method="POST">

    <label>Nombre</label><br>
    <input type="text" name="name" required><br><br>

    <label>Email</label><br>
    <input type="email" name="email" required><br><br>

    <label>Contraseña</label><br>
    <input type="password" name="password" required><br><br>

    <label>Rol</label><br>
    <select name="role" required>
        <option value="employee">Empleado</option>
        <option value="admin">Administrador</option>
    </select><br><br>

    <button class="btn" type="submit">Guardar</button>
    <a class="btn" href="index.php?c=user&m=index">Cancelar</a>

</form>

<?php
$content = ob_get_clean();
require '../app/views/layouts/main.php';
