<?php
$title = "Nuevo producto";

ob_start();
?>

<h1>Nuevo producto</h1>

<form method="POST">
    <input type="text" name="name" placeholder="Nombre" required><br><br>
    <input type="text" name="category" placeholder="Categoría" required><br><br>
    <input type="number" name="quantity" min="0" required>

    <button type="submit">Guardar</button>
    <?php if (!empty($errors)): ?>
    <div style="color:red; margin-bottom:15px;">
        <ul>
            <?php foreach ($errors as $error): ?>
                <li><?= $error ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

</form>

<?php
$content = ob_get_clean();
require '../app/views/layouts/main.php';
