<?php

class GameModel {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function getAll() {
        $stmt = $this->conn->prepare("SELECT * FROM game ORDER BY id ASC");
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getById($id) {
        $stmt = $this->conn->prepare("SELECT * FROM game WHERE id = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    public function create($nama_game, $genre) {
        $stmt = $this->conn->prepare("INSERT INTO game (nama_game, genre) VALUES (:nama_game, :genre)");
        return $stmt->execute([
            ':nama_game' => $nama_game,
            ':genre' => $genre
        ]);
    }

    public function update($id, $nama_game, $genre) {
        $stmt = $this->conn->prepare("UPDATE game SET nama_game = :nama_game, genre = :genre WHERE id = :id");
        return $stmt->execute([
            ':id' => $id,
            ':nama_game' => $nama_game,
            ':genre' => $genre
        ]);
    }

    public function delete($id) {
        $stmt = $this->conn->prepare("DELETE FROM game WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }
}