<?php

require_once '../app/config/Database.php';

class Inventory {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function all() {
        $stmt = $this->db->query("SELECT * FROM inventory ORDER BY id DESC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function create($data) {
        $stmt = $this->db->prepare(
            "INSERT INTO inventory (name, category, quantity) VALUES (?, ?, ?)"
        );
        return $stmt->execute([
            $data['name'],
            $data['category'],
            $data['quantity']
        ]);
    }

    public function find($id) {
        $stmt = $this->db->prepare("SELECT * FROM inventory WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function update($id, $data) {
        $stmt = $this->db->prepare(
            "UPDATE inventory SET name=?, category=?, quantity=? WHERE id=?"
        );
        return $stmt->execute([
            $data['name'],
            $data['category'],
            $data['quantity'],
            $id
        ]);
    }

    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM inventory WHERE id=?");
        return $stmt->execute([$id]);
    }
}
