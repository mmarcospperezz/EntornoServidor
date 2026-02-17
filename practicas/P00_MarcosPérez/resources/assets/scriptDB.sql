-- Script SQL para crear la base de datos y tablas, e insertar datos de prueba

-- Crear base de datos
CREATE DATABASE IF NOT EXISTS friking;

-- Usar la base de datos
USE friking;

-- Crear tabla users
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL
);

-- Crear tabla figurines
CREATE TABLE IF NOT EXISTS figurines (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    stock INT NOT NULL,
    description TEXT,
    material VARCHAR(50),
    dimensions VARCHAR(50),
    series VARCHAR(100)
);

-- Insertar datos de prueba en users (contraseñas hasheadas con PHP password_hash)
INSERT IGNORE INTO users (username, email, password_hash) VALUES
('admin', 'admin@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'),  -- password: admin
('user1', 'user1@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'),  -- password: admin
('testuser', 'test@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');  -- password: admin

-- Insertar datos de prueba en figurines
INSERT IGNORE INTO figurines (name, price, stock, description, material, dimensions, series) VALUES
('Goku Super Saiyan', 29.99, 10, 'Figurina de Goku en forma Super Saiyan', 'PVC', '20cm', 'Dragon Ball'),
('Naruto Uzumaki', 24.99, 15, 'Figurina de Naruto con chakra', 'Resina', '18cm', 'Naruto'),
('Luffy Gear 4', 34.99, 8, 'Figurina de Luffy en Gear 4', 'PVC', '22cm', 'One Piece'),
('Elsa Reina', 19.99, 20, 'Figurina de Elsa de Frozen', 'Plástico', '15cm', 'Frozen'),
('Spider-Man', 27.99, 12, 'Figurina de Spider-Man clásico', 'PVC', '19cm', 'Marvel'),
('Pikachu', 14.99, 25, 'Figurina de Pikachu adorable', 'Plástico', '10cm', 'Pokémon'),
('Link Héroe', 32.99, 6, 'Figurina de Link con espada', 'Resina', '21cm', 'The Legend of Zelda'),
('Wonder Woman', 28.99, 9, 'Figurina de Wonder Woman poderosa', 'PVC', '20cm', 'DC Comics');
