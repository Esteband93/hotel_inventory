<?php

require_once '../app/models/Inventory.php';

class InventoryController {

    public function __construct() {
        if (!isset($_SESSION['user'])) {
            header("Location: index.php");
            exit;
        }
    }

    public function index() {
        $inventory = new Inventory();
        $items = $inventory->all();

        require '../app/views/inventory/index.php';
    }

    public function create() {

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        $name = clean($_POST['name']);
        $category = clean($_POST['category']);
        $quantity = (int) $_POST['quantity'];

        $errors = [];

        if ($name === '') {
            $errors[] = "El nombre es obligatorio";
        }

        if ($category === '') {
            $errors[] = "La categoría es obligatoria";
        }

        if ($quantity < 0) {
            $errors[] = "La cantidad no puede ser negativa";
        }

        if (empty($errors)) {
            $inventory = new Inventory();
            $inventory->create([
                'name' => $name,
                'category' => $category,
                'quantity' => $quantity
            ]);

            header("Location: index.php?c=inventory&m=index");
            exit;
        }
    }

    require '../app/views/inventory/create.php';
}


    public function edit() {

    $inventory = new Inventory();
    $item = $inventory->find($_GET['id']);

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        $name = clean($_POST['name']);
        $category = clean($_POST['category']);
        $quantity = (int) $_POST['quantity'];

        $errors = [];

        if ($name === '') {
            $errors[] = "El nombre es obligatorio";
        }

        if ($category === '') {
            $errors[] = "La categoría es obligatoria";
        }

        if ($quantity < 0) {
            $errors[] = "La cantidad no puede ser negativa";
        }

        if (empty($errors)) {
            $inventory->update($_GET['id'], [
                'name' => $name,
                'category' => $category,
                'quantity' => $quantity
            ]);

            header("Location: index.php?c=inventory&m=index");
            exit;
        }
    }

    require '../app/views/inventory/edit.php';
}


    public function delete() {

    if (!isAdmin()) {
        die("No tienes permiso para eliminar productos");
    }

    $inventory = new Inventory();
    $inventory->delete($_GET['id']);

    header("Location: index.php?c=inventory&m=index");
    exit;
}



public function exportExcel() {

    requireLogin();

    $inventoryModel = new Inventory();
    $items = $inventoryModel->all();

    header("Content-Type: application/vnd.ms-excel");
    header("Content-Disposition: attachment; filename=inventario.xls");

    echo "ID\tNombre\tCategoria\tCantidad\n";

    foreach ($items as $item) {
        echo "{$item['id']}\t{$item['name']}\t{$item['category']}\t{$item['quantity']}\n";
    }

    exit;
}
}