-- Hapus database jika sudah ada (PERINGATAN: semua data akan hilang)
DROP DATABASE IF EXISTS nabil_game_store;

-- Buat database baru
CREATE DATABASE nabil_game_store;
USE nabil_game_store;

-- Tabel users
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('user', 'vip', 'developer') NOT NULL DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabel games
CREATE TABLE games (
    id INT AUTO_INCREMENT PRIMARY KEY,
    developer_id INT NOT NULL,
    nama VARCHAR(100) NOT NULL,
    deskripsi TEXT,
    spesifikasi TEXT,
    gambar VARCHAR(255) NOT NULL DEFAULT 'default.jpg',
    harga INT NOT NULL,
    early_access BOOLEAN DEFAULT FALSE,
    vip_discount INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (developer_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabel orders
CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    game_id INT NOT NULL,
    harga_bayar INT NOT NULL,
    tanggal TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (game_id) REFERENCES games(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Data awal (password: admin123, user123, vip123, demo123)
INSERT INTO users (username, email, password, role) VALUES
('admin', 'admin@game.com', MD5('admin123'), 'developer'),
('user_biasa', 'user@game.com', MD5('user123'), 'user'),
('vip_user', 'vip@game.com', MD5('vip123'), 'vip'),
('demo', 'demo@game.com', MD5('demo123'), 'user');

-- Game contoh
INSERT INTO games (developer_id, nama, deskripsi, spesifikasi, harga, early_access, vip_discount) VALUES
(1, 'Cyberpunk 2077', 'Game futuristik open world', 'OS: Windows 10, CPU: Intel i7, RAM: 16GB, GPU: RTX 2060', 50000, FALSE, 10),
(1, 'Half-Life 3 (Early)', 'Akses awal untuk VIP', 'OS: Windows 11, CPU: Intel i9, RAM: 32GB, GPU: RTX 3080', 75000, TRUE, 20);