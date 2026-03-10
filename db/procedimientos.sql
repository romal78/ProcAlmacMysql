-- ===================================================
-- PROCEDIMIENTOS ALMACENADOS PARA LA TABLA CLIENTES
-- ===================================================

-- Procedimiento para crear (insertar) un nuevo cliente
DELIMITER //
CREATE PROCEDURE InsertarCliente(
    IN p_ID_Cliente INT,
    IN p_Nombre VARCHAR(100),
    IN p_Email VARCHAR(100),
    IN p_Telefono VARCHAR(20),
    IN p_Direccion VARCHAR(255),
    IN p_Fecha_Registro DATE,
    IN p_Ciudad VARCHAR(50)
)
BEGIN
    INSERT INTO Clientes (ID_Cliente, Nombre, Email, Telefono, Direccion, Fecha_Registro, Ciudad)
    VALUES (p_ID_Cliente, p_Nombre, p_Email, p_Telefono, p_Direccion, p_Fecha_Registro, p_Ciudad);
END //
DELIMITER ;

-- Procedimiento para obtener todos los clientes
DELIMITER //
CREATE PROCEDURE ObtenerClientes()
BEGIN
    SELECT * FROM Clientes;
END //
DELIMITER ;

-- Procedimiento para obtener un cliente por ID
DELIMITER //
CREATE PROCEDURE ObtenerClientePorId(
    IN p_ID_Cliente INT
)
BEGIN
    SELECT * FROM Clientes WHERE ID_Cliente = p_ID_Cliente;
END //
DELIMITER ;

-- Procedimiento para actualizar datos de un cliente
DELIMITER //
CREATE PROCEDURE ActualizarCliente(
    IN p_ID_Cliente INT,
    IN p_Nombre VARCHAR(100),
    IN p_Email VARCHAR(100),
    IN p_Telefono VARCHAR(20),
    IN p_Direccion VARCHAR(255),
    IN p_Ciudad VARCHAR(50)
)
BEGIN
    UPDATE Clientes
    SET Nombre = p_Nombre,
        Email = p_Email,
        Telefono = p_Telefono,
        Direccion = p_Direccion,
        Ciudad = p_Ciudad
    WHERE ID_Cliente = p_ID_Cliente;
END //
DELIMITER ;

-- Procedimiento para eliminar un cliente
DELIMITER //
CREATE PROCEDURE EliminarCliente(
    IN p_ID_Cliente INT
)
BEGIN
    DELETE FROM Clientes WHERE ID_Cliente = p_ID_Cliente;
END //
DELIMITER ;

-- Procedimiento para obtener clientes de una ciudad específica
DELIMITER //
CREATE PROCEDURE ObtenerClientesPorCiudad(
    IN p_Ciudad VARCHAR(50)
)
BEGIN
    SELECT * FROM Clientes WHERE Ciudad = p_Ciudad;
END //
DELIMITER ;

-- ===================================================
-- PROCEDIMIENTOS ALMACENADOS PARA LA TABLA PEDIDOS
-- ===================================================

-- Procedimiento para crear (insertar) un nuevo pedido
DELIMITER //
CREATE PROCEDURE InsertarPedido(
    IN p_ID_Pedido INT,
    IN p_Fecha DATE,
    IN p_Total DECIMAL(10, 2),
    IN p_ID_Cliente INT
)
BEGIN
    INSERT INTO Pedidos (ID_Pedido, Fecha, Total, ID_Cliente)
    VALUES (p_ID_Pedido, p_Fecha, p_Total, p_ID_Cliente);
END //
DELIMITER ;

-- Procedimiento para obtener todos los pedidos
DELIMITER //
CREATE PROCEDURE ObtenerPedidos()
BEGIN
    SELECT * FROM Pedidos;
END //
DELIMITER ;

-- Procedimiento para obtener un pedido por ID
DELIMITER //
CREATE PROCEDURE ObtenerPedidoPorId(
    IN p_ID_Pedido INT
)
BEGIN
    SELECT * FROM Pedidos WHERE ID_Pedido = p_ID_Pedido;
