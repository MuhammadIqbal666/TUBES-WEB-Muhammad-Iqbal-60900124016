-- =============================================
-- NetDrop - Sistem Manajemen Turnamen Badminton
-- Database Schema + Dummy Data
-- =============================================
-- Cara import: Buka phpMyAdmin → Tab SQL → Paste → Go
-- Atau via CLI: mysql -u root < database.sql
-- =============================================
-- Password semua user dummy: "password"
-- =============================================

CREATE DATABASE IF NOT EXISTS db_netdrop CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE db_netdrop;

-- =============================================
-- TABEL: users
-- =============================================
DROP TABLE IF EXISTS pertandingan;
DROP TABLE IF EXISTS peserta;
DROP TABLE IF EXISTS users;

CREATE TABLE users (
    id_user INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'penonton') NOT NULL DEFAULT 'penonton',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- =============================================
-- TABEL: peserta
-- =============================================
CREATE TABLE peserta (
    id_peserta INT AUTO_INCREMENT PRIMARY KEY,
    nama_tim VARCHAR(100) NOT NULL,
    kategori ENUM('tunggal', 'ganda') NOT NULL,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- =============================================
-- TABEL: pertandingan
-- =============================================
CREATE TABLE pertandingan (
    id_pertandingan INT AUTO_INCREMENT PRIMARY KEY,
    id_peserta_a INT DEFAULT NULL,
    id_peserta_b INT DEFAULT NULL,
    skor_a_1 INT DEFAULT NULL,
    skor_b_1 INT DEFAULT NULL,
    skor_a_2 INT DEFAULT NULL,
    skor_b_2 INT DEFAULT NULL,
    skor_a_3 INT DEFAULT NULL,
    skor_b_3 INT DEFAULT NULL,
    babak ENUM('32_besar', '16_besar', 'perempat_final', 'semifinal', 'final') NOT NULL,
    status ENUM('pending', 'live', 'selesai') NOT NULL DEFAULT 'pending',
    waktu_mulai DATETIME DEFAULT NULL,
    lapangan VARCHAR(50) DEFAULT NULL,
    id_pemenang INT DEFAULT NULL,
    match_order INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_peserta_a) REFERENCES peserta(id_peserta) ON DELETE SET NULL,
    FOREIGN KEY (id_peserta_b) REFERENCES peserta(id_peserta) ON DELETE SET NULL,
    FOREIGN KEY (id_pemenang) REFERENCES peserta(id_peserta) ON DELETE SET NULL
) ENGINE=InnoDB;

