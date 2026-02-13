<?php
$title = "Editar producto";

ob_start();
?>

<h1>Editar producto</h1>

<form method="POST">
    <input type="text" name="name" value="<?= $item['name'] ?>" required><br><br>
    <input type="text" name="category" value="<?= $item['category'] ?>" required><br><br>
    <input type="number" name="quantity" value="<?= $item['quantity'] ?>" min="0" required>

    <button type="submit">Actualizar</button>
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
