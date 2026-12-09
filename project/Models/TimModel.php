<?php

class TimModel {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function getAll() {
        $stmt = $this->conn->prepare("SELECT * FROM tim ORDER BY id ASC");
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getById($id) {
        $stmt = $this->conn->prepare("SELECT * FROM tim WHERE id = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    public function create($nama_tim, $kota_asal) {
        $stmt = $this->conn->prepare("INSERT INTO tim (nama_tim, kota_asal) VALUES (:nama_tim, :kota_asal)");
        return $stmt->execute([
            ':nama_tim' => $nama_tim,
            ':kota_asal' => $kota_asal
        ]);
    }

    public function update($id, $nama_tim, $kota_asal) {
        $stmt = $this->conn->prepare("UPDATE tim SET nama_tim = :nama_tim, kota_asal = :kota_asal WHERE id = :id");
        return $stmt->execute([
            ':id' => $id,
            ':nama_tim' => $nama_tim,
            ':kota_asal' => $kota_asal
        ]);
    }

    public function delete($id) {
        $stmt = $this->conn->prepare("DELETE FROM tim WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }
}