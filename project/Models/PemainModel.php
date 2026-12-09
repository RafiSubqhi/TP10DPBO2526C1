<?php

class PemainModel {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function getAll() {
        $sql = "SELECT pemain.*, tim.nama_tim 
                FROM pemain 
                JOIN tim ON pemain.id_tim = tim.id 
                ORDER BY pemain.id ASC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getById($id) {
        $stmt = $this->conn->prepare("SELECT * FROM pemain WHERE id = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    public function create($id_tim, $nickname, $role) {
        $stmt = $this->conn->prepare("INSERT INTO pemain (id_tim, nickname, role) VALUES (:id_tim, :nickname, :role)");
        return $stmt->execute([
            ':id_tim' => $id_tim,
            ':nickname' => $nickname,
            ':role' => $role
        ]);
    }

    public function update($id, $id_tim, $nickname, $role) {
        $stmt = $this->conn->prepare("UPDATE pemain SET id_tim = :id_tim, nickname = :nickname, role = :role WHERE id = :id");
        return $stmt->execute([
            ':id' => $id,
            ':id_tim' => $id_tim,
            ':nickname' => $nickname,
            ':role' => $role
        ]);
    }

    public function delete($id) {
        $stmt = $this->conn->prepare("DELETE FROM pemain WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }
}