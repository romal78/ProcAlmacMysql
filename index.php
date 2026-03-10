<?php
// Iniciar sesión
session_start();

// Verificar si el usuario está autenticado
if (!isset($_SESSION['usuario_id'])) {
    // Si no hay sesión, redirigir a login
    header("Location: login.php");
    exit;
}

// Procesar cierre de sesión
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: login.php");
    exit;
}

// Obtener datos del usuario autenticado
$nombre_usuario = $_SESSION['nombre_usuario'] ?? 'Usuario';
$tipo_usuario = $_SESSION['tipo_usuario'] ?? 'Lector';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Sistema de Gestión</title>
    <link rel="stylesheet" href="css/misestilos.css">
    <link rel="stylesheet" href="dashboard.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <!-- SIDEBAR -->
    <aside class="sidebar">
        <div class="sidebar-header">
            <h2>Menú Principal</h2>
            <p>Sistema de Gestión</p>
        </div>
        <nav>
            <ul class="sidebar-nav">
                <li>
                    <a href="index.php" class="active">
                        <i class="fas fa-home"></i>
                        Inicio
                    </a>
                </li>
                <!-- INFO USUARIO -->
                <li class="nav-section">
                    <span class="nav-section-title"><i class="fas fa-user-circle"></i> Usuario</span>
                </li>
                <li style="padding: 10px 20px; color: rgba(255, 255, 255, 0.8); font-size: 13px;">
                    <strong>Usuario:</strong> <?php echo htmlspecialchars($nombre_usuario); ?>
                </li>
                <li style="padding: 5px 20px; color: rgba(255, 255, 255, 0.6); font-size: 12px;">
                    <strong>Tipo:</strong> <?php echo htmlspecialchars($tipo_usuario); ?>
                </li>
                <!-- PEDIDOS -->
                <li class="nav-section">
                    <span class="nav-section-title"><i class="fas fa-shopping-cart"></i> Pedidos</span>
                </li>
                <li>
                    <a href="MostrarPedidos.php">
                        <i class="fas fa-list"></i>
                        Ver Pedidos
                    </a>
                </li>
                <li>
                    <a href="adicionarPedidos.php">
                        <i class="fas fa-plus"></i>
                        Adicionar Pedido
                    </a>
                </li>
                <li>
                    <a href="modificarPedidos.php">
                        <i class="fas fa-edit"></i>
                        Modificar Pedido
                    </a>
                </li>
                <li>
                    <a href="eliminarPedidos.php">
                        <i class="fas fa-trash-alt"></i>
                        Eliminar Pedido
                    </a>
                </li>
                <!-- CLIENTES -->
                <li class="nav-section">
                    <span class="nav-section-title"><i class="fas fa-users"></i> Clientes</span>
                </li>
                <li>
                    <a href="mostrarClientes.php">
                        <i class="fas fa-list"></i>
                        Ver Clientes
                    </a>
                </li>
                <li>
                    <a href="adicionarClientes.php">
                        <i class="fas fa-user-plus"></i>
                        Adicionar Cliente
                    </a>
                </li>
                <li>
                    <a href="modificarClientes.php">
                        <i class="fas fa-edit"></i>
                        Modificar Cliente
                    </a>
                </li>
                <li>
                    <a href="eliminarClientes.php">
                        <i class="fas fa-trash-alt"></i>
                        Eliminar Cliente
                    </a>
                </li>
                <!-- USUARIOS -->
                <li class="nav-section">
                    <span class="nav-section-title"><i class="fas fa-user-shield"></i> Usuarios</span>
                </li>
                <li>
                    <a href="MostrarUsuario.php">
                        <i class="fas fa-list"></i>
                        Ver Usuarios
                    </a>
                </li>
                <li>
                    <a href="adicionarUsuario.php">
                        <i class="fas fa-user-plus"></i>
                        Adicionar Usuario
                    </a>
                </li>
                <li>
                    <a href="modificarUsuario.php">
                        <i class="fas fa-edit"></i>
                        Modificar Usuario
                    </a>
                </li>
                <li>
                    <a href="eliminarUsuario.php">
                        <i class="fas fa-trash-alt"></i>
                        Eliminar Usuario
                    </a>
                </li>
                </ul>
            </nav>
            <a href="index.php?logout=1" class="boton_salir" onclick="return confirm('¿Estás seguro de que deseas cerrar sesión?');">Cerrar Sesión</a>
        </aside>

    <!-- MAIN CONTENT -->
    <main class="main-content">
        <!-- HEADER -->
        <div class="header">
            <div>
                <h1><i class="fas fa-graduation-cap"></i> Dashboard</h1>
            </div>
            <div class="header-info">
                <p><strong>Bienvenido al Sistema</strong></p>
                <p>Gestión Integral de Pedidos, Clientes y Usuarios</p>
            </div>
        </div>

        <!-- STATS CARDS -->
        <div class="stats-container">
            <?php
            // Conectar a la base de datos
            include 'conexion.php';

            // Inicializar variables por defecto
            $stats = ['total_pedidos' => 0];
            $clientes_stats = ['total_clientes' => 0];
            $usuarios_stats = ['total_usuarios' => 0];
            $pedidos_mes = 0;

            // Verificar que la conexión existe
            if ($conexion && !$conexion->connect_error) {
                // Obtener estadísticas de pedidos
                $stmt = $conexion->prepare("CALL ObtenerEstadisticasPedidos()");
                if ($stmt) {
                    $stmt->execute();
                    $result = $stmt->get_result();
                    $stats = $result->fetch_assoc();
                    $stmt->close();
                }

                // Obtener estadísticas de clientes
                $stmt = $conexion->prepare("CALL ObtenerEstadisticasClientes()");
                if ($stmt) {
                    $stmt->execute();
                    $result = $stmt->get_result();
                    $clientes_stats = $result->fetch_assoc();
                    $stmt->close();
                }

                // Obtener estadísticas de usuarios
                $stmt = $conexion->prepare("CALL ObtenerEstadisticasUsuarios()");
                if ($stmt) {
                    $stmt->execute();
                    $result = $stmt->get_result();
                    $usuarios_stats = $result->fetch_assoc();
                    $stmt->close();
                }

                // Obtener pedidos del mes actual
                $stmt = $conexion->prepare("CALL ObtenerPedidosDelMes()");
                if ($stmt) {
                    $stmt->execute();
                    $result = $stmt->get_result();
                    $pedidos_mes = $result->num_rows;
                    $stmt->close();
                }
            }
            ?>

            <div class="stat-card">
                <i class="fas fa-shopping-cart"></i>
                <h3>Total de Pedidos</h3>
                <p><?php echo $stats['total_pedidos'] ?? 0; ?></p>
            </div>
            <div class="stat-card">
                <i class="fas fa-users"></i>
                <h3>Total de Clientes</h3>
                <p><?php echo $clientes_stats['total_clientes'] ?? 0; ?></p>
            </div>
            <div class="stat-card">
                <i class="fas fa-user-shield"></i>
                <h3>Total de Usuarios</h3>
                <p><?php echo $usuarios_stats['total_usuarios'] ?? 0; ?></p>
            </div>
            <div class="stat-card">
                <i class="fas fa-calendar"></i>
                <h3>Pedidos del Mes</h3>
                <p><?php echo $pedidos_mes; ?></p>
            </div>
        </div>

        <!-- MAIN CARDS -->
        <h2 class="cards-title">Acciones Rápidas</h2>
        <div class="cards-container">
            <!-- PEDIDOS -->
            <a href="MostrarPedidos.php" class="card">
                <div class="card-icon">
                    <i class="fas fa-shopping-cart"></i>
                </div>
                <h3 class="card-title">Ver Pedidos</h3>
                <p class="card-description">Visualiza la lista completa de todos los pedidos con información de clientes.</p>
                <button class="card-button">Ir</button>
            </a>

            <a href="adicionarPedidos.php" class="card">
                <div class="card-icon">
                    <i class="fas fa-plus"></i>
                </div>
                <h3 class="card-title">Adicionar Pedido</h3>
                <p class="card-description">Registra un nuevo pedido en el sistema vinculado a un cliente.</p>
                <button class="card-button">Ir</button>
            </a>

            <a href="modificarPedidos.php" class="card">
                <div class="card-icon">
                    <i class="fas fa-edit"></i>
                </div>
                <h3 class="card-title">Modificar Pedido</h3>
                <p class="card-description">Actualiza la información de un pedido existente.</p>
                <button class="card-button">Ir</button>
            </a>

            <a href="eliminarPedidos.php" class="card">
                <div class="card-icon">
                    <i class="fas fa-trash-alt"></i>
                </div>
                <h3 class="card-title">Eliminar Pedido</h3>
                <p class="card-description">Elimina pedidos que ya no son necesarios.</p>
                <button class="card-button">Ir</button>
            </a>

            <!-- CLIENTES -->
            <a href="mostrarClientes.php" class="card">
                <div class="card-icon">
                    <i class="fas fa-users"></i>
                </div>
                <h3 class="card-title">Ver Clientes</h3>
                <p class="card-description">Visualiza la lista completa de todos los clientes registrados.</p>
                <button class="card-button">Ir</button>
            </a>

            <a href="adicionarClientes.php" class="card">
                <div class="card-icon">
                    <i class="fas fa-user-plus"></i>
                </div>
                <h3 class="card-title">Adicionar Cliente</h3>
                <p class="card-description">Registra un nuevo cliente en el sistema.</p>
                <button class="card-button">Ir</button>
            </a>

            <a href="modificarClientes.php" class="card">
                <div class="card-icon">
                    <i class="fas fa-edit"></i>
                </div>
                <h3 class="card-title">Modificar Cliente</h3>
                <p class="card-description">Actualiza la información de un cliente existente.</p>
                <button class="card-button">Ir</button>
            </a>

            <a href="eliminarClientes.php" class="card">
                <div class="card-icon">
                    <i class="fas fa-trash-alt"></i>
                </div>
                <h3 class="card-title">Eliminar Cliente</h3>
                <p class="card-description">Elimina clientes que ya no están activos.</p>
                <button class="card-button">Ir</button>
            </a>

            <!-- USUARIOS -->
            <a href="MostrarUsuario.php" class="card">
                <div class="card-icon">
                    <i class="fas fa-user-shield"></i>
                </div>
                <h3 class="card-title">Ver Usuarios</h3>
                <p class="card-description">Visualiza la lista de usuarios del sistema.</p>
                <button class="card-button">Ir</button>
            </a>

            <a href="adicionarUsuario.php" class="card">
                <div class="card-icon">
                    <i class="fas fa-user-plus"></i>
                </div>
                <h3 class="card-title">Adicionar Usuario</h3>
                <p class="card-description">Registra un nuevo usuario en el sistema.</p>
                <button class="card-button">Ir</button>
            </a>

            <a href="modificarUsuario.php" class="card">
                <div class="card-icon">
                    <i class="fas fa-edit"></i>
                </div>
                <h3 class="card-title">Modificar Usuario</h3>
                <p class="card-description">Actualiza la información de un usuario.</p>
                <button class="card-button">Ir</button>
            </a>

            <a href="eliminarUsuario.php" class="card">
                <div class="card-icon">
                    <i class="fas fa-trash-alt"></i>
                </div>
                <h3 class="card-title">Eliminar Usuario</h3>
                <p class="card-description">Elimina usuarios del sistema.</p>
                <button class="card-button">Ir</button>
            </a>
        </div>

        <!-- FOOTER -->
        <div class="footer">
            <p>&copy; 2026 Sistema de Gestión de Clientes. Todos los derechos reservados.</p>
        </div>
    </main>
</body>
</html>
