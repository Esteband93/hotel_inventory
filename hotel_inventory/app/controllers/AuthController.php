<?php

require_once '../app/models/User.php';

class AuthController {

    public function login() {

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $email = trim($_POST['email']);
            $password = $_POST['password'];

            // Validación básica
            if (empty($email) || empty($password)) {
                $error = "Todos los campos son obligatorios";
                require '../app/views/auth/login.php';
                return;
            }

            $userModel = new User();
            $user = $userModel->findByEmail($email);

            // Verificar usuario y contraseña
            if ($user && password_verify($password, $user['password'])) {

                session_regenerate_id(true);

                $_SESSION['user'] = [
                    'id'   => $user['id'],
                    'name' => $user['name'],
                    'role' => $user['role']
                ];

                header("Location: index.php?c=dashboard&m=index");
                exit;

            } else {
                $error = "Correo o contraseña incorrectos";
            }
        }

        require '../app/views/auth/login.php';
    }

    public function logout() {
        session_destroy();
        header("Location: index.php");
        exit;
    }
}
