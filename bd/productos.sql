-- 1. Crear la tabla
CREATE TABLE productos (
    id INT PRIMARY KEY,
    nombre VARCHAR(100),
    categoria VARCHAR(50),
    precio DECIMAL(10, 2),
    stock INT,
    fecha_ingreso DATE
);

-- 2. Insertar 20 registros
INSERT INTO productos (id, nombre, categoria, precio, stock, fecha_ingreso) VALUES
(1, 'Laptop Pro 15', 'Electrónica', 1200.00, 15, '2026-01-10'),
(2, 'Smartphone X', 'Electrónica', 850.50, 30, '2026-01-12'),
(3, 'Cafetera Expreso', 'Hogar', 120.00, 20, '2026-01-15'),
(4, 'Monitor 4K 27"', 'Electrónica', 350.00, 12, '2026-01-20'),
(5, 'Silla Ergonómica', 'Muebles', 210.99, 45, '2026-01-22'),
(6, 'Teclado Mecánico', 'Accesorios', 75.00, 60, '2026-01-25'),
(7, 'Mouse Inalámbrico', 'Accesorios', 25.50, 100, '2026-01-28'),
(8, 'Escritorio de Madera', 'Muebles', 180.00, 10, '2026-02-01'),
(9, 'Auriculares Noise Cancelling', 'Audio', 199.99, 25, '2026-02-03'),
(10, 'Lámpara de Escritorio', 'Hogar', 45.00, 50, '2026-02-05'),
(11, 'Tablet 10 Pulgadas', 'Electrónica', 320.00, 18, '2026-02-10'),
(12, 'Impresora Multifunción', 'Oficina', 150.00, 8, '2026-02-12'),
(13, 'Disco Duro Externo 2TB', 'Almacenamiento', 85.00, 40, '2026-02-15'),
(14, 'Cámara Web Full HD', 'Accesorios', 55.00, 35, '2026-02-18'),
(15, 'Licuadora de Alta Potencia', 'Hogar', 95.00, 22, '2026-02-20'),
(16, 'Reloj Inteligente', 'Electrónica', 130.00, 55, '2026-02-22'),
(17, 'Altavoz Bluetooth', 'Audio', 60.00, 70, '2026-02-25'),
(18, 'Mochila para Laptop', 'Accesorios', 40.00, 80, '2026-03-01'),
(19, 'Ventilador de Torre', 'Hogar', 70.00, 15, '2026-03-05'),
(20, 'Soporte para Monitor', 'Muebles', 35.00, 28, '2026-03-10');