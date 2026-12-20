-- Database: db_merchandise
-- Project Kelompok Pemrograman Web Dasar (Multi-Role Pemesanan Merchandise)

CREATE DATABASE IF NOT EXISTS db_merchandise
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_general_ci;

USE db_merchandise;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    nama_lengkap VARCHAR(100) NOT NULL,
    role VARCHAR(30) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS merchandise (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kode_item VARCHAR(20) NOT NULL UNIQUE,
    nama_item VARCHAR(100) NOT NULL,
    harga INT NOT NULL,
    stok INT NOT NULL,
    deskripsi TEXT NOT NULL
);

CREATE TABLE IF NOT EXISTS transaksi (
    id INT AUTO_INCREMENT PRIMARY KEY,
    tanggal TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    user_id INT NOT NULL,
    total INT NOT NULL,
    FOREIGN KEY (user_id) REFERENCES users(id)
        ON UPDATE CASCADE
        ON DELETE RESTRICT
);

CREATE TABLE IF NOT EXISTS detail_transaksi (
    id INT AUTO_INCREMENT PRIMARY KEY,
    transaksi_id INT NOT NULL,
    merchandise_id INT NOT NULL,
    jumlah INT NOT NULL,
    subtotal INT NOT NULL,
    FOREIGN KEY (transaksi_id) REFERENCES transaksi(id)
        ON UPDATE CASCADE
        ON DELETE CASCADE,
    FOREIGN KEY (merchandise_id) REFERENCES merchandise(id)
        ON UPDATE CASCADE
        ON DELETE RESTRICT
);

INSERT INTO merchandise (kode_item, nama_item, harga, stok, deskripsi) VALUES
('MRC001', 'Kaos Kampus Hitam (M)', 85000, 25, 'Kaos cotton combed 30s warna hitam sablon logo.'),
('MRC002', 'Totebag Kanvas', 45000, 40, 'Totebag bahan kanvas tebal warna broken white.'),
('MRC003', 'Lanyard & ID Holder', 25000, 60, 'Tali lanyard printing 2 sisi lengkap dengan holder.'),
('MRC004', 'Tumbler Stainless 500ml', 95000, 15, 'Tumbler tahan panas/dingin dengan grafir logo.'),
('MRC005', 'Stiker Pack Vinyl', 15000, 100, '1 set isi 8 stiker vinyl tahan air.');
