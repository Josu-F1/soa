-- Crear tabla productos en la base de datos existente 'productos_db'
USE productos_db;

CREATE TABLE IF NOT EXISTS productos (
    ID INT AUTO_INCREMENT PRIMARY KEY,
    NOMBRE VARCHAR(100) NOT NULL UNIQUE,
    CANTIDAD INT NOT NULL DEFAULT 0,
    PRECIO DECIMAL(10,2) NOT NULL DEFAULT 0.00
);

-- Insertar algunos datos de ejemplo
INSERT INTO productos (NOMBRE, CANTIDAD, PRECIO) VALUES 
('Laptop', 5, 1200.50),
('Mouse', 15, 25.99),
('Teclado', 8, 45.00),
('Monitor', 3, 299.99);