END //
DELIMITER ;

-- Procedimiento para actualizar datos de un pedido
DELIMITER //
CREATE PROCEDURE ActualizarPedido(
    IN p_ID_Pedido INT,
    IN p_Fecha DATE,
    IN p_Total DECIMAL(10, 2),
    IN p_ID_Cliente INT
)
BEGIN
    UPDATE Pedidos
    SET Fecha = p_Fecha,
        Total = p_Total,
        ID_Cliente = p_ID_Cliente
    WHERE ID_Pedido = p_ID_Pedido;
END //
DELIMITER ;

-- Procedimiento para eliminar un pedido
DELIMITER //
CREATE PROCEDURE EliminarPedido(
    IN p_ID_Pedido INT
)
BEGIN
    DELETE FROM Pedidos WHERE ID_Pedido = p_ID_Pedido;
END //
DELIMITER ;

-- Procedimiento para obtener pedidos de un cliente específico
DELIMITER //
CREATE PROCEDURE ObtenerPedidosPorCliente(
    IN p_ID_Cliente INT
)
BEGIN
    SELECT * FROM Pedidos WHERE ID_Cliente = p_ID_Cliente;
END //
DELIMITER ;

-- Procedimiento para obtener pedidos dentro de un rango de fechas
DELIMITER //
CREATE PROCEDURE ObtenerPedidosPorFecha(
    IN p_Fecha_Inicio DATE,
    IN p_Fecha_Fin DATE
)
BEGIN
    SELECT * FROM Pedidos 
    WHERE Fecha BETWEEN p_Fecha_Inicio AND p_Fecha_Fin;
END //
DELIMITER ;

-- ===================================================
-- PROCEDIMIENTOS ALMACENADOS CON VISTAS CONSOLIDADAS
-- ===================================================

-- Procedimiento para obtener pedidos con información del cliente
DELIMITER //
CREATE PROCEDURE ObtenerPedidosConCliente()
BEGIN
    SELECT 
        p.ID_Pedido,
        p.Fecha,
        p.Total,
        c.ID_Cliente,
        c.Nombre,
        c.Email,
        c.Telefono,
        c.Ciudad
    FROM Pedidos p
    INNER JOIN Clientes c ON p.ID_Cliente = c.ID_Cliente;
END //
DELIMITER ;

-- Procedimiento para obtener el total de ventas por cliente
DELIMITER //
CREATE PROCEDURE ObtenerTotalVentasPorCliente()
BEGIN
    SELECT 
        c.ID_Cliente,
        c.Nombre,
        c.Email,
        COUNT(p.ID_Pedido) AS Total_Pedidos,
        SUM(p.Total) AS Monto_Total
    FROM Clientes c
    LEFT JOIN Pedidos p ON c.ID_Cliente = p.ID_Cliente
    GROUP BY c.ID_Cliente, c.Nombre, c.Email;
END //
DELIMITER ;

-- Procedimiento para obtener clientes sin pedidos
DELIMITER //
CREATE PROCEDURE ObtenerClientesSinPedidos()
BEGIN
    SELECT c.*
    FROM Clientes c
    LEFT JOIN Pedidos p ON c.ID_Cliente = p.ID_Cliente
    WHERE p.ID_Pedido IS NULL;
END //
DELIMITER ;

-- ===================================================
-- PROCEDIMIENTOS ALMACENADOS PARA LA TABLA USUARIOS
-- ===================================================

-- Procedimiento para crear (insertar) un nuevo usuario
DELIMITER //
CREATE PROCEDURE InsertarUsuario(
    IN p_Nombre_Usuario VARCHAR(50),
    IN p_Contrasena VARCHAR(255),
    IN p_Email VARCHAR(100),
    IN p_Tipo_Usuario VARCHAR(50)
)
BEGIN
    INSERT INTO Usuarios (Nombre_Usuario, Contrasena, Email, Tipo_Usuario)
    VALUES (p_Nombre_Usuario, p_Contrasena, p_Email, p_Tipo_Usuario);
