<?php
$title = "Inventario";

ob_start();
?>

<h1>Inventario</h1>

<?php if (isAdmin()): ?>
    <a class="btn" href="index.php?c=inventory&m=create">➕ Nuevo producto</a>
<?php endif; ?>

<a class="btn" href="index.php?c=inventory&m=exportExcel">
    📊 Exportar a Excel
</a>

<div class="table-container">
<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Categoría</th>
            <th>Cantidad</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>


    <?php foreach ($items as $item): ?>
        <tr>
            <td><?= $item['id'] ?></td>
            <td><?= $item['name'] ?></td>
            <td><?= $item['category'] ?></td>
            <td><?= $item['quantity'] ?></td>
            <td class="actions">
            <?php if (isAdmin()): ?>
                 <a href="index.php?c=inventory&m=edit&id=<?= $item['id'] ?>">✏️</a>
                  <a href="index.php?c=inventory&m=delete&id=<?= $item['id'] ?>"
                     onclick="return confirm('¿Eliminar producto?')">🗑️</a>
                       <?php else: ?>
                        <span>-</span>
                        <?php endif; ?>
                           </td>

        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
</div>


<?php
$content = ob_get_clean();
require '../app/views/layouts/main.php';
