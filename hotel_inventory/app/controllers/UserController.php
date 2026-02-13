<?php

require_once '../app/models/User.php';

class UserController {

    public function index() {

        requireLogin();

        if (!isAdmin()) {
            die("No tienes permiso para acceder a usuarios");
        }

        $userModel = new User();
        $users = $userModel->getAll();

        require '../app/views/users/index.php';
    }

    public function create() {

        if (!isAdmin()) {
            die("No tienes permiso");
        }

        $errors = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $name = clean($_POST['name']);
            $email = clean($_POST['email']);
            $password = $_POST['password'];
            $role = $_POST['role'];

            if ($name === '') $errors[] = "Nombre obligatorio";
            if ($email === '') $errors[] = "Email obligatorio";
            if ($password === '') $errors[] = "Password obligatorio";

            if (empty($errors)) {
                $userModel = new User();
                $userModel->create([
                    'name' => $name,
                    'email' => $email,
                    'password' => $password,
                    'role' => $role
                ]);

                setFlash("Usuario creado correctamente");
                header("Location: index.php?c=user&m=index");
                exit;

            }
        }

        require '../app/views/users/create.php';
    }

    public function edit() {

        if (!isAdmin()) {
            die("No tienes permiso");
        }

        $userModel = new User();
        $user = $userModel->find($_GET['id']);
        $errors = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $name = clean($_POST['name']);
            $email = clean($_POST['email']);
            $role = $_POST['role'];
            $password = $_POST['password'];

            if ($name === '') $errors[] = "Nombre obligatorio";
            if ($email === '') $errors[] = "Email obligatorio";

            if (empty($errors)) {
                $userModel->update($_GET['id'], [
                    'name' => $name,
                    'email' => $email,
                    'role' => $role
                ]);

                if ($password !== '') {
                    $userModel->updatePassword($_GET['id'], $password);
                }

                setFlash("Usuario editado correctamente");
                header("Location: index.php?c=user&m=index");
                exit;

            }
        }

        require '../app/views/users/edit.php';
    }

    public function delete() {

        if (!isAdmin()) {
            die("No tienes permiso");
        }

        $userModel = new User();
        $userModel->delete($_GET['id']);

        setFlash("Usuario eliminado correctamente");
        header("Location: index.php?c=user&m=index");
        exit;

    }
}