END //
DELIMITER ;

-- Procedimiento para obtener todos los usuarios
DELIMITER //
CREATE PROCEDURE ObtenerUsuarios()
BEGIN
    SELECT ID_Usuario, Nombre_Usuario, Email, Tipo_Usuario, Fecha_Registro FROM Usuarios;
END //
DELIMITER ;

-- Procedimiento para obtener un usuario por ID
DELIMITER //
CREATE PROCEDURE ObtenerUsuarioPorId(
    IN p_ID_Usuario INT
)
BEGIN
    SELECT ID_Usuario, Nombre_Usuario, Email, Tipo_Usuario FROM Usuarios 
    WHERE ID_Usuario = p_ID_Usuario;
END //
DELIMITER ;

-- Procedimiento para validar usuario (login)
DELIMITER //
CREATE PROCEDURE ValidarUsuario(
    IN p_Nombre_Usuario VARCHAR(50),
    IN p_Contrasena VARCHAR(255)
)
BEGIN
    SELECT ID_Usuario, Nombre_Usuario, Email, Tipo_Usuario FROM Usuarios 
    WHERE Nombre_Usuario = p_Nombre_Usuario AND Contrasena = p_Contrasena;
END //
DELIMITER ;

-- Procedimiento para actualizar usuario
DELIMITER //
CREATE PROCEDURE ActualizarUsuario(
    IN p_ID_Usuario INT,
    IN p_Nombre_Usuario VARCHAR(50),
    IN p_Email VARCHAR(100),
    IN p_Tipo_Usuario VARCHAR(50)
)
BEGIN
    UPDATE Usuarios
    SET Nombre_Usuario = p_Nombre_Usuario,
        Email = p_Email,
        Tipo_Usuario = p_Tipo_Usuario
    WHERE ID_Usuario = p_ID_Usuario;
END //
DELIMITER ;

-- Procedimiento para eliminar un usuario
DELIMITER //
CREATE PROCEDURE EliminarUsuario(
    IN p_ID_Usuario INT
)
BEGIN
    DELETE FROM Usuarios WHERE ID_Usuario = p_ID_Usuario;
END //
DELIMITER ;

-- Procedimiento para obtener usuarios por tipo
DELIMITER //
CREATE PROCEDURE ObtenerUsuariosPorTipo(
    IN p_Tipo_Usuario VARCHAR(50)
)
BEGIN
    SELECT ID_Usuario, Nombre_Usuario, Email, Tipo_Usuario, Fecha_Registro FROM Usuarios
    WHERE Tipo_Usuario = p_Tipo_Usuario;
END //
DELIMITER ;

-- ===================================================
-- PROCEDIMIENTOS PARA ESTADÍSTICAS DEL DASHBOARD
-- ===================================================

-- Procedimiento para obtener estadísticas de pedidos
DELIMITER //
CREATE PROCEDURE ObtenerEstadisticasPedidos()
BEGIN
    SELECT COUNT(*) as total_pedidos FROM Pedidos;
END //
DELIMITER ;

-- Procedimiento para obtener estadísticas de clientes
DELIMITER //
CREATE PROCEDURE ObtenerEstadisticasClientes()
BEGIN
    SELECT COUNT(*) as total_clientes FROM Clientes;
END //
DELIMITER ;

-- Procedimiento para obtener estadísticas de usuarios
DELIMITER //
CREATE PROCEDURE ObtenerEstadisticasUsuarios()
BEGIN
    SELECT COUNT(*) as total_usuarios FROM Usuarios;
END //
DELIMITER ;

-- Procedimiento para obtener pedidos del mes actual
DELIMITER //
CREATE PROCEDURE ObtenerPedidosDelMes()
BEGIN
    SELECT * FROM Pedidos
    WHERE MONTH(Fecha) = MONTH(CURRENT_DATE())
    AND YEAR(Fecha) = YEAR(CURRENT_DATE());
END //
DELIMITER ;
