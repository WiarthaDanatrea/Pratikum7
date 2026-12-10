-- ============================================================
-- Praktikum 7: Database Toko Komputer "Executor Computer"
-- Jalankan / Import file ini melalui SQLyog (F9 / Execute All)
-- ============================================================

CREATE DATABASE IF NOT EXISTS executor_computer
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE executor_computer;

DROP TABLE IF EXISTS produk;

CREATE TABLE produk (
    id          INT UNSIGNED NOT NULL AUTO_INCREMENT,
    kode_produk VARCHAR(20) NOT NULL,
    nama_produk VARCHAR(150) NOT NULL,
    kategori    ENUM('Laptop', 'Komponen PC', 'Monitor', 'Aksesoris', 'Networking') NOT NULL,
    merek       VARCHAR(60) NOT NULL,
    harga       DECIMAL(12,2) NOT NULL,
    stok        INT UNSIGNED NOT NULL DEFAULT 0,
    dibuat_pada TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_kode_produk (kode_produk)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO produk (kode_produk, nama_produk, kategori, merek, harga, stok) VALUES
('EXC-001', 'ASUS ROG Strix G16 RTX 4060', 'Laptop', 'ASUS', 22500000.00, 5),
('EXC-002', 'AMD Ryzen 7 7800X3D', 'Komponen PC', 'AMD', 6350000.00, 8),
('EXC-003', 'NVIDIA GeForce RTX 4070 Super 12GB', 'Komponen PC', 'MSI', 10450000.00, 3),
('EXC-004', 'LG UltraGear 27GS75Q 27 Inch 180Hz', 'Monitor', 'LG', 4200000.00, 6),
('EXC-005', 'Logitech G Pro X Superlight 2', 'Aksesoris', 'Logitech', 2150000.00, 10),
('EXC-006', 'TP-Link Archer AX55 Wi-Fi 6 Router', 'Networking', 'TP-Link', 1150000.00, 0),
('EXC-007', 'Samsung 990 PRO 1TB NVMe M.2 SSD', 'Komponen PC', 'Samsung', 1850000.00, 2);
