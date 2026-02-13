<?php
$title = "Editar usuario";
ob_start();
?>

<h1>Editar usuario</h1>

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
    <input type="text" name="name" value="<?= $user['name'] ?>" required><br><br>

    <label>Email</label><br>
    <input type="email" name="email" value="<?= $user['email'] ?>" required><br><br>

    <label>Rol</label><br>
    <select name="role" required>
        <option value="employee" <?= $user['role'] === 'employee' ? 'selected' : '' ?>>Empleado</option>
        <option value="admin" <?= $user['role'] === 'admin' ? 'selected' : '' ?>>Administrador</option>
    </select><br><br>

    <label>Nueva contraseña (opcional)</label><br>
    <input type="password" name="password"><br><br>

    <button class="btn" type="submit">Actualizar</button>
    <a class="btn" href="index.php?c=user&m=index">Cancelar</a>

</form>

<?php
$content = ob_get_clean();
require '../app/views/layouts/main.php';
