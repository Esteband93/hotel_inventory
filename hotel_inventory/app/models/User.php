<?php

require_once '../app/config/Database.php';

class User {

    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    /* =========================
       LOGIN / AUTENTICACIÓN
    ========================= */

    public function findByEmail($email) {
        $stmt = $this->db->prepare(
            "SELECT * FROM users WHERE email = ? LIMIT 1"
        );
        $stmt->execute([$email]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /* =========================
       CRUD DE USUARIOS (ADMIN)
    ========================= */

    // Obtener todos los usuarios
    public function getAll() {
        $stmt = $this->db->prepare(
            "SELECT id, name, email, role, created_at FROM users"
        );
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Obtener usuario por ID
    public function find($id) {
        $stmt = $this->db->prepare(
            "SELECT * FROM users WHERE id = ?"
        );
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Crear usuario
    public function create($data) {
        $stmt = $this->db->prepare(
            "INSERT INTO users (name, email, password, role)
             VALUES (?, ?, ?, ?)"
        );

        return $stmt->execute([
            $data['name'],
            $data['email'],
            password_hash($data['password'], PASSWORD_DEFAULT),
            $data['role']
        ]);
    }

    // Actualizar datos básicos
    public function update($id, $data) {
        $stmt = $this->db->prepare(
            "UPDATE users
             SET name = ?, email = ?, role = ?
             WHERE id = ?"
        );

        return $stmt->execute([
            $data['name'],
            $data['email'],
            $data['role'],
            $id
        ]);
    }

    // Actualizar contraseña
    public function updatePassword($id, $password) {
        $stmt = $this->db->prepare(
            "UPDATE users SET password = ? WHERE id = ?"
        );

        return $stmt->execute([
            password_hash($password, PASSWORD_DEFAULT),
            $id
        ]);
    }

    // Eliminar usuario
    public function delete($id) {
        $stmt = $this->db->prepare(
            "DELETE FROM users WHERE id = ?"
        );
        return $stmt->execute([$id]);
    }
}
