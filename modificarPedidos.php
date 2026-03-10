<?php
require_once 'conexion.php';

$mostrar_lista=true;
$mensaje="";

// Lógica de Actualización de pedido
if (isset($_POST['guardar'])) {
    $id_pedido = intval($_POST['id_pedido']);
    $fecha = $_POST['fecha'];
    $total = $_POST['total'];
    $id_cliente = intval($_POST['id_cliente']);

    $stmt = $conexion->prepare("CALL ActualizarPedido(?, ?, ?, ?)");
    $stmt->bind_param('isdi', $id_pedido, $fecha, $total, $id_cliente);
    if ($stmt->execute()) {
        $mensaje = "Pedido actualizado correctamente.";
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

        $sql_buscar = "SELECT * FROM Pedidos WHERE ID_Pedido=$id_editar";
        $resultado = $conexion->query($sql_buscar);

        if ($pedido = $resultado->fetch_assoc()) {
            $mostrar_lista = false; // ocultar lista para mostrar el formulario
        } else {
            $mensaje = "Error al recuperar los datos del pedido.";
        }
    } else {
        $mensaje = "Por favor, seleccione exactamente un pedido para modificar.";
    }       
}

// lógica del buscador y listado
$where = "";
$busqueda = "";
if (isset($_GET['buscar'])) {
    $busqueda = $conexion->real_escape_string($_GET['buscar']);
    $where = "WHERE ID_Pedido LIKE '%$busqueda%' OR Fecha LIKE '%$busqueda%'";
}

$sql_lista = "SELECT * FROM Pedidos $where";
$consulta = $conexion->query($sql_lista);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Modificar Pedido</title>
    <link rel="stylesheet" href="css/misestilos.css">
</head>
<body>
    <h2>Modificar Pedido</h2>

    <?php if ($mensaje): ?>
        <p style="color:blue; font-weight: bold;"><?php echo $mensaje; ?></p>
    <?php endif; ?>

    <?php if (!$mostrar_lista && isset($pedido)): ?>

        <h3>Editar Datos del Pedido</h3>
        <form method="post" action="modificarPedidos.php">
            <input type="hidden" name="id_pedido" value="<?php echo $pedido['ID_Pedido']; ?>">

            <label>Fecha</label><br>
            <input type="date" name="fecha" value="<?php echo $pedido['Fecha']; ?>" required><br><br>

            <label>Total</label><br>
            <input type="number" step="0.01" name="total" value="<?php echo $pedido['Total']; ?>" required><br><br>

            <label>ID Cliente</label><br>
            <input type="number" name="id_cliente" value="<?php echo $pedido['ID_Cliente']; ?>" required><br><br>

            <input type="submit" name="guardar" value="Guardar Cambios">
            <a href="modificarPedidos.php"><button type="button">Cancelar</button></a>
        </form>

    <?php else: ?>

        <form method="get" action="modificarPedidos.php">
            <input type="text" name="buscar" value="<?php echo htmlspecialchars($busqueda); ?>" placeholder="Buscar por ID o fecha">
            <input type="submit" value="Buscar">
            <a href="modificarPedidos.php"><button type="button">Ver Todos</button></a>
        </form>
        <br>

        <form method="post" action="modificarPedidos.php">
        <table border="1">
            <tr>
            <th>Sel</th>   
            <th>ID Pedido</th>
            <th>Fecha</th>
            <th>Total</th>
            <th>ID Cliente</th>
            </tr>
            <?php
            if ($consulta && $consulta->num_rows > 0) {
                while ($columna = $consulta->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td><input type=\"checkbox\" name=\"ids[]\" value=\"" . $columna['ID_Pedido'] . "\"></td>";
                    echo "<td>" . $columna['ID_Pedido'] . "</td>";
                    echo "<td>" . $columna['Fecha'] . "</td>";
                    echo "<td>" . $columna['Total'] . "</td>";
                    echo "<td>" . $columna['ID_Cliente'] . "</td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='5'>No se encontraron registros.</td></tr>";
            }
            ?>
        </table>
        <br>
        <input type="submit" name="modificar" value="Modificar Seleccionado">
        </form>
    <?php endif; ?>

    <br>
    <a href="MostrarPedidos.php">Volver a lista de pedidos</a> | <a href="adicionarPedidos.php">Adicionar</a> | <a href="eliminarPedidos.php">Eliminar</a>
</body>
</html>
       
<?php
$conexion->close();
?>