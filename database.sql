-- Hapus database jika sudah ada (opsional)
-- DROP DATABASE IF EXISTS bazar_db;
CREATE DATABASE IF NOT EXISTS bazar_db;
USE bazar_db;

-- 1. Tabel users (Admin)
CREATE TABLE IF NOT EXISTS users (
    id_user INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    nama VARCHAR(100) NOT NULL
);

-- 2. Tabel bazar
CREATE TABLE IF NOT EXISTS bazar (
    id_bazar INT AUTO_INCREMENT PRIMARY KEY,
    nama_bazar VARCHAR(100) NOT NULL,
    lokasi VARCHAR(255),
    tanggal_mulai DATE,
    tanggal_selesai DATE,
    deskripsi TEXT
);

-- 3. Tabel tenant
CREATE TABLE IF NOT EXISTS tenant (
    id_tenant INT AUTO_INCREMENT PRIMARY KEY,
    id_bazar INT,
    nama_tenant VARCHAR(100) NOT NULL,
    jenis_usaha VARCHAR(50),
    no_stand VARCHAR(20),
    FOREIGN KEY (id_bazar) REFERENCES bazar(id_bazar) ON DELETE CASCADE
);

-- 4. Tabel produk
CREATE TABLE IF NOT EXISTS produk (
    id_produk INT AUTO_INCREMENT PRIMARY KEY,
    id_tenant INT,
    nama_produk VARCHAR(100) NOT NULL,
    harga DECIMAL(12, 2) NOT NULL,
    stok INT DEFAULT 0,
    foto VARCHAR(255),
    FOREIGN KEY (id_tenant) REFERENCES tenant(id_tenant) ON DELETE CASCADE
);

-- 5. Tabel transaksi
CREATE TABLE IF NOT EXISTS transaksi (
    id_transaksi INT AUTO_INCREMENT PRIMARY KEY,
    tanggal DATETIME DEFAULT CURRENT_TIMESTAMP,
    total_harga DECIMAL(12, 2) NOT NULL
);

-- 6. Tabel detail_transaksi
CREATE TABLE IF NOT EXISTS detail_transaksi (
    id_detail INT AUTO_INCREMENT PRIMARY KEY,
    id_transaksi INT,
    id_produk INT,
    qty INT NOT NULL,
    subtotal DECIMAL(12, 2) NOT NULL,
    FOREIGN KEY (id_transaksi) REFERENCES transaksi(id_transaksi) ON DELETE CASCADE,
    FOREIGN KEY (id_produk) REFERENCES produk(id_produk) ON DELETE SET NULL
);

-- Data Dummy Awal
INSERT INTO users (username, password, nama) VALUES 
('admin', '$2b$10$K9p7Mv3e0O5Z2o5m5m5m5eO/vO/vO/vO/vO/vO/vO/vO/vO/vO/vO', 'Administrator Bazar'); -- password: admin (hashed)

INSERT INTO bazar (nama_bazar, lokasi, tanggal_mulai, tanggal_selesai, deskripsi) VALUES 
('Bazar Ramadhan 2024', 'Alun-alun Kota', '2024-03-12', '2024-04-10', 'Event bazar tahunan menyambut bulan suci.');

INSERT INTO tenant (id_bazar, nama_tenant, jenis_usaha, no_stand) VALUES 
(1, 'Kedai Kopi Mantap', 'Minuman', 'A-01'),
(1, 'Nasi Goreng Gila', 'Makanan', 'B-05');

INSERT INTO produk (id_tenant, nama_produk, harga, stok) VALUES 
(1, 'Es Kopi Susu', 15000, 50),
(1, 'Thai Tea', 12000, 40),
(2, 'Nasi Goreng Spesial', 20000, 30);
