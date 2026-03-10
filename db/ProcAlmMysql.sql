-- Crear la tabla de Clientes primero
CREATE TABLE Clientes (
    ID_Cliente INT PRIMARY KEY,
    Nombre VARCHAR(100) NOT NULL,
    Email VARCHAR(100) UNIQUE,
    Telefono VARCHAR(20),
    Direccion VARCHAR(255),
    Fecha_Registro DATE,
    Ciudad VARCHAR(50)
);

-- Crear la tabla de Pedidos (depende de Clientes)
CREATE TABLE Pedidos (
    ID_Pedido INT PRIMARY KEY,
    Fecha DATE NOT NULL,
    Total DECIMAL(10, 2) NOT NULL,
    ID_Cliente INT,
    -- Establece la relación entre ambas tablas
    FOREIGN KEY (ID_Cliente) REFERENCES Clientes(ID_Cliente)
);

-- Crear la tabla de Usuarios
CREATE TABLE Usuarios (
    ID_Usuario INT PRIMARY KEY AUTO_INCREMENT,
    Nombre_Usuario VARCHAR(50) NOT NULL UNIQUE,
    Contrasena VARCHAR(255) NOT NULL,
    Email VARCHAR(100) UNIQUE NOT NULL,
    Tipo_Usuario ENUM('Administrador', 'Lector', 'Editor') NOT NULL,
    Fecha_Registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);


-- Insertar 15 Clientes
INSERT INTO Clientes (ID_Cliente, Nombre, Email, Telefono, Direccion, Fecha_Registro, Ciudad) VALUES 
(1, 'Sofia Rodriguez', 'sofia.rodriguez1@example.com', '555-4859', 'Calle 25 #36', '2023-12-20', 'Quito'),
(2, 'Juan Garcia', 'juan.garcia2@example.com', '555-7073', 'Calle 73 #39', '2023-04-22', 'Quito'),
(3, 'Pedro Martinez', 'pedro.martinez3@example.com', '555-5508', 'Calle 17 #36', '2023-07-23', 'Buenos Aires'),
(4, 'Maria Lopez', 'maria.lopez4@example.com', '555-1564', 'Calle 92 #32', '2023-01-17', 'Santiago'),
(5, 'Ana Martinez', 'ana.martinez5@example.com', '555-3837', 'Calle 49 #38', '2023-12-08', 'Madrid'),
(6, 'Ana Sanchez', 'ana.sanchez6@example.com', '555-1221', 'Calle 37 #10', '2023-01-09', 'Santiago'),
(7, 'Sofia Gomez', 'sofia.gomez7@example.com', '555-7880', 'Calle 90 #24', '2023-09-06', 'Madrid'),
(8, 'Lucia Rodriguez', 'lucia.rodriguez8@example.com', '555-9127', 'Calle 1 #16', '2023-09-05', 'Lima'),
(9, 'Jorge Diaz', 'jorge.diaz9@example.com', '555-3382', 'Calle 91 #46', '2023-09-04', 'Bogotá'),
(10, 'Luis Garcia', 'luis.garcia10@example.com', '555-3448', 'Calle 64 #45', '2023-12-16', 'Quito'),
(11, 'Jorge Lopez', 'jorge.lopez11@example.com', '555-3400', 'Calle 15 #22', '2023-06-29', 'Madrid'),
(12, 'Ana Sanchez', 'ana.sanchez12@example.com', '555-4838', 'Calle 37 #37', '2023-11-12', 'Madrid'),
(13, 'Luis Rodriguez', 'luis.rodriguez13@example.com', '555-2454', 'Calle 32 #17', '2023-02-25', 'Monterrey'),
(14, 'Lucia Perez', 'lucia.perez14@example.com', '555-5870', 'Calle 73 #39', '2023-11-18', 'Monterrey'),
(15, 'Maria Perez', 'maria.perez15@example.com', '555-1664', 'Calle 78 #31', '2023-11-19', 'Monterrey');

-- Insertar 15 Pedidos vinculados a los clientes anteriores
INSERT INTO Pedidos (ID_Pedido, Fecha, Total, ID_Cliente) VALUES 
(101, '2024-01-06', 353.94, 7),
(102, '2024-02-19', 329.23, 12),
(103, '2024-02-17', 292.00, 2),
(104, '2024-02-08', 231.29, 10),
(105, '2024-01-13', 27.50, 3),
(106, '2024-01-18', 231.31, 13),
(107, '2024-01-29', 450.78, 1),
(108, '2024-01-16', 37.42, 9),
(109, '2024-01-16', 30.73, 9),
(110, '2024-01-01', 226.77, 7),
(111, '2024-02-18', 462.81, 4),
(112, '2024-01-04', 482.67, 10),
(113, '2024-02-23', 151.51, 2),
(114, '2024-01-04', 308.92, 11),
(115, '2024-01-05', 13.52, 7);

-- Insertar 5 Usuarios con diferentes tipos
INSERT INTO Usuarios (Nombre_Usuario, Contrasena, Email, Tipo_Usuario) VALUES 
('admin_principal', '123456789', 'admin@example.com', 'Administrador'),
('carlos_lector', 'password123', 'carlos@example.com', 'Lector'),
('maria_editor', 'editor2024', 'maria@example.com', 'Editor'),
('juan_admin', 'admin123456', 'juan@example.com', 'Administrador'),
('laura_lector', 'laura2024', 'laura@example.com', 'Lector');
