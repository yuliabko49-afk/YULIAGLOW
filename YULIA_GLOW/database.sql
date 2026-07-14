-- ================================================
-- DATABASE: yulia_glow
-- ================================================

CREATE DATABASE IF NOT EXISTS yulia_glow;
USE yulia_glow;

-- ================================================
-- TABEL USERS
-- ================================================
CREATE TABLE users (
    id_user INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    role ENUM('admin','pembeli') NOT NULL DEFAULT 'pembeli'
);

INSERT INTO users (username, password, nama, email, role) VALUES
('admin', '12345', 'Administrator', 'admin@yuliaglow.com', 'admin'),
('siska', '12345', 'Siska Amelia', 'siska@gmail.com', 'pembeli');

-- ================================================
-- TABEL KATEGORI
-- ================================================
CREATE TABLE kategori (
    id_kategori INT AUTO_INCREMENT PRIMARY KEY,
    nama_kategori VARCHAR(100) NOT NULL
);

INSERT INTO kategori (nama_kategori) VALUES
('Facial Wash'),
('Toner'),
('Serum'),
('Moisturizer'),
('Sunscreen'),
('Treatment');

-- ================================================
-- TABEL PRODUK
-- ================================================
CREATE TABLE produk (
    id_produk INT AUTO_INCREMENT PRIMARY KEY,
    id_kategori INT NOT NULL,
    nama_produk VARCHAR(150) NOT NULL,
    harga DECIMAL(12,2) NOT NULL,
    stok INT NOT NULL DEFAULT 0,
    gambar VARCHAR(255) DEFAULT 'no-image.png',
    deskripsi TEXT,
    FOREIGN KEY (id_kategori) REFERENCES kategori(id_kategori) ON DELETE CASCADE
);

INSERT INTO produk (id_kategori, nama_produk, harga, stok, gambar, deskripsi) VALUES
(1, 'Facial Wash Yulia Glow', 45000, 50, 'no-image.png', 'Facial wash lembut untuk membersihkan wajah tanpa membuat kulit kering.'),
(2, 'Brightening Toner', 65000, 40, 'no-image.png', 'Toner pencerah dengan kandungan niacinamide untuk kulit lebih cerah.'),
(3, 'Vitamin C Serum', 89000, 35, 'no-image.png', 'Serum vitamin C untuk mencerahkan dan melindungi kulit dari radikal bebas.'),
(4, 'Hydrating Moisturizer', 75000, 45, 'no-image.png', 'Pelembap harian yang menghidrasi kulit sepanjang hari.'),
(5, 'Daily Sunscreen', 60000, 60, 'no-image.png', 'Tabir surya SPF 50 PA+++ ringan dan tidak lengket.'),
(6, 'Acne Spot Treatment', 55000, 30, 'no-image.png', 'Perawatan target untuk mengatasi jerawat membandel.'),
(4, 'Calming Night Cream', 95000, 25, 'no-image.png', 'Krim malam menenangkan yang bekerja saat kulit beristirahat.'),
(6, 'Brightening Sheet Mask', 15000, 100, 'no-image.png', 'Masker wajah instan untuk kulit cerah dan segar.');

-- ================================================
-- TABEL KERANJANG
-- ================================================
CREATE TABLE keranjang (
    id_keranjang INT AUTO_INCREMENT PRIMARY KEY,
    id_user INT NOT NULL,
    id_produk INT NOT NULL,
    jumlah INT NOT NULL DEFAULT 1,
    FOREIGN KEY (id_user) REFERENCES users(id_user) ON DELETE CASCADE,
    FOREIGN KEY (id_produk) REFERENCES produk(id_produk) ON DELETE CASCADE
);

-- ================================================
-- TABEL PESANAN
-- ================================================
CREATE TABLE pesanan (
    id_pesanan INT AUTO_INCREMENT PRIMARY KEY,
    id_user INT NOT NULL,
    tanggal_pesanan DATETIME DEFAULT CURRENT_TIMESTAMP,
    total_harga DECIMAL(12,2) NOT NULL,
    status ENUM('Menunggu Pembayaran','Diproses','Dikirim','Selesai') DEFAULT 'Menunggu Pembayaran',
    FOREIGN KEY (id_user) REFERENCES users(id_user) ON DELETE CASCADE
);

-- ================================================
-- TABEL DETAIL_PESANAN
-- ================================================
CREATE TABLE detail_pesanan (
    id_detail INT AUTO_INCREMENT PRIMARY KEY,
    id_pesanan INT NOT NULL,
    id_produk INT NOT NULL,
    jumlah INT NOT NULL,
    harga DECIMAL(12,2) NOT NULL,
    FOREIGN KEY (id_pesanan) REFERENCES pesanan(id_pesanan) ON DELETE CASCADE,
    FOREIGN KEY (id_produk) REFERENCES produk(id_produk) ON DELETE CASCADE
);
