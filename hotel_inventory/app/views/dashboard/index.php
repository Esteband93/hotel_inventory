<?php
$title = "Dashboard";

ob_start();
?>

<h1>Dashboard</h1>
<p>Bienvenido al sistema de gestión del hotel.</p>

<div style="margin-top:20px;">
    <p><strong>Rol:</strong> <?= $_SESSION['user']['role'] ?></p>
</div>

<?php
$content = ob_get_clean();
require '../app/views/layouts/main.php';
