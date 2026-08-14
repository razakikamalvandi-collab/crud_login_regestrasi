-- ============================================
-- SETUP TABEL USERS + ROLE
-- Database: crud_web
-- ============================================

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'user') NOT NULL DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Jika tabel sudah ada tanpa kolom role, jalankan baris ini:
-- ALTER TABLE users ADD COLUMN role ENUM('admin', 'user') NOT NULL DEFAULT 'user' AFTER password;

-- Akun default admin / admin123
INSERT INTO users (username, password, role)
VALUES (
    'admin',
    '$2y$10$9fugC8Vc2wwGfOsBjREKS.sNYFd.mjqo4pJX1BXnBy51RzobrVyXO',
    'admin'
)
ON DUPLICATE KEY UPDATE role = 'admin';
