CREATE DATABASE IF NOT EXISTS esports_db;
USE esports_db;

CREATE TABLE tim (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    nama_tim VARCHAR(100) NOT NULL,
    kota_asal VARCHAR(100) NOT NULL
);

CREATE TABLE game (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    nama_game VARCHAR(100) NOT NULL,
    genre VARCHAR(50) NOT NULL
);

CREATE TABLE pemain (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    id_tim INT(11) NOT NULL,
    nickname VARCHAR(100) NOT NULL,
    role VARCHAR(50) NOT NULL,
    FOREIGN KEY (id_tim) REFERENCES tim(id) ON DELETE CASCADE ON UPDATE CASCADE
);

CREATE TABLE pertandingan (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    id_tim INT(11) NOT NULL,
    id_game INT(11) NOT NULL,
    tanggal_tanding DATE NOT NULL,
    skor INT(11) NOT NULL,
    FOREIGN KEY (id_tim) REFERENCES tim(id) ON DELETE CASCADE ON UPDATE CASCADE,
    FOREIGN KEY (id_game) REFERENCES game(id) ON DELETE CASCADE ON UPDATE CASCADE
);

INSERT INTO tim (nama_tim, kota_asal) VALUES
('Garuda Esports', 'Bandung'),
('Nusantara Rex', 'Jakarta'),
('Maung Cyber', 'Surabaya');

INSERT INTO game (nama_game, genre) VALUES
('Mobile Legends', 'MOBA'),
('Valorant', 'Tactical FPS'),
('PUBG Mobile', 'Battle Royale');

INSERT INTO pemain (id_tim, nickname, role) VALUES
(1, 'KairiID', 'Jungler'),
(1, 'SanzKuy', 'Midlaner'),
(2, 'ForsakenX', 'Duelist');

INSERT INTO pertandingan (id_tim, id_game, tanggal_tanding, skor) VALUES
(1, 1, '2026-12-01', 2),
(2, 2, '2026-12-03', 13),
(3, 3, '2026-12-05', 85);