<?php

class PertandinganModel {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function getAll() {
        $sql = "SELECT pertandingan.*, tim.nama_tim, game.nama_game 
                FROM pertandingan 
                JOIN tim ON pertandingan.id_tim = tim.id 
                JOIN game ON pertandingan.id_game = game.id 
                ORDER BY pertandingan.id ASC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getById($id) {
        $stmt = $this->conn->prepare("SELECT * FROM pertandingan WHERE id = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    public function create($id_tim, $id_game, $tanggal_tanding, $skor) {
        $sql = "INSERT INTO pertandingan (id_tim, id_game, tanggal_tanding, skor) 
                VALUES (:id_tim, :id_game, :tanggal_tanding, :skor)";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            ':id_tim' => $id_tim,
            ':id_game' => $id_game,
            ':tanggal_tanding' => $tanggal_tanding,
            ':skor' => $skor
        ]);
    }

    public function update($id, $id_tim, $id_game, $tanggal_tanding, $skor) {
        $sql = "UPDATE pertandingan 
                SET id_tim = :id_tim, id_game = :id_game, tanggal_tanding = :tanggal_tanding, skor = :skor 
                WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            ':id' => $id,
            ':id_tim' => $id_tim,
            ':id_game' => $id_game,
            ':tanggal_tanding' => $tanggal_tanding,
            ':skor' => $skor
        ]);
    }

    public function delete($id) {
        $stmt = $this->conn->prepare("DELETE FROM pertandingan WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }
}