-- =============================================
-- DATA DUMMY: Users
-- Password untuk semua akun: "password"
-- Hash: password_hash('password', PASSWORD_DEFAULT)
-- =============================================
INSERT INTO users (username, password, role) VALUES
('admin',    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin'),
('penonton1','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'penonton'),
('penonton2','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'penonton');

-- =============================================
-- DATA DUMMY: 32 Peserta
-- =============================================
INSERT INTO peserta (nama_tim, kategori) VALUES
('Anthony Ginting',    'tunggal'),
('Jonatan Christie',   'tunggal'),
('Chico Aura',         'tunggal'),
('Shesar Hiren',       'tunggal'),
('Alwi Farhan',        'tunggal'),
('Ihsan Maulana',      'tunggal'),
('Tommy Sugiarto',     'tunggal'),
('Sony Dwi Kuncoro',   'tunggal'),
('Taufik Hidayat',     'tunggal'),
('Simon Santoso',      'tunggal'),
('Christian Adinata',  'tunggal'),
('Yonathan Ramlie',    'tunggal'),
('Ikhsan Rumbay',      'tunggal'),
('Firman Abdul Kholik','tunggal'),
('Panji Ahmad',        'tunggal'),
('Krishna Adi',        'tunggal'),
('Tegar Sulistio',     'tunggal'),
('Jason Christ',       'tunggal'),
('Alvi Wijaya',        'tunggal'),
('Bodhi Ratana',       'tunggal'),
('Yohanes Saut',       'tunggal'),
('Iqbal Diaz',         'tunggal'),
('Muhammad Reza',      'tunggal'),
('Syabda Perkasa',     'tunggal'),
('Bismo Raya',         'tunggal'),
('Zaki Ubaidillah',    'tunggal'),
('Prahdiska Bagas',    'tunggal'),
('Ryan Putra',         'tunggal'),
('Budi Santoso',       'tunggal'),
('Kevin Sanjaya',      'tunggal'),
('Marcus Gideon',      'tunggal'),
('Fajar Alfian',       'tunggal');

-- =============================================
-- DATA DUMMY: Pertandingan - Bracket 32 Peserta
-- =============================================

-- BABAK: 32 Besar (16 pertandingan)
-- 2 pertandingan pertama sudah selesai, 1 sedang live, sisanya pending
INSERT INTO pertandingan (id_peserta_a, id_peserta_b, skor_a_1, skor_b_1, skor_a_2, skor_b_2, skor_a_3, skor_b_3, babak, status, id_pemenang, match_order) VALUES
(1,  2,  21, 15, 21, 18, NULL, NULL, '32_besar', 'selesai', 1,    1),
(3,  4,  18, 21, 21, 19, 21, 15, '32_besar', 'selesai', 3,    2),
(5,  6,  15, 21, 10, 12, NULL, NULL, '32_besar', 'live',    NULL,  3),
(7,  8,  NULL, NULL, NULL, NULL, NULL, NULL,  '32_besar', 'pending', NULL,  4),
(9,  10, NULL, NULL, NULL, NULL, NULL, NULL,  '32_besar', 'pending', NULL,  5),
(11, 12, NULL, NULL, NULL, NULL, NULL, NULL,  '32_besar', 'pending', NULL,  6),
(13, 14, NULL, NULL, NULL, NULL, NULL, NULL,  '32_besar', 'pending', NULL,  7),
(15, 16, NULL, NULL, NULL, NULL, NULL, NULL,  '32_besar', 'pending', NULL,  8),
(17, 18, NULL, NULL, NULL, NULL, NULL, NULL,  '32_besar', 'pending', NULL,  9),
(19, 20, NULL, NULL, NULL, NULL, NULL, NULL,  '32_besar', 'pending', NULL, 10),
(21, 22, NULL, NULL, NULL, NULL, NULL, NULL,  '32_besar', 'pending', NULL, 11),
(23, 24, NULL, NULL, NULL, NULL, NULL, NULL,  '32_besar', 'pending', NULL, 12),
(25, 26, NULL, NULL, NULL, NULL, NULL, NULL,  '32_besar', 'pending', NULL, 13),
(27, 28, NULL, NULL, NULL, NULL, NULL, NULL,  '32_besar', 'pending', NULL, 14),
(29, 30, NULL, NULL, NULL, NULL, NULL, NULL,  '32_besar', 'pending', NULL, 15),
(31, 32, NULL, NULL, NULL, NULL, NULL, NULL,  '32_besar', 'pending', NULL, 16);

-- BABAK: 16 Besar (8 pertandingan)
-- Match 1 sudah terisi dari pemenang 32 besar match 1 & 2
INSERT INTO pertandingan (id_peserta_a, id_peserta_b, skor_a_1, skor_b_1, skor_a_2, skor_b_2, skor_a_3, skor_b_3, babak, status, id_pemenang, match_order) VALUES
(1,    3,    NULL, NULL, NULL, NULL, NULL, NULL, '16_besar', 'pending', NULL, 1),
(NULL, NULL,  NULL, NULL, NULL, NULL, NULL, NULL, '16_besar', 'pending', NULL, 2),
(NULL, NULL,  NULL, NULL, NULL, NULL, NULL, NULL, '16_besar', 'pending', NULL, 3),
(NULL, NULL,  NULL, NULL, NULL, NULL, NULL, NULL, '16_besar', 'pending', NULL, 4),
(NULL, NULL,  NULL, NULL, NULL, NULL, NULL, NULL, '16_besar', 'pending', NULL, 5),
(NULL, NULL,  NULL, NULL, NULL, NULL, NULL, NULL, '16_besar', 'pending', NULL, 6),
(NULL, NULL,  NULL, NULL, NULL, NULL, NULL, NULL, '16_besar', 'pending', NULL, 7),
(NULL, NULL,  NULL, NULL, NULL, NULL, NULL, NULL, '16_besar', 'pending', NULL, 8);

-- BABAK: Perempat Final (4 pertandingan)
INSERT INTO pertandingan (id_peserta_a, id_peserta_b, skor_a_1, skor_b_1, skor_a_2, skor_b_2, skor_a_3, skor_b_3, babak, status, id_pemenang, match_order) VALUES
(NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'perempat_final', 'pending', NULL, 1),
(NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'perempat_final', 'pending', NULL, 2),
(NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'perempat_final', 'pending', NULL, 3),
(NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'perempat_final', 'pending', NULL, 4);

-- BABAK: Semifinal (2 pertandingan)
INSERT INTO pertandingan (id_peserta_a, id_peserta_b, skor_a_1, skor_b_1, skor_a_2, skor_b_2, skor_a_3, skor_b_3, babak, status, id_pemenang, match_order) VALUES
(NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'semifinal', 'pending', NULL, 1),
(NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'semifinal', 'pending', NULL, 2);

-- BABAK: Final (1 pertandingan)
INSERT INTO pertandingan (id_peserta_a, id_peserta_b, skor_a_1, skor_b_1, skor_a_2, skor_b_2, skor_a_3, skor_b_3, babak, status, id_pemenang, match_order) VALUES
(NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'final', 'pending', NULL, 1);
