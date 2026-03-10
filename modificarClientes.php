<?php
require_once 'conexion.php';

$mostrar_lista=true;
$mensaje="";

// Lógica de Actualización de cliente
if (isset($_POST['guardar'])) {
    $id_cliente = intval($_POST['id_cliente']);
    $nombre = $_POST['nombre'];
    $email = $_POST['email'];
    $telefono = $_POST['telefono'];
    $direccion = $_POST['direccion'];
    $ciudad = $_POST['ciudad'];

    $stmt = $conexion->prepare("CALL ActualizarCliente(?, ?, ?, ?, ?, ?)");
    $stmt->bind_param('isssss', $id_cliente, $nombre, $email, $telefono, $direccion, $ciudad);
    if ($stmt->execute()) {
        $mensaje = "Cliente actualizado correctamente.";
        $mostrar_lista = true; // Volver a mostrar la lista después de guardar
    } else {
        $mensaje = "Error al actualizar: " . $stmt->error;
    }
    $stmt->close();
}

// Lógica para mostrar el formulario de edición
if (isset($_POST['modificar'])) {
    if(isset($_POST['ids']) && count($_POST['ids']) == 1) {
        $id_editar = intval($_POST['ids'][0]);

        $sql_buscar = "SELECT * FROM Clientes WHERE ID_Cliente=$id_editar";
        $resultado = $conexion->query($sql_buscar);

        if ($cliente = $resultado->fetch_assoc()) {
            $mostrar_lista = false; // ocultar lista para mostrar el formulario
        } else {
            $mensaje = "Error al recuperar los datos del cliente.";
        }
    } else {
        $mensaje = "Por favor, seleccione exactamente un cliente para modificar.";
    }
}

// lógica del buscador y listado
$where = "";
$busqueda = "";
if (isset($_GET['buscar'])) {
    $busqueda = $conexion->real_escape_string($_GET['buscar']);
    $where = "WHERE Nombre LIKE '%$busqueda%' OR Email LIKE '%$busqueda%' OR Ciudad LIKE '%$busqueda%'";
}

$sql_lista = "SELECT * FROM Clientes $where";
$consulta = $conexion->query($sql_lista);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Modificar Cliente</title>
    <link rel="stylesheet" href="css/misestilos.css">
</head>
<body>
    <h2>Modificar Cliente</h2>

    <?php if ($mensaje): ?>
        <p style="color:blue; font-weight: bold;"><?php echo $mensaje; ?></p>
    <?php endif; ?>

    <?php if (!$mostrar_lista && isset($cliente)): ?>

        <h3>Editar Datos del Cliente</h3>
        <form method="post" action="modificarClientes.php">
            <input type="hidden" name="id_cliente" value="<?php echo $cliente['ID_Cliente']; ?>">

            <label>Nombre</label><br>
            <input type="text" name="nombre" value="<?php echo $cliente['Nombre']; ?>" required><br><br>

            <label>Email</label><br>
            <input type="email" name="email" value="<?php echo $cliente['Email']; ?>" required><br><br>

            <label>Teléfono</label><br>
            <input type="text" name="telefono" value="<?php echo $cliente['Telefono']; ?>"><br><br>

            <label>Dirección</label><br>
            <input type="text" name="direccion" value="<?php echo $cliente['Direccion']; ?>"><br><br>

            <label>Ciudad</label><br>
            <input type="text" name="ciudad" value="<?php echo $cliente['Ciudad']; ?>"><br><br>

            <input type="submit" name="guardar" value="Guardar Cambios">
            <a href="modificarClientes.php"><button type="button">Cancelar</button></a>
        </form>

    <?php else: ?>

        <form method="get" action="modificarClientes.php">
            <input type="text" name="buscar" value="<?php echo htmlspecialchars($busqueda); ?>" placeholder="Buscar por nombre, email o ciudad">
            <input type="submit" value="Buscar">
            <a href="modificarClientes.php"><button type="button">Ver Todos</button></a>
        </form>
        <br>

        <form method="post" action="modificarClientes.php">
        <table border="1">
            <tr>
            <th>Sel</th>
            <th>ID Cliente</th>
            <th>Nombre</th>
            <th>Email</th>
            <th>Teléfono</th>
            <th>Ciudad</th>
            </tr>
            <?php
            if ($consulta && $consulta->num_rows > 0) {
                while ($columna = $consulta->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td><input type=\"checkbox\" name=\"ids[]\" value=\"" . $columna['ID_Cliente'] . "\"></td>";
                    echo "<td>" . $columna['ID_Cliente'] . "</td>";
                    echo "<td>" . $columna['Nombre'] . "</td>";
                    echo "<td>" . $columna['Email'] . "</td>";
                    echo "<td>" . $columna['Telefono'] . "</td>";
                    echo "<td>" . $columna['Ciudad'] . "</td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='6'>No se encontraron registros.</td></tr>";
            }
            ?>
        </table>
        <br>
        <input type="submit" name="modificar" value="Modificar Seleccionado">
        </form>
    <?php endif; ?>

    <br>
    <a href="mostrarClientes.php">Volver a lista de clientes</a> | <a href="adicionarClientes.php">Adicionar</a> | <a href="eliminarClientes.php">Eliminar</a>
</body>
</html>

<?php
$conexion->close();
?>