
<?php
$title = "Usuarios";
ob_start();
?>

<h1>Usuarios</h1>

<a class="btn" href="index.php?c=user&m=create">➕ Nuevo usuario</a>

<div class="table-container">
<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Email</th>
            <th>Rol</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>

    <?php foreach ($users as $user): ?>
        <tr>
            <td><?= $user['id'] ?></td>
            <td><?= $user['name'] ?></td>
            <td><?= $user['email'] ?></td>
            <td><?= ucfirst($user['role']) ?></td>
            <td class="actions">
                <a href="index.php?c=user&m=edit&id=<?= $user['id'] ?>">✏️</a>
                <a href="index.php?c=user&m=delete&id=<?= $user['id'] ?>"
                   onclick="return confirm('¿Eliminar usuario?')">🗑️</a>
            </td>
        </tr>
    <?php endforeach; ?>

    </tbody>
</table>
</div>

<?php
$content = ob_get_clean();
require '../app/views/layouts/main.php';
