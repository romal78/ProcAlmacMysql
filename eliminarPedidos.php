<?php
require_once 'conexion.php';
$mostrar_lista=true;
$mensaje="";

//Lógica para eliminar registros seleccionados usando procedimiento
if (isset($_POST['eliminar']) && isset($_POST['id'])) {
    $ids_a_eliminar = $_POST['id'];
    if (!empty($ids_a_eliminar)) {
        foreach ($ids_a_eliminar as $id_pedido) {
            $id_seguro = intval($id_pedido);
            $stmt = $conexion->prepare("CALL EliminarPedido(?)");
            $stmt->bind_param('i', $id_seguro);
            $stmt->execute();
            $stmt->close();
        }
        echo "<p>Pedidos eliminados correctamente.</p>";
    }
}

// Lógica para el buscador (por ID o fecha)
$where = "";
$busqueda = "";
if (isset($_GET['buscar'])) {
    $busqueda = $conexion->real_escape_string($_GET['buscar']);
    $where = "WHERE ID_Pedido LIKE '%$busqueda%' OR Fecha LIKE '%$busqueda%'";
}

//Consulta para obtener los pedidos
$sql = "SELECT * FROM Pedidos $where";
$consulta = $conexion->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Eliminar Pedidos</title>
<link rel="stylesheet" href="css/misestilos.css">

    <script>
        function seleccionarTodos(source) {
            checkboxes = document.getElementsByName('id[]');
            for(var i=0, n=checkboxes.length; i<n;i++) {
                checkboxes[i].checked = source.checked;
            }
        }
    </script>
</head>
<body>
    <h2>Eliminar Pedidos</h2>

    <form method="get" action="eliminarPedidos.php">
        <input type="text" name="buscar" value="<?php echo htmlspecialchars($busqueda); ?>" placeholder="Buscar por ID o fecha">
        <input type="submit" value="Buscar">
        <a href="eliminarPedidos.php"><button type="button">Ver Todos</button></a>
        </form>
        <br>

    <form method="post" action="eliminarPedidos.php">
        <table >
            <tr>
            <th><input type="checkbox" onClick="seleccionarTodos(this)"></th>
            <th>ID Pedido</th>
            <th>Fecha</th>
            <th>Total</th>
            <th>ID Cliente</th>
            </tr>
            <?php
            if ($consulta && $consulta->num_rows > 0) {
                while ($columna = $consulta->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td><input type=\"checkbox\" name=\"id[]\" value=\"" . $columna['ID_Pedido'] . "\"></td>";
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
        <input type="submit" name="eliminar" value="Eliminar Seleccionados" onclick="return confirm('¿Está seguro de que desea eliminar los registros seleccionados?');">
    </form>
    <br>
    <a href="MostrarPedidos.php">Volver a lista de pedidos</a> | <a href="adicionarPedidos.php">Adicionar Nuevo Pedido</a>
</body>
</html>

<?php
// Cerrar conexión MySQL
$conexion->close();
?>