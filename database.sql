-- Database untuk Sistem Login Multi-Platform
-- Dibuat untuk tugas Pemrograman Web Semester 3

CREATE DATABASE IF NOT EXISTS login;
USE login;

-- Tabel pengguna untuk autentikasi
CREATE TABLE IF NOT EXISTS users (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'user') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Data uji: 2 akun (admin dan user)
-- Password untuk kedua akun: "123"
-- Hash menggunakan password_hash() PHP dengan PASSWORD_DEFAULT (bcrypt cost 10)

INSERT INTO users (username, email, password, role) VALUES
-- Hash di bawah ini adalah hash valid untuk "123"
('admin', 'admin@example.com', '$2y$10$vI8aWBnW3fID.ZQ4/zo1G.q1lRps.9cGLcZEiGDMVr5yUP1KUOYTa', 'admin'),
('user', 'user@example.com', '$2y$10$vI8aWBnW3fID.ZQ4/zo1G.q1lRps.9cGLcZEiGDMVr5yUP1KUOYTa', 'user');

-- Catatan keamanan:
-- 1. Password di-hash menggunakan bcrypt (cost 10)
-- 2. Username dan email memiliki constraint UNIQUE
-- 3. Role dibatasi dengan ENUM untuk validasi tingkat database
-- 4. Timestamp otomatis untuk audit trail

SELECT * FROM users;